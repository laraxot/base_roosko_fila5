<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Laravel\Horizon\Horizon;
use Laraxot\SmtpHealthCheck\SmtpCheck;
use Modules\Xot\Checks\BackupAgeCheck;
use Modules\Xot\Checks\ContinuityAlertingCheck;
use Spatie\CpuLoadHealthCheck\CpuLoadCheck;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\DatabaseConnectionCountCheck;
use Spatie\Health\Checks\Checks\DatabaseSizeCheck;
use Spatie\Health\Checks\Checks\DatabaseTableSizeCheck;
use Spatie\Health\Checks\Checks\DebugModeCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\FlareErrorOccurrenceCountCheck;
use Spatie\Health\Checks\Checks\HorizonCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Checks\Checks\RedisCheck;
use Spatie\Health\Checks\Checks\RedisMemoryUsageCheck;
use Spatie\Health\Checks\Checks\ScheduleCheck;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;
use Spatie\QueueableAction\QueueableAction;
use Spatie\SecurityAdvisoriesHealthCheck\SecurityAdvisoriesCheck;

/**
 * I controlli di salute dell'applicazione, in un posto solo.
 *
 * Prima l'elenco stava dentro `HealthPage::refresh()`: i controlli giravano solo quando qualcuno
 * premeva «refresh», e `health:check` da cron non ne trovava nessuno. Ora li registra
 * `XotServiceProvider` all'avvio, la pagina li legge da qui e lo scheduling li fa girare da solo
 * (REQ-29 della gara Viveracqua, module_quaeris_fila5#167).
 */
class GetHealthChecksAction
{
    use QueueableAction;

    /**
     * Ogni controllo riflette cio' che l'applicazione usa davvero: un controllo su un servizio che non
     * c'e' (Horizon non installato, Redis non usato) fallisce per sempre e tiene `/health` a 503, cosi'
     * il monitor esterno non distingue piu' un guasto da una configurazione che non lo riguarda.
     *
     * @return array<int, Check>
     */
    public function execute(): array
    {
        /** @var array<int, Check> $checks */
        $checks = [
            OptimizedAppCheck::new(),
            DebugModeCheck::new(),
            EnvironmentCheck::new(),
            UsedDiskSpaceCheck::new(),
            DatabaseCheck::new(),
            DatabaseSizeCheck::new(),
            DatabaseTableSizeCheck::new(),
            CacheCheck::new(),
            DatabaseConnectionCountCheck::new(),
            // Checks\MeiliSearchCheck::new(),
            // Il controllo di continuita' non sta qui ma in `continuityChecks()`, insieme a quello
            // sul backup: Spatie Health rifiuta due check con lo stesso nome, e registrarlo in
            // entrambi i posti faceva fallire il boot dell'applicazione.
            // Checks\PingCheck::new()->url('https://google.com')->name('Google'),
            // Configurazione di produzione che altrimenti non ha sintomo; fuori produzione rispondono `ok`.
            HealthAlertConfigurationCheck::new(),   // avvisi a un indirizzo vero (module_quaeris_fila5#167)
            SessionCookieConfigurationCheck::new(), // cookie di sessione Secure e HttpOnly (module_quaeris_fila5#76)
        ];
        $checks = [...$checks, ...$this->queueAndScheduleChecks(), ...$this->redisChecks(), ...$this->flareChecks(), ...$this->continuityChecks()];

        if (class_exists(CpuLoadCheck::class)) {
            $checks[] = CpuLoadCheck::new();
        }
        if (class_exists(SecurityAdvisoriesCheck::class)) {
            $checks[] = SecurityAdvisoriesCheck::new();
        }
        if (class_exists(SmtpCheck::class)) {
            $checks[] = SmtpCheck::new();
        }
        // Il controllo backup sta solo in continuityChecks() (orario):
        // D34 (#73) qui era registrato una seconda volta e Spatie Health
        // rifiuta i nomi duplicati, facendo morire il boot dell'app.

        // CpuLoadCheck, SecurityAdvisoriesCheck, and SmtpCheck are optional packages;
        // filter to only actual Check instances so the array type is guaranteed.
        /** @var array<int, Check> $filteredChecks */
        $filteredChecks = [];
        foreach ($checks as $check) {
            if ($check instanceof Check) {
                $filteredChecks[] = $check;
            }
        }

        return $filteredChecks;
    }

    /**
     * Coda e scheduler solo dove esistono davvero, come Redis qui sotto:
     * con la coda `sync` non c'e' nessun worker che possa dare il battito
     * che `QueueCheck` aspetta, e in local/testing nessuno fa girare
     * `schedule:run` da cron, quindi `ScheduleCheck` dice «mai girato» per
     * sempre. Entrambi tenevano `/health` a 503 in locale anche con tutto
     * il resto sano (login demo, 2026-12-21), mascherando i guasti veri.
     * Fuori da local/testing lo scheduler resta obbligatorio e controllato.
     *
     * @return array<int, Check>
     */
    private function queueAndScheduleChecks(): array
    {
        $checks = [];
        if (config('queue.default') !== 'sync') {
            $checks[] = QueueCheck::new();
        }
        if (! app()->environment(['local', 'testing'])) {
            $checks[] = ScheduleCheck::new();
        }

        return $checks;
    }

    /**
     * I controlli sulla configurazione di continuita': leggono solo la
     * configurazione, quindi girano ogni ora e non a ogni giro. Senza,
     * `HEALTH_ALERT_EMAIL` segnaposto (REQ-29, module_quaeris_fila5#167) e un
     * backup mal configurato (module_quaeris_fila5#73) non hanno sintomo:
     * tutto sembra a posto finche' non serve l'allarme o il ripristino. Il
     * controllo del backup c'e' solo dove il backup e' configurato.
     *
     * @return array<int, Check>
     */
    private function continuityChecks(): array
    {
        $checks = [ContinuityAlertingCheck::new()->hourly()];
        if (\is_array(config('backup.backup'))) {
            $checks[] = BackupConfigurationCheck::new()->hourly();
            // #73: eta dell ultimo backup vero su /health, non solo la
            // configurazione e il backup:monitor giornaliero.
            $checks[] = BackupAgeCheck::new()->hourly();
        }

        return $checks;
    }

    /**
     * Redis e Horizon solo se l'applicazione usa Redis (cache, coda o sessione), e Horizon solo se
     * il pacchetto c'e' e la coda e' Redis: senza, `RedisCheck` non si connette e `HorizonCheck`
     * dice «Horizon non e' installato» a ogni giro (module_quaeris_fila5#167).
     *
     * @return array<int, Check>
     */
    private function redisChecks(): array
    {
        if (! $this->usesRedis()) {
            return [];
        }

        $checks = [RedisCheck::new(), RedisMemoryUsageCheck::new()];
        if (class_exists(Horizon::class) && config('queue.default') === 'redis') {
            $checks[] = HorizonCheck::new();
        }

        return $checks;
    }

    private function usesRedis(): bool
    {
        return config('cache.default') === 'redis'
            || config('queue.default') === 'redis'
            || config('session.driver') === 'redis';
    }

    /**
     * Il controllo degli errori di Flare chiede il conteggio a un servizio esterno con progetto e token:
     * senza (il difetto) interrogava flareapp.io con un token vuoto a ogni giro, e dava «0 errori»
     * qualunque cosa succedesse. Ora c'e' solo se `HEALTH_FLARE_PROJECT_ID` e `HEALTH_FLARE_API_TOKEN`
     * sono impostati (`config/health.php`, chiave `flare`).
     *
     * @return array<int, Check>
     */
    private function flareChecks(): array
    {
        $projectId = config('health.flare.project_id');
        $token = config('health.flare.api_token');
        if (! is_numeric($projectId) || (int) $projectId <= 0 || ! \is_string($token) || $token === '') {
            return [];
        }

        return [FlareErrorOccurrenceCountCheck::new()->projectId((int) $projectId)->apiToken($token)];
    }
}

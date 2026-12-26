<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\preg_match;

/**
 * Controllo di salute: quando un controllo fallisce, l'avviso arriva a qualcuno (REQ-29, module_quaeris_fila5#167).
 *
 * `config/health.php` manda gli avvisi a `HEALTH_ALERT_EMAIL`, con difetto `ops@example.com`. Se in produzione nessuno
 * imposta la variabile, ogni guasto rilevato scrive a nessuno, e il guasto non ha sintomo: un avviso che non recapita
 * non produce niente da guardare. Questo controllo lo porta su `/health`, dove il monitor esterno lo vede.
 *
 * Stessa forma di `BackupConfigurationCheck` (#73): legge solo la configurazione, vale solo in produzione (in
 * sviluppo l'indirizzo di esempio e' la scelta giusta), e considera segnaposto gli stessi domini.
 *
 * Vede la configurazione, non la posta: un indirizzo vero con la casella piena, o un SMTP rotto, passano. Quel pezzo
 * e' di `SmtpCheck`.
 */
final class HealthAlertConfigurationCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            return $result->shortSummary('non produzione')->ok();
        }

        $problems = $this->problems();
        if ($problems === []) {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary(\count($problems).' problemi')->failed('Avvisi di salute non recapitabili: '.implode('; ', $problems).'.');
    }

    /**
     * @return list<string>
     */
    private function problems(): array
    {
        if (config('health.notifications.enabled') !== true) {
            return ['le notifiche dei controlli di salute sono spente (health.notifications.enabled)'];
        }

        $channels = config('health.notifications.notifications');
        $usesMail = false;
        if (\is_array($channels)) {
            foreach ($channels as $via) {
                if (\is_array($via) && \in_array('mail', $via, true)) {
                    $usesMail = true;
                }
            }
        }
        if (! $usesMail) {
            // Avvisi solo su un altro canale (Slack): non e' compito di questo controllo giudicarlo.
            return [];
        }

        $to = config('health.notifications.mail.to');
        $addresses = \is_array($to) ? array_values(array_filter($to, \is_string(...))) : (\is_string($to) ? [$to] : []);
        $addresses = array_values(array_filter(array_map('trim', $addresses), static fn (string $a): bool => $a !== ''));
        if ($addresses === []) {
            return ['nessun indirizzo per gli avvisi (HEALTH_ALERT_EMAIL)'];
        }

        $problems = [];
        foreach ($addresses as $address) {
            if (filter_var($address, FILTER_VALIDATE_EMAIL) === false) {
                $problems[] = "«{$address}» non e' un indirizzo valido (HEALTH_ALERT_EMAIL)";
            } elseif (preg_match('/@example\.(com|org|net)$/i', $address) === 1) {
                $problems[] = "l'indirizzo degli avvisi e' un segnaposto ({$address}): HEALTH_ALERT_EMAIL";
            }
        }

        return $problems;
    }
}

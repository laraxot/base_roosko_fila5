<?php

declare(strict_types=1);
/**
 * @see https://github.com/rappasoft/laravel-authentication-log/blob/main/src/Models/AuthenticationLog.php
 */

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\User\Models\Traits\AuthenticationLogRelationsTrait;
use Modules\Xot\Contracts\ProfileContract;

/**
 * @property int $id
 * @property string $authenticatable_type
 * @property int $authenticatable_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $login_at
 * @property bool $login_successful
 * @property Carbon|null $logout_at
 * @property bool $cleared_by_user
 * @property array<string, mixed>|null $location
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $updated_by
 * @property string|null $created_by
 * @property Model|\Eloquent $authenticatable
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $updater
 *
 * @method static Builder|AuthenticationLog newModelQuery()
 * @method static Builder|AuthenticationLog newQuery()
 * @method static Builder|AuthenticationLog query()
 * @method static Builder|AuthenticationLog whereAuthenticatableId($value)
 * @method static Builder|AuthenticationLog whereAuthenticatableType($value)
 * @method static Builder|AuthenticationLog whereClearedByUser($value)
 * @method static Builder|AuthenticationLog whereCreatedAt($value)
 * @method static Builder|AuthenticationLog whereCreatedBy($value)
 * @method static Builder|AuthenticationLog whereId($value)
 * @method static Builder|AuthenticationLog whereIpAddress($value)
 * @method static Builder|AuthenticationLog whereLocation($value)
 * @method static Builder|AuthenticationLog whereLoginAt($value)
 * @method static Builder|AuthenticationLog whereLoginSuccessful($value)
 * @method static Builder|AuthenticationLog whereLogoutAt($value)
 * @method static Builder|AuthenticationLog whereUpdatedAt($value)
 * @method static Builder|AuthenticationLog whereUpdatedBy($value)
 * @method static Builder|AuthenticationLog whereUserAgent($value)
 *
 * @property ProfileContract|null $deleter
 *
 * @method static \Modules\User\Database\Factories\AuthenticationLogFactory factory($count = null, $state = [])
 *
 * @mixin \Eloquent
 */
class AuthenticationLog extends BaseModel
{
    use MassPrunable;

    // public $timestamps = false;

    // protected $table = 'authentication_log';

    protected $fillable = [
        'ip_address',
        'user_agent',
        'login_at',
        'login_successful',
        'logout_at',
        'cleared_by_user',
        'location',
    ];

    // public function __construct(array $attributes = [])
    // {
    // if (! isset($this->connection)) {
    //    $this->setConnection(config('authentication-log.db_connection'));
    // }

    //    parent::__construct($attributes);
    // }

    // public function getTable()
    // {
    //    return config('authentication-log.table_name', parent::getTable());
    // }

    /**
     * Rows older than the access log retention (privacy notice: 12 months), removed by the scheduled `model:prune`.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        $retentionDays = config('user.retention.authentication_log_days', 365);

        // Fail-closed: retention non valida = nessuna cancellazione. Con 0 o un
        // valore negativo la soglia cadrebbe oggi o nel futuro e `model:prune`
        // svuoterebbe il registro; tenere le righe un giro in piu' e' reversibile,
        // cancellarle no (module_quaeris_fila5#165). Il valore si legge grezzo e
        // si valida qui: da una cache config vecchia o da un override puo'
        // arrivare come stringa/float/bool, e `config()->integer()` in quel caso
        // lancia dentro il prune schedulato invece di non cancellare. Anche un
        // intero enorme e' invalido: la soglia cade in un anno negativo che il
        // database non confronta, e il registro resterebbe oltre la retention
        // dichiarata in silenzio. 36500 giorni (100 anni) e' il tetto tecnico,
        // lo stesso di `config/retention.php` e di `LOG_RETENTION_DAYS`.
        if (! \is_int($retentionDays) || $retentionDays < 1 || $retentionDays > 36500) {
            return static::query()->whereRaw('1 = 0');
        }

        // La retention misura l'accesso (`login_at`), non la scrittura della
        // riga: una riga importata o scritta in ritardo, o con `created_at`
        // nullo, restava per sempre oltre i giorni dichiarati. Il logout non
        // ha `login_at`: li' vale `created_at`. Senza nessuna delle due date
        // l'eta' e' ignota e la riga resta: cancellarla non si annulla.
        //
        // Un `login_at` piu' di un giorno nel futuro con una riga vecchia
        // oltre la retention non e' un accesso: e' una data non credibile
        // (orologio sbagliato, import, scrittura manuale) che rendeva la
        // riga immortale, IP e user agent compresi (quarto giro,
        // module_quaeris_fila5#165). Li' vale l'eta' della riga. Una riga
        // recente con login nel futuro resta: puo' essere solo sfasamento
        // di orologio, e verra' misurata quando la riga invecchia.
        $cutoff = now()->subDays($retentionDays);

        // `logout_at` e' una data di evento come `login_at`, non di
        // scrittura (quinto giro, module_quaeris_fila5#165): una riga di
        // logout importata con solo `logout_at` vecchio (login e
        // created_at nulli, o created_at nel futuro) restava per sempre
        // oltre la retention, e una con login vecchio ma logout recente
        // veniva cancellata con la traccia del logout ancora dentro i
        // giorni dichiarati. La riga si cancella quando la data di evento
        // piu' recente presente e' oltre la soglia; senza nessuna data
        // resta, come prima.
        // Una data di evento piu' di un giorno nel futuro non e' credibile
        // ne' per il login ne' per il logout (sesto giro,
        // module_quaeris_fila5#165): un `logout_at` a due anni rendeva
        // immortale una riga con login vecchio, e con entrambe le date
        // future anche una riga vecchia restava oltre la retention. Le
        // date future si ignorano e vale la data credibile piu' recente
        // (o `created_at` se non ce n'e' nessuna); senza nessuna data la
        // riga resta, come prima. Un evento recente credibile trattiene
        // la riga anche se l'altro e' futuro o vecchio.
        // Anche `created_at` puo' essere non credibile (undicesimo giro
        // #165): senza eventi credibili, un `created_at` a due anni
        // rendeva immortale una riga il cui `updated_at` vecchio prova
        // che esisteva gia' oltre la retention. Il fallback vale solo
        // se credibile, e dietro di lui `updated_at` credibile; una
        // data credibile recente in qualunque fallback trattiene.
        $credibleUntil = now()->addDay();

        // Una data zero (`0000-00-00`, sentinella legacy) non e' un
        // evento antichissimo: e' eta' ignota, come il nullo. Senza il
        // pavimento credibile una riga recente con login zero-date
        // veniva cancellata dal prune (quindicesimo giro #165); con
        // la riga vecchia vale `created_at`, come per il nullo.
        // Pavimento dentro l'intervallo di TIMESTAMP (dal 1970): con
        // '1000-01-01' MySQL 8, nel WHERE, converte la costante fuori
        // intervallo nella data zero, e `login_at >= ?` diventa vero
        // proprio per la data zero (nel SELECT invece no). Un accesso
        // prima del 1970 non e' credibile comunque.
        $credibleFrom = '1970-01-02 00:00:00';

        return static::query()
            ->whereRaw(
                'COALESCE(CASE WHEN login_at >= ? AND login_at <= ? THEN login_at END, CASE WHEN logout_at >= ? AND logout_at <= ? THEN logout_at END, CASE WHEN created_at >= ? AND created_at <= ? THEN created_at END, CASE WHEN updated_at >= ? AND updated_at <= ? THEN updated_at END) < ?',
                [$credibleFrom, $credibleUntil, $credibleFrom, $credibleUntil, $credibleFrom, $credibleUntil, $credibleFrom, $credibleUntil, $cutoff],
            )
            ->where(static function (Builder $event) use ($cutoff, $credibleUntil): void {
                $event->where(static function (Builder $login) use ($cutoff, $credibleUntil): void {
                    $login->whereNull('login_at')
                        ->orWhere('login_at', '<', $cutoff)
                        ->orWhere('login_at', '>', $credibleUntil);
                })->where(static function (Builder $logout) use ($cutoff, $credibleUntil): void {
                    $logout->whereNull('logout_at')
                        ->orWhere('logout_at', '<', $cutoff)
                        ->orWhere('logout_at', '>', $credibleUntil);
                });
            });
    }

    /** @return array<string, string> */
    #[\Override]
    protected function casts(): array
    {
        return [
            'cleared_by_user' => 'boolean',
            'location' => 'array',
            'login_successful' => 'boolean',
            'login_at' => 'datetime',
            'logout_at' => 'datetime',
        ];
    }

    use AuthenticationLogRelationsTrait;
}

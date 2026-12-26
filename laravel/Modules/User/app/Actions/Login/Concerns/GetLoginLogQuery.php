<?php

declare(strict_types=1);

namespace Modules\User\Actions\Login\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;

use function Safe\preg_match;

/**
 * Risolve la sorgente dei log di autenticazione condivisa tra le action
 * di statistics e di history: modello configurabile, colonna timestamp
 * e timezone applicativa.
 *
 * La query nasce gia' ristretta al visualizzatore (REQ-27,
 * module_quaeris_fila5#165): super-admin tutto, utente con gestore i
 * propri accessi e quelli dei colleghi, senza gestore solo i propri,
 * nessun utente nessuna riga. Prima statistics e history contavano gli
 * accessi di tutti i gestori sulla dashboard, mentre risorsa ed elenco
 * recente erano filtrati: la stessa lettura in due versioni.
 */
trait GetLoginLogQuery
{
    /**
     * @return Builder<Model>
     */
    private function authenticationLogQuery(?UserContract $viewer = null): Builder
    {
        $modelClass = config(
            'user.login-monitoring.model',
            AuthenticationLog::class,
        );

        if (! is_string($modelClass)
            || ! is_subclass_of($modelClass, Model::class)) {
            throw new InvalidArgumentException(
                'Invalid login monitoring model.'
            );
        }

        $column = $this->loginLogColumn();

        $model = new $modelClass;

        return app(ScopeAuthenticationLogsToViewerAction::class)
            ->executeForResource($viewer, $model->newQuery())
            ->whereNotNull($column);
    }

    private function loginLogColumn(): string
    {
        $column = config(
            'user.login-monitoring.column',
            'login_at',
        );

        if (! is_string($column)
            || ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
            throw new InvalidArgumentException(
                'Invalid login monitoring column.'
            );
        }

        return $column;
    }

    /**
     * Il fuso in cui la colonna e' scritta e in cui «oggi» va letto.
     *
     * Le righe nascono con `now()`, cioe' naive nel fuso dell'applicazione:
     * assumere UTC di difetto spostava «oggi» di una o due ore e fra
     * mezzanotte e l'una locali gli accessi del giorno risultavano zero
     * (quarto giro, module_quaeris_fila5#165). Una configurazione esplicita
     * vale solo se e' un fuso vero; altrimenti si ricade sul fuso
     * applicativo, e in ultima istanza su UTC.
     */
    private function loginMonitoringTimezone(): string
    {
        foreach ([
            config('user.login-monitoring.timezone'),
            config('app.timezone'),
        ] as $timezone) {
            if (is_string($timezone) && $timezone !== ''
                && \in_array($timezone, \DateTimeZone::listIdentifiers(), true)) {
                return $timezone;
            }
        }

        return 'UTC';
    }
}

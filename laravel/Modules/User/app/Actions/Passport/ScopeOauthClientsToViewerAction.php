<?php

declare(strict_types=1);

namespace Modules\User\Actions\Passport;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\User\Models\User;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restringe i client OAuth a chi li guarda (tredicesimo giro
 * laraxot/module_quaeris_fila5#72, REQ-17).
 *
 * Il proprietario di un client Passport e' un morph
 * (`owner_type`/`owner_id`): restringere la lista sul solo `owner_id`,
 * come facevano le risorse, rendeva visibile a un utente il client di
 * un proprietario alieno (per esempio un gestore) il cui id coincideva
 * col suo, e un `user_id` legacy rimasto indietro dopo un cambio di
 * proprietario rendeva visibile il client altrui anche con owner
 * dichiarato. Qui `owner_id` vale solo con un `owner_type` utente
 * (alias morph e FQCN legacy, la stessa lista del registro accessi);
 * la forma legacy con solo `user_id` vale solo senza proprietario
 * dichiarato. Super-admin senza filtro, nessun principale nessuna
 * riga, come `ScopeRecordsToViewerAction`.
 */
final class ScopeOauthClientsToViewerAction
{
    use QueueableAction;

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query  query su `oauth_clients`
     * @return Builder<TModel>
     */
    public function execute(Builder $query, ?UserContract $viewer = null): Builder
    {
        $userIds = app(GetUserIdsVisibleToViewerAction::class)->execute($viewer);

        if ($userIds === null) {
            return $query;
        }

        if ($userIds === []) {
            return $query->whereRaw('1 = 0');
        }

        $table = $query->getModel()->getTable();

        return $query->where(static function (Builder $group) use ($table, $userIds): void {
            self::visibleClient($group, $table, $userIds);
        });
    }

    /**
     * Le righe `oauth_personal_access_clients` dei soli client visibili:
     * il salto sul client passa dalla stessa regola, non dal solo
     * `user_id` legacy del client.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function executeForPersonalAccessClients(Builder $query, ?UserContract $viewer = null): Builder
    {
        $userIds = app(GetUserIdsVisibleToViewerAction::class)->execute($viewer);

        if ($userIds === null) {
            return $query;
        }

        if ($userIds === []) {
            return $query->whereRaw('1 = 0');
        }

        $visibleClients = $query->getConnection()
            ->table('oauth_clients')
            ->select('id')
            ->where(static function (QueryBuilder $group) use ($userIds): void {
                self::visibleClient($group, 'oauth_clients', $userIds);
            });

        return $query->whereIn($query->getModel()->qualifyColumn('client_id'), $visibleClients);
    }

    /**
     * Il gruppo «client di chi guarda o di un suo collega»: proprietario
     * utente dichiarato, oppure forma legacy senza proprietario.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>|QueryBuilder  $group
     * @param  list<string>  $userIds
     */
    private static function visibleClient(Builder|QueryBuilder $group, string $table, array $userIds): void
    {
        $ownerTypes = ScopeAuthenticationLogsToViewerAction::authenticatableTypes(new User);

        $group
            ->where(static function (Builder|QueryBuilder $owned) use ($table, $userIds, $ownerTypes): void {
                $owned->whereIn($table.'.owner_type', $ownerTypes)
                    ->whereIn($table.'.owner_id', $userIds);
            })
            ->orWhere(static function (Builder|QueryBuilder $legacy) use ($table, $userIds): void {
                $legacy->where(static function (Builder|QueryBuilder $noOwner) use ($table): void {
                    $noOwner->whereNull($table.'.owner_type')
                        ->orWhere($table.'.owner_type', '');
                })
                    ->where(static function (Builder|QueryBuilder $noOwnerId) use ($table): void {
                        $noOwnerId->whereNull($table.'.owner_id')
                            ->orWhere($table.'.owner_id', '');
                    })
                    ->whereIn($table.'.user_id', $userIds);
            });
    }
}

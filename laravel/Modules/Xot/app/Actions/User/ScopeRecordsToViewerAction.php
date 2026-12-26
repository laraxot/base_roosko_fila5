<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\User;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Restringe le righe di una risorsa a chi la guarda
 * (laraxot/module_quaeris_fila5#163, #72, REQ-17/18).
 *
 * I pannelli di modulo senza tenancy (User, Job, Notify, Gdpr) si aprono ai
 * ruoli `{modulo}::admin` e `{modulo}::operator`, e il primo bypassa le
 * policy da `XotBasePolicy::before()`: senza questa restrizione sulla query
 * un admin di modulo legato a un gestore elencava le righe di tutti gli
 * altri, e la lista stessa e' il dato (utenti, token, export, contatti).
 *
 * La regola su chi vede chi non e' copiata qui: la decide
 * `GetUserIdsVisibleToViewerAction` (`null` super-admin senza filtro, `[]`
 * nessuna riga, altrimenti se stesso e i colleghi dei suoi gestori) e, per
 * le colonne gestore, il suo `tenantIds()`. Qui si traduce solo in un gruppo
 * `OR` sulle colonne dichiarate, qualificate dal modello perche' le query
 * delle risorse possono unire altre tabelle.
 *
 * Alcune righe non portano il proprietario: lo raggiungono da una tabella
 * vicina sulla stessa connessione (le righe scartate dal loro import, i
 * contatti di rilevazione dalla rilevazione, i refresh token dal token).
 * `relatedOwner` dichiara quel salto in una sottoquery, senza join che
 * duplicherebbe le righe. La tabella vicina puo' appartenere a un modulo che
 * il progetto non installa (`survey_pdfs` esiste solo con Quaeris): senza di
 * essa il proprietario non e' dimostrabile, quindi nessuna riga.
 */
final class ScopeRecordsToViewerAction
{
    use QueueableAction;

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $userIdColumns  colonne (non qualificate) che portano l'id dell'utente proprietario o interessato
     * @param  list<string>  $tenantIdColumns  colonne (non qualificate) che portano l'id del gestore
     * @param  array{foreign_key: string, table: string, key: string, owner_column: string, owner: 'user'|'tenant'}|null  $relatedOwner
     * @return Builder<TModel>
     */
    public function execute(
        Builder $query,
        array $userIdColumns = [],
        array $tenantIdColumns = [],
        ?array $relatedOwner = null,
        ?UserContract $viewer = null,
    ): Builder {
        $visible = app(GetUserIdsVisibleToViewerAction::class);
        $userIds = $visible->execute($viewer);

        if ($userIds === null) {
            return $query;
        }

        $tenantIds = [];
        if ($tenantIdColumns !== [] || ($relatedOwner['owner'] ?? null) === 'tenant') {
            $tenantIds = $visible->tenantIds($viewer) ?? [];
        }

        $hasCriteria = ($userIds !== [] && $userIdColumns !== [])
            || ($tenantIds !== [] && $tenantIdColumns !== [])
            || ($relatedOwner !== null
                && ($relatedOwner['owner'] === 'tenant' ? $tenantIds : $userIds) !== []);

        if (! $hasCriteria) {
            // `1 = 0`, non una `whereIn([])`: su alcuni driver e' vera.
            return $query->whereRaw('1 = 0');
        }

        $model = $query->getModel();
        $criteria = [];

        foreach ($userIdColumns as $column) {
            if ($userIds !== [] && self::isIdentifier($column)) {
                $criteria[] = [$model->qualifyColumn($column), $userIds];
            }
        }

        foreach ($tenantIdColumns as $column) {
            if ($tenantIds !== [] && self::isIdentifier($column)) {
                $criteria[] = [$model->qualifyColumn($column), $tenantIds];
            }
        }

        if ($relatedOwner !== null) {
            $ownerIds = $relatedOwner['owner'] === 'tenant' ? $tenantIds : $userIds;
            if ($ownerIds !== [] && self::isRelatedOwner($relatedOwner) && self::ownerTableExists($model, $relatedOwner['table'])) {
                $criteria[] = [
                    $model->qualifyColumn($relatedOwner['foreign_key']),
                    $query->getConnection()
                        ->table($relatedOwner['table'])
                        ->select($relatedOwner['key'])
                        ->whereIn($relatedOwner['owner_column'], $ownerIds),
                ];
            }
        }

        if ($criteria === []) {
            // `1 = 0`, non una `whereIn([])`: su alcuni driver e' vera.
            return $query->whereRaw('1 = 0');
        }

        return $query->where(static function (Builder $group) use ($criteria): void {
            foreach ($criteria as [$column, $values]) {
                $group->orWhereIn($column, $values);
            }
        });
    }

    private static function ownerTableExists(Model $model, string $table): bool
    {
        return Schema::connection($model->getConnectionName())->hasTable($table);
    }

    private static function isIdentifier(string $identifier): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier) === 1;
    }

    /**
     * @param  array{foreign_key: string, table: string, key: string, owner_column: string, owner: 'user'|'tenant'}  $relatedOwner
     */
    private static function isRelatedOwner(array $relatedOwner): bool
    {
        foreach (['foreign_key', 'table', 'key', 'owner_column'] as $field) {
            if (! self::isIdentifier($relatedOwner[$field])) {
                return false;
            }
        }

        return true;
    }
}

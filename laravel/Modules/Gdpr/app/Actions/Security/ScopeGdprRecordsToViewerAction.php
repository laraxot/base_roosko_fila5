<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions\Security;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Restringe le righe Gdpr a chi le guarda (module_quaeris_fila5#163, #72,
 * REQ-17): il pannello `gdpr::admin` non ha tenancy, le tabelle non hanno la
 * colonna del gestore e l'interessato si riconosce dall'id utente
 * (`consents.subject_id`/`user_id`, `gdpr_events.subject_id`,
 * `profiles.user_id`, come li scrivono le Action di consenso). Senza questa
 * restrizione chi apre il pannello con `gdpr::admin` o `gdpr::operator`
 * leggeva consensi con IP e user agent, eventi e anagrafiche (nome, email,
 * telefono, indirizzo, codice fiscale, partita IVA) di ogni gestore.
 *
 * La regola su chi vede chi non e' copiata qui: la decide
 * `GetUserIdsVisibleToViewerAction` (`null` super-admin senza filtro, `[]`
 * nessuna riga, altrimenti se stesso e i colleghi dei suoi gestori). Qui si
 * traduce solo in un gruppo `OR` sulle colonne dichiarate, qualificate col
 * nome tabella perche' le query delle risorse possono unire altre tabelle.
 * `TreatmentResource` resta fuori: catalogo dei trattamenti, nessun
 * interessato.
 */
final class ScopeGdprRecordsToViewerAction
{
    use QueueableAction;

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $userIdColumns  colonne (non qualificate) che portano l'id dell'interessato
     * @return Builder<TModel>
     */
    public function execute(Builder $query, array $userIdColumns, ?UserContract $viewer = null): Builder
    {
        // La traduzione in condizione vive in un posto solo, condivisa coi
        // pannelli User/Job/Notify (quarto giro #163/#72): qui resta il nome
        // Gdpr e le colonne dell'interessato dichiarate dalle risorse.
        return app(ScopeRecordsToViewerAction::class)
            ->execute($query, userIdColumns: $userIdColumns, viewer: $viewer);
    }
}

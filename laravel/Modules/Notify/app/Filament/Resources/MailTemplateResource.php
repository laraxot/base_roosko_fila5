<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\Schema;
use Modules\Lang\Filament\Resources\LangBaseResource;
use Modules\Notify\Models\MailTemplate;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;

class MailTemplateResource extends LangBaseResource
{
    // Niente scoping tenant di Filament (il modello non ha relazione
    // `customer` diretta): la segregazione la fa getEloquentQuery().
    protected static bool $isScopedToTenant = false;

    protected static ?string $model = MailTemplate::class;

    /**
     * Solo i template dei survey dei gestori di chi guarda (sesto giro
     * laraxot/module_quaeris_fila5#72, REQ-17): il pannello Notify non
     * ha tenancy e `notify::admin` bypassa le policy, quindi la lista
     * elencava oggetto e corpo dei template invito/sollecito di tutti
     * i gestori. `mail_templates` non ha FK: il legame e' lo slug
     * `survey-pdf-<id>-*` (convenzione SurveyPdf), quindi la
     * restrizione e' un EXISTS su `survey_pdfs` dei propri gestori
     * con il prefisso esatto (trattino dopo l'id: il survey 4 non
     * eredita i template del 40, e uno slug imitato senza id vero
     * non passa). Template generici/di sistema: solo super-admin,
     * fail-closed come gli extra di sistema.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $visible = app(GetUserIdsVisibleToViewerAction::class);

        if ($visible->execute() === null) {
            return $query;
        }

        $tenantIds = $visible->tenantIds() ?? [];
        // Senza Quaeris la tabella non esiste: proprietario non dimostrabile, nessuna riga.
        if ($tenantIds === [] || ! Schema::connection($query->getModel()->getConnectionName())->hasTable('survey_pdfs')) {
            return $query->whereRaw('1 = 0');
        }

        $driver = config('database.connections.'.$query->getModel()->getConnectionName().'.driver');
        $slugPrefix = \in_array($driver, ['mysql', 'mariadb'], true)
            ? "CONCAT('survey-pdf-', survey_pdfs.id, '-%')"
            : "'survey-pdf-' || survey_pdfs.id || '-%'";

        return $query->whereExists(static function (QueryBuilder $exists) use ($tenantIds, $slugPrefix): void {
            $exists->selectRaw('1')
                ->from('survey_pdfs')
                ->whereIn('survey_pdfs.customer_id', $tenantIds)
                ->whereRaw('mail_templates.slug LIKE '.$slugPrefix);
        });
    }
}

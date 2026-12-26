<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Models\NotifyTheme;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class NotifyThemeResource extends XotBaseResource
{
    // Niente scoping tenant di Filament (il modello non ha relazione
    // `customer` diretta): la segregazione la fa getEloquentQuery().
    protected static bool $isScopedToTenant = false;

    protected static ?string $model = NotifyTheme::class;

    /**
     * Solo i temi dei survey dei gestori di chi guarda (sesto giro
     * laraxot/module_quaeris_fila5#72, REQ-17): il pannello Notify non
     * ha tenancy e `notify::admin` bypassa le policy, quindi la lista
     * elencava oggetto e corpo dei temi di tutti i gestori. Il
     * proprietario si raggiunge da `survey_pdfs` in sottoquery (stesso
     * salto di Notify ContactResource), con `post_type` vincolato al
     * survey (alias morph o FQCN legacy) cosi' un tema attaccato ad
     * altro non eredita la visibilita' di un survey omonimo per id.
     * Temi senza survey: solo super-admin, fail-closed.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (app(GetUserIdsVisibleToViewerAction::class)->execute() === null) {
            return $query;
        }

        return app(ScopeRecordsToViewerAction::class)->execute(
            $query->whereIn('post_type', ['survey_pdf', 'Modules\\Quaeris\\Models\\SurveyPdf']),
            relatedOwner: [
                'foreign_key' => 'post_id',
                'table' => 'survey_pdfs',
                'key' => 'id',
                'owner_column' => 'customer_id',
                'owner' => 'tenant',
            ],
        );
    }

    /**
     * @return array<string, string>
     */
    public static function fieldOptions(string $field): array
    {
        return match ($field) {
            'lang' => [
                'it' => 'Italiano',
                'en' => 'English'],
            'type' => [
                'email' => 'Email',
                'sms' => 'SMS',
                'push' => 'Push Notification'],
            'post_type' => [
                'page' => 'Page',
                'post' => 'Post',
                'product' => 'Product'],
            default => [],
        };
    }
}

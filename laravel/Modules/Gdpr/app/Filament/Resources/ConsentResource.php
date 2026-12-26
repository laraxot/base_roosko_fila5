<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources;

use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Gdpr\Actions\Security\ScopeGdprRecordsToViewerAction;
use Modules\Gdpr\Filament\Resources\ConsentResource\Pages\CreateConsent;
use Modules\Gdpr\Filament\Resources\ConsentResource\Pages\EditConsent;
use Modules\Gdpr\Filament\Resources\ConsentResource\Pages\ListConsents;
use Modules\Gdpr\Models\Consent;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ConsentResource extends XotBaseResource
{
    protected static ?string $model = Consent::class;

    /**
     * @return array<int|string, TextColumn>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->searchable(),
            TextColumn::make('treatment.name')->searchable(),
            'subject_id' => TextColumn::make('subject_id')->searchable(),
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListConsents::route('/'),
            'create' => CreateConsent::route('/create'),
            'edit' => EditConsent::route('/{record}/edit'),
        ];
    }

    /**
     * Il consenso porta l'indirizzo IP e lo user agent di chi l'ha prestato: dato di dettaglio di
     * un interessato, e la tabella non ha colonna di gestore. Senza questo filtro il pannello del
     * modulo — che non ha tenancy — mostrava i consensi di ogni gestore (art. 8.1 lettera c,
     * laraxot/module_quaeris_fila5#163).
     *
     * Due colonne perche' due strade scrivono la riga: le action di registrazione valorizzano sia
     * `subject_id` sia `user_id`, la relazione morph di `HasGdpr` solo `user_id`.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeGdprRecordsToViewerAction::class)
            ->execute(parent::getEloquentQuery(), ['subject_id', 'user_id']);
    }
}

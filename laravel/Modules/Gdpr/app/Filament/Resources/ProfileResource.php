<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Gdpr\Actions\Security\ScopeGdprRecordsToViewerAction;
use Modules\Gdpr\Filament\Resources\ProfileResource\Pages\CreateProfile;
use Modules\Gdpr\Filament\Resources\ProfileResource\Pages\EditProfile;
use Modules\Gdpr\Filament\Resources\ProfileResource\Pages\ListProfiles;
use Modules\Gdpr\Models\Profile;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ProfileResource extends XotBaseResource
{
    protected static ?string $model = Profile::class;

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => ListProfiles::route('/'),
            'create' => CreateProfile::route('/create'),
            'edit' => EditProfile::route('/{record}/edit'),
        ];
    }

    /**
     * L'anagrafica e' il dato di dettaglio piu' pesante del modulo: nome, cognome, email, telefono,
     * indirizzo, codice fiscale e partita IVA. La tabella non ha colonna di gestore e il pannello
     * del modulo non ha tenancy: chi aveva il ruolo del pannello leggeva l'anagrafica del personale
     * di ogni gestore (art. 8.1 lettera c, laraxot/module_quaeris_fila5#163, #72).
     *
     * Il legame con l'utente e' `user_id`; un'anagrafica che non nomina nessun utente resta
     * illeggibile a chi non e' super-admin, per chiusura voluta.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeGdprRecordsToViewerAction::class)
            ->execute(parent::getEloquentQuery(), ['user_id']);
    }
}

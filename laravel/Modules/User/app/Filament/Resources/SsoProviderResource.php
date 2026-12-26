<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\RelationManagers\RelationManager;
use Modules\User\Filament\Resources\SsoProviderResource\Pages;
use Modules\User\Filament\Resources\SsoProviderResource\RelationManagers\UsersRelationManager;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Duplicato storico della Resource nel cluster Socialite, RITIRATO (module_quaeris_fila5#121).
 *
 * La UI operativa e' `Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource`.
 * Questa non si apre piu': `canAccess()` e' falso, quindi le quattro pagine rispondono 403, la
 * Resource sparisce da navigazione e ricerca globale, e non c'e' una seconda schermata che si
 * discosta dalla prima. Le classi restano nel modulo perche' sono superficie condivisa (ADR
 * `Quaeris/docs/adr/0249-module-shared-surface-no-orphan-delete.md`): la cancellazione e' una story
 * a parte, dopo il periodo di grazia. Vedi `docs/stories/0335-sso-mapping-per-dominio-e-resource-duplicata.story.md`.
 *
 * @deprecated usare `Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource`
 */
class SsoProviderResource extends XotBaseResource
{
    protected static ?string $model = SsoProvider::class;

    protected static bool $shouldRegisterNavigation = false;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    #[\Override]
    public static function canAccess(): bool
    {
        return false;
    }

    /**
     * @return array<string, class-string<RelationManager>>
     */
    #[\Override]
    public static function getRelations(): array
    {
        return [
            'users' => UsersRelationManager::class,
        ];
    }

    /**
     * @return array<string, PageRegistration>
     */
    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSsoProviders::route('/'),
            'create' => Pages\CreateSsoProvider::route('/create'),
            'view' => Pages\ViewSsoProvider::route('/{record}'),
            'edit' => Pages\EditSsoProvider::route('/{record}/edit'),
        ];
    }
}

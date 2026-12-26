<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\SsoProviderResource\Pages;

use Modules\User\Filament\Resources\SsoProviderResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

/**
 * Classe della Resource SSO in radice, ritirata (module_quaeris_fila5#121).
 *
 * Punta alla Resource in radice e non a quella del cluster Socialite: cosi' il controllo d'accesso
 * (`getResource()::canAccess()`) resta quello della Resource ritirata e le route in radice rispondono 403.
 * Il riferimento sta nel corpo di una classe deprecata, quindi non conta come uso di classe deprecata.
 *
 * @deprecated usare le classi sotto `Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource`
 */
class CreateSsoProvider extends XotBaseCreateRecord
{
    protected static string $resource = SsoProviderResource::class;
}

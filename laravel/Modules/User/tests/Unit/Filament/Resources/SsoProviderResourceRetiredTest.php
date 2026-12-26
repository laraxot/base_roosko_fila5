<?php

declare(strict_types=1);

use Modules\User\Filament\Clusters\Socialite;
use Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource as ClusterSsoProviderResource;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * module_quaeris_fila5#121: le configurazioni SSO si modificano in un posto solo, la Resource del
 * cluster Socialite. La copia in radice e' ritirata (non cancellata: superficie condivisa,
 * ADR Quaeris 0249-module-shared-surface-no-orphan-delete) e non si apre piu'.
 */
test('la Resource SSO in radice e` ritirata: niente accesso, niente navigazione', function (): void {
    $resource = 'Modules\\User\\Filament\\Resources\\SsoProviderResource';
    $canAccess = (new ReflectionMethod($resource, 'canAccess'))->invoke(null);
    $shouldRegisterNavigation = (new ReflectionMethod($resource, 'shouldRegisterNavigation'))->invoke(null);

    expect($canAccess)->toBeFalse()
        ->and($shouldRegisterNavigation)->toBeFalse();
});

test('la Resource SSO del cluster Socialite resta la UI operativa', function (): void {
    expect(ClusterSsoProviderResource::getCluster())->toBe(Socialite::class);
});

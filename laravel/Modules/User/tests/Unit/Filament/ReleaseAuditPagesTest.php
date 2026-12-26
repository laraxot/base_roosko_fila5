<?php

declare(strict_types=1);

use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Filament\Resources\ClientResource;
use Modules\User\Filament\Resources\ProfileResource;
use Modules\User\Models\OauthDeviceCode;
use Modules\User\Models\TenantUser;
use Modules\User\Tests\TestCase;
use Modules\Xot\Datas\XotData;
use PHPUnit\Framework\Assert;
use Webmozart\Assert\Assert as WebmozartAssert;

uses(TestCase::class);

/*
 * Pagine del pannello User che andavano in errore (audit di rilascio, issue #244).
 */

it('gives ProfileResource pages that belong to ProfileResource, not to the abstract base', function (): void {
    foreach (ProfileResource::getPages() as $name => $registration) {
        $page = $registration->getPage();
        Assert::assertSame(ProfileResource::class, $page::getResource(), "pagina {$name}");
    }
    Assert::assertSame(['index', 'create', 'edit'], array_keys(ProfileResource::getPages()));
});

it('declares the tenant and user relations used by the tenant-user form', function (): void {
    $row = new TenantUser;

    Assert::assertInstanceOf(BelongsTo::class, $row->tenant());
    Assert::assertSame(XotData::make()->getTenantClass(), $row->tenant()->getRelated()::class);
    Assert::assertSame('tenant_id', $row->tenant()->getForeignKeyName());
    Assert::assertSame(XotData::make()->getUserClass(), $row->user()->getRelated()::class);
});

it('keeps OAuth device codes on the user connection like the other OAuth models', function (): void {
    Assert::assertSame('user', (new OauthDeviceCode)->getConnectionName());
});

it('registers the create route before the record route', function (string $resource): void {
    WebmozartAssert::isAOf($resource, Resource::class);
    $keys = array_keys($resource::getPages());
    Assert::assertLessThan(array_search('view', $keys, true), array_search('create', $keys, true));
})->with([ClientResource::class, OauthClientResource::class]);

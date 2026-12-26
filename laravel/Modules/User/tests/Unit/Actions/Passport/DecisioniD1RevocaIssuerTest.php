<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\User\Actions\Passport\RevokeClientAction;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Decisione D1 #157: revoca issuer sempre totale (client + access +
 * refresh), anche con flag false, idempotente.
 */
uses(TestCase::class);

beforeEach(function (): void {
    config(['passport.connection' => 'user']);
    if (! Schema::connection('user')->hasTable('oauth_clients')) {
        skipUserTest('oauth_clients table missing on user connection.');
    }
});

test('D1 #157: revoca totale access e refresh, seconda revoca idempotente', function (): void {
    $clientId = (string) Str::uuid();
    $tokenId = (string) Str::uuid();
    DB::connection('user')->table('oauth_clients')->insert([
        'id' => $clientId, 'user_id' => null, 'name' => 'Issuer D1', 'secret' => 'secret',
        'provider' => 'users', 'redirect' => 'https://example.test/d1', 'redirect_uris' => '[]',
        'grant_types' => '[]', 'personal_access_client' => 0, 'password_client' => 0,
        'revoked' => 0, 'created_at' => now(), 'updated_at' => now(),
    ]);
    DB::connection('user')->table('oauth_access_tokens')->insert([
        'id' => $tokenId, 'user_id' => null, 'client_id' => $clientId, 'name' => 'd1',
        'scopes' => '[]', 'revoked' => 0, 'created_at' => now(), 'updated_at' => now(),
        'expires_at' => now()->addDay(),
    ]);
    DB::connection('user')->table('oauth_refresh_tokens')->insert([
        'id' => (string) Str::uuid(), 'access_token_id' => $tokenId,
        'revoked' => 0, 'expires_at' => now()->addDays(30),
    ]);

    $action = app(RevokeClientAction::class);
    Assert::assertTrue($action->execute($clientId, false));
    Assert::assertSame(1, DB::connection('user')->table('oauth_clients')->where('id', $clientId)->value('revoked'));
    Assert::assertSame(1, DB::connection('user')->table('oauth_access_tokens')->where('id', $tokenId)->value('revoked'));
    Assert::assertSame(1, DB::connection('user')->table('oauth_refresh_tokens')->where('access_token_id', $tokenId)->value('revoked'));
    Assert::assertTrue($action->execute($clientId, false));
});

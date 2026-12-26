<?php

declare(strict_types=1);

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\OauthRefreshToken;
use Modules\User\Models\OauthToken;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * QA avversaria sesto giro #84/#76: il reset MFA revoca gli accessi gia'
 * concessi (quinto giro), il reset della password no. Chi recupera
 * l'account perche' la password e' compromessa cambiava la password ma
 * un token Passport gia' emesso (o una sessione su database di un altro
 * dispositivo) restava un ingresso valido: la recovery non chiudeva
 * l'attaccante fuori. L'evento `PasswordReset` e' emesso da tutti i
 * flussi di reset (pannello Filament, widget, Volt, profilo): il
 * listener deve revocare token, refresh, remember e sessioni database
 * degli altri dispositivi, tenendo la sessione corrente.
 */

beforeEach(function (): void {
    config(['activitylog.enabled' => false]);
});

test('il reset password revoca token Passport, refresh, remember e sessioni altrui', function (): void {
    $oldRememberToken = Str::random(20);
    $user = UserFactory::new()->createOne([
        'email' => 'pwd-reset.'.uniqid().'@example.com',
        'remember_token' => $oldRememberToken,
    ]);
    $other = UserFactory::new()->createOne();
    $clientId = (string) Str::uuid();

    $tokenId = Str::random(80);
    OauthToken::query()->forceCreate([
        'id' => $tokenId,
        'user_id' => $user->getKey(),
        'client_id' => $clientId,
        'name' => 'test',
        'scopes' => [],
        'revoked' => false,
        'expires_at' => now()->addDay(),
    ]);
    $refreshId = Str::random(80);
    OauthRefreshToken::query()->forceCreate([
        'id' => $refreshId,
        'access_token_id' => $tokenId,
        'revoked' => false,
        'expires_at' => now()->addDays(30),
    ]);
    $otherTokenId = Str::random(80);
    OauthToken::query()->forceCreate([
        'id' => $otherTokenId,
        'user_id' => $other->getKey(),
        'client_id' => $clientId,
        'name' => 'test',
        'scopes' => [],
        'revoked' => false,
        'expires_at' => now()->addDay(),
    ]);

    $sessionsTable = config('session.table', 'sessions');
    $hasSessions = is_string($sessionsTable) && Schema::hasTable($sessionsTable)
        && Schema::hasColumn($sessionsTable, 'user_id');
    $currentSessionId = Str::random(40);
    if ($hasSessions) {
        config(['session.driver' => 'database']);
        session()->setId($currentSessionId);
        foreach ([$currentSessionId, Str::random(40)] as $sessionId) {
            DB::table($sessionsTable)->insert([
                'id' => $sessionId,
                'user_id' => $user->getKey(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'test',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ]);
        }
    }

    event(new PasswordReset($user));

    Assert::assertTrue((bool) OauthToken::query()->findOrFail($tokenId)->revoked);
    Assert::assertTrue((bool) OauthRefreshToken::query()->findOrFail($refreshId)->revoked);
    Assert::assertFalse((bool) OauthToken::query()->findOrFail($otherTokenId)->revoked);
    Assert::assertNotSame($oldRememberToken, $user->fresh()?->remember_token);

    if ($hasSessions) {
        $remaining = DB::table($sessionsTable)->where('user_id', $user->getKey())->pluck('id')->all();
        Assert::assertSame([$currentSessionId], $remaining);
    }
});

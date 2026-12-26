<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * module_quaeris_fila5#110: ogni cambio di `is_active` finisce nell'audit (chi gestisce
 * l'utente e' l'autenticato del momento, qui nullo) e la disattivazione revoca token e
 * cookie "ricordami" (`BaseUser::booted()` -> LogUserActivationChangeAction +
 * RevokeUserAccessAction). Schema sqlite di test: si salta se le tabelle non ci sono,
 * come gli altri test di questo modulo.
 */

uses(TestCase::class);

beforeEach(function (): void {
    if (! userTableExists('activity_log') || ! userTableExists('oauth_access_tokens')) {
        pestSkip('activity_log/oauth tables missing on sqlite test database.');
    }
});

test('issue110: deactivation is audited and reactivation is audited too', function (): void {
    $user = UserFactory::new()->createOne(['is_active' => true, 'is_otp' => false]);

    $before = DB::connection('user')->table('activity_log')->count();

    $user->update(['is_active' => false]);

    Assert::assertSame($before + 1, DB::connection('user')->table('activity_log')->count());

    $row = DB::connection('user')->table('activity_log')->orderByDesc('id')->first();
    Assert::assertNotNull($row);
    Assert::assertSame('deactivated', $row->event);
    Assert::assertSame('User account deactivated', $row->description);

    $user->update(['is_active' => true]);

    $row = DB::connection('user')->table('activity_log')->orderByDesc('id')->first();
    Assert::assertNotNull($row);
    Assert::assertSame('activated', $row->event);
    Assert::assertSame('User account activated', $row->description);
});

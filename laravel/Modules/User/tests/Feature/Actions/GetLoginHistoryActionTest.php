<?php

declare(strict_types=1);

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Modules\User\Actions\Login\GetLoginHistoryAction;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * I timestamp sono naive nel fuso applicativo, come li scrive `now()`:
 * i casi usano CarbonImmutable::now() senza fuso esplicito, non UTC.
 * Assumere UTC spostava i bucket di una o due ore (quarto giro #165).
 *
 * La serie e' ristretta al visualizzatore (REQ-27, module_quaeris_fila5#165):
 * questi casi misurano la serie globale, quindi il viewer e' super-admin.
 * L'isolamento per gestore e' provato in Quaeris Issue165*Test.
 */
function loginHistorySuperAdmin(): UserContract
{
    $viewer = Mockery::mock(UserContract::class);
    $viewer->shouldReceive('hasRole')->with('super-admin')->andReturn(true);
    Assert::isInstanceOf($viewer, UserContract::class);

    return $viewer;
}

beforeEach(function (): void {
    TestCase::skipUnlessUserTable('authentication_logs');
});

/**
 * @param  array{login_at?: string, login_successful?: bool}  $overrides
 */
function insertAuthLoginLog(array $overrides = []): void
{
    DB::connection('user')->table('authentication_logs')->insert([
        'authenticatable_type' => 'user',
        'authenticatable_id' => 1,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'pest',
        'login_at' => $overrides['login_at'] ?? CarbonImmutable::now()->toDateTimeString(),
        'login_successful' => $overrides['login_successful'] ?? true,
        'logout_at' => null,
        'cleared_by_user' => false,
        'location' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

/**
 * Differenza bucket-per-bucket tra due serie allineate: isola i
 * contributi del test dal dato pre-esistente in authentication_logs.
 *
 * @param  array{labels: list<string>, data: list<int>}  $before
 * @param  array{labels: list<string>, data: list<int>}  $after
 * @return list<int>
 */
function seriesDiff(array $before, array $after): array
{
    expect($before['labels'])->toBe($after['labels']);

    return array_map(
        static fn (int $a, int $b): int => $b - $a,
        $before['data'],
        $after['data'],
    );
}

test('day granularity counts every login attempt and zero-fills gaps', function (): void {
    // Ora congelata a mezzogiorno: nelle prime tre ore del giorno
    // `subHours(3)` cade nel bucket di ieri e il caso dipendeva
    // dall'orologio di chi lo eseguiva (quarto giro #165).
    $frozen = CarbonImmutable::now()->startOfDay()->addHours(12);
    CarbonImmutable::setTestNow($frozen);
    Carbon::setTestNow($frozen);

    try {
        $action = app(GetLoginHistoryAction::class);
        $today = CarbonImmutable::now()->startOfDay();
        $twoDaysAgo = $today->subDays(2);

        $before = $action->execute($twoDaysAgo, 'day', loginHistorySuperAdmin());

        $now = CarbonImmutable::now();

        insertAuthLoginLog(['login_at' => $twoDaysAgo->addHours(10)->toDateTimeString()]);
        insertAuthLoginLog(['login_at' => $now->subHours(3)->toDateTimeString()]);
        insertAuthLoginLog(['login_at' => $now->subHour()->toDateTimeString()]);
        insertAuthLoginLog([
            'login_at' => $now->subMinutes(10)->toDateTimeString(),
            'login_successful' => false,
        ]);

        $after = $action->execute($twoDaysAgo, 'day', loginHistorySuperAdmin());

        expect(seriesDiff($before, $after))->toBe([1, 0, 3]);
    } finally {
        CarbonImmutable::setTestNow();
        Carbon::setTestNow();
    }
});

test('month granularity groups logins by month', function (): void {
    $action = app(GetLoginHistoryAction::class);
    $now = CarbonImmutable::now();
    $since = $now->subMonths(2);
    $lastMonth = $now->subMonth()->startOfMonth()->addDays(3);

    $before = $action->execute($since, 'month', loginHistorySuperAdmin());

    insertAuthLoginLog(['login_at' => $lastMonth->toDateTimeString()]);
    insertAuthLoginLog(['login_at' => $lastMonth->addHour()->toDateTimeString()]);
    insertAuthLoginLog(['login_at' => $now->toDateTimeString()]);

    $after = $action->execute($since, 'month', loginHistorySuperAdmin());

    expect(seriesDiff($before, $after))->toBe([0, 2, 1]);
});

test('null since resolves the oldest login', function (): void {
    $action = app(GetLoginHistoryAction::class);
    $old = CarbonImmutable::now()->subDays(10)->startOfDay()->addHours(8);

    insertAuthLoginLog(['login_at' => $old->toDateTimeString()]);

    $result = $action->execute(null, 'month', loginHistorySuperAdmin());

    $index = array_search($old->format('m/Y'), $result['labels'], true);

    if ($index === false) {
        throw new RuntimeException('Month bucket label not found in history labels.');
    }

    expect($result['data'][$index])->toBeGreaterThanOrEqual(1);
});

test('series total matches every authentication log row in range', function (): void {
    $since = CarbonImmutable::now()->subYear();
    $action = app(GetLoginHistoryAction::class);

    insertAuthLoginLog([
        'login_at' => CarbonImmutable::now()->subDays(3)->toDateTimeString(),
    ]);
    insertAuthLoginLog([
        'login_at' => CarbonImmutable::now()->subDays(2)->toDateTimeString(),
        'login_successful' => false,
    ]);

    $result = $action->execute($since, 'month', loginHistorySuperAdmin());

    $expected = DB::connection('user')->table('authentication_logs')
        ->whereNotNull('login_at')
        ->where('login_at', '>=', $since->toDateTimeString())
        ->where('login_at', '<=', CarbonImmutable::now()->toDateTimeString())
        ->count();

    expect($result['labels'])->toHaveCount(count($result['data']))
        ->and(array_sum($result['data']))->toBe($expected);
});

test('invalid granularity throws', function (): void {
    app(GetLoginHistoryAction::class)->execute(null, 'week');
})->throws(InvalidArgumentException::class);

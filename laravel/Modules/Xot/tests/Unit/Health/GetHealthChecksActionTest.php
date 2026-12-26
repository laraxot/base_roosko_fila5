<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Laravel\Horizon\Horizon;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\FlareErrorOccurrenceCountCheck;
use Spatie\Health\Checks\Checks\HorizonCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Checks\Checks\RedisCheck;
use Spatie\Health\Checks\Checks\RedisMemoryUsageCheck;
use Spatie\Health\Checks\Checks\ScheduleCheck;

uses(TestCase::class);

/*
 * module_quaeris_fila5#167 (REQ-29): `/health` restava a 503 per sempre perche' il registro dei
 * controlli includeva Horizon e Redis, che l'applicazione non installa e non usa, e il controllo di
 * Flare, che interrogava un servizio esterno con un token vuoto. Ogni controllo ora c'e' solo se la
 * cosa che controlla c'e'.
 */

beforeEach(function (): void {
    config([
        'cache.default' => 'database',
        'queue.default' => 'database',
        'session.driver' => 'file',
        'health.flare.project_id' => null,
        'health.flare.api_token' => null,
    ]);
});

/**
 * @return list<class-string<Check>>
 */
function healthRegisteredCheckClasses(): array
{
    return array_values(array_map(
        static fn (Check $check): string => $check::class,
        app(GetHealthChecksAction::class)->execute(),
    ));
}

test('senza Redis in uso non registra ne\' Redis ne\' Horizon', function (): void {
    $classes = healthRegisteredCheckClasses();

    expect($classes)->not->toContain(RedisCheck::class)
        ->and($classes)->not->toContain(RedisMemoryUsageCheck::class)
        ->and($classes)->not->toContain(HorizonCheck::class);
});

test('i controlli che non dipendono da Redis ci sono sempre', function (): void {
    $classes = healthRegisteredCheckClasses();

    expect($classes)->toContain(DatabaseCheck::class)
        ->and($classes)->toContain(QueueCheck::class);
});

test('con la coda sync il controllo coda non c\'e\': nessun worker puo\' dare il battito', function (): void {
    config(['queue.default' => 'sync']);

    expect(healthRegisteredCheckClasses())->not->toContain(QueueCheck::class);
});

test('in local/testing il controllo scheduler non c\'e\', fuori si\'', function (): void {
    // L'ambiente di test e' `testing`: nessuno fa girare schedule:run da cron.
    expect(healthRegisteredCheckClasses())->not->toContain(ScheduleCheck::class);

    app()->detectEnvironment(static fn (): string => 'production');

    expect(healthRegisteredCheckClasses())->toContain(ScheduleCheck::class);
});

test('con Redis come cache registra Redis ma non Horizon se la coda non e\' Redis', function (): void {
    config(['cache.default' => 'redis']);

    $classes = healthRegisteredCheckClasses();

    expect($classes)->toContain(RedisCheck::class)
        ->and($classes)->toContain(RedisMemoryUsageCheck::class)
        ->and($classes)->not->toContain(HorizonCheck::class);
});

test('con la coda su Redis, Horizon c\'e\' solo se il pacchetto e\' installato', function (): void {
    config(['queue.default' => 'redis']);

    $classes = healthRegisteredCheckClasses();

    expect($classes)->toContain(RedisCheck::class)
        ->and(in_array(HorizonCheck::class, $classes, true))->toBe(class_exists(Horizon::class));
});

test('con le sessioni su Redis registra Redis', function (): void {
    config(['session.driver' => 'redis']);

    expect(healthRegisteredCheckClasses())->toContain(RedisCheck::class);
});

test('il controllo di Flare non c\'e\' senza progetto e token, e c\'e\' con tutti e due', function (): void {
    expect(healthRegisteredCheckClasses())->not->toContain(FlareErrorOccurrenceCountCheck::class);

    config(['health.flare.api_token' => 'token-di-prova']);
    expect(healthRegisteredCheckClasses())->not->toContain(FlareErrorOccurrenceCountCheck::class);

    config(['health.flare.api_token' => null, 'health.flare.project_id' => '123']);
    expect(healthRegisteredCheckClasses())->not->toContain(FlareErrorOccurrenceCountCheck::class);

    config(['health.flare.api_token' => 'token-di-prova', 'health.flare.project_id' => 'non-un-numero']);
    expect(healthRegisteredCheckClasses())->not->toContain(FlareErrorOccurrenceCountCheck::class);

    config(['health.flare.api_token' => 'token-di-prova', 'health.flare.project_id' => '123']);
    expect(healthRegisteredCheckClasses())->toContain(FlareErrorOccurrenceCountCheck::class);
});

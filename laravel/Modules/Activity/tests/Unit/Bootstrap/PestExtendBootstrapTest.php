<?php

declare(strict_types=1);

use Modules\Activity\Database\Factories\ActivityFactory;
use Modules\Activity\Models\Activity;
use Modules\Activity\Models\Snapshot;
use Modules\Activity\Models\StoredEvent;
use Modules\Activity\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Il bootstrap Pest del modulo non lega cartelle a TestCase: ogni file
 * dichiara `uses()` nudo. Eseguire con:
 *   ./vendor/bin/pest -c Modules/Activity/phpunit.xml \
 *     --test-directory=Modules/Activity/tests Unit/Bootstrap
 */

test('activity models declare activity connection without database', function (): void {
    // In testing Snapshot and StoredEvent resolve database.default at runtime (ADR 0002).
    foreach ([Activity::class, Snapshot::class, StoredEvent::class] as $model) {
        Assert::assertSame('activity', (new ReflectionProperty($model, 'connection'))->getDefaultValue(), $model);
    }
});

test('pest bootstrap binds no folder and requires no stub file', function (): void {
    $pestBootstrap = file_get_contents(__DIR__.'/../../Pest.php');

    // Solo chiamate eseguibili: il commento può citare pest()->extend
    Assert::assertStringNotContainsString('pest()->extend(', $pestBootstrap);
    Assert::assertDoesNotMatchRegularExpression('/^\s*uses\s*\(/m', $pestBootstrap);
    $helpers = ["require_once __DIR__.'/PestHelpers.php';", "require_once __DIR__.'/Helpers.php';"];
    foreach ($helpers as $helper) {
        Assert::assertSame(1, substr_count($pestBootstrap, $helper));
    }
    Assert::assertDoesNotMatchRegularExpression('/\b(?:require|include)(?:_once)?\b/', str_replace($helpers, '', $pestBootstrap));
});

test('the nude uses declaration binds the activity module test case', function (): void {
    // Read the object this closure is bound to via debug_backtrace() instead
    // of referencing the closure's $this directly: PHPStan has no type
    // information for $this inside Pest test()/it() closures (they are
    // plain, unbound global-scope closures until Pest's runtime rebinds
    // them via Closure::bindTo()), so a direct $this usage here is reported
    // as an undefined variable.
    $frame = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 1)[0] ?? [];
    $boundTestCase = $frame['object'] ?? null;

    Assert::assertInstanceOf(TestCase::class, $boundTestCase);
});

test('activity factory make produces valid model via extended testcase', function (): void {
    $activity = ActivityFactory::new()->make([
        'description' => 'bootstrap extend probe',
        'event' => 'probe',
    ]);

    Assert::assertInstanceOf(Activity::class, $activity);
    Assert::assertSame('bootstrap extend probe', $activity->description);
    Assert::assertSame('probe', $activity->event);
});

test('extended testcase bootstraps laravel application', function (): void {
    Assert::assertTrue(app()->bound('config'));
    Assert::assertSame('Activity', config('activity.name'));
});

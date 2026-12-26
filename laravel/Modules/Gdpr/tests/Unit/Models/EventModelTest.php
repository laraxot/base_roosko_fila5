<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\Crypt;
use Modules\Gdpr\Models\Event;
use Modules\Gdpr\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('event_fillable_attributes', function (): void {
    $event = new Event;
    $fillable = $event->getFillable();

    assertFillableContains([
        'id',
        'action',
        'treatment_id',
        'consent_id',
        'subject_id',
        'payload',
    ], $fillable);
});

test('event_has_consent_relationship_method', function (): void {
    $event = new Event;

    Assert::assertTrue((new \ReflectionClass($event))->hasMethod('consent'));
});

test('event_table_name_is_gdpr_events', function (): void {
    $event = new Event;

    Assert::assertSame('gdpr_events', $event->getTable());
});

test('event_is_not_incrementing', function (): void {
    $event = new Event;

    Assert::assertFalse($event->getIncrementing());
});

test('event_is_uuid', function (): void {
    $event = new Event;
    $traits = class_uses_recursive($event);

    Assert::assertArrayHasKey(HasUuids::class, $traits);
});

test('event_encrypts_ip_and_payload_in_the_database_and_reads_them_in_clear', function (): void {
    $event = Event::create([
        'subject_id' => 'subject-'.uniqid(),
        'action' => 'consent_given',
        'ip' => '203.0.113.7',
        'payload' => '{"consent":"marketing"}',
    ]);

    $rawIp = gdprRawEventValue($event->id, 'ip');
    Assert::assertNotSame('203.0.113.7', $rawIp);
    Assert::assertSame('203.0.113.7', Crypt::decrypt($rawIp));

    $fresh = Event::query()->findOrFail($event->id);
    Assert::assertSame('203.0.113.7', $fresh->ip);
    Assert::assertSame('{"consent":"marketing"}', $fresh->payload);
});

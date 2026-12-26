<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use DateTimeImmutable;
use DateTimeZone;
use Modules\Xot\Actions\Health\GetMonthlyAnnualAvailabilityAction;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;

/*
 * quaeris-tv/base_quaeris_fila5#1186: calcolo mensile e annuo del 99,5%,
 * esclusione delle sole manutenzioni comunicate e registrate, sonde esterne
 * sulle funzionalita' critiche. Azione pura, date inventate.
 */

function sla1186At(string $when): DateTimeImmutable
{
    return new SafeDateTimeImmutable($when, new DateTimeZone('Europe/Rome'));
}

/**
 * @return list<array{function: string, external: bool, coverage_start: ?DateTimeImmutable, coverage_end: ?DateTimeImmutable}>
 */
function sla1186Probes(string $until = '2028-01-01 00:00'): array
{
    return [
        ['function' => 'somministrazione', 'external' => true, 'coverage_start' => sla1186At('2027-01-01 00:00'), 'coverage_end' => sla1186At($until)],
        ['function' => 'export', 'external' => true, 'coverage_start' => sla1186At('2027-01-01 00:00'), 'coverage_end' => sla1186At($until)],
    ];
}

test('anno chiuso: mesi calcolati uno per uno, anno sull intero periodo e non come media', function (): void {
    $result = (new GetMonthlyAnnualAvailabilityAction)->execute(
        2027,
        'Europe/Rome',
        ['somministrazione', 'export'],
        sla1186Probes(),
        [
            // Fermo dentro la manutenzione comunicata e registrata: escluso.
            ['start' => sla1186At('2027-01-10 00:00'), 'end' => sla1186At('2027-01-10 05:00')],
            // Fermo vero di 24 ore a giugno: conta per intero.
            ['start' => sla1186At('2027-06-01 00:00'), 'end' => sla1186At('2027-06-02 00:00')],
        ],
        [
            ['start' => sla1186At('2027-01-10 00:00'), 'end' => sla1186At('2027-01-10 05:00'), 'communicated_at' => sla1186At('2027-01-01 00:00'), 'registered' => true],
        ],
        48,
        sla1186At('2028-01-02 00:00'),
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['closed_months'])->toBe(12)
        ->and($result['months'][0]['availability_percent'])->toBe(100.0)
        ->and($result['months'][0]['excluded_maintenance_seconds'])->toBe(5 * 3600)
        ->and($result['months'][5]['availability_percent'])->toBe(96.66)
        ->and($result['months'][5]['compliant'])->toBeFalse()
        // (8760-5-24)/(8760-5) troncato a due decimali.
        ->and($result['annual_percent'])->toBe(99.72)
        ->and($result['compliant'])->toBeTrue();
});

test('anno in corso: solo i mesi chiusi hanno percentuale, l annuo non e dichiarabile', function (): void {
    $result = (new GetMonthlyAnnualAvailabilityAction)->execute(
        2027,
        'Europe/Rome',
        ['somministrazione', 'export'],
        sla1186Probes('2027-04-01 00:00'),
        [],
        [],
        48,
        sla1186At('2027-04-15 12:00'),
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['closed_months'])->toBe(3)
        ->and($result['months'][2]['availability_percent'])->toBe(100.0)
        ->and($result['months'][3]['closed'])->toBeFalse()
        ->and($result['months'][3]['availability_percent'])->toBeNull()
        ->and($result['annual_closed'])->toBeFalse()
        ->and($result['annual_percent'])->toBeNull()
        ->and($result['compliant'])->toBeFalse();
});

test('senza sonda esterna su una funzionalita critica il numero non e dichiarabile', function (): void {
    $probes = sla1186Probes();
    $probes[1] = [...$probes[1], 'external' => false];

    $result = (new GetMonthlyAnnualAvailabilityAction)->execute(
        2027,
        'Europe/Rome',
        ['somministrazione', 'export'],
        $probes,
        [],
        [],
        48,
        sla1186At('2028-01-02 00:00'),
    );

    expect($result['annual_percent'])->toBe(100.0)
        ->and($result['ok'])->toBeFalse()
        ->and($result['compliant'])->toBeFalse()
        ->and($result['problems'])->not->toBeEmpty();
});

test('anticipo manutenzione non approvato: nessuna esclusione inventata', function (): void {
    $result = (new GetMonthlyAnnualAvailabilityAction)->execute(
        2027,
        'Europe/Rome',
        ['somministrazione', 'export'],
        sla1186Probes(),
        [],
        [],
        null,
        sla1186At('2028-01-02 00:00'),
    );

    expect($result['ok'])->toBeFalse()
        ->and($result['annual_percent'])->toBeNull()
        ->and($result['problems'])->not->toBeEmpty();
});

test('manutenzione non comunicata: il fermo dentro la finestra conta', function (): void {
    $result = (new GetMonthlyAnnualAvailabilityAction)->execute(
        2027,
        'Europe/Rome',
        ['somministrazione', 'export'],
        sla1186Probes(),
        [['start' => sla1186At('2027-01-10 00:00'), 'end' => sla1186At('2027-01-10 05:00')]],
        [['start' => sla1186At('2027-01-10 00:00'), 'end' => sla1186At('2027-01-10 05:00'), 'communicated_at' => null, 'registered' => true]],
        48,
        sla1186At('2028-01-02 00:00'),
    );

    // Gennaio: (744-5)/744 troncato a due decimali.
    expect($result['months'][0]['availability_percent'])->toBe(99.32)
        ->and($result['months'][0]['counted_downtime_seconds'])->toBe(5 * 3600);
});

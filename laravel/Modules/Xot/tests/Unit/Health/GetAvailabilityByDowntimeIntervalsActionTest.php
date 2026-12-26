<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use DateTimeImmutable;
use Modules\Xot\Actions\Health\GetAvailabilityByDowntimeIntervalsAction;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;

/*
 * module_quaeris_fila5#167 (REQ-29): la manutenzione comunicata si esclude dal 99,5%, quella non comunicata o non
 * registrata no, e lo sforamento oltre la finestra dichiarata conta come fermo. Azione pura: nessun monitor, nessuna
 * applicazione. Le date sono inventate e servono solo a provare il calcolo di docs/audit/metodo-calcolo-disponibilita.md.
 */

function availabilityAt(string $when): DateTimeImmutable
{
    return new SafeDateTimeImmutable($when, new \DateTimeZone('Europe/Rome'));
}

/**
 * @return array{start: DateTimeImmutable, end: DateTimeImmutable}
 */
function downtime(string $start, string $end): array
{
    return ['start' => availabilityAt($start), 'end' => availabilityAt($end)];
}

/**
 * @return array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}
 */
function maintenance(string $start, string $end, ?string $communicatedAt, bool $registered = true): array
{
    return [
        'start' => availabilityAt($start),
        'end' => availabilityAt($end),
        'communicated_at' => $communicatedAt === null ? null : availabilityAt($communicatedAt),
        'registered' => $registered,
    ];
}

test('esempio del metodo pubblicato: 99,60% dichiarato e conforme', function (): void {
    // Periodo 365 giorni, fermo 2.400 minuti di cui 300 in finestra escludibile.
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2028-01-01 00:00'),
        [downtime('2027-03-01 00:00', '2027-03-01 05:00'), downtime('2027-06-01 00:00', '2027-06-02 11:00')],
        [maintenance('2027-03-01 00:00', '2027-03-01 05:00', '2027-02-20 00:00')],
    );

    expect($result['ok'])->toBeTrue()
        ->and($result['counted_downtime_seconds'])->toBe(2100 * 60)
        ->and($result['excluded_downtime_seconds'])->toBe(300 * 60)
        ->and($result['availability_percent'])->toBe(99.6)
        ->and($result['compliant'])->toBeTrue();
});

test('il fermo dentro una finestra comunicata e registrata non conta', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 01:00', '2027-01-05 03:00')],
        [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-02 00:00')],
    );

    expect($result['counted_downtime_seconds'])->toBe(0)
        ->and($result['availability_percent'])->toBe(100.0)
        ->and($result['compliant'])->toBeTrue();
});

test('lo sforamento oltre la finestra dichiarata conta come fermo', function (): void {
    // Finestra fino alle 02:00, servizio di nuovo su alle 03:10: 70 minuti contano.
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 00:00', '2027-01-05 03:10')],
        [maintenance('2027-01-05 00:00', '2027-01-05 02:00', '2027-01-02 00:00')],
    );

    expect($result['counted_downtime_seconds'])->toBe(70 * 60)
        ->and($result['excluded_downtime_seconds'])->toBe(120 * 60);
});

test('manutenzione non comunicata, comunicata tardi o non registrata non si esclude', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2027-01-11 00:00')];
    $down = [downtime('2027-01-05 01:00', '2027-01-05 03:00')];

    $notCommunicated = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', null)]);
    $tooLate = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-04 12:00')]);
    $notRegistered = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-02 00:00', false)]);
    $exactlyLead = $action->execute($period[0], $period[1], $down, [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-03 00:00')]);

    expect($notCommunicated['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($notCommunicated['ineligible_maintenance_windows'])->toBe(1)
        ->and($tooLate['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($notRegistered['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($exactlyLead['counted_downtime_seconds'])->toBe(0);
});

test('fermi e finestre sovrapposti non pesano doppio e si ritagliano sul periodo', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [
            downtime('2026-12-31 23:00', '2027-01-01 01:00'),
            downtime('2027-01-01 00:30', '2027-01-01 02:00'),
            downtime('2027-01-05 01:00', '2027-01-05 03:00'),
        ],
        [
            maintenance('2027-01-05 00:00', '2027-01-05 02:00', '2027-01-02 00:00'),
            maintenance('2027-01-05 01:00', '2027-01-05 04:00', '2027-01-02 00:00'),
        ],
    );

    // Fermo contato: 00:00-02:00 del 1 gennaio (120 minuti); quello del 5 e' tutto in finestra.
    expect($result['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($result['excluded_maintenance_seconds'])->toBe(240 * 60);
});

test('la percentuale si tronca a due decimali: 99,497% non e conforme', function (): void {
    // Periodo 1.000.000 di secondi, fermo contato 5.030 secondi: 99,497%.
    $start = availabilityAt('2027-01-01 00:00:00');
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        $start,
        $start->modify('+1000000 seconds'),
        [['start' => $start, 'end' => $start->modify('+5030 seconds')]],
        [],
    );

    expect($result['availability_percent'])->toBe(99.49)
        ->and($result['compliant'])->toBeFalse();
});

test('periodo o intervalli non validi non danno una percentuale dichiarabile', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;

    $badPeriod = $action->execute(availabilityAt('2027-01-02 00:00'), availabilityAt('2027-01-01 00:00'), [], []);
    $badDowntime = $action->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 03:00', '2027-01-05 01:00')],
        [],
    );
    $allMaintenance = $action->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-02 00:00'),
        [],
        [maintenance('2027-01-01 00:00', '2027-01-02 00:00', '2026-12-29 00:00')],
    );

    expect($badPeriod['ok'])->toBeFalse()->and($badPeriod['availability_percent'])->toBeNull()
        ->and($badDowntime['ok'])->toBeFalse()->and($badDowntime['availability_percent'])->toBeNull()
        ->and($allMaintenance['ok'])->toBeFalse()->and($allMaintenance['availability_percent'])->toBeNull()
        ->and($allMaintenance['compliant'])->toBeFalse();
});

test('senza fermi e senza manutenzione la disponibilita e 100%', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2028-01-01 00:00'),
        [],
        [],
    );

    expect($result['availability_percent'])->toBe(100.0)
        ->and($result['compliant'])->toBeTrue()
        ->and($result['counted_downtime_days'])->toBe(0);
});

/*
 * I giorni di fermo sono l'unita' dell'art. 12 delle Norme Tecniche (30 euro per ogni giorno di non fruibilita'): non
 * si ricavano dalla percentuale ne' dai secondi. Due ore in due giorni diversi valgono due giorni di penale quanto due
 * fermi da dodici ore, e la stessa percentuale puo' corrispondere a un giorno o a trenta.
 */
test('i giorni di fermo si contano per giorno di calendario, non per 24 ore di fermo', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2028-01-01 00:00')];

    $dueGiorniBrevi = $action->execute($period[0], $period[1], [
        downtime('2027-03-02 10:00', '2027-03-02 11:00'),
        downtime('2027-07-09 10:00', '2027-07-09 11:00'),
    ], []);

    $unGiornoLungo = $action->execute($period[0], $period[1], [
        downtime('2027-03-02 00:00', '2027-03-02 02:00'),
    ], []);

    expect($dueGiorniBrevi['counted_downtime_days'])->toBe(2)
        ->and($unGiornoLungo['counted_downtime_days'])->toBe(1)
        ->and($dueGiorniBrevi['counted_downtime_seconds'])->toBe($unGiornoLungo['counted_downtime_seconds']);
});

test('un fermo a cavallo della mezzanotte tocca due giorni, uno che finisce alle 00:00 in punto no', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2028-01-01 00:00')];

    $aCavallo = $action->execute($period[0], $period[1], [downtime('2027-03-02 23:30', '2027-03-03 00:30')], []);
    $finoAMezzanotte = $action->execute($period[0], $period[1], [downtime('2027-03-02 23:30', '2027-03-03 00:00')], []);

    expect($aCavallo['counted_downtime_days'])->toBe(2)
        ->and($finoAMezzanotte['counted_downtime_days'])->toBe(1);
});

test('una finestra esclusa spezza il fermo in due tronconi e i giorni restano due', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2028-01-01 00:00'),
        [downtime('2027-03-02 22:00', '2027-03-03 04:00')],
        [maintenance('2027-03-02 23:00', '2027-03-03 03:00', '2027-02-25 09:00')],
    );

    // Resta un'ora prima della finestra (il 2) e un'ora dopo (il 3): due giorni di non fruibilita'.
    expect($result['counted_downtime_seconds'])->toBe(120 * 60)
        ->and($result['excluded_downtime_seconds'])->toBe(240 * 60)
        ->and($result['counted_downtime_days'])->toBe(2);
});

/*
 * Il giorno e' quello del calendario nel fuso del periodo dichiarato, non un blocco di 24 ore: nella notte in cui
 * scatta l'ora legale il 29 marzo dura 23 ore, e un fermo che la attraversa tocca comunque tre giorni.
 */
test('il cambio dell ora non sposta il conto dei giorni', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-03-01 00:00'),
        availabilityAt('2027-04-01 00:00'),
        [downtime('2027-03-27 23:00', '2027-03-29 01:00')],
        [],
    );

    expect($result['counted_downtime_days'])->toBe(3)
        ->and($result['counted_downtime_seconds'])->toBe(25 * 3600);
});

/*
 * QA avversaria terzo giro (#167): «preventivamente comunicate» non ammette anticipo zero, e la
 * precisione sotto il secondo non si tronca in silenzio (un fermo a cavallo della mezzanotte
 * perderebbe un giorno di penale, una comunicazione a 48 ore meno mezzo secondo passerebbe).
 */
test('anticipo di comunicazione zero non e preventivo e non esclude', function (): void {
    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 01:00', '2027-01-05 03:00')],
        [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-05 00:00')],
        0,
    );

    expect($result['ok'])->toBeFalse()
        ->and($result['availability_percent'])->toBeNull()
        ->and($result['compliant'])->toBeFalse();
});

test('frazioni di secondo non si troncano in silenzio', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2028-01-01 00:00')];

    $fractionalDowntime = $action->execute($period[0], $period[1], [
        downtime('2027-03-02 23:59:59.500', '2027-03-03 00:00:00.500'),
    ], []);

    $fractionalCommunication = $action->execute(
        availabilityAt('2027-01-01 00:00'),
        availabilityAt('2027-01-11 00:00'),
        [downtime('2027-01-05 01:00', '2027-01-05 03:00')],
        [maintenance('2027-01-05 00:00', '2027-01-05 04:00', '2027-01-03 00:00:00.500')],
    );

    expect($fractionalDowntime['ok'])->toBeFalse()
        ->and($fractionalDowntime['availability_percent'])->toBeNull()
        ->and($fractionalCommunication['ok'])->toBeFalse()
        ->and($fractionalCommunication['availability_percent'])->toBeNull();
});

/*
 * Quinto giro QA avversaria (#167): DTO forgiati a runtime. `registered` come
 * stringa «false» e' truthy in PHP e escludeva il fermo; una chiave mancante
 * o un tipo sbagliato facevano crashare il calcolatore invece di un problema
 * nominato fail-closed.
 */

test('dto forgiati non escludono e non crashano: sono problemi nominati', function (): void {
    $action = new GetAvailabilityByDowntimeIntervalsAction;
    $period = [availabilityAt('2027-01-01 00:00'), availabilityAt('2027-01-11 00:00')];
    $down = [downtime('2027-01-05 01:00', '2027-01-05 03:00')];
    // DTO forgiati a runtime: passano da mixed perche' i tipi dichiarati li vietano.
    $forged = static fn (mixed $value): mixed => $value;

    /** @var list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}> $forgedRegistered */
    $forgedRegistered = $forged([[
        'start' => availabilityAt('2027-01-05 00:00'),
        'end' => availabilityAt('2027-01-05 04:00'),
        'communicated_at' => availabilityAt('2027-01-02 00:00'),
        'registered' => 'false',
    ]]);
    $result = $action->execute($period[0], $period[1], $down, $forgedRegistered);
    expect($result['ok'])->toBeFalse()
        ->and($result['availability_percent'])->toBeNull()
        ->and($result['compliant'])->toBeFalse();

    /** @var list<array{start: DateTimeImmutable, end: DateTimeImmutable}> $missingEnd */
    $missingEnd = $forged([['start' => availabilityAt('2027-01-05 01:00')]]);
    $result = $action->execute($period[0], $period[1], $missingEnd, []);
    expect($result['ok'])->toBeFalse()->and($result['availability_percent'])->toBeNull();

    /** @var list<array{start: DateTimeImmutable, end: DateTimeImmutable}> $stringStart */
    $stringStart = $forged([['start' => '2027-01-05 01:00', 'end' => availabilityAt('2027-01-05 03:00')]]);
    $result = $action->execute($period[0], $period[1], $stringStart, []);
    expect($result['ok'])->toBeFalse()->and($result['availability_percent'])->toBeNull();

    /** @var list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}> $extraKey */
    $extraKey = $forged([[
        'start' => availabilityAt('2027-01-05 00:00'),
        'end' => availabilityAt('2027-01-05 04:00'),
        'communicated_at' => availabilityAt('2027-01-02 00:00'),
        'registered' => true,
        'excludable' => true,
    ]]);
    $result = $action->execute($period[0], $period[1], $down, $extraKey);
    expect($result['ok'])->toBeFalse()->and($result['availability_percent'])->toBeNull();
});

test('molti fermi e finestre alternati: la sottrazione resta esatta', function (): void {
    // Istanti assoluti da timestamp: `modify('+N seconds')` in un fuso con
    // cambio ora fa aritmetica di parete e sposterebbe un intervallo.
    $startTimestamp = availabilityAt('2027-01-01 00:00')->getTimestamp();
    $at = static fn (int $offset): DateTimeImmutable => new SafeDateTimeImmutable('@'.($startTimestamp + $offset));
    $downtimeIntervals = [];
    $maintenanceWindows = [];
    for ($i = 0; $i < 2000; $i++) {
        $downtimeIntervals[] = ['start' => $at($i * 7200), 'end' => $at($i * 7200 + 3600)];
        $maintenanceWindows[] = [
            'start' => $at($i * 7200 + 1800),
            'end' => $at($i * 7200 + 5400),
            'communicated_at' => availabilityAt('2026-12-20 00:00'),
            'registered' => true,
        ];
    }

    $result = (new GetAvailabilityByDowntimeIntervalsAction)->execute(
        $at(0),
        $at(2000 * 7200),
        $downtimeIntervals,
        $maintenanceWindows,
    );

    // Di ogni fermo di un'ora, mezz'ora e' in finestra esclusa e mezz'ora conta.
    expect($result['ok'])->toBeTrue()
        ->and($result['counted_downtime_seconds'])->toBe(2000 * 1800)
        ->and($result['excluded_downtime_seconds'])->toBe(2000 * 1800);
});

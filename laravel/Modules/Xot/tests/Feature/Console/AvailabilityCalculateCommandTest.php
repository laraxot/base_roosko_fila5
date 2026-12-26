<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Console;

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\json_decode;
use function Safe\json_encode;
use function Safe\tempnam;
use function Safe\unlink;

uses(TestCase::class);

/*
 * module_quaeris_fila5#167 (REQ-29), QA avversaria terzo giro: il calcolatore aveva solo il
 * proprio test come chiamante. Il comando e' il punto d'ingresso per il report del monitor
 * esterno e il registro manutenzioni: un report senza dichiarazione di completezza, con una
 * chiave sbagliata o con il periodo non ancora chiuso non deve produrre un 100% di cortesia.
 * Date passate e inventate: nessuna misura vera, nessun monitor.
 */

/** @param array<string, mixed> $overrides */
function availabilityReport(array $overrides = []): string
{
    $report = array_merge([
        'timezone' => 'Europe/Rome',
        'period_start' => '2025-01-01T00:00:00+01:00',
        'period_end' => '2026-01-01T00:00:00+01:00',
        'generated_at' => '2026-01-02T00:00:00+01:00',
        'monitor_report_complete' => true,
        'downtime_intervals' => [],
        'maintenance_windows' => [],
    ], $overrides);

    $path = tempnam(sys_get_temp_dir(), 'availability-report-');
    file_put_contents($path, json_encode($report));

    return $path;
}

test('report completo senza fermi: percentuale, giorni e uscita zero', function (): void {
    $path = availabilityReport();

    try {
        $exit = Artisan::call('xot:availability:calculate', ['report' => $path]);
        $output = Artisan::output();
        expect($exit)->toBe(0)
            ->and($output)->toContain('100.00%')
            ->and($output)->toContain('Giorni di fermo contato: 0');
    } finally {
        unlink($path);
    }
});

test('senza dichiarazione di completezza gli intervalli vuoti non sono un 100%', function (): void {
    foreach ([false, null] as $complete) {
        $path = availabilityReport(['monitor_report_complete' => $complete]);

        try {
            $exit = Artisan::call('xot:availability:calculate', ['report' => $path]);
            $output = Artisan::output();
            expect($exit)->toBe(1)
                ->and($output)->not->toContain('100.00%');
        } finally {
            unlink($path);
        }
    }
});

test('chiave sconosciuta o elenco mancante: il report si rifiuta, non si indovina', function (): void {
    $typo = availabilityReport(['downtime_interval' => []]);
    $missing = availabilityReport();
    /** @var array<string, mixed> $decoded */
    $decoded = json_decode(file_get_contents($missing), true);
    unset($decoded['maintenance_windows']);
    file_put_contents($missing, json_encode($decoded));

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $typo]))->toBe(1)
            ->and(Artisan::call('xot:availability:calculate', ['report' => $missing]))->toBe(1);
    } finally {
        unlink($typo);
        unlink($missing);
    }
});

test('periodo non ancora chiuso alla generazione del report: nessuna percentuale', function (): void {
    $path = availabilityReport(['generated_at' => '2025-06-01T00:00:00+01:00']);

    try {
        $exit = Artisan::call('xot:availability:calculate', ['report' => $path]);
        expect($exit)->toBe(1)
            ->and(Artisan::output())->not->toContain('100.00%');
    } finally {
        unlink($path);
    }
});

test('manutenzione registrata senza riferimento di registro non si esclude', function (): void {
    $path = availabilityReport([
        'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
        'maintenance_windows' => [[
            'start' => '2025-03-01T00:00:00+01:00',
            'end' => '2025-03-01T04:00:00+01:00',
            'communicated_at' => '2025-02-20T00:00:00+01:00',
            'registered' => true,
            'registration_reference' => '',
        ]],
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1);
    } finally {
        unlink($path);
    }
});

test('fermo oltre soglia: stampa percentuale e giorni ma esce uno', function (): void {
    $path = availabilityReport([
        'downtime_intervals' => [
            ['start' => '2025-03-01T00:00:00+01:00', 'end' => '2025-03-03T00:00:00+01:00'],
        ],
    ]);

    try {
        $exit = Artisan::call('xot:availability:calculate', ['report' => $path]);
        $output = Artisan::output();
        expect($exit)->toBe(1)
            ->and($output)->toContain('99.45%')
            ->and($output)->toContain('Giorni di fermo contato: 2')
            ->and($output)->toContain('non conforme');
    } finally {
        unlink($path);
    }
});

/*
 * Quarto giro QA avversaria (#167): modi di far dire al comando piu' di quanto il report
 * sostiene. Chiavi JSON duplicate (l'ultima vince in silenzio), periodo piu' corto dei
 * 12 mesi contrattuali del metodo, intervalli interamente fuori periodo ignorati dal
 * ritaglio, generazione allo stesso istante di fine periodo, anticipo assurdo che
 * trabocca nel cast. Date inventate, nessun monitor vero.
 */

test('chiavi JSON duplicate non si risolvono con l ultima che vince', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'availability-report-');
    file_put_contents($path, '{"timezone":"Europe/Rome","period_start":"2025-01-01T00:00:00+01:00",'
        .'"period_end":"2026-01-01T00:00:00+01:00","generated_at":"2026-01-02T00:00:00+01:00",'
        .'"monitor_report_complete":false,"monitor_report_complete":true,'
        .'"downtime_intervals":[],"maintenance_windows":[]}');

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1)
            ->and(Artisan::output())->not->toContain('100.00%');
    } finally {
        unlink($path);
    }
});

test('un periodo piu corto dei dodici mesi contrattuali non e conforme su base annua', function (): void {
    $path = availabilityReport([
        'period_end' => '2025-02-01T00:00:00+01:00',
        'generated_at' => '2025-02-02T00:00:00+01:00',
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1)
            ->and(Artisan::output())->not->toContain('100.00%');
    } finally {
        unlink($path);
    }
});

test('intervalli interamente fuori periodo non si ignorano in silenzio', function (): void {
    $downtimeOutside = availabilityReport([
        'downtime_intervals' => [['start' => '2024-03-01T00:00:00+01:00', 'end' => '2024-03-03T00:00:00+01:00']],
    ]);
    $maintenanceOutside = availabilityReport([
        'maintenance_windows' => [[
            'start' => '2026-03-01T00:00:00+01:00',
            'end' => '2026-03-01T04:00:00+01:00',
            'communicated_at' => '2026-02-20T00:00:00+01:00',
            'registered' => true,
            'registration_reference' => 'registro-prova',
        ]],
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $downtimeOutside]))->toBe(1)
            ->and(Artisan::call('xot:availability:calculate', ['report' => $maintenanceOutside]))->toBe(1);
    } finally {
        unlink($downtimeOutside);
        unlink($maintenanceOutside);
    }
});

test('report generato allo stesso istante di fine periodo non copre ancora il periodo', function (): void {
    $path = availabilityReport(['generated_at' => '2026-01-01T00:00:00+01:00']);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1)
            ->and(Artisan::output())->not->toContain('100.00%');
    } finally {
        unlink($path);
    }
});

test('anticipo di manutenzione assurdo non trabocca nel cast', function (): void {
    $path = availabilityReport();

    try {
        expect(Artisan::call('xot:availability:calculate', [
            'report' => $path,
            '--lead-hours' => '99999999999999999999',
        ]))->toBe(1);
    } finally {
        unlink($path);
    }
});

/*
 * Quinto giro QA avversaria (#167): report dal futuro, riferimento di registro
 * fatto di soli spazi Unicode, offset impossibili o incoerenti col fuso
 * dichiarato, e oggetti JSON travestiti da elenchi. Date inventate.
 */

test('un report generato nel futuro non dichiara un anno non ancora accaduto', function (): void {
    $futurePeriod = availabilityReport([
        'period_start' => '2027-01-01T00:00:00+01:00',
        'period_end' => '2028-01-01T00:00:00+01:00',
        'generated_at' => '2028-01-02T00:00:00+01:00',
    ]);
    $futureGeneration = availabilityReport([
        'generated_at' => date('Y-m-d\TH:i:sP', time() + 86400),
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $futurePeriod]))->toBe(1)
            ->and(Artisan::output())->not->toContain('100.00%')
            ->and(Artisan::call('xot:availability:calculate', ['report' => $futureGeneration]))->toBe(1);
    } finally {
        unlink($futurePeriod);
        unlink($futureGeneration);
    }
});

test('un riferimento di registro di soli spazi unicode o punteggiatura non registra niente', function (): void {
    foreach (["\u{00A0}\u{200B}", '---', "\u{FEFF}"] as $reference) {
        $path = availabilityReport([
            'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
            'maintenance_windows' => [[
                'start' => '2025-03-01T00:00:00+01:00',
                'end' => '2025-03-01T04:00:00+01:00',
                'communicated_at' => '2025-02-20T00:00:00+01:00',
                'registered' => true,
                'registration_reference' => $reference,
            ]],
        ]);

        try {
            expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1)
                ->and(Artisan::output())->not->toContain('100.00%');
        } finally {
            unlink($path);
        }
    }
});

test('confini del periodo con offset incoerente col fuso dichiarato si rifiutano', function (): void {
    $shifted = availabilityReport([
        'period_start' => '2025-01-01T00:00:00+14:00',
        'period_end' => '2026-01-01T00:00:00+14:00',
        'generated_at' => '2026-01-02T00:00:00+14:00',
    ]);
    // Le 02:30 del 2025-03-30 a Roma non esistono (salto in avanti): con
    // offset +01:00 l'istante e' le 03:30 CEST, non l'inizio dichiarato.
    $skippedWall = availabilityReport([
        'period_start' => '2025-03-30T02:30:00+01:00',
        'period_end' => '2026-03-30T03:30:00+02:00',
        'generated_at' => '2026-03-31T00:00:00+02:00',
    ]);
    $impossibleOffset = availabilityReport([
        'downtime_intervals' => [['start' => '2025-03-01T01:00:00+14:59', 'end' => '2025-03-01T03:00:00+01:00']],
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $shifted]))->toBe(1)
            ->and(Artisan::call('xot:availability:calculate', ['report' => $skippedWall]))->toBe(1)
            ->and(Artisan::call('xot:availability:calculate', ['report' => $impossibleOffset]))->toBe(1);
    } finally {
        unlink($shifted);
        unlink($skippedWall);
        unlink($impossibleOffset);
    }
});

test('oggetti JSON travestiti da elenchi non sono elenchi', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'availability-report-');
    file_put_contents($path, '{"timezone":"Europe/Rome","period_start":"2025-01-01T00:00:00+01:00",'
        .'"period_end":"2026-01-01T00:00:00+01:00","generated_at":"2026-01-02T00:00:00+01:00",'
        .'"monitor_report_complete":true,'
        .'"downtime_intervals":{"0":{"start":"2025-03-01T01:00:00+01:00","end":"2025-03-01T02:00:00+01:00"}},'
        .'"maintenance_windows":{}}');

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1)
            ->and(Artisan::output())->not->toContain('99.98%');
    } finally {
        unlink($path);
    }
});

test('chiave duplicata con escape unicode in una finestra si rifiuta, la stessa forma in una stringa no', function (): void {
    $duplicate = tempnam(sys_get_temp_dir(), 'availability-report-');
    file_put_contents($duplicate, '{"timezone":"Europe/Rome","period_start":"2025-01-01T00:00:00+01:00",'
        .'"period_end":"2026-01-01T00:00:00+01:00","generated_at":"2026-01-02T00:00:00+01:00",'
        .'"monitor_report_complete":true,"downtime_intervals":[],"maintenance_windows":[{'
        .'"start":"2025-03-01T00:00:00+01:00","end":"2025-03-01T04:00:00+01:00",'
        .'"communicated_at":"2025-02-20T00:00:00+01:00","registered":false,"registere\u0064":true,'
        .'"registration_reference":"registro-prova"}]}');
    $inString = availabilityReport([
        'maintenance_windows' => [[
            'start' => '2025-03-01T00:00:00+01:00',
            'end' => '2025-03-01T04:00:00+01:00',
            'communicated_at' => '2025-02-20T00:00:00+01:00',
            'registered' => true,
            'registration_reference' => 'registro {"registered":false} prova',
        ]],
    ]);

    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $duplicate]))->toBe(1)
            ->and(Artisan::call('xot:availability:calculate', ['report' => $inString]))->toBe(0);
    } finally {
        unlink($duplicate);
        unlink($inString);
    }
});

/* Sesto giro QA avversaria (#167): un riferimento di registro segnaposto
   non e' una registrazione, anche se contiene lettere. */
test('riferimento di registro segnaposto non esclude la manutenzione', function (): void {
    foreach (['todo', 'XXX', 'placeholder', 'n/a', 'test'] as $reference) {
        $path = availabilityReport([
            'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
            'maintenance_windows' => [[
                'start' => '2025-03-01T00:00:00+01:00',
                'end' => '2025-03-01T04:00:00+01:00',
                'communicated_at' => '2025-02-20T00:00:00+01:00',
                'registered' => true,
                'registration_reference' => $reference,
            ]],
        ]);

        try {
            expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1);
        } finally {
            unlink($path);
        }
    }
});

/* Ottavo giro QA avversaria (#167): segnaposto composti e report vecchio
   scambiato per quello corrente. */
test('ottavo giro: riferimento segnaposto composto non esclude la manutenzione', function (): void {
    foreach (['TODO-123', 'test-2026', 'xxx-1', 'da compilare', 'n/a 2026', 'registro-placeholder-1', 'ｔｏｄｏ-9'] as $reference) {
        $path = availabilityReport([
            'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
            'maintenance_windows' => [[
                'start' => '2025-03-01T00:00:00+01:00',
                'end' => '2025-03-01T04:00:00+01:00',
                'communicated_at' => '2025-02-20T00:00:00+01:00',
                'registered' => true,
                'registration_reference' => $reference,
            ]],
        ]);
        try {
            expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1, $reference);
        } finally {
            unlink($path);
        }
    }
    // Un riferimento vero con numeri resta ammesso.
    $path = availabilityReport([
        'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
        'maintenance_windows' => [[
            'start' => '2025-03-01T00:00:00+01:00',
            'end' => '2025-03-01T04:00:00+01:00',
            'communicated_at' => '2025-02-20T00:00:00+01:00',
            'registered' => true,
            'registration_reference' => 'registro-2026-001',
        ]],
    ]);
    try {
        expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(0);
    } finally {
        unlink($path);
    }
});

test('ottavo giro: esito dichiara periodo e generazione del report fornito', function (): void {
    $path = availabilityReport();
    try {
        $exit = Artisan::call('xot:availability:calculate', ['report' => $path]);
        $output = Artisan::output();
        expect($exit)->toBe(0)
            ->and($output)->toContain('2025-01-01')
            ->and($output)->toContain('2026-01-01')
            ->and($output)->toContain('2026-01-02');
    } finally {
        unlink($path);
    }
});

/* Cluster AN (#167): segnaposto italiani composti e segnaposto con
   zero-width/accento/omoglifo non sono una registrazione. */
test('cluster AN: riferimento segnaposto italiano o travestito non esclude', function (): void {
    foreach (['prova-2026', 'esempio-1', 'bozza-2026', 'demo-1', 'xxxx-1', "t\u{200B}odo-9", 'tódo-9', "t\u{043E}do-9"] as $reference) {
        $path = availabilityReport([
            'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
            'maintenance_windows' => [[
                'start' => '2025-03-01T00:00:00+01:00',
                'end' => '2025-03-01T04:00:00+01:00',
                'communicated_at' => '2025-02-20T00:00:00+01:00',
                'registered' => true,
                'registration_reference' => $reference,
            ]],
        ]);
        try {
            expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1, $reference);
        } finally {
            unlink($path);
        }
    }
});

/* Cluster BD (#167): segnaposto concatenato a cifre, leetspeak, omoglifo
   greco/cirillico nuovo e frasi italiane di attesa non escludono. */
test('cluster BD: riferimento segnaposto concatenato o in attesa non esclude', function (): void {
    foreach (['prova2026', 'todo123', 't0d0-9', 'pr0va-1', "t\u{03BF}do-9", "\u{0442}odo-9", 'da-registrare', 'in-attesa-1', 'pending-1', 'dummy-1'] as $reference) {
        $path = availabilityReport([
            'downtime_intervals' => [['start' => '2025-03-01T01:00:00+01:00', 'end' => '2025-03-01T03:00:00+01:00']],
            'maintenance_windows' => [[
                'start' => '2025-03-01T00:00:00+01:00',
                'end' => '2025-03-01T04:00:00+01:00',
                'communicated_at' => '2025-02-20T00:00:00+01:00',
                'registered' => true,
                'registration_reference' => $reference,
            ]],
        ]);
        try {
            expect(Artisan::call('xot:availability:calculate', ['report' => $path]))->toBe(1, $reference);
        } finally {
            unlink($path);
        }
    }
});

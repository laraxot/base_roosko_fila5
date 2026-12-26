<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Actions\Health\GetContinuityDecisionProblemsAction;
use Modules\Xot\Checks\ContinuityAlertingCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * Decisioni D10 delegate a Rat-Man (module_quaeris_fila5#73, #75, #167, #168):
 * default tecnici configurabili, dichiarati come decisione e mai come evidenza.
 * Bucket, staging vero, monitor esterno, SLA firmato e restore provato restano
 * fatti esterni: questi test provano solo coerenza dei default e delle guardie.
 */

/** @return array<string, mixed> */
function continuityDecisions(): array
{
    $decisions = config('continuity');
    $narrowed = [];
    foreach (is_array($decisions) ? $decisions : [] as $name => $value) {
        if (is_string($name)) {
            $narrowed[$name] = $value;
        }
    }

    return $narrowed;
}

/**
 * @param  array<string, mixed>  $overrides
 * @return list<string>
 */
function continuityDecisionProblems(array $overrides = []): array
{
    /** @var array<string, mixed> $merged */
    $merged = array_replace_recursive(continuityDecisions(), $overrides);

    return app(GetContinuityDecisionProblemsAction::class)->execute($merged);
}

test('D10: i default decisi sono coerenti e completi', function (): void {
    expect(continuityDecisions())->not->toBe([])
        ->and(continuityDecisionProblems())->toBe([]);
});

test('D10 #73: retention sotto 24 mesi, finestre disordinate o eta backup oltre RPO sono nominati', function (): void {
    $problems = continuityDecisionProblems(['backup' => [
        'keep_daily_days' => 30,
        'keep_monthly_months' => 12,
        'clean_at' => '02:30',
        'maximum_age_days' => 2,
        'copies_target' => 1,
        'restore_test_every_days' => 365,
    ]]);

    expect(implode(' ', $problems))->toContain('730')
        ->toContain('24 mesi')
        ->toContain('Finestre backup')
        ->toContain('RPO')
        ->toContain('due copie')
        ->toContain('restore');
});

test('D10 #75: checklist staging incompleta, promozione venerdi o cadence lasche sono nominate', function (): void {
    $decisions = continuityDecisions();
    $staging = is_array($decisions['staging'] ?? null) ? $decisions['staging'] : [];
    $staging['promotion_checklist'] = ['staging-check-green'];
    $decisions['staging'] = $staging;
    config(['continuity' => $decisions]);
    $problems = continuityDecisionProblems(['staging' => [
        'promotion_weekdays' => [5],
        'synthetic_data_refresh_days' => 180,
        'access_review_days' => 365,
    ]]);

    expect(implode(' ', $problems))->toContain('Checklist staging')
        ->toContain('Promozione')
        ->toContain('dati sintetici')
        ->toContain('accessi staging');
});

test('D10 #167: soglie monitor deboli o error budget incoerente sono nominati', function (): void {
    $problems = continuityDecisionProblems(['monitor' => [
        'probe_interval_seconds' => 900,
        'confirm_samples' => 1,
        'locations' => 1,
        'history_days' => 90,
        'availability_target_percent' => 99.0,
        'error_budget_warn_percent' => 90,
        'error_budget_critical_percent' => 80,
        'ack_minutes' => 240,
        'maintenance_max_minutes' => 600,
        'maintenance_lead_hours' => 1,
    ]]);

    expect(implode(' ', $problems))->toContain('probe')
        ->toContain('campioni')
        ->toContain('punti di osservazione')
        ->toContain('13 mesi')
        ->toContain('99,5')
        ->toContain('error budget')
        ->toContain('presa in carico')
        ->toContain('manutenzione');
});

test('D10 #168: target DR che consumano RTO senza buffer o calendario vuoto sono nominati', function (): void {
    $problems = continuityDecisionProblems(['disaster_recovery' => [
        'provider_takeover_target_minutes' => 600,
        'working_calendar' => ['timezone' => '', 'working_days' => [], 'day_start' => '18:00', 'day_end' => '09:00'],
    ]]);

    expect(implode(' ', $problems))->toContain('buffer')
        ->toContain('Calendario lavorativo');
});

test('un festivo scritto come array e nominato come calendario non valido, il controllo non cade', function (): void {
    // Arrange: la ricerca dei doppioni girava prima del controllo sul tipo
    // e su una voce array alzava «Array to string conversion».
    $holidays = [['2027-01-01'], ['2027-12-25']];

    // Act
    $problems = app(GetContinuityDecisionProblemsAction::class)->execute(['disaster_recovery' => [
        'working_calendar' => [
            'timezone' => 'Europe/Rome',
            'working_days' => [1, 2, 3, 4, 5],
            'day_start' => '09:00',
            'day_end' => '18:00',
            'holidays' => $holidays,
        ],
    ]]);

    // Assert
    expect(implode(' ', $problems))->toContain('Calendario lavorativo DR vuoto');
});

test('D10: i default sono consumati dalle config vive, non un registro orfano', function (): void {
    expect(config('backup.cleanup.default_strategy.keep_daily_backups_for_days'))->toBeGreaterThanOrEqual(730)
        ->and(config('backup.cleanup.default_strategy.keep_monthly_backups_for_months'))->toBeGreaterThanOrEqual(24)
        ->and(config('backup.cleanup.default_strategy.delete_oldest_backups_when_using_more_megabytes_than'))->toBeNull()
        ->and(config('staging.promotion_checklist'))->toContain('staging-check-green', 'synthetic-data-only', 'rollback-plan')
        ->and(config('quaeris.config.disaster_recovery.working_calendar.timezone'))->toBe('Europe/Rome')
        ->and(config('quaeris.config.disaster_recovery.working_calendar.working_days'))->toBe([1, 2, 3, 4, 5])
        ->and(config('quaeris.config.disaster_recovery.working_calendar.holidays'))->toBeNull();

    $targets = config('quaeris.config.disaster_recovery.targets_minutes');
    $targetMinutes = array_values(array_filter(is_array($targets) ? $targets : [], is_int(...)));
    expect($targetMinutes)->toHaveCount(7)
        ->and(array_sum($targetMinutes))->toBeLessThanOrEqual(540);
});

test('D10: in produzione una decisione incoerente fa fallire il check anche con alert veri', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    config([
        'health.notifications.mail.to' => 'sistemi@viveracqua.it',
        'backup.notifications.mail.to' => 'backup@viveracqua.it',
        'filesystems.disks.backup.driver' => 's3',
        'continuity.backup.keep_daily_days' => 30,
    ]);

    $result = ContinuityAlertingCheck::new()->run();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('730');

    config(['continuity.backup.keep_daily_days' => 730]);
    expect(ContinuityAlertingCheck::new()->run()->status->equals(Status::ok()))->toBeTrue();
});

<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Actions\Health\HealthAlertConfigurationCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;
use Spatie\Health\Enums\Status;
use Spatie\Health\Notifications\CheckFailedNotification;

uses(TestCase::class);

/*
 * module_quaeris_fila5#167 (REQ-29): se in produzione HEALTH_ALERT_EMAIL resta il difetto `ops@example.com`, ogni
 * guasto rilevato scrive a nessuno e niente lo dice. Il controllo legge solo la configurazione.
 */

function healthAlertProduction(mixed $to): void
{
    app()->detectEnvironment(static fn (): string => 'production');
    config([
        'health.notifications.enabled' => true,
        'health.notifications.notifications' => [CheckFailedNotification::class => ['mail']],
        'health.notifications.mail.to' => $to,
    ]);
}

function healthAlertResult(): Result
{
    return HealthAlertConfigurationCheck::new()->run();
}

test('fuori dalla produzione e\' sempre ok: in sviluppo l\'indirizzo di esempio va bene', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['health.notifications.mail.to' => 'ops@example.com']);

    expect(healthAlertResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione un indirizzo vero e\' ok', function (): void {
    healthAlertProduction('sistemi@enteprova.invalid');

    expect(healthAlertResult()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione un indirizzo mancante, non valido o di esempio e\' un errore', function (mixed $to, string $expected): void {
    healthAlertProduction($to);

    $result = healthAlertResult();

    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain($expected);
})->with([
    'difetto di config/health.php' => ['ops@example.com', 'segnaposto'],
    'vuoto' => ['', 'nessun indirizzo'],
    'null' => [null, 'nessun indirizzo'],
    'non e\' un indirizzo' => ['ops', 'non e\' un indirizzo valido'],
    'esempio in una lista' => [['sistemi@enteprova.invalid', 'ops@example.org'], 'segnaposto'],
]);

test('un dominio vero che contiene «example» non e\' un segnaposto', function (string $to): void {
    healthAlertProduction($to);

    expect(healthAlertResult()->status->equals(Status::ok()))->toBeTrue();
})->with(['ops@example-srl.it', 'ops@example.com.gestore.it']);

test('in produzione le notifiche spente sono un errore', function (): void {
    healthAlertProduction('sistemi@enteprova.invalid');
    config(['health.notifications.enabled' => false]);

    expect(healthAlertResult()->status->equals(Status::failed()))->toBeTrue();
});

test('se gli avvisi non vanno per mail il controllo non giudica l\'indirizzo', function (): void {
    healthAlertProduction('ops@example.com');
    config(['health.notifications.notifications' => [CheckFailedNotification::class => ['slack']]]);

    expect(healthAlertResult()->status->equals(Status::ok()))->toBeTrue();
});

test('registrato da GetHealthChecksAction', function (): void {
    $registered = collect(app(GetHealthChecksAction::class)->execute())
        ->contains(static fn (Check $check): bool => $check instanceof HealthAlertConfigurationCheck);

    expect($registered)->toBeTrue();
});

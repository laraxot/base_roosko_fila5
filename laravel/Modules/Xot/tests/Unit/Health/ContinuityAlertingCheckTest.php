<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Health;

use Modules\Xot\Actions\Health\GetContinuityAlertingProblemsAction;
use Modules\Xot\Actions\Health\GetHealthChecksAction;
use Modules\Xot\Checks\ContinuityAlertingCheck;
use Modules\Xot\Tests\TestCase;
use Spatie\Health\Checks\Check;
use Spatie\Health\Enums\Status;

uses(TestCase::class);

/*
 * module_quaeris_fila5#167 (REQ-29): se in produzione HEALTH_ALERT_EMAIL resta
 * il segnaposto ops@example.com, un controllo di salute che fallisce scrive a
 * nessuno e il guasto non ha sintomo. Il giudizio e' puro (riceve i valori,
 * non legge configurazione); il check lo applica solo in produzione.
 */

/**
 * @return list<string>
 */
function continuityProblems(mixed $email): array
{
    // Solo l'indirizzo degli avvisi di salute e' sotto esame: gli altri due punti di
    // configurazione si passano buoni, cosi' i problemi contati sono i suoi.
    return app(GetContinuityAlertingProblemsAction::class)->execute($email, 'backup@viveracqua.it', 's3');
}

test('un indirizzo vero non e\' un problema', function (): void {
    expect(continuityProblems('sistemi@viveracqua.it'))->toBe([])
        ->and(continuityProblems(['sistemi@viveracqua.it', 'reperibile@gestore.it']))->toBe([]);
});

test('vuoto, assente o non stringa e\' un problema con la variabile da correggere', function (): void {
    foreach ([null, '', '   ', [], 42] as $empty) {
        $problems = continuityProblems($empty);

        expect($problems)->toHaveCount(1)
            ->and($problems[0])->toContain('HEALTH_ALERT_EMAIL');
    }
});

test('un valore che non e\' un indirizzo e\' un problema', function (): void {
    foreach (['ops', 'ops@', '@viveracqua.it', 'ops viveracqua.it'] as $invalid) {
        expect(continuityProblems($invalid))->toHaveCount(1);
    }
});

test('i domini riservati agli esempi sono un problema, anche come sottodominio o TLD riservato', function (): void {
    $reserved = [
        'ops@example.com',
        'ops@EXAMPLE.net',
        'ops@example.org',
        'ops@sub.example.com',
        'ops@ente.test',
        'ops@ente.example',
        'ops@ente.invalid',
        'ops@ente.localhost',
    ];

    foreach ($reserved as $address) {
        $problems = continuityProblems($address);

        expect($problems)->toHaveCount(1)
            ->and($problems[0])->toContain('segnaposto');
    }
});

test('i domini veri che somigliano ai riservati non sono un problema', function (): void {
    // Senza questi casi un'ancora sbagliata farebbe fallire il check per un
    // gestore con un dominio vero: il rumore che il check esiste per evitare.
    foreach (['ops@example-srl.it', 'ops@testsrl.it', 'ops@viveracqua.it', 'ops@example.com.gestore.it'] as $address) {
        expect(continuityProblems($address))->toBe([]);
    }
});

test('in una lista ogni indirizzo sbagliato e\' un problema suo', function (): void {
    expect(continuityProblems(['sistemi@viveracqua.it', 'ops@example.com', 'non-un-indirizzo']))
        ->toHaveCount(2);
});

test('fuori dalla produzione il check e\' sempre ok: in sviluppo il segnaposto e\' giusto', function (): void {
    app()->detectEnvironment(static fn (): string => 'local');
    config(['health.notifications.mail.to' => 'ops@example.com']);

    expect(ContinuityAlertingCheck::new()->run()->status->equals(Status::ok()))->toBeTrue();
});

test('in produzione il segnaposto fa fallire il check, un indirizzo vero no', function (): void {
    app()->detectEnvironment(static fn (): string => 'production');
    // Gli altri due valori del check vanno buoni, altrimenti il verdetto misura loro.
    config([
        'health.notifications.mail.to' => 'ops@example.com',
        'backup.notifications.mail.to' => 'backup@viveracqua.it',
        'filesystems.disks.backup.driver' => 's3',
    ]);

    $result = ContinuityAlertingCheck::new()->run();
    expect($result->status->equals(Status::failed()))->toBeTrue()
        ->and($result->getNotificationMessage())->toContain('HEALTH_ALERT_EMAIL');

    config(['health.notifications.mail.to' => 'sistemi@viveracqua.it']);
    expect(ContinuityAlertingCheck::new()->run()->status->equals(Status::ok()))->toBeTrue();
});

test('registrato da GetHealthChecksAction', function (): void {
    $classes = array_map(
        static fn (Check $check): string => $check::class,
        app(GetHealthChecksAction::class)->execute(),
    );

    expect($classes)->toContain(ContinuityAlertingCheck::class);
});

test('quinto giro: APP_ENV alias produzione non dice ok senza guardare gli allarmi', function (): void {
    foreach (['Production', 'prod-eu', 'live'] as $env) {
        app()->detectEnvironment(static fn (): string => $env);
        $result = ContinuityAlertingCheck::new()->run();
        expect($result->status->equals(Status::failed()))->toBeTrue()
            ->and($result->getNotificationMessage())->toContain('APP_ENV');
    }
});

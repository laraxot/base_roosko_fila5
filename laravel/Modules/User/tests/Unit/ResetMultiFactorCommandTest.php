<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use Illuminate\Testing\PendingCommand;
use Modules\Activity\Models\Activity;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Tests\TestCase;
use Webmozart\Assert\Assert;

use function Safe\json_decode;

/*
 * Dispositivo perso senza codici di recupero (module_quaeris_fila5#118): il fornitore azzera il
 * secondo fattore e al login successivo l'utente lo configura di nuovo.
 */

uses(TestCase::class);

test('user:reset-mfa azzera app di autenticazione e codici di recupero', function (): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
    $user->saveAppAuthenticationRecoveryCodes(['codice-uno', 'codice-due']);
    expect($user->refresh()->getAppAuthenticationSecret())->not->toBeNull();

    $command = $this->artisan('user:reset-mfa', ['--email' => mb_strtoupper((string) $user->email), '--ticket' => 'REQ-2026/0042']);
    Assert::isInstanceOf($command, PendingCommand::class);
    // run() subito: un PendingCommand tenuto in variabile parte solo quando viene distrutto,
    // cioe' dopo le asserzioni qui sotto.
    $command->assertSuccessful()->run();

    $user->refresh();
    expect($user->getAppAuthenticationSecret())->toBeNull()
        ->and($user->getAppAuthenticationRecoveryCodes())->toBeNull();
});

test('user:reset-mfa rifiuta un\'email sconosciuta o non valida', function (string $email): void {
    $command = $this->artisan('user:reset-mfa', ['--email' => $email, '--ticket' => 'REQ-2026/0042']);
    Assert::isInstanceOf($command, PendingCommand::class);
    $command->assertFailed();
})->with(['nessuno@example.com', 'non-una-email']);

/*
 * #371 (20/12/2026, claude-swarm-I): il reset assistito richiede il riferimento della richiesta
 * con la verifica dell'identita' e lascia una riga nel registro. Scritti in corsia senza vendor:
 * non eseguiti.
 */

test('user:reset-mfa senza riferimento valido non azzera niente', function (?string $ticket): void {
    $user = UserFactory::new()->createOne(['email' => 'mfa-ticket.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $arguments = ['--email' => (string) $user->email];
    if ($ticket !== null) {
        $arguments['--ticket'] = $ticket;
    }
    $command = $this->artisan('user:reset-mfa', $arguments);
    Assert::isInstanceOf($command, PendingCommand::class);
    $command->assertFailed()->run();

    expect($user->refresh()->getAppAuthenticationSecret())->not->toBeNull();
})->with([
    'assente' => [null],
    'vuoto' => ['   '],
    'troppo corto' => ['ab'],
    'con email' => ['chiesto da mario@example.com'],
    'email nuda' => ['mario@example.com'],
    'con spazi' => ['REQ 42'],
]);

test('il reset scrive user.mfa.reset nel registro con canale e riferimento, senza email', function (): void {
    if (! Schema::connection((new Activity)->getConnectionName())->hasTable('activity_log')) {
        $this->markTestSkipped('activity_log assente nel database di test');
    }
    config(['activitylog.enabled' => true]);
    $user = UserFactory::new()->createOne(['email' => 'mfa-log.'.uniqid().'@example.com']);
    $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

    $command = $this->artisan('user:reset-mfa', ['--email' => (string) $user->email, '--ticket' => 'REQ-2026/0042']);
    Assert::isInstanceOf($command, PendingCommand::class);
    $command->assertSuccessful()->run();

    $row = Activity::query()
        ->where('description', ResetAppAuthenticationAction::LOG_EVENT)
        ->where('subject_id', $user->getKey())
        ->latest('id')
        ->first();
    Assert::isInstanceOf($row, Activity::class);
    $raw = $row->getRawOriginal('properties');
    Assert::string($raw);

    $properties = json_decode($raw, true);

    expect($properties)->toBe(['channel' => 'cli', 'ticket' => 'REQ-2026/0042'])
        ->and($raw)->not->toContain('example.com')
        ->and($raw)->not->toContain('JBSWY3DPEHPK3PXP');
});

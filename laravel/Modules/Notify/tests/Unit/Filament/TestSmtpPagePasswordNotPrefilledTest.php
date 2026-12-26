<?php

declare(strict_types=1);

use Modules\Notify\Filament\Clusters\Test\Pages\SendEmail;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/**
 * La password SMTP non deve raggiungere il browser.
 *
 * La pagina Test SMTP precompila il form con `mail.mailers.smtp`, che contiene
 * `password` (`config/mail.php:49`, da `MAIL_PASSWORD`). Il campo del form non ha
 * `->default()` — c'e' un commento che lo dice — ma `fill()` scrive lo stato di OGNI
 * chiave che gli si passa, e `->revealable()` mostra il valore in chiaro con un clic.
 * Cosi' la password di un account Mailtrap e' finita in uno screenshot pubblicato su tre
 * repository pubblici (base_quaeris_fila5#284).
 *
 * Nessuna query: `smtpFormState()` legge solo la configurazione, ed e' per questo che
 * esiste come metodo a se'. Montare la pagina vorrebbe un pannello Filament, un utente
 * super-admin e le tabelle dei permessi, che i database di test non hanno — provato, e
 * il test moriva sul ruolo invece che sull'invariante.
 *
 * Il terzo test e' la controprova: togliere la password «funzionerebbe» anche svuotando
 * tutto il form, che non e' la correzione voluta.
 */
const TEST_SMTP_PASSWORD_SENTINEL = 'sentinella-non-deve-uscire-7f3a91';

/** @return array<string, mixed> */
function testSmtpPageFormState(): array
{
    $method = new ReflectionMethod(SendEmail::class, 'smtpFormState');

    /** @var array<string, mixed> $state */
    $state = $method->invoke(new SendEmail);

    return $state;
}

beforeEach(function (): void {
    config([
        'mail.mailers.smtp.host' => 'smtp.esempio.test',
        'mail.mailers.smtp.port' => 2525,
        'mail.mailers.smtp.username' => 'utente-di-prova',
        'mail.mailers.smtp.password' => TEST_SMTP_PASSWORD_SENTINEL,
        'mail.mailers.smtp.encryption' => 'tls',
    ]);
});

test('la password SMTP non entra nello stato del form', function (): void {
    // L'assenza della chiave, non una stringa vuota: dice anche che nessuno la scrive.
    Assert::assertArrayNotHasKey(
        'password',
        testSmtpPageFormState(),
        'La password SMTP e\' nello stato del form.'
    );
});

test('la password SMTP non entra nello stato sotto nessun\'altra chiave', function (): void {
    Assert::assertNotContains(
        TEST_SMTP_PASSWORD_SENTINEL,
        testSmtpPageFormState(),
        'La password SMTP e\' nello stato del form sotto un\'altra chiave.'
    );
});

test('gli altri campi SMTP restano precompilati', function (): void {
    $state = testSmtpPageFormState();

    Assert::assertSame('smtp.esempio.test', $state['host'] ?? null);
    Assert::assertSame(2525, $state['port'] ?? null);
    Assert::assertSame('utente-di-prova', $state['username'] ?? null);
    Assert::assertSame('tls', $state['encryption'] ?? null);
});

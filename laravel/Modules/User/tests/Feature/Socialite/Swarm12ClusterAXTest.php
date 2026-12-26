<?php

declare(strict_types=1);

use Modules\User\Models\SsoProvider;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * QA avversaria dodicesimo giro cluster AX (#84): email IdP con spazi
 * Unicode/invisibili/bidi accettata come identita', dominio con @@ o
 * etichetta oltre i limiti DNS, chiavi canoniche duplicate in whitelist e
 * role_mapping decise dalla prima riga (on/off e ruoli), elenchi ruoli
 * separati da a-capo o pipe letti come un unico ruolo inesistente.
 */
uses(TestCase::class);

test('email con invisibili o spazi Unicode non e un identita SSO (#84)', function (string $email): void {
    Assert::assertNull(SsoProvider::emailDomain($email));
})->with([
    'NBSP davanti' => ["\u{00A0}utente@gestore.it"],
    'NBSP dopo dominio' => ["utente@gestore.it\u{00A0}"],
    'ZWSP nel locale' => ["uten\u{200B}te@gestore.it"],
    'bidi nel locale' => ["utente\u{202E}@gestore.it"],
    'word joiner nel dominio' => ["utente@ges\u{2060}tore.it"],
    'UTF-8 invalido' => ["utente\xB1@gestore.it"],
]);

test('email vera con bordi ASCII resta valida (#84)', function (): void {
    Assert::assertSame('gestore.it', SsoProvider::emailDomain('  Utente@GESTORE.IT.  '));
});

test('dominio whitelist rispetta forma e limiti DNS (#84)', function (?string $expected, string $domain): void {
    Assert::assertSame($expected, SsoProvider::normalizeDomain($domain));
})->with([
    'una chiocciola' => ['gestore.it', '@gestore.it'],
    'due chiocciole' => [null, '@@gestore.it'],
    'un punto finale' => ['gestore.it', 'gestore.it.'],
    'due punti finali' => [null, 'gestore.it..'],
    'etichetta 64' => [null, str_repeat('a', 64).'.it'],
    'totale oltre 253' => [null, str_repeat('a.', 130).'it'],
]);

test('whitelist con stessa voce canonica accesa e spenta chiude (#84)', function (): void {
    Assert::assertSame([], SsoProvider::whitelistDomains(['gestore.it' => false, '@GESTORE.IT.' => true]));
    Assert::assertSame([], SsoProvider::whitelistDomains(['gestore.it' => true, '@GESTORE.IT.' => 'off']));
    Assert::assertSame(['gestore.it'], SsoProvider::whitelistDomains(['gestore.it' => true, '@GESTORE.IT.' => true]));
});

test('role_mapping con chiavi canoniche duplicate in conflitto non assegna (#84)', function (): void {
    $provider = new SsoProvider(['role_mapping' => [
        'gestore.it' => 'operator',
        '@GESTORE.IT.' => 'admin',
        'default' => 'user',
        "gruppo\u{00A0}" => 'operator',
        'gruppo' => 'admin',
    ]]);

    Assert::assertSame(['user'], $provider->roleNamesForEmail('utente@gestore.it'));
    Assert::assertSame([], $provider->mapRoles(['gruppo']));
});

test('role_mapping duplicato concorde e separatori a-capo pipe (#84)', function (): void {
    $provider = new SsoProvider(['role_mapping' => [
        'gestore.it' => "operator\neditor|auditor",
        '@GESTORE.IT.' => 'operator, editor; auditor',
    ]]);

    Assert::assertSame(['operator', 'editor', 'auditor'], $provider->roleNamesForEmail('utente@gestore.it'));
});

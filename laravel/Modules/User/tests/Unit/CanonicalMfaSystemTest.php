<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Un solo impianto 2FA nel modulo User: l'MFA nativa di Filament 5 (laraxot/module_quaeris_fila5#117,
 * story User 183). L'impianto 1 (due interfacce senza implementazioni, colonne `two_factor_*`) resta nel codice perche'
 * User e' condiviso con altri progetti, ma e' marcato superato: questa guardia fa fallire chi lo riattiva per
 * errore, cioe' chi scrive un terzo impianto «per accendere la 2FA».
 *
 * Test puro (lettura sorgenti + reflection), nessun database.
 */

/** @return list<string> percorsi dei file di `Modules/*\/app` che dichiarano di implementare/estendere un'interfaccia superata */
function legacyTwoFactorDeclarers(): array
{
    $files = Finder::create()
        ->files()
        ->in(dirname(__DIR__, 3))
        ->name('*.php')
        ->path('#^[^/]+/app/#')
        ->notName(['TwoFactorAuthenticatableContract.php', 'TwoFactorAuthenticationProvider.php']);

    $declarers = [];
    foreach ($files as $file) {
        $source = file_get_contents($file->getPathname());
        if (preg_match('/\b(?:implements|extends)\b[^{;]*\bTwoFactor(?:AuthenticatableContract|AuthenticationProvider)\b/s', $source) === 1) {
            $declarers[] = $file->getRelativePathname();
        }
    }

    return $declarers;
}

test('nessuna classe implementa le interfacce dell\'impianto 2FA superato', function (): void {
    expect(legacyTwoFactorDeclarers())->toBe([]);
});

// Si legge il sorgente, non la classe: PHPStan segnala come deprecato ogni riferimento a `::class` di un'interfaccia @deprecated.
test('le due interfacce superate portano @deprecated con il rimando a Filament', function (string $file): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/app/Contracts/'.$file);

    expect($source)->toContain('@deprecated')->toContain('Filament');
})->with([
    'TwoFactorAuthenticatableContract.php',
    'TwoFactorAuthenticationProvider.php',
]);

// Solo la configurazione di produzione: chi sviluppa in locale puo' scegliere `optional` o `disabled` in
// `config/local/quaeris/xra.php` (decisione del 2026-12-15, laraxot/module_quaeris_fila5#71). Il test legge il
// file dal repository: non gira sul server e non si collega alla produzione.
test('il dominio Quaeris di produzione dichiara l\'MFA obbligatoria in xra.php, non solo per default', function (string $file): void {
    /** @var array<string, mixed> $xra */
    $xra = require dirname(__DIR__, 4).'/config/'.$file;

    expect($xra['multi_factor_authentication'] ?? null)->toBe('required');
})->with([
    'it/quaeris/xra.php',
]);

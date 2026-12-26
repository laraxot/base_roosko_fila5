<?php

declare(strict_types=1);

/*
 * Guard anti-PII/anti-produzione per l'esempio di configurazione staging
 * (REQ-37/38, module_quaeris_fila5#75). Test puramente su file: nessun DB,
 * nessuna rete. Se .env.staging.example viene rinominato, aggiornare qui.
 */

use function Safe\file_get_contents;
use function Safe\preg_match_all;

function stagingEnvExampleContents(): string
{
    // .../laravel/Modules/Xot/tests/Unit/Docs -> .../laravel
    $path = dirname(__DIR__, 5).'/.env.staging.example';

    expect(is_file($path))->toBeTrue('.env.staging.example mancante: '.$path);

    return file_get_contents($path);
}

it('dichiara un ambiente staging con debug spento e mail non reale', function (): void {
    $env = stagingEnvExampleContents();

    expect($env)->toContain('APP_ENV=staging')
        ->and($env)->toContain('APP_DEBUG=false')
        ->and($env)->toMatch('/^MAIL_MAILER=(log|array)$/m');
});

it('punta solo a database *_staging', function (): void {
    $env = stagingEnvExampleContents();

    preg_match_all('/^#?\s*DB_DATABASE[A-Z_]*=(\S+)$/m', $env, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $database) {
        expect($database)->toEndWith('_staging');
    }
});

it('dichiara cookie di sessione sicuri come in produzione (#76)', function (): void {
    // Staging gira su HTTPS (APP_URL https): senza queste righe il template nasceva con
    // SESSION_SECURE_COOKIE assente (null) e SESSION_ENCRYPT=false di default.
    $env = stagingEnvExampleContents();

    expect($env)->toMatch('/^SESSION_SECURE_COOKIE=true$/m')
        ->and($env)->toMatch('/^SESSION_ENCRYPT=true$/m')
        ->and($env)->toMatch('/^SESSION_HTTP_ONLY=true$/m')
        ->and($env)->toMatch('/^SESSION_SAME_SITE=lax$/m');
});

it('non contiene segreti ne dati personali reali, solo placeholder', function (): void {
    $env = stagingEnvExampleContents();

    // Ogni valore sensibile deve restare un placeholder __...__.
    preg_match_all('/^(APP_KEY|DB_USERNAME|DB_PASSWORD|DB_HOST)=(\S+)$/m', $env, $matches, PREG_SET_ORDER);

    expect($matches)->not->toBeEmpty();

    foreach ($matches as [, $key, $value]) {
        expect($value)->toMatch('/^__[A-Z0-9_]+__$/', $key.' deve restare un placeholder');
    }

    // Nessun indirizzo email con dominio non di esempio.
    preg_match_all('/[\w.+-]+@([\w-]+(?:\.[\w-]+)+)/', $env, $emails);

    foreach ($emails[1] as $domain) {
        expect(strtolower($domain))->toMatch('/(^|\.)(example\.(com|org|net|invalid)|test|invalid)$/');
    }
});

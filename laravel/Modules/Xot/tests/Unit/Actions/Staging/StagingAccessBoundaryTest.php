<?php

declare(strict_types=1);

use Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction;
use Webmozart\Assert\Assert;

/*
 * quaeris-tv/base_quaeris_fila5#396 (M09, NT artt. 6, 8.1 i): URL dedicato ai
 * gestori e controlli di accesso distinti. APP_URL non deve essere l'URL
 * applicativo di produzione ne' un suo dominio padre, e SESSION_DOMAIN non
 * deve condividere il cookie di sessione con la produzione.
 * Doc: Modules/Xot/docs/staging-url-gestori-e-cookie-di-sessione.md
 * Action pura: niente applicazione, niente database.
 */

/**
 * @param  list<string>|null  $productionAppHosts
 * @return list<string>
 */
function stagingAccessViolations(
    ?array $productionAppHosts = ['quaeris.ente.it'],
    ?string $sessionDomain = null,
    ?string $appUrl = 'https://staging.ente.it',
): array {
    return (new GetStagingViolationsByEnvironmentAction)->execute(
        false,
        'log',
        ['mysql' => [
            'driver' => 'mysql', 'host' => 'db-staging.ente.it', 'database' => 'quaeris_data_staging',
            'username' => 'quaeris_staging', 'password_declared' => true,
        ]],
        '_staging',
        ['quaeris_data'],
        ['db-prod.ente.it'],
        ['log', 'array'],
        ['secure' => true, 'encrypt' => true, 'http_only' => true, 'same_site' => 'lax'],
        'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
        $appUrl,
        'log',
        ['queue_connection' => 'database', 'queue_prefix' => null, 'cache_store' => 'database', 'cache_prefix' => null, 'default_disk' => 'local', 'disk_bucket' => null],
        $sessionDomain,
        $productionAppHosts,
    );
}

test('#396: URL dedicato e cookie host-only passano', function (): void {
    expect(stagingAccessViolations())->toBe([])
        ->and(stagingAccessViolations(sessionDomain: 'staging.ente.it'))->toBe([])
        ->and(stagingAccessViolations(sessionDomain: ''))->toBe([]);
});

test('#396: chiamante diretto senza host applicativi resta compatibile', function (): void {
    expect(stagingAccessViolations(productionAppHosts: null))->toBe([]);
});

test('#396: elenco host applicativi di produzione vuoto, placeholder o wildcard blocca', function (array $hosts): void {
    // Il dataset e' list<string>: verificato elemento per elemento, niente cast.
    $hostList = [];
    foreach ($hosts as $host) {
        Assert::string($host);
        $hostList[] = $host;
    }
    expect(implode("\n", stagingAccessViolations(productionAppHosts: $hostList)))
        ->toContain('STAGING_PRODUCTION_APP_HOSTS');
})->with([
    'vuoto' => [[]],
    'solo spazi' => [['  ']],
    'placeholder' => [['__PRODUCTION_APP_HOSTS_COMMA_SEPARATED__']],
    'wildcard' => [['*.ente.it']],
]);

test('#396: APP_URL uguale all URL applicativo di produzione blocca, anche scritto diverso', function (string $production): void {
    expect(implode("\n", stagingAccessViolations(productionAppHosts: [$production], appUrl: 'https://quaeris.ente.it')))
        ->toContain('URL dedicato');
})->with([
    'identico' => ['quaeris.ente.it'],
    'maiuscole' => ['Quaeris.Ente.IT'],
    'punto finale' => ['quaeris.ente.it.'],
    'URL intero' => ['https://quaeris.ente.it/admin'],
    'con porta' => ['quaeris.ente.it:443'],
]);

test('#396: APP_URL dominio padre della produzione blocca', function (): void {
    expect(implode("\n", stagingAccessViolations(productionAppHosts: ['app.ente.it'], appUrl: 'https://ente.it')))
        ->toContain('dominio padre');
});

test('#396: SESSION_DOMAIN padre condivide la sessione con la produzione', function (string $domain): void {
    $violations = implode("\n", stagingAccessViolations(sessionDomain: $domain));
    expect($violations)->toContain('SESSION_DOMAIN non e\' l\'host di APP_URL')
        ->and($violations)->toContain('copre un host applicativo di produzione');
})->with([
    'col punto' => ['.ente.it'],
    'senza punto' => ['ente.it'],
    'maiuscole' => ['.ENTE.IT'],
]);

test('#396: SESSION_DOMAIN uguale allo staging ma sopra un host di produzione blocca', function (): void {
    expect(implode("\n", stagingAccessViolations(productionAppHosts: ['app.staging.ente.it'], sessionDomain: '.staging.ente.it')))
        ->toContain('copre un host applicativo di produzione');
});

test('#396: SESSION_DOMAIN di un altro dominio o placeholder blocca', function (string $domain, string $fragment): void {
    expect(implode("\n", stagingAccessViolations(sessionDomain: $domain)))->toContain($fragment);
})->with([
    'altro dominio' => ['altro.it', 'SESSION_DOMAIN non e\' l\'host di APP_URL'],
    'placeholder' => ['__SESSION_DOMAIN__', 'placeholder'],
]);

test('#396: APP_URL sottodominio della produzione blocca (cookie tossing)', function (string $appUrl): void {
    expect(implode("\n", stagingAccessViolations(productionAppHosts: ['quaeris.ente.it'], appUrl: $appUrl)))
        ->toContain('sottodominio di un host applicativo di produzione');
})->with([
    'figlio diretto' => ['https://staging.quaeris.ente.it'],
    'nipote' => ['https://gestori.staging.quaeris.ente.it'],
    'maiuscole' => ['https://STAGING.Quaeris.Ente.It'],
]);

test('#396: un nome fratello o con suffisso simile non e\' un sottodominio', function (string $appUrl): void {
    expect(implode("\n", stagingAccessViolations(productionAppHosts: ['quaeris.ente.it'], appUrl: $appUrl)))
        ->not->toContain('sottodominio');
})->with([
    'fratello' => ['https://staging.ente.it'],
    'suffisso senza punto' => ['https://stagingquaeris.ente.it'],
]);

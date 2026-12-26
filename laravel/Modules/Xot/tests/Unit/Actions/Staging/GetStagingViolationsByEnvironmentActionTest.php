<?php

declare(strict_types=1);

use Modules\Xot\Actions\Staging\GetStagingViolationsByEnvironmentAction;

/*
 * module_quaeris_fila5#75 (REQ-37/38): lo staging non deve poter puntare a produzione, avere debug o spedire mail vere.
 * L'Action e' pura (riceve la configurazione): niente applicazione, niente database.
 */

/**
 * @param  array<string, array{driver?: string|null, database?: string|null, host?: string|list<string>|null, url?: string|null, urls?: list<string>, username?: string|null, port?: int|string|null, unix_socket?: string|null, password_declared?: bool, variants?: list<array{database?: string|null, host?: string|list<mixed>|null, username?: string|null, unix_socket?: string|null, url?: string|null, password_declared?: bool, port?: int|string|null}>}>  $connections  stessa forma di GetStagingViolationsByEnvironmentAction::execute()
 * @param  list<string>  $productionDatabases
 * @param  list<string>  $productionHosts
 * @param  array{secure?: bool|null, encrypt?: bool|null, http_only?: bool|null, same_site?: string|null}|null  $session
 * @param  list<string>  $allowedMailers
 * @return list<string>
 */
function stagingViolations(
    array $connections,
    array $productionDatabases = ['quaeris_data', 'quaeris_user'],
    array $productionHosts = ['db-prod.ente.it'],
    bool $debug = false,
    string $mailer = 'log',
    ?array $session = ['secure' => true, 'encrypt' => true, 'http_only' => true, 'same_site' => 'lax'],
    string $databaseSuffix = '_staging',
    ?string $appKey = 'kX9f2Qw8Zp4Lm7Rt3Vb6Ns1Hd5Jc0GaE',
    array $allowedMailers = ['log', 'array'],
    ?string $appUrl = 'https://staging.ente.it',
    ?string $mailerTransport = 'log',
): array {
    return (new GetStagingViolationsByEnvironmentAction)->execute($debug, $mailer, $connections, $databaseSuffix, $productionDatabases, $productionHosts, $allowedMailers, $session, $appKey, $appUrl, $mailerTransport, ['queue_connection' => 'database', 'queue_prefix' => null, 'cache_store' => 'database', 'cache_prefix' => null, 'default_disk' => 'local', 'disk_bucket' => null]);
}

test('uno staging con database *_staging, niente debug e mail su log e isolato', function (): void {
    expect(stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'user' => ['driver' => 'mysql', 'database' => 'quaeris_user_staging', 'host' => 'db-staging'],
    ]))->toBe([]);
});

test('un database che non finisce per il suffisso e una violazione', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data', 'host' => 'db-staging']]);

    expect($violations)->toHaveCount(2)
        ->and($violations[0])->toContain('non finisce per')
        ->and($violations[1])->toContain('database di produzione');
});

test('un database di produzione col suffisso giusto resta una violazione, senza distinguere le maiuscole', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'Quaeris_Data_Staging', 'host' => 'db-staging']],
        productionDatabases: ['quaeris_data_staging'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('produzione');
});

test('con l\'elenco dei database di produzione vuoto non si da il via libera', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']], productionDatabases: []);

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('STAGING_PRODUCTION_DATABASES');
});

test('un host di produzione e una violazione anche se il nome del database e giusto', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'DB-PROD.ente.it']],
        productionHosts: ['db-prod.ente.it'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('host di produzione');
});

test('debug acceso e un mailer che consegna sono violazioni', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']], debug: true, mailer: 'smtp');

    expect($violations)->toHaveCount(2)
        ->and($violations[0])->toContain('APP_DEBUG')
        ->and($violations[1])->toContain('smtp');
});

test('sqlite e memoria non contano come prova di isolamento', function (): void {
    expect(stagingViolations([
        'sqlite' => ['driver' => 'sqlite', 'database' => '/x/quaeris_staging.sqlite'],
        'memory' => ['driver' => 'mysql', 'database' => ':memory:'],
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
    ]))->toBe([]);
});

test('cookie di sessione non sicuri in staging sono violazioni (#76)', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    // Assente (null) non e un via libera: SESSION_SECURE_COOKIE non dichiarato = violazione.
    expect(stagingViolations($connections, session: null))->toHaveCount(1)
        ->and(stagingViolations($connections, session: null)[0])->toContain('SESSION_SECURE_COOKIE');

    $violations = stagingViolations($connections, session: ['secure' => false, 'encrypt' => false, 'http_only' => false, 'same_site' => 'none']);
    expect($violations)->toHaveCount(4)
        ->and(implode(' ', $violations))->toContain('SESSION_SECURE_COOKIE')
        ->toContain('SESSION_ENCRYPT')
        ->toContain('SESSION_HTTP_ONLY')
        ->toContain('SESSION_SAME_SITE');

    // SameSite=strict e piu restrittivo di lax: ammesso.
    expect(stagingViolations($connections, session: ['secure' => true, 'encrypt' => true, 'http_only' => true, 'same_site' => 'strict']))->toBe([]);
});

test('senza nessuna connessione verificabile non si dichiara lo staging isolato', function (): void {
    // Fail-closed: config vuota o solo connessioni saltate (sqlite/memoria/senza database)
    // non e una prova di isolamento, e prima passava con zero violazioni.
    expect(stagingViolations([]))->toHaveCount(1)
        ->and(stagingViolations([])[0])->toContain('Nessuna connessione')
        ->and(stagingViolations([
            'sqlite' => ['driver' => 'sqlite', 'database' => '/x/quaeris_staging.sqlite'],
            'memory' => ['driver' => 'mysql', 'database' => ':memory:'],
        ]))->toHaveCount(1);
});

test('i placeholder dell esempio non sostituiti sono violazioni, non configurazione', function (): void {
    // Copiare .env.staging.example senza compilarlo: elenco produzione e host restano
    // __PLACEHOLDER__, il database ha il suffisso giusto e prima il check usciva 0.
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '__STAGING_DB_HOST__']],
        productionDatabases: ['__PRODUCTION_DB_NAMES_COMMA_SEPARATED__'],
    );

    expect(implode(' ', $violations))->toContain('placeholder');

    expect(stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
        appKey: '__GENERATE_ON_STAGING_ONLY__',
    ))->toHaveCount(1)
        ->and(stagingViolations(
            ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
            appKey: null,
        ))->toHaveCount(1);
});

test('un host di produzione con porta o punto finale resta un host di produzione', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'DB-PROD.ente.it.:3306']],
        productionHosts: ['db-prod.ente.it'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('host di produzione');
});

test('gli host read/write in lista si controllano tutti', function (): void {
    // Laravel ammette host come lista (read/write): prima il comando li riduceva a null
    // e la connessione passava senza controllo sull host.
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => ['db-staging', 'db-prod.ente.it']]],
        productionHosts: ['db-prod.ente.it'],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('host di produzione');
});

test('un suffisso database vuoto non e un via libera', function (): void {
    // str_ends_with($db, '') e sempre true: con il suffisso vuoto ogni database passava.
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data', 'host' => 'db-staging']],
        productionDatabases: ['altro_db_produzione'],
        databaseSuffix: '',
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('suffisso');
});

/*
 * Terzo giro #75 — QA avversaria: staging che sembra isolato e non lo e.
 * Staging reale dimostrato resta 0%: qui si chiudono solo i via libera falsi.
 */
test('terzo giro: senza elenco host di produzione non si esclude lo stesso server', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
        productionHosts: [],
    );

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('STAGING_PRODUCTION_HOSTS');

    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
        productionHosts: ['__PRODUCTION_DB_HOSTS__'],
    );
    expect(implode(' ', $violations))->toContain('placeholder');
});

test('terzo giro: connessione senza host non prova nessuna separazione', function (): void {
    $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging']]);

    expect($violations)->toHaveCount(1)->and($violations[0])->toContain('host');
});

test('terzo giro: host di esempio o placeholder in minuscolo non e un host', function (): void {
    foreach (['db.example.com', 'db-staging.invalid', '__staging_db_host__', 'changeme'] as $host) {
        $violations = stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => $host]]);
        expect($violations)->not->toBe([]);
    }
});

test('terzo giro: APP_KEY malformata non e una chiave', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    foreach (['abc', 'base64:non-base64!!', 'base64:AAAA'] as $key) {
        expect(stagingViolations($connections, appKey: $key))->toHaveCount(1);
    }
});

test('terzo giro: mailer reali nella lista ammessa, driver ignoto, stesso database due volte', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    expect(implode(' ', stagingViolations($connections, allowedMailers: ['log', 'smtp'])))->toContain('mailer');
    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => null, 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
    )))->toContain('driver');
    expect(implode(' ', stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'user' => ['driver' => 'mysql', 'database' => 'Quaeris_Data_Staging', 'host' => 'db-staging'],
    ])))->toContain('stesso database');
});

/*
 * Quarto giro #75 — QA avversaria: staging sembra isolato (host e database *_staging
 * dichiarati) e punta a produzione via DB_URL, alias o account onnipotente.
 * Staging reale dimostrato resta 0%.
 */
test('quarto giro: DB_URL scavalca host e database dichiarati e si controlla quello', function (): void {
    $violations = stagingViolations(['mysql' => [
        'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging',
        'url' => 'mysql://utente@db-prod.ente.it/quaeris_data',
    ]]);
    expect(implode(' ', $violations))->toContain('produzione');

    // Anche una variante read/write via urls: conta ogni URL dichiarato.
    $violations = stagingViolations(['mysql' => [
        'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging',
        'urls' => ['mysql://utente@db-staging/quaeris_data_staging', 'mysql://utente@db-prod.ente.it/quaeris_data_staging'],
    ]]);
    expect(implode(' ', $violations))->toContain('host di produzione');

    foreach (['mysql://utente@db-staging/__DB__', 'non-un-url', 'mysql://utente@db-staging/quaeris_data_staging?database=quaeris_data'] as $url) {
        $violations = stagingViolations(['mysql' => [
            'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'url' => $url,
        ]]);
        expect($violations)->not->toBe([]);
    }
});

test('quarto giro: account root o vuoto non ha GRANT separati', function (): void {
    foreach (['root', 'ROOT', 'admin', 'postgres', '', '__STAGING_DB_USER__'] as $username) {
        $violations = stagingViolations(['mysql' => [
            'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => $username,
        ]]);
        expect(implode(' ', $violations))->toContain('GRANT');
    }
    expect(stagingViolations(['mysql' => [
        'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'quaeris_staging',
    ]]))->toBe([]);
    // Username anche dentro DB_URL.
    $violations = stagingViolations(['mysql' => [
        'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging',
        'url' => 'mysql://root@db-staging/quaeris_data_staging',
    ]]);
    expect(implode(' ', $violations))->toContain('GRANT');
});

test('quarto giro: alias loopback e host di produzione con schema sono lo stesso server', function (): void {
    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'localhost']],
        productionHosts: ['127.0.0.1'],
    )))->toContain('host di produzione');
    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '[::1]']],
        productionHosts: ['::1'],
    )))->toContain('host di produzione');
    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-prod.ente.it']],
        productionHosts: ['https://db-prod.ente.it:3306'],
    )))->toContain('host di produzione');
});

test('quarto giro: APP_KEY a byte ripetuto, suffisso generico, database uguale al suffisso', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    foreach (['base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'] as $key) {
        expect(stagingViolations($connections, appKey: $key))->toHaveCount(1);
    }
    foreach (['g', '_prod', '_'] as $suffix) {
        expect(implode(' ', stagingViolations($connections, databaseSuffix: $suffix)))->toContain('suffisso');
    }
    expect(stagingViolations(['mysql' => ['driver' => 'mysql', 'database' => '_staging', 'host' => 'db-staging']]))->not->toBe([]);
});

test('quarto giro: sqlite di produzione a fianco di mysql staging non e isolato', function (): void {
    $violations = stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'sqlite' => ['driver' => 'sqlite', 'database' => '/var/www/produzione/database.sqlite'],
    ]);
    expect(implode(' ', $violations))->toContain('sqlite');

    expect(implode(' ', stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'sqlite' => ['driver' => 'SQLite', 'database' => '/var/www/produzione/database.sqlite'],
    ])))->toContain('sqlite');

    expect(stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'sqlite' => ['driver' => 'sqlite', 'database' => ':memory:'],
    ]))->toBe([]);
});

test('quarto giro: mailer in maiuscolo ammesso, lista ammessi vuota no, placeholder con graffe', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    expect(stagingViolations($connections, mailer: 'LOG', allowedMailers: ['log']))->toBe([]);
    expect(implode(' ', stagingViolations($connections, allowedMailers: [])))->toContain('mailer');
    expect(stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '${STAGING_DB_HOST}']],
    ))->not->toBe([]);
    expect(implode(' ', stagingViolations($connections, productionDatabases: ['*'])))->toContain('placeholder');
});

test('quarto giro: stesso database via alias, porte diverse sono istanze diverse', function (): void {
    expect(implode(' ', stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'localhost'],
        'user' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '127.0.0.1'],
    ])))->toContain('stesso database');

    expect(stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'port' => 3306],
        'user' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'port' => 3307],
    ]))->toBe([]);
});

/*
 * Quinto giro #75 — QA avversaria: staging apparentemente vero (host e database
 * *_staging, mailer log, APP_URL https) che punta a produzione via transport
 * travestito, socket, read/write, alias loopback/Unicode o elenchi wildcard.
 * Staging reale dimostrato resta 0%.
 */
test('quinto giro: mailer log con transport smtp consegna a destinatari veri', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    expect(implode(' ', stagingViolations($connections, mailerTransport: 'smtp')))->toContain('transport');
    expect(stagingViolations($connections, mailerTransport: 'log'))->toBe([]);
});

test('quinto giro: APP_URL http, riservato o placeholder non e uno staging collaudabile', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    foreach (['http://staging.ente.it', 'https://staging.example.invalid', 'https://__STAGING_HOST__', ''] as $appUrl) {
        expect(implode(' ', stagingViolations($connections, appUrl: $appUrl)))->toContain('APP_URL');
    }
    expect(stagingViolations($connections, appUrl: 'https://staging.ente.it'))->toBe([]);
});

test('quinto giro: unix_socket scavalca host staging e punta al server locale', function (): void {
    $violations = stagingViolations(['mysql' => [
        'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging',
        'unix_socket' => '/var/run/mysqld/mysqld.sock',
    ]]);

    expect(implode(' ', $violations))->toContain('unix_socket');
});

test('quinto giro: varianti read/write con database produzione, root o socket non sono isolate', function (): void {
    $base = ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'];

    expect(implode(' ', stagingViolations(['mysql' => array_merge($base, [
        'variants' => [['database' => 'quaeris_data', 'host' => 'db-staging']],
    ])])))->toContain('produzione');
    expect(implode(' ', stagingViolations(['mysql' => array_merge($base, [
        'variants' => [['username' => 'root']],
    ])])))->toContain('GRANT');
    expect(implode(' ', stagingViolations(['mysql' => array_merge($base, [
        'variants' => [['unix_socket' => '/var/run/mysqld/mysqld.sock']],
    ])])))->toContain('unix_socket');
});

test('quinto giro: password assente e account onnipotenti con suffisso non hanno GRANT separati', function (): void {
    $base = ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'];

    expect(implode(' ', stagingViolations(['mysql' => array_merge($base, ['password_declared' => false])])))->toContain('password');
    foreach (['root@%', 'mysql.sys', 'debian-sys-maint', 'example_user'] as $username) {
        expect(implode(' ', stagingViolations(['mysql' => array_merge($base, ['username' => $username])])))->toContain('GRANT');
    }
});

test('quinto giro: elenchi produzione wildcard non escludono niente', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];

    expect(implode(' ', stagingViolations($connections, productionDatabases: ['quaeris_%'])))->toContain('wildcard');
    expect(implode(' ', stagingViolations($connections, productionHosts: ['*.ente.it'])))->toContain('wildcard');
});

test('quinto giro: alias loopback, porta di default e host Unicode sono lo stesso server', function (): void {
    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '127.0.0.2']],
        productionHosts: ['127.0.0.1'],
    )))->toContain('host di produzione');

    expect(implode(' ', stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'localhost', 'port' => 3306],
        'user' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '127.0.0.2'],
    ])))->toContain('stesso database');

    expect(implode(' ', stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'ｄｂ-prod.ente.it']],
        productionHosts: ['db-prod.ente.it'],
    )))->toContain('host di produzione');
});

test('quinto giro: DB_URL con query socket, SSL spento o chiave codificata scavalca', function (): void {
    $base = ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'];

    foreach ([
        'mysql://utente@db-staging/quaeris_data_staging?unix_socket=/var/run/mysqld.sock',
        'mysql://utente@db-staging/quaeris_data_staging?sslmode=disable',
        'mysql://utente@db-staging/quaeris_data_staging?host%3ddb-prod.ente.it',
    ] as $url) {
        expect(implode(' ', stagingViolations(['mysql' => array_merge($base, ['url' => $url])])))->toContain('DB_URL');
    }
});

test('quinto giro: connessione senza database a fianco di una valida non passa in silenzio', function (): void {
    $violations = stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'user' => ['driver' => 'mysql', 'database' => '', 'host' => 'db-staging'],
    ]);
    expect(implode(' ', $violations))->toContain('database');

    $violations = stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'sqlite' => ['driver' => 'sqlite', 'database' => null],
    ]);
    expect(implode(' ', $violations))->toContain('sqlite');
});

/* Sesto giro QA avversaria (#75): staging apparentemente isolato che punta
   a produzione da APP_URL, da una connessione saltata o da DB_URL. */
test('APP_URL su un host di produzione dichiarato e una violazione', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
        productionHosts: ['db-prod.ente.it', 'app.ente.it'],
        appUrl: 'https://app.ente.it',
    );

    expect($violations)->not->toBe([])
        ->and(implode(' ', $violations))->toContain('APP_URL');
});

test('sqlite e memoria con DB_URL verso produzione non passano in silenzio', function (): void {
    $base = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    foreach ([
        ['driver' => 'sqlite', 'database' => '/x/quaeris_staging.sqlite', 'url' => 'mysql://root:segreto@db-prod.ente.it/quaeris_data'],
        ['driver' => 'mysql', 'database' => ':memory:', 'url' => 'mysql://root:segreto@db-prod.ente.it/quaeris_data'],
    ] as $sneaky) {
        $violations = stagingViolations([...$base, 'extra' => $sneaky]);
        expect($violations)->not->toBe([]);
    }
});

test('DB_URL senza username o password scavalca le credenziali dichiarate', function (): void {
    foreach ([
        'mysql://db-staging/quaeris_data_staging',
        'mysql://staging_user@db-staging/quaeris_data_staging',
        'pgsql://staging_user:segreto@db-staging/quaeris_data_staging',
    ] as $url) {
        $violations = stagingViolations(['mysql' => [
            'driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging',
            'username' => 'staging_user', 'password_declared' => true, 'url' => $url,
        ]]);
        expect($violations)->not->toBe([]);
    }
});

test('suffisso che dichiara anche produzione e host su dominio locale non isolano', function (): void {
    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging_prod', 'host' => 'db-staging']],
        databaseSuffix: '_staging_prod',
    );
    expect($violations)->not->toBe([]);

    $violations = stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db.ente.local']],
    );
    expect($violations)->not->toBe([]);
});

/* Ottavo giro QA avversaria (#75): parole che contengono test/dev, IP in
   forme alternative, IDN punycode e chiavi prevedibili. */
test('ottavo giro: suffisso latest/contest/stagingprod non dichiara staging', function (): void {
    foreach (['_latest', '_contest', '_stagingprod', '_devotion'] as $suffix) {
        $violations = stagingViolations(
            ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris'.$suffix, 'host' => 'db-staging']],
            databaseSuffix: $suffix,
        );
        expect($violations)->not->toBe([], $suffix);
    }
    $base = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    foreach (['/x/latest.sqlite', '/x/contest.sqlite'] as $file) {
        expect(stagingViolations([...$base, 's' => ['driver' => 'sqlite', 'database' => $file]]))
            ->not->toBe([], $file);
    }
    // Le forme vere restano ammesse.
    expect(stagingViolations($base))->toBe([]);
});

test('ottavo giro: loopback e host produzione in forme IP/IDN alternative non passano', function (): void {
    foreach (['2130706433', '0x7f000001', '0177.0.0.1', '127.1', '::ffff:127.0.0.1'] as $host) {
        $violations = stagingViolations(
            ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => $host]],
            productionHosts: ['localhost'],
        );
        expect($violations)->not->toBe([], $host);
    }
    // IPv6 espanso = compresso; punycode = Unicode: stesso host di produzione.
    expect(stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => '2001:0db8:0000:0000:0000:0000:0000:0001']],
        productionHosts: ['2001:db8::1'],
    ))->not->toBe([]);
    expect(stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'xn--mnchen-3ya.ente.it']],
        productionHosts: ['münchen.ente.it'],
    ))->not->toBe([]);
    // Anche da APP_URL.
    expect(stagingViolations(
        ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']],
        productionHosts: ['münchen.ente.it'],
        appUrl: 'https://xn--mnchen-3ya.ente.it',
    ))->not->toBe([]);
});

test('ottavo giro: APP_KEY sequenziale o periodica non e una chiave', function (): void {
    $base = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    foreach (['0123456789abcdefghijklmnopqrstuv', str_repeat('abcde', 6).'ab', 'base64:'.base64_encode(str_repeat('abcde', 6).'ab')] as $key) {
        expect(stagingViolations($base, appKey: $key))->not->toBe([]);
    }
});

test('ottavo giro: superuser e APP_URL/transport non dichiarati non passano', function (): void {
    $base = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'superuser', 'password_declared' => true]];
    expect(stagingViolations($base))->not->toBe([]);
    $ok = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    expect(stagingViolations($ok, appUrl: null))->not->toBe([])
        ->and(stagingViolations($ok, mailerTransport: null))->not->toBe([]);
});

/* Cluster AN (#75): DB_URL in variante read/write senza gli stessi controlli
   della base, suffisso prod con cifre, porta invalida, APP_URL loopback. */
test('cluster AN: DB_URL read/write con root, senza suffisso o schema alieno e violazione', function (): void {
    $base = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'staging_user', 'password_declared' => true]];
    foreach ([
        'mysql://root@db-staging/quaeris_copy',
        'mysql://staging_user@db-staging/quaeris_data_staging',
        'pgsql://staging_user:segreto-di-prova@db-staging/quaeris_data_staging',
        'mysql://staging_user:segreto-di-prova@db.example.com/quaeris_data_staging',
    ] as $url) {
        $connections = $base;
        $connections['mysql']['variants'] = [['url' => $url]];
        expect(stagingViolations($connections))->not->toBe([], $url);
    }
});

test('cluster AN: suffisso staging che dichiara anche prod con cifre non isola', function (): void {
    foreach (['_staging_prod2026', '_prod1_staging', '_staging_live2'] as $suffix) {
        $violations = stagingViolations(
            ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris'.$suffix, 'host' => 'db-staging', 'username' => 'u', 'password_declared' => true]],
            databaseSuffix: $suffix,
        );
        expect($violations)->not->toBe([], $suffix);
    }
});

test('cluster AN: porta invalida non rende distinto lo stesso database', function (): void {
    foreach ([0, 99999, -1] as $port) {
        $violations = stagingViolations([
            'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'u', 'password_declared' => true, 'port' => 3306],
            'user' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'u', 'password_declared' => true, 'port' => $port],
        ]);
        expect($violations)->not->toBe([], (string) $port);
    }
});

test('cluster AN: APP_URL loopback non e un host di staging', function (): void {
    $connections = ['mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging']];
    foreach (['https://localhost', 'https://127.0.0.1', 'https://[::1]', 'https://foo.localhost', 'https://2130706433'] as $url) {
        expect(stagingViolations($connections, appUrl: $url))->not->toBe([], $url);
    }
});

test('cluster AN: file sqlite che dichiara produzione non e staging', function (): void {
    $violations = stagingViolations([
        'mysql' => ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging'],
        'sqlite' => ['driver' => 'sqlite', 'database' => '/x/production_staging.sqlite'],
    ]);

    expect($violations)->not->toBe([]);
});

/* Cluster BD (#75): variante che svuota database/host, host vuoto in lista
   e porta DB_URL 0 non isolano. */
test('cluster BD: varianti vuote host vuoto e porta url zero sono violazioni', function (): void {
    $base = ['driver' => 'mysql', 'database' => 'quaeris_data_staging', 'host' => 'db-staging', 'username' => 'quaeris_staging', 'password_declared' => true];
    expect(stagingViolations(['mysql' => [...$base, 'variants' => [['database' => '']]]]))->not->toBe([]);
    expect(stagingViolations(['mysql' => [...$base, 'variants' => [['host' => ['']]]]]))->not->toBe([]);
    expect(stagingViolations(['mysql' => [...$base, 'host' => ['db-staging', '']]]))->not->toBe([]);
    expect(stagingViolations(['mysql' => [...$base,
        'url' => 'mysql://quaeris_staging:password-di-prova@db-staging:0/quaeris_data_staging',
    ]]))->not->toBe([]);
    expect(stagingViolations(['mysql' => [...$base, 'variants' => [[
        'url' => 'mysql://quaeris_staging:password-di-prova@db-staging:0/quaeris_data_staging',
    ]]]]))->not->toBe([]);
});

<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * Chi legge il registro degli accessi (module_quaeris_fila5#165, REQ-27; #178).
 *
 * Due regole, e sono diverse:
 *  - chi mostra il registro a un utente passa da `ScopeAuthenticationLogsToViewerAction`, non da
 *    `AuthenticationLog::query()` nuda o da `Trend::model(AuthenticationLog::class)`, che mostrano
 *    gli accessi di tutti i gestori. La grafica degli accessi e le statistiche li leggevano senza
 *    filtro mentre la risorsa e l'elenco recente erano gia' filtrati. Restavano fuori statistics e
 *    history sulla dashboard (Pulse LoginWidget/LoginCard), il RelationManager sulla scheda utente
 *    e gli aggregati Pulse globali: coperti dai casi in fondo (2026-12-16);
 *  - la query grezza sul registro si costruisce in un posto solo. Fino al 2026-12-15 esistevano
 *    tre Action con lo stesso corpo in tre namespace: nessuna leggeva piu' del dovuto, ma la
 *    prossima restrizione ne avrebbe toccata una e lasciate indietro due.
 *
 * Controllo sul codice (commenti tolti con il tokenizer), nessuna applicazione e nessun database.
 */

/**
 * @return list<string> percorsi relativi al modulo User di chi legge il registro degli accessi
 */
function authenticationLogReaders(): array
{
    return [
        'app/Filament/Widgets/UsersChartWidget.php',
        'app/Filament/Widgets/RecentLoginsWidget.php',
        'app/Filament/Resources/UserResource/Widgets/UserOverview.php',
        'app/Filament/Resources/AuthenticationLogResource.php',
    ];
}

/**
 * Gli unici file di `app/` che possono costruire una query sul registro.
 *
 * `AuthenticationLogQueryAction` filtra per autenticabile, `ScopeAuthenticationLogsToViewerAction`
 * per chi guarda: due domande diverse, due Action, nessuna terza copia.
 *
 * @return list<string>
 */
function authenticationLogQueryOwners(): array
{
    return [
        'app/Actions/Activity/AuthenticationLogQueryAction.php',
        'app/Actions/Activity/ScopeAuthenticationLogsToViewerAction.php',
    ];
}

function userModuleRoot(): string
{
    return dirname(__DIR__, 3);
}

/**
 * @return list<string> percorsi relativi al modulo di tutti i `.php` sotto `app/`
 */
function userAppPhpFiles(): array
{
    $root = userModuleRoot().'/app';
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

    $files = [];
    foreach ($iterator as $entry) {
        if ($entry instanceof SplFileInfo && $entry->isFile() && $entry->getExtension() === 'php') {
            $files[] = 'app/'.ltrim(str_replace($root, '', $entry->getPathname()), '/');
        }
    }

    sort($files);

    return $files;
}

function codeWithoutComments(string $path): string
{
    $code = '';
    foreach (token_get_all(file_get_contents(userModuleRoot().'/'.$path)) as $token) {
        if (is_array($token)) {
            if ($token[0] !== T_COMMENT && $token[0] !== T_DOC_COMMENT) {
                $code .= $token[1];
            }

            continue;
        }

        $code .= $token;
    }

    return $code;
}

test('every reader of the access log goes through the viewer scope', function (): void {
    $offenders = [];
    foreach (authenticationLogReaders() as $path) {
        if (! str_contains(codeWithoutComments($path), 'ScopeAuthenticationLogsToViewerAction')) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe([], 'non usano lo scope del visualizzatore: '.implode(', ', $offenders));
});

test('no reader of the access log queries the model directly', function (): void {
    $offenders = [];
    foreach (authenticationLogReaders() as $path) {
        $code = codeWithoutComments($path);
        // Una voce per asserzione: `->not->toContain('a', 'b')` nega che ci siano **entrambe**,
        // quindi passerebbe con una sola delle due presente.
        foreach (['AuthenticationLog::query()', 'Trend::model(AuthenticationLog'] as $raw) {
            if (str_contains($code, $raw)) {
                $offenders[] = $path.' → '.$raw;
            }
        }
    }

    expect($offenders)->toBe([], 'leggono il registro senza filtro: '.implode(', ', $offenders));
});

test('the raw access-log query lives in one place only', function (): void {
    $owners = authenticationLogQueryOwners();
    $offenders = [];
    foreach (userAppPhpFiles() as $path) {
        if (in_array($path, $owners, true)) {
            continue;
        }

        if (str_contains(codeWithoutComments($path), 'AuthenticationLog::query()')) {
            $offenders[] = $path;
        }
    }

    expect($offenders)->toBe(
        [],
        'quarta copia della query sul registro (module_quaeris_fila5#178), usare AuthenticationLogQueryAction: '.implode(', ', $offenders),
    );
});

test('both owners of the raw access-log query still exist', function (): void {
    $missing = [];
    foreach (authenticationLogQueryOwners() as $path) {
        if (! is_file(userModuleRoot().'/'.$path)) {
            $missing[] = $path;
        }
    }

    // Senza questo caso la guardia qui sopra passerebbe anche cancellando l'unica Action rimasta.
    expect($missing)->toBe([], 'mancano: '.implode(', ', $missing));
});

test('login statistics and history are scoped in their shared query', function (): void {
    // La restrizione vive nel trait condiviso: le due action devono passarci,
    // non costruire una query propria.
    expect(codeWithoutComments('app/Actions/Login/Concerns/GetLoginLogQuery.php'))
        ->toContain('ScopeAuthenticationLogsToViewerAction');

    foreach (['app/Actions/Login/GetLoginStatsAction.php', 'app/Actions/Login/GetLoginHistoryAction.php'] as $path) {
        expect(codeWithoutComments($path))
            ->toContain('authenticationLogQuery($viewer)')
            ->not->toContain('AuthenticationLog::query()');
    }
});

test('pulse login aggregates are super-admin only, others get the scoped history', function (): void {
    $code = codeWithoutComments('app/Filament/Widgets/Pulse/LoginWidget.php');

    expect($code)->toContain("hasRole('super-admin')")
        ->and($code)->toContain('GetLoginHistoryAction');
});

test('the per-user relation manager is read-only and scoped per gestore', function (): void {
    $code = codeWithoutComments('app/Filament/Resources/UserResource/RelationManagers/AuthenticationLogsRelationManager.php');

    expect($code)->toContain('canViewForRecord')
        ->and($code)->toContain('ScopeAuthenticationLogsToViewerAction')
        ->and($code)->not->toContain('EditAction')
        ->and($code)->not->toContain('DeleteAction');
});

test('global reads by the super-admin are traced', function (): void {
    foreach ([
        'app/Filament/Resources/AuthenticationLogResource/Pages/ListAuthenticationLogs.php',
        'app/Filament/Resources/AuthenticationLogResource/Pages/ViewAuthenticationLog.php',
    ] as $path) {
        expect(codeWithoutComments($path))->toContain('LogAuthenticationLogAccessAction');
    }
});

test('access log listeners never log raw exception messages', function (): void {
    // Il messaggio di una QueryException contiene i bindings interpolati:
    // scriverlo nel log applicativo copia IP e user agent fuori dal registro
    // ristretto per gestore e fuori dalla sua retention (module_quaeris_fila5#165,
    // mascheramento #49). Nei log va la classe dell'eccezione, non il messaggio.
    $offenders = [];
    foreach ([
        'app/Listeners/LoginListener.php',
        'app/Listeners/FailedLoginListener.php',
        'app/Listeners/LogoutListener.php',
        'app/Listeners/OtherDeviceLogoutListener.php',
        'app/Actions/Auth/RecordAuthenticationLogAction.php',
    ] as $path) {
        $code = codeWithoutComments($path);
        foreach (['->getMessage()', '->getTraceAsString()'] as $raw) {
            if (str_contains($code, $raw)) {
                $offenders[] = $path.' → '.$raw;
            }
        }
    }

    expect($offenders)->toBe([], 'loggano messaggi grezzi: '.implode(', ', $offenders));
});

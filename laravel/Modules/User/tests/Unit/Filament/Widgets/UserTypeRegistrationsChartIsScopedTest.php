<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * Il grafico delle registrazioni per tipo di utente conta persone: e' reportistica, e l'art. 8.1
 * lettera c delle Norme Tecniche vieta la lettura dei dati di dettaglio altrui anche per quella via
 * (laraxot/module_quaeris_fila5#165, #163).
 *
 * `Trend::model()` riparte dal modello e butta via ogni restrizione: e' lo stesso difetto corretto
 * in `UsersChartWidget`, ricomparso qui perche' il widget non e' montato in nessun pannello e
 * nessuno lo guardava. La guardia vale per **tutti** i widget del modulo, non solo per questo: la
 * forma vietata non deve tornare da nessuna parte.
 *
 * Controllo sul codice, senza applicazione e senza database.
 */

/**
 * @return list<string> percorsi relativi al modulo di tutti i widget `.php`
 */
function userWidgetFiles(): array
{
    $root = dirname(__DIR__, 4).'/app/Filament/Widgets';
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );

    $files = [];
    foreach ($iterator as $entry) {
        if ($entry instanceof SplFileInfo && $entry->isFile() && $entry->getExtension() === 'php') {
            $files[] = $entry->getPathname();
        }
    }

    sort($files);

    return $files;
}

function userWidgetCodeWithoutComments(string $path): string
{
    $code = '';
    foreach (token_get_all(file_get_contents($path)) as $token) {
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

test('no widget counts rows with Trend::model, which discards every restriction', function (): void {
    $offenders = [];
    foreach (userWidgetFiles() as $path) {
        if (str_contains(userWidgetCodeWithoutComments($path), 'Trend::model(')) {
            $offenders[] = basename($path);
        }
    }

    expect($offenders)->toBe(
        [],
        'contano senza restrizione, usare Trend::query() su una query gia\' ristretta: '.implode(', ', $offenders),
    );
})->group('USER-WIDGET-SCOPE-1');

test('the registrations chart restricts the count to the viewer and fails closed', function (): void {
    $source = userWidgetCodeWithoutComments(
        dirname(__DIR__, 4).'/app/Filament/Widgets/UserTypeRegistrationsChartWidget.php'
    );

    expect($source)
        ->toContain('GetUserIdsVisibleToViewerAction::class')
        ->toContain('Trend::query(')
        // Modello che non e' una classe utente, oppure nessun utente visibile: non si conta.
        ->toContain('UserContract')
        ->toContain("'data' => []");
})->group('USER-WIDGET-SCOPE-2');

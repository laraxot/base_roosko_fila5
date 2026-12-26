<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;
use function Safe\preg_match_all;

/*
 * Densita' semantica e recuperabilita' agentica (story Xot 6033, concept ai-semantic-code-quality):
 * il significato vive in nomi e tipi eseguibili, non in prose. Queste due invarianti sono
 * deterministiche e source-level (nessun avvio dell'app, nessun database):
 * INV-1 ogni file di produzione dei moduli dichiara strict_types=1;
 * INV-2 nessuna nuova classe generica (Manager/Handler/Processor/Helper/Util/Service) in app/Actions.
 *
 * @see Modules/Xot/docs/stories/6033-semantica-ai-e-qualita-del-codice.story.md
 * @see ../../../../../../docs/wiki/concepts/ai-semantics-code-quality.md
 */

const AI_SEMANTIC_GENERIC_CLASS_SUFFIX = '/(?:Manager|Handler|Processor|Helper|Util|Utils|Service)$/';

/** @var list<string> debito storico dichiarato: puo' solo calare, mai aggiungere righe */
const AI_SEMANTIC_GENERIC_ACTION_DEBT = [
    'Modules/Notify/app/Actions/NotificationManager.php',
    'Modules/Xot/app/Actions/Artisan/Handlers/ModuleCommandHandler.php',
];

/** @return list<string> percorsi assoluti dei file PHP di produzione */
function aiSemanticProductionPhpFiles(): array
{
    $root = dirname(__DIR__, 5);
    $directories = [];
    foreach ([...glob($root.'/Modules/*/app'), ...glob($root.'/Themes/*/app'), ...glob($root.'/Themes/*/src')] as $directory) {
        if (is_string($directory) && is_dir($directory)) {
            $directories[] = $directory;
        }
    }

    $files = [];
    foreach (Finder::create()->files()->name('*.php')->in($directories) as $file) {
        $files[] = $file->getPathname();
    }

    return $files;
}

/** @return list<string> nomi di classe dichiarati nel sorgente */
function aiSemanticClassNames(string $source): array
{
    $matches = [];
    preg_match_all('/^\s*(?:final\s+|abstract\s+|readonly\s+)*class\s+(\w+)/m', $source, $matches);

    /** @var list<string> */
    return $matches[1] ?? [];
}

function aiSemanticIsGenericName(string $class): bool
{
    return preg_match(AI_SEMANTIC_GENERIC_CLASS_SUFFIX, $class) === 1;
}

test('rileva una classe con nome generico e lascia passare un nome di dominio', function (): void {
    expect(aiSemanticIsGenericName('NotificationManager'))->toBeTrue()
        ->and(aiSemanticIsGenericName('SendNotificationAction'))->toBeFalse()
        ->and(aiSemanticIsGenericName('GetLoginHistoryAction'))->toBeFalse();
})->group('XOT-AI-SEMANTIC-INV-2');

test('estrae solo le classi dichiarate, non gli import', function (): void {
    $source = "<?php\nuse Modules\\Notify\\Actions\\NotificationManager;\nfinal class SendNotificationAction {}\n";

    expect(aiSemanticClassNames($source))->toBe(['SendNotificationAction']);
})->group('XOT-AI-SEMANTIC-INV-2');

test('ogni file PHP di produzione dichiara strict_types', function (): void {
    $root = dirname(__DIR__, 5);
    $offenders = [];
    foreach (aiSemanticProductionPhpFiles() as $path) {
        if (! str_contains(file_get_contents($path), 'declare(strict_types=1)')) {
            $offenders[] = substr($path, strlen($root) + 1);
        }
    }
    sort($offenders);

    expect($offenders)->toBe([]);
})->group('XOT-AI-SEMANTIC-INV-1');

test('nessuna nuova classe generica nasce sotto app/Actions', function (): void {
    $root = dirname(__DIR__, 5);
    $offenders = [];
    foreach (aiSemanticProductionPhpFiles() as $path) {
        if (! str_contains($path, '/app/Actions/')) {
            continue;
        }
        $relative = substr($path, strlen($root) + 1);
        if (in_array($relative, AI_SEMANTIC_GENERIC_ACTION_DEBT, true)) {
            continue;
        }
        foreach (aiSemanticClassNames(file_get_contents($path)) as $class) {
            if (aiSemanticIsGenericName($class)) {
                $offenders[] = $relative.': '.$class;
            }
        }
    }
    sort($offenders);

    expect($offenders)->toBe([]);
})->group('XOT-AI-SEMANTIC-INV-2');

test('il debito dichiarato non contiene voci inesistenti', function (): void {
    $root = dirname(__DIR__, 5);
    foreach (AI_SEMANTIC_GENERIC_ACTION_DEBT as $relative) {
        expect(is_file($root.'/'.$relative))->toBeTrue($relative.' non esiste piu: rimuoverlo dal debito');
    }
})->group('XOT-AI-SEMANTIC-INV-2');

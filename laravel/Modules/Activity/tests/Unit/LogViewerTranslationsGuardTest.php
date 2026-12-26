<?php

declare(strict_types=1);

use Modules\Activity\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * #49 secondo giro, parte provabile senza browser: le traduzioni del log
 * viewer hanno le stesse chiavi in ogni locale che le fornisce, la blade
 * non stampa mai testo di log senza escape, e il CSS in linea resta uno
 * scostamento dichiarato finche' gli input Vite di Activity non esistono.
 */

/**
 * @param  array<mixed, mixed>  $values
 * @return list<string>
 */
function logViewerTranslationKeys(array $values, string $prefix = ''): array
{
    $keys = [];
    foreach ($values as $key => $value) {
        $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
        if (is_array($value)) {
            array_push($keys, ...logViewerTranslationKeys($value, $path));
        } else {
            $keys[] = $path;
        }
    }
    sort($keys);

    return $keys;
}

it('keeps log_viewer translation keys identical across it, en, de and es', function (): void {
    $base = null;
    foreach (['it', 'en', 'de', 'es'] as $locale) {
        /** @var array<mixed, mixed> $values */
        $values = require base_path('Modules/Activity/lang/'.$locale.'/log_viewer.php');
        $keys = logViewerTranslationKeys($values);
        $base ??= $keys;
        expect($keys)->toBe($base, 'chiavi divergenti in '.$locale);
        expect($keys)->toContain('messages.masked')->toContain('actions.download.label');
    }
});

it('never prints log text unescaped in the log viewer blade', function (): void {
    $blade = file_get_contents(base_path('Modules/Activity/resources/views/filament/pages/log-viewer.blade.php'));

    expect($blade)->not->toContain('{!!')
        ->toContain('{{ $shownBody }}')
        ->toContain('messages.masked');
});

it('documents why the inline CSS stays: Activity Vite inputs do not exist yet', function (): void {
    // Se un giorno resources/assets esiste e il build e' distribuito, questo
    // test diventa rosso e il CSS va spostato nell'asset Vite (via d'uscita
    // scritta nella blade). Finche' e' verde, registrare un FilamentAsset
    // Vite romperebbe il pannello a manifest assente.
    expect(is_dir(base_path('Modules/Activity/resources/assets')))->toBeFalse();
    $blade = file_get_contents(base_path('Modules/Activity/resources/views/filament/pages/log-viewer.blade.php'));
    expect($blade)->toContain('ponytail: stili di layout in linea');
});

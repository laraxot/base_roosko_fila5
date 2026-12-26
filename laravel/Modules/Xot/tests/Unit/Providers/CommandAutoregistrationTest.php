<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Artisan;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;

uses(TestCase::class);

/*
 * `XotBaseServiceProvider::boot()` registra da solo i comandi di `app/Console/Commands` del modulo
 * (ADR Xot 0048). Un provider che li elenca a mano duplica la scoperta e la nasconde: la lista si
 * dimentica un comando, o la cache `_components.json` resta vecchia e nessuno se ne accorge.
 */

/** @return array<string, string> percorso relativo => sorgente dei provider dei moduli, base esclusa */
function moduleProviderSources(): array
{
    $sources = [];
    foreach (array_filter(glob(base_path('Modules/*/app/Providers/*.php')), is_string(...)) as $file) {
        if (basename($file) === 'XotBaseServiceProvider.php') {
            continue;
        }
        $sources[str_replace(base_path().'/', '', $file)] = file_get_contents($file);
    }

    return $sources;
}

test('nessun provider di modulo registra i comandi a mano', function (): void {
    $manual = array_filter(
        moduleProviderSources(),
        static fn (string $source): bool => str_contains($source, '$this->commands(') || str_contains($source, 'function registerCommands'),
    );

    Assert::assertSame([], array_keys($manual));
});

test('ogni comando dei moduli si puo\' lanciare: nessuna opzione ridefinisce quelle globali', function (): void {
    // Un comando fuori dalla registrazione puo' essere rotto da sempre: si vede solo quando entra in Artisan.
    $broken = [];
    foreach (Artisan::all() as $name => $command) {
        if (! str_starts_with($command::class, 'Modules\\')) {
            continue;
        }
        try {
            // `help` unisce le opzioni del comando a quelle globali, come fa Symfony quando lo si lancia.
            Artisan::call('help', [
                'command_name' => $name,
            ]);
        } catch (LogicException $exception) {
            $broken[] = $name.': '.$exception->getMessage();
        }
    }

    Assert::assertSame([], $broken);
});

test('ogni provider che estende la base dichiara la cartella del proprio modulo', function (): void {
    // Senza `$module_dir` vale quella della classe base, cioe' Xot: il modulo scopre i comandi di Xot e non i suoi.
    $withoutDirectory = array_filter(
        moduleProviderSources(),
        static fn (string $source): bool => str_contains($source, 'extends XotBaseServiceProvider')
            && ! str_contains($source, '$module_dir = __DIR__'),
    );

    Assert::assertSame([], array_keys($withoutDirectory));
});

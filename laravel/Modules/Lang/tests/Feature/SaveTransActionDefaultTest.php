<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Modules\Lang\Actions\Filament\AutoLabelAction;
use Modules\Lang\Actions\GetTransPathAction;
use Modules\Lang\Actions\SaveTransAction;
use Modules\Lang\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * C-05 (DCP-282): l'auto-writer delle chiavi mancanti scriveva nei file di lingua a runtime anche in produzione, perche' il default era
 * "acceso, tranne sotto test". Un file lang riscritto a meta o con la riga appesa dopo `return [];` rompe il PHP e manda in 500 ogni pagina
 * che lo carica. Poi il default divenne "acceso solo con APP_ENV=local", ma in locale ogni visita riscriveva i file di lingua del repository
 * (#1284: `actions.logout.label => 'logout'` in 171 file). Ora e' spento in ogni ambiente; l'override `lang.save_missing_translations`
 * (true o false, da LANG_SAVE_MISSING_TRANSLATIONS in laravel/config/lang.php) resta e vince.
 *
 * Il file di destinazione e' sostituito da un percorso temporaneo: nessun test di questo file tocca i file di lingua dell'albero.
 */
beforeEach(function (): void {
    $this->targetDir = sys_get_temp_dir().'/save-trans-default-'.bin2hex(random_bytes(4));
    File::makeDirectory($this->targetDir);
    $this->target = $this->targetDir.'/lang.php';
    $target = $this->target;

    $this->app->instance(GetTransPathAction::class, new class($target) extends GetTransPathAction
    {
        public function __construct(private readonly string $target)
        {
        }

        public function execute(string $key): string
        {
            return $this->target;
        }
    });

    $this->originalEnvironment = $this->app['env'];

    // `Config::offsetUnset()` imposta la chiave a null, non la rimuove, e `Config::get()` restituirebbe null invece del default: si toglie davvero.
    $lang = (array) Config::get('lang', []);
    unset($lang['save_missing_translations']);
    Config::set('lang', $lang);
    Assert::assertFalse(Config::has('lang.save_missing_translations'));
});

afterEach(function (): void {
    $this->app['env'] = $this->originalEnvironment;
    File::deleteDirectory($this->targetDir);
});

function trySavingMissingKey(): void
{
    app(SaveTransAction::class)->execute('lang::lang.chiave_di_prova.label', 'valore');
}

it('does not write in production when nothing is configured', function (): void {
    $this->app['env'] = 'production';

    trySavingMissingKey();

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-1');

it('does not write in staging either', function (): void {
    $this->app['env'] = 'staging';

    trySavingMissingKey();

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-1');

it('does not write in the local environment either when nothing is configured', function (): void {
    // #1284: era il ramo che sporcava il repository a ogni pagina aperta in locale.
    $this->app['env'] = 'local';

    trySavingMissingKey();

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-2');

it('does not write when a local visit asks for a missing user-menu label', function (): void {
    // La visita vera: AutoLabelAction trova l'etichetta dell'azione mancante e chiede di salvarla.
    $this->app['env'] = 'local';

    app(AutoLabelAction::class)->execute(Action::make('voce_menu_mai_tradotta_1284'));

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-2');

it('writes in the local environment only when the switch is turned on', function (): void {
    $this->app['env'] = 'local';
    Config::set('lang.save_missing_translations', true);

    trySavingMissingKey();

    Assert::assertSame(['chiave_di_prova' => ['label' => 'valore']], File::getRequire($this->target));
})->group('LANG-SAVETRANS-INV-3');

it('does not write under the test environment by default', function (): void {
    Assert::assertSame('testing', $this->app['env']);

    trySavingMissingKey();

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-1');

it('lets the configuration switch it on in production', function (): void {
    $this->app['env'] = 'production';
    Config::set('lang.save_missing_translations', true);

    trySavingMissingKey();

    Assert::assertTrue(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-3');

it('lets the configuration switch it off in the local environment', function (): void {
    $this->app['env'] = 'local';
    Config::set('lang.save_missing_translations', false);

    trySavingMissingKey();

    Assert::assertFalse(file_exists($this->target));
})->group('LANG-SAVETRANS-INV-3');

it('writes from the translation panel through persist() even when the switch is off', function (): void {
    // Il pannello Lang (EditTranslationFile) salva con persist(): il traduttore ha premuto "Salva", anche in produzione.
    $this->app['env'] = 'production';
    Config::set('lang.save_missing_translations', false);

    app(SaveTransAction::class)->persist('lang::lang.chiave_di_prova.label', 'Etichetta');

    Assert::assertSame(['chiave_di_prova' => ['label' => 'Etichetta']], File::getRequire($this->target));
})->group('LANG-SAVETRANS-INV-4');

it('keeps the keys already in the file when it adds a new one', function (): void {
    File::put($this->target, "<?php\n\nreturn ['esistente' => ['label' => 'Gia qui']];\n");

    app(SaveTransAction::class)->persist('lang::lang.nuova.label', 'Nuova');

    Assert::assertSame(['esistente' => ['label' => 'Gia qui'], 'nuova' => ['label' => 'Nuova']], File::getRequire($this->target));
})->group('LANG-SAVETRANS-INV-5');

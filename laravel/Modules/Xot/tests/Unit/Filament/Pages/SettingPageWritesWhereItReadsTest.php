<?php

declare(strict_types=1);

use Modules\Xot\Filament\Pages\BaseSettingPage;
use Spatie\LaravelData\Data;
use Webmozart\Assert\Assert;

use function Safe\glob;
use function Safe\realpath;

/*
 * Una pagina delle impostazioni deve scrivere nel file che qualcuno legge.
 *
 * `BaseSettingPage::getConfigName()` da' per difetto `Str::lower(getModuleName())` — `'cms'`
 * per Cms — e quel nome lo usa sia la scrittura (`SaveTenantConfigAction`) sia la lettura
 * (`GetTenantConfigArrayAction`). Ma il file che il resto del progetto legge e' quello
 * dichiarato dalla Data del modulo, `tenantConfigName()`, che per piu' di un modulo **non** e'
 * il nome del modulo: `CmsConfigData::tenantConfigName()` restituisce `'xra'`, perche' quelle
 * chiavi le legge `XotData`.
 *
 * Quando i due nomi divergono la pagina e' silenziosamente inerte: scrive in un file che
 * nessuno legge, e rilegge dallo stesso, quindi il form si ripresenta sempre coi valori di
 * difetto e non si vede alcun errore. Misurato su Cms (#239): `config('xra.pub_theme')` valeva
 * `'Zero'` e `config('cms.pub_theme')` era `null` — il cambio di tema dalla pagina non aveva
 * effetto.
 *
 * Il difetto si vede solo confrontando i due nomi, e nessun test di dominio lo fa: salvare
 * «funziona» in tutti e due i casi. Per questo la verifica sta qui come regola, su **tutte** le
 * pagine, e non come caso singolo su Cms.
 *
 * Test puro: niente applicazione, niente database. Legge i file e interroga le classi.
 */

/**
 * @return list<class-string<BaseSettingPage>>
 */
function pagineImpostazioni(): array
{
    $pagine = [];

    foreach (glob(dirname(__DIR__, 4).'/../*/app/Filament/Pages/SettingPage.php') as $file) {
        if (! is_string($file)) {
            continue;
        }

        // `realpath()` e non il percorso del glob: il glob restituisce
        // `Modules/Xot/../AI/app/...`, dove il primo segmento dopo `Modules` e' sempre `Xot`.
        // Senza risolvere i `..` ogni file dava la stessa classe, `Modules\Xot\...\SettingPage`,
        // e questo test esaminava tredici volte la stessa pagina restando verde: proprio la
        // forma di guasto silenzioso che e' qui per impedire. Il controllo sui nomi distinti,
        // nel test qui sotto, e' il presidio che lo rende visibile se ricapita.
        // `Safe\realpath`: e' la convenzione del progetto per le funzioni che tornano `false`
        // invece di lanciare, e qui non toglie nulla — il percorso viene da `glob()`, quindi
        // esiste, e se non esistesse il test deve fermarsi, non saltare la pagina in silenzio.
        $reale = realpath($file);

        // Modules/<Modulo>/app/Filament/Pages/SettingPage.php => Modules\<Modulo>\Filament\Pages\SettingPage
        $parti = explode('/', str_replace('\\', '/', $reale));
        $i = array_search('Modules', $parti, true);
        if ($i === false) {
            continue;
        }

        $modulo = $parti[$i + 1] ?? null;
        if (! is_string($modulo)) {
            continue;
        }

        $classe = 'Modules\\'.$modulo.'\\Filament\\Pages\\SettingPage';
        if (class_exists($classe) && is_subclass_of($classe, BaseSettingPage::class)) {
            /** @var class-string<BaseSettingPage> $classe */
            $pagine[] = $classe;
        }
    }

    sort($pagine);

    return $pagine;
}

test('le pagine delle impostazioni si trovano, e sono classi distinte', function (): void {
    $pagine = pagineImpostazioni();

    // Non basta «non vuoto»: un errore nel ricavare il nome del modulo dal percorso fa
    // restituire N volte la stessa classe, e un elenco non vuoto di duplicati rende verde
    // il test che segue senza che abbia guardato niente. E' accaduto.
    expect($pagine)->not->toBeEmpty()
        ->and($pagine)->toBe(array_values(array_unique($pagine)));

    // Il progetto ha 19 moduli e tredici hanno una SettingPage: se il numero crolla, il
    // percorso e' cambiato e la regola non sta piu' sorvegliando quello che crede.
    expect(count($pagine))->toBeGreaterThanOrEqual(10);
})->group('XOT-SETTING-PAGE-CONFIG-NAME-INV-0');

test('ogni pagina delle impostazioni scrive nel file che la sua Data dichiara', function (): void {
    $divergenti = [];

    foreach (pagineImpostazioni() as $pagina) {
        $dataClass = $pagina::getConfigDataClass();

        if (! is_subclass_of($dataClass, Data::class) || ! method_exists($dataClass, 'tenantConfigName')) {
            // Una Data che non dichiara un nome di file non impone nulla: il difetto di
            // BaseSettingPage va bene.
            continue;
        }

        $scrive = $pagina::getConfigName();

        // `tenantConfigName()` arriva dal trait `MakesFromTenantConfig` e non da
        // `Spatie\LaravelData\Data`, quindi su una `class-string<Data>` risolta a runtime
        // PHPStan non ne conosce il tipo di ritorno. `Assert::string` e' un controllo vero, non
        // un'annotazione per far tacere l'analizzatore: una Data che restituisse altro
        // romperebbe il nome del file di configurazione, ed e' meglio saperlo qui.
        $legge = $dataClass::tenantConfigName();
        Assert::string($legge);

        if ($scrive !== $legge) {
            $divergenti[] = $pagina.": scrive in config/{tenant}/{$scrive}.php, ".
                'ma '.$dataClass."::tenantConfigName() dice '{$legge}'";
        }
    }

    expect($divergenti)->toBe([]);
})->group('XOT-SETTING-PAGE-CONFIG-NAME-INV-1');

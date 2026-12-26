<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Guardia: ogni risorsa del pannello Gdpr che espone dati di un interessato restringe la lettura
 * a chi la guarda (art. 8.1 lettera c delle Norme Tecniche di gara,
 * laraxot/module_quaeris_fila5#163, #72).
 *
 * Perche' una guardia statica e non solo il test di comportamento. Il pannello `gdpr::admin` nasce
 * senza tenancy (`XotBasePanelProvider::$hasTenancy` vale `false`) e le tabelle del modulo non
 * hanno colonna di gestore: non c'e' nessuno scope globale che protegga una risorsa nuova. Chi ne
 * aggiunge una la pubblica aperta su tutti i gestori senza accorgersene, e nessun test di
 * comportamento esistente diventa rosso. Qui si verifica proprio la presenza della restrizione sul
 * sorgente di ogni risorsa.
 *
 * L'eccezione si dichiara qui sotto con la sua ragione: un'omissione e una scelta consapevole non
 * devono avere lo stesso aspetto.
 */

/**
 * Risorse senza dati di un interessato, con la ragione.
 *
 * @var array<string, string>
 */
const GDPR_RISORSE_SENZA_INTERESSATO = [
    'TreatmentResource' => 'Catalogo dei trattamenti (nome, descrizione, versione e URL del documento): '
        .'configurazione comune, nessun dato personale e nessun interessato da restringere.',
];

/**
 * Il sorgente senza commenti: una guardia sul codice non deve accontentarsi di una spiegazione che
 * nomina la restrizione senza applicarla.
 */
function gdprSorgenteSenzaCommenti(string $source): string
{
    $withoutBlocks = preg_replace('#/\*.*?\*/#s', '', $source);
    Assert::assertIsString($withoutBlocks);

    $withoutLines = preg_replace('#//[^\n]*#', '', $withoutBlocks);
    Assert::assertIsString($withoutLines);

    return $withoutLines;
}

test('ogni risorsa Gdpr con un interessato passa dalla restrizione, o e dichiarata', function (): void {
    $resources = glob(__DIR__.'/../../../../app/Filament/Resources/*Resource.php');
    Assert::assertNotEmpty($resources, 'Nessuna risorsa Gdpr trovata: il percorso della guardia e cambiato.');

    $aperte = [];
    foreach ($resources as $resource) {
        Assert::assertIsString($resource);
        $name = basename($resource, '.php');
        if (array_key_exists($name, GDPR_RISORSE_SENZA_INTERESSATO)) {
            continue;
        }

        $code = gdprSorgenteSenzaCommenti(file_get_contents($resource));
        $restretta = str_contains($code, 'getEloquentQuery')
            && str_contains($code, 'ScopeGdprRecordsToViewerAction');

        if (! $restretta) {
            $aperte[] = $name;
        }
    }

    Assert::assertSame(
        [],
        $aperte,
        'Risorse Gdpr senza restrizione al visualizzatore: '.implode(', ', $aperte)
        .'. Aggiungere `getEloquentQuery()` con `ScopeGdprRecordsToViewerAction`, oppure dichiarare '
        .'la risorsa in GDPR_RISORSE_SENZA_INTERESSATO con la ragione.',
    );
});

test('le risorse dichiarate senza interessato portano una ragione scritta', function (): void {
    foreach (GDPR_RISORSE_SENZA_INTERESSATO as $name => $reason) {
        Assert::assertNotSame('', trim($reason), 'Eccezione senza ragione: '.$name);
    }
});

<?php

declare(strict_types=1);

use Modules\Xot\Database\Migrations\XotBaseMigration;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;
use function Safe\preg_match_all;

/*
 * `XotBaseMigration` ricava la tabella dal modello, e il modello dal nome della classe. Per una
 * classe anonima quel nome e' il nome del file, e la derivazione copre solo `create_*_table`:
 * una migrazione `add_*_to_*_table` deve quindi dichiarare `$model_class`, altrimenti muore con
 * «Expected an existing class name. Got: "\Modules\<M>\Models\20261201000001AddFil..."».
 *
 * Questi due test esistono perche' lo stesso difetto e' arrivato tre volte in tre moduli diversi
 * (User, Quaeris, AI) e in due forme (#297, #305):
 *
 * 1. nessuna dichiarazione affatto;
 * 2. `protected ?string $table_name = '...'`, che e' peggio: PHP accetta una proprieta'
 *    qualunque, quindi non si vede niente, ma `XotBaseMigration` non la legge e l'autore crede
 *    di aver indicato la tabella. Erano quindici, tutte nel modulo AI.
 *
 * Il sintomo si vede solo lanciando `php artisan xot:build-test-sqlite`, che stampa
 * «<Modulo>: parziale (N migration non applicate)». Nessun cancello lo guardava.
 *
 * Qui si leggono i FILE, non si caricano le classi: una migrazione e' una classe anonima
 * restituita da un `return new class`, quindi non c'e' un nome con cui interrogarla, e due
 * migrazioni caricate insieme non convivono.
 *
 * Le varianti di `thecodingmachine/safe` al posto di `glob`, `file_get_contents`, `preg_match` e
 * `preg_match_all`: quelle native possono restituire `false`, le Safe lanciano, ed e' quello che
 * PHPStan chiede qui (gli ignore a mano in `phpstan.neon` sono vietati per regola).
 *
 * Cosi' il test non ha bisogno dell'applicazione avviata, e quindi non tocca il database: legge
 * soltanto file. Era passato per un momento dai facade di Laravel, che obbligano a `uses(TestCase)`
 * e con essa a una connessione — un test sui nomi dei file che cade quando MariaDB e' giu'.
 */

/**
 * @return list<string>
 */
function migrazioniDiProgetto(): array
{
    // `Safe\glob()` dichiara `array` e non `list<string>`: il filtro restringe davvero il tipo
    // invece di affermarlo con un'annotazione, ed e' a costo zero perche' glob restituisce solo
    // percorsi.
    return array_values(array_filter(
        glob(\dirname(__DIR__, 5).'/Modules/*/database/migrations/*.php'),
        'is_string'
    ));
}

/**
 * Le proprieta' che `XotBaseMigration` legge davvero, lette dalla classe e non scritte a mano,
 * cosi' il test resta vero se la classe base ne aggiunge una.
 *
 * @return list<string>
 */
function proprietaRiconosciute(): array
{
    $nomi = [];
    foreach ((new ReflectionClass(XotBaseMigration::class))->getProperties() as $proprieta) {
        $nomi[] = $proprieta->getName();
    }

    return array_values(array_unique($nomi));
}

test('una migrazione che non crea la tabella dichiara il proprio modello', function (): void {
    $mancanti = [];

    foreach (migrazioniDiProgetto() as $percorso) {
        $nome = basename($percorso);
        $contenuto = file_get_contents($percorso);

        // Solo le migrazioni di progetto: una classe nominata ha un nome da cui derivare, e una
        // migrazione che non estende XotBaseMigration non usa questa derivazione.
        if (! str_contains($contenuto, 'XotBaseMigration')) {
            continue;
        }
        if (! str_contains($contenuto, 'return new class')) {
            continue;
        }
        // `create_<tabella>_table` e' il caso che la derivazione automatica copre.
        if (preg_match('/^\d{4}_\d{2}_\d{2}_\d{6}_create_\w+_table\.php$/', $nome) === 1) {
            continue;
        }
        if (str_contains($contenuto, '$model_class')) {
            continue;
        }

        $mancanti[] = $nome;
    }

    Assert::assertSame([], $mancanti, "Queste migrazioni non dichiarano \$model_class e non si applicheranno:\n  - ".implode("\n  - ", $mancanti));
});

test('una migrazione non dichiara proprieta\' che la classe base non legge', function (): void {
    $riconosciute = proprietaRiconosciute();
    $inventate = [];

    foreach (migrazioniDiProgetto() as $percorso) {
        $contenuto = file_get_contents($percorso);
        if (! str_contains($contenuto, 'XotBaseMigration')) {
            continue;
        }

        preg_match_all('/^\s*(?:protected|public|private)\s+(?:readonly\s+)?(?:\??[\w\\\\|]+\s+)?\$(\w+)\s*[=;]/m', $contenuto, $trovate);
        foreach ($trovate[1] as $nome) {
            if (! in_array($nome, $riconosciute, true)) {
                $inventate[] = basename($percorso).': $'.$nome;
            }
        }
    }

    // `$table_name` e' l'esempio reale: dichiarata in quindici migrazioni di AI, mai letta da
    // nessuno, e una di quelle migrazioni non si applicava mentre sembrava configurata.
    Assert::assertSame([], $inventate, "Queste proprieta' non esistono in XotBaseMigration, quindi nessuno le legge:\n  - ".implode("\n  - ", $inventate));
});

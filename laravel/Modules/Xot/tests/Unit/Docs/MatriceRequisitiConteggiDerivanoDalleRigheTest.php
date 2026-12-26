<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Docs;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_split;
use function Safe\realpath;

/*
 * @see laraxot/module_quaeris_fila5#82 (milestone «Adesione regolatoria ARERA»)
 *
 * La matrice dei requisiti di gara dice due volte la stessa cosa: una riga per requisito con
 * l'evidenza misurata nel codice, e due riepiloghi che contano quei requisiti per stato.
 * Le righe sono l'evidenza, i riepiloghi sono una derivata — e una derivata tenuta a mano
 * smette di derivare.
 *
 * Il 2026-12-15 i tre elenchi dicevano tre cose diverse: «Conteggio e dipendenze» contava
 * REQ-23 fra gli assenti mentre la sua riga lo dava parziale da due settimane, teneva REQ-10
 * e REQ-16 fra i parziali mentre le righe dicono assenti, e dimenticava REQ-34; il
 * «Riepilogo» divergeva su nove requisiti. Nessuno se n'era accorto perche' nessuno
 * ricalcola a mano trentanove righe. Questo documento e' la base della risposta di gara:
 * un requisito contato «assente» quando il codice c'e' e' lavoro svolto e non dichiarato.
 *
 * Source-level: legge il markdown, non serve l'applicazione ne' il database.
 */

/**
 * Percorso della matrice. Fallisce se il file non si trova, invece di passare a vuoto:
 * un glob che non trova niente rende verde qualunque regola.
 */
function matricePath(): string
{
    // `Safe\realpath` lancia se il percorso non esiste, quindi un file spostato qui diventa un
    // errore e non una regola silenziosamente verde. Resta il controllo che sia un file.
    $path = realpath(__DIR__.'/../../../../../../docs/contracts/002-matrice-requisiti-gara.md');

    expect(is_file($path))->toBeTrue('La matrice dei requisiti non si trova: questa regola non sta verificando niente.');

    return $path;
}

/**
 * Lo stato di ogni requisito preso dalla sua riga di dettaglio: la quarta colonna.
 *
 * Il documento ha due tabelle di forma diversa, e confonderle rende questa regola inutile:
 *  - **dettaglio** (`| REQ | Obbligo | Tipo | Stato | Evidenza nel codice | Issue |`): una riga
 *    per requisito, ed e' l'evidenza;
 *  - **avanzamento** (`| REQ | prima | dopo | nota | issue |`): registra una transizione, quindi
 *    lo stesso requisito compare una seconda volta con **due** stati nella stessa riga.
 * Si distinguono dall'intestazione, non dal numero di colonne.
 *
 * @return array<string, string> REQ-NN => simbolo
 */
function matriceStatiDalleRighe(): array
{
    $stati = [];
    $dentroIlDettaglio = false;

    foreach (explode("\n", file_get_contents(matricePath())) as $riga) {
        if (preg_match('/^\|\s*REQ\s*\|\s*Obbligo\s*\|/u', $riga) === 1) {
            $dentroIlDettaglio = true;

            continue;
        }

        if (preg_match('/^\|\s*REQ\s*\|/u', $riga) === 1) {
            $dentroIlDettaglio = false;

            continue;
        }

        // `isset` sui due gruppi e non solo l'esito di `preg_match`: l'analizzatore non deduce
        // dall'espressione quali gruppi esistono, e un gruppo tolto dal pattern diventerebbe un
        // avviso a runtime invece di un errore qui.
        if ($dentroIlDettaglio && preg_match('/^\|\s*REQ-(\d+)\s*\|[^|]*\|[^|]*\|\s*(✅|⚠️|❌|🏢|—)\s*\|/u', $riga, $m) === 1 && isset($m[1], $m[2])) {
            $stati[str_pad($m[1], 2, '0', STR_PAD_LEFT)] = $m[2];
        }
    }

    return $stati;
}

/**
 * Le transizioni dichiarate nella tabella di avanzamento: REQ-NN => stato «dopo».
 *
 * La chiave puo' nominare piu' requisiti insieme (`REQ-31/32`), e ignorarla sarebbe comodo e
 * sbagliato: il 2026-12-15 proprio quella forma teneva nascosto che le righe di dettaglio di
 * REQ-31 e REQ-32 dicevano ancora «pacchetto non installato» mentre il pacchetto c'era.
 *
 * @return array<string, string>
 */
function matriceTransizioniDichiarate(): array
{
    $dopo = [];
    $dentroIlDettaglio = false;

    foreach (explode("\n", file_get_contents(matricePath())) as $riga) {
        if (preg_match('/^\|\s*REQ\s*\|\s*Obbligo\s*\|/u', $riga) === 1) {
            $dentroIlDettaglio = true;

            continue;
        }

        if (preg_match('/^\|\s*REQ\s*\|/u', $riga) === 1) {
            $dentroIlDettaglio = false;

            continue;
        }

        if ($dentroIlDettaglio) {
            continue;
        }

        if (preg_match('/^\|\s*REQ-([\d\/]+)\s*\|[^|]*\|\s*(✅|⚠️|❌|🏢|—)\s*\|/u', $riga, $m) === 1 && isset($m[1], $m[2])) {
            foreach (explode('/', $m[1]) as $numero) {
                $dopo[str_pad($numero, 2, '0', STR_PAD_LEFT)] = $m[2];
            }
        }
    }

    return $dopo;
}

/**
 * Espande un elenco come «01, 03–05, 07» nei numeri che nomina, in forma «01», «03»...
 * Il trattino e' quello lungo del documento (–), non il meno.
 *
 * @return list<string>
 */
function matriceEspandiElenco(string $elenco): array
{
    $numeri = [];
    foreach (explode(',', str_replace(['REQ-', ' '], '', $elenco)) as $pezzo) {
        $estremi = preg_split('/[–-]/u', trim($pezzo));
        if (count($estremi) === 2 && is_numeric($estremi[0]) && is_numeric($estremi[1])) {
            for ($n = (int) $estremi[0]; $n <= (int) $estremi[1]; $n++) {
                $numeri[] = str_pad((string) $n, 2, '0', STR_PAD_LEFT);
            }
        } elseif (is_numeric(trim($pezzo))) {
            $numeri[] = str_pad(trim($pezzo), 2, '0', STR_PAD_LEFT);
        }
    }

    sort($numeri, SORT_STRING);

    return $numeri;
}

/**
 * I requisiti che hanno un certo stato, secondo le righe.
 *
 * Le chiavi tornano da `array_keys` in parte intere e in parte stringhe, perche' PHP
 * converte in intero una chiave come «13» e lascia stringa «01»: senza il cast il
 * confronto con l'elenco dichiarato sarebbe sempre falso, e la regola resterebbe rossa
 * per un motivo che non ha niente a che vedere con la matrice.
 *
 * @return list<string>
 */
function matriceRequisitiConStato(string $simbolo): array
{
    $req = array_map(
        static fn (int|string $n): string => str_pad((string) $n, 2, '0', STR_PAD_LEFT),
        array_keys(array_filter(matriceStatiDalleRighe(), static fn (string $s): bool => $s === $simbolo)),
    );
    sort($req, SORT_STRING);

    return $req;
}

it('assegna a ogni requisito una sola riga di dettaglio', function (): void {
    $stati = matriceStatiDalleRighe();

    // Senza questa, un'espressione regolare che non pesca piu' niente renderebbe verde tutto il file.
    expect($stati)->toHaveCount(39, 'Le righe di dettaglio lette non sono 39: o il documento e\' cambiato, o questa regola non lo sta piu\' leggendo.');
});

it('tiene le transizioni dichiarate d\'accordo con le righe di dettaglio', function (): void {
    $dettaglio = matriceStatiDalleRighe();
    $dopo = matriceTransizioniDichiarate();

    expect($dopo)->not->toBeEmpty('La tabella di avanzamento non si legge piu\': se e\' stata tolta, va tolto anche questo controllo.');

    $disaccordo = [];
    foreach ($dopo as $req => $stato) {
        $riga = $dettaglio[$req] ?? null;
        if ($riga !== null && $riga !== $stato) {
            $disaccordo[] = sprintf('REQ-%s (riga %s, avanzamento %s)', $req, $riga, $stato);
        }
    }

    // E' il controllo che ha trovato il difetto peggiore del 2026-12-15: l'avanzamento dava REQ-02
    // per fatto e la riga diceva «nessun `multiFactorAuthentication` in nessun pannello, grep: 0
    // righe». Il grep era esatto; la conclusione no, perche' la chiamata e' fattorizzata in
    // `ApplyMultiFactorAuthenticationToPanelAction` e quella stringa nei provider non compare.
    // Un requisito bloccante dato per assente mentre e' fatto e' lavoro svolto e non dichiarato.
    expect($disaccordo)->toBe([], "Avanzamento e righe di dettaglio dicono stati diversi:\n  ".implode("\n  ", $disaccordo)."\nVerificare sul codice quale dei due e' vecchio, correggere la riga e rigenerare i conteggi.");
});

it('tiene il conteggio allineato alle righe', function (string $etichetta, string $simbolo): void {
    preg_match_all('/^- \*\*'.preg_quote($etichetta, '/').':\*\* (\d+) \(([^)]+)\)/mu', file_get_contents(matricePath()), $m, PREG_SET_ORDER);

    expect($m)->toHaveCount(1, sprintf("La voce «%s» del conteggio non si legge piu': se e' stata riscritta, va riscritta anche questa regola.", $etichetta));

    $dichiarati = matriceEspandiElenco($m[0][2]);
    $misurati = matriceRequisitiConStato($simbolo);

    expect($dichiarati)->toBe($misurati, sprintf(
        "Il conteggio «%s» non deriva dalle righe.\n  dichiara: %s\n  le righe: %s\nLe righe sono l'evidenza: rigenerare il conteggio, non il contrario.",
        $etichetta,
        implode(', ', $dichiarati),
        implode(', ', $misurati),
    ));

    expect((int) $m[0][1])->toBe(count($misurati), sprintf('La voce «%s» dichiara %d requisiti ma ne elenca %d.', $etichetta, (int) $m[0][1], count($dichiarati)));
})->with([
    'coperti' => ['Coperti', '✅'],
    'parziali' => ['Parziali', '⚠️'],
    'assenti' => ['Assenti', '❌'],
]);

it('tiene il riepilogo allineato alle righe', function (string $simbolo): void {
    preg_match_all('/^\|\s*'.preg_quote($simbolo, '/').'\s*\|\s*([0-9,\s]+)\|\s*(\d+)\s*\|/mu', file_get_contents(matricePath()), $m, PREG_SET_ORDER);

    expect($m)->toHaveCount(1, sprintf("La riga «%s» del riepilogo non si legge piu'.", $simbolo));

    $dichiarati = matriceEspandiElenco($m[0][1]);
    $misurati = matriceRequisitiConStato($simbolo);

    expect($dichiarati)->toBe($misurati, sprintf(
        "Il riepilogo «%s» non deriva dalle righe.\n  dichiara: %s\n  le righe: %s",
        $simbolo,
        implode(', ', $dichiarati),
        implode(', ', $misurati),
    ));

    expect((int) $m[0][2])->toBe(count($misurati));
})->with(['✅', '⚠️', '❌']);

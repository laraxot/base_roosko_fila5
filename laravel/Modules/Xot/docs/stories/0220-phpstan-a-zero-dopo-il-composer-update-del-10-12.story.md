---
created: 2026-12-10
document_type: story
updated: 2026-12-16
title: "PHPStan da 37 errori a 0 dopo il composer update del 10/12, con codice valido su entrambe le versioni di ogni pacchetto"
status: done
date: 2026-12-10
module: Xot
issues:
  - laraxot/base_quaeris_fila5#287
related:
  - 0219-phpstan-a-zero-dopo-il-pull-del-10-12.story.md
qmd: "phpstan 37 errori composer update 2026-12-10 maatwebsite excel 4 FromCollection Enumerable fatal error Export class-string Safe 3.5.0 imagecolorallocate imagecolorresolve CastsAttributes HasXotFactory is_callable Factory state view getData"
---

# PHPStan da 37 errori a 0 dopo il composer update del 10/12

## Context and Problem Statement

La story 0191 aveva portato PHPStan a 0 con il vendor del mattino. Nel pomeriggio un `composer update` (lock nella root
`4eb1f838b3`, issue #287) ha cambiato: thecodingmachine/safe 3.4.0 -> 3.5.0, maatwebsite/excel 3.1.70 -> 4.0.7
(major, ammessa dal vincolo `^3.1 || ^4.0` di Xot), laravel/framework 13.43 -> 13.46, phpstan/phpstan 2.3.7 -> 2.4.0 e
larastan. PHPStan trova 37 errori in file che nessuno ha toccato. Quattro non sono solo statici: con maatwebsite/excel 4
gli export di Quaeris senza tipo di ritorno vanno in errore fatale appena vengono caricati. Come si torna a 0 con codice
che funzioni anche negli altri progetti, che condividono i moduli ma hanno un altro lock?

## Decision Drivers

- Mai `@phpstan-ignore`, baseline, `@var` inline o cast (regola PHPStan del progetto).
- I moduli girano anche con Safe 3.4.0, maatwebsite/excel 3.1 e Laravel 13.43: la correzione deve valere in entrambe le
  versioni di ogni pacchetto, non solo con il vendor di qui.
- Un errore fatale a runtime conta piu' dell'errore di PHPStan che lo rivela.

## Considered Options

- Correggere ogni punto con forme valide prima e dopo l'aggiornamento.
- Bloccare i pacchetti alle versioni precedenti nel vincolo di Xot.
- Adottare le forme nuove (`Safe\imagecolorallocate`, il tipo `Export`), valide solo con i pacchetti nuovi.

## Decision Outcome

Chosen option: "correggere ogni punto con forme valide prima e dopo l'aggiornamento", because ogni errore ha una forma
che soddisfa entrambe le versioni, mentre il blocco dei pacchetti terrebbe fuori le correzioni di sicurezza di #287 e le
forme nuove romperebbero gli altri progetti.

| Errori | Pacchetto | Causa | Correzione |
|---|---|---|---|
| 19 | phpstan 2.4 | `HasXotFactory::factory()`: dopo `is_callable($count)` PHPStan tipizza il ramo dell'array callable come `array<0\|1\|string, mixed>`, che `Factory::state()` non accetta (un errore per ogni modello che usa il trait). | Prima `is_array()`, poi `is_callable()`. Un array e' sempre uno stato a chiavi stringa; l'array callable, che nessun chiamante usa (verificato), ora viene rifiutato da `normalizeState()` con `InvalidArgumentException`. |
| 6 | Safe 3.5.0 | La 3.5.0 copre `imagecolorallocate`: la nativa viene segnalata, ma `Safe\imagecolorallocate` non esiste nella 3.4.0 (Chart `ExportChartToPngAction`, Quaeris `ExportFilamentWidgetToPngAction`). | `imagecolorresolve()`, come in Media il 1/12: restituisce sempre `int`, nessuna versione di Safe la copre, su truecolor da' lo stesso colore. Via anche i cast `(int)`, che trasformavano un `false` in nero. |
| 5 | Laravel 13.46 | `CastsAttributes` ha tolto i `@param` di `$model` e `$value`: i parametri senza tipo di Limesurvey `LimeLangField` restano scoperti. | Le firme native dell'interfaccia, gia' presenti nella 13.43 (verificato sull'archivio in cache di Composer), come `Lang\Casts\LangField`. |
| 4 | excel 4 | `FromCollection::collection(): Enumerable` ora e' un tipo nativo. Quaeris `AlertExport`, `ContactListExport`, `EmailsExport`, `OptoutExport` non dichiaravano il ritorno: **errore fatale al caricamento** della classe. | `: Collection`, compatibile con l'interfaccia della 4 e con quella senza tipo della 3.1. |
| 1 | excel 4 | `Excel::download()` vuole `Export`; `SurveyExportTypesEnum::exportClass()` era `class-string` senza tipo, quindi `new $exportClass` era un `object`. | `class-string<FromArray\|FromCollection\|FromQuery>`: esistono nella 3.1 e nella 4, dove estendono `Export`. Un `instanceof Export` sarebbe sempre falso nella 3.1. |
| 2 | phpstan/larastan | Cms `PageComponentDataMergeTest` chiama `getData()` sul ritorno di `Page::render()`, dichiarato `ViewContract\|Factory`. `view()` e' identica nella 13.43 e nella 13.46: la segnalazione viene dall'analizzatore aggiornato, la causa precisa non l'ho isolata. | `Page::render(): ViewContract`: `view()` con un nome restituisce sempre una View, e una Factory non e' un ritorno documentato di `Component::render()`. |

### Consequences

- Good, because PHPStan torna a 0 e nessuna correzione dipende dalla versione installata dei pacchetti.
- Good, because i quattro export di Quaeris tornano utilizzabili: con il vendor aggiornato e senza correzione, il
  primo download di quegli elenchi avrebbe dato un errore fatale. Vale anche per la produzione se `deploy.sh`
  (`composer update -W`) installa maatwebsite/excel 4.
- Good, because `HasXotFactory` ha un test senza database dei quattro usi validi e del rifiuto degli array a chiavi
  intere.
- Bad, because un array callable come primo argomento di `factory()`, che il contratto ammetteva come callable, ora e'
  rifiutato. Nessun chiamante lo usa; chi ne avesse bisogno passa una closure.
- Neutral, because maatwebsite/excel 4 e' una major: oltre a questi punti PHPStan non trova altre incompatibilita' e tutte
  le 15 classi export dei moduli si caricano, ma il comportamento dei download non e' provato da un test che giri qui.

### Confirmation

- `./vendor/bin/phpstan analyse` (tutto il progetto, livello di `phpstan.neon`, vendor aggiornato): `[OK] No errors`.
- Caricamento di tutte le 15 classi dei moduli che usano `Maatwebsite\Excel\Concerns`: 15 su 15, nessun errore. La
  versione precedente di `AlertExport` caricata accanto: `Declaration of ...::collection() must be compatible with
  FromCollection::collection(): Illuminate\Support\Enumerable`.
- `imagecolorallocate` e `imagecolorresolve` su un'immagine truecolor, per i colori usati: stesso valore.
- Pest: `HasXotFactoryStateTest` 6/6 (nuovo), Cms `PageComponentDataMergeTest` 4/4. Quaeris `ExportTypeFormatTest` e
  Xot `HasXotFactoryTest` non partono qui (1045 sull'utente del database di test; manca `database/test_data.sqlite`),
  blocchi preesistenti.
- Pint verde sui file toccati. PHPMD e PHPInsights: nessun avviso nuovo, tranne i parametri inutilizzati di
  `LimeLangField::set()`, imposti dall'interfaccia, e `new` senza parentesi nel test, che e' lo stile di Pint.

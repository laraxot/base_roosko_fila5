---
title: "ADR — Lang"
type: index
status: active
owner: Lang
module: Lang
tags: [adr, decisioni, lang, translations]
created: 2026-11-18
updated: 2026-12-08
qmd: "Lang ADR architecture decision record MADR formato localizzazione etichette traduzioni stato copertura"
---

# ADR — Lang

Il **perché** di come Lang porta i testi nel pannello Filament: le etichette nascono dai file di lingua del modulo che
usa il componente (non da `->label()` nel codice), e le chiavi mancanti non diventano mai scritture su file per una
visita (si accende a mano con `LANG_SAVE_MISSING_TRANSLATIONS`), perché un file di lingua riscritto a runtime può mandare
in 500 la produzione e sporca il repository a ogni pagina aperta in locale.

Leggili prima di: scrivere etichette in una Resource, toccare `AutoLabelAction`, `SaveTransAction` o
`LangServiceProvider::registerFilamentLabel()`, cambiare la configurazione `lang.save_missing_translations`, o
modificare il selettore di lingua.

Un ADR del modulo Lang registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale su localizzazione, traduzioni e cambio lingua; una decisione nuova ne supera una vecchia (`status: superseded` con link alla nuova), non ne riscrive la storia. Non si scrive un ADR per un dettaglio locale o un'ipotesi non verificata. Ogni affermazione ha un file di prova. Template: [0000-template](0000-template.md); standard: [Xot ADR](../../../Xot/docs/adr/README.md).

## Regola delle chiavi

Le chiavi nuove seguono la forma canonica:

```text
<namespace>::<file>.<collection>.<key>.<type>
```

Il segmento `<file>` è il nome del file PHP in `lang/<locale>`; `<type>` è
sempre esplicito (`label`, `title`, `description`, `message`, ecc.). Perciò
`trade::widgets.signal.none_value` è incompleta: non dichiara il tipo della
foglia e può risolvere un gruppo invece di una stringa. Un esempio completo è
`trade::widgets.signal.empty.value`.

Quando una chiave viene corretta, codice chiamante e cataloghi delle lingue
supportate devono essere aggiornati nello stesso cambiamento, mantenendo i
placeholder. Il riferimento operativo condiviso è
[Xot — protocollo delle chiavi di traduzione](../../../Xot/docs/adr/0037-translation-key-protocol.md).

## Formato MADR

Frontmatter (`title`, `type: decision`, `status`, `created`, `updated`, `module`, `decision-makers`, `qmd`) e sezioni nell'ordine: `## Contesto`, `## Driver della decisione`, `## Alternative scartate`, `## Decisione`, `## Conseguenze`, `## Conferma`. La Conferma è un test esistente, un comando eseguibile da `laravel/` o una regola di revisione; se non c'è, lo dice («Nessuna conferma automatica oggi; proposta: …»). Se il codice contraddice l'ADR si aggiunge `## Stato attuale` (caso di 0004). Nome file `NNNN-kebab-case.md`, senza date. Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md), controllate da `laravel/Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

Questo README è l'indice di riferimento della cartella: ogni ADR vi compare come `[titolo](file.md)`.

## ADR presenti

Indice machine-readable con stato: [index.md](index.md).

| ADR | Decisione | Conferma |
|---|---|---|
| [0001-cambio-lingua-con-url-localizzato](0001-cambio-lingua-con-url-localizzato.md) | cambio lingua con URL localizzato | test (`LanguageSwitcherWidgetTest`), con due invarianti non provate |
| [0002-translation-key-shape](0002-translation-key-shape.md) | forma esplicita della chiave e ownership del catalogo | solo regola di revisione |
| [0003-filament-labels-are-autoconfigured-by-lang-provider](0003-filament-labels-are-autoconfigured-by-lang-provider.md) | le etichette Filament si configurano da `LangServiceProvider` | test (`AutoLabelActionContractTest`), rami limite non asseriti |
| [0004-filament-labels-from-module-translation-files](0004-filament-labels-from-module-translation-files.md) | etichette Filament dai file di lingua del modulo via `configureUsing` | test + regola di revisione; ha `## Stato attuale` |
| [0005-lang-owns-localization-data](0005-lang-owns-localization-data.md) | Lang possiede i dati di localizzazione | test (`LangServiceProviderTest`, `LangConfigDataTest`) + regola di revisione |
| [0006-language-switcher-standalone-view](0006-language-switcher-standalone-view.md) | vista language switcher standalone con URL precomputati | test (`LangCoverageBoostTest`), resa Folio non provata |
| [0007-missing-translations-written-only-in-local](0007-missing-translations-written-only-in-local.md) | `superseded by 0010` | — |
| [0010-chiavi-mancanti-mai-scritte-da-una-visita](0010-chiavi-mancanti-mai-scritte-da-una-visita.md) | una visita non scrive i file di lingua, neanche in locale (#1284) | test (`SaveTransActionDefaultTest`, `NoAutoWrittenUserMenuKeysTest`), non eseguiti il 2026-12-23 |
| [0009-cambio-lingua-con-url-localizzato](0001-cambio-lingua-con-url-localizzato.md) | `superseded by 0001-cambio-lingua-con-url-localizzato.md` | — |

Copie con path senza numero, tenute per non rompere i link storici (verificato il 2026-12-08: tutte con `status: accepted`):

- [cambio-lingua-con-url-localizzato](0001-cambio-lingua-con-url-localizzato.md) — canonico: 0001.
- [filament-labels-from-module-translation-files](0004-filament-labels-from-module-translation-files.md) — canonico: 0004.
- [lang-owns-localization-data](0005-lang-owns-localization-data.md) — canonico: 0005.
- [language-switcher-standalone-view](0006-language-switcher-standalone-view.md) — canonico: 0006.
- [missing-translations-written-only-in-local](0007-missing-translations-written-only-in-local.md) — canonico: 0007.

Policy trasversale su dati sacri e test isolati: [0013-dati-sacri-migrazioni-e-test](../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md).

## Stato di copertura

Misura del 2026-11-26, su 7 ADR vivi e 2 stub.

- 6 ADR su 7 hanno almeno un test come Conferma; 1 (`0002`) ha solo regole di revisione. Nessuno dei sette è provato per intero: i limiti sono scritti nella sezione Conferma di ciascuno.
- Lo script citato prima da `0002` (`bashscripts/tools/i18n/check-key-shape.py`) non esisteva: tolto (`audit-locales.py` è l'unico strumento in `bashscripts/tools/i18n`).
- Pest non è stato eseguito in questa revisione: i comandi nelle Conferme sono quelli giusti per i test indicati, ma non ho il verde.

## Decisioni aperte

- `0002` ripete in forma locale Xot ADR [0037](../../../Xot/docs/adr/0037-translation-key-protocol.md) (stessa forma di chiave, `decision-makers: [Xot, Lang]`): tenerlo o marcarlo `superseded`?
- `0003` e `0004` descrivono la stessa scelta (le etichette Filament si configurano con `configureUsing` dai file di lingua del modulo): fonderli?

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Lang** (repository Git `module_lang_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Le voci dei file di traduzione non si cancellano: AutoLabel le crea, si migliorano](0008-voci-di-traduzione-non-si-cancellano.md) — accepted
- [ADR — Cambio lingua con URL localizzato (copia superseded)](../wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7) — superseded by ADR-0001
- ADR — Cambio lingua con URL localizzato — superseded
- ADR — Le etichette Filament vengono dai file di lingua del modulo, applicate globalmente con configureUsing — superseded
- Lang possiede i dati di localizzazione — superseded
- Lang — vista language switcher standalone — superseded
- ADR — Le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale — superseded

---
status: active
title: "ADR — UI"
type: index
module: UI
tags: [adr, decisioni, ui, blocchi, filament]
created: 2026-11-18
updated: 2026-12-08
owner: UI
qmd: "UI ADR architecture decision record MADR NNNN-slug IDColumn blocchi CMS conferma copertura"
---

# ADR del modulo UI

UI è un modulo di base usato da Cms, dai temi e dai pannelli: le sue decisioni riguardano soprattutto **i confini** (cosa UI può sapere degli altri moduli, cosa non autorizza) e **i blocchi di contenuto** (come si trovano, come si localizzano, come si disegnano quando sono rotti).

**Quando leggerli**: prima di importare una classe di un altro modulo in UI, di aggiungere o rinominare un blocco del page builder, di cambiare cosa mostra `x-ui::render.block`, `GetAllBlocksAction`, `Render/Block.php`, `IDColumn` o i contratti Map/Geocoding, o di far decidere a un componente UI chi può vedere un dato di dominio. Cosa promettono le singole Action: [contratti](../contracts/README.md).

## Metodo

Un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Non è un diario ne' una spiegazione retroattiva inventata. Una modifica sostanziale crea un nuovo ADR e segna il vecchio `superseded` (con `superseded_by`); le decisioni vanno verificate contro codice e test correnti.
Il nome del file è `NNNN-argomento-in-kebab-case.md`, senza date (la data sta nella frontmatter): lo impone `Modules/Xot/tests/Unit/Docs/AdrFilenamesAreNumberedTest.php`.
Eccezioni: `README.md`, `INDEX.md`/`index.md`, `0000-template.md` e i puntatori `status: superseded`.
Regola canonica: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md); standard condivisi: [Xot ADR](../../../Xot/docs/adr/README.md); template: [0000-template](0000-template.md).

## Formato

Frontmatter: `title`, `type: decision`, `status` (`proposed`, `accepted`, `deprecated`, `superseded`), `superseded_by` se superato, `created`, `updated`, `module`, `decision-makers`. Sezioni `##` in italiano, in quest'ordine (il test dei pacchetti le richiede tutte per ogni file `type: decision`):

1. `Contesto`: fatti, vincoli e la domanda.
2. `Driver della decisione`: vincoli, rischi e obiettivi che pesano sulla scelta.
3. `Alternative scartate`: ogni alternativa seria con il motivo.
4. `Decisione`: cosa si fa, in concreto, e dove sta nel codice.
5. `Conseguenze`: pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.
6. `Conferma`: controllo ripetibile (test con percorso che esiste, comando eseguibile da `laravel/`, o regola di revisione). Se non c'è un controllo automatico lo dice: «Nessuna conferma automatica oggi; proposta: …». La presenza dell'ADR non prova l'implementazione.

Se il codice di oggi contraddice l'ADR si aggiunge `## Stato attuale` con ciò che il codice fa davvero (file e riga); la storia non si riscrive. `## Verifica` elenca comandi e test che esistono davvero; i path `Modules/...php` citati devono esistere.

## Decisioni

| ADR | Stato | Decisione in una riga | Conferma |
|---|---|---|---|
| [0001](0001-block-discovery-by-filament-blocks-folder.md) | accepted | I blocchi si scoprono da `Modules/*/app/Filament/Blocks/*.php`; il nome della classe è la chiave `type` dei contenuti. | test con group `UI-BLOCKS-INV-1`, `-2`; test Cms `FilamentBuilderBlocksTest` |
| [0002](0002-idcolumn-mandatory-on-tables.md) | accepted (mandato non rispettato) | Ogni tabella Filament ha `IDColumn` come prima colonna (self-link `#record-{id}`, copiabile). | `IDColumnTest` prova solo la resa; il mandato non ha conferma |
| [0003](0003-missing-block-view-shows-type-not-content.md) | accepted | Vista mancante: avviso con vista e tipo, mai il contenuto del blocco. | `RenderBlockMissingViewTest` (un caso, senza group) |
| [0004](0004-optional-cms-delegation-for-block-data.md) | accepted | UI nomina il resolver di Cms come stringa e lo usa solo se la classe esiste; mai un `use` di Cms. | test con group `UI-BLOCKDATA-INV-1..4` |
| [0005](0005-ui-blocks-use-cms-localization.md) | accepted | Testi e URL dei blocchi arrivano dai dati del CMS, con ripiego autonomo. | stessi test di 0004; il divieto di testi nel codice è solo revisione |
| [0006](0006-ui-does-not-authorize-domain-data.md) | proposed | UI è il layer di presentazione e contratti; non possiede né autorizza i dati di dominio (Geo). | nessun test; i contratti e i Null esistono ma nessuno li usa |

Puntatore `superseded`, senza numero: [id-column-mandatory-on-tables](id-column-mandatory-on-tables.md) → [0002](0002-idcolumn-mandatory-on-tables.md).

Anche le varianti non numerate restano indicizzate qui (verificato il 2026-12-08: hanno ancora uno `status` proprio, non `superseded`):

- [Delega opzionale a Cms per i dati dei blocchi](0004-optional-cms-delegation-for-block-data.md) — accepted; canonico: 0004.
- [Scoperta dei blocchi per cartella](0001-block-discovery-by-filament-blocks-folder.md) — accepted; canonico: 0001.
- [Vista mancante: tipo sì, contenuto no](0003-missing-block-view-shows-type-not-content.md) — accepted; canonico: 0003.
- [Blocchi UI localizzati dal CMS](0005-ui-blocks-use-cms-localization.md) — accepted; canonico: 0005.
- [UI è il layer condiviso e non possiede né autorizza il dominio](0006-ui-does-not-authorize-domain-data.md) — proposed; canonico: 0006.

## Stato di copertura (misurato il 2026-11-26)

- 6 ADR numerati (5 `accepted`, 1 `proposed`) e 2 puntatori `superseded`. Tutti hanno le sei sezioni nell'ordine, `created`, `updated` e intestazioni in italiano; l'audit dei documenti non riporta gap su `docs/adr`.
- Conferma con un test Pest esistente: 0001, 0003, 0004, 0005 (0003 senza group). Conferma parziale: 0002. Nessuna conferma automatica: 0006.
- ADR con `## Stato attuale` (il codice dice altro): 0002, 0003, 0004, 0005, 0006.
- I test citati non sono stati rieseguiti in questo passaggio (Pest scrive sul database di sviluppo): i percorsi esistono, l'esito va riverificato con i comandi nelle sezioni `Conferma`.

## Decisioni aperte (servono un umano)

- **0002**: l'ADR dice «obbligatoria» ma 19 file usano ancora `TextColumn::make('id')` e la conferma originale (`NoDomainPrefixedTableColumnsTest`, regola `.cursor`) non esiste. Aggiungere il test arch con il debito in `tests/Arch/debt.php`, oppure declassare il mandato a «consigliata».
- **0006**: nessun consumer dei contratti Map/Geocoding di UI e nessun binding (`UIServiceProvider.php:15-17`). Accettare (e collegare Geo), oppure togliere contratti e adapter e chiudere l'ADR come `deprecated`. Il file `docs/geo-boundary.md`, citato nel provider, non esiste.
- **0003 / 0005**: `title` e `message` dell'avviso di vista mancante sono stringhe inglesi fisse in `Block.php:49-52`; vanno spostate nei file lingua (modifica di codice, non fatta qui).
- Il contratto della localizzazione è `get-localized-block-data-action.md` (classe `GetLocalizedBlockDataAction`). Il file col nome `resolve-*` è stato tolto il 2026-12-22.

## Riferimenti

- Policy trasversale su dati sacri e test isolati: [0013-dati-sacri-migrazioni-e-test](../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md).
- Stato di ciascun ADR: [index.md](index.md).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/UI** (repository Git `module_ui_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — I blocchi del page builder si scoprono dalla cartella app/Filament/Blocks di ogni modulo](block-discovery-by-filament-blocks-folder.md) — superseded
- [ADR — Un blocco con vista mancante mostra vista e tipo, mai il contenuto](missing-block-view-shows-type-not-content.md) — superseded
- [ADR — UI delega la localizzazione dei blocchi a Cms solo se presente, senza dipendere da Cms](optional-cms-delegation-for-block-data.md) — superseded
- [ADR — Blocchi UI localizzati dal CMS](ui-blocks-use-cms-localization.md) — superseded
- [ADR — UI è il layer condiviso e non possiede né autorizza il dominio](ui-does-not-authorize-domain-data.md) — superseded

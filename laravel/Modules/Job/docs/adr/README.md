---
title: "ADR del modulo Job"
type: index
module: Job
status: active
tags: [adr, decisioni, job]
created: 2026-11-18
updated: 2026-12-08
qmd: "Job adr architecture decision records madr formato"
---

# ADR del modulo Job

Le scelte di Job che sembrano eccessive o strane finché non si vede il rischio: comandi Artisan e `.env` scritti dal
pannello, una riga di shell passata a `exec()`, una tabella che il pannello non deve poter scrivere.

Un ADR registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale, e il suo perche'.
Non e' un diario ne' una spiegazione retroattiva: se la decisione non e' dimostrabile dal codice o da una story/doc del repo, non si scrive.
Il nome del file e' `NNNN-<argomento>.md` in kebab-case, senza date (la data sta nella frontmatter).

**Quando leggerli**: prima di aggiungere un pulsante che lancia un comando, un campo alle impostazioni del worker, o
una pagina a `JobResource`; e prima di "semplificare" un controllo di autorizzazione che sembra doppio.

## Formato

Sei titoli, in quest'ordine: `## Contesto`, `## Driver della decisione`, `## Alternative scartate`, `## Decisione`,
`## Conseguenze`, `## Conferma`. La Conferma è un test (percorso e `--group` se c'è), un comando eseguibile da `laravel/`
o una regola di review; se non esiste una conferma automatica si scrive «Nessuna conferma automatica oggi; proposta: …».
Se il codice contraddice la decisione, prima della Conferma c'è `## Stato attuale`. Frontmatter: `title`, `type: decision`,
`status`, `created`, `updated`, `module`, `decision-makers`.

Template: [0000-template.md](0000-template.md).
Guard: `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.
Chi cambia una decisione scrive un nuovo ADR e segna il precedente `superseded by <file>`.

## Decisioni

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-artisan-commands-from-ui-exact-match-allowlist](0001-artisan-commands-from-ui-exact-match-allowlist.md) | accepted | Comandi Artisan dalla UI: solo super-admin, match esatto con i pulsanti, controllo ripetuto nel metodo Livewire, nessun argomento libero. | Sì: `JobStatusAuthorizationTest.php`, `--group=JOB-ARTISAN-INV-1` |
| [0002-jobs-table-read-only-in-admin](0002-jobs-table-read-only-in-admin.md) | accepted | La tabella `jobs` nel pannello è in sola lettura: niente create/edit su `JobResource`, la coda la scrive il codice. | No: il test esiste ma è stale (Stato attuale) |
| [0003-queue-worker-flags-from-tenant-settings](0003-queue-worker-flags-from-tenant-settings.md) | accepted | Flag del worker (`timeout/sleep/tries`) dalle impostazioni del tenant, solo interi nella riga di shell. | Sì: `JobConfigDataTest.php`, `--group=JOB-WORKER-CMD-INV-1`, `JOB-WORKER-CMD-INV-2` |

Elenco con stato: index.md.

## Stato di copertura

ADR: 3. Con conferma automatica (test o comando eseguibile da `laravel/`): 2. ADR 0002 ha una sezione «Stato attuale»: il codice registra solo `index` e il test si aspetta anche `board`.

## Backlog

- Correggere l'attesa di `tests/Unit/Filament/Resources/JobResourceReadOnlyTest.php` da `['index', 'board']` a `['index']`.
- Allineare `ScheduleStatusWidget` e `JobStatusWidget` all'ADR 0001 (debito dichiarato nelle Conseguenze).
- `0000-template.md` è il modello, non una decisione.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Job** (repository Git `module_job_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

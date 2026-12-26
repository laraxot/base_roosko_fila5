---
status: active
title: "ADR — Xot"
type: index
tags: [adr, decisioni, harness]
created: 2026-11-18
updated: 2026-12-08
qmd: "xot adr indice decisioni formato standard actions services harness pest arch testcase"
---

# ADR di Xot

Il **perche'** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Un ADR deve rendere leggibili contesto, driver, alternative, decisione, conseguenze e una conferma ripetibile; non è un diario né una spiegazione retroattiva inventata.

Le decisioni vanno verificate contro codice e test correnti. Una modifica sostanziale crea un nuovo ADR e collega il precedente come superseded/deprecated. Il lavoro di scrittura si traccia nella story BMAD del modulo owner (`docs/stories/`).

## Formato (MADR breve / harness)

File: `docs/adr/NNNN-titolo-con-trattini.md` (NNNN a 4 cifre, prossimo libero); nessuna data o timestamp nel nome (la data sta nella frontmatter). Eccezioni al prefisso numerico: `README.md`, `INDEX.md`/`index.md` e, se presente, `0000-template.md`. Un numero non si riusa mai nella stessa cartella (un duplicato prende il prossimo libero) e il nome del file sta entro 100 caratteri: parole chiave extra vanno in `qmd:`. Due controlli di `AdrFilenamesAreNumberedTest`, introdotti il 2026-12-18 con la story 5100 del monorepo.

Ispirazione obbligatoria: il [template dell'harness](https://raw.githubusercontent.com/robertogallea/laravelday-harness-workshop/refs/heads/main/docs/adr/0000-template.md). La copia locale `0000-template.md` non è presente in questa cartella; le intestazioni inglesi del modello remoto si adattano a quelle italiane qui sotto.

```markdown
---
status: proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers:
---

# <!-- problema + soluzione -->

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione

## Alternative scartate

## Decisione

## Conseguenze

## Conferma
```

Ogni ADR non superseded ha queste sei sezioni, in questo ordine o equivalente; una può mancare solo con una deroga dichiarata nel file.

La governance dei contratti comportamentali, collegati agli ADR tramite invarianti con ID stabile e gruppo Pest, è la decisione [0012](0012-behavioral-contract-governance.md); il registro dei contratti è [../contracts/README.md](../contracts/README.md), l'indice di lavoro ../contracts/index.md.

## Duplicati e superseded

Un file duplicato non si cancella: riceve `status: superseded by <canonico>.md` nella frontmatter e, in cima al corpo, la riga «Superseded da ...». Il canonico è la versione numerata.

Verificato il 2026-12-08: i file alias `00010`, `00011`, `0006-no-standalone-livewire-widgets`, `0014-mixed-last-resort`, `0019`, `0028`, `0031`, `0033` e `0035` non sono in cartella; le loro righe restano nell'indice e puntano al canonico.

## Indice degli ADR

Un file per decisione. Colonne: stato dalla frontmatter, scopo (il titolo dell'ADR), tipo di conferma (`test` = esiste un file di test citato, `comando` = un comando eseguibile da `laravel/`, `review` = solo regola di review). index.md elenca gli stessi file con numero e canonico/superseded; i due elenchi devono citare gli stessi file e si aggiornano nello stesso commit.

| ADR | Stato | Scopo | Conferma |
|---|---|---|---|
| [0001-actions-over-services](0001-actions-over-services.md) | accepted | Le operazioni di business nuove si scrivono come Queueable Actions ; i Services di AI, Geo, Job sono debito (Stato attuale: il codice contraddice) | test: `ArchitectureTest.php`, `NoServicesTest.php` |
| [00010-no-ticket-logic-in-page-slug-middleware](0010-no-ticket-logic-in-page-slug-middleware.md) | superseded da `0010-no-ticket-logic-in-page-slug-middleware.md` | No ticket logic in PageSlugMiddleware | review |
| [00011-contract-docblock-reference](0011-contract-docblock-reference.md) | superseded da `0011-contract-docblock-reference.md` | @contract docblock reference on Actions | test: `ActionContractsAreCompleteTest.php` |
| [0002-queueable-actions-over-framework-jobs](0002-queueable-actions-over-framework-jobs.md) | accepted | Le operazioni applicative usano Queueable Actions, non Job duplicati | test: `NoJobsTest.php`, `NoServicesTest.php` |
| [0003-pest-as-test-runner](0003-pest-as-test-runner.md) | accepted | Pest e' il formato e il runner dei test applicativi | comando |
| [0004-one-model-one-migration](0004-one-model-one-migration.md) | accepted | Ogni modello persistente ha una migrazione owner | test: `MigrationConventionsTest.php` |
| [0005-owner-local-documentation](0005-owner-local-documentation.md) | accepted | Le decisioni vivono nella documentazione dell'owner | test: `PackagesHaveContractsAndAdrTest.php` |
| [0006-no-standalone-livewire-widgets](0008-filament-widgets-over-standalone-livewire.md) | superseded da `0008-filament-widgets-over-standalone-livewire.md` | Nessun Livewire standalone: usare Filament Widget | test: `AuthSchemaDelegationContractTest.php`, `NoLivewireDirectoriesInModulesTest.php` |
| [0006-xot-base-extension-points](0006-xot-base-extension-points.md) | accepted | I moduli estendono i punti base Xot del framework | test: `ArchitectureTest.php` |
| [0007-module-local-pest-testcase-binding](0007-module-local-pest-testcase-binding.md) | accepted | Il TestCase Pest si lega nel file di test che lo usa | test: `ModulePestBootstrapDoesNotBindTestCaseTest.php` |
| [0008-filament-widgets-over-standalone-livewire](0008-filament-widgets-over-standalone-livewire.md) | accepted | No standalone Livewire, usa Filament widget | test: `NoLivewireDirectoriesInModulesTest.php` |
| [0009-laravel-bootstrap-provider-registry](0009-laravel-bootstrap-provider-registry.md) | accepted | Bootstrap Laravel 13 minimale e discovery dei moduli (Stato attuale: applicata solo in parte) | comando |
| [0010-no-ticket-logic-in-page-slug-middleware](0010-no-ticket-logic-in-page-slug-middleware.md) | accepted | Niente logica di dominio ticket in `PageSlugMiddleware` del Cms | comando |
| [0011-contract-docblock-reference](0011-contract-docblock-reference.md) | accepted | @contract docblock reference su Actions | test: `ActionContractsAreCompleteTest.php` |
| [0012-behavioral-contract-governance](0012-behavioral-contract-governance.md) | accepted | Governance dei Behavioral Contract con invarianti verificabili | test: `ActionContractsAreCompleteTest.php`, `PackagesHaveContractsAndAdrTest.php` |
| [0013-dati-sacri-migrazioni-e-test](0013-dati-sacri-migrazioni-e-test.md) | accepted | I dati sono sacri: mai migrate:fresh/reset/rollback/force, mai RefreshDatabase o reset del database nei test, test solo con .env.testing | test: `GuardTest.php` |
| [0014-merge-misto-ultima-spiaggia](0014-merge-misto-ultima-spiaggia.md) | accepted | La risoluzione mista dei conflitti Git è l'ultima spiaggia, non la strategia | comando |
| [0014-mixed-last-resort](0015-mixed-solo-come-ultima-spiaggia.md) | superseded da `0015-mixed-solo-come-ultima-spiaggia.md` | mixed solo come ultima spiaggia | comando |
| [0015-mixed-solo-come-ultima-spiaggia](0015-mixed-solo-come-ultima-spiaggia.md) | accepted | mixed solo come ultima spiaggia: tipi veri, narrowing al confine, motivazione scritta | comando |
| [0016-action-names-get-not-resolve](0016-action-names-get-not-resolve.md) | accepted | I nomi delle Queueable Action non iniziano con Resolve | comando |
| [0018-agent-harness](0018-agent-harness.md) | accepted | Harness minimo per gli agenti: ambiente leggibile, memoria verificabile, ADR e contratti in ogni pacchetto, test-sensore source-level, guard PreToolUse sulle azioni vietate, lezioni | test: `GuardTest.php` |
| [0019-architecture-rules-phparkitect](0020-architecture-tests-pest-arch.md) | superseded da `0020-architecture-tests-pest-arch.md` | Le regole architetturali sulle classi si verificano con PHPArkitect, con baseline | review |
| [0020-architecture-tests-pest-arch](0020-architecture-tests-pest-arch.md) | accepted | Le regole di architettura si verificano con Pest arch(), con ambito esplicito, debito dichiarato e cinque trappole chiuse | comando |
| [0021-auth-register-livewire-tenant-url-defaults](0021-auth-register-livewire-tenant-url-defaults.md) | accepted | La registrazione pubblica non eredita il default tenant (URL) del pannello Filament | test: `SetDefaultTenantForUrlsMiddlewareTest.php` |
| [0022-bashscripts-e-claude-fuori-dal-versionamento](0022-bashscripts-e-claude-fuori-dal-versionamento.md) | accepted | bashscripts e .claude non si versionano nel root | test: `TenantConfigTrackedTest.php` |
| [0028-mixed-is-last-resort](0015-mixed-solo-come-ultima-spiaggia.md) | superseded da `0015-mixed-solo-come-ultima-spiaggia.md` | mixed solo come ultima spiaggia | review |
| [0029-no-shared-empty-route-file](0029-no-shared-empty-route-file.md) | accepted | Nessun file di route vuoto condiviso in Modules/Xot/routes/empty.php (Stato attuale: il codice contraddice) | test: `NoSharedEmptyRouteFileTest.php`, `CanonicalEmptyRouteEntrypointsTest.php` |
| [0031-one-model-one-migration](0004-one-model-one-migration.md) | superseded da `0004-one-model-one-migration.md` | Un modello persistente, una migrazione di creazione | review |
| [0033-pest-over-phpunit](0003-pest-as-test-runner.md) | superseded da `0003-pest-as-test-runner.md` | Pest come framework di test | comando |
| [0034-pest-testcase-binding-per-file](0034-pest-testcase-binding-per-file.md) | superseded da `0007-module-local-pest-testcase-binding.md` | Il TestCase di modulo si lega in ogni file di test, mai con uses()->in() nel Pest.php del modulo | test: `ModulePestBootstrapDoesNotBindTestCaseTest.php` |
| [0035-queueable-actions-over-jobs](0002-queueable-actions-over-framework-jobs.md) | superseded da `0002-queueable-actions-over-framework-jobs.md` | Queueable Actions al posto di Job duplicati | review |
| [0036-route-entrypoints-canonical-empty](0036-route-entrypoints-canonical-empty.md) | superseded da `0029-no-shared-empty-route-file.md` | Xot — entrypoint route no-op canonico | test: `CanonicalEmptyRouteEntrypointsTest.php` |
| [0037-translation-key-protocol](0037-translation-key-protocol.md) | accepted | Protocollo delle chiavi di traduzione: namespace, file, collezione, chiave e tipo esplicito | comando |
| [0039-bmad-stories-use-madr](0039-bmad-stories-use-madr.md) | accepted | Le story BMAD usano MADR (stesso spirito del template ADR dell'harness) | test: `BmadStoriesAreMadrFormatTest.php` |
| [0040-bmad-stories-numbered-filenames](0040-bmad-stories-numbered-filenames.md) | accepted | Le nuove story BMAD usano `NNN-slug.story.md`; la cartella è solo `docs/stories/` (0059 supera `docs/bmad/stories/`); nomi legacy a quattro cifre ammessi | test: `BmadStoriesAreMadrFormatTest.php` |
| [0041-no-docs-archive-folders](0041-no-docs-archive-folders.md) | accepted | Nessuna cartella di archivio nei docs: il ripristino passa da Git (Stato attuale: il codice contraddice) | comando |
| [0042-laravel-day-harness-adoption-boundary](0042-laravel-day-harness-adoption-boundary.md) | accepted | adozione incrementale dell'harness Laravel Day | test: `PackagesHaveContractsAndAdrTest.php`, `GuardTest.php` |
| [0078-github-readme-per-pacchetto](0078-github-readme-per-pacchetto.md) | accepted | Ogni modulo e tema ha `.github/README.md`, generato da fatti verificati | test: `PackagesHaveGithubReadmeTest.php` |
| [0079-ignore-node-modules-and-vendor-in-every-package](0079-ignore-node-modules-and-vendor-in-every-package.md) | accepted | Ogni modulo e tema ignora `node_modules/` e `vendor/` a qualsiasi profondità | test: `PackagesIgnoreDependenciesTest.php` |
| [0045-docs-ceiling-100-md-enforced](0045-docs-ceiling-100-md-enforced.md) | accepted | Al massimo 100 `.md` in `docs/` e `.github/` di ogni pacchetto, con test e ratchet | test: `DocsCeilingTest.php` |
| [0076-export-filter-state-merge-parity](0076-export-filter-state-merge-parity.md) | accepted | Stato filtri della lista unito allo stesso modo in `export_xls` e `export_xlsx` | revisione |
| [0043-design-for-reuse-owner-actions](0043-design-for-reuse-owner-actions.md) | accepted | Action/Data nel modulo owner condiviso, mai copie locali | revisione |
| [0044-getxlsfields-mixed-contract](0044-getxlsfields-mixed-contract.md) | accepted | `getXlsFields` e' il catalogo colonne Excel: contratto misto path/label | revisione |
| [0077-xls-multi-sheet-by-column](0077-xls-multi-sheet-by-column.md) | accepted | Export XLS con un foglio per valore di colonna (type scheda) | test: `ExportXlsSheetsByCollectionTest.php` |
| [0046-contracts-suffix-contract-not-interface](0046-contracts-suffix-contract-not-interface.md) | accepted | Interfacce di contratto con suffisso `Contract`, mai `Interface`; guardia statica su tutti i moduli e temi (PSR: nessun suffisso imposto fuori da `Psr\`) | test: `Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php` + `Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php` |
| [0047-mfa-mode-per-domain](0047-mfa-mode-per-domain.md) | accepted | MFA dei pannelli scelta per dominio in `xra.php` (`disabled`/`optional`/`required`) | test: `ApplyMultiFactorAuthenticationToPanelActionTest.php` |
| [0048-console-commands-are-autoregistered](0048-console-commands-are-autoregistered.md) | accepted | I comandi console si autoregistrano: nessun provider li elenca (2026-12-04) | test: `CommandAutoregistrationTest.php`, `ConsoleComponentsCacheTest.php` |
| [0080-mfa-challenge-on-every-panel-entry](0080-mfa-challenge-on-every-panel-entry.md) | accepted | Chi ha l'MFA attiva inserisce il codice da qualunque ingresso nei pannelli (2026-12-09) | test: `StaffPanelsMultiFactorTest.php` (progetto ospite) |
| [0050-view-per-convenzione-mai-dichiarata](0050-view-per-convenzione-mai-dichiarata.md) | accepted | La view di una pagina/campo XotBase si ricava dalla classe: mai `$view` nella sottoclasse (2026-12-09) | test: `XotBaseSubclassesDoNotDeclareViewTest.php` |
| [0053-const-solo-come-ultima-spiaggia](0053-const-solo-come-ultima-spiaggia.md) | accepted | const solo come ultima spiaggia: enum per gli stati, config per i valori regolabili, il proprietario per il resto, `@see` su cio' che resta (2026-12-09) | test: ratchet in arrivo (story Trade 0052) |
| [0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco](0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md) | accepted | Ogni classe: docblock con scopo e `@see` in UN solo blocco (un secondo docblock stacca `@property`/`@method`); guardia statica `ClassDocblockIsSingleTest` |
| [0055-story-sempre-numerate-nnnn](0055-story-sempre-numerate-nnnn.md) | accepted | Ogni story (`.md` nelle cartelle di story di root, moduli e temi) comincia con `NNNN-`; supera cartelle, cifre e divieto di rinomina di 0040; gate `StoryFilenamesAreNumberedTest` |
| [0056-eloquent-collection-sempre-con-alias](0056-eloquent-collection-sempre-con-alias.md) | accepted | `Illuminate\Database\Eloquent\Collection` sempre importata `as EloquentCollection`: il nome nudo nasconde se è Support o Eloquent; gate `EloquentCollectionAliasTest` |
| [0059-story-solo-in-docs-stories](0059-story-solo-in-docs-stories.md) | accepted | Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più | test: `StoryFilenamesAreNumberedTest.php`, `BmadStoriesAreMadrFormatTest.php` |
| [0074-corpi-vuoti-sempre-su-piu-righe](0074-corpi-vuoti-sempre-su-piu-righe.md) | accepted | I corpi vuoti si scrivono su più righe, mai `{}` in coda alla firma (`single_line_empty_body: false`) | test: `EmptyBodyMultilineTest.php` |
| [0075-niente-migrazioni-add-update-fix-solo-create-owner](0075-niente-migrazioni-add-update-fix-solo-create-owner.md) | accepted | Niente migrazioni `add_`/`update_`/`fix_`: una sola create owner per tabella, rigirata con timestamp nuovo | test: `MigrationsOnlyCreateOwnerTest.php` |

Per tema: codice e architettura 0001, 0002, 0006, 0008, 0009, 0010, 0020, 0021, 0037; test, dati e migrazioni 0003, 0004, 0007, 0013; documentazione, contratti e harness 0005, 0011, 0012, 0018, 0022.

Regola di tipizzazione trasversale (tutti i moduli): [0015 — `mixed` solo come ultima spiaggia](0015-mixed-solo-come-ultima-spiaggia.md).

## Stato di copertura

Misurato il 2026-11-26 leggendo i file (Pest non eseguito in questa passata); il conteggio non riflette i file aggiunti o rimossi dopo quella data.

| Misura | Valore |
|---|---|
| ADR (esclusi README, index, INDEX, template) | 38 |
| di cui canonici (non superseded) | 27 |
| di cui superseded da un altro ADR (alias o duplicati, mai cancellati) | 11 |
| ADR con le sei sezioni (Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma) | 38 / 38 |
| Canonici con conferma che cita un test esistente | 18 / 27 |
| Canonici con conferma solo a comando | 9 / 27 |
| Canonici con conferma solo di review | 0 / 27 |
| ADR con «Stato attuale» (il codice di oggi contraddice la decisione) | 3 (`0001`, `0029`, `0041`) |

Una conferma «test» o «comando» dice che un controllo esiste, non che passa: nessun test è stato eseguito qui.

## Anomalie da conoscere (nessun file spostato o cancellato)

- **Numeri doppi** (misura del 2026-11-26): 0006, 0014. `0006` = `0006-xot-base-extension-points` (accepted) e `0006-no-standalone-livewire-widgets` (superseded da 0008); `0014` = `0014-merge-misto-ultima-spiaggia` (accepted) e `0014-mixed-last-resort` (superseded da 0015).
- **Numeri doppi** (verificato il 2026-12-08): anche 0042, 0043, 0044 e 0045 hanno due file ciascuno.
- **Alias a cinque cifre**: `00010`, `00011` sono copie superseded di `0010` e `0011` (restano per i link storici).
- **Numeri non usati** (nessun file): 0017, 0023, 0024, 0025, 0026, 0027, 0030, 0032, 0038.
- **Superseded**: `00010` → `0010`, `00011` → `0011`, `0006/no` → `0008`, `0014/mixed` → `0015`, `0019` → `0020`, `0028` → `0015`, `0031` → `0004`, `0033` → `0003`, `0034` → `0007`, `0035` → `0002`, `0036` → `0029`. Per `0036` (entrypoint no-op condiviso con `require` di `empty.php`) vedi anche la [story](../digests/stories-log.md): `routes/web.php` e `routes/api.php` esistono in ogni modulo, anche con il solo `<?php`.
- **Non sono decisioni** ma stanno in questa cartella: `README.md`, index.md. `0000-template.md` non è presente: il modello è quello remoto dell'harness. Nessun log o piano da spostare.

## Backlog conferme

Nessun ADR canonico ha oggi una conferma solo di review.

ADR dove la conferma esiste ma è parziale (lo dice il file): `0001` (21 file in `app/Services` contraddicono `NoServicesTest`), `0004` (un solo test, su `ticket_subscribers`), `0006-xot-base-extension-points` (otto famiglie Filament su molte), `0008` (solo l'assenza di cartelle Livewire), `0013` (il guard protegge gli agenti, non la CI), `0014-merge-misto-ultima-spiaggia` (nessuna conferma automatica per la regola 1), `0021` (il caso opposto non è testato), `0029` (due test si contraddicono), `0039`/`0040` (nessun controllo su criteri di accettazione e unicità del numero), `0041` (15 cartelle vietate presenti).

## Decisioni precedenti (formato libero, da portare ad ADR quando si toccano)

- module-admin-role-policy-bypass (riferimento non presente in questo checkout)
- security-middleware-csrf-order (riferimento non presente in questo checkout)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Xot** (repository Git `module_xot_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Tutti gli ADR e le story BMAD seguono MADR 4.0.0](0049-adopt-madr-4.md) — accepted
- [ADR — Relation manager verso pesi per rating (superseded da Progressioni 0015 e Rating 0007)](../wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7) — superseded
- [ADR — Many-to-many solo con belongsToManyX e morphToManyX, mai belongsToMany/morphToMany](0052-many-to-many-solo-via-relation-x.md) — accepted
- [I mode change dei file (`100755 => 100644`) non si versionano mai, in nessun progetto](0057-mode-change-mai-versionati.md) — accepted
- [0058-staging-isolato-per-configurazione-e-fail-closed.md](0058-staging-isolato-per-configurazione-e-fail-closed.md) — accepted
- [Una pagina canonica per i log: la risorsa Xot resta, in sola lettura](0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md) — accepted
- [Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB](0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md) — accepted
- [`docs/graphify/` non sta mai nei repo dei moduli e dei temi](0082-docs-graphify-mai-nei-repo-dei-pacchetti.md) — accepted
- [Continuita': default tecnici decisi da Rat-Man, evidenze esterne mai dichiarate](0083-continuita-decisioni-default-d10.md) — accepted

- [0084 — Dipendenze vulnerabili](0084-dipendenze-vulnerabili-correggere-senza-deroghe.md)

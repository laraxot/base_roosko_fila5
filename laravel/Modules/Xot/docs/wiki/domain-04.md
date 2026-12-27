# domain-04

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/digests/stories-log.md`

---
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
---

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show b05b3ebd8656:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Docs ceiling ≤100 su moduli/temi + protect manuals/

`stories/0149-docs-ceiling-100-wave.story.md` · done · 2026-11-25

| Owner | md |
|---|---|
| Notify | 2448 → 100 |
| User, Rating, AI, Cms, Activity, Xot, Meetup, ThemeMeetup | tutti ≤100 |

Backup Notify: `~/backups/docs-ceiling-20261125/notify-docs.tgz`.

## Docs moduli/temi ≤100 .md (ceiling)

`stories/0174-docs-ceiling-100-md.story.md` · done · 2026-12-16

Chosen: **tool `bashscripts/tools/docs/docs-ceiling-100.py` + esecuzione fleet**,
perché scala e rispetta il canone di sintesi (memoria `docs-consolidation-swarm`).

Fasi tool: (1) archive/raw digests + rm, (2) alias/superseded rm + indice,
(3) exact body dedupe, (4) cluster topic → wiki/topics, (5) overflow force-cap
con digest HISTORY.

**Consequences**

- Good, because limite misurabile e ripetibile.
- Bad, because sintesi aggressiva può perdere nuance (mitigato: git history + skip active stories).

**Confirmation**

- Conteggio per owner ≤100
- PHPStan N/A (solo md); Pest docs gate se tocca test
- Sprint `Xot/docs-ceiling-100` → done

Fleet apply `docs-ceiling-100.py --all --apply` + Xot surgical cap.
Tutti i 21 owner `docs/` ≤100 `.md` (Xot 99; Pdnd 70; Three 15; resto 100).
Tool: `bashscripts/tools/docs/docs-ceiling-100.py`.
Sprint: `Xot/docs-ceiling-100` → done.

## No docs archive folders — Git-only restore

`stories/0175-no-docs-archive-folders.story.md` · done · 2026-12-16

Chosen: ban di `archivio|archive|_archive|archived|historical|backup|backups`
sotto ogni `docs/` (moduli, temi, root). ADR Xot 0041, pointer root 0006,
rule Cursor, memoria second brain, blocco `.gitignore` su 21 root, Pest
`NoDocsArchiveFoldersTest`.

**Consequences**

- Good: canone unico; restore via `git show` / `git checkout <rev> -- path`.
- Bad: gli agenti non possono più “parcheggiare” md (mitigato da ignore + test).

**Confirmation**

- `find` su Modules/Themes/docs → 0 cartelle vietate
- Marker `Xot ADR 0041` in 21 `.gitignore`
- Pest `Modules/Xot/tests/Unit/Docs/NoDocsArchiveFoldersTest.php`: **2 passed** (8 assertions), exit 0
- Sprint `Xot/no-docs-archive-folders` → done

## [STORY] .github/README.md in ogni modulo e tema

`stories/0178-github-readme-per-pacchetto.story.md` · done · 2026-11-26

Scelta: generazione da fatti verificati; decisione in ADR 0043.

Fatto il 2026-11-26:

- 25 file `.github/README.md` creati (22 nei repo annidati, 3 nella radice: Event, Barthelemy, Meetup).
- Notify: il vecchio contenuto è ora `Modules/Notify/.github/design-comuni-issue-tracking.md` (9768 byte prima e dopo); i due rimandi in `copilot-instructions.md` (righe 384 e 430) puntano al nome nuovo.
- Guardia: `Modules/Xot/tests/Unit/Docs/PackagesHaveGithubReadmeTest.php`.
- Il generatore è uno script di sessione, non versionato: la regola vive nell'ADR e nella guardia, non nello script.

**Consequences**

- 122 link relativi controllati, 0 rotti. […]

## [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)

`stories/0179-phpstan-cleanup-xot-app.story.md` · done · 2026-10-06

**User Request**

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Scope di questo gruppo: solo `laravel/Modules/Xot/app/**` (147 segnalazioni in 54 voci, molte duplicate dallo stesso file).

**Analysis**

Le 147 segnalazioni erano in realta' 5 famiglie. Per ognuna si e' guardato cosa il codice deve fare, non il messaggio.

**1. Costanti di classe senza tipo nativo (`typeCoverage.constantTypeCoverage`, 21 costanti)**
Nel working tree le costanti `private const array X` / `public const string X` erano state riportate a `private const X` (+ `@var`) da un passaggio precedente non committato; il `HEAD` le ha tipizzate. Ripristinate con tipo nativo. […]

## Manuali d'uso per attori di moduli e temi

`stories/0184-actor-user-manuals.story.md` · complete · 2026-11-23

Prima ondata: manuali owner-localizzati per i 20 moduli e i 4 temi presenti nel workspace.

## Story: No standalone Livewire, usare Filament widget

`stories/0185-adr-0008-no-standalone-livewire-widgets.story.md` · accepted · 2026-11-23

**Descrizione**

Aggiungere un ADR che vieta l'uso di componenti Livewire standalone in tutti i moduli Xot e verticale, costringendo ogni nuova superficie UI a essere implementata con le basi Filament di Xot (`XotBaseWidget`, `XotBaseWizardWidget`, `XotBaseSection`, ecc.).

**Obiettivo**

- Centralizzare le regole UI in Xot;
- Rendere verificabile l'assenza di Livewire standalone tramite audit;
- Allineare il tema Sixteen e le pagine Folio al pattern thin-shell.

**Scope**

- In scope: nuovo codice UI in tutti i moduli; ADR 0008 in `laravel/Modules/Xot/docs/adr/`.
- Out of scope: migrazione dei widget Livewire esistenti (debt tecnico separato).

**Conferma**

- ADR 0008 creato e linkato nell'indice `README.md` del modulo Xot;
- Regola esistente `docs/wiki/rules/no-standalone-livewire-classes.md` confermata e non in conflitto; […]

## Story: Bootstrap provider registry — composer.json driven

`stories/0186-adr-0009-bootstrap-provider-registry.story.md` · accepted · 2026-11-23

**Descrizione**

Implementare il registry dei service provider basato su `composer.json` come SSoT (ADR 0009). Il file `bootstrap/providers.php` deve contenere solo `AppServiceProvider::class` e i provider dei moduli nwidart vengono scoperti automaticamente tramite la chiave `extra.laravel.providers` nei rispettivi `composer.json` e il comando `package:discover`.

**Obiettivo**

- Eliminare la manutenzione manuale di `bootstrap/providers.php`
- Auto-discovery dei provider all'aggiunta di nuovi moduli/temi
- Audit script per verificare la coerenza `composer.json` ↔ provider caricati

**Scope**

- In scope: `bootstrap/providers.php`, `XotBaseServiceProvider::registerModuleProviders()`, audit script
- Out of scope: migrazione dei provider legacy già registrati in `config/app.php` (già allineati)

**Conferma […]**

## Story: @contract docblock reference on Actions — ADR 0011

`stories/0187-adr-0011-contract-docblock-reference.story.md` · accepted · 2026-11-23

**Descrizione**

Implementare l'ADR 0011: ogni Action in `Modules/*/app/Actions/*.php` deve avere un docblock `@see docs/contracts/{ActionName}.md` (o il percorso di contratto condiviso) che fa riferimento al contratto comportamentale.

**Obiettivo**

- Garantire che ogni Action scriva o legga dati / chiami servizi esterni sia documentata
- Aggiungere i docblock `@contract` mancanti nelle Action esistenti
- Verificare con test `PackagesHaveContractsAndAdrTest` e `ActionContractsAreCompleteTest`

**Scope**

- In scope: docblock PHP per Actions in `Modules/*/app/Actions/`
- Out of scope: creazione di nuovi contratti per Action che non scrivono dati / non chiamano servizi

**Conferma**

- [ ] Tutte le Actions in `Modules/*/app/Actions/*.php` hanno `@contract` / `@see` al contratto
- [ ] Contratti esistenti presenti per le Actions che scrivono dati o chiamano servizi […]

## Ignorare e rimuovere gli artefatti generati nei pacchetti

`stories/0188-coverage-artifacts-gitignore-all-modules.story.md` · done · 2026-11-24

**Perché**

I report `tests/coverage-*.*`, gli archivi legacy in `docs/archive/` e le immagini in `docs/screenshots/` non appartengono alla superficie mantenuta dei pacchetti. Se restano tracciati aumentano il rumore nei diff, diventano obsoleti e mescolano evidenze temporanee con sorgenti e documentazione canonica.

**GitHub (tracciamento)**

- Canon: [module_xot_fila5#150](https://github.com/laraxot/module_xot_fila5/issues/150)
- Chiusura TwentyOne: [theme_twentyone_fila5#9](https://github.com/laraxot/theme_twentyone_fila5/issues/9)
- Chiusura Two: [theme_two_fila5#2](https://github.com/laraxot/theme_two_fila5/issues/2)

**Acceptance criteria**

- [x] Ogni modulo con `module.json` ignora esattamente `tests/coverage-*.*` nel proprio `.gitignore`.
- [x] Ogni modulo e tema ignora `docs/archive/` e `docs/screenshots/` nel proprio `.gitignore`. […]

## [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa

`stories/0189-graphify-out-in-tests-ignored-all-modules.story.md` · done · 2026-11-24

**User Request**

«la cartella tests/graphify-out/ deve essere messa in tutti i .gitignore dei moduli e dei temi e poi cancellata, come sempre prima devi capire il perche' e fare tutto con bmad + ecc + second brain».

**Analysis**

**Cos'e'.** `Modules/Activity/tests/graphify-out/` conteneva sei file (364 KB): `graph.json` (181 nodi, 281 archi), `graph.html`, `manifest.json` (100 file di test), `.graphify_labels.json(.sig)` e `.graphify_root`. E' il grafo di conoscenza che graphify costruisce sulle cartelle di test di Activity: derivato, rigenerabile, senza valore come sorgente. […]

## [STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php

`stories/0191-module-route-files-exist-in-all-modules.story.md` · done · 2026-11-24

Sostituisce la decisione dell'ADR route-entrypoints-canonical-empty (issue #92), ora `superseded`.

**User Request**

«fare require base_path('Modules/Xot/routes/empty.php'); mi sembra brutto e sbagliato e controproducente»

poi, dopo che avevo cancellato i file:

«i files laravel/Modules/*/routes/api.php e laravel/Modules/Lang/routes/web.php sono file che devono esistere in tutti i moduli anche se cn solo <?php»

**Analysis**

`XotBaseRouteServiceProvider::mapWebRoutes()` e `mapApiRoutes()` fanno `->group($module_dir.'/../../routes/web.php')` (e `api.php`) senza controllare che il file esista. Provato con una sonda su un modulo senza file: `ErrorException: require(...routes/api.php): Failed to open stream`, cioe' il boot di tutta l'applicazione. Quindi un file per modulo ci deve essere. […]

## PHPStan su Xot: da 193 a 0, e nessuna delle 193 era un difetto del codice

`stories/0194-phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md` · done · 2026-11-19

**Story**

Come **chi deve modificare il modulo delle classi base senza rompere gli altri diciotto**, voglio
**che l'analizzatore statico dica la verita' su Xot**, cosi' che **le sue segnalazioni servano a
trovare difetti invece che a misurare la propria configurazione**.

**Numeri**

| Momento | Xot | Come misurato |
|---|---|---|
| Prima (riportato nella consegna) | 193 | configurazione con gli `includes` manuali |
| Durante l'indagine | **l'analisi non partiva** | `exit 1`, nessun file analizzato |
| Dopo | **0** | `analyse Modules/Xot Modules/Quaeris`, `exit 0` |

Comando di misura, da `laravel/`:

```bash
COMPOSER_ALLOW_SUPERUSER=1 ./vendor/bin/phpstan analyse Modules/Xot Modules/Quaeris \
    --memory-limit=-1 --no-progress
```

**Che cosa e' successo davvero**

**Primo fatto: l'analizzatore non partiva […]**

## Eloquent Collection sempre importata come EloquentCollection

`stories/0201-eloquent-collection-alias.story.md` · done · 2026-12-14

**Richiesta (Marco, 14/12/2026)**

«Quando facciamo `use Illuminate\Database\Eloquent\Collection;` facciamo sempre
`use Illuminate\Database\Eloquent\Collection as EloquentCollections;` — capisci da solo il perché.»

Assunzione dichiarata: alias **`EloquentCollection`** (singolare), come i 31 file che già lo usavano e come Laravel
stesso nel framework; il plurale nel messaggio è letto come refuso (una classe è una collezione). Se serve il plurale,
il cambio è meccanico (test + stesso script).

**Perché**

Vedi ADR Xot 0056: due classi `Collection` con contratti diversi; il nome nudo nasconde quale, crea conflitti quando
servono entrambe e confonde generics PHPStan e Pint.

**Fatto**

- 119 file convertiti in 17 moduli/temi con uno script basato su `token_get_all` (import, identificatori non preceduti […]

## MergeListTableFilterStateAction — parity export canali

`stories/0202-export-filter-state-merge-parity.story.md` · done · 2026-12-16

Chosen: **`MergeListTableFilterStateAction`** in ExportXlsAction + XotBaseExporter::getColumns.

**Consequences**

- Good, because parity canali
- Neutral, because job async resta su options

**Confirmation**

Pest source + PHPStan

Pest: MergeListTableFilterStateActionTest **2 passed**
PHPStan: Action + ExportXlsAction + XotBaseExporter — **[OK]**
Sprint: `Xot/0176-export-filter-state-merge-parity` → done

## Standing order — design for reuse (owner Actions)

`stories/0204-design-for-reuse-standing-order.story.md` · done · 2026-12-16

Chosen: ADR Xot 0043, rule Cursor, root pointer 0007, memoria; Export canali su
`GetEffectiveTableFiltersAction`; rimozione alias IR `ResolveAnno*`; header
Progressioni/Ptv su `GetAnno*`.

**Consequences**

- Good: un solo posto per anno/filtri/catalogo.
- Bad: ADR 0042 Merge resta utile ma secondario a GetEffective per export.

**Confirmation**

- **Wiring completo (2026-11-25):** `GetEffectiveTableFiltersAction` su
  `ExportXlsAction` + Lazy + `XotBaseExportAction` + `XotBaseExporter`;
  alias IR `ResolveAnno*` eliminato; MakePdf/Ricalcola (Ptv/Progressioni) usano
  `GetAnnoFromAnnoValutatoreFiltersAction`.
- Pest: **15 passed** (32 assertions) — GetEffective, Merge, CompilaParity,
  GetAnno (IR+Ptv).
- PHPStan level max file toccati: **0 errors**.
- Sprint `Xot/design-for-reuse-standing-order` → `done`.

## getXlsFields — contratto misto path/label (SSoT Xot)

`stories/0205-getxlsfields-mixed-contract.story.md` · done · 2026-12-16

Chosen: **ADR Xot 0044** + story; IR già thin con `getXlsFieldsForYear`.

**Consequences**

- Good, because filosofia e tabella entry int/string sono canoniche
- Bad, because Resource con docblock `list<string>` restano da allineare

**Confirmation**

Pest source IR CompilaParity + Xot stub; PHPStan IR Resource

Pest: 8 passed (29 assertions) — GetXlsFieldsContractTest + GetXlsFieldsCompilaParityTest + RatingDataGetXlsFieldsGroupedByTypeTest  
PHPStan: IR Resource + RatingData + CollectionExport OK (0 errors)  
Sprint: `Xot/0178-getxlsfields-mixed-contract` → done

## PHPStan Modules zero — merge-file markers fleet cleanup

`stories/0207-phpstan-modules-zero-mergefile-markers.story.md` · done · 2026-12-16

**Context and Problem Statement**

I commit "." del 2026-12-01 (056e428d14, 5c0858b47e) hanno committato il output di
`git merge-file` eseguito da una sync tra checkout `_bases/` diversi: 864 file in
HEAD con marker `<<<<<<<`/`>>>>>>>` e 231 file con marker `.merge_file_*` solo nel
worktree. PHPStan falliva al bootstrap (`syntax error, unexpected token "<<"`).

Obiettivo: zero marker in `laravel/Modules/**/*.php`, PHPStan Modules senza
errori, senza perdere lavoro WIP non correlato (reorg docs in corso).

**Decision Drivers**

- Il lato "ours" di `git merge-file` = contenuto di questo checkout = autorevole.
- Il lato "theirs" = versione di un altro `_bases/` checkout = da scartare.
- Per i file con marker annidati (doppi passaggi merge-file) l'ultimo blob
  pulito in storia è la risoluzione precedente riuscita.
- PHPStan level max, nessun baseline, nessun `@phpstan-ignore`. […]

## Dipendenze con segnalazioni di sicurezza: aggiornate di patch

`stories/0208-gara-dipendenze-con-segnalazioni-di-sicurezza.story.md` · done · 2026-12-16

Chosen: **aggiornamento mirato e vincolato**, because senza vincoli `symfony/http-foundation`
saliva a 8.2.0 (minor).

**Consequences**

- Good, because `composer audit --locked` non riporta piu' avvisi di sicurezza.
- Good, because cambiano 19 pacchetti, tutti di patch: Filament 5.12.0 -> 5.12.4, Symfony
  8.1.10/11 -> 8.1.12/13. Stessi 381 pacchetti, stesso `content-hash`.
- Bad, because senza Dependabot il prossimo avviso si scopre solo lanciando l'audit a mano.
- Neutral, because resta il pacchetto abbandonato `symplify/rule-doc-generator-contracts`,
  per il quale `composer audit` esce ancora con codice 1.

**Confirmation**

`composer audit --locked`, confronto del lock con `HEAD` pacchetto per pacchetto e
`composer validate`, il 2026-12-02. PHPStan e test: quelli di CI sulla PR; il job Pest di CI
resta verde anche con test falliti, quindi non fa da prova. […]

## MFA dei pannelli Filament configurabile per dominio (xra.php): PTVX la spegne, gli altri progetti restano obbligatori

`stories/0210-mfa-configurabile-per-dominio.story.md` · done · 2026-12-16

Chosen: **opzione 4**.

- `Modules\Xot\Enums\MultiFactorAuthenticationModeEnum` (string-backed): `Disabled`, `Optional`, `Required`.
- `XotData::$multi_factor_authentication` con default `Required` (comportamento upstream invariato per gli altri domini).
- `Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction`: `Disabled` → nessun provider (niente set-up,
  niente challenge); `Optional` → provider senza obbligo; `Required` → provider + `isRequired: true`.
  Stesso schema di `ApplyMetatagToPanelAction`.
- `XotBasePanelProvider::panel()` chiama la Action al posto della riga fissa.
- `laravel/config/local/ptvx/xra.php` (file esistente, config di dominio letta da `XotData`): `'multi_factor_authentication' => 'disabled'`.
- File: `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`, `Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`, […]

## Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x

`stories/0212-sheets-export-maatwebsite-3x.story.md` · done · 2026-12-16

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

**Consequences**

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

**Confirmation**

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`). […]

## Fix maatwebsite/excel ^4.0 in Xot composer.json dopo merge laraxot

`stories/0213-restore-maatwebsite-excel-v4-constraint.story.md` · done · 2026-12-16

`Modules/Xot/composer.json`: `maatwebsite/excel: ^3.1 → ^4.0`.

**Consequences**

- `composer update`/install sui deploy risolve 4.x; niente downgrade.
- Il deploy produzione deve comunque reinstallare le dipendenze: il package era assente nel vendor di `personale2022` (codice deployato, dep no).

**Confirmation**

`git diff c3109b9028 HEAD -- Modules/Xot/composer.json` → solo questa riga divergeva; ora allineato.

**Esito**

Ripristinato `^4.0`. Durante il cleanup il worktree conteneva una risoluzione incompleta di un altro agente
(`SheetsExport.php` con marker `.merge_file_*`, `use Export` rimosso e alias morto): il diff e' stato preservato in
`/tmp/opencode/sheets-export-uncommitted.diff` e il file e' stato riallineato a mano alla versione polyfill di
`5b14dc855`, senza `git checkout/restore`. Il test `builds a loadable multi-sheet export...` e' stato mantenuto.

**Acceptance Criteria […]**

## Comandi console autoregistrati: via gli elenchi a mano dai provider

`stories/0214-console-commands-autoregistration.story.md` · done · 2026-12-16

Via gli elenchi da `TradeServiceProvider`, `NotificationServiceProvider`, `AIServiceProvider` e `XotServiceProvider`;
`$module_dir` dichiarato in AI; cache di Xot (22), AI (7) e Trade (34) rigenerate.

## ADR e story adottano MADR 4.0.0, con template ripristinato e gate Pest

`stories/0215-adopt-madr-4.story.md` · done · 2026-12-16

Chosen option: "ADR 0049 + template MADR 4.0.0 + gate Pest con debito congelato", because fissa lo standard per tutto il nuovo, rende il debito misurabile e rispetta la regola boy-scout.

**Consequences**

* Good, because ogni ADR nuovo è verificato da Pest (sezioni, `Chosen option`, status MADR).
* Good, because il gate ha già trovato uno status non MADR (Xot ADR 0034), corretto in `"superseded by ADR-0007"`.
* Bad, because 89 ADR italiani restano da migrare al tocco.
* Good, because i 6 ADR fuori formato sono stati convertiti in MADR 4.0.0 (secondo passo, stesso giorno) e la lista di debito del gate è stata eliminata.

**Confirmation**

`cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php` → 6/6 verdi insieme a `AdrFilenamesAreNumberedTest` (sezioni, `Chosen option`, status MADR, frontmatter YAML chiuso, basename numerato). […]

## bashscripts: fuori da git runtime agenti e vendored di terze parti (7237 → 3200 file)

`stories/0216-bashscripts-git-objects-diet.story.md` · done · 2026-12-16

Chosen option: "Untrack + `.gitignore` di runtime e vendored, file di `.agents` lasciati sul disco, copie morte in `wiki` cancellate", because è quanto l'utente ha scelto ("Tutto il vendored") e riduce l'albero del 56%; lo shallow da solo non regge, perché il sync fa ricrescere la storia.

Fatto (staged in `bashscripts`, non committato):

| Categoria | Percorsi | File |
|---|---|---|
| Runtime agenti | `ai/wiki/todos`, `ai/wiki/shell-snapshots`, `ai/wiki/context-mode/sessions`, `ai/{.agents,wiki}/tasks/<uuid>/`, `ai/.agents/snapshots/<hash>/` (repo git di checkpoint) | ~460 |
| Vendored in `.agents` (restano sul disco) | `skills/{bmad,bmod,gsd}*` (45), `get-shit-done`, `bmad-skills`, `command/`, `commands/{gsd,BMad,sparc,swarm,hive-mind,flow-nexus,github,…}`, `helpers/` (claude-flow) | ~2.100 | […]

## PHPStan da 21 errori a 0 dopo il pull del 10/12, con correzioni valide su ogni host e ogni versione di Safe

`stories/0219-phpstan-a-zero-dopo-il-pull-del-10-12.story.md` · done · 2026-12-16

Chosen option: "correggere ogni causa nel punto in cui nasce", because ogni errore aveva una causa precisa e una forma
corretta in tutti gli ambienti.

| Errori | Causa | Correzione |
|---|---|---|
| 6 | La rimozione meccanica di `protected string $view` (ADR 0050) ha lasciato `/** @var view-string */` sopra `$columnSpan` in `Job JobStatusWidget` e `UI RowWidget`. | Tolto il docblock orfano. |
| 5 | `typeCoverage.constantTypeCoverage` 398/403: tre `private const` array nuovi in `Geo RecordGeolocationReportAction` (gli altri due punti segnalati, AI e Quaeris, esistevano gia'). | ADR 0053, gradino 2: sono insiemi finiti di stati, quindi tre backed enum `Geolocation{Outcome,Stage,Permission}Enum` con `EnumTrait` ed etichette in sei lingue. Output dell'azione identico. | […]

## PHPStan da 37 errori a 0 dopo il composer update del 10/12, con codice valido su entrambe le versioni di ogni pacchetto

`stories/0220-phpstan-a-zero-dopo-il-composer-update-del-10-12.story.md` · done · 2026-12-16

Chosen option: "correggere ogni punto con forme valide prima e dopo l'aggiornamento", because ogni errore ha una forma
che soddisfa entrambe le versioni, mentre il blocco dei pacchetti terrebbe fuori le correzioni di sicurezza di #287 e le
forme nuove romperebbero gli altri progetti.

| Errori | Pacchetto | Causa | Correzione |
|---|---|---|---|
| 19 | phpstan 2.4 | `HasXotFactory::factory()`: dopo `is_callable($count)` PHPStan tipizza il ramo dell'array callable come `array<0\|1\|string, mixed>`, che `Factory::state()` non accetta (un errore per ogni modello che usa il trait). | Prima `is_array()`, poi `is_callable()`. Un array e' sempre uno stato a chiavi stringa; l'array callable, che nessun chiamante usa (verificato), ora viene rifiutato da `normalizeState()` con `InvalidArgumentException`. | […]

## paperclipai install falliva con umask 002: installazione gestita riuscita con umask 022 solo per il comando

`stories/0225-paperclipai-install-gestito-umask-022.story.md` · done · 2026-12-16

Chosen option: "`umask 022` in una subshell, solo per il comando di installazione", because lascia intatto il
controllo del pacchetto, non cambia la `umask` ne' i file di configurazione della shell, e si ripete identico a
ogni nuova estrazione di un payload.

**Consequences**

- Good, because l'installazione gestita e' presente e verificata (versione `2026.1207.0`), con aggiornamento e
  rollback del suo store; lo shim in `~/.local/bin` precede `/usr/local/bin` nel `PATH`.
- Bad, because ogni installazione o aggiornamento che estrae un nuovo payload ha lo stesso problema e va lanciato
  con la stessa subshell. Per `paperclipai update` e' una previsione, non provata.
- Neutral, because restano due copie della stessa versione (la globale di root e la gestita); la globale non e'
  stata toccata.

**Confirmation**

Eseguito, con esito: […]

## PHPStan analyse Modules — verifica corrente e remediation swarm

`stories/0229-phpstan-analyse-modules-24.story.md` · done · 2026-09-24

In corso: remediation delegata agli agenti che detengono i lock dei tre moduli;
nessun file PHP modificato dal presente swarm.

## Story — guardia AuditCoverage: upstream, harness Xot, canon contraddittorio (2026-09-24)

`stories/0230-auditcoverage-guard-hardening-24.story.md` · done · 2026-09-26

**Perché**

Follow-up di `Rating/auditcoverage-reinjection-2026-09-24`, su richiesta dell'utente di
migliorare quello che si può migliorare. Due guasti in una sessione (scaffold reiniettato
dal merge, harness Xot cancellati) che la guardia esistente non vedeva.

**Fatto**

1. `bashscripts/tools/ensure-audit-coverage-gitignore.sh` (e il wrapper `audit-no-audit-coverage-dir.sh`):
   - `REMOTE:`: cartella vietata tracciata su `@{upstream}` (ref locali, nessun fetch);
   - `HARNESS:`: mancano i 5 `Modules/Xot/tests/*Coverage.php` canonici (story 5.28);
   - `[ -d "$pkg" ] || continue`: il glob senza match dava un falso `GITIGNORE incompleto`.
   Test sandbox (repo bare + upstream con `tests/AuditCoverage`, Xot senza harness): entrambi rilevati, exit 1.
2. **Canon contraddittorio risolto.** `Xot/.../claude-audit-static-all-modules.md`, […]

## Story — marker di conflitto committati nei docs modulo (2026-09-24)

`stories/0231-git-conflicts-docs-markers-24.story.md` · done · 2026-09-26

- 237 file ripuliti (138 strato 1 + 99 strato 2), nessun commit (consegna al flusso composer/daemon).
- Backup originali: tar in scratchpad di sessione (orig.tar, layer2.tar).
- Pest: non applicabile (solo `.md`/docs; nessun file di codice toccato).

## PHPStan merge parse recovery — Xot contract

`stories/0232-phpstan-merge-parse-recovery-25.story.md` · done · 2026-09-25

La scansione PHPStan terminava con un fatal parse error in `HasRecursiveRelationshipsContract`: il file conteneva marker annidati e due dichiarazioni incompatibili di `newEloquentBuilder()`.

Confrontate base e varianti dell’indice. È stata mantenuta la variante integra che conserva il contratto di adjacency list, le proprietà PHPDoc e `getLabel()`, con una sola firma tipizzata `newEloquentBuilder(Builder $query)`.

- [x] Nessun marker di merge nel contratto.
- [x] Una sola dichiarazione di `newEloquentBuilder()`.
- [x] Verifica `php -l` superata.
- [ ] PHPStan globale finale: eseguito dal coordinamento principale.


## Story — phpstan analyse Modules, fix fleet (2026-09-24)

`stories/0233-phpstan-modules-24.story.md` · done · 2026-09-24

**done**. Pest skip: `DB_HOST=10.100.200.53` DOWN. Memoria:
`docs/wiki/memories/phpstan-modules-swarm-session.md`.

## 13 file con marker di conflitto Git irrisolti bloccavano PHPStan/bootstrap per l'intera fleet

`stories/0235-fleet-blocking-merge-conflict-markers.story.md` · done · 2026-09-29

**Contesto**

Richiesta utente: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare le
segnalazioni. Primo tentativo: bootstrap PHPStan fallito con
`Application bootstrap failed / syntax error, unexpected token "<<", expecting end of file`
durante l'autoload di `Modules/Xot/.../XotBasePanelProvider.php` → discovery risorse
Filament. Un `Application bootstrap failed` blocca **l'intera** analisi (0 file
analizzati), non solo il file incriminato — quindi bloccava anche qualunque altro
agente della fleet che lanciasse `phpstan analyse Modules` in questa finestra
temporale.

**Causa**

13 file con marker di conflitto Git (`<<<<<<<`/`=======`/`>>>>>>>`) mai risolti,
prodotti da un merge/pull automatico (probabile il loop `git commit -am "."` già
noto in `docs/sprint-status.yaml` come causa di reversioni distruttive). mtime dei 5 […]

## 13 file con marker di conflitto Git irrisolti bloccavano PHPStan/bootstrap per l'intera fleet

`stories/0236-fleet-blocking-merge-conflict-markers.story.md` · done · 2026-11-23

---
title: "13 file con marker di conflitto Git irrisolti bloccavano PHPStan/bootstrap per l'intera fleet"
type: story
module: Xot
epic: quality
status: done
created: 2026-09-29
updated: 2026-11-23
tags: [quality, git, phpstan, bootstrap, fleet-blocking]
issues: []
discussions: []
related:
  - "./5.254-list-page-table-hooks.story.md"
  - "../../../Progressioni/docs/bmad/stories/ceddiffs-table-class-migration-pending-20260929.story.md"

**Contesto**

Richiesta utente: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare le
segnalazioni. Primo tentativo: bootstrap PHPStan fallito con
`Application bootstrap failed / syntax error, unexpected token "<<", expecting end of file`
durante l'autoload di `Modules/Xot/.../XotBasePanelProvider.php` → discovery risorse
Filament. Un `Application bootstrap failed` blocca **l'intera** analisi (0 file […]

## Verifica indipendente — hook getTable* nelle List page (cross-check di 5.254)

`stories/0237-gettable-methods-cleanup-independent-verification.story.md` · done · 2026-09-29

0 fix applicati da questa sessione (nulla da fare: già fatto e verificato altrove),
1 audit di cross-verifica indipendente completato e documentato, 1 discrepanza
metodologica segnalata (glob strict vs substring nella story User), 0 regole
duplicate.

## Verifica indipendente — hook getTable* nelle List page (cross-check di 5.254)

`stories/0238-gettable-methods-cleanup-independent-verification-29.story.md` · done · 2026-09-29

0 fix applicati da questa sessione (nulla da fare: già fatto e verificato altrove),
1 audit di cross-verifica indipendente completato e documentato, 1 discrepanza
metodologica segnalata (glob strict vs substring nella story User), 0 regole
duplicate.

## Verifica indipendente — hook getTable* nelle List page (cross-check di 5.254)

`stories/0239-gettable-methods-cleanup-independent-verification.story.md` · done · 2026-09-29

0 fix applicati da questa sessione (nulla da fare: già fatto e verificato altrove),
1 audit di cross-verifica indipendente completato e documentato, 1 discrepanza
metodologica segnalata (glob strict vs substring nella story User), 0 regole
duplicate.

## PHPStan Level 10 — correzione fleet moduli

`stories/0246-phpstan-modules-level10.story.md` · done · 2026-12-16

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale**

- PHPStan si arresta in bootstrap con `syntax error, unexpected token "<<"`;
  nessuna lista completa di errori Level 10 è ancora disponibile.
- La verifica `php -l` individua marker in più file di
  `IndennitaCondizioniLavoro`; è presente anche un lock Rating attivo su
  `BaseRatingMorphPolicy.php` e quel file resta escluso finché il lock non è
  rilasciato dal proprietario.
- Worktree contiene modifiche preesistenti: ogni intervento mantiene entrambe
  le intenzioni funzionali, con lock per file e verifica mirata. […]

## Remediation PHPStan globale dei moduli

`stories/0247-phpstan-modules-remediation.story.md` · done · 2026-12-16

- `cd laravel && ./vendor/bin/phpstan analyse Modules --no-progress
  --error-format=raw`: **exit 0**, nessuna segnalazione residua.
- `qmd update`: completato; 5 documenti embedded e 5 hash aggiornati.
- `graphify update .`: avviato in parallelo; il lock di rebuild era presente
  al controllo finale, quindi l'esito del grafo va riverificato.
- Pest mirato su Xot/User: interrotto dopo circa 3 minuti senza output; non
  risultano errori applicativi, ma il bootstrap/DB non ha risposto. Da ripetere
  in ambiente testing raggiungibile.

**Regole operative**

Verificare prima i caller e la responsabilità funzionale; correggere alla fonte,
non sopprimere l'errore. Non usare reset/restore/stash, baseline, ignore o
migrazioni distruttive. La riorganizzazione massiva delle docs è fuori scope:
si fanno solo correzioni documentali direttamente provate dal cluster.

## No shared Xot empty.php route require

`stories/0254-no-shared-empty-route-file.story.md` · done · 2026-11-24

**Why**

`require base_path('Modules/Xot/routes/empty.php')` is cargo-cult: the file does not exist, adds cross-module coupling for zero routes, and arrived via unresolved merge markers.

**Done when**

- [x] Conflict markers gone from UI/Lang/Cms route stubs
- [x] No `Xot/routes/empty` references under `Modules/`
- [x] ADR accepted: `docs/adr/no-shared-empty-route-file.md`
- [x] ADR index updated


## PHPStan residuali FilterBuilder form + CanonicalBladeViewPath

`stories/0255-phpstan-filterbuilder-schema.story.md` · done · 2026-12-16

Chiudere 3 segnalazioni PHPStan residuali su Xot(+User) senza ignore e senza
invertire l'API Filament corretta.

**Acceptance criteria**

- [x] `FilterBuilder::dateRange` resta su `->form([...])` (Filament tables ≥ 5.11.2).
- [x] Nessuna conversione a `->schema()` sui table filter (sarebbe deprecata).
- [x] `CanonicalBladeViewPathTest` senza `assertIsString` tautologico; assertion
      sul path blade canonico/legacy mantenute e rafforzate.
- [x] Docs modulo aggiornati (nota filter + canonical blade path).
- [x] Riga sprint-status `Xot/phpstan-filterbuilder-schema-20261123`.

**Root cause**

1. **Filter form vs schema** — report stale/invertito: su `HasForm` (tables)
   `schema()` è `@deprecated Use form()`. Reflection su vendor v5.12.0 conferma
   `form()` non deprecato. Confusione tipica con Actions (`HasSchema`: lì
   `form()` → `schema()`). […]

## PHPStan Modules zero — swarm Quick Flow

`stories/0259-phpstan-modules-zero-swarm.story.md` · done · 2026-12-16

**Scopo e perché**

Il gate permanente del monorepo è:

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules
```

Deve restare a **zero errori** (level max, senza baseline). Non è cosmetica tipizzante:
ogni segnale PHPStan è un indizio sullo **scopo** del codice di dominio PA
(progressioni, performance, indennità, incentivi, rating, tenant). Si corregge la
causa funzionale, non si sopprime il sintomo.

Standing order utente: eseguire il comando sopra e **fixare tutto** ciò che emerge,
con BMAD + second brain + swarm disciplinato.

**Track**

Quick Flow / standing order (campagna ricorrente). Story SSoT in questo file;
chiave sprint: `Xot/phpstan-modules-zero-swarm`.

**Acceptance criteria**

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` → exit 0, banner `[OK] No errors`, JSON `errors=0` / `file_errors=0` nello stesso run freddo quando possibile […]

## PHPStan Level 10 — correzione fleet moduli

`stories/0261-phpstan-modules-level10.story.md` · done

---
title: "PHPStan Level 10 — correzione fleet moduli"
type: story
module: Xot
epic: quality
story_id: "2026-10-06-phpstan-modules-level10"
status: done
track: quality/phpstan
related:
  - ../../../../Rating/docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap-2026-10-06.story.md
  - ../../../../IndennitaCondizioniLavoro/docs/bmad/2026-10-06-phpstan-l10-fix.story.md
  - ../../../User/docs/stories/0242-phpstan-l10-user-lang-fix.story.md

- ../../../../User/docs/bmad/stories/phpstan-l10-user-lang-fix-20261006.story.md

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale […]**

## Theme Three — indice docs completo e navigazione coerente

`stories/0265-theme-three-docs-index-refresh.story.md` · done · 2026-12-16

**Scopo**

Rendere trovabile la documentazione esistente del tema senza spostare contenuti
né perdere link. L'audit aveva trovato un indice che elencava meno della meta'
dei file e un README che citava una pagina `customization.md` inesistente.

**Intervento**

- Rinominato `INDEX.md` in `index.md`, coerente con la convenzione minuscola e
  con il target definito nel piano Themes.
- Aggiunte all'indice le pagine di prodotto, architettura, governance, Filament,
  qualita', BMAD, prompt e wiki.
- Riscritto il README con le directory reali e un link all'indice.
- Aggiornato l'inventario: 43 documenti Markdown top-level + 10 annidati = 53.

**Verifiche**

- Verifica link Markdown: 52 link locali presenti; 0 destinazioni mancanti.
- Inventario verificato: 53 file Markdown totali, 43 al primo livello.
- Nessuno spostamento delle altre cartelle: resta il piano Themes distinto.


## Dipendenze con segnalazioni di sicurezza: aggiornate di patch

`stories/0267-gara-dipendenze-con-segnalazioni-di-sicurezza.story.md` · done · 2026-12-16

Chosen: **aggiornamento mirato e vincolato**, because senza vincoli `symfony/http-foundation`
saliva a 8.2.0 (minor).

**Consequences**

- Good, because `composer audit --locked` non riporta piu' avvisi di sicurezza.
- Good, because cambiano 19 pacchetti, tutti di patch: Filament 5.12.0 -> 5.12.4, Symfony
  8.1.10/11 -> 8.1.12/13. Stessi 381 pacchetti, stesso `content-hash`.
- Bad, because senza Dependabot il prossimo avviso si scopre solo lanciando l'audit a mano.
- Neutral, because resta il pacchetto abbandonato `symplify/rule-doc-generator-contracts`,
  per il quale `composer audit` esce ancora con codice 1.

**Confirmation**

`composer audit --locked`, confronto del lock con `HEAD` pacchetto per pacchetto e
`composer validate`, il 2026-12-02. PHPStan e test: quelli di CI sulla PR; il job Pest di CI
resta verde anche con test falliti, quindi non fa da prova. […]

## Merge aperti e marker PHP nei moduli dopo il sync del 2026-12-16

`stories/0274-modules-sync-open-merges-php-markers.story.md` · superseded · 2026-12-16

Chosen option: "risolvere a mano per repo", because i merge portano lavoro remoto voluto
dall'utente e l'abort non sana i marker già committati in Xot/User.

**Consequences**

- Good, because si integra il lavoro remoto e si chiude la causa di bootstrap.
- Bad, because lavoro lungo; Xot/User per primi.

**Confirmation**

- `grep -rlE '^(<{7,}|>{7,})( |$)' --include='*.php' laravel/Modules laravel/Themes` → vuoto.
- PHPStan per modulo senza errori di bootstrap; Pest per modulo verde.

Superata da 0373: un altro agente
(`claude-main`) ha aperto la stessa story pochi minuti dopo e la sta eseguendo (swarm per modulo,
revisione manuale). Non duplico il lavoro. Dopo la sua chiusura va rilanciata la migrazione delle story
sui 7 moduli rimandati (story 0381).

## PHPStan Level 10 — correzione fleet moduli

`stories/0362-06-phpstan-modules-level10.story.md` · done

---
title: "PHPStan Level 10 — correzione fleet moduli"
type: story
module: Xot
epic: quality
story_id: "2026-10-06-phpstan-modules-level10"
status: done
track: quality/phpstan
related:
  - ../../../../Rating/docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap-2026-10-06.story.md
  - ../../../../IndennitaCondizioniLavoro/docs/bmad/2026-10-06-phpstan-l10-fix.story.md
  - ../../../User/docs/stories/0255-phpstan-l10-user-lang-fix.story.md

- ../../../../User/docs/bmad/stories/phpstan-l10-user-lang-fix-20261006.story.md

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale […]**

## PHPStan residuali FilterBuilder form + CanonicalBladeViewPath

`stories/0367-phpstan-filterbuilder-schema.story.md` · done · 2026-12-16

Chiudere 3 segnalazioni PHPStan residuali su Xot(+User) senza ignore e senza
invertire l'API Filament corretta.

**Acceptance criteria**

- [x] `FilterBuilder::dateRange` resta su `->form([...])` (Filament tables ≥ 5.11.2).
- [x] Nessuna conversione a `->schema()` sui table filter (sarebbe deprecata).
- [x] `CanonicalBladeViewPathTest` senza `assertIsString` tautologico; assertion
      sul path blade canonico/legacy mantenute e rafforzate.
- [x] Docs modulo aggiornati (nota filter + canonical blade path).
- [x] Riga sprint-status `Xot/phpstan-filterbuilder-schema-20261123`.

**Root cause**

1. **Filter form vs schema** — report stale/invertito: su `HasForm` (tables)
   `schema()` è `@deprecated Use form()`. Reflection su vendor v5.12.0 conferma
   `form()` non deprecato. Confusione tipica con Actions (`HasSchema`: lì
   `form()` → `schema()`). […]

## PHPStan Level 10 — correzione fleet moduli

`stories/0370-phpstan-modules-level10.story.md` · done · 2026-12-16

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale**

- PHPStan si arresta in bootstrap con `syntax error, unexpected token "<<"`;
  nessuna lista completa di errori Level 10 è ancora disponibile.
- La verifica `php -l` individua marker in più file di
  `IndennitaCondizioniLavoro`; è presente anche un lock Rating attivo su
  `BaseRatingMorphPolicy.php` e quel file resta escluso finché il lock non è
  rilasciato dal proprietario.
- Worktree contiene modifiche preesistenti: ogni intervento mantiene entrambe
  le intenzioni funzionali, con lock per file e verifica mirata. […]

## PHPStan Modules zero — swarm Quick Flow

`stories/0371-phpstan-modules-zero-swarm.story.md` · done · 2026-12-16

**Scopo e perché**

Il gate permanente del monorepo è:

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules
```

Deve restare a **zero errori** (level max, senza baseline). Non è cosmetica tipizzante:
ogni segnale PHPStan è un indizio sullo **scopo** del codice di dominio PA
(progressioni, performance, indennità, incentivi, rating, tenant). Si corregge la
causa funzionale, non si sopprime il sintomo.

Standing order utente: eseguire il comando sopra e **fixare tutto** ciò che emerge,
con BMAD + second brain + swarm disciplinato.

**Track**

Quick Flow / standing order (campagna ricorrente). Story SSoT in questo file;
chiave sprint: `Xot/phpstan-modules-zero-swarm`.

**Acceptance criteria**

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` → exit 0, banner `[OK] No errors`, JSON `errors=0` / `file_errors=0` nello stesso run freddo quando possibile […]

## [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa

`stories/0377-graphify-out-in-tests-ignored-all-modules.story.md` · done · 2026-11-24

**User Request**

«la cartella tests/graphify-out/ deve essere messa in tutti i .gitignore dei moduli e dei temi e poi cancellata, come sempre prima devi capire il perche' e fare tutto con bmad + ecc + second brain».

**Analysis**

**Cos'e'.** `Modules/Activity/tests/graphify-out/` conteneva sei file (364 KB): `graph.json` (181 nodi, 281 archi), `graph.html`, `manifest.json` (100 file di test), `.graphify_labels.json(.sig)` e `.graphify_root`. E' il grafo di conoscenza che graphify costruisce sulle cartelle di test di Activity: derivato, rigenerabile, senza valore come sorgente. […]

## PHPStan Modules a zero: verifica indipendente e audit delle 22 soppressioni trait.unused

`stories/0383-phpstan-modules-zero-verifica-trait-unused.story.md` · done · 2026-12-16

Chosen option: "verificare e misurare", because uno zero ottenuto con `@phpstan-ignore` non dimostra nulla.

**Consequences**

- Good, because lo zero è confermato e le uniche soppressioni sono censite con evidenza.
- Bad, because la rimozione dei trait morti resta in attesa di decisione (contratto pubblico condiviso).

**Confirmation**

- `phpstan analyse Modules -c <neon con tmpDir isolato> --error-format=json` → `{"errors":0,"file_errors":0}`
  (2026-12-16, PHPStan 2.3.7, level max, 18 moduli, `ignoreErrors` vuoto, nessuna baseline).

- PHPStan Modules: **0 errori**, level max, nessuna baseline, `ignoreErrors:` vuoto in `phpstan.neon`.
- Soppressioni nel codice: 22 `@phpstan-ignore`, **tutte** `trait.unused`, su 16 trait. Uso misurato in
  fixcity, ptvx, quaeris (Modules, Themes, app; esclusi vendor/docs):

| Trait | Uso reale | Proposta |
|---|---|---| […]

## Slim .git moduli/temi ≤10 MiB + remote snelle (no submodule)

`stories/0384-slim-module-theme-git-max-10mb.story.md` · done · 2026-12-16

Chosen option: "livello 1 + shallow dove possibile, altrimenti orphan + force-with-lease
sul remoto", because preserva nested-git e attacca storia/asset che tengono il pack sopra soglia.

**Consequences**

- Good, because 21/21 locali ≤10 MiB (~571→~48 MiB)
- Good, because i clone da laraxot/provtv ripartono da tip snello
- Bad, because la storia remota pre-slim non e' piu' sul branch `dev` (recuperabile da bundle `/tmp`)
- Neutral, because agent concorrenti possono ri-gonfiare con commit `.` — tenere lock

**Confirmation**

- `du -sb` post su tutti i `Modules/*/.git` e `Themes/*/.git` ≤ 10 MiB
- `git submodule status` vuoto
- Sprint key aggiornata

Locale **21/21 OK**, totale ~48 MiB (prima ~571). Metodo: `slim-git-repos.sh --apply`
(+ `--shallow` Notify/User/Activity); orphan+gc dove serviva; UI senza screenshot
`public/` + `graphify-out`; Notify senza `front-office-home.png` in git. […]

## Collisioni git / conflict marker: swarm random a zero

`stories/0386-git-collision-markers-swarm-random.story.md` · done · 2026-12-16

Chosen option: "swarm random su path disgiunti + riscrittura manuale", perché
i residui sono 4 e la correzione a valle deve capire il senso di entrambi i
lati. `.github/workflows/no-git-lfs.yml` e `Tenant/.gitignore` sono liberi;
`Activity/.gitignore` e `User/.gitignore` hanno lock altrui e vanno solo
segnalati/riverificati. Lang resta fuori scope finché il merge è appeso.

**Consequences**

- Good, because zero marker osservabile con `rg '^<<<<<<<'`
- Bad, because parallelo richiede lock rigorosi
- Neutral, because Pest mirato solo dove PHP comportamentale cambia

**Confirmation**

- `rg -l '^<<<<<<<' --glob '!**/.git/**'` → 0
- PHPStan mirato sui moduli PHP toccati se tempo
- Sprint key aggiornata

2026-12-16d: **340→0** `<<<<<<<`/`>>>>>>>` (escl. `.git`/vendor). Pest
`NoConflictMarkersTest` + `NoConflictMarkersInCodeTest` → **2 passed** (scratch DB). […]

## Collisioni git, seconda ondata: marker dopo la riscrittura di laraxot/dev (sync 10:07)

`stories/0387-git-collisions-second-wave-after-remote-rewrite.story.md` · superseded · 2026-12-16

Chosen option: "a ondate", because è l'unico modo per non rifare il lavoro. Script corretto: `git merge --no-edit`
(bashscripts `c3ef3e2`), il sync non si ferma più sull'editor.

**Consequences**

- Good, because nessun lavoro perso a metà.
- Bad, because finché il sync aspetta l'editor i moduli da Lang in poi restano bloccati.

**Confirmation**

- Marker 0 in tutti i repo (`git grep` su HEAD e working tree), nessun `MERGE_HEAD`.
- `php -l` sui PHP, `phpstan analyse Modules` 0 errori, Pest dei test senza DB.

Superseded dalla story 0386 (stessa richiesta, swarm già attivo con lock su User/SsoProvider e Xot/DatabaseRestore).
Contributi unici portati qui e segnalati alla 0386:

- `merge_remote_repo_2.sh` faceva `git merge` senza `--no-edit`: il sync delle 10:20 è rimasto fermo sull'editor di […]

## PHPStan Modules a zero: swarm root-cause (post-marker)

`stories/0388-phpstan-modules-zero-swarm-root-cause.story.md` · done · 2026-12-16

Chosen option: "tmpDir isolato + heavy-slot + swarm root-cause per owner", because
produce un JSON completo e fix scalabili senza nascondere errori.

**Consequences**

- Good, because gate Modules verificabile e riproducibile
- Bad, because heavy-slot serializza le analisi complete
- Neutral, because Pest resta mirato ai moduli toccati

**Confirmation**

- `phpstan analyse Modules` (tmpDir isolato) → totals errors=0 file_errors=0 + banner OK
- Pest mirato verde (o skip documentato host `.15`)
- Sprint `Xot/phpstan-modules-zero-swarm-0387` aggiornato

2026-12-16e:

- Misura completa (tmpDir isolato + `heavy-slot`): prima **18** file_errors User
  (`roleNamesForEmail`), poi **1–2** su migration `team_user` / config SSO.
- Root cause cluster:
  1. `SsoProvider::roleNamesForEmail(): list<string>` SSoT (#121) + trait in testa.
  2. `socialite.default_role` assente e namespace vuoto: merge in […]

## TestCase: fileDeclaresGroup SSoT su XotBaseTestCase

`stories/0390-testcase-file-declares-group-ssot.story.md` · done · 2026-12-16

Chosen option: "SSoT `XotBaseTestCase::fileDeclaresGroup` + `resolvePestTestFile`",
because i moduli condividono lo stesso problema Pest/`groups()` e la deriva
camel/snake ripete method.notFound.

**Consequences**

- Good, because un solo contratto di naming
- Bad, because altri TestCase (Sigma, UI, …) hanno ancora copie inline di
  `resolvePestTestFile` — follow-up boy-scout
- Neutral, because comportamento skip DB invariato

**Confirmation**

- `phpstan analyse Modules` → `[OK] No errors`
- ICL/Ptv TestCase senza metodi duplicati

2026-12-16g: SSoT in `XotBaseTestCase` (`fileDeclaresGroup` + `resolvePestTestFile`);
ICL/Ptv thin; rimossi override `private resolvePestTestFile` da 7 moduli (visibility).
`phpstan analyse Modules` → `[OK] No errors`. Pest Ptv CompilaShowsWorkerHeader **5 passed**.
Causa errori utente = mismatch `testFileDeclaresGroup` / `test_file_declares_group`.

## PHPStan Modules 2 errori: Safe\\glob mixed su DashboardViewsRenderWidgetsTest

`stories/0408-phpstan-modules-safe-glob-dashboard-widgets.story.md` · done · 2026-12-16

Chosen option: "`array_filter(..., 'is_string')` prima del foreach", because riusa il
pattern già documentato nel modulo, restringe davvero il tipo e evita annotazioni
ingannevoli.

**Consequences**

- Good, because PHPStan vede `string` su path senza suppress
- Good, because allineato a `MigrationsDeclareTheirModelTest`
- Bad, because due agenti sullo stesso file senza lock potevano togliere il guard
- Neutral, because il comportamento del test non cambia

**Confirmation**

- `phpstan analyse Modules` → `[OK] No errors` (json file_errors=0)
- `./vendor/bin/pest Modules/Xot/tests/Unit/DashboardViewsRenderWidgetsTest.php`
- Pint sul file toccato

PHPStan Modules: errors=0 file_errors=0 EXIT 0 (flock `storage/phpstan-runs/gate.lock`).
Pest: 1 passed (1 assertions) via `bashscripts/tools/pest-scratch-db.sh` + `TEST_DB_ALLOWED_HOSTS` sullo host scratch. […]

## Story senza numero resuscitate dal sync orphan: migrate e numerate, duplicati identici rimossi

`stories/0409-story-senza-numero-dopo-sync-orphan.story.md` · done · 2026-12-16

Scelta l'opzione 3 (wrapper effimero in scratchpad, logica da portare nel tool: vedi Consequences).
Repo Lang **saltato**: `merge_remote_repo_2.sh` in esecuzione con cwd `laravel/Modules/Lang` per tutta la
sessione. Le cartelle `docs/bmad/stories/` restano solo dove c'e' un `0000-template.story.md` diverso da
quello di `docs/stories/` (fusione a mano, 13 owner) e in Xot la sottocartella `5.258-reports`.

Esito per repo (rinominati / duplicati identici rimossi / file con riferimenti riscritti) e commit:

| Repo | Rinominati | Rimossi | Riscritti | Commit |
|---|---|---|---|---|
| root | 4 | 69 | 7 | c2d7681 |
| bashscripts | 0 | 0 | 3 | 307ca73 |
| Activity | 37 | 10 | 30 | b29b84a |
| Incentivi | 1 | 17 | 4 | 07545d8 |
| IndennitaCondizioniLavoro | 2 | 31 | 4 | 54ceebf |
| IndennitaResponsabilita | 0 | 11 | 0 | 38c9d81 |
| Job | 3 | 2 | 4 | d265955 |
| Media | 30 | 37 | 28 | f69691b | […]

## Classi stub vuote: sempre `// ...`, mai `{}` né commenti morti

`stories/0412-empty-body-placeholder-ux.story.md` · done · 2026-12-16

Chosen option: "2", because è KISS, già usato in 0411, e rende l'intento leggibile senza API nuova.

**Consequences**

- Good, because UX di lettura uniforme su Dashboard e stub simili.
- Good, because ADR 0074 spiega il *perché* (contratto di ereditarietà), non solo il *come*.
- Bad, because chi scrive un commento diverso nel corpo vuoto fallisce il gate (voluto).

**Confirmation**

- Scanner produzione Modules/Themes/app: 0 stub senza `// ...`.
- Fix espliciti: Media/ICL/Performance `Dashboard`, User `Register`, `app/Http/Controllers/Controller`.
- Pest `EmptyBodyMultilineTest` (3 test) verde.
- ADR 0074 aggiornato (perché del placeholder) + riga in `adr/index.md`.

## PHPStan Modules a zero: Safe in test gate + rimozione trait Resolve* orfani

`stories/0414-phpstan-modules-zero-safe-traits.md` · done · 2026-12-16

Chosen option: "Safe + tipi + delete Resolve* orfani", because i consumer usano già `GetLoginLogQuery` e `GetPassportTokenUserRelation`; i Resolve* sono copia morta post-rename; i test devono usare Safe e array shape come gli altri gate.

**Consequences**

- Good, because PHPStan Modules torna a 0 e i duplicati spariscono
- Good, because i test naming/migrazioni restano assertabili
- Bad, because chi cercava ancora `Resolves*` deve usare `Get*`

**Confirmation**

- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → 0 file_errors
- Pest sui test toccati verde
- Pint sullo scope

Pest: 11 passed (43 assertions) su Ptv Naming + Progressioni Term + User QueryIndexes + Xot MigrationsOnlyCreateOwner
PHPStan: `analyse Modules` → 0 file_errors (dopo clear-result-cache)
Pint: scope test toccati OK
Fix radice:
- Safe `preg_match`/`glob` + liste stringhe nei test architetturali […]

## Docs moduli/temi ≤100 .md (ceiling)

`stories/0415-docs-ceiling-100-md.story.md` · done · 2026-12-16

Chosen: **tool `bashscripts/tools/docs/docs-ceiling-100.py` + esecuzione fleet**,
perché scala e rispetta il canone di sintesi (memoria `docs-consolidation-swarm`).

Fasi tool: (1) archive/raw digests + rm, (2) alias/superseded rm + indice,
(3) exact body dedupe, (4) cluster topic → wiki/topics, (5) overflow force-cap
con digest HISTORY.

**Consequences**

- Good, because limite misurabile e ripetibile.
- Bad, because sintesi aggressiva può perdere nuance (mitigato: git history + skip active stories).

**Confirmation**

- Conteggio per owner ≤100
- PHPStan N/A (solo md); Pest docs gate se tocca test
- Sprint `Xot/docs-ceiling-100` → done

Fleet apply `docs-ceiling-100.py --all --apply` + Xot surgical cap.
Tutti i 21 owner `docs/` ≤100 `.md` (Xot 99; Pdnd 70; Three 15; resto 100).
Tool: `bashscripts/tools/docs/docs-ceiling-100.py`.
Sprint: `Xot/docs-ceiling-100` → done.

## PHPStan Modules a zero, trait doppioni e migrazione story in docs/stories

`stories/0415-phpstan-zero-dopo-sync-duplicati-e-test-safe.story.md` · done · 2026-12-16

Chosen option: "rimuovere i doppioni e completare la migrazione", because i consumatori usano gia' i `Get*` e lo
script `migrate-bmad-stories-to-docs-stories.py` esiste gia'.

- Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi (commit `9cb4dc98b9`).
- Script: bug di destinazioni doppie. `slug_name` toglie il trattino finale, quindi l'alias `x-.story.md` e la
  story `x.story.md` ricevevano lo stesso `NNNN`, e `git mv` falliva a meta' apply ("destination exists").
  Ora il piano tiene un insieme dei nomi assegnati, in `plan_owner` e in `plan_numbering` (bashscripts `8ecec23`).
- Migrazione: 231 spostate, 184 numerate, 270 doppioni identici rimossi, 13 template superati rimossi;
  `check-bmad-story-location.sh` OK (1541 file).
- 5 collisioni `NNNN` da agenti paralleli rinumerate, la piu' recente di ogni coppia (commit `cb6dac4d2d`).

**Consequences […]**

## No docs archive folders — Git-only restore

`stories/0416-no-docs-archive-folders.story.md` · done · 2026-12-16

Chosen: ban di `archivio|archive|_archive|archived|historical|backup|backups`
sotto ogni `docs/` (moduli, temi, root). ADR Xot 0041, pointer root 0006,
rule Cursor, memoria second brain, blocco `.gitignore` su 21 root, Pest
`NoDocsArchiveFoldersTest`.

**Consequences**

- Good: canone unico; restore via `git show` / `git checkout <rev> -- path`.
- Bad: gli agenti non possono più “parcheggiare” md (mitigato da ignore + test).

**Confirmation**

- `find` su Modules/Themes/docs → 0 cartelle vietate
- Marker `Xot ADR 0041` in 21 `.gitignore`
- Pest `Modules/Xot/tests/Unit/Docs/NoDocsArchiveFoldersTest.php`: **2 passed** (8 assertions), exit 0
- Sprint `Xot/no-docs-archive-folders` → done

## MergeListTableFilterStateAction — parity export canali

`stories/0417-export-filter-state-merge-parity.story.md` · done · 2026-12-16

Chosen: **`MergeListTableFilterStateAction`** in ExportXlsAction + XotBaseExporter::getColumns.

**Consequences**

- Good, because parity canali
- Neutral, because job async resta su options

**Confirmation**

Pest source + PHPStan

Pest: MergeListTableFilterStateActionTest **2 passed**
PHPStan: Action + ExportXlsAction + XotBaseExporter — **[OK]**
Sprint: `Xot/0176-export-filter-state-merge-parity` → done

## Standing order — design for reuse (owner Actions)

`stories/0419-design-for-reuse-standing-order.story.md` · done · 2026-12-16

Chosen: ADR Xot 0043, rule Cursor, root pointer 0007, memoria; Export canali su
`GetEffectiveTableFiltersAction`; rimozione alias IR `ResolveAnno*`; header
Progressioni/Ptv su `GetAnno*`.

**Consequences**

- Good: un solo posto per anno/filtri/catalogo.
- Bad: ADR 0042 Merge resta utile ma secondario a GetEffective per export.

**Confirmation**

- **Wiring completo (2026-11-25):** `GetEffectiveTableFiltersAction` su
  `ExportXlsAction` + Lazy + `XotBaseExportAction` + `XotBaseExporter`;
  alias IR `ResolveAnno*` eliminato; MakePdf/Ricalcola (Ptv/Progressioni) usano
  `GetAnnoFromAnnoValutatoreFiltersAction`.
- Pest: **15 passed** (32 assertions) — GetEffective, Merge, CompilaParity,
  GetAnno (IR+Ptv).
- PHPStan level max file toccati: **0 errors**.
- Sprint `Xot/design-for-reuse-standing-order` → `done`.

## getXlsFields — contratto misto path/label (SSoT Xot)

`stories/0420-getxlsfields-mixed-contract.story.md` · done · 2026-12-16

Chosen: **ADR Xot 0044** + story; IR già thin con `getXlsFieldsForYear`.

**Consequences**

- Good, because filosofia e tabella entry int/string sono canoniche
- Bad, because Resource con docblock `list<string>` restano da allineare

**Confirmation**

Pest source IR CompilaParity + Xot stub; PHPStan IR Resource

Pest: 8 passed (29 assertions) — GetXlsFieldsContractTest + GetXlsFieldsCompilaParityTest + RatingDataGetXlsFieldsGroupedByTypeTest  
PHPStan: IR Resource + RatingData + CollectionExport OK (0 errors)  
Sprint: `Xot/0178-getxlsfields-mixed-contract` → done

## PHPStan Modules zero — merge-file markers fleet cleanup

`stories/0422-phpstan-modules-zero-mergefile-markers.story.md` · done · 2026-12-16

**Context and Problem Statement**

I commit "." del 2026-12-01 (056e428d14, 5c0858b47e) hanno committato il output di
`git merge-file` eseguito da una sync tra checkout `_bases/` diversi: 864 file in
HEAD con marker `<<<<<<<`/`>>>>>>>` e 231 file con marker `.merge_file_*` solo nel
worktree. PHPStan falliva al bootstrap (`syntax error, unexpected token "<<"`).

Obiettivo: zero marker in `laravel/Modules/**/*.php`, PHPStan Modules senza
errori, senza perdere lavoro WIP non correlato (reorg docs in corso).

**Decision Drivers**

- Il lato "ours" di `git merge-file` = contenuto di questo checkout = autorevole.
- Il lato "theirs" = versione di un altro `_bases/` checkout = da scartare.
- Per i file con marker annidati (doppi passaggi merge-file) l'ultimo blob
  pulito in storia è la risoluzione precedente riuscita.
- PHPStan level max, nessun baseline, nessun `@phpstan-ignore`. […]

## MFA dei pannelli Filament configurabile per dominio (xra.php): PTVX la spegne, gli altri progetti restano obbligatori

`stories/0424-mfa-configurabile-per-dominio.story.md` · done · 2026-12-16

Chosen: **opzione 4**.

- `Modules\Xot\Enums\MultiFactorAuthenticationModeEnum` (string-backed): `Disabled`, `Optional`, `Required`.
- `XotData::$multi_factor_authentication` con default `Required` (comportamento upstream invariato per gli altri domini).
- `Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction`: `Disabled` → nessun provider (niente set-up,
  niente challenge); `Optional` → provider senza obbligo; `Required` → provider + `isRequired: true`.
  Stesso schema di `ApplyMetatagToPanelAction`.
- `XotBasePanelProvider::panel()` chiama la Action al posto della riga fissa.
- `laravel/config/local/ptvx/xra.php` (file esistente, config di dominio letta da `XotData`): `'multi_factor_authentication' => 'disabled'`.
- File: `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`, `Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`, […]

## MFA facoltativa sul dominio personale2022 e attivabile dal profilo del pannello principale

`stories/0425-mfa-facoltativa-personale2022.story.md` · done · 2026-12-16

Chosen: **opzione 2**.

**Consequences**

- Good, because su personale2022 nessun redirect forzato; chi vuole attiva l'MFA da `/admin/profile` e i pannelli
  modulo la chiedono al login solo a chi l'ha attivata.
- Bad, because sui domini `required` anche `/admin` ora impone il set-up (prima era aggirabile da li'): e' un
  cambio di comportamento, voluto.

**Confirmation**

- `SERVER_NAME=personale2022.prov.tv.local php artisan route:list --path=multi-factor`: nessuna route `set-up` obbligata.
- Pest `Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php` + PHPStan Xot.

- `config/local/tv/prov/personale2022/xra.php`: `multi_factor_authentication => optional`.
- `XotBaseMainPanelProvider`: applica `ApplyMultiFactorAuthenticationToPanelAction` (modalita' del dominio). […]

## Fix maatwebsite/excel ^4.0 in Xot composer.json dopo merge laraxot

`stories/0426-restore-maatwebsite-excel-v4-constraint.story.md` · done · 2026-12-16

`Modules/Xot/composer.json`: `maatwebsite/excel: ^3.1 → ^4.0`.

**Consequences**

- `composer update`/install sui deploy risolve 4.x; niente downgrade.
- Il deploy produzione deve comunque reinstallare le dipendenze: il package era assente nel vendor di `personale2022` (codice deployato, dep no).

**Confirmation**

`git diff c3109b9028 HEAD -- Modules/Xot/composer.json` → solo questa riga divergeva; ora allineato.

**Acceptance Criteria**

- [x] Constraint `^4.0` ripristinato
- [ ] `composer install` eseguito sul deploy (operazione server, fuori repo)

## PHPStan Level 10 — correzione fleet moduli

`stories/0428-phpstan-modules-level10.story.md` · done

---
title: "PHPStan Level 10 — correzione fleet moduli"
type: story
module: Xot
epic: quality
story_id: "2026-10-06-phpstan-modules-level10"
status: done
track: quality/phpstan
related:
  - ../../../../Rating/docs/bmad/stories/conflict-marker-resolution-phpstan-bootstrap-2026-10-06.story.md
  - ../../../../IndennitaCondizioniLavoro/docs/bmad/2026-10-06-phpstan-l10-fix.story.md
  - ../../../User/docs/stories/0320-phpstan-l10-user-lang-fix.story.md

- ../../../../User/docs/bmad/stories/phpstan-l10-user-lang-fix-20261006.story.md

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale […]**

## PHPStan residuali FilterBuilder form + CanonicalBladeViewPath

`stories/0434-phpstan-filterbuilder-schema.story.md` · done · 2026-12-16

Chiudere 3 segnalazioni PHPStan residuali su Xot(+User) senza ignore e senza
invertire l'API Filament corretta.

**Acceptance criteria**

- [x] `FilterBuilder::dateRange` resta su `->form([...])` (Filament tables ≥ 5.11.2).
- [x] Nessuna conversione a `->schema()` sui table filter (sarebbe deprecata).
- [x] `CanonicalBladeViewPathTest` senza `assertIsString` tautologico; assertion
      sul path blade canonico/legacy mantenute e rafforzate.
- [x] Docs modulo aggiornati (nota filter + canonical blade path).
- [x] Riga sprint-status `Xot/phpstan-filterbuilder-schema-20261123`.

**Root cause**

1. **Filter form vs schema** — report stale/invertito: su `HasForm` (tables)
   `schema()` è `@deprecated Use form()`. Reflection su vendor v5.12.0 conferma
   `form()` non deprecato. Confusione tipica con Actions (`HasSchema`: lì
   `form()` → `schema()`). […]

## PHPStan Level 10 — correzione fleet moduli

`stories/0437-phpstan-modules-level10.story.md` · done · 2026-12-16

**Obiettivo funzionale**

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

**Stato iniziale**

- PHPStan si arresta in bootstrap con `syntax error, unexpected token "<<"`;
  nessuna lista completa di errori Level 10 è ancora disponibile.
- La verifica `php -l` individua marker in più file di
  `IndennitaCondizioniLavoro`; è presente anche un lock Rating attivo su
  `BaseRatingMorphPolicy.php` e quel file resta escluso finché il lock non è
  rilasciato dal proprietario.
- Worktree contiene modifiche preesistenti: ogni intervento mantiene entrambe
  le intenzioni funzionali, con lock per file e verifica mirata. […]

## PHPStan Modules zero — swarm Quick Flow

`stories/0438-phpstan-modules-zero-swarm.story.md` · done · 2026-12-16

**Scopo e perché**

Il gate permanente del monorepo è:

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules
```

Deve restare a **zero errori** (level max, senza baseline). Non è cosmetica tipizzante:
ogni segnale PHPStan è un indizio sullo **scopo** del codice di dominio PA
(progressioni, performance, indennità, incentivi, rating, tenant). Si corregge la
causa funzionale, non si sopprime il sintomo.

Standing order utente: eseguire il comando sopra e **fixare tutto** ciò che emerge,
con BMAD + second brain + swarm disciplinato.

**Track**

Quick Flow / standing order (campagna ricorrente). Story SSoT in questo file;
chiave sprint: `Xot/phpstan-modules-zero-swarm`.

**Acceptance criteria**

- [x] `cd laravel && ./vendor/bin/phpstan analyse Modules` → exit 0, banner `[OK] No errors`, JSON `errors=0` / `file_errors=0` nello stesso run freddo quando possibile […]

## Theme Three — indice docs completo e navigazione coerente

`stories/0440-theme-three-docs-index-refresh.story.md` · done · 2026-12-16

**Scopo**

Rendere trovabile la documentazione esistente del tema senza spostare contenuti
né perdere link. L'audit aveva trovato un indice che elencava meno della meta'
dei file e un README che citava una pagina `customization.md` inesistente.

**Intervento**

- Rinominato `INDEX.md` in `index.md`, coerente con la convenzione minuscola e
  con il target definito nel piano Themes.
- Aggiunte all'indice le pagine di prodotto, architettura, governance, Filament,
  qualita', BMAD, prompt e wiki.
- Riscritto il README con le directory reali e un link all'indice.
- Aggiornato l'inventario: 43 documenti Markdown top-level + 10 annidati = 53.

**Verifiche**

- Verifica link Markdown: 52 link locali presenti; 0 destinazioni mancanti.
- Inventario verificato: 53 file Markdown totali, 43 al primo livello.
- Nessuno spostamento delle altre cartelle: resta il piano Themes distinto.


## Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x

`stories/0443-sheets-export-maatwebsite-3x.story.md` · done · 2026-12-16

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

**Consequences**

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

**Confirmation**

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`). […]

## PHPStan Modules: bootstrap marker + Safe\\glob EmptyBody

`stories/0444-phpstan-bootstrap-marker-and-safe-glob.story.md` · done · 2026-12-16

Chosen option: "fix marker + Safe\\glob", because sblocca il bootstrap e
allinea il test EmptyBody al pattern già usato nel modulo.

**Consequences**

- Good, because gate Modules riparte
- Neutral, because citazioni `<<<<<<<` nei test NoConflictMarkers restano in stringa

**Confirmation**

- `phpstan analyse Modules` → `[OK] No errors`
- Pest sui due file toccati

2026-12-16: Activity `ActivityServiceProviderNoFolioMountTest` — merge use
Assert + Safe\\file_get_contents. Xot EmptyBody — `use function Safe\\glob` +
`array_filter` is_string. Gate `[OK] No errors`.

## PHPStan Modules: bootstrap << transient + saturazione host /tmp/phpstan

`stories/0446-phpstan-modules-bootstrap-saturation.md` · done · 2026-12-16

Chosen option: "attendi host idle, poi analyse Modules ufficiale", because il bootstrap
era gia' verde e i marker assenti; il falso rosso nasce dalla corsa sulla `tmpDir`.

**Consequences**

- Good, because non si inventano fix su codice sano
- Bad, because il gate aspetta la coda host

**Confirmation**

- `pgrep -c -f 'phpstan analys[e]'` = 0 (o ≤2) prima del clear
- `phpstan analyse Modules` → `[OK] No errors`, rc 0
- `git grep` senza `<<<<<<<` / `>>>>>>>` sotto Modules
- Pest: skip se DB_HOST remoto (`10.100.200.53`) — documentato

PHPStan: `analyse Modules` → errors 0 / file_errors 0 / `[OK] No errors` (neon ufficiale, `/tmp/phpstan` svuotata a idle, artifact `laravel/storage/phpstan-runs/modules-0446.*`)
Marker: `git grep` senza `<<<<<<<`/`>>>>>>>` sotto Modules
Pest: skip — `DB_HOST=10.100.200.53` rifiutato da TestDatabaseGuard (non locale) […]

## Migliorare semantica AI e qualità del codice: PHPStan ignores documentati, config pulita e Second Brain

`stories/4102-ai-semantics-code-quality-improvements.story.md` · done · 2026-12-22

Chosen option: "2 — documentare gli ignores + pulizia config + Second Brain",
because risolve la causa (mancanza di semantica), preserva lo zero errori e crea
un regola operativa automatica per il futuro.

**Consequences**

- Good, because ogni `@phpstan-ignore` avra' una ragione leggibile dagli agenti.
- Good, because `reportIgnoresWithoutComments: true` blocca regressioni semantiche
  future.
- Good, because rimuoviamo artifact (`phpstan_errors.json`) e commenti fuorvianti.
- Neutral, because il lavoro e' meccanico ma ripetuto su piu' moduli; si applica
  il pattern standard invece di inventare motivazioni diverse.
- Bad, because toccare 10 file richiede coordinazione con eventuali lock di altri
  agenti; si verifica prima di editare.

**Confirmation**

- `phpstan analyse Modules` resta a 0 errori con `reportIgnoresWithoutComments: true`. […]

## Manuali d'uso per attori di moduli e temi

`stories/actor-user-manuals.story.md` · complete · 2026-11-23

Prima ondata: manuali owner-localizzati per i 20 moduli e i 4 temi presenti nel workspace.

## Story: No standalone Livewire, usare Filament widget

`stories/adr-0008-no-standalone-livewire-widgets.story.md` · accepted · 2026-11-23

**Descrizione**

Aggiungere un ADR che vieta l'uso di componenti Livewire standalone in tutti i moduli Xot e verticale, costringendo ogni nuova superficie UI a essere implementata con le basi Filament di Xot (`XotBaseWidget`, `XotBaseWizardWidget`, `XotBaseSection`, ecc.).

**Obiettivo**

- Centralizzare le regole UI in Xot;
- Rendere verificabile l'assenza di Livewire standalone tramite audit;
- Allineare il tema Sixteen e le pagine Folio al pattern thin-shell.

**Scope**

- In scope: nuovo codice UI in tutti i moduli; ADR 0008 in `laravel/Modules/Xot/docs/adr/`.
- Out of scope: migrazione dei widget Livewire esistenti (debt tecnico separato).

**Conferma**

- ADR 0008 creato e linkato nell'indice `README.md` del modulo Xot;
- Regola esistente `docs/wiki/rules/no-standalone-livewire-classes.md` confermata e non in conflitto; […]

## Story: Bootstrap provider registry — composer.json driven

`stories/adr-0009-bootstrap-provider-registry.story.md` · accepted · 2026-11-23

**Descrizione**

Implementare il registry dei service provider basato su `composer.json` come SSoT (ADR 0009). Il file `bootstrap/providers.php` deve contenere solo `AppServiceProvider::class` e i provider dei moduli nwidart vengono scoperti automaticamente tramite la chiave `extra.laravel.providers` nei rispettivi `composer.json` e il comando `package:discover`.

**Obiettivo**

- Eliminare la manutenzione manuale di `bootstrap/providers.php`
- Auto-discovery dei provider all'aggiunta di nuovi moduli/temi
- Audit script per verificare la coerenza `composer.json` ↔ provider caricati

**Scope**

- In scope: `bootstrap/providers.php`, `XotBaseServiceProvider::registerModuleProviders()`, audit script
- Out of scope: migrazione dei provider legacy già registrati in `config/app.php` (già allineati)

**Conferma […]**

## Story: @contract docblock reference on Actions — ADR 0011

`stories/adr-0011-contract-docblock-reference.story.md` · accepted · 2026-11-23

**Descrizione**

Implementare l'ADR 0011: ogni Action in `Modules/*/app/Actions/*.php` deve avere un docblock `@see docs/contracts/{ActionName}.md` (o il percorso di contratto condiviso) che fa riferimento al contratto comportamentale.

**Obiettivo**

- Garantire che ogni Action scriva o legga dati / chiami servizi esterni sia documentata
- Aggiungere i docblock `@contract` mancanti nelle Action esistenti
- Verificare con test `PackagesHaveContractsAndAdrTest` e `ActionContractsAreCompleteTest`

**Scope**

- In scope: docblock PHP per Actions in `Modules/*/app/Actions/`
- Out of scope: creazione di nuovi contratti per Action che non scrivono dati / non chiamano servizi

**Conferma**

- [ ] Tutte le Actions in `Modules/*/app/Actions/*.php` hanno `@contract` / `@see` al contratto
- [ ] Contratti esistenti presenti per le Actions che scrivono dati o chiamano servizi […]

## Ignorare e rimuovere gli artefatti generati nei pacchetti

`stories/coverage-artifacts-gitignore-all-modules.story.md` · done · 2026-11-24

**Perché**

I report `tests/coverage-*.*`, gli archivi legacy in `docs/archive/` e le immagini in `docs/screenshots/` non appartengono alla superficie mantenuta dei pacchetti. Se restano tracciati aumentano il rumore nei diff, diventano obsoleti e mescolano evidenze temporanee con sorgenti e documentazione canonica.

**GitHub (tracciamento)**

- Canon: [module_xot_fila5#150](https://github.com/laraxot/module_xot_fila5/issues/150)
- Chiusura TwentyOne: [theme_twentyone_fila5#9](https://github.com/laraxot/theme_twentyone_fila5/issues/9)
- Chiusura Two: [theme_two_fila5#2](https://github.com/laraxot/theme_two_fila5/issues/2)

**Acceptance criteria**

- [x] Ogni modulo con `module.json` ignora esattamente `tests/coverage-*.*` nel proprio `.gitignore`.
- [x] Ogni modulo e tema ignora `docs/archive/` e `docs/screenshots/` nel proprio `.gitignore`. […]

## [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa

`stories/graphify-out-in-tests-ignored-all-modules.story.md` · done · 2026-11-24

**User Request**

«la cartella tests/graphify-out/ deve essere messa in tutti i .gitignore dei moduli e dei temi e poi cancellata, come sempre prima devi capire il perche' e fare tutto con bmad + ecc + second brain».

**Analysis**

**Cos'e'.** `Modules/Activity/tests/graphify-out/` conteneva sei file (364 KB): `graph.json` (181 nodi, 281 archi), `graph.html`, `manifest.json` (100 file di test), `.graphify_labels.json(.sig)` e `.graphify_root`. E' il grafo di conoscenza che graphify costruisce sulle cartelle di test di Activity: derivato, rigenerabile, senza valore come sorgente. […]

## Issue

`stories/issue-75-staging-check-fail-closed.story.md` · implemented-local · 2026-12-16

**BMAD**

- **Analyst**: parte repo gia' presente (`.env.staging.example` solo placeholder,
  `config/staging.php`, `xot:staging:check`, checklist promozione). Buchi avversari
  chiudibili da codice: copiare l'esempio senza compilarlo usciva 0 (placeholder in
  elenco produzione/host non riconosciuti, database col suffisso giusto); config senza
  connessioni verificabili usciva 0; host di produzione con porta/punto finale non
  riconosciuto; host read/write in lista ridotti a null dal comando; suffisso vuoto
  lasciava passare ogni database.
- **PM**: nessun ambiente reale toccato, nessun host/DB provisionato, nessuna credenziale
  creata o ruotata. Confine con #172 (dati test/PII nei DB *_test): qui solo il guard di
  configurazione staging; i gap di #172 restano loro (es. in worktree fresco
  `TestDatabaseGuardTest` muore in boot per `database/test_data.sqlite` assente). […]

## [STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php

`stories/module-route-files-exist-in-all-modules.story.md` · done · 2026-11-24

Sostituisce la decisione dell'ADR route-entrypoints-canonical-empty (issue #92), ora `superseded`.

**User Request**

«fare require base_path('Modules/Xot/routes/empty.php'); mi sembra brutto e sbagliato e controproducente»

poi, dopo che avevo cancellato i file:

«i files laravel/Modules/*/routes/api.php e laravel/Modules/Lang/routes/web.php sono file che devono esistere in tutti i moduli anche se cn solo <?php»

**Analysis**

`XotBaseRouteServiceProvider::mapWebRoutes()` e `mapApiRoutes()` fanno `->group($module_dir.'/../../routes/web.php')` (e `api.php`) senza controllare che il file esista. Provato con una sonda su un modulo senza file: `ErrorException: require(...routes/api.php): Failed to open stream`, cioe' il boot di tutta l'applicazione. Quindi un file per modulo ci deve essere. […]

## [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)

`stories/phpstan-cleanup-xot-app.story.md` · done · 2026-10-06

**User Request**

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Scope di questo gruppo: solo `laravel/Modules/Xot/app/**` (147 segnalazioni in 54 voci, molte duplicate dallo stesso file).

**Analysis**

Le 147 segnalazioni erano in realta' 5 famiglie. Per ognuna si e' guardato cosa il codice deve fare, non il messaggio.

**1. Costanti di classe senza tipo nativo (`typeCoverage.constantTypeCoverage`, 21 costanti)**
Nel working tree le costanti `private const array X` / `public const string X` erano state riportate a `private const X` (+ `@var`) da un passaggio precedente non committato; il `HEAD` le ha tipizzate. Ripristinate con tipo nativo. […]

## PHPStan su Xot: da 193 a 0, e nessuna delle 193 era un difetto del codice

`stories/phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md` · done · 2026-11-19

**Story**

Come **chi deve modificare il modulo delle classi base senza rompere gli altri diciotto**, voglio
**che l'analizzatore statico dica la verita' su Xot**, cosi' che **le sue segnalazioni servano a
trovare difetti invece che a misurare la propria configurazione**.

**Numeri**

| Momento | Xot | Come misurato |
|---|---|---|
| Prima (riportato nella consegna) | 193 | configurazione con gli `includes` manuali |
| Durante l'indagine | **l'analisi non partiva** | `exit 1`, nessun file analizzato |
| Dopo | **0** | `analyse Modules/Xot Modules/Quaeris`, `exit 0` |

Comando di misura, da `laravel/`:

```bash
COMPOSER_ALLOW_SUPERUSER=1 ./vendor/bin/phpstan analyse Modules/Xot Modules/Quaeris \
    --memory-limit=-1 --no-progress
```

**Che cosa e' successo davvero**

**Primo fatto: l'analizzatore non partiva […]**


---

## Fonte: `docs/ecc/00-index.md`

---
title: "ECC — indice operativo Xot"
type: index
status: review
updated: 2026-11-25
module: Xot
qmd: "ECC indice Xot verification gates esito phpstan saturazione swarm action naming"
---

# ECC — modulo Xot

<!-- supersedes: indice senza nota saturazione PHPStan; linked-from: ecc-ptvx-workflow SKILL, workflows.md; user: "fa tutto in parallelo utilizzando swarm + subagents + bmad + ecc + second brain" -->

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).
Ordine sintetico: [workflows.md](domain-07.md#workflows-edc5c27424).

Su worktree condiviso: prima di PHPStan rispettare saturazione HARD
([37-phpstan](../../../../../bashscripts/docs/prompts/quality-gates.md),
[04-swarm-multi-agente](../../../../../bashscripts/docs/prompts/agent-workflow.md),
[memoria](../../../../../bashscripts/ai/wiki/memories/phpstan-swarm-config.md#phpstan-host-saturation-max-three),
[STOP thrashing](../../../../../docs/chat/STOP-phpstan-process-thrashing.md)).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit](../bmad/audits/xot-audit.md) |
| PHPStan `Modules/Xot` | ultimo stato storico: 0 errori; gate globale corrente bloccato da parse error in `Modules/User` | `phpstan analyse Modules/Xot` storico; gate globale 2026-11-24 documentato in [xot-ecc-audit.md](domain-04.md) |
| Pest | skip documentato | DB di test configurato irraggiungibile + `TestDatabaseGuard` |
| Security review | parziale | P2-X3 `HandleArtisanActRequestAction`; `--force` solo su SQLite di test e symlink opt-in |
| Docs pack | aggiornato | audit, epics, decision-log, brainstorming, story |
| Action naming `Resolve*` → `Get*` | verificato staticamente (2026-12-11); Pest non eseguito | ADR [0016](decisions-01.md) (ripristino 2026-12-11); Pest `NoResolveActionNamingTest` (ora anche `Resolves*` e `app/` intero); story [0199](product-stories-03.md); il 2026-11-25 era dato per verificato ma 25 file erano tornati su `dev` |
| Design for reuse (owner Actions) | verificato (2026-11-25) |
| getXlsFields contratto misto | verificato (2026-11-25) | ADR [0044](decisions-01.md); story [0178](product-stories-02.md) | ADR [0043](decisions-01.md); root [0007](../../../../../docs/adr/0007-design-for-reuse-owner-actions.md); GetEffective compose Merge (ADR [0042](decisions-02.md)); story [0177](product-stories-02.md) |
| No docs archive folders | verificato (2026-11-25) | ADR [0041](decisions-01.md); root [0006](../../../../../docs/adr/0006-no-docs-archive-folders.md); Pest `NoDocsArchiveFoldersTest`; gitignore fleet |

Dettaglio: [xot-ecc-audit.md](domain-04.md)

## Audit convenzioni e qualità — 2026-11-24

L'audit corrente ha verificato AGENTS.md, le story BMAD attive, il contratto
`@see` e il perimetro ECC. Le correzioni consentite sono state limitate a
questa documentazione Xot. I marker Git rilevati in `Modules/UI` e `Modules/User`
restano fuori perimetro: non sono stati modificati.


---

## Fonte: `docs/ecc/xot-ecc-audit.md`

---
title: "ECC audit operativo — Xot"
type: ecc-audit
status: review
updated: 2026-11-16
module: Xot
qmd: "ECC audit Xot verification security testing laravel security-review clean-code laravel-verification verification-loop tdd-workflow"
---

# ECC audit operativo — Xot

## Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD: ogni finding diventa story in [epics.md](../bmad/epics.md), con lock,
fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Le abilità ECC sono scelte on-demand
(`ecc-ptvx-workflow`); qui è registrato **l'esito**, non la checklist vuota.

## Esito per skill (2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` (DRY/KISS, Actions-over-Services) | parziale | 2 Services, 9 trait `trait.unused` con ignore, ~40 `dddx` commentati |
| `security-review` (policy, accesso pannello, dati) | parziale | P2-X3 `HandleArtisanActRequestAction`; `--force` solo su SQLite di test e symlink opt-in |
| `laravel-verification` (route, policy, migration additive) | ok | `publicPath()` → `public_html`; `TestDatabaseGuard` attivo (verificato da Pest); migration additive |
| `verification-loop` (PHPStan max + Pest) | PHPStan ok, Pest skip | PHPStan 0 errori (rerun; prima passata 6+ errori in `FeatureFlagsTest` mentre un altro agente lo editava); Pest: skip documentato: DB di test `10.100.200.53:3306` irraggiungibile (TCP chiuso) e `Xot/tests/Support/TestDatabaseGuard.php:63` rifiuta DB non `*_test`; i test con DB restano appesi al connect MySQL (timeout 150 s osservato). Nessun test contro il MySQL locale (dati sacri). |
| `tdd-workflow` (regressione sui P0) | aperto | test comportamentale su `XotBasePolicy::before` (3 casi) prima di rimuovere `once()` |
| `documentation-sync` | fatto | pack aggiornato: [audit](../bmad/audits/xot-audit.md), [epics](../bmad/epics.md), [decision-log](domain-01.md) |
| `context-engineering` | fatto | source-first; il perché in [purpose](domain-09.md#purpose-700e645eb4) |

## Input misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 602 |
| Test PHP | 329 |
| Models | 51 |
| Policy | 15 |
| Resource | 7 |
| Widget | 16 |
| Actions | 238 in `app/Actions` (257 contando ogni cartella `Actions`) |
| Services | 2 |
| Migration | 10 |
| Lang IT | 149 |
| `->label('..')` letterali | 18 |
| `@phpstan-ignore` | 20 |

## Finding da trasformare in story

- **P1-X1** Il core importa 33 classi da 7 moduli feature (55 `use`), `module.json` `requires: []` — `Xot/app (es. `Filament/Traits/HasXotTable.php`, `Datas/MetatagData.php`)`
- **P1-X2** `Services/RouteService.php` (354 righe, ~28 `dddx` commentati, 1 chiamante esterno) + `ModuleCommandHandler` — `Xot/app/Services`
- **P2-X1** `XotBasePolicy::before()` con `once()` senza beneficio (cache per istanza, hash `spl_object_id`) — `Xot/app/Models/Policies/XotBasePolicy.php:21`
- **P2-X3** `HandleArtisanActRequestAction` senza chiamanti, concatena `Request::input('module')` in un comando — `Xot/app/Actions/Artisan/HandleArtisanActRequestAction.php:48-71`

## Anti-pattern vietati

- baseline o `@phpstan-ignore` senza motivazione; test svuotati per silenziare errori;
- `migrate:fresh`, `RefreshDatabase`, `--force` su migrate; `laravel/public` al posto di `public_html`;
- nascondere la navigazione al posto di un controllo di accesso (`canAccess`/policy);
- docs con date nel nome file;
- comportamento, schermate o numeri inventati.

## Riferimenti

- [00-index](domain-04.md) · [BMAD audit](product-stories-01.md) · [audit dettagliato](../bmad/audits/xot-audit.md)

## Tassonomia portfolio (ECC)

PTVX senza Cms per dominio/confine: imparare pattern FO (layout Filament, FolioVolt)
senza importare il modulo. Memoria: [module-portfolio-taxonomy-ptvx.md](../../../../../docs/wiki/memories/module-portfolio-taxonomy-ptvx.md).

## Folio owner (ECC)

Nei FO: solo `Cms/FolioVoltServiceProvider`. Non registrare App `FolioServiceProvider`.
PTVX: stub App inerte; niente surrogato. Memoria: [folio-owner-foliovolt-only.md](../../../../../docs/wiki/memories/folio-owner-foliovolt-only.md).


---

## Fonte: `docs/filament/README.md`

---
title: "Filament nel modulo Xot"
type: index
module: Xot
created: 2026-12-26
updated: 2026-12-26
---

# Filament nel modulo Xot

- [Hub del pannello principale `/admin`](domain-04.md): schede dei pannelli di modulo, convenzione `<modulo>::module.*`, area sul login.
- [XotBasePage, form e vista generica](domain-04.md).
- [Etichette e titoli dai file lingua](#etichette-e-titoli-di-filament-dai-file-lingua) (audit laraxot/base_fixcity_fila5#783).

### Etichette e titoli di Filament dai file lingua

Nel PHP di Filament non si scrive `->label('...')`: le etichette arrivano dai file lingua del modulo, attraverso
`LangServiceProvider` (che registra `configureUsing` su campi, colonne, filtri, entry, sezioni, tab, step e azioni) e
`AutoLabelAction`.

#### Quale file e quale chiave

La chiave parte dalla classe che crea il componente (`GetTransKeyAction`):

| Classe che crea il componente | File lingua |
|---|---|
| `TicketResource` | `fixcity::ticket` |
| `TicketResource\Tables\TicketsTable` | `fixcity::tickets` |
| `TicketResource\Schemas\TicketInfolist` | `fixcity::ticket_infolist` |
| `TicketResource\Schemas\TicketForm` | `fixcity::ticket_form` |

| Componente | Chiave nel file |
|---|---|
| Campo, colonna, filtro, entry | `fields.<nome>.label` (anche `placeholder`, `helper_text`, `description`) |
| Campo di una relazione (`owner.name`) | `fields.owner.name.label` (array annidato) |
| Sezione | `sections.<titolo>.heading` |
| Tab | `tabs.<nome>.label` |
| Step | `steps.<nome>.label` |
| Azione | `actions.<nome>.label` |

#### Ripiego sul file della Resource

Tabella, form e infolist di una Resource hanno ognuno un file suo, ma le traduzioni stanno di solito in quello della
Resource. `AutoLabelAction` cerca prima nel file della classe; se la chiave manca, **o ha come valore il nome stesso del
campo**, cerca la stessa chiave nel file della Resource proprietaria (`TicketResource\...` → `fixcity::ticket`).

Perche' «o ha come valore il nome»: quando una traduzione manca, in locale `AutoLabelAction` la salva con il nome del
campo come valore (`'status' => ['label' => 'status']`). Quei segnaposto sembravano traduzioni e il pannello mostrava i
nomi tecnici: il 26/12/2026 erano 253 nel solo Fixcity in italiano. Un segnaposto ora conta come mancante.

Regola pratica: le traduzioni dei campi di una Resource si scrivono **una volta**, nel file della Resource.

#### Titoli della Resource e delle relazioni

| Cosa | Chiave | Senza chiave |
|---|---|---|
| Nome del modello nei titoli («Visualizza segnalazione») | `<risorsa>.model.label` (`XotBaseResource::getModelLabel()`) | nome della classe (Filament) |
| Titolo di un relation manager | `<risorsa>.relations.<relazione>.title` (`XotBaseRelationManager::getTitle()`) | nome della relazione in inglese (Filament) |
| Voce di menu | `<risorsa>.navigation.label` | — |

#### Asterischi

Non si scrive l'asterisco nel testo dell'etichetta («Titolo*»): Filament lo aggiunge ai campi `->required()`, e il
select nativo di Design Comuni (`fixcity::filament.forms.components.dc-select`) lo aggiunge da se'. Nel testo compariva
anche dove nulla e' obbligatorio (riepilogo, infolist).

#### Un solo «Nuovo» per elenco

`XotBaseListRecords::getHeaderActions()` mette «Nuovo» in testata alla pagina; `HasXotTable::getTableHeaderActions()`
lo aggiungeva anche sopra la tabella, e ogni elenco aveva due pulsanti identici. Ora la tabella lo aggiunge solo se la
pagina non lo ha gia' (`pageHeaderHasCreateAction()`); i relation manager e le tabelle fuori da una pagina di elenco lo
tengono.

`relations.<relazione>.model_label` e `plural_model_label` danno il nome del record al relation manager (stato vuoto
«Crea un commento per iniziare», pulsante «Nuovo commento»): `XotBaseRelationManager::table()` li imposta con
`$table->modelLabel()`, perche' `getModelLabel()` statico del RelationManager e' deprecato in Filament 5.


---

## Fonte: `docs/filament/main-panel-hub.md`

---
title: "Hub del pannello principale /admin: una scheda per pannello di modulo"
type: reference
module: Xot
status: active
created: 2026-12-26
updated: 2026-12-26
issue: "https://github.com/laraxot/base_roosko_fila5/issues/35"
qmd: "hub pannello principale admin MainDashboard schede pannelli moduli module.name module.description traduzioni GetModuleLabelAction GetAccessibleModulePanelsAction login area panels"
---

# Hub del pannello principale `/admin`

`Filament/Pages/MainDashboard` è la home del pannello principale (`XotBaseMainPanelProvider`). Mostra **una scheda per ogni
pannello di modulo che l'utente può aprire**, con il nome del lavoro e una riga di descrizione, e un pulsante «Apri».

| Pannelli accessibili | Cosa succede |
|---|---|
| nessuno | home pubblica `/{lingua}` se il progetto la espone, altrimenti la dashboard con la spiegazione `sections.no_modules` |
| uno | si va diretti al pannello |
| due o più | l'hub con le schede |

Titolo, voce di menu e sottotitolo sono tradotti (`xot::main_dashboard.title`, `.navigation.label`, `.subheading`); il gruppo del
menu laterale con i pannelli è `xot::main_dashboard.navigation.modules_group` («Aree di lavoro»). Le voci del menu usano gli
stessi nomi delle schede.

## Quali pannelli

`Actions/Filament/GetAccessibleModulePanelsAction`: i moduli del tenant (`GetModulesNavigationItems::getCachedModuleConfigs()`,
ordinati per `navigation_sort`) con un pannello `<modulo>::admin` registrato, per cui l'utente ha il ruolo `<modulo>::admin`
(la stessa regola della voce di menu) e `canAccessPanel()` dice di sì (utente attivo, non cancellato). Restituisce
`Datas/ModulePanelData`. La usano l'hub, il redirect di `mount()` e `Widgets/ModulesOverviewWidget` (che prima aveva descrizioni
scritte nel codice e moduli finti di ripiego).

Il super-admin senza ruoli `<modulo>::admin` resta com'era: nessuna scheda, redirect alla home pubblica.

## Convenzione delle traduzioni del modulo

Ogni modulo che compare nell'hub traduce sé stesso in `lang/{lingua}/module.php`:

```php
return [
    'name' => 'Magazzino',                                              // il nome del lavoro, non quello tecnico
    'description' => 'Aree, posizioni, unità di stoccaggio, movimenti e mappa.', // una riga: cosa ci si fa
    'panels' => [                                                       // facoltativo: nome dell'area sul login
        'admin' => 'Personale dell\'impianto',
        'customer' => 'Area clienti',
    ],
];
```

`Actions/Module/GetModuleLabelAction`:
- `execute($module)` / `execute($module, GetModuleLabelAction::DESCRIPTION)`: traduzione, altrimenti `name`/`description` di
  `config/config.php` del modulo, altrimenti il nome tecnico (o stringa vuota per la descrizione). I progetti senza `module.php`
  vedono quindi quello che vedevano prima;
- `translation($module, $key)`: solo la traduzione, o `null`.

## Login: in quale area si entra

`Pages/Auth/XotBaseLogin::getSubheading()` mostra sotto «Accedi» `<modulo>::module.panels.<tipo>` del pannello corrente
(`roosko::customer` => «Area clienti»), altrimenti `<modulo>::module.name`. Senza traduzioni nessun sottotitolo, come prima;
durante il codice MFA e con la registrazione attiva resta il sottotitolo di Filament.

## Conteggi

Le schede non mostrano conteggi: non esiste un contratto comune che dia «il numero che conta» di un modulo senza logica di
dominio in Xot. I badge di navigazione restano dentro ogni pannello.

## Test

- `tests/Feature/Filament/MainPanelHubTest.php`: traduzione e ripieghi, solo i pannelli con il ruolo, schede nell'hub, redirect
  con un solo pannello, etichetta del menu in it/en.
- `tests/Feature/Filament/MainDashboardWithoutModulesTest.php`: senza pannelli, spiegazione o home pubblica.
- `tests/Feature/Filament/PanelLoginAreaSubheadingTest.php`: sottotitolo del login.


---

## Fonte: `docs/filament/xotbasepage-form-and-generic-view.md`

---
title: XotBasePage, form() e vista generica
updated: 2026-11-18
---

# XotBasePage: `form()` e vista generica

Due comportamenti di `Modules\Xot\Filament\Pages\XotBasePage` aggiunti il 18/11/2026, dopo che il crawl di tutte le
pagine admin come super-admin aveva trovato 34 problemi (molti errori 500).

## 1. `form()` usa `schema()`

Le pagine Xot definiscono il form in `schema(Schema $schema)`. Filament 5 però costruisce il form principale chiamando
`form(Schema $schema)` (trait `InteractsWithForms`): se la pagina non lo ridefinisce, il form esce vuoto e la vista che
lo disegna va in errore (Cms Headernav e Footer, Xot Metatag).

`XotBasePage::form()` ora:

- chiama `schema()` se la sottoclasse lo ridefinisce;
- altrimenti tiene il comportamento di Filament (`getFormSchema()` + `getFormStatePath()`).

Le pagine non devono più usare `use InteractsWithForms` né `implements HasForms`: lo fa già la base.

## 2. Vista generica se manca quella della pagina

`getView()` cerca la vista dichiarata in `$view` o, se vuota, quella ricavata dalla classe (`GetViewByClassAction`).
Se nessuna delle due esiste, usa `xot::filament.pages.generic` invece di un errore 500. La vista generica disegna:

- i widget di intestazione e di piè di pagina della pagina;
- i form restituiti da `getGenericViewSchemas()` (gli schemi già registrati da Filament, escluso `content`).

Per una pagina di sole azioni o soli widget basta quindi `protected string $view = '';`.

## Stato del form

Con `getForms()`/`getFormSchema()` (API vecchia) lo stato finisce nelle proprietà pubbliche con il nome del campo.
Se la pagina non le dichiara, Livewire segnala `Livewire property ['campo'] cannot be found`. Due soluzioni:

- `getFormStatePath(): string { return 'data'; }`: lo stato va in `$this->data`, già dichiarato nella base;
- oppure `->statePath('data')` nello `schema()`.

Esempio corretto: `Modules/Media/app/Filament/Clusters/Test/Pages/S3Test.php`.

## Test

- `Modules/Meetup/tests/Unit/Filament/Pages/MeetupDashboardTest.php` (widget della dashboard)
- crawl admin: `docs/runbook` → sezione "Verifica del back office"


---

## Fonte: `docs/glossary.md`

---
title: "Glossario di dominio Xot"
type: glossary
owner: Xot
updated: 2026-12-22
qmd: "glossario Xot XotBase QueueableAction XotData AssetAction public_html contratto"
related:
  - README.md
  - contracts/xotbase-classes.md
  - code-quality.md
---

# Glossario di dominio Xot

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Xot/`.

| Termine | Significato | Nel codice |
|---|---|---|
| XotBase | Classi base Filament che gli altri moduli estendono: resource, pagina, form, tabella, infolist. | `app/Filament/Resources/XotBaseResource.php`, `app/Filament/Resources/Pages/XotBaseResourcePage.php` |
| Queueable Action | Un caso d'uso in una classe con `execute()`, eseguibile subito o in coda. | `app/Actions/`, ADR [0001](decisions-01.md) |
| Get, non Resolve | Le Action di lettura e derivazione si chiamano `Get*`. | ADR [0016](decisions-01.md) |
| XotData | Dati di configurazione del framework letti dai moduli. | `app/Datas/XotData.php` |
| AssetAction | Restituisce l'URL pubblico di un asset, senza copiare il file. | `app/Actions/File/AssetAction.php` |
| Document root | `public_path()` punta a `public_html/`, non a `laravel/public`. | `laravel/app/Application.php` |
| Contratto di classe | Cosa una `XotBase*` garantisce a chi la estende. | [contracts/xotbase-classes.md](contracts-01.md) |


---

## Fonte: `docs/index.md`

---
title: "Indice documentazione — Xot"
type: index
status: active
updated: 2026-11-16
module: Xot
qmd: "indice docs modulo Xot BMAD ECC purpose"
---

# Indice — Xot

- [README](domain-01.md)
- [Glossario](domain-04.md)
- [Contratto XotBase](contracts-01.md)
- [BMAD](./bmad/00-index.md)
- [ECC](domain-04.md)
- [Audit](product-stories-01.md)
- [Piano di miglioramento](./bmad/piano-miglioramento.md)
- [`database:restore` — ripristino da un archivio di backup](domain-01.md)


---

## Fonte: `docs/lessons/README.md`

---
title: "Lezioni apprese (Xot)"
type: index
document_type: index
---

# Lezioni apprese

Incidenti reali, cosa li ha causati e le regole che ne sono uscite.

| Pagina | Di cosa parla |
|---|---|
| [Sync dei moduli con conflitti non risolti](domain-04.md) | marcatori di conflitto e regressioni silenziose portati dai sync dei moduli condivisi; come trovarli e ripararli. Citata da `Modules/Meetup/tests/Unit/Architecture/ThemeIntegrityTest.php` e `NoMergeConflictMarkersTest.php` |


---

## Fonte: `docs/lessons/module-sync-merge-conflicts.md`

---
title: "Sync dei moduli con conflitti non risolti"
type: lesson
updated: 2026-11-18
tags: [sync, git, moduli, ci]
---

# Sync dei moduli condivisi con conflitti non risolti

## Cosa è successo

Il 13/11/2026 tre commit di sync dei moduli condivisi (`95a546b25`, `71381a481`, `d6d338bb0`) hanno portato su
`dev` di laravelpizza **476 file con marcatori di conflitto** (`<<<<<<<`, `=======`, `>>>>>>>`) lasciati da
`git merge-file`:

- `Modules/Xot/composer.json` non era più JSON valido: `composer install` falliva e **tutta la CI** si fermava al
  passo "Install Dependencies" (tre giorni di CI rossa);
- 72 file di codice (Activity, User, Tenant, Notify, Geo, Gdpr, Lang, Media, Cms) e 71 test con due versioni incollate;
- 333 documenti con blocchi doppi, anche annidati (conflitti già presenti nei repository dei moduli).

Nei marcatori il **primo lato** era la versione di laravelpizza, il **secondo** quella del modulo condiviso.

## Come è stato risolto (18/11/2026)

1. Regole automatiche per blocco: lati uguali → uno; un lato vuoto → l'altro; un lato contenuto nell'altro → il più
   completo. Documentazione: unione dei due lati, nessun contenuto perso.
2. Codice con blocchi divergenti: lato del **modulo condiviso**, che conteneva già le correzioni fatte in laravelpizza
   (erano state riportate nei moduli) e quelle più recenti. Eccezioni tenute dal lato laravelpizza: `Xot/composer.json`
   (autoload-dev dei test), il logo `Xot/public/img/logo.svg`, la migrazione `fix_profiles_id_autoincrement`
   (connessione `user`).
3. File che con la scelta per blocchi non compilavano (`use` doppi) o non passavano PHPStan: versione attuale del
   repository del modulo (`laraxot/module_<nome>_fila5`, ramo `dev`, senza marcatori nel codice).
4. Dipendenze nuove dichiarate dai moduli ma assenti dal `composer.lock` (`railsware/mailtrap-php`,
   `zbateson/mail-mime-parser`) e Filament allineato al vincolo `^5.11.2` di Xot (5.11.4).
5. Verifica: `php -l` su tutti i file PHP tracciati, PHPStan livello 10 su `Modules` senza errori, Pint, suite
   `Project`, build del tema.

## Regole

- Mai fare commit di un sync senza aver cercato i marcatori: `git grep -nE '^(<<<<<<< |>>>>>>> )'`.
- Il test `Modules/Meetup/tests/Unit/Architecture/NoMergeConflictMarkersTest.php` (suite bloccante `Project`) fallisce
  se un file tracciato contiene marcatori.
- Dopo un sync: `composer validate`, `composer install`, `php artisan package:discover`, PHPStan, test.
- I repository dei moduli hanno ancora marcatori nei **docs** (Notify ~280 file, Geo ~90, Gdpr ~40): vanno puliti
  là, altrimenti il prossimo sync li riporta qui e il test di guardia blocca la CI.

## Cosa è venuto fuori dopo, a marcatori tolti (18/11/2026)

Tolti i marcatori, la CI è ripartita e ha mostrato i problemi che i conflitti nascondevano:

| Problema | Causa | Correzione |
|---|---|---|
| CI ferma a "Prepare databases": `Unknown column 'name' in 'users'` | `add_lang_column` (2026_02_13) girava prima di `create_users_table` e, con `tableUpdate()`, creava `users` con la sola colonna `lang` | migrazione unica `2026_11_17_114812_create_users_table` del modulo (upstream d8ef195); tolte le `add_*` |
| `/it/auth/password/confirm` in errore 500 | il modulo User ora ha pagine Folio proprie; tema e modulo usavano lo stesso `@volt('auth.password.confirm')` e Volt mostrava il frammento del modulo | nomi del tema con prefisso `meetup.`; test `UniqueVoltFragmentNamesTest` |
| Dopo il login: 404 su `/area-personale` | `GetPostLoginUrlAction` legge `auth.post_login_path` con quel default | `config/local/laravelpizza/auth.php`: `post_login_path => '/events/my'` |
| Build del tema in CI: `clean-stale-assets.mjs` non trovato | il `.gitignore` del tema ignorava `scripts/` | si ignorano solo i file non `.mjs`/`.cjs` |
| Pagine admin in 500 | viste mancanti, form definiti in `schema()` ma letti da `form()` | vedi `../filament/xotbasepage-form-and-generic-view.md` |

Regola in più: dopo un sync, **migrare un database vuoto** (non solo quello locale, già migrato) e aprire tutte le
pagine admin. Un database già migrato nasconde l'ordine sbagliato delle migrazioni.


---

## Fonte: `docs/magic-properties-cleanup-report.md`

---
title: "magic properties cleanup report 2025 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-17
qmd: "magic properties cleanup report 2025 1"
issues: []
discussions: []
name: magic-properties-cleanup-report
description: "Report 2025-11-17: sostituzione di property_exists() con isset() sulle proprietà magiche dei modelli Eloquent"
metadata:
  type: documentation
---

# Magic Properties Cleanup Report - 2025-11-17

## Summary

Fixed all instances of `property_exists()` usage in Eloquent models across the codebase, replacing them with proper magic property checks using `isset()`.

## Files Fixed

### ✅ Media Module
- **IconMediaColumn.php:36** - Fixed `property_exists($media, 'file_name')` → `isset($media->file_name)`
- **CloudFrontIconMediaColumn.php:35** - Already fixed (uses `isset`)

### ✅ Geo Module
- **OSMMapWidget.php:117** - Fixed `property_exists($placeType, 'slug')` → `isset($placeType->slug)`

### ✅ Xot Module
- **FilamentOptimizationServiceProvider.php:67,76-79** - Fixed multiple `property_exists($query, 'time')` → `isset($query->time)`

### ✅ Quaeris Module

### ✅ <nome progetto> Module
- **ViewQuestionChartVisualizationWidget.php:185** - Fixed `property_exists($this, 'livewire')` → `isset($this->livewire)`

### ✅ Chart Module
- **LineSubQuestionAction.php:65** - Already using proper `isset()` pattern

### ✅ User Module
- **UserResource.php:70** - Already using proper `hasAttribute()` pattern
- **ListProfiles.php:43,47,53,72,78** - Already using proper `isset()` pattern
- **InteractsWithTenant.php:77** - Already using proper `isFillable()` pattern

## Quality Analysis Results

### PHPStan Level 10 ✅
All fixed files pass PHPStan Level 10 analysis with zero errors.

### PHPMD Analysis
Some files have complexity issues (not related to magic properties):
- **IconMediaColumn.php** - Cyclomatic complexity (15)
- **FilamentOptimizationServiceProvider.php** - Static access warnings
- **LineSubQuestionAction.php** - Complexity and naming issues
- **UserResource.php** - Static access and else expression
- **ListProfiles.php** - Complexity and unused variables

### PHPInsights Analysis
Files generally have good scores with minor style issues:
- **IconMediaColumn.php** - 100% code, 66.7% complexity
- **OSMMapWidget.php** - 97.8% code, 66.7% complexity

## Key Learnings

1. **Magic Properties Rule**: Eloquent models use `__get()` and `__isset()` magic methods, not real PHP properties
2. **Always Use isset()**: `isset()` respects the `__isset()` magic method, `property_exists()` does not
3. **Type Safety**: `isset()` works perfectly with PHPStan type narrowing
4. **Performance**: No performance impact - both functions are fast

## Documentation Updated

- **eloquent-magic-properties-rule.md** - Comprehensive guide already exists
- **CLAUDE.md** - Already contains the critical rule about magic properties

## Status

**✅ COMPLETED**: All `property_exists()` usage in Eloquent models has been eliminated and replaced with proper magic property checks.

**Next Steps**: Continue monitoring code quality tools and update documentation as needed.


---

## Fonte: `docs/manuale-uso-attori.md`

# Manuale d'uso per attori — Xot

## Scopo e perimetro

Xot è la base infrastrutturale condivisa: contratti utente, policy comuni,
provider e base dei pannelli Filament, discovery di risorse/pagine/widget,
navigazione, impostazioni tecniche e supporto opzionale alla tenancy. Non è
un'area business né un'area personale per gli utenti finali.

## Attori e capacità effettive

| Attore | Capacità nel modulo Xot |
|---|---|
| Ospite | N/A per funzioni infrastrutturali riservate. Può incontrare il chrome o la resa di un pannello pubblico, ma Xot non gli attribuisce capacità di dominio. |
| Utente autenticato | N/A come operatore Xot. Usa indirettamente login, middleware e pannelli forniti dalle basi Xot, se il modulo applicativo lo abilita. |
| Utente in gruppo/ruolo | N/A: Xot non trasforma membership o ruolo applicativo in permessi di business. |
| Admin | N/A come ruolo globale. Il ruolo `<modulo>::admin` viene interpretato dalle policy del modulo proprietario, non da Xot come amministrazione universale. |
| Operatore/moderatore | N/A: Xot non definisce CRUD o moderazione per questi ruoli. Le policy del modulo concreto decidono le operazioni. |
| Super-admin | Supera il `before()` di `XotBasePolicy` e può accedere alle pagine infrastrutturali esplicitamente protette dal tratto `SuperAdminOnlyTrait`, come impostazioni, ambiente, salute e gestione comandi, quando registrate nel pannello. |

## Flussi operativi

### Accesso ai pannelli

`XotBasePanelProvider` fornisce la base comune per login, reset password,
middleware di autenticazione, discovery di risorse/pagine/widget e tenancy
opzionale. L'accesso effettivo al pannello è poi deciso dal modello User e dal
ruolo richiesto dal pannello; Xot non apre automaticamente tutte le aree.

### Autorizzazione delle risorse

`XotBasePolicy` concede il bypass al super-admin e, quando la policy concreta lo
ricava dal namespace, al ruolo `<modulo>::admin`. Il default `viewAny()` è
negato. Le abilità Filament non dichiarate, incluse operazioni come delete
massivo, restore, reorder e attach/detach, sono negate dal trait comune; una
policy concreta deve dichiararle per concederle. Eventuali permessi operativi
restano responsabilità del modulo proprietario.

### Impostazioni infrastrutturali

Le pagine base di ambiente, salute, comandi e impostazioni usano una protezione
esplicita super-admin. Non sono funzioni destinate all'ospite, all'utente
ordinario o al moderatore.

## Prerequisiti

- autenticazione e ruolo ammesso dal pannello;
- policy concreta del modulo risorsa, con abilità dichiarate;
- registrazione/discovery del pannello e dei componenti applicativi;
- super-admin per le pagine protette con `SuperAdminOnlyTrait`.

## Limiti e casi N/A

- Xot non assegna ruoli né permessi e non sostituisce le policy applicative.
- Il bypass `<modulo>::admin` vale solo quando la policy concreta estende il
  comportamento comune e ricava quel ruolo.
- Un ruolo di ingresso al pannello non implica automaticamente delete, restore,
  reorder, attach o detach.
- La tenancy è opzionale e deve essere configurata dal pannello; non è una
  garanzia globale dell'applicazione.

## Fonti verificabili

- `app/Models/Policies/XotBasePolicy.php` — bypass, ruolo modulo-admin e
  default `viewAny()` negato.
- `app/Models/Policies/Concerns/DeniesUndeclaredFilamentAbilities.php` —
  abilità Filament non dichiarate negate.
- `app/Models/Policies/Concerns/RequiresOperationalPermissions.php` —
  distinzione tra ingresso al pannello e permessi operativi.
- `app/Filament/Traits/SuperAdminOnlyTrait.php` e
  `app/Filament/Pages/BaseSettingPage.php` — pagine riservate.
- `app/Providers/Filament/XotBasePanelProvider.php` — basi dei pannelli e
  tenancy opzionale.
- `app/Actions/Filament/GetModulesNavigationItems.php` — filtraggio della
  navigazione per ruolo modulo.
- `app/Contracts/UserContract.php` — contratto comune per autenticazione,
  ruoli e tenant.


---

## Fonte: `docs/models.md`

---
title: "Modelli Eloquent: XotBaseModel e regole"
type: rule
status: active
module: Xot
qmd: "XotBaseModel XotBaseUuidModel getClassName casts schemaless attributes HasExtraTrait Updater connessione modulo trait shadow accessor gemello twin orphans check-accessor-twins"
updated: 2026-11-25
---

# Modelli Eloquent: XotBaseModel e regole

Ogni modello dei moduli estende una base di Xot, mai `Illuminate\Database\Eloquent\Model` (regola generale in [xotbase-extension-rules.md](domain-12.md)).

## Le basi (`Modules\Xot\Models`)

| Classe | Quando |
|---|---|
| `XotBaseModel` | modello standard; compone `HasCustomRelations`, `HasXotFactory`, `RelationX`, `Updater`; `$perPage = 30`, `$snakeAttributes = true`, connessione di default `xot` |
| `XotBaseUuidModel` | chiave stringa non incrementale (`$incrementing = false`, `$keyType = 'string'`) |
| `XotBaseTreeModel` | alberi / liste di adiacenza (`Staudenmeir\LaravelAdjacencyList\...\HasRecursiveRelationships`: `parent()`, `children()`, `ancestors()`, `descendants()`, `toTree()` arrivano dal trait e non si ridichiarano) |
| `XotBasePivot`, `XotBaseMorphPivot` | pivot delle many-to-many (vedi [traits/relation-x.md](domain-05.md)) |

`HasCommonScopes` (scope `published` su `published_at`) **non** sta su `XotBaseModel`: rompe i modelli con un proprio `scopePublished` (es. su `status`); si
aggiunge solo ai modelli di dominio che lo vogliono.

## Regole

1. **`casts()` e non `$casts`**: `protected function casts(): array`. La base dichiara i cast comuni (`id`/`uuid` string, `created_at`/`updated_at`/`deleted_at`/
   `published_at`/`verified_at` datetime, `created_by`/`updated_by`/`deleted_by` string); una sottoclasse unisce i propri cast a quelli del parent.
2. **Connessione**: ogni modulo ha la sua connessione, aggiunta dinamicamente da `TenantServiceProvider::registerDB()` come copia della default; i modelli non
   nominano mai un database hardcoded. Due moduli possono avere lo **stesso nome di tabella su connessioni diverse**: per questo la classe giusta si risolve per
   modulo (punto 3), mai con un ripiego su un altro modulo (restituirebbe righe di un altro ente senza errori).
3. **`getClassName()`**: `Modello::getClassName()` (senza argomenti, senza `static::`) risolve il concreto del **modulo chiamante** mantenendo il basename
   (`Modules\<ModuloChiamante>\Models\<Modello>`), dall'oggetto chiamante nel backtrace; fa `Assert::classExists` e lancia se al modulo manca il modello.
   Guardia: `tests/Unit/Models/ClassResolutionUsesGetClassNameTest.php` (tetto zero, legge il sorgente).
4. **Creatore/aggiornatore**: il trait `Updater` valorizza `created_by`/`updated_by`/`deleted_by` e fornisce `creator()`/`updater()`/`deleter()` verso la classe profilo
   configurata in `XotData` (`getProfileClass()`, chiave `user_id`).
5. **Attributi JSON liberi** (`spatie/laravel-schemaless-attributes`): colonna creata con la macro `$table->schemalessAttributes('extra')` nella migrazione
   (vedi [laraxot-migration-philosophy-summary.md](laraxot-migration-philosophy-summary.md)); nel modello il cast va importato da
   `Spatie\SchemalessAttributes\Casts\SchemalessAttributes` (non dalla classe-valore `Spatie\SchemalessAttributes\SchemalessAttributes`) oppure si usa
   `SchemalessAttributesTrait`. Il nome della colonna e' del modello, non fisso: `meta_data` in `Activity\Models\StoredEvent` (solo cast), `extra` in `User\Models\BaseProfile`
   (cast piu' trait). Si scrive con `->set()` (o `->forget()`) e poi `save()`: senza `save()` non si persiste nulla; per filtrare si usa il path JSON (`where('extra->chiave', $v)`).
   Adatti a metadati e preferenze, non ai dati di business centrali.
6. **Extra polimorfico**: `HasExtraTrait::extra()` e' una `MorphOne` verso `Modules\<ModuloDelModello>\Models\Extra` (classe obbligatoria nel modulo).
7. **Un trait non si ridichiara**: se la classe compone un trait, non riscrive a mano un suo metodo (vince in silenzio quello della classe e si perde il
   comportamento del trait, per esempio `ancestors()`/`descendants()`). Guardie: `tests/Unit/Models/NoMethodShadowsComposedTraitTest.php`,
   `AdjacencyListRelationsNotRedeclaredTest.php`.
8. **Many-to-many**: sempre `belongsToManyX`; per le tabelle condivise riconosciute da nome tabella `tableMorphMany`.
9. Modelli di pacchetti terzi: si estende nel modulo che li usa, mantenendo la base Xot nella catena (es. profilo su `BaseModel`), senza modificare il vendor.
10. **Accessor + gemello**: ogni `get{X}Attribute()` ha sulla stessa classe il gemello `get{X}()`: l'accessor fa cache, coercizione e persistenza, il gemello e' il calcolo
    puro, invocabile e analizzabile da PHPStan. Verifica: `php artisan xot:check-accessor-twins [--module=X] [--fail-on-missing]`. La regola non e' simmetrica: generare un
    accessor per ogni gemello e' dannoso (maschera le relazioni omonime e ignora il valore gia' in DB). `--orphans` elenca il caso opposto, un `get{X}()` senza parametri
    obbligatori dichiarato nel codice del progetto (non nel vendor) per cui `snake(X)` e' una colonna della tabella del modello e `get{X}Attribute()` non esiste: e' un calcolo
    che quel codice non esegue mai, quindi la colonna non viene valorizzata da li'. Il comando **non** cerca i chiamanti: l'elenco e' un segnale da verificare con una ricerca
    dei chiamanti e dei dati reali. Se la colonna e' popolata altrove (batch) il gemello resta come calcolo di riferimento e l'accessor non serve (introdurrebbe un `update()` per
    riga in ogni elenco); se e' sempre vuota, o il valore serve (si collega l'accessor) o non serve (il gemello e' codice morto da togliere), non resta a meta'.

## Guardie

`tests/Unit/Models/` (`XotBaseModelTest`, `BaseModelTest`, `XotBaseModelBusinessLogicTest`, i test sopra) e la regola `xotbase` di `tests/Arch/ArchitectureTest.php`.

## Vedi anche

- [adr/0004-one-model-one-migration.md](decisions-01.md): un modello, una migrazione owner.


---

## Fonte: `docs/note-codice/DTOs/links.md`

https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel




//---- collezioni a mano 
https://blog.programster.org/php-creating-strict-type-arrays      !!!!!!!!!!!!!


https://phpstan.org/r/813cc9a7-19d7-4127-ac1e-8275d38647d2



https://stitcher.io/blog/generics-in-php-1   !!

class Collection<Type> extends ArrayObject
{
    public function offsetGet(mixed $key): Type 
    { /* … */ }
    
    // …
}



---

## Fonte: `docs/note-codice/Jobs/PanelCrud/store.md`

<?php

declare(strict_types=1);

namespace Modules\Xot\Jobs\PanelCrud;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
//----------- Requests ----------
//------------ services ----------
use Illuminate\Support\Str;
use Modules\Cms\Contracts\PanelContract;
use Modules\Xot\Services\ModelService;
use Modules\Cms\Services\PanelService;

/**
 * Class StoreJob.
 */
class StoreJob extends XotBaseJob {
    /**
     * Execute the job.
     */
    public function handle(): PanelContract {
        $row = $this->panel->getRow();
        $this->data = $this->prepareAndValidate($this->data, $this->panel);
        $data = $this->data;

        //---------------------------
        if (! isset($data['lang']) && in_array('lang', $row->getFillable())) {
            $data['lang'] = app()->getLocale();
        }
        if (! isset($data['auth_user_id'])
            && in_array('auth_user_id', $row->getFillable())
            && 'auth_user_id' != $row->getKeyName()) {
            $data['auth_user_id'] = \Auth::id();
        }

        $row = $row->fill($data);

        $row->save();
        $parent = $this->panel->getParent();
        if (is_object($parent)) {
            $parent_row = $parent->getRow();
            $pivot_data = [];
            if (isset($data['pivot'])) {
                $pivot_data = $data['pivot'];
            }
            if (! isset($pivot_data['auth_user_id'])) {
                $pivot_data['auth_user_id'] = \Auth::id();
            }
            try {
                //*
                $types = $this->panel->getName();
                $tmp_rows = $parent_row->$types();
                $tmp = $tmp_rows->save($row, $pivot_data);
                //*/

                /*
                dddx([
                    '$tmp_rows'=>$tmp_rows,   // Illuminate\Database\Eloquent\Relations\BelongsToMany
                    '$this->panel->getRows()'=>$this->panel->getRows(), //Illuminate\Database\Eloquent\Builder
                ]);
                */

                //55  Call to an undefined method Illuminate\Database\Eloquent\Builder::save().
                //$tmp = $this->panel->getRows()->save($row, $pivot_data); //??

                //$tmp = $this->panel->getRows()->create($pivot_data); //??
                /*
                Model
                BelongsToMany
                HasOneOrMany
                */
            } catch (\Exception $e) {
                //message: "Call to undefined method Illuminate\Database\Eloquent\Builder::save()"
                dddx(['e' => $e,
                    'panel' => $this->panel,
                    'methods' => get_class_methods($this->panel->getRows()),
                ]);
                /*
                $this->row = $row;
                $func = 'saveParent'.Str::studly(class_basename($parent_row->$types()));
                $tmp = $this->$func();
                */
            }

            //$tmp=$item->$types()->attach($row->getKey(),$pivot_data);
            //$tmp = $item->$types()->save($row, $pivot_data);
        }

        $this->manageRelationships($row, $data, 'store');
        if (method_exists($this->panel, 'storeCallback')) {
            $row = $this->panel->storeCallback(['row' => $row, 'data' => $data]);
        }
        \Session::flash('status', 'creato ! ['.$row->getKey().']!');

        return $this->panel;
    }

    public function saveParentHasManyDeep(): void {
    }

    /*
    public function saveParentHasManyDeep_OLD() {
        $row = $this->panel->getRow();
        $data = $this->data;
        $types = $this->types;
        $item = $this->item;

        $rows = $item->$types();
        //debug_getter_obj(['obj'=>$rows]);
        //dddx(get_class_methods($rows));
        $fields = [
            'getQualifiedFarKeyName',
            'getFirstKeyName',
            'getQualifiedFirstKeyName',
            'getForeignKeyName',
            'getQualifiedForeignKeyName',
            'getLocalKeyName',
            'getQualifiedLocalKeyName',
            'getSecondLocalKeyName',
            'getBaseQuery',
            'getParent',
            'getRelated',
            //"getRelationExistenceQuery",
            //"getRelationExistenceQueryForSelfRelation",
            //"getRelationExistenceQueryForThroughSelfRelation",
            'getThroughParents',
            'getForeignKeys',
            'getLocalKeys',
            'getQualifiedParentKeyName',
            //"getMorphedModel",
        ];
        $ris = [];
        $ris['row'] = $row;
        $ris['item'] = $item;
        $ris['types'] = $types;
        $ris['data'] = $data;
        foreach ($fields as $field) {
            $ris[$field] = $rows->$field();
        }
        $ris['item_profiles'] = $item->profiles;
        $ris['row_profile'] = $row->profile;
        $profile_c = collect($item->profiles)->where('post_id', $row->profile->post_id)->count();

        if (0 == $profile_c) {
            //dddx($row->profile);
            //$item->profiles()->associate($row->profile); //Illuminate\Database\Eloquent\Relations\MorphToMany::associate()
            //$item->profiles()->syncWithoutDetaching($row->profile);
            $item->profiles()->save($row->profile);
        }

        //"getQualifiedFarKeyName" => "bell_boys.post_id"
        //"getFirstKeyName" => "post_id"
        //"getQualifiedFirstKeyName" => "restaurant_morph.post_id"
        //"getForeignKeyName" => "post_id"
        //"getQualifiedForeignKeyName" => "bell_boys.post_id"
        //"getLocalKeyName" => "post_id"
        //"getQualifiedLocalKeyName" => "restaurants.post_id"
        //"getSecondLocalKeyName" => "post_id"


        //dddx($rows->getParent()); //restaurantMorph
        //dddx($rows->getRelated());//bellboy
        //dddx($rows->getThroughParents());//restaurantMorph , Profile
        //$arr=['bell_boys.auth_user_id'=>$row->auth_user_id];
        //$rows->updateOrCreate($arr);
        //$rows->associate($row); //Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::associate()
        //$rows->save($row); //Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::save()
        //$rows->sync($row);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::sync()
        //$rows->attach($row);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::attach()
        //match??
        //$rows->saveMany([$row]);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::saveMany()
    }

    //end handle
    */

    public function storeRelationshipsPivot(Model $model, string $name, array $data): void {
        /*
        extract($params);
        $types=Str::plural($container);
        //dddx($params);
        //$model->$name()->create($data);
        $k=$model->getKey();
        $res=$item->$types()->update($model,$data);
        //dddx($res);
        */
    }

    public function storeRelationshipsHasOne(Model $model, string $name, array $data): void {
        $rows = $model->$name();
        /*
        $rows = $model->$name();
        $related = $rows->getRelated();
        $related = $related->create($data);
        //Call to undefined method Illuminate\Database\Eloquent\Relations\HasOne::associate()
        // VA SOLO NEL BELONGSTO
        $model->$name()->associate($related);
        */

        $related = $rows->create($data);

        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_local = $rows->getLocalKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_local => $related->$pk_fore];
            $model->update($data1);
        }

        /*
        dddx(
            [
                'model' => $model,
                'name' => $name,
                'data' => $data,
                'rows' => $rows,
                'related' => $related,
            ]
        );

        try {
            //backtrace(true);
            //dddx([$model, $name, $data]);
            $related = $rows->create($data);
        } catch (\Exception $e) {
            //"SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry '1' for key 'PRIMARY' (SQL: insert into `liveuser_users` (`first_name`, `last_name`, `email`, `auth_user_id`, `created_by`, `updated_by`, `updated_at`, `created_at`) values (gfdsfs, fdsfds, fds
            //dddx(['e' => $e->getMessage(), 'data' => $data]);
            $data = collect($data)->only($related->getFillable())->all();
            //dddx($data);

            $related = $rows->update($data);
            //$rows->fill($data);
            //$related = $rows->save();
        }
        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_local = $rows->getLocalKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_local => $related->$pk_fore];
            $model->update($data1);
        }
        */
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsHasMany(Model $model, string $name, array $data): void {
        //$rows = $model->$name();
    }

    /**
     * Undocumented function.
     * array|string|integet $data.
     */
    public function storeRelationshipsBelongsTo(Model $model, string $name, $data): void {
        /*
        dddx([
            'model' => $model,
            'name' => $name,
            'data' => $data,
        ]);
        */
        if (is_string($data) || is_integer($data)) {
            $model->$name()->associate($data);

            return;
        }

        $rows = $model->$name();
        //debug_getter_obj(['obj'=>$rows]);

        //dddx([$rows]);

        //sicchè $rows sarà nel caso di esempio, la relazione BelongsTo region appartenente a Profile
        //in questa relazione salverò dei dati

        //var_dump([$rows->getForeignKeyName() => $data]);

        //dddx([$model, $data, $rows, $rows->getRelated()->find($data)]);

        $associated = $rows->getRelated()->find($data);

        //serve ad associare un modello padre ad un modello figlio, tramite chiave esterna del figlio
        //esempio region_id
        $model->$name()->associate($associated);

        //dopo aver associato bisogna salvà er modello
        $model->save();

        /*$related = $rows->create($data);
        //$model->$name()->save($related); //Call to undefined method Illuminate\Database\Eloquent\Relations\BelongsTo::save()

        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_own = $rows->getOwnerKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_fore => $related->$pk_own];
            $model->update($data1);
        }*/
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsMorphOne(Model $model, string $name, array $data): void {
        if (! isset($data['lang']) /* && in_array('lang', $row->getFillable()) */) {
            $data['lang'] = app()->getLocale();
        }
        if ($model->$name()->exists()) {
            $model->$name()->update($data);
        } else {
            $model->$name()->create($data);
        }
    }

    public function storeRelationshipsMorphToMany(Model $model, string $name, array $data): void {
        //dddx(\Request::all());
        //return ;

        if (! Arr::isAssoc($data)) {
            $data = collect($data)->map(
                function ($item) use ($model, $name) {
                    if (is_numeric($item)) {
                        return $item;
                    }
                    $related = $model->$name()->getRelated();
                    $related_panel = PanelService::make()->get($related);
                    $res = $related_panel->setLabel($item);

                    return $res->getKey().'';
                }
            )->all();
            //dddx($data);
            $model->$name()->sync($data);
        }

        foreach ($data as $k => $v) {
            if (is_array($v)) {
                if (! isset($v['pivot'])) {
                    $v['pivot'] = [];
                }
                if (! isset($v['pivot']['auth_user_id']) && isset($model->auth_user_id)) {
                    $v['pivot']['auth_user_id'] = $model->auth_user_id;
                }
                if (! isset($v['pivot']['auth_user_id']) && \Auth::check()) {
                    $v['pivot']['auth_user_id'] = \Auth::id();
                }
                /*
                * syncWithoutDetaching fa una select a vuoto ma funziona
                *
                **/
                $model->$name()->syncWithoutDetaching([$k => $v['pivot']]);
            } else {
                $res = $model->$name()->syncWithoutDetaching([$v]);
                /*
                $rows1=$model->$name();
                $related=$rows1->getRelated();
                dddx($related);
                //dddx($params);
                */
                //$model->$name()->attach()
                //dddx('semplice assegnazione');
            }
        }
    }

    public function storeRelationshipsHasManyThrough(Model $model, string $name, array $data): void {
        $rows = $model->$name();
        $throughKey = $model->$name()->getRelated()->getKeyName();

        //in realtà sarebbe sufficiente create però proviamo
        if (! empty($data['to'])) {
            $rows->getParent()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $rows->getFirstKeyName() => $this->panel->row->{$rows->getFirstKeyName()}]);

            $rows->getRelated()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $throughKey => $data['to'][0]]);
        } else {
            $rows->getParent()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $rows->getFirstKeyName() => $this->panel->row->{$rows->getFirstKeyName()}]);

            $rows->getRelated()->updateOrCreate([$rows->getForeignKeyName() => '', $throughKey => '']);
        }
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsbelongsToManyX(Model $model, string $name, array $data): void {
    public function storeRelationshipsBelongsToMany(Model $model, string $name, array $data): void {
        if (isset($data['from']) || isset($data['to'])) {
            $this->saveMultiselectTwoSides($model, $name, $data);

            return;
        }
        $model->$name()->syncWithoutDetaching($data);
    }

    /**
     * Undocumented function.
     */
    public function saveMultiselectTwoSides(Model $model, string $name, array $data): void {
        //passo request o direttamente data ?

        $items = $model->$name();
        $related = $items->getRelated();
        //dddx($related);
        $container_obj = $model;
        $container = ModelService::make()->setModel($container_obj)->getPostType();
        //$items_key = $container_obj->getKeyName();
        $items_key = $related->getKeyName();
        //dddx($items_key);//auth_user_id
        $items_0 = $items->get()->pluck($items_key);

        if (! isset($data['to'])) {
            $data['to'] = [];
        }
        $items_1 = collect($data['to']);
        $items_add = $items_1->diff($items_0);
        $items_sub = $items_0->diff($items_1);
        $items->detach($items_sub->all());
        /* da risolvere Column not found: 1054 Unknown column 'related_type' liveuser_area_admin_areas */
        try {
            $items->attach($items_add->all(), ['related_type' => $container]);
        } catch (\Exception $e) {
            $items->attach($items_add->all());
        }
        $status = 'collegati ['.\implode(', ', $items_add->all()).'] scollegati ['.\implode(', ', $items_sub->all()).']';
        \Session::flash('status', $status);
    }
}//end storeJob


---

## Fonte: `docs/note-codice/Jobs/links.md`

https://stackoverflow.com/questions/28623001/how-to-keep-laravel-queue-system-running-on-server/45582479
https://gist.github.com/BenCavens/810758e74718a981c4cd2d2cf532407e

App\Console\Kerner.php

$schedule->command('queue:restart')->everyFiveMinutes();
$schedule->command('queue:work --daemon')->everyMinute()->withoutOverlapping();


protected function osProcessIsRunning($needle)
    {
        // get process status. the "-ww"-option is important to get the full output!
        exec('ps aux -ww', $process_status);

        // search $needle in process status
        $result = array_filter($process_status, function($var) use ($needle) {
            return strpos($var, $needle);
        });

        // if the result is not empty, the needle exists in running processes
        if (!empty($result)) {
            return true;
        }
        return false;
    }



https://github.com/orobogenius/sansdaemon



namespace App\Providers;

use App\System\Queue\Console\DatabaseQueueMonitorCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class QueueServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Queue::failing(function (JobFailed $event) {
            report($event);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                DatabaseQueueMonitorCommand::class,
            ]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping(10);
            $schedule->command('queue:restart')->hourly();
            $schedule->command('queue:db-monitor')->everyTenMinutes();
        });
    }

    public function register()
    {
        //
    }
}



https://papertank.com/blog/903/setup-laravel-queue-on-shared-hosting/



https://github.com/spatie/laravel-cronless-schedule



//---- per limitare utilizzo 
https://github.com/spatie/laravel-rate-limited-job-middleware



---

## Fonte: `docs/note-codice/README.md`

---
qmd: "xot note codice readme md"
title: "Note di codice — Xot"
document_type: index
category: documentation
module: Xot
status: active
updated_at: '2026-11-12'
---

# Note di codice

Appunti che stavano dentro `app/`, spostati qui il 2026-11-12
([module_<nome progetto>_fila5#64](https://github.com/laraxot/module_<nome progetto>_fila5/issues/64)).

## Perche' si sono spostati

In `app/` sta solo codice che gira. Questi file erano note utili — in gran
parte raccolte di link di riferimento messe accanto alla classe che
riguardavano — ma in un posto dove nessuno le cerca: chi guarda nei `docs/`
non le trovava, e chi legge `app/` le trovava senza cercarle.

Il nome di ogni file dice da quale cartella di `app/` viene, cosi' il legame
col codice non si perde: `console-commands-links.md` stava in
`app/Console/Commands/links.md`.

## Non sono stati cancellati

Perche' non erano spazzatura. Dentro ci sono link a documentazione e ad
articoli che qualcuno ha raccolto lavorando su quelle classi. Tre file senza
contenuto — due vuoti e un indice auto-generato di una cartella vuota — sono
stati cancellati; questi no.

## Se aggiungi una nota nuova

Va qui, non accanto alla classe. Se serve che chi legge il codice la trovi,
basta un `@see` nel docblock.

## Aggiunta del 2026-12-01

Altri file spostati qui da `app/` ([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
quando il job `guard` ha girato per la prima volta e ne ha contati 49 in sette moduli.
Quelli che erano coppie maiuscolo/minuscolo identiche sono stati ridotti a uno; i gemelli
divergenti portano il suffisso `.variante-minuscola` e **sono mutilati** — vanno letti per
intero prima di fidarsene.


---

## Fonte: `docs/note-codice/Services/cacheservice.md`

https://tasb00429.medium.com/laravel-%E4%BD%BF%E7%94%A8-http-cache-etag-if-none-match-%E8%88%87-redis-%E6%87%89%E7%94%A8-9cd89a21b4fa

---

## Fonte: `docs/note-codice/cacheservice.md`

---
title: "Segnalibro: cache HTTP con ETag e Redis"
type: archive
tags: [archivio, cache, http, redis]
created: 2026-11-20
updated: 2026-11-20
qmd: "segnalibro cache HTTP ETag If-None-Match Redis Laravel"
issues: [247]
discussions: []
---

# Segnalibro: cache HTTP con ETag e Redis

Questo file stava in `Modules/Xot/app/Services/`, cioe' in una cartella di
codice, dove un `.md` non ha niente da fare — ed era il solo motivo per cui
quella cartella sopravviveva alla cancellazione delle classi
(base_quaeris_fila5#247).

Il contenuto era, ed e', un solo URL senza una riga di testo attorno:

<https://tasb00429.medium.com/laravel-%E4%BD%BF%E7%94%A8-http-cache-etag-if-none-match-%E8%88%87-redis-%E6%87%89%E7%94%A8-9cd89a21b4fa>

Un articolo (in cinese) sull'uso di `ETag` / `If-None-Match` con Redis in
Laravel. Nessuna classe `CacheService` esiste in questo repository: il nome del
file non descrive niente che ci sia. E' quindi un segnalibro di qualcuno, tenuto
qui invece di essere cancellato perche' costa niente e un link perso non si
recupera.

Chi vuole farne qualcosa: la cache HTTP condizionale non e' implementata da
nessuna parte nel progetto, quindi questo e' un'idea aperta, non una descrizione
di come funzionano le cose.


---

## Fonte: `docs/note-codice/note-su-dto-e-generics.md`

---
title: "Note su DTO, action e generics in PHP"
type: archive
tags: [archivio, dto, spatie-data, generics, phpstan]
created: 2026-11-20
updated: 2026-11-20
qmd: "note DTO data transfer object action generics PHP collezioni tipizzate"
issues: [247]
discussions: []
---

# Note su DTO, action e generics in PHP

Stava in `Modules/Xot/app/DTOs/links.md`, in una cartella di codice, ed era il
solo motivo per cui `app/DTOs/` esisteva — una cartella che la regola vuole
chiamata `Datas/` (base_quaeris_fila5#247).

Link e frammenti sul tema delle collezioni tipizzate a mano e dei generics, da
prima che il progetto adottasse `spatie/laravel-data`. Materiale di studio, non
documentazione di come funzionano le cose qui.

---

https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel




//---- collezioni a mano 
https://blog.programster.org/php-creating-strict-type-arrays      !!!!!!!!!!!!!


https://phpstan.org/r/813cc9a7-19d7-4127-ac1e-8275d38647d2



https://stitcher.io/blog/generics-in-php-1   !!

class Collection<Type> extends ArrayObject
{
    public function offsetGet(mixed $key): Type 
    { /* … */ }
    
    // …
}



---

## Fonte: `docs/note-codice/note-sui-worker-di-coda.md`

---
title: "Note sui worker di coda"
type: archive
tags: [archivio, queue, worker, supervisor]
created: 2026-11-20
updated: 2026-11-20
qmd: "note worker coda queue restart daemon supervisor processo vivo"
issues: [247]
discussions: []
---

# Note sui worker di coda

Stava in `Modules/Xot/app/Jobs/links.md`, cioe' in una cartella di codice, dove
un `.md` non ha niente da fare — ed era uno dei due file per cui quella cartella
sopravviveva alla regola che vieta `app/Jobs/` (base_quaeris_fila5#247).

Sono appunti di qualcuno su come tenere in piedi un worker di coda: link, due
righe di `$schedule->command(...)` e uno `osProcessIsRunning()` che cerca il
processo in `ps aux`. Non descrivono come funzionano le cose in questo progetto,
sono materiale di studio. Tenuti perche' costano niente e un link perso non si
recupera.

Da leggere con cautela: `App\Console\Kerner.php` nel testo e' un errore di
battitura per `Kernel.php`, e `queue:work --daemon` e' un'opzione rimossa da
Laravel 5.3 — il comando oggi e' `queue:work` e basta.

---

https://stackoverflow.com/questions/28623001/how-to-keep-laravel-queue-system-running-on-server/45582479
https://gist.github.com/BenCavens/810758e74718a981c4cd2d2cf532407e

App\Console\Kerner.php

$schedule->command('queue:restart')->everyFiveMinutes();
$schedule->command('queue:work --daemon')->everyMinute()->withoutOverlapping();


protected function osProcessIsRunning($needle)
    {
        // get process status. the "-ww"-option is important to get the full output!
        exec('ps aux -ww', $process_status);

        // search $needle in process status
        $result = array_filter($process_status, function($var) use ($needle) {
            return strpos($var, $needle);
        });

        // if the result is not empty, the needle exists in running processes
        if (!empty($result)) {
            return true;
        }
        return false;
    }



https://github.com/orobogenius/sansdaemon



namespace App\Providers;

use App\System\Queue\Console\DatabaseQueueMonitorCommand;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class QueueServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Queue::failing(function (JobFailed $event) {
            report($event);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                DatabaseQueueMonitorCommand::class,
            ]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping(10);
            $schedule->command('queue:restart')->hourly();
            $schedule->command('queue:db-monitor')->everyTenMinutes();
        });
    }

    public function register()
    {
        //
    }
}



https://papertank.com/blog/903/setup-laravel-queue-on-shared-hosting/



https://github.com/spatie/laravel-cronless-schedule



//---- per limitare utilizzo 
https://github.com/spatie/laravel-rate-limited-job-middleware



---

## Fonte: `docs/parcheggio/README.md`

---
qmd: "xot parcheggio readme md"
title: "File parcheggiati — Xot"
document_type: index
category: documentation
module: Xot
status: active
updated_at: '2026-11-18'
---

# File parcheggiati

File `.wip` spostati qui da `app/` il 2026-11-12
([module_quaeris_fila5#61](https://github.com/laraxot/module_quaeris_fila5/issues/61)).

## Perche' non stavano in `app/`

In `app/` sta solo codice che gira. Un `.wip` accanto al file vivo e' ambiguo
per chi legge: due versioni affiancate, e la piu' piccola sembra la "nuova".
E' esattamente il guasto di
[#30](https://github.com/laraxot/module_quaeris_fila5/issues/30), dove un
`XotBaseManageRelatedRecords.php.wip` con la classe ridotta a un guscio ha
fatto credere per mesi che le azioni di riga fossero state tolte di proposito.

## Perche' non sono stati cancellati

Perche' **non sono residui di un salvataggio**: ognuno contiene righe che nella
versione viva non ci sono. Cancellarli butterebbe lavoro scritto da qualcuno.

| File | Righe che il vivo non ha | Cosa c'e' dentro |
|---|---|---|
| `SecurityMiddleware.php.wip` | **135** | `validateInputs()`, `enhanceCSRFProtection()`, e un'eccezione per le rotte Debugbar in locale, cosi' gli header di sicurezza non rompono la toolbar. Vedi la nota sotto |
| `PerformanceMonitoringMiddleware.php.wip` | 56 | Rilevazione delle richieste lente con soglia |
| `FilamentMemoryMonitorMiddleware.php.wip` | 3 | Differenze minime: il vivo e' piu' avanti |

## Nota sul `SecurityMiddleware`

Le 135 righe parcheggiate non sono bozze incomplete: sono due controlli
(validazione degli input e irrobustimento CSRF) che oggi **non girano**. Non le
ho attivate perche' un middleware di sicurezza che valida gli input puo'
rifiutare richieste legittime, e la suite non gira
([#62](https://github.com/laraxot/module_quaeris_fila5/issues/62)): si attiva
con i test verdi e un giro di prova, non di sfuggita.

Il `FilamentMemoryMonitorMiddleware` e' legato a
[#45](https://github.com/laraxot/module_quaeris_fila5/issues/45), il boot che
consuma ~125MB: la versione viva c'e' gia' ed e' piu' avanti di questa.

## Se riprendi uno di questi

Confronta col file vivo prima di copiare: `diff docs/parcheggio/<file> app/<percorso>/<file senza .wip>`.
Quando il lavoro e' finito, cancella il `.wip` — non lasciarlo accanto al vivo.

---

## Aggiunti il 2026-11-18 — estensioni finte sotto `app/`

I file qui sopra sono `.wip`. Il 2026-11-18 ne sono arrivati altri con
estensioni diverse — `.up`, `.test`, `.disabled`, `.boh`, `.to_migra` — trovati
cercando **tutte** le estensioni finte sotto `app/`, non solo `.wip`: erano 64
in dodici moduli. Un'estensione finta non tiene un file fuori dal codice, lo
rende invisibile a chi cerca e vivo per chi lo trova.

Per questi il percorso dentro `parcheggio/` e' quello d'origine, quindi si sa
sempre da dove venivano.

| File (percorso d'origine sotto `app/`) | Byte |
|---|---|
| `app/Console/Commands/DatabaseSchemaExporterCommand.to_migra` | 10832 |
| `app/Console/Commands/GenerateDbDocumentationCommand.to_migra` | 11711 |

`DatabaseSchemaExporterCommand` e `GenerateDbDocumentationCommand` stanno
**identici anche in DbForge**: l'unica differenza fra le due copie e' la riga
del namespace.

```
< namespace Modules\DbForge\Console\Commands;
> namespace Modules\Xot\Console\Commands;
```

Il nome dice "da migrare": qualcuno stava spostandoli da un modulo all'altro e
si e' fermato a meta', lasciando due copie parcheggiate e **nessuna viva**. Se
si riprendono, la casa giusta e' DbForge — e' il modulo per gli strumenti sul
database — e questa copia va cancellata, non tenuta come riserva.

**Questi non sono stati esaminati riga per riga**, a differenza dei `.wip` qui
sopra: sono stati spostati, non giudicati. Prima di copiarne uno nel codice
vivo, confrontalo con quello che c'e' adesso.


## Aggiunta del 2026-12-01

Altri file spostati qui da `app/` ([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
quando il job `guard` ha girato per la prima volta e ne ha contati 49 in sette moduli.
Quelli che erano coppie maiuscolo/minuscolo identiche sono stati ridotti a uno; i gemelli
divergenti portano il suffisso `.variante-minuscola` e **sono mutilati** — vanno letti per
intero prima di fidarsene.


---

## Fonte: `docs/parcheggio/panelcrud-store-job-storico.md`

---
title: "StoreJob di PanelCrud, implementazione storica"
type: archive
tags: [archivio, panelcrud, job, storico, codice-morto]
created: 2026-11-20
updated: 2026-11-20
qmd: "StoreJob PanelCrud storico salvataggio pannello codice morto XotBaseJob"
issues: [247]
discussions: []
---

# StoreJob di PanelCrud, implementazione storica

Stava in `Modules/Xot/app/Jobs/PanelCrud/store.md`: 428 righe di **PHP**, non di
markdown. La classe era stata rinominata `.md` perche' con quell'estensione
l'autoload non la carica — un modo di parcheggiare codice senza cancellarlo.

Non si carica nemmeno volendo, e si vede dalle sue dipendenze:

- `extends XotBaseJob` — quella classe **non esiste** in questo repository
  (`find Modules -name XotBaseJob.php` non trova niente);
- `use Modules\Cms\Contracts\PanelContract` — non esiste; `PanelContract` vive in
  `Modules\Xot\Contracts`, altro namespace;
- `use Modules\Xot\Services\ModelService` e `Modules\Cms\Services\PanelService` —
  entrambi cancellati, erano classi in un namespace `Services` che la regola
  vieta.

Quindi e' documentazione di come funzionava il salvataggio di un pannello, non
codice riattivabile. Tenuto per quello: chi rifa' quel pezzo qui trova cosa
faceva. Chi cerca invece codice vivo guardi in `Modules/Xot/app/Actions/`.

---

<?php

declare(strict_types=1);

namespace Modules\Xot\Jobs\PanelCrud;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
//----------- Requests ----------
//------------ services ----------
use Illuminate\Support\Str;
use Modules\Cms\Contracts\PanelContract;
use Modules\Xot\Services\ModelService;
use Modules\Cms\Services\PanelService;

/**
 * Class StoreJob.
 */
class StoreJob extends XotBaseJob {
    /**
     * Execute the job.
     */
    public function handle(): PanelContract {
        $row = $this->panel->getRow();
        $this->data = $this->prepareAndValidate($this->data, $this->panel);
        $data = $this->data;

        //---------------------------
        if (! isset($data['lang']) && in_array('lang', $row->getFillable())) {
            $data['lang'] = app()->getLocale();
        }
        if (! isset($data['auth_user_id'])
            && in_array('auth_user_id', $row->getFillable())
            && 'auth_user_id' != $row->getKeyName()) {
            $data['auth_user_id'] = \Auth::id();
        }

        $row = $row->fill($data);

        $row->save();
        $parent = $this->panel->getParent();
        if (is_object($parent)) {
            $parent_row = $parent->getRow();
            $pivot_data = [];
            if (isset($data['pivot'])) {
                $pivot_data = $data['pivot'];
            }
            if (! isset($pivot_data['auth_user_id'])) {
                $pivot_data['auth_user_id'] = \Auth::id();
            }
            try {
                //*
                $types = $this->panel->getName();
                $tmp_rows = $parent_row->$types();
                $tmp = $tmp_rows->save($row, $pivot_data);
                //*/

                /*
                dddx([
                    '$tmp_rows'=>$tmp_rows,   // Illuminate\Database\Eloquent\Relations\BelongsToMany
                    '$this->panel->getRows()'=>$this->panel->getRows(), //Illuminate\Database\Eloquent\Builder
                ]);
                */

                //55  Call to an undefined method Illuminate\Database\Eloquent\Builder::save().
                //$tmp = $this->panel->getRows()->save($row, $pivot_data); //??

                //$tmp = $this->panel->getRows()->create($pivot_data); //??
                /*
                Model
                BelongsToMany
                HasOneOrMany
                */
            } catch (\Exception $e) {
                //message: "Call to undefined method Illuminate\Database\Eloquent\Builder::save()"
                dddx(['e' => $e,
                    'panel' => $this->panel,
                    'methods' => get_class_methods($this->panel->getRows()),
                ]);
                /*
                $this->row = $row;
                $func = 'saveParent'.Str::studly(class_basename($parent_row->$types()));
                $tmp = $this->$func();
                */
            }

            //$tmp=$item->$types()->attach($row->getKey(),$pivot_data);
            //$tmp = $item->$types()->save($row, $pivot_data);
        }

        $this->manageRelationships($row, $data, 'store');
        if (method_exists($this->panel, 'storeCallback')) {
            $row = $this->panel->storeCallback(['row' => $row, 'data' => $data]);
        }
        \Session::flash('status', 'creato ! ['.$row->getKey().']!');

        return $this->panel;
    }

    public function saveParentHasManyDeep(): void {
    }

    /*
    public function saveParentHasManyDeep_OLD() {
        $row = $this->panel->getRow();
        $data = $this->data;
        $types = $this->types;
        $item = $this->item;

        $rows = $item->$types();
        //debug_getter_obj(['obj'=>$rows]);
        //dddx(get_class_methods($rows));
        $fields = [
            'getQualifiedFarKeyName',
            'getFirstKeyName',
            'getQualifiedFirstKeyName',
            'getForeignKeyName',
            'getQualifiedForeignKeyName',
            'getLocalKeyName',
            'getQualifiedLocalKeyName',
            'getSecondLocalKeyName',
            'getBaseQuery',
            'getParent',
            'getRelated',
            //"getRelationExistenceQuery",
            //"getRelationExistenceQueryForSelfRelation",
            //"getRelationExistenceQueryForThroughSelfRelation",
            'getThroughParents',
            'getForeignKeys',
            'getLocalKeys',
            'getQualifiedParentKeyName',
            //"getMorphedModel",
        ];
        $ris = [];
        $ris['row'] = $row;
        $ris['item'] = $item;
        $ris['types'] = $types;
        $ris['data'] = $data;
        foreach ($fields as $field) {
            $ris[$field] = $rows->$field();
        }
        $ris['item_profiles'] = $item->profiles;
        $ris['row_profile'] = $row->profile;
        $profile_c = collect($item->profiles)->where('post_id', $row->profile->post_id)->count();

        if (0 == $profile_c) {
            //dddx($row->profile);
            //$item->profiles()->associate($row->profile); //Illuminate\Database\Eloquent\Relations\MorphToMany::associate()
            //$item->profiles()->syncWithoutDetaching($row->profile);
            $item->profiles()->save($row->profile);
        }

        //"getQualifiedFarKeyName" => "bell_boys.post_id"
        //"getFirstKeyName" => "post_id"
        //"getQualifiedFirstKeyName" => "restaurant_morph.post_id"
        //"getForeignKeyName" => "post_id"
        //"getQualifiedForeignKeyName" => "bell_boys.post_id"
        //"getLocalKeyName" => "post_id"
        //"getQualifiedLocalKeyName" => "restaurants.post_id"
        //"getSecondLocalKeyName" => "post_id"


        //dddx($rows->getParent()); //restaurantMorph
        //dddx($rows->getRelated());//bellboy
        //dddx($rows->getThroughParents());//restaurantMorph , Profile
        //$arr=['bell_boys.auth_user_id'=>$row->auth_user_id];
        //$rows->updateOrCreate($arr);
        //$rows->associate($row); //Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::associate()
        //$rows->save($row); //Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::save()
        //$rows->sync($row);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::sync()
        //$rows->attach($row);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::attach()
        //match??
        //$rows->saveMany([$row]);//Call to undefined method Staudenmeir\EloquentHasManyDeep\HasManyDeep::saveMany()
    }

    //end handle
    */

    public function storeRelationshipsPivot(Model $model, string $name, array $data): void {
        /*
        extract($params);
        $types=Str::plural($container);
        //dddx($params);
        //$model->$name()->create($data);
        $k=$model->getKey();
        $res=$item->$types()->update($model,$data);
        //dddx($res);
        */
    }

    public function storeRelationshipsHasOne(Model $model, string $name, array $data): void {
        $rows = $model->$name();
        /*
        $rows = $model->$name();
        $related = $rows->getRelated();
        $related = $related->create($data);
        //Call to undefined method Illuminate\Database\Eloquent\Relations\HasOne::associate()
        // VA SOLO NEL BELONGSTO
        $model->$name()->associate($related);
        */

        $related = $rows->create($data);

        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_local = $rows->getLocalKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_local => $related->$pk_fore];
            $model->update($data1);
        }

        /*
        dddx(
            [
                'model' => $model,
                'name' => $name,
                'data' => $data,
                'rows' => $rows,
                'related' => $related,
            ]
        );

        try {
            //backtrace(true);
            //dddx([$model, $name, $data]);
            $related = $rows->create($data);
        } catch (\Exception $e) {
            //"SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry '1' for key 'PRIMARY' (SQL: insert into `liveuser_users` (`first_name`, `last_name`, `email`, `auth_user_id`, `created_by`, `updated_by`, `updated_at`, `created_at`) values (gfdsfs, fdsfds, fds
            //dddx(['e' => $e->getMessage(), 'data' => $data]);
            $data = collect($data)->only($related->getFillable())->all();
            //dddx($data);

            $related = $rows->update($data);
            //$rows->fill($data);
            //$related = $rows->save();
        }
        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_local = $rows->getLocalKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_local => $related->$pk_fore];
            $model->update($data1);
        }
        */
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsHasMany(Model $model, string $name, array $data): void {
        //$rows = $model->$name();
    }

    /**
     * Undocumented function.
     * array|string|integet $data.
     */
    public function storeRelationshipsBelongsTo(Model $model, string $name, $data): void {
        /*
        dddx([
            'model' => $model,
            'name' => $name,
            'data' => $data,
        ]);
        */
        if (is_string($data) || is_integer($data)) {
            $model->$name()->associate($data);

            return;
        }

        $rows = $model->$name();
        //debug_getter_obj(['obj'=>$rows]);

        //dddx([$rows]);

        //sicchè $rows sarà nel caso di esempio, la relazione BelongsTo region appartenente a Profile
        //in questa relazione salverò dei dati

        //var_dump([$rows->getForeignKeyName() => $data]);

        //dddx([$model, $data, $rows, $rows->getRelated()->find($data)]);

        $associated = $rows->getRelated()->find($data);

        //serve ad associare un modello padre ad un modello figlio, tramite chiave esterna del figlio
        //esempio region_id
        $model->$name()->associate($associated);

        //dopo aver associato bisogna salvà er modello
        $model->save();

        /*$related = $rows->create($data);
        //$model->$name()->save($related); //Call to undefined method Illuminate\Database\Eloquent\Relations\BelongsTo::save()

        if (! $model->$name()->exists()) {//collegamento non riuscito
            $pk_own = $rows->getOwnerKeyName();
            $pk_fore = $rows->getForeignKeyName();
            $data1 = [(string) $pk_fore => $related->$pk_own];
            $model->update($data1);
        }*/
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsMorphOne(Model $model, string $name, array $data): void {
        if (! isset($data['lang']) /* && in_array('lang', $row->getFillable()) */) {
            $data['lang'] = app()->getLocale();
        }
        if ($model->$name()->exists()) {
            $model->$name()->update($data);
        } else {
            $model->$name()->create($data);
        }
    }

    public function storeRelationshipsMorphToMany(Model $model, string $name, array $data): void {
        //dddx(\Request::all());
        //return ;

        if (! Arr::isAssoc($data)) {
            $data = collect($data)->map(
                function ($item) use ($model, $name) {
                    if (is_numeric($item)) {
                        return $item;
                    }
                    $related = $model->$name()->getRelated();
                    $related_panel = PanelService::make()->get($related);
                    $res = $related_panel->setLabel($item);

                    return $res->getKey().'';
                }
            )->all();
            //dddx($data);
            $model->$name()->sync($data);
        }

        foreach ($data as $k => $v) {
            if (is_array($v)) {
                if (! isset($v['pivot'])) {
                    $v['pivot'] = [];
                }
                if (! isset($v['pivot']['auth_user_id']) && isset($model->auth_user_id)) {
                    $v['pivot']['auth_user_id'] = $model->auth_user_id;
                }
                if (! isset($v['pivot']['auth_user_id']) && \Auth::check()) {
                    $v['pivot']['auth_user_id'] = \Auth::id();
                }
                /*
                * syncWithoutDetaching fa una select a vuoto ma funziona
                *
                **/
                $model->$name()->syncWithoutDetaching([$k => $v['pivot']]);
            } else {
                $res = $model->$name()->syncWithoutDetaching([$v]);
                /*
                $rows1=$model->$name();
                $related=$rows1->getRelated();
                dddx($related);
                //dddx($params);
                */
                //$model->$name()->attach()
                //dddx('semplice assegnazione');
            }
        }
    }

    public function storeRelationshipsHasManyThrough(Model $model, string $name, array $data): void {
        $rows = $model->$name();
        $throughKey = $model->$name()->getRelated()->getKeyName();

        //in realtà sarebbe sufficiente create però proviamo
        if (! empty($data['to'])) {
            $rows->getParent()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $rows->getFirstKeyName() => $this->panel->row->{$rows->getFirstKeyName()}]);

            $rows->getRelated()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $throughKey => $data['to'][0]]);
        } else {
            $rows->getParent()->updateOrCreate([$rows->getForeignKeyName() => $this->panel->row->{$rows->getFirstKeyName()}, $rows->getFirstKeyName() => $this->panel->row->{$rows->getFirstKeyName()}]);

            $rows->getRelated()->updateOrCreate([$rows->getForeignKeyName() => '', $throughKey => '']);
        }
    }

    /**
     * Undocumented function.
     */
    public function storeRelationshipsbelongsToManyX(Model $model, string $name, array $data): void {
    public function storeRelationshipsBelongsToMany(Model $model, string $name, array $data): void {
        if (isset($data['from']) || isset($data['to'])) {
            $this->saveMultiselectTwoSides($model, $name, $data);

            return;
        }
        $model->$name()->syncWithoutDetaching($data);
    }

    /**
     * Undocumented function.
     */
    public function saveMultiselectTwoSides(Model $model, string $name, array $data): void {
        //passo request o direttamente data ?

        $items = $model->$name();
        $related = $items->getRelated();
        //dddx($related);
        $container_obj = $model;
        $container = ModelService::make()->setModel($container_obj)->getPostType();
        //$items_key = $container_obj->getKeyName();
        $items_key = $related->getKeyName();
        //dddx($items_key);//auth_user_id
        $items_0 = $items->get()->pluck($items_key);

        if (! isset($data['to'])) {
            $data['to'] = [];
        }
        $items_1 = collect($data['to']);
        $items_add = $items_1->diff($items_0);
        $items_sub = $items_0->diff($items_1);
        $items->detach($items_sub->all());
        /* da risolvere Column not found: 1054 Unknown column 'related_type' liveuser_area_admin_areas */
        try {
            $items->attach($items_add->all(), ['related_type' => $container]);
        } catch (\Exception $e) {
            $items->attach($items_add->all());
        }
        $status = 'collegati ['.\implode(', ', $items_add->all()).'] scollegati ['.\implode(', ', $items_sub->all()).']';
        \Session::flash('status', $status);
    }
}//end storeJob


---

## Fonte: `docs/plans/support-to-queueable-actions.md`

---
title: "Support to Queueable Actions"
type: note
status: in-progress
updated: 2026-11-20

status: draft
updated: 2026-10-22
tags: [docs, xot, plans]
qmd: "support to queueable actions xot"
---
# Support to Queueable Actions

## Intent

`app/Support` mixed registries, schema probes, formatters, adapters and domain
operations under a name that does not describe their lifecycle. The migration
assigns each responsibility to its owning module and exposes executable use
cases through Spatie Queueable Actions.

## Rules

- No directory named `Support` remains anywhere below a production module
  `app/` root. Test fixtures may use `tests/Support` because those helpers are
  test infrastructure, not application behavior.
- Actions live under the owning module's `app/Actions` namespace and expose a
  typed `execute()` method.
- Existing domain APIs are preserved through the already-canonical Actions;
  callers and tests are migrated together, without compatibility classes in
  `Support`.
- Pure multi-operation contracts and infrastructure adapters remain adapters or
  contracts when they are not use cases; they are not forced into a fake queue.
- No `Support` namespace is retained under production `app`; technical code is
  named by its role (`Adapters`, `Infrastructure`, `Contracts`) and executable
  behavior is exposed by an Action.
- A class is not made queueable merely because it was previously placed in a
  Support folder. Queueability belongs to an application use case; framework
  builders and pure infrastructure keep their native role in a semantic
  namespace.
- Seeder fixtures are named by their purpose (`Database/Seeders/Demo`), so
  deterministic demo data remains explicit without pretending it is an
  asynchronous application use case.
- The migration must preserve localization, nullable behavior, serialization,
  and Filament panel configuration.

## Work sequence

1. Inventory each Support class and all callers.
2. Reuse existing Actions where an equivalent already exists.
3. Convert only the remaining executable responsibility to a typed Action.
4. Migrate imports, tests and module documentation.
5. Prove no Support directories or namespaces remain, then run PHPStan and
   focused tests.

## Verification gates

```bash
find laravel/Modules -type d -path '*/app/*/Support' -o -type d -path '*/app/Support'
rg -n '^(namespace|use) (Modules|Themes|App)\\[^;]*\\Support([\\; ]|\\\\)' laravel/Modules laravel/Themes
cd laravel && ./vendor/bin/phpstan analyse Modules --memory-limit=1G
```

The first two commands must return no active application references. Runtime
tests remain subject to the configured test database and are reported as
unverified if that external dependency is unavailable.


## Status 2026-10-22

Production `app/Support` = **0**. Faux-Action cleanup: Geo config → `Infrastructure\Config`;
AI registry → `Adapters`; Blog ArticleDelegates morto rimosso. Ratchet: `NoServicesTest`.
Process: `docs/second-brain/process/no-app-support-queueable-actions.md`.

## Status 2026-11-20: erano tornate

Lo stato del 2026-10-22 diceva «Production `app/Support` = 0». Il 2026-11-20 le
cartelle erano **sei**, con 11 file, e `NoServicesTest` rosso su entrambe le
asserzioni che le sorvegliano. Stesso fenomeno dei `Services` cancellati lo
stesso giorno (base_quaeris_fila5#247): i moduli sono repo separati e il pull le
riporta.

Le classi erano nove (gli altri due dei file che `NoServicesTest` elencava —
`TenantScope.php` e `InteractsWithTenant.php` — **usavano** quel namespace senza
starci dentro). Otto delle nove non avevano chiamanti di produzione, e per
ognuna esisteva il successore o la copia canonica.

| file | esito |
|---|---|
| `AI/app/Support/AiJsonResponseDecoder` | terza copia del decoder; canonica `Actions/AiJsonResponseDecoderAction` |
| `AI/app/Support/PredictionDraftFallbackTemplates` | canonica `Actions/PredictionDraftFallbackTemplatesAction` |
| `AI/app/Support/ScalarCaster` | zero riferimenti, in nessuna forma |
| `AI/app/Actions/Support/MakeAIRequestAction` | gemello morto del vivo in `Actions/`: `handle()` oltre `execute()`, `sleep()` nudo |
| `AI/app/Actions/Support/RequestChatCompletionAction` | zero riferimenti; `sleep()` nudo anche dopo l'ultimo tentativo |
| `Geo/app/Support/GeoMapDataset` | zero riferimenti |
| `Geo/app/Actions/Geo/Support/GeoMapDatasetAction` | zero riferimenti |
| `Geo/app/Filament/Forms/Components/Support/CoordinatePickerHelpers` | copia rimasta indietro: il vivo e' in `Components/`, che `XotBaseCoordinateField` risolve **senza `use`** perche' e' nel proprio namespace |

La nona era viva: `User/app/Support/AuthenticatedTenantKey`, chiamata da
`Models\Scopes\TenantScope:32` e da `Models\Traits\InteractsWithTenant:54`,
quindi nel percorso di ogni query sui modelli con tenancy.

**Non** e' diventato una Action, seguendo la regola scritta qui sopra: non e' un
caso d'uso, e' un risolutore sincrono dentro uno scope Eloquent, e renderlo
accodabile aggiungerebbe una risoluzione dal container a ogni query. E' andato in
`User/app/Infrastructure/Tenant/`, sul precedente di
`Geo/app/Infrastructure/Config` citato nello stato di ottobre.

Nel passaggio e' emerso che il suo docblock descriveva **un altro progetto**:
elencava «cameriere, cassa, cucina, bar, HACCP» e parlava di «ristorante», in un
progetto di sondaggi. Il modulo e' condiviso e si era portato dietro il dominio
di chi l'aveva scritto per primo. Il codice e' generico (prende il primo tenant),
la descrizione no: riscritta in termini di organizzazione, con la nota che quel
`first()` diventa un bug silenzioso il giorno in cui un utente appartiene a due.

Esito: `NoServicesTest` **8 asserzioni su 8 verdi**, da 6 rosse della mattina.
`phpstan analyse`: `[OK] No errors`.

Il cancello di verifica di questo piano, rimisurato:

```
find laravel/Modules/*/app laravel/Themes -type d -name Support     (vuoto)
```


---

## Fonte: `docs/procedura-dispositivo-perso-mfa.md`

---
title: "Procedura dispositivo perso — riattivazione MFA"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/118
status: draft
date: 2026-12-11
---

# Procedura dispositivo perso (MFA)

REQ-02 (module_quaeris_fila5#118): l'MFA obbligatoria richiede una procedura scritta per
l'utente che perde il dispositivo. Senza, l'utente resta bloccato fuori dalla piattaforma.

## Quando si applica

- Telefono perso/rubato/sostituito senza migrazione dell'app di autenticazione
- App di autenticazione cancellata/disinstallata
- Codici di recupero esauriti e dispositivo non disponibile

## Procedura

### 1. Segnalazione (fuori banda)

L'utente contatta il supporto tramite un canale **diverso dalla piattaforma**:
- Email di supporto registrata
- Telefono del gestore convenzionato

L'utente NON deve poter riattivare l'MFA da solo senza verifica: un attaccante con la
password non deve poter sbloccare il secondo fattore.

### 2. Verifica identità

Il supporto verifica:
1. Email e telefono registrati sul profilo utente
2. Una domanda di conoscenza (gestore di appartenenza, ruolo)
3. Prova di possesso della casella email aziendale (link di conferma a `users.email`)

Se la verifica fallisce → **non procedere**. Escalation al responsabile piattaforma.

### 3. Reset MFA

Un amministratore con accesso al pannello admin:
1. Disabilita temporaneamente l'MFA per l'utente
   - Filament: `multiFactorAuthentication(..., isRequired: false)` per il panel, oppure
   - Reset diretto del provider state per l'utente (vendor Filament: `AppAuthentication` state)
2. L'utente accede con password + eventuale OTP email (ADR Xot 0049)
3. Banner/pagina profilo mostra "MFA non attiva" con descrizione obbligatoria

### 4. Ri-iscrizione

L'utente, da pagina profilo (`User\EditProfile`):
1. Sezione MFA → "Abilita app di autenticazione"
2. Scansiona QR + salva codici di recupero fuori dal dispositivo
3. Conferma con un codice OTP dal nuovo dispositivo

### 5. Registrazione

Annotare nel registro di supporto:
- Data/ora segnalazione e reset
- Operatore che ha eseguito il reset
- Metodo di verifica usato
- Data ri-iscrizione completata

## SLA

| Fase | Target |
|---|---|
| Segnalazione → verifica | 1 ora lavorativa |
| Verifica → reset | 1 ora lavorativa |
| Reset → ri-iscrizione utente | a carico utente, assistenza entro 4 ore lavorative |

## Sicurezza

- **Mai** comunicare codici di recupero via email/telefono
- **Mai** riattivare MFA senza verifica fuori banda
- Ogni reset è **loggato** (activity log) con operatore e timestamp
- Se l'utente non ripresenta il dispositivo entro 7 giorni, l'account resta in stato MFA-pending e viene segnalato al gestore

## Note tecniche

- Pagina profilo: `Modules\User\Filament\Pages\Auth\EditProfile` (collegata in `XotBasePanelProvider:106`)
- Provider MFA Quaeris: `AppAuthentication::make()->recoverable()` (codici di recupero inclusi)
- Domain MFA: `XotData::make()->multi_factor_authentication` (ADR Xot 0047)
- Chi ha l'MFA attiva entra solo dopo il codice, da qualunque login (ADR Xot 0049)


---

## Fonte: `docs/rules/action-behavioral-contract.md`

---
qmd: "contratto comportamento Action input output invarianti effetti collaterali errori ADR verifica harness Pest group INV"
title: "Regola — ADR e contratti di comportamento in ogni modulo e tema (harness)"
type: rule
module: Xot
tags: [rule, actions, contract, adr, harness, ai-readability, testing]
created: 2026-11-18
updated: 2026-11-26
status: active
related:
  - ../adr/agent-harness.md
  - ../../tests/Unit/Docs/ActionContractsAreCompleteTest.php
  - ../../tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
---

# ADR e contratti di comportamento

Perché esiste (in breve, il resto in agent-harness-guide): un agente AI, e una persona
nuova, copiano **il codice più vicino**, difetti compresi. Quello che non è scritto non esiste per loro, e quello che è
scritto ma non verificato invecchia in silenzio. Per questo ogni modulo e tema ha due cartelle, e un test le controlla:

| Cartella | Risponde a | Si legge quando |
|---|---|---|
| `docs/adr/` | **perché** il codice ha questa forma e non un'altra | devi scegliere tra due forme di codice, o vuoi "semplificare" qualcosa che sembra strano |
| `docs/contracts/` | **cosa promette** un'Action o un'interfaccia (e cosa *non* fa) | prima di chiamare, modificare o imitare un'Action che scrive dati o parla con l'esterno |

Ciascuna ha un `README.md` che spiega il formato ed elenca **tutti** i file della cartella (il test lo verifica).

## ADR

Un ADR solo se la decisione è **difficile da invertire, sorprendente, o frutto di un trade-off reale**. Le convenzioni
ovvie non sono ADR. Nome file = argomento in kebab-case, **mai date né numeri** (`osm-proxy-tile-nominatim.md`).

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
---

# ADR: <decisione>

## Contesto        fatti, misure, vincoli, incidenti; chiude con la domanda a cui la decisione risponde
## Decisione       cosa si fa in concreto e dove sta nel codice (path reali)
## Alternative scartate   ogni alternativa seria e perché no
## Conseguenze     buono / cattivo / debito che resta
## Verifica        come una macchina (test, arch(), PHPStan) o una revisione controlla che il codice la rispetti
```

`## Verifica` è il pezzo che trasforma la decisione da prosa in sensore: nomina il test che fallisce se qualcuno la viola
(o, se non c'è ancora, dichiara il debito: "solo revisione: …"). Chi cambia la decisione scrive un nuovo ADR e segna il
vecchio `status: superseded` con `superseded_by:`.

## Contratti di comportamento delle Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: "<FQCN>"`, sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Le **Invarianti** sono una tabella con ID stabile `<PREFISSO>-INV-<N>` (prefisso = modulo + operazione, es. `GEO-TILE-INV-1`):

```markdown
| ID | Regola | Group Pest |
|---|---|---|
| GEO-TILE-INV-1 | Mai più di una richiesta a OSM per tile prima della scadenza. | `GEO-TILE-INV-1` |
| GEO-TILE-INV-2 | User-Agent sempre identificabile. | — |
```

- Colonna `Group Pest` valorizzata → esiste nei `tests/` del pacchetto un test con `->group('<ID>')`; si lancia con
  `vendor/bin/pest Modules/<M>/tests --group=<ID>`. Il test lo verifica.
- `—` = invariante **non ancora coperta**: debito dichiarato, visibile, non nascosto.
- Gli ID non si rinumerano: un'invariante abolita resta in tabella barrata o si toglie, il suo ID non si riusa.

«Non fa» è la sezione che evita più errori: dice dove *non* cercare un comportamento e dove cercarlo, e soprattutto cosa
un agente non deve aggiungere "per completezza".

Il docblock dell'Action rimanda al file, così chi legge il codice lo trova. Contiene i riferimenti machine-readable:

```php
/**
 * Unico punto di creazione di una segnalazione.
 *
 * @see docs/contracts/create-ticket-action.md
 * @contract docs/contracts/create-ticket-action.md
 * Contratto di comportamento (sei sezioni: input, output, invarianti, effetti
 * collaterali, errori, non fa).
 */
```

Vale anche la forma storica `Contratto di comportamento: docs/contracts/<file>.md`.

Un contratto di codice legacy descrive il comportamento **com'è**, difetti compresi, e lo dice in «Non fa» o in un ADR:
documentare non autorizza a imitare. Un contratto che non corrisponde più al codice è peggio di nessun contratto.

## Quando

- Ogni Action nuova o modificata che scrive dati, chiama un servizio esterno o ha effetti collaterali → contratto.
  Per «effetti collaterali» si intendono notifiche, code, file, cache, denaro, permessi e dati personali.
- Le Action pure (formattano, calcolano) possono farne a meno.
- Ogni scelta tra due forme di codice che un revisore potrebbe contestare → ADR.

## Verifica

```bash
cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php \
  Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
```

- `PackagesHaveContractsAndAdrTest`: ogni modulo e tema ha `docs/adr/README.md` e `docs/contracts/README.md`; ogni ADR ha
  frontmatter `type: decision` e `status` valido, le cinque sezioni, nessuna data nel nome; ogni README elenca tutti i file.
- `ActionContractsAreCompleteTest`: ogni `type: contract` ha le sei sezioni nell'ordine, la sua `action` esiste, il docblock
  rimanda al file, ogni ID di invariante ha il formato giusto e, se dichiara un group, il group esiste nei test del pacchetto;
  le Action dell'elenco `REQUIRED` hanno il contratto.

Chi cambia il comportamento aggiorna il contratto nello stesso commit, e il test
dell'Action prova le righe del contratto.

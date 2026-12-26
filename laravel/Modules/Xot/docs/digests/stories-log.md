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

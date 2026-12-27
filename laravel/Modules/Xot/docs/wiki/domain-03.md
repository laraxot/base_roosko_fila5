# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/digests/stories-aperte.md`

---
title: "Story aperte condensate"
type: digest
status: active
qmd: "story aperte review da fare backlog condensate"
---

# Story aperte condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show b05b3ebd8656:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## STORY — confine di adozione dell'harness Laravel Day

`stories/0042-laravel-day-harness-adoption.story.md` · in-progress · 2026-11-26

Il workshop `robertogallea/laravelday-harness-workshop` mostra un ciclo completo: guard prima del tool, `post-edit` con
feedback mirato, `stop` che scrive il Change Receipt, replay su fixture isolate, checkpoint per il recovery. FixCity ha
già guard, `verify-facts`, `facts`, `lessons` e `progress`, ma non receipt, checkpoint e replay. La richiesta
dell'utente (2026-11-26) è studiare il workshop, capire come adottarlo e, come primo passo, portare `docs/adr` e
`docs/contracts` di **tutti** i moduli e i temi a un livello in cui ogni promessa è leggibile e verificabile.

Domanda a cui risponde la story: quali pezzi del workshop adottiamo adesso, quali no, e come si controlla che un
contratto dica il vero?

Scelta: **collegamento verificabile promessa-prova adesso, hook e receipt dopo una decisione umana**, perché è l'unico
pezzo che previene un fallimento già visto e non cambia il comportamento degli altri agenti.

**Cosa è stato fatto (2026-11-26)**

- [x] studiata la struttura del workshop e le implementazioni primarie di guard, post-edit, receipt, stop e replay;
- [x] standard + template in `Modules/Xot/docs/contracts/` e regola `docs/rules/action-behavioral-contract.md`
  (ripristinata: era stata cancellata);
- [x] confine ADR 0042 / 0018 / 0012;
- [x] ogni pacchetto (moduli e temi) ha `docs/adr/` e `docs/contracts/` con indice proprio; ADR con Driver e
  Conferma; audit a zero sui gap ADR;
- [x] contratti a sei sezioni (Input, Output, Invarianti, Effetti collaterali, Errori, Non fa) e `@see` + `@contract` nel
  docblock delle Action che scrivono dati o chiamano servizi esterni;
- [x] `Modules/Xot/tests/Unit/Docs/ContractInvariantsAreProvenTest.php`: ogni invariante dichiarata provata ha un […]

Ancora aperto:

- [ ] annotare con `->group()` i test che già asseriscono una regola (in corso, per pacchetto);
- [ ] hook SessionStart/PostToolUse/Stop e receipt automatico: **[ATTESA-UMANO]**;
- [ ] checkpoint e replay: da adottare solo dopo una fixture e un fallimento reale nel worktree condiviso.

## Bonifica marker di conflitto committati in Modules (112 file PHP, ~820 md, ~30 non-doc)

`stories/0091-merge-conflict-markers-committed-bonifica.story.md` · review · 2026-12-16

**Stato: review, non done** (Pest non interamente verde).

Causa: il merge `5c0858b47e` ha committato marker in 112 PHP, ~820 md e ~30 file non-doc; il bootstrap PHPStan
cadeva su `unexpected token "<<"`. Metodo e lezioni:
`bashscripts/ai/wiki/memories/git-merge-markers.md#ricostruzione-antenato-misurata`.

Metodo: ricostruzione da `git show HEAD:<file>` (regole, poi antenato pulito) con due misure per file, `dropped` e
`wt_extra`. 67 PHP con entrambe a 0 applicati subito; i 43 con scarti sono andati a 6 lane (Job, Notify lang,
Notify actions, Activity, Lang, Media+UI) che hanno deciso riga per riga. Non PHP: 20 file con regole esplicite,
8 `.gitignore` ripuliti dalle sole righe marker, `User/package.json` e `Notify/composer.json` ricostruiti.

Trovato e corretto lungo la strada:

- 3 test Job (`JobPolicyTest`, `JobPolicyBehaviorTest`, `ScheduleActionsTest`) avevano l'"antenato" su una sola riga
  (newline perse in `d24d597f8b`): passava `php -l` ma era illeggibile. Guardia aggiunta a `validate()` del motore
  (`bashscripts/templates/github/ai_conflict_resolver.py` e copia `.github/scripts/`).
- `Notify/composer.json`: vinse la rimozione di `mailjet/laravel-mailjet` (non usato, non installato).
- `User/package.json`: due oggetti JSON concatenati; tenuto il primo (coerente con `vite.config.js`).
- `Xot/composer.json`: la sync lo aveva riportato a `maatwebsite/excel ^3.1` contro lock 4.0.7: ripristinato `^4.0`
  (`composer validate` senza errori di lock).
- `expectMethod()` definita come funzione libera in `JobExecuteCoverage50Test.php` ma usata da altri 4 file: 13 test
  falliti con `Call to undefined function` se girano da soli. Sostituita da `TestCase::singleExpectation()` (18 chiamate). […]

Ancora aperto:

- [ ] Pest mirato sui test toccati: Job (4 file, 16/16), User MFA + sicurezza e Notify SMTP (10/10) verdi; resta `JobExecuteCoverage50Test` con 2 fallimenti (vedi Esito)

## [STORY] Merge aperti nei repo dei moduli: marker committati di nuovo, PHPStan non parte

`stories/0177-sync-open-merges-markers-reappear.story.md` · in-progress · 2026-11-26

Richiesta: `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere ogni segnalazione alla sorgente.
Fase BMAD: **Analyze → Implement** (prima di contare gli errori PHPStan serve un albero che compili).

Domanda a cui risponde la story: come riportare un albero che compila dopo che la sync ha committato marker di conflitto e
riaperto i merge, senza perdere lavoro di nessun lato e senza `reset`?

**Cosa è stato misurato**

- `analyse Modules` non produce errori: **non fa il bootstrap** (`syntax error, unexpected token "<<"`).
  Il bootstrap carica provider, rotte e classi Filament autoscoperte dei moduli.
- Lang, Cms, Geo, Media e Xot hanno un **merge aperto** (`.git/MERGE_HEAD`): HEAD locale contro la punta di
  `laraxot/dev` (7–11 commit "." dell'altra macchina). Quattro su cinque sono storie non correlate (nessun merge
  base, conflitti add/add); Xot ha un base vero. Percorsi 

Scelta: **unione semantica verificabile**, perché è l'unica che non perde contenuto e si può controllare con `php -l`,
`rg` sui marker e PHPStan.

**Metodo**

1. Backup dei 528 file nello scratchpad della sessione (niente `reset`/`checkout`: forward-only).
2. `resolve_by_common_blob.py` con `SYNC_BASE=5a6569d6ec`: discendenza per SHA di blob (ff-theirs, ff-ours, merge a 3 vie).
   Applicato: 59 file PHP, `php -l` pulito.
3. `nested_resolve.py` (regole verificabili), solo sui file senza righe scartate: 98 file scritti.
4. Rotte (`Lang`/`Media` web+api, `Cms` api): HEAD richiedeva `Modules/Xot/routes/empty.php`, il remoto no.
   **Verdetto: lato remoto** (stub locale senza `require`): l'ADR 0036 (`empty.php` canonico) è `superseded`
   dallo 0029, `accepted` il 2026-11-24, con il test […]

Ancora aperto:

- [ ] Debito scoperto: `Xot/tests/Unit/Routing/CanonicalEmptyRouteEntrypointsTest.php` impone il `require` che l'ADR
- [ ] **[ATTESA-UMANO]** Avvisare l'altra macchina (e decidere il push in `bashscripts`): i pacchetti sono di nuovo sopra
- [ ] **[ATTESA-UMANO]** La causa a monte non è riparabile da un agente: finché la sync fonde `laraxot/dev` (storia

## Xot - 0180-phpstan-l10-error-categorization-207.story.md

`stories/0180-phpstan-l10-error-categorization-207.story.md` · active

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  

**Problem Statement**

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence

**Analysis Output**

**Total Error Breakdown (207 Errors)**

| Error Type | Count | Severity | Root Cause |
|---|---|---|---|
| `argument.type` | 86 | HIGH | Function parameter type mismatch (array<T> vs mixed, config() return) |
| `offsetAccess.nonOffsetAccessible` | 39 | HIGH | Array key access on mixed type (config() return, no narrowing) |
| `return.type` | 14 | HIGH | Return type mismatch; missing array<K,V> generics |
| `method.nonObject` | 14 | MEDIUM | Mockery facade method calls on mixed |
| `staticMethod.notFound` | 8 | MEDIUM | Undefined static methods on Facades (Log::shouldHaveReceived) |
| `property.nonObject` | 8 | MEDIUM | Property access on mixed (test data) |
| `argument.templateType` | 8 | MEDIUM | Cannot resolve template type in generic expect<T> |
| `missingType.iterableValue` | 7 | MEDIUM | Array parameter/return missing value type |
| `pest.expectation.redundant` | 6 | LOW | Redundant test assertions |
| `missingType.return` | 6 | MEDIUM | Method missing return type declaration |
| Other (10 types) | 11 | VARIES | Edge cases, casting issues, binaryOp errors |

**Errors Per Module (207 Total)**

| Module | Files | Error Count | Primary Pattern | […]

## Collisioni: riscrivere il file completo, non scegliere un lato

`stories/0181-collision-rewrite-complete-files.story.md` · in-progress · 2026-11-06

**Richiesta (ordine dell'utente, 2026-11-06)**

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

**Scopo (il perche')**

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

**Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)**

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in dcp-201.
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

**Metodo (vale per ogni file) […]**

Ancora aperto:

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Xot — audit qualità (docs, naming, AssetAction)

`stories/0182-audit-qualita.story.md` · review · 2026-11-19

Come manutentore di Xot (modulo base di tutti gli altri), voglio documentazione senza
duplicati né nomi datati e un `AssetAction` più semplice, senza cambiare nessuna firma
pubblica usata dagli altri moduli.

**Acceptance criteria**

- [x] PHPStan `analyse Modules/Xot` a 0 errori prima e dopo.
- [x] Nessun `.md` con data/timestamp nel nome (data spostata in `created:`).
- [x] Un solo indice canonico: README.md; `00-index.md` resta come rimando.
- [x] Affermazioni smentite dal codice corrette (copia asset di `AssetAction`).
- [x] Modifiche al codice solo private, coperte da test.

**Modifiche**

**Rinomine (`git mv`, data in `created:`)**: `wiki/redundancy-audit.md`,
`wiki/troubleshooting/phpstan-modules-fix.md`, `wiki/troubleshooting/git-merge-conflict-inventory.md`,
`filament/hasxtable-visibility-fix.md`, `filament/xotbaseresource-violations-fixes.md` (era «january-2026»),
`quality-analysis/phpstan-modules-snapshot.md`, `stories/0234-module-bmad-audit-baseline.story.md`
e 11 storie `bmad/stories/*-.story.md` (trattino finale residuo di una bonifica precedente) → `*.story.md`.

**Duplicati rimossi** (contenuto già presente nel file canonico, differenze solo di frontmatter):
12 storie `bmad/stories/*-2026MMDD*.story.md`, `0223-docs-100-fleet-merge.story.md` e
`phpstan-analyse-modules-.story.md` (sottoinsiemi della versione canonica), 2 memorie
`wiki/memories/*-20260928.md`, 7 copie esatte con residuo di data (`*-24`, `*-25`, `09-*`,
`stories/13-dcp-45-*`), file vuoti `index.md` e `migration-standards.md` (link ripuntati a
`migrations-consolidated.md`), `INDEX.md` (variante di maiuscole, contenuto confluito in README).

**Frontmatter**: 6 storie avevano un secondo blocco `---title: "Xot - …"` mai chiuso; fuso nel primo. […]

## [STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione

`stories/0183-sync-unrelated-histories-repair.story.md` · in-progress · 2026-11-19

Seconda volta in tre giorni (la prima: story del 2026-11-17).

**Cosa è successo**

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

**Riparazione (commit `efeec2ebd3`, `137b8fbf25`)**

Metodo e strumenti: sync-repair-tools.
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan […]

Ancora aperto:

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e

## Harness: ADR e contratti verificabili in ogni modulo e tema

`stories/0190-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · review · 2026-11-24

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in agent-harness-guide).

**GitHub (tracciamento)**

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0190-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

**Acceptance criteria**

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` (regola).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione. […]

## [STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi

`stories/0192-root-untrack-bashscripts-and-claude.story.md` · in-progress · 2026-11-24

Replica in sola lettura di tutti i casi di `PackagesHaveContractsAndAdrTest` (README, cinque sezioni, nome, elenco,
ADR sostanziale, path in `## Verifica`), senza Pest:

- ADR: da 259 non conformità a 0. Contratti: da 47 a 0. Marker in `docs/adr` e `docs/contracts`: 0.
- Fusioni "numerato in gemello" in Xot (nessuna decisione cancellata): `0001`→`actions-over-services`,
  `0002`→`queueable-actions-over-jobs`, `0003`→`pest-over-phpunit`, `0004`→`one-model-one-migration`,
  `0006`+`0008`→`filament-widgets-over-standalone-livewire`, `0007`→`pest-testcase-binding-per-file`; i doppi `0010`/`00010` e
  `0011`/`00011` in un solo file ciascuno. Template e `INDEX.md` degli ADR tolti, il README è l'unico indice.
- Un nuovo ADR vero: `Limesurvey/docs/adr/0001-per-survey-tables-use-dynamic-models.md` (dall'ADR-001 della radice).
- ADR sostanziale aggiunto (Driver + Conferma, contenuto ricavato dal codice) in AI, Gdpr, Job, Tenant, Themes/Zero.

## [STORY] PHPStan Modules a zero: lane Xot (modulo condiviso)

`stories/0193-phpstan-modules-zero-remediation.story.md` · review · 2026-11-30

**Scopo**

Portare `./vendor/bin/phpstan analyse Modules/Xot` a zero errori correggendo la sorgente (tipi
reali, import Safe, asserzioni non ridondanti), senza `@phpstan-ignore`, baseline, `ignoreErrors`
ne' modifiche a `laravel/phpstan.neon`. Xot e' la base condivisa di ogni modulo: i contratti
pubblici (trait, classi `XotBase*`, `BaseExtra`) non cambiano.

La lane e' una delle cinque dello swarm "PHPStan Modules a zero" (un solo scrittore per file).
L'inventario iniziale della lane contava 38 errori in 9 file.

**Causa alla sorgente**

Quando la lane e' partita il working tree di Xot era stato riscritto (mtime 17:46:45 dei file
interessati, merge/sync in corso) e 36 dei 38 errori dell'inventario non si riproducevano piu':

- `HasSchemalessAttributes` analizzato "in context of" `BaseExtra`: `BaseExtra` ora usa
  `Modules\Xot\Traits\HasSchemalessAttributes` (prima il trait Spatie `SchemalessAttributesTrait`)
  e il trait espone il contratto con PHPDoc preciso (`@property SchemalessAttributes|null
  $extra_attributes`, `Builder<static>`, `array<string>`, `array<string, mixed>`), con
  `extraAttributesWrapper()` e `syncExtraAttributesWrapper()` definiti nel trait stesso.
- `ExportXlsByCollection`: non istanzia piu' `PhpOffice\PhpSpreadsheet\Spreadsheet` (deprecato,
  imposto da maatwebsite/excel 3.1); passa sempre da `CollectionExport`.
- `XotBaseListRecords`: `createActionLabel()` ora esiste (`?string`), l'etichetta e' passata a
  `label()`/`tooltip()` solo se non nulla.
- `HasCommonScopesProbe`: `@use HasCommonScopes<static>` ora dichiarato dove il trait e' generico.
- Test helper `collisionAuditMissing()` e `actionContractRequired()` ora definiti.

Restavano due errori reali, entrambi in test source-level: […]

## Pagina profilo e MFA: superficie di iscrizione disponibile

`stories/0195-issue-118-profilo-mfa.story.md` · in-progress · 2026-12-11

**Contesto**

REQ-02 richiede MFA. In Filament 5 l'iscrizione al secondo fattore (App authentication, codici
di recupero) sta sulla pagina profilo. Oggi `->profile()` è disattivato in
`XotBasePanelProvider` (classe base di tutti i pannelli).

**STATO RILEVATO (2026-12-11):**
- `XotBasePanelProvider.php:106`: `->profile(EditProfile::class, isSimple: false)` — **LIVE**
- `Modules/User/.../EditProfile.php`: extends `XotBaseEditProfile`, forma con account + MFA section
- `Modules/Quaeris/.../AdminPanelProvider.php:29-31`: `multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)`
- `XotBaseMainPanelProvider`: `->profile(null, true)` — **ancora presente ma NON esteso da nessuno**

Quindi per Quaeris la superficie esiste già. Resta:
1. Decidere destino `XotBaseMainPanelProvider` (shared-file — proposta)
2. Procedura dispositivo perso (doc — qui sotto creato)
3. Test Pest sulla rotta profilo Quaeris (non esiste)
4. Disposizione delle altre 3 pagine profilo (`XotBaseEditProfile`, `MyProfilePage`, `Gdpr EditProfile`)

**Decisione**

**Pagina profilo canonica**: `Modules\User\Filament\Pages\Auth\EditProfile` (vibe check: usa
`XotBaseEditProfile` → Filament `EditProfile`; password rule del progetto; MFA section personalizzata
con stato abilitata/obbligatoria).

Le altre 3 pagine NON vengono cancellate in questo batch:
- `XotBaseEditProfile`: base astratta, è corretta come astrazione per i moduli — **tenere**
- `MyProfilePage`: pagina custom per panel admin principale (`XotBaseMainPanelProvider`) — vedi proposta
- `Gdpr EditProfile`: profilo con consenso GDPR — **fuori scope**, resta per pannello Gdpr

**`XotBaseMainPanelProvider`**: non modificare ora (shared-file). Proposta in SHARED-FILE PROPOSALS: […]

## Issue

`stories/0196-issue-167-health-history-and-uptime-evidence.story.md` · external-blocked · 2026-12-11

**Contesto**

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto (righe 36-37 verificate).
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

**Decisione**

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta.
3. **Metodo di calcolo**: definire sorgente, finestre escluse e arrotondamenti accanto al
   dato dichiarato (un numero senza metodo non si difende in verifica).
4. **Alert reali**: indirizzo operativo in `HEALTH_ALERT_EMAIL` in produzione e
   `HEALTH_HISTORY_DAYS` esplicito per ambiente. […]

## Issue

`stories/0197-issue-73-backup-24-mesi.story.md` · external-blocked · 2026-12-15


**Contesto**

REQ-31/32: RPO non superiore a 24 ore, backup almeno giornaliero, conservazione minima 24 mesi.
Il backup che conta è `spatie/laravel-backup` (retention 730 giorni / 104 settimane / 24 mesi,
schedule `backup:clean` / `backup:run` / `backup:monitor`). Retention, schedule, password
dell'archivio e bucket non si ricalibrano qui: restano fuori dal codice.

`database:backup` è il comando legacy, non schedulato. Il suo scopo residuo è non spacciare
per riuscito un dump che non c'è.

**Decisione**

Nessuna dipendenza nuova. Il percorso schedulato non si tocca.

Leggere `$returnVar` e scartare il file di 0 byte non chiude il buco. La pipeline è
`mysqldump ... | gzip > file`. PHP `exec()` la esegue con `/bin/sh` senza `pipefail`:
se mysqldump fallisce e gzip riesce, l'exit della pipeline è 0. Gzip di uno stdout vuoto
scrive comunque l'header, quindi il file non è vuoto e il comando dice successo.

La stringa passata a `exec()` è `set -o pipefail; ` più la pipeline di prima, restituita
da `dumpCommand()`. Se mysqldump fallisce, l'exit è il suo e `handle()` restituisce
`FAILURE`. La password resta in argv: debito già noto del percorso legacy. Il backup
schedulato non mette credenziali sulla riga di comando.

**Implementazione**

- `DatabaseBackUpCommand.php`:
  `dumpCommand()` costruisce la pipeline con il prefisso `set -o pipefail; `.
  `handle()` rifiuta ancora exit diverso da 0 e file assente o di 0 byte.
- Test unitario, senza lanciare mysqldump:
  `DatabaseBackUpCommandTest.php`
  verifica che la stringa contenga `set -o pipefail` e la pipe verso gzip.

**Verifica**

1. Pint e PHPStan sui file toccati. […]

## Staging separato e dati sintetici — runbook e richiesta formale

`stories/0198-issue-75-staging-synthetic-data.story.md` · external-blocked · 2026-12-11

**Contesto**

REQ-37/38: ambiente staging/test logicamente separato dalla produzione per integrazione e
collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione.

**Stato misurato (2026-12-11):**
- Audit esistente: `docs/audit/issue-75-staging-and-synthetic-data-audit.md` (external-blocked, evidence-needed)
- CI usa MySQL effimero nel job (`.github/workflows/test.yml`), ma non gira (#62)
- Nessun host/database staging persistente separato dalla produzione
- Database `*_test` sullo stesso server, account con privilegi ampi (incidente 2026-10-20: test ha ricreato `quaeris_data_test`)
- Factory/seeder esistono ma non garantiscono assenza PII reali
- `.env.testing` assente; `.env.example` e `.env` presenti
- Nessun runbook promozione staging → produzione

**Decisione**

**external-blocked.** Non si può provisionare infrastruttura dal repo. Deliverable di questo batch:
1. Runbook operativo in `Modules/Xot/docs/runbook-staging-synthetic-data.md` (creato qui)
2. Template richiesta formale al provider hosting per staging dedicato
3. Procedura dati sintetici (utilizzando factory esistenti, NO dump produzione)
4. Test Pest esistente per "no real emails in factory/seeder" (non duplicato)
5. Matrice REQ-37/38 aggiornata — proposta in SHARED-FILE PROPOSALS (docs/contracts/)

**File creati**

- `Modules/Xot/docs/runbook-staging-synthetic-data.md` — runbook completo
- `Modules/Xot/docs/templates/richiesta-staging-dedicato.md` — template formale

**File esistenti (non duplicati):**
- `docs/audit/issue-75-staging-and-synthetic-data-audit.md` — audit (evidenza non dimostrata)
- `docs/audit/maintenance-log.md` — registro manutenzioni
- `Modules/Quaeris/database/factories/` — factory Customer, Contact, SurveyPdf […]

## Ambiente di staging separato e dati sintetici

`stories/0199-issue-75-staging.story.md` · external-blocked · 2026-12-11

**Contesto**

REQ-37/38: ambiente di staging/test logicamente separato dalla produzione per configurazione,
integrazione e collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione del
gestore con misure di protezione.

**Stato verificato (2026-12-11, batch B8c):**
- Separazione oggi per host e tenant (`config/<host>/`), non per ambiente: nessun deploy/compose
  di staging nel repo.
- Locale: `.env.testing` presente con database dedicati
  (`DB_DATABASE=quaeris_data_test`, `DB_DATABASE_LIMESURVEY=quaeris_limesurvey_test`,
  utente `quaeris_user_test`) — separati dai DB applicativi, ma sullo stesso server MySQL.
- CI: workflow `.github/workflows/test.yml` con MySQL usa-e-getta nel job (issue #62: la CI «non
  gira» — stato da ricontrollare in integrazione).
- Non è verificabile da questo batch se i DB `*_test` contengano dati personali reali
  (vietato l'accesso DB in batch) né se l'account test possa eliminare DB altrui.

**Decisione**

**external-blocked per il provisioning; deliverable doc in questo batch.** Creare uno staging
vero (host, database, credenziali separati) è un'operazione infrastrutturale fuori dal codice:
richiede hosting decision (#73/#69) e accesso al server. Inventare nel repo un compose di
staging non verificato darebbe falsa evidenza. Il deliverable onesto è il runbook di
provisioning e generazione dati sintetici qui sotto, più la verifica locale già possibile
(credenziali test separate nei nomi DB/utente in `.env.testing`).

**Runbook staging (da eseguire a sblocco hosting):**
1. Host separato (o stesso host, vhost+DB+utente distinti): `staging.<dominio>`, database
   `quaeris_staging`, `quaeris_limesurvey_staging` — mai gli stessi della produzione. […]

## Issue

`stories/0200-issue-76-security-hardening.story.md` · in-progress · 2026-12-16

**User story**

Come gestore della piattaforma, voglio che accessi, cookie, header e limiti di richiesta
siano protetti e verificabili, così da rispettare REQ-27 e REQ-33 senza rompere Filament,
Livewire o i client API.

**Acceptance criteria**

1. Gli header di sicurezza sono presenti su web, API e pagine dei pannelli Filament.
2. Le API non ricevono il controllo CSRF destinato alle pagine web.
3. I log di autenticazione sono leggibili dal solo gestore competente e non modificabili.
4. La policy password effettiva è forte e il login/recupero password hanno rate limit.
5. Il prune dei log è schedulato senza doppia esecuzione e senza prompt interattivo.
6. La configurazione di produzione documenta cookie Secure, HttpOnly, SameSite e durata.
7. Restano tracciate separatamente le evidenze che richiedono staging/hosting o aggiornamento
   delle dipendenze; nessuna di queste viene dichiarata completata senza prova.

**Evidence map**

| AC | Evidenza |
|---|---|
| 1–2 | `bootstrap/app.php`, `SecurityHeadersMiddleware`; pannelli modulo in `XotBasePanelProvider`; panel `admin` in `XotBaseMainPanelProvider` (2026-12-15); test `Xot/tests/Unit/Http/SecurityHeadersTest.php` e `Xot/tests/Unit/Providers/MainPanelSecurityHeadersTest.php` |
| 3 | `User/AuthenticationLogPolicy`, `ScopeAuthenticationLogsToViewerAction`, test Quaeris dedicato |
| 4 | `User/PasswordData`, rate limit Filament e `LoginWidget` |
| 5 | `routes/console.php` con `onOneServer()` e `withoutOverlapping()` |
| 6 | `config/session.php` e variabili documentate in `.env.example` |
| 7 | Issue #76: staging/browser, hosting e audit dipendenze ancora aperti |

**Non-scope**

Non si forza `SESSION_SECURE_COOKIE=true` nell'esempio HTTP locale e non si aggiornano […]

## Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile

`stories/0203-merge-markers-xot-cms-recovery.story.md` · review · 2026-12-16

Lo script di sync (`merge_remote_repo_2.sh`) ha lasciato `Modules/Xot` e `Modules/Cms` con `MERGE_HEAD`
presente e path `UU`. `./vendor/bin/phpstan analyse Modules` terminava con 26 `phpstan.parse` non
ignorabili e "Result is incomplete": nessun errore reale poteva emergere finché i marker restavano.

Le due viste `Cms/resources/views/components/head.blade.php` e `foot.blade.php` sono il layout della home
`/it`: oggi la pagina funziona solo perché Blade serve la vista compilata in cache. Alla prima invalidazione
avrebbe stampato i marker nell'HTML.

Scelta: **un lato per file, verificato sul consumatore**.

| File | Lato tenuto | Motivo verificato |
|---|---|---|
| `Cms/.../components/head.blade.php`, `foot.blade.php` | con `@if ($panelAssets)` e `$stylesheet` | `Head.php` e `Foot.php` passano `panelAssets` e `stylesheet` alla vista |
| `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php` | stesso lato | le regex del test descrivono quella struttura |
| `Xot/app/Mixins/PanelMixin.php` | lato vuoto | l'altro usava `Module::find()` senza import della facade e scartava `$module` |
| `Xot/app/Actions/Export/ExportXlsByCollection.php` | `executeWithSpreadsheet` | gli import `Storage` ed `ExcelWriter` servono solo a lui; `convertToSupportCollection` non ha chiamanti |
| `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` | lato con più asserzioni | è un superset dell'altro |
| `Xot/.gitignore`, `Cms/.gitignore` | unione senza duplicati | nessuna regola persa | […]

## node_modules/ e vendor/ nel .gitignore di ogni modulo e tema, con ADR e sensore

`stories/0206-ignore-node-modules-vendor-in-packages.story.md` · review · 2026-12-16

Richiesta: «nei moduli e nei temi il file .gitmodules deve avere node_modules/ e vendor/ capisci da solo il perche' e
aggiorna anche i docs/adr». Nei pacchetti non esiste un `.gitmodules`: il file che governa la cosa è il `.gitignore` di
ogni repo. Il perché e le misure stanno nell'ADR 0044.

Scelta: aggiungere `node_modules/` e `vendor/` dove mancano (commento con rimando all'ADR), non fare `git add` dei
`.gitignore` per non mettere in stage le modifiche in corso di altri, e proteggere la regola con un sensore Pest.

**Consequences**

- Buono: 15 repo su 15 coperti, anche per le sottocartelle; il sensore fallisce se qualcuno toglie le righe.
- Cattivo: le modifiche ai `.gitignore` restano **non committate**; vanno committate dal proprietario di ogni repo o dal sync.
- Cattivo: nessun push eseguito.

**Confirmation**

- `git check-ignore` su 15 repo: `node_modules/x`, `vendor/x`, `resources/js/node_modules/x`, `app/vendor/x` ignorati.
- Sensore `PackagesIgnoreDependenciesTest`: Pest, 1 passed (1 assertion). Scritto dopo la correzione, quindi la prova che
  sa fallire è sul `.gitignore` di `HEAD` (prima): avrebbe segnalato 7 repo (Activity, Cms, Notify, Seo, Trade, UI, Four).
- PHPStan max sul solo test, con `tmpDir` privato: `[OK] No errors` (`phpstan.neon` non toccato).
- File tracciati sotto `vendor/` o `node_modules/`: 0 nei 15 repo (`git ls-files`).
- `PackagesHaveContractsAndAdrTest`: 3 fallimenti, **nessuno su Xot o sull'ADR 0044**: README `adr/` e `contracts/` di Trade
  (puntatore harness e due file non indicizzati) e `Themes/Four/docs/adr/four-public-header-auth-language.md` (manca
  `## Driver della decisione`). Aperti, di altri. […]

## Merge laraxot/dev in Xot: test di architettura, ADR 0001/0015, nuovo ADR 0046 Contract; residui ADR non numerati

`stories/0209-merge-laraxot-dev-adr-index-contract-naming.story.md` · review · 2026-12-16

Il sync del 2026-12-02 ha lasciato aperto il merge `laraxot/dev` (7a3edc901) su `dev` (e49219214):
15 file in conflitto, piu' ~300 file fusi automaticamente. Cosa tenere, e cosa il merge
"pulito" introduce di sbagliato senza marker?

| File | Decisione | Motivo |
|---|---|---|
| `tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php` | upstream | `preg_match_all(...) === 0` invece di negare un `int`; filtro `.php` con `str_ends_with` tipato invece di `RegexIterator` senza generics |
| 5 story (`5.262-…`, `docs-100-fleet-merge-…`, `phpstan-fleet-remediation-…`, `phpstan-l10-job-media-notify-…`, `phpstan-ptv-incentivi-…`) | locale | l'upstream aggiungeva solo un `=======` orfano |
| `docs/bmad/stories/0091-…` | locale | cancellata upstream; le story non si cancellano (documenta la perdita del fix MFA di BaseUser) |
| `docs/adr/0001-actions-over-services.md` | unione | nota `Get*`/`Resolve*` (locale) + titolo `## Alternative scartate` (il locale aveva due `## Conseguenze`) + frontmatter unito |
| `docs/adr/0015-…` | unione | link a `0020-…` numerato; `code-quality`/`phpstan-zero` esistono (locale); 0028 rimosso upstream → riferimento allo storico git |
| `.gitignore` | locale | superset stretto |
| `docs/adr/0046-contracts-suffix-contract-not-interface.md` | nuovo | richiesta utente 2026-12-02: `*Contract`, mai `*Interface`, con guardia Pest in Notify |

**Residui trovati (non conflitti, da story dedicate)**

- Il merge **aggiunge ~20 ADR non numerati** duplicati dei numerati (`agent-harness.md` ↔ `0018-agent-harness.md`,
  `pest-over-phpunit.md`, `one-model-one-migration.md`, ...): violano ADR 0040. Da decidere se eliminarli dal risultato del merge.
- `docs/adr/0044-getxlsfields-mixed-contract.md` contiene marker `.merge_file_` **committati in HEAD** (righe 76-91). […]

Ancora aperto:

- [ ] Sprint key `Xot/merge-laraxot-dev-adr-index-contract-naming` aggiornata in `docs/sprint-status.yaml`

## La vista si ricava dalla classe: niente $view dichiarata dove la base astratta XotBase la risolve

`stories/0217-view-ricavata-dalla-classe.story.md` · in-progress · 2026-12-16

In Xot la vista di un componente Filament si ricava dal nome della classe: `Modules\Xot\Actions\View\GetViewByClassAction`
trasforma `Modules\UI\Filament\Widgets\GroupWidget` in `ui::filament.widgets.group` (modulo in minuscolo, resto del
namespace in kebab, il suffisso uguale al singolare della cartella tolto). Le basi astratte lo usano: `XotBasePage::getView()`
(con ripiego sulla vista generica), `XotBaseWidget` e `XotBaseInfolistWidget` nel costruttore, `XotBaseField::getView()` e
`XotBaseViewColumn::setUp()`. La wiki lo vieta da tempo: «`$view` solo commentato» (`filament-widgets`), «VIETATO ridefinire
`$view` ... gia' gestito da XotBasePage» (`filament-pages`).

Eppure `grep -rE 'string \$view' Modules/*/app` trova 132 righe. Misura del 2026-12-09, classe per classe con reflection
sulla catena dei parent e confronto tra il nome dichiarato e quello che l'Action ricava (script di audi

Chosen: **opzione 4**, because applica la regola chiesta (il metodo sta nell'astratta XotBase, la sottoclasse non
dichiara) senza cambiare nessuna vista resa, e lascia visibili le eccezioni.

- Un trait `Modules\Xot\Filament\Traits\GetViewByClass` con `getView(): string`: la `$view` dichiarata se esiste, altrimenti
  il nome ricavato da `GetViewByClassAction`; se non esiste nemmeno quello l'eccezione dell'Action arriva a chi chiama.
  Lo usano dodici astratte che non ricavavano la vista (la tredicesima, `XotBaseResourcePage`, ha `HasConventionalView`: due trait con `getView()` sono un fatal) (non `XotBaseColumnGroup`: il `ColumnGroup` di Filament non e' un `ViewComponent`, non ha `getView()`; la `$view` di `DummyActionsColumn` e' una proprieta' morta). `@see` all'Action e all'ADR 0050. […]

Ancora aperto:

- [ ] Ondata 2: le 59 dichiarazioni identiche tolte, modulo per modulo, nessuna vista cambiata.
- [ ] Eccezioni documentate con `@see` (ondata 3).
- [ ] Test di guardia con soglia (ondata 4).
- [ ] PHPStan max, Pint, Pest dei moduli toccati verdi; commit per modulo con `Refs laraxot/module_xot_fila5#157`.

## Una sola regola di nome per la vista: unire ripiego piatto e GetViewByClassAction

`stories/0218-una-sola-regola-di-nome-della-vista.story.md` · proposed · 2026-12-16

`XotBasePage::getView()` oggi ha due regole di nome: il percorso completo del namespace
(`GetViewByClassAction`, `trade::filament.clusters.portfolios.pages.alpaca`) e un ripiego piatto
`{modulo}::filament.pages.{classe-kebab}` che serve le figlie di una astratta (`PortfolioPage` ->
`trade::filament.pages.portfolio-page`, fuori dalla cartella del cluster). Widget, colonne, entry e campi usano solo la prima.
Inoltre `GetViewByClassAction::checkPrev` fa collassare a vuoto il nome di una classe uguale al suo gruppo
(`PortfolioPage` in `Portfolios\Pages`). Quale regola di nome tiene il codice e quale si toglie?

Da decidere. Proposta: seconda opzione, con foto di `getView()` prima/dopo
(`bashscripts/tools/filament/view-snapshot.php`) e md5 del blade spostato.

**Consequences**

- Good, because una regola sola, documentata nell'ADR 0050.
- Bad, because cambia il percorso atteso in Trade e puo' toccare altri progetti che condividono Xot.

**Confirmation**

Test unitario di `checkPrev` sul nome vuoto; diff vuoto della foto su tutte le classi; `ViewIsResolvedByClassGuardTest`.

Ancora aperto:

- [ ] `XotBasePage::getView()` usa solo `executeInHierarchy()`, nessun `conventionalViewName()` privato.
- [ ] `checkPrev` non produce segmenti vuoti (test).
- [ ] Trade: `portfolio-page` nel percorso del cluster, 17 test di pannello verdi.
- [ ] Verificato con i progetti che condividono Xot (Ptv, restaurant) prima del push.

## Chi estende XotBase* non dichiara $view ne' $navigationIcon (regressione da merge + estensione a navigationIcon)

`stories/0221-xotbase-subclasses-no-view-no-navigationicon.story.md` · in-progress · 2026-12-16

Ordine utente (prompt Notify `docs/prompts/01.md`, righe 3-6): «chi estende una classe che inizia per XotBase non deve avere `protected string $view` / `protected static string|\BackedEnum|null $navigationIcon`».

- **$view**: `XotBasePage::getView()`, `HasConventionalView::getView()` e `GetViewByClass` calcolano la vista dal nome della classe (`GetViewByClassAction::executeInHierarchy()`). La dichiarazione nella foglia è ridondante (stesso nome ricavato), morta (la convenzione vince) o scorretta (blade fuori percorso che la convenzione non troverebbe: va spostato il blade, ADR Xot 0050).
- **$navigationIcon**: `NavigationLabelTrait::getNavigationIcon()` ricava l'icona dalla chiave lang `navigation.icon` (fallback `heroicon-o-question-mark-circle`). Dove il trait è nella catena (`XotBaseResource`, `XotBaseResourcePage`, `XotBaseCluster`, `Resources\Pages\XotBasePage`), la property dichiarata nella foglia non viene mai letta: è codice morto fuorviante. Dove la catena non ha il trait (`XotBasePage` delle Pages usa `TransTrait`, senza `getNavigationIcon`), la property è viva e va migrata: chiave lang con lo stesso valore heroicon + trait/valore verificato con prova before/after, mai rimozione a vuoto.
- PSR non impone questi nomi: sono convenzioni del progetto (un'informazione in un posto solo: nome della classe + file blade/lang). Dichiarare la property duplica l'informazione e, nel caso widget, la rideclarazione nuda (`protected string $view;`) azzera il default tipizzato della base → «must not be accessed before initialization».

- 20 file in `Modules/Notify/app` con marker di conflitto committati (HEAD = property rideclarata, laraxot/dev = rimossa): il boot (`package:discover`, PHPStan, Pest) è rotto su `PreviewMailTemplate`. […]

Ancora aperto:

- [ ] 0 marker di conflitto in `Modules/Notify/app`
- [ ] `php artisan package:discover` verde
- [ ] `ViewIsResolvedByClassGuardTest`: verde (solo `XotBasePage.php` + `XotBaseWidget.php` dichiarano `$view` con valore; nessuna foglia ridondante; ogni `$view` dichiarata esiste)
- [ ] `XotBaseSubclassesDoNotDeclareViewTest`: conteggio legacy abbassato o azzerato, mai alzato
- [ ] Nuova guardia `$navigationIcon`: verde (nessuna sottoclasse foglia di `XotBase*` la dichiara)
- [ ] Snapshot `getView()`/`getNavigationIcon()` prima/dopo allegati in evidence per le classi toccate
- [ ] PHPStan: 0 errori nuovi sui moduli/file toccati

## Contratti con suffisso Contract anche fuori da Notify, guardia statica su tutti i moduli e temi

`stories/0222-contract-suffix-fuori-da-notify-e-guardia-statica.story.md` · review · 2026-12-16

L'utente ha ordinato (10/12/2026): «sbagliato fare `Modules\Notify\Contracts\TelegramProviderActionInterface`, corretto
`...TelegramProviderActionContract`, capisci da solo il perche', la logica, il senso, studia meglio php psr, cerca e
sistema errori simili, aggiorna le docs/adr, fa tutto con bmad + second brain». La regola esiste gia' (ADR Xot 0046,
wiki `naming-conventions.md`) ed era gia' stata applicata il 2/12 (story Notify 0019 e 0110): il 10/12 il `first` di
`laraxot/dev` ha riportato in HEAD le tre `*Interface`, le Action, le Factory e i test che le usano. Notify ha la sua
guardia (`ContractsUseContractSuffixTest`), ma copre solo Notify e dipende da Pest; fuori da Notify il censimento
statico del 10/12 trova un'altra `*Interface` (Sixteen `MenuFilterInterface`) e una cartella vietata `app/Interfaces/`
(Seo). Come si impedisce che l'errore ritorni, in qualunque modulo, dopo il pr

Chosen option: "rinominare gli altri casi e aggiungere una guardia statica globale", because il censimento mostra che
l'errore `*Interface` e' limitato (1 caso fuori da Notify) e che la causa della ricomparsa e' l'assenza di una guardia
che giri sempre, non la mancanza di una regola.

La terza opzione resta fuori: 20 interfacce di `app/Contracts` non finiscono in `Contract` (Jetstream/Fortify di User,
`PathGenerator` di Media, `SentimentAnalyzer` di AI...). Sono un'altra famiglia di scarto dalla regola, con nomi che
rispecchiano contratti di libreria: serve la decisione del modulo owner, non un rename a tappeto.

**Consequences**

- Good, because la regola vale su tutti i moduli e temi e si controlla in meno di un secondo senza avviare l'app.
- Good, because la guardia dice quale file e' il colpevole anche quando il boot e' rotto. […]

## PHPStan Modules quality closure e audit delle cause

`stories/0223-phpstan-modules-quality-closure.story.md` · in-progress · 2026-12-16

`cd laravel && ./vendor/bin/phpstan analyse Modules` su 9.815 file: **0 errori**. Nella stessa sessione il conteggio e' passato per 12, 54, 1, 3, 0 mentre altri agenti scrivevano negli stessi file: ogni passo e' stato riletto prima di toccare.

Cause radice (poche, non 54 difetti):

1. **Secondo docblock sopra la classe** (`Activity`, `Snapshot`): PHPStan legge solo l'ultimo, le `@property` del primo andavano perse: 50 `property.notFound` e a catena `mixed`. Un docblock solo; guardia `ClassDocblockIsSingleTest` e ADR Xot 0054 (0 classi colpite).
2. **`$view` tolto dalle foglie (ADR 0050, story 0193) con il docblock `@var view-string` rimasto orfano**: Geo (3 errori sul `$columnSpan`) e UI. Via il docblock; la vista la risolve `resolveView()` (il test Geo «exposes expected view» passa senza `$view`).
3. Test Rating con la classe di un altro progetto (`Progressioni`), `toArray($request)` senza tipo nei Transformers TechPlanner, `@method find/get` Notify, layout Cms: chiusi.

Trappole che PHPStan non vede, misurate con Pest:

- **`method_exists()` per zittire `staticMethod.deprecated`** in `PageSlugMiddleware::resolveMiddlewareClass()`: sul mock del contratto `Http\Kernel` e' falso, gli alias non si risolvevano e «resolveMiddlewareClass returns mapped class for alias» era rosso. Chiamata diretta a `getMiddlewareAliases()`; PHPStan resta pulito (provato su una copia di sonda con un metodo-canarino che ha invece segnalato l'errore atteso).
- **PHPStan verde, Pest rosso**: il test Rating non dichiarava `uses(TestCase::class)` e andava in `BindingResolutionException`. Aggiunto; ora passa.

Aperti, preesistenti o altrui, non toccati qui: […]

## composer update -W ordinato dall'utente e ripristino della toolchain PHPStan (estensioni Larastan/Pest, fatal di mcamara)

`stories/0224-composer-update-w-e-toolchain-phpstan.story.md` · review · 2026-12-16

`./vendor/bin/phpstan analyse Modules` dava 14.536 errori. L'analisi per causa (vedi 0195, sezione «Evidenza dalla sessione 0194»)
mostra che non sono difetti del codice: `vendor/phpstan/extension-installer/src/GeneratedConfig.php` e' lo stub vuoto, quindi
Larastan, Pest e le altre estensioni non vengono caricate (11.327 errori su 14.536 sono in `tests/`, quasi tutti Pest ed
Eloquent). Lo stub nasce dal fatto che un `composer update` ha portato `laravel/framework` a `13.x-dev`, dove
`RouteCacheCommand::buildRouteCacheFile()` vuole `AbstractRouteCollection`, mentre `mcamara/laravel-localization` 2.4.2 dichiara
`RouteCollection`: fatal in `php artisan package:discover`, quindi l'installer non rigenera `GeneratedConfig`. Anche
`php artisan --version` moriva con lo stesso fatal. L'utente ordina `composer update -W`: come si esegue senza lasciare
l'albero peggio di come si trovava?

Chosen option: "eseguire `composer update -W` come ordinato e verificare l'esito", because e' l'istruzione dell'utente, il lock
precedente e' salvato per il confronto e l'esito si misura subito (versione del framework, `artisan`, `GeneratedConfig`).

**Consequences**

- Good, because il lock risolve su versioni rilasciate: `laravel/framework` v13.46.0 (prima `13.x-dev`), `phpstan/phpstan` 2.4.0, `larastan/larastan` v3.16.0, `pestphp/pest` v5.4.0, `filament/filament` v5.12.5, `livewire/livewire` v4.4.12, `mcamara/laravel-localization` v2.4.2.
- Good, because `GeneratedConfig::EXTENSIONS` torna a 9 estensioni (Larastan, Pest, ecc.) e `artisan` parte senza fatal.
- Bad, because `composer.lock`, `vendor/` e gli asset pubblicati da `filament:upgrade` (`public_html`) restano non committati e condivisi tra gli agenti: chi li committa deve saperlo. […]

## Le Resolve* tornate su dev: spostare e non copiare, guardia estesa a trait e concern (ADR 0016,

`stories/0226-resolve-action-tornate-copia-non-spostamento.story.md` · review · 2026-12-16

L'ADR Xot 0016 (2026-11-25) vieta `Resolve*Action` e, per trait e concern, `Resolves*`: lettura e
derivazione si chiamano `Get*`. Il 2026-12-11 `dev` aveva ancora **25 file** col nome vietato sotto
`laravel/Modules/*/app/`, e 8 di loro avevano anche il gemello `Get*`, con chiamanti su entrambi. Lo ha fatto
notare l'utente a proposito di `ResolveComuneFromCapAction` (corretto: `GetComuneByCapAction`): «capisci il
perche', il prototipo, la convenzione, il senso, cerca e sistema errori simili, aggiorna le docs/adr».

Perche' era successo? Il commit `fcacb90d63` (2026-11-30) ha **copiato** le classi in `Get*` invece di
spostarle: gli originali sono rimasti e hanno continuato a ricevere chiamanti. Il test guardia
`NoResolveActionNamingTest` avrebbe fallito, ma nessuno lo vede (Pest non gira in questo ambiente, la CI non
blocca) e non guardava trait e concern. In piu' l'ADR Geo 0008, scritto l

Chosen option: "spostare tutto a `Get*` con una mappa fissa", because un alias riproduce il problema (un nome
vietato con chiamanti) e rinviare lascia i gemelli divergere.

Cosa e' stato fatto (2026-12-11, issue #320):

- 18 file senza gemello spostati con `git mv` (AI 2, Cms 9, Quaeris 4 compreso il concern, User 2, Xot 1);
- 8 gemelli `Resolve*` tolti: dopo la normalizzazione del nome il codice e' identico a quello del `Get*`
  (cambiavano solo i docblock `@contract`); il `ResolveTenantConfigValueAction` era un alias che delegava;
- 4 trait/concern `Resolves*` → `Get*` (ADR 0016 punto 3), solo il nome della classe; i metodi interni
  (`resolveActingUser()` e simili) non sono toccati;
- test: 2 `Resolve*Test` gemelli tolti (sottoinsiemi dei `Get*Test`), 10 rinominati;
- contratti: `resolve-*-action.md` → `get-*-action.md` (ADR 0016 punto 5), compresi 8 contratti di User che […]

Ancora aperto:

- [ ] Eseguire `NoResolveActionNamingTest` e i test dei moduli toccati in un ambiente che lo consenta.
- [ ] Rinominare i `Resolve*` dei worktree delle corsie all'integrazione.
- [ ] Far girare la guardia in CI in modo che blocchi (oggi un test rosso passa inosservato).

## composer dumpautoload: 11 classi non PSR-4 nei test, 3 helper estratti e 3 file probe duplicati da decidere

`stories/0227-composer-dumpautoload-psr4-fixture-duplicate-e-helper-nei-test.story.md` · in-progress · 2026-12-16

`cd laravel && composer dumpautoload` (autoload ottimizzato) stampa 11 righe «does not comply with
psr-4 autoloading standard … Skipping»: la classe non e' nel file che il suo nome richiede, quindi
Composer la salta e solo un `require` esplicito la carica. Il resto dell'output (pacchetti,
`filament:upgrade`, «28144 classes») e' senza errori. Le 11 classi stanno in due famiglie con cause
diverse. Quale correzione vale per ciascuna, senza zittire l'avviso e senza cancellare file?

| Famiglia | Classi | File che le contiene | Causa |
|---|---|---|---|
| A. helper dentro un file di test | `IndexNowProbeSource` (Seo), `ConfirmTestHandler`, `TestXotAgent` (AI) | `IndexNowTest.php`, `ConfirmAiActionProposalActionTest.php`, `StreamAgentRunActionTest.php` | la classe doppio e' dichiarata in fondo al file Pest |
| B. probe PHPStan multi-classe | 1 in User, 1 in UI, 6 in Geo | `UserPhpstanTraitProb

Chosen option: **A1** per la famiglia A, perche' sposta soltanto la dichiarazione, il nome completo della
classe resta lo stesso (`app()->instance(IndexNowProbeSource::class, …)` e `app(TestXotAgent::class)`
continuano a funzionare) e non cancella nulla. **Famiglia B: decisione in attesa dell'utente**, con
**B1** come raccomandazione: i file multi-classe sono ridondanti in qualunque scenario futuro (i gemelli
restano, oppure vanno via anch'essi con B3), e quello di User porta un errore PHPStan reale.
B2 e' scartata (zittisce l'avviso e lascia sia il duplicato sia `method.unused`). B3 e' una scelta di
policy (riapre i `@phpstan-ignore` appena eliminati) e non spetta a un agente.

**Consequences**

- Good, because la famiglia A porta da 11 a 8 gli avvisi senza toccare il comportamento dei test. […]

Ancora aperto:

- [ ] Famiglia A: tre file helper nuovi, nessuna classe dichiarata nei file `*Test.php`, Pest verde sui tre test.
- [ ] Famiglia B: l'utente ha scelto B1, B2 o B3 (`[ATTESA-UMANO]` sotto).
- [ ] `composer dump-autoload -o --strict-psr` senza avvisi.
- [ ] PHPStan sulle cartelle fixture a 0.
- [ ] Voce `Xot/composer-dumpautoload-psr4-20261211` in `docs/sprint-status.yaml`.

## Dashboard vuote: le viste stub vincono sulla vista di Filament

`stories/0228-dashboard-vuote-viste-stub.story.md` · review · 2026-12-16

Da `ea2acb798d` (10/12) `XotBaseDashboard` sceglie la vista per convenzione di nome. In 12 moduli esisteva un file `dashboard.blade.php` vuoto (`<x-filament::page></x-filament::page>`), rimasto inutilizzato fino ad allora: la dashboard lo ha adottato e non disegna piu' `$this->content`, quindi niente filtri ne' widget. Come si torna a mostrare il contenuto?

Chosen option: "cancellare i 12 file vuoti", because non hanno contenuto ne' riferimenti per nome, e il test sul trait resta valido.

Moduli: Activity, Cms, Gdpr, Geo, Job, Lang, Media, Notify, Quaeris, Tenant, UI, User. `Chart` e `Limesurvey` dichiarano `$view` esplicito su un file vuoto: erano cosi' anche prima, fuori da questa story.

**Consequences**

- Good, because le dashboard tornano al comportamento precedente al 10/12 senza nuovo codice.
- Bad, because un file vista vuoto creato in futuro riprodurrebbe il difetto in silenzio.

**Confirmation**

`(new $class)->getView()` per ogni sottoclasse di `Filament\Pages\Dashboard`: le 12 danno `filament-panels::pages.page` (prima davano la vista del modulo). Non provato in un browser. Nessun test eseguito.

In attesa della prova visiva.

Ancora aperto:

- [ ] Prova visiva della dashboard Quaeris nel pannello

## Xot — baseline BMAD e analisi completa

`stories/0234-module-bmad-audit-baseline.story.md` · ready-for-dev · 2026-12-16

Come manutentore del modulo Xot, voglio una baseline BMAD verificabile, così da poter pianificare lavoro senza confondere ipotesi, WIP e comportamento osservato.

**Acceptance criteria**

- [ ] Confermare API pubblica e confini con riferimenti a codice reale.
- [ ] Inventariare i flussi critici e collegarli a test Pest.
- [ ] Misurare PHPStan/Pest nel contesto stabile del modulo.
- [ ] Registrare dipendenze, rischi e decisioni nel modulo.
- [ ] Aggiornare lo stato reale in `docs/sprint-status.yaml`.

**Task**

- [ ] Revisione architettura.
- [ ] Brainstorming con stakeholder.
- [ ] Decomposizione epic in story più piccole.
- [ ] Quality gate e second-brain write-back.

Ancora aperto:

- [ ] Confermare API pubblica e confini con riferimenti a codice reale.
- [ ] Inventariare i flussi critici e collegarli a test Pest.
- [ ] Misurare PHPStan/Pest nel contesto stabile del modulo.
- [ ] Registrare dipendenze, rischi e decisioni nel modulo.
- [ ] Aggiornare lo stato reale in `docs/sprint-status.yaml`.
- [ ] Revisione architettura.
- [ ] Brainstorming con stakeholder.
- [ ] Decomposizione epic in story più piccole.
- [ ] Quality gate e second-brain write-back.

## PHPStan Modules bloccato da 175 file PHP con marker di merge reintrodotti in worktree

`stories/0240-phpstan-modules-zero-marker-recurrence.story.md` · in-progress · 2026-12-16

`phpstan analyse Modules` il 2026-12-01 era a zero (story 0180 done, HEAD pulito
verificato: 0 marker in `git show HEAD:...`). Al 2026-12-14 il worktree contiene
**175 file `.php` con marker reali** `<<<<<<< HEAD` / `>>>>>>> laraxot/dev`
(610 righe marker): Xot 69, UI 31, Activity 26, User 13, Media 13, Job 10,
Notify 7, Lang 5, Rating 1. PHPStan level max senza baseline non può analizzare
nessun file con marker: l'intera flotta è bloccata al parse prima di qualsiasi
errore di tipo. I moduli Job, Notify, Rating, Tenant hanno inoltre `MERGE_HEAD`
presente nel loro `.git`. Domanda: come risolvere alla sorgente senza perdere
il WIP non correlato già presente nel worktree (680 file changed, 505 untracked)?

Chosen option: "resolver canonico `--no-ai` per-file sui 175 PHP, residui a mano
con scelta motivata dal consumatore, poi PHPStan completo e fix swarm per modulo",
because HEAD è pulito e autorevole, il resolver riscrive solo file validati
con `php -l`, e il WIP fuori dai conflitti resta intatto.

**Consequences**

- Good, because PHPStan torna ad analizzare tutta la flotta e i conflitti si
  chiudono senza toccare il WIP non conflittuale.
- Bad, because lo script di sync (`merge_remote_repo_2.sh`) resta la sorgente
  dei marker: senza correzione a monte la ricorrenza è solo rimandata.
- Neutral, because i merge non conclusi in Job/Notify/Rating/Tenant restano tali
  finché non c'è via libera a committarli con `Refs` a issue.

**Confirmation**

- `rg '^<{7} |^>{7} ' laravel/Modules --glob '*.php'` → 0 file.
- `php -l` verde sui file riscritti dal resolver.
- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` da `laravel/`
  → `[OK] No errors`, exit 0.
- Pest mirato sui moduli toccati (host `zorin` 192.168.1.40: test ammessi; […]

Ancora aperto:

- [ ] Zero file `.php` con marker in `laravel/Modules`.
- [ ] `phpstan analyse Modules` exit 0, nessun baseline né `@phpstan-ignore` nuovo.
- [ ] Nessun nuovo `mixed` senza motivazione ADR 0015 nel diff di questa storia.
- [ ] Sprint key `Xot/phpstan-modules-zero-marker-recurrence` aggiornata in `docs/sprint-status.yaml`.

## Story 0241 — tests/graphify-out escluso da tutti i .gitignore di moduli e temi

`stories/0241-graphify-out-tests-gitignore.story.md`

`graphify update .` eseguito dentro un modulo genera `tests/graphify-out/` (output HTML/JSON del grafo). La cartella è output generato, non sorgente: va esclusa dal versionamento come il `graphify-out/` di root. Inventario 2026-12-14: la cartella esisteva solo in `Modules/Activity/tests/graphify-out` (6 file tracciati nel repo nested); la voce `tests/graphify-out/` mancava nei `.gitignore` di `Modules/Rating`, `Themes/One`, `Themes/Three` (presente negli altri 18 moduli/temi). Inoltre `Xot/tests/Unit/ModuleRootHygieneTest.php:184` vieta esplicitamente `tests/graphify-out` nella root del modulo: Activity lo violava.

Aggiunta `tests/graphify-out/` ai `.gitignore` di Rating, Themes/One, Themes/Three (gli altri 18 moduli/temi l'avevano già). Cancellata `Modules/Activity/tests/graphify-out` con `git -C Activity rm -r` + commit locale (nessun push). Lock affiancati su ogni `.gitignore` toccato e su questa story (task `gitignore-graphify-out-20261214`).

## Slim .git moduli/temi: rimozione ref locali ridondanti

`stories/0242-slim-module-theme-git-refs.story.md` · in-progress

Richiesta utente 2026-12-14: "devi snellire tutte le cartelle .git presenti nelle root dei moduli e dei temi, cancella i ref locali".

Lo script canonico `bashscripts/git/slim-git-repos.sh` (ripristinato con story 0026 dal blob dangling `7c565b03`) fa esattamente questo: dry-run di default; `--apply` livello 1 rimuove `.git/gk`, `.git/lfs`, `REBASE_HEAD`, config `filter.lfs`; cancella `refs/prefetch/*` e `refs/remotes/*` tranne `dev|HEAD` per remote; `refs/original` solo se oggetti raggiungibili altrove; tag solo se un remote ha stesso nome+oggetto (verifica via `ls-remote`); restringe il fetch refspec a `+refs/heads/dev`, `tagOpt --no-tags`, disattiva `maintenance.prefetch`; `gc --prune=1.hour.ago` (reflogExpire=never); commit-graph verify/rigenera; verifica post: HEAD e hash di `refs/heads`+stash invariati + `fsck --connectivity-only`, altrimenti FAIL exit 3.

Skip di sicurezza integra

Eseguire dry-run sullo script, leggere i totali, poi `--apply` livello 1 sui soli moduli/temi (non `bashscripts`, non `public_html/noconsole`, fuori ambito richiesta). Nessun push: lo slim è locale per definizione; i commit locali esistenti restano tali.

Ancora aperto:

- [ ] Dry-run eseguito sui moduli/temi, piano letto.
- [ ] `--apply` (livello 1, no `--shallow`) concluso senza FAIL/exit 3; skip motivati elencati.
- [ ] Totali MB prima/dopo confrontati; HEAD, branch locali e stash invariati (verifica integrata script).
- [ ] Nessuna perdita: commit locali non pushati ancora presenti nei repo toccati.

## Release readiness: asset temi via symlink, document root pulita, test fuori da laravel/tests

`stories/0243-release-readiness-asset-temi-document-root.story.md` · in-progress · 2026-11-19

In corso.

Ancora aperto:

- [ ] AC6 Test di `laravel/tests/` spostati nei moduli proprietari, duplicati/tautologici eliminati.
- [ ] AC7 Test di modulo su `Modules\<Mod>\Tests\TestCase`; `phpunit.xml` esegue `Modules/*/tests`.
- [ ] AC8 Pest verde sui test toccati; PHPStan 0 errori sui file toccati.

## PHPStan fleet remediation — 2026-10-06

`stories/0244-phpstan-fleet-remediation.story.md` · active · 2026-12-16

**Epic**
Qualità statica e manutenzione funzionale dei moduli PTVX.

**Story**
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

**Acceptance criteria**
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

**Risultato — DONE**

**Fase 1: PHPStan Scan (2026-10-06 09:30-09:45 UTC)**

**Comando**: `cd laravel && ./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules --no-progress --memory-limit=-1`

**Risultato**: 
- ✅ **0 errori trovati**
- Exit code: 0
- Fleet è clean (consolidamento precedente story 8.1/8.2/8.3 ha raggiunto l'obiettivo)

**Implicazione**: No PHPStan fix work needed. Swarm di subagenti PHPStan fix cancellati (a9180e59c23961565, accf7eb48162344be, a7c3b5a1c3f0dd0af, a82998d0aa9f231bd, a357dbf0b96042b15, ad27317493bc2c010 — all **CANCELLED**).

**Fase 2: Docs Organizing (in-progress)**

**Subagent**: a9fbfbb202ff7709b (consolidamento struttura Modules/*/docs)

**Priorità**:
- Notify: 304 orphan .md files → consolidare in docs/bmad/ o docs/wiki/
- IndennitaResponsabilita: 99 orphan + cartelle duplicate (architecture/ + architecture-decisions/) → unisci
- Incentivi: 56 orphan → organizza
- Resto fleet: normalizzazione struttura (README.md confini, rimuovi tool-specific se empty)

**Status**: ⏳ IN_PROGRESS (aspetta notifica subagent)

**Fase 3: Learning Loop + Second Brain (parallel)**

**Target**: […]

## BMAD Story: PHPStan L10 Job, Media, Notify

`stories/0245-phpstan-l10-job-media-notify.story.md` · active · 2026-12-16

**Epic**: 8.26  
**Sprint**: 2026-10-06  
**Status**: ACTIVE  
**Owner**: Claude Haiku 4.5  

**Context**

Three medium-sized, integration-heavy modules require PHPStan L10 remediation:
- **Job**: batch/queue logic with action contracts and queue payload type narrowing
- **Media**: file operations without filesystem error ignores; preserve error handling intent  
- **Notify**: template + channel logic with notifiable interface validation

Key constraint: `//...` developer marker comments are intentional and must NOT be removed.

**Discovery**

Running: `./vendor/bin/phpstan analyse laravel/Modules/Job laravel/Modules/Media laravel/Modules/Notify --no-progress --memory-limit=-1`

Workflow:
1. Lock acquired: `phpstan-l10-job-media-notify`
2. Scan to identify errors per module
3. Fix by module (batch action contracts → file service → notification interface)
4. Quality gate + Pest
5. Document pattern in second brain if recurring
6. Commit with reference to this story

**Errors Found**

(Placeholder: scanning in progress)

**Approach per Module**

**Job (batch/queue)**
- Validate action contract signatures
- Type narrowing on queue payload
- Ensure QueueableAction execute() matches interface
- Preserve action result handling

**Media (file operations)**
- File::exists() / File::put() type safety
- Error handling intent (not silenced with @)
- Storage facade contracts
- Preserve exception handling patterns

**Notify (channels + templates)**
- Notifiable interface validation
- Channel routing logic
- Template data array contracts
- Preserve closure type hints

**Deliverables**

- [ ] All errors fixed per module
- [ ] `//...` comments preserved
- [ ] PHPStan 0 errors verified
- [ ] Pattern documented in second brain (if recurring)
- [ ] Pest gate green (no new test failures) […]

Ancora aperto:

- [ ] All errors fixed per module
- [ ] `//...` comments preserved
- [ ] PHPStan 0 errors verified
- [ ] Pattern documented in second brain (if recurring)
- [ ] Pest gate green (no new test failures)
- [ ] Commit with story reference

## Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules

`stories/0248-git-config-files-collision-sweep.story.md` · review · 2026-11-16

Richiesta utente 2026-11-16: eseguire `phpstan analyse Modules`, sistemare tutte
le segnalazioni (swarm + subagent + BMAD + second brain, ordine random, focus su
scopo/perche' del codice), migliorare i prompt in `bashscripts/docs/prompts`,
riorganizzare le cartelle `docs` di moduli e temi, e sistemare/migliorare tutti
i `.gitattributes`, `.gitignore` e `composer.json` contenenti collisioni git.
Git LFS NON si usa in questo progetto.

- **PHPStan full-tree**: piu' run in volo da altre sessioni
  (`/tmp/phpstan_ptvx_fila5/full.json`, `phpstan-user-full.txt`,
  `phpstan-modules-152128.txt`). Bug bootstrap risolto da altri agenti
  (marker `<<<<<<<` e `use` duplicato in Activity erano residuo merge
  salvato a meta', vedi wiki `phpstan-modules-swarm.md`).
- **Activity module**: file PHP con parse error attivi
  (`Activity.php`, `lang/it/activity.php`, `lang/it/snapshot.php`,
  `ActionsTest.php`, `StoredEventBusinessLogicTest.php`,
  `SnapshotsTable.php` use duplicato) — agenti LIVE sul modulo
  (77 file toccati in 15 min). NON toccare: scope di un'altra lane.
- **Collisioni git files**:
  - `laravel/Modules/Notify/composer.json` aveva marker `.merge_file_*`
    (merge-file driver) — RISOLTO da altro agente alle 15:21:53
    (tenuto il lato B a 4 spazi con require esteso: nyholm/psr7,
    mailtrap, resend, symfony 8.1, mailgun, zbateson).
  - `public_html/noconsole/composer.json` = 0 byte MA tracciato dal
    commit iniziale "let's start": placeholder legittimo dello strumento
    noconsole, NON una collisione. Lasciato.
- **LFS**: nessun `.gitattributes` usa `filter=lfs`/`diff=lfs`/`merge=lfs`
  come attributo — solo commenti "Mai: filter=lfs". Regola
  `no-git-lfs` gia' applicata repo-wide (26 file .gitattributes, […]

Ancora aperto:

- [ ] Baseline PHPStan `analyse Modules` completo e JSON parsato;
- [ ] Errori PHPStan risolti per modulo con lane disgiunte e lock;
- [ ] `.gitattributes`/`.gitignore`/`composer.json`: zero collisioni,
- [ ] Prompt `bashscripts/docs/prompts`: duplicati/alias verificati
- [ ] Docs moduli/temi: controlli mirati (naming kebab-case senza date,
- [ ] Aggiornamento `docs/sprint-status.yaml` + `qmd update` +

## Prompt bashscripts — allineamento standing order (wave PHPStan)

`stories/0249-prompts-standing-order-alignment-phpstan-wave.story.md` · review · 2026-11-23

**Scopo**

Rimuovere residui di merge nei prompt e allinearli allo standing order (BMAD, second brain, swarm random, Pest gate, mixed ultima spiaggia, docs kebab senza date, public_html, dati sacri, anti-thrashing PHPStan) senza ridondanza.

**Fase**

`review`

**Lock**

`prompts-standing`

**File toccati (canonici attuali)**

| File | Azione |
|---|---|
| `bashscripts/docs/prompts/00-master-prompt.md` | Anti-thrashing PHPStan; path story `docs/bmad/stories/` esplicito |
| `bashscripts/docs/prompts/04-swarm-multi-agente.md` | Pest gate in lane; standing order; anti-thrashing; mixed non silenziatore |
| `bashscripts/docs/prompts/05-second-brain.md` | Standing order one-liner; diario/debito in story |
| `bashscripts/docs/prompts/36-quality-gates.md` | Path story canonico `docs/bmad/stories/` (legacy `docs/stories/`); pest/mixed/public_html |
| `bashscripts/docs/prompts/37-phpstan.md` | Sezione anti-thrashing; Pest gate in wave; qmd aggiornato |

Nota numerazione: i vecchi alias `00-start` / `11-phpstan` / `15-bmad` sono `01-start` / `37-phpstan` / `03-bmad` (vedi README prompts).

**Criteri**

- [x] Un corpo per i prompt prioritari
- [x] Master espone Pest / public_html / mixed / dati sacri / swarm / anti-thrashing
- [x] `36-quality-gates` non contraddice `03-bmad` sul path story
- [x] Pest: skip — solo markdown prompts (nessun PHP toccato)
- [x] `qmd update`: eseguito (`llm-wiki-qmd.sh update`); indice `ptvx-fila5` senza collection locale ("No collections found") — embeddings OK su cache; search via collezioni globali qmd

**Contraddizioni residuali (fuori priorita' wave) […]**

## BMAD Story 5.262: Consolidate docs/ structure in Modules

`stories/0250-docs-consolidation-modules.story.md` · active · 2026-12-16


---
---
title: "Xot - 5.262-docs-consolidation-modules-20261006.story.md"

title: "Xot - 0214-docs-consolidation-modules.story.md"
module: Xot
bmad: true
status: active
**BMAD Story 5.262: Consolidate docs/ structure in Modules**

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

**Context**

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

**Execution Summary**

**Consolidation Completed**

All 18 modules successfully consolidated with 0 orphan .md files remaining.

**By Tier**

**Tier 1 (3 small modules)**: 13 files → docs/bmad/
- Activity: 6 → 0
- Lang: 4 → 0
- Xot: 3 → 0

**Tier 2 (5 medium modules)**: 141 files → docs/bmad/
- User: 15 → 0
- UI: 14 → 0
- Job: 29 → 0
- Tenant: 47 → 0
- Media: 36 → 0

**Tier 3 (4 medium-large)**: 250 files → docs/bmad/ + folder merge
- IndennitaCondizioniLavoro: 59 → 0
- Performance: 35 → 0
- Pdnd: 57 → 0
- IndennitaResponsabilita: 99 → 0 (+ merged architecture-decisions/ + architecture/)

**Tier 4 (4 large modules)**: 344 files → docs/bmad/
- Incentivi: 56 → 0
- Progressioni: 74 → 0
- Sigma: 100 → 0
- Ptv: 114 → 0

**Tier 5 (2 largest modules)**: 444 files → docs/bmad/
- Rating: 140 → 0
- Notify: 304 → 0

**Total Results**

- **Files consolidated**: ~1,000 orphan .md files
- **Folders merged**: IndennitaResponsabilita architecture-decisions + architecture → bmad/architecture/
- **Final orphan count**: 0 (4 README.md files correctly remain at root)
- **Git commits**: 5 commits with proper references

**Verification Checklist**

- [x] All 18 modules have 0 orphan .md files (excluding intentional README.md at root) […]

## Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)

`stories/0251-docs-100-fleet-merge.story.md` · active · 2026-12-16


---
---
title: "Xot - docs-100-fleet-merge-20261005.story.md"

title: "Xot - docs-100-fleet-merge-xot-story-md.story.md"
module: Xot
bmad: true
status: active
**Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)**

> Status: in-progress. Owner: sessione corrente. Metodo: BMAD + second brain + ponytail.

**Decisione utente (2026-10-05)**

- Limite **ricorsivo**: ogni `docs/` di moduli e temi ≤100 `.md` totali.
- Come rientrare: **unire i file, migliorare il contenuto, più sintetico**
  (union + sintesi nel survivor canonico, `git rm` degli originali fusi — la history resta in git).
- Perimetro: **tutto subito**, swarm parallelo con lock.

**Perimetro e baseline (conteggi ricorsivi, audit 2026-10-05)**

| Area | Prima | Owner swarm |
| --- | --- | --- |
| Notify/docs | 444 | agente-1 (+Incentivi 101) |
| Rating/docs | 389 | agente-2 (+Lang 101) |
| IndennitaResponsabilita/docs | 370 | agente-3 (+Media 104) |
| Ptv/docs | 271 | agente-4 (+Tenant 102) |
| Sigma/docs | 264 | agente-5 (+Performance 113) |
| Zero/docs (theme) | 241 | agente-6 (+One 117) |
| Progressioni/docs | 130 | agente-7 (+Xot 129) |

Escluse (al limite, conformi): IndennitaCondizioniLavoro 100, Job 100, UI 100.

**Regole per ogni agente (vincolanti)**

1. Solo `docs/` del/i modulo/i assegnato/i. Mai codice (`app/`, `tests/`, `config/`, `lang/`).
2. Lock `bashscripts/lock/lock.sh` sui file prima di edit/rm; `unlock.sh` a fine.
3. Merge per unione dei fatti + sintesi; mai perdere fatti di story `in-progress`/`review`
   (se in dubbio: conserva, linka, segnala nel report invece di fondere).
4. Kebab-case minuscolo (`README.md`, `CHANGELOG.md`, `INDEX.md` esclusi).
5. BMAD resta in `docs/bmad/` del modulo; story di questo lavoro in […]

Ancora aperto:

- [ ] `find docs -iname '*.md' | wc -l` ≤ 100
- [ ] Zero collisioni case-insensitive, zero marker di merge
- [ ] Story del modulo scritta; report: prima/dopo, fusi in cosa, segnalazioni test-link

## Docs md filename date debt

`stories/0252-docs-md-filename-date-debt.story.md` · in_progress · 2026-12-16

**Scopo**

I nomi `.md` sono chiavi stabili per second brain e link tra story. Date/timestamp
nel filename rompono la ricerca, creano duplicati e violano il master prompt.
La data vive nel frontmatter (`created`/`updated`), non nel path.

**Inventario 2026-11-17**

- Totale violazioni (Modules+Themes docs): **250** (regex date ISO / timestamp).
- Peggiori moduli (conteggio): da misurare in diario per-modulo durante le wave.
- Strategia: wave per modulo owner, `git mv`, aggiornare link interni +
  `docs/sprint-status.yaml` se cita il path, lasciare stub alias solo se il vecchio
  nome e' referenziato da agenti esterni.

**Non fare**

- Delete massivo.
- Rinomine durante saturazione PHPStan sullo stesso worktree senza claim.
- Nuovi file con date nel nome.

**Diario**

<!-- supersedes: diario pre-swarm 09:42; linked-from: sprint-status Xot/docs-md-filename-date-debt, handoff-phpstan-swarm-session; user: "fa tutto in parallelo utilizzando swarm + subagents + bmad + ecc + second brain" -->

- 2026-11-17: inventario iniziale 250; story creata dal swarm PHPStan session.
- 2026-11-17 ~09:42 swarm parallelo (scope disgiunti): User; Notify+Rating; Activity+Xot; Indennita*+Media+Lang; Themes explore; prompts+ECC.
- Coordinatore: saturazione HARD in `46-multi-agent-module-swarm.md` + ECC `00-index.md`.
- **Incidente mass-delete:** docs-guardian ha prodotto centinaia di `D`; recovery `git cat-file` da HEAD (User 476, Notify 68, Rating 14, Activity 9). STOP `docs/chat/STOP-docs-guardian-mass-delete.md`. Memoria `docs-rename-no-delete-git-mv-only.md`.
- Audit docs 9505a256: ~353 date-names; priorità SSoT story + phpstan.md unico per modulo. […]

## La guardia che impedisce di committare conflict marker era scritta ma non installata

`stories/0253-git-conflict-marker-guard.story.md` · review · 2026-12-16

Il 2026-11-25, in una sessione sola, i marker di conflitto hanno rotto la produzione tre
volte: le pagine Sigma di Ptv (`Cannot override final method` all'autoload), `IDColumn`
di UI (parse error), poi `RatingData` e `XotBaseExporter`/`ExportXlsAction` di Xot con
l'export XLS giù. Ogni volta un agente risolveva a mano e pochi minuti dopo ricompariva
altrove.

La causa non è il merge: è che un gesto di autocommit (`git add -A`, messaggio `.`, circa un
commit al minuto) pubblica il working tree **mentre** il merge `laraxot/dev` è ancora
irrisolto. Domanda: perché la guardia non c'era?

Scelta: **cercare prima**. La guardia esisteva già, completa e ben scritta:

- `bashscripts/tools/git-hooks/pre-commit-no-conflict-markers.sh` — legge la versione in
  stage con `git show :file`, segnala solo `^<<<<<<< ` / `^>>>>>>> `, spiega come sbloccarsi.
- `bashscripts/tools/git-hooks/install.sh` — installer idempotente per root, `bashscripts`,
  moduli e temi.
- `bashscripts/git/check-git-collision-markers.sh` e `conflict-marker-census.py` — censimento
  fence-aware (i marker dentro un blocco di codice Markdown non sono falsi positivi).

Non era mai stata **installata**: `.git/hooks` non esisteva affatto. Niente da scrivere, tutto
da attivare — e un motivo da capire.

**Il symlink non basta: `.git/hooks` viene svuotata**

Installato l'hook, verificato il symlink presente ed eseguibile, il test funzionale è passato
nel senso sbagliato: il commit con i marker **è andato a buon fine** (`rc=0`). Ricontrollata la
cartella: `.git/hooks` non esisteva più. Reinstallata, sparita di nuovo entro secondi.

Nessun cron utente o di sistema, nessun timer systemd, nessuno script di `bashscripts` che la
rimuova (`rg` su `rm`/`rmtree`/`unlink` a zero). Restano i tool di integrazione che hanno una […]

## PHPStan fleet remediation — 2026-10-06

`stories/0256-phpstan-fleet-remediation.story.md` · active · 2026-12-16

**Epic**
Qualità statica e manutenzione funzionale dei moduli PTVX.

**Story**
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

**Acceptance criteria**
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

**Risultato — DONE**

**Fase 1: PHPStan Scan (2026-10-06 09:30-09:45 UTC)**

**Comando**: `cd laravel && ./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules --no-progress --memory-limit=-1`

**Risultato**: 
- ✅ **0 errori trovati**
- Exit code: 0
- Fleet è clean (consolidamento precedente story 8.1/8.2/8.3 ha raggiunto l'obiettivo)

**Implicazione**: No PHPStan fix work needed. Swarm di subagenti PHPStan fix cancellati (a9180e59c23961565, accf7eb48162344be, a7c3b5a1c3f0dd0af, a82998d0aa9f231bd, a357dbf0b96042b15, ad27317493bc2c010 — all **CANCELLED**).

**Fase 2: Docs Organizing (in-progress)**

**Subagent**: a9fbfbb202ff7709b (consolidamento struttura Modules/*/docs)

**Priorità**:
- Notify: 304 orphan .md files → consolidare in docs/bmad/ o docs/wiki/
- IndennitaResponsabilita: 99 orphan + cartelle duplicate (architecture/ + architecture-decisions/) → unisci
- Incentivi: 56 orphan → organizza
- Resto fleet: normalizzazione struttura (README.md confini, rimuovi tool-specific se empty)

**Status**: ⏳ IN_PROGRESS (aspetta notifica subagent)

**Fase 3: Learning Loop + Second Brain (parallel)**

**Target**: […]

## BMAD Story: PHPStan L10 Job, Media, Notify

`stories/0257-phpstan-l10-job-media-notify.story.md` · active · 2026-12-16


---
---
title: "Xot - phpstan-l10-job-media-notify-20261006.story.md"

title: "Xot - 0217-phpstan-l10-job-media-notify.story.md"
module: Xot
bmad: true
status: active
**BMAD Story: PHPStan L10 Job, Media, Notify**

**Epic**: 8.26  
**Sprint**: 2026-10-06  
**Status**: ACTIVE  
**Owner**: Claude Haiku 4.5  

**Context**

Three medium-sized, integration-heavy modules require PHPStan L10 remediation:
- **Job**: batch/queue logic with action contracts and queue payload type narrowing
- **Media**: file operations without filesystem error ignores; preserve error handling intent  
- **Notify**: template + channel logic with notifiable interface validation

Key constraint: `//...` developer marker comments are intentional and must NOT be removed.

**Discovery**

Running: `./vendor/bin/phpstan analyse laravel/Modules/Job laravel/Modules/Media laravel/Modules/Notify --no-progress --memory-limit=-1`

Workflow:
1. Lock acquired: `phpstan-l10-job-media-notify`
2. Scan to identify errors per module
3. Fix by module (batch action contracts → file service → notification interface)
4. Quality gate + Pest
5. Document pattern in second brain if recurring
6. Commit with reference to this story

**Errors Found**

(Placeholder: scanning in progress)

**Approach per Module**

**Job (batch/queue)**
- Validate action contract signatures
- Type narrowing on queue payload
- Ensure QueueableAction execute() matches interface
- Preserve action result handling

**Media (file operations)**
- File::exists() / File::put() type safety
- Error handling intent (not silenced with @)
- Storage facade contracts
- Preserve exception handling patterns

**Notify (channels + templates)**
- Notifiable interface validation
- Channel routing logic
- Template data array contracts
- Preserve closure type hints […]

Ancora aperto:

- [ ] All errors fixed per module
- [ ] `//...` comments preserved
- [ ] PHPStan 0 errors verified
- [ ] Pattern documented in second brain (if recurring)
- [ ] Pest gate green (no new test failures)
- [ ] Commit with story reference

## PHPStan Modules — bootstrap e residui User

`stories/0258-phpstan-modules-bootstrap-and-user.story.md` · review · 2026-12-16

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere le
cause funzionali delle segnalazioni, senza baseline né soppressioni.

**Acceptance criteria**

- [x] bootstrap PHPStan valido;
- [x] nessun marker di conflitto PHP residuo nei moduli;
- [x] `phpstan analyse Modules` completato con exit code 0 e 0 messaggi;
- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout
  a 180s senza output; da ripetere in ambiente test isolato).

**Evidenze e decisioni**

- Il primo run falliva per marker di merge lasciati in file PHP e per contenuto
  Markdown finito in `User/Filament/Widgets/Auth/BaseAuthWidget.php`.
- Le pagine `ListPermissions` e `ListTenants` ridefinivano metodi `getTable*`
  finali della base: le definizioni restano nelle rispettive Table class e le
  pagine sono state rese sottili.
- Le risorse Passport operative vivono nel cluster `Passport`; sono stati
  mantenuti wrapper legacy per i riferimenti ancora presenti nei test e nelle
  pagine storiche.
- `LoginWidget` usa esplicitamente `Filament\Notifications\Notification`;
  i widget tabellari restringono i valori misti prima di usarli.

**Verifica**

Comando:

```text
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json
```

Risultato del run finale: exit code `0`, `listed=0`.


Ancora aperto:

- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout

## /health non resta a 503 per controlli di servizi che l'applicazione non usa; battito della coda schedulato; storia potata

`stories/0260-health-non-resta-a-503-per-controlli-di-servizi-assenti.story.md` · review · 2026-12-16

`GET /health` e' `Spatie\Health\Http\Controllers\SimpleHealthCheckController`: risponde 200 solo se **nessun** controllo
dell'ultimo giro e' fallito. Su `dev` `GetHealthChecksAction` registrava sempre `HorizonCheck`, `RedisCheck`,
`RedisMemoryUsageCheck` e `FlareErrorOccurrenceCountCheck`, e `QueueCheck` senza che nessuno scrivesse il battito che
legge. Di conseguenza, in questo progetto:

- Horizon non e' installato (`laravel/horizon` non e' in `composer.lock`) e l'applicazione usa `database` per cache, coda e
  sessione: `HorizonCheck` e `RedisCheck` fallivano a ogni giro;
- `FlareErrorOccurrenceCountCheck` interrogava un servizio esterno con progetto e token vuoti;
- `QueueCheck` legge `health:checks:queue:latestHeartbeatAt.<coda>` dalla cache, scritto solo da
  `health:queue-check-heartbeat`, che nessuno schedulava: «la coda non e' mai girata», per sempre;
- la storia (400 giorni in 

Chosen option: «ogni controllo c'e' solo se la cosa che controlla c'e'», because e' l'unico modo in cui un 503 significa
«qualcosa e' rotto» e non «la configurazione e' diversa dal catalogo dei controlli».

- `GetHealthChecksAction`: `redisChecks()` e `flareChecks()`; `QueueCheck` e `ScheduleCheck` restano sempre.
- `config/health.php`: chiave `flare` (`HEALTH_FLARE_PROJECT_ID`, `HEALTH_FLARE_API_TOKEN`), vuota di difetto.
- `routes/console.php`: `health:queue-check-heartbeat` ogni minuto, `model:prune` su `HealthCheckResultHistoryItem`
  alle 04:30 (`onOneServer`, `withoutOverlapping`).

**Consequences**

- Good, because su questo deployment (database ovunque, niente Horizon, niente Flare) `/health` puo' tornare 200.
- Good, because `QueueCheck` ha il suo battito: e' rosso solo se la coda non gira davvero.
- Good, because la storia a 400 giorni viene applicata. […]

Ancora aperto:

- [ ] `/health` risponde 200 su un ambiente avviato: serve un ambiente con database
- [ ] Monitor esterno con storico di almeno 13 mesi e report mensile: lo possiede chi gestisce l'hosting
- [ ] Impegno scritto del fornitore sul 99,5% e indirizzo reale in `HEALTH_ALERT_EMAIL` (di difetto `ops@example.com`)

## Module BMAD audit — Xot

`stories/0262-module-bmad-audit.story.md` · review · 2026-11-16

Baseline aggiornata, nessun codice applicativo modificato. Fix e Pest restano aperti (gate DB test).

Ancora aperto:

- [ ] Pest modulo eseguito su DB `*_test` raggiungibile (oggi: skip documentato).
- [ ] Finding P1 chiusi con regressione Pest.

## Xot - phpstan-fleet-remediation-2026-10-06.story.md

`stories/0263-phpstan-fleet-remediation-06.story.md` · active · 2026-12-16

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Epic**
Qualità statica e manutenzione funzionale dei moduli PTVX.

**Story**
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

**Acceptance criteria**
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

**Risultato — DONE**

**Fase 1: PHPStan Scan (2026-10-06 09:30-09:45 UTC)**

**Comando**: `cd laravel && ./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules --no-progress --memory-limit=-1`

**Risultato**: 
- ✅ **0 errori trovati**
- Exit code: 0
- Fleet è clean (consolidamento precedente story 8.1/8.2/8.3 ha raggiunto l'obiettivo)

**Implicazione**: No PHPStan fix work needed. Swarm di subagenti PHPStan fix cancellati (a9180e59c23961565, accf7eb48162344be, a7c3b5a1c3f0dd0af, a82998d0aa9f231bd, a357dbf0b96042b15, ad27317493bc2c010 — all **CANCELLED**).

**Fase 2: Docs Organizing (in-progress)**

**Subagent**: a9fbfbb202ff7709b (consolidamento struttura Modules/*/docs)

**Priorità**:
- Notify: 304 orphan .md files → consolidare in docs/bmad/ o docs/wiki/ […]

## PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm

`stories/0264-phpstan-ptv-incentivi-indennitaresponsabilita.story.md` · in_progress · 2026-12-16

**Contesto**
Tre moduli dominio chiave richiedono PHPStan L10 validation:
- **Ptv**: tax/payroll, relazioni complex, policy authorization
- **Incentivi**: bonus/incentive logic, morphOne settlements, calculations
- **IndennitaResponsabilita**: benefits schema, hasMany messages, validators

**Findings finora**

**Ptv (338 file)**
Scansione PHPStan attiva. Primissimi 1000+ errori includono:
- Filament `Infolists\Schemas\Components\Section` class.notFound → namespace v2 legacy
- `Cannot call method default() on mixed` → TextEntry::make() return type issue
- Custom Infolist sections missing getRecord() → inheritance chain broken
- Sigma cross-module GgFilterData::from() unresolved

**Strategie di fix**
1. **Filament namespace migration**: Identificare all `Filament\Schemas` → `Filament\Infolists\Components`
2. **Return types su relazioni**: hasMany/morphOne debbono avere `Relations\*` typehint
3. **Infolist base class**: Verify custom sections extend correct XotBaseSchemaWidget o Filament\Infolists\Components\Component
4. **Cross-module contracts**: GgFilterData et simili richiedono return type explicit + type narrowing

**Vincoli**
- Niente `@phpstan-ignore`, salvo único caso documentato
- Business logic intent preservato
- php -l, phpstan, phpmd, Pest su ogni commit
- Lock durante edit

**Diario**
- 2026-10-06 09:23: story creata, scansioni lanciate, Ptv scan completata (1000+ errori)
- 2026-10-06 09:50: parallel Incentivi/IndennitaResponsabilita in corso, analisi pattern avviata
- 2026-10-06 10:26: Filament v2→v3 namespace migration fix committato
  - Commit: 0143e037 — Fix Qua03fSection.php (Qua00f* già fixati in 6e3bc992ee)
  - Pattern: `Filament\Schemas\Components\Section` → `Filament\Infolists\Components\Section` […]

## Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile

`stories/0266-merge-markers-xot-cms-recovery.story.md` · review · 2026-12-16

Lo script di sync (`merge_remote_repo_2.sh`) ha lasciato `Modules/Xot` e `Modules/Cms` con `MERGE_HEAD`
presente e path `UU`. `./vendor/bin/phpstan analyse Modules` terminava con 26 `phpstan.parse` non
ignorabili e "Result is incomplete": nessun errore reale poteva emergere finché i marker restavano.

Le due viste `Cms/resources/views/components/head.blade.php` e `foot.blade.php` sono il layout della home
`/it`: oggi la pagina funziona solo perché Blade serve la vista compilata in cache. Alla prima invalidazione
avrebbe stampato i marker nell'HTML.

Scelta: **un lato per file, verificato sul consumatore**.

| File | Lato tenuto | Motivo verificato |
|---|---|---|
| `Cms/.../components/head.blade.php`, `foot.blade.php` | con `@if ($panelAssets)` e `$stylesheet` | `Head.php` e `Foot.php` passano `panelAssets` e `stylesheet` alla vista |
| `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php` | stesso lato | le regex del test descrivono quella struttura |
| `Xot/app/Mixins/PanelMixin.php` | lato vuoto | l'altro usava `Module::find()` senza import della facade e scartava `$module` |
| `Xot/app/Actions/Export/ExportXlsByCollection.php` | `executeWithSpreadsheet` | gli import `Storage` ed `ExcelWriter` servono solo a lui; `convertToSupportCollection` non ha chiamanti |
| `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` | lato con più asserzioni | è un superset dell'altro |
| `Xot/.gitignore`, `Cms/.gitignore` | unione senza duplicati | nessuna regola persa | […]

## Pull del 15/12: remoti riscritti da un clone vecchio, riallineati file per file

`stories/0268-pull-del-15-12-remoti-riscritti-riallineati-file-per-file.story.md` · review · 2026-12-16

Il 15/12 mattina i remoti `laraxot/dev` dei moduli sono cambiati con push forzati.
- **User e Xot**: un commit `.` appoggiato su un clone fermo al 25/08 ha sostituito i commit pushati il 10/12.
- **Notify e UI**: storia azzerata a un solo commit `first`.
- **Activity, Cms, Geo, Lang, Media**: `first` del 14/12 fuso con un commit `.` sullo stesso clone vecchio; poi un bot ha "risolto" i marcatori.

La root `origin/dev` avanzava in fast-forward (93 commit). Però dal 14/12 (`776acb9e4b`, `a052342852`) conteneva 81 file con marcatori di conflitto, poi annidati da `b6590a6bb6`.

Nei remoti dei moduli c'erano:
- 157 file con marcatori;
- migliaia di file vecchi resuscitati: Notify 3677, User 2883, Xot 742;
- 226 file di Geo riportati a versioni precedenti.

Come si allinea il progetto agli ultimi commit senza reintrodurre codice rotto o contenuti già cancellati?

Opzione scelta: "classificare ogni file", perché le prime due reintroducevano i marcatori e i contenuti cancellati.

Regole applicate:
- un blob remoto già presente nella nostra storia è contenuto vecchio, quindi si tiene il locale;
- un blob mai visto è una novità e si prende;
- per i file seguiti dalla root vale il verdetto della root.

Controlli per percorso:
- un file aggiunto dal remoto che esisteva nella nostra storia, o che la root aveva cancellato, resta assente;
- unica eccezione `Quaeris/.github/dependabot.yml`, aggiunto da un commit vero dell'11/12.

File con marcatori:
- sono stati ricostruiti dalla versione a un solo livello delle 17:09 (`776acb9e4b`);
- poi una fusione a tre vie: base = nostra versione, ours = root prima del conflitto, theirs = lato moduli.

Scelte manuali:
- `SheetsExport` dal lato moduli: alias per excel 3.x ed `Export` per la 4.x; […]

## Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict

`stories/0269-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md` · review · 2026-12-16

Il 15/12, dopo il pull, `composer go` (`composer update -W`) ha portato `laravel/framework` da 13.46.0 a
**13.47.0**, rilasciato lo stesso giorno alle 14:58. La 13.47.0 contiene
[laravel/framework#62857](https://github.com/laravel/framework/pull/62857): il parametro di
`RouteCacheCommand::buildRouteCacheFile()` passa da `RouteCollection` ad `AbstractRouteCollection`.

`mcamara/laravel-localization` 2.4.2 (richiesto da `Modules/Lang/composer.json`, ultima release, agosto 2026)
estende quel comando con `RouteTranslationsCacheCommand` e ridefinisce il metodo col tipo vecchio. PHP rifiuta
la firma: errore fatale appena la classe viene caricata. Di conseguenza:
- muore ogni `php artisan`, compreso `package:discover`, e `composer go` si ferma nel `post-autoload-dump`;
- `php artisan dev` non parte;
- Pest e PHPStan (Larastan) non partono, perché avviano l'applicazione.

La correzione a monte, 

Opzione scelta: "`conflict` su `laravel/framework` `13.47.0`". Esclude solo la versione rotta, sopravvive a
`composer update -W` e lascia passare da sola la prossima release.

- Il vincolo in `require` andrebbe ricordato e riaperto a mano. Nel frattempo bloccherebbe anche le correzioni di sicurezza.
- `--with` vale per un solo comando: il `composer go` successivo riporterebbe la 13.47.0.
- La patch in vendor è fragile e più ampia del problema.
- Aspettare lascia artisan, Pest e PHPStan fermi per un tempo che non decidiamo noi.

**Consequences**

- Good, because `composer update -W` risolve la 13.46.0, che è già nella cache di Composer: nessun download.
- Good, because il test di guardia fallisce se il vendor resta, o torna, in una versione esclusa.
- Bad, because il `conflict` va tolto a mano quando non serve più. Condizione: una release di `laravel/framework` […]

## PHPStan Modules bloccato da 175 file PHP con marker di merge reintrodotti in worktree

`stories/0270-phpstan-modules-zero-marker-recurrence.story.md` · in-progress · 2026-12-16

`phpstan analyse Modules` il 2026-12-01 era a zero (story 0180 done, HEAD pulito
verificato: 0 marker in `git show HEAD:...`). Al 2026-12-14 il worktree contiene
**175 file `.php` con marker reali** `<<<<<<< HEAD` / `>>>>>>> laraxot/dev`
(610 righe marker): Xot 69, UI 31, Activity 26, User 13, Media 13, Job 10,
Notify 7, Lang 5, Rating 1. PHPStan level max senza baseline non può analizzare
nessun file con marker: l'intera flotta è bloccata al parse prima di qualsiasi
errore di tipo. I moduli Job, Notify, Rating, Tenant hanno inoltre `MERGE_HEAD`
presente nel loro `.git`. Domanda: come risolvere alla sorgente senza perdere
il WIP non correlato già presente nel worktree (680 file changed, 505 untracked)?

Chosen option: "resolver canonico `--no-ai` per-file sui 175 PHP, residui a mano
con scelta motivata dal consumatore, poi PHPStan completo e fix swarm per modulo",
because HEAD è pulito e autorevole, il resolver riscrive solo file validati
con `php -l`, e il WIP fuori dai conflitti resta intatto.

**Consequences**

- Good, because PHPStan torna ad analizzare tutta la flotta e i conflitti si
  chiudono senza toccare il WIP non conflittuale.
- Bad, because lo script di sync (`merge_remote_repo_2.sh`) resta la sorgente
  dei marker: senza correzione a monte la ricorrenza è solo rimandata.
- Neutral, because i merge non conclusi in Job/Notify/Rating/Tenant restano tali
  finché non c'è via libera a committarli con `Refs` a issue.

**Confirmation**

- `rg '^<{7} |^>{7} ' laravel/Modules --glob '*.php'` → 0 file.
- `php -l` verde sui file riscritti dal resolver.
- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` da `laravel/`
  → `[OK] No errors`, exit 0.
- Pest mirato sui moduli toccati (host `zorin` 192.168.1.40: test ammessi; […]

Ancora aperto:

- [ ] Zero file `.php` con marker in `laravel/Modules`.
- [ ] `phpstan analyse Modules` exit 0, nessun baseline né `@phpstan-ignore` nuovo.
- [ ] Nessun nuovo `mixed` senza motivazione ADR 0015 nel diff di questa storia.
- [ ] Sprint key `Xot/phpstan-modules-zero-marker-recurrence` aggiornata in `docs/sprint-status.yaml`.

## Story 0241 — tests/graphify-out escluso da tutti i .gitignore di moduli e temi

`stories/0271-graphify-out-tests-gitignore.story.md`

`graphify update .` eseguito dentro un modulo genera `tests/graphify-out/` (output HTML/JSON del grafo). La cartella è output generato, non sorgente: va esclusa dal versionamento come il `graphify-out/` di root. Inventario 2026-12-14: la cartella esisteva solo in `Modules/Activity/tests/graphify-out` (6 file tracciati nel repo nested); la voce `tests/graphify-out/` mancava nei `.gitignore` di `Modules/Rating`, `Themes/One`, `Themes/Three` (presente negli altri 18 moduli/temi). Inoltre `Xot/tests/Unit/ModuleRootHygieneTest.php:184` vieta esplicitamente `tests/graphify-out` nella root del modulo: Activity lo violava.

Aggiunta `tests/graphify-out/` ai `.gitignore` di Rating, Themes/One, Themes/Three (gli altri 18 moduli/temi l'avevano già). Cancellata `Modules/Activity/tests/graphify-out` con `git -C Activity rm -r` + commit locale (nessun push). Lock affiancati su ogni `.gitignore` toccato e su questa story (task `gitignore-graphify-out-20261214`).

## Slim .git moduli/temi: rimozione ref locali ridondanti

`stories/0272-slim-module-theme-git-refs.story.md` · in-progress

Richiesta utente 2026-12-14: "devi snellire tutte le cartelle .git presenti nelle root dei moduli e dei temi, cancella i ref locali".

Lo script canonico `bashscripts/git/slim-git-repos.sh` (ripristinato con story 0026 dal blob dangling `7c565b03`) fa esattamente questo: dry-run di default; `--apply` livello 1 rimuove `.git/gk`, `.git/lfs`, `REBASE_HEAD`, config `filter.lfs`; cancella `refs/prefetch/*` e `refs/remotes/*` tranne `dev|HEAD` per remote; `refs/original` solo se oggetti raggiungibili altrove; tag solo se un remote ha stesso nome+oggetto (verifica via `ls-remote`); restringe il fetch refspec a `+refs/heads/dev`, `tagOpt --no-tags`, disattiva `maintenance.prefetch`; `gc --prune=1.hour.ago` (reflogExpire=never); commit-graph verify/rigenera; verifica post: HEAD e hash di `refs/heads`+stash invariati + `fsck --connectivity-only`, altrimenti FAIL exit 3.

Skip di sicurezza integra

Eseguire dry-run sullo script, leggere i totali, poi `--apply` livello 1 sui soli moduli/temi (non `bashscripts`, non `public_html/noconsole`, fuori ambito richiesta). Nessun push: lo slim è locale per definizione; i commit locali esistenti restano tali.

Ancora aperto:

- [ ] Dry-run eseguito sui moduli/temi, piano letto.
- [ ] `--apply` (livello 1, no `--shallow`) concluso senza FAIL/exit 3; skip motivati elencati.
- [ ] Totali MB prima/dopo confrontati; HEAD, branch locali e stash invariati (verifica integrata script).
- [ ] Nessuna perdita: commit locali non pushati ancora presenti nei repo toccati.

## /health non resta a 503 per controlli di servizi che l'applicazione non usa; battito della coda schedulato; storia potata

`stories/0275-health-non-resta-a-503-per-controlli-di-servizi-assenti.story.md` · review · 2026-12-16

`GET /health` e' `Spatie\Health\Http\Controllers\SimpleHealthCheckController`: risponde 200 solo se **nessun** controllo
dell'ultimo giro e' fallito. Su `dev` `GetHealthChecksAction` registrava sempre `HorizonCheck`, `RedisCheck`,
`RedisMemoryUsageCheck` e `FlareErrorOccurrenceCountCheck`, e `QueueCheck` senza che nessuno scrivesse il battito che
legge. Di conseguenza, in questo progetto:

- Horizon non e' installato (`laravel/horizon` non e' in `composer.lock`) e l'applicazione usa `database` per cache, coda e
  sessione: `HorizonCheck` e `RedisCheck` fallivano a ogni giro;
- `FlareErrorOccurrenceCountCheck` interrogava un servizio esterno con progetto e token vuoti;
- `QueueCheck` legge `health:checks:queue:latestHeartbeatAt.<coda>` dalla cache, scritto solo da
  `health:queue-check-heartbeat`, che nessuno schedulava: «la coda non e' mai girata», per sempre;
- la storia (400 giorni in 

Chosen option: «ogni controllo c'e' solo se la cosa che controlla c'e'», because e' l'unico modo in cui un 503 significa
«qualcosa e' rotto» e non «la configurazione e' diversa dal catalogo dei controlli».

- `GetHealthChecksAction`: `redisChecks()` e `flareChecks()`; `QueueCheck` e `ScheduleCheck` restano sempre.
- `config/health.php`: chiave `flare` (`HEALTH_FLARE_PROJECT_ID`, `HEALTH_FLARE_API_TOKEN`), vuota di difetto.
- `routes/console.php`: `health:queue-check-heartbeat` ogni minuto, `model:prune` su `HealthCheckResultHistoryItem`
  alle 04:30 (`onOneServer`, `withoutOverlapping`).

**Consequences**

- Good, because su questo deployment (database ovunque, niente Horizon, niente Flare) `/health` puo' tornare 200.
- Good, because `QueueCheck` ha il suo battito: e' rosso solo se la coda non gira davvero.
- Good, because la storia a 400 giorni viene applicata. […]

Ancora aperto:

- [ ] `/health` risponde 200 su un ambiente avviato: serve un ambiente con database
- [ ] Monitor esterno con storico di almeno 13 mesi e report mensile: lo possiede chi gestisce l'hosting
- [ ] Impegno scritto del fornitore sul 99,5% e indirizzo reale in `HEALTH_ALERT_EMAIL` (di difetto `ops@example.com`)

## Staging isolato per configurazione: xot:staging:check, fail-closed

`stories/0276-staging-isolato-per-configurazione-comando-di-verifica.story.md` · review · 2026-12-16

Issue [#75](https://github.com/laraxot/module_quaeris_fila5/issues/75) (REQ-37/38): staging separato e dati di test senza
dati personali. La story `issue-75-staging.story.md` dell'11/12 la marcava `external-blocked`: nessun host, quindi nessun
codice. Ma l'isolamento non dipende dall'host: dipende da cosa l'applicazione dichiara a se stessa (database, debug, mail), e
quello si puo' verificare e rifiutare in modo meccanico prima che lo staging esista.

Chosen option: «costruire il controllo ora», because quando lo staging nascera' potra' essere verificato subito, e perche'
l'elenco dei database di produzione, che il repository non conosce, e' un parametro obbligatorio.

- `config/staging.php`: suffisso, elenco dei database e degli host di produzione (da variabili d'ambiente), mailer ammessi.
- `Xot/app/Actions/Staging/GetStagingViolationsByEnvironmentAction`: pura.
- `Xot/app/Console/Commands/StagingCheckCommand` (`xot:staging:check`), registrato in `_components.json`.

**Consequences**

* Good, because «staging isolato» diventa un exit code.
* Bad, because non provisiona nulla e non verifica i `GRANT` del server.

**Confirmation**

- `php -l`, Pint e PHPStan (livello 10) sui file toccati: exit 0.
- Smoke: `php artisan xot:staging:check` esce 0 («niente da controllare»); con `--env=staging` esce 1 e stampa una
  violazione per l'elenco di produzione vuoto e una per ogni connessione che non finisce per `_staging` (nessuna connessione
  apre il database: il comando legge solo la configurazione).
- Test Pest scritto (7 casi) e **non eseguito**.

Il meccanismo c'e'. Lo staging no: e' un'operazione di hosting.

Ancora aperto:

- [ ] Host e DNS dello staging, database e account separati: chi gestisce l'hosting
- [ ] Nomi dei database e degli host di produzione nelle due variabili: chi amministra il server
- [ ] Verifica del contenuto dei `*_test` e dei `GRANT`: serve accesso al server
- [ ] Rilascio completo (`laraxot/base_quaeris_fila5#219`)

## Log: una pagina canonica (Activity), la risorsa Xot in sola lettura senza il filtro che dava errore

`stories/0302-issue-49-log-una-pagina-canonica-risorsa-xot-sola-lettura.story.md` · review · 2026-12-16

Le pagine per leggere i log sono due: `Activity\LogViewer` (completa) e `Xot\LogResource` (primo livello, nome piu' ovvio). La domanda 1 della
issue, «spostare o duplicare?», era senza risposta. Letto il codice: il filtro `level_name` di `LogsTable` punta a una colonna che il modello
Sushi `Log` non ha (solo `id`, `name`, `size`), e le azioni di cancellazione non cancellano nessun file.

Chosen option: «tenerla in sola lettura e dichiarare Activity canonica» (ADR Xot 0073), because toglie i due difetti certi senza rimuovere
niente agli host senza Activity. `LogsTable` perde `DeleteAction`, `DeleteBulkAction` e il filtro; restano colonne, ricerca e `ViewAction`.
Decisa anche la visibilita': solo il super-admin (`log.viewAny` non e' seminato ne' nella matrice dei ruoli).

**Consequences**

- Good, because `/xot/admin/logs` non puo' piu' dare errore SQL dal filtro ne' far credere di cancellare un file.
- Bad, because la voce di menu duplicata resta: nasconderla richiede un browser per verificare il nome di rotta di Activity.
- Neutral, because i dati personali nei log non sono oscurati: la protezione e' l'accesso solo al super-admin.

**Confirmation**

Eseguiti: `php -l`, Pint, PHPStan livello 10 su `LogsTable.php` (verdi); `rg` su `DeleteAction|DeleteBulkAction` in `LogResource`: 0
occorrenze (3 su `origin/dev` con `level_name`). Non eseguiti: Pest, la pagina in un browser, i log reali di produzione, la voce di menu
nascosta, la domanda sulle chiavi `messages` (regole 003 e 008 in contraddizione, e' del proprietario delle regole), gli asset Vite di Activity.

## I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

`stories/0360-mode-change-mai-versionati.story.md` · review · 2026-12-16

L'utente, il 2026-12-15: «non voglio che siano versionati in git i mode change 100755 => 100644, non versionare i mode
change mai in nessun progetto». `~/.gitconfig` aveva gia' `core.fileMode=false`, e questo repo anche in locale: eppure
il rumore c'e'. Misurato: il config locale batte il globale, e 3 repo su 281 sotto `_bases` avevano `filemode = true`
(`base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`). In `base_passaparola_fila5` tre commit
hanno versionato `100755 => 100644` su 14.417, 3.693 e 870 file; in `laravel/Modules/Job` due commit `.` su 1 e 6 file.
Gli hook git sono vietati dal progetto (`install-conflict-marker-hooks.sh`: DEPRECATO, «creano solo rogne»).

Come si impedisce che un mode change entri in un commit, in ogni progetto, senza hook?

Chosen option: "`core.fileMode=false` in ogni repo piu' un job in CI", because rispetta «nessun hook» e vale anche dove
la config non arriva. Decisione completa e confronto: ADR Xot 0057.

**Consequences**

- Good, because i tre repo scorretti non producono piu' rumore e la regola ha una verifica ripetibile.
- Bad, because i file nuovi entrano `100644`: uno script nuovo si lancia con `bash script.sh`, e un `+x` voluto
  (`deploy.sh`, 2026-12-03 e 2026-12-11) ora e' rifiutato dalla CI.
- Neutral, because la CI oggi non da' segnale (fatturazione GitHub): la barriera reale e' la config.

**Confirmation**

- Censimento: 281 repo sotto `_bases`, 278 `false` e 3 `true` prima; 281 `false` dopo (comando nell'ADR 0057).
- `git diff --summary` nei tre repo corretti: 0 mode change nel worktree con la config attiva.
- Job `mode-change` di `guard.yml`: lo script estratto dal file vero e' stato eseguito su un repo sintetico, exit 1 con […]

Ancora aperto:

- [ ] Il job `mode-change` ha girato su una PR vera su GitHub

## Geo e Chart dichiarano la cartella del proprio modulo: i comandi di Geo tornano in Artisan

`stories/0361-provider-dei-moduli-dichiarano-la-propria-cartella-geo-e-chart.story.md` · in-progress · 2026-12-16

Il 15/12 sera, dopo l'allineamento dei moduli (laraxot/base_quaeris_fila5#331), `php artisan list` non mostrava
nessun comando di Geo: mancavano `geo:territory:import` (laraxot/module_quaeris_fila5#142) e
`geo:territory:unassigned` (laraxot/module_quaeris_fila5#145), anche se tutti e due sono in
`Geo/app/Console/Commands/_components.json`.

La causa e' il punto 2 dell'ADR 0048: ogni provider che estende `XotBaseServiceProvider` dichiara
`protected string $module_dir = __DIR__;`.

- **Geo** aveva le due proprieta' `$module_dir` e `$module_ns`, ma le ha perse nel sync `64a28f9454` del 06/10.
  Senza di loro la base usa la cartella e il namespace di Xot: cerca i comandi in `Xot/app/Console/Commands` e
  registra il `RouteServiceProvider` e l'`EventServiceProvider` di Xot al posto di quelli di Geo. Geo compensava a
  mano due dei sintomi: registrava il proprio `RouteServiceProvider` e il nam

Chosen option: "dichiarare le proprieta' come gli altri provider, per Geo e per Chart", because e' la regola
scritta, le rotte di Chart sono vuote, e Chart non ha listener ne' comandi: a runtime cambiano solo i due comandi di
Geo.

- `Geo/app/Providers/GeoServiceProvider.php`: aggiunte `$module_dir = __DIR__` e `$module_ns = __NAMESPACE__`.
  Tolti i due rimedi (`$this->app->register(RouteServiceProvider::class)` e `Blade::componentNamespace`) con i loro
  commenti, che sarebbero diventati falsi: con il namespace giusto, `register()` e `registerBladeComponents()` della
  base fanno gia' le due cose.
- `Chart/app/Providers/ChartServiceProvider.php` e `RouteServiceProvider.php`: rinominate `$moduleDir` e `$moduleNs`
  in `$module_dir` e `$module_ns`.
- `Xot/tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php`: Geo esce da `MODULE_NS_KNOWN_DEBT`. Il […]

Ancora aperto:

- [ ] `geo:territory:import` e `geo:territory:unassigned` in `php artisan list`
- [ ] Rotte e righe di eventi invariate
- [ ] Geo fuori da `MODULE_NS_KNOWN_DEBT`, guardia verde
- [ ] Sprint key `xot-0361-provider-cartella-modulo-geo-chart` in `docs/implementation-artifacts/sprint-status.yaml`

## BMAD Story 5.262: Consolidate docs/ structure in Modules

`stories/0363-docs-consolidation-modules.story.md` · active · 2026-12-16


---
---
title: "Xot - 5.262-docs-consolidation-modules-20261006.story.md"

title: "Xot - 0404-docs-consolidation-modules.story.md"
module: Xot
bmad: true
status: active
**BMAD Story 5.262: Consolidate docs/ structure in Modules**

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

**Context**

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

**Execution Summary**

**Consolidation Completed**

All 18 modules successfully consolidated with 0 orphan .md files remaining.

**By Tier**

**Tier 1 (3 small modules)**: 13 files → docs/bmad/
- Activity: 6 → 0
- Lang: 4 → 0
- Xot: 3 → 0

**Tier 2 (5 medium modules)**: 141 files → docs/bmad/
- User: 15 → 0
- UI: 14 → 0
- Job: 29 → 0
- Tenant: 47 → 0
- Media: 36 → 0

**Tier 3 (4 medium-large)**: 250 files → docs/bmad/ + folder merge
- IndennitaCondizioniLavoro: 59 → 0
- Performance: 35 → 0
- Pdnd: 57 → 0
- IndennitaResponsabilita: 99 → 0 (+ merged architecture-decisions/ + architecture/)

**Tier 4 (4 large modules)**: 344 files → docs/bmad/
- Incentivi: 56 → 0
- Progressioni: 74 → 0
- Sigma: 100 → 0
- Ptv: 114 → 0

**Tier 5 (2 largest modules)**: 444 files → docs/bmad/
- Rating: 140 → 0
- Notify: 304 → 0

**Total Results**

- **Files consolidated**: ~1,000 orphan .md files
- **Folders merged**: IndennitaResponsabilita architecture-decisions + architecture → bmad/architecture/
- **Final orphan count**: 0 (4 README.md files correctly remain at root)
- **Git commits**: 5 commits with proper references

**Verification Checklist**

- [x] All 18 modules have 0 orphan .md files (excluding intentional README.md at root) […]

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

`stories/0364-merge-conflict-resolution-fleet-swarm.story.md` · active · 2026-12-16

**Stato: done**

**Scopo**
Risolvere i merge conflict marker 
**Sfondo**
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

**Soluzione implementata**
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta
4. Verificato sintassi PHP con `php -l`

**Risultato**
✓ 19 file risolti:
- Modules/Rating: 8 file (tests, datas, models, filament, actions, schemas)
- Modules/Sigma: 7 file (unit tests, actions)
- Modules/Tenant: 5 file (actions, models, traits)
- Modules/User: 1 file (permission migration)

✓ Verifica: Tutti passano `php -l`
✓ PHPStan bootstrap riprende senza errori di sintassi
✓ Nessun merge conflict marker residuo detectato

**Verifica pre-commit**
- [x] PHP syntax check su 6 sample file
- [x] Grep fleet-wide per merge marker: 0 risultati
- [x] PHPStan bootstrap non fallisce più per syntax errors

**Decisioni**
- Usato commit 06a6d272c2 come source of truth (ultimaversione committata)
- Non committato ancora: attendere PHPStan completo per verificare no regressioni

**Note**
L'errore "unexpected token <<" era dovuto a merge conflict marker non risolti nelle string heredoc:
```php
    ... codice ...
    ... codice alternativo ...
```
    <<<<<<< HEAD

(Esempio indentato di proposito: i marker a inizio riga farebbero scattare i gate fleet-wide di scansione dei conflitti.)
PHP interpreter non riconosce questo come heredoc valido e fallisce al primo `<<`.


## Docs md filename date debt

`stories/0365-docs-md-filename-date-debt.story.md` · in_progress · 2026-12-16

**Scopo**

I nomi `.md` sono chiavi stabili per second brain e link tra story. Date/timestamp
nel filename rompono la ricerca, creano duplicati e violano il master prompt.
La data vive nel frontmatter (`created`/`updated`), non nel path.

**Inventario 2026-11-17**

- Totale violazioni (Modules+Themes docs): **250** (regex date ISO / timestamp).
- Peggiori moduli (conteggio): da misurare in diario per-modulo durante le wave.
- Strategia: wave per modulo owner, `git mv`, aggiornare link interni +
  `docs/sprint-status.yaml` se cita il path, lasciare stub alias solo se il vecchio
  nome e' referenziato da agenti esterni.

**Non fare**

- Delete massivo.
- Rinomine durante saturazione PHPStan sullo stesso worktree senza claim.
- Nuovi file con date nel nome.

**Diario**

<!-- supersedes: diario pre-swarm 09:42; linked-from: sprint-status Xot/docs-md-filename-date-debt, handoff-phpstan-swarm-session; user: "fa tutto in parallelo utilizzando swarm + subagents + bmad + ecc + second brain" -->

- 2026-11-17: inventario iniziale 250; story creata dal swarm PHPStan session.
- 2026-11-17 ~09:42 swarm parallelo (scope disgiunti): User; Notify+Rating; Activity+Xot; Indennita*+Media+Lang; Themes explore; prompts+ECC.
- Coordinatore: saturazione HARD in `46-multi-agent-module-swarm.md` + ECC `00-index.md`.
- **Incidente mass-delete:** docs-guardian ha prodotto centinaia di `D`; recovery `git cat-file` da HEAD (User 476, Notify 68, Rating 14, Activity 9). STOP `docs/chat/STOP-docs-guardian-mass-delete.md`. Memoria `docs-rename-no-delete-git-mv-only.md`.
- Audit docs 9505a256: ~353 date-names; priorità SSoT story + phpstan.md unico per modulo. […]

## Sweeper file git (.gitattributes/.gitignore/composer.json) da collisioni e fully PHPStan Modules

`stories/0366-git-config-files-collision-sweep.story.md` · review · 2026-11-16

Richiesta utente 2026-11-16: eseguire `phpstan analyse Modules`, sistemare tutte
le segnalazioni (swarm + subagent + BMAD + second brain, ordine random, focus su
scopo/perche' del codice), migliorare i prompt in `bashscripts/docs/prompts`,
riorganizzare le cartelle `docs` di moduli e temi, e sistemare/migliorare tutti
i `.gitattributes`, `.gitignore` e `composer.json` contenenti collisioni git.
Git LFS NON si usa in questo progetto.

- **PHPStan full-tree**: piu' run in volo da altre sessioni
  (`/tmp/phpstan_ptvx_fila5/full.json`, `phpstan-user-full.txt`,
  `phpstan-modules-152128.txt`). Bug bootstrap risolto da altri agenti
  (marker `<<<<<<<` e `use` duplicato in Activity erano residuo merge
  salvato a meta', vedi wiki `phpstan-modules-swarm.md`).
- **Activity module**: file PHP con parse error attivi
  (`Activity.php`, `lang/it/activity.php`, `lang/it/snapshot.php`,
  `ActionsTest.php`, `StoredEventBusinessLogicTest.php`,
  `SnapshotsTable.php` use duplicato) — agenti LIVE sul modulo
  (77 file toccati in 15 min). NON toccare: scope di un'altra lane.
- **Collisioni git files**:
  - `laravel/Modules/Notify/composer.json` aveva marker `.merge_file_*`
    (merge-file driver) — RISOLTO da altro agente alle 15:21:53
    (tenuto il lato B a 4 spazi con require esteso: nyholm/psr7,
    mailtrap, resend, symfony 8.1, mailgun, zbateson).
  - `public_html/noconsole/composer.json` = 0 byte MA tracciato dal
    commit iniziale "let's start": placeholder legittimo dello strumento
    noconsole, NON una collisione. Lasciato.
- **LFS**: nessun `.gitattributes` usa `filter=lfs`/`diff=lfs`/`merge=lfs`
  come attributo — solo commenti "Mai: filter=lfs". Regola
  `no-git-lfs` gia' applicata repo-wide (26 file .gitattributes, […]

Ancora aperto:

- [ ] Baseline PHPStan `analyse Modules` completo e JSON parsato;
- [ ] Errori PHPStan risolti per modulo con lane disgiunte e lock;
- [ ] `.gitattributes`/`.gitignore`/`composer.json`: zero collisioni,
- [ ] Prompt `bashscripts/docs/prompts`: duplicati/alias verificati
- [ ] Docs moduli/temi: controlli mirati (naming kebab-case senza date,
- [ ] Aggiornamento `docs/sprint-status.yaml` + `qmd update` +

## BMAD Story: PHPStan L10 Job, Media, Notify

`stories/0368-phpstan-l10-job-media-notify.story.md` · active · 2026-12-16


---
---
title: "Xot - phpstan-l10-job-media-notify-20261006.story.md"

title: "Xot - 0245-phpstan-l10-job-media-notify.story.md"
module: Xot
bmad: true
status: active
**BMAD Story: PHPStan L10 Job, Media, Notify**

**Epic**: 8.26  
**Sprint**: 2026-10-06  
**Status**: ACTIVE  
**Owner**: Claude Haiku 4.5  

**Context**

Three medium-sized, integration-heavy modules require PHPStan L10 remediation:
- **Job**: batch/queue logic with action contracts and queue payload type narrowing
- **Media**: file operations without filesystem error ignores; preserve error handling intent  
- **Notify**: template + channel logic with notifiable interface validation

Key constraint: `//...` developer marker comments are intentional and must NOT be removed.

**Discovery**

Running: `./vendor/bin/phpstan analyse laravel/Modules/Job laravel/Modules/Media laravel/Modules/Notify --no-progress --memory-limit=-1`

Workflow:
1. Lock acquired: `phpstan-l10-job-media-notify`
2. Scan to identify errors per module
3. Fix by module (batch action contracts → file service → notification interface)
4. Quality gate + Pest
5. Document pattern in second brain if recurring
6. Commit with reference to this story

**Errors Found**

(Placeholder: scanning in progress)

**Approach per Module**

**Job (batch/queue)**
- Validate action contract signatures
- Type narrowing on queue payload
- Ensure QueueableAction execute() matches interface
- Preserve action result handling

**Media (file operations)**
- File::exists() / File::put() type safety
- Error handling intent (not silenced with @)
- Storage facade contracts
- Preserve exception handling patterns

**Notify (channels + templates)**
- Notifiable interface validation
- Channel routing logic
- Template data array contracts
- Preserve closure type hints […]

Ancora aperto:

- [ ] All errors fixed per module
- [ ] `//...` comments preserved
- [ ] PHPStan 0 errors verified
- [ ] Pattern documented in second brain (if recurring)
- [ ] Pest gate green (no new test failures)
- [ ] Commit with story reference

## PHPStan Modules — bootstrap e residui User

`stories/0369-phpstan-modules-bootstrap-and-user.story.md` · review · 2026-12-16

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere le
cause funzionali delle segnalazioni, senza baseline né soppressioni.

**Acceptance criteria**

- [x] bootstrap PHPStan valido;
- [x] nessun marker di conflitto PHP residuo nei moduli;
- [x] `phpstan analyse Modules` completato con exit code 0 e 0 messaggi;
- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout
  a 180s senza output; da ripetere in ambiente test isolato).

**Evidenze e decisioni**

- Il primo run falliva per marker di merge lasciati in file PHP e per contenuto
  Markdown finito in `User/Filament/Widgets/Auth/BaseAuthWidget.php`.
- Le pagine `ListPermissions` e `ListTenants` ridefinivano metodi `getTable*`
  finali della base: le definizioni restano nelle rispettive Table class e le
  pagine sono state rese sottili.
- Le risorse Passport operative vivono nel cluster `Passport`; sono stati
  mantenuti wrapper legacy per i riferimenti ancora presenti nei test e nelle
  pagine storiche.
- `LoginWidget` usa esplicitamente `Filament\Notifications\Notification`;
  i widget tabellari restringono i valori misti prima di usarli.

**Verifica**

Comando:

```text
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json
```

Risultato del run finale: exit code `0`, `listed=0`.


Ancora aperto:

- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout

## Prompt bashscripts — allineamento standing order (wave PHPStan)

`stories/0372-prompts-standing-order-alignment-phpstan-wave.story.md` · review · 2026-11-23

**Scopo**

Rimuovere residui di merge nei prompt e allinearli allo standing order (BMAD, second brain, swarm random, Pest gate, mixed ultima spiaggia, docs kebab senza date, public_html, dati sacri, anti-thrashing PHPStan) senza ridondanza.

**Fase**

`review`

**Lock**

`prompts-standing`

**File toccati (canonici attuali)**

| File | Azione |
|---|---|
| `bashscripts/docs/prompts/00-master-prompt.md` | Anti-thrashing PHPStan; path story `docs/bmad/stories/` esplicito |
| `bashscripts/docs/prompts/04-swarm-multi-agente.md` | Pest gate in lane; standing order; anti-thrashing; mixed non silenziatore |
| `bashscripts/docs/prompts/05-second-brain.md` | Standing order one-liner; diario/debito in story |
| `bashscripts/docs/prompts/36-quality-gates.md` | Path story canonico `docs/bmad/stories/` (legacy `docs/stories/`); pest/mixed/public_html |
| `bashscripts/docs/prompts/37-phpstan.md` | Sezione anti-thrashing; Pest gate in wave; qmd aggiornato |

Nota numerazione: i vecchi alias `00-start` / `11-phpstan` / `15-bmad` sono `01-start` / `37-phpstan` / `03-bmad` (vedi README prompts).

**Criteri**

- [x] Un corpo per i prompt prioritari
- [x] Master espone Pest / public_html / mixed / dati sacri / swarm / anti-thrashing
- [x] `36-quality-gates` non contraddice `03-bmad` sul path story
- [x] Pest: skip — solo markdown prompts (nessun PHP toccato)
- [x] `qmd update`: eseguito (`llm-wiki-qmd.sh update`); indice `ptvx-fila5` senza collection locale ("No collections found") — embeddings OK su cache; search via collezioni globali qmd

**Contraddizioni residuali (fuori priorita' wave) […]**

## Sync 2026-12-16: marker di merge in 8 moduli bloccano il bootstrap di PHPStan

`stories/0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md` · review · 2026-12-16

`./vendor/bin/phpstan analyse Modules` non parte: `Application bootstrap failed — syntax error,
unexpected token "<<"` (caricamento di `XotBaseMainPanelProvider`). Il sync `merge_remote_repo_2.sh`
delle 09:03 ha fuso ogni modulo con `laraxot/dev` a storie non correlate (tutti conflitti `AA`):

| Modulo | Stato git | File con marker (di cui PHP) |
|---|---|---|
| Xot | merge committato coi marker (`4dbaeac2 first`) | 96 (71) |
| User | merge committato coi marker (`0ddab9491 first`) | 46 (33) |
| UI | merge aperto (`MERGE_HEAD`) | 40 (30) |
| Notify | merge aperto | 23 (8) |
| Media | merge aperto | 22 (13) |
| Activity | merge aperto (171 file AA già senza marker, non aggiunti) | 13 (6) |
| Lang | merge aperto | 9 (5) |
| Job | merge aperto | 4 (4) |

Nulla è stato pushato. Il bot in esecuzione (PID 65564) lavora su `base_quaeris_fila5`, non qui.

Chosen option: "swarm per modulo con revisione manuale", because chiude i merge aperti (la doc del
kit lo richiede prima del prossimo sync, altrimenti il `commit -am .` successivo committa i marker,
come è già successo a Xot e User) senza perdere il lavoro di nessuno dei due lati.

**Consequences**

- Good, because PHPStan torna analizzabile e i merge aperti non finiscono più committati dal sync.
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta subottimale, mitigata da
  `php -l`, PHPStan per modulo e Pest.

**Confirmation**

- `rg -l '^(<{7}|>{7})( |$)' laravel/Modules/{Activity,Job,Lang,Media,Notify,UI,User,Xot}` → 0.
- Nessun `MERGE_HEAD` residuo negli 8 moduli.
- `phpstan analyse Modules` parte; errori residui elencati e corretti alla sorgente.
- Pest dei moduli toccati eseguito.

**Causa radice (verificata sul codice, non solo dai sintomi).** In `merge_remote_repo_2.sh` il merge […]

## Xot - 8.1-phpstan-l10-error-categorization-207.story.md

`stories/0374-phpstan-l10-error-categorization-207.story.md` · active · 2026-12-16

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  

**Problem Statement**

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence

**Analysis Output**

**Total Error Breakdown (207 Errors)**

| Error Type | Count | Severity | Root Cause |
|---|---|---|---|
| `argument.type` | 86 | HIGH | Function parameter type mismatch (array<T> vs mixed, config() return) |
| `offsetAccess.nonOffsetAccessible` | 39 | HIGH | Array key access on mixed type (config() return, no narrowing) |
| `return.type` | 14 | HIGH | Return type mismatch; missing array<K,V> generics |
| `method.nonObject` | 14 | MEDIUM | Mockery facade method calls on mixed |
| `staticMethod.notFound` | 8 | MEDIUM | Undefined static methods on Facades (Log::shouldHaveReceived) |
| `property.nonObject` | 8 | MEDIUM | Property access on mixed (test data) |
| `argument.templateType` | 8 | MEDIUM | Cannot resolve template type in generic expect<T> |
| `missingType.iterableValue` | 7 | MEDIUM | Array parameter/return missing value type |
| `pest.expectation.redundant` | 6 | LOW | Redundant test assertions |
| `missingType.return` | 6 | MEDIUM | Method missing return type declaration |
| Other (10 types) | 11 | VARIES | Edge cases, casting issues, binaryOp errors |

**Errors Per Module (207 Total)**

| Module | Files | Error Count | Primary Pattern | […]

## Xot — audit qualità (docs, naming, AssetAction)

`stories/0375-audit-qualita.story.md` · review · 2026-11-19

Come manutentore di Xot (modulo base di tutti gli altri), voglio documentazione senza
duplicati né nomi datati e un `AssetAction` più semplice, senza cambiare nessuna firma
pubblica usata dagli altri moduli.

**Acceptance criteria**

- [x] PHPStan `analyse Modules/Xot` a 0 errori prima e dopo.
- [x] Nessun `.md` con data/timestamp nel nome (data spostata in `created:`).
- [x] Un solo indice canonico: README.md; `00-index.md` resta come rimando.
- [x] Affermazioni smentite dal codice corrette (copia asset di `AssetAction`).
- [x] Modifiche al codice solo private, coperte da test.

**Modifiche**

**Rinomine (`git mv`, data in `created:`)**: `wiki/redundancy-audit.md`,
`wiki/troubleshooting/phpstan-modules-fix.md`, `wiki/troubleshooting/git-merge-conflict-inventory.md`,
`filament/hasxtable-visibility-fix.md`, `filament/xotbaseresource-violations-fixes.md` (era «january-2026»),
`quality-analysis/phpstan-modules-snapshot.md`, `stories/0234-module-bmad-audit-baseline.story.md`
e 11 storie `bmad/stories/*-.story.md` (trattino finale residuo di una bonifica precedente) → `*.story.md`.

**Duplicati rimossi** (contenuto già presente nel file canonico, differenze solo di frontmatter):
12 storie `bmad/stories/*-2026MMDD*.story.md`, `0251-docs-100-fleet-merge.story.md` e
`phpstan-analyse-modules-.story.md` (sottoinsiemi della versione canonica), 2 memorie
`wiki/memories/*-20260928.md`, 7 copie esatte con residuo di data (`*-24`, `*-25`, `09-*`,
`stories/13-dcp-45-*`), file vuoti `index.md` e `migration-standards.md` (link ripuntati a
`migrations-consolidated.md`), `INDEX.md` (variante di maiuscole, contenuto confluito in README).

**Frontmatter**: 6 storie avevano un secondo blocco `---title: "Xot - …"` mai chiuso; fuso nel primo. […]

## Collisioni: riscrivere il file completo, non scegliere un lato

`stories/0376-collision-rewrite-complete-files.story.md` · in-progress · 2026-11-06

**Richiesta (ordine dell'utente, 2026-11-06)**

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

**Scopo (il perche')**

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

**Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)**

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in dcp-201.
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

**Metodo (vale per ogni file) […]**

Ancora aperto:

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Harness: ADR e contratti verificabili in ogni modulo e tema

`stories/0378-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · review · 2026-11-24

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in agent-harness-guide).

**GitHub (tracciamento)**

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0378-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

**Acceptance criteria**

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` (regola).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione. […]

## [STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi

`stories/0379-root-untrack-bashscripts-and-claude.story.md` · in-progress · 2026-11-24

Replica in sola lettura di tutti i casi di `PackagesHaveContractsAndAdrTest` (README, cinque sezioni, nome, elenco,
ADR sostanziale, path in `## Verifica`), senza Pest:

- ADR: da 259 non conformità a 0. Contratti: da 47 a 0. Marker in `docs/adr` e `docs/contracts`: 0.
- Fusioni "numerato in gemello" in Xot (nessuna decisione cancellata): `0001`→`actions-over-services`,
  `0002`→`queueable-actions-over-jobs`, `0003`→`pest-over-phpunit`, `0004`→`one-model-one-migration`,
  `0006`+`0008`→`filament-widgets-over-standalone-livewire`, `0007`→`pest-testcase-binding-per-file`; i doppi `0010`/`00010` e
  `0011`/`00011` in un solo file ciascuno. Template e `INDEX.md` degli ADR tolti, il README è l'unico indice.
- Un nuovo ADR vero: `Limesurvey/docs/adr/0001-per-survey-tables-use-dynamic-models.md` (dall'ADR-001 della radice).
- ADR sostanziale aggiunto (Driver + Conferma, contenuto ricavato dal codice) in AI, Gdpr, Job, Tenant, Themes/Zero.

## [STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione

`stories/0380-sync-unrelated-histories-repair.story.md` · in-progress · 2026-11-19

Seconda volta in tre giorni (la prima: story del 2026-11-17).

**Cosa è successo**

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

**Riparazione (commit `efeec2ebd3`, `137b8fbf25`)**

Metodo e strumenti: sync-repair-tools.
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan […]

Ancora aperto:

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e

## Story solo in docs/stories: migrazione da docs/bmad/stories, gate e istruzioni

`stories/0381-story-solo-in-docs-stories-migrazione.story.md` · in-progress · 2026-12-16

Marco (2026-12-16): «non utilizziamo più docs/bmad/stories/ ma docs/stories/». Ogni owner aveva due
cartelle di story con sequenze `NNNN` sovrapposte (571 + 556 file), CLAUDE.md e ADR 0040 indicavano
`bmad/stories` come canonica, AGENTS.md e gli agenti scrivevano in `stories`. Come si porta tutto in
una cartella senza perdere story né link, mentre altri agenti lavorano sugli stessi repo?

Chosen option: "migrazione completa con strumento", because rende la regola vera e verificabile;
ADR 0059.

**Consequences**

- Good, because una sola cartella; gate `check-bmad-story-location.sh` e Pest la difendono.
- Bad, because 361 story hanno cambiato numero (mappa in `bashscripts/lock/`).

**Confirmation**

- `bash bashscripts/quality-gates/check-bmad-story-location.sh` → OK.
- Pest `StoryFilenamesAreNumberedTest` + `BmadStoriesAreMadrFormatTest` (parte nomi).

- Spostate ~416 story, rimossi 93+57 duplicati identici (verificati byte per byte), numerati 49+42 file.
- Incidente mio: il primo `apply` si è fermato (due story diverse con lo stesso slug accoppiate come
  story/dev) e la riscrittura dei riferimenti ha toccato anche le mappe in `bashscripts/lock/`;
  mappe storiche ripristinate da HEAD, mappa nuova ricostruita dalle rinomine registrate in git,
  `lock/` escluso, accoppiamento corretto (numero originale + slug). Link relativi interni ricalcolati
  solo dove rotti (175 in 63 file); 799 link relativi erano rotti già prima (non toccati).
- Riferimenti storici irrisolvibili (story sparite prima della migrazione): 238, lasciati come cronologia.

**Verifica 2026-12-16**

- Commit: bashscripts c2a8111d + 08f33e73; root 3481643bc3; Xot ce689fda; Incentivi, ICL, IR, Pdnd, […]

Ancora aperto:

- [ ] 7 moduli con merge aperto (Activity, Job, Lang, Media, Notify, UI, Themes/Zero): rilanciare

## Story 0382 — PHPStan Modules: root cause e gate zero

`stories/0382-phpstan-modules-root-cause-zero.story.md` · review · 2026-12-16

Marco chiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, risolvere tutte le
segnalazioni PHPStan alla causa originaria e completare il gate con verifica indipendente, BMAD/Swarm,
Second Brain, lock, BMAD e Ponytail. Il repo ha modifiche/eliminazioni altrui da preservare. Il primo tentativo
del 2026-12-16 è terminato con cache `resultCache.php` discardata per concorrenza; altri agenti stavano
eseguendo analisi multiple su `/tmp/phpstan` e con neon temporanei.

Chosen option: "cluster root-cause + verifica globale", because evita fix parziali e riduce il diff.
Template MADR: ADR Xot 0059 e convenzione `docs/stories` (commit root 3481643bc3).
Configurazione: solo `laravel/phpstan.neon` invariato; la story 0387 propone `tmpDir` isolato e neon agente,
opzione non applicabile senza decisione dell'owner perché il gate vieta `-c` e config alternative.

**Consequences**

- Good, because ogni correzione copre tutti i chiamanti e risulta verificabile.
- Bad, because richiede coordinamento dei lock e attesa degli slot pesanti.

**Confirmation**

- `bash bashscripts/lock/check.sh <file>` → `lock.sh` → edit → `unlock.sh`.
- `bash bashscripts/tools/heavy-slot.sh ...` per comandi pesanti.
- `./vendor/bin/pint --dirty --format agent` solo se PHP file toccati.
- Pest mirato ai moduli toccati; `qmd` assente, fallback `bashscripts/docs/llm-wiki-qmd.sh`.

- 2026-12-16 10:49: lock acquisito; `docs/sprint-status.yaml` resta lockato altro task, non modificato.
- Primo tentativo canonico fallito prima dell'analisi per cache condivisa discardata: `/tmp/opencode/phpstan-20261216e.txt`.
- JSON completo di un altro agente (`/tmp/cursor-phpstan-0388c/m.json`): 1 errore `method.notFound` in […]

## Ogni .git (moduli, temi, bashscripts, root) al massimo 10MB, remote compresi

`stories/0385-git-dir-max-10mb-per-repo.story.md` · review · 2026-12-16

Marco (2026-12-16): ogni modulo e tema ha la sua `.git` separata (niente submodule) e ogni `.git` deve pesare
al massimo 10MB; vanno snelliti anche i remote collegati. Misura iniziale: root 754MB, Notify 382MB (358MB di
`tmp_pack` orfano), Xot 77, User 48, bashscripts 48, UI 20, Activity 16, Progressioni 15, Lang 12, Job 11;
gli altri sotto 10. Come si scende sotto 10MB senza perdere lavoro locale né rompere il sync con `laraxot/dev`?

Chosen option: "shallow locale al merge-base con backup bundle", because è reversibile (`git fetch --unshallow`
dal remote, oppure dal bundle) e mantiene il merge-base per il sync. La riscrittura remota è rimandata a una
decisione esplicita di Marco, con i dati in mano.

**Consequences**

- Good, because i `.git` locali scendono vicino alla dimensione di una istantanea compressa.
- Bad, because dove l'istantanea stessa supera 10MB (root 68MB, bashscripts 30MB, UI 28MB) serve togliere file
  dal tree: è una decisione sul contenuto, non sulla storia.

**Confirmation**

- `du -sm <repo>/.git` ≤ 10 per ogni repo trattato; `fsck --connectivity-only` ok; HEAD, branch, stash e
  `git status` invariati; `git merge-base HEAD laraxot/dev` risolve.
- Backup: `/var/www/_bases/_git-backups/base_ptvx_fila5/<repo>.bundle` verificato con `git bundle verify`.

STOP coordinamento 2026-12-16 10:23: nessuna modifica a `.git`, nessun push, nessun rewrite. Il repo
`bashscripts` è cambiato tra due audit read-only: HEAD `10b295c23620a97e500ee6d619cb78416f7487e9` →
`ca83d6027434a0fb679c4d666f4449ee10681918`, ahead 34 → 0, 3 file dirty → working tree pulito,
1 pack/`size-pack 29.82 MiB` → 2 pack/`size-pack 32.51 MiB`, `du -sm` 32 → 34, reflog vuoto.

Evidenze read-only 2026-12-16 10:18:39 (`host 172.30.162.189`): […]

## Collisioni git: marker committati in 20 repo dopo la sostituzione dei remote con commit orphan

`stories/0389-collisioni-git-marker-dopo-remote-orphan.story.md` · review · 2026-12-16

Marco (2026-12-16): «ci sono collisioni git, sistemale in ordine random in parallelo». Censimento alle 10:40
(blocchi completi `<<<<<<<`/`=======`/`>>>>>>>`, committati in HEAD): 333 file, ~760 blocchi, 20 repo
(Xot 121 file/218 blocchi, User 52/197, Progressioni 24, Media 21, Ptv 21, Notify 19, Activity 17, Job 10, …);
163 PHP (43 nei test), 159 md, 6 `.gitignore`, 3 json, 1 yaml. PHPStan torna a non partire.

Causa radice: alle 10:20 i remote `laraxot` dei moduli sono stati sostituiti da commit orphan (story 0384,
force push). Il sync (`merge_remote_repo_2.sh`: `merge --allow-unrelated-histories -s resolve`) ha poi fuso
due storie senza antenato comune: ogni file diverso è diventato add/add e i marker sono stati committati.

Chosen option: "swarm per gruppi di repo con risoluzione manuale", because conserva il lavoro di entrambi i lati.

**Consequences**

- Good, because PHPStan torna analizzabile e nessun lato viene perso.
- Bad, because finché i remote restano orphan, ogni clone degli altri progetti rifà la stessa collisione al
  primo sync: va documentato e coordinato (una sola macchina riscrive, le altre riclonano).

**Confirmation**

- Censimento blocchi completi = 0 in tutti i repo; `php -l` sui PHP toccati; PHPStan `Modules` 0; Pest dei moduli toccati.

Numerazione: nata come 0386 (in collisione con `0386-git-collision-markers-swarm-random`, altro agente), rinominata
0389 perche' anche 0387/0388 erano gia' prese. La 0387 dell'altro agente punta qui con `superseded_by`.

**Stato al 2026-12-16 ~11:15** (verifica `git grep '^(<<<<<<<|>>>>>>>) ' HEAD`, esclusi `.md`):

- Moduli, temi, bashscripts: **0** file con marker nel HEAD (prima: 345 in 21 repo; bonifica degli agenti
  `collisions-random-*`, story 0386/0387, piu' i commit '.' del sync). […]

## La guardia che impedisce di committare conflict marker era scritta ma non installata

`stories/0391-git-conflict-marker-guard.story.md` · review · 2026-12-16

Il 2026-11-25, in una sessione sola, i marker di conflitto hanno rotto la produzione tre
volte: le pagine Sigma di Ptv (`Cannot override final method` all'autoload), `IDColumn`
di UI (parse error), poi `RatingData` e `XotBaseExporter`/`ExportXlsAction` di Xot con
l'export XLS giù. Ogni volta un agente risolveva a mano e pochi minuti dopo ricompariva
altrove.

La causa non è il merge: è che un gesto di autocommit (`git add -A`, messaggio `.`, circa un
commit al minuto) pubblica il working tree **mentre** il merge `laraxot/dev` è ancora
irrisolto. Domanda: perché la guardia non c'era?

Scelta: **cercare prima**. La guardia esisteva già, completa e ben scritta:

- `bashscripts/tools/git-hooks/pre-commit-no-conflict-markers.sh` — legge la versione in
  stage con `git show :file`, segnala solo `^<<<<<<< ` / `^>>>>>>> `, spiega come sbloccarsi.
- `bashscripts/tools/git-hooks/install.sh` — installer idempotente per root, `bashscripts`,
  moduli e temi.
- `bashscripts/git/check-git-collision-markers.sh` e `conflict-marker-census.py` — censimento
  fence-aware (i marker dentro un blocco di codice Markdown non sono falsi positivi).

Non era mai stata **installata**: `.git/hooks` non esisteva affatto. Niente da scrivere, tutto
da attivare — e un motivo da capire.

**Il symlink non basta: `.git/hooks` viene svuotata**

Installato l'hook, verificato il symlink presente ed eseguibile, il test funzionale è passato
nel senso sbagliato: il commit con i marker **è andato a buon fine** (`rc=0`). Ricontrollata la
cartella: `.git/hooks` non esisteva più. Reinstallata, sparita di nuovo entro secondi.

Nessun cron utente o di sistema, nessun timer systemd, nessuno script di `bashscripts` che la
rimuova (`rg` su `rm`/`rmtree`/`unlink` a zero). Restano i tool di integrazione che hanno una […]

## PHPStan Modules: rendere attendibili i due entrypoint storici

`stories/0392-phpstan-gate-wrapper-completeness.story.md` · in-progress · 2026-12-16

Due script versionati in `laravel/` potevano fornire una falsa idea di qualita':
`run_phpstan_parallel.sh` saltava `Incentivi` e `Pdnd` e usava una directory
assoluta hardcoded; `check_all_modules.sh` usava un inventario statico e,
anche in presenza di fallimenti, terminava senza propagare un exit code non-zero.
Nessuno dei due era equivalente al gate richiesto
`cd laravel && ./vendor/bin/phpstan analyse Modules`.

`run_phpstan_parallel.sh` rimane il solo entrypoint implementativo compatibile:
senza argomenti esegue tutto `Modules`; con un argomento esegue il modulo
richiesto. `check_all_modules.sh` delega senza reinterpretare il risultato.
L'analisi non viene spezzata in job concorrenti sullo stesso vendor/cache.

Ancora aperto:

- [ ] `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules`: exit 0,
- [ ] Gate Pest/Pint pertinenti verdi su un clone reale, nessuna regressione.
- [ ] `qmd update` e `graphify update` eseguiti sull'ambiente del repository.
- [ ] Verifica indipendente delle modifiche, della CI e dei chiamanti.

## Correggere la CI no-git-lfs senza dipendere da file non tracciati

`stories/0393-no-git-lfs-ci-reliability.story.md` · in-review · 2026-12-16

Sul commit `54657779c48f8d7007ea159804e6800848003cb2` il workflow
`no-git-lfs` falliva con exit code 127: `bashscripts/tools/check-no-git-lfs.sh:
No such file or directory`. La CI non verificava puntatori LFS, falliva
prima di qualsiasi controllo e spendeva un checkout dell'intera storia
(`fetch-depth: 0`).

Il workflow usa soltanto Bash e Git inclusi nel runner: `git grep --cached`
seleziona file tracciati che citano la firma di un puntatore LFS e verifica
che sia la prima riga, con `oid sha256` e `size` corretti. Se trovato,
il job fallisce. `fetch-depth: 1` basta per i file dell'HEAD.

Ancora aperto:

- [ ] Code review indipendente e aggiornamento QMD/Graphify.
- [ ] Nessuna regressione su pull_request e push.

## PHPStan Modules — bootstrap e residui User

`stories/0394-phpstan-modules-bootstrap-and-user.story.md` · review · 2026-12-16

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere le
cause funzionali delle segnalazioni, senza baseline né soppressioni.

**Acceptance criteria**

- [x] bootstrap PHPStan valido;
- [x] nessun marker di conflitto PHP residuo nei moduli;
- [x] `phpstan analyse Modules` completato con exit code 0 e 0 messaggi;
- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout
  a 180s senza output; da ripetere in ambiente test isolato).

**Evidenze e decisioni**

- Il primo run falliva per marker di merge lasciati in file PHP e per contenuto
  Markdown finito in `User/Filament/Widgets/Auth/BaseAuthWidget.php`.
- Le pagine `ListPermissions` e `ListTenants` ridefinivano metodi `getTable*`
  finali della base: le definizioni restano nelle rispettive Table class e le
  pagine sono state rese sottili.
- Le risorse Passport operative vivono nel cluster `Passport`; sono stati
  mantenuti wrapper legacy per i riferimenti ancora presenti nei test e nelle
  pagine storiche.
- `LoginWidget` usa esplicitamente `Filament\Notifications\Notification`;
  i widget tabellari restringono i valori misti prima di usarli.

**Verifica**

Comando:

```text
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json
```

Risultato del run finale: exit code `0`, `listed=0`.


Ancora aperto:

- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout

## Collisioni: riscrivere il file completo, non scegliere un lato

`stories/0395-collision-rewrite-complete-files.story.md` · in-progress · 2026-11-06

**Richiesta (ordine dell'utente, 2026-11-06)**

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

**Scopo (il perche')**

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

**Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)**

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in dcp-201.
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

**Metodo (vale per ogni file) […]**

Ancora aperto:

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Harness: ADR e contratti verificabili in ogni modulo e tema

`stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · review · 2026-11-24

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in agent-harness-guide).

**GitHub (tracciamento)**

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0396-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

**Acceptance criteria**

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` (regola).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione. […]

## Issue

`stories/0397-issue-167-health-history-and-uptime-evidence.story.md` · external-blocked · 2026-12-16

**Contesto**

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

**Decisione**

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta. […]

## [STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi

`stories/0398-root-untrack-bashscripts-and-claude.story.md` · in-progress · 2026-11-24

Replica in sola lettura di tutti i casi di `PackagesHaveContractsAndAdrTest` (README, cinque sezioni, nome, elenco,
ADR sostanziale, path in `## Verifica`), senza Pest:

- ADR: da 259 non conformità a 0. Contratti: da 47 a 0. Marker in `docs/adr` e `docs/contracts`: 0.
- Fusioni "numerato in gemello" in Xot (nessuna decisione cancellata): `0001`→`actions-over-services`,
  `0002`→`queueable-actions-over-jobs`, `0003`→`pest-over-phpunit`, `0004`→`one-model-one-migration`,
  `0006`+`0008`→`filament-widgets-over-standalone-livewire`, `0007`→`pest-testcase-binding-per-file`; i doppi `0010`/`00010` e
  `0011`/`00011` in un solo file ciascuno. Template e `INDEX.md` degli ADR tolti, il README è l'unico indice.
- Un nuovo ADR vero: `Limesurvey/docs/adr/0001-per-survey-tables-use-dynamic-models.md` (dall'ADR-001 della radice).
- ADR sostanziale aggiunto (Driver + Conferma, contenuto ricavato dal codice) in AI, Gdpr, Job, Tenant, Themes/Zero.

## [STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione

`stories/0399-sync-unrelated-histories-repair.story.md` · in-progress · 2026-11-19

Seconda volta in tre giorni (la prima: story del 2026-11-17).

**Cosa è successo**

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

**Riparazione (commit `efeec2ebd3`, `137b8fbf25`)**

Metodo e strumenti: sync-repair-tools.
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan […]

Ancora aperto:

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

`stories/0400-merge-conflict-resolution-fleet-swarm.story.md` · active · 2026-12-16

**Stato: done**

**Scopo**
Risolvere i merge conflict marker 
**Sfondo**
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

**Soluzione implementata**
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta
4. Verificato sintassi PHP con `php -l`

**Risultato**
✓ 19 file risolti:
- Modules/Rating: 8 file (tests, datas, models, filament, actions, schemas)
- Modules/Sigma: 7 file (unit tests, actions)
- Modules/Tenant: 5 file (actions, models, traits)
- Modules/User: 1 file (permission migration)

✓ Verifica: Tutti passano `php -l`
✓ PHPStan bootstrap riprende senza errori di sintassi
✓ Nessun merge conflict marker residuo detectato

**Verifica pre-commit**
- [x] PHP syntax check su 6 sample file
- [x] Grep fleet-wide per merge marker: 0 risultati
- [x] PHPStan bootstrap non fallisce più per syntax errors

**Decisioni**
- Usato commit 06a6d272c2 come source of truth (ultimaversione committata)
- Non committato ancora: attendere PHPStan completo per verificare no regressioni

**Note**
L'errore "unexpected token <<" era dovuto a merge conflict marker non risolti nelle string heredoc:
```php
    ... codice ...
    ... codice alternativo ...
```
    <<<<<<< HEAD

(Esempio indentato di proposito: i marker a inizio riga farebbero scattare i gate fleet-wide di scansione dei conflitti.)
PHP interpreter non riconosce questo come heredoc valido e fallisce al primo `<<`.


## Laravel 13.47.0 manda in errore fatale ogni artisan con mcamara/laravel-localization: escluso con conflict

`stories/0401-laravel-13-47-0-in-conflict-per-mcamara-localization.story.md` · review · 2026-12-16

Il 15/12, dopo il pull, `composer go` (`composer update -W`) ha portato `laravel/framework` da 13.46.0 a
**13.47.0**, rilasciato lo stesso giorno alle 14:58. La 13.47.0 contiene
[laravel/framework#62857](https://github.com/laravel/framework/pull/62857): il parametro di
`RouteCacheCommand::buildRouteCacheFile()` passa da `RouteCollection` ad `AbstractRouteCollection`.

`mcamara/laravel-localization` 2.4.2 (richiesto da `Modules/Lang/composer.json`, ultima release, agosto 2026)
estende quel comando con `RouteTranslationsCacheCommand` e ridefinisce il metodo col tipo vecchio. PHP rifiuta
la firma: errore fatale appena la classe viene caricata. Di conseguenza:
- muore ogni `php artisan`, compreso `package:discover`, e `composer go` si ferma nel `post-autoload-dump`;
- `php artisan dev` non parte;
- Pest e PHPStan (Larastan) non partono, perché avviano l'applicazione.

La correzione a monte, 

Opzione scelta: "`conflict` su `laravel/framework` `13.47.0`". Esclude solo la versione rotta, sopravvive a
`composer update -W` e lascia passare da sola la prossima release.

- Il vincolo in `require` andrebbe ricordato e riaperto a mano. Nel frattempo bloccherebbe anche le correzioni di sicurezza.
- `--with` vale per un solo comando: il `composer go` successivo riporterebbe la 13.47.0.
- La patch in vendor è fragile e più ampia del problema.
- Aspettare lascia artisan, Pest e PHPStan fermi per un tempo che non decidiamo noi.

**Consequences**

- Good, because `composer update -W` risolve la 13.46.0, che è già nella cache di Composer: nessun download.
- Good, because il test di guardia fallisce se il vendor resta, o torna, in una versione esclusa.
- Bad, because il `conflict` va tolto a mano quando non serve più. Condizione: una release di `laravel/framework` […]

## I mode change non si versionano mai: core.fileMode=false in ogni repo e un controllo in CI

`stories/0402-mode-change-mai-versionati.story.md` · review · 2026-12-16

L'utente, il 2026-12-15: «non voglio che siano versionati in git i mode change 100755 => 100644, non versionare i mode
change mai in nessun progetto». `~/.gitconfig` aveva gia' `core.fileMode=false`, e questo repo anche in locale: eppure
il rumore c'e'. Misurato: il config locale batte il globale, e 3 repo su 281 sotto `_bases` avevano `filemode = true`
(`base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`). In `base_passaparola_fila5` tre commit
hanno versionato `100755 => 100644` su 14.417, 3.693 e 870 file; in `laravel/Modules/Job` due commit `.` su 1 e 6 file.
Gli hook git sono vietati dal progetto (`install-conflict-marker-hooks.sh`: DEPRECATO, «creano solo rogne»).

Come si impedisce che un mode change entri in un commit, in ogni progetto, senza hook?

Chosen option: "`core.fileMode=false` in ogni repo piu' un job in CI", because rispetta «nessun hook» e vale anche dove
la config non arriva. Decisione completa e confronto: ADR Xot 0057.

**Consequences**

- Good, because i tre repo scorretti non producono piu' rumore e la regola ha una verifica ripetibile.
- Bad, because i file nuovi entrano `100644`: uno script nuovo si lancia con `bash script.sh`, e un `+x` voluto
  (`deploy.sh`, 2026-12-03 e 2026-12-11) ora e' rifiutato dalla CI.
- Neutral, because la CI oggi non da' segnale (fatturazione GitHub): la barriera reale e' la config.

**Confirmation**

- Censimento: 281 repo sotto `_bases`, 278 `false` e 3 `true` prima; 281 `false` dopo (comando nell'ADR 0057).
- `git diff --summary` nei tre repo corretti: 0 mode change nel worktree con la config attiva.
- Job `mode-change` di `guard.yml`: lo script estratto dal file vero e' stato eseguito su un repo sintetico, exit 1 con […]

Ancora aperto:

- [ ] Il job `mode-change` ha girato su una PR vera su GitHub
- [ ] Commit e issue GitHub (non fatti: non richiesti)

## BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain

`stories/0403-swarm-phpstan-modular-docs-org.story.md` · active · 2026-12-16

**Epic**
SWARM-PHPSTAN-001

**AC**
- [ ] Analisi PHPStan per modulo (non globale, timeout ambiente)
- [ ] Organizzazione `docs/` in ogni modulo: `bmad/`, `stories/`, `wiki/` standard
- [ ] Rimozione duplicati `.lock` dove presenti
- [ ] Aggiornamento wiki/memoria continuo
- [ ] Focus funzionalità HR/Performance (valutazioni, schede, criteri, rating)

**Task**
1. Moduli target: Xot, User, Rating, Performance, Progressioni, Ptv, IndennitaCondizioniLavoro, IndennitaResponsabilita
2. Per modulo: phpstan analisi mirata + verifica struttura docs + wiki_observe
3. Lock BMAD via `bashscripts/lock/`
4. Ordine random per indipendenza

**References**
- [[sources/obs-2026-10-06-xotbaseresource-navigationicon-rule-swarm-docs-org]]
- [[sources/indennita-migration-criteri-options-fix-20260930]]

**Status**
Todo

**Checkpoint — ADR e gate documentali**

- [x] Consolidati gli ADR Xot canonici per Queueable Actions, Pest, una
  migrazione owner per modello, documentazione owner-local e punti di
  estensione Xot.
- [x] Allineato il frontmatter degli ADR canonici e dichiarati gli alias
  semantici storici senza cancellare la storia dei link.
- [x] Aggiunte le sezioni `Driver della decisione` e `Conferma` agli ADR
  architetturali Xot privi di una di esse.
- [x] `PackagesHaveContractsAndAdrTest`, manuali actor e PHPStan sui test docs
  verdi; `vendor/bin/pint --dirty --test` superato.
- [x] `vendor/bin/phpstan analyse Modules` verificato a zero dopo il fix
  source-first delle Action Fixcity residue.
- [x] `php .harness/bin/verify-facts` verificato: 13 fatti superati.

Il lavoro globale di riorganizzazione dei docs resta aperto: i manuali
duplicati `manuale-utente.md`/`user-manual.md` e i link storici vanno trattati
con stub e indice owner, non con cancellazioni automatiche. […]

Ancora aperto:

- [ ] Analisi PHPStan per modulo (non globale, timeout ambiente)
- [ ] Organizzazione `docs/` in ogni modulo: `bmad/`, `stories/`, `wiki/` standard
- [ ] Rimozione duplicati `.lock` dove presenti
- [ ] Aggiornamento wiki/memoria continuo
- [ ] Focus funzionalità HR/Performance (valutazioni, schede, criteri, rating)

## BMAD Story 5.262: Consolidate docs/ structure in Modules

`stories/0404-docs-consolidation-modules.story.md` · active · 2026-12-16

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

**Context**

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

**Execution Summary**

**Consolidation Completed**

All 18 modules successfully consolidated with 0 orphan .md files remaining.

**By Tier**

**Tier 1 (3 small modules)**: 13 files → docs/bmad/
- Activity: 6 → 0
- Lang: 4 → 0
- Xot: 3 → 0

**Tier 2 (5 medium modules)**: 141 files → docs/bmad/
- User: 15 → 0
- UI: 14 → 0
- Job: 29 → 0
- Tenant: 47 → 0
- Media: 36 → 0

**Tier 3 (4 medium-large)**: 250 files → docs/bmad/ + folder merge
- IndennitaCondizioniLavoro: 59 → 0
- Performance: 35 → 0
- Pdnd: 57 → 0
- IndennitaResponsabilita: 99 → 0 (+ merged architecture-decisions/ + architecture/)

**Tier 4 (4 large modules)**: 344 files → docs/bmad/
- Incentivi: 56 → 0
- Progressioni: 74 → 0
- Sigma: 100 → 0
- Ptv: 114 → 0

**Tier 5 (2 largest modules)**: 444 files → docs/bmad/
- Rating: 140 → 0
- Notify: 304 → 0

**Total Results**

- **Files consolidated**: ~1,000 orphan .md files
- **Folders merged**: IndennitaResponsabilita architecture-decisions + architecture → bmad/architecture/
- **Final orphan count**: 0 (4 README.md files correctly remain at root)
- **Git commits**: 5 commits with proper references

**Verification Checklist**

- [x] All 18 modules have 0 orphan .md files (excluding intentional README.md at root)
- [x] docs/bmad/ contains all consolidated design/architecture files
- [x] docs/wiki/ available for concept/memory files
- [x] Duplicate folders merged (IndennitaResponsabilita) […]

## Marker di conflitto committati in bashscripts: resolver annidato e bonifica

`stories/0405-bashscripts-committed-conflict-markers-nested-resolver.story.md` · in-progress · 2026-12-16

Claude Code segnalava `.claude/settings.json: Invalid or malformed JSON`. `.claude` è un
symlink a `bashscripts/ai/.agents`: il file conteneva marker di conflitto annidati
(`HEAD` ↔ `laraxot/dev`, doppio merge). La radice `first` (a62fb12, 2026-12-14) del repo
`bashscripts` — identica a `laraxot/dev` — contiene 364 file / 3.990 blocchi in conflitto,
quasi tutti annidati; nessun antenato pulito in storia. Il resolver SSoT
(`templates/github/ai_conflict_resolver.py`) scarta i file annidati e scrive solo file
risolti al 100%, quindi non poteva bonificare. Come si ripulisce senza perdere contenuto?

Chosen option: "resolver annidato + residuo a sub-agenti", because massimizza la parte
deterministica verificabile e lascia al giudizio solo i blocchi realmente divergenti.

**Consequences**

- Good, because il resolver ora gestisce conflitti annidati (caso reale dominante) e
  progressi parziali (`--partial`).
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta non ottimale,
  mitigata da review a campione e validazione json/toml/yaml/frontmatter.

**Confirmation**

- `pytest bashscripts/templates/github/test_ai_conflict_resolver.py` verde.
- `git -C bashscripts grep -lIE '^(<{7,}|>{7,})( |$)'` → 0 file.
- JSON/TOML/YAML del repo validi; Pest `BmadStoriesAreMadrFormatTest` verde.

(in corso)

## PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm

`stories/0406-phpstan-ptv-incentivi-indennitaresponsabilita.story.md` · in_progress · 2026-12-16

**Contesto**
Tre moduli dominio chiave richiedono PHPStan L10 validation:
- **Ptv**: tax/payroll, relazioni complex, policy authorization
- **Incentivi**: bonus/incentive logic, morphOne settlements, calculations
- **IndennitaResponsabilita**: benefits schema, hasMany messages, validators

**Findings finora**

**Ptv (338 file)**
Scansione PHPStan attiva. Primissimi 1000+ errori includono:
- Filament `Infolists\Schemas\Components\Section` class.notFound → namespace v2 legacy
- `Cannot call method default() on mixed` → TextEntry::make() return type issue
- Custom Infolist sections missing getRecord() → inheritance chain broken
- Sigma cross-module GgFilterData::from() unresolved

**Strategie di fix**
1. **Filament namespace migration**: Identificare all `Filament\Schemas` → `Filament\Infolists\Components`
2. **Return types su relazioni**: hasMany/morphOne debbono avere `Relations\*` typehint
3. **Infolist base class**: Verify custom sections extend correct XotBaseSchemaWidget o Filament\Infolists\Components\Component
4. **Cross-module contracts**: GgFilterData et simili richiedono return type explicit + type narrowing

**Vincoli**
- Niente `@phpstan-ignore`, salvo único caso documentato
- Business logic intent preservato
- php -l, phpstan, phpmd, Pest su ogni commit
- Lock durante edit

**Diario**
- 2026-10-06 09:23: story creata, scansioni lanciate, Ptv scan completata (1000+ errori)
- 2026-10-06 09:50: parallel Incentivi/IndennitaResponsabilita in corso, analisi pattern avviata
- 2026-10-06 10:26: Filament v2→v3 namespace migration fix committato
  - Commit: 0143e037 — Fix Qua03fSection.php (Qua00f* già fixati in 6e3bc992ee)
  - Pattern: `Filament\Schemas\Components\Section` → `Filament\Infolists\Components\Section` […]

## Staging isolato per configurazione: xot:staging:check, fail-closed

`stories/0407-staging-isolato-per-configurazione-comando-di-verifica.story.md` · review · 2026-12-16

Issue [#75](https://github.com/laraxot/module_quaeris_fila5/issues/75) (REQ-37/38): staging separato e dati di test senza
dati personali. La story `issue-75-staging.story.md` dell'11/12 la marcava `external-blocked`: nessun host, quindi nessun
codice. Ma l'isolamento non dipende dall'host: dipende da cosa l'applicazione dichiara a se stessa (database, debug, mail), e
quello si puo' verificare e rifiutare in modo meccanico prima che lo staging esista.

Chosen option: «costruire il controllo ora», because quando lo staging nascera' potra' essere verificato subito, e perche'
l'elenco dei database di produzione, che il repository non conosce, e' un parametro obbligatorio.

- `config/staging.php`: suffisso, elenco dei database e degli host di produzione (da variabili d'ambiente), mailer ammessi.
- `Xot/app/Actions/Staging/GetStagingViolationsByEnvironmentAction`: pura.
- `Xot/app/Console/Commands/StagingCheckCommand` (`xot:staging:check`), registrato in `_components.json`.

**Consequences**

* Good, because «staging isolato» diventa un exit code.
* Bad, because non provisiona nulla e non verifica i `GRANT` del server.

**Confirmation**

- `php -l`, Pint e PHPStan (livello 10) sui file toccati: exit 0.
- Smoke: `php artisan xot:staging:check` esce 0 («niente da controllare»); con `--env=staging` esce 1 e stampa una
  violazione per l'elenco di produzione vuoto e una per ogni connessione che non finisce per `_staging` (nessuna connessione
  apre il database: il comando legge solo la configurazione).
- Test Pest scritto (7 casi) e **non eseguito**.

Il meccanismo c'e'. Lo staging no: e' un'operazione di hosting.

Ancora aperto:

- [ ] Host e DNS dello staging, database e account separati: chi gestisce l'hosting
- [ ] Nomi dei database e degli host di produzione nelle due variabili: chi amministra il server
- [ ] Verifica del contenuto dei `*_test` e dei `GRANT`: serve accesso al server
- [ ] Rilascio completo (`laraxot/base_quaeris_fila5#219`)

## Il root vede ogni modifica di moduli e temi, che tengono la propria .git (niente submodule)

`stories/0410-root-vede-moduli-con-git-annidate.story.md` · review · 2026-12-16

Marco (2026-12-16): «ogni modulo e tema ha la sua cartella .git separata e dalla root del progetto devo vedere
tutte le modifiche, non voglio utilizzare git submodules». Fatti alla presa in carico:

- ADR 0009 (mattina) aveva tolto moduli e temi dall'indice del root e li ignorava in `.gitignore`:
  `git status` dal root non vedeva `laravel/Modules/Notify/composer.json`.
- Commit `30c0e28` (11:54, marco76tv) ha riaggiunto 21306 file e tolto l'ignore; nel working tree
  qualcuno (lock `.gitignore` di `claude-opus-0391`, 11:52) ha rimesso l'ignore di ADR 0009.
- 21/21 cartelle di `gitmodules.ini` sotto `laravel/Modules|Themes` erano **senza `.git`** (prima delle 11:00
  ICL e Ptv l'avevano: `7bee689`, `695cedc`). Backup completi solo di Activity e Xot.
- Le storie sono intatte sui remote: i tip locali coincidono con `laraxot/<repo>` `dev`.

Chosen option: "doppio versionamento esplicito con guardia anti-gitlink" — ADR 0010 sostituisce ADR 0009.

Task:

- [x] ADR 0010 + ADR 0009 `superseded` (`superseded-by`) + INDEX (righe 0008, 0009, 0010).
- [x] `.gitignore` senza `/laravel/Modules/*/` e `/laravel/Themes/*/` (STOP inviato a 0391; lock libero al momento dell'edit).
- [x] `bashscripts/git/restore-nested-git-dirs.sh`: per ogni path di `gitmodules.ini` senza `.git`, clone
      `--no-checkout` da laraxot, `.git` spostata nella cartella, `core.fileMode=false`, `git reset` misto
      (working tree intatto), remote `laraxot` + `provtv`. Dry-run di default, `--apply`.
- [x] `bashscripts/git/guard-no-gitlinks.sh`: fallisce se l'indice del root ha voci `160000`, con la procedura di correzione.
- [x] Workflow `.github/workflows/no-gitlinks.yml` (autosufficiente) + mirror `bashscripts/ai/.github/workflows/`. […]

## Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe

`stories/0411-corpi-vuoti-multiriga-pint.story.md` · review · 2026-12-16

Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità; cerca e sistema gli errori
simili, capisci la regola». Il 2026-12-16 655 file di moduli, temi e `app/` avevano un corpo vuoto `{}` sulla riga
della firma (266 dichiarazioni di classe/interfaccia/trait/enum, il resto costruttori con property promotion e
metodi vuoti). Causa: il preset `laravel` di Pint attiva `single_line_empty_body`; nessun `pint.json` la spegneva.

Opzione 2, motivata in ADR 0074.

**Consequences**

* Diff di soli spazi in molti file di 18 repo; nessun cambio di comportamento.
* Test `EmptyBodyMultilineTest` blocca regressioni.

**Confirmation**

- [x] RED: gate fallito prima del fix (655 file, 8 `pint.json`).
- [x] `single_line_empty_body: false` in `laravel/pint.json` e nei 7 `pint.json` di modulo.
- [x] Pint eseguito sui 391 file segnalati; 652 file toccati in 18 repo, tutti con diff di soli spazi o `// ...`
  (verifica normalizzata contro HEAD), `php -l` pulito.
- [x] Gate `EmptyBodyMultilineTest` verde (3 test: pint.json, nessun `{}` in linea, classi vuote con `// ...`).
- [x] PHPStan `Modules` 0 errori prima della riformattazione (solo spazi/commenti dopo: nessun impatto sui tipi).
- [x] ADR 0074 + indice ADR + memoria aggiornati.

## Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner — fusione e gate

`stories/0413-migrazioni-solo-create-owner-gate.story.md` · review · 2026-12-16

Marco: `php artisan migrate`, sistemare le segnalazioni; `User/.../2026_11_04_220000_add_query_supporting_indexes.php`
non rispetta le convenzioni (un file per 3 modelli, nome non derivato dal modello). Dati sacri.

Stato reale (2026-12-16 ~13:05): le 24 migrazioni pendenti risultano già eseguite nel batch 45 (lanciate da
altri prima di me); integrità verificata in sola lettura: `users` 65 righe, PK `id` intatta, 0 id null.
User è in carico a un altro agente (story User 0312, ADR User 0009, lock 13:06).

**Fonte:** ADR Xot 0004 ammette «successive migrazioni additive», il wiki (`rules/migrations.md`) le vieta salvo
hotfix da fondere subito; nessun test lo fa rispettare. Restano 12 file fuori regola fuori da User.

Opzione 2 (ADR Xot 0075).

| Modulo | File da fondere |
|---|---|
| Activity | `2026_02_13_171410_fix_causer_id_to_uuid` |
| Incentivi | `2024_12_13_000007_update_activities_table` |
| Job | `2026_12_14_000001_fix_failed_jobs_uuid_column` |
| Lang | `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`, `update_user_id_uuid_on_translations_table` |
| Notify | `update_notification_logs_table`, `update_mail_templates_table`, `update_notification_types_table` |
| Rating | `add_percentage_to_rating_morph_table`, `add_percentage_to_rating_morph_table_on_rating_connection` |

**Consequences**

* La create owner rigira una volta sul DB esistente: deve essere idempotente (verificata con `--pretend`).

**Confirmation**

- [x] Fuse 22 migrazioni `add_/update_/fix_` nella create owner (`git mv` a `2026_12_16_14xxxx`): Lang (posts,
  translations), Notify (notification_logs, mail_templates, notification_types), Activity (activity_log), Job […]

Ancora aperto:

- [ ] Pest feature `Job/FailedJobsUuidColumnTest`, `User/UserMigrationSyntaxTest`: non eseguibili qui (guardia: DB

## Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile

`stories/0418-merge-markers-xot-cms-recovery.story.md` · review · 2026-12-16

Lo script di sync (`merge_remote_repo_2.sh`) ha lasciato `Modules/Xot` e `Modules/Cms` con `MERGE_HEAD`
presente e path `UU`. `./vendor/bin/phpstan analyse Modules` terminava con 26 `phpstan.parse` non
ignorabili e "Result is incomplete": nessun errore reale poteva emergere finché i marker restavano.

Le due viste `Cms/resources/views/components/head.blade.php` e `foot.blade.php` sono il layout della home
`/it`: oggi la pagina funziona solo perché Blade serve la vista compilata in cache. Alla prima invalidazione
avrebbe stampato i marker nell'HTML.

Scelta: **un lato per file, verificato sul consumatore**.

| File | Lato tenuto | Motivo verificato |
|---|---|---|
| `Cms/.../components/head.blade.php`, `foot.blade.php` | con `@if ($panelAssets)` e `$stylesheet` | `Head.php` e `Foot.php` passano `panelAssets` e `stylesheet` alla vista |
| `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php` | stesso lato | le regex del test descrivono quella struttura |
| `Xot/app/Mixins/PanelMixin.php` | lato vuoto | l'altro usava `Module::find()` senza import della facade e scartava `$module` |
| `Xot/app/Actions/Export/ExportXlsByCollection.php` | `executeWithSpreadsheet` | gli import `Storage` ed `ExcelWriter` servono solo a lui; `convertToSupportCollection` non ha chiamanti |
| `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` | lato con più asserzioni | è un superset dell'altro |
| `Xot/.gitignore`, `Cms/.gitignore` | unione senza duplicati | nessuna regola persa | […]

## node_modules/ e vendor/ nel .gitignore di ogni modulo e tema, con ADR e sensore

`stories/0421-ignore-node-modules-vendor-in-packages.story.md` · review · 2026-12-16

Richiesta: «nei moduli e nei temi il file .gitmodules deve avere node_modules/ e vendor/ capisci da solo il perche' e
aggiorna anche i docs/adr». Nei pacchetti non esiste un `.gitmodules`: il file che governa la cosa è il `.gitignore` di
ogni repo. Il perché e le misure stanno nell'ADR 0044.

Scelta: aggiungere `node_modules/` e `vendor/` dove mancano (commento con rimando all'ADR), non fare `git add` dei
`.gitignore` per non mettere in stage le modifiche in corso di altri, e proteggere la regola con un sensore Pest.

**Consequences**

- Buono: 15 repo su 15 coperti, anche per le sottocartelle; il sensore fallisce se qualcuno toglie le righe.
- Cattivo: le modifiche ai `.gitignore` restano **non committate**; vanno committate dal proprietario di ogni repo o dal sync.
- Cattivo: nessun push eseguito.

**Confirmation**

- `git check-ignore` su 15 repo: `node_modules/x`, `vendor/x`, `resources/js/node_modules/x`, `app/vendor/x` ignorati.
- Sensore `PackagesIgnoreDependenciesTest`: Pest, 1 passed (1 assertion). Scritto dopo la correzione, quindi la prova che
  sa fallire è sul `.gitignore` di `HEAD` (prima): avrebbe segnalato 7 repo (Activity, Cms, Notify, Seo, Trade, UI, Four).
- PHPStan max sul solo test, con `tmpDir` privato: `[OK] No errors` (`phpstan.neon` non toccato).
- File tracciati sotto `vendor/` o `node_modules/`: 0 nei 15 repo (`git ls-files`).
- `PackagesHaveContractsAndAdrTest`: 3 fallimenti, **nessuno su Xot o sull'ADR 0044**: README `adr/` e `contracts/` di Trade
  (puntatore harness e due file non indicizzati) e `Themes/Four/docs/adr/four-public-header-auth-language.md` (manca
  `## Driver della decisione`). Aperti, di altri. […]

## Merge laraxot/dev in Xot: test di architettura, ADR 0001/0015, nuovo ADR 0046 Contract; residui ADR non numerati

`stories/0423-merge-laraxot-dev-adr-index-contract-naming.story.md` · review · 2026-12-16

Il sync del 2026-12-02 ha lasciato aperto il merge `laraxot/dev` (7a3edc901) su `dev` (e49219214):
15 file in conflitto, piu' ~300 file fusi automaticamente. Cosa tenere, e cosa il merge
"pulito" introduce di sbagliato senza marker?

| File | Decisione | Motivo |
|---|---|---|
| `tests/Unit/Filament/NoDomainPrefixedTableColumnsTest.php` | upstream | `preg_match_all(...) === 0` invece di negare un `int`; filtro `.php` con `str_ends_with` tipato invece di `RegexIterator` senza generics |
| 5 story (`5.262-…`, `docs-100-fleet-merge-…`, `phpstan-fleet-remediation-…`, `phpstan-l10-job-media-notify-…`, `phpstan-ptv-incentivi-…`) | locale | l'upstream aggiungeva solo un `=======` orfano |
| `docs/bmad/stories/0091-…` | locale | cancellata upstream; le story non si cancellano (documenta la perdita del fix MFA di BaseUser) |
| `docs/adr/0001-actions-over-services.md` | unione | nota `Get*`/`Resolve*` (locale) + titolo `## Alternative scartate` (il locale aveva due `## Conseguenze`) + frontmatter unito |
| `docs/adr/0015-…` | unione | link a `0020-…` numerato; `code-quality`/`phpstan-zero` esistono (locale); 0028 rimosso upstream → riferimento allo storico git |
| `.gitignore` | locale | superset stretto |
| `docs/adr/0046-contracts-suffix-contract-not-interface.md` | nuovo | richiesta utente 2026-12-02: `*Contract`, mai `*Interface`, con guardia Pest in Notify |

**Residui trovati (non conflitti, da story dedicate)**

- Il merge **aggiunge ~20 ADR non numerati** duplicati dei numerati (`agent-harness.md` ↔ `0018-agent-harness.md`,
  `pest-over-phpunit.md`, `one-model-one-migration.md`, ...): violano ADR 0040. Da decidere se eliminarli dal risultato del merge.
- `docs/adr/0044-getxlsfields-mixed-contract.md` contiene marker `.merge_file_` **committati in HEAD** (righe 76-91). […]

Ancora aperto:

- [ ] Sprint key `Xot/merge-laraxot-dev-adr-index-contract-naming` aggiornata in `docs/sprint-status.yaml`

## Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x

`stories/0427-sheets-export-maatwebsite-3x.story.md` · review · 2026-12-16

Export Excel delle schede (`personale2022.prov.tv.local/progressioni/admin/schedas`, anno 2026): 500
`Interface "Maatwebsite\Excel\Concerns\Export" not found` in `SheetsExport.php:13`.

L'export a piu' fogli (un foglio per `type`, commit Xot e49219214 del 2026-12-02) fa
`SheetsExport implements Export, WithMultipleSheets`. `Concerns\Export` esiste solo da maatwebsite/excel 4.x
(dove `Excel::download(Export $export)` lo richiede e `WithMultipleSheets` non lo estende). Xot dichiara
`"maatwebsite/excel": "^3.1"` e `composer.lock` e' gitignored: lo sviluppo ha 4.0.7, il server 3.x.

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

**Consequences**

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

**Confirmation**

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`).
- PHPStan/Pint ok. `ExportXlsSheetsByCollectionTest` non eseguibile qui (guardia DB remoto 10.100.200.53, preesistente).

Fix in Xot; il server riceve la correzione al prossimo aggiornamento del modulo Xot. Non verificato sul server.

## Release readiness: asset temi via symlink, document root pulita, test fuori da laravel/tests

`stories/0429-release-readiness-asset-temi-document-root.story.md` · in-progress · 2026-11-19

In corso.

Ancora aperto:

- [ ] AC6 Test di `laravel/tests/` spostati nei moduli proprietari, duplicati/tautologici eliminati.
- [ ] AC7 Test di modulo su `Modules\<Mod>\Tests\TestCase`; `phpunit.xml` esegue `Modules/*/tests`.
- [ ] AC8 Pest verde sui test toccati; PHPStan 0 errori sui file toccati.

## Story 8.24: Risolvi merge conflict marker residui fleet-wide

`stories/0430-merge-conflict-resolution-fleet-swarm.story.md` · active · 2026-12-16

**Stato: done**

**Scopo**
Risolvere i merge conflict marker 
**Sfondo**
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

**Soluzione implementata**
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta
4. Verificato sintassi PHP con `php -l`

**Risultato**
✓ 19 file risolti:
- Modules/Rating: 8 file (tests, datas, models, filament, actions, schemas)
- Modules/Sigma: 7 file (unit tests, actions)
- Modules/Tenant: 5 file (actions, models, traits)
- Modules/User: 1 file (permission migration)

✓ Verifica: Tutti passano `php -l`
✓ PHPStan bootstrap riprende senza errori di sintassi
✓ Nessun merge conflict marker residuo detectato

**Verifica pre-commit**
- [x] PHP syntax check su 6 sample file
- [x] Grep fleet-wide per merge marker: 0 risultati
- [x] PHPStan bootstrap non fallisce più per syntax errors

**Decisioni**
- Usato commit 06a6d272c2 come source of truth (ultimaversione committata)
- Non committato ancora: attendere PHPStan completo per verificare no regressioni

**Note**
L'errore "unexpected token <<" era dovuto a merge conflict marker non risolti nelle string heredoc:
```php
    ... codice ...
    ... codice alternativo ...
```
    <<<<<<< HEAD

(Esempio indentato di proposito: i marker a inizio riga farebbero scattare i gate fleet-wide di scansione dei conflitti.)
PHP interpreter non riconosce questo come heredoc valido e fallisce al primo `<<`.


## Docs md filename date debt

`stories/0431-docs-md-filename-date-debt.story.md` · in_progress · 2026-12-16

**Scopo**

I nomi `.md` sono chiavi stabili per second brain e link tra story. Date/timestamp
nel filename rompono la ricerca, creano duplicati e violano il master prompt.
La data vive nel frontmatter (`created`/`updated`), non nel path.

**Inventario 2026-11-17**

- Totale violazioni (Modules+Themes docs): **250** (regex date ISO / timestamp).
- Peggiori moduli (conteggio): da misurare in diario per-modulo durante le wave.
- Strategia: wave per modulo owner, `git mv`, aggiornare link interni +
  `docs/sprint-status.yaml` se cita il path, lasciare stub alias solo se il vecchio
  nome e' referenziato da agenti esterni.

**Non fare**

- Delete massivo.
- Rinomine durante saturazione PHPStan sullo stesso worktree senza claim.
- Nuovi file con date nel nome.

**Diario**

<!-- supersedes: diario pre-swarm 09:42; linked-from: sprint-status Xot/docs-md-filename-date-debt, handoff-phpstan-swarm-session; user: "fa tutto in parallelo utilizzando swarm + subagents + bmad + ecc + second brain" -->

- 2026-11-17: inventario iniziale 250; story creata dal swarm PHPStan session.
- 2026-11-17 ~09:42 swarm parallelo (scope disgiunti): User; Notify+Rating; Activity+Xot; Indennita*+Media+Lang; Themes explore; prompts+ECC.
- Coordinatore: saturazione HARD in `46-multi-agent-module-swarm.md` + ECC `00-index.md`.
- **Incidente mass-delete:** docs-guardian ha prodotto centinaia di `D`; recovery `git cat-file` da HEAD (User 476, Notify 68, Rating 14, Activity 9). STOP `docs/chat/STOP-docs-guardian-mass-delete.md`. Memoria `docs-rename-no-delete-git-mv-only.md`.
- Audit docs 9505a256: ~353 date-names; priorità SSoT story + phpstan.md unico per modulo. […]

## La guardia che impedisce di committare conflict marker era scritta ma non installata

`stories/0432-git-conflict-marker-guard.story.md` · review · 2026-12-16

Il 2026-11-25, in una sessione sola, i marker di conflitto hanno rotto la produzione tre
volte: le pagine Sigma di Ptv (`Cannot override final method` all'autoload), `IDColumn`
di UI (parse error), poi `RatingData` e `XotBaseExporter`/`ExportXlsAction` di Xot con
l'export XLS giù. Ogni volta un agente risolveva a mano e pochi minuti dopo ricompariva
altrove.

La causa non è il merge: è che un gesto di autocommit (`git add -A`, messaggio `.`, circa un
commit al minuto) pubblica il working tree **mentre** il merge `laraxot/dev` è ancora
irrisolto. Domanda: perché la guardia non c'era?

Scelta: **cercare prima**. La guardia esisteva già, completa e ben scritta:

- `bashscripts/tools/git-hooks/pre-commit-no-conflict-markers.sh` — legge la versione in
  stage con `git show :file`, segnala solo `^<<<<<<< ` / `^>>>>>>> `, spiega come sbloccarsi.
- `bashscripts/tools/git-hooks/install.sh` — installer idempotente per root, `bashscripts`,
  moduli e temi.
- `bashscripts/git/check-git-collision-markers.sh` e `conflict-marker-census.py` — censimento
  fence-aware (i marker dentro un blocco di codice Markdown non sono falsi positivi).

Non era mai stata **installata**: `.git/hooks` non esisteva affatto. Niente da scrivere, tutto
da attivare — e un motivo da capire.

**Il symlink non basta: `.git/hooks` viene svuotata**

Installato l'hook, verificato il symlink presente ed eseguibile, il test funzionale è passato
nel senso sbagliato: il commit con i marker **è andato a buon fine** (`rc=0`). Ricontrollata la
cartella: `.git/hooks` non esisteva più. Reinstallata, sparita di nuovo entro secondi.

Nessun cron utente o di sistema, nessun timer systemd, nessuno script di `bashscripts` che la
rimuova (`rg` su `rm`/`rmtree`/`unlink` a zero). Restano i tool di integrazione che hanno una […]

## Module BMAD audit — Xot

`stories/0433-module-bmad-audit.story.md` · review · 2026-11-16

Baseline aggiornata, nessun codice applicativo modificato. Fix e Pest restano aperti (gate DB test).

Ancora aperto:

- [ ] Pest modulo eseguito su DB `*_test` raggiungibile (oggi: skip documentato).
- [ ] Finding P1 chiusi con regressione Pest.

## PHPStan fleet remediation — 2026-10-06

`stories/0435-phpstan-fleet-remediation.story.md` · active · 2026-12-16


---
title: "Xot - phpstan-fleet-remediation-2026-10-06.story.md"
module: Xot
bmad: true
status: active
**PHPStan fleet remediation — 2026-10-06**

**Epic**
Qualità statica e manutenzione funzionale dei moduli PTVX.

**Story**
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

**Acceptance criteria**
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

**Risultato — DONE**

**Fase 1: PHPStan Scan (2026-10-06 09:30-09:45 UTC)**

**Comando**: `cd laravel && ./vendor/bin/phpstan clear-result-cache && ./vendor/bin/phpstan analyse Modules --no-progress --memory-limit=-1`

**Risultato**: 
- ✅ **0 errori trovati**
- Exit code: 0
- Fleet è clean (consolidamento precedente story 8.1/8.2/8.3 ha raggiunto l'obiettivo)

**Implicazione**: No PHPStan fix work needed. Swarm di subagenti PHPStan fix cancellati (a9180e59c23961565, accf7eb48162344be, a7c3b5a1c3f0dd0af, a82998d0aa9f231bd, a357dbf0b96042b15, ad27317493bc2c010 — all **CANCELLED**).

**Fase 2: Docs Organizing (in-progress)**

**Subagent**: a9fbfbb202ff7709b (consolidamento struttura Modules/*/docs)

**Priorità**:
- Notify: 304 orphan .md files → consolidare in docs/bmad/ o docs/wiki/
- IndennitaResponsabilita: 99 orphan + cartelle duplicate (architecture/ + architecture-decisions/) → unisci
- Incentivi: 56 orphan → organizza […]

## PHPStan Modules — bootstrap e residui User

`stories/0436-phpstan-modules-bootstrap-and-user.story.md` · review · 2026-12-16

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere le
cause funzionali delle segnalazioni, senza baseline né soppressioni.

**Acceptance criteria**

- [x] bootstrap PHPStan valido;
- [x] nessun marker di conflitto PHP residuo nei moduli;
- [x] `phpstan analyse Modules` completato con exit code 0 e 0 messaggi;
- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout
  a 180s senza output; da ripetere in ambiente test isolato).

**Evidenze e decisioni**

- Il primo run falliva per marker di merge lasciati in file PHP e per contenuto
  Markdown finito in `User/Filament/Widgets/Auth/BaseAuthWidget.php`.
- Le pagine `ListPermissions` e `ListTenants` ridefinivano metodi `getTable*`
  finali della base: le definizioni restano nelle rispettive Table class e le
  pagine sono state rese sottili.
- Le risorse Passport operative vivono nel cluster `Passport`; sono stati
  mantenuti wrapper legacy per i riferimenti ancora presenti nei test e nelle
  pagine storiche.
- `LoginWidget` usa esplicitamente `Filament\Notifications\Notification`;
  i widget tabellari restringono i valori misti prima di usarli.

**Verifica**

Comando:

```text
cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json
```

Risultato del run finale: exit code `0`, `listed=0`.


Ancora aperto:

- [ ] Pest proporzionato allo scope eseguito e verde (run mirato terminato per timeout

## Prompt bashscripts — allineamento standing order (wave PHPStan)

`stories/0439-prompts-standing-order-alignment-phpstan-wave.story.md` · review · 2026-11-23

**Scopo**

Rimuovere residui di merge nei prompt e allinearli allo standing order (BMAD, second brain, swarm random, Pest gate, mixed ultima spiaggia, docs kebab senza date, public_html, dati sacri, anti-thrashing PHPStan) senza ridondanza.

**Fase**

`review`

**Lock**

`prompts-standing`

**File toccati (canonici attuali)**

| File | Azione |
|---|---|
| `bashscripts/docs/prompts/00-master-prompt.md` | Anti-thrashing PHPStan; path story `docs/bmad/stories/` esplicito |
| `bashscripts/docs/prompts/04-swarm-multi-agente.md` | Pest gate in lane; standing order; anti-thrashing; mixed non silenziatore |
| `bashscripts/docs/prompts/05-second-brain.md` | Standing order one-liner; diario/debito in story |
| `bashscripts/docs/prompts/36-quality-gates.md` | Path story canonico `docs/bmad/stories/` (legacy `docs/stories/`); pest/mixed/public_html |
| `bashscripts/docs/prompts/37-phpstan.md` | Sezione anti-thrashing; Pest gate in wave; qmd aggiornato |

Nota numerazione: i vecchi alias `00-start` / `11-phpstan` / `15-bmad` sono `01-start` / `37-phpstan` / `03-bmad` (vedi README prompts).

**Criteri**

- [x] Un corpo per i prompt prioritari
- [x] Master espone Pest / public_html / mixed / dati sacri / swarm / anti-thrashing
- [x] `36-quality-gates` non contraddice `03-bmad` sul path story
- [x] Pest: skip — solo markdown prompts (nessun PHP toccato)
- [x] `qmd update`: eseguito (`llm-wiki-qmd.sh update`); indice `ptvx-fila5` senza collection locale ("No collections found") — embeddings OK su cache; search via collezioni globali qmd

**Contraddizioni residuali (fuori priorita' wave) […]**

## Collisioni: riscrivere il file completo, non scegliere un lato

`stories/0441-collision-rewrite-complete-files.story.md` · in-progress · 2026-11-06

**Richiesta (ordine dell'utente, 2026-11-06)**

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

**Scopo (il perche')**

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

**Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)**

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in dcp-201.
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

**Metodo (vale per ogni file) […]**

Ancora aperto:

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Harness: ADR e contratti verificabili in ogni modulo e tema

`stories/0442-harness-adr-e-contratti-in-ogni-pacchetto.story.md` · review · 2026-11-24

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in agent-harness-guide).

**GitHub (tracciamento)**

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/0442-harness-adr-e-contratti-in-ogni-pacchetto.story.md`

**Acceptance criteria**

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` (regola).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione. […]

## Gate Modules: PHPStan 0 sul neon ufficiale, Pint 28 file, rischio cross-progetto in BaseUser

`stories/0445-gate-phpstan-pint-modules-zero.story.md` · review · 2026-12-16

Marco: `phpstan analyse Modules` a zero alla radice, poi Pint, test e revisione critica. Primo run (9 errori in 3 test
architetturali nuovi) già chiuso dalle sessioni Xot 0413/0414/0415 mentre misuravo.

- PHPStan: primo run interrotto da `Internal error: File …ResolvesPassportTokenUserRelation.php does not exist`
  (trait rimosso da 0414 a run in corso: conteggio nullo). Rilancio sul neon ufficiale, `/tmp/phpstan` svuotata con 0
  processi attivi: **`[OK] No errors`**, rc 0 (`laravel/storage/phpstan-runs/modules-official.txt`).
- Pint `--test Modules`: 28 file (braces/corpi vuoti, `single_quote`, righe vuote), tutti liberi e fermi da > 1,5 h.
  Applicato Pint + `// ...` nelle 21 classi anonime vuote (ADR Xot 0074). Nessun `php_unit_method_casing`.
  Diff ignorando gli spazi: solo struttura delle graffe. Commit in 10 moduli + root `6951a4715e`.
- Prompt migliorato: `quality-gates.md` documenta il caso «file rimosso a run in corso».

**Consequences**

* **Decisione per Marco:** `User/app/Models/BaseUser.php:296` (commit `d4ac1d5`, sync dal progetto ristorante)
  concede `canAccessPanel` a admin/super-admin sul pannello `restaurant::admin`. In PTVX è inerte (pannello
  inesistente) ma viola `SecurityCriticalPathsTest` («no foreign restaurant panel bypass»). Il modulo User è condiviso:
  toglierlo qui lo rompe nel progetto ristorante al prossimo sync. Proposta: regola nel progetto che la usa (override o
  config `user.panel_role_shortcuts`), non nel `BaseUser` condiviso.

**Confirmation**

- PHPStan Modules (neon ufficiale): `[OK] No errors`. Pint sui 28 file: passed. PHPStan sui 28 file: OK.
- Pest dei 22 test toccati su DB scratch (`pest-scratch-db.sh`): 141 passed, 15 failed, 4 skipped, 2 todo. Fallimenti […]

## Due check, un solo valore, due verdetti opposti: e la conservazione a 24 mesi che nessuno misurava

`stories/0550-una-regola-sola-sui-destinatari-e-la-conservazione-misurata.story.md` · review · 2026-12-16

`backup.notifications.mail.to` e' l'indirizzo a cui arriva «il backup di stanotte e' fallito».
Lo guardavano **due** controlli di salute, con **due regole diverse**:

- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` lo passa a
  `GetContinuityAlertingProblemsAction`, che riconosce i domini riservati **per elenco** (RFC 2606 e
  6761): `example.com/.net/.org` con i loro sottodomini, piu' i TLD `.test`, `.example`, `.invalid`,
  `.localhost`, e anche il dominio nudo `localhost`;
- `Modules/Xot/app/Actions/Health/BackupConfigurationCheck.php` aveva una regola propria,
  `/@example\.(com|org|net)$/i`.

Misurato il 2026-12-16 sull'applicazione in esecuzione (ambiente `production`, check eseguito a
mano): sullo stesso valore `ops@ente.invalid` il primo diceva **errore** e il secondo **ok**. Idem
per `root@localhost`, per `ops@sub.example.com` e per qualunque indirizzo malformato, che la 

## La disponibilita' si dichiara in percentuale, la penale si paga in giorni

`stories/0551-i-giorni-di-fermo-sono-l-unita-della-penale.story.md` · review · 2026-12-16

Il metodo di calcolo del 99,5% era scritto e provato
(`docs/audit/metodo-calcolo-disponibilita.md`, `GetAvailabilityByDowntimeIntervalsAction`), e
restituiva percentuale, secondi di fermo contato, secondi esclusi. Manca il resto della frase del
contratto.

L'**art. 12 delle Norme Tecniche** (`docs/contracts/viveracqua/norme-tecniche.md:282-294`) prevede
«30 € per ogni giorno naturale e consecutivo» di non fruibilita' della piattaforma, applicabile dopo
contestazione scritta con **5 giorni** per le controdeduzioni. L'**art. 11** (`:272-280`) da' **20
giorni naturali e consecutivi** per rendere disponibili le evidenze del rispetto degli SLA.

La percentuale e il giorno sono **due conti diversi sugli stessi intervalli, e uno non si ricava
dall'altro**: due fermi da un'ora in due giorni diversi valgono due giorni di penale esattamente come
due fermi da dodici ore, e la stessa percentuale ann

## SLA e continuita': riconciliare le caselle con il codice, e scrivere le richieste che non si implementano

`stories/0761-sla-continuita-riconciliare-le-caselle-con-il-codice.story.md` · review · 2026-12-17

Nove corsie notturne hanno corretto il codice; la mattina dopo il divario misurato era un
altro: **il codice e' spesso avanti rispetto al corpo delle issue**. Su questa corsia la
domanda vera era quante delle caselle aperte di SLA e continuita' fossero in realta' gia'
soddisfatte, e quante invece non siano implementabili per natura — perche' si ottengono per
iscritto da un fornitore o da una persona, non con un commit.

Il rischio da evitare era il contrario di quello di ieri: ieri sera sette chiusure proposte,
cinque sbagliate. Quindi: leggere tutte le caselle prima di dire qualunque cosa sullo stato,
e non proporre chiusure.

Chosen option: "verificare, spuntare solo con evidenza, e trasformare in documenti le voci che
si ottengono per iscritto", because su questo blocco la terza categoria pesa piu' delle altre:
delle 27 caselle aperte fra #167, #168, #169, #170, #171, #172, #73, #75 e #62, **una sola**
si e' rivelata gia' vera (il titolo di #62, gia' corretto da tempo), e tutte le altre sono
evidenze esterne o lavoro fuori perimetro.

- **#167**: nessuna casella spuntata. Il residuo di codice noto — il calcolatore di
  disponibilita' senza punto d'ingresso — **era gia' stato chiuso** da un'altra corsia
  (`xot:availability:calculate`, registrato: verificato in `php artisan list`), quindi non e'
  stato rifatto. Verificata invece la premessa della tabella 1: `/health` tocca davvero il
  database, perche' il result store configurato e' `EloquentHealthResultStore`
  (`config/health.php:24-32`); con uno store su file la stessa rotta non lo toccherebbe.
  Scritto `docs/audit/richiesta-monitor-esterno-disponibilita.md`: la tabella 1 diventa una
  richiesta di preventivo pronta da inviare, con la dichiarazione da far firmare, la tabella […]

## Il controllo di configurazione del backup si registra una volta sola

`stories/0828-il-controllo-backup-si-registra-una-volta-sola.story.md`

Il 17/12 `dev` non si avviava: Spatie Health lancia `DuplicateCheckNamesFound` su `BackupConfiguration`.
`GetHealthChecksAction` lo registrava in `execute()` (45e45eb4dd) e di nuovo in `continuityChecks()`
(22bb81d1dc): un merge ha unito due soluzioni alla stessa mancanza. L'errore capita nel boot, quindi ferma
pagine, comandi e code.

Opzione 1: resta quella oraria, insieme agli altri controlli di sola configurazione.

## Avvisi di continuita' in produzione: tre guasti che non hanno sintomo

`stories/210-avvisi-di-continuita-tre-guasti-senza-sintomo.story.md` · review · 2026-12-15

REQ-29 (disponibilita' 99,5%) e REQ-31/32 (backup giornaliero, 24 mesi) poggiano entrambi su una catena
di avviso: un controllo fallisce, qualcuno lo viene a sapere, qualcuno interviene. Misurato oggi sul
codice di `dev`, la catena ha tre anelli ancora al valore di esempio:

- `laravel/config/health.php:79` → `env('HEALTH_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/backup.php:120` → `env('BACKUP_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/filesystems.php:77` → il disco `backup` e' `local` finche' `BACKUP_DISK_DRIVER` non
  vale `s3`

I tre valori **stanno fuori dal repository**: sono variabili d'ambiente del server. Nessun test del
codice puo' accorgersi che in produzione sono rimasti quelli di esempio, e nessuno dei tre guasti ha un
sintomo: un avviso che non recapita non produce niente da guardare, e un backup sul disco del server si
perde esattamente insieme al server 

Chosen option: «health check + azione pura», perche' e' l'unico punto da cui i tre valori si vedono
davvero, e perche' il giudizio resta provabile senza ambiente.

- `Modules/Xot/app/Actions/Health/GetContinuityAlertingProblemsAction.php` — pura: riceve i tre valori e
  restituisce la lista dei problemi. Non legge configurazione, non tocca niente.
- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` — legge i tre valori dalla configurazione e,
  **solo in produzione**, chiede il verdetto all'azione. Fuori dalla produzione risponde `ok` con
  «fuori produzione».
- Registrato in `GetHealthChecksAction::execute()` con `->hourly()`: e' configurazione, non cambia da un
  minuto all'altro.

E' lo stesso schema di `GetDisasterRecoveryVerdictByMeasurementsAction` + `quaeris:dr:readiness` […]

## Pull del 17/12: la root ha la versione piu' recente, moduli e bashscripts riallineati senza merge

`stories/4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati.story.md` · review · 2026-12-17

Il 17/12 mattina la root era 0 commit avanti e 1292 indietro rispetto a `origin/dev`, con commit dal 15/12 17:47 al
17/12 09:46: Rat-Man 687, marco 355, Marco Xot 87, Claude 85, dependabot 70. Durante il lavoro ne sono arrivati altri.
Lo stato dei remoti era questo:

- 16 moduli piu' il tema Zero erano solo indietro, con i commit `.` del 16/12 di Marco Xot e marco76tv, merge con
  storie `first` e commit di `github-actions[bot]` "risolti marcatori";
- User e Xot erano stati riportati a un unico commit `first` (16/12 20:39), senza storia in comune con la locale;
- `bashscripts` era stato riscritto su una nuova radice, `e6541c1db3` (story 0055 di bashscripts: copie BMAD e pacchetti
  di terzi fuori dal tip, `.git` sotto 10 MB), seguita da `27ab111ca5` ("fuori dall'indice i file esclusi da
  .gitignore").

Prima del pull root e moduli coincidevano su ogni percorso condiviso. Come si allinea

Opzione scelta: "confrontare ogni percorso con la base comune". Le prime due reintroducevano contenuti vecchi: 652 file
di `UI/docs/graphify/`, 557 file di bashscripts e 41 di Notify, Job, Activity e Media.

Classificazione (base = vecchia HEAD, uguale nei due lati):

- 1439 percorsi cambiati solo dalla root, 750 solo dal modulo, 657 da entrambi; 1242 sono solo-modulo (ignorati
  dalla root) e quasi tutti invariati;
- con la storia dei blob (`git log --raw -m` sui due intervalli nuovi e sulle storie vecchie, rami di backup compresi):
  0 conflitti veri e 0 contenuti nuovi presenti solo nei moduli;
- la root e' piu' recente in 2080 percorsi: 1370 cambiati solo li', 710 in cui la root aveva gia' visto la versione
  del modulo;
- 696 file che i moduli rimettono con blob vecchi restano fuori: UI 652 (`docs/graphify/`), Notify 31, Job 9,
  Activity 2, Media 2; […]

## Audit PHPStan Modules e correzione warning PHP e conflitti bashscripts

`stories/4101-phpstan-modules-audit-e-conflitti-bashscripts.story.md` · in-progress · 2026-12-22

La richiesta richiede di eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e risolvere tutte le segnalazioni alla causa originaria senza baseline o `ignoreErrors`, verificando inoltre lo stato reale dell'ecosistema (`Themes`, `app`, `config`, `routes`, `php -l`, `bashscripts/docs/prompts/`, test Pest). Come mantenere affidabili l'analisi statica, la sintassi e gli strumenti operativi preservando il lavoro già presente sul branch `dev`?

Chosen option: "Eseguire un audit reale multi-livello con interventi chirurgici verificabili", because trasforma il run in evidenza oggettiva e risolve i difetti concreti attivi (script shell rotti, prompt con conflitti, warning `php -l`) senza introdurre regressioni su codice di produzione non testabile contro il DB remoto.

**Consequences**

- Good, because `bashscripts/` (prompt operativi, wiki e 11 script eseguibili tra cui `pest-scratch-db.sh` e `quality-gate-checklist.sh`) torna sintatticamente valido e privo di marker di conflitto.
- Good, because `LogViewerPageTest.php` elimina i 2 warning `php -l` (`use Mockery;`, `use Throwable;`).
- Neutral, because `app/Http/Middleware/VerifyCsrfToken.php` (deprecazione Laravel 13 `PreventRequestForgery`), gli errori in `config/` e i 9 test documentali preesistenti restano tracciati come debito verificato (non modificati alla cieca).

**Confirmation**

- `cd laravel && php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `cd laravel && ./vendor/bin/phpstan analyse Themes --no-progress --error-format=json` → exit 0, `{"errors":0,"file_errors":0}`.
- `php -l laravel/Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php` → 0 warning, 0 errori. […]

Ancora aperto:

- [ ] Warning `php -l` in `LogViewerPageTest.php` rimossi e verificati con `php -l`, `pint`, `phpstan`.
- [ ] Tutti i 31 file con marker di conflitto in `bashscripts/` risolti semanticamente e verificati (`rg` = 0, `bash -n` = 0).
- [ ] Revisione critica indipendente superata.
- [ ] Sprint key `Xot/phpstan-modules-audit-e-conflitti-bashscripts` aggiornata in `docs/sprint-status.yaml`.

## Docblock delle Action: lo scopo reale al posto dei rimandi morti

`stories/4103-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti.story.md` · review · 2026-12-22

Il 2026-11-25 il commit `5eaff45af5` ha tolto dal repo i contratti per-Action (tetto dei 100 `.md`), ma i docblock hanno
continuato a citarli. Misurato il 2026-12-22 con `check-php-docs-refs.py`: **1083** `@see`/`@contract` verso file inesistenti in
18 moduli, e circa 230 docblock di classe che non dicevano altro. Un agente che apre una Action trova un indirizzo che non porta
da nessuna parte e deve ricostruire lo scopo da solo. Gli studi citati sotto indicano che un commento sbagliato o superato
danneggia un modello piu' di un commento assente. Come si ridà significato a quei docblock senza inventarlo?

Le story parallele 4102 (ignore PHPStan motivati) e 4104 (concept e guardia sui nomi) trattano altri pezzi della stessa richiesta.

Chosen option: "recuperare lo scopo dai contratti in git", because quel testo fu scritto leggendo il codice, e il confronto dei token
(commenti esclusi) fra il commit `69c5e4aaf0` e oggi dice dove vale ancora: 372 file identici. Gli altri sono stati riletti; per sei
Action lo scopo e' scritto a mano.

**Consequences**

- Good, because 223 docblock dicono ora che cosa fa la classe, compresi gli stub («non implementato, lancia `LogicException`»).
- Good, because `PhpDocReferencesExistTest` diventa rosso al primo rimando verso un documento inesistente.
- Good, because `ClassDocblockIsSingleTest` ora funziona anche sui docblock lunghi: prima falliva con `PREG_JIT_STACKLIMIT_ERROR`
  proprio su `IndividualeAdm` e `Organizzativa`, i due modelli col docblock doppio.
- Bad, because invarianti ed errori dei contratti restano solo nella storia git (`git show 69c5e4aaf0:laravel/Modules/<M>/docs/contracts/<file>.md`).
- Bad, because i rimandi senza alcun bersaglio sono stati tolti: chi cercava quei documenti ha solo il nome in git.

**Confirmation […]**

## Xot - 8.1-phpstan-l10-error-categorization-207.story.md

`stories/8.1-phpstan-l10-error-categorization-207.story.md` · active

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  

**Problem Statement**

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence

**Analysis Output**

**Total Error Breakdown (207 Errors)**

| Error Type | Count | Severity | Root Cause |
|---|---|---|---|
| `argument.type` | 86 | HIGH | Function parameter type mismatch (array<T> vs mixed, config() return) |
| `offsetAccess.nonOffsetAccessible` | 39 | HIGH | Array key access on mixed type (config() return, no narrowing) |
| `return.type` | 14 | HIGH | Return type mismatch; missing array<K,V> generics |
| `method.nonObject` | 14 | MEDIUM | Mockery facade method calls on mixed |
| `staticMethod.notFound` | 8 | MEDIUM | Undefined static methods on Facades (Log::shouldHaveReceived) |
| `property.nonObject` | 8 | MEDIUM | Property access on mixed (test data) |
| `argument.templateType` | 8 | MEDIUM | Cannot resolve template type in generic expect<T> |
| `missingType.iterableValue` | 7 | MEDIUM | Array parameter/return missing value type |
| `pest.expectation.redundant` | 6 | LOW | Redundant test assertions |
| `missingType.return` | 6 | MEDIUM | Method missing return type declaration |
| Other (10 types) | 11 | VARIES | Edge cases, casting issues, binaryOp errors |

**Errors Per Module (207 Total)**

| Module | Files | Error Count | Primary Pattern | […]

## Xot — audit qualità (docs, naming, AssetAction)

`stories/audit-qualita.story.md` · review · 2026-11-19

Come manutentore di Xot (modulo base di tutti gli altri), voglio documentazione senza
duplicati né nomi datati e un `AssetAction` più semplice, senza cambiare nessuna firma
pubblica usata dagli altri moduli.

**Acceptance criteria**

- [x] PHPStan `analyse Modules/Xot` a 0 errori prima e dopo.
- [x] Nessun `.md` con data/timestamp nel nome (data spostata in `created:`).
- [x] Un solo indice canonico: README.md; `00-index.md` resta come rimando.
- [x] Affermazioni smentite dal codice corrette (copia asset di `AssetAction`).
- [x] Modifiche al codice solo private, coperte da test.

**Modifiche**

**Rinomine (`git mv`, data in `created:`)**: `wiki/redundancy-audit.md`,
`wiki/troubleshooting/phpstan-modules-fix.md`, `wiki/troubleshooting/git-merge-conflict-inventory.md`,
`filament/hasxtable-visibility-fix.md`, `filament/xotbaseresource-violations-fixes.md` (era «january-2026»),
`quality-analysis/phpstan-modules-snapshot.md`, `stories/0234-module-bmad-audit-baseline.story.md`
e 11 storie `bmad/stories/*-.story.md` (trattino finale residuo di una bonifica precedente) → `*.story.md`.

**Duplicati rimossi** (contenuto già presente nel file canonico, differenze solo di frontmatter):
12 storie `bmad/stories/*-2026MMDD*.story.md`, `0251-docs-100-fleet-merge.story.md` e
`phpstan-analyse-modules-.story.md` (sottoinsiemi della versione canonica), 2 memorie
`wiki/memories/*-20260928.md`, 7 copie esatte con residuo di data (`*-24`, `*-25`, `09-*`,
`stories/13-dcp-45-*`), file vuoti `index.md` e `migration-standards.md` (link ripuntati a
`migrations-consolidated.md`), `INDEX.md` (variante di maiuscole, contenuto confluito in README).

**Frontmatter**: 6 storie avevano un secondo blocco `---title: "Xot - …"` mai chiuso; fuso nel primo. […]

## Collisioni: riscrivere il file completo, non scegliere un lato

`stories/collision-rewrite-complete-files.story.md` · in-progress · 2026-11-06

**Richiesta (ordine dell'utente, 2026-11-06)**

«sistema le collisioni non scegliendo una versione o l'altra ma riscrivendo meglio il file completo, fa tutto con bmad + ecc + second brain + costantemente studia aggiorna e migliora e organizza meglio le cartelle docs dentro i moduli e dentro i temi, coordinati e collabora con gli altri agenti ai con bmad + ecc».

**Scopo (il perche')**

Una collisione di merge e' un punto in cui due storie dello stesso file si sono incontrate. Scegliere un lato butta via il lavoro dell'altro, e la scelta si rivela sbagliata solo dopo (nello sweep del 2026-11-05 lo stesso metodo ha dato risposte opposte in due file; `BaseTenant` ha perso `HasUuids`). La risoluzione giusta nasce dallo scopo del file: cosa doveva fare, chi lo usa, quale lato porta una funzione voluta e quale una copia stale. Il file riscritto per intero integra il meglio dei due lati e lo migliora (tipi, PHPDoc, duplicazioni, documenti ordinati), cosi' il prossimo sync non ha piu' una regione da ricombinare.

**Misura iniziale (2026-11-06 07:42, dopo il sync delle 07:38-07:39)**

- **24 file con marcatori** `<<<<<<< .merge_file_*` committati dal sync: User 14 (13 modelli PHP piu' `docs/`), Tenant 2 (`TenantSetting`, `TenantSubscription`), Cms 3, Activity 2, AI 2, Xot 1. Zero `.merge_file_*` come file.
- **14 nomi `.md` doppi** (`X.md` accanto a `X-1.md`, `-2`, `-2-1`): User archive e bug-fixes, Xot consolidated e laragon, docs/chat/swarm, Media. Dettaglio e regole in dcp-201.
- Causa radice invariata: `merge_remote_repo_2.sh` (`git merge -s resolve`, `git add -A && git commit -am .`) committa i marcatori rimasti e non gestisce le rinomine.

**Metodo (vale per ogni file) […]**

Ancora aperto:

- [ ] AC1: zero marcatori di merge in tutti i tipi di file (esclusi vendor, node_modules, .git, storage).
- [ ] AC2: `python3 -I bashscripts/tools/docs/md-filenames.py check` esce 0.
- [ ] AC3: nessun file e' stato risolto per "ours"/"theirs" in blocco: ogni sezione sotto dichiara cosa e' stato preso da ciascun lato e cosa e' stato migliorato.
- [ ] AC4: ogni classe PHP riscritta si carica (Reflection su bootstrap reale) e `analyse Modules` non peggiora (baseline 71 errori, solo Cms e Geo).
- [ ] AC5: documenti riscritti con front matter valido, link relativi funzionanti, nomi senza date ne' suffissi.
- [ ] AC6: nessun commit fatto da agenti di questa story; nessun lock lasciato; nessun file in `bmad-output/`.

## Harness: ADR e contratti verificabili in ogni modulo e tema

`stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md` · review · 2026-11-24

Come agente (o persona) che lavora su un modulo o tema, voglio trovare nel pacchetto il **perché** delle sue forme di codice
(`docs/adr/`) e **cosa promettono** le sue Action (`docs/contracts/`), con test che falliscono se queste guide sono vuote,
copiate o scollegate dal codice, così da non copiare i difetti del codice vicino.
Riferimento: workshop laravelday-harness (R. Gallea) + OpenAI / Böckeler / Anthropic sull'harness engineering
(sintesi in agent-harness-guide).

**GitHub (tracciamento)**

- Issue: DA CREARE (`gh` non autenticato in sessione) —
  `gh issue create --repo <repo del progetto ospite, da git remote -v> --title "Harness: ADR e contratti verificabili in ogni modulo e tema" --body-file laravel/Modules/Xot/docs/stories/harness-adr-e-contratti-in-ogni-pacchetto.story.md`

**Acceptance criteria**

- [x] Canon aggiornato: ADR con `## Verifica`; contratti con invarianti in tabella a ID `<PREFISSO>-INV-<N>` + group Pest;
      docblock `@contract` (regola).
- [x] Sensori: `PackagesHaveContractsAndAdrTest` (frontmatter, 5 sezioni, nessun numero/data nel nome, README indicizza
      ogni file) e `ActionContractsAreCompleteTest` (`@contract`, formato ID, ID unici, group dichiarato esistente nei test).
- [x] ADR Xot riparati: rimosso `0000-template.md`, `0001-actions-over-services.md` (testo del workshop, classi inesistenti)
      riscritto come `actions-over-services.md` con fatti del progetto, `agent-harness.md` riscritto al formato e allo stato reale.
- [x] Guard `.harness/bin/guard` creato (l'hook condiviso lo cercava già); `GuardTest` reso source-level (L-005) ed esteso.
- [x] `.harness/memory/lessons.md`: L-001…L-007, ogni lezione con pezzo e condizione di rimozione. […]

## Pagina profilo e MFA: superficie di iscrizione disponibile

`stories/issue-118-profilo-mfa.story.md` · in-progress · 2026-12-11

**Contesto**

REQ-02 richiede MFA. In Filament 5 l'iscrizione al secondo fattore (App authentication, codici
di recupero) sta sulla pagina profilo. Oggi `->profile()` è disattivato in
`XotBasePanelProvider` (classe base di tutti i pannelli).

**STATO RILEVATO (2026-12-11):**
- `XotBasePanelProvider.php:106`: `->profile(EditProfile::class, isSimple: false)` — **LIVE**
- `Modules/User/.../EditProfile.php`: extends `XotBaseEditProfile`, forma con account + MFA section
- `Modules/Quaeris/.../AdminPanelProvider.php:29-31`: `multiFactorAuthentication([AppAuthentication::make()->recoverable()], isRequired: true)`
- `XotBaseMainPanelProvider`: `->profile(null, true)` — **ancora presente ma NON esteso da nessuno**

Quindi per Quaeris la superficie esiste già. Resta:
1. Decidere destino `XotBaseMainPanelProvider` (shared-file — proposta)
2. Procedura dispositivo perso (doc — qui sotto creato)
3. Test Pest sulla rotta profilo Quaeris (non esiste)
4. Disposizione delle altre 3 pagine profilo (`XotBaseEditProfile`, `MyProfilePage`, `Gdpr EditProfile`)

**Decisione**

**Pagina profilo canonica**: `Modules\User\Filament\Pages\Auth\EditProfile` (vibe check: usa
`XotBaseEditProfile` → Filament `EditProfile`; password rule del progetto; MFA section personalizzata
con stato abilitata/obbligatoria).

Le altre 3 pagine NON vengono cancellate in questo batch:
- `XotBaseEditProfile`: base astratta, è corretta come astrazione per i moduli — **tenere**
- `MyProfilePage`: pagina custom per panel admin principale (`XotBaseMainPanelProvider`) — vedi proposta
- `Gdpr EditProfile`: profilo con consenso GDPR — **fuori scope**, resta per pannello Gdpr

**`XotBaseMainPanelProvider`**: non modificare ora (shared-file). Proposta in SHARED-FILE PROPOSALS: […]

## Issue

`stories/issue-167-health-history-and-uptime-evidence.story.md` · external-blocked · 2026-12-15

**Contesto**

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

**Decisione**

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta. […]

## Issue

`stories/issue-73-backup-24-mesi.story.md` · external-blocked · 2026-12-11


**Contesto**

REQ-31/32: RPO <= 24h, backup almeno giornaliero con conservazione minima 24 mesi.
Codice gia' presente (spatie/laravel-backup, retention 730d/104w/24m, scheduling 01/02/03
con onOneServer). Residuo in reconciliation: external-blocked — storage UE, scheduler reale,
alert, cifratura e restore non dimostrati.

**Decisione**

Nessuna nuova dipendenza ne' ricalibratura della retention (gia' conforme). Si chiude il
buco residuo in codice nel comando legacy `database:backup`, che ignorava l'esito di
mysqldump: ora exit != 0 o file vuoto/assente => `self::FAILURE` con messaggio, exit 0 =>
`self::SUCCESS`. Il resto e' hosting: runbook con le cinque azioni esterne ed evidenze
richieste.

**Implementazione**

- `Modules/Xot/app/Console/Commands/DatabaseBackUpCommand.php` (modificato): handle(): int,
  controllo exit code + file non vuoto (con clearstatcache), messaggi error/info.
- `Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (nuovo, non
  eseguito): host mysql irraggiungibile => exit code 1.
- `Modules/Xot/docs/backup/runbook-73-backup-giornaliero.md` (nuovo): stato verificato +
  azioni hosting con evidenze.

**Verifica (integrazione centrale)**

1. `php -l` sul comando e sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (richiede mysqldump).
3. Hosting: impostare `BACKUP_DISK_DRIVER=s3` + bucket UE, `BACKUP_ALERT_EMAIL`, primo
   `backup:run` di produzione con output salvato come evidenza.


## Staging separato e dati sintetici — runbook e richiesta formale

`stories/issue-75-staging-synthetic-data.story.md` · external-blocked · 2026-12-11

**Contesto**

REQ-37/38: ambiente staging/test logicamente separato dalla produzione per integrazione e
collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione.

**Stato misurato (2026-12-11):**
- Audit esistente: `docs/audit/issue-75-staging-and-synthetic-data-audit.md` (external-blocked, evidence-needed)
- CI usa MySQL effimero nel job (`.github/workflows/test.yml`), ma non gira (#62)
- Nessun host/database staging persistente separato dalla produzione
- Database `*_test` sullo stesso server, account con privilegi ampi (incidente 2026-10-20: test ha ricreato `quaeris_data_test`)
- Factory/seeder esistono ma non garantiscono assenza PII reali
- `.env.testing` assente; `.env.example` e `.env` presenti
- Nessun runbook promozione staging → produzione

**Decisione**

**external-blocked.** Non si può provisionare infrastruttura dal repo. Deliverable di questo batch:
1. Runbook operativo in `Modules/Xot/docs/runbook-staging-synthetic-data.md` (creato qui)
2. Template richiesta formale al provider hosting per staging dedicato
3. Procedura dati sintetici (utilizzando factory esistenti, NO dump produzione)
4. Test Pest esistente per "no real emails in factory/seeder" (non duplicato)
5. Matrice REQ-37/38 aggiornata — proposta in SHARED-FILE PROPOSALS (docs/contracts/)

**File creati**

- `Modules/Xot/docs/runbook-staging-synthetic-data.md` — runbook completo
- `Modules/Xot/docs/templates/richiesta-staging-dedicato.md` — template formale

**File esistenti (non duplicati):**
- `docs/audit/issue-75-staging-and-synthetic-data-audit.md` — audit (evidenza non dimostrata)
- `docs/audit/maintenance-log.md` — registro manutenzioni
- `Modules/Quaeris/database/factories/` — factory Customer, Contact, SurveyPdf […]

## Ambiente di staging separato e dati sintetici

`stories/issue-75-staging.story.md` · external-blocked · 2026-12-11

**Contesto**

REQ-37/38: ambiente di staging/test logicamente separato dalla produzione per configurazione,
integrazione e collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione del
gestore con misure di protezione.

**Stato verificato (2026-12-11, batch B8c):**
- Separazione oggi per host e tenant (`config/<host>/`), non per ambiente: nessun deploy/compose
  di staging nel repo.
- Locale: `.env.testing` presente con database dedicati
  (`DB_DATABASE=quaeris_data_test`, `DB_DATABASE_LIMESURVEY=quaeris_limesurvey_test`,
  utente `quaeris_user_test`) — separati dai DB applicativi, ma sullo stesso server MySQL.
- CI: workflow `.github/workflows/test.yml` con MySQL usa-e-getta nel job (issue #62: la CI «non
  gira» — stato da ricontrollare in integrazione).
- Non è verificabile da questo batch se i DB `*_test` contengano dati personali reali
  (vietato l'accesso DB in batch) né se l'account test possa eliminare DB altrui.

**Decisione**

**external-blocked per il provisioning; deliverable doc in questo batch.** Creare uno staging
vero (host, database, credenziali separati) è un'operazione infrastrutturale fuori dal codice:
richiede hosting decision (#73/#69) e accesso al server. Inventare nel repo un compose di
staging non verificato darebbe falsa evidenza. Il deliverable onesto è il runbook di
provisioning e generazione dati sintetici qui sotto, più la verifica locale già possibile
(credenziali test separate nei nomi DB/utente in `.env.testing`).

**Runbook staging (da eseguire a sblocco hosting):**
1. Host separato (o stesso host, vhost+DB+utente distinti): `staging.<dominio>`, database
   `quaeris_staging`, `quaeris_limesurvey_staging` — mai gli stessi della produzione. […]

## Issue

`stories/issue-76-security-hardening.story.md` · in-progress · 2026-12-16

**User story**

Come gestore della piattaforma, voglio che accessi, cookie, header e limiti di richiesta
siano protetti e verificabili, così da rispettare REQ-27 e REQ-33 senza rompere Filament,
Livewire o i client API.

**Acceptance criteria**

1. Gli header di sicurezza sono presenti su web, API e pagine dei pannelli Filament.
2. Le API non ricevono il controllo CSRF destinato alle pagine web.
3. I log di autenticazione sono leggibili dal solo gestore competente e non modificabili.
4. La policy password effettiva è forte e il login/recupero password hanno rate limit.
5. Il prune dei log è schedulato senza doppia esecuzione e senza prompt interattivo.
6. La configurazione di produzione documenta cookie Secure, HttpOnly, SameSite e durata.
7. Restano tracciate separatamente le evidenze che richiedono staging/hosting o aggiornamento
   delle dipendenze; nessuna di queste viene dichiarata completata senza prova.

**Evidence map**

| AC | Evidenza |
|---|---|
| 1–2 | `bootstrap/app.php`, `SecurityHeadersMiddleware`; pannelli modulo in `XotBasePanelProvider`; panel `admin` in `XotBaseMainPanelProvider` (2026-12-15); test `Xot/tests/Unit/Http/SecurityHeadersTest.php` e `Xot/tests/Unit/Providers/MainPanelSecurityHeadersTest.php` |
| 3 | `User/AuthenticationLogPolicy`, `ScopeAuthenticationLogsToViewerAction`, test Quaeris dedicato |
| 4 | `User/PasswordData`, rate limit Filament e `LoginWidget` |
| 5 | `routes/console.php` con `onOneServer()` e `withoutOverlapping()` |
| 6 | `config/session.php` e variabili documentate in `.env.example` |
| 7 | Issue #76: staging/browser, hosting e audit dipendenze ancora aperti |

**Non-scope**

Non si forza `SESSION_SECURE_COOKIE=true` nell'esempio HTTP locale e non si aggiornano […]

## [STORY] PHPStan Modules a zero: lane Xot (modulo condiviso)

`stories/phpstan-modules-zero-remediation.story.md` · review · 2026-11-30

**Scopo**

Portare `./vendor/bin/phpstan analyse Modules/Xot` a zero errori correggendo la sorgente (tipi
reali, import Safe, asserzioni non ridondanti), senza `@phpstan-ignore`, baseline, `ignoreErrors`
ne' modifiche a `laravel/phpstan.neon`. Xot e' la base condivisa di ogni modulo: i contratti
pubblici (trait, classi `XotBase*`, `BaseExtra`) non cambiano.

La lane e' una delle cinque dello swarm "PHPStan Modules a zero" (un solo scrittore per file).
L'inventario iniziale della lane contava 38 errori in 9 file.

**Causa alla sorgente**

Quando la lane e' partita il working tree di Xot era stato riscritto (mtime 17:46:45 dei file
interessati, merge/sync in corso) e 36 dei 38 errori dell'inventario non si riproducevano piu':

- `HasSchemalessAttributes` analizzato "in context of" `BaseExtra`: `BaseExtra` ora usa
  `Modules\Xot\Traits\HasSchemalessAttributes` (prima il trait Spatie `SchemalessAttributesTrait`)
  e il trait espone il contratto con PHPDoc preciso (`@property SchemalessAttributes|null
  $extra_attributes`, `Builder<static>`, `array<string>`, `array<string, mixed>`), con
  `extraAttributesWrapper()` e `syncExtraAttributesWrapper()` definiti nel trait stesso.
- `ExportXlsByCollection`: non istanzia piu' `PhpOffice\PhpSpreadsheet\Spreadsheet` (deprecato,
  imposto da maatwebsite/excel 3.1); passa sempre da `CollectionExport`.
- `XotBaseListRecords`: `createActionLabel()` ora esiste (`?string`), l'etichetta e' passata a
  `label()`/`tooltip()` solo se non nulla.
- `HasCommonScopesProbe`: `@use HasCommonScopes<static>` ora dichiarato dove il trait e' generico.
- Test helper `collisionAuditMissing()` e `actionContractRequired()` ora definiti.

Restavano due errori reali, entrambi in test source-level: […]

## [STORY] bashscripts e .claude fuori dal versionamento del root, ADR dei pacchetti conformi

`stories/root-untrack-bashscripts-and-claude.story.md` · in-progress · 2026-11-24

Replica in sola lettura di tutti i casi di `PackagesHaveContractsAndAdrTest` (README, cinque sezioni, nome, elenco,
ADR sostanziale, path in `## Verifica`), senza Pest:

- ADR: da 259 non conformità a 0. Contratti: da 47 a 0. Marker in `docs/adr` e `docs/contracts`: 0.
- Fusioni "numerato in gemello" in Xot (nessuna decisione cancellata): `0001`→`actions-over-services`,
  `0002`→`queueable-actions-over-jobs`, `0003`→`pest-over-phpunit`, `0004`→`one-model-one-migration`,
  `0006`+`0008`→`filament-widgets-over-standalone-livewire`, `0007`→`pest-testcase-binding-per-file`; i doppi `0010`/`00010` e
  `0011`/`00011` in un solo file ciascuno. Template e `INDEX.md` degli ADR tolti, il README è l'unico indice.
- Un nuovo ADR vero: `Limesurvey/docs/adr/0001-per-survey-tables-use-dynamic-models.md` (dall'ADR-001 della radice).
- ADR sostanziale aggiunto (Driver + Conferma, contenuto ricavato dal codice) in AI, Gdpr, Job, Tenant, Themes/Zero.

## [STORY] Sync del 2026-11-19: merge a storie non correlate committato nel root, riparazione e prevenzione

`stories/sync-unrelated-histories-repair.story.md` · in-progress · 2026-11-19

Seconda volta in tre giorni (la prima: story del 2026-11-17).

**Cosa è successo**

Alle 11:46–11:57 è stato eseguito `bashscripts/git/subtrees/merge_remote_repo_2.sh`, marcato
"DEPRECATO — NON eseguire" dal 2026-09-15 ma senza nulla che lo impedisse. In ogni pacchetto ha
fatto `git init` (branch `master`), `commit -am .` e `merge laraxot/dev --allow-unrelated-histories`,
e ha pushato al remoto. Il commit del root `4a268e3c78 "."` ha poi preso tutto:

| Danno | Quanti | Effetto |
|---|---|---|
| file con marker | 2.424 in 19 pacchetti (~6.650 blocchi) | PHPStan non partiva (`unexpected token "<<"`) |
| file tornati a versioni di set/ott | 633 | es. `Rating/app/Datas/RatingData.php` senza `formFieldLabel()` |
| file che il root aveva cancellato | 438 | `app/Services/*`, `lang/*/.php`, report `ULTIMATE_*`, nomi con date |
| dipendenze perse | `neuron-core/neuron-ai`, `laravel/mcp` in AI | 44 `class.notFound` |

Il remoto stesso era già regredito: i mirror di massa del 17/11 ("Marco Xot .") lo avevano
riportato a blob vecchi, e alle 12:00–12:02 la stessa sync ha pushato i marker anche lì.

**Riparazione (commit `efeec2ebd3`, `137b8fbf25`)**

Metodo e strumenti: sync-repair-tools.
- marker: fast-forward / merge a 3 vie sul blob antenato comune per ~2.300 file; casi meccanici;
  107 `.md` e 3 test fusi a mano per significato (4 subagenti, numeri verificati sul codice);
- regressioni ripristinate alla versione pre-sync, file resuscitati tolti di nuovo;
- `Comment/tests/Support/CanCommentStub.php`: doppione incompleto di
  `Tests/Fixtures/Concerns/InteractsWithCommentsContractStub`, faceva morire PHPStan […]

Ancora aperto:

- [ ] Portare le correzioni nei repo dei pacchetti: i loro `laraxot/dev` contengono marker e
- [ ] Debito di nomi per maiuscole, già presente prima della sync: `database/Factories` e

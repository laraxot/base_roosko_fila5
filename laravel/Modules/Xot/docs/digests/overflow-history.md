---
created: 2026-11-30
updated: 2026-12-16
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 496 file oltre target 100.

### `00-index.md` — Xot — indice canonico


# Xot — indice canonico

- [README](README.md) — identità e aree della documentazione;
- [contracts/xotbase-classes.md](../contracts/xotbase-classes.md) — **cosa garantiscono le classi `XotBase*` a chi le
  estende**: il contratto che rende prevedibile ogni modifica a questo modulo;
- [filament/record-anchor-return-to.md](filament/record-anchor-return-to.md) — tornare alla riga giusta dopo Crea/Modifica
  e perche' `return_to` e' validato contro l'open redirect (`RecordAnchor`);
- [architecture/](architecture/) — architettura fondazionale;
- [bmad/](bmad/) — decisioni e storie;
- [wiki/](wiki/) — regole operative;
- [standards/](standards/) — standard condivisi;
- [contratto docs](../../../../bmad-output/docs-architecture/module-theme-docs-contract.md).

Le directory storiche restano consult

### `annotations.md` — annotations


//---
continuo di type_hinting
--//

//-------------
https://github.com/LaravelCollective/annotations
Scanning your event handlers, controllers, and models can be done manually by
using php artisan event:scan, php artisan route:scan,
or php artisan model:scan respectively.
In the local environment, you can scan them automatically by
setting protected $scanWhenLocal = true.
//-----------------
https://github.com/qsun/ModelAnnotation
-- mi sembra una annotation diversa

squizlabs/php_codesniffer
phpmd/phpmd
phpstan/phpstan


### `architecture/architecture-best-practices.md` — Convenzioni di naming per le azioni (Actions)


## Convenzioni di naming per le azioni (Actions)

Per tutte le azioni che operano su chiavi di aggregazione specifiche (es. stabi, valutatore_id, ecc.), si raccomanda l'uso esplicito del suffisso `By<Chiave>` nel nome della classe. Esempio:
- `UpdateRestiPondByValutatoreIdAction` (corretto)
- `UpdateRestiPondValutatoreIdAction` (da evitare)

Questa convenzione migliora la leggibilità e la chiarezza del codice, rendendo immediatamente evidente la logica di aggregazione utilizzata.

**Collegamento bidirezionale:**
- [Motivazione e applicazione nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md)

## Memo e regole operative permanenti (per tutti i moduli che seguono Xot)

### 🚨 REGOLA CRITICA FONDAMENTALE: Estensione Classi XotBase

**MAI ESTENDERE CLASSI FILAMENT 

### `architecture/architecture-complete.md` — Xot Module - Complete Architecture Guide (2025)


# Xot Module - Complete Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Core Foundation Module

## Table of Contents

1. [Module Overview](#module-overview)
2. [Core Components](#core-components)
3. [Architecture Patterns](#architecture-patterns)
4. [Code Quality Status](#code-quality-status)
5. [Integration Guide](#integration-guide)
6. [Best Practices](#best-practices)

---

title: "architecture complete"
type: note

### `architecture/architecture-overview.md` — architecture-overview



### `architecture/canonical-blade-view-path.md` — Percorso canonico delle viste Blade Xot


# Percorso canonico delle viste Blade Xot

Il percorso canonico delle viste di un modulo è:

```text
Modules/<Modulo>/resources/views
```

Per Xot il provider registra esclusivamente `resources/views` tramite il
namespace `xot::` (`XotBaseServiceProvider::registerViews`). `app/Resources/views`
è un residuo legacy non registrato dal provider e non deve ricevere nuove viste.

I file legacy esistenti restano intatti per compatibilità e per consentire una
migrazione successiva, owner-localizzata e verificata. Non si devono creare
copie parallele né cancellare automaticamente il percorso legacy.

Il test `CanonicalBladeViewPathTest` mantiene questa frontiera:

- `resources/views` esiste e contiene almeno `index.blade.php`

### `architecture/development-rules.md` — Regole Generali di Sviluppo del Progetto

# Regole Generali di Sviluppo del Progetto

## Collegamenti
- [Documentazione generale progetto](/project_docs/README.md)
- [Regole Filament](filament-best-practices-2.md)
- [Convenzioni Namespace](namespace-conventions.md)
- [Standard di Codice](../archive/code-standards.md)
- [Documentazione](documentation-guidelines.md)

## Processo di Correzione Errori

### Metodologia Obbligatoria
Ogni correzione di errore deve seguire questo processo:

1. **COMPRENDI**: Analizza approfonditamente la causa dell'errore
2. **DOCUMENTA**: Aggiorna la documentazione nella cartella docs più vicina all'errore (esclusa docs root)
3. **COLLEGA**: Crea collegamenti bidirezionali ai file della cartella docs principale
4. **STUDIA**: Studia approfonditamente le cartelle docs coinvolte prima di implementare
5. **

### `architecture/xot-architecture-overview.md` — Xot Architecture


# Xot Architecture

Xot is the foundational layer of Laraxot. It provides base classes, conventions, and utilities that all 47 other modules extend.

## Core Abstractions

**Base Classes:**
- `XotBaseModel` — Eloquent models with `created_by`, `updated_by`, `deleted_by` tracking
- `XotBaseUuidModel` — UUID-keyed models
- `XotBaseTreeModel` — Hierarchical (adjacency list) models
- `XotBaseResource` — Filament resources with `final form()` and `infolist()`
- `XotBasePage` — Filament pages
- `XotBasePanelProvider` — Filament panel configuration with auto-discovery
- `XotBaseServiceProvider` — Module initialization and convention-driven registration
- `XotBaseMigration` — Idempotent migration methods

**Rationale:** Framework APIs (Filament, Livewire, Laravel) change every major version. Xot 

### `architecture/xotbasemanagerelatedrecords-convention-over-configuration-brainstorm.md` — Convenzione e delega: due decisioni separate


# Convenzione e delega: due decisioni separate

Direzione aggiornata: riusare form(Schema) e table(Table) della Resource correlata. La precedente proposta di centralizzare solo getFormSchema/getTableColumns è insufficiente come architettura finale richiesta dall'utente. Non viene riproposta nei trait globali.

**Risoluzione** significa scegliere la Resource corretta. **Delega** significa applicarne l'intera configurazione. Una selezione automatica sbagliata non diventa corretta perché la delega è completa; viceversa una selezione esplicita può restare DRY usando i resolver Xot della Resource scelta.

Il censimento testuale corrente trova 9 dichiarazioni dirette: 8 pagine applicative e 1 fixture. Non equivale a 8 pagine registrate, montabili o convertibili. Le precedenti percentuali su 7/8

### `bashscripts/bashscripts-organization.md` — Organizzazione Cartella BashScripts

# Organizzazione Cartella BashScripts

## Regola Fondamentale

La cartella `bashscripts` deve contenere **SOLO** il file `README.md` nella root. Tutti gli altri file devono essere categorizzati e organizzati in sottocartelle tematiche.

## Struttura Organizzata

### Root Directory
```
bashscripts/
├── README.md          # UNICO file permesso nella root
├── .gitignore         # File di configurazione Git
└── [sottocartelle]/   # Tutte le sottocartelle tematiche
```

### Sottocartelle Tematiche

#### 1. **analysis/** - Script di Analisi
- `analyse_module.sh` - Analisi singolo modulo

### `bashscripts/docs/filament-version.md` — Filament Version Declaration: {ModuleOrThemeName}

# Filament Version Declaration: {ModuleOrThemeName}

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer): template propagato ai package `docs/`

### `bmad/00-index.md` — Indice BMAD — Xot


# Indice BMAD — Xot

- [Purpose](./purpose.md)
- [Audit](./audit.md)
- [Audit dettagliato](./audits/xot-audit.md)
- [Piano di miglioramento](./piano-miglioramento.md)
- [Epic e story](./epics.md)
- [Decision log](../decision-log.md)
- [Brainstorming](./brainstorming.md)
- [Story audit modulo](./stories/module-bmad-audit.story.md)
- [PHPStan Modules zero (swarm Quick Flow)](./stories/phpstan-modules-zero-swarm.story.md) — campagna attiva `Xot/phpstan-modules-zero-swarm`
- [ECC](../ecc/00-index.md)
- [Purpose root](../wiki/reference/raccolta-funzionalita.md#purpose-8379d77865)

### `bmad/7.1-bmad-docs-audit-report.md` — BMAD Docs Audit: Moduli e Temi

# BMAD Docs Audit: Moduli e Temi

**Data:** 2026-10-06  
**Ambito:** Analisi struttura docs in 18 moduli + 3 temi  
**Obiettivo:** Mappare conformità BMAD e opportunità di consolidamento

## Riepilogo esecutivo

- **18 moduli:** 10 con stories (55%), 8 senza (45%)
- **3 temi:** 2 con stories (67%), 1 senza (33%)
- **Moduli exemplary:** IndennitaResponsabilita, Rating, Sigma, Ptv
- **Infra senza stories:** Activity, Job, Lang, Media, Notify, UI, Xot
- **Opportunità:** Consolidamento docs sparse, rimozione duplicati di filename

## Moduli con BMAD completo (10)

✅ **Incentivi**  
- 5 stories, 22 bmad files  
- docs/stories/, docs/wiki/, docs/bmad/ strutturati


### `bmad/architecture/module-boundary.md` — Xot — architettura

# Xot — architettura

## Scopo osservato

Modulo base con funzionalità core e strutture fondamentali. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 679 file.
- Test PHP in `tests/`: 286 file.
- Aree applicative: `Jobs`, `Enums`, `QueryBuilders`, `Exports`, `Database`, `States`, `Http`, `Filament`, `Parsers`, `Resources`, `Support`, `DTOs`, `Events`, `Routes`, `Exceptions`, `Services`, `Contracts`, `Models`, `Console`, `Relations`, `Actions`, `PHPStan`, `Traits`, `Mail`, `Providers`, `View`, `Helpers`, `Presenters`, `Rules`, `Interfaces`, `Casts`, `Datas`, `App`, `Mixins`, `QueryFilters`, `ValueObjects`, `ViewModels`, `Bus`, `Adapters`, `Phpstan`, `Repos

### `bmad/audit.md` — Audit BMAD — Xot


# Audit BMAD — Xot

SSoT dettagliata: [audits/xot-audit.md](./audits/xot-audit.md) · scopo: [purpose.md](./purpose.md)

**In una frase:** Xot è il fondamento architetturale (kernel Laraxot): classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), Actions riusabili, contratti per la type-safety, guardie di test e pattern che tutti gli altri moduli estendono. Nessun modulo estende Filament direttamente: si estendono `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale, e Xot è il posto dove vive.

## Inventario misurato (2026-11-16)

| Voce | N |
|---|---:|
| PHP `app/` | 602 |
| Test PHP | 329 |
| Models | 51 |
| Policy | 15 |
| Resource | 7 |
| Widget | 16 |
| Actions | 238 in `app/Actions` (257

### `bmad/audits/build-deps-audit.md` — Audit build, dipendenze e configurazione — Laraxot PTVX


# Audit build, dipendenze e configurazione — Laraxot PTVX

Audit **statico e read-only** di build/dependency/config/CI. Scope: `laravel/composer.json`, `/composer.json`, `laravel/Modules/*/composer.json`, `laravel/Themes/*`, `laravel/tools`, `config/**`, `vite.config.js`, `package.json`, `webpack.mix.js`, `phpstan.neon`, `pint.json`, `phpinsights.php`, `phpmd*.xml`, `phpunit*.xml`, `.github/workflows`, `deploy.sh`, `bashscripts/lock`.

**Nessun file applicativo/config è stato modificato**: unico artefatto scritto è questo report. Non sono stati eseguiti `composer install/update`, `npm install/build`, PHPStan, Pest o deploy; dove serve evidenza runtime il finding è marcato **da verificare**.

## Modello di severità

| Sigla | Significato |
|---|---|
| C | Critico: blocca o invalida build/d

### `bmad/audits/performance-audit.md` — Audit prestazionale statico — moduli Laraxot


# Audit prestazionale statico — moduli Laraxot

Analisi statica del codice (nessun benchmark). Ambito: `laravel/Modules/*` (18 moduli,
~12.100 file PHP). Impatto stimato: **alto** = degrada linearmente/quadraticamente con
la dimensione dei dati in percorsi caldi; **medio** = costo su dataset medi o path non
frequenti; **basso** = costo limitato o mitigato.

## Sintesi esecutiva

Il collo di bottiglia strutturale del progetto è il **pattern "accessor che calcola e
scrive"** concentrato in `Ptv`/`Sigma` (SchedaMutator: 70 accessor, ~35 con
`update()`/`save()`/`firstOrCreate()` a ogni read) e la pipeline **TrovaEsclusi /
Check criteri** che materializza un'intera annata di schede e itera
scheda × criterio con query SQL per cella. A ciò si aggiungono N+1 classici nelle
Action bulk di `Perform

### `bmad/audits/prompts-docs-audit.md` — Audit documentale: prompts, docs trasversali, memorie


# Audit documentale: prompts, docs trasversali, memorie

Audit di sola lettura eseguito il 2026-11-16 su `bashscripts/docs/prompts/`,
`bashscripts/docs/`, `.agents/` (= symlink a `bashscripts/ai/.agents/`),
`docs/wiki/` e `bashscripts/ai/wiki/memories/`. Nessun file esistente
modificato. Caveat metodologico: repo `_bases/base_ptvx_fila5` (base
modulare); link che puntano a moduli/temi non presenti nella base possono
essere falsi positivi.

## 1. Inventario `bashscripts/docs/prompts/`

- **167 file `.md`** + 2 script (`start-enhanced.sh`,
  `swarm-execution.sh`) + 2 directory (`studied/`, `swarm-results/`) +
  2 story BMAD dentro la cartella (`prompts-audit.story.md`,
  `prompts-review.story.md`).
- **Front matter**: tutti i 167 iniziano con `---`; 166/167 hanno `qmd:` e
  `title:`. Unico 

### `bmad/audits/security-audit.md` — Security Audit — moduli Laraxot (18 moduli)


# Security Audit — moduli Laraxot (18 moduli)

Audit statico del codice reale (grep/read su `laravel/Modules/*/app`, `routes/`, `config/`).
Nessuna modifica al codice: solo evidenze e rimedi.

**Contesto di autorizzazione verificato sul codice:**

- `Filament\Pages\Concerns\CanAuthorizeAccess::canAccess()` ritorna `true` di default
  (`vendor/filament/filament/src/Pages/Concerns/CanAuthorizeAccess.php:36-44`).
- `Filament\get_authorization_response()` (`vendor/filament/filament/src/helpers.php:60-95`):
  se **non esiste una policy** per il modello e la modalità strict è spenta
  (nessuna chiamata a `isAuthorizationStrict()` nel codice), ritorna `Response::allow()`.
  → **Ogni Resource il cui modello non ha una policy abbinabile è FULL-ACCESS a
  qualunque utente autenticato nel pannello.*

### `bmad/audits/test-quality-audit.md` — Audit qualità suite di test — 18 moduli


# Audit qualità suite di test — 18 moduli

Audit **statico** del codice test (nessuna esecuzione Pest). Scope: `laravel/Modules/*/tests`.
Totale file PHP sotto `tests/`: **~1841** (incluse fixture/helper). File che contengono
definizioni di test vere: ~1300. Config root: `laravel/phpunit.xml` scopre solo
`Modules/*/tests/Unit/**` e `Modules/*/tests/Feature/**` con suffisso `Test.php`.

## Tabella per modulo

| Modulo | File test* | % con assert reali (stima) | Layer coperti | Layer scoperti | Finding top 3 |
|---|---|---|---|---|---|
| Activity | 92 | ~95% | Unit 79, Feature 20, Filament 36 file | — | helper `tests/Helpers.php`+`PestHelpers.php` caricati solo via `Pest.php` modulo; docblock `@see Modules/Platform` stale; `mockeryExpect` duplicato (TestCase static + funzione libera) |
| In

### `bmad/audits/xot-audit.md` — Audit approfondito — Xot


# Audit approfondito — Xot

## Scopo (il perché)

Xot è il **kernel Laraxot**: classi base (`XotBaseResource`, `XotBasePage`,
`XotBasePolicy`, `XotBaseMigration`, `XotBaseServiceProvider`), Actions riusabili
(Spatie Queueable), contratti (`UserContract`), guardie di test. Esiste perché ogni
modulo non debba reinventare Filament/policy/migrazioni: un'unica regola, scritta una volta
([purpose.md](../wiki/reference/raccolta-funzionalita.md#purpose-8379d77865)). Per questo il rischio di Xot è la **dipendenza al contrario**
(il core che conosce i moduli feature) e le **regole implicite** che ereditano tutti.

## Metodo

Source-first, 2026-11-16: `find`/`grep` sul filesystem, lettura di `XotBasePolicy`,
`Concerns/DeniesUndeclaredFilamentAbilities`, `Application::publicPath`, `TestDatabaseGuard`,
`BuildTestSqliteCommand`, `HandleArtisanActReq

### `bmad/bmad-dossier.md` — Xot — BMAD dossier

# Xot — BMAD dossier
## Product brief / PRD
Provide stable shared Laraxot infrastructure without becoming a domain dumping ground.
## Architecture / UX / security
Contracts, base models/actions/data, Filament bases, tenancy and migration conventions are shared only with proven reuse.
## Epics and stories
Contract/type safety; upgrade compatibility; quality governance.
## Gaps / release
Public contract catalog, deprecation policy, upgrade matrix and cross-module regression suite need closure.

### `bmad/brainstorming/module-opportunities.md` — Xot — brainstorming

# Xot — brainstorming

## Punto di partenza

Modulo base con funzionalità core e strutture fondamentali. L'inventario corrente misura 679 file applicativi e 286 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.


### `bmad/brainstorming.md` — Xot — brainstorming


# Xot — brainstorming

> **SUMMARY**: Indice e raccolta di domande aperte, rischi e ipotesi per il refactoring architetturale di Xot. Gli shard specialistici sono in `brainstorming/` e `discussions/`.

## Shard brainstorming esistenti

| Shard | Stato | Link |
|---|---|---|
| Opportunità e domande aperte | Active | [brainstorming/module-opportunities.md](brainstorming/module-opportunities.md) |
| TernaryFilter select vs controlli compatti | Decided | [brainstorming/ternary-filter-compact-ui.md](brainstorming/ternary-filter-compact-ui.md) |
| Architettura: trait vs ereditarietà statica | Open | [discussions/01-traits-composition.md](discussions/01-traits-composition.md) |

## Rischi osservati (da `module-opportunities.md`)

- Duplicazione tra moduli: `Arr/`, `Array/`, `Arrays/` in `app/Act

### `bmad/epic-code-quality-ratchet.md` — Epic: cricchetto di qualita' del codice


# Epic: cricchetto di qualita' del codice

Fase BMAD: planning (epic). Questo file e' solo un piano: nessun PHP toccato, nessun test eseguito. Tutte le cifre sono di una misura del **2026-10-20** e sono **volatili** (altre sessioni editano senza lock): si rileggono con i comandi della sezione 8 prima di usarle.

## 1. Richiesta

Ordine permanente dell'utente (2026-10-20): "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint" (testo originale in [code-quality-wave.md](./code-quality-wave.md)). Lo leggo cosi':

- **BMAD**: ogni wave ha una story nel modulo owner (`laravel/Modules/<M>/docs/stories/`, [policy](../../../../../bashscripts/docs/governance/modular-bmad-story-policy.md)); questo epic e' trasversale e sta in Xot. Collegamenti: [docs-organization-xot](../

### `bmad/epics/module-roadmap.md` — Xot — epic roadmap

# Xot — epic roadmap

## Epic A — Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B — Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C — UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D — Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done


### `bmad/epics.md` — Epic e story — Xot


# Epic e story — Xot

Scopo del modulo: kernel Laraxot: classi base, Actions riusabili, contratti, guardie di test ([purpose.md](./purpose.md)).

## Epic da audit 2026-11-16

Ogni story nasce da un finding di [audits/xot-audit.md](./audits/xot-audit.md); prima del fix:
lock (`bashscripts/lock/lock.sh`), Pest rosso, PHPStan max, poi `unlock.sh`. Nessun `migrate:fresh`, solo migrate additivo.

### Epic XOT-A — Confini del core (P1)

| Story (da creare) | Cosa | Criterio di accettazione |
|---|---|---|
| `xot-core-no-feature-imports` | Mappa dei 55 `use` verso User/UI/Tenant/Lang/Cms/Notify/Media e rimozione per cluster | il numero di `use Modules\<feature>` in `Xot/app` (oggi 55) decresce; `module.json` allineato |
| `xot-services-to-actions` | `RouteService` e `ModuleCommandHandler` → Acti

### `bmad/filament-filter-schema-to-form.md` — Filament 5 — filtri tabella: `schema()` → `form()`


# Filament 5 — filtri tabella: `schema()` → `form()`

## Perché
In Filament ≥ 5.11.2 (verificato su `filament/tables` **v5.12.0**) i campi di un
filtro tabella si dichiarano con `BaseFilter::form()`
(`Filament\Tables\Filters\Concerns\HasForm`).
`schema()` è alias deprecato (`@deprecated Use form()`).
PHPStan `method.deprecated` segnala i call-site ancora su `schema()`.

Sotto 5.11.0/5.11.1 la deprecazione era invertita. Report PHPStan che dicono
«`form()` deprecato → usa `schema()`» su `BaseFilter` sono **stale o invertiti**:
non seguirli. Source-first sul trait vendor batte il messaggio del report.

Attenzione: su **Actions** (`Filament\Actions\Concerns\HasSchema`) vale l'opposto
(`form()` deprecato → `schema()`). Non confondere le due API.

## Cosa fare / non fare
- **Sì:** `Filter::mak

### `bmad/issues/issue-05-phpstan.md` — Issue GH #05 — PHPStan 272 errors: piano di risoluzione modulo-per-modulo


# Issue GH #05 — PHPStan 272 errors: piano di risoluzione modulo-per-modulo

**Repo:** `git@github.com:laraxot/module_xot_fila5.git`
**Title:** `[Quality] Ridurre i 272 errori PHPStan modulo per modulo (BMAD)`
**Labels:** `quality`, `phpstan`, `bmad`, `good-first-issue` (per i moduli piccoli)

## Stato
- PHPStan livello 6 (config immutabile) su `phpstan analyse Modules` = **272 errori**
- Distribuzione: top 20 moduli allegati
- Vincoli: nessuna baseline, nessun `@phpstan-ignore`, nessun cast per zittire

## Approccio
- Una BMAD story per modulo (story 06+: 06-billing, 07-intervention, ...)
- Sottomissione agli altri agenti AI per validazione
- Quality gate 03 sui file toccati

## Plan completo
Vedi `docs/bmad/stories/06-phpstan-272-reduction.md`.


### `bmad/livewire-widget-decision-log.md` — Decision log


# Decision log

## [2026-09-21] Religione in Xot, inventario nei foglia

**Decision:** Xot possiede la legge (`XotBaseWidget`). Ogni modulo scrive il proprio `docs/bmad/livewire-inventory.md`. User resta il pilota identità (Epic 9–10).

## [2026-09-21] Docs only

Nessun PHP in questa sessione.

## [sessione audit successiva] Inventario approfondito + doc canonico vantaggi

**Decision:** il "perché solo widget" vive in un documento canonico piattaforma
([livewire-widget-advantages.md](./livewire-widget-advantages.md)); i doc di modulo
(`advantages-filament-only.md` in User) restano evidenze locali e non vengono duplicati.

**Findings nuovi nell'inventario:** `LivewireComponentsListCommand` (`xot:livewire-list`)
registrato ma `handle()` no-op; `tableto_formx`/`Tableto_formx` file PHP senza 

### `bmad/module-audit-index.md` — Indice audit BMAD ed ECC di tutti i moduli


# Indice audit BMAD ed ECC di tutti i moduli

Pack aggiornato source-first (2026-11-16): ogni modulo ha purpose, audit BMAD,
audit dettagliato, piano, story, ECC index + ECC audit. PHPStan `Modules` = 0 errori.

## Moduli (18)

| Modulo | BMAD audit | ECC | Piano |
|---|---|---|---|
| Activity | [audit](../../../Activity/docs/bmad/audit.md) | [ECC](../../../Activity/docs/ecc/activity-ecc-audit.md) | [piano](../../../Activity/docs/bmad/piano-miglioramento.md) |
| Incentivi | [audit](../../../Incentivi/docs/bmad/audit.md) | [ECC](../../../Incentivi/docs/ecc/incentivi-ecc-audit.md) | [piano](../../../Incentivi/docs/bmad/piano-miglioramento.md) |
| IndennitaCondizioniLavoro | [audit](../../../IndennitaCondizioniLavoro/docs/bmad/audit.md) | [ECC](../../../IndennitaCondizioniLavoro/docs/ecc/ind

### `bmad/phpstan-status.md` — PHPStan Status — Xot

# PHPStan Status — Xot

Stato vivo del gate. Non copiare numeri da report storici: rimisura.

## Misura 2026-10-06 (sera) — swarm Xot/app: scopo prima dell'errore

`analyse Modules/Xot/app`: 147 segnalazioni del file errori -> **21**, tutte
`classConstant.nativeTypeNotSupported`: `laravel/composer.json` dichiara `"php": "^8.2"`,
PHPStan assume 8.2 e rifiuta le costanti di classe con tipo nativo (PHP 8.3), mentre il
runtime e' 8.4 e il `HEAD` le ha gia' tipizzate. Si esce solo con `require.php: ^8.3`
(decisione dell'utente). Senza tipi si ritorna a `typeCoverage.constantTypeCoverage`.

Orfane che erano logica tolta, non rumore: `RelationX::morphToManyX()` (prefisso
`database.tabella` del pivot cross-database, tolto il 2026-09-03 per un `variable.unused`),
`RouteService::urlAct()` (nome rout

### `bmad/piano-miglioramento.md` — Piano di miglioramento — Xot


# Piano di miglioramento — Xot

Derivato dall'[audit](./audits/xot-audit.md).

## P0

1. Bonificare marker/conflict se presenti (ora: 0).
2. Chiudere policy troppo permissive (`return true` ≈ 2) con matrice ruolo×ability.
3. Blocchi sicurezza runtime (auth panel, mass assignment, export) con test negativi.

## P1

1. Portare Services (2) ad Actions Queueable dove applicabile.
2. Alzare copertura test (attuale 329 test / 602 app PHP).
3. Allineare Filament (resources=7) a XotBase* e traduzioni Lang.
4. Spezzare dipendenze inverse verso verticali peer se rilevate con `rg`.

## P2


### `bmad/purpose.md` — Xot — perche' esiste


# Xot — perche' esiste

## Lo scopo in una frase

**Xot è il fondamento architetturale dell'intera piattaforma: fornisce classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), contract per la type-safety, e pattern riutilizzabili che tutti gli altri 17 moduli estendono.**

Nessun modulo estende Filament direttamente. Si estende `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale del progetto, e Xot è il posto dove vive.

## L'evidenza

- `XotBaseModel`, `XotBaseResource`, `XotBasePage`, `XotBaseTable`: classi base per estensione
- `Contracts`: interfacce per type-safety obbligatoria
- **220 Action** — la più grande concentrazione del progetto. Non è logica di dominio: sono operazioni trasversa

### `bmad/quick-reference.md` — Xot — BMAD Quick Reference


# Xot — BMAD Quick Reference

## Comandi Rapidi

### Help
```bash
bmad-help
```

### Agenti per Xot

| Agente | Skill | Scopo |
|--------|-------|-------|
| Mary (analyst) | `skill: "bmad-agent-analyst"` | requisiti, analisi |
| John (pm) | `skill: "bmad-agent-pm"` | prd, user stories |
| Winston (architect) | `skill: "bmad-agent-architect"` | architettura |
| Amelia (dev) | `skill: "bmad-agent-dev"` | implementazione |
| Quinn (qa) | `skill: "bmad-agent-qa"` | test |


### `bmad/readme-consolidation-plan.md` — Piano Consolidamento File readme.md Duplicati

# Piano Consolidamento File readme.md Duplicati

**Data**: 2026-01-09  
**Metodologia**: Super Mucca  
**Regola**: Solo `README.md` (maiuscolo) permesso, `readme.md` (minuscolo) da rimuovere

---

## 📋 File Duplicati Identificati

### Modulo Xot
1. `Modules/Xot/docs/readme.md` → Consolidare in `README.md`
2. `Modules/Xot/docs/best-practices/readme.md` → Consolidare in `README.md`
3. `Modules/Xot/docs/filament/readme.md` → Consolidare in `README.md`
4. `Modules/Xot/docs/standards/readme.md` → Consolidare in `README.md`
5. `Modules/Xot/docs/troubleshooting/readme.md` → Consolidare in `README.md`
6. `Modules/Xot/packages/coolsam/panel-modules/README.md` → Consolidare in `README.md`

### Modulo Notify
7. `Modules/Notify/docs/readme.md` → Consolidare in `README.md`

### `bmad/readme-en.md` — ⚡ Xot — English presentation

# ⚡ Xot — English presentation

[![Core](https://img.shields.io/badge/Role-Platform%20Core-6A1B9A.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/b

### `bmad/readme-new.md` — Xot Module - Core Foundation

# Xot Module - Core Foundation

**Last Update**: 2025-12-05
**Status**: ✅ Production Ready
**PHPStan Level**: 10
**Maintainers**: Laraxot Team

---

## 📋 Table of Contents

- [Business Overview](#-business-overview)
- [Architecture](#-architecture)
- [Core Components](#-core-components)
- [Quick Start](#-quick-start)
- [Development Guide](#-development-guide)
- [Testing](#-testing)
- [Documentation Index](#-documentation-index)

---

### `bmad/setup-guide.md` — Xot — BMAD Setup Guide


# Xot — BMAD Setup Guide

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo Xot.

## Cosa è "BMAD" qui (Business Logic)

In questo modulo, BMAD serve a:
- **Stabilire le regole architetturali**: le classi base, le convenzioni, i pattern
- **Abilitare l'audit trail**: ogni modulo che estende Xot deve seguire le regole
- **Supportare la qualità**: PHPStan level 10, Pest, code review garantiscono qualità
- **Facilitare la manutenzione**: un fix in Xot si propaga a tutti i 46 moduli

## Struttura Directory (Canonical)

- **`docs/bmad/`**: questa documentazione
- **`_bmad-output/`**: artefatti generati (repo root: `_bmad-output/implementation-artifacts/`)
- **`_bmad/`**: framework BMAD esterno (non incluso nel repo; installato via BMAD CLI)

### `bmad/stories/1.1-phpstan-xot-fixes.story.md` — Story: Fix PHPStan Level 10 Errors in Xot Module


# Story: Fix PHPStan Level 10 Errors in Xot Module

## Context
Xot is the base module for all other modules. PHPStan Level 10 errors in Xot propagate to all dependent modules. Must fix first.

## Errors to Fix

### 1. Xot/app/Actions/Arr/EnsureKeysAction.php
- Line 17: Parameter `$keys` missing iterable value type in array
- Line 17: Return type missing iterable value type in array
- Line 22: `array_fill_keys` expects array of string-castable values, array given

## Acceptance Criteria
- [ ] All PHPStan errors in Xot module resolved
- [ ] `phpstan analyse Modules/Xot --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/Xot/tests Modules/Xot/tests`
- [ ] Code style: `pint --test --dirty Modules/Xot`
- [ ] Docs updated in `Modules/Xot/docs/`


### `bmad/stories/10.01-docs-orphan-consolidation.story.md` — Summary


## Summary
Consolidate scattered .md files and folder structures across Laravel modules into unified docs/ organization pattern. Affects all 18 modules; focus on priority modules first (Ptv 114, Pdnd 57, Performance 35 orphan files).

## Scope
- **Priority 1**: Ptv (114 orphan files), Pdnd (57), Performance (35)
- **Priority 2**: Remaining 15 modules (30 total orphan files)
- **Total scope**: 1200+ orphan .md files across all modules

## Current State
Modules have scattered folder patterns:
- Root-level .md files (orphan at docs/ root)
- Duplicate folder structure (e.g., brainstorming/ + bmad/brainstorming/)
- Empty service-specific folders (Pdnd: c003-, c015-, c030-, c007-*)
- Missing or incomplete bmad/, wiki/ organization

## Actions per Module
1. List orphan .md files at root level
2.

### `bmad/stories/5-2.262-docs-consolidation-modules.story.md` — BMAD Story 5.262: Consolidate docs/ structure in Modules


---
title: "Xot - 5.262-docs-consolidation-modules-20261006.story.md"

title: "Xot - 0404-docs-consolidation-modules.story.md"
module: Xot
bmad: true
status: active
# BMAD Story 5.262: Consolidate docs/ structure in Modules

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

## Context

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.


### `bmad/stories/5.128-module-root-md-max5-fix.story.md` — 5.128 — Correzione max 5 .md in root per tutti i moduli


# 5.128 — Correzione max 5 .md in root per tutti i moduli

## Story

Come manutentore dell'architettura laraxot, voglio che ogni modulo abbia
al massimo 5 file `.md` in root (README.md, CHANGELOG.md, ../../license.md,
AGENTS.md, CLAUDE.md). I file `.md` extra vanno spostati in `docs/` con
naming standard. I duplicati di solo maiuscola vanno rimossi.

## Perché (second brain + regola)

- `laravel/Modules/Xot/docs/wiki/concepts/module-theme-root-hygiene.md` (SSoT):
  solo 3 file ammessi in root (`README.md`, `CHANGELOG.md`, `../../license.md`).
- `bashscripts/ai/wiki/memories/module-theme-root-hygiene.md` (memory):
  root modulo/tema: solo cartelle lowercase, un `_*.code-workspace`, zero
  `.cursor`/`.vscode`/`.windsurf`/`.devcontainer`.
- Story 5.126 (`root-md-max5-verify.story.md`) defini

### `bmad/stories/5.163-lazy-export-labelled-headings.story.md` — 5.163 — canale lazy = path in intestazione


# 5.163 — canale lazy = path in intestazione

## Story

As a maintainer,
I want the lazy export channel to honour `path => title` like `CollectionExport`,
so that switching a large list to `ExportXlsLazyAction` does not resurrect
`ratings_by_id.52.pivot.value` in the header.

## Perche'

`ExportXlsAction` (montato su `BaseListSchedas`) usa `CollectionExport` e
tiene le label. `ExportXlsLazyAction` documenta gia' nel PHPDoc:

> le intestazioni esplicite (chiave stringa => label) non sono supportate
> e degradano al path.

`resolvePathFields()` schiaccia a `array<int, string>` (solo path).
`ExportXlsByQuery` / `ByLazyCollection` / `Stream` non hanno il contratto misto.

### `bmad/stories/5.175-trigger-map-export-ratings-xls.story.md` — 5.175 — Trigger Map: export ratings XLS


# 5.175 — Trigger Map: export ratings XLS

## Perché

`docs/wiki/rules/00-TRIGGER_MAP.md` non ha alcuna riga per export Excel dei
rating (`getXlsFields`, `ratings_by_id`, `xls_export_value`, lazy headings,
`CollectionExport` misto). Gli agenti ripartono da grep invece che dal canon.

## Obiettivo

Aggiungere **una** riga Pattern → Azione (e qmd keywords) che punti a:

| Path | Ruolo |
|------|--------|
| `Modules/Xot/docs/svg-icon-custom.md` / export actions | toolbar export |
| `Modules/*/docs/bmad/stories/5.174-*` / `18.58-*` | figli → txt |
| `Modules/Xot/docs/bmad/stories/collection-export-intestazioni-esplicite.story.md` | headings |
| `Modules/Xot/docs/bmad/stories/5.163-lazy-export-labelled-headings.story.md` | lazy gap |
| memoria `xls-export-rating-children-txt-note.md` | one-lin

### `bmad/stories/5.176-export-xls-formula-injection-sanitize.story.md` — 5.176 — Formula injection in export Excel


# 5.176 — Formula injection in export Excel

## Perché

Follow-up esplicito di Ptv/Xot **5.165**: entrambi i canali (`export_xls`
PhpSpreadsheet e `export_xlsx` OpenSpout via CSV) scrivono valori che iniziano
con `=`, `+`, `-`, `@` come formule Excel. Rischio se una cella (note, txt,
anagrafica) contiene payload tipo `=cmd|...`.

Oggi: **nessuna story dedicata**, solo bullet nelle story di parity.

## Obiettivo

Policy unica (ADR breve in Xot o Ptv) + sanitizzazione in un solo punto riusabile
(`castCell` / binder / pre-write) per entrambi i canali.

## Design (bozza)

- Prefissare con `'` o tab i valori stringa che matchano `^[=+\-@]`

### `bmad/stories/5.177-export-xls-headings-supersede.story.md` — 5.177 — Igiene sprint: 5.161 headings già assorbito


# 5.177 — Igiene sprint: 5.161 headings già assorbito

## Perché

Sprint ha ancora `Xot/5.161-export-xls-headings: ready-for-dev` mentre
`collection-export-intestazioni-esplicite` (e il formato misto path→label in
`getXlsFields`) è **done**. Chi parte da 5.161 reinventa lavoro già shippato.

## AC

- [ ] Sprint: `Xot/5.161-export-xls-headings` → `superseded-by-collection-export-intestazioni-esplicite`
- [ ] Se esiste file story `5.161-*`, pointer a `collection-export-intestazioni-esplicite.story.md`
- [ ] Nessun codice nuovo

## Note

Se 5.161 chiedeva API diversa da quella shippata, documentare il delta in una
riga qui; altrimenti chiusura pura di igiene.

### `bmad/stories/5.178-export-lazy-labels-dedup.story.md` — 5.178 — Una sola story canonica per lazy labels


# 5.178 — Una sola story canonica per lazy labels

## Perché

Due story gemelle sullo stesso bug (Lazy perde title rating / label degrada a path):

- `5.163-lazy-export-labelled-headings` (sprint `ready-for-dev`)
- `export-lazy-action-labels` (sprint `ready`)

Rischio doppio claim e fix divergenti.

## Obiettivo

1. Scegliere **una** canonica (preferenza: `5.163-lazy-export-labelled-headings`)
2. L’altra → pointer `superseded`
3. Sprint: una sola riga `ready-for-dev`, l’altra `superseded-by-…`
4. Dopo il fix codice: chiudere solo la canonica

## AC

### `bmad/stories/5.247-tomorrow-pack-export-lazy-and-trigger-map.story.md` — 5.247 — Pack Xot export per domani


# 5.247 — Pack Xot export per domani

## Perché

RatingData produce `path => label`, ma `ExportXlsLazyAction` può ancora
schiacciare alle sole chiavi. Inoltre manca (o è incompleta) la riga
TRIGGER_MAP per export ratings — gli agenti ripartono da grep.

## Ordine

1. **5.163** — lazy rispetta label (o unifica con **5.178** se overlap)
2. **5.175** — riga `00-TRIGGER_MAP` + backlink
3. Pest scope export lazy / CollectionExport regressione rating
4. P2 — **5.176** — sanitize formula injection (`=`, `+`, `-` a inizio cella) in export xls
5. P2 — **5.177** — igiene: story 5.161 vs collection-export done → supersede

## AC

- [ ] 5.163 (o 5.178) implementato o skip motivato

### `bmad/stories/5.248-phpstan-modules-gate-blocked-merge-wip.story.md` — 5.248 — PHPStan `analyse Modules` non eseguibile


# 5.248 — PHPStan `analyse Modules` non eseguibile

## Perchè

Richiesta: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare tutte le segnalazioni.
Il comando **non arriva all'analisi**: il bootstrap dell'applicazione fallisce e l'errore cambia a ogni
esecuzione, perché il tree è in scrittura continua da parte di altri agenti.

## Evidenze (2026-09-28, cwd `laravel/`)

- `phpstan analyse Modules` → `Application bootstrap failed`, `Error: syntax error, unexpected token "<<", expecting end of file` (run successive: `unexpected token "<<", expecting "function"`, `Unclosed '{' on line 60 does not match ')'`).
- `vendor/bin/parallel-lint Modules` (esclusi `vendor`/`.git`/`node_modules`) → **349 file con parse error**: Notify 201, Activity 68, Job 43, Lang 30, Media 7.
- Provider 

### `bmad/stories/5.250-table-hooks-and-translations-fleet.story.md` — 5.250 — Hook di tabella sulle List page, traduzioni `navigation` placeholder, gerarchia `Table`


# 5.250 — Hook di tabella sulle List page, traduzioni `navigation` placeholder, gerarchia `Table`

> **SUMMARY**: quattro richieste distinte dell'utente (2026-09-29) che
> condividono una stessa radice: **la configurazione della tabella sta nel
> punto sbagliato**. Questa story documenta la regola prima di applicarla,
> perché il codice — non la documentazione — e l'autorita.

## Richieste dell'utente

1. Migliorare il modulo `User`: raggruppamenti, altri cluster, altri widget,
   altre Action. Componenti riutilizzabili, **DRY + KISS + UI/UX + accessibility**,
   controllo a fondo della **rindondanza**.
2. Trovare **tutte** le traduzioni che contengono la stringa `.navigation`,
   completarle e migliorarle. Vincoli: **dalle traduzioni non si toglie
   contenuto, si puo solo aggiungere e m

### `bmad/stories/5.251-translation-placeholders-fleet.story.md` — 5.251 — 315 placeholder di traduzione generati da `SaveTransAction`


# 5.251 — 315 placeholder di traduzione generati da `SaveTransAction`

> **SUMMARY**: la stessa malattia della 5.250, in forma piu' larga. 315 chiavi di
> traduzione hanno come valore letterale il nome del proprio gruppo
> (`'label' => 'metatag'` invece di `'Etichetta Metatag'`). La causa e un difetto
> permanente in `TransFuncTrait::persistGeneratedTransFuncLabel()`.

## Perche' e la stessa malattia della 5.250

La 5.250 ha risolto i **73** placeholder con forma `<chiave>.navigation`. Quella
era solo la punta visibile: il difetto genera placeholder su **qualsiasi** chiave
mancante che finisca in un campo traducibile.

Percorso (in `Modules/Xot/app/Filament/Traits/TransFuncTrait.php`):

1. `transFunc($key)` -> `resolveTransFuncValue()` -> `trans($key)`.
2. Chiave assente: `trans()` restit

### `bmad/stories/5.254-list-page-table-hooks.story.md` — 5.254 — Le List page non dichiarano hook `getTable*`


# 5.254 — Le List page non dichiarano hook `getTable*`

> **SUMMARY** — Audit di tutte le `Pages/List*.php` di tutti i moduli: restano 6 classi
> astratte condivise del modulo `Ptv` con hook `getTable*` già duplicati nelle rispettive
> `Tables/*Table.php`. Il lavoro è **rimuovere i duplicati dalle pagine**, non spostare
> codice: la `Table` class è già completa e equivalente riga per riga.

## Perché (la regola, letta nel codice, non dedotta dai documenti)

La tabella di una List page **la costruisce la Resource, non la pagina**. La catena di
chiamate, verificata in `vendor/filament/`:

| # | Punto | Effetto |
|---|-------|---------|
| 1 | `InteractsWithTable::bootedInteractsWithTable()` (`tables/src/Concerns/InteractsWithTable.php:45-47`) | `$this->table = $this->table($this->makeTable()

### `bmad/stories/5.255-doppi-header-actions-list-page.story.md` — 5.255 — Ogni List page mostra due pulsanti «Crea»


# 5.255 — Ogni List page mostra due pulsanti «Crea»

> **SUMMARY** — Difetto **preesistente** trovato durante la story 5.254 e **non risolto**:
> `getHeaderActions()` (page header) e `getTableHeaderActions()` (table header) sono due
> barre distinte, entrambe renderizzate, ed entrambe mettono un `CreateAction`. Serve una
> **decisione di design** su quale dei due header sopravvive, non una rimozione silenziosa.

## Evidenze

| Dove | Cosa | Effetto |
|---|---|---|
| `XotBaseListRecords::getHeaderActions()` (`Modules/Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:70`) | `['create' => CreateAction::make()->icon('heroicon-o-plus')]` | pulsante **Crea** nel page header |
| `HasXotTable::getTableHeaderActions()` (`Modules/Xot/app/Filament/Traits/HasXotTable.php:101`) | `$actions = [Cr

### `bmad/stories/5.257-phpstan-modules-fleet.story.md` — 5.257 — PHPStan `analyse Modules`: campagna a zero errori con swarm


# 5.257 — PHPStan `analyse Modules`: campagna a zero errori con swarm

> **SUMMARY**: il 28/09 il gate era a zero ma solo perche' i 739 file con marker di merge erano
> stati ripristinati da HEAD. Il 29/09 i marker sono ricomparsi in 7-8 file diversi nell'arco di
> sei minuti, poi sono spariti da soli: **il worktree e' sotto scrittura di altri agenti e il
> gate non e' un fatto stabile**. Questa story tratta il gate come un problema di *concorrenza*,
> non come un numero da raggiungere una volta.

## Perche' (la lezione, non il numero)

Il claim "0 errori" del 28/09 era vero **solo per quell'istante**. La verifica di oggi:

| Ora | File con marker | Moduli coinvolti |
|---|---|---|
| 14:24 | 8 | Job (5 List page), Lang (2 `txt.php`), IndennitaResponsabilita (1) |
| 14:30 | 7 (**insieme co

### `bmad/stories/5.258-reports/wiki-hygiene-maintenance.md` — Wiki hygiene — tranche 1


# Wiki hygiene — tranche 1

## Obiettivo

Rendere ripetibile la bonifica della documentazione senza modificare in massa
contenuti storici o cancellare riferimenti prima della verifica del loro owner.

## Evidenza iniziale

Il controllo del 2026-10-01 ha rilevato 3.838 pagine, 1.109 pagine con
riferimenti verificabili e 890 pagine con almeno un riferimento non risolto.
I risultati peggiori sono digest storici duplicati e regole che puntano a una
struttura `docs/wiki/` non più canonica.

## Miglioramento applicato

`wiki-hygiene.py` ora supporta `--json`, così CI e gli agenti BMAD possono
consumare un report stabile senza fare parsing del testo umano. Inoltre
`--stamp` aggiorna `last_verified` e `confidence` solo sulle pagine senza

### `stories/0404-docs-consolidation-modules.story.md` — BMAD Story 5.262: Consolidate docs/ structure in Modules


# BMAD Story 5.262: Consolidate docs/ structure in Modules

**Date**: 2026-10-06
**Epic**: PHPStan Fleet Remediation + Docs Quality Gates
**Status**: COMPLETED
**Owner**: Agent (Consolidation Parallel)

## Context

Parallel consolidation of orphan .md files across all 18 Laravel modules. 
Audit input: `/tmp/docs-audit-1791272257.json` showed 1,000+ orphan files total.

## Execution Summary

### Consolidation Completed

All 18 modules successfully consolidated with 0 orphan .md files remaining.

#### By Tier

### `stories/0430-merge-conflict-resolution-fleet-swarm.story.md` — Story 8.24: Risolvi merge conflict marker residui fleet-wide


---
title: "Xot - 0430-merge-conflict-resolution-fleet-swarm.story.md"
module: Xot
bmad: true
status: done
# Story 8.24: Risolvi merge conflict marker residui fleet-wide

## Stato: done

## Scopo
Risolvere i merge conflict marker <<<<<<< HEAD / ======= / >>>>>>> che rimangono nel codebase dopo il commit 06a6d272c2, causando errori di sintassi PHP durante il bootstrap di PHPStan.

## Sfondo
Il commit 06a6d272c2 "Resolve 38 merge conflict markers across modules" ha consolidato alcuni marker ma 19 rimangono irrisolti in heredoc, test, e definizioni di classi.

## Soluzione implementata
1. Creato script Python per scan fleet-wide
2. Estrapolato versione corretta da commit 06a6d272c2 per ciascun file
3. Riscritto file con versione committata corretta

### `bmad/stories/8.24.phpstan-swarm-6cluster.story.md` — Story 8.24 — PHPStan Swarm 6-cluster + Icon Translation Architecture


# Story 8.24 — PHPStan Swarm 6-cluster + Icon Translation Architecture

## Contesto

Esecuzione parallela di PHPStan su 19 moduli (6 cluster casuali, 3 moduli per cluster) per identificare e fixare errori di type system, autorizzazione, e architettura. Contemporaneamente, implementazione dell'architettura corretta per le icone di navigazione Filament via traduzioni (non `$navigationIcon` esplicito sulla Resource class).

## Architettura Icon Translation

### Pattern: XotBaseResource → NavigationLabelTrait → transFunc() → lang file

**Workflow**:
1. Resource che estende `XotBaseResource` eredita `NavigationLabelTrait`
2. `getNavigationIcon()` chiama `transFunc('getNavigationIcon')`
3. `transFunc()` genera chiave: `{module}::{model}.navigation.icon`
4. Cerca in `lang/LINGUA/{model}.php` sot

### `bmad/stories/auditcoverage-guard-hardening.story.md` — auditcoverage-guard-hardening-2026-09-24

# auditcoverage-guard-hardening-2026-09-24

## Perché

Follow-up di `Rating/auditcoverage-reinjection-2026-09-24`, su richiesta dell'utente di
migliorare quello che si può migliorare. Due guasti in una sessione (scaffold reiniettato
dal merge, harness Xot cancellati) che la guardia esistente non vedeva.

## Fatto

1. `bashscripts/tools/ensure-audit-coverage-gitignore.sh` (e il wrapper `audit-no-audit-coverage-dir.sh`):
   - `REMOTE:`: cartella vietata tracciata su `@{upstream}` (ref locali, nessun fetch);
   - `HARNESS:`: mancano i 5 `Modules/Xot/tests/*Coverage.php` canonici (story 5.28);
   - `[ -d "$pkg" ] || continue`: il glob senza match dava un falso `GITIGNORE incompleto`.
   Test sandbox (repo bare + upstream con `tests/AuditCoverage`, Xot senza harness): entrambi rilevati, exit 1.

### `bmad/stories/cleanup-git-rewrite-artifact.story.md` — Rimuovere `.git-rewrite/t/`


# Rimuovere `.git-rewrite/t/`

## Perche'

`Modules/Xot/.git-rewrite/` e' interamente **non tracciato** (`git ls-files`
vuoto, `git log --all -- .git-rewrite` vuoto): non e' storia git, e' la
directory di lavoro temporanea che `git filter-branch` crea (`t/` = checkout
di lavoro, `map/` = mapping vecchi->nuovi commit) e normalmente cancella da
sola a fine run. Qui e' rimasta sul disco — la run e' stata interrotta o e'
crashata prima della pulizia automatica.

`.git-rewrite/t/` mirror l'intero albero del modulo (`app/`, `docs/`, `tests/`,
`config/`, `lang/`, `routes/`, ecc. — non solo `docs/`, correzione rispetto
alla nota precedente che la descriveva come mirror di `docs/` soltanto).

## Verifica gia' fatta (questa sessione)

- `git -C laravel/Modules/Xot ls-files .git-rewrite` → vuoto (no

### `bmad/stories/continuazione-domani.md` — Xot — Continuazione Domani


# Xot — Continuazione Domani

**SSoT pack:** [`5.247-tomorrow-pack-export-lazy-and-trigger-map.story.md`](./5.247-tomorrow-pack-export-lazy-and-trigger-map.story.md)
**Pack cross-modulo:** Rating [`5.244`](../../../../Rating/docs/bmad/stories/5.244-continuazione-domani-post-prompt-04-pack.story.md)

## Stato (2026-09-23)

- `RatingData::getXlsFields` produce campi `path => label` (canon post-consolidamento)
- `CollectionExport` gestisce il formato misto; residuo: `ExportXlsLazyAction` (5.163)

## Domani (ordine)

1. **P0** `5.163` — lazy export rispetta `path => title` (o unifica `5.178`)
2. **P1** `5.175` — riga TRIGGER_MAP export ratings
3. **P2** `5.176` — sanitize formula injection; **P2** `5.177` — igiene supersede 5.161

## Non rifare

Export headings collection (done), wiring actio

### `bmad/stories/continuazione-domani.story.md` — Continuazione domani


# Continuazione domani

TODO: story description

### `bmad/stories/docs-100-fleet-merge-2.story.md` — Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)


---
title: "Xot - docs-100-fleet-merge-20261005.story.md"

title: "Xot - docs-100-fleet-merge-xot-story-md.story.md"
module: Xot
bmad: true
status: active
# Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)

> Status: in-progress. Owner: sessione corrente. Metodo: BMAD + second brain + ponytail.

## Decisione utente (2026-10-05)

- Limite **ricorsivo**: ogni `docs/` di moduli e temi ≤100 `.md` totali.
- Come rientrare: **unire i file, migliorare il contenuto, più sintetico**
  (union + sintesi nel survivor canonico, `git rm` degli originali fusi — la history resta in git).
- Perimetro: **tutto subito**, swarm parallelo con lock.

## Perimetro e baseline (conteggi ricorsivi, audit 2026-10-05)

### `bmad/stories/docs-100-fleet-merge-xot-story-md.story.md` — Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)


# Epic — Docs ≤100 .md ricorsivi via merge (fleet-wide, 2026-10-05)

> Status: in-progress. Owner: sessione corrente. Metodo: BMAD + second brain + ponytail.

## Decisione utente (2026-10-05)

- Limite **ricorsivo**: ogni `docs/` di moduli e temi ≤100 `.md` totali.
- Come rientrare: **unire i file, migliorare il contenuto, più sintetico**
  (union + sintesi nel survivor canonico, `git rm` degli originali fusi — la history resta in git).
- Perimetro: **tutto subito**, swarm parallelo con lock.

## Perimetro e baseline (conteggi ricorsivi, audit 2026-10-05)

| Area | Prima | Owner swarm |
| --- | --- | --- |
| Notify/docs | 444 | agente-1 (+Incentivi 101) |
| Rating/docs | 389 | agente-2 (+Lang 101) |
| IndennitaResponsabilita/docs | 370 | agente-3 (+Media 104) |
| Ptv/docs | 271 | agente-4

### `bmad/stories/docs-filename-no-date-bonifica-xot.story.md` — Xot — .md senza data/timestamp nel nome (batch trovato 2026-09-22)


# Xot — .md senza data/timestamp nel nome (batch trovato 2026-09-22)

## Perche'

Direttiva utente questa sessione: nessun filename `.md` con data o timestamp.
`docs/sprint-status.yaml:257` referenzia una story `"5.29-docs-filename-no-date-bonifica"`
(status `review`) di cui **non esiste il file** in nessun modulo (puntatore
rotto — stesso bug tracciato in `5.25-second-brain-puntatori-rotti`,
in-progress). Quella campagna (2026-09-01) copriva User/Notify/Xot/Lang/
Activity/UI/Media/Job/Ptv/Tenant/Rating/Pdnd/Zero con debito residuo
dichiarato aperto su User (~37 file) — non e' chiaro se il batch sotto sia
gia' incluso in quel conteggio o e' nuovo (creato dopo).

## Scope — file trovati con `[0-9]{4}-[0-9]{2}-[0-9]{2}` o timestamp nel nome

`find Modules/Xot -iname "*.md" | grep -E '[0-9]{

### `stories/0252-docs-md-filename-date-debt.story.md` — Docs md filename date debt


# Docs md filename date debt

## Scopo

I nomi `.md` sono chiavi stabili per second brain e link tra story. Date/timestamp
nel filename rompono la ricerca, creano duplicati e violano il master prompt.
La data vive nel frontmatter (`created`/`updated`), non nel path.

## Inventario 2026-11-17

- Totale violazioni (Modules+Themes docs): **250** (regex date ISO / timestamp).
- Peggiori moduli (conteggio): da misurare in diario per-modulo durante le wave.
- Strategia: wave per modulo owner, `git mv`, aggiornare link interni +
  `docs/sprint-status.yaml` se cita il path, lasciare stub alias solo se il vecchio
  nome e' referenziato da agenti esterni.

## Non fare

- Delete massivo.

### `bmad/stories/docs-prompts-cleanup.story.md` — Epic


# Epic
Cleanup ridondanza docs e prompt — PTVX

# Acceptance Criteria
- Rimosse 4 copie duplicate/near-duplicate in bashscripts/docs/prompts/ (04b-controller-to-folio-actions.md, 28-livewire-to-filament-widgets.md, 29-testing-standards.md, 27-confidence-bootstrap.md)
- Rimosse 4 cartelle annidate duplicate (User/docs/docs, User/docs/_archive/docs, Job/docs/build_local/docs, Job/docs/wiki/build_local/docs)
- Rimosse copie .bak in User/docs/
- Nessun riferimento attivo rotto (verificato con rg prima della rimozione)
- PHPStan level max su Modules/ resta a 0 errori

# Tasks
1. Verifica riferimenti con rg per ogni file candidato (fatto via subagent)
2. Cancella 4 file duplicati in bashscripts/docs/prompts/
3. Rimuovi 4 cartelle annidate duplicate
4. Rimuovi file *.bak in User/docs/
5. Scrivi 

### `bmad/stories/double-tracking-modules-root.story.md` — double-tracking-modules-root


# double-tracking-modules-root

## Perche'

`laravel/Modules/<Mod>` ha `.git` proprio (repo indipendente, `gitmodules.ini`
= inventario, non submodules veri) **ma il repo root traccia gli stessi file**.
Risultato: ogni change va committato due volte (submodulo + root sync) e
`git status` root mostra sempre rumore. Daemon/peer committano nei submoduli,
il root accumula drift finche' qualcuno non fa "sync root".

## Opzioni

| Opzione | Pro | Contro |
|---|---|---|
| Root ignora `laravel/Modules/*` (gitignore + `git rm -r --cached`) | un solo commit per file | root perde snapshot moduli |
| Status quo + script sync | nessuna migrazione | doppio commit eterno, drift |
| Submodules veri | tracking puntato a commit | cambio workflow grosso |

## Task

### `bmad/stories/export-eager-load-contract.story.md` — export-eager-load-contract


# export-eager-load-contract

## Perche'

`ExportXlsAction` (Xot, generico) oggi hardcoda `['ratings','ratingMorphs']`
con guard `method_exists` — conosce dettagli del dominio Rating. Stesso eager
in `SchedaExporter::modifyQuery`. Funziona ma e' accoppiamento Xot→Rating.

## Proposta

Contratto opzionale sui Resource:

```php
public static function getXlsEagerLoad(): array; // ['ratings','ratingMorphs']
```

- `ExportXlsAction` e `XotBaseExporter` leggono `method_exists($resource,
  'getXlsEagerLoad') ? $resource::getXlsEagerLoad() : []`
- Fallback attuale (guard su model) resta come deprecato o viene rimosso

### `bmad/stories/export-lazy-action-labels.story.md` — export-lazy-action-labels


# export-lazy-action-labels

## Perche'

Canale lazy/streaming (`ExportXlsLazyAction`) estrae solo i percorsi da
`getXlsFields()`: le label esplicite (`path => title`) degradano a path
tecnico nell'header — stessa UX rotta risolta altrove per
`CollectionExport`/`ExportXlsByCollection`.

## Task

- [ ] Applicare il formato misto anche al canale lazy (stessa logica di
      `resolvePathFields`/`normalizeField` gia' estratta)
- [ ] O dichiararlo deprecato se non usato: grep caller, se zero → rimuovere

## AC

- [ ] Header lazy = title rating, mai path tecnico; oppure action rimossa


### `bmad/stories/fix-navigationicon-violations.story.md` — BMAD Story: Fix navigationIcon dichiarazioni vietate in Resource che estendono XotBaseResource


# BMAD Story: Fix navigationIcon dichiarazioni vietate in Resource che estendono XotBaseResource

## Epic
XOT-ARCH-002

## AC
- [ ] Rimuovere `protected static string|\BackedEnum|null $navigationIcon` da tutti i Resource che estendono XotBaseResource
- [ ] Le icone devono essere gestite esclusivamente tramite traduzioni (Lang module) o PanelModuleAdapter
- [ ] Nessuna regressione funzionale: le icone devono continuare a comparire correttamente nell'UI
- [ ] PHPStan max verde sui file modificati (se possibile nell'ambiente)

## Target Files
- Modules/IndennitaCondizioniLavoro/app/Filament/Resources/AssenzaResource.php:22
- Modules/IndennitaCondizioniLavoro/app/Filament/Resources/UploadResource.php:29
- Modules/IndennitaCondizioniLavoro/app/Filament/Resources/CondizioniLavoroResource.php:30

### `bmad/stories/fleet-blocking-merge-conflict-markers-2.story.md` — Marker di conflitto Git irrisolti — bloccavano tutta la fleet


# Marker di conflitto Git irrisolti — bloccavano tutta la fleet

## Contesto

Richiesta utente: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare le
segnalazioni. Primo tentativo: bootstrap PHPStan fallito con
`Application bootstrap failed / syntax error, unexpected token "<<", expecting end of file`
durante l'autoload di `Modules/Xot/.../XotBasePanelProvider.php` → discovery risorse
Filament. Un `Application bootstrap failed` blocca **l'intera** analisi (0 file
analizzati), non solo il file incriminato — quindi bloccava anche qualunque altro
agente della fleet che lanciasse `phpstan analyse Modules` in questa finestra
temporale.

## Causa

13 file con marker di conflitto Git (`<<<<<<<`/`=======`/`>>>>>>>`) mai risolti,
prodotti da un merge/pull automatico (probabile il loo

### `stories/0236-fleet-blocking-merge-conflict-markers.story.md` — Marker di conflitto Git irrisolti — bloccavano tutta la fleet


# Marker di conflitto Git irrisolti — bloccavano tutta la fleet

## Contesto

Richiesta utente: `cd laravel && ./vendor/bin/phpstan analyse Modules` e sistemare le
segnalazioni. Primo tentativo: bootstrap PHPStan fallito con
`Application bootstrap failed / syntax error, unexpected token "<<", expecting end of file`
durante l'autoload di `Modules/Xot/.../XotBasePanelProvider.php` → discovery risorse
Filament. Un `Application bootstrap failed` blocca **l'intera** analisi (0 file
analizzati), non solo il file incriminato — quindi bloccava anche qualunque altro
agente della fleet che lanciasse `phpstan analyse Modules` in questa finestra
temporale.

## Causa

13 file con marker di conflitto Git (`<<<<<<<`/`=======`/`>>>>>>>`) mai risolti,
prodotti da un merge/pull automatico (probabile il loo

### `bmad/stories/folio-owner-foliovolt-not-app-provider.story.md` — Folio owner: solo FolioVolt


# Folio owner: solo FolioVolt

> «scomodare laravel/app/Providers/FolioServiceProvider.php quando abbiamo
> FolioVoltServiceProvider e' sbagliato ! ci deve bastare FolioVolt»

## Decisione

| Contesto | Owner Folio::path |
|----------|-------------------|
| Progetto FO con Cms | Solo `Cms/FolioVoltServiceProvider` |
| PTVX (Cms assente) | Nessun mount App; non inventare surrogato; moduli dominio non montano |

## Perché (senso)

FolioVolt già copre tema + moduli + locale + `/api`. App Folio è stub scaffold
incompleto → doppia catch-all e race. ECC: routing FO non vive in `app/Providers`.

## Acceptance criteria


### `stories/0237-gettable-methods-cleanup-independent-verification.story.md` — Verifica indipendente — hook `getTable*` nelle List page


# Verifica indipendente — hook `getTable*` nelle List page

## Obiettivo del task ricevuto

Enumerare tutti i moduli/temi, trovare le `Pages/List*.php` con hook `getTable*`
residui non delegati a una `Tables/<Plurale>Table.php` (SSoT), correggerle dove sicuro,
documentare dove bloccato, scrivere/estendere la regola canonica.

## Cosa ho trovato lavorando in autonomia

Scansione `grep`-based (definizioni reali di funzione, non commenti) su
`laravel/Modules/*` + `laravel/Themes/*`, pattern `*/Pages/*List*.php` (intercetta sia
`List*.php` che `BaseList*.php`): **6 violazioni, tutte in `Ptv`** (dettaglio in
`docs/wiki/audits/getTable-methods-audit-2026-09-29.md`).

Prima di correggerle ho controllato lock/claim (`bashscripts/lock/`, `docs/chat/*.md`,
story esistenti per soggetto) e trovato la

### `stories/0237-gettable-methods-cleanup-independent-verification.story.md` — Verifica indipendente — hook `getTable*` nelle List page


# Verifica indipendente — hook `getTable*` nelle List page

## Obiettivo del task ricevuto

Enumerare tutti i moduli/temi, trovare le `Pages/List*.php` con hook `getTable*`
residui non delegati a una `Tables/<Plurale>Table.php` (SSoT), correggerle dove sicuro,
documentare dove bloccato, scrivere/estendere la regola canonica.

## Cosa ho trovato lavorando in autonomia

Scansione `grep`-based (definizioni reali di funzione, non commenti) su
`laravel/Modules/*` + `laravel/Themes/*`, pattern `*/Pages/*List*.php` (intercetta sia
`List*.php` che `BaseList*.php`): **6 violazioni, tutte in `Ptv`** (dettaglio in
`docs/wiki/audits/getTable-methods-audit-2026-09-29.md`).

Prima di correggerle ho controllato lock/claim (`bashscripts/lock/`, `docs/chat/*.md`,
story esistenti per soggetto) e trovato la

### `bmad/stories/gettablecolumns-deprecation-guidance.story.md` — STORY-492 (Xot/bmad/stories) — `getTableColumns()`: che cosa usare al suo posto


# STORY-492 (Xot/bmad/stories) — `getTableColumns()`: che cosa usare al suo posto

**Epic:** EPIC-INF
**Priority:** Should Have
**Story Points:** 2
**Owner:** opencode-space-bunny

## GitHub (tracciamento)

| Tipo | Repo | # | URL |
|---|---|---|---|
| **Issue** | laraxot/base_fixcity_fila5 | 492 | https://github.com/laraxot/base_fixcity_fila5/issues/492 |
| **Discussion** | laraxot/base_fixcity_fila5 | 493 | https://github.com/laraxot/base_fixcity_fila5/discussions/493 |

> ⚠️ `gh` **non è installato** in questo ambiente: le URL seguono la convenzione
> `STORY-<N>` → issue `<N>` / discussion `<N>+1` ma **non sono state create**.
> Nessuna URL inventata. Stesso blocco di STORY-491.

## Richiesta utente

### `bmad/stories/git-conflicts-docs-markers.story.md` — git-conflicts-docs-markers-2026-09-24

# git-conflicts-docs-markers-2026-09-24

## Perche'

`git status` del parent: 138 file (tutti `.md` in `docs/` o README) con marker
`<<<<<<<`/`>>>>>>>` in Media 50, Rating 40, User 26, Tenant 12, UI 8, Xot 2.
Nessun file *unmerged* nell'indice: i marker sono **committati nei repo annidati**
dei moduli dopo merge ripetuti con `laraxot/dev` (annidamenti diff3, lati
`.merge_file_*`, `df2ba808`). Il parent HEAD ha la versione pulita pre-merge
(solo lato ours). Durante l'inventario un'altra sessione ha risolto 4 test
Rating e il workspace Xot: l'inventario scade in minuti.

## Task

- [x] Claim: lock `bashscripts/lock/git-conflicts-docs-<Mod>.lock` (6 moduli)
- [x] Backup originali (tar in scratchpad di sessione)
- [x] Nuovo `bashscripts/quality-gates/merge-markers/resolve_docs_markers.py`:
   

### `bmad/stories/git-repositories-slim-audit.story.md` — Audit e manutenzione dei repository Git annidati


# Audit e manutenzione dei repository Git annidati

## Scopo

Ridurre il rumore e gli artefatti transitori nelle directory `.git` di moduli e
temi senza cancellare storia, branch o repository che il progetto usa per il
coordinamento `gitmodules.ini`.

## Evidenze verificate

- I 18 moduli e i 3 temi sono repository indipendenti intenzionali; i loro `.git`
  devono restare.
- Le directory contengono soprattutto pack Git raggiungibili, non cache o file
  temporanei. Reflog e metadati operativi sono piccoli ma non vanno cancellati
  durante sync/rebase.
- `Modules/Notify/.git` è il caso dominante: circa 426 MiB di pack, zero loose
  object, zero garbage e nessun oggetto unreachable rilevato. La dimensione è
  storia Git raggiungibile, non materiale eliminabile con una pulizia sicura.
- Xot a

### `bmad/stories/gitattributes-gitignore-composer-no-lfs.story.md` — Bonifica .gitattributes / .gitignore / composer.json (no LFS)


# Bonifica .gitattributes / .gitignore / composer.json (no LFS)

- Fase BMAD: Quick Flow + ECC verification-loop (check-attr + check-no-git-lfs)
- Branch: `dev`
- Richiesta utente: sistemare e migliorare tutti i `.gitattributes`, `.gitignore` e
  `composer.json` con collisioni git; progetto **senza Git LFS**.

## Scopo / perche'

I meta-file git sono la prima superficie che un merge multi-org sporca. Marker in
`.gitignore`/`composer.json` rompono tooling; su `.gitattributes` un `!merge` sui binari
fa scrivere `<<<<<<<` dentro SVG. LFS e' vietato (puntatori orfani cross-org).

## Causa radice (verificata)

1. Prototipo `bashscripts/templates/gitattributes.module` aveva **righe binary duplicate**
   (`*.png`/`*.svg`/… due volte): sync propagava il drift a 11 moduli/temi.
2. Wiki `no-git-lfs

### `bmad/stories/lw2fw-01.livewire-to-filament.story.md` — Story Xot: Eliminare Modules/*/app/Http/Livewire


# Story Xot: Eliminare Modules/*/app/Http/Livewire

Status: in_progress

## Story

Come maintainer,
voglio che NON esista piu' alcuna directory `Modules/*/app/Http/Livewire/`
perché al posto dei componenti Livewire usiamo i Filament widget,
così l'autodiscovery/alias degli Http\Livewire non possono resuscitare codice morto.

(La direttiva non elimina Livewire stesso: un widget Filament È un Livewire component
via `XotBaseWidget`/`XotBaseSchemaWidget`.)

## Acceptance Criteria

- [x] Nessuna directory `Modules/*/app/Http/Livewire/` (e `Modules/User/app/Livewire/`) nel tree (lotto B, 2026-09-29; guardia `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php`).
- [ ] Le classi con gemello widget Filament sono rimosse (non spostate).
- [ ] Classi FO senza punto di montaggio vivo sono ritirate

### `bmad/stories/merge-marker-fleet-residue.story.md` — merge-marker-fleet-residue


# merge-marker-fleet-residue

## Perche'

Sessione 2026-09-22: ~2644 marker `<<<<<<<` risolti prendendo lato HEAD, ma
~900 file fuori scope (docs, WIP altrui) possono ancora contenerne. Marker in
file PHP/JSON/blade = boot rotto o output corrotto.

## Task

- [ ] Scan completo: `rg -l '<<<<<<<|>>>>>>>' Modules/ Themes/` escludendo
      i `.md` dove i marker sono esempi intenzionali (verificare contesto)
- [ ] Per ogni file: verificare se HEAD del submodulo e' pulito
      (`git show HEAD:file | grep -c '<<<<<<<'`) → `git checkout HEAD --` sicuro
- [ ] Se HEAD contiene marker committati: risoluzione manuale lato migliore
      (criterio: versione con piu' contenuto/traduzioni, come fatto in Notify)
- [ ] `php -l` su ogni PHP toccato, `phpstan analyse` finale
- [ ] Registrare in story qual

### `bmad/stories/module-bmad-audit-2.story.md` — Story — Xot: baseline BMAD

# Story — Xot: baseline BMAD

Come manutentore del modulo Xot, voglio una baseline BMAD verificabile, così da poter pianificare lavoro senza confondere ipotesi, WIP e comportamento osservato.

## Acceptance criteria

- [ ] Confermare API pubblica e confini con riferimenti a codice reale.
- [ ] Inventariare i flussi critici e collegarli a test Pest.
- [ ] Misurare PHPStan/Pest nel contesto stabile del modulo.
- [ ] Registrare dipendenze, rischi e decisioni nel modulo.
- [ ] Aggiornare lo stato reale in `docs/sprint-status.yaml`.

## Task

- [ ] Revisione architettura.
- [ ] Brainstorming con stakeholder.
- [ ] Decomposizione epic in story più piccole.
- [ ] Quality gate e second-brain write-back.


### `bmad/stories/module-portfolio-topology-no-cms-in-ptvx.story.md` — Topologia moduli: imparare senza importare


# Topologia moduli: imparare senza importare

## Istruzione

«il modulo cms in questo progetto non ci sta e non ci deve stare, ma te
devi imparare lo stesso, perche' molti moduli son comuni a tutti i progetti
altri moduli son comuni a molti progetti e altri moduli a nessun altro»

## Tassonomia misurata (11 basi `*_fila5`, 2026-11-16)

1. **Universali (11/11)** — Activity, Job, Lang, Media, Notify, Tenant, UI, User, Xot.
   Touch = effetto portfolio.
2. **Comuni a molti** — Cms (10/11, assente solo PTVX), Seo, Geo, Gdpr, AI, Blog, …
   Si studiano nel progetto FO owner; non si importano dove non servono.
3. **Solo PTVX** — Incentivi, IndennitaCondizioniLavoro, IndennitaResponsabilita,
   Pdnd, Performance, Progressioni, Ptv, Sigma.

## Altri motivi (senso, trovati sul campo)


### `bmad/stories/navigation-translations-audit.story.md` — Audit traduzioni `.navigation` — modulo Xot


# Audit traduzioni `.navigation` — modulo Xot

Task utente 2026-09-29: trovare tutti i file di traduzione con la sottostringa
`.navigation` o una chiave `'navigation'`, completare/migliorare per ogni
lingua, senza mai togliere contenuto esistente. Dettaglio completo, metodo e
tabelle nel documento di sintesi cross-modulo:
`docs/wiki/i18n/navigation-translations-audit.md` (inventario pre-intervento in `docs/wiki/i18n/navigation-translations-inventory-2026-09-29.md`).

## Esito

8 file corretti e commitati: 3 in `en` (`day_of_week`, `pdf_engine_enum`,
`yes_no_enum`: `navigation.label`+`plural_label` da placeholder a valori
reali) e 5 in `it` (`day_of_week`, `export_xls`, `gender_enum`,
`pdf_engine_enum`, `yes_no_enum`: `navigation.label` da inglese non
tradotto a italiano).

## Vincoli risp

### `stories/0254-no-shared-empty-route-file.story.md` — Story — no shared empty route file


# Story — no shared empty route file

## Why

`require base_path('Modules/Xot/routes/empty.php')` is cargo-cult: the file does not exist, adds cross-module coupling for zero routes, and arrived via unresolved merge markers.

## Done when

- [x] Conflict markers gone from UI/Lang/Cms route stubs
- [x] No `Xot/routes/empty` references under `Modules/`
- [x] ADR accepted: `docs/adr/no-shared-empty-route-file.md`
- [x] ADR index updated

### `bmad/stories/phpstan-analyse-modules-2.story.md` — PHPStan `analyse Modules` — verifica corrente e remediation swarm


# PHPStan `analyse Modules` — verifica corrente e remediation swarm

## Richiesta

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere tutte
le segnalazioni in ordine random, con swarm/subagent paralleli, BMAD e second brain.

## Preflight

- Working tree molto sporco e condiviso: preservare ogni modifica preesistente.
- `phpstan.neon` è read-only: livello `max`, nessuna baseline e nessun `ignoreErrors`.
- La cache della run è `/tmp/phpstan/`; non cancellarla mentre altri agenti analizzano.
- Second brain consultato via `docs/wiki/rules/00-TRIGGER_MAP.md` e fallback `grep/find`:
  `qmd`, `graphify`, `bashscripts/docs/llm-wiki-qmd.sh` e `claims-open.py` non sono
  disponibili in questo ambiente.
- Claim open non verificabili con lo script SSoT assente; usati lock ato

### `bmad/stories/phpstan-analyse-modules.story.md` — PHPStan `analyse Modules` — verifica corrente e remediation swarm


# PHPStan `analyse Modules` — verifica corrente e remediation swarm

## Richiesta

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules` e correggere tutte
le segnalazioni in ordine random, con swarm/subagent paralleli, BMAD e second brain.

## Preflight

- Working tree molto sporco e condiviso: preservare ogni modifica preesistente.
- `phpstan.neon` è read-only: livello `max`, nessuna baseline e nessun `ignoreErrors`.
- La cache della run è `/tmp/phpstan/`; non cancellarla mentre altri agenti analizzano.
- Second brain consultato via `docs/wiki/rules/00-TRIGGER_MAP.md` e fallback `grep/find`:
  `qmd`, `graphify`, `bashscripts/docs/llm-wiki-qmd.sh` e `claims-open.py` non sono
  disponibili in questo ambiente.
- Claim open non verificabili con lo script SSoT assente; usati lock ato

### `bmad/stories/phpstan-analyse-no-path-certify.story.md` — phpstan-analyse-no-path-certify

# phpstan-analyse-no-path-certify

## Perche'

Richiesta: `cd laravel && ./vendor/bin/phpstan` e fix di tutte le segnalazioni
in ordine random, parallelo, BMAD + second brain.

Nota: il binario nudo stampa help; il certify SSoT è
`./vendor/bin/phpstan analyse` **senza** path CLI (neon paths + type-coverage).
Vedi `phpstan-status-2.md`.

## Preflight

- `merge_remote_repo_2.sh laraxot` **attivo** → rischio reiniezione marker.
- Lavorare su moduli già passati dallo script; non toccare il cwd dello sync.
- `phpstan.neon` immutabile.

## Acceptance criteria

- [x] `phpstan analyse` (no path) eseguito; inventario salvato

### `bmad/stories/phpstan-bleeding-edge-wave2.story.md` — PHPStan wave 2 — bleedingEdge constant types + Safe functions + Pest/Mockery typing


# PHPStan wave 2 — bleedingEdge constant types + Safe functions + Pest/Mockery typing

## Contesto

`phpstan analyse Modules` (bleedingEdge, level max) riporta 88 errori nuovi
su file toccati da lavoro concorrente dopo la wave 1 (che era a 0 errori):

1. **User** (3 file): `typeCoverage.constantTypeCoverage` — costanti di classe
   senza type nativo (PHP 8.3+ li supporta; bleedingEdge esige >99% coverage).
2. **Xot** (6 file): `theCodingMachineSafe.function` — `symlink`, `realpath`,
   `readlink`, `exec`, `preg_split` non-Safe.
3. **Tenant tests** (~10 file): Pest `beforeEach()->afterEach()` inesistente e
   Mockery `ExpectationInterface` senza `once()/with()/andReturnUsing()/andReturn()/andThrow()`
   (metodi su `Expectation` concreto o another type).

## Scope e owner

- User constants 

### `bmad/stories/phpstan-conflict-markers-bootstrap.story.md` — phpstan-conflict-markers-bootstrap (Xot)


# phpstan-conflict-markers-bootstrap (Xot)

## Scopo / perché

I marker Git nei file PHP sotto `app/` e `tests/` rompono il parser
(`unexpected token <<`) e fanno fallire il bootstrap di PHPStan su `Modules/`.
Xot è il nucleo (EnvData, migration base, asset Filament, widget env, log
artisan): un marker qui blocca la fleet, non solo il modulo.

## Lock

`bashscripts/lock/lock.sh xot-conflict-markers`

## Ambito

- `laravel/Modules/Xot/app/**/*.php` e `tests/**/*.php`
- File noti: EnvData, XotBaseMigration, InitialsAvatarProvider, EnvWidget,
  AssetAction, ShowArtisanErrorLogAction


### `stories/0255-phpstan-filterbuilder-schema.story.md` — Scopo


# Scopo

Chiudere 3 segnalazioni PHPStan residuali su Xot(+User) senza ignore e senza
invertire l'API Filament corretta.

## Acceptance criteria

- [x] `FilterBuilder::dateRange` resta su `->form([...])` (Filament tables ≥ 5.11.2).
- [x] Nessuna conversione a `->schema()` sui table filter (sarebbe deprecata).
- [x] `CanonicalBladeViewPathTest` senza `assertIsString` tautologico; assertion
      sul path blade canonico/legacy mantenute e rafforzate.
- [x] Docs modulo aggiornati (nota filter + canonical blade path).
- [x] Riga sprint-status `Xot/phpstan-filterbuilder-schema-20261123`.

## Root cause

1. **Filter form vs schema** — report stale/invertito: su `HasForm` (tables)
   `schema()` è `@deprecated Use form()`. Reflection su vendor v5.12.0 conferma
   `form()` non deprecato. Confusion

### `bmad/stories/phpstan-fix-xot.story.md` — PHPStan fix modulo Xot — 5 errori azzerati


# PHPStan fix modulo Xot — 5 errori azzerati

Cluster E della remediation `phpstan-modules-remediation`.

## Errori e fix

| File | Errore | Fix |
|---|---|---|
| `app/Models/Policies/Concerns/RequiresOperationalPermissions.php` | `trait.unused` | Wired via `OperationalXotBasePolicy` (base per moduli operativi Roosko/Waste). |
| `tests/Unit/ThemePublicSymlinkTest.php:27` | `glob` unsafe | `use function Safe\glob` + guard `is_string` (Safe\glob ritorna `list<mixed>`). |
| `tests/Unit/ThemePublicSymlinkTest.php:40` | `readlink` unsafe | `use function Safe\readlink`. |
| `tests/Unit/ThemePublicSymlinkTest.php:54` | `toBeTrue()` ridondante | Rimosso `expect(true)`; assertion significativa `is_dir($themeDir)` nel ramo senza `package.json` (evita anche Pest risky). |
| `tests/Unit/ThemePublicSy

### `bmad/stories/phpstan-fleet-remediation-2.story.md` — PHPStan fleet remediation — 2026-10-06


---
title: "Xot - phpstan-fleet-remediation-2026-10-06.story.md"
module: Xot
bmad: true
status: active
# PHPStan fleet remediation — 2026-10-06

## Epic
Qualità statica e manutenzione funzionale dei moduli PTVX.

## Story
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

## Acceptance criteria
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

### `stories/0244-phpstan-fleet-remediation.story.md` — PHPStan fleet remediation — 2026-10-06


# PHPStan fleet remediation — 2026-10-06

## Epic
Qualità statica e manutenzione funzionale dei moduli PTVX.

## Story
Come team di manutenzione, vogliamo eseguire `./vendor/bin/phpstan analyse Modules`, verificare stato attuale (clean vs errori), e se necessario correggerli con swarm in ordine random + docs improvement + second brain consolidation.

## Acceptance criteria
- [x] Analisi completa `Modules` eseguita e verificata.
- [x] Finding iniziali classificati (risultato: **0 errori**).
- [x] Documentazione dei moduli aggiornata/organizzata.
- [x] Second brain aggiornato con learnings e regole.
- [x] PHPStan completo finale senza errori; gate richiesti riportati.

## Risultato — DONE

### Fase 1: PHPStan Scan (2026-10-06 09:30-09:45 UTC)


### `bmad/stories/phpstan-l10-job-media-notify-2.story.md` — BMAD Story: PHPStan L10 Job, Media, Notify


---
title: "Xot - phpstan-l10-job-media-notify-20261006.story.md"

title: "Xot - 0245-phpstan-l10-job-media-notify.story.md"
module: Xot
bmad: true
status: active
# BMAD Story: PHPStan L10 Job, Media, Notify

**Epic**: 8.26  
**Sprint**: 2026-10-06  
**Status**: ACTIVE  
**Owner**: Claude Haiku 4.5  

## Context

Three medium-sized, integration-heavy modules require PHPStan L10 remediation:
- **Job**: batch/queue logic with action contracts and queue payload type narrowing
- **Media**: file operations without filesystem error ignores; preserve error handling intent  

### `stories/0245-phpstan-l10-job-media-notify.story.md` — BMAD Story: PHPStan L10 Job, Media, Notify


# BMAD Story: PHPStan L10 Job, Media, Notify

**Epic**: 8.26  
**Sprint**: 2026-10-06  
**Status**: ACTIVE  
**Owner**: Claude Haiku 4.5  

## Context

Three medium-sized, integration-heavy modules require PHPStan L10 remediation:
- **Job**: batch/queue logic with action contracts and queue payload type narrowing
- **Media**: file operations without filesystem error ignores; preserve error handling intent  
- **Notify**: template + channel logic with notifiable interface validation

Key constraint: `//...` developer marker comments are intentional and must NOT be removed.

## Discovery

Running: `./vendor/bin/phpstan analyse laravel/Modules/Job laravel/Modules/Media laravel/Modules/Notify --no-progress --memory-limit=-1`

### `bmad/stories/phpstan-l10-xot-artisan-swarm.story.md` — PHPStan L10 Xot Artisan actions


# PHPStan L10 Xot Artisan actions

Claim: agente swarm-lang-tenant. Errori in elenco: 2 (`ShowArtisanErrorLogAction`, `ShowArtisanRouteListAction`), risolti 2.

## Scopo funzionale
Pagine di debug amministrativo: `ShowArtisanRouteListAction` mostra l'elenco rotte, `ShowArtisanErrorLogAction` elenca i file di `storage/logs`, mostra il contenuto di quello scelto (`?log=`) e gli URL trovati.

## Cosa e' cambiato
- `ShowArtisanRouteListAction`: tolto `@var string` che allargava il letterale; la view `xot::acts.artisan.show_route_list` esiste, PHPStan ora la verifica da solo.
- `ShowArtisanErrorLogAction`: il `@var view-string` (messo dall'orchestratore dopo la risoluzione dei merge marker) mentiva. Tolto, PHPStan ha segnalato il bug vero: la view `xot::acts.artisan.error-show` NON ESISTEVA (m

### `bmad/stories/phpstan-merge-parse-recovery.story.md` — Problema


# Problema

La scansione PHPStan terminava con un fatal parse error in `HasRecursiveRelationshipsContract`: il file conteneva marker annidati e due dichiarazioni incompatibili di `newEloquentBuilder()`.

# Risoluzione

Confrontate base e varianti dell’indice. È stata mantenuta la variante integra che conserva il contratto di adjacency list, le proprietà PHPDoc e `getLabel()`, con una sola firma tipizzata `newEloquentBuilder(Builder $query)`.

# Criteri di accettazione

- [x] Nessun marker di merge nel contratto.
- [x] Una sola dichiarazione di `newEloquentBuilder()`.
- [x] Verifica `php -l` superata.
- [ ] PHPStan globale finale: eseguito dal coordinamento principale.

### `stories/0246-phpstan-modules-level10.story.md` — PHPStan Level 10 — correzione fleet moduli


# PHPStan Level 10 — correzione fleet moduli

## Obiettivo funzionale

Eseguire `cd laravel && ./vendor/bin/phpstan analyse Modules`, correggere le
cause reali preservando comportamento e contratti, quindi ripetere l'analisi
fino a completamento. I marker di merge nei file preesistenti sono blocker
sintattici, non il criterio funzionale del lavoro.

## Stato iniziale

- PHPStan si arresta in bootstrap con `syntax error, unexpected token "<<"`;
  nessuna lista completa di errori Level 10 è ancora disponibile.
- La verifica `php -l` individua marker in più file di
  `IndennitaCondizioniLavoro`; è presente anche un lock Rating attivo su
  `BaseRatingMorphPolicy.php` e quel file resta escluso finché il lock non è
  rilasciato dal proprietario.
- Worktree contiene modifiche preesistenti: ogni 

### `stories/0247-phpstan-modules-remediation.story.md` — Story: remediation PHPStan globale dei moduli


# Story: remediation PHPStan globale dei moduli

## Obiettivo

Portare `cd laravel && ./vendor/bin/phpstan analyse Modules` a zero errori,
correggendo i contratti alla sorgente e preservando il comportamento di dominio.

## Acceptance criteria

- [x] Gate globale PHPStan eseguito in una sola lane isolata, exit 0.
- [x] Errori raggruppati per causa e corretti senza baseline o cast cosmetici.
- [x] Test/gate Pest dello scope modificato tentato; blocco DB remoto documentato.
- [x] QMD/second brain aggiornato e diff controllato.
- [x] Commit tracciabile con soli file di questa story; sincronizzazione Git verificata.

## Evidenza iniziale

Il gate esclusivo del 2026-11-23 ha rilevato 23 errori su 8 file: numerici,
deprecated PhpSpreadsheet, chiavi array nullable, confronto nullo in mutator,

### `bmad/stories/phpstan-modules-swarm-devin-session.story.md` — PHPStan Modules swarm session (Devin)


# PHPStan Modules swarm session (Devin)

## Scopo e perche'

Seconda sessione coordinata sullo stesso obiettivo della story
`phpstan-modules-swarm-session` (agent composer/claude): tenere `laravel/Modules`
a zero PHPStan come rete di sicurezza sulla logica di dominio PA. ogni segnale
PHPStan va letto come indizio sullo **scopo** del codice — cosa doveva fare, chi
lo chiama, quale contratto XotBase/Action rompe — non come errore da spegnere.

## Contesto sessione

- Host: WSL2 Linux (non `10.100.200.15`) → Pest ammesso se DB testing raggiungibile.
- Worktree CONDIVISO: full-tree phpstan gia' in corso da altra sessione
  (`phpstan_modules_baseline.txt` in scratchpad claude) + lock
  `bashscripts/lock/phpstan-modules-swarm-session.lock`.
- Lock modulo attivi: Pdnd, Sigma, Tenant, filament-pa

### `bmad/stories/phpstan-modules-swarm-random.story.md` — PHPStan Modules swarm random + docs moduli/temi


# PHPStan Modules swarm random + docs moduli/temi

## Contesto
`phpstan analyse Modules` full-tree supera 10 min (10179 file). Strategia:
swarm parallelo per singolo modulo in ordine random, come da pilastro 8.

## Cluster random
1. Sigma + Pdnd + Tenant
2. Notify + Media + Job
3. Lang + UI + Incentivi
4. Rating + Ptv + Progressioni
5. Performance + Activity + IndennitaCondizioniLavoro
6. IndennitaResponsabilita + User + Xot + Themes (One/Zero/Three)

## Regole fix
- Focus su scopo/funzionalita di cio che il codice doveva fare, non sull'errore.
- Mai `@phpstan-ignore`/baseline/cast silenziatori salvo unica opzione.
- Array PHP una chiave per riga. Estendere XotBase*. Niente label hardcoded.
- `php -l` + phpstan sul modulo dopo ogni fix. Lock `bashscripts/lock/` prima di edit.

### `bmad/stories/phpstan-modules-swarm-session.story.md` — PHPStan Modules swarm session


# PHPStan Modules swarm session

## Scopo e perche'

Mantenere `laravel/Modules` a zero PHPStan non come cosmetica tipizzante, ma perche'
il type-checker e' la rete di sicurezza sulla logica di dominio PA (progressioni,
performance, indennita', incentivi, rating). Ogni segnale va letto come indizio sullo
**scopo** del codice: cosa doveva fare, chi lo chiama, quale contratto XotBase/Action
rompe.

## Contesto sessione 2026-11-17

- Host: `NOLWA004` (non production `10.100.200.15`) → Pest ammesso se DB testing raggiungibile.
- Worktree condiviso: molti processi `phpstan analyse Modules` / per-modulo gia' attivi
  (Sigma, User, Notify, Activity, Tenant, full-tree raw). Contenzione cache/RAM.
- Lock sessione: `bashscripts/lock/phpstan-modules-swarm-session.lock`
- Claim: `docs/chat/CLAIM-phps

### `stories/0259-phpstan-modules-zero-swarm.story.md` — PHPStan Modules zero — swarm Quick Flow


# PHPStan Modules zero — swarm Quick Flow

## Scopo e perché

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

## Track

### `bmad/stories/phpstan-modules.story.md` — phpstan-modules-2026-09-24

# phpstan-modules-2026-09-24

## Perche'

Richiesta: `cd laravel && ./vendor/bin/phpstan analyse Modules` e fix di tutti
gli errori, swarm in parallelo in ordine random, BMAD + second brain.

## Acceptance criteria

- [x] Run `phpstan analyse Modules` eseguito
- [x] Errori raggruppati per modulo, fix paralleli (Rating / IR / UI)
- [x] Root cause, no ignore/baseline/`phpstan.neon`
- [x] PHPStan finale `[OK] No errors`
- [x] Pest su test Rating toccati (o skip ambientale documentato)
- [x] Lock + story + memoria second brain

## Finding (inventario)

Prima run completa (post transient `audit-coverage` parse T_SL): **71 file_errors**


### `stories/0264-phpstan-ptv-incentivi-indennitaresponsabilita.story.md` — PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm


# PHPStan L10 — Ptv, Incentivi, IndennitaResponsabilita swarm

## Contesto
Tre moduli dominio chiave richiedono PHPStan L10 validation:
- **Ptv**: tax/payroll, relazioni complex, policy authorization
- **Incentivi**: bonus/incentive logic, morphOne settlements, calculations
- **IndennitaResponsabilita**: benefits schema, hasMany messages, validators

## Findings finora

### Ptv (338 file)
Scansione PHPStan attiva. Primissimi 1000+ errori includono:
- Filament `Infolists\Schemas\Components\Section` class.notFound → namespace v2 legacy
- `Cannot call method default() on mixed` → TextEntry::make() return type issue
- Custom Infolist sections missing getRecord() → inheritance chain broken
- Sigma cross-module GgFilterData::from() unresolved

### Strategie di fix
1. **Filament namespace migrat

### `bmad/stories/pi-settings-extensions-migration.story.md` — Pi — ripristino settings e migrazione hooks


# Pi — ripristino settings e migrazione hooks

## Problema

L'avvio di `pi` / `ollama launch pi` falliva perché `.pi/settings.json`
(symlink → `bashscripts/ai/.agents/settings.json`) non era JSON valido
(marker di conflitto Git: errore a line 2 / position 2) e bloccava
`pi-mcp-adapter`. Inoltre `.pi/hooks/` legacy generava warning + "Press any key".

## Decisione

Settings project = contratto Pi minimo valido (`packages`, `extensions`, `$version`).
Script legacy in `legacy-hooks/` (non in `hooks/`). Estensioni Pi solo in
`extensions/`. Enforcement condiviso resta in `bashscripts/ai/hooks/`.

## Regressione 2026-11-16

`hooks/` era ricomparsa sotto `.pi`; ripristinato `mv hooks legacy-hooks`.
Settings project già JSON valido; non ripristinare i `*.bak-corrupt*` /

### `bmad/stories/remove-typedhasrecursiverelationships.story.md` — Remove TypedHasRecursiveRelationships wrapper


# Remove TypedHasRecursiveRelationships wrapper

## Obiettivo funzionale

Rimuovere il trait wrapper `TypedHasRecursiveRelationships` e usare direttamente il trait vendor `Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships` nei modelli. Aggiornare il contratto `HasRecursiveRelationshipsContract` per usare `static` come tipo di ritorno invece di `Model` per compatibilità con PHPStan Level 10.

## Stato iniziale

- `TypedHasRecursiveRelationships` esiste in `Modules/Xot/Models/Traits/TypedHasRecursiveRelationships.php`
- 4 classi lo usano: `XotBaseTreeModel`, `BaseTreeModel` (Xot), `Menu`, `BaseTreeModel` (Cms)
- Il contratto `HasRecursiveRelationshipsContract` richiede return types `Ancestors<Model, Model>` ecc.
- Il vendor trait `HasRecursiveRelationships` restituisce `An

### `bmad/stories/root-md-max5-verify.story.md` — 5.126 — Verifica e correzione max 5 .md in root modulo ($MODULO)


# 5.126 — Verifica e correzione max 5 .md in root modulo ($MODULO)

## Story

Nelle root dei moduli ci devono stare al massimo 5 file .md (README.md, CHANGELOG.md, ../../license.md, AGENTS.md, CLAUDE.md). I file .md extra vanno spostati in docs/ con naming standard. I duplicati di sola maiuscola vanno rimossi.

## Acceptance Criteria

1. Max 5 file .md in root modulo
2. Solo quelli ammessi presenti in root
3. Contenuto dei file spostati conservato (merged se gemello in docs/)
4. Gate verify-module-root-hygiene.sh passa

### `bmad/stories/st-xx-relationx-analysis.md` — ST-XX: RelationX Trait Analysis and Documentation


# ST-XX: RelationX Trait Analysis and Documentation

## As a Project Developer
I need to fully understand the RelationX trait
So that I can correctly implement cross-database relationships in models

## Context
The RelationX trait in Modules/Xot/app/Models/Traits/RelationX.php provides
extended Eloquent relationship methods that handle cross-database pivot tables.
This study is required to document its conventions and prevent bugs in modules
that rely on multi-database configurations.

## Acceptance Criteria
- [ ] Trace the full execution path of `belongsToManyX` and `morphToManyX`
- [ ] Identify pivot class guessing algorithm and fallback chain
- [ ] Document database name comparison logic
- [ ] Identify SQLite compatibility handling
- [ ] Document in Modules/Xot/docs/relationx-analysis.

### `bmad/stories/story-512-test-environment-and-tracker.md` — STORY-512 — Ambiente test e tracker verificabili


# STORY-512 — Ambiente test e tracker verificabili

## User story

Come maintainer, voglio che il bootstrap dei test usi solo credenziali esterne dedicate e
database `_test`, e che il tracker punti ai documenti reali, così posso eseguire Pest senza
esporre credenziali né confondere il completamento con l'implementazione.

## Criteri di accettazione

- [x] Il bootstrap realmente carica `.env.testing`; il riferimento a `.env.sqlite` è rimosso.
- [x] Il file test non contiene password/token copiati da `.env`; le credenziali sono placeholder `FIXCITY_TEST_*` risolti dall'ambiente.
- [x] Normalizzatore fail-closed deduplica chiavi, impone `APP_ENV=testing` e suffix `_test`, senza leggere `.env` o stampare valori.
- [x] Test fixture verifica idempotenza, duplicati, rifiuto di segreti letterali 

### `stories/0403-swarm-phpstan-modular-docs-org.story.md` — BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain


---
title: "Xot - 0403-swarm-phpstan-modular-docs-org.story.md"
module: Xot
bmad: true
status: active
# BMAD Story — Swarm parallel: analisi PHPStan modulare + docs org + wiki/second brain

## Epic
SWARM-PHPSTAN-001

## AC
- [ ] Analisi PHPStan per modulo (non globale, timeout ambiente)
- [ ] Organizzazione `docs/` in ogni modulo: `bmad/`, `stories/`, `wiki/` standard
- [ ] Rimozione duplicati `.lock` dove presenti
- [ ] Aggiornamento wiki/memoria continuo
- [ ] Focus funzionalità HR/Performance (valutazioni, schede, criteri, rating)

## Task
1. Moduli target: Xot, User, Rating, Performance, Progressioni, Ptv, IndennitaCondizioniLavoro, IndennitaResponsabilita

### `stories/0265-theme-three-docs-index-refresh.story.md` — Theme Three — indice docs completo e navigazione coerente


# Theme Three — indice docs completo e navigazione coerente

## Scopo

Rendere trovabile la documentazione esistente del tema senza spostare contenuti
né perdere link. L'audit aveva trovato un indice che elencava meno della meta'
dei file e un README che citava una pagina `customization.md` inesistente.

## Intervento

- Rinominato `INDEX.md` in `index.md`, coerente con la convenzione minuscola e
  con il target definito nel piano Themes.
- Aggiunte all'indice le pagine di prodotto, architettura, governance, Filament,
  qualita', BMAD, prompt e wiki.
- Riscritto il README con le directory reali e un link all'indice.
- Aggiornato l'inventario: 43 documenti Markdown top-level + 10 annidati = 53.

## Verifiche


### `bmad/stories/tooling-quality-gaps.story.md` — tooling-quality-gaps


# tooling-quality-gaps

## Perche'

Quality gates (prompt 03 v3.32.0) girano ma con buchi documentati:

- `phpinsights`: non installato → gate sempre skipped
- `qmd embed`: ~34k hash senza vettori → ricerca semantica degradata
- `graphify update .`: >10min su monorepo → spesso saltato/background
- Pest dipende da DB 10.100.200.53: quando down, zero copertura test

## Task

- [ ] Decidere: installare `nunomaduro/phpinsights` (dev dep) o rimuovere
      il gate dal prompt 03 (onesta' documentazione)
- [ ] Schedulare `qmd embed` in batch notturno o CI (fuori sessione agente)
- [ ] Valutare `graphify update` scoped per modulo (`graphify update laravel/Modules/X`)
      invece di `.` — misurare tempi
- [ ] Documentare policy Pest: suite smoke senza DB (unit pure) vs suite DB

### `bmad/stories/xot-adr-mixed-ultima-spiaggia.story.md` — ADR Xot 0014: `mixed` solo come ultima spiaggia


# ADR Xot 0014: `mixed` solo come ultima spiaggia

## Obiettivo

Una decisione scritta, nel modulo Xot (nucleo trasversale, gia' sede degli ADR di governance), che dice quando `mixed`
e' ammesso e cosa si fa al suo posto. Prima la regola era sparsa nelle story `*-mixed-type-reduction` di Job, Media, UI,
Notify, User, Tenant e Lang, nel prompt `bashscripts/docs/prompts/37-phpstan.md` e in
`Notify/docs/mixed-type-ultima-spiaggia.md`, senza un posto canonico.

## Richiesta utente (verbatim)

«aggiorna docs/adr del modulo piu' adatta spiegando che i mixed li utilizziamo solo come ultima spiaggia»

## Acceptance criteria

- [x] ADR numerato nel modulo owner, con frontmatter e `qmd`: `adr/0014-mixed-last-resort.md`.
- [x] Riga 0014 in `adr/INDEX.md` (totale 27: 19 canonici, 8 superseded).
- [x]

### `bmad/stories/xot-base-resource-navigation-icon-translation.story.md` — Story


# Story

Come manutentore Filament, voglio che le Resource che estendono `XotBaseResource` non dichiarino `$navigationIcon`, così la navigazione segue le traduzioni e le convenzioni centralizzate del modulo invece di fissare metadati UI nelle classi.

## Acceptance criteria

- [ ] Mappare tutte le classi Resource nei moduli e temi che estendono direttamente o indirettamente `XotBaseResource` e dichiarano `navigationIcon`.
- [ ] Per ogni classe in scope, stabilire se la dichiarazione è ridondante o se il valore serve a una funzione distinta; documentare eventuali eccezioni prima della modifica.
- [ ] Rimuovere le dichiarazioni statiche in scope e preservare la navigazione tradotta e il comportamento dei Resource.
- [ ] Verificare ogni modulo interessato con PHPStan e i test mirati; riporta

### `bmad/stories/xotbase-navigationicon-rule.story.md` — BMAD Story: XotBaseResource: rimuovere $navigationIcon (traduzioni gestiscono)


# BMAD Story: XotBaseResource: rimuovere $navigationIcon (traduzioni gestiscono)

## Epic
XOT-ARCH-001

## AC
- [ ] Chi estende `XotBaseResource` NON dichiara `protected static string|\BackedEnum|null $navigationIcon`
- [ ] Icone gestite via traduzioni (`Lang` module) / `PanelModuleAdapter`
- [ ] Moduli controllati: `IndennitaCondizioniLavoro`, `Incentivi`, `Ptv`, `Performance`, `Progressioni`
- [ ] Nessuna modifica a `docs/` oltre questa story

## Task
1. Rimuovere dichiarazione da `AssenzaResource`, `CondizioniLavoroResource`, `UploadResource`
2. Idem `PhaseResource`, `DefaultActivityResource`
3. Idem `BaseCategoriaProproResource`, `BaseMessageResource`, `BaseCriteriOptionResource`
4. Registrare regola in memoria / second-brain

## Status
Todo

### `ci/ci-pipeline.md` — Pipeline CI


# Pipeline CI

La CI è definita in un solo workflow, `.github/workflows/ci.yml`. Il setup comune a tutti i job sta nella composite action `.github/actions/setup-laravel`.

## Come vengono installate le dipendenze

- Si usa PHP 8.4, perché `laravel/composer.json` richiede `^8.4`.
- `wikimedia/composer-merge-plugin` viene installato **globalmente** (`composer global require`), come sulle macchine di sviluppo e sul server. Il plugin non è nel `require` di nessun `composer.json` e la CI non cambia le dipendenze.
- Il plugin unisce i `Modules/*/composer.json`. Se dopo l'install manca `vendor/filament`, il job fallisce.
- Se `laravel/composer.lock` esiste si usa `composer install`, altrimenti `composer update`, con un warning. Oggi il lock è in `.gitignore`.
- `.env` è una copia di `.env.exampl

### `code-quality.md` — Laraxot Code Quality Standards


# Laraxot Code Quality Standards

## Overview

This document defines the mandatory code quality standards for Laraxot projects. These rules ensure consistency, maintainability, and adherence to the Laraxot framework philosophy across all modules.

## Core Principles

### 1. Strict Typing and PHPStan Level 9+
- **ALWAYS** use `declare(strict_types=1);` at the beginning of every PHP file
- **MINIMUM** PHPStan level 9 for all new code
- **NEVER** use `mixed` types unless absolutely necessary: only as a last resort, in the two cases allowed by [ADR 0015](../adr/0015-mixed-solo-come-ultima-spiaggia.md) (inherited parameter signature, untrusted external input narrowed immediately)
- **ALWAYS** provide explicit return types and parameter types

```php
<?php

declare(strict_types=1);


### `concepts/agent-harness-guide.md` — Harness per agenti AI


# Harness per agenti AI

**Agente = modello + harness.** Il modello è lo stesso per tutti; l'harness è tutto quello che gli sta intorno e decide se
il risultato è *plausibile* (compila, i test che si è scritto da solo passano, il riassunto convince) o *corretto*
(rispetta invarianti scritte, con evidenza prodotta dal sistema). Se un'invariante non è scritta, la domanda «è corretto?»
non ha risposta: quel buco è il pezzo di harness che manca.

Fonti: workshop [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop) (R. Gallea);
[OpenAI — Harness engineering](https://openai.com/index/harness-engineering/);
[B. Böckeler — Harness engineering](https://martinfowler.com/articles/harness-engineering.html);
[Anthropic — Effective harnesses for long-running agent

### `concepts/no-root-test-docs-rule.md` — REGOLA CRITICA: Test Docs NEI MODULI/TEMI


# REGOLA CRITICA: Test Docs NEI MODULI/TEMI

## PROBLEMA

I file di documentazione relativi ai TEST che si trovano in `docs/` root sono SBAGLIATI.
Devono trovarsi nelle cartelle `docs/` dei moduli e dei temi specifici.

## REGOLA FONDAMENTALE

> **Tutta la documentazione relativa ai test va SOLO nelle cartelle `docs` dei moduli specifici**

### POSIZIONE CORRETTA:

```
# Modulo-specifica
laravel/Modules/Notify/docs/ → documentazione test del modulo Notify
laravel/Modules/Media/docs/ → documentazione test del modulo Media

# Tema-specifica  

### `console/commands/xot-asset-links.md` — `xot:module-link` e `xot:theme-link`


# `xot:module-link` e `xot:theme-link`

Creano i symlink relativi con cui la document root vede gli asset di moduli e temi. La regola e i motivi sono in
[public-html-symlink-assets.md](../wiki/concepts/public-html-symlink-assets.md).

| Comando | Crea | Salta |
|---|---|---|
| `php artisan xot:module-link` | `public_html/assets/<modulo minuscolo>` → `../../laravel/Modules/<Modulo>/public` | moduli senza `public/` |
| `php artisan xot:theme-link` | `public_html/themes/<Tema>` → `../../laravel/Themes/<Tema>/public` | temi senza `public/` |

Opzioni comuni:

- `--module=<Nome>` / `--theme=<Nome>`: solo quel modulo o tema;
- `--dry-run`: mostra cosa farebbe, senza toccare nulla;
- `--force`: sostituisce un link che punta altrove o una cartella vera (spostata in `<nome>.bak-<data>`).

Compo

### `consolidated/customizing-your-site-1-1.md` — Customizing Your Site {#customizing}

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';

### `consolidated/filament/infinite-loop-getstepbyname-fix-1.md` — CRITICAL FIX: Loop Infinito in getStepByName() - XotBaseResource


# CRITICAL FIX: Loop Infinito in getStepByName() - XotBaseResource

## 🚨 **PROBLEMA CRITICO RISOLTO**

### **Sintomo**
```
Xdebug has detected a possible infinite loop, and aborted your script with a stack depth of '256' frames
```

### **Causa Root**
Errore di sintassi PHP nel metodo `getStepByName()` di `XotBaseResource`:

```php
// ❌ ERRATO - Causava loop infinito
return Forms\Components\Wizard\Step::make($name)
    ->schema(static::$schema());
```

### **Correzione Applicata**

### `consolidated/filament-best-practices-1-1.md` — Best Practices per Risorse Filament in Laraxot


# Best Practices per Risorse Filament in Laraxot

Questo documento riassume le migliori pratiche per la creazione e gestione delle risorse Filament all'interno dell'ecosistema Laraxot. Seguire queste linee guida garantirà compatibilità e coerenza in tutto il progetto.

## Estensione delle Classi Base

### Risorse

1. **SEMPRE** estendere `Modules\Xot\Filament\Resources\XotBaseResource`:
   ```php
   // CORRETTO ✅
   class ClienteResource extends XotBaseResource
   
   // ERRATO ❌
   class ClienteResource extends Resource
   ```

2. **SEMPRE** implementare `getFormSchema()`:
   ```php

### `consolidated/git-conflicts-resolution-archive.md` — Risoluzione Conflitti Git - 6 Gennaio 2025


# Risoluzione Conflitti Git - 6 Gennaio 2025

## Data: 2025-01-06

## Contesto
Sono stati identificati e risolti conflitti Git in diversi file del progetto SaluteOra, coinvolgendo moduli Geo, User e tema Two.

## File Corretti

### 1. Modulo Geo

#### AddressResource.php
**Percorso**: `laravel/Modules/Geo/app/Filament/Resources/AddressResource.php`

**Conflitti Risolti**:
- Rimosso codice commentato obsoleto per Comune::query()
- Mantenuta implementazione corretta con Locality::query()
- Risolto conflitto nella gestione del campo postal_code


### `consolidated/lessons-learned-1-1.md` — Lessons Learned – Consolidated Rules (2025-08-25)


# Lessons Learned – Consolidated Rules (2025-08-25)

This document consolidates recurring fixes and rules applied across modules. Keep files lowercase (README.md excepted).

## 1. Filament Translations
- Never use `->label()` in form/table components. Labels come from LangServiceProvider.
- Use expanded translation structure: label, placeholder, tooltip, helper_text, description, icon, color.
- Widget view paths must be `module::filament.widgets.name`.

## 2. Namespaces & Structure
- Always `Modules\\<Module>\\...` (no `App` segment inside modules).
- HTTP classes in `app/Http/` and Livewire in `app/Http/Livewire`.
- Widgets under `Modules/<Module>/Filament/Widgets`.

## 3. Models & Typing
- Models extend the module’s `BaseModel` only.
- Use `protected function casts(): array` (not `$cast

### `consolidated/lessons-learned-2.md` — Lessons Learned – Consolidated Rules (2025-08-25)


# Lessons Learned – Consolidated Rules (2025-08-25)

This document consolidates recurring fixes and rules applied across modules. Keep files lowercase (README.md excepted).

## 1. Filament Translations
- Never use `->label()` in form/table components. Labels come from LangServiceProvider.
- Use expanded translation structure: label, placeholder, tooltip, helper_text, description, icon, color.
- Widget view paths must be `module::filament.widgets.name`.

## 2. Namespaces & Structure
- Always `Modules\\<Module>\\...` (no `App` segment inside modules).
- HTTP classes in `app/Http/` and Livewire in `app/Http/Livewire`.
- Widgets under `Modules/<Module>/Filament/Widgets`.

## 3. Models & Typing
- Models extend the module’s `BaseModel` only.
- Use `protected function casts(): array` (not `$cast

### `consolidated/module-development/coolmodules-double-registration-fix-1.md` — CoolModules Double Registration Fix


# CoolModules Double Registration Fix

## 🚨 Problema Identificato

Il `CoolModulesServiceProvider` veniva registrato **due volte** causando duplicazione degli elementi nella sidebar di Filament:
- Titoli duplicati nella sezione `panels::sidebar.nav.start`
- Link "Main Panel" duplicati nella sezione `panels::sidebar.nav.end`

## 🔍 Analisi delle Cause

### Doppia Registrazione del Service Provider

1. **Auto-discovery dal modulo Xot**: 
   - Package definito in `Modules/Xot/composer.json`
   - Laravel auto-discovery registra automaticamente il service provider

2. **Merge Plugin nel composer.json principale**:
   ```json
   "merge-plugin": {

### `consolidated/module-development/module-creation-1.md` — Creazione di Nuovi Moduli


# Creazione di Nuovi Moduli

## Introduzione

Questo documento descrive il processo di creazione di nuovi moduli nel sistema, seguendo le best practices e le convenzioni stabilite.

## Prerequisiti

1. Laravel installato
2. Modulo Xot installato e configurato
3. nwidart/laravel-modules installato

## Processo di Creazione

### 1. Creazione del Modulo

```bash
php artisan module:make NomeModulo
```

### `consolidated/module-development/module-fixes-1.md` — Correzioni nel Modulo Xot


# Correzioni nel Modulo Xot

## Nuovi Errori PHPStan (Livello 2)

### Errori di Sintassi ✅
1. DatabaseSchemaExporterCommand.php
   - ✅ Corretto: Aggiunto punto e virgola mancante dopo `use function Safe\json_encode`

2. FetchUserApiTokenCommand.php (Modulo User)
   - ✅ Verificato: Il file è sintatticamente corretto
   - ⚠️ Possibile problema di percorso: Il file è in una cartella duplicata `app/app`

### Problemi di Metodi Astratti
1. SessionResource.php
   - Errore: `Non-abstract class contains abstract method getFormSchema()`
   - ✅ Verificato: Il metodo è già dichiarato correttamente come `public static`
   - ⚠️ Possibile problema di cache PHPStan

### Problemi di Ambiente

### `consolidated/module-development/module-structure.md` — Struttura dei Moduli in il progetto


# Struttura dei Moduli in il progetto

## Panoramica
Questo documento descrive la struttura standard dei moduli nel progetto il progetto.

## Struttura Base
```
ModuleName/
├── app/
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── auth/
│   │   │   └── ...
│   │   └── components/ # Per Volt
│   ├── Http/
│   ├── Models/
│   └── ...
├── config/
├── database/

### `consolidated/namespace-conventions-2.md` — Convenzioni per i Namespace nei Moduli


# Convenzioni per i Namespace nei Moduli

## Struttura Base
I namespace nei moduli di OrisBroker Framework devono seguire una struttura precisa per mantenere la coerenza del codebase.

### Regola Fondamentale
Il namespace base di ogni modulo è `Modules\{ModuleName}`. È importante notare che **NON** si deve includere `app` nel namespace.

### Esempi Corretti
```php
namespace Modules\Xot\Console\Commands;
namespace Modules\Broker\Models;
namespace Modules\User\Services;
namespace Modules\Tenant\Repositories;
```

### Esempi Errati
```php
namespace Modules\Xot\app\Console\Commands;

### `consolidated/phpstan/phpstan-analysis-summary-1-1.md` — PHPStan Analysis Summary - Comprehensive Error Report


# PHPStan Analysis Summary - Comprehensive Error Report

## Overview
This document provides a comprehensive analysis of PHPStan errors across all modules, current error patterns, and recommended solutions for maintaining code quality.

## Current PHPStan Configuration
- **Level**: 9 (Strict type checking)
- **Paths**: All Modules directory
- **Ignored Errors**: 12 specific patterns
- **Excluded Paths**: Vendor directories, tests, documentation

## Error Categories and Statistics

### Total Errors by Module
Based on the latest analysis:
- **Total File Errors**: 255
- **Total Errors**: Distributed across all modules

### Common Error Types

### `consolidated/phpstan/phpstan-call-dynamic-panel-metatagdata-1.md` — Correzione chiamate dinamiche ApplyMetatagToPanelAction → MetatagData


# Correzione chiamate dinamiche ApplyMetatagToPanelAction → MetatagData

## Contesto
Nel pattern Laraxot/Xot, ogni chiamata `$panel->nome($metatag->getNome())` in `ApplyMetatagToPanelAction` presuppone che in `MetatagData` esista il metodo `getNome()`. Se mancante, va creato per garantire:
- Consistenza API tra Panel e DataObject
- Prevedibilità e automazione delle estensioni future
- Compliance con PHPStan livello 10 (tipizzazione, assenza di errori mixed, docblock)

## Procedura
1. **Individuazione chiamata mancante**: Se in `ApplyMetatagToPanelAction` compare una chiamata a `$panel->nome($metatag->getNome())` e in `MetatagData` manca `getNome()`, va implementato.
2. **Tipizzazione**: Il metodo deve essere fortemente tipizzato e documentato secondo le regole PHPStan livello 10.
3. **Doc

### `consolidated/phpstan/phpstan-collection-types-1.md` — Gestione Tipi Collection in PHPStan - Modulo Xot


# Gestione Tipi Collection in PHPStan - Modulo Xot

## Overview

Questo documento descrive come gestire i problemi di tipo tra `Illuminate\Support\Collection` e `Illuminate\Database\Eloquent\Collection` nel modulo Xot, particolarmente nelle azioni di export Excel.

## Problema Identificato

PHPStan (livello 9) rileva incompatibilità di tipo quando si passa una `Illuminate\Database\Eloquent\Collection<int, Illuminate\Database\Eloquent\Model>` a metodi che si aspettano `Illuminate\Support\Collection<int|string, mixed>`.

### Errori Tipici

```
Parameter #1 $collection of method Modules\Xot\Actions\Export\ExportXlsByCollection::execute() expects
Illuminate\Support\Collection<int|string, mixed>, Illuminate\Database\Eloquent\Collection<int,
Illuminate\Database\Eloquent\Model> given.
```

## So

### `consolidated/phpstan/phpstan-common-exceptions-1.md` — Eccezioni Comuni in PHPStan Livello 10 e Come Risolverle


# Eccezioni Comuni in PHPStan Livello 10 e Come Risolverle

## Introduzione

Questo documento descrive i problemi più comuni riscontrati durante l'analisi del codice con PHPStan a livello 10 nei moduli Laraxot <nome progetto> e fornisce soluzioni concrete per risolverli.

## 1. Accesso a Proprietà di un Oggetto Potenzialmente `mixed`

### Problema
```
Cannot access property $name on mixed.
```

### Causa
Questo errore si verifica quando si cerca di accedere a una proprietà di un oggetto che PHPStan considera di tipo `mixed` (non tipizzato). Questo è particolarmente comune quando si usano funzioni come `app()` che restituiscono un risultato di tipo `mixed`.

### Soluzione
1. Aggiungere un cast esplicito o un controllo di tipo:


### `consolidated/phpstan/phpstan-error-1.md` — phpstan_error


# phpstan_error

<!-- Contenuto migrato da _docs/phpstan_error.txt -->

modulo Geo

  Line   \Actions\GetLatitudeLongitudeAction.php
 ------ ------------------------------------------------------
  34     Call to an undefined method
         Illuminate\Database\Eloquent\Model::getAddress().


modulo LU
  Line   Http\Controllers\Auth\LoginController.php
 ------ -----------------------------------------------------------------------
  145    Result of method
         Modules\User\Http\Controllers\Auth\LoginController::sendLockoutResponse
         () (void) is used.


### `consolidated/phpstan/phpstan-error-patterns-1.md` — PHPStan Error Patterns and Solutions Guide


# PHPStan Error Patterns and Solutions Guide

## Common PHPStan Error Patterns

### 1. Class Not Found Errors
**Pattern**: `Class [ClassName] not found`
**Causes**:
- Missing dependencies
- Incorrect namespace references
- Typographical errors

**Solutions**:
```php
// Check class existence before use
if (class_exists('Full\\Namespace\\ClassName')) {
    // Use the class
} else {
    // Handle missing class gracefully
    throw new \Exception('Required class not available');

### `consolidated/phpstan/phpstan-factory-best-practices-1.md` — PHPStan Best Practices per Factory Laravel - Laraxot Framework


# PHPStan Best Practices per Factory Laravel - Laraxot Framework

## 🎯 Overview

Documentazione completa delle best practice PHPStan per le factory Laravel, basata sulle correzioni implementate nel modulo <nome progetto> e conformi ai principi del framework Laraxot.

## 📚 Principi Fondamentali

### 1. Template Generics per Factory Base
Le factory base che devono essere estese dovrebbero usare template generics:

```php
/**
 * UserFactory for module.
 * 
 * @template TModel of \Modules\ModuleName\Models\User
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<TModel>
 */
class UserFactory extends Factory

### `consolidated/phpstan/phpstan-generic-types-1.md` — Risoluzione degli Errori PHPStan Relativi ai Tipi Generici nelle Relazioni Eloquent


# Risoluzione degli Errori PHPStan Relativi ai Tipi Generici nelle Relazioni Eloquent

Questo documento fornisce linee guida per risolvere gli errori PHPStan di livello 9 relativi ai tipi generici nelle relazioni Eloquent nei modelli Laravel.

## Errori Comuni di Tipi Generici

Gli errori più comuni che si verificano con i tipi generici in PHPStan sono:

1. **generics.lessTypes**: Quando non specifichiamo tutti i tipi generici richiesti.
2. **generics.notSubtype**: Quando il tipo specificato non è un sottotipo valido del tipo di template richiesto.
3. **return.type**: Quando il tipo di ritorno dichiarato non corrisponde al tipo effettivo restituito.

## Come Risolvere gli Errori nei Tipi Generici delle Relazioni

### 1. Specifiche Complete per Relazioni BelongsTo

```php
/**
 * @return \I

### `consolidated/phpstan/phpstan-guidelines-1.md` — PHPStan Guidelines and Best Practices


# PHPStan Guidelines and Best Practices

## Overview
This document provides comprehensive guidelines for maintaining code quality using PHPStan across all modules. It covers configuration, error prevention, and best practices for type-safe development.

## PHPStan Configuration Standards

### Base Configuration
```neon
# phpstan.neon
parameters:
    level: 9
    paths:
        - ./Modules/

    # Ignore specific error patterns
    ignoreErrors:
        - '#PHPDoc tag @mixin contains unknown class#'
        - '#Static call to instance method Nwidart#'

### `consolidated/phpstan/phpstan-implementation-guide-1-1.md` — Guida Pratica all'Implementazione delle Soluzioni PHPStan


# Guida Pratica all'Implementazione delle Soluzioni PHPStan

Questo documento fornisce una guida pratica su come implementare le soluzioni ai problemi più comuni rilevati da PHPStan a livello 9 nel framework Laraxot <nome progetto>.

## Approccio Metodico alla Correzione

### 1. Esecuzione Iniziale di PHPStan

Prima di iniziare qualsiasi correzione, eseguire PHPStan sul modulo specifico:

```bash
./vendor/bin/phpstan analyse --level=9 --memory-limit=2G Modules/NomeModulo
```

### 2. Categorizzazione degli Errori

Organizzare gli errori in categorie per affrontarli in modo sistematico:

- **Errori di namespace**: Namespace errati che includono `app` o altri problemi di struttura

### `consolidated/phpstan/phpstan-level7-guide-2.md` — Guida alla Validazione con PHPStan Livello 7


# Guida alla Validazione con PHPStan Livello 7

## Introduzione

A partire dal 10 Marzo 2025, tutti i moduli del progetto devono essere validati con PHPStan a livello 7. Questo documento fornisce una guida completa su come eseguire la validazione, risolvere gli errori comuni e mantenere il codice conforme agli standard richiesti.

## Esecuzione della Validazione

### Validazione di Tutti i Moduli

Per validare tutti i moduli con PHPStan a livello 7:

```bash
# Posizionarsi nella directory principale di Laravel
cd /path/to/laravel
vendor/bin/phpstan analyse Modules --configuration=phpstan.neon
```

### Validazione di un Singolo Modulo

### `consolidated/phpstan/phpstan-level9-guide-1.md` — Guida alla Risoluzione degli Errori PHPStan Livello 9


# Guida alla Risoluzione degli Errori PHPStan Livello 9

Questa guida documenta i pattern di errore più comuni trovati durante l'analisi di livello 9 con PHPStan e le strategie per risolverli.

## Tipi di Errore Comuni e Soluzioni

### 1. Accesso a Valori `mixed`

PHPStan a livello 9 è molto più rigoroso riguardo ai valori di tipo `mixed`. A differenza dei livelli inferiori, non consente automaticamente l'accesso a chiavi di array o proprietà su un valore `mixed`.

#### Errori comuni:
- `Cannot access offset 'xxx' on mixed`
- `Cannot call method xxx() on mixed`
- `Part $variable (mixed) of encapsed string cannot be cast to string`

#### Soluzione:
Aggiungere controlli espliciti di tipo prima di accedere alla proprietà o chiamare il metodo:

```php

### `consolidated/phpstan/phpstan-pattern-soluzioni-2.md` — Pattern e Soluzioni per PHPStan Livello 10 - Modulo Xot


# Pattern e Soluzioni per PHPStan Livello 10 - Modulo Xot

Questo documento raccoglie i pattern comuni di errori PHPStan di livello 10 nel modulo Xot e le soluzioni standard implementate.

## Pattern 1: Gestione delle Collection

### Problema
Le collection di Laravel vengono spesso utilizzate con tipi non specificati, causando errori quando PHPStan non riesce a determinare il tipo degli elementi.

### Esempi di Errore
```
Parameter #1 $key of method Illuminate\Support\Arr::only() expects array|string, mixed given.
```

### Soluzione Standard
```php
// Prima
public function execute(Collection $collection): array
{

### `consolidated/phpstan/phpstan-usage-guide-1-1.md` — Guida all'Utilizzo di PHPStan nel Framework Laraxot <nome progetto>


# Guida all'Utilizzo di PHPStan nel Framework Laraxot <nome progetto>

## Introduzione

PHPStan è uno strumento di analisi statica che aiuta a identificare errori nel codice senza doverlo eseguire. Questo documento fornisce informazioni dettagliate su come usare PHPStan nel contesto del framework Laraxot <nome progetto>.

## Comando Base per Eseguire PHPStan

### Posizione Corretta di PHPStan

PHPStan è installato come dipendenza Composer, quindi il binario eseguibile si trova in:

```
./vendor/bin/phpstan
```

all'interno della directory `laravel` del progetto.

### Comando Corretto per l'Analisi

### `consolidated/phpstan/phpstan-workflow-1-1.md` — Workflow Analisi PHPStan


# Workflow Analisi PHPStan

> **Nota**: Per una panoramica completa sulla gestione della documentazione e delle regole, consultare [DOCUMENTATION_MANAGEMENT.md](DOCUMENTATION_MANAGEMENT.md)

## REGOLE FONDAMENTALI
- ⚠️ **NON INTERROMPERE MAI L'ANALISI** finché non si raggiunge il livello 7
- ⚠️ **CORREGGERE PIÙ ERRORI POSSIBILI CONTEMPORANEAMENTE** per ottimizzare il processo
- ⚠️ **CONTINUARE SENZA SOSTA** fino al completamento del livello 7

## Processo di Analisi

### 1. Preparazione
- Posizionarsi nella cartella `laravel`
- Verificare la presenza del file `phpstan.neon`
- Assicurarsi che tutte le dipendenze siano installate
- **IMPORTANTE**: L'analisi DEVE continuare fino al raggiungimento del livello 7 di PHPStan
- **FONDAMENTALE**: Correggere il maggior numero possibile di errori in

### `contracts/abstract-adapter.md` — AbstractAdapter


# AbstractAdapter

Classe astratta per gli adapter SQL del trend: definisce `format(column, interval)`.

Codice: `app/Actions/Trend/Adapters/AbstractAdapter.php:11-14`.

## Input

- `string $column`, `string $interval`.

## Output

`string`: espressione SQL di formato data (dalle sottoclassi).

## Invarianti

- `TREND-ADAPT-INV-1`: ogni sottoclasse deve implementare `format` (riga 13). Test: nessuno; garantito da PHP.

## Effetti collaterali

### `contracts/add-strict-types-declaration-action.md` — AddStrictTypesDeclarationAction


# AddStrictTypesDeclarationAction

Aggiunge `declare(strict_types=1);` a un file PHP che non lo ha. Codice: `app/Actions/File/AddStrictTypesDeclarationAction.php:13-59`.

## Input

- `string $filePath`: percorso del file PHP (`execute`, riga 20).

## Output

- `void`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-STRICT-INV-1` | Se il file non esiste: `\InvalidArgumentException`. | righe 22-24 | `tests/Unit/Actions/File/AddStrictTypesDeclarationActionTest.php:36` |
| `FILE-STRICT-INV-2` | Se il contenuto contiene già il testo `declare(strict_types=1)`, il file non viene toccato. | righe 28-31 | `tests/Unit/Actions/File/AddStrictTypesDeclarationActionTest.php:47` |
| `FILE-STRICT-INV-3` | Se manca il tag `<?php`: `\RuntimeException`. | righe 

### `contracts/apertium-translate-action.md` — ApertiumTranslateAction


# ApertiumTranslateAction

Provider di traduzione Apertium: implementazione stub che restituisce sempre stringa vuota.

Codice: `app/Actions/Translation/ApertiumTranslateAction.php:7-12`.

## Input

- `string $text`, `string $from`, `string $to`: ignorati.

## Output

`string`: sempre `''`.

## Invarianti

- `TRANS-APE-INV-1`: ritorna sempre stringa vuota, qualunque input (riga 11). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/apply-metatag-to-panel-action.md` — ApplyMetatagToPanelAction


# ApplyMetatagToPanelAction

Applica a un pannello Filament colori, logo, nome, favicon letti da `MetatagData`; in caso di errore logga e restituisce il pannello.

Codice: `app/Actions/Panel/ApplyMetatagToPanelAction.php:12-35`.

## Input

- `Panel &$panel`: pannello da configurare (parametro per riferimento).

## Output

`Panel`: lo stesso pannello configurato, o il pannello invariato se la configurazione fallisce.

## Invarianti

- `PANEL-META-INV-1`: imposta in catena colori, logo, nome brand, logo dark, altezza logo e favicon (righe 21-27). Test: Nessun test dedicato.
- `PANEL-META-INV-2`: un `\Exception` viene loggato con `Log::error` e il pannello è restituito senza rollback: le modifiche già applicate restano (righe 28-33). Test: Nessun test dedicato.


### `contracts/apply-tenancy-to-panel-action.md` — ApplyTenancyToPanelAction


# ApplyTenancyToPanelAction

Configura la multi-tenancy di un pannello Filament con la classe tenant di `XotData`, registrazione e profilo del modulo User.

Codice: `app/Actions/Panel/ApplyTenancyToPanelAction.php:13-42`.

## Input

- `Panel &$panel`: pannello da configurare.

## Output

`Panel`: lo stesso pannello con tenancy configurata.

## Invarianti

- `PANEL-TEN-INV-1`: la classe tenant è quella restituita da `XotData::make()->getTenantClass()` (riga 19). Test: Nessun test dedicato.
- `PANEL-TEN-INV-2`: il tenant usa lo slug `slug` e il prefisso `tenants` (riga 32). Test: Nessun test dedicato.
- `PANEL-TEN-INV-3`: registrazione e profilo sono sempre `RegisterTenant` e `EditTenantProfile` del modulo User (righe 33-34). Test: Nessun test dedicato.

### `contracts/array-action.md` — ArrayAction


# ArrayAction

Contenitore di due helper statici su array e intervalli, più un `execute()` vuoto. Codice: `app/Actions/ArrayAction.php` (classe a riga 13, `execute()` a riga 60).

## Input

- `rangeIntersect(int $a, int $b, int $c, int $d)`: due intervalli.
- `diff_assoc_recursive(array $array1, array $array2)`: due array.
- `execute()`: nessuno.

## Output

- `rangeIntersect`: `[max, min]` o `false`.
- `diff_assoc_recursive`: differenze ricorsive, come `Utilities/DiffAssocRecursiveAction`.
- `execute()`: `void`.

## Invarianti

- `ARRAY-ACTION-INV-1` — `rangeIntersect` ha gli stessi estremi inclusi e lo stesso esito di `Utilities/RangeIntersectAction`. Test: `tests/Unit/Actions/ArrayArrActionsTest.php`.

### `contracts/array-to-raw-js-action.md` — ArrayToRawJsAction


# ArrayToRawJsAction

Converte un array PHP in un letterale JavaScript (oggetto) incapsulato in `RawJs`, pronto per attributi HTML tipo `x-data="..."`. Codice: `app/Actions/Arr/ArrayToRawJsAction.php:29-66`.

## Input

- `array<int|string, mixed> $array`: array associativo, anche annidato (`execute`, riga 29).

## Output

- `RawJs`: `RawJs::make('{...}')` con le coppie `chiave: valore` separate da `, ` (riga 43).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-RAWJS-INV-1` | Le chiavi che non sono identificatori (`^[a-zA-Z_][a-zA-Z0-9_]*$`) sono emesse tra apici singoli, con l'apice escapato. | righe 47-50 | `tests/Unit/Actions/Arr/ArrayToRawJsActionTest.php` (presente; copertura di questo ramo non verificata) |
| `ARR-RAWJS-INV-2` | Un valore 

### `contracts/asset-action.md` — AssetAction


# AssetAction

Risolve l'URL pubblico di un asset, secondo namespace (modulo o tema) e presenza del file. Non copia nulla: gli asset sono serviti da symlink. Codice: `app/Actions/File/AssetAction.php:14-129`.

## Input

- `string $path`: asset, con o senza namespace (`execute`, riga 28), es. `Xot::img/logo.svg` o `/img/x.png`.

## Output

- `string`: URL relativo (senza host) dell'asset (righe 28-54, 122-128).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-ASSET-INV-1` | Un URL `http://` o `https://` è restituito invariato. | righe 32-34 | `tests/Unit/Actions/File/FileActionsTest.php:54`; `tests/Unit/Actions/File/AssetActionsTest.php` |
| `FILE-ASSET-INV-2` | Se `public_path($path)` esiste, è restituito `$path` invariato. | righe 36-38 | come

### `contracts/asset-path-action.md` — AssetPathAction


# AssetPathAction

Restituisce il percorso su disco di un asset: sotto la document root per gli URL pubblici, sotto `resources/` del modulo per `Modulo::file`. Codice: `app/Actions/File/AssetPathAction.php:17-36`.

## Input

- `string $asset`: `Modulo::file` oppure un percorso pubblico, anche con query o frammento (`execute`, riga 21).

## Output

- `string`: percorso su disco (righe 23-35).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-ASSETPATH-INV-1` | Senza `::`: query e frammento sono tolti e lo slash iniziale è rimosso; il risultato è `public_path(...)`. | righe 23-28 | `tests/Unit/Actions/File/FileActionsTest.php:49`; `tests/Unit/Actions/File/AssetActionsTest.php:111` |
| `FILE-ASSETPATH-INV-2` | Con `::`: `Module::getModulePath($ns) 

### `contracts/auto-label-action.md` — AutoLabelAction


# AutoLabelAction

Applica a un componente Filament la label letta dalle traduzioni del modulo. Marcata WIP.

Codice: `app/Actions/Filament/AutoLabelAction.php:21-115`.

## Input

- `Field|Component $component`: la firma accetta anche `Component`, ma il codice richiede `Field` (riga 33).

## Output

`Field|Component`: stesso componente, eventualmente con label applicata.

## Invarianti

- `FIL-AUTOLABEL-INV-1`: un `Component` che non è `Field` lancia eccezione da `Assert::isInstanceOf` (riga 33), anche se la firma lo dichiara accettato. Test: nessuno; tests/Arch/debt.php cita la classe come debito.
- `FIL-AUTOLABEL-INV-2`: se esiste la traduzione `{trans}.fields.{nome}.label`, applica `->label()` con quel testo (righe 64-68, 90). Test: Nessun test dedicato.
- `FIL-AUTOLABEL-INV-3`: se la 

### `contracts/base-format-action.md` — BaseFormatAction


# BaseFormatAction

Classe astratta delle Action di formato data SQL del trend. Duplica il ruolo di `AbstractAdapter`.

Codice: `app/Actions/Trend/Format/BaseFormatAction.php:9-14`.

## Input

- `string $column`, `string $interval`.

## Output

`string`: espressione SQL di formato (dalle sottoclassi).

## Invarianti

- `TREND-FMT-BASE-INV-1`: ogni sottoclasse deve implementare `execute` (riga 13). Test: nessuno; garantito da PHP.

## Effetti collaterali

### `contracts/base-translate-action.md` — BaseTranslateAction


# BaseTranslateAction

Classe astratta che fissa la firma comune dei provider di traduzione. Non è eseguibile direttamente.

Codice: `app/Actions/Translation/BaseTranslateAction.php:9-14`.

## Input

- Firma: `execute(string $text, string $from, string $to)`.

## Output

`string` (dalle sottoclassi).

## Invarianti

- `TRANS-BASE-INV-1`: la firma `execute(string, string, string): string` è obbligatoria per ogni provider (riga 13). Test: nessuno; la firma è garantita da PHP.

## Effetti collaterali

### `contracts/behavioral-contract-template.md` — `<scope>` — `<operazione>`


# `<scope>` — `<operazione>`

<!-- Copiare questo file per un contratto reale e rinominare in kebab-case.
     Non usare type: contract in questo template: il test documentale lo ignora. -->

```yaml
type: contract-template
action: Modules\\<Module>\\Actions\\<Action>
```

Nel docblock dell'Action aggiungere il riferimento machine-readable:

```text
@see docs/contracts/<contract-file>.md
@contract docs/contracts/<contract-file>.md
```

Ogni riga della tabella `Invarianti` deve avere un ID stabile nel formato
`<SCOPE>-INV-<N>`. Il test Pest associato usa lo stesso valore:

### `contracts/bootstrap-provider-registry.md` — Bootstrap provider registry contract

# Bootstrap provider registry contract

```yaml
type: framework-contract
owner: bootstrap/providers.php
input: Laravel application bootstrap
output: framework provider registry containing AppServiceProvider
```

## Invariants

- `BOOTSTRAP-PROVIDERS-001`: `bootstrap/providers.php` returns only `App\Providers\AppServiceProvider::class`, matching the Laravel 13 application skeleton.
- `BOOTSTRAP-PROVIDERS-002`: module providers are discovered through Composer and module registration; they are not duplicated in the bootstrap registry.
- `BOOTSTRAP-PROVIDERS-003`: application-specific Filament panel registration remains in `AppServiceProvider`.

## Non-goals

This registry is not a second module provider list and does not replace module service-provider discovery.

### `contracts/build-action-url-action.md` — BuildActionUrlAction


# BuildActionUrlAction

Costruisce l'URL di un'azione sulla route corrente, sostituendo l'ultimo segmento del nome route con l'azione richiesta. Codice: `app/Actions/Route/BuildActionUrlAction.php`.

## Input

- `array $params`: `act` (default `show`), `query` (array, default `[]`), `row` (parametro posizionale opzionale).

## Output

- `string`: URL generato, oppure `'#'.<azione>` / `'#'.<route target>` come segnaposto.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-ACTURL-INV-1` | Senza route corrente con nome restituisce `'#'.$action`. | `tests/Unit/Actions/Route/BuildActionUrlActionTest.php` (riferisce la classe) |
| `ROUTE-ACTURL-INV-2` | Se la route di destinazione non è registrata restituisce `'#'.<target>`. | `tests/Unit/Actions/Route/BuildActionUrlActionTest.php` (

### `contracts/build-language-url-action.md` — BuildLanguageUrlAction


# BuildLanguageUrlAction

Dovrebbe costruire l'URL di cambio lingua. Nel codice restituisce sempre un placeholder. Codice: `app/Actions/Route/BuildLanguageUrlAction.php`.

## Input

- Nessuno.

## Output

- `string`: sempre `'?'`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-LANGURL-INV-1` | Il risultato è sempre `'?'`. | `tests/Unit/Actions/Route/RouteActionsTest.php` (riferisce la classe) |

## Effetti collaterali

### `contracts/build-nested-route-name-action.md` — BuildNestedRouteNameAction


# BuildNestedRouteNameAction

Costruisce il nome di una route annidata: `[admin.]container0...containerN.azione`. Codice: `app/Actions/Route/BuildNestedRouteNameAction.php`.

## Input

- `array $params`: `n` (profondità, numerica, default 0), `act` (default `show`), e i dati letti dalla funzione globale `inAdmin($params)`.

## Output

- `string`: nome route con segmenti separati da `.`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-NESTED-INV-1` | Con `n = 0` i container sono `container0`. | `tests/Unit/Actions/Route/RouteActionsTest.php` (riferisce la classe) |
| `ROUTE-NESTED-INV-2` | In admin il primo segmento è `admin`. | `tests/Unit/Actions/Route/RouteActionsTest.php` (riferisce la classe) |
| `ROUTE-NESTED-INV-3` | Il nome termina sempre con l'azione. | Test: nessuno

### `contracts/build-trend-collection-action.md` — BuildTrendCollectionAction


# BuildTrendCollectionAction

Costruisce una serie temporale aggregata da una query con `Flowframe\Trend`.

Codice: `app/Actions/Trend/BuildTrendCollectionAction.php:16-64`.

## Input

- `Builder $query`, `Carbon $start`, `Carbon $end`.
- `string $interval` (default `day`), `string $dateColumn` (default `created_at`), `string $dateAlias` (default `date`), `string $aggregateColumn` (default `*`), `string $aggregate` (default `count`).

## Output

`Collection<int, TrendData>` con `date` e `aggregate`.

## Invarianti

- `TREND-BUILD-INV-1`: un aggregato diverso da avg, min, max, sum, count lancia `InvalidArgumentException` (riga 48). Test: Nessun test dedicato.
- `TREND-BUILD-INV-2`: un valore non `TrendValue` lancia `UnexpectedValueException` (righe 53-55). Test: Nessun test dedicato.

### `contracts/chat-ollama-action.md` — ChatOllamaAction


# ChatOllamaAction

Invia un messaggio a un'istanza Ollama tramite `/api/chat` e restituisce testo, ragionamento, token e durate. Codice: `app/Actions/AI/Ollama/ChatOllamaAction.php` (classe a riga 20, `execute()` a riga 54). `executeOptimized` e `executeMinimal` sono varianti con opzioni fisse.

## Input

- `string $message`: messaggio utente.
- `array $options`: `model`, `stream`, `think`, `options` (sovrascrive i default).

## Output

- `array{content, thinking, done, tokens{prompt, generated, total}, duration{total, prompt, generation}}`.

## Invarianti

- `OLLAMA-CHAT-INV-1` — La richiesta è `POST /api/chat` con un solo messaggio `user`; le opzioni sono i default uniti agli override (gli override vincono). Test: nessuno.
- `OLLAMA-CHAT-INV-2` — Il modello è `options.model` o `service

### `contracts/class-get-filename-by-classname-action.md` — GetFilenameByClassnameAction


# GetFilenameByClassnameAction

Ritorna il percorso del file sorgente di una classe. Codice: `app/Actions/Class/GetFilenameByClassnameAction.php` (classe a riga 13, `execute()` a riga 13). Copia identica di `Classes/GetFilenameByClassnameAction`: vedi Non fa.

## Input

- `string $class_name`: FQCN.

## Output

- `string`: percorso del file.

## Invarianti

- `CLASS-FILENAME-INV-1` — Se la classe esiste, il percorso è quello di reflection. Test: `tests/Unit/Actions/Class/GetFilenameByClassnameActionTest.php`.
- `CLASS-FILENAME-INV-2` — Se la reflection fallisce, il percorso è ricostruito con `base_path(FQCN come path).php`, senza verificare che esista. Test: come sopra.
- `CLASS-FILENAME-INV-3` — Se il risultato non è stringa, lancia `\Exception`. Test: nessuno.

## Effetti collaterali

### `contracts/classes-get-filename-by-classname-action.md` — GetFilenameByClassnameAction


# GetFilenameByClassnameAction

Ritorna il percorso del file sorgente di una classe. Codice: `app/Actions/Classes/GetFilenameByClassnameAction.php` (classe a riga 13, `execute()` a riga 13). Copia identica di `Class/GetFilenameByClassnameAction`: il comportamento è descritto nel suo contract.

## Input

- `string $class_name`: FQCN.

## Output

- `string`: percorso del file.

## Invarianti

- `CLASSES-FILENAME-INV-1` — Stesso comportamento di `Class/GetFilenameByClassnameAction`, già descritto e testato (`tests/Unit/Actions/Classes/GetFilenameByClassnameActionTest.php`).

## Effetti collaterali

Autoload tramite reflection. Nessuna scrittura.

### `contracts/config-action.md` — ConfigAction


# ConfigAction

Singleton senza comportamento. Codice: `app/Actions/ConfigAction.php` (classe a riga 12). Non usa `QueueableAction`.

## Input

- Nessuno.

## Output

- `self`: l'unica istanza del processo, da `getInstance()` o `make()`.

## Invarianti

- `CONFIG-ACTION-INV-1` — `getInstance()` e `make()` restituiscono sempre la stessa istanza nel processo. Test: `tests/Unit` menzioni generiche, nessun test diretto.

## Effetti collaterali

Nessuno.

### `contracts/content-pdf-action.md` — ContentPdfAction


# ContentPdfAction

Genera il contenuto binario di un PDF da HTML diretto o da una vista Blade, per allegati email.

Codice: `app/Actions/Pdf/ContentPdfAction.php:17-112`.

## Input

- `?string $html`: HTML diretto; se nullo si usa `$view`.
- `?string $view`: nome vista Blade.
- `?array $data`: dati della vista (default array vuoto).
- `string $_filename`: solo riferimento, non usato.

## Output

`string`: contenuto binario del PDF (`output('', 'S')`).

## Invarianti


### `contracts/contract-authoring-standard.md` — Standard di authoring dei contratti


# Standard di authoring dei contratti

Questo standard adatta a FixCity il modello `Contract -> owner -> Pest` del
workshop Laravel Day. `docs/contracts/` descrive ciò che il codice promette;
`docs/adr/` spiega perché è stata scelta quella forma. Non si documentano
comportamenti ipotetici come se fossero già implementati.

Fonte metodologica: [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop),
in particolare l'indice dei contract e il collegamento tra invarianti e gruppi
Pest. Il progetto adotta la filosofia, non copia l'harness né il suo dominio
ordini/rimborsi.

## Contratti di comportamento delle Action

Un'Action che scrive dati, chiama servizi esterni o produce effetti collaterali
ha un file `kebab-case` con:

```yaml
type: `contract`

### `contracts/copy-action.md` — CopyAction


# CopyAction

Copia un file nella destinazione senza sovrascriverla, creando la cartella di destinazione se manca. Codice: `app/Actions/File/CopyAction.php:11-47`.

## Input

- `string $from`: file sorgente (`execute`, riga 15).
- `string $to`: file di destinazione (riga 15).

## Output

- `void`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-COPY-INV-1` | Se la cartella di `$to` manca, prova a crearla ricorsivamente. Un errore è solo loggato con `Log::error`. | righe 17-27 | Test: nessuno |
| `FILE-COPY-INV-2` | Se `$to` esiste, non fa nulla. Il file non viene sovrascritto. | righe 29-31 | Test: nessuno |

### `contracts/copy-from-last-year-button.md` — CopyFromLastYearButton


# CopyFromLastYearButton

Costruisce un bottone Filament che copia i dati dell'anno precedente tramite `ModelClass\CopyFromLastYearAction`.

Codice: `app/Actions/Filament/Actions/CopyFromLastYearButton.php:11-23`.

## Input

- `string $modelClass`, `string $fieldName`, `?string $year`.

## Output

`Filament\Actions\Action` con nome `copy_from_last_year`.

## Invarianti

- `FIL-COPYBTN-INV-1`: il bottone è visibile solo se `$year` non è nullo (riga 20). Test: Nessun test dedicato.
- `FIL-COPYBTN-INV-2`: al click delega a `ModelClass\CopyFromLastYearAction` con gli argomenti ricevuti (riga 21). Test: Nessun test dedicato.


### `contracts/count-action.md` — CountAction


# CountAction

Restituisce il numero di record di un modello dal contatore memorizzato in `InformationSchemaTable`. Codice: `app/Actions/ModelClass/CountAction.php`.

## Input

- `string $modelClass`: FQCN del modello.

## Output

- `int`: valore di `table_rows` memorizzato.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-COUNT-INV-1` | Se `table_rows` è valorizzato, il risultato è quel valore, anche se non riflette lo stato attuale della tabella. | `tests/Unit/Actions/ModelClass/CountActionsTest.php` (riferisce la classe) |
| `MODEL-COUNT-INV-2` | Se `table_rows` è null, il valore viene calcolato con `count()` e salvato. | Test: nessuno |


### `contracts/create-directory-for-filename-action.md` — CreateDirectoryForFilenameAction


# CreateDirectoryForFilenameAction

Crea la cartella che contiene un file, se manca. Codice: `app/Actions/File/CreateDirectoryForFilenameAction.php:10-20`.

## Input

- `string $filename`: percorso del file, il cui `dirname` va creato (`execute`, riga 14).

## Output

- `void`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-MKDIR-INV-1` | Se `dirname($filename)` non esiste, la crea ricorsivamente con modo `0755`. | righe 16-18 | `tests/Unit/Actions/File/CreateDirectoryForFilenameActionTest.php:37,46,54` |
| `FILE-MKDIR-INV-2` | Con `force = true`, un errore di `mkdir` non viene lanciato: il fallimento non è segnalato. | riga 17 | come sopra (copertura del fallimento non verificata) |


### `contracts/create-morph-to-one-related-model-action.md` — CreateMorphToOneRelatedModelAction


# CreateMorphToOneRelatedModelAction

Crea il modello correlato di una relazione morphToOne chiamando `create()` sull'oggetto relazione. Codice: `app/Actions/Model/CreateMorphToOneRelatedModelAction.php`.

## Input

- `object $relation`: deve esporre il metodo `create` (verificato con `Assert::methodExists`, non con il tipo `MorphToOne`).
- `array<string, mixed> $attributes`: attributi passati a `create()`.

## Output

- `Model`: l'istanza restituita da `$relation->create($attributes)`, verificata con `Assert::isInstanceOf(Model::class)`.

## Invarianti

- `CREATE-MORPH-ONE-INV-1` — Se l'oggetto non ha `create`, l'Action lancia prima di qualsiasi scrittura. Prova: `execute()`. Test: nessuno.
- `CREATE-MORPH-ONE-INV-2` — Il valore ritornato è esattamente il modello creato dalla relazione; 

### `contracts/create-relative-symlink-action.md` — CreateRelativeSymlinkAction


# CreateRelativeSymlinkAction

Crea un symlink con destinazione relativa alla cartella del link, così il progetto resta valido se cambia percorso. Codice: `app/Actions/File/CreateRelativeSymlinkAction.php:23-93`.

Nota: la classe non usa il trait `QueueableAction`.

## Input

- `string $source`: cartella o file di destinazione, che deve esistere (`execute`, riga 28).
- `string $link`: percorso del link da creare (riga 28).

## Output

- `string`: la destinazione relativa scritta nel link (riga 33).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|

### `contracts/create-table-index-by-model-class-columns-action.md` — CreateTableIndexByModelClassColumnsAction


# CreateTableIndexByModelClassColumnsAction

Crea un indice su una tabella di modello, saltandolo se esiste già per nome. Codice: `app/Actions/Query/CreateTableIndexByModelClassColumnsAction.php` (classe a riga 20, `execute()` a riga 30).

## Input

- `string $modelClass`: FQCN di un sottotipo di `Model`.
- `array<string> $columns`: colonne dell'indice.

## Output

- `bool`: `true` se l'indice è stato creato, `false` se esisteva già.

## Invarianti

- `CREATE-INDEX-INV-1` — La classe deve essere un sottotipo di `Model`. Test: `tests/Unit/Actions/Query/CreateTableIndexByModelClassColumnsActionTest.php`.
- `CREATE-INDEX-INV-2` — La tabella deve esistere sulla connessione del modello, altrimenti `RuntimeException`. Test: come sopra.
- `CREATE-INDEX-INV-3` — Ogni colonna deve esistere, altrim

### `contracts/custom-relation-action.md` — CustomRelationAction


# CustomRelationAction

Aggiorna i campi delle righe di una relazione custom, senza associarle né scollegarle. Codice: `app/Actions/Model/Update/CustomRelationAction.php` (classe a riga 17, `execute()` a riga 23).

## Input

- `Model $model`: il padre (non usato nel corpo).
- `RelationDTO $relationDTO`: `data` è una lista di array; ogni array deve contenere la chiave primaria del correlato.

## Output

- `void`.

## Invarianti

- `UPDATE-CUSTOM-INV-1` — Ogni elemento è un array (`Assert::isArray`). Test: `tests/Unit/Actions/Model/Update/CustomRelationActionTest.php`.
- `UPDATE-CUSTOM-INV-2` — Un elemento con chiave primaria viene passato a `UpdateAction` senza alcuna associazione. Test: `tests/Unit/Actions/Model/Update/CustomRelationActionTest.php`.
- `UPDATE-CUSTOM-INV-3` — Un elemento s

### `contracts/deep-l-translate-action.md` — DeepLTranslateAction


# DeepLTranslateAction

Provider di traduzione DeepL: implementazione stub che restituisce sempre stringa vuota.

Codice: `app/Actions/Translation/DeepLTranslateAction.php:7-12`.

## Input

- `string $text`, `string $from`, `string $to`: ignorati.

## Output

`string`: sempre `''`.

## Invarianti

- `TRANS-DEEPL-INV-1`: ritorna sempre stringa vuota, qualunque input (riga 11). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/delete-table-index-by-model-class-index-name-action.md` — DeleteTableIndexByModelClassIndexNameAction


# DeleteTableIndexByModelClassIndexNameAction

Elimina un indice dalla tabella di un modello, sulla connessione del modello. Codice: `app/Actions/Model/DeleteTableIndexByModelClassIndexNameAction.php` (classe a riga 17, `execute()` a riga 23).

## Input

- `string $modelClass`: FQCN di un modello Eloquent (istanziato con `app()`).
- `string $indexName`: nome dell'indice, non vuoto.

## Output

- `void`.

## Invarianti

- `DELETE-INDEX-INV-1` — Il nome tabella è `getTable()` e non è vuoto. Test: nessuno.
- `DELETE-INDEX-INV-2` — L'operazione usa `Schema::connection(connessione del modello)` e `Blueprint::dropIndex($indexName)`, senza quotare manualmente. Test: nessuno.

## Effetti collaterali

### `contracts/destroy-action.md` — DestroyAction


# DestroyAction

Cancella il modello passato e segnala l'esito in sessione. Codice: `app/Actions/Model/DestroyAction.php`.

## Input

- `Model $model`: il modello da cancellare.
- `array<string, mixed> $_data` e `array<string, mixed> $_rules`: non usati dal corpo.

## Output

- `Model`: lo stesso modello ricevuto, anche quando `delete()` ritorna `false`.

## Invarianti

- `DESTROY-INV-1` — Viene chiamato `$model->delete()` e in base al risultato la sessione riceve `status = 'eliminato'` (true) o `status = 'NON eliminato'` (false). Prova: `execute()`. Test: `tests/Unit/Actions/Model/DestroyActionTest.php`.
- `DESTROY-INV-2` — Il ritorno è sempre il modello in input. Prova: `execute()`. Test: `tests/Unit/Actions/Model/DestroyActionTest.php`.

## Effetti collaterali

### `contracts/download-pdf-by-view-action.md` — DownloadPdfByViewAction


# DownloadPdfByViewAction

Genera un PDF da una vista Blade e restituisce la risposta di download, delegando a `StreamDownloadPdfAction`.

Codice: `app/Actions/Pdf/DownloadPdfByViewAction.php:17-54`.

## Input

- `string $view`: nome vista (es. `modulo::nome.index.pdf`).
- `array $viewParams`: dati per la vista.
- `?string $filename`: se nullo, derivato dalla vista.

## Output

`StreamedResponse` prodotta da `StreamDownloadPdfAction`.

## Invarianti

- `DOWNLOAD-PDF-INV-1`: senza `$filename` il nome è derivato così: parte dopo `::`, senza `.pdf` finale, punti→trattini, slug, suffisso `.pdf` (righe 33, 43-53). Test: Nessun test dedicato.

### `contracts/download-zip-by-paths-disk-action.md` — DownloadZipByPathsDiskAction


# DownloadZipByPathsDiskAction

Crea uno ZIP temporaneo con i file indicati presi da un disco e lo restituisce come download. Codice: `app/Actions/File/DownloadZipByPathsDiskAction.php:12-63`.

## Input

- `array<int, string> $attachments`: percorsi dei file sul disco (`execute`, riga 23).
- `string $disk`: nome del disco di storage (riga 23).

## Output

- `?BinaryFileResponse`: risposta di download, o `null` se `ZipArchive::open` fallisce (righe 35, 56-61).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-ZIP-INV-1` | Crea la cartella `temp` sul disco `local` e lo ZIP in `storage_path('app/temp/temp_zip_<uniqid>.zip')`. | righe 25-33 | Test: nessuno |
| `FILE-ZIP-INV-2` | Ogni percorso presente nel disco entra nello ZIP come `<percorso>.pdf`,

### `contracts/ensure-gitignore-entries-action.md` — EnsureGitignoreEntriesAction


# EnsureGitignoreEntriesAction

Aggiunge a un `.gitignore` le due righe necessarie per un link di asset (`<nome>/` e `<nome>`), se mancano. Codice: `app/Actions/File/EnsureGitignoreEntriesAction.php:21-52`.

## Input

- `string $gitignorePath`: percorso del `.gitignore` (`execute`, riga 26).
- `string $name`: nome del link, es. `Xot` (riga 26).
- `string $header = ''`: testo iniziale se il file manca (riga 26).

## Output

- `list<string>`: le righe aggiunte, nell'ordine `<nome>/`, `<nome>` (righe 40-50). `[]` se nulla è cambiato.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-GITIGNORE-INV-1` | Una riga è aggiunta solo se, dopo `trim`, non è già presente come riga esatta. | righe 34-39 | `tests/Unit/Actions/File/EnsureGitignoreEntriesActionT

### `contracts/ensure-keys-action.md` — EnsureKeysAction


# EnsureKeysAction

Allinea ogni riga di un dataset alle chiavi attese dallo schema: le chiavi mancanti diventano `null`, quelle presenti sono conservate. Codice: `app/Actions/Arr/EnsureKeysAction.php:14-40`.

## Input

- `array<int|string, array<string, mixed>|mixed> $data`: righe da allineare (`execute`, riga 23).
- `array<int|string, string|int> $keys`: chiavi attese dallo schema (riga 23).

## Output

- `array<int|string, array<string, mixed>>`: righe array allineate, con le chiavi originali di `$data` (righe 29-38).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-ENSURE-INV-1` | Ogni riga restituita contiene tutte le chiavi di `$keys` (convertite con `strval`); le mancanti valgono `null`. | righe 27, 33 | Test: nessuno |
| `ARR-ENSURE-INV-

### `contracts/execute-artisan-command-action.md` — ExecuteArtisanCommandAction


# ExecuteArtisanCommandAction

Esegue un comando Artisan da una lista chiusa di comandi consentiti. Codice: `app/Actions/ExecuteArtisanCommandAction.php` (classe a riga 16, `execute()` a riga 52).

## Input

- `string $command`: comando senza `php artisan`, deve coincidere con una voce della lista.

## Output

- `array{command, output: list<string>, status: 'completed'|'failed', exitCode}`.

## Invarianti

- `EXEC-ARTISAN-INV-1` — Il comando non può essere vuoto e deve coincidere esattamente (`in_array` strict) con una voce di `allowedCommands`, altrimenti `RuntimeException` prima di qualsiasi esecuzione. Test: `tests/Unit/Actions/ExecuteArtisanCommandActionTest.php`.
- `EXEC-ARTISAN-INV-2` — Il processo è `php artisan <comando>` nella radice dell'app, con timeout 300 secondi. Test: come 

### `contracts/execute-composer-dump-autoload-action.md` — ExecuteComposerDumpAutoloadAction


# ExecuteComposerDumpAutoloadAction

Esegue `composer dump-autoload` e nient'altro, per rigenerare l'autoloader senza accesso SSH. Codice: `app/Actions/ExecuteComposerDumpAutoloadAction.php` (classe a riga 22, `execute()` a riga 31).

## Input

- Nessuno.

## Output

- `array{output: list<string>, status: 'completed'|'failed', exitCode: int}`.

## Invarianti

- `COMPOSER-DUMP-INV-1` — Esegue solo `composer dump-autoload` nella radice dell'app, con timeout 120 secondi. Test: `tests/Unit/ComposerNeverRunsInTestsTest.php` (garantisce che il comando non parta nei test).
- `COMPOSER-DUMP-INV-2` — `COMPOSER_HOME` è impostato a `storage/framework/composer-home`, creata se manca. Test: `tests/XotBaseTestCase.php` (menzione).
- `COMPOSER-DUMP-INV-3` — `status` è `failed` solo in base all'exit code

### `contracts/export-button.md` — ExportButton


# ExportButton

Bottone Filament per l'export XLS. È visibile, ma l'azione non è implementata.

Codice: `app/Actions/Filament/Actions/ExportButton.php:10-21`.

## Input

- Nessuno.

## Output

`Filament\Actions\Action` con nome `export`.

## Invarianti

- `FIL-EXPBTN-INV-1`: al click lancia sempre `LogicException` "ExportButton action not implemented" (riga 20). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/export-pdf-by-html-action.md` — PdfByHtmlAction


# PdfByHtmlAction

Converte HTML in PDF, lo salva su disco e restituisce un download, il contenuto o il percorso in base a `$out`. Versione in namespace Export (duplicata da `Pdf\PdfByHtmlAction` con engine diverso).

Codice: `app/Actions/Export/PdfByHtmlAction.php:12-40`.

## Input

- `string $html`.
- `string $filename` (default `my_doc.pdf`), `string $disk` (default `cache`), `string $out` (`download` | `content` | altro), `string $orientation` (default `L`).

## Output

`string|BinaryFileResponse`: download (`download`), stringa binaria PDF (`content`), percorso (altri valori).

## Invarianti

- `EXP-PDF-INV-1`: il PDF è sempre scritto in `Storage::disk($disk)->path($filename)` prima di ritornare, per ogni valore di `$out` (righe 27-28). Test: nessuno dedicato; tests/Unit/Actions/Pdf/

### `contracts/fake-seeder-action.md` — FakeSeederAction


# FakeSeederAction

Inserisce record fittizi generati dalla factory del modello, a blocchi, con limite per chiamata e rinvio in coda del resto. Codice: `app/Actions/ModelClass/FakeSeederAction.php`.

## Input

- `string $modelClass`: FQCN di un modello con trait `HasFactory`.
- `int $qty`: numero di record richiesti.

## Output

- `void`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-FAKE-INV-1` | Classe inesistente, non Eloquent o senza `HasFactory` lancia `\InvalidArgumentException`. | Test: nessuno |
| `MODEL-FAKE-INV-2` | In una chiamata inserisce al massimo 200 record (`min($qty, 200)`), in blocchi da 50. | Test: nessuno |

### `contracts/filament-actions-copy-from-last-year-action.md` — CopyFromLastYearAction


# CopyFromLastYearAction

Azione Filament di copia dei dati dall'anno precedente: valida gli argomenti e delega a `ModelClass\CopyFromLastYearAction`.

Codice: `app/Actions/Filament/Actions/CopyFromLastYearAction.php:14-79`.

## Input

- `array $arguments`: deve contenere `model_class` e `field_name` stringhe; `year` stringa o nulla.
- `array $data`: solo chiavi stringa.

## Output

`void`. Effetto nei dati tramite la Action delegata.

## Invarianti

- `FIL-COPY-INV-1`: senza `model_class` o `field_name` stringhe esce senza fare nulla e senza errore (righe 69-71). Test: Nessun test dedicato.
- `FIL-COPY-INV-2`: `year` non stringa e non nullo: esce senza errore (righe 73-75). Test: Nessun test dedicato.

### `contracts/filament-actions-view-copy-action.md` — ViewCopyAction


# ViewCopyAction

Azione Filament per copiare una vista. Il metodo `execute` è un segnaposto vuoto.

Codice: `app/Actions/Filament/Actions/ViewCopyAction.php:13-50`.

## Input

- `array $arguments`, `array $data`: filtrati alle chiavi stringa; non usati.

## Output

`void`.

## Invarianti

- `FIL-VIEWCOPY-INV-1`: `execute` non fa nulla: il corpo contiene solo un TODO (righe 45-49). Il bottone chiede conferma e chiude il modale senza effetto e senza errore. Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/file-get-view-name-space-path-action.md` — GetViewNameSpacePathAction (File)


# GetViewNameSpacePathAction (File)

Restituisce il percorso registrato per un namespace di viste, leggendo gli hint del view finder, o la cartella del tema. Codice: `app/Actions/File/GetViewNameSpacePathAction.php:11-57`.

Nota: esiste una classe omonima in `Actions/View`, con firma e semantica diverse. Il contratto di quella è in `view-get-view-name-space-path-action.md`.

## Input

- `string $ns`: namespace della vista, es. `xot` o un tema (`execute`, riga 21).

## Output

- `?string`: il primo percorso degli hint del namespace; altrimenti `base_path('Themes/{tema})` se `XotData` lo definisce; altrimenti `null` (righe 40-55).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-VIEWNS-INV-1` | Se il finder ha hint per `$ns` con almeno un percors

### `contracts/filter-relations-action.md` — FilterRelationsAction


# FilterRelationsAction

Indicizza un elenco di relazioni Eloquent per nome breve del modello correlato. Codice: `app/Actions/Model/FilterRelationsAction.php`.

## Input

- `Model $_model`: non usato.
- `array<string, mixed> $relations`: ogni valore deve essere un'istanza di `Illuminate\Database\Eloquent\Relations\Relation`.

## Output

- `array<string, Relation>`: chiave = `class_basename()` del modello correlato, valore = la relazione.

## Invarianti

- `FILTER-RELATIONS-INV-1` — Ogni elemento deve essere una `Relation`, altrimenti l'Action lancia. Prova: `execute()`. Test: nessuno.
- `FILTER-RELATIONS-INV-2` — La chiave è il basename del modello correlato; due relazioni verso modelli con lo stesso basename si sovrascrivono senza errore (vince l'ultima). Prova: `execute()`. Test: nessun

### `contracts/fix-double-encoded-utf8-action.md` — FixDoubleEncodedUtf8Action


# FixDoubleEncodedUtf8Action

Ripara il testo UTF-8 codificato due volte (es. `SÃ¬` → `Sì`) passando per Windows-1252. Codice: `app/Actions/String/FixDoubleEncodedUtf8Action.php`.

## Input

- `string $text`: testo da verificare.

## Output

- `string`: il testo riparato se la conversione è senza perdite e produce UTF-8 valido; altrimenti il testo originale invariato.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `STR-FIX-UTF8-INV-1` | Testo ASCII puro o non UTF-8 valido è restituito invariato. | `tests/Unit/Actions/String/FixDoubleEncodedUtf8ActionTest.php` (riferisce la classe) |
| `STR-FIX-UTF8-INV-2` | Testo UTF-8 pulito (es. `Città`) è restituito invariato. | `tests/Unit/Actions/String/FixDoubleEncodedUtf8ActionTest.php` (riferisce la classe) |
| `STR-FIX-UTF8-INV-3` | La ri

### `contracts/fix-path-action.md` — FixPathAction


# FixPathAction

Sostituisce `/` e `\` con il separatore di directory del sistema. Codice: `app/Actions/File/FixPathAction.php:12-20`.

## Input

- `string $path` (`execute`, riga 16).

## Output

- `string`: percorso con separatori di sistema (riga 18).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-FIXPATH-INV-1` | Ogni `/` e ogni `\` è sostituito da `DIRECTORY_SEPARATOR`. Nessun'altra modifica. | riga 18 | `tests/Unit/Actions/File/FileActionsTest.php:16`; `tests/Unit/Actions/File/ViewPathActionTest.php:9,26` (mock) |

## Effetti collaterali

### `contracts/generate-form-by-file-action.md` — GenerateFormByFileAction


# GenerateFormByFileAction

Dato il file di una Resource, conta i campi fillable del modello che corrispondono a metodi della Resource. Nome "Generate" ma non genera. Marcata WIP.

Codice: `app/Actions/Filament/GenerateFormByFileAction.php:16-120`.

## Input

- `SplFileInfo $file`: file della Resource.

## Output

`int`: numero di campi fillable che sono metodi della Resource.

## Invarianti

- `FIL-GENFORM-INV-1`: file non esistente o non `.php` ritorna 0 (righe 31-37). Test: tests/Unit/XotCommandsActionsHundredCoverageTest.php:26-33.
- `FIL-GENFORM-INV-2`: classe derivata dal percorso inesistente fa fallire `Assert::classExists` (riga 46). Test: Nessun test dedicato.
- `FIL-GENFORM-INV-3`: non scrive su disco. Test: Nessun test dedicato.

### `contracts/generate-model-by-model-class.md` — GenerateModelByModelClass


# GenerateModelByModelClass

Esegue `module:make-model` per un modello e riscrive il file generato: base class `BaseModel`, import HasXotFactory rimosso, eventuale `$table`.

Codice: `app/Actions/Generate/GenerateModelByModelClass.php:14-110`.

## Input

- `string $model_class`: classe già esistente (asserita con `Assert::classExists`).
- `array<string,string> $replaces` (proprietà pubblica), impostabile con `setCustomReplaces`.

## Output

`string`: il namespace con separatori `/` (riga 30).

## Invarianti

- `GEN-MODEL-INV-1`: chiama `module:make-model` prima di leggere e modificare il file (riga 33 e 84). Test: Nessun test dedicato.
- `GEN-MODEL-INV-2`: sostituisce ` extends Model` con ` extends BaseModel` e rimuove l'import `HasXotFactory` (righe 45-46). Test: Nessun test dedicato.

### `contracts/generate-model-by-table-action.md` — GenerateModelByTableAction


# GenerateModelByTableAction

Stub: la generazione di un modello da una tabella non è implementata. Codice: `app/Actions/Model/GenerateModelByTableAction.php`.

## Input

- Nessuno.

## Output

- `void`, ma non ritorna mai: lancia sempre.

## Invarianti

- `GENERATE-MODEL-INV-1` — `execute()` lancia sempre `\LogicException('... not implemented')`. Prova: `execute()`. Test: nessuno.

## Effetti collaterali

Nessuno. Non scrive file e non legge la tabella.

### `contracts/generate-ollama-action.md` — GenerateOllamaAction


# GenerateOllamaAction

Genera testo da un prompt tramite `/api/generate` di Ollama. Codice: `app/Actions/AI/Ollama/GenerateOllamaAction.php` (classe a riga 20, `execute()` a riga 51). `executeOptimized` e `executeMinimal` usano opzioni fisse.

## Input

- `string $prompt`.
- `array $options`: `model`, `stream`, `options`.

## Output

- `array{response: string, done: bool, tokens{prompt, generated}}`.

## Invarianti

- `OLLAMA-GEN-INV-1` — Richiesta `POST /api/generate` con `prompt`; opzioni = default uniti agli override. Test: nessuno.
- `OLLAMA-GEN-INV-2` — Modello, timeout (120 s) e URL come in `ChatOllamaAction`. Test: nessuno.
- `OLLAMA-GEN-INV-3` — Errori Guzzle o JSON: `Log::error` e `RuntimeException`. Test: nessuno.


### `contracts/generate-pdf-action.md` — GeneratePdfAction


# GeneratePdfAction

Genera un PDF da HTML con Html2Pdf, in una delle tre modalità di uscita. Codice: `app/Actions/GeneratePdfAction.php` (classe a riga 15, `execute()` a riga 15).

## Input

- `string $html`.
- `string $filename`.
- `string $orientation`: default `P`.
- `string $outputMode`: `download` (default), `content` o `file`.

## Output

- `string`: i byte del PDF (`content`), il nome/percorso passato (`file`), oppure il risultato di `Output()` (`download`).

## Invarianti

- `GENERATE-PDF-INV-1` — Formato A4, lingua `it`, `setTestTdInOnePage(false)`. Test: nessuno.
- `GENERATE-PDF-INV-2` — `content` produce `Output(filename.pdf, 'S')`: il suffisso `.pdf` è aggiunto. Test: nessuno.

### `contracts/generate-table-columns-by-file-action.md` — GenerateTableColumnsByFileAction


# GenerateTableColumnsByFileAction

Riscrive il sorgente di una Resource Filament: sostituisce il contenuto di `columns()` e `schema()` con segnaposto `TODO` e, se il modello ha `anno`, inserisce un filtro anno. Marcata WIP.

Codice: `app/Actions/Filament/GenerateTableColumnsByFileAction.php:22-108`.

## Input

- `SplFileInfo $file`: file della Resource (`.php`).

## Output

`void`. Effetto principale: riscrittura del file.

## Invarianti

- `FIL-GENTABLE-INV-1`: un file non esistente o non `.php` non viene toccato (righe 38-43). Test: tests/Unit/XotCommandsActionsHundredCoverageTest.php:26-34.
- `FIL-GENTABLE-INV-2`: il file della Resource è riscritto due volte: il contenuto di `->columns(...)` in `table()` e di `->schema(...)` in `form()` è sostituito da segnaposto `// TODO` (righe 74-8

### `contracts/get-all-models-action.md` — GetAllModelsAction


# GetAllModelsAction

Raccoglie i modelli di tutti i moduli, delegando per modulo a `GetAllModelsByModuleNameAction`. Codice: `app/Actions/Model/GetAllModelsAction.php`.

## Input

- Nessuno. Legge i moduli con `Module::all()`.

## Output

- `array`: unione dei risultati per modulo. La chiave è il nome snake del modello, non un indice numerico (il docblock dice `array<int, class-string>`: incoerenza).

## Invarianti

- `GET-ALL-MODELS-INV-1` — I moduli il cui nome non è una stringa vengono saltati. Prova: `execute()`. Test: nessuno diretto.
- `GET-ALL-MODELS-INV-2` — I risultati dei moduli sono uniti con `array_merge`: con chiavi stringa uguali, l'ultimo modulo vince. Prova: `execute()`. Test: `tests/Unit/Actions/GetAllModelsActionTest.php`.

## Effetti collaterali


### `contracts/get-all-models-by-module-name-action.md` — GetAllModelsByModuleNameAction


# GetAllModelsByModuleNameAction

Elenca le classi modello di un modulo leggendo `app/Models`. Codice: `app/Actions/Model/GetAllModelsByModuleNameAction.php`.

## Input

- `string $moduleName`: nome del modulo.

## Output

- `array<string, class-string>`: chiave = nome snake del file (senza `.php`), valore = FQCN `Modules\<Mod>\Models\<Nome>`.

## Invarianti

- `GET-ALL-MODELS-MOD-INV-1` — Modulo inesistente o senza `app/Models`: ritorna `[]`. Prova: `execute()`. Test: `tests/Unit/ModuleServiceTest.php` (menzione).
- `GET-ALL-MODELS-MOD-INV-2` — Sono letti solo i file `.php` direttamente nella cartella (non ricorsivo). Prova: `execute()`. Test: nessuno diretto.
- `GET-ALL-MODELS-MOD-INV-3` — Le classi astratte sono escluse tramite `ReflectionClass::isAbstract()`. Prova: `execute()`. Test:

### `contracts/get-class-name-by-path-action.md` — GetClassNameByPathAction


# GetClassNameByPathAction

Ricava il FQCN di una classe leggendo il file PHP con regex (namespace e prima dichiarazione `class`). Codice: `app/Actions/File/GetClassNameByPathAction.php:12-28`.

## Input

- `string $path`: percorso del file PHP (`execute`, riga 16).

## Output

- `string`: `Namespace\Classe`, oppure `Classe` se manca il namespace, oppure `''` se manca la classe (righe 23-26).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-CLASSNAME-INV-1` | Il namespace è il primo match di `namespace\s+(.+);`; la classe è il primo match di `class\s+(\w+)`. | righe 18-24 | `tests/Unit/Actions/File/GetClassNameByPathActionTest.php:20,33` |
| `FILE-CLASSNAME-INV-2` | Solo la parola `class` è riconosciuta: `interface`, `trait` ed `enum` non lo so

### `contracts/get-components-action.md` — GetComponentsAction


# GetComponentsAction

Scansiona una cartella di classi componente, ne ricava nome, classe e namespace, e li salva in `_components.json` come cache. Codice: `app/Actions/File/GetComponentsAction.php:17-157`.

## Input

- `string $path`: cartella da scansionare (`execute`, riga 27).
- `string $namespace`: namespace PHP della cartella; `/` è convertito in `\` (riga 27).
- `string $prefix`: prefisso dei nomi dei componenti (riga 27).
- `bool $force_recreate = false`: ignora la cache (riga 27).

## Output

- `DataCollection<int, ComponentFileData>` con le voci di `_components.json` o appena scansionate (righe 59, 136).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|

### `contracts/get-distance-expression-action.md` — GetDistanceExpressionAction


# GetDistanceExpressionAction

Costruisce l'espressione SQL per la distanza tra un punto e le righe. Codice: `app/Actions/Geo/GetDistanceExpressionAction.php` (classe a riga 19, `execute()` a riga 29). L'espressione è `GeoDistanceExpression` in `app/Database/Query/`.

## Input

- `float $latitude`, `float $longitude`: punto di riferimento.
- `?string $alias`: alias opzionale.

## Output

- `Illuminate\Contracts\Database\Query\Expression`: `GeoDistanceExpression`.

## Invarianti

- `GEO-DISTANCE-INV-1` — Ritorna sempre una nuova espressione con i valori ricevuti. Test: nessuno.

## Effetti collaterali


### `contracts/get-export-file-name-action.md` — GetExportFileNameAction


# GetExportFileNameAction

Costruisce il nome file (senza estensione) di un export da lista: nome della pagina più i valori scalari dei filtri.

Codice: `app/Actions/Export/GetExportFileNameAction.php:19-32`.

## Input

- `ListRecords $livewire`: la pagina lista; si leggono `tableFilters`.

## Output

`string`: `{class_basename(pagina)}-{valori filtri scalari appiattiti, uniti da -}`.

## Invarianti

- `EXP-NAME-INV-1`: i valori dei filtri sono appiattiti con `Arr::flatten`; i valori non scalari diventano stringa vuota (righe 25-28). Test: tests/Unit/Exports/GetExportFileNameActionTest.php:14.
- `EXP-NAME-INV-2`: con filtri assenti o nulli il nome è `{Pagina}-` (il separatore finale resta, perché `implode` su lista vuota dà stringa vuota) (riga 30, `tableFilters ?? []`). Test: tests/Unit/

### `contracts/get-factory-action.md` — GetFactoryAction


# GetFactoryAction

Risolve la factory di un modello, caricandola da disco o generandola con `module:make-factory`. Codice: `app/Actions/Factory/GetFactoryAction.php` (classe a riga 26, `execute()` a riga 43).

## Input

- `class-string<TModel> $model_class`: FQCN del modello.

## Output

- `Factory<TModel>`: istanza ottenuta con `Factory::new()`.

## Invarianti

- `GET-FACTORY-INV-1` — Il modello deve esistere. Test: nessuno.
- `GET-FACTORY-INV-2` — La classe factory è `<Modulo>\Database\Factories\<Nome>Factory`, derivata dal nome del modello. Test: nessuno.
- `GET-FACTORY-INV-3` — Se la classe non è caricata, il file `module_path(<Modulo>, database/factories/<Nome>Factory.php)` è incluso con `require_once` se esiste. Test: nessuno.
- `GET-FACTORY-INV-4` — Se ancora manca, si esegue `mod

### `contracts/get-faker-action.md` — GetFakerAction


# GetFakerAction

Restituisce il frammento di codice Faker da usare per una colonna. Codice: `app/Actions/Factory/GetFakerAction.php` (classe a riga 22, `execute()` a riga 24).

## Input

- `string $name`: nome della colonna.
- `?string $type`: tipo della colonna.
- `?string $_table`: non usato.

## Output

- `string`: frammento PHP come testo, per esempio `$faker->safeEmail`.

## Invarianti

- `GET-FAKER-INV-1` — Se `type` inizia con `factory(`, è restituito così com'è. Test: nessuno.
- `GET-FAKER-INV-2` — Altrimenti il nome della colonna è cercato nella mappa dei nomi, poi il tipo nella mappa dei tipi, infine il default `$faker->word`. Test: nessuno.


### `contracts/get-fieldnames-by-tablename-action.md` — GetFieldnamesByTablenameAction


# GetFieldnamesByTablenameAction

Restituisce i nomi delle colonne di una tabella su una connessione indicata. Codice: `app/Actions/Query/GetFieldnamesByTablenameAction.php` (classe a riga 16, `execute()` a riga 25).

## Input

- `string $table`: nome della tabella, non vuoto.
- `?string $connectionName`: connessione; default `database.default`.

## Output

- `list<string>`: nomi delle colonne.

## Invarianti

- `GET-FIELDNAMES-INV-1` — Tabella vuota: `InvalidArgumentException`. Test: nessuno.
- `GET-FIELDNAMES-INV-2` — La connessione deve rispondere a `getPdo()`, altrimenti `InvalidArgumentException`. Test: nessuno.
- `GET-FIELDNAMES-INV-3` — La tabella deve esistere, altrimenti `InvalidArgumentException`. Test: nessuno.
- `GET-FIELDNAMES-INV-4` — Il risultato è `getColumnListing()` con 

### `contracts/get-first-model-class-by-model-name-action.md` — GetFirstModelClassByModelNameAction


# GetFirstModelClassByModelNameAction

Risolve il FQCN di un modello per nome snake, scansionando tutti i moduli. Codice: `app/Actions/Model/GetFirstModelClassByModelNameAction.php`.

## Input

- `string $modelName`: nome snake del modello (chiave di `GetAllModelsAction`).

## Output

- `string`: FQCN del modello.

## Invarianti

- `GET-FIRST-MODEL-INV-1` — Se il nome non è tra i modelli trovati, lancia (`Assert::keyExists`). Prova: `execute()`. Test: nessuno.
- `GET-FIRST-MODEL-INV-2` — Il valore ritornato è una stringa (`Assert::string`). Prova: `execute()`. Test: nessuno.

## Effetti collaterali


### `contracts/get-method-body-action.md` — GetMethodBodyAction


# GetMethodBodyAction

Restituisce il sorgente di un metodo di classe leggendo le righe dal file. Codice: `app/Actions/ModelClass/GetMethodBodyAction.php`.

## Input

- `string $class_name`: classe esistente.
- `string $method_name`: metodo della classe.

## Output

- `string`: righe dalla linea di dichiarazione alla linea di chiusura, incluse, con indentazione originale.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-METHOD-INV-1` | Il risultato è esattamente le righe `startLine..endLine` del file del metodo. | Test: nessuno |
| `MODEL-METHOD-INV-2` | Il docblock che precede il metodo non è incluso. | Test: nessuno |

### `contracts/get-modules-navigation-items.md` — GetModulesNavigationItems


# GetModulesNavigationItems

Costruisce le voci di navigazione Filament per i moduli abilitati al tenant, e una variante cache dei dati di configurazione.

Codice: `app/Actions/Filament/GetModulesNavigationItems.php:26-177`.

## Input

- Nessun input per `execute()`. `getCachedModuleConfigs()` legge gli stessi moduli.

## Output

`execute`: `array<int, NavigationItem>`. `getCachedModuleConfigs`: `array` con `module`, `module_low`, `icon`, `sort`.

## Invarianti

- `FIL-NAVMOD-INV-1`: un modulo senza `config.php` leggibile o con config non array viene saltato senza errore (righe 48-68). Test: tests/Unit/XotExecuteCoverage50Test.php:665 (assertNotEmpty).
- `FIL-NAVMOD-INV-2`: la voce è visibile solo per un utente autenticato con ruolo `{modulo}::admin` (righe 87-102). Test: Nessun test dedi

### `contracts/get-navigation-item-by-modulename.md` — GetNavigationItemByModulename


# GetNavigationItemByModulename

Costruisce la voce di navigazione Filament di un singolo modulo. Lancia se la config manca.

Codice: `app/Actions/Filament/GetNavigationItemByModulename.php:26-178`.

## Input

- `string $module`.

## Output

`NavigationItem`.

## Invarianti

- `FIL-NAVONE-INV-1`: se `config.php` manca lancia `\Exception` (righe 43-46). Diverso da `GetModulesNavigationItems`, che salta. Test: nessuno; tests/Arch/debt.php cita la classe.
- `FIL-NAVONE-INV-2`: visibile solo con ruolo `{modulo}::admin` per l'utente autenticato (righe 92-104). Test: Nessun test dedicato.
- `FIL-NAVONE-INV-3`: un `config.php` che non restituisce array fa fallire `Assert::isArray` (riga 51). Test: Nessun test dedicato.

### `contracts/get-pa-filament-palette-action.md` — GetPaFilamentPaletteAction


# GetPaFilamentPaletteAction

Restituisce la palette Filament dei design PA delegando a `PaDesignColorsAction`.

Codice: `app/Actions/Design/GetPaFilamentPaletteAction.php:16-33`.

## Input

- Nessun input.

## Output

`array<string, array<int, string>|string>`, ottenuto da `PaDesignColorsAction::filamentPalette()`.

## Invarianti

- `DESIGN-PAL-INV-1`: `execute` delega integralmente a `PaDesignColorsAction::filamentPalette()` senza logica propria (riga 31). Test: Nessun test dedicato.
- `DESIGN-PAL-INV-2`: le costanti `PRIMARY_HEX` e `INSTITUTIONAL_BLUE_HEX` derivano da `PaDesignColorEnum` (`Primary`, `InstitutionalBlue`) (righe 21, 24). Test: Nessun test dedicato.


### `contracts/get-panels-navigation-items.md` — GetPanelsNavigationItems


# GetPanelsNavigationItems

Costruisce una voce di navigazione per ogni pannello Filament registrato.

Codice: `app/Actions/Filament/GetPanelsNavigationItems.php:17-48`.

## Input

- Nessun input.

## Output

`array<int, NavigationItem>`, una voce per pannello.

## Invarianti

- `FIL-NAVPANEL-INV-1`: una voce per ogni pannello restituito da `Filament::getPanels()` (righe 28-44). Test: Nessun test dedicato.
- `FIL-NAVPANEL-INV-2`: la voce è visibile solo se l'utente è autenticato e `canAccessPanel($panel)` è vero; utente nullo → non visibile (righe 38-42). Test: Nessun test dedicato.


### `contracts/get-pdf-content-by-record-action.md` — GetPdfContentByRecordAction


# GetPdfContentByRecordAction

Genera il contenuto binario di un PDF da un record Eloquent, risolvendo la vista per convenzione `modulo::modello.show.pdf`.

Codice: `app/Actions/Pdf/GetPdfContentByRecordAction.php:22-203`.

## Input

- `Model $record`.
- `?string $filename`: solo per il log di errore; non influisce sul risultato.

## Output

`string`: contenuto binario del PDF.

## Invarianti

- `PDF-REC-INV-1`: il nome vista è `mb_strtolower(modulo)::kebab(modello).show.pdf`; se manca lancia `\Exception` "View ... not found" (righe 43-51, 90-97). Test: tests/Feature/Actions/Pdf/GetPdfContentByRecordActionTest.php:44 e :133.
- `PDF-REC-INV-2`: HTML vuoto o solo spazi lancia `\Exception` (righe 59-61). Test: tests/Feature/Actions/Pdf/GetPdfContentByRecordActionTest.php:146.

### `contracts/get-products-array-dummy-action.md` — GetProductsArrayDummyAction


# GetProductsArrayDummyAction

Scarica prodotti di prova da `dummyjson.com` e ne tiene otto campi. Codice: `app/Actions/Dummy/GetProductsArrayDummyAction.php` (classe a riga 17, `execute()` a riga 25).

## Input

- Nessuno.

## Output

- `array<int, array<string, mixed>>`: prodotti con id, title, description, price, rating, brand, category, thumbnail.

## Invarianti

- `DUMMY-PRODUCTS-INV-1` — Chiama `GET https://dummyjson.com/products`. Test: `tests/Unit/Actions/Dummy/GetProductsArrayDummyActionTest.php`.
- `DUMMY-PRODUCTS-INV-2` — La risposta deve contenere `products` come array, altrimenti asserzione. Test: come sopra.
- `DUMMY-PRODUCTS-INV-3` — Ogni elemento non array diventa `[]`, non è scartato. Test: non verificato.

## Effetti collaterali

### `contracts/get-pronounceable-password-action.md` — GetPronounceablePasswordAction


# GetPronounceablePasswordAction

Genera una password pronunciabile con lettere, una cifra e un simbolo, con sorgente CSPRNG. Codice: `app/Actions/String/GetPronounceablePasswordAction.php`.

## Input

- `int $length = 12`: lunghezza richiesta; il valore effettivo è `max(5, $length)`.

## Output

- `string` di lunghezza `max(5, $length)`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `PWD-PRON-INV-1` | La lunghezza del risultato è `max(5, $length)`. | `tests/Unit/Actions/String/GetPronounceablePasswordActionTest.php` (riferisce la classe) |
| `PWD-PRON-INV-2` | Il risultato contiene almeno una lettera maiuscola, una cifra e un simbolo tra `!#*-_=+:?`. | `tests/Unit/Actions/String/GetPronounceablePasswordActionTest.php` (riferisce la classe) |
| `PWD-PRON-INV-3` | Le lettere alter

### `contracts/get-properties-from-methods-by-model-action.md` — GetPropertiesFromMethodsByModelAction


# GetPropertiesFromMethodsByModelAction

Cerca nei metodi del modello le relazioni `belongsTo` e propone la chiave esterna con la factory del correlato. Codice: `app/Actions/Factory/GetPropertiesFromMethodsByModelAction.php` (classe a riga 30, `execute()` a riga 38).

## Input

- `Model $model`.

## Output

- `array<string, string>`: chiave esterna => frammento `factory(Classe::class)`.

## Invarianti

- `GET-PROPS-METHODS-INV-1` — Sono considerati i metodi non `get*` e non definiti in `Model`. Test: nessuno diretto (`tests/Unit/XotExecuteCoverage50Test.php` menziona la classe).
- `GET-PROPS-METHODS-INV-2` — Il corpo del metodo è letto dal file sorgente e il metodo è considerato solo se contiene `$this->belongsTo(`. Test: come sopra.
- `GET-PROPS-METHODS-INV-3` — La relazione è ottenuta e

### `contracts/get-related-resource-class-action.md` — GetRelatedResourceClassAction


# GetRelatedResourceClassAction

Risolve la `XotBaseResource` del modello mostrato da una pagina di gestione dei record correlati.

Codice: `app/Actions/Filament/GetRelatedResourceClassAction.php:33-67`.

## Input

- `object $page`: pagina Filament; può dichiarare `getRelatedResource()` e `getModelClass()`.

## Output

`class-string<XotBaseResource>|null`.

## Invarianti

- `FIL-RELRES-INV-1`: se la pagina dichiara `getRelatedResource()` non nullo, quel valore ha la precedenza sulla convenzione (righe 42-47). Test: Nessun test dedicato.
- `FIL-RELRES-INV-2`: senza dichiarazione, la Resource è dedotta come `Modules\{Modulo}\Filament\Resources\{Modello}Resource`; è restituita solo se esiste ed estende `XotBaseResource` (righe 56-63). Test: Nessun test dedicato.
- `FIL-RELRES-INV-3`: pagina 

### `contracts/get-resource-class-name-by-model-class-action.md` — GetResourceClassNameByModelClassAction


# GetResourceClassNameByModelClassAction

Restituisce la Resource Filament registrata nel pannello corrente per un modello.

Codice: `app/Actions/Filament/GetResourceClassNameByModelClassAction.php:25-53`.

## Input

- `string $modelClass`: deve estendere `Model`.

## Output

`class-string<XotBaseResource>`.

## Invarianti

- `FIL-RESCLASS-INV-1`: il modello deve estendere `Model` (riga 35). Test: Nessun test dedicato.
- `FIL-RESCLASS-INV-2`: se il pannello corrente non ha Resource per il modello lancia `LogicException` (righe 39-46). Test: Nessun test dedicato.
- `FIL-RESCLASS-INV-3`: la Resource trovata deve estendere `XotBaseResource` (riga 49). Test: Nessun test dedicato.

### `contracts/get-route-method-action.md` — GetRouteMethodAction


# GetRouteMethodAction

Restituisce i metodi HTTP per una definizione di route dinamica. Codice: `app/Actions/Route/GetRouteMethodAction.php`.

## Input

- `array $v`: definizione; può contenere `method`.
- `?string $namespace`: non usato.

## Output

- `array<string>`: `Arr::wrap($v['method'])` se presente; altrimenti `['get', 'post']`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-METHOD-INV-1` | Con `method` impostato restituisce quel valore in array. | `tests/Unit/Actions/Route/GetRouteMethodActionTest.php` (riferisce la classe) |
| `ROUTE-METHOD-INV-2` | Senza `method` restituisce `['get', 'post']`. | `tests/Unit/Actions/Route/GetRouteMethodActionTest.php` (riferisce la classe) |

### `contracts/get-route-parameters-action.md` — GetRouteParametersAction


# GetRouteParametersAction

Restituisce i parametri della route corrente come array associativo. Codice: `app/Actions/Route/GetRouteParametersAction.php`.

## Input

- Nessuno.

## Output

- `array`: parametri della route con chiavi stringa; array vuoto in console o senza route corrente.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-PARAMS-INV-1` | In console il risultato è `[]`. | Test: nessuno |
| `ROUTE-PARAMS-INV-2` | Senza route corrente il risultato è `[]`. | Test: nessuno |


### `contracts/get-schema-manager-by-model-class-action.md` — GetSchemaManagerByModelClassAction


# GetSchemaManagerByModelClassAction

Ottiene lo schema manager Doctrine per la connessione di un modello. Codice: `app/Actions/Model/GetSchemaManagerByModelClassAction.php`.

## Input

- `string $modelClass`: FQCN di un modello Eloquent (istanziato con `app()`).

## Output

- `AbstractSchemaManager` di Doctrine.

## Invarianti

- `GET-SCHEMA-MANAGER-INV-1` — La classe deve essere un Eloquent `Model`. Prova: `execute()`. Test: nessuno.
- `GET-SCHEMA-MANAGER-INV-2` — Se la connessione non espone `getDoctrineSchemaManager`, lancia `RuntimeException`. Prova: `execute()`. Test: nessuno.

## Effetti collaterali


### `contracts/get-sicure-array-by-model-action.md` — GetSicureArrayByModelAction


# GetSicureArrayByModelAction

Converte un modello in array tollerando valori enum non validi. Codice: `app/Actions/Model/GetSicureArrayByModelAction.php`.

## Input

- `Model $model`.

## Output

- `array<string, mixed>`: `attributesToArray()` se non fallisce, altrimenti gli attributi letti uno per uno.

## Invarianti

- `GET-SICURE-ARRAY-INV-1` — Primo tentativo: `attributesToArray()`. Se lancia `ValueError` o `Error`, si passa al fallback. Prova: `execute()`. Test: nessuno.
- `GET-SICURE-ARRAY-INV-2` — Nel fallback, un attributo che lancia `ValueError` viene omesso dal risultato, senza log. Prova: `execute()`. Test: nessuno.

## Effetti collaterali


### `contracts/get-sidebar-state-script-action.md` — GetSidebarStateScriptAction


# GetSidebarStateScriptAction

Restituisce lo snippet JavaScript che inizializza lo stato dei gruppi della sidebar Filament nel localStorage.

Codice: `app/Actions/Filament/GetSidebarStateScriptAction.php:18-40`.

## Input

- Nessuno.

## Output

`string`: blocco `<script>`.

## Invarianti

- `FIL-SIDEBAR-INV-1`: lo script scrive `[]` nella chiave `filament:sidebar:collapsed_groups` solo se manca o vale `null` (righe 28-31); le preferenze salvate non sono toccate. Test: Nessun test dedicato.
- `FIL-SIDEBAR-INV-2`: un errore di accesso a localStorage è ignorato (righe 32-35). Test: Nessun test dedicato.


### `contracts/get-str-between-starts-with-action.md` — GetStrBetweenStartsWithAction


# GetStrBetweenStartsWithAction

Estrae da `$body` il blocco che inizia alla prima occorrenza di `$start` e si chiude quando il numero di `$open` eguaglia quello di `$close`. Codice: `app/Actions/String/GetStrBetweenStartsWithAction.php`.

## Input

- `string $body`: testo sorgente.
- `string $start`: marcatore iniziale (prima occorrenza).
- `string $open`, `string $close`: delimitatori da bilanciare.

## Output

- `string`: sottostringa da `$start` alla prima lunghezza in cui i conteggi di `$open` e `$close` coincidono.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `STR-BETWEEN-INV-1` | Se `$start` non compare in `$body` lancia `\Exception`. | `tests/Unit/Actions/String/GetStrBetweenStartsWithActionTest.php` (riferisce la classe) |

### `contracts/get-table-indexes-by-model-class-action.md` — GetTableIndexesByModelClassAction


# GetTableIndexesByModelClassAction

Elenca gli indici della tabella di un modello, via schema manager Doctrine. Codice: `app/Actions/Model/GetTableIndexesByModelClassAction.php`.

## Input

- `string $modelClass`: FQCN del modello.

## Output

- `array<Index>`: indici introspezionati sulla tabella.

## Invarianti

- `GET-TABLE-INDEXES-INV-1` — Il nome tabella non può essere vuoto; il messaggio nomina la classe. Prova: `execute()`. Test: nessuno.
- `GET-TABLE-INDEXES-INV-2` — L'introspezione avviene solo tramite `GetSchemaManagerByModelClassAction`. Prova: `execute()`. Test: nessuno.

## Effetti collaterali


### `contracts/get-trans-filename-action.md` — GetTransFilenameAction


# GetTransFilenameAction

Calcola il percorso assoluto del file di traduzione PHP per il locale corrente, dato un nome nel formato `modulo::file.chiave`.

Codice: `app/Actions/Trans/GetTransFilenameAction.php:11-30`.

## Input

- `string $filename`: formato `modulo::file.chiave`.

## Output

`string`: percorso con separatori di sistema, `{lang}/{file}.php` sotto la cartella lang del modulo.

## Invarianti

- `TRANS-FILE-INV-1`: `ns` è la parte prima di `::`; `file` è il testo tra `::` e il primo `.` (righe 16-17). Test: Nessun test dedicato.
- `TRANS-FILE-INV-2`: la cartella lang è quella del generatore di moduli; se la risoluzione lancia un errore usa `base_path('Modules/{ns}/lang')` (righe 19-25). Test: Nessun test dedicato.
- `TRANS-FILE-INV-3`: i separatori sono normalizzati; l'esiste

### `contracts/get-trans-key-action.md` — GetTransKeyAction


# GetTransKeyAction

Costruisce la chiave di traduzione `modulo::chiave` a partire da una classe, o dallo stack di chiamata se la classe non appartiene a un modulo. Codice: `app/Actions/GetTransKeyAction.php` (classe a riga 17, `execute()` a riga 20).

## Input

- `string $class = ''`: FQCN. Se vuoto, si usa il chiamante dallo stack.

## Output

- `string`: `modulo::chiave`, con modulo in minuscolo.

## Invarianti

- `GET-TRANS-KEY-INV-1` — Con classe di modulo `Modules\<M>\...`: modulo = segmento 1 in minuscolo; tipo = singolare del penultimo segmento; il suffisso del tipo è rimosso dal nome; poi snake. Test: `tests/Unit/Actions/GetTransKeyActionTest.php`.
- `GET-TRANS-KEY-INV-2` — Un prefisso verbale (`dashboard`, `list`, `get`, `manage`, `edit`, `view`, `create`) è rimosso, così come i

### `contracts/get-tree-options-by-model-class-action.md` — GetTreeOptionsByModelClassAction


# GetTreeOptionsByModelClassAction

Produce le opzioni per un select ad albero da un modello gerarchico. Codice: `app/Actions/Tree/GetTreeOptionsByModelClassAction.php` (classe a riga 19, `execute()` a riga 26). È usata anche da `Rating/app/Models/BaseRating.php`.

## Input

- `string $class`: FQCN di un modello con relazioni ricorsive (`HasRecursiveRelationshipsContract`).
- `Model|callable|null $_where`: non usato.

## Output

- `array<int|string, string>`: chiave = id, valore = etichetta; i figli hanno un prefisso `---` ripetuto per profondità.

## Invarianti

- `TREE-OPTIONS-INV-1` — Legge tutte le righe del modello e le converte in albero con `toTree()`. Test: nessuno.
- `TREE-OPTIONS-INV-2` — Le radici hanno la sola etichetta; i figli hanno `---` per profondità più l'etichetta. Test

### `contracts/get-views-siblings-and-self-action.md` — GetViewsSiblingsAndSelfAction


# GetViewsSiblingsAndSelfAction

Elenca le viste `.blade.php` che stanno nella stessa cartella della vista indicata, inclusa la vista stessa. Codice: `app/Actions/View/GetViewsSiblingsAndSelfAction.php:14-41`.

## Input

- `string $view`: nome vista (`execute`, riga 23).

## Output

- `array<string,string>`: nome senza estensione => nome senza estensione (chiave e valore uguali) (righe 29-39).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `VIEW-SIBLINGS-INV-1` | La cartella è quella del file risolto da `View\GetViewPathAction`. | righe 25-27 | Test: nessuno |
| `VIEW-SIBLINGS-INV-2` | Sono considerati solo i file che terminano con `.blade.php`; la scansione non è ricorsiva. | righe 28-37 | Test: nessuno |
| `VIEW-SIBLINGS-INV-3` | La vista stessa 

### `contracts/get-year-filter.md` — GetYearFilter


# GetYearFilter

Costruisce un `SelectFilter` Filament con le opzioni di anno da un valore iniziale a uno finale, inclusi.

Codice: `app/Actions/Filament/Filter/GetYearFilter.php:10-27`.

## Input

- `string $fieldName`.
- `int $from`, `int $to`.

## Output

`Filament\Tables\Filters\SelectFilter`.

## Invarianti

- `FIL-YEAR-INV-1`: le opzioni sono gli anni da `$from` a `$to` inclusi, chiave e valore stringa (righe 20-24). Test: Nessun test dedicato.
- `FIL-YEAR-INV-2`: con `$from` maggiore di `$to` le opzioni sono vuote, senza errore (riga 20). Test: Nessun test dedicato.

### `contracts/get-year-options-action.md` — GetYearOptionsAction


# GetYearOptionsAction

Restituisce le opzioni anno per un filtro o select condiviso, secondo il modulo a cui appartiene la classe chiamante. Codice: `app/Actions/Config/GetYearOptionsAction.php:17-39`.

## Input

- `string $class`: classe da cui risolvere la configurazione del modulo (`execute`, riga 25).
- `list<int> $fallback`: elenco storico del componente (riga 25).

## Output

- `array<int, string>`: anno => etichetta, dal più recente (righe 27-38).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `CONFIG-ANNI-INV-1` | Se la `ConfigData` del modulo implementa `YearsConfigContract`, ritorna `getAnniOptions()` di quella. | righe 27-30 | `tests/Unit/Actions/Config/ResolveModuleConfigDataActionTest.php:29` |
| `CONFIG-ANNI-INV-2` | Altrimenti ritor

### `contracts/google-translate-action.md` — GoogleTranslateAction


# GoogleTranslateAction

Provider di traduzione Google: implementazione stub che restituisce sempre stringa vuota.

Codice: `app/Actions/Translation/GoogleTranslateAction.php:7-12`.

## Input

- `string $text`, `string $from`, `string $to`: ignorati.

## Output

`string`: sempre `''`.

## Invarianti

- `TRANS-GOOG-INV-1`: ritorna sempre stringa vuota, qualunque input (riga 11). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/guess-morph-pivot-action.md` — GuessMorphPivotAction


# GuessMorphPivotAction

Individua e istanzia la classe pivot morph per una relazione, con nome `{Related}Morph`. Codice: `app/Actions/ModelClass/GuessMorphPivotAction.php`.

## Input

- `string $related`: FQCN del modello correlato.
- `string $class`: FQCN del modello che dichiara la relazione.

## Output

- `MorphPivot`: istanza della classe pivot trovata.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-MORPH-PIVOT-INV-1` | Il nome cercato è `class_basename($related).'Morph'`. | Test: nessuno |
| `MODEL-MORPH-PIVOT-INV-2` | Il risultato è sempre un `MorphPivot`, altrimenti lancia. | Test: nessuno |

### `contracts/guess-pivot-action.md` — GuessPivotAction


# GuessPivotAction

Individua e istanzia la classe pivot di una relazione many-to-many, con nome formato dai basename dei due modelli in ordine alfabetico. Codice: `app/Actions/ModelClass/GuessPivotAction.php`.

## Input

- `string $related`: FQCN del modello correlato.
- `string $class`: FQCN del modello che dichiara la relazione.

## Output

- `Pivot`: istanza della classe pivot trovata.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-PIVOT-INV-1` | Il nome è la concatenazione dei due basename ordinati con `sort()`. | Test: nessuno |
| `MODEL-PIVOT-INV-2` | Il risultato è sempre un `Pivot`, altrimenti lancia. | Test: nessuno |

### `contracts/guess-pivot-full-class-action.md` — GuessPivotFullClassAction


# GuessPivotFullClassAction

Cerca il FQCN di una classe pivot nel namespace del modello dichiarante, poi in quello del correlato, poi risalendo le classi genitrici. Codice: `app/Actions/ModelClass/GuessPivotFullClassAction.php`.

## Input

- `string $pivot_name`: nome base del pivot.
- `string $related`, `string $class`: FQCN dei modelli.

## Output

- `string`: FQCN candidato. Può non esistere se nessun candidato è trovato.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-PIVOT-FQCN-INV-1` | Se esiste una classe nel namespace di `$class`, il risultato è quella. | Test: nessuno |
| `MODEL-PIVOT-FQCN-INV-2` | Altrimenti, se esiste nel namespace di `$related`, il risultato è quella. | Test: nessuno |

### `contracts/handle-artisan-act-request-action.md` — HandleArtisanActRequestAction


# HandleArtisanActRequestAction

Entrypoint unico del parametro legacy `act` (ex `ArtisanService::act()`). Traduce un `ArtisanActEnum` in una o più azioni artisan. Codice: `app/Actions/Artisan/HandleArtisanActRequestAction.php:20-99`.

## Input

- `string $act`: valore dell'enum `ArtisanActEnum` (`execute`, riga 27).
- Dalla request: `module` (stringa, default `''`), letto con `Request::input` (riga 34).

## Output

- `string`: output testuale dell'azione (`RunArtisanCommandAction`), o testo dei sotto-Action. Stringa vuota se `act` non è un valore dell'enum (riga 31).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARTISAN-ACT-INV-1` | Un `act` non presente nell'enum restituisce `''` senza eseguire nulla. | righe 29-32 | `tests/Unit/Actions/Artisan

### `contracts/has-column-action.md` — HasColumnAction


# HasColumnAction

Verifica se la tabella del modello ha una colonna, leggendo lo schema a ogni chiamata. Codice: `app/Actions/Model/HasColumnAction.php`.

## Input

- `Model $model`: il modello (connessione e tabella).
- `string $column`: nome colonna.

## Output

- `bool`.

## Invarianti

- `HAS-COLUMN-INV-1` — Il risultato è `hasColumn(tabella, colonna)` sulla connessione del modello (`null` = connessione di default). Prova: `execute()`. Test: `tests/Unit/Actions/Model/HasColumnActionTest.php`.

## Effetti collaterali


### `contracts/html-action.md` — HtmlAction


# HtmlAction

Converte HTML in PDF con Html2Pdf, o restituisce l'HTML in modalità debug. Codice: `app/Actions/HtmlAction.php` (classe a riga 17, `toPdf()` statico).

## Input

- `string $html`.
- `string $out = 'show'`: `content_PDF`, `file` o altro (default: invio al browser).
- `string $pdforientation = 'L'`.
- `string $filename = ''`: se vuoto usa `storage/app/test.pdf` (disco `local`).

## Output

- `string`: il PDF (`content_PDF`), il percorso (`file`), il risultato di `Output()` (default), oppure l'HTML se il parametro `debug` è attivo.

## Invarianti

- `HTML-ACTION-INV-1` — Con il parametro di request `debug` valorizzato, il risultato è `$html` e nessun PDF è generato. Test: nessuno.
- `HTML-ACTION-INV-2` — `content_PDF` restituisce i byte; `file` scrive `$filename` e lo restituis

### `contracts/html-to-pdf-action.md` — HtmlToPdfAction


# HtmlToPdfAction

Converte HTML in PDF con Html2Pdf, con tre modalità di output selezionate dal parametro `$out`.

Codice: `app/Actions/Html/HtmlToPdfAction.php:21-61`.

## Input

- `string $html`: contenuto da convertire.
- `string $out`: `show` (default), `file`, `content_PDF`.
- `string $pdforientation`: default `L`.
- `string $filename`: default `Storage::disk('local')->path('test.pdf')`.

## Output

`string`: HTML (se `debug`), binario PDF (`content_PDF`), percorso (`file`) o output di `Html2Pdf::Output()` (altri valori).

## Invarianti


### `contracts/import-button.md` — ImportButton


# ImportButton

Bottone Filament per l'import XLS. È visibile, ma l'azione non è implementata.

Codice: `app/Actions/Filament/Actions/ImportButton.php:10-21`.

## Input

- Nessuno.

## Output

`Filament\Actions\Action` con nome `import`.

## Invarianti

- `FIL-IMPBTN-INV-1`: al click lancia sempre `LogicException` "ImportButton action not implemented" (riga 20). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/import-csv-action.md` — ImportCsvAction


# ImportCsvAction

Importa un file CSV in una tabella con `LOAD DATA LOCAL INFILE`. Codice: `app/Actions/Import/ImportCsvAction.php` (classe a riga 23, `execute()` a riga 33). Usata da `Sigma/app/Filament/Pages/ImportCsv.php` e `SqlUpload.php`.

## Input

- `string $disk`: disco di storage.
- `string $filename`: file nel disco.
- `string $db`: nome del database, usato nel SQL.
- `string $tbl`: nome della tabella, usato nel SQL.

## Output

- `void`.

## Invarianti

- `IMPORT-CSV-INV-1` — Il file deve esistere nel disco. Test: nessuno.
- `IMPORT-CSV-INV-2` — Le colonne sono quelle della tabella, escluso `id`; le colonne `decimal` sono lette in variabile e convertite con `REPLACE(',', '.')`. Test: nessuno.

### `contracts/is-admin-route-action.md` — IsAdminRouteAction


# IsAdminRouteAction

Stabilisce se la richiesta corrente è una rotta di amministrazione. Codice: `app/Actions/Route/IsAdminRouteAction.php`.

## Input

- `array $params`: `in_admin` opzionale.

## Output

- `bool`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `ROUTE-ADMIN-INV-1` | Se `in_admin` è impostato, il risultato è `(bool)` di quel valore e l'URL non conta. | `tests/Unit/Actions/Route/RouteActionsTest.php` (riferisce la classe) |
| `ROUTE-ADMIN-INV-2` | Senza parametro, il primo segmento URL `admin` → `true`. | `tests/Unit/XotExecuteCoverage50Test.php` (riferisce la classe) |
| `ROUTE-ADMIN-INV-3` | Con primo segmento `livewire` è `true` solo se `session('in_admin')` è `true`. | `tests/Unit/Actions/Route/RouteActionsTest.php` (riferisce la classe) |

### `contracts/is-theme-action.md` — IsThemeAction


# IsThemeAction

Dice se il tema passato è quello attivo. Codice: `app/Actions/Theme/IsThemeAction.php`.

## Input

- `string $theme`: nome del tema da confrontare.

## Output

- `bool`: `true` se `$theme` è identico (confronto stretto `===`, case-sensitive) al tema restituito da `GetThemeAction`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `THEME-IS-INV-1` | Il risultato è `true` se e solo se `$theme === GetThemeAction::execute()`. | `tests/Unit/Actions/Theme/ThemeActionsTest.php` (riferisce la classe) |
| `THEME-IS-INV-2` | Se la config non contiene un tema valido, il confronto avviene con `'default'`. | Test: nessuno |


### `contracts/is-valid-url-action.md` — IsValidUrlAction


# IsValidUrlAction

Verifica sintatticamente una stringa come URL con `filter_var`.

Codice: `app/Actions/Url/IsValidUrlAction.php:12-20`.

## Input

- `string $url`.

## Output

`bool`: `true` se `filter_var(..., FILTER_VALIDATE_URL)` non è `false`.

## Invarianti

- `URL-VALID-INV-1`: il risultato è `true` solo quando `filter_var` accetta la stringa; nessuna normalizzazione (riga 18). Test: tests/Unit/Actions/Url/IsValidUrlActionTest.php:10 e :17.

## Effetti collaterali

### `contracts/list-main-module-candidates-action.md` — ListMainModuleCandidatesAction


# ListMainModuleCandidatesAction

Elenca i moduli abilitati che possono essere il modulo principale, cioè quelli con un pannello Filament. Codice: `app/Actions/ListMainModuleCandidatesAction.php` (classe a riga 20, `execute()` a riga 27).

## Input

- Nessuno.

## Output

- `array<string, string>`: nome => nome, ordinato per chiave.

## Invarianti

- `MAIN-MODULE-CANDIDATES-INV-1` — Solo moduli abilitati (`Module::allEnabled()`). Test: `tests/Unit/Datas/XotConfigDataTest.php` (menzione).
- `MAIN-MODULE-CANDIDATES-INV-2` — Un modulo è candidato solo se esiste il file `app/Providers/Filament/AdminPanelProvider.php`. Test: come sopra.
- `MAIN-MODULE-CANDIDATES-INV-3` — Il risultato è ordinato per nome. Test: come sopra.

## Effetti collaterali

### `contracts/list-supported-locales-action.md` — ListSupportedLocalesAction


# ListSupportedLocalesAction

Elenca le lingue supportate con il nome nativo. Codice: `app/Actions/ListSupportedLocalesAction.php` (classe a riga 17, `execute()` a riga 22).

## Input

- Nessuno.

## Output

- `array<string, string>`: codice => nome nativo.

## Invarianti

- `SUPPORTED-LOCALES-INV-1` — Le lingue sono quelle di `LaravelLocalization::getSupportedLocales()`. Test: `tests/Unit/Datas/XotConfigDataTest.php` (menzione).
- `SUPPORTED-LOCALES-INV-2` — Se manca `native`, il codice è usato come nome. Test: come sopra.

## Effetti collaterali


### `contracts/make-pdf-spatie-test-action.md` — MakePdfSpatieTestAction


# MakePdfSpatieTestAction

Costruisce una risposta di download PDF di prova con `spatie/laravel-pdf` (Browsershot) da una vista di test.

Codice: `app/Actions/Pdf/MakePdfSpatieTestAction.php:14-89`.

## Input

- `array $data`: payload della vista.
- `string $filename` (default `spatie-pdf-test.pdf`).
- `string $view` (default `xot::pdf.spatie-test`).

## Output

`StreamedResponse` con `Content-Type: application/pdf` e `Content-Disposition: attachment`.

## Invarianti

- `PDF-SPATIE-INV-1`: se la facciata `Spatie\LaravelPdf\Facades\Pdf` non esiste lancia `RuntimeException` (righe 47-50). Test: Nessun test dedicato.

### `contracts/measure-action.md` — MeasureAction


# MeasureAction

Esegue una closure, misura tempo e memoria, e mostra il risultato come notifica. Codice: `app/Actions/Debug/MeasureAction.php` (classe a riga 17, `execute()` a riga 24).

## Input

- `Closure $closure`: codice da eseguire.
- `string $label`: etichetta opzionale.

## Output

- `mixed`: il risultato della closure.

## Invarianti

- `MEASURE-INV-1` — La closure è eseguita una sola volta e il suo risultato è restituito invariato. Test: `tests/Unit/Actions/Debug/MeasureActionTest.php`.
- `MEASURE-INV-2` — Dopo l'esecuzione è inviata una notifica persistente con tempo (ms) e memoria (KB). Test: come sopra.
- `MEASURE-INV-3` — Se la closure lancia, la notifica non è inviata e l'eccezione si propaga. Test: non verificato.


### `contracts/model-class-copy-from-last-year-action.md` — CopyFromLastYearAction


# CopyFromLastYearAction

Copia i record dell'anno precedente in quello corrente, cambiando il campo anno. Codice: `app/Actions/ModelClass/CopyFromLastYearAction.php`.

Nome duplicato: esiste anche `app/Actions/Filament/Actions/CopyFromLastYearAction.php`. Per questo il contract porta il prefisso del sottopercorso.

## Input

- `string $modelClass`: FQCN di un modello Eloquent.
- `string $fieldName`: colonna dell'anno.
- `?string $year`: anno corrente (convertito con `(int)`).

## Output

- `void`.

## Invarianti

| ID | Regola | Test |

### `contracts/model-class-table-exists-by-model-class-actions.md` — TableExistsByModelClassActions


# TableExistsByModelClassActions

Dice se la tabella del modello esiste nel database; per i modelli Sushi risponde sempre `true`. Codice: `app/Actions/ModelClass/TableExistsByModelClassActions.php`.

Nome duplicato: esiste anche `app/Actions/Model/TableExistsByModelClassActions.php`. Per questo il contract porta il prefisso del sottopercorso. Non è un `QueueableAction`.

## Input

- `string $modelClass`: FQCN del modello.

## Output

- `bool`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-TABLE-INV-1` | Classe inesistente → `false`. | `tests/Unit/HasXotTableTest.php` (riferisce la classe) |

### `contracts/model-get-trans-key-by-model-class-action.md` — GetTransKeyByModelClassAction


# GetTransKeyByModelClassAction

Costruisce la chiave di traduzione `modulo::chiave-kebab` da un FQCN di modello. Codice: `app/Actions/Model/GetTransKeyByModelClassAction.php`.

## Input

- `string $modelClass`: FQCN nella forma `Modules\<Mod>\Models\<...>\<Nome>`.

## Output

- `string`: per esempio `user::user-profile`.

## Invarianti

- `GET-TRANS-KEY-MODEL-INV-1` — Il modulo è il segmento tra `Modules\` e `\Models`, in minuscolo. Prova: `execute()`. Test: nessuno.
- `GET-TRANS-KEY-MODEL-INV-2` — La parte dopo `\Models\` è convertita in kebab (sottocartelle incluse, con `\` nel nome). Prova: `execute()`. Test: nessuno.

## Effetti collaterali


### `contracts/model-has-column-action.md` — ModelHasColumnAction


# ModelHasColumnAction

Dice se la tabella di un modello ha una colonna, con cache statica per processo. Codice: `app/Actions/Model/ModelHasColumnAction.php`.

## Input

- `Model|string|null $model`: istanza, FQCN o `null`.
- `string $column`: nome colonna.

## Output

- `bool`.

## Invarianti

- `MODEL-HAS-COLUMN-INV-1` — `null` o un valore che non è un `Model` (anche per FQCN non Eloquent) danno `false`, senza eccezione. Prova: `execute()`. Test: `tests/Unit/Actions/ModelHasColumnActionTest.php`.
- `MODEL-HAS-COLUMN-INV-2` — La chiave di cache è `connessione.tabella.colonna`; il risultato è memorizzato alla prima lettura e riusato per tutta la vita del processo. Prova: `execute()`. Test: `tests/Unit/Actions/ModelHasColumnActionTest.php`.
- `MODEL-HAS-COLUMN-INV-3` — Con una stringa FQCN

### `contracts/model-table-exists-by-model-class-actions.md` — TableExistsByModelClassActions


# TableExistsByModelClassActions

Dice se esiste la tabella di un modello. I modelli Sushi sono considerati sempre con tabella. Codice: `app/Actions/Model/TableExistsByModelClassActions.php` (classe a riga 15, `execute()` a riga 13). Il nome della classe termina con `Actions` (plurale): è l'identificatore reale, da non correggere in questo passaggio.

## Input

- `string $modelClass`: FQCN.

## Output

- `bool`.

## Invarianti

- `TABLE-EXISTS-INV-1` — Classe inesistente: `false`. Test: nessuno diretto.
- `TABLE-EXISTS-INV-2` — Modelli che usano `Sushi\Sushi` o hanno `sushiRows()`: `true` senza interrogare il database. Test: nessuno diretto.
- `TABLE-EXISTS-INV-3` — Negli altri casi: `hasTable()` sulla connessione del modello. Test: `tests/Unit/HasXotTableTest.php` (menzione).

## Effetti

### `contracts/module-action.md` — ModuleAction


# ModuleAction

Oggetto con nome di modulo mutabile, singleton, che elenca i modelli di un modulo. Codice: `app/Actions/ModuleAction.php` (classe a riga 17, `getModels()`; `execute()` vuoto a riga 95).

## Input

- Nome del modulo impostato con `setName()` o `__construct()`.

## Output

- `getModels()`: `array<string, class-string>`.

## Invarianti

- `MODULE-ACTION-INV-1` — Modulo inesistente: `[]`. Test: nessuno.
- `MODULE-ACTION-INV-2` — `getModels()` legge `<percorso modulo>/Models`, non `app/Models`. Test: nessuno.
- `MODULE-ACTION-INV-3` — Le classi astratte sono escluse; gli errori di reflection sono ingoiati. Test: nessuno.

## Effetti collaterali

### `contracts/my-memory-translate-action.md` — MyMemoryTranslateAction


# MyMemoryTranslateAction

Provider di traduzione MyMemory: implementazione stub che restituisce sempre stringa vuota.

Codice: `app/Actions/Translation/MyMemoryTranslateAction.php:7-12`.

## Input

- `string $text`, `string $from`, `string $to`: ignorati.

## Output

`string`: sempre `''`.

## Invarianti

- `TRANS-MYM-INV-1`: ritorna sempre stringa vuota, qualunque input (riga 11). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/my-sql-adapter.md` — MySqlAdapter


# MySqlAdapter

Adapter MySQL per il raggruppamento temporale: produce `date_format(colonna, formato)`.

Codice: `app/Actions/Trend/Adapters/MySqlAdapter.php:10-26`.

## Input

- `string $column`: interpolata senza escaping.
- `string $interval`: minute, hour, day, month, year.

## Output

`string`: `date_format(colonna, 'formato')`.

## Invarianti

- `TREND-MYSQL-INV-1`: il formato dipende dall'intervallo (righe 15-20); un intervallo non supportato lancia `Error` (riga 21). Test: Nessun test dedicato.


### `contracts/my-sql-format-action.md` — MySqlFormatAction


# MySqlFormatAction

Formato data MySQL per il trend, come `Trend\Adapters\MySqlAdapter` ma con `InvalidArgumentException`.

Codice: `app/Actions/Trend/Format/MySqlFormatAction.php:7-23`.

## Input

- `string $column`, `string $interval`.

## Output

`string`: `date_format(colonna, 'formato')`.

## Invarianti

- `TREND-FMT-MYSQL-INV-1`: formato per intervallo come `MySqlAdapter`; intervallo non supportato lancia `InvalidArgumentException` (righe 18-19). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/normalize-driver-name-action.md` — NormalizeDriverNameAction


# NormalizeDriverNameAction

Riduce il nome di un driver a soli caratteri `[a-z0-9]` in minuscolo. Codice: `app/Actions/String/NormalizeDriverNameAction.php`.

## Input

- `string $driver`: nome grezzo del driver (es. `360dialog`, `Mail-Gun`).

## Output

- `string`: solo caratteri `a-z` e `0-9`, in minuscolo.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `STR-DRIVER-INV-1` | Il risultato contiene solo caratteri `[a-z0-9]`. | `tests/Unit/Actions/String/NormalizeDriverNameActionTest.php` (riferisce la classe) |
| `STR-DRIVER-INV-2` | Il risultato è sempre in minuscolo. | `tests/Unit/Actions/String/NormalizeDriverNameActionTest.php` (riferisce la classe) |


### `contracts/pa-design-colors-action.md` — PaDesignColorsAction


# PaDesignColorsAction

Espone i colori del design system PA e la palette Filament corrispondente. Codice: `app/Actions/PaDesignColorsAction.php` (classe a riga 21, `execute()` a riga 30).

## Input

- Nessuno.

## Output

- `execute()`: array di stringhe (primary, institutional_blue, danger, gray, info, success, warning).
- `filamentPalette()`: array di oggetti `Color` Filament.

## Invarianti

- `PA-COLORS-INV-1` — I colori primari e blu istituzionale vengono da `PaDesignColorEnum`. Test: `tests/Unit/MetatagDataTest.php` (menzione).
- `PA-COLORS-INV-2` — La palette Filament usa `Color::hex` per primario e blu, e i colori Filament nominati per gli altri. Test: come sopra.

## Effetti collaterali

### `contracts/panel-module-action.md` — PanelModuleAction


# PanelModuleAction

Legge la configurazione del modulo nwidart a cui appartiene un pannello Filament, con helper statici.

Codice: `app/Actions/Filament/PanelModuleAction.php:20-102`.

## Input

- `Panel $panel`: l'id del pannello è `{modulo}::{...}`.

## Output

`execute` e `config`: `array<string, mixed>`. `moduleName`: `string`. `module`: modulo nwidart. `navigationLabel`, `navigationIcon`: `string`. `navigationSort`: `int`.

## Invarianti

- `FIL-PANELMOD-INV-1`: il nome modulo è la parte dell'id del pannello prima di `::` ed è asserito non vuoto (righe 34-35). Test: Nessun test dedicato.
- `FIL-PANELMOD-INV-2`: etichetta e icona usano il default se la config manca o non è stringa: nome modulo e `heroicon-o-cube` (righe 80-95). Test: Nessun test dedicato.
- `FIL-PANELMOD-INV-3`: `nav

### `contracts/parse-print-page-string-action.md` — ParsePrintPageStringAction


# ParsePrintPageStringAction

Converte una stringa di pagine come `1-4,6,7` in un elenco di numeri. Codice: `app/Actions/ParsePrintPageStringAction.php` (classe a riga 20, `execute()` a riga 28, statico).

## Input

- `string $str`: intervalli e numeri separati da virgola.

## Output

- `array<int>`: tutte le pagine, intervalli espansi.

## Invarianti

- `PARSE-PAGES-INV-1` — `"1-4,6,7,8,11-14"` produce `[1,2,3,4,6,7,8,11,12,13,14]`. Test: `tests/Unit/Actions/Parse/ParsePrintPageStringActionTest.php`.
- `PARSE-PAGES-INV-2` — Nessun numero trovato: `InvalidArgumentException`. Test: come sopra.
- `PARSE-PAGES-INV-3` — Intervallo con fine minore dell'inizio: `Assert` fallisce in `fromTo`. Test: come sopra.

## Effetti collaterali

### `contracts/pdf-engine-enum.md` — PdfEngineEnum


# PdfEngineEnum

Enum stub con il solo engine `SPIPU`, duplicato dell'enum `Modules\Xot\Enums\PdfEngineEnum`. Non è una Action.

Codice: `app/Actions/Pdf/PdfEngineEnum.php:12-19`.

## Input

- Nessuno (enum).

## Output

Valori: `SPIPU = 'spipu'`.

## Invarianti

- `PDF-ENUM-INV-1`: il valore unico è `spipu`; il commento dichiara lo stub temporaneo (righe 9-18). Test: tests/Unit/Actions/Pdf/PdfActionsTest.php, tests/Unit/XotHundredPercentCoverageTest.php (menzione).

## Effetti collaterali

### `contracts/pdf-pdf-by-html-action.md` — PdfByHtmlAction


# PdfByHtmlAction

Converte HTML in PDF tramite `PdfData` e restituisce download o percorso. Namespace `Pdf` (duplicato di `Export\PdfByHtmlAction`).

Codice: `app/Actions/Pdf/PdfByHtmlAction.php:11-54`.

## Input

- `string $html`.
- `string $filename` (default `my_doc.pdf`), `string $disk` (default `cache`), `string $out` (default `download`), `string $orientation` (default `P`).
- `PdfEngineEnum $engine` (default SPIPU): enum `Modules\Xot\Actions\Pdf\PdfEngineEnum`.

## Output

`string|BinaryFileResponse`: download (`download`), percorso (altri valori, incluso `content`).

## Invarianti

- `PDF-PDFHTML-INV-1`: la generazione è delegata a `PdfData::fromHtml` (righe 35-45); `download` restituisce `BinaryFileResponse`, gli altri valori il percorso (righe 48-52). Test: tests/Unit/Actions/P

### `contracts/pgsql-adapter.md` — PgsqlAdapter


# PgsqlAdapter

Adapter PostgreSQL per il raggruppamento temporale: produce `to_char(colonna, formato)`.

Codice: `app/Actions/Trend/Adapters/PgsqlAdapter.php:10-26`.

## Input

- `string $column`: interpolata senza escaping.
- `string $interval`: minute, hour, day, month, year.

## Output

`string`: `to_char(colonna, 'formato')`.

## Invarianti

- `TREND-PGSQL-INV-1`: il formato dipende dall'intervallo (righe 15-20); un intervallo non supportato lancia `Error` (riga 21). Test: Nessun test dedicato.


### `contracts/pgsql-format-action.md` — PgsqlFormatAction


# PgsqlFormatAction

Formato data PostgreSQL per il trend, come `Trend\Adapters\PgsqlAdapter` ma con `InvalidArgumentException`.

Codice: `app/Actions/Trend/Format/PgsqlFormatAction.php:7-23`.

## Input

- `string $column`, `string $interval`.

## Output

`string`: `to_char(colonna, 'formato')`.

## Invarianti

- `TREND-FMT-PGSQL-INV-1`: formato per intervallo come `PgsqlAdapter`; intervallo non supportato lancia `InvalidArgumentException` (righe 18-19). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/plain-text-from-filament-value-action.md` — PlainTextFromFilamentValueAction


# PlainTextFromFilamentValueAction

Converte un valore Filament eterogeneo (Htmlable, enum `HasLabel`, scalare) in testo semplice.

Codice: `app/Actions/Filament/PlainTextFromFilamentValueAction.php:14-55`.

## Input

- `mixed $value`.
- `string|int|float|bool|Stringable|null $fallback`: usato se il valore non è testuale.

## Output

`string`.

## Invarianti

- `FIL-PLAIN-INV-1`: un `Htmlable` diventa testo con `strip_tags` (righe 24-26). Test: Nessun test dedicato.
- `FIL-PLAIN-INV-2`: un `HasLabel` è convertito tramite `getLabel()` ricorsivamente (righe 36-37). Test: Nessun test dedicato.

### `contracts/register-blade-components-action.md` — RegisterBladeComponentsAction


# RegisterBladeComponentsAction

Registra nel compilatore Blade i componenti trovati sotto un percorso, con namespace e prefisso.

Codice: `app/Actions/Blade/RegisterBladeComponentsAction.php:16-30`.

## Input

- `string $path`: cartella da scandire.
- `string $namespace`: namespace base; all'interno si aggiunge `\View\Components`.
- `string $prefix`: prefisso dei tag (default stringa vuota).

## Output

`void`.

## Invarianti

- `BLADE-REG-INV-1`: se `GetComponentsAction` non restituisce elementi, non registra nulla e rientra (riga 20-22). Test: tests/Unit/Actions/Blade/RegisterBladeComponentsActionTest.php:42.

### `contracts/register-dynamic-routes-action.md` — RegisterDynamicRoutesAction


# RegisterDynamicRoutesAction

Registra nel router le route descritte da un array di definizioni: risorsa, azioni extra e sotto-definizioni annidate. Codice: `app/Actions/Route/RegisterDynamicRoutesAction.php`.

## Input

- `array $array`: lista non vuota di definizioni. Chiavi usate: `name` (obbligatoria se mancano `prefix`/`controller`), `prefix`, `as`, `namespace`, `controller`, `only`, `param_name`, `acts` (lista con `name`, `act`, `method`), `subs` (lista ricorsiva).
- `?string $namespace`: non usato.
- `?string $namespaceStart`: namespace radice dei controller; se passato, sostituisce quello della prima chiamata sull'istanza.
- `?string $curr`: namespace corrente per le azioni extra.

## Output

- `void`. Effetto: route registrate nel router.

## Invarianti

| ID | Regola | Test |
|

### `contracts/register-runtime-psr4-namespaces-action.md` — RegisterRuntimePsr4NamespacesAction


# RegisterRuntimePsr4NamespacesAction

Registra a runtime i namespace PSR-4 di temi e seeders che restano fuori da `composer.json`.

Codice: `app/Actions/Composer/RegisterRuntimePsr4NamespacesAction.php:15-44`.

## Input

- `ClassLoader $loader` (solo per `execute`): loader Composer su cui registrare.
- Nessun input per `namespaces()`, che è statica e legge `base_path()`.

## Output

`execute`: `void`. `namespaces()`: `array<string, string|list<string>>` con cinque prefissi fissi.

## Invarianti

- `COMPOSER-PSR4-INV-1`: `namespaces()` restituisce sempre la stessa mappa fissa di cinque prefissi, con percorsi derivati da `base_path()` (righe 20-31). Test: nessun test comportamentale; citato solo in tests/Arch/scope.php.
- `COMPOSER-PSR4-INV-2`: `execute` registra con `addPsr4` solo i perco

### `contracts/relation-action.md` — RelationAction


# RelationAction

Dispatcher: per ogni relazione trovata nei dati, chiama la Action `Model/Update/<TipoRelazione>Action`. Codice: `app/Actions/Model/Update/RelationAction.php` (classe a riga 16, `execute()` a riga 21).

## Input

- `Model $model`: il padre.
- `array $data`: dati con eventuali oggetti `Relation`, filtrati da `FilterRelationsAction`.

## Output

- `void`.

## Invarianti

- `UPDATE-RELATION-INV-1` — Ogni relazione è passata alla Action con nome `<basename tipo>Action` nello stesso namespace. Test: indiretto (vedi `UpdateAction`).
- `UPDATE-RELATION-INV-2` — Se la Action non ha il metodo `execute`, la relazione è saltata senza errore. Test: nessuno.

## Effetti collaterali

### `contracts/render-context-navigation.md` — RenderContextNavigation


# RenderContextNavigation

Registra due render hook nella sidebar Filament con il nome del modulo e un link alla dashboard.

Codice: `app/Actions/Filament/RenderContextNavigation.php:11-42`.

## Input

- `string $module`: nome mostrato nell'intestazione della sidebar.
- `string $_context`: non usato.

## Output

`void`.

## Invarianti

- `FIL-CTXNAV-INV-1`: registra un hook `sidebar.start` e uno `sidebar.end` su `FilamentView` (righe 23-33). Test: Nessun test dedicato.
- `FIL-CTXNAV-INV-2`: il nome modulo è concatenato nel markup passato a `Blade::render` senza escaping (riga 25-26): input con sintassi Blade o HTML viene interpretato. Test: Nessun test dedicato.

### `contracts/resolve-module-config-data-action.md` — ResolveModuleConfigDataAction


# ResolveModuleConfigDataAction

Dalla classe di un modello, Resource o pagina di un modulo, risolve la sua `{Modulo}ConfigData` e ne restituisce un'istanza. Codice: `app/Actions/Config/ResolveModuleConfigDataAction.php:18-58`.

## Input

- `string $class`: FQCN di una classe di un modulo (`execute`, riga 22). Per `dataClassFor`: stesso input (riga 39).

## Output

- `?Data`: istanza di `{Modulo}ConfigData`, oppure `null` (righe 22-32).
- `dataClassFor()` (statico): `class-string<Data>|null`, il FQCN della ConfigData (righe 39-58).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `CONFIG-RESOLVE-INV-1` | Una classe che non inizia con `Modules\` non ha ConfigData: `null`. | righe 43-45 | `tests/Unit/Actions/Config/ResolveModuleConfigDataActionTest.php

### `contracts/resolve-shared-sqlite-path-action.md` — ResolveSharedSqlitePathAction


# ResolveSharedSqlitePathAction

Risolve il percorso del file SQLite condiviso dalla suite di test. Codice: `app/Actions/Testing/ResolveSharedSqlitePathAction.php` (classe a riga 20, `execute()` a riga 25).

## Input

- Nessuno. Legge `config('xot.testing.sqlite_file')` e la cartella `database/`.

## Output

- `string`: percorso assoluto.

## Invarianti

- `RESOLVE-SQLITE-INV-1` — Se la config è una stringa non vuota, il percorso è `database_path(config)`. Test: `tests/XotBaseTestCase.php` (menzione).
- `RESOLVE-SQLITE-INV-2` — Altrimenti, se in `database/` c'è esattamente un `*.sqlite`, si usa quello. Test: come sopra.
- `RESOLVE-SQLITE-INV-3` — Negli altri casi: `database/test_data.sqlite`, anche se il file non esiste. Test: come sopra.

## Effetti collaterali

### `contracts/run-artisan-command-action.md` — RunArtisanCommandAction


# RunArtisanCommandAction

Esegue un singolo comando artisan via facade e restituisce l'output avvolto in `<pre>`, oppure il messaggio dell'eccezione. Sostituisce `ArtisanService::exe()`. Codice: `app/Actions/Artisan/RunArtisanCommandAction.php:14-50`.

## Input

- `string $command`: nome del comando artisan (`execute`, riga 27).
- `array<string, bool|int|string|list<string>> $arguments`: argomenti del comando (riga 25).

## Output

- `string`: `[<pre>{output}</pre>]` in caso di successo, `[<pre>{messaggio}</pre>]` se è lanciata un'`Exception` (righe 34, 36).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARTISAN-RUN-INV-1` | Prima di eseguire, se la costante `STDIN` non è definita, la definisce con `php://stdin`. Accade una sola volta per process

### `contracts/safe-array-by-model-cast-action.md` — SafeArrayByModelCastAction


# SafeArrayByModelCastAction

Converte gli attributi di un modello in array, con fallback attributo per attributo se la conversione fallisce. Codice: `app/Actions/Cast/SafeArrayByModelCastAction.php`.

## Input

- `Model $model`: modello Eloquent.

## Output

- `array<string, mixed>`: `attributesToArray()` se non fallisce; altrimenti gli attributi leggibili uno per uno.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-MODEL-ARR-INV-1` | Se `attributesToArray()` riesce, il risultato è quell'array. | `tests/Unit/Actions/Cast/SafeArrayByModelCastActionTest.php` (riferisce la classe) |
| `CAST-MODEL-ARR-INV-2` | Se lancia `ValueError` o `Error`, gli attributi che falliscono vengono omessi e gli altri restano. | `tests/Unit/Actions/Cast/EloquentCastActionsTest.php` (fixture `Broken

### `contracts/safe-array-cast-action.md` — SafeArrayCastAction


# SafeArrayCastAction

Converte un valore `mixed` in array, con default per i casi non gestiti. Codice: `app/Actions/Cast/SafeArrayCastAction.php`.

## Input

- `mixed $value`: valore da convertire.
- `?array $default = []`: restituito per null e per i tipi non gestiti.

## Output

- `array`. Regole in ordine: array → chiavi normalizzate; null → default; oggetto con `toArray()` → il suo risultato se è array; `stdClass` → cast; oggetto con `__toArray()`; altri oggetti → proprietà pubbliche (`get_object_vars` dalla classe Action); scalare → `[valore]`; altro → default.
- Helper: `executeWithKeys` restituisce default se manca una chiave richiesta; `executeWithFilter` tiene solo le chiavi ammesse; `executeWithValueType` converte i valori con i cast scalari (`string`, `int`, `float`, `bool`); 

### `contracts/safe-attribute-cast-action.md` — SafeAttributeCastAction


# SafeAttributeCastAction

Legge gli attributi di un modello Eloquent con cast tipati e default. Codice: `app/Actions/Cast/SafeAttributeCastAction.php`.

## Input

- `Model $model`, `string $attribute` (non vuoto), e per i getter tipati il `$default`.
- `getTypedAttribute`: `$type` in `string|int|float|bool|array`.

## Output

- `hasAttribute` / `hasNonEmptyAttribute` / `hasAttributeValue`: `bool`.
- `getStringAttribute`, `getIntAttribute`, `getFloatAttribute`, `getBooleanAttribute`, `getArrayAttribute`: valore tipato; null produce il default.
- `getTypedAttribute`: valore del tipo richiesto.
- `getValidatedAttribute`: valore tipato, o `$default` se il validator restituisce falso.
- Statici: `hasNonEmpty`, `getString`.

## Invarianti


### `contracts/safe-boolean-cast-action.md` — SafeBooleanCastAction


# SafeBooleanCastAction

Converte un valore `mixed` in `bool` con default. Codice: `app/Actions/Cast/SafeBooleanCastAction.php`.

## Input

- `mixed $value`.
- `?bool $default = false`: usato per null, stringhe non riconosciute e tipi non gestiti.

## Output

- `bool`. Regole: bool invariato; null → default; int → `!== 0`; float → `!== 0.0 && is_finite` (NaN e infiniti danno `false`); stringa → `parseStringToBool`; array non vuoto → `true`; oggetto con proprietà → `true`; altro → default.
- `parseStringToBool`: vero per `true, 1, yes, on, enabled, active, si, sì`; falso per `false, 0, no, off, disabled, inactive`; numerico diverso da zero → `true`; altro → default.
- Helper: `executeWithCustomValues` (liste personalizzate di vero/falso), `executeWithThreshold` (confronto numerico con sogl

### `contracts/safe-eloquent-cast-action.md` — SafeEloquentCastAction


# SafeEloquentCastAction

Versione Eloquent dei getter tipati, con fallback su un secondo attributo. Codice: `app/Actions/Cast/SafeEloquentCastAction.php`.

## Input

- `Model $model`, `string $attribute` (o `$primaryAttribute` e `$fallbackAttribute`), `string $type` in `string|int|float|bool|array`, `$default`.

## Output

- Come `SafeAttributeCastAction`, con default propri (`''`, `0`, `0.0`, `false`) invece di null.
- `getAttributeWithFallback`: usa l'attributo primario se non è null, altrimenti il fallback. La stringa vuota non viene considerata assente.
- `hasAttributeCondition`: applica la callable al valore non null.
- Statici: `get`, `has`.

## Invarianti

| ID | Regola | Test |
|---|---|---|

### `contracts/safe-float-cast-action.md` — SafeFloatCastAction


# SafeFloatCastAction

Converte un valore `mixed` in `float` con default, con helper per intervallo, precisione, percentuale e valuta. Codice: `app/Actions/Cast/SafeFloatCastAction.php`.

## Input

- `mixed $value`, `?float $default = 0.0`.

## Output

- `float`. Regole: float finito invariato; non finito → default; int → float; null → default; stringa → `parseStringToFloat`; bool → `1.0`/`0.0`; array con un solo elemento → ricorsione sull'elemento; oggetto con `__toString` → parse; altro → default.
- `executeWithRange`: clamp tra min e max. `executeWithPrecision`: `round` con precisione minima 0. `executeAsPercentage`: clamp 0–100. `executeAsCurrency`: valore assoluto arrotondato a 2 decimali.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-FLOAT-INV-1` | Una stringa numeric

### `contracts/safe-int-cast-action.md` — SafeIntCastAction


# SafeIntCastAction

Converte un valore `mixed` in `int` con default. Codice: `app/Actions/Cast/SafeIntCastAction.php`.

## Input

- `mixed $value`, `?int $default = 0`.

## Output

- `int`. Regole: int invariato; float finito → troncamento; non finito → default; null → default; stringa → `parseStringToInt`; bool → `1`/`0`; array con un solo elemento → ricorsione; oggetto con `__toString` → parse; altro → default.
- `parseStringToInt`: rimuove `,`, spazi e `.`; se numerico converte; altrimenti prende le cifre iniziali; altrimenti default.
- `executeWithRange`: clamp. `executeAsId`: minimo 1.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-INT-INV-1` | Un float viene troncato, non arrotondato. | `tests/Unit/Actions/Cast/SafeIntCastActionTest.php` (riferisce la classe) |

### `contracts/safe-nullable-string-cast-action.md` — SafeNullableStringCastAction


# SafeNullableStringCastAction

Converte un valore in `?string`: la stringa vuota diventa null. Codice: `app/Actions/Cast/SafeNullableStringCastAction.php`.

## Input

- `mixed $value`.

## Output

- `?string`: null se la stringa prodotta da `SafeStringCastAction` è vuota; altrimenti la stringa.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-NSTR-INV-1` | Null o stringa vuota producono null. | `tests/Unit/Actions/Cast/SafeNullableStringCastActionTest.php` (riferisce la classe) |
| `CAST-NSTR-INV-2` | Il valore `false` produce `'0'`, non null. | Test: nessuno |


### `contracts/safe-object-cast-action.md` — SafeObjectCastAction


# SafeObjectCastAction

Legge proprietà di un oggetto generico con controllo `isset` e default; chiama metodi in modo protetto. Codice: `app/Actions/Cast/SafeObjectCastAction.php`.

## Input

- `object $object`, `string $property` (o `string $method`, `array $parameters`).

## Output

- `hasProperty`, `hasNonNullProperty`, `hasNonEmptyProperty`, `hasPropertyValue`, `hasMethod`: `bool`.
- Getter tipati (`getStringProperty`, `getIntProperty`, `getFloatProperty`, `getBooleanProperty`, `getArrayProperty`, `getTypedProperty`, `getValidatedProperty`): valore tipato, default se la proprietà non è impostata o è null.
- `callMethodSafely`: risultato del metodo, oppure `$default`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-OBJ-INV-1` | Una proprietà non impostata o null è trattata

### `contracts/safe-string-cast-action.md` — SafeStringCastAction


# SafeStringCastAction

Converte un valore `mixed` in `string` senza eccezioni. Codice: `app/Actions/Cast/SafeStringCastAction.php`.

## Input

- `mixed $value`.

## Output

- `string`. Regole: stringa invariata; null → `''`; bool → `'1'`/`'0'`; scalare → cast a stringa; array o oggetto → `''`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `CAST-STR-INV-1` | Null e array/oggetti producono `''`. | `tests/Unit/Actions/Cast/SafeStringCastActionTest.php` (riferisce la classe) |
| `CAST-STR-INV-2` | `true` produce `'1'`, `false` produce `'0'`. | `tests/Unit/Actions/Cast/SafeStringCastActionTest.php` (riferisce la classe) |
| `CAST-STR-INV-3` | Non lancia eccezioni per nessun tipo. | Test: nessuno esplicito |

### `contracts/sanitize-action.md` — SanitizeAction


# SanitizeAction

Rimuove i tag HTML, decodifica le entità e applica `trim`. Codice: `app/Actions/String/SanitizeAction.php`.

## Input

- `string $str`: testo potenzialmente con HTML.

## Output

- `string`: testo senza tag, con entità decodificate, senza spazi ai bordi.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `STR-SANITIZE-INV-1` | Il risultato non contiene tag HTML letterali presenti nell'input prima della decodifica. | `tests/Unit/Actions/String/SanitizeActionTest.php` (riferisce la classe) |
| `STR-SANITIZE-INV-2` | Il risultato non ha spazi iniziali o finali. | `tests/Unit/Actions/String/SanitizeActionTest.php` (riferisce la classe) |


### `contracts/save-array-action.md` — SaveArrayAction


# SaveArrayAction

Punto di ingresso unico per salvare un array su file, scegliendo il formato. Codice: `app/Actions/Arr/SaveArrayAction.php:9-23`.

## Input

- `array<int|string, mixed> $data`: dati da salvare (`execute`, riga 16).
- `string $filename`: percorso di destinazione (riga 16).
- `string $format = 'php'`: `json` oppure `php` (riga 16).

## Output

- `bool`: il valore restituito dall'Action delegata (riga 18-22).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-SAVE-INV-1` | `json` delega a `SaveJsonArrayAction`, `php` delega a `SavePhpArrayAction`. | righe 18-21 | `tests/Unit/Actions/ArrayArrActionsTest.php:107` |

### `contracts/save-json-array-action.md` — SaveJsonArrayAction


# SaveJsonArrayAction

Scrive un array come JSON formattato su file, creando la cartella se manca. Codice: `app/Actions/Arr/SaveJsonArrayAction.php:13-29`.

## Input

- `array<int|string, mixed> $data` (`execute`, riga 20).
- `string $filename`: percorso assoluto o relativo di destinazione (riga 20).

## Output

- `bool`: `(bool)` dei byte scritti da `Safe\file_put_contents` (riga 28).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-SAVEJSON-INV-1` | Il contenuto è `Safe\json_encode($data, JSON_PRETTY_PRINT)`. | riga 22 | `tests/Unit/Actions/ArrayArrActionsTest.php:96`, `tests/Unit/Actions/Arr/SaveArrayActionsTest.php:34` |
| `ARR-SAVEJSON-INV-2` | La cartella del file viene creata (`File::ensureDirectoryExists`) prima della scrittura. | riga 2

### `contracts/save-php-array-action.md` — SavePhpArrayAction


# SavePhpArrayAction

Salva un array come file PHP `return [...]` con una chiave per riga, senza array annidati inline. Codice: `app/Actions/Arr/SavePhpArrayAction.php:19-66`.

## Input

- `array<int|string, mixed> $data` (`execute`, riga 26).
- `string $filename`: file di destinazione (riga 26).

## Output

- `bool`: `(bool)` dei byte scritti da `Safe\file_put_contents` (riga 31).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-SAVEPHP-INV-1` | Ogni chiave è su una riga propria; un array annidato è esploso su righe indentate di 4 spazi per livello. Un array vuoto è `[]`. | righe 37-55 | `tests/Unit/Actions/ArrayArrActionsTest.php:97`; `tests/Arch/debt.php:16` |
| `ARR-SAVEPHP-INV-2` | Le chiavi intere sono scritte senza apici; le chiavi string

### `contracts/select-action.md` — SelectAction


# SelectAction

Esegue una query SQL grezza sulla connessione del modello indicato. Codice: `app/Actions/ModelClass/SelectAction.php`.

## Input

- `string $modelClass`: FQCN del modello, usato solo per la connessione.
- `string $sql`: SQL completo, senza bind.

## Output

- `array`: righe restituite da `Connection::select()`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-SELECT-INV-1` | La query viene eseguita sulla connessione del modello. | Test: nessuno |


### `contracts/send-mail-by-record-action.md` — SendMailByRecordAction


# SendMailByRecordAction

Invia una mail a un record con oggetto e corpo letti dal record, allega il PDF del modello e registra l'invio nei log.

Codice: `app/Actions/Mail/SendMailByRecordAction.php:14-99`.

## Input

- `Model $record`: deve avere `email` non vuota e il metodo `myLogs()`.
- `string $mailClass`: verificato con `Assert::classExists`, poi non usato.

## Output

`void`.

## Invarianti

- `MAIL-REC-INV-1`: la classe `$mailClass` deve esistere (riga 26), ma non è usata per costruire il messaggio: il Mailable è commentato (righe 30-36). Test: Nessun test dedicato.
- `MAIL-REC-INV-2`: email assente o vuota: `InvalidArgumentException` (righe 39-41). Test: tests/Unit/SendMailByRecordActionTest.php:25.

### `contracts/send-mail-by-records-action.md` — SendMailByRecordsAction


# SendMailByRecordsAction

Invia la mail a ciascun record di una collezione, delegando a `SendMailByRecordAction`.

Codice: `app/Actions/Mail/SendMailByRecordsAction.php:11-26`.

## Input

- `Collection $records` di `Model`.
- `string $mail_class`: passato a ogni invio.

## Output

`bool`: sempre `true` se nessuna eccezione.

## Invarianti

- `MAIL-RECS-INV-1`: invia in ordine a ogni record; alla prima eccezione il ciclo si interrompe e i precedenti restano inviati (righe 20-22, nessun try). Test: Nessun test dedicato.
- `MAIL-RECS-INV-2`: restituisce `true` solo se il ciclo termina senza eccezioni (riga 24). Test: Nessun test dedicato.

### `contracts/set-theme-action.md` — SetThemeAction


# SetThemeAction

Imposta il tema attivo in memoria, cambiando `config('theme.active')`. Codice: `app/Actions/Theme/SetThemeAction.php`.

## Input

- `string $theme`: nome del tema da attivare.

## Output

- `void`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `THEME-SET-INV-1` | Dopo la chiamata `config('theme.active')` vale `$theme`, quindi `GetThemeAction` restituisce `$theme`. | `tests/Unit/Actions/Theme/ThemeActionsTest.php` (riferisce la classe) |
| `THEME-SET-INV-2` | Il valore vive solo nella config del processo corrente. | Test: nessuno |


### `contracts/show-artisan-error-log-action.md` — ShowArtisanErrorLogAction


# ShowArtisanErrorLogAction

Prepara la vista di consultazione dei log in `storage/logs`, con il contenuto del file richiesto e l'elenco degli URL trovati nel log. Sostituisce `ArtisanService::errorShow()`. Codice: `app/Actions/Artisan/ShowArtisanErrorLogAction.php:19-53`.

## Input

- Nessun argomento. Legge dalla query string il parametro `log` (riga 27).

## Output

- `Renderable` (vista `xot::acts.artisan.error-show`), con `view`, `lang`, `files`, `content`, `urls` (righe 41-49, 49).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARTISAN-ERRSHOW-INV-1` | Il nome del log è ridotto con `basename()`: nessun path traversal fuori da `storage/logs`. | riga 33 | Test: nessuno |
| `ARTISAN-ERRSHOW-INV-2` | Il contenuto è letto solo se `log` non è vuot

### `contracts/show-artisan-route-list-action.md` — ShowArtisanRouteListAction


# ShowArtisanRouteListAction

Renderizza in HTML l'elenco delle rotte registrate, con la vista `xot::acts.artisan.show_route_list`. Sostituisce `ArtisanService::showRouteList()`. Codice: `app/Actions/Artisan/ShowArtisanRouteListAction.php:15-35`.

## Input

- Nessuno (`execute()`, riga 19). Usa le rotte correnti di `Route::getRoutes()`.

## Output

- `string`: HTML della vista renderizzata (riga 33).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARTISAN-ROUTES-INV-1` | La vista riceve la collection di rotte correnti, la locale attiva e il nome vista. | righe 21-28 | Test: nessuno |
| `ARTISAN-ROUTES-INV-2` | Il risultato è sempre una stringa renderizzata. | righe 30-33 | Test: nessuno |


### `contracts/spatie-pdf-by-html-action.md` — SpatiePdfByHtmlAction


# SpatiePdfByHtmlAction

Engine PDF con nome `Spatie` che in realtà usa `spipu/html2pdf`; corpo identico a `SpipuPdfByHtmlAction`.

Codice: `app/Actions/Pdf/Engine/SpatiePdfByHtmlAction.php:12-39`.

## Input

- `string $html`, `string $filename` (default `my_doc.pdf`), `string $disk` (default `cache`), `string $out` (default `download`), `string $orientation` (default `P`).

## Output

`string|BinaryFileResponse` come `Export\PdfByHtmlAction`.

## Invarianti

- `PDF-ENG-SPATIE-INV-1`: il PDF è generato con `Html2Pdf` (non con `spatie/laravel-pdf`) e salvato in `Storage::disk($disk)` prima del ritorno (righe 23-27). Test: Nessun test dedicato.
- `PDF-ENG-SPATIE-INV-2`: `download`, `content`, altri valori: stesso schema di `Export\PdfByHtmlAction` (righe 33-37). Test: Nessun test dedicato.


### `contracts/spipu-pdf-by-html-action.md` — SpipuPdfByHtmlAction


# SpipuPdfByHtmlAction

Engine PDF basato su `spipu/html2pdf`; corpo identico a `SpatiePdfByHtmlAction`.

Codice: `app/Actions/Pdf/Engine/SpipuPdfByHtmlAction.php:12-39`.

## Input

- `string $html`, `string $filename` (default `my_doc.pdf`), `string $disk` (default `cache`), `string $out` (default `download`), `string $orientation` (default `P`).

## Output

`string|BinaryFileResponse` come `Export\PdfByHtmlAction`.

## Invarianti

- `PDF-ENG-SPIPU-INV-1`: il PDF è generato con `Html2Pdf` e salvato in `Storage::disk($disk)` prima del ritorno (righe 23-27). Test: Nessun test dedicato.
- `PDF-ENG-SPIPU-INV-2`: `download`, `content`, altri valori: stesso schema di `Export\PdfByHtmlAction` (righe 33-37). Test: Nessun test dedicato.


### `contracts/sqlite-adapter.md` — SqliteAdapter


# SqliteAdapter

Adapter SQLite per il raggruppamento temporale: produce `strftime(formato, colonna)`.

Codice: `app/Actions/Trend/Adapters/SqliteAdapter.php:10-26`.

## Input

- `string $column`: interpolata senza escaping.
- `string $interval`: minute, hour, day, month, year.

## Output

`string`: `strftime('formato', colonna)`.

## Invarianti

- `TREND-SQLITE-INV-1`: il formato dipende dall'intervallo (righe 15-20); un intervallo non supportato lancia `Error` (riga 21). Test: Nessun test dedicato.


### `contracts/sqlite-format-action.md` — SqliteFormatAction


# SqliteFormatAction

Formato data SQLite per il trend, come `Trend\Adapters\SqliteAdapter` ma con `InvalidArgumentException`.

Codice: `app/Actions/Trend/Format/SqliteFormatAction.php:7-23`.

## Input

- `string $column`, `string $interval`.

## Output

`string`: `strftime('formato', colonna)`.

## Invarianti

- `TREND-FMT-SQLITE-INV-1`: formato per intervallo come `SqliteAdapter`; intervallo non supportato lancia `InvalidArgumentException` (righe 18-19). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/start-query-log-action.md` — StartQueryLogAction


# StartQueryLogAction

Registra un listener che scrive ogni query SQL su un file di log dedicato. Codice: `app/Actions/Query/StartQueryLogAction.php` (classe a riga 16, `execute()` a riga 16).

## Input

- Nessuno.

## Output

- `void`.

## Invarianti

- `START-QUERY-LOG-INV-1` — Ogni chiamata aggiunge un listener a `QueryExecuted`, senza verificare se ne esiste già uno. Test: `tests/Unit/Actions/Query/QueryActionsTest.php` (menzione), non verificato sul comportamento di duplicazione.
- `START-QUERY-LOG-INV-2` — Per ogni query eseguita si scrivono nel canale `daily` (`storage/logs/querylog.log`) sql, tempo, connessione e bindings, al livello `debug`. Test: come sopra.

## Effetti collaterali


### `contracts/store-action.md` — StoreAction


# StoreAction

Crea e salva un modello, poi applica le relazioni presenti nei dati tramite le Action `Model/Store/<Tipo>Action`. Codice: `app/Actions/Model/StoreAction.php` (classe a riga 16, `execute()` a riga 20).

## Input

- `Model $model`: modello da riempire e salvare.
- `array<string, mixed> $data`: attributi e, se presenti, oggetti relazione (vedi Non fa).
- `array<string, mixed> $rules`: regole di validazione.

## Output

- `Model`: il modello salvato.

## Invarianti

- `STORE-ACTION-INV-1` — Se il modello ha `lang` tra i fillable e il dato manca, `lang` = locale corrente. Test: nessuno.
- `STORE-ACTION-INV-2` — `created_by` e `updated_by` sono sempre sovrascritti con `authId()`. Test: nessuno.
- `STORE-ACTION-INV-3` — La validazione avviene prima di `fill()` e `save()`: se falli

### `contracts/store-belongs-to-action.md` — BelongsToAction


# BelongsToAction

Crea il modello correlato di una `belongsTo` e lo associa al padre in memoria. Codice: `app/Actions/Model/Store/BelongsToAction.php` (classe a riga 17, `execute()` a riga 17).

## Input

- `Model $_model`: non usato.
- `RelationDTO $relationDTO`: `rows` deve essere `BelongsTo`; `data` sono gli attributi del correlato.

## Output

- `void`.

## Invarianti

- `STORE-BELONGS-TO-INV-1` — Il correlato è creato con `rows->create(data)` e associato con `associate()`. Test: nessuno.
- `STORE-BELONGS-TO-INV-2` — Il padre non viene salvato da questa Action. Dubbio forte: `StoreAction` salva il padre prima di applicare le relazioni, quindi la chiave esterna impostata in memoria può non essere persistita. Non verificato a runtime.

## Effetti collaterali

### `contracts/store-belongs-to-many-action.md` — BelongsToManyAction


# BelongsToManyAction

Collega il modello ai correlati di una `belongsToMany` con `sync()`. Codice: `app/Actions/Model/Store/BelongsToManyAction.php` (classe a riga 19, `execute()` a riga 19).

## Input

- `Model $_model`: non usato.
- `RelationDTO $relationDTO`: `rows` deve essere `BelongsToMany`; `data` è una lista di id oppure un array con chiave `to`/`from`.

## Output

- `void`.

## Invarianti

- `STORE-BTM-INV-1` — Se `data` ha `to` o `from`, si sincronizza `data['to']` (default `[]`) con cast a stringa, si imposta il flash `status` con gli id e si esce. Il valore di `from` non è usato. Test: nessuno.
- `STORE-BTM-INV-2` — Altrimenti si sincronizza direttamente `data`. Test: nessuno.

## Effetti collaterali

### `contracts/store-morphed-by-many-action.md` — MorphedByManyAction


# MorphedByManyAction

Stub per la creazione di una `morphedByMany`: non implementato. Codice: `app/Actions/Model/Store/MorphedByManyAction.php` (classe a riga 15, `execute()` a riga 15).

## Input

- `Model $_model`, `RelationDTO $_relationDTO`: non usati.

## Output

- Nessuno: lancia sempre.

## Invarianti

- `STORE-MORPHED-BY-INV-1` — Lancia sempre `\LogicException('Store\MorphedByManyAction not implemented')`. Test: nessuno.

## Effetti collaterali

Nessuno.

### `contracts/store-pivot-action.md` — PivotAction


# PivotAction

Stub per la creazione di dati pivot: non implementato. Codice: `app/Actions/Model/Store/PivotAction.php` (classe a riga 15, `execute()` a riga 15).

## Input

- `Model $_model`, `RelationDTO $_relationDTO`: non usati.

## Output

- Nessuno: lancia sempre.

## Invarianti

- `STORE-PIVOT-INV-1` — Lancia sempre `\LogicException('Store\PivotAction not implemented')`. Test: nessuno (la menzione in `tests/Unit/NoDebugCallsInModuleAppCodeTest.php` non è un test di questa classe).

## Effetti collaterali

Nessuno.

### `contracts/stream-download-pdf-action.md` — StreamDownloadPdfAction


# StreamDownloadPdfAction

Genera un PDF da HTML o da vista e restituisce una risposta di download in streaming.

Codice: `app/Actions/Pdf/StreamDownloadPdfAction.php:12-49`.

## Input

- `?string $html`, `?string $view`, `?array $data`.
- `string $filename` (default `my_doc.pdf`).

## Output

`StreamedResponse` da `response()->streamDownload`, con nome `report-{filename}`.

## Invarianti

- `PDF-STREAM-INV-1`: il nome del download è `report-` seguito dal filename (riga 47). Test: Nessun test dedicato.
- `PDF-STREAM-INV-2`: con `html` nullo e `view` valorizzata, la vista deve esistere; altrimenti `\Exception` "View ... not found" (righe 32-35). Test: Nessun test dedicato.

### `contracts/svg-exists-action.md` — SvgExistsAction


# SvgExistsAction

Verifica se un'icona SVG esiste nei set registrati di BladeUI Icons. Codice: `app/Actions/File/SvgExistsAction.php:15-39`.

## Input

- `string $svgName`: nome dell'icona, es. `heroicon-o-user` (`execute`, riga 23).

## Output

- `bool`: `true` se l'icona esiste (riga 37), `false` altrimenti.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-SVG-INV-1` | Stringa vuota: `false` senza interrogare il factory. | righe 25-27 | `tests/Unit/Actions/File/SvgExistsActionTest.php:14` |
| `FILE-SVG-INV-2` | `IconFactory::svg($name)` senza eccezione: `true`. Un'eccezione `\Exception`: `false`. | righe 30-37 | `tests/Unit/Actions/File/SvgExistsActionTest.php:7` |


### `contracts/systran-translate-action.md` — SystranTranslateAction


# SystranTranslateAction

Provider di traduzione Systran: implementazione stub che restituisce sempre stringa vuota.

Codice: `app/Actions/Translation/SystranTranslateAction.php:7-12`.

## Input

- `string $text`, `string $from`, `string $to`: ignorati.

## Output

`string`: sempre `''`.

## Invarianti

- `TRANS-SYS-INV-1`: ritorna sempre stringa vuota, qualunque input (riga 11). Test: Nessun test dedicato.

## Effetti collaterali

### `contracts/template.md` — <operazione> — contratto comportamentale


# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |


### `contracts/theme-action.md` — ThemeAction


# ThemeAction

Gestisce il nome del tema attivo con stato statico del processo. Codice: `app/Actions/ThemeAction.php` (classe a riga 16, `execute()` a riga 56 vuoto).

## Input

- `setTheme(string $theme)`, `isTheme(string $theme)`.

## Output

- `getTheme()`: `string`. `isTheme()`: `bool`. `getThemePath()`: percorso `resources/themes/<tema>`.

## Invarianti

- `THEME-INV-1` — Il tema di default è `default`. Test: nessuno.
- `THEME-INV-2` — `setTheme` aggiorna sia lo stato statico sia `config('theme.active')`, per tutto il processo. Test: nessuno.

## Effetti collaterali


### `contracts/trans-collection-action.md` — TransCollectionAction


# TransCollectionAction

Traduce ogni elemento di una collezione tramite una chiave di traduzione, con fallback che sostituisce i punti con underscore.

Codice: `app/Actions/Collection/TransCollectionAction.php:26-75`.

## Input

- `Collection $collection`: elementi da tradurre.
- `?string $transKey`: prefisso di traduzione; se `null` non si traduce.

## Output

`Collection` di stringhe, stessa cardinalità dell'input.

## Invarianti

- `TRANS-COLL-INV-1`: con `transKey` nullo ogni elemento viene solo convertito in stringa con `SafeStringCastAction`, senza traduzione (righe 28-30). Test: tests/Unit/Actions/Collection/TransCollectionActionTest.php:35.
- `TRANS-COLL-INV-2`: con `transKey` prova `{transKey}.{item}`; se non esiste una stringa, prova `{transKey}.{item con . → _}`; se nessuna de

### `contracts/trans-get-trans-key-by-model-class-action.md` — GetTransKeyByModelClassAction


# GetTransKeyByModelClassAction

Costruisce la chiave di traduzione `modulo::modello{suffisso}` per una classe modello.

Codice: `app/Actions/Trans/GetTransKeyByModelClassAction.php:11-30`.

## Input

- `string $model_class`.
- `string $suffix`: concatenato così com'è (es. `.fields`).

## Output

`string`: `{modulo_minuscolo}::{modello_snake}{suffisso}`.

## Invarianti

- `TRANS-KEY-INV-1`: il modulo viene da `GetModuleNameByModelClassAction` in minuscolo; il modello è `class_basename` in snake (righe 20-23). Test: Nessun test dedicato.
- `TRANS-KEY-INV-2`: il suffisso è aggiunto senza normalizzazione (riga 25). Test: Nessun test dedicato.

### `contracts/update-action.md` — UpdateAction


# UpdateAction

Aggiorna un modello (o ne crea/recupera uno dalla chiave) e applica le relazioni presenti nei dati tramite `Model/Update/RelationAction`. Codice: `app/Actions/Model/UpdateAction.php` (classe a riga 19, `execute()` a riga 23). Usata ricorsivamente dalle Update Action.

## Input

- `Model $model`: modello target. Senza chiave viene usato `firstOrCreate`.
- `array<string, mixed> $data`: attributi e relazioni.
- `array<string, mixed> $rules`: regole di validazione.

## Output

- `Model`: il modello aggiornato o creato.

## Invarianti

- `UPDATE-ACTION-INV-1` — La validazione precede qualsiasi scrittura. Test: indiretto (`tests/Unit/Actions/Model/Update/CustomRelationActionTest.php`, `MorphManyActionTest.php`).
- `UPDATE-ACTION-INV-2` — Con modello senza chiave: si usa `firstOr

### `contracts/update-belongs-to-action.md` — BelongsToAction


# BelongsToAction

Aggiorna la relazione `belongsTo`: associa un correlato esistente per id, oppure aggiorna/crea il correlato con i dati del form. Codice: `app/Actions/Model/Update/BelongsToAction.php` (classe a riga 20, `execute()` a riga 20).

## Input

- `Model $model`: il padre.
- `RelationDTO $relationDTO`: `rows` deve essere `BelongsTo`; `data` è un id singolo oppure un array associativo di attributi.

## Output

- `void`.

## Invarianti

- `UPDATE-BELONGS-TO-INV-1` — `rows` deve essere `BelongsTo`. Test: nessuno.
- `UPDATE-BELONGS-TO-INV-2` — `data` lista di un elemento: si cerca il correlato per id, si associa e si salva il padre (`associate()` restituisce il padre, poi `save()`). Id `null` non fa nulla. Id non trovato lancia. Test: nessuno.
- `UPDATE-BELONGS-TO-INV-3` — `data` a

### `contracts/update-belongs-to-many-action.md` — BelongsToManyAction


# BelongsToManyAction

Aggiorna una `belongsToMany`: con `to`/`from` sincronizza gli id; altrimenti aggiorna ogni correlato per chiave e ne collega gli id senza staccare gli altri. Codice: `app/Actions/Model/Update/BelongsToManyAction.php` (classe a riga 19, `execute()` a riga 19).

## Input

- `Model $_model`: non usato.
- `RelationDTO $relationDTO`: `rows` è `BelongsToMany`; `data` è un array di `to`/`from` oppure una lista di array con la chiave primaria.

## Output

- `void`.

## Invarianti

- `UPDATE-BTM-INV-1` — Con `to` o `from`: `sync()` sugli id di `to` (valori scalari verificati), flash `status`. Test: nessuno.
- `UPDATE-BTM-INV-2` — Altrimenti: ogni elemento deve essere un array con la chiave primaria; viene aggiornato con `UpdateAction` e il suo id raccolto. Un elemento senza 

### `contracts/update-count-action.md` — UpdateCountAction


# UpdateCountAction

Scrive nel contatore `InformationSchemaTable` il numero di record indicato per un modello. Codice: `app/Actions/ModelClass/UpdateCountAction.php`.

## Input

- `string $modelClass`: FQCN del modello.
- `int $total`: numero da memorizzare.

## Output

- `void`.

## Invarianti

| ID | Regola | Test |
|---|---|---|
| `MODEL-UPCOUNT-INV-1` | Dopo la chiamata, `table_rows` del modello vale `$total`. | `tests/Unit/Actions/ModelClass/CountActionsTest.php` (riferisce la classe) |
| `MODEL-UPCOUNT-INV-2` | Non conta i record: usa il valore passato. | Test: nessuno |

### `contracts/update-morphed-by-many-action.md` — MorphedByManyAction


# MorphedByManyAction

Stub per l'aggiornamento di una `morphedByMany`: non implementato. Codice: `app/Actions/Model/Update/MorphedByManyAction.php` (classe a riga 15, `execute()` a riga 18).

## Input

- `Model $_model`, `RelationDTO $_relationDTO`: non usati.

## Output

- Nessuno: lancia sempre.

## Invarianti

- `UPDATE-MORPHED-BY-INV-1` — Lancia sempre `\LogicException('Update\MorphedByManyAction not implemented')`. Test: nessuno.

## Effetti collaterali

Nessuno.

### `contracts/update-pivot-action.md` — PivotAction


# PivotAction

Stub per l'aggiornamento dei dati pivot: non implementato. Codice: `app/Actions/Model/Update/PivotAction.php` (classe a riga 15, `execute()` a riga 15).

## Input

- `Model $_model`, `RelationDTO $_relationDTO`: non usati.

## Output

- Nessuno: lancia sempre.

## Invarianti

- `UPDATE-PIVOT-INV-1` — Lancia sempre `\LogicException('Update\PivotAction not implemented')`. Test: nessuno.

## Effetti collaterali

Nessuno.

### `contracts/url-action.md` — UrlAction


# UrlAction

Verifica se una stringa è un URL sintatticamente valido. Codice: `app/Actions/UrlAction.php` (classe a riga 14, `checkValidUrl()` a riga 39 circa).

## Input

- `string $url`.

## Output

- `bool`: `true` se `filter_var(FILTER_VALIDATE_URL)` accetta la stringa.

## Invarianti

- `URL-INV-1` — Il risultato è `filter_var($url, FILTER_VALIDATE_URL) !== false`. Test: nessuno diretto (`tests/Unit` cita la classe in più punti: non verificato).

## Effetti collaterali

Nessuno.

### `contracts/utilities-diff-assoc-recursive-action.md` — DiffAssocRecursiveAction


# DiffAssocRecursiveAction

Restituisce gli elementi di primo livello di `$arr_1` che non compaiono in `$arr_2`. Codice: `app/Actions/Arr/DiffAssocRecursiveAction.php`.

## Input

- `array<int|string, mixed> $arr_1`: array da filtrare (`execute()`).
- `array<int|string, mixed> $arr_2`: array di confronto (`execute()`).

## Output

- `array<int|string, array<int|string, mixed>>`: sotto-array di `$arr_1` non presenti in `$arr_2`, con le chiavi originali (`execute()`).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-DIFF-INV-1` | `fixType()` (statico, pubblico) richiede che ogni elemento di primo livello sia un array, altrimenti lancia `\Exception`; gli elementi numerici sono castati con `*= 1`. | `execute()` | `tests/Unit/Actions/ArrayArrActionsT

### `contracts/utilities-range-intersect-action.md` — RangeIntersectAction


# RangeIntersectAction

Calcola l'intersezione tra due intervalli interi `[a0, b0]` e `[a1, b1]`. Codice: `app/Actions/Arr/RangeIntersectAction.php`.

## Input

- `int $a0`, `int $b0`: primo intervallo (`execute()`).
- `int $a1`, `int $b1`: secondo intervallo (`execute()`).

## Output

- `array<int, int>|false`: `[inizio, fine]` dell'intersezione, oppure `false` se vuota (`execute()`).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `ARR-RANGE-INV-1` | Ramo 1: `a1 in [a0,b0]` e `b0 <= b1` -> `[a1, b0]`. | `execute()` | `tests/Unit/Actions/Arr/RangeIntersectActionTest.php` (copertura dei rami non verificata) |
| `ARR-RANGE-INV-2` | Ramo 2: `a0 in [a1,b0]` e `b0 <= b1` -> `[a0, b0]`. | `execute()` | come sopra |

### `contracts/view-copy-action.md` — ViewCopyAction


# ViewCopyAction

Copia il file Blade di una vista in un'altra vista, risolvendo entrambi i nomi in percorsi. Codice: `app/Actions/File/ViewCopyAction.php:9-18`.

## Input

- `string $from`: nome della vista sorgente, es. `xot::acts.x` (`execute`, riga 13).
- `string $to`: nome della vista di destinazione (riga 13).

## Output

- `void`.

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-VIEWCOPY-INV-1` | Entrambi i nomi sono risolti con `File\ViewPathAction`, poi la copia è delegata a `CopyAction`. | righe 15-17 | Test: nessuno |


### `contracts/view-get-view-name-space-path-action.md` — GetViewNameSpacePathAction (View)


# GetViewNameSpacePathAction (View)

Restituisce la cartella delle viste di un modulo (`resources/views`), o quella globale `resource_path('views')` se il modulo non è indicato. Codice: `app/Actions/View/GetViewNameSpacePathAction.php:10-30`.

Nota: esiste una classe omonima in `Actions/File`, con firma e semantica diverse. Il contratto di quella è in `file-get-view-name-space-path-action.md`.

## Input

- `?string $module_name = null` (`execute`, riga 17).

## Output

- `string`: percorso della cartella (righe 19-28).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `VIEW-NSPATH-INV-1` | Modulo non nullo e non vuoto: `Module::getModulePath($modulo) . 'resources/views'`. La concatenazione non aggiunge separatore: dipende dal trailing slash restituito

### `contracts/view-path-action.md` — ViewPathAction (File)


# ViewPathAction (File)

Converte un nome di vista `ns::a.b` nel percorso del file `.blade.php` usando la cartella del namespace risolta da `File\GetViewNameSpacePathAction`. Codice: `app/Actions/File/ViewPathAction.php:11-28`.

## Input

- `string $key`: nome vista (`execute`, riga 15).

## Output

- `string`: percorso del file con separatori di sistema (righe 19-26).

## Invarianti

| ID | Regola | Prova nel codice | Test esistente |
|---|---|---|---|
| `FILE-VIEWPATH-INV-1` | Percorso = cartella del namespace + `/` + gruppo (punti in slash) + `.blade.php`, poi normalizzato con `FixPathAction`. | righe 17-26 | `tests/Unit/Actions/File/FileActionsTest.php:34`; `tests/Unit/Actions/File/ViewPathActionTest.php:11,32` |
| `FILE-VIEWPATH-INV-2` | Se il namespace non ha hint e non è un tema, `

### `contracts/xls-by-model-class-action.md` — XlsByModelClassAction


# XlsByModelClassAction

Esporta in Excel le righe di un modello, con filtri di uguaglianza, relazioni, colonne da includere/escludere e callback per riga.

Codice: `app/Actions/Export/XlsByModelClassAction.php:18-149`.

## Input

- `string $modelClass`: deve essere classe esistente e sottoclasse di `Model`.
- `array $where`: coppie chiave→valore, legate con `where` (AND, uguaglianza).
- `array $includes`: campi o relazioni (`relazione.campo`).
- `array $excludes`: campi nascosti sui modelli.
- `?callable $callback`: trasforma ogni riga.

## Output

`BinaryFileResponse` da `Excel::download(CollectionExport)`.

## Invarianti

### `contracts/xot-action.md` — XotAction


# XotAction

Contenitore con `getTenantClass()`. Codice: `app/Actions/XotAction.php` (classe a riga 15, `execute()` a riga 23 vuoto).

## Input

- Nessuno.

## Output

- `getTenantClass()`: `class-string<Model>`, sempre `Tenant::class`.

## Invarianti

- `XOT-ACTION-INV-1` — `getTenantClass()` restituisce sempre `Tenant::class`. Test: nessuno.

## Effetti collaterali

Nessuno.

### `contracts/xotbase-classes.md` — Contratto delle classi XotBase


# Contratto delle classi XotBase

Xot non e' un modulo come gli altri: e' il modulo delle classi base. Gli altri 18 moduli di questo
monorepo non lo usano, lo **estendono**. Una firma cambiata qui non resta qui.

Questo file dice cosa una classe `XotBase*` **garantisce** a chi la estende e cosa **pretende** in
cambio. Serve a rispondere a una domanda sola, che e' la domanda che rende rischiosa ogni modifica a
questo modulo: *se tocco questo metodo, cosa si rompe negli altri moduli?*

Regola che ne discende, e che vale per chiunque modifichi un file di questo elenco:

> Una correzione che tocca una classe `XotBase*` non e' verificata finche' non gira la suite di
> almeno un modulo consumatore. Il modulo stesso che passa non prova niente.

## Perche' questo file esiste

Tre quarti delle seg

### `contributing.md` — Contributing to Xot


# Contributing to Xot

Xot is the foundation of Laraxot. Changes here propagate to 47 other modules. Contribution workflow and quality gates.

## Before You Code

1. **Read philosophy-3.md** — understand the non-negotiables.
2. **Read architecture.md** — know the layers and discovery mechanisms.
3. **Check `docs/`** — is there existing documentation? Update it first.
4. **Check `git log`** — have similar changes been done before?

## Development Setup

```bash
cd laravel

# Dev stack: Xot tests, static analysis, asset building
composer dev


### `datas/metatagdata.md` — MetatagData

# MetatagData

`Modules\Xot\Datas\MetatagData` e' il DTO delle impostazioni di brand del tenant (logo, favicon, colori, meta).
Si legge da `config/local/<tenant>/metatag.php`.

## Colori Filament: `getFilamentColors()`

Restituisce la palette per `Panel::colors()`. Chiamanti: `ApplyMetatagToPanelAction`, `Cms\FrontPanelProvider`,
`MetatagPage` (opzioni del select) e `getAllColors()`.

1. Parte dalla palette PA: `PaDesignColorsAction::filamentPalette()`.
2. Se `config('metatag.filament_primary')` e' una stringa non vuota, sostituisce solo `primary`:
   - nome Tailwind (`'red'` -> `Filament\Support\Colors\Color::Red`, consigliato: tonalita' calibrate per il contrasto
     dei pulsanti);
   - oppure esadecimale `#rrggbb` (`Color::hex()`).
   Un valore sconosciuto lascia la palette PA invariat

### `decision-log.md` — Decision Log — Xot

# Decision Log — Xot

## Decisions

### 2026-11-24: Vietato `require` di `Modules/Xot/routes/empty.php`
- **Choose**: stub locale minimo in `routes/web.php` / `routes/api.php` quando non ci sono rotte; ADR `docs/adr/no-shared-empty-route-file.md`.
- **Over**: file condiviso `empty.php` in Xot, oppure omettere i file routes.
- **Because**: `empty.php` non esisteva; il require era coupling a zero comportamento e residuo di merge conflict (UI/Lang/Cms). `XotBaseRouteServiceProvider` già fa `Route::group` sul file del modulo.
- **Verifica**: `rg "Xot/routes/empty" laravel/Modules` vuoto; test `NoSharedEmptyRouteFileTest`.

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `cadb1578e`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, l

### `deploy-produzione.md` — Deploy di produzione

# Deploy di produzione

Script: `deploy.sh` alla root del repo. Si lancia sul server, dalla root:

```bash
./deploy.sh                 # pull ff-only + install + migrate + cache + up
./deploy.sh --no-pull       # codice già aggiornato
./deploy.sh --skip-migrate  # non tocca il database
```

## Cosa fa, in ordine

1. Verifica `laravel/.env` e rifiuta `APP_DEBUG=true`.
2. `php artisan down --retry=60`.
3. `git pull --ff-only` (forward-only, mai rewrite).
4. `composer install --no-dev --optimize-autoloader` **dal lock**: mai `update`
   in produzione, le versioni sono quelle testate.
5. Symlink relativi `public_html/themes/<Tema>` → `../../laravel/Themes/<Tema>/public`;
   rimuove un eventuale `public_html/hot`.
6. `storage:link --relative` se manca.

### `filament/gettablecolumns-deprecation-note.md` — Documento BMAD: `getTableColumns()` — NON deprecato, documentazione sostituto


# Documento BMAD: `getTableColumns()` — NON deprecato, documentazione sostituto

## Contesto (second brain)

- **Story**: PHPStan 260 — `method.deprecated` su `XotBaseManageRelatedRecords::getTableColumns()`
- **Regola**: `docs/wiki/rules/module-contracts-naming-placement.md` + `docs/wiki/rules/quality-gate-after-edit.md`
- **Verdetto utente**: NON è deprecata; la USO; documentare il consiglio sostituto.

## Verifica empirica nel codice

File: `laravel/Modules/Xot/app/Filament/Resources/Pages/XotBaseManageRelatedRecords.php`

- `table()` è `final` (linea ~253) — NON può essere sovrascritto dalle sottoclassi.
- `getTableColumns()` è un **override point esplicito** (documentato nel docblock sopra linea 290):
  - `Default: quelle della Resource correlata`
  - Per estendere: `[...proprie, ...

### `filament/record-anchor-return-to.md` — RecordAnchor: tornare alla riga giusta dopo Crea / Modifica


# RecordAnchor: tornare alla riga giusta dopo Crea / Modifica

`Modules\Xot\Filament\Links\RecordAnchor` serve a una cosa: dopo aver salvato dal dettaglio o dal "Nuovo", l'utente torna all'elenco **nella stessa pagina, con gli stessi filtri e sulla riga appena toccata**, invece che in cima alla lista.

## Come funziona

| Metodo | Cosa fa |
|--------|---------|
| `id($key)` / `fragment($key)` | Identificatore della riga: `record-<chiave>` e `#record-<chiave>`. |
| `appendTo($url, $key)` | Toglie il frammento esistente e mette quello della riga. |
| `currentUrl()` | URL dell'elenco da usare come `return_to`. In una richiesta Livewire (filtro, ordinamento, paginazione) `request()` e' l'endpoint di aggiornamento e non una pagina: si usa `Livewire::originalUrl()`. |
| `appendReturnTo($url, $r

### `filament/xotbase-schema-widget.md` — XotBaseSchemaWidget

# XotBaseSchemaWidget

`Modules\Xot\Filament\Widgets\XotBaseSchemaWidget` e' il widget Filament con form (Schemas v5). Il widget orchestra
(mount, submit, redirect); i campi vivono in una classe `*Form`, mai duplicati nel widget. Decisioni di fondo:
`Modules/Xot/docs/bmad/livewire-widget-decision-log.md`.

## `form(Schema $schema)`

- `formClass()` non nullo: `form()` chiama `FormClass::{schemaMethod()}()` (default `getFormSchema`), tramite un
  callable `[$formClass, $method]`; se il metodo non esiste lancia `LogicException`. Uno stesso `*Form` puo' servire
  piu' widget con sotto-schemi diversi (es. `getLoginFormSchema` / `getRegisterFormSchema`).
- `formClass()` nullo: usa `getFormSchema()` del widget (override nelle sottoclassi).
- In entrambi i casi `->statePath('data')`.

Nota di man

### `filament/xotbasepage-form-and-generic-view.md` — XotBasePage: `form()` e vista generica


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

Le pagine non devono più usare `use InteractsWithForms`

### `git-conflict-resolution.md` — Audit collisioni Git committate in bashscripts


# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Xot/docs/code-quality-report.md` | 1 | head_nonempty=1 | `666768de724c` → `3aeb89cb4b1d` |
| `laravel/Modules/Xot/docs/git-push-resolution-2026-07-28.md` | 1 | shorter_tiebreak=1 | `933dfd43c7b1` → `c6e1a2cfc2f8` |
| `laravel/Modules/Xot/docs/wiki/concepts/phpstan-pest-bridge-discipline.md` | 1 | newer_metadata=1 | `63ddce6fcb95` → `e6e79518ed7e` |

### `glossary.md` — Glossario di dominio Xot


# Glossario di dominio Xot

Xot è il modulo delle classi base: gli altri moduli lo estendono, non lo usano. I termini sono quelli del framework, non del dominio HR/PA (per quelli vedi i glossari dei moduli owner). Ogni riga è stata verificata con `rg` su `laravel/Modules/Xot/app` il 2026-11-24; se glossario e codice divergono vale il codice.

| Termine | Significato | Nel codice |
|---|---|---|
| XotBase* | Famiglia di classi astratte che ogni modulo estende al posto delle classi Filament/Laravel dirette. Cambiarne la firma ha effetto su tutti i moduli consumatori. | [contracts/xotbase-classes.md](../contracts/xotbase-classes.md); `Modules\Xot\Filament\...`, `Modules\Xot\Models\...` |
| XotBaseResource | Base delle Resource Filament; estende `Filament\Resources\Resource`. `getFormSchema()` è

### `governance/docs-structure.md` — Struttura canonica della documentazione


# Struttura canonica della documentazione

Questo documento è il riferimento per la riorganizzazione delle docs di moduli,
temi e prompt.

## Regole

- `README.md` è l'unico ingresso attivo di un modulo o tema.
- `docs/bmad/` contiene stories, architecture, brainstorming ed epics BMAD del
  relativo owner.
- `docs/wiki/` contiene regole e conoscenza mantenuta; `wiki`, `llm-wiki` e
  `project_docs` storici non vanno duplicati: si collegano alla fonte canonica.
- `docs/_archive/` conserva materiale superato senza competere con la docs
  attiva.
- `docs/chat/`, `root-code-workspace-files/` e directory annidate accidentalmente
  non sono sedi canoniche.
- I nuovi file markdown usano nomi minuscoli kebab-case; restano maiuscoli solo
  `README.md` e `CHANGELOG.md`.


### `investigation/investigation.md` — Investigation: Core Contract Refactoring

# Investigation: Core Contract Refactoring

## Problem Statement
Analisi delle feature mancanti nel modulo Xot.

## Current State
- Documentazione esistente: 306 stories
- Architettura: Actions,Adapters,App,Bus,Casts,Console,Contracts,DTOs,Database,Datas,Enums,Events,Exceptions,Exports,Facades,Filament,Helpers,Http,Interfaces,Jobs,Mail,Mixins,Models,PHPStan,Parsers,Phpstan,Presenters,Providers,QueryBuilders,QueryFilters,Relations,Repositories,Resources,Routes,Rules,Services,States,Support,Traits,ValueObjects,View,ViewModels,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criter

### `lessons/module-sync-merge-conflicts.md` — Sync dei moduli condivisi con conflitti non risolti


# Sync dei moduli condivisi con conflitti non risolti

## Cosa è successo

Il 13/11/2026 tre commit di sync dei moduli condivisi (`95a546b25`, `71381a481`, `d6d338bb0`) hanno portato su
`dev` di laravelpizza **476 file con marcatori di conflitto** (`<<<<<<<`, `=======`, `>>>>>>>`) lasciati da
`git merge-file`:

- `Modules/Xot/composer.json` non era più JSON valido: `composer install` falliva e **tutta la CI** si fermava al
  passo "Install Dependencies" (tre giorni di CI rossa);
- 72 file di codice (Activity, User, Tenant, Notify, Geo, Gdpr, Lang, Media, Cms) e 71 test con due versioni incollate;
- 333 documenti con blocchi doppi, anche annidati (conflitti già presenti nei repository dei moduli).

Nei marcatori il **primo lato** era la versione di laravelpizza, il **secondo** quella del m

### `lfs-resolution.md` — LFS Corruption Resolution (2026-07-28)


# LFS Corruption Resolution (2026-07-28)

## Problem

Git push failed with error:
```
remote: error: GH008: Your push referenced at least 37 unknown Git LFS objects
```

### Root Cause
- 38 image/asset files were tracked via Git LFS (Large File Storage)
- LFS objects were missing from local filesystem (not downloaded/synced)
- GitHub pre-receive hook rejected push because LFS objects couldn't be verified
- Files affected: 38 image files across:
  - docs/assets/ (jigsaw.png, docsearch.png, logos, php-extensions)
  - docs/screenshots/ (event-detail-page.png)
  - packages/coolsam/panel-modules/ (img.png, img_1.png)
  - resources/assets/img/ (demo cards, profiles, backgrounds, favicons)
  - resources/img/ (logos, favicons, icons, favicon.zip)

### `magic-properties-cleanup-report.md` — Magic Properties Cleanup Report - 2025-11-17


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

### `manuale-uso-attori.md` — Manuale d'uso per attori — Xot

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
| Utente in gruppo/ruolo | N/A: Xot non trasforma mem

### `manuals/manuale-utente.md` — Manuale d'uso per attori — Xot


> Screenshot reale del front office FixCity, verificato il 23 novembre 2026. È una superficie condivisa e non una prova di una UI propria di Xot.

![Screenshot reale](assets/front-office-home.png)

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
| Utente aut

### `manuals/module-documentation-inventory.md` — Inventario documentazione dei moduli


# Inventario documentazione dei moduli

Audit filesystem eseguito il 2026-11-23. Questo documento è un indice di
evidenze, non una descrizione di funzionalità: le capacità restano quelle
indicate nei manuali owner e verificate dai riferimenti che contengono.

## Copertura rilevata

Tutti i 20 moduli presenti in `laravel/Modules` hanno:

- `docs/manuale-uso-attori.md`;
- `docs/manuals/manuale-utente.md`;
- `docs/manuals/manuale-utente.pdf`;
- almeno un'immagine in `docs/manuals/assets/`;
- `docs/adr/README.md` e almeno un ADR oltre al README;
- `docs/contracts/README.md`.

| Modulo | Manuale attori | Manuale MD/PDF | Screenshot manuale | ADR (escluso README) | Contract (escluso README e backup) |
| --- | --- | --- | --- | ---: | ---: |

### `manuals/user-manual.md` — Manuale utente Xot


# Manuale utente Xot

Integra il [manuale actor-oriented](../manuale-uso-attori.md). Xot fornisce infrastruttura condivisa, basi dei moduli e convenzioni.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Utente normale/gruppo | Beneficia indirettamente dei contratti Xot usati dai moduli. |
| Admin | Usa le superfici del modulo owner che estendono Xot. |
| Super-admin | Governa le pagine infrastrutturali esposte e autorizzate. |

Xot non va usato per aggirare policy del modulo owner.

## Evidenza visuale reale

![Superficie reale di integrazione FixCity](../../../Themes/Sixteen/docs/manuals/assets/front-office-home.png)

Immagine reale del front office; Xot non espone una schermata utente autonoma.

### `note-codice/actions-import-pdf.md` — actions-import-pdf


Reading Content from a PDF File in Laravel
https://medium.com/@miladev95/reading-content-from-a-pdf-file-in-laravel-f199761960ab

### `note-codice/actions-links.md` — actions-links


https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel

https://freek.dev/1371-refactoring-to-actions


### `note-codice/actions-model-relationships.md` — actions-model-relationships


https://dev.to/codeofaccuracy/hasone-through-relationship-5g2e

hasOneThrough

### `note-codice/cacheservice.md` — Segnalibro: cache HTTP con ETag e Redis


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
qui invece di essere cancellato perche' costa niente e un link perso non s

### `note-codice/http-requests-links.md` — http-requests-links


https://webdevetc.com/blog/laravel-features-you-may-not-know-about


Use the prepareForValidation() in your Form Requests
If you wish to modify data from a Form Request object before validation, you can use the prepareForValidation() method.

The prepareForValidation() method is called before validation happens, and if your request calls a method such as $this->merge(['some_key'=>'a new value']) then when you later call something like $request->all(), it will contain an item with key 'some_key' and value 'a new value'.

public function prepareForValidation()
{
    $this->merge(
        [
            'name' => $this->get('first_name') . ' ' . $this->get('last_name'),
            'email' => strtolower($this->get('email')),
            'random_position' => rand(0,100),
        ]
    );
}


### `note-codice/mixins-panel-mixin.md` — mixins-panel-mixin


bastava risolvere con 

```php
<?php

declare(strict_types=1);

namespace Modules\Xot\Mixins;

use Closure;
use Filament\Panel;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use Nwidart\Modules\Module as NwidartModule;
use Webmozart\Assert\Assert;


### `note-codice/models-traits-links.md` — models-traits-links


https://laravel-news.com/working-with-laravel-model-events

### `note-codice/note-su-dto-e-generics.md` — Note su DTO, action e generics in PHP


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

### `note-codice/note-sui-worker-di-coda.md` — Note sui worker di coda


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

### `note-codice/parsers-links.md` — parsers-links


https://stitcher.io/blog/strategies


### `note-codice/query-filters.md` — query-filters


https://medium.com/swlh/laravel-the-hidden-pipeline-part-1-a4ae91fc55a4
https://freek.dev/833-understanding-laravel-pipelines



$result = app(\Illuminate\Pipeline\Pipeline::class)
    ->send(’this should be correctly formatted’)
    ->through([
        // ...
        'App\Strings\Pipes\RemoveWords:should,formatted'
     ])->thenReturn();
echo $result; // "this be correctly"


//----------------------


/**
 * Removes a list of words

### `note-codice/view-models-links.md` — view-models-links


https://martinjoo.dev/how-to-use-data-transfer-objects-and-actions-in-laravel


### `ops/production-runbook.md` — Runbook di produzione FixCity


# Runbook di produzione FixCity

Per chi gestisce il server. I comandi si possono copiare, ma prima vanno sostituiti i valori di esempio:

- `/var/www/fixcity` è la cartella del repository;
- `www-data` è l'utente del web server;
- `fixcity_data` e `fixcity_user` sono i due database.

Copre i finding OPS-10, OPS-11, OPS-12 e OPS-13 dell'audit.


> **`public_html` è la document root del sito.** Non va mai cancellata né svuotata: né a mano, né da uno script, né da
> una build. Nessuna build scrive più lì: temi e moduli compilano nella propria cartella `public` e la document root ci
> punta con symlink (`themes/<Tema>`, `assets/<modulo>`; vedi `../theme-assets-workflow.md`). `deploy.sh` si ferma se
> manca `public_html/index.php`.

## 1. Variabili d'ambiente obbligatorie

Il file `laravel/.e

### `panel-locale.md` — Lingua dei pannelli Filament


# Lingua dei pannelli Filament

I pannelli (`/{modulo}/admin`) non hanno la lingua nell'URL. `SetPanelLocaleFromUserMiddleware` applica la **lingua
preferita dell'utente** (`users.lang`, scelta dal profilo) dopo l'autenticazione.

- Registrato come auth middleware **persistente** in `XotBasePanelProvider` e `XotBaseMainPanelProvider`: vale anche
  per le richieste Livewire (azioni di tabella, modali).
- Applica la lingua solo se è supportata: chiavi di `laravellocalization.supportedLocales`, oppure `app.locale` e
  `app.fallback_locale` se il pacchetto non c'è. Altrimenti resta `app.locale`.
- Imposta anche `Carbon::setLocale()` per date e tempi relativi.
- La pagina di login resta in `app.locale`: prima dell'accesso l'utente non è noto.

Perché un pannello sia davvero in una lingua servo

### `phpstan/level-4.md` — Rapporto PHPStan Livello 4 per il modulo Xot

# Rapporto PHPStan Livello 4 per il modulo Xot

Data analisi: 2025-04-15 21:53:50

## Riepilogo

Trovati 4 errori al livello 4.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-5.md` — Rapporto PHPStan Livello 5 per il modulo Xot

# Rapporto PHPStan Livello 5 per il modulo Xot

Data analisi: 2025-04-15 21:54:17

## Riepilogo

Trovati 4 errori al livello 5.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-6.md` — Rapporto PHPStan Livello 6 per il modulo Xot

# Rapporto PHPStan Livello 6 per il modulo Xot

Data analisi: 2025-04-15 21:54:44

## Riepilogo

Trovati 4 errori al livello 6.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-7.md` — Rapporto PHPStan Livello 7 per il modulo Xot

# Rapporto PHPStan Livello 7 per il modulo Xot

Data analisi: 2025-04-15 21:55:11

## Riepilogo

Trovati 4 errori al livello 7.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-8.md` — Rapporto PHPStan Livello 8 per il modulo Xot

# Rapporto PHPStan Livello 8 per il modulo Xot

Data analisi: 2025-04-15 21:55:39

## Riepilogo

Trovati 4 errori al livello 8.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-9.md` — Rapporto PHPStan Livello 9 per il modulo Xot

# Rapporto PHPStan Livello 9 per il modulo Xot

Data analisi: 2025-04-15 21:56:07

## Riepilogo

Trovati 4 errori al livello 9.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level-max.md` — Rapporto PHPStan Livello max per il modulo Xot

# Rapporto PHPStan Livello max per il modulo Xot

Data analisi: 2025-04-15 21:56:24

## Riepilogo

Trovati 4 errori al livello max.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/level.md` — Rapporto PHPStan Livello 3 per il modulo Xot

# Rapporto PHPStan Livello 3 per il modulo Xot

Data analisi: 2025-04-15 21:53:24

## Riepilogo

Trovati 4 errori al livello 3.

## Errori e suggerimenti

### File: `Modules/Xot/app/Actions/Export/ExportXlsByView.php`

#### Linea 40: Syntax error, unexpected T_SR on line 40

**Suggerimento generale**: Rivedi il codice per assicurarti che:
- Tutte le classi/interfacce utilizzate siano importate correttamente
- I tipi siano dichiarati e utilizzati in modo coerente
- Le variabili siano inizializzate prima dell'uso
- I nomi di metodi e proprietà siano corretti


### `phpstan/phpstan-analysis.md` — PHPStan Analysis Report - 18 Agosto 2025

# PHPStan Analysis Report - 18 Agosto 2025

## 🚨 REGOLA CRITICA RISPETTATA 🚨

**NON è stato modificato** `phpstan.neon`
**NON è stato modificato** `phpstan.neon`

**NON è stato modificato** `phpstan.neon`

**NON è stato modificato** `phpstan.neon`

**NON è stato modificato** `phpstan.neon`

**NON è stato modificato** `phpstan.neon`

**NON è stato modificato** `phpstan.neon`

## Analisi Completa

**Totale Errori**: 776

### `phpstan-zero.md` — PHPStan Zero — Xot Module (2026-09-07)


# PHPStan Zero — Xot Module (2026-09-07)

**Status:** COMPLETED (Fase 6 — Second brain + docs)
**Story:** 18.12.phpstan-zero-per-module
**Agent:** AI agent (collaborazione multi-agente, index.md)
**Module directory:** laravel/Modules/Xot (repo git indipendente)

## Fasi completate
0. Ricognizione (git blame, lettura file)
1. BMAD story (file creato in docs/stories/)
2. Validazione (swarm index.md, nessun conflitto)
3. Implementazione (3 file, 6 errori → 0)
4. Quality gate (syntax OK, PHPStan 0, no suppress / no `@phpstan-ignore`)
5. Sincronizzazione git (fetch laraxot/dev, merge -s resolve, push -u laraxot dev — no --force)
6. Documentazione (questo file)

## Errori corretti (causa rimossa, non sintomo)
- `ArtisanAction.php`: `nullCoalesce.offset` — `?? []` su array già definito (preg_mat

### `plans/support-to-queueable-actions.md` — Support to Queueable Actions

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


### `prompts/01.md` — 01


in laravel/Modules/Xot/app/Filament/Resources/Pages/XotBaseListRecords.php  e' corretto che siano final getTableColumns e getTableActions  perche' utilizziamo utilizziamo per farti capire laravel/Modules/User/app/Filament/Resources/ProfileResource/Tables/ProfilesTable.php  queste classi, capisci da solo la regola e poi fa cd laravel && ./vendor/bin/phpstan analyse Modules e sistema tutte le segnalazioni non concentrandoti sull'errore , ma sulla fonte dell'errore capire effettivamente cosa c'e' da sistemare , dobbiamo sempre capire lo scopo la funzionalità , l'obiettivo da raggiungere, percio' devi analizzare a fondo e ragionare non sulla singola segnalazioni ma assieme , fa tutto utilizzando bmad + second brain + ponytail

### `prompts/folio-volt-only-not-app.md` — Anti-pattern: App Folio quando c’è FolioVolt


# Anti-pattern: App Folio quando c’è FolioVolt

**Sbagliato:** registrare / estendere `app/Providers/FolioServiceProvider.php`
per montare pagine moduli.

**Corretto (FO):** solo `Cms/FolioVoltServiceProvider`.

**PTVX:** Cms assente → non inventare mini-FolioVolt in App né nei moduli dominio.

### `purpose.md` — Xot: scopo del modulo


# Xot: scopo del modulo

## Lo scopo in una frase **Xot è il fondamento architetturale dell'intera piattaforma: fornisce classi base (`XotBaseModel`, `XotBaseResource`, `XotBasePage`), contract per la type-safety, e pattern riutilizzabili che tutti gli altri 17 moduli estendono.** Nessun modulo estende Filament direttamente. Si estende `XotBaseResource`, `XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`. Questa è **la** regola fondamentale del progetto, e Xot è il posto dove vive.

## Confini

Verificare sul codice: dipendenze verso Xot/User/Ptv/Sigma secondo la regola
«i verticali dipendono da base e framework, la base non dipende dai verticali».

## Riferimenti

- [Audit BMAD](./bmad/audit.md)
- [Piano di miglioramento](./bmad/piano-miglioramento.md)
- 

### `quality-gates.md` — Quality Gates Analysis — laravel/Modules/Xot


# Quality Gates Analysis — laravel/Modules/Xot

## Execution Summary

**Date:** 2026-07-28  
**Executor:** Claude Code (Session continuation)  
**Scope:** Entire `laravel/Modules/Xot` directory  
**Tools:** PHPStan L10, merge marker resolution, PHPMD, PHP Insights

---

## 1. LFS Issue Resolution ✅

### Problem
Git push failed with "GH008: Your push referenced at least 37 unknown Git LFS objects"

### Root Cause
38 image/asset files tracked as Git LFS pointers (across multiple commits) but LFS objects missing from filesystem.


### `rules/action-behavioral-contract.md` — Contratto di comportamento delle Action


# Contratto di comportamento delle Action

La logica di business sta nelle Action (`Modules/<Modulo>/app/Actions`). Il nome dice *cosa* fa un'Action; il contratto dice
*cosa promette*: senza, chi la chiama (una persona o un agente AI) deve ricostruirlo leggendo il codice, e sbaglia proprio sui
casi limite. Il contratto e' la regola **scritta**; il test sotto la rende **verificabile**.

## Dove e in che formato

Ogni modulo e tema ha `docs/contracts/` (e `docs/adr/` per il perche' delle scelte). Un file per Action, nome in kebab-case
della classe (`create-ticket-action.md`), frontmatter `type: contract` e `action: "<FQCN>"`, sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

### `rules/laraxot-rules.md` — laraxot-rules



### `rules/prompt-rules.md` — Regole per i Prompt


# Regole per i Prompt

## Regola Universale
I prompt condivisi (come quelli in bashscripts/prompts) devono essere una singola stringa continua, senza formattazione e senza a capo.

## Esempio di Prompt Valido
```
Crea una funzione che accetta un array di numeri e restituisce la somma dei numeri pari
```

## Esempio di Prompt Non Valido
```
Crea una funzione che:
- Accetta un array di numeri
- Restituisce la somma dei numeri pari
```

## Motivazione
Questa regola è stata stabilita per:

### `rules/xot-base-section-rule.md` — Regola XotBaseSection - Politica, Filosofia, Religione, Zen


# Regola XotBaseSection - Politica, Filosofia, Religione, Zen

## Scopo (Purpose)

**REGOLA FONDAMENTALE**: NON estendere mai `Filament\Schemas\Components\Section` direttamente.
SEMPRE estendere `Modules\Xot\Filament\Schemas\Components\XotBaseSection`.

## Logica (Logic)

### ❌ SBAGLIATO - Estensione Diretta Filament
```php
use Filament\Schemas\Components\Section;

class AddressSection extends Section
{
    // SBAGLIATO! Viola la politica Laraxot
}
```


### `standards/coding-standards.md` — Standard di Codice per il progetto


# Standard di Codice per il progetto

> **Nota**: Questo documento è correlato a [Convenzioni](../../../project_docs/conventions.md) e [Naming Conventions](../../../project_docs/naming-conventions.md). Per una panoramica completa, consulta tutti i documenti correlati.

Questo documento contiene gli standard di codice specifici per il progetto il progetto. Per le linee guida generali sulla scrittura del codice, consultare la [documentazione del modulo Xot](../archive/code-standards.md).

## Principi Fondamentali in il progetto

Oltre ai principi generali documentati nel modulo Xot, in il progetto aderiamo ai seguenti principi:

1. **Coerenza con l'Architettura Modulare**: Ogni modulo deve seguire la struttura e i pattern definiti
2. **Documentazione Bilingue**: I commenti e la documentazio

### `standards/namespace-rules.md` — Regole di Namespace

# Regole di Namespace

## Struttura dei Namespace

, tutti i namespace dei moduli seguono questa convenzione:

```
Modules\{NomeModulo}\{Categoria}
```

### Importante

Nonostante le classi possano risiedere fisicamente nella sottodirectory `app/` di un modulo, il namespace NON deve includere il segmento "app".

## Esempi Corretti

```php
// File in: Modules/Patient/app/Models/Patient.php
namespace Modules\Patient\Models;


### `standards/naming-conventions.md` — naming-conventions



### `stato-qualita-progetto.md` — Stato di qualita' del progetto — misurazione 2026-08-31


# Stato di qualita' del progetto — misurazione 2026-08-31

**Domanda**: il progetto e' perfetto?
**Risposta**: no. Segue la misurazione, non l'opinione.

Ogni numero in questa pagina e' riproducibile con il comando indicato. Dove non c'e'
un comando, il dato non e' stato verificato e non compare.

---

title: "stato qualita progetto 2026 08 31"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "stato qualita progetto 2026 08 31"
issues: []
discussions: []
## Quadro dimensionale

### `stories/7.1-bmad-docs-audit-structure.story.md` — Story 7.1: BMAD Docs Audit - Structure & Consolidation

# Story 7.1: BMAD Docs Audit - Structure & Consolidation

**Status:** Completed (Discovery/Audit phase)  
**Date:** 2026-10-06  
**Owner:** Marco Xot  
**Scope:** System-wide (all modules, all themes)

## Objective

Audit the documentation structure across all 18 modules and 3 themes to identify:
1. BMAD compliance (stories/, wiki/, bmad/ patterns)
2. Orphaned/scattered docs
3. Consolidation opportunities
4. Pattern models for standardization

## Summary

**18 Modules scanned:**
- 10 with stories (55%): Incentivi, IndennitaCondizioniLavoro, IndennitaResponsabilita, Pdnd, Performance, Progressioni, Ptv, Rating, Sigma, Tenant
- 8 without stories (45%): Activity, Job, Lang, Media, Notify, UI, Xot

### `stories/7.1.1-xot-docs-consolidation.story.md` — Story 7.1.1: Xot Docs Consolidation: Orphaned Files Organization

# Story 7.1.1: Xot Docs Consolidation: Orphaned Files Organization

**Status:** Completed  
**Date:** 2026-10-06  
**Owner:** Claude Haiku 4.5  
**Scope:** `laravel/Modules/Xot/docs/` organization  
**Parent:** [Story 7.1: BMAD Docs Audit](./7.1-bmad-docs-audit-structure.story.md)

## Objective

Consolidate 18 orphaned .md files and remove clutter (_AUDIT_REPORT*.json) from Xot module root, applying BMAD structure (docs/stories/, docs/wiki/, docs/bmad/).

## Context

Story 7.1 identified Xot as a HIGH-priority module with:
- 18 orphaned .md files in docs/ root
- 4× _AUDIT_REPORT*.json clutter files
- Missing categorization (no wiki subdirectories for purposes, testing, integration)

## Changes Made

### `stories/8.1-phpstan-l10-error-categorization.story.md` — BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)


# BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  


## Problem Statement

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence


## Analysis Output

### `stories/8.4-phpstan-l10-arr-actions-cleanup.story.md` — BMAD Story 8.4: PHPStan L10 Arr Actions Cleanup: 4 Errors Fixed

# BMAD Story 8.4: PHPStan L10 Arr Actions Cleanup: 4 Errors Fixed

**Phase**: 8.4  
**Owner**: Xot  
**Start**: 2026-10-06  
**Status**: DONE

---

## Summary

Resolved 4 PHPStan L10 errors in Xot module's `Actions/Arr/` directory by:
1. Removing 2 experimental scratch test files
2. Type-narrowing return value in `EnsureKeysAction`

**Result**: Module clean (0 errors at level 10)

---

## Root Causes

### `stories/actor-user-manuals.story.md` — Manuali d'uso per attori di moduli e temi


# Manuali d'uso per attori di moduli e temi

## Scopo

Ogni modulo e tema deve avere in `docs/manuale-uso-attori.md` un manuale operativo verificabile. Il manuale descrive cosa può
fare ogni attore reale — ospite, utente normale, utente appartenente a un gruppo/team, admin e super-admin — quali
prerequisiti servono, quali dati modifica e dove verificare il risultato.

## Regola di verità

Un ruolo viene documentato solo se è dimostrato da policy, gate, Filament resource, middleware, test o configurazione.
Le capacità non ancora dimostrate sono marcate `Da verificare`, mai presentate come garantite.
I temi documentano l'esperienza e i punti di ingresso; i moduli documentano la responsabilità applicativa.

## Criteri di accettazione

- esiste un manuale actor-oriented in `docs/` per ogni mo

### `stories/adr-0008-no-standalone-livewire-widgets.story.md` — Story: No standalone Livewire, usare Filament widget


# Story: No standalone Livewire, usare Filament widget

## Descrizione

Aggiungere un ADR che vieta l'uso di componenti Livewire standalone in tutti i moduli Xot e verticale, costringendo ogni nuova superficie UI a essere implementata con le basi Filament di Xot (`XotBaseWidget`, `XotBaseWizardWidget`, `XotBaseSection`, ecc.).

## Obiettivo

- Centralizzare le regole UI in Xot;
- Rendere verificabile l'assenza di Livewire standalone tramite audit;
- Allineare il tema Sixteen e le pagine Folio al pattern thin-shell.

## Scope

- In scope: nuovo codice UI in tutti i moduli; ADR 0008 in `laravel/Modules/Xot/docs/adr/`.
- Out of scope: migrazione dei widget Livewire esistenti (debt tecnico separato).

## Conferma


### `stories/adr-0009-bootstrap-provider-registry.story.md` — Story: Bootstrap provider registry — composer.json driven


# Story: Bootstrap provider registry — composer.json driven

## Descrizione

Implementare il registry dei service provider basato su `composer.json` come SSoT (ADR 0009). Il file `bootstrap/providers.php` deve contenere solo `AppServiceProvider::class` e i provider dei moduli nwidart vengono scoperti automaticamente tramite la chiave `extra.laravel.providers` nei rispettivi `composer.json` e il comando `package:discover`.

## Obiettivo

- Eliminare la manutenzione manuale di `bootstrap/providers.php`
- Auto-discovery dei provider all'aggiunta di nuovi moduli/temi
- Audit script per verificare la coerenza `composer.json` ↔ provider caricati

## Scope

- In scope: `bootstrap/providers.php`, `XotBaseServiceProvider::registerModuleProviders()`, audit script
- Out of scope: migrazione dei prov

### `stories/adr-0011-contract-docblock-reference.story.md` — Story: @contract docblock reference on Actions — ADR 0011


# Story: @contract docblock reference on Actions — ADR 0011

## Descrizione

Implementare l'ADR 0011: ogni Action in `Modules/*/app/Actions/*.php` deve avere un docblock `@see docs/contracts/{ActionName}.md` (o il percorso di contratto condiviso) che fa riferimento al contratto comportamentale.

## Obiettivo

- Garantire che ogni Action scriva o legga dati / chiami servizi esterni sia documentata
- Aggiungere i docblock `@contract` mancanti nelle Action esistenti
- Verificare con test `PackagesHaveContractsAndAdrTest` e `ActionContractsAreCompleteTest`

## Scope

- In scope: docblock PHP per Actions in `Modules/*/app/Actions/`
- Out of scope: creazione di nuovi contratti per Action che non scrivono dati / non chiamano servizi

## Conferma


### `stories/case-only-duplicate-directories.story.md` — Cartelle che differiscono solo per maiuscole


# Cartelle che differiscono solo per maiuscole

Chiude il punto aperto «debito di nomi per maiuscole» della
[story della sync](../stories/sync-unrelated-histories-repair.story.md).

## Perché

Su Linux `Seeders/` e `seeders/` convivono; su macOS e Windows il clone sovrascrive una cartella con
l'altra e quale vince dipende dall'ordine di checkout. Il runtime ne legge una sola: l'altra è
codice morto che diverge in silenzio (qui le copie «morte» erano spesso le più aggiornate).

## Criterio per scegliere il lato canonico

1. **Quello che il runtime carica davvero**: PSR-4 del `composer.json` del modulo e `namespace`
   dichiarato nei file (classi sotto `app/` e `tests/`), loader di `XotBaseServiceProvider`
   (`config/*.php` non ricorsivo), nomi di vista usati nel codice (`xot::components.…`).
2. Co

### `stories/coverage-artifacts-gitignore-all-modules.story.md` — Story — artefatti generati fuori dai repository dei pacchetti


# Story — artefatti generati fuori dai repository dei pacchetti

## Perché

I report `tests/coverage-*.*`, gli archivi legacy in `docs/archive/` e le immagini in `docs/screenshots/` non appartengono alla superficie mantenuta dei pacchetti. Se restano tracciati aumentano il rumore nei diff, diventano obsoleti e mescolano evidenze temporanee con sorgenti e documentazione canonica.

## GitHub (tracciamento)

- Canon: [module_xot_fila5#150](https://github.com/laraxot/module_xot_fila5/issues/150)
- Chiusura TwentyOne: [theme_twentyone_fila5#9](https://github.com/laraxot/theme_twentyone_fila5/issues/9)
- Chiusura Two: [theme_two_fila5#2](https://github.com/laraxot/theme_two_fila5/issues/2)

## Acceptance criteria

- [x] Ogni modulo con `module.json` ignora esattamente `tests/coverage-*.*` nel p

### `stories/dcp-45-isolamento-db-test-pest-scratch.story.md` — DCP-45: isolamento del database nei test


# DCP-45: isolamento del database nei test

## Evidenza (subagent S3 e S1 di DCP-35, 2026-10-13)
- Con `laravel/bootstrap/cache/config.php` presente le variabili d'ambiente non hanno effetto: tutte le connessioni restano su `fixcity_data` e `fixcity_user` (DB di sviluppo). Un run esplorativo con `GET` e riga creata dalla factory e' finito su `fixcity_data`, annullato dalla transazione di `DatabaseTransactions`; conteggi prima/dopo identici (utenti 7, ticket 2).
- Due variabili con due scopi diversi: `DB_DATABASE_LIMESURVEY=` serve a FAR PARTIRE lo script (ha `set -u`; `.env*` non la definisce, senza si ferma prima di pest); `APP_CONFIG_CACHE=/nonexistent/config.php` serve a ISOLARE (senza, la config in cache vince sulle variabili). Con entrambe, un probe di S3 ha confermato che ogni conne

### `stories/fix-merge-conflicts.md` — BMAD Story — Fix Merge Conflicts in All Modules


# BMAD Story — Fix Merge Conflicts in All Modules

## Understand
- **Problem**: 890 PHP files across all modules contain unresolved git merge conflict markers (`<<<<<<< HEAD`, `=======`, `>>>>>>> laraxot/dev`) causing syntax errors and preventing PHPStan analysis
- **Impact**: Composer update fails, PHPStan cannot parse files, code quality tools fail
- **Applicable Rules**:
  - BMAD Workflow: Create story before development
  - Git Flow: Study old versions with `git show`, never restore/checkout/reset/revert/rollback
  - PHPStan Rules: Never modify phpstan.neon, fix syntax errors first
  - Code Quality: After every edit run phpstan + phpmd + phpinsights + pest

## Plan
1. **Analyze conflict patterns** - categorize conflicts by type (lang files, code files, config files, stubs)
2. **Auto-r

### `stories/graphify-out-in-tests-ignored-all-modules.story.md` — [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa


# [STORY] tests/graphify-out/ ignorata in tutti i moduli e temi, cartella Activity rimossa

## User Request

«la cartella tests/graphify-out/ deve essere messa in tutti i .gitignore dei moduli e dei temi e poi cancellata, come sempre prima devi capire il perche' e fare tutto con bmad + ecc + second brain».

## Analysis

**Cos'e'.** `Modules/Activity/tests/graphify-out/` conteneva sei file (364 KB): `graph.json` (181 nodi, 281 archi), `graph.html`, `manifest.json` (100 file di test), `.graphify_labels.json(.sig)` e `.graphify_root`. E' il grafo di conoscenza che graphify costruisce sulle cartelle di test di Activity: derivato, rigenerabile, senza valore come sorgente.

**Perche' c'era.** `.graphify_root` conteneva `/var/www/_bases/base_ptvx_fila5/laravel/Modules/Activity/tests`: un graphif

### `stories/legacy-readme-en.md` — ⚡ Xot: English presentation

# ⚡ Xot: English presentation

[![Core](https://img.shields.io/badge/Role-Platform%20Core-6A1B9A.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/ba

### `stories/legacy-readme-new.md` — Xot Module - Core Foundation

# Xot Module - Core Foundation

**Last Update**: 2025-12-05
**Status**: ✅ Production Ready
**PHPStan Level**: 10
**Maintainers**: Laraxot Team

---

## 📋 Table of Contents

- [Business Overview](#-business-overview)
- [Architecture](#-architecture)
- [Core Components](#-core-components)
- [Quick Start](#-quick-start)
- [Development Guide](#-development-guide)
- [Testing](#-testing)
- [Documentation Index](#-documentation-index)

---

### `stories/module-route-files-exist-in-all-modules.story.md` — [STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php


# [STORY] routes/web.php e routes/api.php esistono in tutti i moduli, niente require di empty.php

Sostituisce la decisione dell'ADR [route-entrypoints-canonical-empty](../adr/0029-no-shared-empty-route-file.md) (issue #92), ora `superseded`.

## User Request

«fare require base_path('Modules/Xot/routes/empty.php'); mi sembra brutto e sbagliato e controproducente»

poi, dopo che avevo cancellato i file:

«i files laravel/Modules/*/routes/api.php e laravel/Modules/Lang/routes/web.php sono file che devono esistere in tutti i moduli anche se cn solo <?php»

## Analysis

`XotBaseRouteServiceProvider::mapWebRoutes()` e `mapApiRoutes()` fanno `->group($module_dir.'/../../routes/web.php')` (e `api.php`) senza controllare che il file esista. Provato con una sonda su un modulo senza file: `Error

### `stories/phpstan-cleanup-xot-app.dev.md` — [DEV] PHPStan cleanup Xot/app


# [DEV] PHPStan cleanup Xot/app

Story: [2026-10-06-phpstan-cleanup-xot-app.story.md](./2026-10-06-phpstan-cleanup-xot-app.story.md)

## Technical Plan

1. Rimisurare: `phpstan analyse Modules/Xot/app` (il file errori del gruppo e' di un run completo, con contesti di test e result-cache vecchia).
2. Per ogni file: leggere lo scopo, `grep` dei chiamanti in `laravel/Modules` + `laravel/Themes`, `git log -p` per capire se la variabile orfana e' logica tolta per errore.
3. Correggere secondo lo scopo: ripristinare la logica mancante, altrimenti togliere il codice morto (solo metodi privati / variabili locali), mai toccare le firme pubbliche.
4. Costanti: tipo nativo ovunque; enum solo per insiemi di valori (qui nessuno).
5. Verifica con PHPStan + `php -l`; scrivere story/dev/status.

## Files

### `stories/phpstan-cleanup-xot-app.story.md` — [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)


# [STORY] PHPStan cleanup Xot/app (gruppo Xot_app)

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Scope di questo gruppo: solo `laravel/Modules/Xot/app/**` (147 segnalazioni in 54 voci, molte duplicate dallo stesso file).

## Analysis

Le 147 segnalazioni erano in realta' 5 famiglie. Per ognuna si e' guardato cosa il codice deve fare, non il messaggio.

### 1. Costanti di classe senza tipo nativo (`typeCoverage.constantTypeCoverage`, 21 costanti)
Nel working tree le costanti `private const array X` / `public const string X` erano state riportate a `private const X` (+ `@var`) da un passaggio precedente non committato; il `HEAD` le ha tipizzate. Ripri

### `stories/phpstan-cleanup-xot-rest.dev.md` — [DEV] PHPStan cleanup Xot (tests, helpers, stub)


# [DEV] PHPStan cleanup Xot (tests, helpers, stub)

Story: [2026-10-06-phpstan-cleanup-xot-rest.story.md](./2026-10-06-phpstan-cleanup-xot-rest.story.md)

## Technical Plan

1. Rimisurare i 16 file (il file errori e' di un run con result-cache condivisa e contesti di classi anonime).
2. Per ogni test segnaposto: leggere l'azione/modello sotto test e scrivere l'asserzione che il titolo promette; verificarla contro il codice reale, non a occhio.
3. Per gli stub Pest: capire chi li risolve (PHPStan prima dei vendor) e chi li chiama (nessuno a runtime) prima di toccare le firme.
4. Costanti/enum: nessuna nel perimetro.
5. Verifica con `phpstan analyse Modules` (modo dell'utente) e sui singoli file.

## Files to Modify

- `helpers/Helper.php` - `xotPestStubFailure()` + 9 stub globali (`actingA

### `stories/phpstan-cleanup-xot-rest.story.md` — [STORY] PHPStan cleanup Xot (tests, helpers, stub) - gruppo Xot_rest


# [STORY] PHPStan cleanup Xot (tests, helpers, stub) - gruppo Xot_rest

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Scope di questo gruppo: tutto `laravel/Modules/Xot/**` tranne `Xot/app/**` (gestito da `Xot_app`): `tests/`, `helpers/`. 87 segnalazioni in 16 file.

## Analysis

Le 87 segnalazioni erano 4 famiglie (20 test segnaposto, 53 stub Pest, 2 voci di fixture, 12 stale). Per ognuna si e' guardato cosa il codice deve fare.

### 1. Test segnaposto: "variabile mai letta" = asserzione mancante (20 voci, 6 file)
Test con titolo che dichiara un comportamento ("it supports observers", "throws exception for missing table", "throws exception for unsup

### `stories/phpstan-l10-systematic-resolution.story.md` — BMAD Story: PHPStan Level 10 Systematic Resolution


# BMAD Story: PHPStan Level 10 Systematic Resolution

**Date**: 2026-10-06  
**Status**: COMPLETED ✅  
**Owner**: Marco Xot  
**Scope**: Resolve 25 PHPStan L10 errors across 4 modules + audit docs structure


## Goal
Systematically resolve all PHPStan Level 10 errors across the codebase using parallel subagent swarm, BMAD workflow, and continuous learning/improvement.

## Methodology
- **Reconnaissance**: phpstan analyse → 25 errors identified
- **Parallelization**: 4 subagents + 1 docs audit subagent (simultaneous)
- **BMAD tracking**: Story + commit per fix
- **Verification**: Re-analyze after each fix
- **Learning**: Update second brain with patterns



### `stories/phpstan-merge-bootstrap.story.md` — PHPStan merge bootstrap — conflitti PHP in `Modules/Xot`


# PHPStan merge bootstrap — conflitti PHP in `Modules/Xot`

## Scopo

Sbloccare il parse PHP (e quindi PHPStan/Larastan) rimuovendo **tutti** i marker di merge
(`<<<<<<<` / `=======` / `>>>>>>>`) dai file `*.php` sotto `laravel/Modules/Xot`, senza
checkout/restore/reset (forward-only), tenendo entrambe le funzionalità utili (DRY+KISS).

## Claim table

| Agent | Path | Claim | Esito |
|-------|------|-------|-------|
| agent-xot-swarm | `app/Actions/File/AssetAction.php` | phpstan-xot-merge | resolved |
| agent-xot-swarm | `app/Database/Migrations/XotBaseMigration.php` | phpstan-xot-merge | resolved |
| agent-xot-swarm | `app/Datas/XotData.php` | phpstan-xot-merge | resolved |
| agent-xot-swarm | `app/Models/Traits/HasCommonScopes.php` | phpstan-xot-merge | resolved |
| agent-xot-swarm | 

### `stories/phpstan-safe-preg-stringable.story.md` — PHPStan: preg_replace di Safe e stringhe


# PHPStan: preg_replace di Safe e stringhe

## Perché

`Safe\preg_replace` e `Safe\preg_replace_callback` dichiarano `string|array` come tipo di ritorno anche quando l'input è una
stringa. Ogni `trim()`, `mb_substr()` o `return` tipizzato `string` subito dopo diventa quindi un errore PHPStan.
Analizzando tutti i moduli insieme (`phpstan analyse Modules`, regola del progetto) erano 13 errori in Xot, Cms e Tenant.

## Fatto

Si usa `Str::of($testo)->replaceMatches($pattern, $sostituto|$callback, $limite)->toString()`, che restituisce sempre una
stringa (lo stesso schema già adottato nei moduli di dominio di Roosko). È stato applicato in:

- **Xot**: `ShowArtisanErrorLogAction` (`Str::matchAll`), `BuildTestSqliteCommand::firstLine`, `EnvData::updateVar`,
  `InitialsAvatarProvider`.
- **Cms**

### `stories/phpstan-typed-constants.story.md` — PHPStan: costanti di classe tipizzate


# PHPStan: costanti di classe tipizzate

Fase BMAD: Quick Flow, implementazione + verifica. Story cross-modulo ospitata in Xot.

## Scopo

Chiudere 7 delle 10 segnalazioni `typeCoverage.constantTypeCoverage` ("Out of 149 possible
constant types, only 139 - 93.2 % actually have it"). Le altre 3 (`Restaurant/app/Filament/Pages/Cucina.php`
righe 20, 22, 24) sono di un altro agente e non sono toccate qui.

## Causa radice

La soglia (99%) e' calcolata sull'intero albero `Modules/`, non per file. Le 7 costanti erano
dichiarate senza tipo (`const X = ...`). Un `@var` nel docblock non conta: serve il type
declaration reale PHP 8.3 sulla `const` (stesso pattern di JOB-4.31).

## Fix per costante

| File (da `laravel/`) | Costante | A cosa serve | Tipo |

### `stories/phpstan-xot-app-regressions.story.md` — [STORY] PHPStan Xot/app: regressioni del cleanup del 2026-10-06


# [STORY] PHPStan Xot/app: regressioni del cleanup del 2026-10-06

## User Request

Azzerare gli errori PHPStan di `Xot/app` (7 segnalazioni in 5 file) partendo dallo scopo del codice, non dal messaggio. Il sospetto di partenza: il cleanup del 2026-10-06 ([story](./2026-10-06-phpstan-cleanup-xot-app.story.md)) aveva tolto variabili "inutilizzate" che in realta' servivano.

## Analysis

| File | Segnalazione | Scopo scoperto | Esito |
|---|---|---|---|
| `Actions/Model/Update/MorphManyAction.php` | `$res` mai letta, `$models` indefinita | Regressione vera: `saveMany($models)` usa ancora `$models`, che e' cio' che scrive morph type/id sui figli. Senza, le righe del form non venivano associate al padre. | Logica ripristinata (`$models`); `$ids` (mai letta nemmeno nell'originale, copia del te

### `stories/phpstan-xot-azzeramento-la-causa-era-la-configurazione.story.md` — PHPStan su Xot: da 193 a 0


# PHPStan su Xot: da 193 a 0

## Story

Come **chi deve modificare il modulo delle classi base senza rompere gli altri diciotto**, voglio
**che l'analizzatore statico dica la verita' su Xot**, cosi' che **le sue segnalazioni servano a
trovare difetti invece che a misurare la propria configurazione**.

## Numeri

| Momento | Xot | Come misurato |
|---|---|---|
| Prima (riportato nella consegna) | 193 | configurazione con gli `includes` manuali |
| Durante l'indagine | **l'analisi non partiva** | `exit 1`, nessun file analizzato |
| Dopo | **0** | `analyse Modules/Xot Modules/Quaeris`, `exit 0` |

Comando di misura, da `laravel/`:

```bash

### `stories/phpstan-xot-tests-without-assertions.story.md` — [STORY] PHPStan Xot/tests: test senza asserzioni


# [STORY] PHPStan Xot/tests: test senza asserzioni

## User Request

Azzerare gli errori PHPStan, alzare la qualita' del codice, partendo dallo scopo e non dal messaggio. Perimetro: 5 file in `laravel/Modules/Xot/tests/Unit` (9 segnalazioni: `variable.unused`, `assign.redundant`, `method.nonObject`, `variable.undefined`).

## Analysis

"Variable $action is never read" in un test non e' codice morto: e' un test che costruisce l'Action e non verifica nulla. Lo scopo e' quello del nome del test.

### 1. Test scheletro mai scritti (3 file, 6 test)
Nel `HEAD` (commit `2dc9faf4 first`) i test `throws exception ...` erano `$action = app(X::class);` e basta: nessuna chiamata, nessuna asserzione (verdi per costruzione). Un passaggio meccanico precedente (non committato, concorrente) li aveva "sist

### `stories/placeholder-translations-cleanup.story.md` — Via le traduzioni segnaposto dai file di lingua


# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.

### `stories/relative-public-symlinks.story.md` — Xot: symlink relativi per gli asset di moduli e temi


# Xot: symlink relativi per gli asset di moduli e temi

## Regola

Gli asset non si copiano nella document root, si collegano con un symlink relativo:

```
public_html/themes/<Tema>     -> ../../laravel/Themes/<Tema>/public
public_html/assets/<modulo>   -> ../../laravel/Modules/<Modulo>/public
```

Il link relativo dipende solo dalla struttura del repository (`public_html/` accanto a `laravel/`).
Resta valido se il progetto cambia percorso: altro utente o home, container, cartella di release,
copia da sviluppo a produzione. Un link assoluto (`/home/utente/...`) invece si rompe. Per lo stesso
motivo `npm run copy` non serve più.

## Il link non si committa

Il link si crea in ogni installazione e non va nel repository. La cartella del docroot ha un `.gitignore`

### `stories/story-xxx-phpstan-zero-error-compliance-bmad.md` — Story Summary


## Story Summary

The project aims to achieve zero PHPStan errors across all 16 modules (PHPStan level 10). Currently, there are errors in multiple modules that need to be resolved:

1. **Fixcity Module**: 10 errors in HasTicketRelations trait (generic type annotations)
2. **Activity Module**: 4 param type coverage errors (98.9% coverage)
3. **Blog Module**: Multiple param type coverage errors
4. **Cms Module**: Multiple param type coverage errors
5. **Comment Module**: Multiple param type coverage errors
6. **Fixcity Module**: Multiple param type coverage errors
7. **Geo Module**: Multiple param type coverage errors
8. **Job Module**: Multiple param type coverage errors
9. **Lang Module**: Multiple param type coverage errors
10. **Media Module**: Multiple param type coverage errors
11. *

### `stories/xot-log-triage-after-log-wipe.story.md` — Story: triage dei log di errore dopo l'azzeramento dei file (2026-11-12)


# Story: triage dei log di errore dopo l'azzeramento dei file (2026-11-12)

**Modulo owner:** Xot (tooling e log; i fix toccano il tema Sixteen)
**Fase BMAD:** verifica e rifinitura (quality gate), richiesta utente: «leggi log errori e sistemali utilizzando bmad + ecc + second brain e poi togli l'errore corretto dal log»
**Stato:** chiusa per quanto verificabile (2026-11-12 ~22:10). Voci storiche chiuse con prova; giro HTTP da ospite e da loggato a zero errori applicativi; restano le decisioni elencate in «Aperti».
**Supersede:** nulla. Continua il metodo di [xot-log-errors-batch](xot-log-errors-batch.story.md) (lotto del 10/11).

## Cosa e' successo ai log

Alle 21:27-21:28 (ora shell) `laravel/storage/logs/laravel.log`, `laravel-2026-11-11.log` e `laravel-2026-11-12.log` erano a 0 byte 

### `testing/difese-database-nei-test.md` — Difese a strati per il database nei test


# Difese a strati per il database nei test

Il caso tipico ("the table killer"): un `DB_URL` nel `.env` vince su `DB_CONNECTION=sqlite` di
`phpunit.xml`, `RefreshDatabase` parte e cancella le tabelle del database vero. Nessuna difesa da sola
basta; per questo sono cinque, una dietro l'altra.

| # | Difesa | Dove | Cosa ferma |
|---|---|---|---|
| 1 | `DB_URL` e `DATABASE_URL` vuoti, con `force="true"` | `laravel/phpunit.xml` | un URL nel `.env` o nella shell che porterebbe i test sul DB vero. I progetti Laravel creati prima di febbraio 2026 non hanno questa riga: va aggiunta a mano |
| 2 | Guardia nel bootstrap dei test | `Modules/Xot/tests/Support/TestDatabaseGuard.php`, chiamata da `CreatesApplication` | `APP_ENV` diverso da `testing`; una connessione non sqlite su un database che non f

### `testing/test-placement-guidelines.md` — Test Placement Guidelines (Xot)


# Test Placement Guidelines (Xot)

Queste regole definiscono dove devono essere salvati i file di test relativi al **core Xot** e hanno lo scopo di evitare che i test vengano sovrascritti dagli aggiornamenti di Laravel o da altri framework.

## 1. Directory dei test

```
Modules/Xot/tests/
├── Browser/   # Test browser (Dusk, Playwright, ecc.)
├── Feature/   # Test funzionali / HTTP
└── Unit/      # Test unitari & piccoli helper
```

* **NON** creare o lasciare file di test in `/laravel/tests/` fatta eccezione per gli stub installati automaticamente da Laravel.
* Ogni nuovo test del core Xot **deve** essere inserito nella sotto-cartella opportuna del percorso sopra.

## 2. Namespace

Il namespace dei test deve riflettere la struttura cartelle:

### `testing-fixes-progress-sessione.md` — Testing Fixes Progress - Sessione 2025-01-22


# Testing Fixes Progress - Sessione 2025-01-22

**Data**: 2025-01-22
**Status**: In Progress
**Principio Fondamentale**: Il sito funziona, quindi se un test fallisce è il test che sbaglia

## 📊 Progressi Totali

### Situazione Iniziale
- **Test Falliti**: ~1024
- **Test Passati**: ~830

### Situazione Attuale
- **Test Falliti**: ~787 (miglioramento di ~237 test ✅)
- **Test Passati**: ~991 (miglioramento di ~161 test ✅)

## ✅ Correzioni Completate

### 1. Activity TestCase - Database Connection

### `testing-guidelines.md` — FixCity Testing Guidelines — Phase 3 BMAD Optimization


# FixCity Testing Guidelines — Phase 3 BMAD Optimization

## Overview

This document provides comprehensive guidelines for the Phase 3 testing and coverage optimization initiative for the FixCity modular Laravel 11 project.

**Phase 3 Goals:**
- Increase test coverage from ~5% to 60%+ overall
- Add 532 new tests across all test types
- Achieve 75% coverage on critical modules (Xot, User, Blog)
- Optimize test execution for parallel runs (4.5x speedup)
- Establish standardized testing patterns and documentation

---

## Table of Contents

1. [Test Types and Scope](#test-types-and-scope)
2. [Test Structure](#test-structure)

### `theme-assets-workflow.md` — Asset dei temi: build nel tema, servizio per symlink

# Asset dei temi: build nel tema, servizio per symlink

**Regola:** CSS e JS del front office si modificano nella cartella del tema (`laravel/Themes/<Tema>/resources`), si
compilano lì, e il risultato va in `laravel/Themes/<Tema>/public`. Nessuna copia verso la document root:
**`npm run copy` non esiste più e non va usato** — copiare i file in `public_html/` romperebbe il symlink e
lascerebbe asset vecchi.

## Struttura

```
base_<progetto>/
├── laravel/Themes/<Tema>/
│   ├── resources/      sorgenti CSS/JS
│   └── public/         asset compilati da Vite (outDir)
└── public_html/        DOCUMENT ROOT — non va mai cancellata
    ├── themes/<Tema>  -> ../../laravel/Themes/<Tema>/public   (symlink relativo)
    └── assets/xot     -> ../../laravel/Modules/Xot/public     (symlink relativo)
```


### `traits/relation-x.md` — RelationX trait

# RelationX trait

`Modules\Xot\Models\Traits\RelationX` (in `XotBaseModel`) e' il punto unico per le relazioni N:M del progetto.
Regola di progetto: mai `$this->belongsToMany()`, sempre `belongsToManyX()`.

## Cosa fa

- **Auto-pivot**: la classe pivot e' dedotta per convenzione (`guessPivot()`: i basename dei due modelli in ordine
  alfabetico, es. `Permission` + `Role` -> `PermissionRole`), cercandola nel namespace del modello, poi in quello del
  correlato, poi risalendo le classi padre.
- **Cross-database**: `qualifyPivotTable()` prefissa la tabella col nome del database quando pivot, modello e correlato
  stanno su database diversi (SQLite escluso: non supporta `database.table`).
- **Campi pivot**: `withPivot($pivot->getFillable())` e `withTimestamps()` sempre attivi.

## Metodi

###

### `wiki/agents-2.md` — Xot {{TYPE^}} LLM Wiki Agent Instructions


# Xot {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Xot
> **Scope:** Xot-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

## Role

You are the **Xot Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

## Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

### `wiki/architecture/architecture-best-practices.md` — Convenzioni di naming per le azioni (Actions)


## Convenzioni di naming per le azioni (Actions)

Per tutte le azioni che operano su chiavi di aggregazione specifiche (es. stabi, valutatore_id, ecc.), si raccomanda l'uso esplicito del suffisso `By<Chiave>` nel nome della classe. Esempio:
- `UpdateRestiPondByValutatoreIdAction` (corretto)
- `UpdateRestiPondValutatoreIdAction` (da evitare)

Questa convenzione migliora la leggibilità e la chiarezza del codice, rendendo immediatamente evidente la logica di aggregazione utilizzata.

**Collegamento bidirezionale:**
- [Motivazione e applicazione nel modulo Performance](../../Performance/project_docs/azioni_organizzativa.md)

## Memo e regole operative permanenti (per tutti i moduli che seguono Xot)

### 🚨 REGOLA CRITICA FONDAMENTALE: Estensione Classi XotBase

**MAI ESTENDERE CLASSI FILAMENT 

### `wiki/architecture/architecture-complete.md` — Xot Module - Complete Architecture Guide (2025)


# Xot Module - Complete Architecture Guide (2025)

> **Last Updated:** 2025-11-19
> **PHPStan Level:** 10
> **Status:** Core Foundation Module

## Table of Contents

1. [Module Overview](#module-overview)
2. [Core Components](#core-components)
3. [Architecture Patterns](#architecture-patterns)
4. [Code Quality Status](#code-quality-status)
5. [Integration Guide](#integration-guide)
6. [Best Practices](#best-practices)

---

## Module Overview


### `wiki/architecture/architecture-overview.md` — architecture-overview



### `wiki/architecture/development-rules.md` — Regole Generali di Sviluppo del Progetto


# Regole Generali di Sviluppo del Progetto

## Collegamenti
- [Documentazione generale progetto](/project_docs/README.md)
- [Regole Filament](filament-best-practices-2.md)
- [Convenzioni Namespace](namespace-conventions.md)
- [Standard di Codice](../../archive/code-standards.md)
- [Documentazione](documentation-guidelines.md)

## Processo di Correzione Errori

### Metodologia Obbligatoria
Ogni correzione di errore deve seguire questo processo:

1. **COMPRENDI**: Analizza approfonditamente la causa dell'errore
2. **DOCUMENTA**: Aggiorna la documentazione nella cartella docs più vicina all'errore (esclusa docs root)
3. **COLLEGA**: Crea collegamenti bidirezionali ai file della cartella docs principale
4. **STUDIA**: Studia approfonditamente le cartelle docs coinvolte prima di implementare
5

### `wiki/array-keys-rule.md` — Array Keys Rule for Filament Schemas


# Array Keys Rule for Filament Schemas

## Regola
Tutti i metodi che restituiscono array nelle classi Filament devono usare **chiavi stringhe obbligatorie**.

## Metodi Coinvolti

| Metodo | Return Type | Esempio |
|--------|-------------|---------|
| `getTableColumns()` | `array<string, Column>` | `'title' => TextColumn::make('title')` |
| `getFormSchema()` | `array<string, Component>` | `'title' => TextInput::make('title')` |
| `getInfolistSchema()` | `array<string, Component>` | `'title' => TextEntry::make('title')` |
| `getTableFilters()` | `array<string, BaseFilter>` | `'category' => SelectFilter::make(...)` |

## Perché Chiavi Stringhe

### 1. Leggibilità
```php
// ❌ Chiavi intere - non chiaro cosa rappresenta

### `wiki/best-practices/clean-architecture.md` — clean-architecture


https://github.com/sslr/laravel-clean-architecture-example/tree/main/onion/Driver

### `wiki/commands/index-2.md` — Xot Module - commands Index


# Xot Module - commands Index

## Purpose
Index for Xot module commands.

## On-Demand Loading

```bash
qmd search "Xot commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

### `wiki/concepts/claude-code-laraxot-rules-path-scoping.md` — Claude Code Laraxot Rules Path Scoping


# Claude Code Laraxot Rules Path Scoping

## Decisione

Le regole Claude Code su Laraxot, XotBase, Filament, migrazioni e traduzioni devono essere concise e path-scoped.

La documentazione owner resta nei `docs/` dei moduli; `.claude/rules/` deve solo attivare il promemoria quando Claude Code apre file pertinenti.

## Fondamento Claude Code

Claude Code carica le rules in `.claude/rules/*.md` senza `paths` ad ogni sessione. Le rules con frontmatter `paths` si applicano solo ai file che matchano i glob dichiarati.

Per il core Laraxot questo evita che regole Filament/XotBase/migration entrino nel contesto durante task puramente frontend, docs o DevOps.

## Regola Operativa

1. Una rule per argomento.
2. Frontmatter `paths` obbligatorio per regole di codice.
3. Corpo breve: sintesi, anti-pa

### `wiki/concepts/filament-wizard-architecture-right-way.md` — Filament Wizard Architecture - The Right Way


# Filament Wizard Architecture - The Right Way

## The Problem with XotBaseWizardWidget (545 lines)

**User feedback:** "Hai reinventato la ruota" — you reinvented the wheel.

`XotBaseWizardWidget` reimplements:
- `resolveInitialStepFromQuery()` → Already in `Wizard::getStartStep()`
- `queryStepOverrideAllowed()` + `persistStepInQueryString()` → Already in `Wizard`
- `nextStep()`, `previousStep()` → Already in `Wizard` component
- `wizardMaxStep()` → Not needed, `Wizard` handles this

## The Correct Architecture

### Layer 1: `Wizard` Component (vendor/filament/schemas/src/Components/Wizard.php)
**Responsibility:** UI rendering + Alpine.js navigation
- Renders via `filament-schemas::components.wizard` Blade view
- Handles: `nextStep()`, `previousStep()`, `goToStep()` 
- Manages: `startOnS

### `wiki/concepts/index-2.md` — Xot Module - concepts Index


# Xot Module - concepts Index

## Purpose
Index for Xot module concepts.

## On-Demand Loading

```bash
qmd search "Xot concepts" --limit 5
```

## See Also
- [env-widget-no-ssh-env-editor](./env-widget-no-ssh-env-editor.md) — EnvWidget: modificare il `.env` di produzione dal pannello admin senza SSH/FTP, + config:cache via ArtisanCommandsManager
- [field-refresh-action](./field-refresh-action.md) — ricalcolo campo form dal record tramite getter studly
- [composer-merge-plugin-modules-only](./composer-merge-plugin-modules-only.md) — merge solo moduli, mai temi
- [composer-root-skeleton-modular](./composer-root-skeleton-modular.md) — Root Composer minimo: skeleton Laravel + `nwidart/laravel-modules`; moduli owner delle dipendenze.
- [module-testcase-xotbase-hierarchy](./module-testcase-xot

### `wiki/concepts/public-html-symlink-assets.md` — Asset di moduli e temi in `public_html`: symlink, non copie


# Asset di moduli e temi in `public_html`: symlink, non copie

## La regola

`public_html` è la document root e non si cancella. Gli asset di temi e moduli ci arrivano **solo con symlink
relativi**:

| In `public_html` | Comando (da dentro la cartella padre) | Comando artisan |
|---|---|---|
| `themes/<Tema>` | `ln -s ../../laravel/Themes/<Tema>/public <Tema>` | `php artisan xot:theme-link` |
| `assets/<modulo in minuscolo>` | `ln -s ../../laravel/Modules/<Modulo>/public <modulo>` | `php artisan xot:module-link` |

Accanto a ciascuna cartella c'è un `.gitignore` con due righe per nome, come le scrive
`EnsureGitignoreEntriesAction` (usata dai due comandi):

```gitignore
# public_html/assets/.gitignore
geo/
geo

### `wiki/decisions/module-admin-role-policy-bypass.md` — ADR: chi apre il pannello di un modulo ne gestisce i dati


# ADR: chi apre il pannello di un modulo ne gestisce i dati

## Contesto

L'accesso a un pannello Filament richiede il ruolo `{modulo}::admin`
(`user:assign-module`). Le policy dei modelli invece usavano regole diverse:

| Modulo | Regola nelle policy | Effetto per chi ha solo `{modulo}::admin` |
|---|---|---|
| Cms, Media, Lang, Geo, Job, Activity, Tenant, Xot | `$user->hasPermissionTo('menu.viewAny')` | **500** `PermissionDoesNotExist` (permesso mai creato) |
| Gdpr | idem (prima del fix `hasPermissionToOrCreate`) | 500, poi pannello vuoto |
| Rating | `hasRole(['hr-manager','evaluator'])` (ruoli di un altro progetto) | pannello vuoto |

Solo `super-admin` (bypass in `before()`) vedeva i pannelli. Le figure del manuale
(redattore, moderatore, traduttore, responsabile privacy) non poteva

### `wiki/decisions/security-middleware-csrf-order.md` — SecurityMiddleware: controlli prima della richiesta


# SecurityMiddleware: controlli prima della richiesta

## Problema

`validateInputs()` e `enhanceCSRFProtection()` venivano chiamati **dopo** `$next($request)`.

1. **Nessuna protezione reale**: quando il controllo fallisce l'azione è già stata eseguita
   (dati salvati, utente autenticato).
2. **Login impossibile**: il login Filament rigenera sessione e token CSRF. Il confronto
   a posteriori tra il token della richiesta e quello (nuovo) di sessione fallisce sempre
   → 419 "Page Expired" anche con credenziali corrette.

Verificato il 2026-11-05 e di nuovo il 2026-11-09 (la correzione era stata sovrascritta da
un sync del modulo) su `base_predict_fila5`.

## Decisione

Rate limiting → `validateInputs()` → `enhanceCSRFProtection()` → `$next()` → header → log.


### `wiki/laragon/update-mysql.md` — Aggiornare Mysql a 8.0 {#update-mysql-to-8-0}


# Aggiornare Mysql a 8.0 {#update-mysql-to-8-0}

Articolo di riferimento https://gist.github.com/meorajrul/b57803bf1b4ddfd2f93e6ad37c3ac5f2

* scaricare la versione di mysql 8.0.30 tramite link https://downloads.mysql.com/archives/get/p/23/file/mysql-8.0.30-winx64.zip
* Decomprimere il file inC:\laragon\bin\mysql
* Apri la riga di comando di Laragon e passa a quella cartella C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin
* Esegui comando
  ```php
  mysqld --initialize-insecure
  ```

* Fare clic con il tasto destro su Laragon Tray e passare alla versione MySQL 8.*
* Avvia i servizi
* Apri HeidiSQL o uno qualsiasi dei tuoi IDE DB e inizia ad accedere alla tabella

### `wiki/log.md` — Activity Log: Xot


# Activity Log: Xot

## [2026-10-14] docs | studio del codice, ingressi e link

- Confronto di README, indice e wiki di primo livello con il codice: `README.md` e `00-index.md` riscritti con conteggi e percorsi verificati; story [2026-10-14-docs-xot-studio-e-ingressi](../wiki/reference/raccolta-storie-e-requisiti.md#docs-xot-studio-e-ingressi-story-9286ccb3c0).
- `phpstan analyse Modules/Xot`: exit 0, nessun errore (2026-10-14). Pest su `tests/Unit/Docs` non parte: 10 falliti, 0 asserzioni, `SQLiteDatabaseDoesNotExistException` (dettagli nel README, sezione Limiti).
- Marcati `stale` con motivo: `wiki/architecture.md`, `wiki/architecture.md`, `standards/README.md`, `standards/README.md`, `governance/docs-structure.md`.
- Annotati come `target mancante` i link non risolti di `wiki/index.md` (50), di questo log (45, in 32 righe), `wiki

### `wiki/mcp-readme-section.md` — MCP (Model Context Protocol) Integration

# MCP (Model Context Protocol) Integration

## Cosa è MCP?

**Model Context Protocol (MCP)** è uno standard aperto che permette agli IDE AI di:

- 📁 Accedere al filesystem del progetto
- 🔍 Cercare informazioni sul web
- 💾 Ricordare decisioni e pattern
- 🐙 Interagire con GitHub (PRs, issues)
- 🧠 Eseguire problem-solving strutturato

## Quick Start

### 1. Configurazione Base

I file di configurazione MCP sono già presenti nel progetto:

- **Cursor**: `.cursor/mcp.json`
- **Windsurf**: `.windsurf/mcp_config.json`

### `wiki/memories/bmad-module-documentation-baseline.md` — Baseline BMAD per i moduli PTVX


# Baseline BMAD per i moduli PTVX

Il 2026-09-28 è stata creata una baseline BMAD locale per i 18 moduli con
`module.json` sotto `laravel/Modules/`. Per ogni modulo sono stati creati quattro
artefatti nei docs del modulo:

- `docs/bmad/architecture/module-boundary.md`;
- `docs/bmad/brainstorming/module-opportunities.md`;
- `docs/bmad/epics/module-roadmap.md`;
- `docs/bmad/stories/module-bmad-audit-20260928.story.md`.

- `docs/bmad/stories/module-bmad-audit-xot-baseline-analisi-completa.story.md`.

I conteggi PHP/test e le aree `app/` sono inventario statico verificato; le ipotesi
di dominio sono marcate come domande da validare e non come fatti. Le story restano
`ready-for-dev` finché API pubbliche, flussi critici, test e gate del singolo modulo
non vengono verificati. Non sono stati sovr

### `wiki/memories/header-actions-doppi-filament.md` — Doppi header actions in ogni List page Xot


# Doppi header actions in ogni List page Xot

> **SUMMARY** — `getHeaderActions()` (page header) e `getTableHeaderActions()` (table header)
> sono **due barre distinte** ed entrambe renderizzate. In Xot entrambe mettono un
> `CreateAction`, quindi ogni schermata di lista mostra **due pulsanti "Crea"**. Difetto
> **preesistente**, trovato il 2026-09-29 durante la story 5.254, **non ancora risolto**.

## Le due barre sono distinte

| | Page header | Table header |
|---|---|---|
| Metodo | `getHeaderActions()` (protected) | `getTableHeaderActions()` (**public**) |
| Trait | `InteractsWithHeaderActions` — `vendor/filament/filament/src/Pages/Concerns/InteractsWithHeaderActions.php` | `HasXotTable` — `Modules/Xot/app/Filament/Traits/HasXotTable.php:87` |
| Chi lo chiama | `cacheInteractsWithHea

### `wiki/memories/merge-marker-spazzatura-worktree.md` — Marker di merge: spazzatura nel worktree, non in HEAD


# Marker di merge: spazzatura nel worktree, non in HEAD

> **SUMMARY**: i marker `<<<<<<<` che fanno morire PHPStan, Pest e `artisan`
> possono essere **spazzatura iniettata nel worktree** da un merge abortito e
> **non risultano in nessun comando git normale**. Il rilevamento affidabile e
> `git grep` su `HEAD`, non `git status`.

## Sintomo

```
Error: syntax error, unexpected token "<<", expecting "function"
Application bootstrap failed
```

con `git ls-files -u` = 0, nessun `.git/MERGE_HEAD`, nessun rebase in corso, e
`git status` che mostra solo ` M` (modified, non unmerged). Il messaggio cambia a
ogni run e i marker appaiono e spariscono: **il worktree viene riscritto sotto i
piedi**.


### `wiki/memories/module-readme-normalization.md` — README moduli: contratto di ingresso


# README moduli: contratto di ingresso

Ogni modulo Laraxot con `module.json` deve avere un README root in italiano, con
frontmatter `module-readme`, responsabilità/confini, link a `docs/` e `docs/bmad/`,
inventario statico datato e comandi di verifica. L'inventario è un segnale tecnico,
non una garanzia: i gate reali restano PHPStan e Pest.

### `wiki/memories/tabella-appartiene-alla-resource-non-alla-pagina.md` — La tabella appartiene alla Resource, non alla pagina List


# La tabella appartiene alla Resource, non alla pagina List

> **SUMMARY** — In Laraxot la tabella di una List page la costruisce la **Resource**, non la
> pagina. Un `getTableColumns()` scritto su una `Pages/List*.php` non viene neanche chiamato, e
> su `XotBaseListRecords` è un **fatal**, non un warning. Prima della guardia era un difetto
> **silenzoso**: tabella vuota, nessun errore, nessun log.

## La catena di chiamate (verificata in `vendor/filament/`, 2026-09-29)

| # | Punto | Cosa fa |
|---|-------|---------|
| 1 | `InteractsWithTable::bootedInteractsWithTable()` — `tables/src/Concerns/InteractsWithTable.php:45-47` | `$this->table = $this->table($this->makeTable());` |
| 2 | `ListRecords::makeTable()` — `filament/src/Resources/Pages/ListRecords.php:213` | `static::getResource()::

### `wiki/memories/traduzioni-placeholder-navigation.md` — I placeholder nelle traduzioni nascono dal codice, non da una svista


# I placeholder nelle traduzioni nascono dal codice, non da una svista

> **SUMMARY** — Centinaia di stringhe come `permission.navigation` nelle guide linguistiche
> non sono errori di battitura: sono **output del codice**. `TransFuncTrait`, quando una
> chiave non esiste, **scrive il segnaposto nel file di lingua**. Da quel momento il sistema
> lo considera una traduzione valida e non lo corregge più: la UI mostra letteralmente
> `permission.navigation` **per sempre**, in silenzio.

## Il percorso del difetto (verificato nel codice)

`Modules/Xot/app/Filament/Traits/TransFuncTrait.php`:

1. `transFunc()` → `resolveTransFuncValue($key)` → `trans($key)`.
2. Chiave mancante ⇒ `trans()` restituisce **la chiave stessa** (comportamento di Laravel).
3. `formatTransFuncResult()` (~riga 100):
   

### `wiki/purposes/xot-purpose.md` — Xot — perche' esiste


# Xot — perche' esiste

## Lo scopo in una frase

**Xot e' il framework di questo ecosistema: non risolve un problema del dominio,
stabilisce come tutti gli altri moduli risolvono i loro.**

Nessun modulo estende Filament direttamente. Si estende `XotBaseResource`,
`XotBaseListRecords`, `XotBaseWidget`, `XotBaseServiceProvider`, `XotBaseMigration`.
Questa e' **la** regola fondamentale del progetto, e Xot e' il posto dove vive.

## L'evidenza

- **220 Action** — la piu' grande concentrazione del progetto. Non e' logica di
  dominio: sono le operazioni trasversali che tutti riusano (cast, export, file,
  moduli, traduzioni).
- 621 file PHP, 5562 documenti in `docs/`. E' il modulo piu' documentato, e deve
  esserlo: e' quello che gli altri leggono per sapere come si fa una cosa.
- Le Resourc

### `wiki/redundancy-audit.md` — Audit ridondanza — 2026-05-26 (PTVX)


# Audit ridondanza — 2026-05-26 (PTVX)

> Scan read-only su `laravel/Modules/*`, `laravel/Themes/*`. Filosofia: [code-redundancy-philosophy.md](concepts/code-redundancy-philosophy.md).

## Riepilogo esecutivo

| Severità | N. | Esempi |
|----------|---:|--------|
| **P0 — runtime / autoload** | 9 | `.php.up` Notify; doppio `LoginWidget`; Passport/Socialite doppio albero |
| **P1 — architettura** | 12 | Composer spurii; temi One/Zero; template Notify; trait UI duplicati |
| **P2 — docs / rumore** | 8+ | Decine di md Filament migrazione; index duplicati Notify |

## P0 — intervento immediato

| ID | Finding | Path | Azione |
|----|---------|------|--------|
| P0-1 | Backup Filament obsoleti | `Modules/Notify/app/**/*.php.up` (9 file) | **delete** dopo diff con `.php` canonico |
| P0-2 | Dop

### `wiki/root-md-files/continuous-integration-tools.md` — continuous_integration_tools

# continuous_integration_tools

<!-- Contenuto migrato da _docs/continuous_integration_tools.txt -->

//----------
PHP Mess Detector

php phpmd.phar ./Modules html codesize,unusedcode,naming >phpmd.html

//------------
PHP Copy Paste Detector

https://phpqa.io/projects/phpcpd.html

//-----------

https://tpetersdorf.dev/tutorials/static-analysis-part-2-code-quality-tools/

PHP_CodeSniffer (PHPCS)
PHP Mess Detector (PHPMD)

### `wiki/root-md-files/filters.md` — _filters

# _filters

<!-- Contenuto migrato da _docs/_filters.txt -->

https://www.algolia.com/blog/engineering/implementing-faceted-search-with-dynamic-faceting-with-code/  !!!

///--------------------------------------------------------------------

http://tucker-eric.github.io/EloquentFilter/
return User::filter($request->all())->get();

///--------------------------------------------------------------------

https://faun.pub/dynamic-filters-with-laravel-eloquent-2dad9d9ff7c2

///--------------------------------------------------------------------

https://orchid.software/en/docs/filters/

https://github.com/pricecurrent/laravel-eloquent-filters

### `wiki/root-md-files/nwidart.md` — nwidart


# nwidart

<!-- Contenuto migrato da _docs/nwidart.txt -->

https://dev.to/bdelespierre/very-very-simple-laravel-modules-4927
# _nwidart

<!-- Contenuto migrato da _docs/_nwidart.txt -->

https://bayramblog.medium.com/laravel-9-modules-hmvc-522d5fd52fd3

https://bayramblog.medium.com/laravel-9-modules-hmvc-522d5fd52fd3

### `wiki/root-md-files/pivot.md` — _pivot

# _pivot

<!-- Contenuto migrato da _docs/_pivot.txt -->

https://github.com/larastan/larastan/issues/515

**
 * @extends JsonResource<\App\User>
*/
class UserResource extends JsonResource
{
    // Other parts of the resource omitted
    public function toArray($request)
    {
        /** @var \App\User **/
        $user = $this;
        return [
              "time_to_live" => $this->whenPivotLoaded("table", function () use($user) {
                return $user->getRelationValue("pivot")->time_to_live;  // This is the line 45
            })

### `wiki/root-md-files/search.md` — _search



# _search

<!-- Contenuto migrato da _docs/_search.txt -->

https://freek.dev/1182-searching-models-using-a-where-like-query-in-laravel#adding-support-for-relations

### `wiki/root-md-files/todo.md` — _todo



# _todo

<!-- Contenuto migrato da _docs/_todo.txt -->

questo con dei stubs crea services, traits ed altro da estendere per fare scrivere dentro Module
https://github.com/limewell/laravel-make-extender

mostrare in una blade uso disco etc
https://github.com/spatie/laravel-health

### `wiki/root-md-files/untitled.md` — untitled



### `wiki/root-md-files/uuid.md` — _uuid

# _uuid

<!-- Contenuto migrato da _docs/_uuid.txt -->

Using UUIDs in Laravel Models
https://www.larashout.com/using-uuids-in-laravel-models
//--------------------------------------------------------


### `wiki/rules/migration-filename-from-model-name.md` — Naming delle migrazioni dal modello

# Naming delle migrazioni dal modello

## Regola

Il timestamp è seguito da un'azione descrittiva e dal nome **plurale** del
modello in `snake_case`, terminando con `_table.php`:

```text
YYYY_MM_DD_HHMMSS_<azione>_<modello_plurale>_table.php
```

Esempi:

- `2026_08_06_190100_create_translations_table.php`
- `2026_11_05_100001_update_translations_table.php`
- `2026_11_05_100001_create_translations_table.php`

`create_<modello_plurale>_table` consente a `XotBaseMigration` di derivare il
modello e il modulo dal filename. Le azioni additive come `update` non sono
auto-derivabili: dichiarare `protected ?string $model_class = Translation::class;`.

### `wiki/rules/theme-public-symlink.md` — Asset di temi e moduli: symlink relativi, mai copie

# Asset di temi e moduli: symlink relativi, mai copie

## Regola

| Link nella document root | Destinazione | Comando |
|---|---|---|
| `public_html/themes/<Tema>` | `../../laravel/Themes/<Tema>/public` | `php artisan xot:theme-link` |
| `public_html/assets/<modulo in minuscolo>` | `../../laravel/Modules/<Modulo>/public` | `php artisan xot:module-link` |

- Il link è **relativo**.
- Il link **non si versiona**: `public_html/themes/.gitignore` e
  `public_html/assets/.gitignore` elencano ogni nome con **due righe**:
  - `<nome>/` esclude una **cartella reale** (una copia, ad esempio un vecchio `npm run copy`);
  - `<nome>` esclude il **symlink**, che per git è un file, quindi `<nome>/` da solo non lo copre.
  I comandi aggiungono le righe da soli (`EnsureGitignoreEntriesAction`).
- I link s

### `wiki/testing/coverage-100-execution-notes.md` — Coverage 100 - Execution Notes


# Coverage 100 - Execution Notes

Updated: 2026-03-04

## Scope

Questo documento traccia le decisioni operative per convergere al 100% Pest coverage nel monolite.

## Decisioni attive

1. Test con skip legacy non recuperabili nel ciclo corrente sono rinominati in `.old`.
2. I warning sono trattati come blocker (uso di `--stop-on-warning`).
3. Le assertion fragili basate su conteggi globali vengono riscritte su invarianti funzionali.

## Riferimenti

- https://pestphp.com/docs/test-coverage
- https://pestphp.com/docs/type-coverage
- https://laravelmodules.com/docs/12/advanced/tests

### `wiki/testing/coverage.md` — Xot Module Test Coverage


# Xot Module Test Coverage

## Overview
This module has comprehensive test coverage with various test types implemented.

## Test Results
- **Tests Passed**: 0
- **Assertions**: 0
- **Test Types**: Unit, Feature, Integration tests

## Coverage Statistics
- **Files**: 0
- **Lines of Code**: 0
- **Classes**: 0
- **Methods**: 0
- **Coverage Rate**: 0%

## Test Categories
- Unit Tests

### `wiki/topics/architecture-violations.md` — Topic architecture-violations


# Topic architecture-violations

Sintesi automatica di 3 documenti (chiave `architecture-violations`).

## Violazioni Architetturali e Correzioni - Pattern XotData

_Fonte: `architecture/architecture-violations-and-fixes.md`_

# Violazioni Architetturali e Correzioni - Pattern XotData

## 🚨 **Violazioni Architetturali Critiche**

### **Problema Identificato: Import Diretti tra Moduli**

Durante lo sviluppo è stata identificata una **violazione architetturale critica** nel `LoginTest.php` del modulo Cms:

```php
// ❌ VIOLAZIONE CRITICA
use Modules\<nome progetto>\Models\User;

### `wiki/topics/architecture.md` — Topic architecture


# Topic architecture

Sintesi automatica di 5 documenti (chiave `architecture`).

## 🏗️ **Architettura Modulo Xot**

_Fonte: `architecture/architecture.md`_

# 🏗️ **Architettura Modulo Xot**

## 📋 **Panoramica Architetturale**

Il modulo Xot implementa un'architettura modulare robusta basata sui principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Questa architettura garantisce scalabilità, manutenibilità e coerenza in tutto l'ecosistema.

## 🎯 **Principi Architetturali**

### **1. Modularità**
- **Isolamento**: Ogni modulo è indipendente e testabile
- **Interfacce chiare**: Contratti ben definiti tra moduli

### `wiki/topics/clear-artisan.md` — Topic clear-artisan


# Topic clear-artisan

Sintesi automatica di 3 documenti (chiave `clear-artisan`).

## ClearArtisanDebugbarFilesAction

_Fonte: `contracts/clear-artisan-debugbar-files-action.md`_

# ClearArtisanDebugbarFilesAction

Cancella i file JSON di Debugbar in `storage/debugbar` e restituisce un messaggio di esito. Sostituisce `ArtisanService::debugbarClear()`. Codice: `app/Actions/Artisan/ClearArtisanDebugbarFilesAction.php:13-29`.

## Input

- Nessuno (`execute()`, riga 17). Il percorso è fisso: `storage_path('debugbar')`.

## Output

- `string`: `Debugbar Storage cleared! (N Files )`, dove `N` è il numero di file trovati nella cartella (riga 27).

### `wiki/topics/console-commands.md` — Topic console-commands


# Topic console-commands

Sintesi automatica di 3 documenti (chiave `console-commands`).

## console-commands-links

_Fonte: `note-codice/console-commands-links.md`_

https://dev.to/ramyh/create-your-own-laravel-make-commands-422l

## console-commands-workerstop

_Fonte: `note-codice/console-commands-workerstop.md`_

<?php

/**
 * @see https://www.egeniq.com/blog/how-gracefully-stop-laravel-cli-command
 */

### `wiki/topics/export-xls.md` — Topic export-xls


# Topic export-xls

Sintesi automatica di 5 documenti (chiave `export-xls`).

## ExportXlsByCollection

_Fonte: `contracts/export-xls-by-collection.md`_

# ExportXlsByCollection

Esporta una collezione in Excel: `execute` produce un download, `executeWithSpreadsheet` scrive un file su disco.

Codice: `app/Actions/Export/ExportXlsByCollection.php:21-138`.

## Input

- `Collection|EloquentCollection $collection`.
- `string $filename` (default `test.xlsx`), `?string $transKey`, `array $fields`: chiave intera → percorso; chiave stringa → percorso con intestazione esplicita.


### `wiki/topics/get-current.md` — Topic get-current


# Topic get-current

Sintesi automatica di 5 documenti (chiave `get-current`).

## GetCurrentRouteActionNameAction

_Fonte: `contracts/get-current-route-action-name-action.md`_

# GetCurrentRouteActionNameAction

Restituisce il nome del metodo del controller della route corrente, in snake_case. Codice: `app/Actions/Route/GetCurrentRouteActionNameAction.php`.

## Input

- Nessuno. Legge la route corrente.

## Output

- `string`: metodo dopo `@`, senza namespace e senza suffisso `Controller`, in snake_case.

### `wiki/topics/get-model.md` — Topic get-model


# Topic get-model

Sintesi automatica di 5 documenti (chiave `get-model`).

## GetModelByModelTypeAction

_Fonte: `contracts/get-model-by-model-type-action.md`_

# GetModelByModelTypeAction

Restituisce un modello dal suo tipo morph e, se dato, dal suo id. Codice: `app/Actions/GetModelByModelTypeAction.php` (classe a riga 18, `execute()` a riga 21).

## Input

- `string $model_type`: tipo morph.
- `?string $model_id`: id opzionale.

## Output


### `wiki/topics/get-module.md` — Topic get-module


# Topic get-module

Sintesi automatica di 6 documenti (chiave `get-module`).

## GetModuleConfigAction

_Fonte: `contracts/get-module-config-action.md`_

# GetModuleConfigAction

Carica il file di configurazione `{config}.php` della cartella `config` di un modulo e restituisce il suo array con sole chiavi stringa. Codice: `app/Actions/Module/GetModuleConfigAction.php:10-45`.

## Input

- `string $moduleName`: nome del modulo (`execute`, riga 17).
- `string $config`: nome del file senza estensione (riga 17).

## Output


### `wiki/topics/get-tenant.md` — Topic get-tenant


# Topic get-tenant

Sintesi automatica di 3 documenti (chiave `get-tenant`).

## GetTenantClassAction

_Fonte: `contracts/get-tenant-class-action.md`_

# GetTenantClassAction

Restituisce la classe del modello Tenant. Sostituisce `Modules\Xot\Services\XotService::getTenantClass()`. Codice: `app/Actions/Xot/GetTenantClassAction.php` (classe a riga 16, `execute()` a riga 21).

## Input

- Nessuno.

## Output

- `class-string<Model>`: sempre `Tenant::class`.

### `wiki/topics/get-theme.md` — Topic get-theme


# Topic get-theme

Sintesi automatica di 3 documenti (chiave `get-theme`).

## GetThemeAction

_Fonte: `contracts/get-theme-action.md`_

# GetThemeAction

Restituisce il nome del tema attivo letto da `config('theme.active')`. Codice: `app/Actions/Theme/GetThemeAction.php`.

## Input

- Nessuno. `execute()` non ha parametri; legge la config.

## Output

- `string`: il valore di `theme.active` se è una stringa, altrimenti `'default'`.

### `wiki/topics/get-view.md` — Topic get-view


# Topic get-view

Sintesi automatica di 6 documenti (chiave `get-view`).

## GetViewAction

_Fonte: `contracts/get-view-action.md`_

# GetViewAction

Risolve il nome della vista Blade da un file o dal chiamante, con priorità al tema pubblico. Codice: `app/Actions/GetViewAction.php` (classe a riga 15, `execute()` a riga 23).

## Input

- `string $tpl = ''`: suffisso opzionale di vista.
- `string $file0 = ''`: percorso del file; se vuoto si usa il chiamante.

## Output


### `wiki/topics/laraxot-architecture.md` — Topic laraxot-architecture


# Topic laraxot-architecture

Sintesi automatica di 4 documenti (chiave `laraxot-architecture`).

## Laraxot Architecture Rules - Xot Module

_Fonte: `architecture/laraxot-architecture-rules.md`_

# Laraxot Architecture Rules - Xot Module

## 🎯 Regole Fondamentali Laraxot

### 1. **MAI estendere direttamente classi Filament**
```php
// ❌ SBAGLIATO - Mai estendere direttamente
class MyPage extends ViewRecord
class MyPage extends CreateRecord  
class MyPage extends EditRecord
class MyPage extends ListRecords

### `wiki/topics/pdf-by.md` — Topic pdf-by


# Topic pdf-by

Sintesi automatica di 3 documenti (chiave `pdf-by`).

## PdfByHtmlAction_Portrait

_Fonte: `contracts/pdf-by-html-action-portrait.md`_

# PdfByHtmlAction_Portrait

Variante di `Export\PdfByHtmlAction` con orientamento fisso verticale (`P`) e senza parametro `orientation`.

Codice: `app/Actions/Export/PdfByHtmlAction_Portrait.php:12-37`.

## Input

- `string $html`, `string $filename` (default `my_doc.pdf`), `string $disk` (default `cache`), `string $out` (default `download`).

## Output

### `wiki/topics/phpstan-fixes.md` — Topic phpstan-fixes


# Topic phpstan-fixes

Sintesi automatica di 6 documenti (chiave `phpstan-fixes`).

## Correzioni PHPStan Livello 7 - Modulo Xot

_Fonte: `consolidated/phpstan/phpstan-fixes-1-1.md`_

# Correzioni PHPStan Livello 7 - Modulo Xot

Questo documento traccia gli errori PHPStan di livello 7 identificati nel modulo Xot e le relative soluzioni implementate.

## Errori Identificati

### 1. Errore in Helpers/Helper.php

```
Line 406: Call to function is_array() with array{0?: string, 1?: 'container'|'item', 2?: numeric-string} will always evaluate to true.
```

### `wiki/topics/phpstan-modules.md` — Topic phpstan-modules


# Topic phpstan-modules

Sintesi automatica di 4 documenti (chiave `phpstan-modules`).

## Handoff — PHPStan Modules zero (incolla in nuova chat)

_Fonte: `bmad/stories/phpstan-modules-zero-handoff.md`_

# Handoff — PHPStan Modules zero (incolla in nuova chat)

## 0. Stato corrente (timeline 2026-11-24)

| Quando | Gate ufficiale (neon di default, **senza `-c`**) | Nota |
|--------|--------------------------------------------------|------|
| **~21:07** | **`file_errors=3`**, tutti Notify `trait.unused` (`HasNotificationRateLimiting`, `HasNotificationTracking`, `HasTenantNotifications`) | Swarm fixing; sync era su **ptvx Tenant**, non pizza → riparazione OK |
| **~21:18** | **`file_errors=0`** | Wire: `GenericNotification`←rate+tracking; `Notification`+`TenantNotifiable`←tenant. Hub: [gene

### `wiki/topics/store-has.md` — Topic store-has


# Topic store-has

Sintesi automatica di 4 documenti (chiave `store-has`).

## HasManyAction

_Fonte: `contracts/store-has-many-action.md`_

# HasManyAction

Crea un figlio della relazione `hasMany`. Codice: `app/Actions/Model/Store/HasManyAction.php` (classe a riga 17, `execute()` a riga 17).

## Input

- `Model $_model`: non usato.
- `RelationDTO $relationDTO`: `rows` deve essere `HasMany`; `data` sono gli attributi di un figlio.

## Output


### `wiki/topics/store-morph.md` — Topic store-morph


# Topic store-morph

Sintesi automatica di 4 documenti (chiave `store-morph`).

## MorphManyAction

_Fonte: `contracts/store-morph-many-action.md`_

# MorphManyAction

Stub per la creazione di una `morphMany`: non implementato. Codice: `app/Actions/Model/Store/MorphManyAction.php` (classe a riga 15, `execute()` a riga 15).

## Input

- `Model $_model`, `RelationDTO $_relationDTO`: non usati.

## Output

- Nessuno: lancia sempre.

### `wiki/topics/stories:services-to-actions-xot-.md` — Topic stories:services-to-actions-xot-


# Topic stories:services-to-actions-xot-

Sintesi automatica di 3 documenti (chiave `stories:services-to-actions-xot-`).

## [STORY] Xot: ArtisanService e Services/Artisan verso Actions

_Fonte: `stories/services-to-actions-xot-artisan.story.md`_

# [STORY] Xot: ArtisanService e Services/Artisan verso Actions

## Richiesta

Epic "niente Services, mixed ultima spiaggia, const in tipi adatti" (2026-10-08), cluster Xot-artisan: `app/Services/ArtisanService.php`, `app/Services/Artisan/**` e le copie in `app/Actions/**`. Stabilire quale copia e' viva, consolidare, convertire le mappe comando -> metodo in enum, tenere invariati i valori di `act` (sono l'API di chi li invoca).

## Analisi: tre copie dello stesso codice, nessun chiamante di produzione

La story [18.1](./18.1.xot-services-to-actio

### `wiki/topics/update-has.md` — Topic update-has


# Topic update-has

Sintesi automatica di 4 documenti (chiave `update-has`).

## HasManyAction

_Fonte: `contracts/update-has-many-action.md`_

# HasManyAction

Aggiorna i figli di una `hasMany` e ne gestisce il collegamento al padre. Codice: `app/Actions/Model/Update/HasManyAction.php` (classe a riga 20, `execute()` a riga 25).

## Input

- `Model $model`: il padre.
- `RelationData $relationDTO`: `rows` è `HasMany`; `data` è un array con `to`/`from` oppure una lista di figli con chiave primaria.

## Output


### `wiki/topics/update-morph.md` — Topic update-morph


# Topic update-morph

Sintesi automatica di 4 documenti (chiave `update-morph`).

## MorphManyAction

_Fonte: `contracts/update-morph-many-action.md`_

# MorphManyAction

Aggiorna i figli di una `morphMany` e li riassocia al padre con `saveMany()`. Codice: `app/Actions/Model/Update/MorphManyAction.php` (classe a riga 17, `execute()` a riga 23).

## Input

- `Model $model`: il padre.
- `RelationDTO $relationDTO`: `data` è `[]` oppure una lista di figli, ciascuno con la chiave primaria.

## Output


### `wiki/troubleshooting/git-merge-conflict-inventory.md` — Git Conflict Inventory


# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Xot
- Files with conflict markers: 66

## Files

- docs/ai-prompt-fundamental.md
- docs/base-model.md
- docs/chartjs-datalabels-xot-integration.md
- docs/code-quality-improvements-summary-.md
- docs/common-filament-trait-conflicts-2-1.md
- docs/comprehensive-chart-pdf-guide.md
- docs/comprehensive-code.md
- docs/comprehensive-improvement-recommendations.md
- docs/consolidated/code-quality-2-1.md
- docs/consolidated/testing-best-practices-uppercase-1.md
- docs/contracts-and-interfaces.md
### `bmad/architecture.md` — Xot — architettura


# Xot — architettura

> **SUMMARY**: Indice e mappa reale dell'architettura del modulo Xot (679 file PHP in `app/`, 286 test). Gli shard specialistici sono in `architecture/`; qui si trova la visione d'insieme e i riferimenti verificati.

## Scopo del modulo

Modulo base con funzionalità core e strutture fondamentali. Tutti i 46 moduli della piattaforma Laraxot derivano da Xot: modelli, risorse Filament, Action, trait e provider. Le modifiche a Xot si propagano a tutti i consumatori. Verificabile in `module.json` (`laravel/Modules/Xot/module.json`) e in `app/Providers/XotBaseServiceProvider.php`.

## Inventario verificato

- PHP in `app/`: 679 file (verificato via `find app -name "*.php" | wc -l`).
- Test PHP in `tests/`: 286 file.
- Aree applicative principali: `Actions`, `Filament`, `Mo

### `stories/0230-auditcoverage-guard-hardening-24.story.md` — auditcoverage-guard-hardening-2026-09-24

# auditcoverage-guard-hardening-2026-09-24

## Perché

Follow-up di `Rating/auditcoverage-reinjection-2026-09-24`, su richiesta dell'utente di
migliorare quello che si può migliorare. Due guasti in una sessione (scaffold reiniettato
dal merge, harness Xot cancellati) che la guardia esistente non vedeva.

## Fatto

1. `bashscripts/tools/ensure-audit-coverage-gitignore.sh` (e il wrapper `audit-no-audit-coverage-dir.sh`):
   - `REMOTE:`: cartella vietata tracciata su `@{upstream}` (ref locali, nessun fetch);
   - `HARNESS:`: mancano i 5 `Modules/Xot/tests/*Coverage.php` canonici (story 5.28);
   - `[ -d "$pkg" ] || continue`: il glob senza match dava un falso `GITIGNORE incompleto`.
   Test sandbox (repo bare + upstream con `tests/AuditCoverage`, Xot senza harness): entrambi rilevati, exit 1.

### `stories/0238-gettable-methods-cleanup-independent-verification-29.story.md` — Verifica indipendente — hook `getTable*` nelle List page


# Verifica indipendente — hook `getTable*` nelle List page

## Obiettivo del task ricevuto

Enumerare tutti i moduli/temi, trovare le `Pages/List*.php` con hook `getTable*`
residui non delegati a una `Tables/<Plurale>Table.php` (SSoT), correggerle dove sicuro,
documentare dove bloccato, scrivere/estendere la regola canonica.

## Cosa ho trovato lavorando in autonomia

Scansione `grep`-based (definizioni reali di funzione, non commenti) su
`laravel/Modules/*` + `laravel/Themes/*`, pattern `*/Pages/*List*.php` (intercetta sia
`List*.php` che `BaseList*.php`): **6 violazioni, tutte in `Ptv`** (dettaglio in
`docs/wiki/audits/getTable-methods-audit-2026-09-29.md`).

Prima di correggerle ho controllato lock/claim (`bashscripts/lock/`, `docs/chat/*.md`,
story esistenti per soggetto) e trovato la

### `code-quality-2.md` — Qualita' del codice e PHPStan


# Qualita' del codice e PHPStan

Sintesi delle regole di qualita' dei moduli. Il gate e' uno solo e i fix si fanno alla radice: una soppressione non e' un fix.

## Standard di codice

- `declare(strict_types=1);` in ogni file PHP (guardia: regola `strict` di `tests/Arch/ArchitectureTest.php`, con il debito in `tests/Arch/debt.php`).
- Tipi nativi su parametri, ritorni e proprieta'; array e collection con shape o generics nel docblock (`HasMany<TRelated, $this>`, `list<string>`, `array<string, mixed>`).
- **`mixed` solo come ultima spiaggia** ([ADR 0015](../adr/0015-mixed-solo-come-ultima-spiaggia.md)): tipi veri, narrowing al confine (input esterni, JSON, config),
  motivazione scritta. Per i cast sicuri esistono le Action `Modules\Xot\Actions\Cast\Safe*CastAction` (`String`, `NullableString

### `laraxot-migration-philosophy-summary.md` — Filosofia delle migrazioni Laraxot


# Filosofia delle migrazioni Laraxot

**Un modello, una tabella, una migrazione owner, un modulo.** Ogni modello Eloquent persistente ha una sola migrazione di creazione, nel modulo che possiede
il modello; l'evoluzione dello schema sono migrazioni additive successive. Mai due `create_<tabella>_table.php` per la stessa tabella.

## Perche'

- una sola fonte per lo schema: nessuna ambiguita' su quale migrazione definisce la tabella "vera", ordine di esecuzione identico in ogni ambiente;
- il modello si deduce dal nome del file: `XotBaseMigration::getModelClass()` ricava la classe da `{timestamp}_create_{modello_snake_plurale}_table.php`
  (namespace `Modules\<Modulo>\Models\<Modello>`), quindi il nome file segue il **modello**, non la tabella fisica;
- connessione e nome tabella arrivano d

### `module-structure.md` — Struttura dei moduli


# Struttura dei moduli

## Layout

```
laravel/Modules/<Modulo>/
  app/            tutto il PHP di produzione (Actions, Datas, Enums, Filament, Http, Models, Providers, ...)
  config/         config.php obbligatorio
  database/       migrations/ factories/ seeders/
  docs/           documentazione del modulo (vedi docs-conventions.md)
  lang/           traduzioni (i moduli traducono da lang/; i temi da resources/lang)
  public/         asset pubblici del modulo
  resources/      views/, svg/ (icone), assets/
  routes/         web.php e api.php, sempre presenti
  tests/          Unit/ Feature/ Arch/ (Pest)
  module.json  composer.json  README.md  CHANGELOG.md  _module_<nome>_fila5.code-workspace
```

- **Tutto il PHP sta sotto `app/`**: nessuna cartella di codice in root. nwidart mappa `ap

### `quality-analysis/phpstan-modules-snapshot.md` — PHPStan Analysis and Legacy Cleanup (2026-05-13)


# PHPStan Analysis and Legacy Cleanup (2026-05-13)

## Overview
As part of the continuous quality improvement process, a PHPStan analysis was performed on all modules. This led to the discovery of architectural violations and legacy misplaced directories that were interfering with the static analysis and potentially causing runtime confusion.

## Misplaced Directories Removed
The following directories were identified as misplaced/legacy (existing outside the standard `app/` structure) and were removed:
- `laravel/Modules/Activity/Filament/`
- `laravel/Modules/Xot/Filament/`

These directories contained files that were either duplicates of those in `app/Filament/` or legacy versions extending non-existent classes (e.g., `Filament\Schemas\ConfiguredSchema`).

## Core Principles Reaffirmed
-

### `serviceprovider-minimal-structure.md` — Struttura minima dei ServiceProvider di modulo


# Struttura minima dei ServiceProvider di modulo

**Un provider di modulo dichiara solo identita' e posizione; il resto lo fa la base.** Aggiungere `boot()` o `register()` e' ammesso solo se c'e' logica propria.

## Il provider principale

```php
namespace Modules\Meetup\Providers;

use Modules\Xot\Providers\XotBaseServiceProvider;

class MeetupServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Meetup';            // PascalCase, obbligatorio (vuoto => eccezione)
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
}
```


### `stories/8.1-phpstan-l10-error-categorization-207.story.md` — BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)


# BMAD Story 8.1: PHPStan L10 Error Categorization (207 Remaining Errors)

**Status**: COMPLETE (Analysis Phase)  
**Date**: 2026-10-06  
**Owner**: Claude Haiku 4.5 (Agent)  
**Parent Epic**: PHPStan Level 10 Systematic Resolution  


## Problem Statement

After resolving 25 errors in Phase 7, 207 errors remain across the Laravel monorepo at PHPStan L10 strict level. These errors are unstructured in bulk; without categorization, prioritization is impossible.

**Goal**: Categorize all 207 errors by module, error type, and pattern to identify:
1. High-impact quick wins
2. Root-cause families (not per-file symptoms)
3. Rational resolution sequence


## Analysis Output

### `testing.md` — Test: Pest, difese del database, architettura


# Test: Pest, difese del database, architettura

## Regole

1. **Solo Pest**, mai PHPUnit diretto ([ADR 0003](../adr/0003-pest-as-test-runner.md)). I test stanno nel modulo che possiede il codice: `laravel/Modules/<Modulo>/tests/{Unit,Feature,Arch}`;
   non si aggiungono test in `laravel/tests/`. I test dell'applicazione e del tema stanno in `Modules/Meetup/tests` (suite `Project`, quella che blocca la CI:
   `vendor/bin/pest --testsuite=Project`); la suite `Modules` copre `Modules/*/tests/Unit` e `Modules/*/tests/Feature` (`laravel/phpunit.xml`).
2. **TestCase legato nel file**: ogni file di test dichiara `uses(TestCase::class);` (e non un `uses()->in()` nel `Pest.php` del modulo, che il runner root non
   carica). Cosi' i runner di radice e di modulo si comportano allo stesso modo e PHPSta


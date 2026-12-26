---
title: "UI · Storie e requisiti parte d"
type: reference
qmd: "UI Storie e requisiti parte d indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# UI · Storie e requisiti parte d

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Story condensate](#stories-log-3b3f08630c) · `digests/stories-log.md`
- [UI Module Roadmap](#readme-c274e4859c) · `roadmap/README.md`
- [bottlenecks](#bottlenecks-0674073caf) · `roadmap/bottlenecks.md`
- [component system](#component-system-445982c6b0) · `roadmap/component-system.md`
- [Sistema Componenti UI](#component-system-ddccc4d4fb) · `roadmap/component_system.md`
- [form component](#form-component-f3a1891d4a) · `roadmap/form-component.md`
- [form components](#form-components-e8027a317b) · `roadmap/form-components.md`
- [Form Component](#form-component-ef9689bf7b) · `roadmap/form_component.md`
- [theme system](#theme-system-6de9b1da58) · `roadmap/theme-system.md`
- [Sistema di Theming](#theme-system-95712a8ea9) · `roadmap/theme_system.md`
- [roadmap](#roadmap-51abe96bc4) · `roadmap.md`
- [STORY —  !-- problema + soluzione in una riga --](#0000-template-story-db2282d44a) · `stories/0000-template.story.md`
- [Audit qualita' modulo UI](#0028-audit-qualita-story-9e14ca6133) · `stories/0028-audit-qualita.story.md`
- [UI Module — Table Audit and $model Property](#0030-continuation-2-story-21d4b48513) · `stories/0030-continuation-2.story.md`
- [UI Module — Table Audit and $model Property](#0030-continuation-2-story-21d4b48513) · `stories/0031-continuation.story.md`
- [Story: componenti riutilizzabili schema.org](#0033-schema-org-reusable-components-story-7c9ad7e661) · `stories/0033-schema-org-reusable-components.story.md`
- [UI — baseline BMAD e analisi completa](#0037-module-bmad-audit-2-story-2b3ba26235) · `stories/0037-module-bmad-audit-2.story.md`
- [Fix PHPStan Level 10 Errors in UI Module](#0038-phpstan-ui-fixes-story-a06c20085e) · `stories/0038-phpstan-ui-fixes.story.md`
- [Story: componenti riutilizzabili schema.org](#0033-schema-org-reusable-components-story-7c9ad7e661) · `stories/0057-schema-org-reusable-components.story.md`
- [UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)](#19-ui-merge-conflict-resolution-story-a7c080ac3f) · `stories/19.UI-merge-conflict-resolution.story.md`
- [Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)](#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [Cookiebar visual audit and accessibility compliance](#cookiebar-visual-audit-story-087f2f3ec4) · `stories/cookiebar-visual-audit.story.md`
- [Riordino della docs del modulo UI](#docs-organization-ui-story-0d093498ca) · `stories/docs-organization-ui.story.md`
- [UI: studio del modulo e riordino degli ingressi docs](#docs-ui-studio-e-ingressi-story-9d1056730c) · `stories/docs-ui-studio-e-ingressi.story.md`
- [Componenti riusabili per card contenuti](#inbound-content-cards-story-9dcc25a253) · `stories/inbound-content-cards.story.md`
- [STORY  PHPStan zero errori: modulo UI](#phpstan-zero-errors-ui-story-085825b5c4) · `stories/phpstan-zero-errors-ui.story.md`
- [Via le traduzioni segnaposto dai file di lingua](#placeholder-translations-cleanup-story-b8b56ad661) · `stories/placeholder-translations-cleanup.story.md`
- [Fix PSR-4 namespace, duplicate fixture and dead test enum in UI](#psr-4-naming-and-dead-code-story-bac30a8140) · `stories/psr-4-naming-and-dead-code.story.md`
- [STORY  Services -  Actions nel modulo UI (residui riapparsi)](#services-to-actions-ui-story-06e4a1e8bb) · `stories/services-to-actions-ui.story.md`
- [ui audit](#ui-audit-29c214264c) · `stories/ui-audit.md`
- [UI: contratto Filament, ritiro del Toast Livewire e copie risorte](#ui-filament-contract-and-livewire-retire-story-50e0ceb728) · `stories/ui-filament-contract-and-livewire-retire.story.md`
- [UI Module BMAD Setup](#ui-module-bmad-setup-story-57ebaa11f3) · `stories/ui-module-bmad-setup.story.md`

<a id="stories-log-3b3f08630c"></a>

## Story condensate

Fonte `digests/stories-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
~~~

</details>

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show a8166970f0ba:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Regressione marker di conflitto nel modulo UI — 316 file

`stories/0020-merge-markers-regressione-c89696dc.story.md` · done

**Story ID:** 5.12
**Epic:** 5 — Code Quality & Infrastructure
**Status:** done
**Created:** 2026-08-27
**Precedente:** 5.8 merge-conflict-markers-cleanup — stessa causa, chiusa il 18 agosto 2026 e **rientrata**

**Story**

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` misura il codice invece di fermarsi sui `phpstan.parse`, e
`git status` torna a funzionare nel repo del modulo**.

La 5.8 aveva chiuso lo stesso problema il 18 agosto limitandosi a `Modules/**/*.php`.
Il 27 agosto alle 09:12:51 i marker sono rientrati su **316 file**, di cui 292 `.md`,
20 `.php`, 2 `.gitignore`, 1 `.json` e 1 `.gitattributes`. Il `.gitattributes` rotto
faceva fallire ogni comando git nel modulo con […]

## Rimuovere i marker di conflitto git committati nel modulo UI

`stories/0021-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

**Story**

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

**Acceptance Criteria**

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `git grep -ln '^<<<<<<< \|^>>>>>>> ' -- 'Modules/**/*.php'` non restituisce nulla.
2. `php -l` passa su tutti i file toccati. […]

## UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)

`stories/0022-ui-phpstan-fix.story.md` · done · 2026-09-23

**Story**

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

**Baseline (2026-09-07, sessione corrente)**

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/INDEX.md` ne' lock

`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md` ne' lock […]

## Convert app/Services to QueueableAction (no-services-rule)

`stories/0023-ui-services-to-actions.story.md` · done · 2026-12-16

Enforce the repo-wide "no `app/Services/*Service` classes" rule (`bashscripts/ai/wiki/rules/no-services-rule.md`, status RELIGION) inside `Modules/UI`.

**Census**

`find Modules/UI/app/Services -name "*.php"` → exactly one active file: `app/Services/UIService.php`.

Also present but explicitly out of scope (not `.php`, dead archives from an earlier, never-fully-executed 2026-07 migration attempt — see `docs/wiki/concepts/ui-services-support-to-actions.md`): `ComponentService.php.bak`, `ThemeService.php.bak`, `UIService.php.bak`, `Map/NullMapService.php.bak`, `Map/NullGeocodingService.php.bak`. Left untouched — not requested by this task, and renaming/deleting `.bak` files is not a call-site-bearing change.

**Classification table**

| Old path / class | Kind | Reasoning | New path / class | Call sites updated |
|---|---|---|---|---| […]

## Audit igiene root — limite 6 file .md in Modules/UI

`stories/0024-ui-root-md-file-limit-audit.story.md` · done · 2026-12-16

**Contesto**

Regola canon (`bashscripts/docs/prompts/03-quality-gates.md`, sezione "Igiene root modulo/tema"): la root di ogni modulo ha al massimo 6 file `.md` (README + poche pagine canoniche). Verifica del 2026-09-07: `laravel/Modules/UI/` aveva 31 file `.md` in root, 25 in eccesso rispetto alla soglia. `.txt` in root = 0 (già conforme).

**Analisi preliminare**

Prima di spostare qualunque file è stato letto integralmente il contenuto dei 31 file di root e confrontato con l'albero `docs/` già esistente (che contiene già centinaia di varianti duplicate documentate e volutamente non toccate da `docs-index-audit.story.md`, status done). […]

## Risolve conflitti README + consolida docs/architecture case-dupes

`stories/0025-ui-readme-architecture-conflict-cleanup.story.md` · done-partial · 2026-12-16

**Contesto**

Continuazione di un cleanup igiene-root del modulo (max 1 `.code-workspace`, max 5 `.md`
in root) che aveva spostato `ARCHITECTURE.md`/`TESTING.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`

in root) che aveva spostato `architecture.md`/`testing.md`/`GETTING_STARTED.md`/`PHILOSOPHY.md`
dalla root a `docs/root-md-files/`, segnalando ma non risolvendo due problemi fuori scope
in quel momento: marker di conflitto non risolti in `README.md` di root e una famiglia di
file case/name-duplicati sotto `docs/architecture*`.

Root cause nota (non ri-derivata, gia' documentata): `docs/sprint-status.yaml` story
`5.122-gitmodules-sync-2026-09-15-safe-subset` (done-partial) — un daemon locale di
auto-commit ("Marco Xot", msg ".") a volte fa merge col remote divergente e COMMITTA
marker di conflitto non risolti; UI era stata esplicitamente deferred in quella sessione […]

## UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)

`stories/0026-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** 5.8, 5.12

**Problema**

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

**Regola di risoluzione adottata**

- `HEAD` e' la baseline: il codice con cui `phpstan analyse Modules` termina a zero errori. […]

## [STORY] Services -> Actions nel modulo UI (residui riapparsi)

`stories/0027-services-to-actions-ui.story.md` · done · 2026-10-08

**Richiesta**

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

**Analisi (lo scopo, non il messaggio)**

La story di settembre `ui-services-to-actions` aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/ComponentService` | classe vuota (solo docblock) | nessuno | […]

## UI: marker del sync laraxot/dev nei nove file PHP di app/

`stories/0029-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** 19, 5.12

**Obiettivo**

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

**Risoluzione per file**

| File | Scopo | Esito | Righe scartate |
|---|---|---|---| […]

## Story: bonifica marker merge residui modulo UI

`stories/0036-git-status-fleet-merge-markers-ui.story.md` · done · 2026-10-23

- Zero marker fuori code fence in tutto il modulo (awk detection identica allo script).
- 438 file modificati nel worktree, **nessun commit eseguito** (da committare a valle del fleet).

## UI — swarm cluster3 PHPStan 2026-10-06

`stories/0039-cluster3-phpstan-swarm-2.story.md` · done · 2026-12-16

**Scopo modulo**

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

**Errori rilevati**

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

**Verifiche eseguite**

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):
  legittimo, non ripristinato.

**Skip documentati (lock / lavoro peer attivo)**

- `app/View/Components/Render/Blocks.php` modificato da peer (unstaged): […]

## UI — swarm cluster3 PHPStan 2026-10-06

`stories/0040-cluster3-phpstan-swarm.story.md` · done · 2026-12-16

**Scopo modulo**

UI = componenti Blade, View Component, Action di rendering, layout e asset
condivisi dei pannelli Filament. Nessuna logica di dominio: solo presentazione.

**Errori rilevati**

0 errori introdotti da questo agente. Nessun fix applicato (vedi skip).

**Verifiche eseguite**

- `php -l` su tutti i file PHP del modulo: verde.
- Story `1.4-phpstan-ui-fixes` (kilo, 2026-10-01): premessa superata.
  `Modules\Ptv\Enums\WorkerType` esiste, ma il modulo UI non lo referenzia
  piu: 0 occorrenze di `Modules\Ptv` in `app/` e `tests/`, sostituito dalla
  fixture locale `tests/Fixtures/UiGroupColumnTypeEnum.php`.
- `UiPhpstanTraitProbes.php` cancellato da peer (cleanup probe, unstaged):
  legittimo, non ripristinato.

**Skip documentati (lock / lavoro peer attivo)**

- `app/View/Components/Render/Blocks.php` modificato da peer (unstaged): […]

## UI guest header e layout pubblico

`stories/0041-ui-guest-header-ux.story.md` · done · 2026-12-16


**Obiettivo funzionale**

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

**Correzioni**

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

**Verifica**

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.


## STUB → 0012-idcolumn-mandatory-filament-tables

`stories/0042-idcolumn-mandatory-filament-tables.story.md` · superseded · 2026-12-16

SSoT: 0012-idcolumn-mandatory-filament-tables.story.md.

La versione precedente prescriveva l'hook `getSigmaTableColumns()` per le foglie Sigma:
sbagliato (API parallela al contratto Filament `getTableColumns()`, ADR Ptv 0005) e
riportato in vita dai merge finché il testo restava qui. Storico: git.


## UI guest header e layout pubblico

`stories/0043-ui-guest-header-ux-2.story.md` · done · 2026-12-16


**Obiettivo funzionale**

Le pagine pubbliche devono essere navigabili senza sessione autenticata. Il
header non deve leggere dati utente o mostrare link protetti ai guest; deve
offrire CTA chiare per Login e Register.

**Correzioni**

- `header.blade.php`: navigazione protetta solo per utenti autenticati;
  dropdown profilo solo sotto `@auth`; CTA guest Login/Register; attributi
  ARIA sul menu e sul toggle.
- Homepage Four: usa il layout guest invece del layout app autenticato.

**Verifica**

- `php artisan view:cache`: OK.
- `GET /it`: HTTP 200 senza `Attempt to read property`.
- Regola second brain applicata: layout guest per pagine pubbliche, app per
  pagine autenticate.


## Direttive Filament nel layout UI (progetti senza Cms)

`stories/0044-filament-layout-directives.story.md` · done · 2026-11-16

**Contesto**

In alcuni progetti del portfolio (es. PTVX, solo pannello) il modulo `Cms` **non** è
presente e non va introdotto: i percorsi `Modules/Cms/resources/views/components/head.blade.php`
e `foot.blade.php` lì non esistono. Il contratto Filament 5 si impara dai progetti front office
che hanno `Cms` (`head`/`foot`) e si applica ai layout **reali** del progetto: `UI` e `User`.

Fonte: [Configuring your layout](https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout).

**Regola funzionale**

Nei layout Blade che ospitano componenti Filament/Livewire (stessi obblighi di
`cms::head` / `cms::foot` altrove):

1. `@filamentStyles` in `<head>` (prima del CSS Vite del tema/app).
2. `@livewire('notifications')` a fine body **senza** `@auth`.
3. `@filamentScripts` a fine `<body>`.

**Layout owner […]**

## UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)

`stories/0047-ui-phpstan-fix.story.md` · done · 2026-09-23

**Story**

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

**Baseline (2026-09-07, sessione corrente)**

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/INDEX.md` ne' lock

`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md` ne' lock […]

## UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)

`stories/0048-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** 5.8, 5.12

**Problema**

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

**Regola di risoluzione adottata**

- `HEAD` e' la baseline: il codice con cui `phpstan analyse Modules` termina a zero errori. […]

## UI: marker del sync laraxot/dev nei nove file PHP di app/

`stories/0049-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** 19, 5.12

**Obiettivo**

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

**Risoluzione per file**

| File | Scopo | Esito | Righe scartate |
|---|---|---|---| […]

## Regressione marker di conflitto nel modulo UI — 316 file

`stories/0050-merge-markers-regressione-c89696dc.story.md` · done · 2026-12-16

**Story ID:** 5.12
**Epic:** 5 — Code Quality & Infrastructure
**Status:** done
**Created:** 2026-08-27
**Precedente:** 5.8 merge-conflict-markers-cleanup — stessa causa, chiusa il 18 agosto 2026 e **rientrata**

**Story**

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` misura il codice invece di fermarsi sui `phpstan.parse`, e
`git status` torna a funzionare nel repo del modulo**.

La 5.8 aveva chiuso lo stesso problema il 18 agosto limitandosi a `Modules/**/*.php`.
Il 27 agosto alle 09:12:51 i marker sono rientrati su **316 file**, di cui 292 `.md`,
20 `.php`, 2 `.gitignore`, 1 `.json` e 1 `.gitattributes`. Il `.gitattributes` rotto
faceva fallire ogni comando git nel modulo con […]

## Rimuovere i marker di conflitto git committati nel modulo UI

`stories/0051-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

**Story**

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

**Acceptance Criteria**

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `git grep -ln '^<<<<<<< \|^>>>>>>> ' -- 'Modules/**/*.php'` non restituisce nulla.
2. `php -l` passa su tutti i file toccati. […]

## [STORY] Services -> Actions nel modulo UI (residui riapparsi)

`stories/0052-services-to-actions-ui.story.md` · done · 2026-10-08

**Richiesta**

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

**Analisi (lo scopo, non il messaggio)**

La story di settembre `ui-services-to-actions` aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/ComponentService` | classe vuota (solo docblock) | nessuno | […]

## Story: bonifica marker merge residui modulo UI

`stories/0059-git-status-fleet-merge-markers-ui.story.md` · done · 2026-10-23

- Zero marker fuori code fence in tutto il modulo (awk detection identica allo script).
- 438 file modificati nel worktree, **nessun commit eseguito** (da committare a valle del fleet).

## UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)

`stories/0062-ui-phpstan-fix.story.md` · done · 2026-09-23

**Story**

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

**Baseline (2026-09-07, sessione corrente)**

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/INDEX.md` ne' lock

`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md` ne' lock […]

## UI: fix errori PHPStan reali (method.staticCall su getFormSchema instance)

`stories/0063-ui-phpstan-fix.story.md` · done · 2026-09-23

**Story**

Come owner UI, voglio che `Modules/UI` sia PHPStan-green (0 errori reali) seguendo il
workflow "PHPStan zero" (`bashscripts/docs/prompts/03-quality-gates.md`), senza ignore,
baseline, o modifiche a `phpstan.neon`.

**Baseline (2026-09-07, sessione corrente)**

All'avvio sessione il modulo aveva gia' un working tree condiviso con WIP non mio: 7 file
in `app/Filament/Blocks/` (`Category.php`, `Contact.php`, `Image.php`, `Navigation.php`,
`Page.php`, `Post.php`, `Slider.php`) con `getFormSchema()` convertito da
`public static function` a `public function`, allineandosi alla convenzione repo-wide
(`$this->getFormSchema()`, usata in `XotBaseResource`, `XotBasePage`, `XotBaseWidget`,
`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/INDEX.md` ne' lock

`XotBaseRelationManager`). Nessun claim attivo trovato in `docs/chat/index.md` ne' lock […]

## UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)

`stories/0064-ui-merge-conflict-resolution.story.md` · done · 2026-10-07

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** 5.8, 5.12

**Problema**

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

**Regola di risoluzione adottata**

- `HEAD` e' la baseline: il codice con cui `phpstan analyse Modules` termina a zero errori. […]

## UI: marker del sync laraxot/dev nei nove file PHP di app/

`stories/0065-ui-sync-marker-repair.story.md` · done · 2026-11-24

**Fase BMAD:** Dev/Review (risoluzione e verifica; nessun codice nuovo)
**Stato:** done per i file PHP; restano aperti i punti sotto "Fuori scope"
**Precedenti:** 19, 5.12

**Obiettivo**

`cd laravel && ./vendor/bin/phpstan analyse Modules` non partiva: `phpstan.parse` su ogni file con
`<<<<<<<`/`>>>>>>>`. Il sync `bashscripts/git/subtrees/merge_remote_repo_2.sh` (merge di `laraxot/dev` nel
modulo, poi `commit -am .`) li aveva committati, spesso annidati. In `UI` erano nove file in `app/`.
Obiettivo: ogni file torna a fare quello per cui esiste, senza scegliere un lato per abitudine.

**Risoluzione per file**

| File | Scopo | Esito | Righe scartate |
|---|---|---|---| […]

## Rimuovere i marker di conflitto git committati nel modulo UI

`stories/0066-merge-conflict-markers-cleanup.story.md` · done · 2026-12-16

**Story ID:** 5.8
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** merge-conflict-markers-cleanup
**Status:** done
**Created:** 2026-08-18
**Updated:** 2026-08-18

**Story**

Come **agente che deve verificare il proprio lavoro con PHPStan**,
voglio **che nessun file del modulo `UI` contenga marker di conflitto git**,
così **`analyse Modules` produce un elenco di errori invece di fermarsi su 6 `phpstan.parse`**.

Un errore `phpstan.parse` è marcato `non-ignorable`: finché resta, l'analisi non è
attendibile per nessun altro file e il lavoro di verifica di tutti gli agenti in
parallelo è azzerato.

**Acceptance Criteria**

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. `git grep -ln '^<<<<<<< \|^>>>>>>> ' -- 'Modules/**/*.php'` non restituisce nulla.
2. `php -l` passa su tutti i file toccati. […]

## [STORY] Services -> Actions nel modulo UI (residui riapparsi)

`stories/0067-services-to-actions-ui.story.md` · done · 2026-10-08

**Richiesta**

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

**Analisi (lo scopo, non il messaggio)**

La story di settembre `ui-services-to-actions` aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/ComponentService` | classe vuota (solo docblock) | nessuno | […]


<a id="readme-c274e4859c"></a>

## UI Module Roadmap

Fonte `roadmap/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI Module Roadmap"
qmd: "ui roadmap readme md"
type: note
tags: [documentation]
~~~

</details>

# UI Module Roadmap

> "UI components and design system for the Laraxot ecosystem with reusable components and design tokens."

## 🎯 Vision

Provide a **comprehensive UI toolkit** that includes:

- ✅ Reusable components
- ✅ Design system
- ✅ Theme support
- ✅ Responsive design
- ✅ Accessibility features
- ✅ Component documentation

## 📊 Current Status

### Overall Progress: 60% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Components | 🔄 In Progress | 70% |
| Design System | 🔄 In Progress | 60% |
| Theme Support | ✅ Complete | 100% |
| Responsive Design | 🔄 In Progress | 50% |
| Accessibility | 🔄 In Progress | 40% |
| Documentation | 🔄 In Progress | 30% |

## 🏗️ Key Features

### 1. Components
- Button components
- Form components
- Card components
- Navigation components
- Modal components

### 2. Design System
- Color palette
- Typography scale
- Spacing system
- Border radius
- Shadow system

### 3. Theme Support
- Light theme
- Dark theme
- Custom themes
- Theme switching
- Theme persistence

### 4. Responsive Design
- Mobile-first design
- Breakpoint system
- Grid system
- Responsive components
- Touch-friendly

### 5. Accessibility
- ARIA labels
- Keyboard navigation
- Screen reader support
- Color contrast
- Focus indicators

---


<a id="bottlenecks-0674073caf"></a>

## bottlenecks

Fonte `roadmap/bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
module: theme
topic: bottlenecks
canonical: ../../../../Themes/docs/shared-components/bottlenecks-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/bottlenecks-Modules.md


<a id="component-system-445982c6b0"></a>

## component system

Fonte `roadmap/component-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "component system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "component system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](docs/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance
# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](docs/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance


<a id="component-system-ddccc4d4fb"></a>

## Sistema Componenti UI

Fonte `roadmap/component_system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sistema Componenti UI"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/component-system.md
~~~

</details>

# Sistema Componenti UI

## 📊 Stato Implementazione
Completamento: 35%

## 🎯 Obiettivi
1. Creare un sistema di componenti tipizzato e riutilizzabile
2. Garantire consistenza visiva e comportamentale
3. Migliorare la developer experience
4. Ottimizzare le performance di rendering

## 🤔 Sfide di Design

### 1. Tipizzazione Componenti
- Necessità di mantenere type safety tra props e rendering
- Gestione stati complessi nei componenti dinamici
- Validazione props a runtime

### 2. Theming System
- Integrazione con il sistema di temi
- Supporto per dark/light mode
- Customizzazione per tenant specifici

### 3. Performance
- Lazy loading dei componenti
- Ottimizzazione del rendering
- Caching view compilate

## 💡 Soluzioni Proposte

### 1. Component Base Class
```php
abstract class XotBaseUIComponent
{
    protected array $props = [];
    protected ?View $compiledView = null;

    abstract public function render(): View;

    protected function validateProps(): void
    {
        // Implementazione validazione
    }

    protected function compileView(): View
    {
        if ($this->compiledView === null) {
            $this->compiledView = $this->render();
        }
        return $this->compiledView;
    }
}
```

### 2. Component Registry
```php
class ComponentRegistry
{
    /** @var array<string, class-string<XotBaseUIComponent>> */
    protected array $components = [];

    public function register(string $name, string $componentClass): void
    {
        $this->components[$name] = $componentClass;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Foundation (✅ Completato)
1. ✅ Definire interfacce base
2. ✅ Implementare component registry
3. ✅ Setup sistema di build
4. ✅ Configurare testing environment

### Fase 2: Core Components (🏗️ In Progress)
1. ✅ Button component
2. ✅ Input component
3. 🏗️ Form component
4. 📝 Table component
5. 📝 Modal component

### Fase 3: Advanced Features
1. 📝 Lazy loading
2. 📝 State management
3. 📝 Animation system
4. 📝 Accessibility hooks
5. 📝 Performance monitoring

## 🎭 Edge Cases

1. **Dynamic Props**
```php
// Problema: Props dinamiche non tipizzate
public function setProps(array $props)

// Soluzione: Type guard con validazione
public function setProps(ComponentProps $props): void
{
    $this->validateProps($props);
    $this->props = $props->toArray();
}
```

2. **Nested Components**
```php
// Problema: Perdita type safety in nesting
$component->addChild($child)

// Soluzione: Type constraints
public function addChild(XotBaseUIComponent $child): void
{
    $this->validateChildComponent($child);
    $this->children[] = $child;
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Props tipizzate
   - [ ] Return types definiti
   - [ ] Validazioni implementate

2. Performance
   - [ ] View caching configurato
   - [ ] Lazy loading dove necessario
   - [ ] Asset optimization

3. Testing
   - [ ] Unit tests per ogni componente
   - [ ] Integration tests
   - [ ] Performance benchmarks

## 🚀 Performance Considerations

1. **View Caching**
```php
protected function getCachedView(): View
{
    $cacheKey = $this->getCacheKey();
    return Cache::remember($cacheKey, now()->addHour(), function () {
        return $this->render();
    });
}
```

2. **Lazy Props**
```php
protected function resolveLazyProp(string $key): mixed
{
    return $this->props[$key] instanceof Closure
        ? ($this->props[$key])()
        : $this->props[$key];
}
```

## 📚 Lessons Learned

1. Importanza della type safety per maintainability
2. Bilanciamento tra flessibilità e type constraints
3. Performance impact del view caching
4. Necessità di documentazione dettagliata

## 🔗 Resources

- [Component Architecture](docs/architecture/components.md)
- [Type System](docs/types/component_types.md)
- [Performance Guide](docs/performance/view_caching.md)
- [Testing Strategy](docs/testing/component_testing.md)

## 🤝 Contributing

1. Fork il repository
2. Crea un branch (`feature/component-name`)
3. Implementa i test
4. Documenta le modifiche
5. Submitti una PR

## ⚠️ Known Issues

1. **View Compilation**
   - Memory leak in nested components
   - Solution: Implement view garbage collection

2. **Prop Validation**
   - Performance impact con molti props
   - Solution: Lazy validation strategy

## 🎯 Next Steps

1. Completare form component
2. Implementare lazy loading
3. Migliorare test coverage
4. Documentare best practices
5. Ottimizzare performance


<a id="form-component-f3a1891d4a"></a>

## form component

Fonte `roadmap/form-component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form component"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form component"
issues: []
discussions: []
status: draft
~~~

</details>

# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](docs/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices
# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](docs/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices


<a id="form-components-e8027a317b"></a>

## form components

Fonte `roadmap/form-components.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "form components"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "form components"
issues: []
discussions: []
module: theme
topic: form-components
canonical: ../../../../Themes/docs/shared-components/form-components.md
status: stub
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/form-components.md


<a id="form-component-ef9689bf7b"></a>

## Form Component

Fonte `roadmap/form_component.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Form Component"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/form-component.md
~~~

</details>

# Form Component

## 📊 Stato Implementazione
Completamento: 45%

## 🎯 Obiettivi
1. Creare un form builder tipizzato e flessibile
2. Integrare validazione lato client e server
3. Supportare form dinamici e nested
4. Ottimizzare la UX con feedback immediato

## 🤔 Sfide di Design

### 1. Type Safety
- Validazione input tipizzata
- Gestione form nidificati
- Type inference per campi dinamici

### 2. Validazione
- Sincronizzazione client/server
- Validazione real-time
- Custom validation rules

### 3. State Management
- Form state tracking
- Dirty checking
- Error handling

## 💡 Soluzioni Proposte

### 1. Form Builder
```php
class FormBuilder extends XotBaseUIComponent
{
    /** @var array<string, FormField> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $values = [];

    public function addField(string $name, FormField $field): self
    {
        $this->fields[$name] = $field;
        return $this;
    }

    public function validate(): ValidationResult
    {
        return $this->validator->validate($this->values);
    }
}
```

### 2. Form Field Type System
```php
abstract class FormField
{
    protected string $name;
    protected string $label;
    protected bool $required = false;
    protected ?string $placeholder = null;
    protected array $validators = [];

    abstract public function render(): View;
    abstract public function validate($value): ValidationResult;
}

class InputField extends FormField
{
    protected string $type = 'text';
    protected ?int $maxLength = null;
    protected ?string $pattern = null;

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Form builder base
2. ✅ Field type system
3. ✅ Basic validation
4. ✅ Event system

### Fase 2: Fields (🏗️ In Progress)
1. ✅ Text input
2. ✅ Select
3. 🏗️ Checkbox/Radio
4. 🏗️ File upload
5. 📝 Rich text editor

### Fase 3: Advanced Features
1. 📝 Dynamic fields
2. 📝 Nested forms
3. 📝 Custom validators
4. 📝 Auto-save
5. 📝 Multi-step forms

## 🎭 Edge Cases

1. **Nested Data**
```php
// Problema: Validazione dati nidificati
$form->validate(['user' => ['name' => 'John']])

// Soluzione: Dot notation validator
class NestedValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        return $this->validateNested(Arr::dot($data));
    }
}
```

2. **Dynamic Fields**
```php
// Problema: Type safety con campi dinamici
$form->addDynamicField('custom_field')

// Soluzione: Field type registry
class DynamicField extends FormField
{
    public function __construct(
        protected FieldTypeRegistry $registry,
        protected string $fieldType
    ) {
        $this->validator = $registry->getValidator($fieldType);
    }
}
```

## ✅ Code Review Checklist

1. Type Safety
   - [ ] Field types definiti
   - [ ] Validation rules tipizzate
   - [ ] Event handlers typed

2. Validation
   - [ ] Client validation
   - [ ] Server validation
   - [ ] Custom rules support

3. UX
   - [ ] Error messages
   - [ ] Loading states
   - [ ] Success feedback

## 🚀 Performance Considerations

1. **Lazy Validation**
```php
protected function validateField(string $name): void
{
    if (!isset($this->dirtyFields[$name])) {
        return;
    }

    $result = $this->fields[$name]->validate(
        $this->values[$name]
    );

    $this->errors[$name] = $result->errors();
}
```

2. **State Management**
```php
class FormState
{
    /** @var array<string, mixed> */
    protected array $initialValues = [];

    /** @var array<string, mixed> */
    protected array $currentValues = [];

    public function isDirty(string $field): bool
    {
        return $this->initialValues[$field] !==
               $this->currentValues[$field];
    }
}
```

## 📚 Lessons Learned

1. Importanza della validazione incrementale
2. Necessità di type safety per nested data
3. UX critical per form complessi
4. Performance impact della validazione real-time

## 🔗 Resources

- [Form Architecture](docs/architecture/forms.md)
- [Validation System](docs/validation/rules.md)
- [Field Types](docs/fields/types.md)
- [State Management](docs/state/form_state.md)

## 🤝 Contributing

1. Implementa nuovi field types
2. Aggiungi custom validators
3. Migliora la documentazione
4. Scrivi test
5. Ottimizza performance

## ⚠️ Known Issues

1. **Nested Validation**
   - Performance con form deeply nested
   - Solution: Validation caching

2. **Dynamic Fields**
   - Type safety compromessa
   - Solution: Typed field registry

## 🎯 Next Steps

1. Completare checkbox/radio components
2. Implementare file upload
3. Aggiungere nested form support
4. Migliorare validation performance
5. Documentare best practices


<a id="theme-system-6de9b1da58"></a>

## theme system

Fonte `roadmap/theme-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "theme system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "theme system"
issues: []
discussions: []
status: draft
~~~

</details>

# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](docs/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione
# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](docs/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione


<a id="theme-system-95712a8ea9"></a>

## Sistema di Theming

Fonte `roadmap/theme_system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Sistema di Theming"
type: note
created: 2026-01-20
updated: 2026-10-18
module: UI
tags: [docs, ui, roadmap]
status: superseded
superseded_by: ../development/roadmap/theme-system.md
~~~

</details>

# Sistema di Theming

## 📊 Stato Implementazione
Completamento: 40%

## 🎯 Obiettivi
1. Sistema di theming flessibile e tipizzato
2. Supporto per temi multi-tenant
3. Dark/Light mode automatico
4. Customizzazione component-level

## 🤔 Sfide di Design

### 1. Theme Configuration
- Gestione gerarchica dei temi
- Override per tenant specifici
- Tipizzazione configurazioni

### 2. Runtime Theming
- Switch tema dinamico
- Caching configurazioni
- Performance ottimizzazione

### 3. Component Integration
- Theme props injection
- Styled components
- CSS-in-JS solution

## 💡 Soluzioni Proposte

### 1. Theme Registry
```php
class ThemeRegistry
{
    /** @var array<string, Theme> */
    protected array $themes = [];

    /** @var array<string, array<string, mixed>> */
    protected array $overrides = [];

    public function register(Theme $theme): void
    {
        $this->themes[$theme->getName()] = $theme;
    }

    public function override(string $tenant, array $config): void
    {
        $this->overrides[$tenant] = $config;
    }
}
```

### 2. Theme Configuration
```php
class Theme
{
    public function __construct(
        protected string $name,
        protected array $config,
        protected ?string $parent = null
    ) {}

    public function resolve(string $path, $default = null)
    {
        return Arr::get($this->config, $path, $default);
    }

    public function extend(array $overrides): self
    {
        return new self(
            $this->name,
            array_merge($this->config, $overrides),
            $this->parent
        );
    }
}
```

## 📝 Steps Implementazione

### Fase 1: Core (✅ Completato)
1. ✅ Theme registry
2. ✅ Base configuration
3. ✅ Theme inheritance
4. ✅ Basic overrides

### Fase 2: Features (🏗️ In Progress)
1. ✅ Dark/Light mode
2. ✅ Tenant overrides
3. 🏗️ Component theming
4. 🏗️ Runtime switching
5. 📝 CSS-in-JS

### Fase 3: Advanced
1. 📝 Theme presets
2. 📝 Custom schemes
3. 📝 Theme builder
4. 📝 Export/Import
5. 📝 Theme preview

## 🎭 Edge Cases

1. **Theme Inheritance**
```php
// Problema: Risoluzione conflitti
$theme->resolve('button.primary.color')

// Soluzione: Cascade resolver
class ThemeResolver
{
    public function resolve(Theme $theme, string $path)
    {
        $value = $theme->resolve($path);
        if ($value === null && $theme->hasParent()) {
            return $this->resolve(
                $theme->getParent(),
                $path
            );
        }
        return $value;
    }
}
```

2. **Runtime Changes**
```php
// Problema: Cache invalidation
$theme->updateConfig(['color' => 'blue'])

// Soluzione: Version-based cache
class ThemeCache
{
    public function get(Theme $theme): array
    {
        $version = $theme->getVersion();
        return Cache::tags(['theme'])
            ->remember(
                "theme:{$theme->getName()}:$version",
                now()->addDay(),
                fn() => $theme->all()
            );
    }
}
```

## ✅ Code Review Checklist

1. Configuration
   - [ ] Theme structure
   - [ ] Inheritance chain
   - [ ] Override system

2. Performance
   - [ ] Cache strategy
   - [ ] CSS optimization
   - [ ] Runtime switching

3. Integration
   - [ ] Component support
   - [ ] Tenant handling
   - [ ] Mode switching

## 🚀 Performance Considerations

1. **Theme Caching**
```php
class CachedTheme extends Theme
{
    protected function resolveValue(string $path): mixed
    {
        return Cache::tags(['theme', $this->name])
            ->remember(
                "theme:{$this->name}:$path",
                now()->addHour(),
                fn() => parent::resolveValue($path)
            );
    }
}
```

2. **CSS Generation**
```php
class ThemeCompiler
{
    public function compile(Theme $theme): string
    {
        return Cache::tags(['theme-css'])
            ->remember(
                "theme-css:{$theme->getName()}",
                now()->addDay(),
                fn() => $this->generateCSS($theme)
            );
    }
}
```

## 📚 Lessons Learned

1. Importanza della cache per performance
2. Necessità di type safety in configurazione
3. Flessibilità per multi-tenant
4. Ottimizzazione CSS runtime

## 🔗 Resources

- [Theme Architecture](docs/architecture/themes.md)
- [Configuration Guide](docs/themes/config.md)
- [Component Theming](docs/themes/components.md)
- [Performance Tips](docs/themes/performance.md)

## 🤝 Contributing

1. Crea nuovi preset
2. Migliora performance
3. Aggiungi features
4. Documenta uso
5. Testa compatibilità

## ⚠️ Known Issues

1. **CSS Generation**
   - Memory usage con molti temi
   - Solution: Chunked compilation

2. **Theme Switching**
   - Flash of unstyled content
   - Solution: Critical CSS injection

## 🎯 Next Steps

1. Completare component theming
2. Implementare CSS-in-JS
3. Ottimizzare caching
4. Aggiungere theme builder
5. Migliorare documentazione


<a id="roadmap-51abe96bc4"></a>

## roadmap

Fonte `roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "roadmap"
type: note
tags: [documentation, roadmap]
created: 2026-09-26
updated: 2026-10-07
qmd: "roadmap"
issues: []
discussions: []
status: draft
~~~

</details>

# Roadmap del modulo UI

**Modulo**: UI (componenti di interfaccia e design system)
**Priorita'**: alta
**PHPStan**: livello 10, `phpstan analyse Modules` a zero errori (verifica del 2026-10-07)
**Filament**: la roadmap 2025 fu scritta per 4.x; il modulo oggi e' su Filament 5 (vedi [README](../../../README.md))

Questo file unisce due versioni della roadmap che il merge `HEAD` vs `laraxot/dev` aveva concatenato: la direzione 2026 (Tailwind v4, Flux UI) e il piano 2025 (AGID, mobile, qualita'). Il piano 2025 e' storico e non e' stato riallineato.

> "L'interfaccia e' l'essenza: rendere l'esperienza indimenticabile."

## Visione (evoluzione 2026)

Creare un ecosistema UI "Headless-first" che permetta di cambiare radicalmente il look-and-feel di un tenant tramite semplici configurazioni JSON, sfruttando Tailwind CSS v4 e le animazioni native del browser.

### Fasi di sviluppo

**Fase 1: Modernization (in corso)**
- [x] PHPStan Level 10 compliance
- [ ] Completamento migrazione a **Tailwind CSS v4**
- [ ] Implementazione di **Flux UI** per i componenti interattivi di base
- [ ] Rimozione definitiva dei 280+ file obsoleti

**Fase 2: Component Studio (pianificata)**
- [ ] "Gallery" live per testare i componenti UI isolati
- [ ] Sistema di **Design Tokens** centralizzato, esportabile in vari formati
- [ ] Nuovi componenti avanzati per **Data Visualization** (integrazione Chart)

**Fase 3: AI Design (futura)**
- [ ] **AI Theme Generator**: palette colori accessibili generate da un'immagine di brand
- [ ] **Dynamic Layout Optimization**: l'AI suggerisce layout migliori in base al contenuto
- [ ] **Predictive Prefetching**: caricamento anticipato delle risorse UI in base ai pattern di navigazione

### Checklist qualita'

- [x] PHPStan Level 10
- [ ] Accessibilita' WCAG 2.1 (AA) verificata su tutti i componenti core
- [ ] Performance Lighthouse > 90 su pagine UI intensive

## Panoramica del modulo

Il modulo **UI** e' il sistema di componenti e design system della piattaforma: una libreria di componenti riutilizzabili, conformi alle linee guida AGID e compatibili con Filament.

```
UI Module
├── Design System (core): componenti AGID, palette, tipografia, spaziatura
├── Component Library: form, layout, data, interattivi
├── Filament Integration: risorse, azioni, widget, personalizzazione tema
└── Responsive System: mobile, touch, breakpoint, orientamento
```

## Piano 2025 (storico)

### Funzionalita' completate

- **Design system**: componenti base AGID, palette AGID, tipografia, spaziatura, libreria icone, griglia responsive
- **Component library**: form (Input, Select, Checkbox, Radio, Textarea), layout (Header, Footer, Sidebar, Container), data (Table, List, Card, Badge), interattivi (Button, Modal, Dropdown, Tooltip), navigazione (Menu, Breadcrumb, Pagination), feedback (Alert, Notification, Loading)
- **Filament integration**: risorse, azioni e widget personalizzati, tema, componenti form e tabella
- **Responsive**: mobile-first, breakpoint, interfacce touch, gestione orientamento
- **Eccellenza tecnica**: PHPStan level 10 a zero errori, type hints completi, gestione errori, setup test, strumenti qualita' (PHPMD, PHPCS, Laravel Pint, Psalm, HTMLHint, Markdownlint, ESLint, Biome), pre-commit hooks e CI/CD

### In corso

**Completamento AGID** (priorita' critica, 85% completato, previsto Q1 2025)
- WCAG 2.1 AA completo: contrasto colori 4.5:1, indicatori di focus, ottimizzazione per screen reader, navigazione da tastiera, testi alternativi, associazione label dei form
- Libreria componenti AGID: header, footer, menu di navigazione, form, button, card
- Test di accessibilita': automatici, manuali, screen reader, solo tastiera, daltonismo, mobile
- Criteri di successo: WCAG 2.1 AA al 100%, tutti i componenti AGID implementati, test di accessibilita' superati

**Ottimizzazione mobile** (priorita' alta, 70% completato, previsto Q1 2025)
- Mobile-first: touch target minimo 44px, gesture, navigazione e form mobile, performance mobile
- Progressive Web App (media): manifest, service worker, offline, push, esperienza app-like
- Test cross-platform (media): iOS Safari, Android Chrome, responsive, performance
- Criteri di successo: usabilita' mobile > 90%, PWA completa, compatibilita' verificata

### Miglioramenti tecnici (priorita' alta)

- Copertura test: unit test per i model, feature test per le resource, integration test per le API, browser test per la UI
- Performance (media): ottimizzazione query, caching, memoria, tempi di risposta
- Obiettivi: copertura > 80%, risposta < 200ms, memoria < 50MB, zero problemi critici

### Metriche di successo

- Tecniche: PHPStan level 10 a zero errori (raggiunto), compatibilita' Filament 4.x (raggiunta), copertura 80%, risposta < 200ms, memoria < 50MB, uptime > 99.9%
- Business: adozione feature > 80%, soddisfazione utenti > 4.5/5, performance score > 90, error rate < 1%

### Piano trimestrale Q1 2025

- Gennaio: setup del modulo, funzionalita' di base, setup test
- Febbraio: funzionalita' avanzate, integration test, ottimizzazione, documentazione
- Marzo: test finali, deploy in produzione, formazione utenti, monitoraggio

### Obiettivi 2025

- Q1: funzionalita' core implementate, test di base completi, documentazione avviata, integrazioni funzionanti
- Fine anno: tutte le funzionalita' pianificate, copertura > 80%, performance ottimizzata, documentazione completa, pronto per la produzione, soddisfazione > 4.5/5

---

**Ultimo aggiornamento della sezione 2025**: 2025-10-01 (prossima revisione prevista 2025-11-01, stato "sviluppo attivo", confidenza 90%)
**Unione delle due versioni**: 2026-10-07

*Questa roadmap e' specifica per il modulo UI e va aggiornata in base ai progressi e alle nuove esigenze.*


<a id="0000-template-story-db2282d44a"></a>

## STORY —  !-- problema + soluzione in una riga --

Fonte `stories/0000-template.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-11-30
updated: 2026-12-16
title: "STORY — <!-- problema + soluzione in una riga -->"
type: story
status: proposed            # proposed | in-progress | review | done | cancelled
date: YYYY-MM-DD
module: <!-- NomeModulo -->
decision-makers:
qmd: "bmad story MADR template Context Drivers Options Outcome Confirmation"
related: []
~~~

</details>

<!-- File: docs/bmad/stories/<slug>.story.md (o docs/stories/).
     Formato obbligatorio: MADR breve (stesso scheletro del harness ADR).
     SSoT template: Modules/Xot/docs/stories/0000-template.story.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la story risponde. -->

## Decision Drivers

- <!-- forza, vincolo, reclamo utente, invariante di dominio -->

## Considered Options

- <!-- status quo / non fare -->
- <!-- opzione scelta -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Pest (exit code + conteggio), PHPStan, o skip documentato host 10.100.200.15. -->


<a id="0028-audit-qualita-story-9e14ca6133"></a>

## Audit qualita' modulo UI

Fonte `stories/0028-audit-qualita.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit qualita' modulo UI"
type: story
status: in-review
module: UI
created: 2026-11-19
updated: 2026-11-19
issues: ["laraxot/base_techplanner_fila5#64"]
tags: [audit, qualita, docs, phpstan, pest]
~~~

</details>

# Audit qualita' — modulo UI

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/UI` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/UI`) | 0 errori | 0 errori |
| Pest (`Modules/UI/tests`) | 11 falliti / 223 passati / 116 skipped | 11 falliti / 223 passati / 116 skipped |
| Occorrenze `mixed` in `app/` | 103 | 97 |

## Documentazione

- File `.md` con data/timestamp nel nome: 7 rinominati, 15 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 14 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.
- Duplicati esatti (contenuto identico) rimossi: 37; tenuta la copia meglio collocata
  (no `archive/`, `raw/`, suffissi `-1`/`_1`, maiuscole o underscore) e link interni aggiornati.
- `docs/index.md` (indice canonico): aggiunta la sezione "Mappa delle cartelle" con link relativi
  a tutte le aree; link rotti agli altri moduli corretti dove la destinazione era determinabile.

## Codice (`app/`)

- Rimossi file morti non caricati dall'autoloader: `Filament/Widgets/UserCalendarWidget.php.{fila3,disabled,disabled2}`, `Actions/Panel/ApplyCalendarToPanelAction.php.disabled`, `Http/Kernel.php.no`
- Rimossi duplicati senza riferimenti (grep dell'intero `laravel/`): `app/Data/UserData.php` (cartella `Data` vietata da `DatasFolderConventionTest`, resta `Datas/UserData`), `app/Forms/Components/RadioCardSelector.php` (resta `Filament/Forms/Components/RadioCardSelector`), `app/Contracts/HasTableLayout.php` (resta `Filament/Actions/Table/HasTableLayout`)

## Scoperte da gestire (non risolte in questo audit)

- Restano due `TableLayoutTrait` (`Traits/` e `Filament/Actions/Table/`) entrambi referenziati: unificarli richiede di toccare consumatori in altri moduli
- Le 11 failure Pest sono preesistenti e legate all'ambiente (non toccate)
- Nell'indice restano link rotti verso file mai esistiti o di altri progetti: da rivedere a mano.
- `docs/` contiene ancora `INDEX.md`, `README.md` e `index.md` affiancati (collisione su filesystem
  case-insensitive): da consolidare in un solo indice con decisione condivisa.

## Criteri di accettazione

- [x] PHPStan max a 0 errori senza ignore/baseline
- [x] Nessun `.md` con data nel nome
- [x] Nessun duplicato esatto in `docs/`
- [x] Test Pest non peggiorati
- [ ] Punti aperti sopra risolti


<a id="0030-continuation-2-story-21d4b48513"></a>

## UI Module — Table Audit and $model Property

Fonte `stories/0030-continuation-2.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
updated: 2026-12-16
qmd: "ui stories continuation story md"
id: story-continuation-ui-module
title: "UI Module — Table Audit and $model Property"
type: continuation
scope: module:UI
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# UI Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


<a id="0033-schema-org-reusable-components-story-7c9ad7e661"></a>

## Story: componenti riutilizzabili schema.org

Fonte `stories/0033-schema-org-reusable-components.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Story: componenti riutilizzabili schema.org"
type: story
status: active
bmad_status: active
scope: ui-docs
updated: 2026-10-23
tags: [docs, ui, bmad]
qmd: "story: componenti riutilizzabili schema.org ui"
~~~

</details>

# Story: componenti riutilizzabili schema.org

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Obiettivo

Fornire componenti Filament riutilizzabili per dati strutturati comuni,
senza legare il modulo UI a un dominio specifico.

## Criteri di accettazione

- `PersonSection`, `AddressField` e `OrganizationSection` coprono i dati già presenti.
- `EventSection` espone i principali campi di `schema.org/Event`.
- `PersonColumn`, `AddressColumn`, `OrganizationColumn` ed `EventColumn` sono proiezioni tabellari configurabili.
- Le basi applicative Xot restano l'unico punto di estensione Filament.
- Ogni colonna supporta una lista ridotta di campi tramite `fields()`.
- PHPStan e Pest del modulo UI passano.

## Decisioni

I valori dello stato e della modalità di partecipazione evento usano i
vocabolari schema.org come chiavi persistibili. Location, organizer e
performer restano campi testuali per non imporre relazioni o modelli che il
modulo UI non può conoscere.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


<a id="0037-module-bmad-audit-2-story-2b3ba26235"></a>

## UI — baseline BMAD e analisi completa

Fonte `stories/0037-module-bmad-audit-2.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
id: UI/module-bmad-audit-20260928
title: "UI — baseline BMAD e analisi completa"
status: ready-for-dev
module: UI
epic: module-governance
priority: P1
created: 2026-09-28
updated: 2026-12-16
references:
  - ../architecture/module-boundary.md
  - ../brainstorming/module-opportunities.md
  - ../epics/module-roadmap.md
qmd: "bmad audit story baseline analisi completa"
~~~

</details>

# Story — UI: baseline BMAD

Come manutentore del modulo UI, voglio una baseline BMAD verificabile, così da poter pianificare lavoro senza confondere ipotesi, WIP e comportamento osservato.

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


<a id="0038-phpstan-ui-fixes-story-a06c20085e"></a>

## Fix PHPStan Level 10 Errors in UI Module

Fonte `stories/0038-phpstan-ui-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: 1.4-phpstan-ui-fixes
title: Fix PHPStan Level 10 Errors in UI Module
module: UI
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety, test]
qmd: "1 4 phpstan ui fixes story"
~~~

</details>

# Story: Fix PHPStan Level 10 Errors in UI Module

## Context
UI module has test file errors referencing non-existent Ptv module.

## Errors to Fix

### 1. UI/tests/Feature/GroupColumnTest.php
- Line 336: Access to constant `Dip` on unknown class `Modules\Ptv\Enums\WorkerType`
- Line 343: Class `Modules\Ptv\Enums\WorkerType` not found
- Line 344: Call to method `getLabel()` on unknown class `Modules\Ptv\Enums\WorkerType`

## Acceptance Criteria
- [ ] All PHPStan errors in UI module resolved
- [ ] `phpstan analyse Modules/UI --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/UI/tests Modules/UI/tests`
- [ ] Code style: `pint --test --dirty Modules/UI`
- [ ] Docs updated in `Modules/UI/docs/`

## Implementation Notes
- Ptv module doesn't exist - either remove test or mock the enum
- If test is for demonstration, use a local test enum instead

## Definition of Done
- PHPStan clean on UI module
- All tests pass
- Docs updated
- Story marked complete in BMAD


<a id="19-ui-merge-conflict-resolution-story-a7c080ac3f"></a>

## UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)

Fonte `stories/19.UI-merge-conflict-resolution.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
tags: [documentation, merge, bmad, ui]
created: 2026-10-07
updated: 2026-10-07
qmd: "19.UI merge conflict resolution story laraxot/dev HEAD marker e7e667b11"
issues: []
discussions: []
id: '19'
story_id: "19.UI-merge-conflict-resolution"
title: "UI: risoluzione dei marker del merge HEAD vs laraxot/dev (commit e7e667b11)"
slug: ui-merge-conflict-resolution
module: UI
status: done
scope: module:UI
related:
  - ./5.8.merge-conflict-markers-cleanup.story.md
  - ./5.12.merge-markers-regressione-c89696dc.story.md
  - ./01.UI-phpstan-fix.story.md
  - ./12.1.retire-ui-http-livewire.story.md
  - ../bmad/stories/ensures-ui-database-schema-trait-unused.story.md
  - ../bmad/stories/git-status-fleet-merge-markers-ui.story.md
~~~

</details>

# 19.UI: risoluzione dei marker del merge HEAD vs laraxot/dev

**Fase BMAD:** Docs/Review (chiusura del merge, verifica, tracciamento followups)
**Story ID:** 19.UI-merge-conflict-resolution
**Stato:** done (risoluzione); followups aperti elencati sotto
**Precedenti dello stesso problema:** [5.8](./5.8.merge-conflict-markers-cleanup.story.md), [5.12](./5.12.merge-markers-regressione-c89696dc.story.md)

## Problema

Il commit `e7e667b11` (7 ottobre 2026) ha portato nel repository un merge `HEAD` contro `laraxot/dev` con marker di conflitto non risolti. Nel modulo UI i file con marker erano **507 file PHP** (codice, lang, view Blade, test) e **7 file `.md`**. PHPStan non poteva analizzare i file con marker (`phpstan.parse`) e le regole di agnosticismo e le traduzioni erano a rischio.

## Regola di risoluzione adottata

- `HEAD` e' la baseline: il codice con cui `phpstan analyse Modules` termina a zero errori.
- Il lato `laraxot/dev` (upstream, chiamato "theirs") e' adottato **solo se** i simboli che usa esistono nel repository (classi, metodi, chiavi lang, view).
- Dove entrambi i lati hanno contenuto, decide lo strumento (`php -l`, PHPStan, lettura del codice chiamante), non la posizione nel diff.
- Nei docs, nessun lato scelto alla cieca: un solo documento coerente che conserva l'informazione unica di entrambi; versioni "agnostiche" (`<nome progetto>`) preferite alle versioni con nomi di progetto, per la regola di agnosticismo dei moduli.

## File PHP coinvolti: 507

| Gruppo | File | Metodo |
|---|---:|---|
| Fase A, risoluzione meccanica (lato unico) | 301 | script (nessuna decisione per file) |
| Fase B, 5 batch di revisione per file (batch 08-12) | 206 | un agente per batch, lettura di entrambi i lati |

Esito dei 206 file della fase B (`theirs` = upstream adottato, `merged` = fuso, `ours` = `HEAD` mantenuto):

| Batch | File | theirs | merged | ours |
|---:|---:|---:|---:|---:|
| 08 | 42 | 39 | 2 | 1 |
| 09 | 41 | 39 | 2 | 0 |
| 10 | 41 | 32 | 9 | 0 |
| 11 | 41 | 38 | 2 | 1 |
| 12 | 41 | 36 | 1 | 4 |
| **Totale** | **206** | **184** | **16** | **6** |

Nota di stato: al momento del lavoro dei batch il working tree di `Modules/UI` non conteneva piu' marker (il modulo ha un proprio `.git` annidato, branch `dev` allineato a `laraxot/dev`); la verifica e' stata fatta contro le ricostruzioni dei due lati. Il repository principale, a `e7e667b11`, contiene ancora i marker finche' la risoluzione non viene committata (azione del coordinatore, fuori da questa story).

### Scopo dei file per area (campi `purpose` dei report)

| Area | File | Contenuto |
|---|---:|---|
| `app/Actions` | 5 | Action: `GetAllIconsAction`, `GetAllBlocksAction`, `GetDaysMappingAction`, `GetUserDataAction`, `ResolveLocalizedBlockDataAction` (delega a Cms solo se la classe esiste) |
| `app/Filament/Blocks` | 12 | Block Builder (Hero, Contact, Category, ImageSpatie, VideoSpatie, ImagesGallery, Navigation, ...) |
| `app/Filament/Forms` e `app/Forms` | 14 | Campi form: `EnumSelect`, `IconPicker`, `AddressField`, `InlineDatePicker`, `RadioIcon`, `RadioImage`, `RadioCardSelector`, `PasswordStrengthField`, `OpeningHours*` |
| `app/Filament/Tables` | 7 | Colonne tabella: `GroupColumn`, `IconStateColumn`, `IconStateSplitColumn`, `SelectStateColumn`, `IDColumn`, `OpeningHoursColumn` |
| `app/Filament/Widgets` | 10 | Widget: `DarkModeSwitcherWidget`, `StatsOverviewWidget`, `UserCalendarWidget`, `RedirectWidget`, `RowWidget`, `TestWidget`, ... |
| `app/Filament/Actions` e `Traits` | 4 | Toggle layout tabella (`TableLayoutToggleHeaderAction`, `TableLayoutToggleTableAction`, `TableLayoutTrait`, `HasTableLayoutPage`) |
| `app/Enums` | 2 | `TableLayoutEnum` (LIST/GRID), `TableLayout` |
| `app/Models` | 5 | `BaseModel` (connessione `u_i`), `Category`, `Collection`, `FieldOption`, `UiBasePolicy` |
| `app/View`, `app/Http`, `app/Rules`, `app/Datas`, `app/Providers` | 11 | Componenti View (`Block`, `Blocks`, `ThemeComposer`, `DarkModeSwitcher`, ...), middleware `SetLocale`, `OpeningHoursRule`, `ThemeMetadataData`, `UIServiceProvider` |
| `config`, `database` | 2 | `config.php`, `UIDatabaseSeeder` |
| `lang/*` | 69 | Traduzioni (55 in `it`, 6 in `en`, 4 in `de`, 1 ciascuna per `es`, `fr`, `pt_BR`, `pt_PT`) |
| `resources/views` | 25 | View Blade di componenti, blocchi, layout, widget Filament |
| `tests` | 40 | 30 Unit, 8 Feature, `TestCase.php`, `Pest.php` |

## Decisioni notevoli (merged e ours)

- `app/Actions/GetUserDataAction.php` (ours): upstream usa `UserContract`, ma il contratto non dichiara `getRoleNames()` e `getAllPermissions()` (undefined method per PHPStan) e `property_exists($user, 'name')` e' sempre falso per gli attributi Eloquent: nome ed email sarebbero vuoti. Tenuta la baseline.
- `app/Enums/TableLayout.php` (ours): upstream aggiunge un `toArray()` valore=>nome che fa shadow di `EnumTrait::toArray()` (valore=>etichetta tradotta).
- `app/Filament/Widgets/OverlookWidget.php` (ours): view impostata nel costruttore con `@var view-string`; l'upstream rischiava `property.phpDocType`. Il comportamento e' identico perche' `XotBaseWidget::__construct()` chiama `resolveView()`.
- `tests/Unit/Enums/TableLayoutEnumTest.php` (ours): upstream eliminava i test su etichette e icone it, che il codice supporta.
- `tests/Feature/ComponentReorganizationTest.php` (ours): mantiene il namespace come gli altri Feature test.
- `lang/en/location_selector.php` (ours) e `lang/it/location_selector.php` (merged): tenuto il superset di chiavi; unica correzione l'icona Heroicons v2 (`heroicon-o-rectangle-stack` al posto di `heroicon-o-collection`).
- `app/Models/Category.php` (merged): docblock unico con `id` int, `is_active` int (boolean senza cast, come assume `UIBusinessLogicTest`), elenco completo di `@method`/`@property`.
- `app/Models/Collection.php` (merged): docblock da schema con `name` e `type` nullable come da migration `2026_07_15_100001`.
- `app/Providers/UIServiceProvider.php` (merged): corretta la frase falsa "modulo Geo non presente" (`Modules/Geo` esiste, il confine e' in `docs/geo-boundary.md`).
- `app/Filament/Widgets/{DarkModeSwitcherWidget,UserCalendarWidget,RedirectWidget,RowWidget}.php` (merged): upstream piu' `@var view-string` sulla property `$view`.
- `app/Filament/Blocks/Navigation.php` (merged): upstream con `#[\Override]` di ours su `getBlockSchema`.
- `lang/it/{opening_hours_field,user_calendar,group,test}.php` (merged): placeholder grezzi sostituiti (nomi dei giorni, `actions.save` tradotto come "Salva" con `heroicon-o-check`).
- `tests/Unit/UiGapCloser100Test.php` (merged): base upstream, ma tenuti i test su `Http\Livewire\DarkModeSwitcher` e `Toast` perche' quei file esistono e sono montati.
- `tests/Unit/Widgets/BaseCalendarWidgetTest.php`, `tests/Unit/Models/AssetModelTest.php` (merged): stile Pint di upstream con helper di progetto e `@phpstan-ignore-next-line` come il resto del file.

## Docs: marker `.md` risolti (7 file)

Ogni file e' ora un solo documento coerente; il lato scartato non conteneva informazione unica salvo dove indicato.

| File | Situazione | Risoluzione |
|---|---|---|
| `README.md` | frontmatter, badge, sezioni e footer duplicati su 3 livelli annidati | unito: frontmatter con `id`/`issues`/`related`, badge completi (PHP 8.4+ da `composer.json`), footer agnostico, scheda tecnica con numeri ricalcolati il 2026-10-07; link `docs/testing.md` e `docs/philosophy.md` (il link `root-md-files/testing.md` non esiste) |
| `docs/README.md` | tre lati (HEAD, base diff3, upstream) | unito; albero componenti e lista widget riscritti sullo stato reale del codice (l'albero HEAD non corrispondeva), link ai docs di base recuperati, sezione Stories, link regole corretto |
| `docs/wiki/log.md` | due storie di log concatenate | un solo log, ordine cronologico inverso, entry del 2026-10-06 (upstream) e dei giorni precedenti (HEAD) |
| `docs/archive/bugfix-icons-missing.md` | puntatore (stub) contro documento completo | tenuto il documento completo con i metadati del puntatore; link a `XotBaseServiceProvider` corretto; `canonical` indicato come non piu' esistente |
| `docs/archive/mcp_integration.md` | stesso testo con `base_predict_fila3_mono` o `base_<nome progetto>_fila5_mono` | scelta la versione agnostica; aggiunta nota di collegamento ai duplicati |
| `docs/bmad/brainstorming.md` | brainstorming con decisioni D1-D6 contro template con segnaposto | tenuto il brainstorming; D1-D6 ricontrollate contro i file esistenti (tutti i path citati esistono al 2026-10-07) |
| `docs/bmad/epics/epic-1-design-system-components.md` | upstream aggiunge la sezione schema.org | sezione integrata in italiano con i file verificati (`Person/Organization/Event` Section e Column); corretti link a `Xot/docs/bmad-method.md`, nota su `sprint-status.yaml` (esiste solo nel repo radice), `lang/{it,en}` al posto di `resources/lang` |

### Residui diff3 trovati oltre l'elenco noto (6 file)

Il grep sui marker `<<<<<<<`/`>>>>>>>` non li trovava: una risoluzione parziale precedente aveva tolto quei marker ma lasciato righe orfane `||||||| parent of 9a84589` seguite dal contenuto del lato "base" (versioni vecchie o duplicati). Puliti solo i residui; il contenuto unico e' stato conservato.

| File | Residuo | Esito |
|---|---|---|
| `docs/filament_components.md` | coda base con un link duplicato | rimossa la coda; tolti 5 link a path inesistenti (`docs/rules`, `project_docs`) |
| `docs/naming_rules.md` | coda base con 3 link duplicati | rimossa la coda; link a `docs/standards/*` (inesistenti) sostituiti con README del repository e `naming-rules.md` |
| `docs/convenzioni_naming_campi.md` | due code base duplicate | rimosse; tolti link a `docs/api` e `docs/database/best-practices.md` (inesistenti); link alla versione corretto in `./convenzioni-naming-campi.md` |
| `docs/iconstatesplitcolumn_implementation.md` | frontmatter duplicato in coda con "Compatibility: Filament 3.x" (base) | tenuto il footer con Last Updated, Version 2.1, Filament 4.x |
| `docs/mcp-configuration.md` | frontmatter duplicato a meta' file, blocco JSON con placeholder rotto (`. progetto>/laravel`) e percorsi assoluti del lato base | frontmatter unico; JSON con `<project-root>/laravel` (agnostico); link a pagine MCP inesistenti sostituiti (Asana verso `Modules/Xot/docs/mcp-asana-integration.md`, ClickUp e Redmine annotati come non presenti) |
| `docs/roadmap.md` | due roadmap concatenate (piano 2025 e visione 2026) con intestazione base in mezzo | un solo documento: visione 2026 (Tailwind v4, Flux UI, fasi 1-3), piano 2025 storico senza segnaposto `[Feature Name]`, nome progetto rimosso |

### Indice e duplicati

- `docs/00-INDEX.md` riscritto: frontmatter duplicato a meta' file eliminato, sezioni "Design Comuni" fuse (link Sixteen/Cms corretti con i path reali), sezione "Story e followups aperti" con link a questa story, 5.8, 5.12, brainstorming, epic 1 e log.
- `docs/00-index.md` marcato `superseded` (copia in minuscolo dell'indice); `docs/INDEX.md` (stub) collegato a `00-INDEX.md`.
- `docs/archive/bugfix-icons-missing.md` e `docs/archive/mcp_integration.md` collegati ai duplicati in `docs/` e `docs/legacy/`; nessun file cancellato o rinominato.

## Verifica

- `php -l` su tutti i 206 file della fase B: 0 errori, 0 file mancanti (eseguito il 2026-10-07).
- `cd laravel && ./vendor/bin/phpstan analyse Modules` (eseguito dal coordinatore a fine fase B): exit 0, `[OK] No errors`.
- `grep -rlE '^(<<<<<<< |>>>>>>> |\|\|\|\|\|\|\| )' laravel/Modules/UI` (esclusi `vendor`, `node_modules`, `.git`): nessun risultato dopo la fase docs (i `.gitignore` contengono solo il pattern legittimo `.merge_file_*`).
- Pest non eseguito in questa story (vedi followup F10).

## Followups aperti, per priorita'

Ogni voce e' stata ricontrollata nel codice corrente il 2026-10-07. "Verificato" = lo stato descritto e' ancora vero; "da verificare" = non e' stato possibile confermarlo con letture statiche.

### Priorita' alta (sicurezza e coerenza)

1. **Output non sanitizzato nelle view.** Verificato: `resources/views/components/ui/button.blade.php:53` emette `{!! $tagAttr !!}`; `resources/views/components/blocks/educational_material_detail.blade.php:52` emette `{!! $material->content !!}`; `app/Http/Controllers/LanguageController.php:28` fa `redirect()->back()` (il locale e' gia' validato contro `app.supported_locales`, l'URL di ritorno no). Il test `BladeXssMitigationsTest` citato dal report non esiste piu' (nessun file corrispondente in `tests/`). Azione: sanitizzare o limitare `$tagAttr` ai tag consentiti, sanitizzare `$material->content` alla scrittura o all'output.
2. **Story 12.1 non coerente con il codice.** Verificato: `app/Http/Livewire/Toast.php` e `DarkModeSwitcher.php` esistono e sono montati (`<livewire:toast />` in `Modules/User/.../layouts/main.blade.php:49`, `Themes/Sixteen/.../layouts/main.blade.php:26`, `Themes/TwentyOne/.../layouts/main.blade.php:22`; `<livewire:dark-mode-switcher />` in `Modules/Fixcity/.../headernav/agid.blade.php:62`). Il layout UI `components/layouts/main.blade.php:27` usa gia' `ToastWidget`. La story [12.1](./12.1.retire-ui-http-livewire.story.md) e' `done` ma `DarkModeSwitcher.php` non e' stato ritirato. Azione: migrare i consumatori ai widget oppure riaprire/collegare la story; se si ritirano i file, togliere da `UiGapCloser100Test.php` i due test Livewire.
3. **Story trait `EnsuresUiDatabaseSchema` incoerente.** Verificato: la story [ensures-ui-database-schema-trait-unused](raccolta-storie-e-requisiti-parte-a.md#ensures-ui-database-schema-trait-unused-story-32780ea1ff) e' `done` con decisione "delete", ma `tests/Support/EnsuresUiDatabaseSchema.php` esiste ancora, e la classe `EnsuresUiDatabaseSchemaProbe` e' dichiarata due volte (`tests/Fixtures/EnsuresUiDatabaseSchemaProbe.php:11` e `tests/Fixtures/UiPhpstanTraitProbes.php:11`). Azione: eseguire la cancellazione decisa oppure aggiornare la story.
4. **Test su utente e connessione DB.** Verificato staticamente: `GetUserDataActionTest.php` costruisce una classe anonima che estende `Illuminate\Foundation\Auth\User`, mentre `GetUserDataAction` richiede `Modules\User\Models\User` (`instanceof`, riga 22); `app/Models/BaseModel.php:15` ha `$connection = 'u_i'`, mentre `tests/Support/EnsuresUiDatabaseSchema.php:20` crea tabelle su `Schema::connection('xot')`. Da verificare con Pest se i test si comportano come atteso.
5. **`UserContract` incompleto.** Verificato: `Modules/Xot/app/Contracts/UserContract.php` non dichiara `getRoleNames()` ne' `getAllPermissions()`; senza di essi `GetUserDataAction` non puo' passare al contratto (regola `prefer-contracts`).

### Priorita' media (comportamento e traduzioni)

6. **`TableLayoutEnum::getTooltip()/getHelperText()`** (`app/Enums/TableLayoutEnum.php:38,43`) leggono `<value>.tooltip` senza il prefisso `values.`, mentre `lang/it/table_layout_enum.php` ha le chiavi sotto `values` e `EnumTrait` (`Modules/Xot/app/Traits/EnumTrait.php:38,43`) usa gia' il prefisso. Verificato. Azione: rimuovere gli override o aggiungere `values.`.
7. **`lang/en` e `lang/de` senza `corner_position_enum.php`.** Verificato: esiste solo `lang/it/corner_position_enum.php`; fuori dall'italiano `CornerPositionEnum` restituisce `fix:<chiave>`.
8. **`lang/de/auth.php`** non ha `navigation.primary` e `navigation.learn_more`, usate da `resources/views/components/ui/app/header.blade.php:20,24` (presenti in `it` e `en`). Verificato.
9. **Placeholder nei lang `it`.** Verificato: `actions.save` con `label`, `icon` e `tooltip` tutti uguali a `save` in `dark_mode_switcher.php:7`, `test.php`, `overlook.php`, `redirect.php`, `stat_with_icon.php`; `lang/it/table_layout.php:27-28` ha `fields.list` e `fields.grid` con valori `list`/`grid`. Azione: tradurre ("Salva", `heroicon-o-check`) o eliminare, come fatto in `user_calendar.php` e `group.php`.
10. **Chiavi scaffold `location_selector`.** Parzialmente verificato: `lang/it` ed `lang/en` hanno ancora `label`, `plural_label`, `navigation`, `fields`, `actions`; `lang/de` ora esiste ed ha solo `region`, `province`, `cap`, `validation`. Le chiavi `validation.*` sono usate da `LocationSelector.php:164,173`. Da verificare se le chiavi scaffold hanno consumatori prima di rimuoverle.
11. **Duplicato lang.** Verificato: `lang/it/table-layout-enum.php` (trattino) e' identico a `lang/it/table_layout_enum.php` (quello caricato come `ui::table_layout_enum`). Da collegare o marcare nella pulizia lang; non cancellare senza accordo.
12. **Asset logo.** Verificato: `assets/branding/img/logo-ft.svg` e' citato da `resources/views/components/headernav/simple.blade.php:10` e `components/logo/v1.blade.php:11`, ma il file non e' presente nel repository; `Modules/Cms` (4 view) e `Themes/TwentyOne` (login, register, reset, email, logo/simple) usano ancora `assets/predict/img`.

### Priorita' bassa (pulizia codice)

13. `app/Filament/Forms/Components/AddressField.php:30-42`: la closure `afterStateHydrated` e' un no-op (`$address->toArray()` senza uso). Verificato. Implementare l'idratazione o rimuoverla.
14. `app/Filament/Actions/Table/TableLayoutToggleTableAction.php:36,43,58,68` chiama metodi statici direttamente sul trait `HasTableLayoutPage` (deprecato da PHP 8.1, PHPStan non segnala). Verificato.
15. `app/Contracts/HasTableLayout.php` non ha riferimenti nel codice; l'azione usa l'interfaccia omonima `Modules\UI\Filament\Actions\Table\HasTableLayout`. Verificato. Valutare di unificarle.
16. `app/View/Components/Render/Block.php`: docblock di classe segnaposto `.` (riga 17) e ternario ridondante `is_string($view) ? $view : (string) $view` (riga 46). Verificato.
17. Config: `ui.dark_mode_switcher.enabled` letto da `DarkModeSwitcherWidget::canView()` (riga 52, default `true`) non e' definito in `config/`. Verificato.
18. `resources/views/filament/widgets/children.blade.php` e' un segnaposto da 7 righe senza rendering, nessun consumatore trovato. Verificato.
19. `resources/views/livewire/components/map/interactive-map.blade.php`: il componente esiste solo come `app/Livewire/Components/Map/InteractiveMap.php.old`; `ucfirst($selectedMarker['status'])` (righe 223, 226) richiede una stringa se la view tornasse in uso. Verificato.

### Da verificare (non confermabili senza esecuzione)

20. Eseguire `Modules/UI/tests/Unit/Enums/UIEnumsCoverageTest.php` con Pest quando l'app si avvia, per confermare le asserzioni `TableLayout` (primary, `heroicon-o-list-bullet`).
21. Possibili regressioni silenziose dove `ours` era migliore: nessun `dddx()` residuo fuori da commenti e backup (`grep` su `app`, `resources`, `tests`), ma il confronto semantico completo ours/theirs non e' stato rifatto. Non verificato.
22. Larastan e `view-string`: `RadioImage`, `RadioIcon`, `ToastWidget` usano `@var view-string` sulla property; `DarkModeSwitcher` ha `@phpstan-var view-string`. PHPStan e' a zero errori; riaprire solo se compaiono `property.phpDocType` o `view-string`.
23. `Category.is_active` e' `int` senza cast (`app/Models/Category.php:33`): `(int) $category->is_active` e `assertSame(1, ...)` sono entrambi accettabili. Nessuna azione.


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo UI (multilingua it/en/de/es)"
type: story
status: implemented
module: UI
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo UI

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('ui::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/UI/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere. Se l'originale era inglese, `en` lo conserva e `it` e' la traduzione.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt`, per i default testuali di `@props` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori che arrivano dal modello o dal CMS, `alt=""` decorativo.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 2.685 occorrenze in 192 file a 135 in 50 file (stesso strumento, commit di partenza contro stato attuale).
- Oltre 180 Blade convertite: blocchi CMS (hero, CTA, blog, sezioni di funzioni, header, galleria, newsletter, listini, statistiche, testimonianze, appuntamenti, documenti, materiali, idoneita', dashboard paziente, notifiche, profilo), componenti `ui/`, `filament/` e `livewire/`. Portati a `__()` anche i default testuali di `@props` e i `?? 'Testo'`.
- Creati 24 file lingua per ognuna delle quattro lingue, circa 860 chiavi per lingua: 21 di blocchi (`blocks_hero`, `blocks_cta`, `blocks_blog`, `blocks_feature_sections`, `blocks_header`, `blocks_gallery`, `blocks_newsletter`, `blocks_newsletter_archivied`, `blocks_appointments`, `blocks_documents_list`, `blocks_educational_materials`, `blocks_eligibility_checker`, `blocks_notifications_list`, `blocks_patient_dashboard`, `blocks_pricing`, `blocks_pricing_plans`, `blocks_slider`, `blocks_stats`, `blocks_testimonials`, `blocks_user_profile`, `blocks_demo_shared`) e 3 di componenti (`components_ui`, `components_shell`, `components_common`).
- Completati de/es nei file condivisi per le chiavi usate dalle Blade: `auth`, `components`, `datepicker`, `interactive_map`, `navigation`, `redirect`, `services`, `stepper`, `studio-selector`, `widgets`.
- Scelte: gli originali italiani restano identici in `it`; gli originali inglesi (demo Tailwind) sono identici in `en`; il riempitivo latino e' uguale in tutte le lingue; le date demo seguono il formato di ogni lingua; le frasi spezzate dal markup sono scritte perche' la coda resti valida; i parametri sono `:plan`, `:price`, `:count`, `:company`, `:number`.

## Residui dichiarati (135 occorrenze)

| Categoria | N |
|---|---:|
| Direttive Blade e frammenti Alpine (`@error`, `@csrf`, `@svg`, `@teleport`, ...): falsi positivi | 40 |
| Nomi di persona nei blocchi demo (autori, testimonianze) | 37 |
| Riempitivo latino (lorem ipsum), senza lingua | 31 |
| Marchi (social, loghi di clienti demo) | 10 |
| Segnaposto e scaffold di sviluppo | 6 |
| Codice valuta `USD` | 4 |
| Nomi di file in pannelli di codice demo | 4 |
| Luogo (nome proprio) in un annuncio demo | 3 |

Testi in PHP (`->label()` e simili): non cercati in questa campagna sul modulo, quindi non toccati.

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- In `blocks_pricing_plans`, `blocks_stats` e `blocks_testimonials` i valori `it` erano l'originale inglese dei demo Tailwind. Sono stati tradotti (148 valori: 100, 44 e 4) con `:parametri` ed entita' `&nbsp;` invariati; restano uguali il lorem ipsum, che e' segnaposto in tutte le lingue, e i nomi di piano che sono nomi di prodotto (Enterprise, Hobby, Premium, Scale, Starter, Startup, Team).
- Alcuni file `de` preesistenti contengono ancora voci in italiano, non sovrascritte; alcune chiavi preesistenti hanno quattro elementi invece di cinque e non sono state rinominate.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

## Seguito: forma delle chiavi

Le chiavi a 2-3 segmenti create da questa campagna sono state in parte portate a `ns::file.collezione.chiave.tipo`: **62 chiavi spostate** in questo proprietario (stesso testo, tutte le lingue, usi riscritti, nessun uso della vecchia chiave rimasto). La frase sui «tre o quattro elementi» qui sopra descrive lo stato precedente: le chiavi rimaste a 3-4 elementi non sono state verificate una per una; la misura assoluta, lo strumento e i residui sono in [la story di Lang](../../../../Lang/docs/stories/translation-key-shape-rekey.story.md).

## Chiavi mancanti colmate

Il controllo statico `bashscripts/tools/i18n/check-blade-keys.php` (solo `Modules/UI`, 300 Blade, 2.909 usi) segnalava 36 chiavi distinte usate dalle Blade e assenti dai file lingua, tutte anteriori alla campagna. Una chiave assente mostra la chiave grezza (o l'italiano, se manca solo in `en`/`de`/`es`).

| Lingua | Prima | Dopo |
|---|---:|---:|
| `it` | 14 | 0 |
| `en` | 17 | 2 |
| `de` | 23 | 2 |
| `es` | 36 | 2 |

Aggiunti i valori alle chiavi cosi' come le usano le Blade (nessuna rinominata, nessuna Blade toccata). Le chiavi a 3-4 elementi di `studio_selector`, `widgets.user-calendar`, `aws_test` e `pages.s3test` restano nella forma gia' in uso.

| Chiave (famiglia) | Blade | File lingua toccati |
|---|---|---|
| `ui::studio_selector.*` (11) | `ui/studio-selector` | `studio_selector.php` nuovo in `it`, `en`, `de`, `es` |
| `ui::widgets.user-calendar.*` (3) | `filament/widgets/user-calendar` | `widgets.php` in `it`, `en`, `de`, `es` |
| `ui::auth.profile.*`, `ui::auth.logout.cancel_button` (10) | `components/blocks/change_password` | `auth.php` in `de` (requisiti password) e `es` |
| `ui::components.state_icons.no_transitions` | `components/ui/state-icons-split` | `components.php` in `de`, `es` |
| `ui::aws_test.no_results` | `awstest`, `test-results` | `aws_test.php` nuovo in `en`, `de`, `es` (in `it` c'era gia') |
| `ui::pages.s3test.*` (2) | `filament/clusters/test/pages/s3test` | `pages.php` nuovo in `es` |
| `ui::opening_hours.*` (6) | `filament/forms/components/opening-hours-field` | `opening_hours.php` nuovo in `es` |

Note sui valori: `it` e' l'italiano naturale (nessuna Blade aveva un testo di riserva); `en`, `de`, `es` sono traduzioni, con `:studio_name` e `:count` invariati. `doctors_count` e' letto con `trans_choice` e usa il formato `{1} ...|[2,*] ...`. Per `studio_selector` in `es` la parola e' «clinica» e in `de` «Praxis», come nel `studio-selector.php` esistente.

Restano 2 chiavi, fuori dal perimetro di questa passata (non sono in `Modules/UI/lang`): `user::login.page.title` e `user::login.page.subtitle`, usate da `components/layouts/auth-split` e assenti in `en`, `de`, `es` del modulo User.

Da sapere, non toccato: `de/auth.php` ha ancora in italiano `register.*`, la maggior parte di `profile.*` (anche `update_password`, usata da `change_password`), `user_dropdown.*` e `logout.*` (il controllo le conta come presenti perche' la chiave esiste); `en/studio-selector.php` e `de/studio-selector.php` hanno ancora in italiano le voci `actions`, `empty`, `fields`, `accessibility`. Il controllo e' euristico e non cerca chiavi costruite a runtime; nessuna pagina e' stata guardata in un browser.

### Passata 2026-10-30 (sessione 97f16a39, i18n-geo-ui: UI)

Scanner `Modules/UI`: prima 162 occorrenze in 57 file (126 text, 9 attr, 3 route-page-name, 24 route-unknown), dopo 162 in 57 file: nessuna Blade toccata, ogni voce valutata.

- Falsi positivi dello scanner (nessun testo da tradurre): direttive Blade e frammenti Alpine (`@error`, `@csrf`, `@method`, `@svg`, `@teleport`, `@break @case`, `, 'disabled': currentStep` in `stepper`, `aria-label` con `getDayAriaLabel(day)` e con `@js(__('ui::auth.navigation.*'))`).
- Demo Tailwind lasciate: nomi di persona e di luogo («San Francisco, CA»), lorem ipsum, `USD`, marchi (Facebook, Twitter, WhatsApp, loghi `alt` Tuple/Mirage/StaticKit/Transistor/Workcation), nomi di file nei pannelli di codice.
- Scaffold: `index` («Hello World»), `layouts/master` («Module UI»), `components/nav-link` («nav-link»), `filament/table/collapsible-row-content` («AAAAAAA»), `filament/widgets/stat-with-icon` («BBB», la Blade non compila gia' prima: la corregge un altro agente).
- Non toccate per decisione dell'utente: 24 `route-unknown` e 3 `route-page-name` (`profile.edit` in `patient_dashboard`, `user_profile`, `ui/app/header`).
- Controlli: `check-blade-keys` su `Modules/UI`: restano 2 chiavi mancanti, entrambe `user::login.page.*` (modulo User); le altre erano gia' state colmate dalla sezione «Chiavi mancanti colmate» qui sopra (task `ui-missing-lang-keys`), non da questa passata.
- Non verificato: il confronto `en == it` sulle 944 chiavi usate dalle Blade trova 173 (en), 169 (de) e 157 (es) valori uguali all'italiano; la gran parte e' lorem ipsum, nomi di prodotto o termini uguali (Blog, Video, Logo); le voci italiane vere in `de/auth.php` sono gia' elencate sopra e non sono state toccate.


<a id="cookiebar-visual-audit-story-087f2f3ec4"></a>

## Cookiebar visual audit and accessibility compliance

Fonte `stories/cookiebar-visual-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: ui-audit-story
title: Cookiebar visual audit and accessibility compliance
status: todo
links:
  github_issue: 0
  module: UI
  related_stories:
    - ui-module-bmad-setup.story.md
    - phpstan-cleanup-ui.story.md
created: 2026-10-14T13:36:00Z
updated: 2026-10-14T13:36:00Z
~~~

</details>

# Cookiebar Visual Audit

## Objective

Audit the `ui/cookiebar.blade.php` component for visual quality, accessibility, and compliance with cookie consent regulations (GDPR/LDMA).

## Current State

File: `laravel/Modules/UI/resources/views/components/ui/cookiebar.blade.php`

Issues identified:
- Inline `<script>` and `<style>` tags violate Livewire/Blade component isolation
- No `prefers-reduced-motion` media query support
- Auto-hide on scroll is jarring and may confuse users with motor impairments
- No focus management for keyboard navigation
- The `acceptText`, `rejectText`, `customizeText` props use `__()` but the default strings are hardcoded Italian
- Missing `role="dialog"` and `aria-live` for screen readers
- Cookie preference state not persisted in a testable way (`$wire.acceptAllCookies()` called but the Livewire method may not exist)
- No test coverage for the component (see `ComponentFilesExistTest` only checks existence)

## Actors Affected

- **All visitors**: First thing seen on the front-of-house web properties (customer QR menu, waiter portal, public pages)
- **Privacy officers**: Must verify GDPR/LDMA compliance before go-live

## Acceptance Criteria

- [ ] Remove inline `<script>`: move to a dedicated JS module or Livewire `wire:ignore`
- [ ] Remove inline `<style>`: use Tailwind classes (already mostly done) with `@layer components`
- [ ] Add `prefers-reduced-motion: reduce` to the scroll hide/show animation
- [ ] Add `role="dialog" aria-live="polite"` and `aria-label` for screen readers
- [ ] Ensure all buttons are reachable via Tab and have visible focus rings (`focus:ring-2`)
- [ ] Verify `$wire.acceptAllCookies()`, `$wire.rejectAllCookies()`, `$wire.showCookiePreferences()` methods exist on the parent Livewire component
- [ ] Add a Pest feature test that renders the cookiebar and asserts the presence of accept/reject buttons
- [ ] Default strings should use translation keys consistently, not hardcoded Italian

## Implementation Notes

- The cookiebar is rendered on FO web pages (Folio routes). No Filament admin usage.
- Related: the cookie policy URL should be configurable from `CompanyConfig` or the Cms module's settings.
- Consider using the `a11y-accessibility` MCP server for automated accessibility checking.

## Related Links

- Component: `Modules/UI/resources/views/components/ui/cookiebar.blade.php`
- Test: `Modules/UI/tests/Feature/ComponentFilesExistTest.php`
- Convention: `bashscripts/docs/prompts/55-md-conventions.md`


<a id="docs-organization-ui-story-0d093498ca"></a>

## Riordino della docs del modulo UI

Fonte `stories/docs-organization-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Riordino della docs del modulo UI"
type: story
status: partial
created: 2026-10-20
updated: 2026-10-20
module: UI
tags: [docs, ui, bmad, riordino, gitignore, maiuscole, frontmatter]
qmd: "ui docs riordino coppie maiuscole superseded gitignore story phpstan radice docs versionate frontmatter minimo indice canonico 00-INDEX vuoti"
related:
  - ../00-INDEX.md
  - ./docs-ui-studio-e-ingressi.story.md
  - ./phpstan-test-wave-ui.story.md
  - ../../../Lang/docs/stories/docs-organization-lang.story.md
  - ../../../../../bashscripts/docs/modular-bmad-story-policy.md
  - ../../../../../bashscripts/docs/prompts/44-module-docs-continuous.md
~~~

</details>

# Riordino della docs del modulo UI

## Richiesta
Fase BMAD documentazione (lane DOCS, UI, ultimo dei tre moduli). Ordine permanente dell'utente: riordinare di continuo le docs di moduli e temi. Perimetro: solo file `.md`, la loro organizzazione e `docs/.gitignore`. Nessun codice, nessun commit.

## Analisi
- `docs/.gitignore` aveva `phpstan*` (riga 214) con la negazione `!stories/phpstan-*.story.md` (riga 216): le story in `stories/` erano visibili, quelle fuori da `stories/` no. Il `.gitignore` radice del modulo non e' stato toccato.
- Un'altra sessione lavora sulla radice della docs di UI: ha cancellato `readme.md` e `bmad/readme.md`, creato `readme-legacy-snapshot.md` e un `INDEX.md` non tracciato che si dichiara canonico. Questi file non sono stati toccati e spiegano parte della differenza nei numeri sotto (le coppie `readme.md`/`README.md` sono sparite da sole).
- 305 dei 483 `.md` hanno 0 byte.

## Modifiche
- **`docs/.gitignore`**: aggiunta `!phpstan-*.story.md` subito dopo la regola esistente. Prova con `git check-ignore -v -n` e con l'exit code:
  - prima: `docs/phpstan-test-wave-ui.story.md` e il path ipotetico `docs/phpstan-ipotetica-lcu.story.md` coperti da `docs/.gitignore:214:phpstan*` (exit 0, ignorati); `docs/stories/phpstan-ipotetica-lcu.story.md` gia' riabilitato da `:216`.
  - dopo: gli stessi due path risolvono su `docs/.gitignore:218:!phpstan-*.story.md` (exit 1, visibili). `docs/phpstan-ipotetica-lcu.md` (non story) e `docs/phpstan/x.md` restano ignorati, come voluto.
- **Gemelli per maiuscole**: canonico = nome minuscolo (eccezioni `README.md`, `AGENTS.md`, `00-INDEX.md`; per `INDEX.md`/`index.md` nelle sottocartelle, chi ha piu' riferimenti entranti). 7 gemelli marcati `status: superseded` con `superseded_by` (corpo invariato), tra cui la story `bmad/stories/STORY-UI-TABLE-LAYOUT-ENUM-TRANSLATIONS.md` (identica per sha256 al gemello minuscolo; due riferimenti entranti, quindi non cancellata, e le story non si cancellano mai). 1 gia' superseded (`00-index.md`). Nessuna cancellazione: nessun gemello aveva zero riferimenti con corpo equivalente.
- **Frontmatter minimo** (title, type, status: draft, created, updated, module, tags) a 38 file senza, corpo invariato. Escluso `index.md` (famiglia degli indici in lavorazione altrove).
- **Indice**: `00-INDEX.md` aggiornato con i conteggi reali e la sezione "Riordino della docs"; corretta la frase "non esiste `index.md`" (esiste, 2 righe).

## Verifica
Stesso script di misura di Lang e Cms (Python proprio, salta code fence e code span, controprova su cartella di prova), stessi criteri prima e dopo.

| Misura | Prima | Dopo |
|---|---|---|
| File `.md` | 484 | 484 (con questa story; l'altra sessione ha tolto `readme.md` e `bmad/readme.md` e aggiunto `readme-legacy-snapshot.md`) |
| `.md` nella radice di `docs/` | 223 | 223 |
| Coppie di path solo per maiuscole (gruppi) | 15 | 13 |
| Nomi con data o suffisso numerico | 0 | 0 |
| Non vuoti senza frontmatter | 40 | 1 (`index.md`, escluso) |
| `.md` di 0 byte | 305 | 305 |
| Link relativi rotti | 313 | 275 |
| File con marker di conflitto | 0 | 0 |
| `.md` ignorati e non tracciati | 0 | 0 |

Dei 15 gruppi iniziali, 2 sono spariti per la cancellazione di `readme.md` e `bmad/readme.md` fatta dall'altra sessione (verificato: `git ls-files` ha entrambe le coppie `README.md`/`readme.md`), 0 per la mia lane; i 7 gemelli marcati restano come path. Il calo dei link rotti (313 a 275) e' in parte dell'altra sessione: il mio lavoro non ha toccato link. Controprova degli zeri: marker con `rg -P` e `/bin/grep -E`; nomi datati con una regex indipendente (`find | grep -E`); 0 byte con `find -size 0` (305 nei due metodi).

## Decisioni
- Stessa regola di Lang e Cms: canonico minuscolo, gemello superseded, cancellazione solo con zero riferimenti.
- Non ho toccato `INDEX.md`, `index.md`, `readme-legacy-snapshot.md` e le cancellazioni dell'altra sessione.

## Aperto
- **Due indici che si dichiarano canonici**: `00-INDEX.md` (contratto docs e ordine dell'utente) e `INDEX.md` non tracciato con `status: canonical`. Va deciso quale resta; l'altro deve rimandare.
- **Coppie divergenti** (decisione dell'owner): `bmad/00-index.md` (9.9 KB) contro `bmad/00-INDEX.md` (3.5 KB); `wiki/00-index.md` contro `wiki/00-INDEX.md`; `wiki/agents.md` contro `wiki/AGENTS.md`; `wiki/INDEX.md` contro `wiki/index.md`.
- **305 `.md` di 0 byte**: un file vuoto non e' documentazione ma e' tracciato e a volte referenziato (`filament/ListRecords.md` e `filament/listrecords.md` sono entrambi vuoti). Serve la decisione sul destino prima di cancellarli (regola: zero riferimenti, due metodi).
- **Radice di `docs/`**: restano 223 `.md`. Nessuno strumento del repo sposta file tra cartelle riscrivendo i riferimenti.
- **Link rotti**: la riparazione e' dello strumento in lavorazione in un'altra sessione; qui nessun `--fix`.


<a id="docs-ui-studio-e-ingressi-story-9d1056730c"></a>

## UI: studio del modulo e riordino degli ingressi docs

Fonte `stories/docs-ui-studio-e-ingressi.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: studio del modulo e riordino degli ingressi docs"
type: story
status: done
created: 2026-10-14
updated: 2026-10-14
module: UI
tags: [docs, organizzazione, ui, bmad, link]
related: [bmad-output/stories/docs-organization/README.md, bmad-output/docs-architecture/module-theme-docs-contract.md, laravel/Modules/Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md]
qmd: "ui docs studio ingressi readme 00-INDEX architecture verifica link rotti pest phpstan"
~~~

</details>

# UI: studio del modulo e riordino degli ingressi docs

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare il codice di `laravel/Modules/UI`, confrontarlo con `docs/` e correggere gli ingressi con soli fatti verificati. Misure di
partenza dell'audit: 294 file `.md`, 96% dei link rotti, nessun `index.md`.

## Analisi

- Il contratto vuole `00-INDEX.md` come indice canonico: UI lo aveva, ma linkava `schema/` (cartella inesistente alla radice di
  `docs/`). Il `README.md` era un elenco di tre link. Non va creato un `index.md`.
- Il modulo e' un kit di primitive: 17 colonne, 19 campi form, 14 blocchi, 12 widget, 6 Actions, 3 modelli piu' `BaseModel`, nessuna
  Resource CRUD, rotte vuote. Consumato da Activity, Blog, Cms, Media, User, Xot.
- La mappa del codice `bmad/architecture.md` e' la migliore descrizione disponibile ma aveva 7 punti superati (cartella `app/Services`
  inesistente, `resources/lang` inesistente, 15 colonne invece di 17, 11 widget invece di 12, PHPStan e Pest "non eseguiti").
- Link: misurati con `--busy-minutes 0` (con il filtro di default il tool salta i file toccati da meno di 10 minuti e sottostima: 4 eventi
  contro 1522). Cause dei 1522 eventi in 159 file: 1255 file del modulo che non esistono (di cui 891 in `_archive/INDEX.md`, un elenco
  generato che punta a sottocartelle sparite), 122 verso docs di altri moduli o temi (soprattutto `Themes/docs/shared-components/`, che
  non esiste), 84 verso `docs/` della radice del repo, 47 fuori dal modulo, 14 verso directory inesistenti.
- Altri difetti: `bmad/purpose.md` e `wiki/purpose.md` hanno lo stesso corpo; `wiki/log.md` era citato da 3 file e non esisteva;
  `investigation/ui-investigation.md` aveva YAML non valido (`#XXX` non quotato); `bmad/architecture.md` ha la chiave `title` doppia;
  `bmad/stories/schema-org-reusable-components.story.md` contiene marker di merge; `laravel/Modules/UI/README.md` (fuori da `docs/`) ha
  marker di merge non risolti e `ARCHITECTURE.md` e `GETTING_STARTED.md` hanno segnaposto `$MOD`.

## Modifiche (solo in `laravel/Modules/UI/docs/`)

| File | Modifica |
|---|---|
| `00-INDEX.md` | tolto `schema/`; directory classificate (canoniche, evidence, legacy); ingressi duplicati dichiarati; stato misurato |
| `README.md` | da elenco di link a identita', ownership, contenuto con conteggi, quick start, limiti |
| `decision-log.md` | voce 2026-10-14 in testa |
| `wiki/log.md` | nuovo, con la voce del giorno |
| `wiki/purpose.md`, `bmad/architecture.md` | in coda sezione "Verifica del 2026-10-14", testo originale intatto |
| `investigation/ui-investigation.md` | YAML valido e `status: stale` con motivo |

Non toccati: `stories/` altrui, `bmad/` (resto), `wiki/` (resto), `_archive/`, nessun file di codice, nessun `--fix` ne' `--annotate` del tool
(`--annotate` agisce su tutta la cartella e non ha filtro per file: 1522 link in 159 file).

## Verifica

```
phpstan analyse Modules/UI                      exit 0
pest Modules/UI/tests (sqlite :memory:)         Tests: 16 failed, 1 risky, 109 skipped, 218 passed (713 assertions), 99.24s
   falliti: GroupColumnTest (3), OpeningHoursColumnTest (1), GetUserDataActionTest (7), UiBasePolicyBehaviorTest (1),
            UiFilamentComponentsCoverageTest (1), UiGapCloser100Test (1), UiRemainingCoverage100Test (2); cause non indagate
   saltati: 84 per "DB ui (themes/categories) non disponibile"
php artisan module:list                          [Enabled] UI
```

Link non risolti sui file toccati (dry-run, `--by-name`, `--busy-minutes 0`, eventi `unresolved`, prima -> dopo): `00-INDEX.md` 1 -> 0 e
`README.md` 1 -> 0 (entrambi il link a `schema/`); `decision-log.md`, `wiki/log.md`, `wiki/purpose.md`, `bmad/architecture.md`,
`investigation/ui-investigation.md` e questa story 0 -> 0. Totale del perimetro 1522 -> 1518 (2 in meno sono i miei, gli altri 2 vengono da altre
passate nello stesso periodo). I rimanenti 1518 sono in file che non ho toccato.

## Decisioni

- Un solo ingresso: `00-INDEX.md`; gli indici di `wiki/` e `bmad/` restano, dichiarati legacy.
- Le verifiche si aggiungono in coda ai documenti altrui, non si riscrivono le loro righe.
- Nessuna annotazione in massa: serve un filtro per file nel tool prima di usare `--annotate` su 159 file.

## Aperto

1. Cause dei 16 test falliti e dei 109 saltati: serve un database `ui` di scratch.
2. Marker di merge in `laravel/Modules/UI/README.md` e in `docs/bmad/stories/schema-org-reusable-components.story.md`.
3. Riordino dei 4 indici di `wiki/` e dei 4 di `bmad/` (DOC-004).
4. `_archive/INDEX.md`: 891 link a sottocartelle inesistenti, da rigenerare o marcare superseded.
5. Il tool dovrebbe accettare `--file` per `links --annotate`.


<a id="inbound-content-cards-story-9dcc25a253"></a>

## Componenti riusabili per card contenuti

Fonte `stories/inbound-content-cards.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: IM-UI-001
title: "Componenti riusabili per card contenuti"
type: story
module: UI
epic: "II Contenuti pilota"
status: backlog
priority: P1
owner: module:UI
scope: "laravel/Modules/UI/docs/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, ui, card, wcag]
qmd: "card articolo evento CTA accessibile riuso UI"
related: [IM-BLOG-004, IM-CMS-001, IM-SIXTEEN-001]
issues: []
discussions: []
~~~

</details>

# Componenti riusabili per card contenuti

## Richiesta / scopo
Come lettore voglio distinguere rapidamente articolo, evento, data, stato e azione primaria in una card accessibile.

## Acceptance Criteria
- [ ] La card riusa dati Article e non contiene query o regole dominio.
- [ ] Il link ha nome accessibile, focus visibile e target prevedibile.
- [ ] La resa non dipende da font pesanti, colore solo o animazioni.
- [ ] Il componente funziona nei temi owner senza duplicare markup inutilmente.

## Tasks / Subtasks
- [ ] Verificare componenti UI esistenti prima di aggiungere codice.
- [ ] Documentare contratto dati minimo.
- [ ] Coprire mobile, zoom e prefers-reduced-motion.

## Owned File / Module Scope
UI docs/componenti riusabili; nessun dominio Blog.

## Testing / Verifica
Blade/view cache, audit WCAG manuale e snapshot solo se già convenzionale.

## Dipendenze
IM-BLOG-002.


<a id="phpstan-zero-errors-ui-story-085825b5c4"></a>

## STORY  PHPStan zero errori: modulo UI

Fonte `stories/phpstan-zero-errors-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan zero errori: modulo UI"
type: story
status: done
priority: low
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, ui, typecoverage, pest, bmad, swarm]
related:
  - "./phpstan-zero-errors-ui.dev.md"
  - "../../../../../docs/stories/all-modules-phpstan-zero-errors.story.md"
~~~

</details>

# Story: PHPStan zero errori: modulo UI

## User Request

Swarm PHPStan (2026-10-28): zero errori in `UI` (2 di baseline).

## Analysis

Una sola causa: `typeCoverage.paramTypeCoverage`, soglia 99 % **di progetto** (non di modulo). Il parametro non tipizzato era `$column` nella closure di `array_map` in `EventColumnTest` e `OrganizationColumnTest`, che verifica la proiezione `fields([...])` delle colonne schema.org. `GroupColumn::getFields()` dichiara `array<Column>` → il parametro e' `Filament\Tables\Columns\Column`.

## Result (verificato 2026-10-28)

- `phpstan analyse Modules/User Modules/Gdpr Modules/UI` → UI **2 → 0**; full-tree: 0 errori in UI e nessun `paramTypeCoverage` nell'albero.
- `php -l` pulito. **Pest non eseguito** (`.env.testing` = MySQL); la modifica e' solo un tipo nativo su una closure.

## Acceptance Criteria

- [x] 0 errori PHPStan in `Modules/UI`
- [x] Nessun `@phpstan-ignore`, baseline o modifica a `phpstan.neon`; nessun file cancellato
- [ ] Pest `EventColumnTest` / `OrganizationColumnTest` in sqlite
- [ ] Commit (il modulo e' in un rebase interattivo dell'utente: nessun commit fatto)

## Decisioni aperte

- `EventColumnTest` e `OrganizationColumnTest` differiscono solo per classe, nomi e numeri attesi: candidati a un dataset Pest unico (non fatto: fuori dallo scopo degli errori).
- `.md` con suffisso numerico nel nome (`phpstan-fixes.md`, `phpstan-radio-badge-fix.md`, `wiki/_integration/*-1.md`): rinomina non fatta (collisioni con i file senza suffisso, da unire a mano).

## GitHub (tracciamento)

### Issues
- TODO (`gh` non installato su questa macchina)
### Discussions
- TODO


<a id="placeholder-translations-cleanup-story-b8b56ad661"></a>

## Via le traduzioni segnaposto dai file di lingua

Fonte `stories/placeholder-translations-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/placeholder-translations.story.md"
~~~

</details>

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


<a id="psr-4-naming-and-dead-code-story-bac30a8140"></a>

## Fix PSR-4 namespace, duplicate fixture and dead test enum in UI

Fonte `stories/psr-4-naming-and-dead-code.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: psr-4-naming-and-dead-code
title: Fix PSR-4 namespace, duplicate fixture and dead test enum in UI
module: UI
type: bugfix
status: done
parent: Modules/Xot/docs/bmad/stories/5.301-psr-4-autoload-compliance-fleet.story.md
tags: [ui, psr-4, namespace, fixtures, tests, dead-code]
~~~

</details>

# Fix PSR-4 namespace, duplicate fixture and dead test enum in UI

## Context

`composer dump-autoload` (run from `laravel/`) flagged three UI items. Parent plan: [Story 5.301, PSR-4 autoload compliance fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#5-301-psr-4-autoload-compliance-fleet-story-16d3001a33).

## Decisions

### B. Enum namespace (`Modules\UI\App\Enums` to `Modules\UI\Enums`)

- File: `app/Enums/UiGroupColumnTypeEnum.php`.
- PSR-4 maps `Modules\UI\` to `app/`, so the namespace must be `Modules\UI\Enums`. `App\` also collides with Laravel's root namespace.
- Grep of `laravel/` for `Modules\UI\App` found no code consumer of this enum. Other hits were in docs (`Modules/Xot/CHANGELOG.md`, `Modules/Xot/docs/core/naming-conventions.md`, `Modules/UI/docs/ottimizzazioni-super-dry-kiss.md`). They are historical or illustrative and were left untouched.
- Cases and `getLabel()` are unchanged.
- Note: `Modules/UI/docs/bmad/stories/group-column-type-enum-getlabel-fix.story.md` says the real enum "remains unchanged". The namespace correction is an explicit exception requested for this PSR-4 fix. That story is not edited.

### C. Duplicate fixture (`UiPhpstanTraitProbes.php`)

- `diff` confirmed `tests/Fixtures/UiPhpstanTraitProbes.php` is identical to `tests/Fixtures/EnsuresUiDatabaseSchemaProbe.php`, the correctly named file.
- Repo grep for `UiPhpstanTraitProbes`: code had no references. Only docs referenced it: `Modules/Xot/docs/bmad/stories/5.301-psr-4-autoload-compliance-fleet.story.md`, `Modules/UI/docs/bmad/stories/cluster3-phpstan-swarm.story.md`, `Modules/UI/docs/stories/19.UI-merge-conflict-resolution.story.md`, `Modules/UI/docs/stories/phpstan-test-wave-ui.story.md`. These are historical and were left untouched.
- Decision: delete the duplicate. `EnsuresUiDatabaseSchemaProbe.php` remains.

### D. Dead `TestWorkerType` enum in `tests/Feature/GroupColumnTest.php`

- Grep of `Modules/UI` for `TestWorkerType`: the only code hit was the declaration. Other hits were in `Modules/UI/docs/wiki/index.md` (a title line).
- The test body never uses it. The fixture `Modules\UI\Tests\Fixtures\UiGroupColumnTypeEnum` already provides a BackedEnum with `HasLabel`.
- Decision: remove the declaration and its "Local test enum" comment (15 lines). The rest of the test is unchanged.

## Files changed

- `laravel/Modules/UI/app/Enums/UiGroupColumnTypeEnum.php`: namespace line.
- `laravel/Modules/UI/tests/Fixtures/UiPhpstanTraitProbes.php`: deleted (tracked file).
- `laravel/Modules/UI/tests/Feature/GroupColumnTest.php`: dead enum removed.

## Verification

```
php -l app/Enums/UiGroupColumnTypeEnum.php            -> No syntax errors detected
php -l tests/Feature/GroupColumnTest.php              -> No syntax errors detected

composer dump-autoload
(no warning mentions UiGroupColumnTypeEnum, UiPhpstanTraitProbes or GroupColumnTest;
 the remaining PSR-4 warnings are in Modules/IndennitaResponsabilita only)

./vendor/bin/pest Modules/UI/tests/Feature/GroupColumnTest.php --colors=never
Tests: 3 failed, 15 passed (26 assertions)
Failed:
- GroupColumn view rendering > it renders IconColumn boolean via toEmbeddedHtml instead of raw 1
- GroupColumn view rendering > it applies TextColumn formatState ...
- GroupColumn view rendering > it renders SelectColumn via toEmbedded...
Errors: BindingResolutionException "Target [Illuminate\Contracts\View\Factory] is not instantiable"
        and "Target class [translator] does not exist."
```

The three failures are in tests that call `view()` and `__()` without the application container. `tests/Feature/GroupColumnTest.php` does not declare `uses(\Modules\UI\Tests\TestCase::class)`, which `Modules/UI/tests/Pest.php` requires. The removed enum is not referenced by these tests, so this change does not cause them. This is a pre-existing gap that is out of scope for this story. Fixing it would be a follow-up story. No database error occurred, so the DB guard did not block the run.

## Related

- Sibling story for the Sigma module: `Modules/Sigma/docs/stories/psr-4-web-service-import-table-test.story.md`.


<a id="services-to-actions-ui-story-06e4a1e8bb"></a>

## STORY  Services -  Actions nel modulo UI (residui riapparsi)

Fonte `stories/services-to-actions-ui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo UI (residui riapparsi)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: UI
tags: [bmad, services, queueable-actions, no-services-rule, null-object, cleanup]
qmd: "ui services residui riapparsi ComponentService ThemeService UIService NullMapService NullGeocodingService Adapters Map"
related:
  - ./ui-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

# Services -> Actions nel modulo UI

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service` nei moduli; ogni use case diventa una
Spatie Queueable Action con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`,
cluster "Moduli piccoli").

## Analisi (lo scopo, non il messaggio)

La story di settembre [`ui-services-to-actions`](./ui-services-to-actions.story.md) aveva gia' chiuso la questione:
i cinque file erano gia' stati archiviati e `UIService` era stato cancellato. Nel commit `3bae460` (2026-10-07) sono
ricomparsi tutti e cinque. Verificato prima di toccare qualunque cosa:

| Classe | Scopo reale | Chiamanti (`rg` su Modules, Themes, app, config, resources, test, anche Blade) |
|---|---|---|
| `Services/ComponentService` | classe vuota (solo docblock) | nessuno |
| `Services/ThemeService` | classe vuota (solo docblock). Non e' lo `ThemeService` di Xot ne' quello del tema Sixteen: stesso nome breve, altro namespace | nessuno |
| `Services/UIService::asset()` | passthrough 1:1 verso `Modules\Xot\Actions\File\AssetAction` | nessuno |
| `Services/Map/NullMapService` | null object di `Contracts\MapServiceContract` | nessuno; copia (stesso codice, cambiano solo namespace e nome classe) di `Adapters/Map/NullMapServiceAdapter` |
| `Services/Map/NullGeocodingService` | null object di `Contracts\GeocodingServiceContract` | nessuno; copia di `Adapters/Map/NullGeocodingServiceAdapter` |

Le due classi `Null*` erano il caso da valutare: sono "fallback quando Geo non e' installato". Nessun provider le lega
al container (`rg` di `MapServiceContract` / `GeocodingServiceContract` in tutto `Modules`, `Themes`, `app`, `config`
trova solo contratti e null object). L'implementazione canonica e' quella in `app/Adapters/Map/` (naming di progetto per
le implementazioni di Contract, non `*Service`); la copia in `Services/Map` era un residuo.

## Modifiche

| Prima | Dopo |
|---|---|
| `app/Services/ComponentService.php`, `ThemeService.php` | eliminati (classi vuote) |
| `app/Services/UIService.php` | eliminato; chi serve chiama `app(\Modules\Xot\Actions\File\AssetAction::class)->execute($path)`. Non si crea una Action che incarta un'altra Action |
| `app/Services/Map/NullMapService.php`, `NullGeocodingService.php` | eliminati; restano `Adapters/Map/Null*ServiceAdapter` come implementazioni di fallback dei Contract |
| `app/Services/` | directory rimossa |

Nessuna `const` nel perimetro. Nessun chiamante da aggiornare.

File cancellati, recuperabili da `HEAD` del repo `Modules/UI`: `git show HEAD:app/Services/<file>`.

## Verifica

- `rg -e 'UI\\Services' -e UIService -e ComponentService -e NullMapService -e NullGeocodingService` su
  `laravel/Modules`, `Themes`, `app`, `config`, `routes`, `resources`, `tests` (esclusi docs/vendor): zero risultati
  oltre ai `UIServiceProvider` (provider Laravel, non pattern Service) e ai `Null*ServiceAdapter`.
- Nessun test del modulo referenziava le classi eliminate.
- PHPStan (`phpstan.neon`, da `laravel/`) su `Modules/UI/app/Adapters`: `[OK] No errors` (esecuzione unica per i cinque moduli, dettaglio nella story Media).

## Decisioni

- I null object non diventano Action: non hanno logica applicativa, implementano un Contract e vivono in `Adapters/`.
- Il binding dei Contract `UI\Contracts\MapServiceContract` / `GeocodingServiceContract` non esiste. Non l'ho creato
  (nessun consumatore): se Geo li dovesse usare, il fallback va registrato nel provider UI con `bindIf`.

## Aperto

- I due Contract `UI\Contracts\*ServiceContract` e le implementazioni null non hanno consumatori (Geo ha i propri
  `Geo\Contracts\GeocodingServiceContract`). Valutare se eliminarli insieme (cluster Geo, onda 4).


<a id="ui-audit-29c214264c"></a>

## ui audit

Fonte `stories/ui-audit.md`

---


<a id="ui-filament-contract-and-livewire-retire-story-50e0ceb728"></a>

## UI: contratto Filament, ritiro del Toast Livewire e copie risorte

Fonte `stories/ui-filament-contract-and-livewire-retire.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "UI: contratto Filament, ritiro del Toast Livewire e copie risorte"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: UI
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: [xot-test-harness-truth, livewire-to-filament-widgets-fleet]
related: [../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md, ../../../Xot/docs/stories/code-quality-filament-label-audit.story.md, services-to-actions-ui, docs-organization-ui]
tags: [ui, filament, blueprint, livewire, toast, location-selector, label, sqlite, ratchet-w3]
qmd: "ui filament contratto Toast Livewire ToastWidget LocationSelector to_geo location_selector extends diretti blueprint widget label hardcoded skip sqlite TestCase"
~~~

</details>

# UI: contratto Filament, ritiro del Toast Livewire e copie risorte

Fase BMAD: Plan (scheda di lavoro per domani). Scritta in sola lettura, senza Pest ne' PHPStan. Cifre del 2026-10-20 13:50-14:05 UTC, volatili.

## Richiesta
Ordine permanente dell'utente: migliorare la qualita' del codice con BMAD + second brain + filament blueprint, andando alla sorgente e capendo lo scopo, non il messaggio d'errore.

## Scopo
UI fornisce i pezzi di interfaccia condivisi (widget, colonne, campi) usati dai pannelli e dal front office. Il `Toast` doveva mostrare messaggi di feedback all'utente. La story di migrazione ha gia' creato il gemello Filament `ToastWidget` e lo monta nel layout UI, ma ne' la classe Livewire ne' il widget mostrano nulla: le loro viste sono un `<div>` vuoto. Il vero ascoltatore dell'evento `toast` (Alpine, 439 righe) sta in una vista che nessuna classe rende, e 4 file lanciano comunque `dispatch('toast', ...)`. Ritirare il guscio senza decidere dove vive il toast significa spegnere un feedback che forse non si e' mai visto. Il resto sono contratti del blueprint (basi XotBase, lingua, nessuna logica nei form) e copie tornate col pull.

## Stato misurato
- Toast Livewire: `Modules/UI/app/Http/Livewire/Toast.php` (26 righe, render di `ui::livewire.toast`, 8 righe, `<div>` vuoto). `_components.json` di `Http/Livewire` e' `[]`: l'alias `toast` non e' registrato. Tag: `Modules/User/resources/views/components/layouts/main.blade.php:48` `<livewire:toast />` e `UI/resources/views/components/layouts/main.blade.php.stub:23`. Gemello: `Filament/Widgets/ToastWidget.php` (40 righe, `$isDiscovered = false`, vista `ui::filament.widgets.toast` di 7 righe, vuota), montato da `UI/resources/views/components/layouts/main.blade.php:27`. Test: `tests/Unit/UiGapCloser100Test.php:22,46-48` (Toast) e `:51-52` (ToastWidget). `rg -n 'livewire:toast|ToastWidget' Modules --glob '*.php' --glob '*.blade.php' --glob '*.stub'`.
- Ascoltatore vero: `Modules/User/resources/views/livewire/toast.blade.php` (439 righe, `window.addEventListener('toast', ...)`), nessuna classe lo rende. Dispatcher: `Quaeris/.../ViewQuestionChart.php:77,85`, `User/app/Filament/Widgets/Profile/DeleteAccountWidget.php:35,44`, `User/app/Http/Livewire/Profile/DeleteAccount.php:31,41,52` (`rg -n "dispatch\('toast'" Modules/*/app`). Nel layout User c'e' gia' `@livewire('notifications')` (:49).
- `extends` diretti di Filament in `app/Filament`: 1, `Forms/Components/LocationSelector.php` (`Filament\Schemas\Components\Group`); il censimento ne contava 4, ma `OpeningHoursColumn`, `TimestampColumn`, `SortableIdColumn` estendono ormai `XotBaseTextColumn` (modifiche non committate: `git -C Modules/UI status --short`). Script risolto con gli `use`; controprova su Notify trova `ChannelCheckboxList`.
- `LocationSelector`: in UI esistono `app/Filament/Forms/Components/LocationSelector.php` (420 righe), `LocationSelector.php.to_geo` (377 righe) e `lang/{de,en,it}/location_selector.php` (25 righe ciascuno), tutti tracciati; Geo ha la sua `Geo/app/Filament/Forms/Components/LocationSelector.php` (`extends XotBaseGroup`, chiavi `geo::location_selector`, lang presente). Zero chiamanti della copia UI (`rg -n 'Forms\\Components\\LocationSelector' Modules`). Storia: tolta l'8 ottobre (`0ecaedc4`), tornata col pull del 20 ottobre.
- Blueprint: `docs/bmad/filament-blueprint.md:29` dice "Nessuna Resource tipizzata"; i file Filament sono 74: 12 widget (`Widgets/`), 17 colonne (`Tables/Columns`), 21 form (`Forms`), 2 `Components`, 1 pagina. Nessun elenco.
- Etichette hardcoded: 19 (`Components/Schema/PersonForm.php` 18, `Tables/Columns/IDColumn.php:23`); comando: `rg -nP -e "->(label|placeholder|helperText|heading|description|title)\(\s*['\"][^'\"\$]*[A-Za-z][^'\"\$]*['\"]\s*\)" Modules/UI/app/Filament | rg -v '^\S+:\d+:\s*(//|\*|/\*)'` (senza il secondo `rg` conta anche i commenti: 21). Il censimento diceva 20.
- Skip: 22 (`rg -o 'markTestSkipped|->skip\(' Modules/UI/tests --glob '*Test.php' | wc -l`), quasi tutti su temi che non ci sono (`pub_theme`, Sixteen, Kalshi, TwentyOne; in `laravel/Themes` esiste solo `Zero`): `ComponentReorganizationTest.php` 10, `ComponentFilesExistTest.php` 4, `KalshiHeroComponentTest.php` 2.
- sqlite: `tests/TestCase.php:51` (`$connectionsToTransact` con `sqlite`), `:67` `prepareSharedSqliteForTesting()`, `:133` `str_contains($database, 'fixcity_data.sqlite')` (nome di un altro progetto; esiste `XotBaseTestCase::sharedSqlitePath()` a `:258`).

## Lavoro
1. **Decidere dove vive il toast**, poi ritirare il guscio. Opzione A: convertire i 4 file dispatcher a `Filament\Notifications\Notification::make()->...->send()` (gia' montato nel layout) e cancellare vista orfana da 439 righe, `Toast.php`, `ui::livewire.toast`, tag e riga di stub, test `UiGapCloser100Test.php:46-48`. Opzione B: portare l'ascoltatore nella vista di `ToastWidget`. Rischio basso per A, medio per B; i dispatcher sono in Quaeris e User (altri owner).
2. **Cartella `UI/app/Http/Livewire`**: dopo il punto 1 resta solo `_components.json`; la guardia `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` vuole la cartella assente. Rischio basso.
3. **`LocationSelector` e coda** (5 file): cancellare dalla copia UI classe, `.to_geo`, 3 lang (Geo ha il proprio, nessun chiamante); poi `extends` diretti = 0. Rischio basso, ma il prossimo pull li riporta di nuovo: avvisare chi sincronizza (decisione 2).
4. **Blueprint**: aggiungere a `docs/bmad/filament-blueprint.md` l'elenco dei 12 widget, delle colonne e dei campi, togliere "Nessuna". Rischio nullo.
5. **19 etichette**: chiavi in `lang/<locale>/` di UI, `->label()` tolto dove la risoluzione e' automatica; `helperText('schema.org: name')` e' nota tecnica, decidere se e' testo utente. Coordinare con `code-quality-filament-label-audit`.
6. **22 skip su temi assenti**: i test descrivono temi di altri progetti. Spostarli nel tema o cancellarli, non lasciarli verdi per salto.
7. **sqlite**: `TestCase.php:133` usare `sharedSqlitePath()`; sqlite -> MySQL `_test` segue la decisione 1 di `xot-test-harness-truth`.

## Acceptance criteria
- [ ] `rg -n 'livewire:toast' Modules --glob '*.php' --glob '*.blade.php' --glob '*.stub'` non stampa nulla.
- [ ] `ls Modules/UI/app/Http/Livewire` fallisce.
- [ ] Ogni `dispatch('toast'` in `Modules/*/app` e' sparito o ha un ascoltatore montato (comando del Stato misurato).
- [ ] Lo script `extends` diretti stampa 0 su UI.
- [ ] `ls Modules/UI/app/Filament/Forms/Components/LocationSelector.php*` fallisce; `ls Modules/UI/lang/*/location_selector.php` fallisce.
- [ ] Il comando delle etichette (con il filtro dei commenti) stampa 0; `rg -n 'Nessuna' Modules/UI/docs/bmad/filament-blueprint.md` non stampa nulla.
- [ ] `rg -n 'fixcity_data' Modules/UI/tests` non stampa nulla.

## Verifica
Rilanciare i comandi di "Stato misurato"; per ogni zero, ripetere il `rg` su un caso noto (es. `rg -n 'livewire:toast' Modules/User` deve trovare la riga 48 prima della modifica). Dopo la cancellazione, `rg -w` sui nomi in `app`, `resources`, `routes`, `config`, `tests`; PHPStan mirato sui file toccati, in coda.

## Vincoli
- Nessun Pest/PHPUnit finche' la guardia DB non e' dentro e l'utente non ha confermato che i DB `*_test` sono usa-e-getta.
- PHPStan solo mirato e in coda `flock` di `11-phpstan.md`; un solo run completo a swarm fermo e a RAM libera. `laravel/phpstan.neon` immutabile.
- Un solo agente per modulo che edita PHP (UI qui; User e Quaeris per i dispatcher). Forward-only. Pest resta Pest.
- Niente nuovi `*Service`; logica in Spatie QueueableAction con `execute()`. Niente `mixed`, `@var`, ignore di comodo.

## Decisioni aperte
1. Toast: A (Notifiche Filament) o B (ascoltatore nel widget)? Proposta: A, perche' `@livewire('notifications')` e' gia' nel layout. 2. `LocationSelector` in UI: cancellare davvero (e come impedire che il pull lo riporti) o tenerlo come fonte e togliere quello di Geo? 3. Test su temi assenti: spostare nel tema o cancellare. 4. `helperText('schema.org: ...')`: testo tecnico o da tradurre.

## Come ripartire
1. Rilancia i comandi di "Stato misurato"; scrivi le differenze in una nota datata in fondo. Chiedi la decisione 1 all'utente.
2. Esegui le voci 3 e 4 (cancellazione della copia `LocationSelector` dopo `rg -w` con due metodi, aggiornamento del blueprint): rischio basso.
3. Con la decisione 1, converti i dispatcher un modulo alla volta e solo dopo ritira `Toast.php`.


<a id="ui-module-bmad-setup-story-57ebaa11f3"></a>

## UI Module BMAD Setup

Fonte `stories/ui-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: epic-story
title: UI Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: UI
~~~

</details>

# UI Module BMAD Setup

## Overview
Initial BMAD documentation setup for the UI module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/UI/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on UI module
- [ ] Pint --dirty passes

## Notes
Module has 1 Controller and 5 Service directories that may need refactoring.

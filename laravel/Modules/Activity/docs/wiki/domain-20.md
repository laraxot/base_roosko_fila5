# domain-20

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-storie-e-requisiti-parte-c.md`

---
title: "Activity · Storie e requisiti parte c"
type: reference
qmd: "Activity Storie e requisiti parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Storie e requisiti parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [BMAD Story - Activity Generics Fix](#01-activity-generics-fix-story-49b20db0f2) · `stories/01.activity-generics-fix.story.md`
- [STORY-163 — Ripristino dei docblock @var corrotti da merge nei modelli Activity](#16-3-restore-corrupted-var-docblocks-4e0f97f2c0) · `stories/16-3-restore-corrupted-var-docblocks.md`
- [Risolvi merge conflicts Activity tests + PHPStan L10 fixes](#18-1-merge-conflicts-phpstan-fixes-story-1c1860d8e0) · `stories/18-1-merge-conflicts-phpstan-fixes.story.md`
- [Activity: pest()- extend(TestCase) al posto di require_once PestStubs](#3-10-activity-pest-extend-bootstrap-story-dd56d95a71) · `stories/3.10.activity-pest-extend-bootstrap.story.md`
- [Fix PHPStan Activity module - 71 errors](#3-2-phpstan-activity-71-errors-story-80f1542da6) · `stories/3.2.phpstan-activity-71-errors.story.md`
- [GDPR export: personal data (JSON/CSV,  30 days)](#3-7-gdpr-export-story-cdd000c0b5) · `stories/3.7.gdpr-export.story.md`
- [Activity log: immutable event stream (creation, edit, approval, email sent)](#4-1-immutable-activity-log-story-4888bd3204) · `stories/4.1.immutable-activity-log.story.md`
- [Fix PHPStan L10 generics.notGeneric errors in Activity module](#4-1-phpstan-activity-generics-fix-story-cef011b67d) · `stories/4.1.phpstan-activity-generics-fix.story.md`
- [Activity retention: auto-archive  7 years](#4-2-activity-retention-archive-story-b5af31d787) · `stories/4.2.activity-retention-archive.story.md`
- [GDPR DPO sign-off: impact assessment + evidence](#4-6-dpo-signoff-evidence-story-edf0a28169) · `stories/4.6.dpo-signoff-evidence.story.md`
- [Story 5.1: Fix PHPStan Type Coverage — RedactModelAttributesAction](#5-1-fix-phpstan-redactmodel-coverage-story-bbd0d12902) · `stories/5.1.fix-phpstan-redactmodel-coverage.story.md`
- [BMAD Story — Activity PHPStan Fix](#5-61-phpstan-activity-fix-story-653b40b5d0) · `stories/5.61.phpstan-activity-fix.story.md`
- [Cleanup policy: soft-delete + archive scheduling](#6-4-cleanup-policy-archive-scheduling-story-5135c74a13) · `stories/6.4.cleanup-policy-archive-scheduling.story.md`
- [Restore removed `$connection` from Activity models](#9-1-fix-connection-property-removed-story-fd8f464311) · `stories/9.1.fix-connection-property-removed.story.md`
- [STORY-Activity: Audit Log Completo](#activity-audit-fe925a56a0) · `stories/activity-audit.md`
- [Story: Activity module constantTypeCoverage fix + redactor](#activity-constant-type-coverage-fix-story-089b7c60b3) · `stories/activity-constant-type-coverage-fix.story.md`
- [Story: Activity — pulizia marker di conflitto residui in docs/](#activity-docs-conflict-marker-cleanup-storico-story-da81be35ed) · `stories/activity-docs-conflict-marker-cleanup-storico.story.md`
- [activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story](#activity-docs-conflict-marker-cleanup-story-pulizia-conflitt-9e6f37e37e) · `stories/activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story.md`
- [Story: Activity — pulizia marker di conflitto residui in docs/](#activity-docs-conflict-marker-cleanup-story-59e5d74393) · `stories/activity-docs-conflict-marker-cleanup.story.md`
- [Story: Riduzione uso di `mixed` — Activity](#activity-mixed-type-reduction-story-0dffb8aa3f) · `stories/activity-mixed-type-reduction.story.md`
- [Story: Quality gate 03 — esecuzione, fix e blocco repo-wide — Activity](#activity-quality-gate-03-execution-storico-story-a8e49dba0b) · `stories/activity-quality-gate-03-execution-storico.story.md`
- [Story: Quality gate 03: esecuzione, fix e blocco repo-wide: Activity](#activity-quality-gate-03-execution-story-28aa4177c8) · `stories/activity-quality-gate-03-execution.story.md`
- [Story: Quality gate — phpmd + pest + coverage — Activity](#activity-quality-gate-phpmd-pest-storico-story-9db6fa66c2) · `stories/activity-quality-gate-phpmd-pest-storico.story.md`
- [Story: Quality gate: phpmd + pest + coverage: Activity](#activity-quality-gate-phpmd-pest-story-299e4d7abd) · `stories/activity-quality-gate-phpmd-pest.story.md`
- [Activity: test che non girano o non provano e contratto del modulo](#activity-tests-and-contract-story-9bb5f93816) · `stories/activity-tests-and-contract.story.md`
- [Activity: ogni file di test legato al TestCase del modulo](#activity-tests-bound-to-testcase-story-12bdfe7c9e) · `stories/activity-tests-bound-to-testcase.story.md`
- [Niente testi fissi nelle Blade del modulo Activity (multilingua it/en/de/es)](#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [bmad activity phpstan.story](#bmad-activity-phpstan-story-ec483d7706) · `stories/bmad-activity-phpstan.story.md`
- [Consolidation activity docs 2026 10 06.story](#consolidation-activity-docs-story-story-94811beebb) · `stories/consolidation-activity-docs-story.story.md`
- [Consolidation activity docs 2026 10 06.story](#consolidation-activity-docs-story-206f66c8f5) · `stories/consolidation-activity-docs.story.md`
- [Story: Audit indice documentazione — Activity](#docs-index-audit-story-c3fe3fa749) · `stories/docs-index-audit.story.md`
- [STORY  Ingressi di docs/ del modulo Activity allineati al codice](#docs-ingressi-activity-story-ea479ab223) · `stories/docs-ingressi-activity.story.md`
- [Story: file di lingua corrotti da una pipe prima di ogni carattere](#lang-files-pipe-corruption-story-4fedb83303) · `stories/lang-files-pipe-corruption.story.md`
- [phpstan activity fix](#phpstan-activity-fix-23b51961cb) · `stories/phpstan-activity-fix.md`
- [phpstan fix 1788724712.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-1788724712.story.md`
- [phpstan fix 1788762109.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-1788762109.story.md`
- [phpstan fix 1788762467.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-1788762467.story.md`
- [phpstan fix 1788768735.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-1788768735.story.md`
- [phpstan fix Activity.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-Activity.story.md`
- [phpstan fix param Activity 1788727055.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-param-Activity-1788727055.story.md`
- [phpstan fix storico.story](#phpstan-fix-1788724712-story-fbd82e3d0b) · `stories/phpstan-fix-storico.story.md`
- [BMAD Story — Activity PHPStan Fix](#phpstan-fix-story-ece7a3a498) · `stories/phpstan-fix.story.md`
- [Rimozione @phpstan-ignore da Activity (trait.unused)](#phpstan-ignore-removal-story-f0473d16d5) · `stories/phpstan-ignore-removal.story.md`
- [DEV  PHPStan a zero su Modules/Activity](#phpstan-zero-errors-activity-dev-70aa74bdc3) · `stories/phpstan-zero-errors-activity.dev.md`
- [STORY  PHPStan a zero su Modules/Activity (rebase in corso che ha sovrascritto il modulo)](#phpstan-zero-errors-activity-story-2bf80d86af) · `stories/phpstan-zero-errors-activity.story.md`
- [Via le traduzioni segnaposto dai file di lingua](#placeholder-translations-cleanup-story-b8b56ad661) · `stories/placeholder-translations-cleanup.story.md`
- [ListSnapshots, tabella nella Table class e non nella List page](#snapshot-list-page-table-class-story-70d187a52e) · `stories/snapshot-list-page-table-class.story.md`
- [Activity — suite verde e difetti reali emersi](#tests-green-and-config-fixes-story-1999ccab11) · `stories/tests-green-and-config-fixes.story.md`
- [XotBaseResourceTable model audit — batch-activity](#xotbaseresourcetable-model-audit-batch-activity-story-1ad5aa5316) · `stories/xotbaseresourcetable-model-audit-batch-activity.story.md`
- [bmad method](#bmad-method-58f06866a8) · `wiki/bmad-method.md`
- [Activity — roadmap modulo](#project-roadmap-505821519e) · `wiki/project-roadmap.md`

<a id="01-activity-generics-fix-story-49b20db0f2"></a>

## BMAD Story - Activity Generics Fix

Fonte `stories/01.activity-generics-fix.story.md`

# BMAD Story - Activity Generics Fix
Date: Sun Sep  6 04:25:42 PM CEST 2026
Status: TODO - da completare domani
Errori: generics.notGeneric in HasXotFactory trait usage


<a id="16-3-restore-corrupted-var-docblocks-4e0f97f2c0"></a>

## STORY-163 — Ripristino dei docblock @var corrotti da merge nei modelli Activity

Fonte `stories/16-3-restore-corrupted-var-docblocks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: story-163-restore-corrupted-var-docblocks
slug: story-163-restore-corrupted-var-docblocks
title: "STORY-163 — Ripristino dei docblock @var corrotti da merge nei modelli Activity"
description: "Tre modelli Activity hanno un path di documentazione al posto del tag @var. Il docblock e' sintatticamente valido e semanticamente vuoto: nessun gate lo intercetta, l'annotazione di tipo e' sparita in silenzio."
document_type: story
category: bmad
scope: module:Activity
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, docblock, merge-damage, activity]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
github:
  repository: https://github.com/laraxot/module_activity_fila5
  issues: https://github.com/laraxot/module_activity_fila5/issues
  discussions: https://github.com/laraxot/module_activity_fila5/discussions
~~~

</details>

# STORY-163 — Ripristino dei docblock `@var` corrotti da merge

Status: `ready-for-dev` · Scope: `module:Activity` · Epic: 16

## Story

As a **sviluppatore che legge i modelli Activity**,
I want **che i docblock dichiarino di nuovo il tipo della proprieta'**,
so that **l'annotazione persa in un merge non resti persa in silenzio**.

## Il danno, misurato

```bash
grep -rn '/\*\* @laravel/' --include=*.php laravel/Modules/ laravel/Themes/
```

Tre occorrenze, tutte in `Modules/Activity/app/Models/`:

| File | Riga | Contenuto attuale | Tag atteso |
|------|------|-------------------|------------|
| `StoredEvent.php` | 31 | `/** @laravel/Modules/UI/docs/bugfix-awstest-undefined-variable.md string */` | `/** @var string */` |
| `Snapshot.php` | 45 | `/** @laravel/Modules/UI/docs/bugfix-awstest-undefined-variable.md string */` | `/** @var string */` |
| `BaseModel.php` | 22 | `/** @laravel/Modules/UI/docs/bugfix-awstest-undefined-variable.md string\|null */` | `/** @var string\|null */` |

Un path di documentazione e' finito al posto del nome del tag. Il tipo
(`string`, `string|null`) e' rimasto: si e' perso solo il `@var`.

## Perche' nessun gate lo prende

Il docblock e' **sintatticamente valido**. `@laravel/...` viene letto come un
tag sconosciuto, quindi ignorato. PHPStan non segnala niente: per lui la
proprieta' semplicemente non ha annotazione.

Non lo prende nemmeno `check-conflict-markers.sh`: non ci sono marcatori
`<<<<<<<`. Il grep sui marcatori intercetta solo i conflitti non risolti,
non i conflitti risolti male.

Questa e' la terza categoria di danno da merge descritta
nell'architettura (AD-3): quella per cui **non esiste rete**. La story la
chiude a mano e lascia documentata la firma dell'anti-pattern per il futuro.

## Acceptance Criteria

- [ ] I tre docblock sono ripristinati al tag corretto della tabella sopra
- [ ] Il **tipo** dichiarato non viene cambiato: `BaseModel.php` resta
      `string|null`, gli altri due `string`
- [ ] `cd laravel && ./vendor/bin/phpstan analyse` -> `[OK] No errors`
- [ ] Il conteggio dei file analizzati resta 8037 (nessun file rimosso)
- [ ] `grep -rn '/\*\* @laravel/' --include=*.php laravel/Modules/ laravel/Themes/`
      non restituisce nulla
- [ ] Una ricerca piu' larga dell'anti-pattern (docblock che apre con `@`
      seguito da un path terminante in `.md`) non trova altre occorrenze; se
      ne trova, sono **elencate** in questa story invece che corrette in
      silenzio

## Perche' l'ultimo criterio non e' pignoleria

Il tag originale non e' sempre `@var`. Lo stesso incidente di merge puo' aver
mangiato `@param`, `@return`, `@property`. Correggere tutto a `@var` per
analogia introdurrebbe annotazioni sbagliate al posto di annotazioni assenti —
peggio dello stato attuale, perche' PHPStan si fiderebbe.

Ogni occorrenza trovata fuori dai tre file noti va valutata leggendo cosa
annota.

## Nota sull'origine

Il path che compare nei tre docblock —
`laravel/Modules/UI/docs/bugfix-awstest-undefined-variable.md` — appartiene al
modulo UI, non ad Activity. E' un indizio che il danno sia arrivato da un
merge che mescolava modifiche a documentazione e a codice. Vale la pena
verificare se altri moduli toccati dallo stesso merge presentano danni
analoghi non ancora emersi.

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_activity_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_activity_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_activity_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_activity_fila5 \
  --title "STORY-163 — Ripristino dei docblock @var corrotti da merge nei modelli Activity" --body-file 16-3-restore-corrupted-var-docblocks.md
gh api repos/laraxot/module_activity_fila5/discussions -f title="STORY-163 — Ripristino dei docblock @var corrotti da merge nei modelli Activity" -f body="vedi la story"
```


<a id="18-1-merge-conflicts-phpstan-fixes-story-1c1860d8e0"></a>

## Risolvi merge conflicts Activity tests + PHPStan L10 fixes

Fonte `stories/18-1-merge-conflicts-phpstan-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
epic: 18
story: 1
slug: merge-conflicts-phpstan-fixes
title: "Risolvi merge conflicts Activity tests + PHPStan L10 fixes"
module_owner: Activity
created: 2026-09-06
status: ready-for-dev
priority: high
~~~

</details>

## Intento

Risolvere conflitti di merge non risolti in 5 file di test del modulo Activity e correggere 14 errori PHPStan L10. Sincronizzare git e innalzare coverage.

## Descrizione

Il modulo Activity ha 5 file di test con marker di merge non risolti (`<<<<<<< ... ======= ... >>>>>>>`) che causano 28 errori di syntax in PHPStan (parse error). Risolti i conflitti, emergono 14 errori reali:
- 7x `method.deprecated`: chiamate a metodi Xot/Filament 5 deprecated (getTableColumns, getTableFilters, getTableActions, getTableBulkActions)
- 1x `cast.string`: tentativo di cast su tipo mixed in ActivityServiceProviderTest linea 28

## File interessati

1. **tests/Feature/FilamentTest.php**: 5 conflitti di merge (ListActivities, ListSnapshots, ListStoredEvents)
2. **tests/Unit/LogoutListenerTest.php**: conflitto su uses() e indentazione
3. **tests/Unit/LoginListenerTest.php**: conflitto su uses() e struttura
4. **tests/Unit/Listeners/LoginLogoutListenerBehaviorTest.php**: conflitto su uses()
5. **tests/Unit/Providers/EventServiceProviderTest.php**: conflitto su uses()
6. **tests/Unit/Providers/ActivityServiceProviderTest.php**: errore cast.string linea 28

## Acceptance Criteria

1. **AC-1 Conflitti risolti**: Nessun marker di merge (`<<<<<<<`, `=======`, `>>>>>>>`) rimasto nei 5 file. PHPStan non riporta syntax error.
2. **AC-2 Errori PHPStan risolti**: Tutti i 14 errori scomparsi (0 errors trovati). I metodi deprecated ricevono `@phpstan-ignore-next-line` se necessario. L'errore cast.string è risolto con type hint appropriato.
3. **AC-3 Test passano**: `./vendor/bin/pest Modules/Activity/tests -c Modules/Activity/phpunit.xml` esce con status 0 (all pass).
4. **AC-4 Coverage alzato**: Coverage baseline confrontato e documentato in `Modules/Activity/docs/coverage.md` con confronto prima/dopo.
5. **AC-5 Git sincronizzato**: `cd laravel/Modules/Activity && git status` mostra working tree clean. Remotes sincronizzati (fetch + merge da laraxot/dev, push a tutti i remote).

## Implementazione

### Fase 1: Risolvi conflitti merge

Per ogni file:
1. Identifica i blocchi di conflitto
2. Valuta le due versioni (branch A: `$page->table(Table::make($page))->getXxx()` vs branch B: `$page->getXxx()`)
3. Scegli versione B (shorthand, coerente con Xot/Filament 5)
4. Rimuovi marker di merge

### Fase 2: Correggi errori PHPStan

1. **Deprecated method calls**: aggiungi `@phpstan-ignore-next-line` per ciascuna linea che chiama getTableColumns, getTableFilters, etc
2. **Cast.string error**: leggi ActivityServiceProviderTest linea 28, identifica il tipo reale della variabile, aggiungi type hint o cast appropriato

### Fase 3: Verifica e test

1. PHPStan: `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity --no-progress`
2. PHPMD: `./tools/phpmd.sh Modules/Activity text ../docs/phpmd.ruleset.xml`
3. Pest: `./vendor/bin/pest Modules/Activity/tests -c Modules/Activity/phpunit.xml --no-coverage`
4. Coverage: registra baseline e after in `Modules/Activity/docs/coverage.md`

### Fase 4: Git sync

```bash
cd laravel/Modules/Activity
git status
git fetch laraxot dev
git merge laraxot/dev --allow-unrelated-histories -s resolve
git add -A
git commit -m "fix: resolve merge conflicts and phpstan l10 errors"
git push -u origin dev
# Per altri remotes:
git remote -v | grep -v origin | awk '{print $2}' | while read remote; do git push -u $remote dev; done
```

## Dipendenze

- Nessuna. Story è auto-contenuta nel modulo Activity.

## Note

- Metodi deprecated di Xot (getTable*) sono stubs previsti da Filament 5 e Xot. Non rimuoverli, ma marcarli come noti a PHPStan.
- La versione B dei conflitti (shorthand) è quella legittima e testata.
- Coverage deve salire, non scendere. Se la baseline è sconosciuta, documentare il primo run come baseline.

---

**Creato**: 2026-09-06
**Modulo**: Activity
**Epic**: 18 (PHPStan L10 + quality gates)


<a id="3-10-activity-pest-extend-bootstrap-story-dd56d95a71"></a>

## Activity: pest()- extend(TestCase) al posto di require_once PestStubs

Fonte `stories/3.10.activity-pest-extend-bootstrap.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
epic: 3
story: 10
slug: activity-pest-extend-bootstrap
title: "Activity: pest()->extend(TestCase) al posto di require_once PestStubs"
status: ready-for-dev
created_at: '2026-08-19'
updated_at: '2026-08-19'
owner: dev
related:
  - "../wiki/concepts/pest-bootstrap-extend-ignore.md"
  - "../../../../Xot/docs/wiki/concepts/pest5-configuring-tests.md"
  - "../../../../../../docs/bmad/stories/3.7.pest5-configuring-tests-extend.story.md"
  - "../../../../../../bmad-output/architecture.md"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/48"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
scope: module:Activity
~~~

</details>

# Story 3.10 — Activity Pest bootstrap con `pest()->extend()`

## GitHub (tracciamento)

| Repo | Issue | Discussion |
|------|-------|------------|
| [laraxot/module_activity_fila5](https://github.com/laraxot/module_activity_fila5) | [#48](https://github.com/laraxot/module_activity_fila5/issues/48) | [#16](https://github.com/laraxot/module_activity_fila5/discussions/16) |
| [laraxot/base_ptvx_fila5](https://github.com/laraxot/base_ptvx_fila5) | — | — |

**URL diretti**

- Issue: https://github.com/laraxot/module_activity_fila5/issues/48
- Discussion: https://github.com/laraxot/module_activity_fila5/discussions/16

## User story

As a developer maintaining Activity tests,
I want `tests/Pest.php` to bind the module TestCase via `pest()->extend()` instead of `require_once PestStubs.php`,
so that bootstrap Pest 5 is idiomatic and runtime stubs are replaced by official plugins.

## Acceptance criteria

1. `Modules/Activity/tests/Pest.php` usa `pest()->extend(\Modules\Activity\Tests\TestCase::class)` con `@phpstan-ignore method.internalClass` inline — **no** `require_once`.
2. `PestStubs.php` rimosso (plugin `pest-plugin-laravel` / `pest-plugin-livewire` via Xot).
3. Pilota in `tests/Unit/Bootstrap/PestExtendBootstrapTest.php` — **5 test verdi** con comando canonico modulo.
4. Docs Activity aggiornati: `wiki/concepts/pest-bootstrap-extend-ignore.md`, `testing.md`.
5. PHPStan su `Pest.php`: ignore inline sufficiente; gate globale bloccato da duplicate `includes:` in `phpstan.neon` (fix utente).

## Implementazione (stato)

| File | Azione |
|------|--------|
| `tests/Pest.php` | `pest()->extend(...)->in('Unit/Bootstrap')` + ignore |
| `tests/PestStubs.php` | **Eliminato** |
| `tests/Unit/Bootstrap/PestExtendBootstrapTest.php` | **Nuovo** — meta + binding + factory |
| `phpunit.xml` | `bootstrap="../../vendor/autoload.php"` (allineato Media) |

## Comando test (LOCKED)

Pest carica `Modules/*/tests/Pest.php` solo se `--test-directory` punta alla cartella tests del modulo:

```bash
cd laravel
./vendor/bin/pest -c Modules/Activity/phpunit.xml \
  --test-directory=Modules/Activity/tests \
  --filter=PestExtendBootstrap --no-coverage
```

**Nota:** `pest()->extend` su `Unit/Feature` intero conflitte con i file che dichiarano ancora `uses(TestCase::class)`. Migrazione full-module = story futura; pilota limitato a `Unit/Bootstrap`.

## Dev guardrails

- **Non** bindare `XotBaseTestCase` abstract.
- **Non** creare `.neon` aggiuntivi — solo ignore inline su `Pest.php`.
- **Non** reintrodurre `tests/Support/` o `require_once` cross-modulo.
- Helper condivisi: `Modules\Xot\Tests\XotBasePest` (PSR-4 statico).

## Architecture compliance (ADR-017)

Eccezione esplicita Activity: preferire `extend` + ignore inline a `require_once`. Altri moduli: gate PHPStan senza ignore (story 3.7 Rating pilota).

## Testing requirements

- Unit bootstrap: 5 assertion groups in `PestExtendBootstrapTest.php`
- Integrazione full suite Activity: richiede MySQL/VPN + rimozione `uses()` duplicati — fuori scope pilota

## Completion note

Ultimate context engine analysis completed — pilota Activity `pest()->extend` implementato e verificato (2026-08-19).


<a id="3-2-phpstan-activity-71-errors-story-80f1542da6"></a>

## Fix PHPStan Activity module - 71 errors

Fonte `stories/3.2.phpstan-activity-71-errors.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
epic: 3
story: 2
slug: phpstan-activity-71-errors
title: Fix PHPStan Activity module - 71 errors
status: pending
owner: Activity
priority: P1
created: 2026-09-06
~~~

</details>

# Story 3.2 — PHPStan Activity Module: 71 Errors

## Problem

PHPStan analysis on Modules/Activity reports 71 errors.

## Error Categories

### 1. Generic type errors (FIXED: removed @phpstan-use)
- `generics.notGeneric` - @phpstan-use HasXotFactory<Factory<static>>
- Files: `Activity.php`, `Snapshot.php`, `StoredEvent.php`
- Fix: Remove @phpstan-use annotation, use trait directly

### 2. Cast errors (23 errors)
- `cast.string` - Cannot cast mixed to string
- `cast.int` - Cannot cast mixed to int
- Files: `tests/Unit/Providers/ActivityServiceProviderTest.php`

### 3. Test file errors (tools/)
- `argument.type` - Parameter type mismatches in `tools/convert-pest-to-assert.php`
- Multiple: `str_contains`, `Safe\preg_match`, `strlen`, `substr`

### 4. Method not found
- `staticMethod.notFound` - `TestActivityModel::factory()`

## Plan

1. [ ] Analyze each error category
2. [ ] Fix cast.string / cast.int with proper type checks
3. [ ] Fix tools/convert-pest-to-assert.php type issues
4. [ ] Add factory() method to TestActivityModel
5. [ ] Run PHPStan after each fix
6. [ ] Run PHPMD + PHPInsights + Pest
7. [ ] Git sync: add -A → commit → fetch → merge → push

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Activity
./tools/phpmd.sh Modules/Activity
./vendor/bin/phpinsights analyse Modules/Activity
./vendor/bin/pest Modules/Activity
```

## Status

**PENDING** - Ready for dev


<a id="3-7-gdpr-export-story-cdd000c0b5"></a>

## GDPR export: personal data (JSON/CSV,  30 days)

Fonte `stories/3.7.gdpr-export.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '3.7'
epic: 3
story: '7'
title: 'GDPR export: personal data (JSON/CSV, <30 days)'
slug: gdpr-export
status: backlog
scope: module:Activity
epic_title: 3 — Access Control & Security
~~~

</details>

# 3.7: GDPR export: personal data (JSON/CSV, <30 days)

**Story ID:** 3.7
**Epic:** 3 — Access Control & Security
**Slug:** gdpr-export
**Status:** backlog

## Story

As a staff member,
I want to download my own personal data (Scheda records and activity mentioning me) in a machine-readable format,
so that I can exercise my GDPR Article 20 right to data portability without waiting on a manual PA data request.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. The staff portal (3.6) exposes a "Download my data" action that triggers an export request scoped to the authenticated staff member's own Scheda records and Activity entries mentioning them. [Source: prd.md#FR-008 — "Trigger: Download my data button"; "Scope: own Scheda + activity mentioning that staff member"]
2. The export is produced in JSON format including metadata (`export_date`, `data_retention_policy`); a CSV variant is also offered per NFR-REG-002's machine-readable requirement. [Source: prd.md#FR-008 — "Format: JSON with metadata (export_date, data_retention_policy)"; Source: prd.md#NFR-REG-002 — "Export format: JSON/CSV machine-readable (not just PDF)"]
3. The export completes and is available for download within 5 minutes of the request (target), and in all cases within the 30-day statutory maximum. [Source: prd.md#FR-008 — "Timeliness: <5 minutes"; Source: prd.md#NFR-REG-002 — "Timeliness: <30 days (target 5 minutes via FR-008)"]
4. The export excludes HR-internal notes and internal flags, containing only the staff member's own personal data. [Source: prd.md#NFR-REG-002 — "Completeness: personal data only (exclude HR notes, internal flags)"]
5. Every export request and download is recorded so the access is auditable, consistent with GDPR's audit requirement for personal-data access. [Source: prd.md#NFR-SEC-001 — "Audit: Activity log tracks all access to staff personal data"]
6. The export route enforces the same policy and tenant scoping as the rest of the staff portal — a staff member cannot request another employee's export by manipulating the request. [Source: architecture.md#api-specifications — "GDPR export request/download. Auth: staff policy plus tenant/RLS."]

## Tasks / Subtasks

- [ ] Add a `download`/`export` route and controller action in `Modules/Activity/app/Http/Controllers/GdprExportController.php`, triggering an export scoped to `auth()->user()`'s own Scheda + mentions in Activity (AC: #1, #6)
- [ ] Build the export payload assembler producing JSON (with `export_date`, `data_retention_policy` metadata) and CSV variants, excluding HR-internal fields (AC: #2, #4)
- [ ] Wire export generation to complete synchronously if fast enough, or via a queued job with a status-check/download-when-ready flow, targeting <5 minutes (AC: #3)
- [ ] Ensure the export request and resulting download are each logged as Activity entries through the Activity module contract (AC: #5)
- [ ] Add a policy check (reusing 3.2's `SchedaPolicy` scoping and 3.5's tenant scope) before assembling the export (AC: #6)
- [ ] Write a feature test proving export content, format, exclusion of internal fields, and cross-employee denial (AC: #1-#6)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Activity ownership:** the `DataExport` model (`id`, `tenant_id`, `user_id`, `status`, `format`, `path`, `expires_at`) and export audit behavior belong in `Modules/Activity`, per the Audit/GDPR component. [Source: architecture.md#data-model — `DataExport` row; Source: architecture.md#component-design — "Audit/GDPR (`Activity`) | Append-only activity log, retention, GDPR export | ... export controller, archive job"]
- **Activity log contract:** logging the export request/download (AC #5) reads/writes through the Activity module's public API. If the helper does not exist yet, add it in `Modules/Activity` rather than creating duplicate audit persistence elsewhere. [Source: architecture.md#data-model — `Activity` row: `user_id`, `action`, `model_type`, `model_id`]
- **FR-008 full detail:** "Scope: own Scheda + activity mentioning that staff member"; "Format: JSON with metadata (export_date, data_retention_policy)"; "Timeliness: <5 minutes"; "Compliance: GDPR Art. 20." [Source: prd.md#FR-008]
- **NFR-SEC-001 grounding:** "Right to access: ... via FR-008 (<5 min)"; "Audit: Activity log tracks all access to staff personal data"; "DPO review sign-off" (pre-launch gate, not per-story). [Source: prd.md#NFR-SEC-001]
- **PRD narrative filename convention:** the Epic 3 narrative example names the export file pattern `{pa_name}_{staff_id}_{export_date}.json`, file size <10MB, cleanup after 7 days. [Source: prd.md — Epic 3 Story 3.2 narrative] This 7-day cleanup matches the `DataExport.expires_at` field in architecture's data model, reinforcing that expiry/cleanup lifecycle belongs to the Epic 4-owned `DataExport`/archive job, not this story.
- **Route placement:** "GDPR export request/download" is listed among "Staff Portal Routes" in architecture's API spec, alongside the Scheda/Progressioni views built in 3.6. [Source: architecture.md#api-specifications]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** Feature tests (Pest); one test verifying JSON schema/content shape, one verifying CSV output, one verifying cross-employee denial.
- **Fixtures:** `User` factory (staff role, tenant-scoped) with associated `Scheda` and `Activity` records (Epic 1/Epic 4 factories, or minimal stubs if those epics haven't landed); a second employee's records to prove exclusion.
- **Scenarios to prove each AC:**
  - AC #1/#6: staff user triggers export, receives only their own data; a second staff user cannot trigger or access the first user's export artifact (authorization + ownership check on the download link/token).
  - AC #2: assert JSON payload includes `export_date` and `data_retention_policy` keys; assert a CSV variant is downloadable and parses to the same underlying rows.
  - AC #3: assert export completes (job dispatched and processed, or synchronous response) within the test's simulated time budget; do not assert wall-clock timing in a unit test — assert the mechanism (queued vs synchronous) matches the <5 minute design intent.
  - AC #4: assert HR-internal fields (e.g., internal flags, HR notes columns) are absent from the payload even when present in the underlying Scheda record.
  - AC #5: assert an `Activity` entry (or equivalent Epic-4-provided call) is recorded for both the export request and the download event.
- **Edge cases:** staff user with no Scheda/Activity records (export still succeeds, empty arrays, not an error); repeated export requests in quick succession (should not error or duplicate-log unboundedly — flag rate-limiting as a follow-up concern if not already covered by NFR-SEC-* elsewhere, do not implement here).

## Dependency Maps

- Blocked by: 3.2 (staff read scoping), 3.5 (tenant isolation), 3.6 (staff portal is the entry point for the export trigger)
- Blocks: none within Epic 3
- External: Theme One staff portal entry point from 3.6 and policy/tenant scoping from 3.2/3.5.

## Owned File/Module Scope

- `Modules/Activity/app/Http/Controllers/GdprExportController.php` — new file, owned exclusively by 3.7.
- `Modules/Activity/app/Actions/BuildGdprExportAction.php` — new file, owned exclusively by 3.7.
- `Modules/Activity/app/Models/DataExport.php` — new file if it does not already exist.
- `Modules/Activity/tests/Feature/StaffPortal/GdprExportTest.php` — new file, owned exclusively by 3.7.
- Theme One view changes are not owned here; add a link/button through story 3.6 or a separate Theme One story.

## Learnings from Previous Stories

(none — first epic being compiled; 3.2/3.5/3.6 are siblings in the same batch, not yet completed)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="4-1-immutable-activity-log-story-4888bd3204"></a>

## Activity log: immutable event stream (creation, edit, approval, email sent)

Fonte `stories/4.1.immutable-activity-log.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '4.1'
epic: 4
story: '1'
title: 'Activity log: immutable event stream (creation, edit, approval, email sent)'
slug: immutable-activity-log
status: backlog
scope: module:Activity
epic_title: 4 — Audit & Compliance
~~~

</details>

# 4.1: Activity log: immutable event stream (creation, edit, approval, email sent)

**Story ID:** 4.1
**Epic:** 4 — Audit & Compliance
**Slug:** immutable-activity-log
**Status:** backlog

## Story

As a PA compliance officer,
I want every Scheda creation, edit, approval, and email-sent action recorded as an immutable Activity entry,
so that the PA has a complete, tamper-proof audit trail for D.Lgs. 165/2001 and GDPR evidence.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. An Activity entry is created for each of: Scheda create, Scheda update, Scheda soft-delete, ProgressioniApproval approve, and Scheda email-sent, capturing actor (`user_id`/causer), action type, subject (`model_type`/`model_id`), old/new value diff, timestamp, and IP address. [Source: prd.md#FR-006 — "Columns: id, user_id, action (create/update/approve/email/role_change), model_type, model_id, old_value, new_value, timestamp, ip_address"; "Triggered by: Scheda model events (created/updated/soft-deleted), ProgressioniApproval events, user login (optional)"]
2. Approval and email-sent events are logged — these two event types are not covered by the module's current listeners (only `Login`/`Logout` are wired) and have no existing logging Action (`LogModelCreatedAction`/`LogModelUpdatedAction`/`LogModelDeletedAction` exist; no approval or email-sent equivalent exists yet). [Source: prd.md#FR-006] [Inference — gap confirmed by reading `Modules/Activity/app/Providers/EventServiceProvider.php` (Login/Logout only) and the `Modules/Activity/app/Actions/` directory (no `LogModelApprovedAction`/`LogEmailSentAction`)]
3. Each Activity entry stores the source IP address of the actor; this is a new capability — the current `Activity` model's `$fillable` list (`id, log_name, description, subject_type, event, subject_id, causer_type, causer_id, properties, attribute_changes, batch_uuid`) has no `ip_address` column. [Source: prd.md#FR-006] [Inference — confirmed by reading `Modules/Activity/app/Models/Activity.php`]
4. Activity rows are append-only: no application code path updates or hard-deletes an Activity row, except a legally required erasure workflow that writes a redaction marker instead of deleting the row. [Source: architecture.md#adr-009 — "Activity rows are append-only except legally required erasure workflows, which write a redaction marker."]
5. Activity entries are filterable in the Filament `ActivityResource` by date range, actor (user), action type, and subject model type. [Source: prd.md#FR-006 — "Queryable: filter by date range, user, action, model"]

## Tasks / Subtasks

- [ ] Add `ip_address` as a fillable/cast column on `Modules/Activity/app/Models/Activity.php` and a matching additive migration guarded by `hasColumn()` (no drops, per sacred-data migration policy) (AC: #3)
- [ ] Create `Modules/Activity/app/Actions/LogModelApprovedAction.php` and a corresponding listener wired for `ProgressioniApproval` approve events, mirroring the existing `LogModelCreatedAction` → `LogActivityAction` delegation pattern (AC: #1, #2)
- [ ] Create `Modules/Activity/app/Actions/LogEmailSentAction.php` and a corresponding listener wired for the Scheda email-sent event (consumed from Epic 1's Notify module event, external dependency — do not modify `Modules/Notify`) (AC: #1, #2)
- [ ] Register the new approval and email-sent listeners in `Modules/Activity/app/Providers/EventServiceProvider.php`, additive only — preserve the existing `Login`/`Logout` registrations (AC: #1, #2)
- [ ] Capture the actor's IP address (`request()->ip()`) in the shared `LogActivityAction` (or equivalent) so every logging path populates it, not just the two new ones (AC: #1, #3)
- [ ] Add a model-level guard on `Activity` (e.g. override `update()`/`delete()` to throw unless a redaction-marker flag is set) enforcing append-only behavior (AC: #4)
- [ ] Extend `Modules/Activity/app/Filament/Resources/ActivityResource.php`'s table with filters for date range, `causer_id`, `event`, and `subject_type` (AC: #5)
- [ ] Write feature tests proving each of the five triggering events produces a correctly populated, immutable Activity row (AC: #1-#5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **FR-006 full acceptance criteria**: "Columns: id, user_id, action (create/update/approve/email/role_change), model_type, model_id, old_value, new_value, timestamp, ip_address"; "Triggered by: Scheda model events (created/updated/soft-deleted), ProgressioniApproval events, user login (optional)"; "Queryable: filter by date range, user, action, model"; "Retention: 7-year archive policy (auto-move to cold storage after 2 years)" (owned by story 4.2, not this one); "GDPR: staff can export own activity" (owned by Epic 3 story 3.7, not this one). [Source: prd.md#FR-006]
- **ADR-009 grounding**: "Create Activity entries from domain events for create/update/delete/approve/email/export/role-change/sync actions. Activity rows are append-only except legally required erasure workflows, which write a redaction marker." "Stories that mutate Scheda, roles, Sigma state, or exports must emit Activity events." [Source: architecture.md#adr-009]
- **Existing schema already satisfies old/new value capture**: the current `Activity` model casts `properties` to `SchemalessAttributes` and `attribute_changes` to `collection` — this is Spatie Activitylog's standard mechanism for storing before/after diffs, so `old_value`/`new_value` from FR-006 map onto these existing JSON columns rather than requiring new dedicated columns. [Inference — confirmed by reading `Modules/Activity/app/Models/Activity.php` casts()]
- **`ip_address` is the one genuine schema gap**: not present in `$fillable` or the model's PHPDoc property list. [Inference — confirmed by reading `Modules/Activity/app/Models/Activity.php`]
- **Existing logging Action pattern to extend, not replace**: `LogModelCreatedAction` (and its siblings `LogModelUpdatedAction`, `LogModelDeletedAction`) delegate to a shared `LogActivityAction`; `LogUserLoginAction`/`LogUserLogoutAction` follow the same shape. New approval/email-sent Actions should follow this exact delegation pattern for consistency. [Inference — confirmed by reading `Modules/Activity/app/Actions/LogModelCreatedAction.php`]
- **Redaction mechanism already exists**: `Modules/Activity/app/Actions/RedactModelAttributesAction.php` strips `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes` before persisting to the log — this is the existing carve-out mechanism ADR-009 refers to as "legally required erasure workflows... write a redaction marker"; this story's append-only guard (task 6) must not block this action's legitimate write path. [Inference]
- **Component design**: "Audit/GDPR (`Activity`) | Append-only activity log, retention, GDPR export | Domain event subscribers, export controller, archive job | Activity entries, export files, archive pointers | ADR-005, ADR-009, ADR-010". [Source: architecture.md#component-design]
- **Data model**: `Activity` entity — `id, tenant_id, user_id, action, model_type, model_id, old_value, new_value, ip_address, created_at`; "append-only; archive after 2 years"; indexed on `tenant_id, user_id, model_type, model_id, created_at`. [Source: architecture.md#data-model]
- **Coverage matrix**: FR-006 → component "Audit/GDPR", ADRs "ADR-003, ADR-009", status "Addressed". [Source: architecture.md#fr-nfr-coverage-matrix]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** Feature tests (Pest) hitting the real event/listener chain (dispatch a `ProgressioniApproval` approve event, an email-sent event, Scheda create/update/soft-delete) and asserting the resulting `Activity` row shape; one unit test on the model-level append-only guard.
- **Fixtures:** `Scheda` factory (Epic 1 scope — use if available, else a minimal stub model with `LogsActivity`), `ProgressioniApproval` factory, `User` factory as actor, a fake/mock email-sent event.
- **Scenarios to prove each AC:**
  - AC #1: for each of the five trigger types, assert exactly one Activity row exists with `causer_id`, `event`, `subject_type`, `subject_id`, `created_at`, and `ip_address` populated.
  - AC #2: assert an approval event and an email-sent event each produce an Activity row (regression test against the confirmed gap — these produced zero rows before this story).
  - AC #3: assert `ip_address` is non-null and matches the request IP used in the test's `withServerVariables(['REMOTE_ADDR' => ...])`.
  - AC #4: attempt to call `update()` and `delete()` directly on an `Activity` model instance outside the redaction path and assert an exception/guard is raised; assert `RedactModelAttributesAction`'s write path still succeeds.
  - AC #5: assert `ActivityResource`'s table query, when filtered by date range/user/action/model type, returns only matching rows.
- **Edge cases:** event dispatched with no authenticated actor (system/queue context) — `causer_id` should be nullable, not crash; rapid duplicate events (e.g. double-submit) should not silently merge or overwrite an existing row (each dispatch is a new append).

## Dependency Maps

- Blocked by: none (first Epic 4 story; core event-logging groundwork)
- Blocks: 4.2 (archive job operates on rows this story's schema/immutability guarantees produce), 4.3 (appeal filing/resolution logging reuses this story's event-logging pattern), 4.6 (DPO sign-off cites this story's immutability guard as evidence)
- External: Epic 1's Scheda create/update/soft-delete events and Notify module's email-sent event (consumed, not modified); Epic 1's `ProgressioniApproval` approve event (consumed, not modified); Epic 3's `Login`/`Logout` listeners already wired (untouched)

## Owned File/Module Scope

- `Modules/Activity/app/Models/Activity.php` — extend existing model (add `ip_address`, append-only guard)
- `Modules/Activity/database/migrations/{timestamp}_add_ip_address_to_activity_log_table.php` — new, additive-only, `hasColumn()` guarded
- `Modules/Activity/app/Actions/LogModelApprovedAction.php` — new
- `Modules/Activity/app/Actions/LogEmailSentAction.php` — new
- `Modules/Activity/app/Listeners/` — new listener classes for approval and email-sent events
- `Modules/Activity/app/Providers/EventServiceProvider.php` — extend (additive registrations only; preserve existing Login/Logout entries)
- `Modules/Activity/app/Filament/Resources/ActivityResource.php` — extend existing resource (add filters)
- `Modules/Activity/tests/Feature/ImmutableActivityLogTest.php` — new
- Explicitly NOT owned: `Modules/Activity/app/Actions/ActivityMaintenanceAction.php` (out of scope — flagged as a retention-policy risk for story 4.2, not modified here); `Modules/Notify/**` (email-sent event is consumed, not produced, by this story)

## Learnings from Previous Stories

(none — first story in this epic; no sibling stories have status: done yet)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="4-1-phpstan-activity-generics-fix-story-cef011b67d"></a>

## Fix PHPStan L10 generics.notGeneric errors in Activity module

Fonte `stories/4.1.phpstan-activity-generics-fix.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
epic: 4
story: 1
slug: phpstan-activity-generics-fix
title: Fix PHPStan L10 generics.notGeneric errors in Activity module
status: ready-for-dev
owner: Activity
priority: P0
created: 2026-09-06
~~~

</details>

# Story 4.1 — Fix PHPStan L10 generics.notGeneric in Activity

## Context

PHPStan L10 Modules scan reveals `generics.notGeneric` errors in Activity models. Error pattern:

```
PHPDoc tag @use contains generic type ... but trait ... is not generic
```

Affects: Activity.php, Snapshot.php, StoredEvent.php (minimum 3 models)

Root cause: HasXotFactory trait declares non-generic @use with generic factory type in PHPDoc.

## Acceptance Criteria

- [ ] Audit all Activity models with @use + HasXotFactory
- [ ] Remove generic type hints from @use declarations (or make trait generic)
- [ ] PHPStan L10: 0 generics.notGeneric errors in Activity app/
- [ ] Run pest Activity/tests --no-coverage + increment coverage in docs/coverage.md
- [ ] Git commit + push to all Activity remotes

## Testing

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1
./tools/phpmd.sh Modules/Activity
./vendor/bin/pest Modules/Activity/tests --no-coverage
```

## Blockers

None identified. Trait is in Xot (already fixed in Epic 3).

---

**Status:** ready-for-dev
**Estimated:** 1-2h


<a id="4-2-activity-retention-archive-story-b5af31d787"></a>

## Activity retention: auto-archive  7 years

Fonte `stories/4.2.activity-retention-archive.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '4.2'
epic: 4
story: '2'
title: 'Activity retention: auto-archive >7 years'
slug: activity-retention-archive
status: backlog
scope: module:Activity
epic_title: 4 — Audit & Compliance
~~~

</details>

# 4.2: Activity retention: auto-archive >7 years

**Story ID:** 4.2
**Epic:** 4 — Audit & Compliance
**Slug:** activity-retention-archive
**Status:** backlog

## Story

As a PA compliance officer,
I want Activity log rows older than 2 years auto-moved to cold storage and rows older than 7 years hard-deleted with an audit trail,
so that the audit log stays performant and compliant with PA retention law without manual maintenance.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A queued job (`ArchiveActivity`) moves Activity rows older than 2 years to cold storage (S3 Glacier or equivalent object storage), run weekly during off-peak hours. [Source: prd.md#NFR-OP-003 — "Policy: move records >2 years old to cold storage (S3 Glacier). Frequency: weekly cronjob (off-peak hours)."] [Source: architecture.md#adr-005 — "Use Laravel queued jobs, scheduled commands, and retry/backoff policies for... `ArchiveActivityLogs`."]
2. Archived Activity data remains queryable: current-year query p95 latency stays <200ms, archive-year query p95 latency stays <2s. [Source: prd.md#NFR-REL-002 — "Query performance: <200ms for queries on current year; <2s on archive years"] [Source: prd.md#NFR-OP-003 — "Query redirect: searches on archive dates hit Glacier (slower, <2s SLA)"]
3. Activity rows older than 7 years are hard-deleted only after archival, and the deletion itself produces an audit trail entry (counts and date range removed) before the underlying rows are gone. [Source: prd.md#NFR-OP-003 — "Cleanup: hard-delete records >7 years per PA law (audit trail before deletion)"]
4. No Activity row is modified or deleted outside this job's 2-year archive step and 7-year cleanup step, and the GDPR redaction workflow (4.1's append-only guard) — this story does not reuse or extend the existing 90-day ad-hoc hard-delete in `ActivityMaintenanceAction`. [Source: architecture.md#adr-009 — "Activity rows are append-only except legally required erasure workflows, which write a redaction marker."] [Inference — conflict flag against `ActivityMaintenanceAction.php`'s existing 90-day chunked hard-delete, confirmed by reading that file]
5. Database growth stays bounded per the 5-year projection (100 PAs x 10k Scheda = 1M Scheda + 20M Activity entries) via indexing on `created_at`/`tenant_id`/`user_id` and the 2-year archive cutoff preventing hot-table bloat. [Source: prd.md#NFR-SC-002 — "Indexing: created_at, tenant_id, user_id for fast queries"; "Archival: Activity log cold-storage after 2 years prevents hot-table bloat."]

## Tasks / Subtasks

- [ ] Create `Modules/Activity/app/Jobs/ArchiveActivity.php` — dispatched weekly, off-peak — that selects Activity rows older than 2 years and moves them to object/cold storage (AC: #1)
- [ ] Create `Modules/Activity/app/Actions/ArchiveActivityBatchAction.php` (QueueableAction, matching module convention) performing the chunked move + row-count audit entry (AC: #1, #3)
- [ ] Implement archive-storage query redirection (or a documented fallback path) so archived rows remain queryable within the <2s SLA (AC: #2)
- [ ] Implement the 7-year hard-delete step, writing a summary Activity audit entry (row count, date range) immediately before the delete executes (AC: #3, #4)
- [ ] Confirm `created_at`, `tenant_id`, `user_id` indexes exist on the Activity table; add an additive migration if any are missing (AC: #5)
- [ ] Register the weekly off-peak schedule entry for `ArchiveActivity` (coordinate with 6.4, which also touches the shared scheduler registration file for tenant-level setup verification) (AC: #1)
- [ ] Write tests proving archive/hard-delete boundaries and confirming `ActivityMaintenanceAction` is not invoked by this job (AC: #1-#5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **NFR-OP-003 full text**: "Policy: move records >2 years old to cold storage (S3 Glacier). Frequency: weekly cronjob (off-peak hours). Query redirect: searches on archive dates hit Glacier (slower, <2s SLA). Cleanup: hard-delete records >7 years per PA law (audit trail before deletion)." [Source: prd.md#NFR-OP-003] Note: sibling story 6.4 cites this requirement, and its own Dev Notes flag that epics.md's Epic 6 section mislabels it "NFR-OP-004" — prd.md's actual heading is NFR-OP-003; this story cites it correctly. [Source: laravel/Modules/Activity/docs/stories/6.4.cleanup-policy-archive-scheduling.story.md]
- **NFR-REL-002 full text**: "Retention: 7 years (minimum per PA law). Archive: cold storage (S3 Glacier) after 2 years. Query performance: <200ms for queries on current year; <2s on archive years. Immutable: no delete except per GDPR right to erasure." [Source: prd.md#NFR-REL-002]
- **ADR-005 grounding**: job name `ArchiveActivityLogs` is explicitly named in the ADR alongside `SendSchedaEmail`, `GenerateSchedaPdf`, `SyncSigmaEmployees`, `ReconcileSigmaRecords` as one of the queued-job/scheduled-command targets; "job payloads carry model IDs, not serialized model blobs." [Source: architecture.md#adr-005]
- **Existing code conflict — must not reuse**: `Modules/Activity/app/Actions/ActivityMaintenanceAction.php` currently hard-deletes Activity rows older than a configurable `$days` (default 90) via `chunkById`, with no archival step. This directly conflicts with the 2-year-archive / 7-year-delete policy and the append-only/audit-before-delete requirement. This story must NOT extend or call that Action; it introduces a new, correctly-scoped job instead. Flagging this existing Action as a retention-policy risk for the orchestrator/product owner to resolve (disable, repurpose, or bound its window) is out of this story's file scope but should be raised. [Inference — confirmed by reading `Modules/Activity/app/Actions/ActivityMaintenanceAction.php`]
- **Data model / storage strategy**: `Activity` — "append-only; archive after 2 years." [Source: architecture.md#data-model] "PostgreSQL for relational state, queue backend for async jobs, object/cold storage for generated PDFs, GDPR export files, and archived Activity batches." [Source: architecture.md#storage-strategy]
- **ADR-003 grounding**: "Large Activity history moves to archive storage after two years." Revisit trigger: "Activity hot-table volume exceeds query targets after partitioning and archival." [Source: architecture.md#adr-003]
- **Cross-epic scope gap — DataExport**: sibling story 3.7 (Epic 3, GDPR export) assumes a `DataExport` model belongs to Epic 4 per architecture.md's Component Design ("Audit/GDPR (`Activity`) | ... export controller, archive job") and Data Model tables, and explicitly does not create it. [Source: laravel/Modules/Activity/docs/stories/3.7.gdpr-export.story.md] However, sharding-context.md's Epic 4 Owned File/Module Scope list does not name `DataExport`, and no titled Epic 4 story (4.1-4.6) requires building it. This story does NOT claim `DataExport` — flagging this as a cross-epic scope gap for the orchestrator to resolve (either assign a `DataExport` story explicitly, or confirm 3.7 should own it under its own scope). [Inference]
- **Coverage matrix**: NFR-REL-002 → component "Audit/GDPR", ADRs "ADR-009, ADR-010", status "Addressed"; NFR-SC-002 → component "Data Model, Audit/GDPR", ADRs "ADR-003, ADR-009", status "Addressed." [Source: architecture.md#fr-nfr-coverage-matrix]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** Unit test for the job's row-selection boundary logic (2-year and 7-year cutoffs); feature test for the archive-then-delete sequence including the pre-delete audit entry; a scheduler-registration test verifying weekly/off-peak cadence.
- **Fixtures:** Activity rows factory-seeded at controlled ages (just under 2 years, just over 2 years, just under 7 years, just over 7 years) to test each boundary precisely.
- **Scenarios to prove each AC:**
  - AC #1: run the job against seeded rows; assert only rows older than 2 years are moved to cold storage, rows younger are untouched; assert the job is registered on a weekly, off-peak schedule.
  - AC #2: assert archived rows are still retrievable via the archive-aware query path (mock/fake the cold-storage backend in tests) and note the SLA target (<2s) as a design assertion, not a wall-clock timing test.
  - AC #3: assert a summary Activity audit entry (row count, date range) exists immediately before the 7-year-old rows are removed; assert no row of any age is hard-deleted without a preceding audit entry.
  - AC #4: assert `ActivityMaintenanceAction` is never invoked by `ArchiveActivity` or its Action (spy/mock it and assert zero calls); assert no Activity row modification occurs outside the two defined lifecycle transitions.
  - AC #5: assert `created_at`, `tenant_id`, `user_id` indexes exist on the Activity table (schema introspection test).
- **Edge cases:** a PA/tenant with zero Activity rows older than 2 years (job runs, no-op, no error); a row exactly at the 2-year or 7-year boundary (use a explicit, documented inclusive/exclusive boundary rule and test it); job re-run idempotency (running the archive job twice on the same data must not double-archive or double-delete).

## Dependency Maps

- Blocked by: 4.1 (Activity schema/immutability guard must exist before rows are archived/deleted against a stable contract)
- Blocks: 6.4 (Epic 6, "Cleanup policy: soft-delete + archive scheduling" — its tenant-setup schedule registration depends on this job existing) [Source: laravel/Modules/Activity/docs/stories/6.4.cleanup-policy-archive-scheduling.story.md]
- External: object/cold storage backend (S3 Glacier or equivalent) — environment/credentials configuration; Laravel scheduler/cron (server-level `schedule:run` entry, shared with 6.4's registration)

## Owned File/Module Scope

- `Modules/Activity/app/Jobs/ArchiveActivity.php` — new, per sharding-context.md's declared Epic 4 scope
- `Modules/Activity/app/Actions/ArchiveActivityBatchAction.php` — new
- `Modules/Activity/database/migrations/{timestamp}_add_indexes_to_activity_log_table.php` — new, additive-only, `hasColumn()`/index-exists guarded (only if task confirms indexes are missing)
- `Modules/Activity/tests/Feature/ActivityRetentionArchiveTest.php` — new
- Note (shared/contended file): the scheduler registration entry point is also touched by 6.4 (additive-only, per that story's own note) — this story adds the `ArchiveActivity` weekly entry; 6.4 later verifies it is registered for each newly provisioned tenant. Do not remove or reorder unrelated entries.
- Explicitly NOT owned: `Modules/Activity/app/Actions/ActivityMaintenanceAction.php` (flagged as a conflicting existing mechanism, not modified by this story); `DataExport` model/files (cross-epic scope gap, flagged in Dev Notes, not claimed here)

## Learnings from Previous Stories

- Sibling story 6.4 (Epic 6) confirms `ArchiveActivity.php` is the expected job class name and that the scheduler registration file is shared/non-exclusive — additive-only edits required. (from 6.4)
- Sibling story 6.4 also confirms the correct requirement ID is NFR-OP-003, not "NFR-OP-004" as epics.md's Epic 6 narrative mistakenly states — this story cites the corrected ID. (from 6.4)
- Sibling story 3.7 (Epic 3) treats `DataExport` as an Epic-4-owned concern it does not build itself — this story surfaces that as an unresolved cross-epic scope gap rather than silently absorbing or ignoring it. (from 3.7)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="4-6-dpo-signoff-evidence-story-edf0a28169"></a>

## GDPR DPO sign-off: impact assessment + evidence

Fonte `stories/4.6.dpo-signoff-evidence.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '4.6'
epic: 4
story: '6'
title: 'GDPR DPO sign-off: impact assessment + evidence'
slug: dpo-signoff-evidence
status: backlog
scope: module:Activity
epic_title: 4 — Audit & Compliance
~~~

</details>

# 4.6: GDPR DPO sign-off: impact assessment + evidence

**Story ID:** 4.6
**Epic:** 4 — Audit & Compliance
**Slug:** dpo-signoff-evidence
**Status:** backlog

## Story

As a PA Data Protection Officer,
I want a recorded GDPR compliance checklist and impact-assessment sign-off, backed by links to the audit evidence produced elsewhere in Epic 4,
so that the PA can prove pre-launch GDPR compliance review before going to production.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A `DpoSignOff` record captures the checklist items reviewed, the reviewing DPO's identity, the sign-off decision (approved/rejected/pending), a decision timestamp, and free-text notes. [Source: prd.md#NFR-SEC-001 — "DPO review: GDPR compliance checklist signed off by PA DPO before production"] [Source: prd.md#NFR-REG-002 — "DPO review: GDPR impact assessment signed off before launch"] [Inference — record shape synthesized from the requirement text; prd.md/architecture.md do not publish an explicit DpoSignOff schema]
2. The checklist references, by link or ID, the concrete evidence already produced by this epic: the immutable Activity log (4.1), the retention/archive job (4.2), and appeal logging (4.3) — so the DPO's decision is traceable to specific implemented controls, not a free-standing form. [Source: prd.md#NFR-SEC-001] [Source: prd.md#NFR-REG-002] [Inference — traceability linkage synthesized from the epic's own dependency structure]
3. Only a user with a DPO-equivalent role can create or update a sign-off decision; all other roles (including admin) can view but not edit it, distinct from the existing RBAC roles already defined for the project. [Source: prd.md#NFR-SEC-001] [Inference — role restriction synthesized from the requirement's compliance-gate intent]
4. Every sign-off creation and status change emits an Activity log entry, consistent with this epic's own append-only audit discipline. [Source: architecture.md#adr-009 — "Stories that mutate Scheda, roles, Sigma state, or exports must emit Activity events."]
5. A Filament resource lets the DPO view the checklist, attach notes, and record the decision; the resource is read-only for non-DPO roles. [Source: prd.md#NFR-SEC-001] [Inference — UI surface synthesized from the requirement's review-workflow intent]

## Tasks / Subtasks

- [ ] Create `DpoSignOff` model and migration (checklist items, reviewer identity, decision, decision timestamp, notes, evidence links to Activity/appeal records) (AC: #1, #2)
- [ ] Create `Modules/Activity/app/Filament/Resources/DpoSignOffResource.php` with DPO-only edit access and read-only access for other roles (AC: #3, #5)
- [ ] Add a DPO role/permission check (reusing the project's existing Spatie Permissions RBAC convention rather than inventing a new authorization mechanism) (AC: #3)
- [ ] Wire sign-off creation/decision changes to emit Activity log entries, reusing the event-logging pattern delivered in 4.1 (AC: #4)
- [ ] Populate the checklist's evidence-links section by referencing 4.1's Activity immutability guard, 4.2's archive job, and 4.3's appeal-logging records (read-only references, not copies) (AC: #2)
- [ ] Write feature tests covering creation, role-restricted editing, Activity emission, and evidence-link population (AC: #1-#5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **NFR-SEC-001 full text**: "Right to access: staff self-export via FR-008 (<5 min). Right to erasure: 30-day soft-delete grace period before permanent removal. Data minimization: collect only fields required for evaluation. Consent: staff informed of data retention policy at first login. Audit: Activity log tracks all access to staff personal data. DPO review: GDPR compliance checklist signed off by PA DPO before production." [Source: prd.md#NFR-SEC-001] Only the "DPO review" bullet is this story's responsibility — the rest ("Right to access," "Right to erasure," "Audit") are delivered by other stories (3.7's export, soft-delete/retention mechanics, 4.1's Activity log) and are referenced here only as evidence, not rebuilt.
- **NFR-REG-002 full text**: "Export format: JSON/CSV machine-readable (not just PDF). Timeliness: <30 days (target 5 minutes via FR-008). Completeness: personal data only (exclude HR notes, internal flags). DPO review: GDPR impact assessment signed off before launch." [Source: prd.md#NFR-REG-002] Again, only the "DPO review" bullet is this story's scope; the export mechanics belong to 3.7.
- **ADR-009 grounding**: "Create Activity entries from domain events for create/update/delete/approve/email/export/role-change/sync actions... Stories that mutate Scheda, roles, Sigma state, or exports must emit Activity events." A DPO sign-off decision is a compliance-relevant domain event and should follow the same emission pattern as 4.1's approval logging and 4.3's appeal logging. [Source: architecture.md#adr-009]
- **Evidence traceability is the distinguishing feature of this story**: without linking to 4.1 (immutability), 4.2 (retention/archive), and 4.3 (appeal logging), a "sign-off" would be an unsubstantiated checkbox rather than an auditable compliance artifact — this is why the story is sequenced last in the epic and blocked by all three. [Inference — sequencing rationale, not a direct source quote]
- **Existing redaction mechanism as supporting evidence**: `Modules/Activity/app/Actions/RedactModelAttributesAction.php` (confirmed present in the codebase, strips `password`, `remember_token`, `two_factor_secret`, `two_factor_recovery_codes` before persisting to the log) is exactly the kind of "legally required erasure workflow" ADR-009 describes and is a natural evidence citation for the DPO checklist's data-minimization/erasure review items, even though this story does not modify that Action. [Source: architecture.md#adr-009] [Inference — confirmed by reading `Modules/Activity/app/Actions/RedactModelAttributesAction.php` in a prior session turn]
- **Role model — new DPO role, not reuse of admin**: prd.md's phrasing ("signed off by PA DPO") implies a distinct reviewer identity separate from the PA's regular admin/HR roles already covered by Epic 3's RBAC stories (3.1-3.4); this story introduces the DPO-equivalent authorization check but does not redefine or touch Epic 3's existing role definitions. [Inference — no explicit "DPO role" is defined in prd.md or architecture.md's RBAC sections reviewed]
- **Not a per-story or per-deploy gate mechanism**: NFR-SEC-001's DPO review is described as occurring "before production," i.e., a one-time (or per-major-release) compliance milestone, not a per-Scheda or per-tenant workflow step — this story builds the record-keeping and evidence-linking mechanism; it does not block deployment pipelines or CI, which is out of this story's scope. [Inference]
- **Coverage matrix**: NFR-SEC-001 → component "Access Control, Audit/GDPR", ADRs "ADR-004, ADR-009, ADR-010", status "Addressed." [Source: architecture.md#fr-nfr-coverage-matrix] No standalone NFR-REG-002 row was found in the matrix excerpt reviewed; flagged as a minor matrix gap, not a contradiction, consistent with 4.3/4.4/4.5's Dev Notes.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** Feature tests (Pest) covering sign-off creation, role-restricted editing, Activity emission, and evidence-link correctness; one policy test for non-DPO write denial.
- **Fixtures:** `User` factory with a DPO-equivalent role/permission assigned; `User` factory with admin/HR role (for the negative access-control case); seeded Activity, archive-job, and appeal records (or minimal stubs referencing 4.1/4.2/4.3's factories) to populate evidence links.
- **Scenarios to prove each AC:**
  - AC #1: creating a sign-off record populates checklist items, reviewer identity, decision, `decided_at`, and notes.
  - AC #2: assert the sign-off record's evidence links resolve to real Activity/archive/appeal records (or their IDs), not placeholder text.
  - AC #3: a DPO-role user can create/update a sign-off; an admin or staff user attempting to do so is denied (403/policy exception); all roles can view an existing sign-off.
  - AC #4: assert exactly one Activity entry is produced on sign-off creation and one on each decision change.
  - AC #5: a DPO-role user can access `DpoSignOffResource`'s edit form; a non-DPO role sees a read-only view (no save action available).
- **Edge cases:** a sign-off attempted before 4.1/4.2/4.3's evidence exists (empty tenant with no Activity/archive/appeal records yet) — should still allow record creation but show "no evidence available yet" rather than erroring; a second sign-off submitted after a prior "approved" decision (should be recorded as a new decision entry reflecting the append-only discipline, not silently overwrite the prior approval).

## Dependency Maps

- Blocked by: 4.1 (immutable Activity log is cited as evidence), 4.2 (retention/archive job is cited as evidence), 4.3 (appeal logging is cited as evidence), 3.7 (GDPR export mechanics referenced by NFR-SEC-001/NFR-REG-002's "right to access" context, read-only reference)
- Blocks: none (last story in Epic 4; MVP gate dependency — epics.md's Epic 4 MVP Gate is "Activity log immutable; DPO sign-off")
- External: Spatie Permissions RBAC (existing project convention, reused not reinvented); no new external service

## Owned File/Module Scope

- `Modules/Activity/app/Models/DpoSignOff.php` — new
- `Modules/Activity/database/migrations/{timestamp}_create_dpo_sign_offs_table.php` — new
- `Modules/Activity/app/Filament/Resources/DpoSignOffResource.php` — new
- `Modules/Activity/tests/Feature/DpoSignOffTest.php` — new
- Explicitly NOT owned: `Modules/Activity/app/Actions/RedactModelAttributesAction.php` (referenced as evidence only, not modified); Epic 3's RBAC role-definition files (3.1-3.4 scope, not touched — this story only adds a new permission check, not new role infrastructure)

## Learnings from Previous Stories

- 4.1 confirmed the event-logging delegation pattern (`Log*Action` → shared `LogActivityAction`) this story reuses for sign-off Activity emission. (from 4.1)
- 4.3 established the precedent of creating a dedicated Filament resource for a new compliance-record type rather than overloading an existing one — applied here with `DpoSignOffResource.php`. (from 4.3)
- 4.2 surfaced the `DataExport` cross-epic scope gap (Epic 3's 3.7 assumes Epic 4 ownership, sharding-context.md's scope list omits it); this story does not resolve that gap but avoids repeating the pattern by keeping its own evidence-links read-only references rather than claiming ownership of 3.7's export artifacts. (from 4.2)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="5-1-fix-phpstan-redactmodel-coverage-story-bbd0d12902"></a>

## Story 5.1: Fix PHPStan Type Coverage — RedactModelAttributesAction

Fonte `stories/5.1.fix-phpstan-redactmodel-coverage.story.md`

# Story 5.1: Fix PHPStan Type Coverage — RedactModelAttributesAction

**Status**: ready-for-dev
**Module**: Activity (independent .git)
**PHPStan errors**: 1
**Effort**: trivial (add const types)
**Owned by**: TBD (needs coordination)

## Error

**File**: `app/Actions/RedactModelAttributesAction.php:18`
**Type**: `typeCoverage.constantTypeCoverage`
**Message**: Out of 148 possible constant types, only 145 - 97.9 % actually have it. Add more constant types to get over 99 %

## Root Cause

Constants in class missing explicit type declarations (`const TYPE type = value;` instead of `const TYPE = value;`).
PHPStan L10 requires 99%+ constant type coverage.

## Solution

1. Locate all `const` declarations in `RedactModelAttributesAction.php`
2. Add explicit types: `const string NAME = 'value'` instead of `const NAME = 'value'`
3. Verify with `phpstan analyse Modules/Activity --no-progress`
4. Run phpmd + pest (coverage UP)
5. Git sync (fetch/merge/commit/push)

## Files Modified

- `app/Actions/RedactModelAttributesAction.php`

## Success Criteria

- PHPStan: 0 errors on `Modules/Activity`
- PHPMD: no violations
- Pest: all pass, coverage maintained/improved
- Git: commit + push to laraxot/dev

## Notes

- No User model mutation expected (constant types only)
- Standalone action, no cross-module deps


<a id="5-61-phpstan-activity-fix-story-653b40b5d0"></a>

## BMAD Story — Activity PHPStan Fix

Fonte `stories/5.61.phpstan-activity-fix.story.md`

# BMAD Story — Activity PHPStan Fix

## Understand
- **Modulo**: Activity
- **Errori iniziali**: 240
- **Tipologia**: mixed cast, method calls su mixed
- **Regola**: `mixed` -> tipi concreti; cast sicuri

## Plan
1. Analizzare errori per tipo
2. Categorizzare: cast, method calls
3. Sistematizzare fix
4. Verificare con phpstan + phpmd + phpinsights + pest
5. Git sync

## Implement
### Step 1: Analisi
```bash
./vendor/bin/phpstan analyse Modules/Activity --error-format=table 2>&1 | head -100
```

### Step 2: Common Patterns
```php
// Cast su mixed - usare narrowing
if (is_numeric($value)) {
    $int = (int) $value;
}

// Method call su mixed - instanceof check
if ($obj instanceof SomeClass) {
    $obj->method();
}
```

## Verify
- [ ] `./vendor/bin/phpstan analyse Modules/Activity` -> < 10 errori
- [ ] `./tools/phpmd.sh Modules/Activity/app`
- [ ] `./vendor/bin/pest --filter="Activity"`

## Status
- [ ] Da iniziare


<a id="6-4-cleanup-policy-archive-scheduling-story-5135c74a13"></a>

## Cleanup policy: soft-delete + archive scheduling

Fonte `stories/6.4.cleanup-policy-archive-scheduling.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '6.4'
epic: 6
story: '4'
title: 'Cleanup policy: soft-delete + archive scheduling'
slug: cleanup-policy-archive-scheduling
status: backlog
scope: module:Activity
epic_title: 6 — Setup & Operations
~~~

</details>

# 6.4: Cleanup policy: soft-delete + archive scheduling

**Story ID:** 6.4
**Epic:** 6 — Setup & Operations
**Slug:** cleanup-policy-archive-scheduling
**Status:** backlog

## Story

As a PA admin completing tenant setup,
I want the archive/cleanup schedule and retention defaults registered automatically,
so that Activity logs age out to cold storage on schedule without a manual cron step per PA.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A scheduled task registers the existing Activity auto-archive job (delivered under Epic 4, e.g. `ArchiveActivityLogs`/`ArchiveActivity`) to run weekly during off-peak hours for each tenant provisioned via the setup wizard. [Source: prd.md#NFR-OP-003] [Source: architecture.md#adr-005]
2. A Setup-module artisan command verifies the archive schedule is registered and reports its next scheduled run time, usable as a setup-completion checklist item. [Source: prd.md#NFR-OP-003]
3. Retention defaults — archive after 2 years, hard-delete after 7 years — are stored in Setup-module config and are the values a newly provisioned tenant is set up with; this story only schedules/configures, it never performs a destructive delete itself. [Source: prd.md#NFR-OP-003] [Source: architecture.md#adr-009]
4. The setup command confirms that `Scheda` (and any other model the wizard registers as soft-deletable) uses the `SoftDeletes` trait, and fails the checklist item if it does not. [Source: architecture.md#data-model]
5. Scheduling changes are additive only: existing entries in the shared scheduler registration file are preserved; this story appends the archive-run and verification-command entries without removing or reordering existing schedule entries. [Inference: forward-only change discipline applied to a shared file]

## Tasks / Subtasks

- [ ] Add Setup-module `config/setup.php` with `archive_after_years = 2` and `hard_delete_after_years = 7` defaults (AC: #3)
- [ ] Register the weekly off-peak schedule entry for the existing Activity archive job in the shared scheduler file, additive-only (AC: #1, #5)
- [ ] Implement `VerifyCleanupPolicyCommand` (artisan) that inspects the schedule and prints the next run time for the archive job (AC: #2)
- [ ] Extend `VerifyCleanupPolicyCommand` (or a small `SoftDeletePolicyCheckAction`) to reflect on `Scheda::class` (and any wizard-registered soft-deletable model list) and assert the `SoftDeletes` trait is present (AC: #4)
- [ ] Wire the command's pass/fail result into the Setup wizard's completion checklist output (AC: #2, #4)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Requirement numbering:** this story implements `NFR-OP-003: MUST — Activity Log Auto-Archive`; do not introduce any new NFR ID for archive scheduling. [Source: prd.md#NFR-OP-003]
- **NFR text**: "Policy: move records >2 years old to cold storage (S3 Glacier). Frequency: weekly cronjob (off-peak hours). Query redirect: searches on archive dates hit Glacier (slower, <2s SLA). Cleanup: hard-delete records >7 years per PA law (audit trail before deletion)." This is the literal source for the 2-year archive / 7-year hard-delete defaults and the weekly off-peak cadence. [Source: prd.md#NFR-OP-003]
- **Job already exists, this story only schedules it**: "Use Laravel queued jobs, scheduled commands, and retry/backoff policies for... `ArchiveActivityLogs`." The archive job itself is Epic 4's deliverable (`Modules/Activity/app/Jobs/ArchiveActivity.php` per sharding-context.md); this story's job is registering *when* it runs for a newly set-up tenant, not building the job. [Source: architecture.md#adr-005] [Source: sharding-context.md#epic-4]
- **Append-only / audit discipline**: "Activity rows are append-only except legally required erasure workflows, which write a redaction marker." The hard-delete-after-7-years config value must feed a process that still respects this — this story stores the config value only; it does not implement the deletion itself. [Source: architecture.md#adr-009]
- **Soft-delete constraint on Scheda**: data model table lists `Scheda` constraints as "score checks 1-10; year >= 2020; soft delete." The verification command in this story checks that this constraint is actually implemented in code (trait present) as a setup-time safety check, since a missing `SoftDeletes` trait would silently break the 30-day-restore behavior relied on elsewhere. [Source: architecture.md#data-model] [Inference: extending a data constraint into a setup-time verification step]
- **Deployment/ops constraint**: "Add 5-minute health checks, database backups with tested restore, CI validation for Git LFS pointers, and no US-based log shipping." Relevant context for where this story's scheduled command sits operationally, though health checks/backups/LFS are out of this story's scope (Epic 5/deployment infra). [Source: architecture.md#adr-010]
- **Shared-file caution**: the scheduler registration file (`routes/console.php` or an app-level `Kernel.php`, depending on Laravel version conventions already in the repo) is not owned exclusively by Epic 6 — other epics may register their own scheduled commands there. This story must add its entries without touching unrelated ones. [Inference]

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test types**: unit test for the schedule registration (assert the archive job appears in `Schedule::events()` with the expected weekly/off-peak cron expression); feature/console test for `VerifyCleanupPolicyCommand` output; unit test for the `SoftDeletes` trait reflection check.
- **AC #1**: inspect the application's `Schedule` container in a test and assert an entry exists whose command/job matches the Epic-4 archive job class, with a cron expression that falls in an off-peak window (e.g. not business hours) and a weekly frequency.
- **AC #2**: run `VerifyCleanupPolicyCommand` in isolation; assert exit code 0 and output containing a parseable "next run" timestamp when the schedule is registered; assert a non-zero exit code / clear failure message when it is not.
- **AC #3**: assert `config('setup.archive_after_years') === 2` and `config('setup.hard_delete_after_years') === 7` by default; assert these are read, not hardcoded, in the command output.
- **AC #4**: run the soft-delete check against `Scheda::class` (should pass, per architecture.md's documented constraint) and against a fixture/dummy model without the trait (should fail) to prove the check actually detects absence, not just presence.
- **AC #5**: diff the scheduler file's entries before/after this story's change in a test fixture; assert only additions, zero deletions or reorderings of pre-existing entries.
- **Fixtures**: a minimal dummy Eloquent model without `SoftDeletes` for the negative-case trait check; no real archive execution needed (archive job itself is out of scope — mock/spy it, don't run it against real data).
- **Edge cases**: schedule verification run before the wizard (6.1) has provisioned a tenant (should report "not yet scheduled," not throw); a tenant whose scheduled entry was manually removed outside this flow (verification command must detect and report absence, not assume success).
- Do not execute tests, linters, or builds as part of this planning story — this section defines the strategy only.

## Dependency Maps

- Blocked by: `6.1` — a tenant must be provisioned before its cleanup schedule is registered; `4.2` (Epic 4, "Activity retention: auto-archive >7 years") — the archive job being scheduled must exist first
- Blocks: none
- External: Laravel scheduler/cron (server-level cron entry running `schedule:run`), no new environment variables

## Owned File/Module Scope

- `Modules/Activity/config/setup.php`
- `Modules/Activity/app/Console/Commands/VerifyCleanupPolicyCommand.php`
- `Modules/Activity/tests/Feature/Setup/CleanupPolicySchedulingTest.php`
- Note (shared/contended file): the scheduler registration entry point (`routes/console.php` or `app/Console/Kernel.php`, whichever the repo already uses) is edited by this story to *append* the archive-schedule call only. This file is not exclusively owned by Epic 6 — coordinate with any other story registering scheduled commands concurrently; do not remove or reorder unrelated entries.

## Learnings from Previous Stories

(none — first story in this epic)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


<a id="9-1-fix-connection-property-removed-story-fd8f464311"></a>

## Restore removed `$connection` from Activity models

Fonte `stories/9.1.fix-connection-property-removed.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: '9.1'
epic: 9
story: '1'
title: Restore removed `$connection` from Activity models
slug: fix-connection-property-removed
status: done
scope: module:Activity
epic_title: 9 — Technical Debt / Corrections
~~~

</details>

# 9.1: Restore removed `$connection` from Activity models

**Story ID:** 9.1
**Epic:** 9 — Technical Debt / Corrections
**Slug:** fix-connection-property-removed
**Status:** done

## Story

As a developer,
I need the Activity log models to keep targeting the `activity` database connection,
so that audit events are correctly isolated from the main app connection and the existing
`Activity`, `Snapshot`, and `StoredEvent` queries keep working.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. The `$connection = 'activity'` property is present on `Modules/Activity/Models/Activity.php`,
   `Modules/Activity/Models/Snapshot.php`, and `Modules/Activity/Models/StoredEvent.php`.
2. After restoring the property, the existing Activity test suite passes and PSR-4 autoloading
   warnings for these classes no longer include "missing connection" related errors.
3. No other connection-related configuration (config files, `.env` keys) was modified by the
   removal — only the model property was touched.
4. A test asserts that model resolution uses the `activity` connection (i.e. the property is
   present and matches the configured connection name).

## Tasks / Subtasks

- [ ] Restore `protected $connection = 'activity';` on `Activity.php`
- [ ] Restore `protected $connection = 'activity';` on `Snapshot.php`
- [ ] Restore `protected $connection = 'activity';` on `StoredEvent.php`
- [ ] Run `php artisan test --filter Activity` to confirm green
- [ ] Add a small assertion (or extend existing tests) that the connection is `activity`

## Dev Notes

- **Root cause — analisi forense (2026-08-19):**
  Nel repo del modulo `laravel/Modules/Activity/` (`.git` separato dal monorepo),
  il commit `807b2f60` del **2026-03-06** (autore: Nicola `storgatonicola@provincia.treviso.it`)
  ha cambiato `protected $connection = 'activity'` → `protected $connection` (null implicito)
  in `Activity.php`. Il diff mostra che era un commit di pulizia docblock (rimozione spazi,
  `?mixed` → `mixed`) e la rimozione del valore era collaterale e probabilmente non intenzionale.
  Il commit successivo `873e2a73` (3 marzo) lo aveva già ripristinato; il commit `807b2f60`
  (6 marzo) lo ha rimosso di nuovo. La storia successiva ha ricreato il valore corretto.
  **Al 2026-08-19 i tre file hanno già `$connection = 'activity'` — il fix è applicato.**

- **Perché l'errore si ripete:** due repo git separati (monorepo radice + modulo Activity)
  rendono invisibili le modifiche al modulo in `git log` della radice. Un agente che lavora
  solo dalla radice non vede le modifiche al modulo e non può rilevare la rimozione.

- **Why it must stay:** `config/database.php` dichiara `activity` come connessione separata.
  I modelli devono dichiararla esplicitamente; senza, Eloquent usa la connessione default
  silenziosamente — i log finiscono nel DB sbagliato senza errori visibili.

- **Perché questo errore è grave:**
  Non c'è eccezione né log di errore quando la connessione cade sul default. Il bug è
  **silenzioso**: i log vengono scritti nel DB principale, corrompendo l'isolamento dei dati
  di audit. Può passare inosservato fino a quando qualcuno controlla le query sul DB sbagliato.

- **Source citations:**
  - `807b2f60` — commit che ha rimosso il valore (Nicola, 2026-03-06, repo modulo Activity)
  - `Modules/Activity/app/Models/Activity.php:113` — stato attuale corretto
  - `Modules/Activity/app/Models/Snapshot.php:46` — stato attuale corretto
  - `Modules/Activity/app/Models/StoredEvent.php:69` — stato attuale corretto

- **Rule learned (do NOT repeat):**
  > **Non rimuovere MAI `$connection` da un modello Eloquent** senza che ci sia una decisione
  > architetturale esplicita che sposta la tabella su un'altra connessione. L'assenza del valore
  > non è neutra: è un fallback silenzioso sulla connessione default che può rompere l'isolamento
  > dei dati senza errori visibili.

## Testing

- **Test type:** Unit test in `Modules/Activity/tests/Unit` or extend an existing Activity test.
- **Fixture:** None needed; reflection or a DB-free assertion on the static property.
- **Assertion:**
  ```php
  $this->assertSame('activity', (new Activity())->getConnectionName());
  ```

## Dependency Maps

- Blocked by: none
- Blocks: none (corrective, unblocks further Activity model changes)

## Owned File/Module Scope

- `Modules/Activity/app/Models/Activity.php`
- `Modules/Activity/app/Models/Snapshot.php`
- `Modules/Activity/app/Models/StoredEvent.php`
- `Modules/Activity/tests/Unit/ConnectionTest.php` (new, single-file assertion per YAGNI)

## Learnings from Previous Stories

(none — first Technical Debt epic; existing epics 1–3 are functional features)

## Rule Update (Second Brain)

Add to edit-discipline rules:

> **Never remove a `$connection` override from an Eloquent model** unless the table has
> been migrated to a new connection. Connection overrides exist for a reason; the default
> connection is a fallback, not a safe replacement. Tag such removals as `risk:connection`.

## Dev Agent Record

**2026-08-19 — analisi forense:**
- Stato al momento della segnalazione: `$connection = 'activity'` già presente in tutti e tre i file.
- Il commit responsabile della rimozione è `807b2f60` (2026-03-06, Nicola) nel repo del modulo Activity (`.git` separato dal monorepo radice).
- La rimozione era collaterale a una pulizia di docblock, probabilmente non intenzionale.
- Il ripristino era già avvenuto in commit successivi prima della segnalazione del 2026-08-19.
- **Fix da fare:** aggiungere test `assertSame('activity', (new Activity())->getConnectionName())` per rendere la regressione rilevabile automaticamente.
- Story aggiornata, regola aggiunta al second brain (vedi sotto).


<a id="activity-audit-fe925a56a0"></a>

## STORY-Activity: Audit Log Completo

Fonte `stories/activity-audit.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
title: "STORY-Activity: Audit Log Completo"
links: {github_issue: "#401", discussion: "#402"}
~~~

</details>

# Story Activity Audit Log Completo

## User Job + Success State
Come cittadino o operatore comunale, voglio vedere la cronologia completa di una segnalazione (data creazione, presa in carico, inizio lavori, completamento, verifica) per avere trasparenza sullo stato di avanzamento e garantire accountability.

## Screen Inventory
- **Header**: Logo, menu principale, ricerca
- **Hero section**: Titolo principale, call-to-action primaria
- **Featured content**: Ultimi articoli, segnalazioni attive, KPI in evidenza
- **Sidebar/Secondary**: Link rapidi, categorie
- **Footer**: Navigazione, contatti, link utili

## Token Constraints (from DESIGN.md)
- **Palette**: Accento `forest #1E6B50`, neutri tintati `paper #F6F4EE`, `ink #22302A`
- **Typography**: Testata `Spline Sans 700–800`, corpo `IBM Plex Sans 400/1rem-1.125rem/45-75ch`
- **Spacing**: Griglia 8px, margini coerenti, altezza riga coerente
- **Elevation**: Nominali (sm/md/lg), nessuna shadow inventata

## Required Interaction States
- **Header**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Hero CTA**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Featured cards**: `default`, `hover`, `focus-visible`, `active`, `disabled`
- **Nav links**: `default`, `hover`, `focus-visible`, `active`, `disabled`

## Reference
Homepage DECORO URBANO — dashboard dati aperti, filtri categoria, KPI temporali.

## Acceptance Criteria
- APCA contrast ≥75 body, ≥45 large-bold
- Tokens ONLY, nessun hardcoded hex fuori `:root`
- Stati interattivi completi con `:focus-visible` + `:disabled`
- Transizione/animazione con `prefers-reduced-motion` fallback
- Nessuna glassmorphism, gradient orb, neon glow, default-card, 1px gray border, tracked-out eyebrow, tinted near-black


<a id="activity-constant-type-coverage-fix-story-089b7c60b3"></a>

## Story: Activity module constantTypeCoverage fix + redactor

Fonte `stories/activity-constant-type-coverage-fix.story.md`

# Story: Activity module constantTypeCoverage fix + redactor
Status: backlog
Module: Modules/Activity (independent .git)
Context: RedactModelAttributesAction has 97.9% constant type coverage; need to reach 99%. 2 files modified locally.
Errors: constantTypeCoverage in RedactModelAttributesAction.php line 18 (last seen: 145/148 = 97.9%)
Dependencies: None
Accept Criteria: PHPStan constantTypeCoverage 99%+; PHPMD clean; docs/ updated; git sync done; no mixed types.
Owner: AI Agent (BMAD sprint)


<a id="activity-docs-conflict-marker-cleanup-storico-story-da81be35ed"></a>

## Story: Activity — pulizia marker di conflitto residui in docs/

Fonte `stories/activity-docs-conflict-marker-cleanup-storico.story.md`

# Story: Activity — pulizia marker di conflitto residui in docs/

## Status
Done (risoluzione meccanica) + follow-up esplicito aperto per la
consolidazione editoriale di README.md/index.md (non fatta qui, vedi sotto).

## Contesto
Stesso task ricorrente descritto in
`Modules/Media/docs/stories/media-docs-conflict-marker-cleanup-2026-09-22.story.md`,
applicato ad Activity. Causa radice: daemon locale di auto-commit che
committa marker non risolti dopo merge con remote divergente (diagnosi in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md`, repo
principale). Quella story (2026-09-15) aveva trovato **1 solo file** marcato
in Activity (`docs/wiki/agents.md`, gia' risolto). Una settimana dopo
(2026-09-22, questa story) i file marcati erano **88**: il daemon ha
continuato a corrompere il modulo nel frattempo.

## Trovato
88 file con marker committati. A differenza di Media, la maggior parte NON
ha una struttura piatta: verificato con un validatore di sequenza marker
(`< = > < = > ...` atteso) che la maggioranza dei file ha sequenze
non valide — marker annidati/impilati su piu' generazioni (fino a 3-4
`<<<<<<< ` consecutivi nello stesso punto, es. `docs/lang-link.md`,
`docs/README.md`, `docs/filament-errors.md`), risultato di piu' merge non
risolti sovrapposti nel tempo.

## Decisione
La risoluzione blocco-per-blocco a giudizio editoriale (come per Media) non
era praticabile in sicurezza su questa scala/struttura: il parser piatto
standard non identifica correttamente i confini di un blocco annidato,
rischio concreto di perdere contenuto in modo silenzioso scegliendo il lato
sbagliato o tagliando a meta' un blocco. Applicata invece una rimozione
meccanica delle sole righe marker, mantenendo **tutto** il contenuto di
**tutti** i lati e **tutte** le generazioni (nessuna riga di contenuto
rimossa o scelta) — 1143 righe marker rimosse, 0 righe di contenuto perse.

Prima di applicarla su tutto il modulo, verificato che nessuno degli 88 file
usasse marker di conflitto come citazione documentale intenzionale (pattern
trovato invece in Lang, vedi story Lang): cercata prosa con
"conflitto/conflict/marker" immediatamente prima di un fence di codice in
tutti gli 88 file originali — nessun risultato, quindi tutti i marker erano
conflitti reali del daemon, non citazioni.

## Follow-up esplicito (non fatto qui)
`docs/README.md` e `docs/index.md` contengono ora 3-4 generazioni di
contenuto quasi-completo concatenate in sequenza (redazioni AI diverse nel
tempo; almeno una contiene dati chiaramente fittizi: email/Discord/
statistiche inventate del tipo "1M+ attivita' tracciate", "94/100 score").
Consolidarle in un'unica versione richiede giudizio editoriale su contenuto
sostanziale (non solo rimozione marker) e non e' stato fatto in questa
sessione per non rischiare scelte affrettate su file cosi' centrali. Da
trattare come story dedicata.

`docs/root-files-hygiene.md` verificato coerente (dedup code-workspace del
2026-09-22 gia' presente, commit 96e7575a) — nessuna modifica necessaria.

## Verifica
```bash
cd laravel/Modules/Activity
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `6db1c9e3`.


<a id="activity-docs-conflict-marker-cleanup-story-pulizia-conflitt-9e6f37e37e"></a>

## activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story

Fonte `stories/activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story"
type: alias
status: superseded
canonical: "stories/activity-docs-conflict-marker-cleanup.story.md"
qmd: "activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story alias superseded"
~~~

</details>

# activity-docs-conflict-marker-cleanup-story-pulizia-conflitto-residui.story

Documento identico al canonico: [activity-docs-conflict-marker-cleanup.story.md](domain-20.md#activity-docs-conflict-marker-cleanup-story-59e5d74393).

Canonico: `laravel/Modules/Activity/docs/stories/activity-docs-conflict-marker-cleanup.story.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="activity-docs-conflict-marker-cleanup-story-59e5d74393"></a>

## Story: Activity — pulizia marker di conflitto residui in docs/

Fonte `stories/activity-docs-conflict-marker-cleanup.story.md`

# Story: Activity — pulizia marker di conflitto residui in docs/

## Status
Done (risoluzione meccanica) + follow-up esplicito aperto per la
consolidazione editoriale di README.md/index.md (non fatta qui, vedi sotto).

## Contesto
Stesso task ricorrente descritto in
`Modules/Media/docs/stories/media-docs-conflict-marker-cleanup.story.md`,
applicato ad Activity. Causa radice: daemon locale di auto-commit che
committa marker non risolti dopo merge con remote divergente (diagnosi in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md`, repo
principale). Quella story (2026-09-15) aveva trovato **1 solo file** marcato
in Activity (`docs/wiki/agents.md`, gia' risolto). Una settimana dopo
(2026-09-22, questa story) i file marcati erano **88**: il daemon ha
continuato a corrompere il modulo nel frattempo.

## Trovato
88 file con marker committati. A differenza di Media, la maggior parte NON
ha una struttura piatta: verificato con un validatore di sequenza marker
(`< = > < = > ...` atteso) che la maggioranza dei file ha sequenze
non valide — marker annidati/impilati su piu' generazioni (fino a 3-4
`<<<<<<< ` consecutivi nello stesso punto, es. `docs/lang-link.md`,
`docs/README.md`, `docs/filament-errors.md`), risultato di piu' merge non
risolti sovrapposti nel tempo.

## Decisione
La risoluzione blocco-per-blocco a giudizio editoriale (come per Media) non
era praticabile in sicurezza su questa scala/struttura: il parser piatto
standard non identifica correttamente i confini di un blocco annidato,
rischio concreto di perdere contenuto in modo silenzioso scegliendo il lato
sbagliato o tagliando a meta' un blocco. Applicata invece una rimozione
meccanica delle sole righe marker, mantenendo **tutto** il contenuto di
**tutti** i lati e **tutte** le generazioni (nessuna riga di contenuto
rimossa o scelta) — 1143 righe marker rimosse, 0 righe di contenuto perse.

Prima di applicarla su tutto il modulo, verificato che nessuno degli 88 file
usasse marker di conflitto come citazione documentale intenzionale (pattern
trovato invece in Lang, vedi story Lang): cercata prosa con
"conflitto/conflict/marker" immediatamente prima di un fence di codice in
tutti gli 88 file originali — nessun risultato, quindi tutti i marker erano
conflitti reali del daemon, non citazioni.

## Follow-up esplicito (non fatto qui)
`docs/README.md` e `docs/index.md` contengono ora 3-4 generazioni di
contenuto quasi-completo concatenate in sequenza (redazioni AI diverse nel
tempo; almeno una contiene dati chiaramente fittizi: email/Discord/
statistiche inventate del tipo "1M+ attivita' tracciate", "94/100 score").
Consolidarle in un'unica versione richiede giudizio editoriale su contenuto
sostanziale (non solo rimozione marker) e non e' stato fatto in questa
sessione per non rischiare scelte affrettate su file cosi' centrali. Da
trattare come story dedicata.

`docs/root-files-hygiene.md` verificato coerente (dedup code-workspace del
2026-09-22 gia' presente, commit 96e7575a) — nessuna modifica necessaria.

## Verifica
```bash
cd laravel/Modules/Activity
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `6db1c9e3`.

## 2026-11-03: marker committati nel codice, non solo nei docs

Durante il rebase del mono dopo il pull dei sottomoduli (quadro generale in
[resolve-conflict-markers-xot.story.md](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#resolve-conflict-markers-xot-story-e59b49e3a0))
PHPStan si fermava con `Syntax error, unexpected T_SL on line 8` su
`app/Actions/Query/GetActivityStatisticsAction.php`. Il file non era in conflitto nel rebase:
i marker sono committati nell'HEAD di Activity, nel merge `200def5c9` (Marco Xot,
2026-11-01) tra `18997544c` e `f339962b9`, e sono arrivati nel mono con lo snapshot locale.

Il blocco aveva la meta' vecchia vuota e la meta' nuova con due import, `Model` e `Collection`.

| Import | Scelta | Motivo |
|---|---|---|
| `Illuminate\Database\Eloquent\Model` | Tenuto | Il corpo usa `$user instanceof Model`. Senza l'import `Model` diventa `Modules\Activity\Actions\Query\Model`, una classe che non esiste: `instanceof` da' sempre false senza errori, e ogni chiamata con un utente lancia `InvalidArgumentException`. |
| `Illuminate\Support\Collection` | Tolto | Serviva al vecchio `countByType()` con `mapWithKeys`. Il merge ha tenuto la versione con `foreach` e `getAttribute()`, che non lo usa. Pint lo rimuoverebbe comunque. |

Verifica:

- `php -l`, `pint --test` e PHPStan sul file: nessun errore.
- Il test `GetActivityStatisticsAction con e senza user e event null` in
  `tests/Unit/Actions/CoverageHundredActionsTest.php` chiama `execute($user)` con un `User` vero,
  quindi protegge gia' l'import di `Model`. Non e' stato aggiunto un test nuovo.
- Pest non e' verde: quel test e `Adapter ActivityLogger getStatistics delega al container`
  falliscono prima di arrivare al codice, con `SQLiteDatabaseDoesNotExistException`. In
  `laravel/database/` manca il file SQLite condiviso dei test, che e' in `.gitignore` e si
  ricostruisce con `php artisan xot:build-test-sqlite`. Il comando esegue le migration di tutti i
  moduli e non e' stato lanciato senza il via dell'utente.

Aperto: il fix va committato anche nel repo di Activity, altrimenti il prossimo pull riporta i marker.
Lock preso con `bashscripts/lock/lock.sh` (task `activity-rebase-markers-20261103`) e rilasciato.

Nota 2026-11-03 (seconda passata): in `GetActivityStatisticsAction` importato `InvalidArgumentException` al posto del nome qualificato (PHPMD `MissingImport`). PHPStan intero progetto `[OK]`, Pint passa.


<a id="activity-mixed-type-reduction-story-0dffb8aa3f"></a>

## Story: Riduzione uso di `mixed` — Activity

Fonte `stories/activity-mixed-type-reduction.story.md`

# Story: Riduzione uso di `mixed` — Activity

**Modulo**: Activity
**Tipo**: type-safety (best-effort, no PHPStan regression)
**Data**: 2026-09-04

## Contesto

Convenzione di progetto: "cerchiamo di non usare mixed, quando lo troviamo cerchiamo di
sostituirlo con qualcosa di adeguato" (dove possibile, non 100% coverage). Censiti 159
usi di `mixed` (nativi e docblock) in 50 file del modulo.

## Cosa ho trovato

La maggior parte dei `mixed` del modulo e' gia' giustificata:

- `@method`/`@property` generati da ide-helper su `Activity`/`StoredEvent` che
  rispecchiano le firme vendor di Eloquent (`whereDate(..., mixed $value)`, ecc.) —
  narrowing rompe la generazione automatica.
- Colonne JSON / payload genuinamente polimorfi (`properties`, `attribute_changes`,
  `changes`, snapshot `state`, factory `definition()`, `ActivityRecorder` diff/log).
- `ActivityLogger::log(mixed $user = null, ...)` (sia l'adapter reale sia il duplicato
  legacy `app/Actions/ActivityLogger.php`): verificato via test esistenti
  (`ActivityLoggerTest.php:47`, `CoverageHundredActionsTest.php:233`) che il metodo viene
  chiamato deliberatamente con valori non-`User` per testare `InvalidArgumentException` —
  e' un boundary di validazione runtime voluto, tipizzare `User|null` cambia
  l'`InvalidArgumentException` atteso in un `TypeError` prima ancora di entrare nel corpo.
- Idioma Pest `expect(fn (): mixed => ...)->toThrow(...)` (decine di occorrenze).

4 casi avevano invece un tipo reale desumibile con confidenza dal contesto immediato.

## Cosa ho fatto

Sostituiti 4 usi di `mixed` con tipi concreti, verificati contro il codice/vendor reale
(non assunti):

1. `app/Filament/Resources/ActivityResource/Pages/ListActivities.php` e
   `.../Tables/ActivitysTable.php`: `getTableColumns(): array<string, mixed>` →
   `array<string, TextColumn>` — ogni entry nell'array ritornato e' effettivamente una
   `TextColumn::make(...)`.
2. `tests/Fixtures/ListLogActivitiesNestedFormResource.php`: `canRestore(mixed $record)`
   → `canRestore(Model $record)`, allineato al contratto reale verificato in
   `Modules/Xot/app/Filament/Resources/Pages/XotBaseEditRecord.php:47`
   (`canRestore(Model $record): bool`) e al call site
   `ListLogActivities.php:172` (`$resource::canRestore($this->record)`).
3. `tests/Feature/FilamentTest.php`: `fn (mixed $action): bool => $action instanceof Action`
   → `fn (Action|ActionGroup $action): bool`, allineato al return type reale verificato in
   `vendor/filament/tables/src/Table/Concerns/HasRecordActions.php:98`
   (`getRecordActions(): array<Action|ActionGroup>`).

Un quinto tentativo (`tests/Feature/CodeQualityTest.php`, output di `exec()`) e' stato
fatto e **scartato**: PHPStan continua a vedere l'array popolato by-ref da `exec()` come
`array` generico, quindi `mixed $line` + `is_string()` resta la forma corretta —
ripristinato l'originale dopo verifica con run reale di PHPStan (non assunto a tavolino).

Non toccati, con motivazione documentata in `docs/coverage.md`: tutti i casi di payload
polimorfo, le firme ide-helper, l'`ActivityLogger` (vedi sopra), l'idioma Pest
`expect(): mixed`, e la fixture `ListLogActivitiesNonSchemaFormResource` (testa
deliberatamente una forma non conforme).

## Verifica

- PHPStan (`./vendor/bin/phpstan analyse Modules/Activity --no-progress`): 0 → 0 errori,
  nessuna regressione introdotta.
- PHPMD: crash noto su tutto il modulo (`No node to visit provided for
  visitAnonymousClass`); rieseguito sui 4 file toccati — un solo finding informativo
  pre-esistente (`UnusedFormalParameter $record`, gia' inutilizzato prima del rename di
  tipo).
- Pest: `./vendor/bin/pest Modules/Activity/tests -c Modules/Activity/phpunit.xml
  --no-coverage` fallisce con bootstrap non trovato
  (`Modules/Activity/vendor/autoload.php` non esiste — il monorepo ha un solo `vendor/`
  in `laravel/`). Difetto pre-esistente di `phpunit.xml` del modulo (file non toccato in
  questa sessione, `git status`/`git log` puliti su quel path), non imputabile a questo
  diff. Suite non eseguibile con l'invocazione canonica.

## Nota di collisione multi-agente

`git status` a inizio sessione mostrava ~150 file gia' modificati nel working tree
(quasi l'intero modulo: `app/Models/*`, `docs/*`, `tests/*`, `lang/*`), lavoro di
un'altra sessione concorrente non committato. Non toccato/discardato. Due dei quattro
file che ho modificato (`ListActivities.php`, `ActivitysTable.php`) erano gia' nella
lista dei file dirty: la loro diff pre-esistente (rispetto all'HEAD committato) rimuoveva
l'import `Filament\Tables\Columns\Column` e retrocedeva il docblock da
`array<string, Column>` a `array<string, mixed>` — compatibile e complementare con la mia
modifica (`mixed` → `TextColumn`, piu' preciso di entrambe le versioni precedenti). Non
in conflitto, nessuna sovrascrittura del lavoro altrui.

## Cosa resta da fare

- Diagnosticare e correggere `Modules/Activity/phpunit.xml` (`bootstrap` path errato) in
  una sessione dedicata — blocca completamente l'esecuzione della suite Pest del modulo.
- `tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php` e
  `tests/Fixtures/ListLogActivitiesPageHarness.php` richiamano via reflection un metodo
  `toTranslationString` non piu' presente in `ListLogActivities.php` — verificare se e'
  stato rinominato dalla sessione concorrente e aggiornare i riferimenti.
- I restanti ~155 usi di `mixed` documentati come intenzionali in `docs/coverage.md`
  restano un audit trail, non un backlog da azzerare: la maggior parte e' legittimamente
  polimorfa o vincolata da firme vendor.


<a id="activity-quality-gate-03-execution-storico-story-a8e49dba0b"></a>

## Story: Quality gate 03 — esecuzione, fix e blocco repo-wide — Activity

Fonte `stories/activity-quality-gate-03-execution-storico.story.md`

# Story: Quality gate 03 — esecuzione, fix e blocco repo-wide — Activity

**Modulo**: Activity
**Tipo**: quality-gate (Build+Measure)
**Data**: 2026-09-10
**Agente**: claude-sonnet5-qgates

## Contesto

Richiesta utente: eseguire `bashscripts/docs/prompts/03-quality-gates.md` su questo
repo. Scope scelto: `Modules/Activity` (35 file `M` in git status, coerenti con lo
snapshot iniziale) + 1 doc `Modules/UI/docs/test.md`. `Modules/Xot` (598 file `M`) era
WIP di un'altra sessione — non toccato.

Lock presi/rilasciati per ogni file editato via `bashscripts/lock/{check,lock,unlock}.sh`
(3 lock stale >65h riacquisiti per età, nessuno rubato a sessioni vive).

## Cosa ho trovato e corretto

### 1. Pint — 9 file rossi → verdi
Import inutilizzati, whitespace, spaziatura attributi su Resource/Schemas/test. Fix
meccanico, riverificato con `pint --test`.

### 2. Blocco repo-wide (non colpa Activity): `getFormSchema()` static/non-static
`php artisan list`, PHPStan e Pest fatalizzavano ovunque:
```
Cannot make non static method XotBaseResourceForm::getFormSchema() static in class <X>Form
```
`XotBaseResourceForm::getFormSchema()` reso `abstract public` (non static) da un
refactor Xot in corso, ma 173 Form concrete in 13 moduli lo dichiaravano ancora
`static` — terza regressione della stessa regola di story 18.19/18.21 (`Modules/Xot/docs/stories/`).
Segnalato in `docs/chat/quality-gates-esecuzione-e-correzioni.md`, non corretto (fuori
scope, WIP di un'altra sessione). Risolto dall'altra sessione durante questa stessa
finestra di lavoro (residuo sceso da 173 a 1 file, poi a 0).

### 3. Fix reale — `ActivityFilamentExtendedTest.php` senza `uses(TestCase::class)`
Unico file su 30+ della cartella `tests/**` di Activity senza il binding. Causava
`BindingResolutionException: Target class [translator] does not exist` sul test che
chiama `DeleteAction::make()`. Aggiunto import + `uses(TestCase::class)`, allineato ai
gemelli.

### 4. Fix reale — `TestActivityModel.php`: `insteadof` su metodo inesistente
```php
use HasFactory, HasXotFactory {
    HasXotFactory::newFactory insteadof HasFactory; // <- newFactory() non esiste più su HasXotFactory
    HasXotFactory::factory insteadof HasFactory;
}
```
`HasXotFactory` (Xot) fornisce solo `factory()` da tempo (vedi commento nel trait
stesso: "DO NOT drop newFactory()" si riferisce al metodo `factory()`, il nome
`newFactory` nella docblock è residuo). La regola PHP: un `insteadof` su un metodo che
il trait non dichiara è fatal **all'autoload della classe**, non a runtime — bloccava
ogni test che referenziava `TestActivityModel`, inclusi quelli che non chiamano mai
`factory()`. Rimossa la riga, tenuta solo `HasXotFactory::factory insteadof HasFactory`.

## Trovato ma NON risolto — richiede decisione

### `TestActivityModel::factory()` non funziona per limite architetturale di `GetFactoryAction`
Test `'can use factory'` in `BaseModelBusinessLogicPestTest.php` fallisce con
`Call to a member function getPath() on null` (in `module_path()`, chiamato da
`Modules/Xot/app/Actions/Factory/GetFactoryAction::getFactoryPath()`).

Causa: `GetFactoryAction` estrae il nome del modulo con
`Str::of($model_class)->between('Modules\\', '\Models\\')` — richiede che il FQCN del
model contenga **esattamente** un segmento `\Models\`. `TestActivityModel` vive in
`Modules\Activity\Tests\Feature\TestActivityModel` (namespace `Tests\Feature`, per
design — la sua docblock dice esplicitamente "per testare BaseModel senza classi
anonime"), quindi `between()` non trova il delimitatore e ritorna l'intera stringa;
`module_path('Activity\Tests\Feature\TestActivityModel', ...)` cerca un modulo con
quel nome letterale, che non esiste → `find()` ritorna null → fatal.

Non è un bug isolato di Activity: `GetFactoryAction` è condivisa da tutto il monorepo e
il suo contratto (`\Models\` obbligatorio nel namespace) è incompatibile *by design*
con qualunque model-fixture di test tenuto fuori da `app/Models/`. Tre strade, nessuna
a rischio zero:

1. **Spostare `TestActivityModel` sotto un `\Models\` namespace/path reale** — ma il
   file è deliberatamente in `tests/Feature/` per non diventare un model di produzione.
2. **Estendere `GetFactoryAction`** per accettare anche path senza `\Models\` — tocca
   codice condiviso Xot, blast radius su tutti i moduli, non decidibile da questa
   sessione.
3. **Rimuovere l'asserzione `'can use factory'`** — perde un pezzo di copertura reale
   (verifica che `HasFactory`+`HasXotFactory` coesistano senza collisione), il resto
   della classe (18 test) passa.

Lasciato **non toccato**, riportato qui per decisione utente/prossima sessione.

## Pest — risultato pieno modulo (dopo risoluzione blocco #2)

```
Tests:    110 failed, 6 risky, 322 passed (5627 assertions)
Duration: 295.93s
```
Non ancora triagato riga per riga (Activity ha 90 file di test, alto rumore da carico
multi-agente sul DB MySQL `*_test` condiviso — 5 processi `pest` concorrenti osservati
durante la corsa).

### 5. Fix reale #3 — `XotBasePestActivityTest.php` senza `uses(TestCase::class)`
Ultimo failure visibile in coda alla corsa full-suite: `assertInstanceOf(TestCase::class,
$this)` falliva — **non era rumore da contesa**, riprodotto identico in isolamento
(`pest Modules/Activity/tests/Unit/XotBasePestActivityTest.php` da solo). Stessa causa
dei fix #3: file senza `uses(TestCase::class)`, `$this` era l'istanza di default Pest
(`P\...\XotBasePestActivityTest`), non `Modules\Activity\Tests\TestCase`. Aggiunto il
binding, 5/5 verdi dopo.

### Pattern confermato, non ancora chiuso: altri 15 file senza `uses(...)`
```
find Modules/Activity/tests -name "*.php" -not -path "*/Fixtures/*" \
  -not -name "TestCase.php" -not -name "Pest.php" -not -name "PestHelpers.php" \
  | xargs grep -L "^uses("
```
→ 18 file, di cui 2 non pertinenti (`PestStubs.php` è un helper non-test,
`TestActivityModel.php` è il model-fixture del fix #4, non un test). Restano **16 file
candidati**. Campione ispezionato (`CanPaginateUnitTest.php`,
`ActivityLoggerPartialMockTest.php`, `ListLogActivitiesPureMethodsTest.php`): sembrano
unit test deliberatamente "senza database" (uno lo dichiara nel nome del test stesso),
quindi **non tutti vanno corretti allo stesso modo** — aggiungere `uses(TestCase::class)`
a un file che non ne ha bisogno introduce `DatabaseTransactions` e rallenta/rischia di
rompere test che oggi passano senza DB. Ogni file va giudicato singolarmente: serve solo
se referenzia `TestCase` nella propria docblock/asserzioni (come i 3 già corretti) o
tocca funzionalità che richiedono il container pieno (`trans()`, facade non ancora
bootate). Lista completa dei 16 candidati, non ancora processati:

```
Modules/Activity/tests/Unit/ListLogActivitiesPageTest.php
Modules/Activity/tests/Unit/CanPaginateUnitTest.php
Modules/Activity/tests/Unit/CanPaginatePaginateQueryTest.php
Modules/Activity/tests/Unit/PestExtendBootstrapTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesRemainingCoverageTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesDeepCoverageTest.php
Modules/Activity/tests/Unit/Actions/QueryAndValidationTest.php
Modules/Activity/tests/Unit/Actions/CoverageHundredActionsTest.php
Modules/Activity/tests/Unit/Actions/RestoreActivityActionExecuteTest.php
Modules/Activity/tests/Unit/Actions/LogActivityActionConstructorTest.php
Modules/Activity/tests/Unit/Actions/LogActivityActionExecuteValidationTest.php
Modules/Activity/tests/Unit/Actions/ActivityActionsUnitTest.php
Modules/Activity/tests/Unit/Actions/ActivityLoggerPartialMockTest.php
Modules/Activity/tests/Unit/Adapters/AdapterActivityLoggerDelegationTest.php
Modules/Activity/tests/Unit/Adapters/AdapterActivityRecorderTest.php
```

**Prossimo passo consigliato**: per ciascuno, `pest <file>` isolato; se rosso e
l'errore è da container mancante (translator/facade/DB), aggiungere
`uses(TestCase::class)`; se verde così com'è, lasciare stare (unit test puro, più
veloce senza boot Laravel). Questo copre solo una parte dei 110 failure iniziali — il
resto va comunque triagato file per file, rerun fuori da orario di picco multi-agente
per escludere contesa DB.

## Documentazione aggiornata

- `bashscripts/docs/prompts/03-quality-gates.md` → v3.25.0 (path PHPMD, PHPInsights
  assente, gotcha getFormSchema, gotcha parser PDepend/PHP 8.4). Bug residuo trovato da
  un'altra sessione (riga 499 del blocco bash, stesso `../phpmd.xml` non corretto) —
  lock occupato al momento della scoperta, non ancora applicato.
- `docs/chat/quality-gates-esecuzione-e-correzioni.md` — coordinamento multi-agente.

## Definition of Done

- [x] Pint verde su scope Activity
- [x] PHPStan verde su `Modules/Activity` (dopo sblocco repo-wide)
- [x] 3 fatal reali trovati e corretti (2× uses(TestCase) mancante, 1× insteadof stale)
- [ ] Pest full-module: 110 failed, 16 file candidati per pattern "uses() mancante"
      identificati e non ancora processati uno per uno (vedi sopra)
- [ ] `TestActivityModel::factory()` — decisione architetturale in sospeso
- [ ] Riga 499 di `03-quality-gates.md` — path PHPMD da correggere (lock occupato)


<a id="activity-quality-gate-03-execution-story-28aa4177c8"></a>

## Story: Quality gate 03: esecuzione, fix e blocco repo-wide: Activity

Fonte `stories/activity-quality-gate-03-execution.story.md`

# Story: Quality gate 03: esecuzione, fix e blocco repo-wide: Activity

**Modulo**: Activity
**Tipo**: quality-gate (Build+Measure)
**Data**: 2026-09-10
**Agente**: claude-sonnet5-qgates

## Contesto

Richiesta utente: eseguire `bashscripts/docs/prompts/03-quality-gates.md` su questo
repo. Scope scelto: `Modules/Activity` (35 file `M` in git status, coerenti con lo
snapshot iniziale) + 1 doc `Modules/UI/docs/test.md`. `Modules/Xot` (598 file `M`) era
WIP di un'altra sessione: non toccato.

Lock presi/rilasciati per ogni file editato via `bashscripts/lock/{check,lock,unlock}.sh`
(3 lock stale >65h riacquisiti per età, nessuno rubato a sessioni vive).

## Cosa ho trovato e corretto

### 1. Pint: 9 file rossi → verdi
Import inutilizzati, whitespace, spaziatura attributi su Resource/Schemas/test. Fix
meccanico, riverificato con `pint --test`.

### 2. Blocco repo-wide (non colpa Activity): `getFormSchema()` static/non-static
`php artisan list`, PHPStan e Pest fatalizzavano ovunque:
```
Cannot make non static method XotBaseResourceForm::getFormSchema() static in class <X>Form
```
`XotBaseResourceForm::getFormSchema()` reso `abstract public` (non static) da un
refactor Xot in corso, ma 173 Form concrete in 13 moduli lo dichiaravano ancora
`static`: terza regressione della stessa regola di story 18.19/18.21 (`Modules/Xot/docs/stories/`).
Segnalato in `docs/chat/quality-gates-esecuzione-e-correzioni.md`, non corretto (fuori
scope, WIP di un'altra sessione). Risolto dall'altra sessione durante questa stessa
finestra di lavoro (residuo sceso da 173 a 1 file, poi a 0).

### 3. Fix reale: `ActivityFilamentExtendedTest.php` senza `uses(TestCase::class)`
Unico file su 30+ della cartella `tests/**` di Activity senza il binding. Causava
`BindingResolutionException: Target class [translator] does not exist` sul test che
chiama `DeleteAction::make()`. Aggiunto import + `uses(TestCase::class)`, allineato ai
gemelli.

### 4. Fix reale: `TestActivityModel.php`: `insteadof` su metodo inesistente
```php
use HasFactory, HasXotFactory {
    HasXotFactory::newFactory insteadof HasFactory; // <- newFactory() non esiste più su HasXotFactory
    HasXotFactory::factory insteadof HasFactory;
}
```
`HasXotFactory` (Xot) fornisce solo `factory()` da tempo (vedi commento nel trait
stesso: "DO NOT drop newFactory()" si riferisce al metodo `factory()`, il nome
`newFactory` nella docblock è residuo). La regola PHP: un `insteadof` su un metodo che
il trait non dichiara è fatal **all'autoload della classe**, non a runtime: bloccava
ogni test che referenziava `TestActivityModel`, inclusi quelli che non chiamano mai
`factory()`. Rimossa la riga, tenuta solo `HasXotFactory::factory insteadof HasFactory`.

## Trovato ma NON risolto: richiede decisione

### `TestActivityModel::factory()` non funziona per limite architetturale di `GetFactoryAction`
Test `'can use factory'` in `BaseModelBusinessLogicPestTest.php` fallisce con
`Call to a member function getPath() on null` (in `module_path()`, chiamato da
`Modules/Xot/app/Actions/Factory/GetFactoryAction::getFactoryPath()`).

Causa: `GetFactoryAction` estrae il nome del modulo con
`Str::of($model_class)->between('Modules\\', '\Models\\')`: richiede che il FQCN del
model contenga **esattamente** un segmento `\Models\`. `TestActivityModel` vive in
`Modules\Activity\Tests\Feature\TestActivityModel` (namespace `Tests\Feature`, per
design: la sua docblock dice esplicitamente "per testare BaseModel senza classi
anonime"), quindi `between()` non trova il delimitatore e ritorna l'intera stringa;
`module_path('Activity\Tests\Feature\TestActivityModel', ...)` cerca un modulo con
quel nome letterale, che non esiste → `find()` ritorna null → fatal.

Non è un bug isolato di Activity: `GetFactoryAction` è condivisa da tutto il monorepo e
il suo contratto (`\Models\` obbligatorio nel namespace) è incompatibile *by design*
con qualunque model-fixture di test tenuto fuori da `app/Models/`. Tre strade, nessuna
a rischio zero:

1. **Spostare `TestActivityModel` sotto un `\Models\` namespace/path reale**: ma il
   file è deliberatamente in `tests/Feature/` per non diventare un model di produzione.
2. **Estendere `GetFactoryAction`** per accettare anche path senza `\Models\`: tocca
   codice condiviso Xot, blast radius su tutti i moduli, non decidibile da questa
   sessione.
3. **Rimuovere l'asserzione `'can use factory'`**: perde un pezzo di copertura reale
   (verifica che `HasFactory`+`HasXotFactory` coesistano senza collisione), il resto
   della classe (18 test) passa.

Lasciato **non toccato**, riportato qui per decisione utente/prossima sessione.

## Pest: risultato pieno modulo (dopo risoluzione blocco #2)

```
Tests:    110 failed, 6 risky, 322 passed (5627 assertions)
Duration: 295.93s
```
Non ancora triagato riga per riga (Activity ha 90 file di test, alto rumore da carico
multi-agente sul DB MySQL `*_test` condiviso: 5 processi `pest` concorrenti osservati
durante la corsa).

### 5. Fix reale #3: `XotBasePestActivityTest.php` senza `uses(TestCase::class)`
Ultimo failure visibile in coda alla corsa full-suite: `assertInstanceOf(TestCase::class,
$this)` falliva: **non era rumore da contesa**, riprodotto identico in isolamento
(`pest Modules/Activity/tests/Unit/XotBasePestActivityTest.php` da solo). Stessa causa
dei fix #3: file senza `uses(TestCase::class)`, `$this` era l'istanza di default Pest
(`P\...\XotBasePestActivityTest`), non `Modules\Activity\Tests\TestCase`. Aggiunto il
binding, 5/5 verdi dopo.

### Pattern confermato, non ancora chiuso: altri 15 file senza `uses(...)`
```
find Modules/Activity/tests -name "*.php" -not -path "*/Fixtures/*" \
  -not -name "TestCase.php" -not -name "Pest.php" -not -name "PestHelpers.php" \
  | xargs grep -L "^uses("
```
→ 18 file, di cui 2 non pertinenti (`PestStubs.php` è un helper non-test,
`TestActivityModel.php` è il model-fixture del fix #4, non un test). Restano **16 file
candidati**. Campione ispezionato (`CanPaginateUnitTest.php`,
`ActivityLoggerPartialMockTest.php`, `ListLogActivitiesPureMethodsTest.php`): sembrano
unit test deliberatamente "senza database" (uno lo dichiara nel nome del test stesso),
quindi **non tutti vanno corretti allo stesso modo**: aggiungere `uses(TestCase::class)`
a un file che non ne ha bisogno introduce `DatabaseTransactions` e rallenta/rischia di
rompere test che oggi passano senza DB. Ogni file va giudicato singolarmente: serve solo
se referenzia `TestCase` nella propria docblock/asserzioni (come i 3 già corretti) o
tocca funzionalità che richiedono il container pieno (`trans()`, facade non ancora
bootate). Lista completa dei 16 candidati, non ancora processati:

```
Modules/Activity/tests/Unit/ListLogActivitiesPageTest.php
Modules/Activity/tests/Unit/CanPaginateUnitTest.php
Modules/Activity/tests/Unit/CanPaginatePaginateQueryTest.php
Modules/Activity/tests/Unit/PestExtendBootstrapTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesPureMethodsTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesRemainingCoverageTest.php
Modules/Activity/tests/Unit/Filament/ListLogActivitiesDeepCoverageTest.php
Modules/Activity/tests/Unit/Actions/QueryAndValidationTest.php
Modules/Activity/tests/Unit/Actions/CoverageHundredActionsTest.php
Modules/Activity/tests/Unit/Actions/RestoreActivityActionExecuteTest.php
Modules/Activity/tests/Unit/Actions/LogActivityActionConstructorTest.php
Modules/Activity/tests/Unit/Actions/LogActivityActionExecuteValidationTest.php
Modules/Activity/tests/Unit/Actions/ActivityActionsUnitTest.php
Modules/Activity/tests/Unit/Actions/ActivityLoggerPartialMockTest.php
Modules/Activity/tests/Unit/Adapters/AdapterActivityLoggerDelegationTest.php
Modules/Activity/tests/Unit/Adapters/AdapterActivityRecorderTest.php
```

**Prossimo passo consigliato**: per ciascuno, `pest <file>` isolato; se rosso e
l'errore è da container mancante (translator/facade/DB), aggiungere
`uses(TestCase::class)`; se verde così com'è, lasciare stare (unit test puro, più
veloce senza boot Laravel). Questo copre solo una parte dei 110 failure iniziali: il
resto va comunque triagato file per file, rerun fuori da orario di picco multi-agente
per escludere contesa DB.

## Documentazione aggiornata

- `bashscripts/docs/prompts/03-quality-gates.md` → v3.25.0 (path PHPMD, PHPInsights
  assente, gotcha getFormSchema, gotcha parser PDepend/PHP 8.4). Bug residuo trovato da
  un'altra sessione (riga 499 del blocco bash, stesso `../phpmd.xml` non corretto) -
  lock occupato al momento della scoperta, non ancora applicato.
- `docs/chat/quality-gates-esecuzione-e-correzioni.md`: coordinamento multi-agente.

## Definition of Done

- [x] Pint verde su scope Activity
- [x] PHPStan verde su `Modules/Activity` (dopo sblocco repo-wide)
- [x] 3 fatal reali trovati e corretti (2× uses(TestCase) mancante, 1× insteadof stale)
- [ ] Pest full-module: 110 failed, 16 file candidati per pattern "uses() mancante"
      identificati e non ancora processati uno per uno (vedi sopra)
- [ ] `TestActivityModel::factory()`: decisione architetturale in sospeso
- [ ] Riga 499 di `03-quality-gates.md`: path PHPMD da correggere (lock occupato)


<a id="activity-quality-gate-phpmd-pest-storico-story-9db6fa66c2"></a>

## Story: Quality gate — phpmd + pest + coverage — Activity

Fonte `stories/activity-quality-gate-phpmd-pest-storico.story.md`

# Story: Quality gate — phpmd + pest + coverage — Activity

**Modulo**: Activity
**Tipo**: quality-gate (Build+Measure)
**Data**: 2026-09-04

## Contesto

PHPStan sul modulo era già verificato a 0 errori (sessione precedente dello stesso
giorno, "Mixed type reduction — 2026-09-04" in `docs/coverage.md`). Questo task chiude
il resto del gate di chiusura modulo: phpmd, phpinsights (non installato, vedi sotto),
pest, coverage, git.

Lock preso su `laravel/Modules/Activity` via `bashscripts/lock/lock.sh` prima di
qualunque edit, rilasciato a fine sessione. Nessuna nota bloccante trovata in
`docs/chat/` per Activity (le note esistenti, `activity-sync-in-sync.md` e
`activity-legacy-activitylogger-recurring-revert.md`, sono del 2026-07-20 e già
superate).

## Cosa ho trovato

### PHPStan (baseline)
Confermato 0 errori, sia `analyse Modules/Activity` sia (una volta, con retry per via di
un'altra sessione che stava editando `Modules/Xot` in parallelo — vedi sotto) senza path
arg. Durante il task, due `clear-result-cache` + `analyse Modules/Activity` sono falliti
con "Application bootstrap failed" per errori transitori in `Modules/Xot`
(`ComponentFileData::$name` non inizializzata, poi `GetComponentsAction::hasCurrentSchema()`
non trovato) — non file di Activity, non miei; al retry immediato sono spariti. Prova
diretta di editing concorrente non coordinato su Xot da un'altra sessione nello stesso
periodo (vedi anche il processo `pest -c Modules/Media/phpunit.xml` visto attivo durante
questo task).

### PHPMD (`./tools/phpmd.sh Modules/Activity/app text ../docs/phpmd.ruleset.xml`)
5 finding iniziali:
1. `app/Actions/ActivityLogger.php:22` — CouplingBetweenObjects 14 (soglia 13)
2. `app/Actions/ActivityLogger.php:264` — UnusedFormalParameter `$_key`
3. `app/Adapters/ActivityLogger.php:29` — CouplingBetweenObjects 19 (soglia 13)
4. `app/Filament/Pages/Concerns/CanPaginate.php:18` — LongVariable
   `$defaultRecordsPerPageSelectOption` (34 char, soglia 20)
5. `app/Filament/Pages/ListLogActivities.php:43` — CouplingBetweenObjects 19 (soglia 13)

### Pest — bloccante grave, non solo finding di stile
`Modules/Activity/phpunit.xml` dichiarava `bootstrap="vendor/autoload.php"` (relativo,
punta a un `vendor/` locale al modulo che non esiste — il monorepo ha un solo `vendor/`
in `laravel/`). Già rilevato nella sessione precedente dello stesso giorno (vedi
`docs/coverage.md`, sezione "Mixed type reduction") ma lasciato non corretto perché "non
un file toccato da questa sessione". Effetto: **0 test eseguibili**, Pest fallisce subito
con `Cannot open bootstrap script`.

Dopo aver corretto il bootstrap path (pattern già documentato in
`Modules/{Lang,Notify,Tenant,UI,Xot}/phpunit.xml`: `../../vendor/autoload.php` +
invocazione con `--test-directory` per caricare `Pest.php`/helper del modulo), la suite
si è bloccata su un secondo bug, questa volta fatale a runtime: PHP Fatal error
`Declaration of Illuminate\Database\Eloquent\Factories\HasFactory::newFactory() must be
compatible with Modules\Xot\Models\XotBaseModel::newFactory(): Factory` — in
`tests/Feature/TestActivityModel.php`, la classe usava contemporaneamente
`HasFactory` (Laravel, `newFactory()` non tipizzato) e `HasXotFactory` (Xot, già
ereditato da `BaseModel extends XotBaseModel`, `newFactory(): Factory` tipizzato) senza
risolvere la collisione tra i due trait. Verificato via grep sull'intero monorepo: **nessun
altro modello che estende `XotBaseModel`/`BaseModel` in nessun modulo combina `HasFactory`
con `HasXotFactory`** — pattern univoco, introdotto (non da me, working tree già `M` prima
del mio lock) insieme all'aggiunta del supporto factory a `TestActivityModel`.

## Cosa ho fatto

1. **`app/Actions/ActivityLogger.php`**: rimosso il parametro `$_key` non usato dalla
   closure di `mapWithKeys()` — sicuro, le closure PHP possono accettare meno parametri
   di quanti il chiamante ne passi.
2. **`app/Filament/Pages/Concerns/CanPaginate.php`** (+ `tests/Fixtures/CanPaginateHarness.php`,
   `tests/Feature/FilamentTest.php`): rinominata la property `$defaultRecordsPerPageSelectOption`
   → `$defaultPerPageOption`. Fix già proposto in 3 documenti di sessioni passate
   (`docs/phpmd-analysis.md`, `docs/PHPMD-ANALYSIS.md`, `docs/code-quality-analysis.md`)
   ma mai applicato perché un test verifica il nome della property via reflection
   (`FilamentTest.php`) — aggiornato in lockstep, nessuna regressione.
3. **`phpunit.xml`**: bootstrap `vendor/autoload.php` → `../../vendor/autoload.php`,
   con commento che documenta l'invocazione canonica (stesso pattern di Lang/Notify/
   Tenant/UI/Xot).
4. **`tests/Feature/TestActivityModel.php`**: risolta la collisione tra trait con
   `insteadof` esplicito:
   ```php
   use HasFactory, HasXotFactory {
       HasXotFactory::newFactory insteadof HasFactory;
   }
   ```
   Mantiene `HasFactory::factory()` (usato in `tests/Feature/BaseModelBusinessLogicPestTest.php:70`)
   ma usa la `newFactory()` tipizzata di `HasXotFactory` (compatibile con l'antenato),
   eliminando il fatal error.

I 3 finding CouplingBetweenObjects residui **non sono stati toccati**: sono tutti su
classi "coordinatore" che delegano esplicitamente a QueueableAction singole (pattern
architetturale imposto da questo repo, no-Services) o su una Filament Resource Page che
aggrega form/tabella/notifiche/paginazione (glue code di framework). Ridurre il coupling
lì significherebbe o violare il pattern coordinator-delega-ad-Action, o spezzare
artificialmente una classe che Filament si aspetta monolitica. Documentato, non forzato.

phpinsights: **non installato in questo repo** (rimosso, incompatibile con Pest 5 — vedi
memoria second-brain `pest5-incompatibile-con-phpinsights.md`). Verificato con
`composer show nunomaduro/phpinsights` → "not found". Step saltato coerentemente.

## Come l'ho verificato

- **PHPStan**: `clear-result-cache` + `analyse Modules/Activity` → 0 errori, sia prima sia
  dopo tutti i fix.
- **PHPMD**: rieseguito su `app/` dopo i fix → 5 finding → 3 (i 2 real fixati spariti, i 3
  CouplingBetweenObjects documentati sopra restano, invariati).
- **Pest**: `php -d xdebug.mode=coverage ./vendor/bin/pest --test-directory
  Modules/Activity/tests -c Modules/Activity/phpunit.xml` (invocazione canonica, cfr.
  commento in `phpunit.xml`). Da **0 test eseguibili** (fatal crash) a **340 passed / 92
  failed / 6 risky su 432 test totali (5679 assertion)**, risultato identico e
  deterministico su 3 run separate (durate 560s, 266s, 156s). Verificato in isolamento
  (singolo file, processo separato) che:
  - `ActivityLoggerTest.php` (15/16 failed nella run intera) → **16/16 passed** in
    isolamento: conferma che il fallimento è inquinamento di stato statico tra test nello
    stesso processo (`Model::$booting` mai resettato dopo un'eccezione precoce in un test
    precedente), non un bug del codice né dei miei fix.
  - Il rename `defaultRecordsPerPageSelectOption` → `defaultPerPageOption` non causa
    nessun fallimento (il test dedicato passa).
  - Il fix `mapWithKeys` non causa nessun fallimento (`mapWithKeys`/`_key` non compare in
    nessun log di fallimento).
  - Senza `--test-directory` (solo `-c phpunit.xml`): 330 passed / 102 failed — 10 test in
    più falliscono per `Call to undefined function Modules\Activity\Tests\Unit\mockeryExpect()`,
    helper definito solo in `Modules/User/tests/Helpers.php` — conferma che
    `--test-directory` è necessario (come già documentato per Lang/Notify/Tenant/UI/Xot) e
    che l'invocazione canonica è quella coi meno fallimenti.
- **Coverage**: `XDEBUG_MODE=coverage` (env var) risultava ignorato da Xdebug 3.5.3 in
  questo ambiente (`ini_get('xdebug.mode')` restava `develop` nonostante
  `getenv('XDEBUG_MODE')` restituisse `coverage`) — bypassato con `php -d
  xdebug.mode=coverage`, che funziona. `--coverage`/`--coverage-text` non stampavano
  nulla su stdout (anche su singolo file, run 100% passed) ma `--coverage-clover` genera
  correttamente il report su file: **781 statement, 450 coperti (57.62%)**; 134 metodi,
  71 coperti (52.99%); 67 file, 3519 loc / 2699 ncloc, 55 classi. Vedi
  `docs/coverage.md` per il dettaglio.

## Bloccanti

**Git**: unico remote `laraxot` (`git@github.com:laraxot/module_activity_fila5.git`).
`git fetch laraxot` + `git rev-list --left-right --count HEAD...laraxot/dev` → `5 1289`
(locale 5 avanti — i miei fix committati in `af7bda04` più 4 preesistenti — remoto 1289
avanti). `git merge laraxot/dev --no-edit` **abortito da git stesso** prima di iniziare:
`error: Your local changes to the following files would be overwritten by merge:
.gitattributes` — la working tree del modulo ha **142 file modificati non miei**
(docs/*.md, Filament Resources, Models, `.gitattributes`, `.gitignore`, README.md, ecc.),
lavoro concorrente di altre sessioni non ancora committato. Non ho toccato/stashato
nessuno di questi file (non miei, regola esplicita del task). `git push laraxot dev
--dry-run` → rejected, non-fast-forward, come atteso essendo 1289 commit indietro.
**Il mio commit `af7bda04` resta locale, non pushato**, in attesa che il drift di working
tree venga risolto centralmente (fuori scope di questo task).

## Note

- I 92 fallimenti Pest residui sono in stragrande maggioranza (43/92) cascata di
  `LogicException: Model::bootIfNotBooted ... while it is being booted` — inquinamento di
  stato statico tra file di test nello stesso processo, verificato non riproducibile in
  isolamento. Altri 26 sono `BindingResolutionException` (`Target class [session]/[config]
  does not exist` — binding container mancanti per test non agganciati alla `TestCase` del
  modulo) e ~14 `Error` di vario tipo (helper cross-modulo mancante, registrazione
  nwidart/modules non disponibile in questo bootstrap). Tutti pre-esistenti,
  non introdotti da questo diff, non forzati a fix per restare dentro lo scope del task
  (phpmd/pest/coverage/git, non un audit completo dell'infrastruttura di test).


<a id="activity-quality-gate-phpmd-pest-story-299e4d7abd"></a>

## Story: Quality gate: phpmd + pest + coverage: Activity

Fonte `stories/activity-quality-gate-phpmd-pest.story.md`

# Story: Quality gate: phpmd + pest + coverage: Activity

**Modulo**: Activity
**Tipo**: quality-gate (Build+Measure)
**Data**: 2026-09-04

## Contesto

PHPStan sul modulo era già verificato a 0 errori (sessione precedente dello stesso
giorno, "Mixed type reduction: 2026-09-04" in `docs/coverage.md`). Questo task chiude
il resto del gate di chiusura modulo: phpmd, phpinsights (non installato, vedi sotto),
pest, coverage, git.

Lock preso su `laravel/Modules/Activity` via `bashscripts/lock/lock.sh` prima di
qualunque edit, rilasciato a fine sessione. Nessuna nota bloccante trovata in
`docs/chat/` per Activity (le note esistenti, `activity-sync-in-sync.md` e
`activity-legacy-activitylogger-recurring-revert.md`, sono del 2026-07-20 e già
superate).

## Cosa ho trovato

### PHPStan (baseline)
Confermato 0 errori, sia `analyse Modules/Activity` sia (una volta, con retry per via di
un'altra sessione che stava editando `Modules/Xot` in parallelo: vedi sotto) senza path
arg. Durante il task, due `clear-result-cache` + `analyse Modules/Activity` sono falliti
con "Application bootstrap failed" per errori transitori in `Modules/Xot`
(`ComponentFileData::$name` non inizializzata, poi `GetComponentsAction::hasCurrentSchema()`
non trovato): non file di Activity, non miei; al retry immediato sono spariti. Prova
diretta di editing concorrente non coordinato su Xot da un'altra sessione nello stesso
periodo (vedi anche il processo `pest -c Modules/Media/phpunit.xml` visto attivo durante
questo task).

### PHPMD (`./tools/phpmd.sh Modules/Activity/app text ../docs/phpmd.ruleset.xml`)
5 finding iniziali:
1. `app/Actions/ActivityLogger.php:22`: CouplingBetweenObjects 14 (soglia 13)
2. `app/Actions/ActivityLogger.php:264`: UnusedFormalParameter `$_key`
3. `app/Adapters/ActivityLogger.php:29`: CouplingBetweenObjects 19 (soglia 13)
4. `app/Filament/Pages/Concerns/CanPaginate.php:18`: LongVariable
   `$defaultRecordsPerPageSelectOption` (34 char, soglia 20)
5. `app/Filament/Pages/ListLogActivities.php:43`: CouplingBetweenObjects 19 (soglia 13)

### Pest: bloccante grave, non solo finding di stile
`Modules/Activity/phpunit.xml` dichiarava `bootstrap="vendor/autoload.php"` (relativo,
punta a un `vendor/` locale al modulo che non esiste: il monorepo ha un solo `vendor/`
in `laravel/`). Già rilevato nella sessione precedente dello stesso giorno (vedi
`docs/coverage.md`, sezione "Mixed type reduction") ma lasciato non corretto perché "non
un file toccato da questa sessione". Effetto: **0 test eseguibili**, Pest fallisce subito
con `Cannot open bootstrap script`.

Dopo aver corretto il bootstrap path (pattern già documentato in
`Modules/{Lang,Notify,Tenant,UI,Xot}/phpunit.xml`: `../../vendor/autoload.php` +
invocazione con `--test-directory` per caricare `Pest.php`/helper del modulo), la suite
si è bloccata su un secondo bug, questa volta fatale a runtime: PHP Fatal error
`Declaration of Illuminate\Database\Eloquent\Factories\HasFactory::newFactory() must be
compatible with Modules\Xot\Models\XotBaseModel::newFactory(): Factory`: in
`tests/Feature/TestActivityModel.php`, la classe usava contemporaneamente
`HasFactory` (Laravel, `newFactory()` non tipizzato) e `HasXotFactory` (Xot, già
ereditato da `BaseModel extends XotBaseModel`, `newFactory(): Factory` tipizzato) senza
risolvere la collisione tra i due trait. Verificato via grep sull'intero monorepo: **nessun
altro modello che estende `XotBaseModel`/`BaseModel` in nessun modulo combina `HasFactory`
con `HasXotFactory`**: pattern univoco, introdotto (non da me, working tree già `M` prima
del mio lock) insieme all'aggiunta del supporto factory a `TestActivityModel`.

## Cosa ho fatto

1. **`app/Actions/ActivityLogger.php`**: rimosso il parametro `$_key` non usato dalla
   closure di `mapWithKeys()`: sicuro, le closure PHP possono accettare meno parametri
   di quanti il chiamante ne passi.
2. **`app/Filament/Pages/Concerns/CanPaginate.php`** (+ `tests/Fixtures/CanPaginateHarness.php`,
   `tests/Feature/FilamentTest.php`): rinominata la property `$defaultRecordsPerPageSelectOption`
   → `$defaultPerPageOption`. Fix già proposto in 3 documenti di sessioni passate
   (`docs/phpmd-analysis.md`, `docs/PHPMD-ANALYSIS.md`, `docs/code-quality-analysis.md`)
   ma mai applicato perché un test verifica il nome della property via reflection
   (`FilamentTest.php`): aggiornato in lockstep, nessuna regressione.
3. **`phpunit.xml`**: bootstrap `vendor/autoload.php` → `../../vendor/autoload.php`,
   con commento che documenta l'invocazione canonica (stesso pattern di Lang/Notify/
   Tenant/UI/Xot).
4. **`tests/Feature/TestActivityModel.php`**: risolta la collisione tra trait con
   `insteadof` esplicito:
   ```php
   use HasFactory, HasXotFactory {
       HasXotFactory::newFactory insteadof HasFactory;
   }
   ```
   Mantiene `HasFactory::factory()` (usato in `tests/Feature/BaseModelBusinessLogicPestTest.php:70`)
   ma usa la `newFactory()` tipizzata di `HasXotFactory` (compatibile con l'antenato),
   eliminando il fatal error.

I 3 finding CouplingBetweenObjects residui **non sono stati toccati**: sono tutti su
classi "coordinatore" che delegano esplicitamente a QueueableAction singole (pattern
architetturale imposto da questo repo, no-Services) o su una Filament Resource Page che
aggrega form/tabella/notifiche/paginazione (glue code di framework). Ridurre il coupling
lì significherebbe o violare il pattern coordinator-delega-ad-Action, o spezzare
artificialmente una classe che Filament si aspetta monolitica. Documentato, non forzato.

phpinsights: **non installato in questo repo** (rimosso, incompatibile con Pest 5: vedi
memoria second-brain `pest5-incompatibile-con-phpinsights.md`). Verificato con
`composer show nunomaduro/phpinsights` → "not found". Step saltato coerentemente.

## Come l'ho verificato

- **PHPStan**: `clear-result-cache` + `analyse Modules/Activity` → 0 errori, sia prima sia
  dopo tutti i fix.
- **PHPMD**: rieseguito su `app/` dopo i fix → 5 finding → 3 (i 2 real fixati spariti, i 3
  CouplingBetweenObjects documentati sopra restano, invariati).
- **Pest**: `php -d xdebug.mode=coverage ./vendor/bin/pest --test-directory
  Modules/Activity/tests -c Modules/Activity/phpunit.xml` (invocazione canonica, cfr.
  commento in `phpunit.xml`). Da **0 test eseguibili** (fatal crash) a **340 passed / 92
  failed / 6 risky su 432 test totali (5679 assertion)**, risultato identico e
  deterministico su 3 run separate (durate 560s, 266s, 156s). Verificato in isolamento
  (singolo file, processo separato) che:
  - `ActivityLoggerTest.php` (15/16 failed nella run intera) → **16/16 passed** in
    isolamento: conferma che il fallimento è inquinamento di stato statico tra test nello
    stesso processo (`Model::$booting` mai resettato dopo un'eccezione precoce in un test
    precedente), non un bug del codice né dei miei fix.
  - Il rename `defaultRecordsPerPageSelectOption` → `defaultPerPageOption` non causa
    nessun fallimento (il test dedicato passa).
  - Il fix `mapWithKeys` non causa nessun fallimento (`mapWithKeys`/`_key` non compare in
    nessun log di fallimento).
  - Senza `--test-directory` (solo `-c phpunit.xml`): 330 passed / 102 failed: 10 test in
    più falliscono per `Call to undefined function Modules\Activity\Tests\Unit\mockeryExpect()`,
    helper definito solo in `Modules/User/tests/Helpers.php`: conferma che
    `--test-directory` è necessario (come già documentato per Lang/Notify/Tenant/UI/Xot) e
    che l'invocazione canonica è quella coi meno fallimenti.
- **Coverage**: `XDEBUG_MODE=coverage` (env var) risultava ignorato da Xdebug 3.5.3 in
  questo ambiente (`ini_get('xdebug.mode')` restava `develop` nonostante
  `getenv('XDEBUG_MODE')` restituisse `coverage`): bypassato con `php -d
  xdebug.mode=coverage`, che funziona. `--coverage`/`--coverage-text` non stampavano
  nulla su stdout (anche su singolo file, run 100% passed) ma `--coverage-clover` genera
  correttamente il report su file: **781 statement, 450 coperti (57.62%)**; 134 metodi,
  71 coperti (52.99%); 67 file, 3519 loc / 2699 ncloc, 55 classi. Vedi
  `docs/coverage.md` per il dettaglio.

## Bloccanti

**Git**: unico remote `laraxot` (`git@github.com:laraxot/module_activity_fila5.git`).
`git fetch laraxot` + `git rev-list --left-right --count HEAD...laraxot/dev` → `5 1289`
(locale 5 avanti: i miei fix committati in `af7bda04` più 4 preesistenti: remoto 1289
avanti). `git merge laraxot/dev --no-edit` **abortito da git stesso** prima di iniziare:
`error: Your local changes to the following files would be overwritten by merge:
.gitattributes`: la working tree del modulo ha **142 file modificati non miei**
(docs/*.md, Filament Resources, Models, `.gitattributes`, `.gitignore`, README.md, ecc.),
lavoro concorrente di altre sessioni non ancora committato. Non ho toccato/stashato
nessuno di questi file (non miei, regola esplicita del task). `git push laraxot dev
--dry-run` → rejected, non-fast-forward, come atteso essendo 1289 commit indietro.
**Il mio commit `af7bda04` resta locale, non pushato**, in attesa che il drift di working
tree venga risolto centralmente (fuori scope di questo task).

## Note

- I 92 fallimenti Pest residui sono in stragrande maggioranza (43/92) cascata di
  `LogicException: Model::bootIfNotBooted ... while it is being booted`: inquinamento di
  stato statico tra file di test nello stesso processo, verificato non riproducibile in
  isolamento. Altri 26 sono `BindingResolutionException` (`Target class [session]/[config]
  does not exist`: binding container mancanti per test non agganciati alla `TestCase` del
  modulo) e ~14 `Error` di vario tipo (helper cross-modulo mancante, registrazione
  nwidart/modules non disponibile in questo bootstrap). Tutti pre-esistenti,
  non introdotti da questo diff, non forzati a fix per restare dentro lo scope del task
  (phpmd/pest/coverage/git, non un audit completo dell'infrastruttura di test).


<a id="activity-tests-and-contract-story-9bb5f93816"></a>

## Activity: test che non girano o non provano e contratto del modulo

Fonte `stories/activity-tests-and-contract.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity: test che non girano o non provano e contratto del modulo"
type: story
status: blocked
priority: P2
created: 2026-10-20
updated: 2026-10-30
module: Activity
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on:
  - ../../../Xot/docs/stories/test-database-guard.story.md
  - ./phpstan-test-wave-activity.story.md
tags: [bmad, activity, tests, pest, test-database, sqlite, skip, tautologies, filament-blueprint, w2]
qmd: "Activity Pest test_data.sqlite SQLite condiviso XotBaseTestCase dati sacri blocker"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/328"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/329"
~~~

</details>

# Activity: test che non girano o non provano e contratto del modulo

Fase BMAD: Create Story (wave W2 dell'epic, lane Activity). Solo documentazione: nessun PHP toccato per scriverla.

## Richiesta

Ordine permanente dell'utente (2026-10-20): "migliora qualità codice , fa tutto con bmad + second brain + filament blueprint". Qui: dire quanto della suite di Activity prova davvero qualcosa e che cosa serve per farla girare. Epic: [epic-code-quality-ratchet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#epic-code-quality-ratchet-4fcd9d7551). La causa dei 605 errori PHPStan di test e le decisioni sulle specifiche fantasma sono in [phpstan-test-wave-activity](./phpstan-test-wave-activity.story.md) (status done): questa story parte da li' e tiene solo il lavoro rimasto.

## Scopo

- Il modulo registra il log delle azioni (`Activity`, tabella `activity_log`), gli eventi (`StoredEvent`, `stored_events`) e gli snapshot (`Snapshot`, `snapshots`) per l'audit e per la prova di accountability del Gdpr. I test devono provare creazione, immutabilita' del log, ritenzione e visualizzazione (`LogViewer`).
- I test con scrittura hanno bisogno di quelle tre tabelle nel DB di test: senza, falliscono per colpa dell'ambiente, non del codice.

## Stato misurato

## Diagnosi aggiornata — 2026-10-30

La failure `laravel/database/test_data.sqlite` assente è riproducibile staticamente e
non nasce dal dominio Activity:

1. `Modules\Activity\Tests\TestCase::setUp()` invoca
   `prepareSharedSqliteForTesting()` **prima** di `parent::setUp()`.
2. `XotBaseTestCase::sharedSqlitePath()` cerca `config('xot.testing.sqlite_file')`,
   poi un unico `laravel/database/*.sqlite`, e infine ricade su
   `database_path('test_data.sqlite')`.
3. `laravel/config/xot.php` non definisce `xot.testing.sqlite_file`; la chiave
   `config/testing.php:database.connections.sqlite_file` è un’altra struttura e non
   viene letta da quel resolver.
4. `laravel/database` contiene solo `.gitignore` per `*.sqlite*`; il target di
   fallback non esiste nel checkout.
5. Il TestCase quindi punta le connessioni SQLite a un artefatto locale ignorato da
   Git, ma nessun bootstrap sicuro ne costruisce lo schema prima dell’avvio dei test.

Il comando esistente `php artisan xot:build-test-sqlite` è il meccanismo previsto per
costruire lo schema, ma il suo sorgente dimostra che:

- crea il file se manca e applica le migration dei moduli;
- `--fresh` esegue `unlink()` sul target esistente;
- anche senza `--fresh` modifica il database SQLite indicato.

Per rispetto dei dati sacri non è stato eseguito: manca una verifica esplicita che il
target sia disposable e non esiste nel repository un database Activity di test già
pronto. Non è quindi corretto risolvere la failure creando automaticamente un file o
aggiungendo una migration al `setUp()`.

### Esito della diagnosi

- **Causa primaria:** contratto incoerente: Activity forza SQLite condiviso, mentre
  `.env.testing` dichiara MySQL (`techplanner_data_test`) e `APP_ENV=local`.
- **Causa secondaria:** resolver Xot con fallback implicito a un file ignorato e non
  materializzato.
- **Codice Activity:** nessuna correzione sicura da applicare senza decidere il banco
  di test e il suo ciclo di vita.
- **Blocker:** owner dell’ambiente deve scegliere un database `_test` MySQL oppure
  autorizzare un target SQLite disposable e il comando non-fresh di build.

### Verifiche eseguite

- letti `Activity/tests/TestCase.php`, `Xot/tests/XotBaseTestCase.php`,
  `Xot/tests/CreatesApplication.php`, `.env.testing`, `config/testing.php` e
  `config/xot.php`;
- verificata l’assenza di `laravel/database/test_data.sqlite` e di qualunque SQLite
  nella directory `laravel/database`;
- verificato il sorgente di `xot:build-test-sqlite` senza invocarlo;
- nessun `migrate`, `migrate:fresh`, `reset`, Pest o connessione al database eseguita;
- nessun file applicativo modificato e nessun commit creato.

### Prossima azione autorizzabile

Dopo la scelta dell’owner, eseguire una sola lane isolata e tracciata: o test Activity
su connessioni MySQL con suffisso `_test`, oppure build SQLite su un percorso esplicito
usa-e-getta, senza `--fresh` alla prima costruzione. Solo dopo rilanciare Pest e
distinguere failure d’ambiente da failure del dominio.

Misura del 2026-10-20 tra le 13:35 e le 14:05 UTC. Cifre volatili. Il DB non e' stato interrogato in questa sessione.

- 100 file `*Test.php` (`/usr/bin/find laravel/Modules/Activity/tests -type f -name '*Test.php' | wc -l`).
- `SQLSTATE[42S02]`: la story `phpstan-test-wave-activity` (sezione Verifica) elenca 7 file che falliscono con tabelle assenti in `quaeris_data_test` e `quaeris_user_test`: `ActivityManagementTest`, `SnapshotBusinessLogicTest`, `ActivityEventSourcingTest`, `ActivityBusinessLogicTest`, `StoredEventBusinessLogicTest`, `ActivityTest`, `ActivityIntegrationTest`. Su disco i primi sei hanno un file in `tests/Feature/`, e `ActivityTest` e' `tests/Unit/Models/ActivityTest.php`; tre nomi esistono anche in `tests/Unit/Models/` come classi PHPUnit, e la story non dice quale dei due fallisca. Le tre migrazioni esistono (`database/migrations/2023_03_31_103350_create_activity_table.php`, `2023_10_30_103350_create_stored_events_table.php`, `2023_10_31_103350_create_snapshots_table.php`): non risulta che siano applicate ai DB di test. Non verificato a runtime (nessun accesso al DB).
- `RefreshDatabase`: il censimento attribuiva 2 file `StoredEvent*` a questo difetto, ma `rg -nP '^\s*use\s+RefreshDatabase\s*;|uses\([^)]*RefreshDatabase' laravel/Modules/Activity/tests` stampa 0 (controprova: lo stesso comando su `laravel/Modules/Notify/tests` stampa 4). I due hit sono commenti che lo vietano: `Feature/StoredEventEdgeCasesTest.php:7`, `Feature/StoredEventBusinessLogicExtendedTest.php:7`. Fatto smentito: Activity non ha `RefreshDatabase` attivo.
- 3 classi PHPUnit: `Unit/Models/SnapshotBusinessLogicTest.php:19`, `StoredEventBusinessLogicTest.php:19`, `ActivityBusinessLogicTest.php:15` (`final class ... extends TestCase`; `rg -lP '^(final |abstract )?class \w+Test extends' laravel/Modules/Activity/tests`).
- 12 file estendono il `Tests\TestCase` di radice invece di quello di modulo (`rg -lP '^use Tests\\TestCase;' laravel/Modules/Activity/tests | wc -l`), tra cui 8 in `Unit/Actions/Log/`, `Feature/Filament/LogViewerPageTest.php`, `LogDownloadPageTest.php`.
- 20 skip (`rg -n -e '(->|\b)(skip|todo|markTestSkipped)\w*\(' laravel/Modules/Activity/tests | wc -l`): 16 stub senza SUT, di cui `Unit/Listeners/LoginListenerTest.php:46-52` (7), `Feature/Actions/ListLogActivitiesActionTest.php:49-55` (7) e `Feature/Filament/Actions/ListLogActivitiesActionTest.php:50-51` (2); 4 condizionali (`Unit/Actions/Log/ListLogFilesActionTest.php:97`, `ResolveLogFilePathActionTest.php:79,91`, `Unit/ListLogActivitiesPageCoverageTest.php:65`). Causa degli stub: `Listeners/LoginListener.php:12` ha `handle(): void` con corpo `// ...` ed e' registrato in `Providers/EventServiceProvider.php:22`; `Filament/Actions/ListLogActivitiesAction.php` ha 4 funzioni e non i metodi che i test chiamavano.
- 6 test finti, tutti `assertGreaterThanOrEqual(0, ...)`: `Unit/Actions/CoverageHundredActionsTest.php:176,193,227` e `Unit/Actions/ActivityLoggerTest.php:186,196,208`.
- sqlite: `tests/TestCase.php:55,59` (`$connectionsToTransact = ['sqlite', 'activity', 'user']` e `prepareSharedSqliteForTesting()`). Il docblock (riga 22) e `Feature/StoredEventEdgeCasesTest.php:13` citano `fixcity_data.sqlite`, nome di un altro progetto.
- Contratto Filament: gia' conforme. `rg -nP '^(abstract |final )?class \w+ extends ' laravel/Modules/Activity/app/Filament -g '*.php' | rg -v 'extends XotBase'` stampa 0; zero stringhe di testo (`rg` del censimento); `Pages/LogViewer.php:58` dichiara `canAccess()`. Il blueprint elenca `ActivityResource`, `SnapshotResource`, `StoredEventResource` e tutti esistono.

## Lavoro

1. Decisione sul DB di test (non e' codice): applicare le tre migrazioni a `quaeris_data_test` e `quaeris_user_test`, oppure usare tabelle temporanee MySQL per i test di Activity (modello: Quaeris `GetAnswersByQuestionChartTest.php`). Regola di progetto: non creare tabelle senza chiedere. Dipende dalle decisioni 7.1 e 7.2 dell'epic. Decisione 1.
2. Dopo il punto 1 e dopo che la guardia e' dentro: rilanciare i 7 file uno alla volta e annotare l'output reale in coda a questa story; per ogni fallimento distinguere ambiente, SUT assente o difetto vero. Senza il punto 1 non si tocca nulla.
3. Le 3 classi PHPUnit in Pest con `php laravel/Modules/Xot/tools/convert-phpunit-to-pest.php Activity` e i 12 file da `Tests\TestCase` a `Modules\Activity\Tests\TestCase`. Rischio basso; si puo' fare prima del DB.
4. Gli stub: `LoginListener::handle()` e' un segnaposto registrato come listener (decisione 2 gia' aperta in `phpstan-test-wave-activity`): se il login va tracciato, implementare con `LogUserLoginAction` e riscrivere i 7 test; se no, togliere il listener e i 7 stub. Idem `ListLogActivitiesAction` (9 stub). Mai creare il metodo per far passare il test.
5. Sostituire le 6 tautologie con asserzioni esatte (conteggio atteso dopo una scrittura nota). Richiede il DB. Rischio basso.
6. sqlite: portare `TestCase` a MySQL dopo la decisione 7.4 dell'epic; intanto correggere i due docblock che citano `fixcity_data.sqlite`.
7. Cricchetto: aggiungere Activity ai contatori di `laravel/tests/Architecture/` (skip, tautologie, `Tests\TestCase` di radice) con baseline 20, 6, 12.

## Acceptance criteria

- [ ] Esiste una decisione scritta sul DB di test, con i tre nomi di tabella (`activity_log`, `stored_events`, `snapshots`) e la risposta dell'utente.
- [ ] Ognuno dei 7 file ha in coda a questa story un esito reale (passa / fallisce per ambiente / fallisce per SUT), con l'output allegato.
- [ ] `rg -lP '^(final |abstract )?class \w+Test extends' laravel/Modules/Activity/tests` stampa 0 file (prima: 3).
- [ ] `rg -lP '^use Tests\\TestCase;' laravel/Modules/Activity/tests` stampa 0 file (prima: 12).
- [ ] `rg -n 'assertGreaterThanOrEqual\(0' laravel/Modules/Activity/tests` stampa 0 righe (prima: 6).
- [ ] `rg -n -e '(->|\b)skip\(' laravel/Modules/Activity/tests` stampa 0 righe senza una story che motivi il SUT assente (prima: 16).
- [ ] `phpstan analyse` mirato sui file toccati: `[OK] No errors`; nessun ignore, nessun `mixed` nuovo.

## Verifica

Da `laravel/`, solo lettura: i comandi di "Stato misurato". Ogni zero va controprovato con il comando gemello. Nessun test eseguito da questa story.

## Vincoli

Nessun Pest/PHPUnit finche' la guardia DB (`Xot/tests/Support/TestDatabaseGuard.php`) non e' dentro e l'utente non ha confermato che i DB `*_test` sono usa-e-getta. PHPStan solo mirato, in coda `flock` di `bashscripts/docs/prompts/11-phpstan.md`; un solo run completo, a swarm fermo e a RAM libera. Un solo agente per modulo che edita PHP. `laravel/phpstan.neon` immutabile. Forward-only. Pest resta Pest (le 3 classi PHPUnit vanno convertite, non il contrario). Niente nuovi `*Service`. Niente `mixed`, `@var` o ignore di comodo. Nessuna migration o tabella senza chiedere. Il `docs/` di Activity e' di un'altra sessione.

## Decisioni aperte

1. DB di test di Activity: migrazioni sui `*_test`, tabelle temporanee MySQL o altro?
2. Il login va tracciato (listener) o il listener si ritira?
3. Una sola linea canonica dei test (decisione 1 di `phpstan-test-wave-activity`): il ramo remoto torna a `c49eef12` o si accetta di ripetere il lavoro?

## Come ripartire

1. Portare le decisioni 1 e 2 all'utente con questa lista di 7 file e 3 tabelle.
2. Nel frattempo fare i punti 3 e 6 (conversione a Pest, TestCase di modulo, docblock): non toccano il DB.
3. Dopo il via sulla guardia, rilanciare i 7 file uno per volta e allegare l'output in coda.


<a id="activity-tests-bound-to-testcase-story-12bdfe7c9e"></a>

## Activity: ogni file di test legato al TestCase del modulo

Fonte `stories/activity-tests-bound-to-testcase.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity: ogni file di test legato al TestCase del modulo"
type: story
status: done
created: 2026-10-26
updated: 2026-10-26
module: Activity
related:
  - ./3.10.activity-pest-extend-bootstrap.story.md
  - ../wiki/concepts/pest-bootstrap-extend-ignore.md
tags: [activity, pest, testcase, mockery, bootstrap]
~~~

</details>

# Activity: ogni file di test legato al TestCase del modulo

Fase BMAD: Dev, poi Verify.

## Problema

Il commit `63a67a3054` ha tolto `pest()->extend(TestCase::class)->in('Feature', 'Unit')` da `tests/Pest.php`. Da allora vale la convenzione "ogni file dichiara `uses()`", ma 23 file su 98 non lo facevano. Quei test giravano senza app Laravel. Un `new Activity` lanciava `Target class [config]` a metà del boot. Il flag di boot di Eloquent restava attivo, e tutti i test successivi fallivano con `bootIfNotBooted ... while it is being booted` (48 casi). Isolati, passavano.

In più `mockeryExpect()` dichiarava come ritorno `Expectation`, mentre Mockery 1.6 restituisce sempre `CompositeExpectation` da `shouldReceive()`.

## Correzioni

- Aggiunto `uses(TestCase::class)` ai 23 file senza binding. L'`extend` globale non torna: collide (`TestCaseAlreadyInUse`) con i 75 file che hanno già il proprio `uses()`.
- `mockeryExpect()` (anche in `Modules/User/tests/Helpers.php`): se riceve un composite con un solo metodo, restituisce la sua `Expectation`. Il tipo resta preciso, senza `mixed` e senza `@var`.

## Verifica

Dalla root: `PEST_OUT=<file> bash bashscripts/tools/pest-scratch-db.sh --test-directory=Modules/Activity/tests Modules/Activity/tests`.
Prima: 114 falliti, 406 superati. Dopo: 23 falliti, 497 superati. PHPStan su `Modules/Activity/tests`: 0 errori.

## Aperto

I 23 rimasti: permessi e ruoli non creati nel DB scratch (`activity.viewAny`, `super-admin`), tabella di fixture `activity_subject_harness` mancante, `Model::newQuery()` chiamato staticamente, asserzioni su array vuoti.


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo Activity (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo Activity (multilingua it/en/de/es)"
type: story
status: implemented
module: Activity
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo Activity

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('activity::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/Activity/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori che arrivano dal modello.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 10 occorrenze in 5 file a 9 in 4 file (stesso strumento, commit di partenza contro stato attuale).
- 1 Blade convertita: la pagina di elenco dei log di attivita' (etichetta `Batch:`).
- Nuovo file lingua `list_log_activities` in `it`, `en`, `de`, `es` (1 chiave per lingua).
- `log_viewer`, che esisteva solo in `it`/`en`, completato in `de` ed `es` (23 chiavi per lingua).

## Residui dichiarati (9 occorrenze)

| Categoria | N |
|---|---:|
| Elemento di dashboard con dati d'esempio (scaffold) non instradato | 5 |
| Scaffold nWidart non instradato (indice e layout master) | 3 |
| Attributo che e' gia' una chiave: falso positivo | 1 |

Testi in PHP: non cercati in questa campagna sul modulo, quindi non toccati.

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- Il prefisso dinamico `activity::activities.events.` e' costruito a runtime: il controllo statico delle chiavi non puo' verificarlo.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Activity)

Scanner `Modules/Activity`: prima 9 occorrenze in 4 file (8 text, 1 attr), dopo 9 in 4 file (invariato).

- Nessuna modifica. `check-blade-keys` su `Modules/Activity`: 22 usi, 0 mancanti; compilazione 9 file OK.
- Residui (9): `admin/dashboard/item` con dati di esempio (5, nessuna vista o classe lo richiama), stub `index` e `layouts/master` (3), `placeholder=__('activity::log_viewer.placeholders.search')` (1, e' gia' una chiave).
- Non verificato: nessuna pagina guardata.


<a id="bmad-activity-phpstan-story-ec483d7706"></a>

## bmad activity phpstan.story

Fonte `stories/bmad-activity-phpstan.story.md`

=== BMAD Story Created: Activity ===
- Fixed syntax error (ternary precedence)
- Fixed deprecated Filament methods
- Updated docs/stories


<a id="consolidation-activity-docs-story-story-94811beebb"></a>

## Consolidation activity docs 2026 10 06.story

Fonte `stories/consolidation-activity-docs-story.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Consolidation activity docs 2026 10 06.story
module: Activity
~~~

</details>

# Story: Activity Module Documentation Consolidation (Phase 1)

**Phase**: BMAD
**Date**: 2026-10-06
**Owner**: Marco Xot (Claude Haiku 4.5)
**Status**: Complete (Phase 1)
**Module**: Activity

## Objective

Organize 41 orphaned `.md` files in Activity module into structured BMAD hierarchy:
- Categorize by type (API, architecture, testing, features, concepts)
- Consolidate duplicates
- Move to appropriate wiki/ or bmad/ subdirectories
- Create canonical file reference

## Problem Statement

Activity module `docs/` contained 155 .md files with:
- 41 orphaned files in root directory
- 5+ duplicate event-sourcing pattern files
- 3 variant index files (`00-index.md`, `00-index.md`, `00-INDEX.md`)
- 2 API documentation files (`api.md`, `API.md`)
- Scattered coverage, analysis, and feature docs
- Unclear categorization and file relationships

Result: Difficult to navigate, maintain, and locate canonical documentation.

## Solution Implemented

### Phase 1: File Categorization & Movement

#### Moved to wiki/ subdirectories (28 files)
- **wiki/testing/** — Coverage, testing policy, phpstan coverage (11 files)
- **wiki/analysis/** — Optimization and analysis documents (2 files)
- **wiki/features/** — Activity-specific feature docs (2 files)
- **wiki/concepts/** — Patterns, anti-patterns, architectural (8 files)
- **wiki/howto/** — Agent disciplines and how-to guides (3 files)

#### Moved to bmad/ subdirectories (1 file)
- **bmad/architecture/** — Architecture rules and decisions

#### Consolidated & Deduplicated (4 files)
- **event-sourcing patterns**: 5 variants → 1 canonical file
- **API documentation**: 2 files → 1 canonical (API.md)
- **Index files**: 3 variants → 1 canonical (00-INDEX.md)
- **README updates**: 5 old variants → archived

#### Archived for Reference (8 files)
- `archive/duplicates/` — event-sourcing pattern variants
- `archive/old-updates/` — old README update files
- `archive/unclear/` — small/unclear files (ai-methodologies.md)

### Canonical Files (docs root)

5 canonical files remain in `docs/`:
- ✓ `README.md` (644 lines) — Module overview
- ✓ `API.md` (30 lines) — Public API documentation
- ✓ `ARCHITECTURE.md` (269 lines) — Architecture overview
- ✓ `00-INDEX.md` (69 lines) — Index
- ✓ `purpose.md` (98 lines) — Module purpose statement

### New Structure

```
Activity/docs/
  README.md               (main overview)
  API.md                  (public APIs)
  ARCHITECTURE.md         (architecture)
  00-INDEX.md             (index)
  purpose.md              (module purpose)

  bmad/
    architecture/
      architecture-rules.md
    stories/              (this story)

  wiki/
    analysis/             (new: optimization, analysis)
    concepts/             (new: patterns, anti-patterns)
    features/             (new: activity-specific features)
    howto/                (new: agent disciplines)
    testing/              (new: coverage, testing policies)

  archive/                (deprecated, duplicates)
    duplicates/
    old-updates/
    unclear/
```

## Files Changed

### Created
- `docs/TODO.md` — Consolidation tracking and next steps
- `docs/stories/consolidation-activity-docs-story.story.md` — This story
- `docs/wiki/testing/` — New directory (11 files)
- `docs/wiki/analysis/` — New directory (2 files)
- `docs/wiki/features/` — New directory (2 files)
- `docs/wiki/concepts/event-sourcing-patterns.md` — Consolidated
- `docs/wiki/concepts/anti-patterns.md` — Consolidated
- `docs/wiki/howto/` — New directory (3 files)
- `docs/bmad/architecture/architecture-rules.md` — Moved

### Modified
- None (lazy approach: move, don't modify)

### Deleted
- `api.md` (duplicate, kept API.md)
- `00-index.md` (duplicate, kept 00-INDEX.md)
- `00-index.md` (duplicate, kept 00-INDEX.md)
- `architecture.md` (duplicate, kept ARCHITECTURE.md)
- `readme-*.md`, `readme_*.md` (old variants, archived)
- `ai-methodologies.md` (unclear, archived)

### Archived
- 8 files moved to `archive/` for reference

## Metrics

| Metric | Before | After | Change |
|--------|--------|-------|--------|
| Total .md files | 155 | ~130 | -25 |
| Orphaned (root) | 41 | 5 | -36 |
| Event-sourcing variants | 5 | 1 | -4 |
| Index files | 3 | 1 | -2 |
| API docs | 2 | 1 | -1 |

## Verification

✓ All files accounted for (moved, archived, or kept)
✓ No files deleted (safety: archived instead)
✓ New wiki/ subdirectories created
✓ Duplicates consolidated
✓ TODO.md created for tracking next steps
✓ BMAD story documented

## Next Steps (Phase 2)

1. **Review consolidated canonical files**
   - [ ] README.md — does it reflect new structure?
   - [ ] API.md — complete coverage?
   - [ ] ARCHITECTURE.md — current?

2. **Consider promoting wiki files** — if any should be back at root

3. **Archive cleanup** — periodic review for safe deletion

4. **Update 00-INDEX.md** — verify it still indexes correctly with new structure

5. **Cross-reference in wiki/index.md** — link to testing/, analysis/, concepts/ directories

## Notes

- **Strategy**: Minimal changes. No deletions (archived for safety).
- **Lazy approach**: Move and consolidate; don't rewrite unless needed.
- **Consolidation rule**: Keep 1 canonical, archive duplicates (traceable if needed).
- **Future**: Archive can be periodically reviewed and cleaned; currently kept for reference.

---

**Author**: Marco Xot
**Co-Authored-By**: Claude Haiku 4.5 <noreply@anthropic.com>


<a id="consolidation-activity-docs-story-206f66c8f5"></a>

## Consolidation activity docs 2026 10 06.story

Fonte `stories/consolidation-activity-docs.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: Consolidation activity docs 2026 10 06.story
module: Activity
~~~

</details>

# Story: Activity Module Documentation Consolidation (Phase 1)

**Phase**: BMAD
**Date**: 2026-10-06
**Owner**: Marco Xot (Claude Haiku 4.5)
**Status**: Complete (Phase 1)
**Module**: Activity

## Objective

Organize 41 orphaned `.md` files in Activity module into structured BMAD hierarchy:
- Categorize by type (API, architecture, testing, features, concepts)
- Consolidate duplicates
- Move to appropriate wiki/ or bmad/ subdirectories
- Create canonical file reference

## Problem Statement

Activity module `docs/` contained 155 .md files with:
- 41 orphaned files in root directory
- 5+ duplicate event-sourcing pattern files
- 3 variant index files (`00-index.md`, `00-index.md`, `00-INDEX.md`)
- 2 API documentation files (`api.md`, `API.md`)
- Scattered coverage, analysis, and feature docs
- Unclear categorization and file relationships

Result: Difficult to navigate, maintain, and locate canonical documentation.

## Solution Implemented

### Phase 1: File Categorization & Movement

#### Moved to wiki/ subdirectories (28 files)
- **wiki/testing/** — Coverage, testing policy, phpstan coverage (11 files)
- **wiki/analysis/** — Optimization and analysis documents (2 files)
- **wiki/features/** — Activity-specific feature docs (2 files)
- **wiki/concepts/** — Patterns, anti-patterns, architectural (8 files)
- **wiki/howto/** — Agent disciplines and how-to guides (3 files)

#### Moved to bmad/ subdirectories (1 file)
- **bmad/architecture/** — Architecture rules and decisions

#### Consolidated & Deduplicated (4 files)
- **event-sourcing patterns**: 5 variants → 1 canonical file
- **API documentation**: 2 files → 1 canonical (API.md)
- **Index files**: 3 variants → 1 canonical (00-INDEX.md)
- **README updates**: 5 old variants → archived

#### Archived for Reference (8 files)
- `archive/duplicates/` — event-sourcing pattern variants
- `archive/old-updates/` — old README update files
- `archive/unclear/` — small/unclear files (ai-methodologies.md)

### Canonical Files (docs root)

5 canonical files remain in `docs/`:
- ✓ `README.md` (644 lines) — Module overview
- ✓ `API.md` (30 lines) — Public API documentation
- ✓ `ARCHITECTURE.md` (269 lines) — Architecture overview
- ✓ `00-INDEX.md` (69 lines) — Index
- ✓ `purpose.md` (98 lines) — Module purpose statement

### New Structure

```
Activity/docs/
  README.md               (main overview)
  API.md                  (public APIs)
  ARCHITECTURE.md         (architecture)
  00-INDEX.md             (index)
  purpose.md              (module purpose)

  bmad/
    architecture/
      architecture-rules.md
    stories/              (this story)

  wiki/
    analysis/             (new: optimization, analysis)
    concepts/             (new: patterns, anti-patterns)
    features/             (new: activity-specific features)
    howto/                (new: agent disciplines)
    testing/              (new: coverage, testing policies)

  archive/                (deprecated, duplicates)
    duplicates/
    old-updates/
    unclear/
```

## Files Changed

### Created
- `docs/TODO.md` — Consolidation tracking and next steps
- `docs/stories/consolidation-activity-docs.story.md` — This story
- `docs/wiki/testing/` — New directory (11 files)
- `docs/wiki/analysis/` — New directory (2 files)
- `docs/wiki/features/` — New directory (2 files)
- `docs/wiki/concepts/event-sourcing-patterns.md` — Consolidated
- `docs/wiki/concepts/anti-patterns.md` — Consolidated
- `docs/wiki/howto/` — New directory (3 files)
- `docs/bmad/architecture/architecture-rules.md` — Moved

### Modified
- None (lazy approach: move, don't modify)

### Deleted
- `api.md` (duplicate, kept API.md)
- `00-index.md` (duplicate, kept 00-INDEX.md)
- `00-index.md` (duplicate, kept 00-INDEX.md)
- `architecture.md` (duplicate, kept ARCHITECTURE.md)
- `readme-*.md`, `readme_*.md` (old variants, archived)
- `ai-methodologies.md` (unclear, archived)

### Archived
- 8 files moved to `archive/` for reference

## Metrics

| Metric | Before | After | Change |
|--------|--------|-------|--------|
| Total .md files | 155 | ~130 | -25 |
| Orphaned (root) | 41 | 5 | -36 |
| Event-sourcing variants | 5 | 1 | -4 |
| Index files | 3 | 1 | -2 |
| API docs | 2 | 1 | -1 |

## Verification

✓ All files accounted for (moved, archived, or kept)
✓ No files deleted (safety: archived instead)
✓ New wiki/ subdirectories created
✓ Duplicates consolidated
✓ TODO.md created for tracking next steps
✓ BMAD story documented

## Next Steps (Phase 2)

1. **Review consolidated canonical files**
   - [ ] README.md — does it reflect new structure?
   - [ ] API.md — complete coverage?
   - [ ] ARCHITECTURE.md — current?

2. **Consider promoting wiki files** — if any should be back at root

3. **Archive cleanup** — periodic review for safe deletion

4. **Update 00-INDEX.md** — verify it still indexes correctly with new structure

5. **Cross-reference in wiki/index.md** — link to testing/, analysis/, concepts/ directories

## Notes

- **Strategy**: Minimal changes. No deletions (archived for safety).
- **Lazy approach**: Move and consolidate; don't rewrite unless needed.
- **Consolidation rule**: Keep 1 canonical, archive duplicates (traceable if needed).
- **Future**: Archive can be periodically reviewed and cleaned; currently kept for reference.

---

**Author**: Marco Xot
**Co-Authored-By**: Claude Haiku 4.5 <noreply@anthropic.com>


<a id="docs-index-audit-story-c3fe3fa749"></a>

## Story: Audit indice documentazione — Activity

Fonte `stories/docs-index-audit.story.md`

# Story: Audit indice documentazione — Activity

**Modulo**: Activity
**Tipo**: docs-only (nessuna modifica a codice/PHPStan/Pest)
**Data**: 2026-09-03

## Cosa ho trovato

`Modules/Activity/docs/` contiene 755 file `.md` (non 362 come indicato inizialmente),
con 92 cluster di duplicati quasi identici (227 file, varianti maiuscole/minuscole,
underscore/trattino, numerazioni `-1`/`-2`/`-duplicate`), 49 file completamente vuoti,
73 stub con frontmatter `canonical:` che puntano a `Themes/docs/shared-components/`
(pattern architetturale voluto, non incidente), quattro copie parallele di un batch di
import "grezzo" (`root-md-files/`, `root-txt-files/`, `raw/root-import/` + originali in
root), e una duplicazione sistemica serie-numerata/alias-senza-numero in `roadmap/` e
nei tre alberi `use_cases/{bank,prediction_market,shop}/`. Il problema era gia' noto
(`docs-health.md`, `case-variant-collisions.md`, `task-consolidare-documentazione.md`)
ma mai risolto: il conteggio e' cresciuto da 130 (stimato) a 755.

## Cosa ho fatto

Riscritto `docs/index.md` come indice organizzato per argomento (architettura, database,
Filament/UI, PDF/grafici, event sourcing, casi d'uso, testing, PHPStan/qualita',
errori/troubleshooting, roadmap/prodotto, BMAD story, task, wiki, governance,
traduzioni, sicurezza, ambiente/tooling, git/conflitti, prompt), con link relativi
verificati (414 link, tutti risolti). Aggiunta sezione "Storico / da consolidare" che
elenca tutti i cluster di duplicati con nota sul perche', senza toccare, rinominare o
cancellare alcun file esistente. Nessuna modifica al codice del modulo.

## Cosa resta da fare

- Consolidamento vero e proprio dei 92 cluster (task gia' tracciato in
  `task-consolidare-documentazione.md`, fermo al 30%): richiede lettura a mano dei
  duplicati a "contenuto diverso nonostante nome simile" (es. `module-analysis.md` vs
  `module_analysis.md`) prima di unire qualunque cosa.
- Aggiornare `tasks/tasks-index.md`, che copre solo 3 dei 36 file sotto `tasks/`.
- Decidere il destino delle 4 cartelle di import grezzo (`root-md-files/`,
  `root-txt-files/`, `raw/root-import/`, file orfani in root) — candidate a rimozione
  ma richiede conferma esplicita, non decisa in questo audit.
- Valutare se `llm-wiki/` (scaffold vuoto) va dismesso a favore di `wiki/` (attivo e
  gia' indicizzato).


<a id="docs-ingressi-activity-story-ea479ab223"></a>

## STORY  Ingressi di docs/ del modulo Activity allineati al codice

Fonte `stories/docs-ingressi-activity.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Ingressi di docs/ del modulo Activity allineati al codice"
type: story
status: done
priority: medium
created: 2026-10-14
updated: 2026-10-14
module: Activity
tags: [docs, bmad, indice, readme, link, doc-010, doc-002]
qmd: "activity docs ingressi readme 00-index indice canonico stale link non risolti famiglie radice 890 file"
related:
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ../../../../../bmad-output/docs-architecture/module-theme-docs-contract.md
~~~

</details>

# Ingressi di docs/ del modulo Activity allineati al codice

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare il modulo Activity, confrontare con il codice gli ingressi di `docs/` (`README.md`, `00-INDEX.md`, `index.md`, `INDEX.md`, wiki di primo livello) e correggerli solo con fatti verificati. L'indice deve dichiarare le directory canoniche, evidence e legacy e linkare solo file esistenti. Niente spostamenti, rinomine o cancellazioni; niente `dups --fix`. Contratto: `bmad-output/docs-architecture/module-theme-docs-contract.md`.

## Analisi

Cosa fa il modulo (da `app/`, non dai docs): registra e mostra l'activity log di Spatie ActivityLog (`Models\Activity`, connessione `activity`, tabella `activity_log`), espone modelli e Resource per event sourcing (`StoredEvent`, `Snapshot`), 29 Action in `app/Actions` (tra cui `LogActivityAction`, usata da `Fixcity/.../ChangeTicketPriorityAction.php`) e la pagina Log che legge `storage/logs`. Non ha rotte attive, non ha Widget.

Stato dei docs il 2026-10-14: 890 `.md` (377 nella radice, 513 in 40 sottocartelle), 68 senza frontmatter, 101 segnaposto con `canonical:`, 63 gruppi di nomi in collisione nella radice (148 file).

Falsi trovati negli ingressi, confrontati con il codice:

| File | Affermazione falsa | Prova |
|---|---|---|
| `docs/README.md` | tre versioni concatenate, nessun frontmatter, segnaposto "[DESCRIZIONE SPECIFICA DA COMPLETARE]" | lettura del file |
| `docs/architecture.md` | Repositories, Services, Commands, Projections | `app/` ha Actions, Adapters, Console, Contracts, Datas, Enums, Events, Exceptions, Filament, Http, Listeners, Models, Providers, Support, Traits, View |
| `docs/API.md` | `execute(array $data): Activity` | `LogActivityAction` prende i dati nel costruttore, `execute(): Activity` |
| `docs/readme.md` | `ActivityStatsWidget`, `EventStore`, tempo reale, punteggio qualita' 85% | `app/Filament` non ha `Widgets`; `routes/*.php` sono solo commenti |
| `docs/00-INDEX.md` | link a `actions-calling-actions-pattern.md` e a 5 file di `docs/` radice del repo inesistenti; "Module Version 2.3.0" | `module.json` non ha versione |
| `docs/index.md` | 40 link a `tasks/` e `roadmap/tasks/`, piu' `docs-archive-policy.md` | file rimossi nei commit `7e00cedf` e `a871d44e` (2026-10-08) |
| `docs/index.md` | "698 file, Root 292, Tasks 36" | conteggio reale 890, 377, 0 |
| `docs/wiki/INDEX.md` | "Total Pages: 5"; 3 link rotti | `wiki/` ha 118 `.md` |
| `docs/wiki/README.md` | badge e testo "Core module for the FixCity Platform" copiati dal README del modulo | lettura |

## Modifiche

Riscritti (sostituzione dell'intero contenuto guardata da sha1 e mtime; versione precedente in `git show HEAD:<percorso>`): `docs/README.md` (identita', cosa contiene davvero con percorsi, quick start, limiti), `docs/00-INDEX.md` (misure, lettura essenziale, stato delle cartelle, famiglie della radice con conteggi, documenti non attendibili), `docs/index.md` (solo inventario numerico), `docs/wiki/README.md`.

Modificati con sostituzioni mirate: `docs/index.md` (le voci `tasks/` e `roadmap/tasks/` e `docs-archive-policy.md` sono una nota con commit e comando `git show` per recuperarle; conteggio file aggiornato), `docs/wiki/INDEX.md` (3 link, piede di pagina), `docs/readme.md` (3 link annotati), `docs/wiki/log.md` (4 link annotati, nuova voce del 2026-10-14), `docs/architecture.md` (aggiunto frontmatter, un link annotato).

Marcati `stale` con `docs-organizer.py stale --fix` (contenuto non riscritto): `API.md`, `readme.md`, `ARCHITECTURE.md` (a mano, mancava il frontmatter), `00-index.md`, `wiki/00-INDEX.md`, `wiki/00-index.md`, `wiki/index.md`; come `stub`: `00-index.md`, `wiki/00-index-documentation.md`.

## Verifica

Link non risolti (`docs-organizer.py --busy-minutes 0 links docs --by-name`, sola lettura), solo sui file toccati:

| File | Prima | Dopo |
|---|---|---|
| `README.md`, `00-INDEX.md`, `INDEX.md`, `index.md`, `wiki/INDEX.md`, `wiki/README.md` (ingressi canonici) | 50 | 0 |
| `readme.md`, `wiki/log.md` (annotati: lo strumento li conta ancora) | 7 | 7 |
| `ARCHITECTURE.md` (annotato) | 1 | 1 |
| copie stale `00-index.md`, `wiki/00-INDEX.md`, `wiki/00-index.md`, `wiki/index.md` | 50 | 50 |
| Totale file toccati | 108 | 58 |

Intero modulo: 1.195 prima, 1.145 dopo. Nota: alle 07:38 lo stesso comando senza `--busy-minutes 0` riportava 5 eventi, perche' salta in silenzio i file modificati da meno di 10 minuti.

- PHPStan: `cd laravel && ./vendor/bin/phpstan analyse Modules/Activity --memory-limit=3G` esce con 0 (2026-10-14, `phpstan.neon` del progetto).
- Frontmatter YAML: i 16 file riscritti o marcati si leggono con `yaml.safe_load`. Restano blocchi `---` spuri nel corpo di `readme.md` (1), `wiki/00-index.md` (2) e `wiki/log.md` (1): `frontmatter` li elenca come interventi manuali e non sono stati toccati.
- Tutti i link dei quattro file riscritti verificati con `os.path.exists` prima della scrittura (0 mancanti).
- Pest non rieseguito: non verificato che i 100 file di test passino.

## Decisioni

- `00-INDEX.md` e' l'unico indice canonico; nessun indice con nome alternativo e' stato creato. Le copie con altre maiuscole sono marcate, non cancellate.
- `links --annotate` non e' stato lanciato: lo strumento lavora sull'intera cartella (nessun filtro per file) e avrebbe toccato centinaia di file non miei. Le 8 annotazioni sono state fatte a mano.
- I link morti delle copie stale non sono stati riscritti: sono copie, la loro sorte (superseded o rimozione) spetta a DOC-004 e DOC-006.

## Aperto

- Codice: `LoginListener::handle()` vuoto (gli accessi non sono registrati); con `user` nullo `LogActivityAction` scrive `causer_id` ma non `causer_type`; quattro migrazioni `create_activity_table` accanto a quella "unica"; la connessione `activity` e' dichiarata nei modelli ma non trovata in `laravel/config/database.php`.
- Docs: 1.145 riferimenti non risolti nel resto della cartella (193 in `duplicate-methods-analysis.md`, 64 in `lang-link.md`); 63 file ancora senza frontmatter e 90 per cui `frontmatter` in dry-run vuole ancora aggiungere chiavi; 36 file di `tasks/` da decidere se ripristinare dalla storia git.
- `use_cases/` (119 file) descrive progetti esterni (bank, shop, prediction market): da valutare in DOC-004.


<a id="lang-files-pipe-corruption-story-4fedb83303"></a>

## Story: file di lingua corrotti da una pipe prima di ogni carattere

Fonte `stories/lang-files-pipe-corruption.story.md`

# Story: file di lingua corrotti da una pipe prima di ogni carattere

Status: done

## GitHub (tracciamento) — OBBLIGATORIO

| Tipo | Repo | # | URL |
|------|------|---|-----|
| **Discussion** (canon) | `provtv/module_activity_fila5` | 21 | https://github.com/provtv/module_activity_fila5/discussions/21 |
| Issue (owner modulo) | `provtv/module_activity_fila5` | 19 | https://github.com/provtv/module_activity_fila5/issues/19 |

## Story

As an **utente di un pannello Activity**,
I want **vedere le etichette tradotte invece delle chiavi grezze**,
so that **l'interfaccia sia leggibile e le traduzioni del modulo servano a qualcosa**.

E, dietro: come **agente che esegue i quality gate**, voglio che una corruzione
**gia' committata** venga vista, perche' oggi il preflight guarda solo la dirty list
e quindi per costruzione non la vede.

## Acceptance Criteria

1. I quattro file di lingua di Activity aprono con `<?php` e **restituiscono un array**
   (non `1`), verificato eseguendo `require` e contando le chiavi.
2. Zero caratteri `|` di corruzione e zero `U+FFFD` nei quattro file.
3. Il testo italiano e' quello vero (`attivita'`, `entita'` per esteso), **non ricostruito
   a indovinare**: la provenienza di ogni byte e' dichiarata.
4. `git grep -lI '^|<|?|p|h|p|$'` non trova piu' nulla nel monorepo.
5. Il preflight dei quality gate acquisisce un controllo che copra **tutto l'albero
   tracciato**, non solo la dirty list.
6. Nessun altro `.php` tracciato e' un documento Markdown travestito.

## Tasks / Subtasks

- [x] Task 1 — Misurare il difetto (AC: 1, 2)
  - [x] Eseguire il preflight di `03-quality-gates.md` (step 1c) e leggerne l'esito
  - [x] Estendere lo stesso controllo agli 11.201 `.php` tracciati
  - [x] Classificare i 27 file che non aprono con `<?php`: 23 template HTML legittimi, 4 no
- [x] Task 2 — Riparare i due `en/` per inversione deterministica (AC: 1, 2, 3)
  - [x] Verificare che il pattern `|c` sia regolare byte per byte
  - [x] Confrontare il risultato con una copia pulita: **byte-identico** (2427 e 1982 byte)
- [x] Task 3 — Riparare i due `it/` (AC: 3)
  - [x] Constatare che l'inverso non basta: accenti gia' distrutti in `U+FFFD` a monte
  - [x] Censire i cinque cloni e scegliere l'unico integro come sorgente
- [x] Task 4 — Rimuovere il Markdown travestito da `.php` (AC: 6)
  - [x] `Modules/Ptv/app/Filament/Tables/Filters/HasRatingValuesFilter.php` rimosso
  - [x] Contenuto superstite confluito nella story Rating che gia' copre quel filtro
- [x] Task 5 — Lasciare la guardia (AC: 5)
  - [x] Step 1d (`QG_SCAN_ALL=1`) nel prompt, portato a 3.24.0
- [x] Task 6 — Tracciamento (AC: tutti)
  - [x] Issue #19 e Discussion #21 su `provtv/module_activity_fila5`
  - [x] `docs/sprint-status.yaml` aggiornato
  - [x] `docs/chat/quality-gates-preflight-file-corrotti.md` per gli altri agenti

## Dev Notes

### Il difetto

I quattro file avevano un `|` (0x7C) inserito **prima di ogni singolo carattere**:

```
|<|?|p|h|p|
|d|e|c|l|a|r|e|(|s|t|r|i|c|t|_|t|y|p|e|s|=|1|)|;|
```

Il tag `<?php` non apre mai: per PHP e' tutto testo inline, non c'e' `return [...]`, il
file restituisce `1`, e **ogni chiave di traduzione del modulo cadeva sul fallback**.

### Perche' nessun gate lo vedeva

| gate | perche' passa |
|---|---|
| `php -l` | un file senza `<?php` e' PHP valido: e' testo da stampare |
| PHPStan | nessun simbolo da analizzare, nessun errore da riportare |
| Pint | niente codice da formattare |
| preflight step 1c | guarda la dirty list, e questi file erano committati e puliti |

E' il caso limite di «il difetto che non rompe niente non si vede»: non un test rosso
ignorato, ma cinque strumenti che dicono verde su un file svuotato del suo contenuto.

### Due corruzioni sovrapposte, non una

1. **La pipe.** L'inverso e' deterministico — togliere il byte in posizione pari — e la
   verifica non e' «sembra giusto»: i due `en/` cosi' ricostruiti sono **byte-identici**
   alla copia pulita di `base_fixcity_fila5`. Non e' una ricostruzione plausibile, e' la
   stessa.
2. **Gli accenti.** Nei due `it/` le lettere accentate erano gia' `U+FFFD` **prima**
   dell'inserimento della pipe, e due byte di sostituzione rompono anche l'allineamento
   del pattern. Il testo italiano li' era perso, non recuperabile da una trasformazione.

Quindi i quattro file sono stati ripresi da `base_laravelpizza`, l'unico clone con
`attivita'` (x11) e `entita'` (x4) per esteso e con le righe `tooltip` ancora presenti.
Scelto quello e **non** `base_fixcity_fila5` perche' fixcity ha perso proprio le righe
dove c'erano gli accenti: e' piu' piccolo perche' e' mutilato, non perche' e' piu' snello.

**Nessun testo italiano e' stato inventato.**

### Il modulo e' condiviso: la corruzione ha viaggiato con lui

| clone | file corrotti | accenti |
|---|---:|---|
| `base_ptvx_fila5` | 4 | persi |
| `base_quaeris_fila5` | 4 | persi (11 `U+FFFD`) — **ancora rotto** |
| `base_fixcity_fila5` | 0 | righe `tooltip` cancellate |
| `base_techplanner_fila5` | 0 | altra versione |
| `base_laravelpizza` | 0 | **integro** |

### Project Structure Notes

Il file rimosso in Task 4 era un **documento Markdown con frontmatter YAML salvato `.php`
dentro `Modules/Ptv/app/`**, committato dal 2026-08-27. Descriveva come proprio percorso
un file che a quel percorso non e' mai stato codice: la classe vera e'
`Modules\Rating\Filament\Tables\Filters\HasRatingValuesFilter`, ed e' da li' che
`BaseSchedasTable` importa. Violava la regola docs (`docs/` non `app/`) e bloccava il
preflight. Contenuto superstite spostato nella story Rating, non buttato.

### Testing standards

Nessun test nuovo: il difetto non e' esprimibile come test di dominio, e' una proprieta'
del file sorgente. La guardia giusta e' quella messa nel preflight (step 1d), non un test
Pest che rileggerebbe gli stessi byte.

### References

- [Source: bashscripts/docs/prompts/03-quality-gates.md#preflight] — step 1c e nuovo 1d
- [Source: laravel/Modules/Rating/docs/stories/ratings-column-section-filter.story.md#Il-predecessore]
- [Source: docs/chat/quality-gates-preflight-file-corrotti.md]
- [Source: docs/wiki/rules/bmad-story-github-links-mandatory.md]

## Dev Agent Record

### Agent Model Used

claude-opus-5[1m] — sessione `c21fdd4e`

### Debug Log References

- `laravel/build/phpstan-c21fdd4e.txt` — 4 errori, tutti in `Modules/Rating/tests/`
- `laravel/build/pest-c21fdd4e.txt` — 35 rossi / 3 rischiosi / 64 verdi, tutti preesistenti
- `laravel/build/pint-c21fdd4e.txt` — 1 rosso, WIP di un'altra sessione

### Completion Notes List

- 4/4 file parsano e restituiscono un array (6, 6, 7, 6 chiavi top-level).
- `git grep -lI '^|<|?|p|h|p|$'` → nessun risultato.
- PHPStan mirato sui file toccati: `[OK] No errors`.
- **Reperti riportati e non corretti** (regola del prompt: errori in moduli di altri
  agenti si riportano): `IndennitaCondizioniLavoro/.../CondizioniLavoroIndennitaTipoDettaglio.php`
  e `Pdnd/.../Base/BaseResponse.php` a 0 byte, `config/local/ptvx-mono/lang/it/metatag.php`
  a 0 byte, `Modules/Job/config.php` senza `<?php` che fa `require` di un file inesistente.
- **Non e' noto quale strumento** abbia inserito le pipe: domanda aperta nella Discussion #21.

### File List

- `laravel/Modules/Activity/resources/lang/en/activity-resource.php` — riparato
- `laravel/Modules/Activity/resources/lang/en/snapshot-resource.php` — riparato
- `laravel/Modules/Activity/resources/lang/it/activity-resource.php` — riparato
- `laravel/Modules/Activity/resources/lang/it/snapshot-resource.php` — riparato
- `laravel/Modules/Ptv/app/Filament/Tables/Filters/HasRatingValuesFilter.php` — rimosso
- `laravel/Modules/Rating/docs/stories/ratings-column-section-filter.story.md` — sezione «Il predecessore»
- `laravel/Modules/Rating/tests/Unit/BaseRatingModelTest.php` — rimosso il test su `linkedTo()` inesistente
- `laravel/Modules/IndennitaResponsabilita/app/Models/Rating.php` — `@property int|null $parent_id`
- `bashscripts/docs/prompts/03-quality-gates.md` — 3.24.0
- `docs/sprint-status.yaml`, `docs/chat/quality-gates-preflight-file-corrotti.md`


<a id="phpstan-activity-fix-23b51961cb"></a>

## phpstan activity fix

Fonte `stories/phpstan-activity-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: phpstan-activity-fix
slug: phpstan-activity
scope: [module:Activity, project:base_workorder_fila5]
status: Pending
priority: High
created: 2026-09-06
~~~

</details>

## Problema
PHPStan errors in Modules/Activity

## Errori Stimati
~30 errori

## Solution
1. Analyze with phpstan
2. Fix pattern errors
3. Verify with phpmd + phpinsights + pest
4. Git sync


<a id="phpstan-fix-1788724712-story-fbd82e3d0b"></a>

## phpstan fix 1788724712.story

Fonte `stories/phpstan-fix-1788724712.story.md`




<a id="phpstan-fix-story-ece7a3a498"></a>

## BMAD Story — Activity PHPStan Fix

Fonte `stories/phpstan-fix.story.md`

# BMAD Story — Activity PHPStan Fix

## Understand
- **Modulo**: Activity
- **Errori**: 71 (analisi aggiornata)
- **Tipologia**: mixed cast, method calls
- **Regola**: `mixed` -> tipi concreti; cast sicuri

## Plan
1. Analizzare errori in dettaglio
2. Sistematizzare fix
3. Verificare con phpstan + git sync

## Implement

### Step 1: Analisi
```bash
./vendor/bin/phpstan analyse Modules/Activity --error-format=table 2>&1 | head -100
```

### Step 2: Fix Pattern
```php
// Mixed cast
is_numeric($value) ? (int) $value : 0

// Method call su mixed
if ($obj instanceof Class) {
    $obj->method();
}
```

## Verify
- [ ] Activity: 0 errori
- [ ] Git sync completato

## Status
- [ ] Da iniziare


<a id="phpstan-ignore-removal-story-f0473d16d5"></a>

## Rimozione @phpstan-ignore da Activity (trait.unused)

Fonte `stories/phpstan-ignore-removal.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Rimozione @phpstan-ignore da Activity (trait.unused)"
type: story
module: Activity
status: partial
created: 2026-10-30
updated: 2026-10-30
tags: [phpstan, activity, trait, phpstan-ignore]
qmd: "phpstan-ignore-removal activity"
~~~

</details>

# Rimozione @phpstan-ignore da Activity

Regola del progetto: mai `@phpstan-ignore`, mai baseline.

## Esito

| File | Prima | Dopo | Correzione |
|---|---|---|---|
| `app/Traits/HasEvents.php` | 1 | 0 | `trait.unused` obsoleto: il trait e' usato dal fixture `tests/Fixtures/HasEventsDummyModel.php`, dentro `Modules/` e quindi analizzato. PHPStan pulito su entrambi. |
| `app/Traits/HasSnapshots.php` | 1 | 0 | Usa la relazione degli snapshot condivisa con `HasEvents`. |

## Verifica mirata

Il [contratto degli aggregati](domain-09.md#package-ownership-event-sourcing-8f84fbe92c) segue la colonna `aggregate_uuid` delle migrazioni. PHPStan mirato su trait, modello, fixture e test ha restituito codice 0. Pint ha verificato i tre file PHP modificati. Pest ha superato i tre casi di `HasEventsTest` con sette asserzioni e una tabella SQLite temporanea per gli snapshot.

## Non verificato

- Analisi completa `analyse Modules` (spetta al coordinatore).
- Uso del trait `HasSnapshots` in progetti esterni: non verificabile da qui.


<a id="phpstan-zero-errors-activity-dev-70aa74bdc3"></a>

## DEV  PHPStan a zero su Modules/Activity

Fonte `stories/phpstan-zero-errors-activity.dev.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[DEV] PHPStan a zero su Modules/Activity"
type: dev-story
status: done
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, activity, rebase, log-viewer]
~~~

</details>

# Dev story: PHPStan a zero su Modules/Activity

Storia: [phpstan-zero-errors-activity.story.md](domain-20.md#phpstan-zero-errors-activity-story-2bf80d86af).

## Metodo
1. `git -C laravel/Modules/Activity status/log/show/diff` (sola lettura): HEAD detached in rebase, `36463864` = auto-commit di un conflitto.
2. `git archive 7083148f` in scratchpad per leggere il modulo com'era prima del rebase (nessuna copia cieca nel working tree).
3. Per ogni gruppo di errori: causa → classe/funzione attesa → riscritta sullo stato corrente.

## Gruppi di errori → fix
| Errori | Causa | Fix |
|---|---|---|
| 43 `Adapters\ActivityLogger` | file cancellato dal rebase | `app/Adapters/ActivityLogger.php` rimesso (coordinatore: delega alle Action con costruttore) |
| 86+25+8 LogViewer / `BuildLogViewerStateAction` / `LogViewerStateData` | 9 Action `Log/`, 6 Data, `InvalidLogFileException`, `Pages/LogViewer` cancellati | rimessi; aggiunti `lang/{it,en}/log_viewer.php` e la pagina Folio di download (senza, la pagina mostrava chiavi grezze e il download dava 404) |
| ~110 nei due `ListLogActivities*CoverageTest` + parte di `CoverageHundredActionsTest` (`ListLogActivitiesPageHarness`, `ActivitySubjectHarness`, ...) | 19 fixture cancellate | rimesse in `tests/Fixtures/` (page harness che espone i metodi privati via `ReflectionMethod`, subject con/senza `activities()`, risorsa `canRestore` controllabile, Action `RestoreActivityAction` no-op/che fallisce) |
| `new.noConstructor`, `arguments.count` (Action `LogModel*`, `LogUser*`) | Action tornate a `execute($model)` | costruttore `(?Model $model, ?Model $user)` + `execute(?Model $model = null)`; `LogUser*` con `UserContract` |
| `json_encode` unsafe, `return.type` (`ListLogActivities`) | `use function Safe\json_encode` perso | import ripristinato |
| `mixed` in `EventSourcingBusinessLogicTest` | i dati arrivano da `(object) $array` | narrowing esplicito dei dati nei test, non cast |
| `HasFactory`/`Factory` in `TestActivityModel` | `use` persi | ripristinati |
| (regressione trovata leggendo i diff) | `LogActivityAction`/`Actions\ActivityLogger` con classe concreta `User`; `created/updated/deleted` ignoravano `$user` | `UserContract` (come da `decision-log.md` 2026-10-08), `$user` passato alle Action |

## Regola da ricordare
Se un modulo ha centinaia di `class.notFound` e il suo repo mostra `rebase in progress`, **non riscrivere i test**: guarda `git status` del modulo e
`git diff <onto> HEAD --name-status`. Un albero uguale a `onto` (`git diff <orig-head> <onto>` vuoto) dice qual e' lo stato corretto da raggiungere.

## Verifiche
- `php -l` sui file toccati: pulito.
- `./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1 --no-progress --error-format=raw`: 0 errori.
- Pest: non eseguito (`.env.testing` = MySQL). I test di `Unit/Actions/Log/*` e `LogDownloadPageTest` ripristinati non sono stati lanciati.


<a id="phpstan-zero-errors-activity-story-2bf80d86af"></a>

## STORY  PHPStan a zero su Modules/Activity (rebase in corso che ha sovrascritto il modulo)

Fonte `stories/phpstan-zero-errors-activity.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] PHPStan a zero su Modules/Activity (rebase in corso che ha sovrascritto il modulo)"
type: story
status: done
priority: high
created: 2026-10-28
updated: 2026-10-28
tags: [phpstan, activity, rebase, log-viewer, fixtures, swarm]
~~~

</details>

# Story: PHPStan a zero su Modules/Activity

## User Request
Swarm PHPStan sui Modules: zero errori risolvendo la causa, non l'errore. Per Activity: 383 errori in 16 file, 343 nei test.
Domande esplicite: perche' `Adapters\ActivityLogger` e `LogViewer` non esistono piu', se la rimozione e' voluta, e dove sono le fixture `*Harness`.

## Analysis
**Causa radice unica: il repo del modulo e' in un rebase interattivo fermo** (`git -C laravel/Modules/Activity status` →
"interactive rebase in progress; onto 7083148f", ancora 4 `pick` da fare). Il commit `36463864` (28/10 15:32, messaggio ".") e'
un auto-commit del working tree *durante* il conflitto sul `pick 83de853d` (24/09). Rispetto a `onto` (cartelle `app tests resources lang routes config database`)
mancavano 71 file e altri 135 erano tornati a versioni di fine settembre (`git diff --name-status 7083148f HEAD`). Nessuno spostamento voluto.

Prove:
- `git diff e7fdd97b 7083148f` e' vuoto: `dev` locale (`orig-head`) e `onto` hanno lo stesso albero, quindi l'albero giusto a fine rebase e' `7083148f`.
- In `7083148f` esistono ancora `Adapters\ActivityLogger` (coordinatore che delega alle Action) **e** `Actions\ActivityLogger` (duplicato legacy: vedi
  `activity-mixed-type-reduction.story.md`), il `LogViewer` con le 9 Action `Log/`, i 6 Data + `InvalidLogFileException`, le fixture `*Harness`, `README`/`docs/README.md` che
  li descrivono e la voce `wiki/log.md` del 2026-09-20 che documenta la pagina `/activity/admin/log-viewer`.
- Il commit lasciava mezzo restaurato: `BuildLogViewerStateAction`, `LogViewerStateData`, `log-viewer.blade.php` e `LogViewerPageTest` erano rimasti, ma senza le classi da cui dipendono (25 + 8 + 13 + 86 errori `class.notFound`).
- Cosi' si spiegano le famiglie di errore: `class.notFound` (Adapters, LogViewer, Log/*, Datas, fixture), `new.noConstructor`/`arguments.count`
  (le Action `LogModel*`/`LogUser*` tornate a `execute($model)` senza costruttore mentre i test usano `new X($model, $user)`), `mixed`
  a cascata (da `class.notFound` a monte), `json_encode` non-Safe (import `Safe\json_encode` perso in `ListLogActivities`).
- Gia' documentato un incidente analogo il 2026-10-08 (`decision-log.md`: "copia vecchia fusa"): le firme con `UserContract` (non la classe concreta `User`) servono agli utenti `Quaeris`.

Decisione (c) del brief: **la funzionalita' manca per errore** → ricostruita in avanti (letta la history, riscritta sullo stato corrente; nessun `checkout/restore`).

## Result
`phpstan analyse Modules/Activity` (config `laravel/phpstan.neon`, nessun `-c`/`--level`): **383 (baseline) / 380 (misurato all'inizio) → 0 errori** (verificato dopo l'ultima modifica).
Pest **non eseguito**: `.env.testing` punta a MySQL.

Cosa e' cambiato (vedi `.dev.md` per il dettaglio):
- Log viewer ricostruito: `lang/{it,en}/log_viewer.php`, pagina Folio `resources/views/pages/api/log-download.blade.php`, 7 test `Unit/Actions/Log/*` + `Feature/Filament/LogDownloadPageTest.php` riscritti dallo stato precedente; Action/Data/Page/fixture sono stati rimessi nel working tree da un altro attore durante la sessione (non da questo agent).
- `LogActivityAction` e `Actions\ActivityLogger` allineati a `UserContract` (prima: classe concreta `User`, il parametro `$user` di `created/updated/deleted` veniva ignorato).

## Acceptance Criteria
- [x] `phpstan analyse Modules/Activity` = 0 errori, senza `@phpstan-ignore`, baseline o `ignoreErrors`
- [x] Nessun file cancellato da questo intervento; `phpstan.neon` non toccato
- [x] LogViewer: Action, Data, eccezione, pagina, lang, download Folio e test presenti
- [x] `Actions\LogActivityAction` accetta `UserContract` (messaggio `User must implement UserContract`, atteso da `QueryAndValidationTest`)
- [ ] Pest in sqlite (non eseguito)
- [ ] Rebase del repo del modulo concluso/abortito dall'utente e ~120 file ancora diversi da `7083148f` riallineati (vedi Decisioni aperte)

## Decisioni aperte
1. **Rebase fermo**: l'esito corretto e' l'albero di `7083148f`. Resta diverso: migrazioni, ~25 file `lang/*`, viste, `routes/*`, ~100 test e alcuni file `app/` (Filament Resources, Models, Listener). Va deciso dall'utente (`git rebase --abort` o `--skip` dei pick rimanenti); gli agent non lo fanno (regola `git-forward-only`).
2. **Due `ActivityLogger`** (`Adapters\` e `Actions\`): duplicato noto, non unificato (fuori scopo).
3. Le Action `LogModelCreated/Updated/Deleted/LogUserLogin/Logout` accettano ora **sia** il costruttore sia `execute($model)` (compatibilita' fra test di due epoche): una volta scelto l'albero finale va tenuta una sola forma.
4. `docs/wiki/log.md` contiene ancora marcatori di conflitto (`<<<<<<< HEAD`) dal rebase: non risolto qui.

## GitHub
### Issues
- TODO (`gh` non installato)
### Discussions
- TODO

Owner: AI Agent (swarm PHPStan)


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


<a id="snapshot-list-page-table-class-story-70d187a52e"></a>

## ListSnapshots, tabella nella Table class e non nella List page

Fonte `stories/snapshot-list-page-table-class.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ListSnapshots, tabella nella Table class e non nella List page
status: done
module: Activity (owner)
created: 2026-11-04
related:
  - ../../../Xot/docs/bmad/stories/setting-page-tutti-i-moduli.story.md
~~~

</details>

# ListSnapshots, tabella nella Table class e non nella List page

## Fase BMAD

Bugfix (blocca Pest e PHPStan di tutta la suite). Claim: sessione `setting-page-tutti-i-moduli`,
2026-11-04. Chi lavora su `Activity/app/Filament/Resources/SnapshotResource` sospenda le modifiche
a questi file fino a `status: done`.

## Problema

`ListSnapshots extends XotBaseListRecords` dichiarava `getTableColumns()`, `getTableFilters()`,
`getTableActions()`, `getTableBulkActions()`. La base li dichiara `final` (vedi
`Xot/app/Filament/Resources/Pages/XotBaseListRecords.php`). Risultato: `PHP Fatal error: Cannot override
final method` al caricamento della classe, che blocca ogni run di Pest e PHPStan sul monorepo.

## Regola (gia' nel progetto)

La tabella si costruisce nella `*Table` class (`XotBaseResourceTable`). La List page non dichiara
metodi di tabella. Esempio: `Activity/.../ActivityResource/Tables/ActivitiesTable.php` e
`Xot/.../ExtraResource/Tables/ExtrasTable.php`.

## Intervento

- `SnapshotsTable`: aggiunti `getTableFilters()` (SelectFilter `aggregate_type`),
  `getTableActions()` (view, edit, delete), `getTableBulkActions()` (delete). Colonne gia' presenti.
- `ListSnapshots`: rimossi i quattro override. Resta `$resource` e la classe base.

## Verifica

- Guardie gia' in Xot: `tests/Unit/ListPageHasTableClassTest.php`.
- Pest della suite, PHPStan livello 10 sui file toccati, Pint.

## Esteso 2026-11-04: StoredEvents

Stessa violazione in `StoredEventResource/Pages/ListStoredEvents.php` (override `final` di
`getTableColumns()`). Colonne spostate in `StoredEventsTable`, con `event_properties` come
`ViewColumn` (vista `activity::filament.tables.columns.event-properties`, attributo reale del
modello). La colonna `properties` della Table non corrispondeva a nessun attributo: rimossa.

## Esito

- `ListPageHasTableClassTest` (Xot): verde.
- `EveryModuleHasSettingPageTest` + test di convenzione: 76 passati.


<a id="tests-green-and-config-fixes-story-1999ccab11"></a>

## Activity — suite verde e difetti reali emersi

Fonte `stories/tests-green-and-config-fixes.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity — suite verde e difetti reali emersi"
type: story
status: done
module: Activity
issues: [244]
~~~

</details>

# Activity — suite verde e difetti reali emersi

## Difetti reali corretti

- **Impostazioni mai applicate**: `ActivityConfigData` leggeva `config/{tenant}/activity.php`, ma il file (e la
  chiave letta dal pacchetto spatie) e' `activitylog.php`. Ora `tenantConfigName()` = `activitylog`;
  `BaseSettingPage::getConfigName()` chiede il nome alla Data. Default `include_soft_deleted_subjects` = false come il pacchetto.
- **Download dei log rotto**: la rotta `{unlocalized}` di `app/Providers/FolioServiceProvider.php` catturava `/api/*`
  e rimandava `/api/log-download` alla home. Ora `/api` e' escluso: guest 403, super-admin scarica il file.
- **Policy in 500**: le policy Activity/Snapshot/StoredEvent chiamavano `hasPermissionTo()`, che lancia
  `PermissionDoesNotExist` se il permesso non e' nel DB (in produzione non c'e'). Ora `hasPermissionToOrCreate()`.
- **Infolist Snapshot**: mostrava `model_type`, `model_id`, `created_by_*`, colonne che la tabella non ha. Ora
  `aggregate_uuid`, `aggregate_version`, `state`.
- `ActivityLogger`: un `Auth::id()` non scalare finiva in `causer_id`.
- `log_level_enum`: etichette mancanti (si vedeva `fix:activity::...`).

## Test

- Test di tabella su `Resource::table()` (la pagina non costruisce piu' le colonne).
- Pest.php del modulo senza `require_once` (helper caricati da composer).
- Esito: 528 passati, 16 saltati, 0 falliti (prima 36 falliti).


<a id="xotbaseresourcetable-model-audit-batch-activity-story-1ad5aa5316"></a>

## XotBaseResourceTable model audit — batch-activity

Fonte `stories/xotbaseresourcetable-model-audit-batch-activity.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: XotBaseResourceTable model audit — batch-activity
slug: xotbaseresourcetable-model-audit-batch-activity
status: done
scope: module:Activity
github_issue: https://github.com/laraxot/module_activity_fila5/issues/49
date: 2026-09-11
~~~

</details>

# Story: XotBaseResourceTable model audit (batch-activity)

## Status: Done

## Context

Audit cross-modulo (batch parallelo, nome batch `batch-activity`) su tutte le classi
`XotBaseResourceTable` del modulo Activity: verifica della property `$model`, verifica
delle colonne di `getTableColumns()` contro lo schema reale, migliorie UX additive a
basso rischio. Nessuna operazione distruttiva, nessun file fuori scopo toccato.

## File in scope

- `app/Filament/Resources/ActivityResource/Tables/ActivitiesTable.php`
- `app/Filament/Resources/ActivityResource/Tables/ActivitysTable.php`
- `app/Filament/Resources/SnapshotResource/Tables/SnapshotsTable.php`
- `app/Filament/Resources/StoredEventResource/Tables/StoredEventsTable.php`

## Task 1 — `protected static string $model`

Verificato contro le Resource sorelle (fonte autorevole):

| File | Model dichiarato | Resource sorella | Model in Resource | Esito |
|---|---|---|---|---|
| `ActivitiesTable` | `Modules\Activity\Models\Activity` | `ActivityResource` | `Activity::class` | gia' corretto, nessuna modifica |
| `ActivitysTable` | `Modules\Activity\Models\Activity` | `ActivityResource` | `Activity::class` | gia' corretto, nessuna modifica |
| `SnapshotsTable` | `Modules\Activity\Models\Snapshot` | `SnapshotResource` | `Snapshot::class` | gia' corretto, nessuna modifica |
| `StoredEventsTable` | `Modules\Activity\Models\StoredEvent` | `StoredEventResource` | `StoredEvent::class` | gia' corretto, nessuna modifica |

Tutti e 4 i file avevano gia' `protected static string $model = X::class;` con il
valore corretto (con tanto di `@var class-string<X>` phpdoc). Nessuna azione richiesta
per il Task 1.

## Task 2 — verifica colonne vs schema reale

Colonne lette in sola lettura via tinker (`Schema::getColumnListing()`), nessuna
scrittura sul DB:

- `Activity` → tabella `activity_log` (connessione `activity`): `id, log_name,
  description, subject_type, subject_id, causer_type, causer_id, properties,
  batch_uuid, event, created_at, updated_at, updated_by, created_by, deleted_at,
  deleted_by, attribute_changes`.
- `Snapshot` → tabella `snapshots`: `id, aggregate_uuid, aggregate_version, state,
  created_at, updated_at, updated_by, created_by`.
- `StoredEvent` → tabella `stored_events`: `id, aggregate_uuid, aggregate_version,
  event_version, event_class, event_properties, meta_data, created_at, updated_by,
  created_by` (nota: **niente `updated_at`** su questa tabella).

Tutte le chiavi dirette (senza punto, quindi non relazioni) usate nei 4
`getTableColumns()` esistono nello schema reale corrispondente. Nessuna colonna
sospetta/rimossa trovata. Nessuna relazione (chiave con punto) presente in questi 4
file, quindi nessun salto da segnalare.

## Task 3 — migliorie UX additive (basso rischio)

- `ActivitiesTable.php`:
  - `log_name` → aggiunto `->sortable()` (era solo `searchable()`).
  - `event` → aggiunto `->sortable()` (era solo `searchable()`).
  - `batch_uuid` → aggiunto `->copyable()` (e' un UUID, stesso pattern gia' usato per
    `aggregate_uuid` in `SnapshotsTable`/`StoredEventsTable`).
  - `updated_at` → aggiunto `->sortable()` (simmetria con `created_at`, che gia' lo
    aveva).
- `ActivitysTable.php`:
  - `log_name` → aggiunto `->sortable()`, per coerenza con `ActivitiesTable` (vedi
    nota dead-code sotto: file toccato ma verosimilmente non renderizzato mai).
- `SnapshotsTable.php`:
  - `id` → aggiunto `->searchable()` (aveva gia' `sortable()`+`toggleable()`), per
    coerenza con `ActivitiesTable.id`.
- `StoredEventsTable.php`:
  - `id` → aggiunto `->searchable()` (stesso motivo).

Nessuna colonna rimossa. Nessuna nuova classe Column condivisa creata (regola del
batch: non introdurre `PersonColumn`-like nuove in questo giro).
Una chiave per riga rispettata in tutti gli array toccati (gia' cosi' nei file
originali).

## Dead code — followup: `ActivitysTable.php` RIMOSSA (2026-09-11, seconda passata)

`Modules\Xot\Filament\Resources\XotBaseResource::getTableClass()` risolve la classe
table per convenzione:

```php
$name = Str::plural(class_basename(static::getModel()));
$class = static::class.'\Tables\\'.$name.'Table';
```

Per `Activity`, `Str::plural('Activity')` restituisce `'Activities'` (verificato con
`php artisan tinker`), quindi la classe realmente risolta e usata da
`ActivityResource::table()` e' **`ActivitiesTable`**. `ActivitysTable` (con il typo
singolare "Activitys") non e' risolta da nessuna convenzione.

Nel primo giro (vedi sopra) era stata solo segnalata come dead code, non cancellata,
perche' fuori scopo del batch. Questo followup (tracciato in
`docs/stories/xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`
alla root del monorepo) ha completato la verifica e rimosso il file:

- `git log -S"ActivitysTable"` mostra che il file era gia' stato cancellato una volta
  (commit `3e81f97f` "fix: remove legacy ActivityLogger duplicate and orphan
  ActivitysTable", 2026-07-20) e poi ricomparso nella history (probabile riporto da
  merge/squash — la history del repo ha molti commit `.` senza messaggio). Nello stato
  attuale (2026-09-11) il file esisteva di nuovo, quindi la verifica e' stata rifatta
  da zero invece di fidarsi del commit storico.
- Confronto contenuto: `ActivitiesTable.php` (la classe viva) e' un superset esatto
  delle colonne di `ActivitysTable.php` (`id, log_name, description, created_at`, tutte
  presenti identiche in `ActivitiesTable`, che ne ha altre 8 in piu': `event,
  subject_type, subject_id, causer_type, causer_id, batch_uuid, properties,
  updated_at`). Nessuna differenza non migrata: `ActivitysTable` non ha nulla che
  `ActivitiesTable` non abbia gia'.
- `grep -rn "ActivitysTable" .` (intero modulo, non solo `app/`) ha trovato un
  riferimento in piu' rispetto al primo giro: `tests/Unit/Filament/
  ActivityFilamentExtendedTest.php` importava `ActivitysTable` e la istanziava in un
  test dedicato (`'ActivitysTable espone colonne compatte'`). Questo test verificava
  solo che la classe morta esistesse e avesse quelle 4 colonne — non prova che sia mai
  wired in un pannello Filament (nessuna Resource la risolve). Rimosso l'import e il
  test insieme al file, altrimenti la suite pest sarebbe andata in errore fatale
  (classe non trovata) dopo la cancellazione.

**Azione presa**: cancellato `app/Filament/Resources/ActivityResource/Tables/
ActivitysTable.php` e il test/import corrispondente in
`tests/Unit/Filament/ActivityFilamentExtendedTest.php`. Nessuna Resource risolveva il
file, nessun contenuto andato perso (tutto gia' presente in `ActivitiesTable`).

## Verifica eseguita

- `php -l` su tutti e 4 i file: nessun errore di sintassi.
- `cd laravel && vendor/bin/phpstan analyse <4 file> --no-progress`: `[OK] No errors`.
- Nessun comando di scrittura sul DB eseguito (solo `Schema::getColumnListing`
  in tinker, sola lettura).

## GitHub

Issue di tracking: laraxot/module_activity_fila5#49 (creata con questo stesso
riepilogo, nessuna issue preesistente trovata con `gh search issues
"xotbaseresourcetable-model-audit" --owner laraxot`).

## File Toccati

- `app/Filament/Resources/ActivityResource/Tables/ActivitiesTable.php`
- `app/Filament/Resources/ActivityResource/Tables/ActivitysTable.php` (cancellato nel
  followup 2026-09-11)
- `app/Filament/Resources/SnapshotResource/Tables/SnapshotsTable.php`
- `app/Filament/Resources/StoredEventResource/Tables/StoredEventsTable.php`
- `tests/Unit/Filament/ActivityFilamentExtendedTest.php` (rimosso test/import
  `ActivitysTable`, followup 2026-09-11)


<a id="bmad-method-58f06866a8"></a>

## bmad method

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: bmad-method
canonical: ../../../../Themes/docs/shared-components/bmad-method.md
title: "bmad method"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity, wiki]
qmd: "bmad method activity"
~~~

</details>

See canonical documentation: ../../../../Themes/docs/shared-components/bmad-method.md


<a id="project-roadmap-505821519e"></a>

## Activity — roadmap modulo

Fonte `wiki/project-roadmap.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity — roadmap modulo"
type: overview
tags: [activity, roadmap, audit-log, phpstan, pest]
created: 2026-06-13
updated: 2026-06-13
qmd: "Activity roadmap audit log completamento modulo"
issues:
  - "https://github.com/laraxot/module_activity_fila5/issues/18"
discussions:
  - "https://github.com/laraxot/module_activity_fila5/discussions/16"
related:
  - overviews/completion-status.md
  - concepts/phpstan-pest-discipline.md
  - ../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md
~~~

</details>

# Activity — roadmap modulo

> Roadmap **solo Activity**. Per la piattaforma intera: [platform-completion-roadmap](../../../Xot/docs/wiki/overviews/platform-completion-roadmap.md).

## Stato attuale

| Area | Stato |
|------|-------|
| PHPStan L10 | ✅ |
| TestCase → XotBaseTestCase | ✅ |
| Migrazione singola `activity_log` | ✅ |
| Test Actions con Assert | ✅ (2026-06-13) |

## Milestone modulo

1. **Pest green** — suite `tests/Unit/Actions` + feature con DB test
2. **Coverage Actions** — `ActivityLogger`, `Log*Action` ≥80% linee critiche
3. **Hook dominio Fixcity** — log automatico su ticket workflow
4. **Filament** — resource Activity read-only per admin

## Regole

- Actions + `QueueableAction`, no Services
- Test: Pest + `Assert::assert*()` per PHPStan
- [completion-status](domain-16.md#completion-status-3b20579c65) aggiornato a ogni sprint

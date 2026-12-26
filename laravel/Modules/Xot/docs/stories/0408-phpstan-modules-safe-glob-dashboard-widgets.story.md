---
updated: 2026-12-16
title: "PHPStan Modules 2 errori: Safe\\glob mixed su DashboardViewsRenderWidgetsTest"
type: story
status: done
date: 2026-12-16
module: Xot
epic: phpstan-modules-zero
decision-makers:
  - cursor-auto
related:
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab
  - ./0228-dashboard-vuote-viste-stub.story.md
qmd: "phpstan modules safe glob dashboard widgets argument.type mixed string narrowing"
---

# PHPStan Modules: narrowing `Safe\\glob` nel test dashboard widget

## Context and Problem Statement

`phpstan analyse Modules` segnalava 2 `argument.type` in
`tests/Unit/DashboardViewsRenderWidgetsTest.php`: `dirname` e `Safe\\file_get_contents`
ricevevano `mixed` dai valori di `Safe\\glob()`, il cui stub dichiara `array` senza
tipo degli elementi. Come si azzera PHPStan Modules senza ignore/baseline e senza
rimuovere il gate che protegge le dashboard stub?

## Decision Drivers

- Standing order: PHPStan Modules a zero, nessun `@phpstan-ignore` / baseline / cast
- `Safe\\glob` restituisce valori tipizzati come `mixed` → narrowing obbligatorio
- Pattern già canonico in `MigrationsDeclareTheirModelTest` e sibling Filament tests
- Un peer scratchpad aveva rimosso `is_string` e reintroduceva la regressione

## Considered Options

- Rimuovere il test o escluderlo da PHPStan
- `@phpstan-ignore` / `@var` inline per silenziare
- `is_string` + `continue` nel `foreach`
- `array_values(array_filter(glob(...) ?: [], 'is_string'))` (pattern Migrations)

## Decision Outcome

Chosen option: "`array_filter(..., 'is_string')` prima del foreach", because riusa il
pattern già documentato nel modulo, restringe davvero il tipo e evita annotazioni
ingannevoli.

### Consequences

- Good, because PHPStan vede `string` su path senza suppress
- Good, because allineato a `MigrationsDeclareTheirModelTest`
- Bad, because due agenti sullo stesso file senza lock potevano togliere il guard
- Neutral, because il comportamento del test non cambia

### Confirmation

- `phpstan analyse Modules` → `[OK] No errors` (json file_errors=0)
- `./vendor/bin/pest Modules/Xot/tests/Unit/DashboardViewsRenderWidgetsTest.php`
- Pint sul file toccato

## Acceptance Criteria

- [x] Nessun `argument.type` su `DashboardViewsRenderWidgetsTest`
- [x] PHPStan `analyse Modules` exit 0 / json errors=0 file_errors=0
- [x] Pest mirato verde via `pest-scratch-db.sh` (1 passed, 1 assertion)
- [x] Sprint key `Xot/phpstan-modules-safe-glob-dashboard` in `docs/sprint-status.yaml`
- [x] Nessun ignore/baseline introdotto
- [x] Stub dashboard vuoto Ptv (e recidivi) eliminati — story 0228

## Esito

PHPStan Modules: errors=0 file_errors=0 EXIT 0 (flock `storage/phpstan-runs/gate.lock`).
Pest: 1 passed (1 assertions) via `bashscripts/tools/pest-scratch-db.sh` + `TEST_DB_ALLOWED_HOSTS` sullo host scratch.
Causa tipizzazione: `Safe\glob` → `array_filter(..., 'is_string')` (pattern Migrations).
Causa funzionale: `ptv::filament.pages.dashboard` stub senza `$this->content` con `getWidgets()` non vuoto → file eliminato (0228).
Harness: `pest-scratch-db.sh` esporta `TEST_DB_ALLOWED_HOSTS` per DB_HOST dello scratch.
Sprint: `Xot/phpstan-modules-safe-glob-dashboard` → done

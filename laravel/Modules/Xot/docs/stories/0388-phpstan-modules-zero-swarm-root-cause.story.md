---
updated: 2026-12-16
title: "PHPStan Modules a zero: swarm root-cause (post-marker)"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ./0382-phpstan-modules-safe-glob-dashboard-widgets.story.md
  - ./0386-git-collision-markers-swarm-random.story.md
  - ../adr/0014-mixed-ultima-spiaggia.md
  - ../../../../../docs/adr/0008-conflict-markers-never-reach-a-commit.md
qmd: "phpstan modules zero swarm root cause tmpDir isolato heavy-slot no baseline pest"
---

# PHPStan Modules a zero: swarm root-cause

## Context and Problem Statement

Dopo la bonifica marker (0386), il gate `phpstan analyse Modules` deve tornare a
**0 errori** a livello max senza baseline/ignore. Come si ottengono errori
affidabili sotto thrashing multi-agente su `/tmp/phpstan` e si correggono alla
causa originaria?

## Decision Drivers

- Level max; niente baseline, ignore, esclusioni, `@phpstan-ignore` ingannevoli
- `mixed` solo ultima spiaggia (ADR Xot 0014)
- Swarm su moduli disgiunti + lock; ordine random
- tmpDir isolato + `heavy-slot` (no race su resultCache)
- Pest gate obbligatorio sullo scope toccato

## Considered Options

- Analisi su `/tmp/phpstan` condiviso (scartato: cache discard / incomplete)
- Neon agent con `tmpDir` dedicato + heavy-slot + swarm per modulo
- Solo PHPStan per-modulo senza gate Modules completo

## Decision Outcome

Chosen option: "tmpDir isolato + heavy-slot + swarm root-cause per owner", because
produce un JSON completo e fix scalabili senza nascondere errori.

### Consequences

- Good, because gate Modules verificabile e riproducibile
- Bad, because heavy-slot serializza le analisi complete
- Neutral, because Pest resta mirato ai moduli toccati

### Confirmation

- `phpstan analyse Modules` (tmpDir isolato) → totals errors=0 file_errors=0 + banner OK
- Pest mirato verde (o skip documentato host `.15`)
- Sprint `Xot/phpstan-modules-zero-swarm-0387` aggiornato

## Acceptance Criteria

- [x] PHPStan Modules: 0 errori (misura completa, non incomplete)
- [x] Nessuna baseline/ignore/esclusione nuova
- [x] Fix alla root cause (contratti, generics, Actions Get*, tipi)
- [x] Pest sullo scope toccato eseguito
- [x] Story + sprint + second brain aggiornati

## Esito

2026-12-16e:

- Misura completa (tmpDir isolato + `heavy-slot`): prima **18** file_errors User
  (`roleNamesForEmail`), poi **1–2** su migration `team_user` / config SSO.
- Root cause cluster:
  1. `SsoProvider::roleNamesForEmail(): list<string>` SSoT (#121) + trait in testa.
  2. `socialite.default_role` assente e namespace vuoto: merge in
     `UserServiceProvider::registerSocialiteConfig()` (non nel Socialite deferrable).
  3. `XotBaseMigration::isIntegerColumn()` include `int` (non solo bigint) → no DROP PK spurio.
- Gate: `phpstan analyse Modules` → **errors=0 file_errors=0**, EXIT 0.
- Pest scratch: `SsoProviderDomainAndRolesTest` + `SsoDefaultRoleConfigTest` →
  **18 passed (34 assertions)**.
- Sprint: `Xot/phpstan-modules-zero-swarm-0388` → done.

### Re-verify 2026-12-16f

- tmpDir isolato: totals `errors=0 file_errors=0`.
- `phpstan analyse Modules` (heavy-slot, neon progetto): **`[OK] No errors`**.
- Pest: NoConflictMarkers×2 + SsoDefaultRoleConfig×3 → **5 passed (12)**.
- Pint `--dirty`: passed. Nessun nuovo fix richiesto.

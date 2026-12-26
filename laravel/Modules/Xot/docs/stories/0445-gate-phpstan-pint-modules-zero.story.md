---
updated: 2026-12-16
title: "Gate Modules: PHPStan 0 sul neon ufficiale, Pint 28 file, rischio cross-progetto in BaseUser"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
related:
  - ./0414-phpstan-modules-zero-safe-traits.md
  - ../../../../../bashscripts/docs/prompts/quality-gates.md
qmd: "story Xot 0445 gate phpstan analyse Modules zero neon ufficiale tmpDir svuotato internal error NotAnalysedTraitRule file rimosso pint 28 file single_line_empty_body classi anonime // ... BaseUser restaurant::admin SecurityCriticalPathsTest"
---

# Gate Modules: PHPStan, Pint, revisione

## Context and Problem Statement

Marco: `phpstan analyse Modules` a zero alla radice, poi Pint, test e revisione critica. Primo run (9 errori in 3 test
architetturali nuovi) già chiuso dalle sessioni Xot 0413/0414/0415 mentre misuravo.

## Decision Drivers

* Il gate vale solo sul neon di default con cache pulita (prompt `quality-gates.md`).
* Non toccare WIP altrui (file con mtime < 120 s o con lock).

## Considered Options

* Rifare i fix già in corso altrove. Scartata.
* Misura ufficiale + chiusura dei gate rimasti (Pint) + revisione dei test toccati. **Scelta.**

## Decision Outcome

- PHPStan: primo run interrotto da `Internal error: File …ResolvesPassportTokenUserRelation.php does not exist`
  (trait rimosso da 0414 a run in corso: conteggio nullo). Rilancio sul neon ufficiale, `/tmp/phpstan` svuotata con 0
  processi attivi: **`[OK] No errors`**, rc 0 (`laravel/storage/phpstan-runs/modules-official.txt`).
- Pint `--test Modules`: 28 file (braces/corpi vuoti, `single_quote`, righe vuote), tutti liberi e fermi da > 1,5 h.
  Applicato Pint + `// ...` nelle 21 classi anonime vuote (ADR Xot 0074). Nessun `php_unit_method_casing`.
  Diff ignorando gli spazi: solo struttura delle graffe. Commit in 10 moduli + root `6951a4715e`.
- Prompt migliorato: `quality-gates.md` documenta il caso «file rimosso a run in corso».

### Consequences

* **Decisione per Marco:** `User/app/Models/BaseUser.php:296` (commit `d4ac1d5`, sync dal progetto ristorante)
  concede `canAccessPanel` a admin/super-admin sul pannello `restaurant::admin`. In PTVX è inerte (pannello
  inesistente) ma viola `SecurityCriticalPathsTest` («no foreign restaurant panel bypass»). Il modulo User è condiviso:
  toglierlo qui lo rompe nel progetto ristorante al prossimo sync. Proposta: regola nel progetto che la usa (override o
  config `user.panel_role_shortcuts`), non nel `BaseUser` condiviso.

### Confirmation

- PHPStan Modules (neon ufficiale): `[OK] No errors`. Pint sui 28 file: passed. PHPStan sui 28 file: OK.
- Pest dei 22 test toccati su DB scratch (`pest-scratch-db.sh`): 141 passed, 15 failed, 4 skipped, 2 todo. Fallimenti
  non legati alla formattazione: 7 Ptv `SQLiteDatabaseDoesNotExist` (connessione sqlite nello scratch), Xot rate
  limit IP, Rating `BindingResolution`, Tenant `updated_at`, UI 4 (risoluzione URL blocchi), User 1 = il bypass sopra.

## Secondo giro

- Primo run: `Application bootstrap failed` (`unexpected token "<<"`) da una Resource Progressioni durante un sync
  altrui; ricontrollato subito: nessun marker, lint pulito (stato transitorio). Rilancio sul neon ufficiale con cache
  svuotata: **0 errori**, rc 0.
- Pint `--test Modules`: **passed, 0 file**.
- Markdown con data nel nome: 6 → 0 (`docs-consolidation-2026-12.md` → `docs-consolidation.md` in Notify/User/Xot,
  ADR Xot 0045 aggiornato; story Ptv `0110-ripresa-compila1-pesi`, numero invariato; due analisi locali gitignored in
  `docs/wiki/analysis/`). Commit root `fdca4387a3`.
- Resta: `StoryFilenamesAreNumberedTest` rosso per numeri di story duplicati (Ptv 0119 e 0125, Notify), preesistente.

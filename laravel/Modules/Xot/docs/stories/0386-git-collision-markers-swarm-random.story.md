---
title: "Collisioni git / conflict marker: swarm random a zero"
type: story
status: done
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
module: Xot
epic: git-hygiene
related:
  - ../../../../../docs/adr/0008-conflict-markers-never-reach-a-commit.md
  - ../../../../../bashscripts/tools/resolve-merge-markers.sh
  - ../../../../../bashscripts/ai/wiki/memories/git-merge-markers.md
qmd: "git conflict markers swarm random parallel bmad zero markers php md"
issues:
  - https://github.com/provtv/base_ptv_fila5/issues/252
discussions:
  - https://github.com/provtv/base_ptv_fila5/discussions/246
---

# Collisioni git: azzerare i marker in swarm random

## Context and Problem Statement

Inventario iniziale 2026-12-16: **355 file** con `^<<<<<<<` nel worktree
(162 PHP, 178 md, 15 other). Dopo bonifiche concorrenti, riesame alle 10:38:
**4 file** residui (`.github/workflows/no-git-lfs.yml`, `.gitignore` di
Activity/Tenant/User). Nessun `UU` in index; due processi
`merge_remote_repo_2.sh laraxot` e un merge appeso su `Modules/Lang` possono
reintrodurre marker. Come si torna a **zero marker** senza submodule, senza
script `--apply` e senza rompere PHP/Filament?

## Decision Drivers

- ADR 0008: marker non devono arrivare in commit
- `bashscripts/ai/AGENTS.md`: conflitti **a mano**, capendo entrambi i lati; mai resolver/`--ours`/`--theirs`
- Swarm parallelo su path **disgiunti**, ordine **random**, lock per path
- Lang escluso: merge PID 597141 in attesa editor su `.git/MERGE_MSG`
- Docs md: unione semantica, non lato cieco (ADR story)

## Considered Options

- `resolve-merge-markers.sh --apply` su tutto (scartato: regola progetto)
- Swarm per path disgiunti, riscrittura manuale completa
- Ignorare i 4 residui (scartato: ADR 0008)

## Decision Outcome

Chosen option: "swarm random su path disgiunti + riscrittura manuale", perché
i residui sono 4 e la correzione a valle deve capire il senso di entrambi i
lati. `.github/workflows/no-git-lfs.yml` e `Tenant/.gitignore` sono liberi;
`Activity/.gitignore` e `User/.gitignore` hanno lock altrui e vanno solo
segnalati/riverificati. Lang resta fuori scope finché il merge è appeso.

### Consequences

- Good, because zero marker osservabile con `rg '^<<<<<<<'`
- Bad, because parallelo richiede lock rigorosi
- Neutral, because Pest mirato solo dove PHP comportamentale cambia

### Confirmation

- `rg -l '^<<<<<<<' --glob '!**/.git/**'` → 0
- PHPStan mirato sui moduli PHP toccati se tempo
- Sprint key aggiornata

## Acceptance Criteria

- [x] Zero file con `^<<<<<<<` nel worktree (escl. `.git`)
- [x] Nessun parse error PHP introdotto
- [x] Story + sprint `Xot/git-collision-markers-swarm`
- [x] Nessun file con lock altrui toccato (lane disgiunte)

## Esito

2026-12-16d: **340→0** `<<<<<<<`/`>>>>>>>` (escl. `.git`/vendor). Pest
`NoConflictMarkersTest` + `NoConflictMarkersInCodeTest` → **2 passed** (scratch DB).
Swarm lane disgiunte + unwrap nested + prefer `docs/stories/NNNN` / Get*; post-orphan
`resolve-merge-markers.sh` = MANUAL. Collaterale: `UserServiceProvider` senza
`registerRetentionSchedules()` (SSoT `routes/console.php`). Memoria:
`orphan-slim-makes-hist-restore-manual` in `git-merge-markers.md`.

## Resoconto agente claude-634681 (2026-12-16 10:45)

- Lavorato solo su repo non lockati da altri: `.github/workflows/no-git-lfs.yml` risolto a mano
  (lato laraxot self-contained + commento HEAD; HEAD chiamava `bashscripts/` che non e' nel
  checkout, ADR Xot 0022). Root commit `cd5daf33e2`.
- `Tenant/.gitignore` e `Themes/Zero/docs/README.md` chiusi in contemporanea dall'altro agente
  (stesso esito: lato HEAD / marker orfani rimossi).
- Verifica: `rg --hidden -u '^(<<<<<<< |>>>>>>> )'` fuori da vendor/.token-optimizer → 0; bashscripts 0.
- Falsi positivi da escludere nei conteggi: fixture `vendor/squizlabs/**`, `.token-optimizer/wiki/artifacts/`.
  `rg` senza `--hidden -u` salta `.gitignore`/`.github`: conteggio sottostimato.
- Aperto: `merge_remote_repo_2.sh laraxot` (PID 595170/597140) fermo sull'editor di
  `Modules/Lang/.git/MERGE_MSG` dalle 10:20 circa; proseguendo puo' aprire nuovi merge coi marker.

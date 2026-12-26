---
created: 2026-12-16
document_type: story
updated: 2026-12-16
title: "PHPStan Modules bloccato da 175 file PHP con marker di merge reintrodotti in worktree"
status: in-progress
date: 2026-12-14
module: Xot
epic: quality-gates
related:
  - 0207-phpstan-modules-zero-mergefile-markers.story.md
  - 0203-merge-markers-xot-cms-recovery.story.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
qmd: "bmad story phpstan modules zero merge markers recurrence HEAD laraxot/dev swarm 2026-12-14"
---

# PHPStan Modules zero — ricorrenza marker di merge in worktree

## Context and Problem Statement

`phpstan analyse Modules` il 2026-12-01 era a zero (story 0180 done, HEAD pulito
verificato: 0 marker in `git show HEAD:...`). Al 2026-12-14 il worktree contiene
**175 file `.php` con marker reali** `<<<<<<< HEAD` / `>>>>>>> laraxot/dev`
(610 righe marker): Xot 69, UI 31, Activity 26, User 13, Media 13, Job 10,
Notify 7, Lang 5, Rating 1. PHPStan level max senza baseline non può analizzare
nessun file con marker: l'intera flotta è bloccata al parse prima di qualsiasi
errore di tipo. I moduli Job, Notify, Rating, Tenant hanno inoltre `MERGE_HEAD`
presente nel loro `.git`. Domanda: come risolvere alla sorgente senza perdere
il WIP non correlato già presente nel worktree (680 file changed, 505 untracked)?

## Decision Drivers

- HEAD è pulito e autorevole per questo checkout (story 0180, driver 1-2):
  il lato `theirs` (`laraxot/dev`) viene da un altro checkout `_bases/`.
- Forward-only: niente `reset`, `checkout --`, `merge --abort`; si riscrive.
- La scelta di lato va motivata dal codice che consuma (story 0238), non dall'ordine.
- PHPStan level max: nessun baseline, nessun `@phpstan-ignore` nuovo, `mixed`
  solo come ultima spiaggia motivata (ADR Xot 0015).
- Resolver canonico del progetto: `bashscripts/templates/github/ai_conflict_resolver.py`
  (regole deterministiche → blob pulito in storia → validazione `php -l`;
  file riscritto solo se senza marker e sintatticamente valido).

## Considered Options

- Ripristino massivo da HEAD (`checkout HEAD -- <file>`): vietato dal forward-only
  e perderebbe il WIP legittimo fuori dai blocchi di conflitto.
- Resolver canonico con `--no-ai` sui soli file `.php` con marker, poi revisione
  manuale/swarm dei residui nested/malformed e verifica `php -l` + diff vs HEAD.
- Risoluzione manuale integrale dei 175 file: corretta ma incompatibile con i
  tempi; riservata ai residui che il resolver dichiara non risolti.

## Decision Outcome

Chosen option: "resolver canonico `--no-ai` per-file sui 175 PHP, residui a mano
con scelta motivata dal consumatore, poi PHPStan completo e fix swarm per modulo",
because HEAD è pulito e autorevole, il resolver riscrive solo file validati
con `php -l`, e il WIP fuori dai conflitti resta intatto.

### Consequences

- Good, because PHPStan torna ad analizzare tutta la flotta e i conflitti si
  chiudono senza toccare il WIP non conflittuale.
- Bad, because lo script di sync (`merge_remote_repo_2.sh`) resta la sorgente
  dei marker: senza correzione a monte la ricorrenza è solo rimandata.
- Neutral, because i merge non conclusi in Job/Notify/Rating/Tenant restano tali
  finché non c'è via libera a committarli con `Refs` a issue.

### Confirmation

- `rg '^<{7} |^>{7} ' laravel/Modules --glob '*.php'` → 0 file.
- `php -l` verde sui file riscritti dal resolver.
- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` da `laravel/`
  → `[OK] No errors`, exit 0.
- Pest mirato sui moduli toccati (host `zorin` 192.168.1.40: test ammessi;
  divieto solo per `10.100.200.15`), con skip documentato se il DB non è raggiungibile.

## Acceptance Criteria

- [ ] Zero file `.php` con marker in `laravel/Modules`.
- [ ] `phpstan analyse Modules` exit 0, nessun baseline né `@phpstan-ignore` nuovo.
- [ ] Nessun nuovo `mixed` senza motivazione ADR 0015 nel diff di questa storia.
- [ ] Sprint key `Xot/phpstan-modules-zero-marker-recurrence` aggiornata in `docs/sprint-status.yaml`.

## Esito

Da compilare a chiusura: esito resolver (risolti/residui), PHPStan, Pint, Pest.

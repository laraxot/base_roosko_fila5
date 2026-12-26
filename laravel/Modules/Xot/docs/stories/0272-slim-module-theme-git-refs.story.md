---
title: "Slim .git moduli/temi: rimozione ref locali ridondanti"
type: story
status: superseded
module: Xot
epic: quality-gates
qmd: "slim git moduli temi refs locali slim-git-repos"
updated_at: "2026-12-24"
superseded_by: "../../../../../docs/stories/4505-git-di-moduli-e-temi-sotto-10-mb.story.md"
related:
  - "bashscripts/docs/stories/0053-restore-slim-git-repos.story.md"
  - "bashscripts/docs/operations/module-theme-git-slim.md"
  - "laravel/Modules/Xot/docs/stories/0270-phpstan-modules-zero-marker-recurrence.story.md"
---

# Story 0242 — Slim .git moduli/temi (livello 1, senza --shallow)

## Context and Problem Statement

Richiesta utente 2026-12-14: "devi snellire tutte le cartelle .git presenti nelle root dei moduli e dei temi, cancella i ref locali".

Lo script canonico `bashscripts/git/slim-git-repos.sh` (ripristinato con story 0026 dal blob dangling `7c565b03`) fa esattamente questo: dry-run di default; `--apply` livello 1 rimuove `.git/gk`, `.git/lfs`, `REBASE_HEAD`, config `filter.lfs`; cancella `refs/prefetch/*` e `refs/remotes/*` tranne `dev|HEAD` per remote; `refs/original` solo se oggetti raggiungibili altrove; tag solo se un remote ha stesso nome+oggetto (verifica via `ls-remote`); restringe il fetch refspec a `+refs/heads/dev`, `tagOpt --no-tags`, disattiva `maintenance.prefetch`; `gc --prune=1.hour.ago` (reflogExpire=never); commit-graph verify/rigenera; verifica post: HEAD e hash di `refs/heads`+stash invariati + `fsck --connectivity-only`, altrimenti FAIL exit 3.

Skip di sicurezza integrati: lock affiancato `$abs.lock`, `MERGE_HEAD`/rebase/`index.lock`/`gc.pid`, processi git o sync con cwd dentro il repo. Mai toccati: stash, branch locali, tag solo-locali, worktree, stage, URL remote, force-push.

## Decision Drivers

- I `.git` nidificati di moduli/temi accumulano ref remoti/prefetch/tag ridondanti: spazio e rumore senza valore operativo (il flusso di lavoro usa solo `dev`).
- Il sync `merge_remote_repo_2.sh` (story 0238) fa `merge --allow-unrelated-histories`: con storia shallow produrrebbe conflitti add/add massivi. Per questo `--shallow` (livello 2) è escluso.
- Alcuni repo hanno commit locali non pushati (Xot `e91ead8f8`, Activity `ca4599e9`): lo shallow li rifiuterebbe comunque (HEAD != tip remoto).

## Considered Options

1. `--apply` livello 1 senza `--shallow` su `laravel/Modules/*` + `laravel/Themes/*` (da `gitmodules.ini` root). **Scelta.**
2. `--apply --shallow`: escluso (vedi driver: sync unrelated-histories + commit locali non push).
3. Cancellazione manuale dei `.git` nidificati: esclusa, rompe il modello a repo per modulo (story slim operativa in `bashscripts/docs/operations/module-theme-git-slim.md`) e perderebbe i commit locali.

## Decision Outcome

Eseguire dry-run sullo script, leggere i totali, poi `--apply` livello 1 sui soli moduli/temi (non `bashscripts`, non `public_html/noconsole`, fuori ambito richiesta). Nessun push: lo slim è locale per definizione; i commit locali esistenti restano tali.

### Consequences

- Positivo: `.git` snelliti (misure prima/dopo nel log), ref ridondanti rimossi, fsck pulito, HEAD/branch/stash invariati e verificati dallo script stesso.
- Devil's advocate: dopo lo slim il fetch è ristretto a `dev` (refspec + `--no-tags`). Per recuperare tutti i ref completi in un repo: `git fetch <remote> '+refs/heads/*:refs/remotes/<remote>/*'`. Le repo saltate per lock/merge aperti vanno segnalate e risolte a monte (chiudere i merge), non forzate.
- Rischio residuo: `ls-remote` verso GitHub per ogni repo/remote (timeout 25s nello script): repo irraggiungibili vengono saltate con warning, da ricontrollare.

## Acceptance Criteria

- [ ] Dry-run eseguito sui moduli/temi, piano letto.
- [ ] `--apply` (livello 1, no `--shallow`) concluso senza FAIL/exit 3; skip motivati elencati.
- [ ] Totali MB prima/dopo confrontati; HEAD, branch locali e stash invariati (verifica integrata script).
- [ ] Nessuna perdita: commit locali non pushati ancora presenti nei repo toccati.

### Confirmation

- Output run in `/tmp/slim_dry.txt` e `/tmp/slim_apply.txt` (sessione 2026-12-14).
- Post-check: `git log -1` su Xot (`e91ead8f8`) e Activity (`ca4599e9`) invariati; `git status` worktree invariato nei repo slimmati.

## Superseded

Il 2026-12-24 la story della root [4505](../../../../../docs/stories/4505-git-di-moduli-e-temi-sotto-10-mb.story.md) ha applicato livello 1 e livello 2 (`--shallow`) a tutti i 21 path di `gitmodules.ini`, dopo aver tolto i branch di backup e lo stash (backup tar fuori dal progetto): 16 repo su 21 sotto 10 MB.

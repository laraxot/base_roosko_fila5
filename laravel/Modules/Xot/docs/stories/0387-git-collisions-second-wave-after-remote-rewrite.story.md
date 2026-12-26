---
title: "Collisioni git, seconda ondata: marker dopo la riscrittura di laraxot/dev (sync 10:07)"
type: story
module: Xot
epic: quality-gates
status: superseded
superseded_by: ./0389-collisioni-git-marker-dopo-remote-orphan.story.md
created: 2026-12-16
updated: 2026-12-16
qmd: "collisioni git seconda ondata marker laraxot/dev riscritto forced-update sync 10:07 merge --no-edit editor swarm moduli"
related:
  - ./0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md
  - ./0384-git-dir-max-10mb-per-repo.story.md
  - ../../../../../bashscripts/docs/stories/0052-epic-collisioni-git-bashscripts.md
---

# Story 0387 — Collisioni git, seconda ondata

## Context and Problem Statement

Dopo la bonifica della 0373 (0 marker alle 09:59), `laraxot/dev` è stato riscritto (forced-update 09:30, radici
`first` coi marker + "fix(conflitti)" automatici parziali) e il sync delle 10:07 lo ha rifuso nei moduli:
marker committati in 20 repo (Xot 121, User 52, Progressioni 24, Ptv 21, Media 21, Notify 19, Activity 17, Job 10,
…, temi One/Three/Zero). Alle 10:20 un secondo sync si è fermato sull'editor di `MERGE_MSG` in Lang.

## Decision Drivers

- Non riparare un modulo che il sync deve ancora visitare (ordine `gitmodules.ini`): verrebbe riscritto.
- Revisione manuale file per file (regola git-conflicts-merge); i commit della 0373 sono il riferimento del lato locale.
- Forward-only, niente push da qui.

## Considered Options

- Riparare tutto subito: perso per i moduli non ancora visitati.
- A ondate: prima i moduli già visitati (Activity, Job), il resto a sync concluso.

## Decision Outcome

Chosen option: "a ondate", because è l'unico modo per non rifare il lavoro. Script corretto: `git merge --no-edit`
(bashscripts `c3ef3e2`), il sync non si ferma più sull'editor.

### Consequences

- Good, because nessun lavoro perso a metà.
- Bad, because finché il sync aspetta l'editor i moduli da Lang in poi restano bloccati.

### Confirmation

- Marker 0 in tutti i repo (`git grep` su HEAD e working tree), nessun `MERGE_HEAD`.
- `php -l` sui PHP, `phpstan analyse Modules` 0 errori, Pest dei test senza DB.

## Esito

Superseded dalla story 0386 (stessa richiesta, swarm già attivo con lock su User/SsoProvider e Xot/DatabaseRestore).
Contributi unici portati qui e segnalati alla 0386:

- `merge_remote_repo_2.sh` faceva `git merge` senza `--no-edit`: il sync delle 10:20 è rimasto fermo sull'editor di
  `Lang/.git/MERGE_MSG` (terminale dell'utente, due processi 595170/597140). Corretto in bashscripts `c3ef3e2`.
- Verifica indipendente alle 10:52: 0 file PHP con marker (anche non tracciati), nessun `MERGE_HEAD`; PHPStan
  21 errori in 3 file, tutti in modifica sotto lock 0386 (`roleNamesForEmail` perso dall'istantanea orphan delle 10:20
  e in reintegro; `DatabaseRestoreCommand` opzioni non tipizzate).
- La causa radice della seconda ondata (orphan + force push delle 10:20, story 0384) era stata prevista nella sezione
  Coordinamento della 0384 (punto 3, merge-base): da promuovere a regola, «niente orphan sui remote condivisi
  mentre esistono altri cloni che fanno merge».

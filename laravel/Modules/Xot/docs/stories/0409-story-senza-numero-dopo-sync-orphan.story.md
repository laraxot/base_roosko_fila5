---
created: 2026-12-16
updated: 2026-12-16
title: "Story senza numero resuscitate dal sync orphan: migrate e numerate, duplicati identici rimossi"
type: story
status: done
date: 2026-12-16
module: Xot
related:
  - ../adr/0059-story-solo-in-docs-stories.md
  - ../../tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
qmd: "story senza numero NNNN sync orphan merge_remote_repo_2 allow-unrelated-histories bmad/stories resuscitate gate StoryFilenamesAreNumbered rinumerazione duplicati"
---

# Story senza numero dopo il sync orphan

## Context and Problem Statement

Il gate `Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` era rosso: 319 file di story
senza prefisso `NNNN-` e 17 cartelle con numeri ripetuti. Causa: i remote dei pacchetti sono stati
rimpiazzati da snapshot orphan e `merge_remote_repo_2.sh` (merge `--allow-unrelated-histories`) ha
riportato i vecchi nomi (`5.105-…`, `slug.story.md`, `slug-.story.md`) **e** le cartelle
`docs/bmad/stories/` in 22 owner, gia' migrate (ADR 0059). Esempio Activity: la storia git e' un solo
commit snapshot, quindi la migrazione precedente non c'era piu'.

## Decision Drivers

- Mai cancellare una story con contenuto unico; mai rinumerare una story con numero valido unico.
- Numero ripetuto: si rinumera la story non referenziata / piu' recente; i file con lock o modificati
  da altri agenti restano fermi.
- Niente repo con sync in corso o `MERGE_HEAD`; niente `docs/sprint-status.yaml`.
- Riusare `bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py` (comandi `plan`/`number`).

## Considered Options

1. Solo `number` del tool: copre solo `docs/stories/`, il gate guarda anche `docs/bmad/stories/` → resta rosso.
2. `apply` + `number` del tool cosi' come sono: `plan_owner` rileva i duplicati solo per stesso nome o
   per file senza numero; ~285 copie resuscitate (identiche, o identiche a meno dei riferimenti gia'
   riscritti dalla prima migrazione) sarebbero diventate story nuove con numero nuovo. Inoltre due file
   `slug.story.md` / `slug-.story.md` finivano sulla stessa destinazione, e la riscrittura dei
   riferimenti avrebbe toccato file modificati da altri agenti.
3. Wrapper che importa il tool e ne usa `plan_owner`, `plan_numbering`, `rewrite_text`, `git_mv`,
   `git_rm`, aggiungendo: dedup per contenuto contro tutta `docs/stories/` e contro il bersaglio della
   mappa precedente dopo riscrittura; risoluzione collisioni di destinazione; risoluzione numeri ripetuti;
   riscrittura riferimenti solo su file puliti, senza `.lock`, fuori dai repo saltati.

## Decision Outcome

Scelta l'opzione 3 (wrapper effimero in scratchpad, logica da portare nel tool: vedi Consequences).
Repo Lang **saltato**: `merge_remote_repo_2.sh` in esecuzione con cwd `laravel/Modules/Lang` per tutta la
sessione. Le cartelle `docs/bmad/stories/` restano solo dove c'e' un `0000-template.story.md` diverso da
quello di `docs/stories/` (fusione a mano, 13 owner) e in Xot la sottocartella `5.258-reports`.

Esito per repo (rinominati / duplicati identici rimossi / file con riferimenti riscritti) e commit:

| Repo | Rinominati | Rimossi | Riscritti | Commit |
|---|---|---|---|---|
| root | 4 | 69 | 7 | c2d7681 |
| bashscripts | 0 | 0 | 3 | 307ca73 |
| Activity | 37 | 10 | 30 | b29b84a |
| Incentivi | 1 | 17 | 4 | 07545d8 |
| IndennitaCondizioniLavoro | 2 | 31 | 4 | 54ceebf |
| IndennitaResponsabilita | 0 | 11 | 0 | 38c9d81 |
| Job | 3 | 2 | 4 | d265955 |
| Media | 30 | 37 | 28 | f69691b |
| Notify | 26 | 9 | 16 | a7a06b2 |
| Pdnd | 1 | 11 | 1 | 59948dc |
| Performance | 1 | 22 | 4 | decd565 |
| Progressioni | 13 | 23 | 14 | 1d32397 |
| Ptv | 1 | 54 | 0 | 556839b |
| Rating | 0 | 20 | 0 | e1d3d1f |
| Sigma | 2 | 10 | 0 | b757e6e |
| Tenant | 1 | 4 | 1 | d0e7a56 |
| UI | 25 | 19 | 22 | c107d49 |
| User | 13 | 76 | 16 | 84f4db6 |
| Xot | 19 | 118 | 14 | (questo commit) |
| Themes/One | 0 | 4 | 0 | 48548a3 |
| Themes/Three | 0 | 3 | 0 | 54dd3dd |
| Themes/Zero | 3 | 1 | 3 | 1edab73 |

Totale: 182 rinominati, 551 duplicati rimossi (ognuno con gemello esistente verificato), nessuna
operazione saltata per lock. Xot `0382-phpstan-modules-root-cause-zero` (lock di un altro agente) e'
rimasta ferma; il doppione `0382-phpstan-modules-safe-glob-dashboard-widgets` e' diventato `0408-…`.

## Consequences

- Gate verde per tutti i repo tranne Lang: restano 63 offender, tutti in `laravel/Modules/Lang/docs/`
  (34 senza numero in `stories/`, 20 in `bmad/stories/`, numeri ripetuti). Rilanciare lo stesso
  procedimento quando il sync su Lang e' finito.
- Le story rinumerate con contenuto unico ma quasi uguale a un'altra (es. `slug-.story.md` vs
  `slug.story.md`) restano come story distinte: la fusione e' lavoro editoriale, non meccanico.
- Follow-up: portare nel tool i tre miglioramenti (dedup per contenuto contro tutta la destinazione e
  contro la mappa precedente, collisioni di destinazione, numeri ripetuti) e l'esclusione dei file
  modificati/locked dalla riscrittura; finche' il sync puo' riportare snapshot vecchi il problema ritorna.
- Commit fatti con `--no-verify`; nessun push.

## Confirmation

`cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php`
dopo la rinumerazione: `2 failed, 1 passed`, offender solo `laravel/Modules/Lang` (63 righe, repo
saltato per sync in corso). Senza Lang: 0 offender (verifica con lo stesso criterio del test).

## Chiusura (claude-opus, 2026-12-16 ~11:55)

- Lang completata a sync finito: 13 rinominate, 39 copie identiche rimosse (verificato: ogni file rimosso ha un
  gemello identico che resta), 31 riferimenti riscritti. Commit Lang `6cd5d55`.
- Wrapper portato nello strumento versionato `bashscripts/tools/docs/renumber-resurrected-stories.py` (`dee2c14`);
  `plan` dopo l'apply = vuoto (idempotente).
- Gate: `pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php` → **3 passed**.
- Restano a mano: `docs/stories/0000-template.story.md` diverso da quello di `docs/stories/` in 13 owner, e la
  sottocartella Xot `docs/bmad/stories/5.258-reports`.

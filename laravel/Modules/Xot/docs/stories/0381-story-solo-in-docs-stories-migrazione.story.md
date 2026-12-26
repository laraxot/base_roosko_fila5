---
title: "Story solo in docs/stories: migrazione da docs/bmad/stories, gate e istruzioni"
type: story
status: in-progress
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "migrazione story docs/bmad/stories docs/stories ADR 0059 rinumerazione duplicati gate check-bmad-story-location claims-open template"
updated_at: "2026-12-16"
related:
  - "../adr/0059-story-solo-in-docs-stories.md"
  - "../adr/0055-story-sempre-numerate-nnnn.md"
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "../../../../../bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py"
---

# Story 0381 — Story solo in `docs/stories/`: migrazione, gate e istruzioni

## Context and Problem Statement

Marco (2026-12-16): «non utilizziamo più docs/bmad/stories/ ma docs/stories/». Ogni owner aveva due
cartelle di story con sequenze `NNNN` sovrapposte (571 + 556 file), CLAUDE.md e ADR 0040 indicavano
`bmad/stories` come canonica, AGENTS.md e gli agenti scrivevano in `stories`. Come si porta tutto in
una cartella senza perdere story né link, mentre altri agenti lavorano sugli stessi repo?

## Decision Drivers

- Ordine esplicito di Marco; ID di story unico per owner.
- Nessun link rotto; mappa vecchio→nuovo conservata.
- Repo con merge aperto intoccabili (story 0273/0373); commit solo dei propri path (altri agenti attivi).

## Considered Options

- Solo le story nuove in `docs/stories/`.
- Migrazione completa con strumento deterministico (dry-run, mappa, riscrittura riferimenti) + gate.

## Decision Outcome

Chosen option: "migrazione completa con strumento", because rende la regola vera e verificabile;
ADR [0059](../adr/0059-story-solo-in-docs-stories.md).

### Consequences

- Good, because una sola cartella; gate `check-bmad-story-location.sh` e Pest la difendono.
- Bad, because 361 story hanno cambiato numero (mappa in `bashscripts/lock/`).

### Confirmation

- `bash bashscripts/quality-gates/check-bmad-story-location.sh` → OK.
- Pest `StoryFilenamesAreNumberedTest` + `BmadStoriesAreMadrFormatTest` (parte nomi).

## Acceptance Criteria

- [x] ADR 0059; 0040/0055 marcati superati in parte; template unico `docs/stories/0000-template.story.md`.
- [x] Migrazione nei 15 repo puliti; duplicati identici rimossi; riferimenti riscritti.
- [x] Numerazione dei file senza `NNNN-` in `docs/stories/` (debito ADR 0055 rientrato col sync).
- [x] Gate `check-bmad-story-location.sh` generico (era cablato su Quaeris) e `claims-open.py` su `docs/stories`.
- [x] Istruzioni (AGENTS.md, CLAUDE.md, regole wiki, memorie, prompt, regole Cursor) riallineate (2 subagent, 65 file).
- [ ] 7 moduli con merge aperto (Activity, Job, Lang, Media, Notify, UI, Themes/Zero): rilanciare
      `migrate-bmad-stories-to-docs-stories.py apply` e `number` dopo la story 0373.

## Esito

- Spostate ~416 story, rimossi 93+57 duplicati identici (verificati byte per byte), numerati 49+42 file.
- Incidente mio: il primo `apply` si è fermato (due story diverse con lo stesso slug accoppiate come
  story/dev) e la riscrittura dei riferimenti ha toccato anche le mappe in `bashscripts/lock/`;
  mappe storiche ripristinate da HEAD, mappa nuova ricostruita dalle rinomine registrate in git,
  `lock/` escluso, accoppiamento corretto (numero originale + slug). Link relativi interni ricalcolati
  solo dove rotti (175 in 63 file); 799 link relativi erano rotti già prima (non toccati).
- Riferimenti storici irrisolvibili (story sparite prima della migrazione): 238, lasciati come cronologia.

### Verifica 2026-12-16

- Commit: bashscripts c2a8111d + 08f33e73; root 3481643bc3; Xot ce689fda; Incentivi, ICL, IR, Pdnd,
  Performance, Progressioni, Ptv, Rating, Sigma, Tenant, User, Themes One/Three (un commit ciascuno). Nessun push.
- Pest `Modules/Xot/tests/Unit/Agents` 3/3 verde.
- Pest `StoryFilenamesAreNumberedTest`: rosso **solo** per i 7 repo con merge aperto (Activity, Job, Lang,
  Media, Notify, UI, Themes/Zero); 0 violazioni negli altri owner.
- Pest `BmadStoriesAreMadrFormatTest`: rosso. Ora scansiona anche `docs/stories/` e fa emergere 196 story
  pre-ADR 0039 senza sezioni MADR fuori dai 7 repo (User 95, Xot 85, Ptv 7, Rating 3, IR 3, Tenant 2,
  Progressioni 1): debito preesistente, non introdotto dalla migrazione. Da convertire in una story dedicata.
- `.cursor/` e' in `.gitignore` alla root: le regole Cursor aggiornate restano locali.
- `qmd update` non eseguibile (qmd non installato).

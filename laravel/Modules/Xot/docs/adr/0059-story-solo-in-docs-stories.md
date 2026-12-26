---
title: "Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-16
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0059 story solo docs/stories niente docs/bmad/stories cartella unica migrazione rinumerazione moduli temi supersede 0040 0055 cartelle"
---

# Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più

## Context and Problem Statement

Gli ADR [0040](0040-bmad-stories-numbered-filenames.md) e [0055](0055-story-sempre-numerate-nnnn.md)
ammettevano due cartelle di story per ogni owner: `docs/bmad/stories/` (indicata come canonica
da 0040 e da CLAUDE.md) e `docs/stories/` (dove AGENTS.md e gli agenti scrivevano davvero). Il
2026-12-16 c'erano 571 story nella prima e 556 nella seconda, con le stesse sequenze `NNNN`
che ripartivano da 0001 in entrambe. Marco: «non utilizziamo più docs/bmad/stories/ ma
docs/stories/». Come rendiamo vera una cartella sola, senza perdere story né link?

## Decision Drivers

* Ordine esplicito di Marco: una sola cartella, `docs/stories/`.
* Un ID di story deve essere unico nel suo owner: con due cartelle `0012` indicava due story.
* Nessun link rotto: spostare e riscrivere i riferimenti nello stesso passaggio.
* Repo con merge aperto non si toccano (story Xot 0243/0244: committare sopra un merge aperto
  pubblica i marker).

## Considered Options

* Lasciare le due cartelle (status quo di 0055).
* Scrivere le nuove story in `docs/stories/` e lasciare le vecchie dove sono.
* Spostare tutto in `docs/stories/` per owner, rinumerando solo le collisioni, rimuovendo i
  duplicati identici e riscrivendo i riferimenti; gate che impedisce il ritorno.

## Decision Outcome

Chosen option: "spostare tutto in `docs/stories/`", because è l'unica che dà a ogni story un
ID unico per owner e rende la regola verificabile.

Regole:

1. Le story di modulo o tema vivono in `laravel/Modules/<Mod>/docs/stories/` o
   `laravel/Themes/<T>/docs/stories/`; quelle cross-module in `docs/stories/` alla root;
   quelle di bashscripts in `bashscripts/docs/stories/`. `docs/bmad/stories/` non si crea più.
2. Nome `NNNN-slug.story.md` (ADR 0055), sequenza per cartella, corpo MADR (ADR 0039).
   Template unico: `laravel/Modules/Xot/docs/stories/0000-template.story.md`.
3. Migrazione: `bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py plan|apply`.
   Una story spostata tiene il suo numero se libero, altrimenti prende il prossimo libero (la
   coppia `.story.md`/`.dev.md` resta allineata); i file identici a un'altra story sono
   duplicati resuscitati da merge e si rimuovono. Mappa vecchio→nuovo:
   `bashscripts/lock/bmad-stories-to-docs-stories-map.json`.
4. Supera la regola 1 di 0040 (cartelle) e, di 0055, l'elenco delle cartelle di story: resta
   tutto il resto (quattro cifre, sequenza per cartella, corpo MADR).

### Consequences

* Good, because una sola cartella per owner: gli agenti non scelgono più dove scrivere.
* Good, because i riferimenti nei repo puliti vengono riscritti dallo stesso strumento.
* Bad, because 361 story cambiano numero: i link scritti fuori dal repository al vecchio nome
  non funzionano più (la mappa permette di ritrovarli).
* Bad, because nei repo con merge aperto la migrazione resta sospesa finché il merge non si
  chiude (story Xot 0244); lo strumento è idempotente e si rilancia.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
  Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`.
* `find laravel/Modules/*/docs laravel/Themes/*/docs docs bashscripts/docs -path '*/bmad/stories/*'`
  vuoto dopo la chiusura della story Xot 0244.

## More Information

* Supera in parte: [0040](0040-bmad-stories-numbered-filenames.md),
  [0055](0055-story-sempre-numerate-nnnn.md).
* Story: `laravel/Modules/Xot/docs/stories/` (migrazione story in docs/stories).

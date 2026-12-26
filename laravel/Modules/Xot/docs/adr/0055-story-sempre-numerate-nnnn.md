---
title: "Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-13
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0055 story numerate NNNN-slug.story.md quattro cifre docs/stories moduli temi rinomina in massa supersede 0040"
---

# Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle

> **2026-12-16:** le cartelle di story sono superate da [0059](0059-story-solo-in-docs-stories.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.
## Context and Problem Statement

L'ADR [0040](0040-bmad-stories-numbered-filenames.md) voleva nomi numerati a tre cifre solo nelle cartelle
`docs/bmad/stories`, lasciava `docs/stories` come legacy e vietava le rinumerazioni in massa. Ma AGENTS.md mette le
story proprio in `docs/stories/`, `Modules/*/docs/stories/` e `Themes/*/docs/stories/`, che nessun gate guardava:
il 2026-12-13 c'erano 588 file senza numero in 35 cartelle (es. `docs/stories/error-log-monitor.story.md`).
Marco: «tutte le stories devono partire con un numero NNNN». Come rendiamo la regola vera ovunque e verificabile?

## Decision Drivers

* Ordine esplicito di Marco: numero a quattro cifre per **tutte** le story.
* Un nome numerato si cita e si ordina come un ADR.
* La regola vale nelle cartelle dove gli agenti scrivono davvero, non solo in quelle previste da 0040.
* Nessun link rotto: rinominare insieme ai riferimenti.

## Considered Options

* Lasciare 0040 com'è (tre cifre, solo `docs/bmad/stories`, niente rinomina in massa).
* Numerare solo le story nuove.
* Rinominare tutto subito a `NNNN-` (prossimo numero libero per cartella, in ordine di creazione) e aggiornare i riferimenti, con un gate su tutte le cartelle.

## Decision Outcome

Chosen option: "Rinominare tutto subito a `NNNN-`", because è l'unica che rende vera la regola chiesta da Marco e
il gate impedisce che il debito ritorni.

Regole:

1. Ogni file `.md` in una cartella di story (`docs/stories`, `docs/bmad/stories`, `bashscripts/docs/bmad/stories`, e le
   stesse sotto ogni `Modules/*` e `Themes/*`) comincia con `NNNN-` (quattro cifre). Eccezioni: `README.md`,
   `INDEX.md`, `index.md`, `0000-template.story.md`.
2. Le story sono `NNNN-slug-in-minuscolo.story.md`; la sequenza è per cartella: il prossimo numero libero.
3. Il compagno `.dev.md` di una story ha lo stesso numero della story (`0001-x.story.md` + `0001-x.dev.md`).
4. Le story a tre cifre di 0040 diventano a quattro (`001-` → `0001-`).
5. Supera, di 0040, le regole 1 (cartelle), 2 (tre cifre) e 4 (niente rinomina in massa). Il corpo MADR resta quello di
   [0039](0039-bmad-stories-use-madr.md).

### Consequences

* Good, because ogni story ha un ID ordinabile e citabile ovunque, e il gate lo garantisce.
* Good, because 432 file di riferimenti aggiornati nello stesso commit: i link restano validi.
* Bad, because i link scritti fuori dal repository (chat, issue già chiuse) al vecchio nome non funzionano più.
* Bad, because due agenti in parallelo possono scegliere lo stesso numero (il gate segnala i doppioni nella stessa cartella).

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php`: ogni `.md` delle
  cartelle di story è numerato a quattro cifre e nessun numero di story si ripete nella stessa cartella
  (salvo la coppia `.story.md`/`.dev.md`).
* Rinomina eseguita il 2026-12-13: 588 file, 35 cartelle; story `docs/stories/0017-story-numerate-nnnn.story.md`.

## More Information

* Restano da decidere con Marco 26 coppie di story identiche (copie con nomi diversi nella stessa cartella) e 24
  riferimenti ambigui a nomi presenti in più cartelle: elenco nella story.

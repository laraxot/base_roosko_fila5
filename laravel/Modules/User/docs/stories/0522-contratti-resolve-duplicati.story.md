---
title: "Togliere i contratti resolve duplicati delle Action Get"
type: story
status: review
date: 2026-12-22
module: User
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../contracts/get-notifiable-email-action.md
qmd: "bmad story user contratti resolve duplicati GetNotifiableEmailAction shield"
---

# Togliere i contratti resolve duplicati delle Action Get

## Context and Problem Statement

Otto file `docs/contracts/resolve-*-action.md` descrivono classi già chiamate `Get*`. I docblock delle Action citano il contratto `get-*.md`. Il README dice ancora che il nome `resolve-*` è quello citato dal docblock. Quale file resta?

## Decision Drivers

- Un contratto, un file, lo stesso nome della classe.
- Nessun PHP di User cita più `contracts/resolve-`.

## Considered Options

- Lasciare i file storici.
- Cancellare i duplicati e correggere il README.

## Decision Outcome

Chosen option: "cancellare i duplicati", because il docblock e la classe usano già `get-*`.

### Consequences

- Good, because la ricerca del contratto trova un solo file.
- Neutral, because il testo del contratto vivo non cambia.

### Confirmation

- `find laravel/Modules/User/docs/contracts -name 'resolve-*.md'` vuoto

## Acceptance Criteria

- [x] Assenti gli otto contratti `resolve-*-action.md`
- [x] README contratti non presenta più quei file come nome citato dal docblock
- [x] Glossario User compilato
- [x] Sprint key aggiornata

## Esito

- Rimossi gli otto contratti `resolve-*-action.md`. README contratti aggiornato.
- Glossario User compilato. I docblock delle Action citavano già `get-*-action.md`.

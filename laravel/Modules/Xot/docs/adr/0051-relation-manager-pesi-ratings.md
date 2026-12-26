---
status: "superseded"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Relation manager verso pesi per rating (superseded da Progressioni 0015 e Rating 0007)"
type: decision
qmd: "ADR Xot 0051 superseded relation manager pesi ratings RatingPesiRelationManager causa reale extra_attributes sovrascritti"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
  - ../../../Rating/docs/adr/0007-form-extra-attributes-si-uniscono.md
---

# Relation manager verso pesi per rating (superseded)

## Context and Problem Statement

Scritta da un altro agente il 2026-12-09 per lo stesso problema (modificando `txt` del rating 3 peso e punteggio
sparivano da compila1). Attribuiva la causa a una relazione pesi mancante e proponeva `RatingPesiRelationManager`
con i 5 campi `peso_*`.

## Decision Drivers

* Revisione incrociata: la causa va verificata sul DB, non dedotta.

## Considered Options

* Tenere questa decisione.
* Sostituirla con le ADR basate sulla causa verificata.

## Decision Outcome

Chosen option: "Sostituirla con le ADR basate sulla causa verificata", because la causa reale era il salvataggio del form che sostituiva `extra_attributes` (Rating 0007) e i pesi per gruppo di posizioni sono la ponte `peso_rating` (Progressioni 0015).

### Consequences

* Good, because una sola decisione valida, nel modulo proprietario.
* Bad, because il numero 0051 resta occupato da una decisione superata.

### Confirmation

Il `RatingPesiRelationManager` proposto usava un'API inesistente (`make()` incompatibile, errore fatale) ed e'
stato tolto dal suo autore; il relation manager reale e' `RatingResource\RelationManagers\PesiRelationManager`.

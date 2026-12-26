---
status: "accepted"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Many-to-many solo con belongsToManyX e morphToManyX, mai belongsToMany/morphToMany"
type: decision
qmd: "ADR Xot 0052 belongsToManyX morphToManyX RelationX belongsToMany morphToMany morphedByMany pivot convenzione pivotClass nome relazione guessBelongsToManyRelation cross-database withTimestamps withPivot"
related:
  - ../traits/relation-x.md
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
---

# Many-to-many solo con `belongsToManyX` / `morphToManyX`

## Context and Problem Statement

`RelationX` (in ogni `XotBaseModel`) offre `belongsToManyX()` e `morphToManyX()`: classe pivot per convenzione, tabella
qualificata se il pivot sta su un altro database, campi pivot = `fillable` del pivot, timestamp. Restavano chiamate
dirette a `belongsToMany()` (ICL `CondizioniLavoro`/`ServizioEsterno`, nuove relazioni pesi): ognuna rifaceva a mano
`using`/`withPivot`, con differenze (una senza timestamp, una con meno campi pivot) e senza cross-database.
Inoltre la relazione creata da `belongsToManyX` si chiamava `belongsToManyX`: Laravel deduce il nome dal backtrace
saltando solo i propri metodi.

## Decision Drivers

* Un solo modo di dichiarare una many-to-many, uguale in tutti i moduli.
* Il pivot e' la fonte di verita' su tabella e campi.

## Considered Options

* Lasciare libera la scelta.
* Solo `belongsToManyX`/`morphToManyX`, con `pivotClass` per i pivot fuori convenzione, e guardia Pest.

## Decision Outcome

Chosen option: "Solo belongsToManyX/morphToManyX, con pivotClass per i pivot fuori convenzione, e guardia Pest", because toglie le varianti a mano e porta cross-database e timestamp ovunque.

* `belongsToManyX(..., ?string $pivotClass = null)` come `morphToManyX`: pivot esplicito quando il nome non segue
  la convenzione (es. `*Pivot`), e tipo generico preciso (`BelongsToMany<…, TPivot>`).
* Nome della relazione = metodo del modello (`relationXCaller()`), non piu' `belongsToManyX`.
* Convertite: ICL `CondizioniLavoroRelationsTrait`, `ServizioEsternoRelationsTrait`; Progressioni `Peso::ratings()`,
  `Rating::pesi()`. `morphToMany`/`morphedByMany` dirette: nessuna.

### Consequences

* Good, because ogni many-to-many ha pivot, timestamp e cross-database allo stesso modo.
* Bad, because il pivot deve esistere come classe e avere `fillable` completo.

### Confirmation

`Xot/tests/Unit/Models/Traits/ManyToManyOnlyViaRelationXTest.php` (nessuna chiamata diretta in `Modules/*/app`).

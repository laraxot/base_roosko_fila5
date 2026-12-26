---
title: "Niente migrazioni add_/update_/fix_: una sola create owner per tabella, rigirata con timestamp nuovo"
type: decision
status: "accepted"
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
decision-makers:
  - Marco
module: Xot
supersedes-partially: ./0004-one-model-one-migration.md
related:
  - ./0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/adr/0009-query-indexes-in-owner-create-migration.md
qmd: "ADR 0075 migrazioni add update fix vietate una create owner per tabella timestamp nuovo git mv tableCreate no-op tableUpdate hasColumn ensureIndexes gate MigrationsOnlyCreateOwnerTest dati sacri"
---

# Niente migrazioni add_/update_/fix_: una sola create owner per tabella

## Context and Problem Statement

ADR 0004 ammetteva «successive migrazioni additive»; il wiki (`bashscripts/ai/wiki/rules/migrations.md`) le
vieta. Senza un test, nel 2026-12 si sono accumulati 22 file `add_/update_/fix_` (es.
`User/.../add_query_supporting_indexes.php`: 3 modelli in un file, nome non derivato da nessun modello), 2 file con
timestamp malformato e `down()` distruttivo (Sigma), e 33 tabelle con più `create` (copie invece di spostamenti).
`XotBaseMigration::getModelClass()` risolve il modello dal nome del file: un nome sbagliato rompe la risoluzione.

## Decision Drivers

* Uno schema per tabella leggibile in un solo file (owner = modulo del modello).
* Dati sacri: tutto idempotente, mai drop, mai `migrate:fresh`/`--force`, nessun `down()` distruttivo.

## Considered Options

1. Migrazioni separate per ogni modifica (Laravel standard).
2. Una create owner per tabella; ogni modifica la sposta (`git mv`) a un timestamp nuovo e aggiunge in
   `tableUpdate()` con guardie.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2.

* Nome: `YYYY_MM_DD_NNNNNN_create_<tabella>_table.php`, tabella dal modello.
* Modifica: `git mv` (mai copia) a timestamp nuovo, docblock con il perché; `tableCreate()` (no-op se esiste) +
  `tableUpdate()` con `hasColumn()`/controllo tipo prima di `->change()` (mai restringere colonne con dati), indici
  con `ensureIndexes()`.
* Niente `down()` che droppa.
* `migrate --pretend` non valuta `hasTable`: mostra `create table` anche quando non verrà eseguito. Si verifica col
  run reale + `migrate:status` + conteggio righe prima/dopo.

### Consequences

* Buono: lo schema di una tabella si legge in un file; il gate impedisce di ricadere.
* Costo: le 33 tabelle con più create vanno fuse (story 0413, fase 2); intanto il gate vieta duplicati nuovi.

### Confirmation

`Modules/Xot/tests/Unit/Architecture/MigrationsOnlyCreateOwnerTest.php`: nomi solo `create_*_table` con timestamp
completo; nessuna tabella con più create oltre l'elenco del debito noto.

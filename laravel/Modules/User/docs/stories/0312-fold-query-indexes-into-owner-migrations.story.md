---
updated: 2026-12-16
title: "Piega indici query nelle create_* owner; elimina add_query_supporting_indexes"
type: story
status: done
date: 2026-12-16
module: User
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0009-query-indexes-in-owner-create-migration.md
  - ../../../Xot/docs/adr/0004-one-model-one-migration.md
  - ../../../Xot/docs/wiki/rules/migration-filename-from-model-name.md
qmd: "story 0312 fold ensureIndexes authentication_logs socialite_users role_has_permission remove add_query_supporting_indexes dati sacri migrate"
---

# Piega indici query nelle create_* owner; elimina add_query_supporting_indexes

## Context and Problem Statement

`php artisan migrate` aveva applicato (o stava per applicare)
`2026_11_04_220000_add_query_supporting_indexes.php`: un `add_*` su tre modelli, filename
fuori convenzione, `$model_class` solo AuthenticationLog. Come rispettare one-model-one-migration
senza perdere dati ne' indici?

## Decision Drivers

- Dati sacri: mai `migrate:fresh`, `--force` distruttivo, `RefreshDatabase`.
- Indici gia' creati restano; `ensureIndexes` e' idempotente.
- Canon Xot ADR 0004 + naming `create_<table>_table.php`.

## Considered Options

1. Lasciare l'`add_*` come eccezione censita.
2. Fold negli owner + bump + delete `add_*` (scelta).

## Decision Outcome

Chosen option: "2", because ownership e naming tornano canonici e gli indici restano.

### Consequences

- Good: tre owner con `ensureIndexes` della sola propria tabella.
- Good: riga ledger `add_query_supporting_indexes` rimossa (metadati); file eliminato.
- Neutral: legacy `2024_01_01_000001_create_authentication_log_table` resta in ledger (storico).

### Confirmation

- `php artisan migrate` (additivo) completato su NOLWA004 senza fresh/force.
- Indici verificati su conn `user` per le tre tabelle.
- ADR [0009](../adr/0009-query-indexes-in-owner-create-migration.md).

## Acceptance Criteria

- [x] Nessun file `add_query_supporting_indexes`
- [x] Indici solo negli owner create_* (un modello ciascuno)
- [x] Migrate additivo OK; dati intatti
- [x] Docs ADR + sprint

## Esito

Migrate DONE (batch additivo). Fold completato. Sprint `User/fold-query-indexes-into-owner-migrations` → done.

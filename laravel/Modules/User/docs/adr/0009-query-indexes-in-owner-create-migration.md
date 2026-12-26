---
updated: 2026-12-16
title: "Indici di supporto query nella migrazione owner del modello"
type: decision
status: "accepted"
date: 2026-12-16
module: User
decision-makers:
  - Marco
related:
  - ../../../Xot/docs/adr/0004-one-model-one-migration.md
  - ../stories/0312-fold-query-indexes-into-owner-migrations.story.md
qmd: "ADR User 0009 ensureIndexes create owner migration mai add_query_supporting_indexes multi modello dati sacri"
---

# Indici di supporto query nella migrazione owner del modello

## Context and Problem Statement

`2026_11_04_220000_add_query_supporting_indexes.php` aggiungeva indici su tre tabelle
(`authentication_logs`, `socialite_users`, `role_has_permission`) in un solo file `add_*`
senza modello unico nel filename. Viola one-model-one-migration (Xot ADR 0004) e le
convenzioni di naming. Dove vivono gli indici?

## Decision Drivers

- Un modello = una migrazione owner (`create_*_table`); evoluzione = edit + bump timestamp.
- Dati sacri: solo additivo; `ensureIndexes` e' idempotente; mai drop/truncate/fresh.
- Ownership chiara: la connessione viene dal `$model_class` del modello owner.

## Considered Options

1. Tenere `add_*` multi-tabella (eccezione documentata).
2. Piegarli negli owner `create_*` con `ensureIndexes` + bump timestamp; eliminare `add_*`.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Chosen option: "2".

| Modello | Owner |
|---|---|
| AuthenticationLog | `2026_12_16_130000_create_authentication_logs_table.php` |
| SocialiteUser | `2026_11_12_120002_create_socialite_users_table.php` |
| RoleHasPermission | `2026_12_16_130001_create_role_has_permissions_table.php` |

File `add_query_supporting_indexes` rimosso (non e' un esempio da replicare).

### Consequences

- Good: ledger e ownership allineati a Xot 0004; nuovi indici non nascono in `add_*` cross-model.
- Neutral: entry ledger orfane per file eliminati vanno rimosse solo dalla tabella `migrations`
  (metadati), mai con operazioni distruttive sulle tabelle di dominio.

### Confirmation

- `php artisan migrate` additivo verde; indici presenti; Pest gate naming/owner.

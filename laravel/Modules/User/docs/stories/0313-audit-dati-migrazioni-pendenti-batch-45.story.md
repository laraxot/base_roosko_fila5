---
updated: 2026-12-16
title: "Audit dati sacri delle 24 migrazioni pendenti (batch 45-46): nessuna perdita, un rischio latente su users.id"
type: story
status: review
date: 2026-12-16
module: User
decision-makers:
  - Marco
related:
  - ../../../Xot/docs/stories/0413-migrazioni-solo-create-owner-gate.story.md
  - ../adr/0009-query-indexes-in-owner-create-migration.md
qmd: "story User 0313 audit migrazioni pendenti dati sacri change() dropPrimary users id uuid notification_logs posts translations user_id bigint uuid failed_jobs char(36) rename add_query_supporting_indexes batch 45 46"
---

# Audit dati sacri delle migrazioni pendenti

## Context and Problem Statement

Marco: «esegui `php artisan migrate` e sistema tutte le segnalazioni; i dati sono sacri»; la migrazione
`2026_11_04_220000_add_query_supporting_indexes.php` viola la convenzione 1 modello = 1 migrazione. Prima di eseguire,
audit in sola lettura delle 24 pendenti su `ptv_lara` (10.100.200.53): quali `->change()`/`rename`/`drop` toccano dati.
Nel frattempo la sessione Xot 0413 ha eseguito `migrate` (batch 45) e spostato gli indici nelle create owner (batch 46).

## Decision Drivers

* Nessuna perdita di dati; nessun `--force`, `fresh`, `refresh`.
* Non duplicare il lavoro di 0413 (ADR Xot 0075, ADR User 0009).

## Considered Options

* Rifare la correzione degli indici in parallelo a 0413. Scartata.
* Audit dati + verifica a posteriori, rischio residuo segnalato. **Scelta.**

## Decision Outcome

Audit (stato DB letto prima del batch 45):

| Migrazione | Operazione | Stato reale | Esito |
|---|---|---|---|
| Lang `update_user_id_uuid_on_posts/translations` | `user_id` bigint → uuid | tabelle vuote (0 righe) | sicura |
| User `fix_access_token_id_on_oauth_refresh_tokens` | int → varchar(100) | già varchar, 0 righe | no-op |
| User `create_socialite_users` | `token` varchar → text | già mediumtext, 0 righe | no-op |
| Job `fix_failed_jobs_uuid_column` | rename `char(36)` → `uuid` | `uuid` esiste già (12 righe) | no-op |
| Notify `update_notification_logs` | 6 `change()` | 0 righe | sicura |
| User `create_users` | first/last_name, password varchar(191) → string(255) nullable | 65 utenti | allargamento, sicura |
| User `create_users` | `dropPrimary(['id'])` + `string('id', 36)->nullable()` se tipo `uuid` | `id` varchar(50): blocco saltato | **rischio latente** |

Verifica dopo i batch 45-46: 65 utenti, 12 failed_jobs; indici presenti: `authentication_logs_login_at_successful_index`,
`authentication_logs_created_at_index`, `socialite_users_provider_index`, `socialite_users_user_id_index`,
`role_has_permission_role_permission_index`, `role_has_permission_permission_role_index`.

### Consequences

* Rischio latente per 0413/Marco: su un DB dove `users.id` è tipo `uuid` (PostgreSQL) il blocco toglie la PK e rende
  `id` nullable con FK disattivate. Da rimuovere o limitare a solo rendere `id` varchar senza `nullable()`.

### Confirmation

- Query read-only (tinker, `Schema::getColumns/getIndexes`, `count()`), `migrate:status`: 0 pendenti.
- Nessun Pest: solo lettura di schema/dati, nessun codice modificato in questa story.

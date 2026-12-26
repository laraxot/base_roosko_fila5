---
updated: 2026-12-16
title: "Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner — fusione e gate"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0004-one-model-one-migration.md
  - ../adr/0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
qmd: "story 0413 migrazioni add update fix vietate create owner tableUpdate timestamp nuovo gate MigrationsOnlyCreateOwnerTest dati sacri migrate batch 45"
---

# Migrazioni: niente add_/update_/fix_, solo create_{modello}_table owner

## Context and Problem Statement

Marco: `php artisan migrate`, sistemare le segnalazioni; `User/.../2026_11_04_220000_add_query_supporting_indexes.php`
non rispetta le convenzioni (un file per 3 modelli, nome non derivato dal modello). Dati sacri.

Stato reale (2026-12-16 ~13:05): le 24 migrazioni pendenti risultano già eseguite nel batch 45 (lanciate da
altri prima di me); integrità verificata in sola lettura: `users` 65 righe, PK `id` intatta, 0 id null.
User è in carico a un altro agente (story User 0312, ADR User 0009, lock 13:06).

**Fonte:** ADR Xot 0004 ammette «successive migrazioni additive», il wiki (`rules/migrations.md`) le vieta salvo
hotfix da fondere subito; nessun test lo fa rispettare. Restano 12 file fuori regola fuori da User.

## Decision Drivers

* Una migrazione per modello, nome dal modello (`XotBaseMigration::getModelClass()` lo risolve dal file).
* Dati sacri: solo modifiche idempotenti, nessun drop, nessun `migrate:fresh`/`--force`.

## Considered Options

1. Lasciare i file `add_/update_/fix_` (già eseguiti).
2. Fonderli nella create owner (timestamp nuovo per farla rigirare, `tableCreate` no-op, aggiunte in `tableUpdate`
   con guardie) e cancellarli; gate di architettura.

## Decision Outcome

Opzione 2 (ADR Xot 0075).

| Modulo | File da fondere |
|---|---|
| Activity | `2026_02_13_171410_fix_causer_id_to_uuid` |
| Incentivi | `2024_12_13_000007_update_activities_table` |
| Job | `2026_12_14_000001_fix_failed_jobs_uuid_column` |
| Lang | `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`, `update_user_id_uuid_on_translations_table` |
| Notify | `update_notification_logs_table`, `update_mail_templates_table`, `update_notification_types_table` |
| Rating | `add_percentage_to_rating_morph_table`, `add_percentage_to_rating_morph_table_on_rating_connection` |

### Consequences

* La create owner rigira una volta sul DB esistente: deve essere idempotente (verificata con `--pretend`).

### Confirmation

- [x] Fuse 22 migrazioni `add_/update_/fix_` nella create owner (`git mv` a `2026_12_16_14xxxx`): Lang (posts,
  translations), Notify (notification_logs, mail_templates, notification_types), Activity (activity_log), Job
  (failed_jobs), Rating (rating_morph), Incentivi (activities, activity_employee, employee_project: FK con il nuovo
  `XotBaseMigration::ensureForeignKeys()`), User (users, profiles, team_invitations, oauth_refresh_tokens; teams
  aveva già `owner_id`). Sigma: 2 create con timestamp malformato, `extends Migration`, `down()` con
  `dropIfExists` → `XotBaseMigration` + `tableCreate`, senza down.
- [x] Rischio latente User 0313: tolto `dropPrimary` + `id nullable` + FK disattivate da `create_users`; se `id` è
  `uuid` ora solo `string(36)->change()`.
- [x] `php artisan migrate`: batch 46-50 (in parte lanciati da altri agenti nello stesso momento, il mio: Incentivi
  140300-140302). 0 pendenti. Conteggi prima = dopo: users 65 (PK `id` intatta), profiles 216 (AUTO_INCREMENT),
  teams 42, activity_log 26, incentivi activities 41 / activity_employee 15 / employee_project 19, failed_jobs 12,
  mail_templates 11, authentication_logs 579, import_logs 1. FK Incentivi presenti.
- [x] Gate `MigrationsOnlyCreateOwnerTest` 2/2 verde, `LangFilesParseTest` verde; PHPStan 0 errori sui file toccati.
- [ ] Pest feature `Job/FailedJobsUuidColumnTest`, `User/UserMigrationSyntaxTest`: non eseguibili qui (guardia: DB
  `10.100.200.53` non locale).

## Handoff / fase 2

* 33 tabelle con più create nello stesso modulo (elenco nel gate, da svuotare: es. Notify mail_templates 9, User
  users/teams 7).
* `users.lang`: `add_lang_column` dichiarava `string(5)`, create e DB hanno 3: decidere se servono `pt_BR`.
* `team_invitations`: sul DB manca `uuid` e `team_id` è bigint NOT NULL invece di string(36) (drift da capire).
* `migrate --pretend` non valuta `hasTable` (mostra `create table` anche se verrà saltato).
* Il sync `merge_remote_repo` ha committato WIP come «.» (Xot `4d394efd`, User `548b19dcc`): lavoro intatto.

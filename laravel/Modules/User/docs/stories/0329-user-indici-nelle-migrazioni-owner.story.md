---
title: "Indici User nelle migrazioni owner e migrate in produzione"
type: story
status: review
priority: P1
created: 2026-12-16
updated: 2026-12-16
module: User
repository: "https://github.com/laraxot/module_user_fila5.git"
github_issue: null
github_discussion: null
epic: ../../../Xot/docs/adr/0004-one-model-one-migration.md
related:
  - ../../../../../docs/stories/0154-produzione-500-merge-dev-master-vendor.story.md
  - ../../../Xot/docs/adr/0004-one-model-one-migration.md
  - ../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md
tags: [bmad, migrazioni, indici, produzione, dati-sacri]
qmd: "user indici migrazione owner add_query_supporting_indexes ensureIndexes myisam 1071 migrate produzione"
---

# Indici User nelle migrazioni owner e migrate in produzione

Fase BMAD: Dev, poi Review. Host 10.100.200.15 (produzione): Pest non eseguito, vedi "Verifica".

## Richiesta

L'utente ha chiesto di lanciare `php artisan migrate` in produzione, correggere ogni errore senza perdere
dati (mai `migrate:fresh`, mai `--force`, mai `RefreshDatabase`) e correggere
`Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php`, che non rispetta le
convenzioni.

## Cosa non andava nella migrazione

- Nome fuori regola: non `create_{modello}_table`, quindi `XotBaseMigration` non ricava il modello e
  serviva `$model_class` come pezza (`AuthenticationLog`, anche se la migrazione toccava altre due tabelle).
- Un file per tre modelli (`authentication_logs`, `socialite_users`, `role_has_permission`): vietato da
  ADR Xot 0004 e dalla regola "un modello = una migrazione".
- Si rompeva in produzione: alle 13:02:30 del 2026-12-16 ha creato gli indici di `authentication_logs` e poi
  e' fallita con `1071 Specified key was too long; max key length is 1000 bytes` su
  `socialite_users (provider, provider_id)`. Schema a meta', non descritto da nessun file.
- I tre modelli avevano anche migrazioni `create_*` duplicate.

## Cosa e' stato fatto

1. Lette tutte le 27 migrazioni pendenti e lo stato reale del DB (solo `information_schema` e `count`).
   Ogni `->change()` cadeva su tabelle vuote (`posts`, `translations`, `notification_logs`) o su tipi
   identici (`users.first_name/last_name` gia' `varchar(191)`, lunghezza massima 10). Il ramo
   `dropPrimary` di `create_users_table` non scatta: `users.id` e' `varchar(50)`, non `uuid`.
   `migrate --pretend` non serve con `XotBaseMigration`: simula anche `hasTable()` e mostra solo `create`.
2. Backup prima del migrate, con `mysqldump --single-transaction` delle tabelle alterate:
   `laravel/storage/app/db-backup-before-migrate-0155/` (permessi 700/600).
3. Indici spostati nelle migrazioni owner, con `$this->ensureIndexes([$this->getTable() => ...])`:
   - `2026_12_16_130000_create_authentication_logs_table.php`: sostituisce i duplicati
     `2024_01_01_000001/000002_create_authentication_log_table.php`. Indice morph `k_authenticatable`,
     quello presente nei DB reali.
   - `2026_11_12_120002_create_socialite_users_table.php` (ancora pendente, modificato senza rinominarlo):
     tolto `$model_class`, sostituisce `2023_01_01_000003_create_socialite_user_table.php`.
     Indice solo su `provider_id`, perche' l'indice composto non entra nei 1000 byte di MyISAM utf8mb4.
   - `2026_12_16_130001_create_role_has_permission_table.php`: rinominata in avanti da
     `2026_07_27_161002_...`, sostituisce `2023_01_01_000010_create_role_has_permissions_table.php`.
   - Eliminato `2026_11_04_220000_add_query_supporting_indexes.php`. I file tolti restano nella storia git
     del root (commit `9d8b6a8c78`). Il ledger `migrations` conserva le righe di quelli gia' eseguiti.
4. `php artisan migrate --no-interaction`, senza `--force` (`APP_ENV=local` su questo host, quindi nessuna
   richiesta di conferma). Batch 44: 14 migrazioni ok, poi errore 1071 sull'indice socialite. Corretto,
   batch 45: 14 migrazioni ok. `migrate:status`: nessuna pendente.

## Esito sui dati

Confronto prima/dopo (`/tmp/migcheck/state-before.txt`, `state-after.txt`): righe invariate su tutte le
tabelle controllate (`users` 65, `authentication_logs` 627, `mail_templates` 11, `failed_jobs` 12,
`team_invitations` 1, `role_has_permission` 1). Cambiano solo colonne nullable aggiunte, tipi resi
nullable su tabelle vuote e indici nuovi. Su `progressione_new`: `ratings` 3 righe, `rating_morph` 0,
`peso_rating` creata vuota. `ratings.parent_id` ora esiste: risolve
`Unknown column 'ratings.parent_id'` delle 13:01:51.

Limite del backup: `ratings` e `rating_morph` sono stati salvati dal DB `ptv_lara` (connection
`progressioni`), ma il modello usa `progressione` (`progressione_new`). Per quelle due tabelle non c'e' un
dump di prima; `RatingData::updateColumns` contiene solo aggiunte (nessun drop, rename o change).

## Verifica

- PHPStan sui tre file di migrazione: 0 errori. Pint: ok.
- Guardia Pest scritta: `Modules/User/tests/Unit/Database/IndexesLiveInOwnerMigrationTest.php` (una sola
  `create_*` per i tre modelli, nessun file trasversale, ogni `$this->ensureIndexes()` sulla propria
  tabella). **Non eseguita**: host 10.100.200.15, Pest vietato. Logica controllata con uno script PHP che
  legge solo file: verde. Da eseguire in sviluppo.
- HTTP: `/admin/login` 200, `/` 302.
- Segnalazione utente `GET /progressioni/admin/schedas/11074/compila1` con
  `Unknown column 'ratings.parent_id'` (13:01:51, prima del migrate): la stessa query
  `select * from ratings where parent_id in (1, 2, 3)` ora gira (colonna aggiunta da
  `2026_12_09_100001_create_ratings_table`, batch 45). Pagina autenticata non riaperta da qui: niente
  richieste che possono scrivere in produzione. Nessun errore nel log dopo le 13:10.

## Seguito del 2026-12-16 pomeriggio

- **Lavoro doppio.** Un altro agente ha fatto lo stesso spostamento su `laraxot/dev`
  (story `0312-fold-query-indexes-into-owner-migrations`, commit `80a954b9a4`, `afa4667e93`), con gli stessi
  timestamp. Il merge `8477120ae8` ha committato marker di conflitto in
  `create_authentication_logs_table` e `create_socialite_users_table` e ha aggiunto un secondo
  `2026_12_16_130001_create_role_has_permissions_table.php` (plurale, pendente). Risolto tenendo la versione gia'
  applicata in produzione: la versione dev usava l'indice composto `(provider, provider_id)` (errore 1071 su
  MyISAM) e il nome morph `k_auth_log_morph`, diverso da quello reale. Il plurale e' stato eliminato; lo
  singolare e' nel ledger (batch 45). Nessun altro marker nel codice runtime.
- **500 su `compila1`: `file_put_contents(.../Modules/Progressioni/lang/it/scheda.php): Permission denied`.**
  AutoLabel scrive le chiavi lang mancanti durante il render. I file ripristinati con `git archive`
  (story 0154) erano `msottana:msottana 664`, mentre PHP-FPM gira come www-data: 3075 file lang su 3079 non
  scrivibili. Corretto con `chmod o+w` su file e cartelle `lang` di Modules e Themes (le cartelle erano gia'
  777). Senza root non si puo' fare `chown www-data`.
- **Terzo migrate (batch 46).** Eseguite `2026_12_16_140400_create_users_table`, `140401_create_profiles_table`,
  `140402_create_team_invitations_table`, `140403_create_oauth_refresh_tokens_table`, scritte dall'altro agente
  (rinomine in avanti). Errore di processo: lette dopo l'esecuzione, perche' `migrate:status --pending | tail -2`
  mostrava solo l'ultima. Verifica a posteriori: `dropPrimary` di profiles e' commentato, `ensureAutoIncrementId`
  agisce solo su id stringa e tabella vuota; `users` 65, `profiles` 216 (id max 216, PK intatta),
  `team_invitations` 1, `oauth_refresh_tokens` 0. Nessun dato perso. Lezione: elencare SEMPRE tutte le pendenti
  subito prima del migrate, mai con `tail`.

## Aperto

- I moduli non hanno un proprio `.git` (story 0154), ma il root su `master` traccia di nuovo
  `laravel/Modules` (21680 file): le modifiche sono committate nel root. Da riportare anche in
  `module_user_fila5` e `module_xot_fila5` quando i cloni ADR 0009 saranno al loro posto.
- Altre migrazioni pendenti appena eseguite violano la stessa regola e restano da consolidare nelle owner:
  Lang `update_posts_table`, `update_user_id_uuid_on_posts_table`, `update_translations_table`,
  `update_user_id_uuid_on_translations_table` (piu' due `create_*` con lo stesso timestamp); Notify
  `update_notification_logs_table` (passa a `ensureIndexes` il nome tabella letterale),
  `update_mail_templates_table`, `update_notification_types_table`; User `add_user_id_to_team_invitations_table`,
  `fix_access_token_id_on_oauth_refresh_tokens_table`, `add_filament_app_authentication_to_users_table`
  (gia' rimosso due volte, #297 e #305), `add_otp_expires_at_to_users_table`,
  `add_app_authentication_columns_to_users_table`; Job `fix_failed_jobs_uuid_column`. Debito piu' ampio:
  10 file `create_users_table`, 7 `create_mail_templates_table`.
- `update_user_id_uuid_on_posts_table` e `..._on_translations_table` fanno `bigint -> uuid` senza la guardia
  di `convertUserIdToUuidIfLegacyBigint()`: oggi innocue (tabelle vuote, gia' eseguite), ma da non copiare.
- Le tabelle della connection `user` sono MyISAM (niente transazioni, niente FK). Passare a InnoDB e' una
  decisione dell'utente.

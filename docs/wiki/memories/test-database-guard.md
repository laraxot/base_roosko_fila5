---
title: "TestDatabaseGuard: i test usano solo database con «test» nel nome"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "TestDatabaseGuard xot test database sqlite nome test DB_DATABASE_USER test_user env testing"
---

# TestDatabaseGuard

## Cosa fa

`Modules/Xot/tests/Support/TestDatabaseGuard.php` (chiamato da `XotBaseTestCase`) rifiuta di avviare i test se una connessione configurata punta a un database sqlite su file il cui nome non contiene `test` (es. `test_data`, `roosko_test`). Serve a non toccare mai il database vero.

## Conseguenza per Roosko

La connessione `user_sqlite` (`config/local/roosko/database.php`) usa `DB_DATABASE_USER`, che per difetto vale `roosko_user`, cioè il database vero. Per questo:
- la CI scrive `DB_DATABASE_USER=test_user` nel `.env.testing` che genera;
- in locale si passa la stessa variabile d'ambiente (vedi [ripresa del contesto](../project/context-recovery.md#verifiche)).

Il `.env.testing` versionato usa MariaDB con database `_test`: non va sovrascritto.

`user_sqlite` risolve il percorso come la connessione `sqlite` (`:memory:`, percorso assoluto o nome in `database/`).

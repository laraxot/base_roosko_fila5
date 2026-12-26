---
title: "Ogni modello persistente ha una migrazione owner"
type: decision
status: accepted
superseded-partially-by: ./0075-niente-migrazioni-add-update-fix-solo-create-owner.md
created: 2026-11-23
updated: 2026-12-16
decision-makers: [team Laraxot]
issues: []
qmd: "0004 one model migration ogni modello indici ensureIndexes owner myisam 1000 byte bump timestamp"
---

# Ogni modello persistente ha una migrazione owner

## Contesto

In una struttura modulare la tabella deve avere un proprietario riconoscibile.
Più migrazioni `create` o migrazioni sparse in moduli diversi fanno divergere
schema, modello e connessione; il problema emerge spesso solo su un database
nuovo o nello scratch test.

## Driver della decisione

- ownership esplicita del modello e della tabella;
- una sola fonte per la creazione dello schema;
- migrazioni additive e ri-eseguibili secondo le regole del progetto;
- risoluzione automatica del modello tramite `XotBaseMigration` quando possibile;
- audit statico semplice e ripetibile.

## Alternative scartate

- una migrazione `create` per ogni modulo che usa il modello;
- una migrazione monolitica per più modelli non appartenenti allo stesso aggregate;
- correggere lo schema direttamente nel database senza una migrazione owner.

## Decisione

Per ogni modello Eloquent persistente nuovo si crea una migrazione owner nel
modulo che possiede il modello: una sola migrazione di creazione per quel modello. Le modifiche
successive non creano file `add_/update_/fix_`: spostano la create a un timestamp nuovo (ADR 0075).
Il nome segue `YYYY_MM_DD_HHMMSS_create_<modello_plurale>_table.php` per la
creazione canonical (il timestamp serve al ledger Laravel, non al nome ADR), la
cartella canonica è `database/migrations/` minuscola e la migrazione usa
`XotBaseMigration` quando il contratto del modulo lo richiede.

## Evoluzione dello schema e indici (2026-12-16)

La frase «successive migrazioni additive» della decisione sopra va letta in modo stretto: l'evoluzione
dello schema di un modello sta **dentro** la sua migrazione `create_*`, nel blocco `tableUpdate()` con
guardie `hasColumn()`, e il file si rinomina con un timestamp nuovo perche' Laravel lo riesegua. Niente
`add_*`, `update_*`, `fix_*`: registrano nel ledger `migrations` nomi da cui `XotBaseMigration` non
ricava il modello.

Gli indici seguono la stessa regola. Si dichiarano nella migrazione owner con
`$this->ensureIndexes([$this->getTable() => [...]])`: la tabella viene dal modello, l'indice gia'
presente (anche con altro nome sulle stesse colonne) viene saltato, niente `down()`. Una migrazione che
aggiunge indici a piu' modelli insieme e' vietata: e' la «migrazione monolitica per piu' modelli» delle
alternative scartate.

Caso sorgente: `Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php`
toccava `authentication_logs`, `socialite_users` e `role_has_permission`. In produzione e' fallita a
meta' (indici di `authentication_logs` creati, poi errore 1071), lasciando lo schema in uno stato non
descritto da nessun file. Gli indici ora stanno in `2026_12_16_130000_create_authentication_logs_table.php`,
`2026_11_12_120002_create_socialite_users_table.php` e
`2026_12_16_130001_create_role_has_permission_table.php`; story:
[user-indici-nelle-migrazioni-owner](../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#0329-user-indici-nelle-migrazioni-owner-story-1157245cbe).

Limite pratico: le tabelle legacy sulla connection `user` sono MyISAM utf8mb4, chiave massima 1000 byte.
Due `varchar(191)` in un indice composto valgono 1528 byte e MySQL rifiuta l'indice (errore 1071).
Prima di un indice composto su stringhe controllare engine e lunghezze; cambiare engine e' una decisione
dell'utente, non della migrazione.

## Conseguenze

- Buono: ownership, connessione e schema sono rintracciabili.
- Buono: i test possono verificare una sola migrazione owner per tabella.
- Cattivo: il legacy può contenere doppioni o modelli senza tabella; si corregge con audit e migrazioni forward-only, mai con cancellazioni distruttive automatiche.

## Conferma

- `Modules/Fixcity/tests/Unit/MigrationConventionsTest.php` verifica soltanto che `ticket_subscribers` abbia una sola migrazione owner con la forma attesa; la regola generale «un modello, una migrazione» non ha oggi un test (proposta: un test di architettura nel modulo Xot che confronta modelli e migrazioni);
- prima di una migrazione si controllano modello, tabella, connessione e caller;
- riferimenti: migration filename rule (riferimento non presente in questo checkout),
  [one migration per model](../../../../../docs/ai-agents/rules/one-migration-per-model.md)
  e [XotBaseMigration](../../app/Database/Migrations/XotBaseMigration.php).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/XotMigrationUuidModelClassCoverageTest.php` copre la
  risoluzione del modello da parte di `XotBaseMigration` (`Modules/Xot/app/Database/Migrations/XotBaseMigration.php`).
- Non esiste un test generale che verifichi nome e unicità delle migrazioni di creazione per modello: la verifica è la
  revisione con `rg --files laravel/Modules -g '*create_<tabella>_table.php'`.
- `cd laravel && vendor/bin/pest Modules/User/tests/Unit/Database/IndexesLiveInOwnerMigrationTest.php` copre il
  caso degli indici nel modulo User: una sola `create_*` per i tre modelli e ogni `ensureIndexes()` sulla propria
  tabella.

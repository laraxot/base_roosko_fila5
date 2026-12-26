---
title: "database:restore — ripristinare una connessione da un archivio di backup"
type: guide
status: active
created: 2026-12-15
updated: 2026-12-15
module: Xot
issues:
  - https://github.com/laraxot/module_quaeris_fila5/issues/169
  - https://github.com/laraxot/module_quaeris_fila5/issues/73
related:
  - ../../../../docs/audit/runbook-dr.md
  - ../app/Console/Commands/DatabaseRestoreCommand.php
  - ../app/Actions/Backup/InspectBackupArchiveAction.php
  - ../app/Actions/Backup/VerifyBackupDumpAction.php
qmd: "database:restore ripristino backup zip db-dumps gzip CRC32 trailer produzione conferma --force --dry-run mysql defaults-extra-file"
---

# `database:restore`

Ripristina **una** connessione MySQL da un archivio prodotto da `backup:run`
(`spatie/laravel-backup`). La procedura completa di disaster recovery, con gli altri scenari,
resta in [`docs/audit/runbook-dr.md`](../../../../docs/audit/runbook-dr.md): questa pagina
descrive solo il comando.

## Uso

```bash
# Che cosa contiene l'archivio, senza scrivere niente:
php artisan database:restore ./archivio.zip --connection=mysql --dry-run

# Ripristino (una connessione per volta):
php artisan database:restore ./archivio.zip --connection=mysql
```

| Opzione | A che serve |
|---|---|
| `--connection=` | la connessione da ripristinare; di difetto quella di default |
| `--dump=` | la voce dello zip, quando il nome della connessione non basta a sceglierne una sola |
| `--password=` | la password dell'archivio; di difetto `BACKUP_ARCHIVE_PASSWORD` |
| `--dry-run` | verifica e dice che cosa farebbe, senza scrivere |
| `--force` | obbligatoria in produzione, **insieme** alla conferma scritta |

## Che cosa verifica, e che cosa no

Prima di scrivere:

1. `InspectBackupArchiveAction` apre lo zip in sola lettura, elenca le voci sotto `db-dumps/`,
   apre ogni dump con la password e ne riconosce la firma (gzip o SQL in chiaro). Un archivio
   senza dump, con un dump vuoto o che non si decifra non arriva al passo successivo.
2. `VerifyBackupDumpAction` rilegge il dump **estratto** per intero. Per un gzip confronta i byte
   decompressi e il CRC32 con i due numeri che gzip scrive negli ultimi otto byte del file.

Il secondo passo esiste perché il flusso `compress.zlib://`, da solo, **non segnala un file
troncato**: restituisce quello che riesce a decomprimere e finisce senza errore (misurato:
70.977 byte su 130.000 attesi, `fread` mai falsa). Chi si fidasse della sola lettura
ripristinerebbe mezzo database credendo di averlo ripristinato tutto.

Un dump **in chiaro** non porta con sé niente da confrontare: di quello si verifica solo che
abbia byte, e il comando non pretende di più.

Non verificato, e va saputo: che il contenuto del dump sia *coerente* (uno schema vecchio resta
uno schema vecchio), e che l'archivio sia quello giusto. Lo dice `backup:list`, non questo
comando.

## Perché in produzione serve una conferma scritta

In produzione il comando pretende `--force` **e** il nome del database digitato alla richiesta di
conferma. Senza terminale — cron, CI, uno script — la domanda non riceve risposta e il comando
esce senza aver scritto: un ripristino non deve mai partire da solo.

## Credenziali

Il comando non mette mai utente e password nella riga di comando: li scrive in un file di opzioni
MySQL dentro una cartella temporanea creata a `0700`, che cancella alla fine. Su `ps` la riga di
comando la legge chiunque; è il debito noto del percorso legacy `database:backup`, e qui non si
ripete.

## Dopo il ripristino

Il comando stampa quanto è durato. Quel numero va registrato, con l'esito, in
[`docs/audit/dr-test-log.md`](../../../../docs/audit/dr-test-log.md): è l'evidenza che REQ-35
chiede, e l'unico modo di sapere se l'RTO di 12 ore lavorative è sostenibile invece di dichiararlo.

## Prove

- `tests/Unit/Backup/InspectBackupArchiveActionTest.php`
- `tests/Unit/Backup/VerifyBackupDumpActionTest.php`

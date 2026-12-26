---
document_type: story
updated: 2026-12-15
title: "Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/73
status: external-blocked
date: 2026-12-11
owner_module: Xot
classification: external-blocked
---

## Contesto

REQ-31/32: RPO non superiore a 24 ore, backup almeno giornaliero, conservazione minima 24 mesi.
Il backup che conta è `spatie/laravel-backup` (retention 730 giorni / 104 settimane / 24 mesi,
schedule `backup:clean` / `backup:run` / `backup:monitor`). Retention, schedule, password
dell'archivio e bucket non si ricalibrano qui: restano fuori dal codice.

`database:backup` è il comando legacy, non schedulato. Il suo scopo residuo è non spacciare
per riuscito un dump che non c'è.

## Decisione

Nessuna dipendenza nuova. Il percorso schedulato non si tocca.

Leggere `$returnVar` e scartare il file di 0 byte non chiude il buco. La pipeline è
`mysqldump ... | gzip > file`. PHP `exec()` la esegue con `/bin/sh` senza `pipefail`:
se mysqldump fallisce e gzip riesce, l'exit della pipeline è 0. Gzip di uno stdout vuoto
scrive comunque l'header, quindi il file non è vuoto e il comando dice successo.

La stringa passata a `exec()` è `set -o pipefail; ` più la pipeline di prima, restituita
da `dumpCommand()`. Se mysqldump fallisce, l'exit è il suo e `handle()` restituisce
`FAILURE`. La password resta in argv: debito già noto del percorso legacy. Il backup
schedulato non mette credenziali sulla riga di comando.

## Implementazione

- [`DatabaseBackUpCommand.php`](../../app/Console/Commands/DatabaseBackUpCommand.php):
  `dumpCommand()` costruisce la pipeline con il prefisso `set -o pipefail; `.
  `handle()` rifiuta ancora exit diverso da 0 e file assente o di 0 byte.
- Test unitario, senza lanciare mysqldump:
  [`DatabaseBackUpCommandTest.php`](../../tests/Unit/Console/DatabaseBackUpCommandTest.php)
  verifica che la stringa contenga `set -o pipefail` e la pipe verso gzip.

## Verifica

1. Pint e PHPStan sui file toccati.
2. Pest sul test unitario (nessun server MySQL, il comando non viene eseguito).
3. Resta fuori: bucket in UE, password dell'archivio custodita fuori dal bucket,
   primo backup di produzione, prova di restore.

## Collegamenti

- [Issue #73](https://github.com/laraxot/module_quaeris_fila5/issues/73)
- [DatabaseBackUpCommand](../../app/Console/Commands/DatabaseBackUpCommand.php)

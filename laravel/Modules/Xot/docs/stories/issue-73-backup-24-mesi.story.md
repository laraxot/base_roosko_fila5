---
title: "Issue #73 — Backup giornaliero con conservazione di 24 mesi (REQ-31/32)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/73
status: external-blocked
date: 2026-12-11
owner_module: Xot
classification: external-blocked
---

## Contesto

REQ-31/32: RPO <= 24h, backup almeno giornaliero con conservazione minima 24 mesi.
Codice gia' presente (spatie/laravel-backup, retention 730d/104w/24m, scheduling 01/02/03
con onOneServer). Residuo in reconciliation: external-blocked — storage UE, scheduler reale,
alert, cifratura e restore non dimostrati.

## Decisione

Nessuna nuova dipendenza ne' ricalibratura della retention (gia' conforme). Si chiude il
buco residuo in codice nel comando legacy `database:backup`, che ignorava l'esito di
mysqldump: ora exit != 0 o file vuoto/assente => `self::FAILURE` con messaggio, exit 0 =>
`self::SUCCESS`. Il resto e' hosting: runbook con le cinque azioni esterne ed evidenze
richieste.

## Implementazione

- `Modules/Xot/app/Console/Commands/DatabaseBackUpCommand.php` (modificato): handle(): int,
  controllo exit code + file non vuoto (con clearstatcache), messaggi error/info.
- `Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (nuovo, non
  eseguito): host mysql irraggiungibile => exit code 1.
- `Modules/Xot/docs/backup/runbook-73-backup-giornaliero.md` (nuovo): stato verificato +
  azioni hosting con evidenze.

## Verifica (integrazione centrale)

1. `php -l` sul comando e sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Feature/Console/Issue73DatabaseBackupExitCodeTest.php` (richiede mysqldump).
3. Hosting: impostare `BACKUP_DISK_DRIVER=s3` + bucket UE, `BACKUP_ALERT_EMAIL`, primo
   `backup:run` di produzione con output salvato come evidenza.

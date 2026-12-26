---
document_type: story
title: "Due check, un solo valore, due verdetti opposti: e la conservazione a 24 mesi che nessuno misurava"
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "550"
slug: una-regola-sola-sui-destinatari-e-la-conservazione-misurata
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/73'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
created: 2026-12-16
updated: 2026-12-16
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/BackupConfigurationCheck.php
  - ../../../app/Actions/Health/GetContinuityAlertingProblemsAction.php
  - ../../../app/Checks/ContinuityAlertingCheck.php
  - ../../../tests/Unit/Health/BackupConfigurationCheckTest.php
  - ../../../../../../docs/audit/metodo-calcolo-disponibilita.md
qmd: "BACKUP_ALERT_EMAIL segnaposto dominio riservato localhost invalid conservazione 24 mesi keep_daily_backups_for_days delete_oldest_backups_when_using_more_megabytes_than MaximumAgeInDays RPO REQ-31 REQ-32 issue 73"
---

# Due check, un solo valore, due verdetti opposti

## Context and Problem Statement

`backup.notifications.mail.to` e' l'indirizzo a cui arriva «il backup di stanotte e' fallito».
Lo guardavano **due** controlli di salute, con **due regole diverse**:

- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` lo passa a
  `GetContinuityAlertingProblemsAction`, che riconosce i domini riservati **per elenco** (RFC 2606 e
  6761): `example.com/.net/.org` con i loro sottodomini, piu' i TLD `.test`, `.example`, `.invalid`,
  `.localhost`, e anche il dominio nudo `localhost`;
- `Modules/Xot/app/Actions/Health/BackupConfigurationCheck.php` aveva una regola propria,
  `/@example\.(com|org|net)$/i`.

Misurato il 2026-12-16 sull'applicazione in esecuzione (ambiente `production`, check eseguito a
mano): sullo stesso valore `ops@ente.invalid` il primo diceva **errore** e il secondo **ok**. Idem
per `root@localhost`, per `ops@sub.example.com` e per qualunque indirizzo malformato, che la regex
non guardava affatto. La fixture «configurazione sana» del test usava proprio
`sistemi@enteprova.invalid`, cioe' un indirizzo che non recapita, per dire che la configurazione
andava bene.

Due verdetti opposti sono peggio di nessun verdetto: chi legge l'avviso del backup si ferma al piu'
indulgente, e il REQ-31 («RPO <= 24 ore») poggia su un allarme che nessuno riceve.

Accanto, due cose che il REQ-32 chiede e che **nessuno misurava**:

- la conservazione minima di **24 mesi** era solo un commento in `laravel/config/backup.php:166-174`.
  Abbassare `keep_daily_backups_for_days`, o mettere un tetto di spazio, viola il requisito in
  silenzio: il sintomo arriva il giorno in cui un gestore chiede un backup di venti mesi prima, e
  l'art. 11 delle Norme Tecniche da' **20 giorni** per produrre l'evidenza;
- `MaximumAgeInDays` di `monitor_backups` e' cio' che trasforma «il backup non gira piu'» in un
  allarme. A 1 sorveglia un RPO di 24 ore; a 7 il monitor dice «sano» per una settimana di backup
  mancati, cioe' per un RPO di sette giorni.

## Decision Drivers

- Una regola, un proprietario: chi decide se un destinatario recapita e' una classe sola.
- Un requisito non misurato non e' un requisito: e' un commento.
- Il check legge **solo** la configurazione, come prima: nessun disco, nessun database, nessuna rete.
- Fuori produzione resta `ok`: in sviluppo il disco locale e l'indirizzo di esempio sono la scelta
  giusta, e un check che fallisse sempre terrebbe `/health` a 503 togliendo al monitor esterno la
  capacita' di distinguere un guasto da una configurazione che non lo riguarda.

## Decision

1. `GetContinuityAlertingProblemsAction::problemiIndirizzi()` diventa **pubblica** ed e' l'unico
   posto in cui si decide se un destinatario di avviso recapita. `BackupConfigurationCheck` la
   chiama; la regex se ne va.
2. `BackupConfigurationCheck::retentionProblems()` misura la conservazione dalla strategia di
   pulizia. I periodi di `DefaultStrategy` sono **consecutivi**, non sovrapposti (verificato in
   `vendor/spatie/laravel-backup/src/Tasks/Cleanup/Strategies/DefaultStrategy.php`,
   `calculateDateRanges()`: `weekly` parte dalla fine di `daily`, `monthly` dalla fine di `weekly`, e
   `removeBackupsOlderThan($yearly->endDate())` cancella tutto cio' che e' piu' vecchio della somma).
   Oltre `keep_all` + `keep_daily` pero' resta **un backup a settimana**, poi uno al mese: siccome il
   REQ-32 chiede «backup almeno giornaliero … con conservazione minima di 24 mesi», la copertura che
   conta e' quella **giornaliera**, e la soglia e' 730 giorni.
3. Lo stesso metodo segnala il tetto di spazio
   (`delete_oldest_backups_when_using_more_megabytes_than`): con un valore positivo la pulizia
   cancella i piu' vecchi appena lo spazio si riempie, prima dei 24 mesi; con **0**
   `DefaultStrategy::shouldRemoveOldestBackup()` e' sempre vero e resta solo il backup piu' recente.
4. `BackupConfigurationCheck::recoveryPointProblems()` pretende `MaximumAgeInDays <= 1` su ogni
   monitor, e segnala sia la sua assenza sia l'assenza di `monitor_backups`.

## Consequences

- Un indirizzo di avviso che non recapita fa fallire **entrambi** i check, con lo stesso motivo.
- La configurazione del repository continua a passare: 7 + 730 = 737 giorni di giornalieri, nessun
  tetto di spazio, `MaximumAgeInDays` a 1. Il check non cambia il verdetto di oggi; impedisce che
  cambi domani senza che nessuno se ne accorga.
- Il messaggio unito non esce piu' con il doppio punto: i problemi che arrivano dall'azione hanno
  gia' il punto finale, quelli del check no.
- Restano fuori dal codice, e vanno **ottenuti**, non implementati: bucket in UE con credenziali
  (oggi la destinazione e' locale), password dell'archivio custodita fuori dal bucket, indirizzo vero
  in `BACKUP_ALERT_EMAIL`, primo backup di produzione con evidenza.

## Verifiche

- `./vendor/bin/phpstan analyse Modules/Xot/app/Actions/Health Modules/Xot/app/Checks
  Modules/Xot/tests/Unit/Health` → `[OK] No errors`.
- `php artisan about --only=environment` → l'applicazione si avvia (e' il controllo che il
  2026-12-15 ha scoperto il doppio `ContinuityAlertingCheck` che impediva il boot).
- `./vendor/bin/pint --dirty` sui file toccati.
- Le sette regole provate **eseguendo il check sull'applicazione avviata**, una configurazione per
  volta: indirizzo `.invalid`, `root@localhost`, indirizzo malformato, 37 giorni di giornalieri,
  tetto a 5000 MB, tetto a 0, strategia assente, `MaximumAgeInDays` a 7, `health_checks` vuoto,
  `monitor_backups` vuoto. Ciascuna produce il proprio messaggio.
- **Pest non e' eseguibile in questo ambiente**: esce 0 senza stampare nessun risultato (story 225).
  I test aggiunti a `BackupConfigurationCheckTest.php` non sono stati visti passare da un runner.

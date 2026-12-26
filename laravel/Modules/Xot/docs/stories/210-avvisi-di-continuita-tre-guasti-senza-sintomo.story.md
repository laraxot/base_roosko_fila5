---
title: "Avvisi di continuita' in produzione: tre guasti che non hanno sintomo"
type: story
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "210"
slug: avvisi-di-continuita-tre-guasti-senza-sintomo
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/73'
created: 2026-12-15
updated: 2026-12-15
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/GetContinuityAlertingProblemsAction.php
  - ../../../app/Checks/ContinuityAlertingCheck.php
  - ../../../app/Actions/Health/GetHealthChecksAction.php
  - ../../../tests/Unit/Health/GetContinuityAlertingProblemsActionTest.php
  - ../../../../../../docs/audit/metodo-calcolo-disponibilita.md
qmd: "HEALTH_ALERT_EMAIL BACKUP_ALERT_EMAIL ops@example.com BACKUP_DISK_DRIVER local health check produzione destinatario avvisi REQ-29 REQ-31 issue 167 73"
---

# Avvisi di continuita' in produzione: tre guasti che non hanno sintomo

## Context and Problem Statement

REQ-29 (disponibilita' 99,5%) e REQ-31/32 (backup giornaliero, 24 mesi) poggiano entrambi su una catena
di avviso: un controllo fallisce, qualcuno lo viene a sapere, qualcuno interviene. Misurato oggi sul
codice di `dev`, la catena ha tre anelli ancora al valore di esempio:

- `laravel/config/health.php:79` → `env('HEALTH_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/backup.php:120` → `env('BACKUP_ALERT_EMAIL', 'ops@example.com')`
- `laravel/config/filesystems.php:77` → il disco `backup` e' `local` finche' `BACKUP_DISK_DRIVER` non
  vale `s3`

I tre valori **stanno fuori dal repository**: sono variabili d'ambiente del server. Nessun test del
codice puo' accorgersi che in produzione sono rimasti quelli di esempio, e nessuno dei tre guasti ha un
sintomo: un avviso che non recapita non produce niente da guardare, e un backup sul disco del server si
perde esattamente insieme al server che doveva coprire. Finora erano tre caselle non spuntate in due
issue, cioe' una cosa che qualcuno deve ricordarsi.

Dove si vedono quei valori? Solo nell'applicazione in esecuzione.

## Decision Drivers

- un difetto che non ha sintomo va reso rumoroso, o non viene trovato mai
- il verdetto deve essere provabile senza applicazione e senza database (la CI dei due repository e'
  ferma per fatturazione, #62: un test che richiede l'ambiente oggi non gira da nessuna parte)
- in sviluppo `local` e `ops@example.com` sono la configurazione **giusta**: un controllo che fallisse
  sempre terrebbe `/health` a 503 e toglierebbe al monitor esterno la capacita' di distinguere un
  guasto da una configurazione che non lo riguarda
- `mixed` solo come ultima spiaggia; nessuna funzione che fa `return` per far contento l'analizzatore

## Considered Options

- lasciare le tre caselle nelle issue e fidarsi della memoria di chi fa il rilascio
- un test del repository che legga `.env`: non puo' funzionare, i valori di produzione non sono qui
- un health check che in produzione guardi la configurazione viva, con il giudizio in un'azione pura

## Decision Outcome

Chosen option: «health check + azione pura», perche' e' l'unico punto da cui i tre valori si vedono
davvero, e perche' il giudizio resta provabile senza ambiente.

- `Modules/Xot/app/Actions/Health/GetContinuityAlertingProblemsAction.php` — pura: riceve i tre valori e
  restituisce la lista dei problemi. Non legge configurazione, non tocca niente.
- `Modules/Xot/app/Checks/ContinuityAlertingCheck.php` — legge i tre valori dalla configurazione e,
  **solo in produzione**, chiede il verdetto all'azione. Fuori dalla produzione risponde `ok` con
  «fuori produzione».
- Registrato in `GetHealthChecksAction::execute()` con `->hourly()`: e' configurazione, non cambia da un
  minuto all'altro.

E' lo stesso schema di `GetDisasterRecoveryVerdictByMeasurementsAction` + `quaeris:dr:readiness`
(ADR Quaeris `0254-dr-readiness-fail-closed-12-ore-lavorative`): giudizio puro, accesso alla configurazione in
un punto solo.

Un indirizzo e' considerato non recapitabile quando e' vuoto, quando non e' un indirizzo, o quando il
dominio e' riservato agli esempi (RFC 2606 e 6761: `example.com/.net/.org`, `.test`, `.example`,
`.invalid`, `.localhost`). E' la stessa regola di
`Modules/Xot/tests/Unit/Docs/TestDataHasNoRealEmailsTest.php`, applicata all'opposto: li' vieta i domini
veri nelle fixture, qui vieta quelli finti in produzione.

### Consequences

* Good, because tre caselle da ricordare diventano un check rosso sul pannello e su `/health`, e
  l'avviso lo da' la macchina invece che una lista.
* Good, because il verdetto si prova in 1,2 secondi senza applicazione: 19 casi, nessun database.
* Good, because l'ancora al dominio riservato prende anche `admin@quaeris.test`, che a colpo d'occhio
  sembra un indirizzo vero.
* Bad, because il check vede la configurazione, non la posta: un indirizzo vero ma con la casella piena,
  o un SMTP rotto, passa. Quel pezzo lo copre `SmtpCheck`, che e' gia' registrato.
* Neutral, because non sostituisce il bucket in UE ne' il primo backup di produzione (#73): dice solo,
  ad alta voce, che non ci sono.

### Confirmation

```
$ cd laravel && ./vendor/bin/pest --test-directory=Modules/Xot/tests \
    Modules/Xot/tests/Unit/Health/GetContinuityAlertingProblemsActionTest.php --no-coverage
Tests: 19 passed (25 assertions)  Duration: 1.21s
```

Quattro dei 19 casi provano il contrario di quello che serve: `ops@example-srl.it`, `ops@testsrl.it`,
`ops@viveracqua.it` e `ops@example.com.gestore.it` **non** devono essere letti come riservati. Senza
quei casi, un'ancora sbagliata nell'espressione regolare avrebbe fatto fallire il check per un gestore
con un dominio vero, cioe' avrebbe prodotto il rumore che il check deve evitare.

## More Information

Cosa resta, e a chi: gli indirizzi veri per `HEALTH_ALERT_EMAIL` e `BACKUP_ALERT_EMAIL` e il bucket S3
in UE con le sue credenziali li ha chi gestisce la produzione, non il repository. Il check non li
inventa: li pretende, e fino ad allora dice che mancano.

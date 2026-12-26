---
created: 2026-12-15
document_type: story
updated: 2026-12-16
title: "/health non resta a 503 per controlli di servizi che l'applicazione non usa; battito della coda schedulato; storia potata"
status: review
date: 2026-12-15
module: Xot
related:
  - ../issue-167-uptime-runbook-and-provider-request.md
  - issue-167-health-history-and-uptime-evidence.story.md
  - ../../app/Actions/Health/GetHealthChecksAction.php
  - ../../tests/Unit/Health/GetHealthChecksActionTest.php
  - ../../tests/Unit/Deploy/HealthChecksScheduleTest.php
qmd: "health 503 horizon redis flare queuecheck heartbeat model:prune keep_history_for_days REQ-29 disponibilita 99,5 issue 167"
---

# /health non resta a 503 per controlli di servizi che l'applicazione non usa; battito della coda schedulato; storia potata

## Context and Problem Statement

`GET /health` e' `Spatie\Health\Http\Controllers\SimpleHealthCheckController`: risponde 200 solo se **nessun** controllo
dell'ultimo giro e' fallito. Su `dev` `GetHealthChecksAction` registrava sempre `HorizonCheck`, `RedisCheck`,
`RedisMemoryUsageCheck` e `FlareErrorOccurrenceCountCheck`, e `QueueCheck` senza che nessuno scrivesse il battito che
legge. Di conseguenza, in questo progetto:

- Horizon non e' installato (`laravel/horizon` non e' in `composer.lock`) e l'applicazione usa `database` per cache, coda e
  sessione: `HorizonCheck` e `RedisCheck` fallivano a ogni giro;
- `FlareErrorOccurrenceCountCheck` interrogava un servizio esterno con progetto e token vuoti;
- `QueueCheck` legge `health:checks:queue:latestHeartbeatAt.<coda>` dalla cache, scritto solo da
  `health:queue-check-heartbeat`, che nessuno schedulava: «la coda non e' mai girata», per sempre;
- la storia (400 giorni in `config/health.php`) non veniva mai accorciata: `HealthCheckResultHistoryItem` e' `MassPrunable`
  ma nessuno lanciava `model:prune`.

Il monitor esterno di REQ-29 (disponibilita' 99,5% annua) leggerebbe quindi sempre 503: non distinguerebbe un guasto vero
da una configurazione che non lo riguarda, e il dato annuale non servirebbe a niente.

## Decision Drivers

- ogni controllo deve riflettere cio' che l'applicazione usa davvero
- un controllo che non puo' passare non si tiene «per prudenza»: toglie significato a quelli che contano
- se nessun worker gira, `QueueCheck` deve restare rosso: gli inviti non partirebbero
- il numero di giorni di storia e' gia' deciso (400); va applicato, non solo dichiarato

## Considered Options

- lasciare l'elenco com'e' e filtrare l'esito lato monitor
- registrare Redis/Horizon solo se Redis e' usato (cache, coda o sessione) e Horizon solo se il pacchetto c'e' e la coda e'
  Redis; Flare solo con progetto e token; battito e potatura in `routes/console.php`
- installare Horizon

## Decision Outcome

Chosen option: «ogni controllo c'e' solo se la cosa che controlla c'e'», because e' l'unico modo in cui un 503 significa
«qualcosa e' rotto» e non «la configurazione e' diversa dal catalogo dei controlli».

- `GetHealthChecksAction`: `redisChecks()` e `flareChecks()`; `QueueCheck` e `ScheduleCheck` restano sempre.
- `config/health.php`: chiave `flare` (`HEALTH_FLARE_PROJECT_ID`, `HEALTH_FLARE_API_TOKEN`), vuota di difetto.
- `routes/console.php`: `health:queue-check-heartbeat` ogni minuto, `model:prune` su `HealthCheckResultHistoryItem`
  alle 04:30 (`onOneServer`, `withoutOverlapping`).

### Consequences

- Good, because su questo deployment (database ovunque, niente Horizon, niente Flare) `/health` puo' tornare 200.
- Good, because `QueueCheck` ha il suo battito: e' rosso solo se la coda non gira davvero.
- Good, because la storia a 400 giorni viene applicata.
- Bad, because chi passa a Redis o installa Horizon ottiene i controlli solo se la configurazione lo dice: e' voluto, ma va
  saputo.
- Neutral, because `BackupConfigurationCheck` non c'e' su questa base: il ramo di partenza lo registrava, qui non esiste e il
  suo test non e' stato portato.

### Confirmation

- `php -l`, Pint e PHPStan (livello 10) su Action, i due test, `config/health.php` e `routes/console.php`: exit 0.
- Con la configurazione di questo checkout (cache, coda e sessione su `database`), l'Action registra:
  `OptimizedApp, DebugMode, Environment, UsedDiskSpace, Database, DatabaseSize, DatabaseTableSize, Cache,
  DatabaseConnectionCount, Queue, Schedule, CpuLoad`; niente Redis, Horizon, Flare. `health:queue-check-heartbeat` e'
  registrato in `php artisan list`.
- Test Pest scritti e **non eseguiti**: `GetHealthChecksActionTest` (6 casi) e il nuovo caso in `HealthChecksScheduleTest`.
- **Non provato**: `/health` su un'app avviata con database, ne' un giro reale di `health:check`.

## Acceptance Criteria

- [x] Nessun controllo fallisce per un servizio che l'applicazione non usa
- [x] Il battito della coda e' schedulato
- [x] La storia a 400 giorni e' potata
- [ ] `/health` risponde 200 su un ambiente avviato: serve un ambiente con database
- [ ] Monitor esterno con storico di almeno 13 mesi e report mensile: lo possiede chi gestisce l'hosting
- [ ] Impegno scritto del fornitore sul 99,5% e indirizzo reale in `HEALTH_ALERT_EMAIL` (di difetto `ops@example.com`)

## Esito

Il codice che teneva `/health` a 503 e' corretto. Restano fatti esterni al repository: monitor di uptime, SLA scritto,
indirizzo di alert in produzione. Il metodo di calcolo proposto e' nel runbook collegato.

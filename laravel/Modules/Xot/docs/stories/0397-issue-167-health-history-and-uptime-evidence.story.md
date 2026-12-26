---
updated: 2026-12-16
title: "Issue #167 — Storico health e prova di disponibilità 99,5%"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
date: 2026-12-11
owner: Xot
type: story
bmad_phase: story
contract_ref: "REQ-29 — docs/contracts/001-requisiti-gara.md"
---

# Issue #167 — Storico health e prova di disponibilità 99,5%

## Contesto

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate (43,8 ore
di fermo tollerate/anno). Stato verificato nel codice:

- I check si registrano all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più
  solo dal pulsante del pannello.
- Scheduling presente in `laravel/routes/console.php`: `health:check` ogni 5 minuti,
  `ScheduleCheckHeartbeatCommand` ogni minuto, battito coda
  (`DispatchQueueCheckJobsCommand`) ogni minuto e `model:prune` giornaliero sulla storia.
- I controlli Redis/Horizon/Flare si registrano solo se l'applicazione li usa
  (`GetHealthChecksAction`): incondizionati tenevano `/health` a 503 per sempre.
- Endpoint per monitor esterno: `GET /health` (`SimpleHealthCheckController`, esito dei check
  salvati) accanto a `/up` (solo boot).
- Storico: `config/health.php` conserva 400 giorni di default
  (`keep_history_for_days => (int) env('HEALTH_HISTORY_DAYS', 400)`, riga 22 verificata),
  quindi oltre i 13 mesi richiesti. Test esistente `HealthChecksScheduleTest` congela il
  minimo di 395 giorni (story precedente 2026-12-10).
- Resta vero: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:70`) e
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Decisione

La parte infrastrutturale non si implementa dal repo: si ottiene per iscritto.

1. **Monitor esterno**: osservatore fuori dal server su endpoint che tocchi il DB, con
   storico ≥ 13 mesi e report mensile. Da configurare sul deployment, non nel codice.
2. **SLA hosting**: chiedere per iscritto disponibilità garantita annua, finestre di
   manutenzione escluse, penali, metodo di misura del fornitore; allegare all'offerta.
3. **Metodo di calcolo**: definire sorgente, finestre escluse e arrotondamenti accanto al
   dato dichiarato (un numero senza metodo non si difende in verifica).
4. **Alert reali**: indirizzo operativo in `HEALTH_ALERT_EMAIL` in produzione e
   `HEALTH_HISTORY_DAYS` esplicito per ambiente.

Deliverable in repo: runbook con il metodo di calcolo e il template di richiesta formale al
fornitore (`Modules/Xot/docs/issue-167-uptime-runbook-and-provider-request.md`).

## Implementazione

Nessun codice applicativo in questa wave: registrazione check, scheduling, endpoint e
storico 400 giorni sono già nel codice verificato. Il `keep_history_for_days` (già ≥ 13 mesi)
e i default alert restano in `config/health.php` (file d'app, fuori dai file vietati ma non
toccato: il valore reale di `HEALTH_ALERT_EMAIL` è una decisione operativa). Deliverable:
runbook + template di richiesta formale in questo modulo.

## Verifica

Passi per l'integrazione centrale / sblocco:

1. Configurare il monitor esterno su `/health`, storico ≥ 13 mesi, report mensile; allegare
   la prima evidenza (finestra di misura con metodo dichiarato).
2. Inviare la richiesta formale al fornitore (template nel runbook), allegare risposta/SLA
   all'offerta; fissare `HEALTH_ALERT_EMAIL` reale in produzione.
3. Rilanciare `HealthChecksScheduleTest` con via libera e confermare che il calcolo
   disponibile coincide col metodo scritto nel runbook. Condition of completion: monitor
   esterno attivo + SLA scritto del fornitore + metodo di calcolo pubblicato.

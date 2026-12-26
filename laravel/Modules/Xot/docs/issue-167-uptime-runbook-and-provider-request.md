---
document_type: note
updated: 2026-12-16
title: "Issue #167 — Runbook uptime e richiesta formale al fornitore"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
owner: Xot
related_story: docs/stories/issue-167-health-history-and-uptime-evidence.story.md
---

# Issue #167 — Runbook uptime e richiesta formale al fornitore

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate
(43,8 ore di fermo tollerate/anno). La parte infrastrutturale non si implementa dal repo:
si ottiene per iscritto. Serve un osservatore fuori dal server che conservi la misura per
almeno 13 mesi e un metodo di calcolo dichiarato accanto al dato.

## Stato verificato

- Check registrati all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più solo
  dal pulsante del pannello.
- Scheduling in `laravel/routes/console.php`: `health:check` ogni 5 minuti, heartbeat
  scheduler ogni minuto, battito coda (`health:queue-check-heartbeat`) ogni minuto e
  `model:prune` giornaliero sulla storia (400 giorni).
- I controlli su Redis/Horizon esistono solo se l'applicazione li usa (cache/coda/sessione
  Redis; Horizon solo con pacchetto installato e coda Redis) e Flare solo con
  `HEALTH_FLARE_PROJECT_ID`/`HEALTH_FLARE_API_TOKEN`: senza, `/health` restava a 503 per
  configurazioni che non riguardano il guasto (`GetHealthChecksAction`).
- Endpoint per monitor esterno: `GET /health` (esito dei check salvati), accanto a `/up`.
- Storico: `config/health.php:31` conserva 400 giorni di default (oltre i 13 mesi richiesti);
  test esistente `HealthChecksScheduleTest` congela il minimo di 395 giorni.
- Residui: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:79`), ma in
  produzione il segnaposto fa fallire `ContinuityAlertingCheck`, quindi `/health` lo dice;
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Metodo di calcolo della disponibilità dichiarata

Definito in `docs/audit/metodo-calcolo-disponibilita.md` (radice del
monorepo): sorgente = monitor esterno su `GET /health`; le finestre escluse
si tolgono dal numeratore e non dal denominatore; si esclude l'intervallo
dichiarato, non quello effettivo; due decimali **troncati**; periodo = 12
mesi contrattuali. La tabella 1 di quel documento è la specifica del monitor
da passare al fornitore. Il metodo va scritto accanto al dato in ogni report
mensile.

## Template di richiesta formale al fornitore di hosting

> Oggetto: evidenza di disponibilità piattaforma — requisito di gara 99,5% annuo
>
> In riferimento al capitolato (REQ-29: disponibilità non inferiore al 99,5% su base annua,
> escluse le finestre di manutenzione programmata preventivamente comunicate), chiediamo:
> 1. disponibilità garantita su base annua e obiettivo contrattuale;
> 2. finestre e criteri di esclusione per la manutenzione programmata;
> 3. penali o rimedi in caso di mancato raggiungimento;
> 4. metodo di misura adottato (sorgente, intervallo di campionamento, arrotondamenti);
> 5. disponibilità a fornire report mensile/annuale della misura.
> La risposta sarà allegata all'offerta tecnica.

## Condizione di completamento (blocco esterno)

Monitor esterno attivo su `/health` con storico ≥ 13 mesi e report mensile con gli intervalli +
SLA scritto del fornitore allegato all'offerta + `HEALTH_ALERT_EMAIL` reale in produzione.
Il metodo è pubblicato (`docs/audit/metodo-calcolo-disponibilita.md`).
Fino ad allora l'issue resta aperta come external-blocked; nessun codice aggiuntivo nel repo.

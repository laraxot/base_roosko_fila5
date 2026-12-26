---
document_type: story
updated: 2026-12-16
title: "Staging isolato per configurazione: xot:staging:check, fail-closed"
status: review
date: 2026-12-15
module: Xot
related:
  - ../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md
  - ../../stories/issue-75-staging.story.md
  - ../../../app/Actions/Staging/GetStagingViolationsByEnvironmentAction.php
  - ../../../app/Console/Commands/StagingCheckCommand.php
  - ../../../tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php
qmd: "staging isolato xot:staging:check APP_ENV=staging _staging fail-closed produzione REQ-37 REQ-38 issue 75"
---

# Staging isolato per configurazione: xot:staging:check, fail-closed

## Context and Problem Statement

Issue [#75](https://github.com/laraxot/module_quaeris_fila5/issues/75) (REQ-37/38): staging separato e dati di test senza
dati personali. La story `issue-75-staging.story.md` dell'11/12 la marcava `external-blocked`: nessun host, quindi nessun
codice. Ma l'isolamento non dipende dall'host: dipende da cosa l'applicazione dichiara a se stessa (database, debug, mail), e
quello si puo' verificare e rifiutare in modo meccanico prima che lo staging esista.

## Decision Drivers

* [ADR Xot 0058](../../adr/0058-staging-isolato-per-configurazione-e-fail-closed.md)
* nessun nome di database, host o credenziale inventato
* verificabile senza database

## Considered Options

* attendere l'hosting e scrivere solo il runbook
* costruire il controllo ora, parametrico e che fallisce se non e' configurato

## Decision Outcome

Chosen option: «costruire il controllo ora», because quando lo staging nascera' potra' essere verificato subito, e perche'
l'elenco dei database di produzione, che il repository non conosce, e' un parametro obbligatorio.

- `config/staging.php`: suffisso, elenco dei database e degli host di produzione (da variabili d'ambiente), mailer ammessi.
- `Xot/app/Actions/Staging/GetStagingViolationsByEnvironmentAction`: pura.
- `Xot/app/Console/Commands/StagingCheckCommand` (`xot:staging:check`), registrato in `_components.json`.

### Consequences

* Good, because «staging isolato» diventa un exit code.
* Bad, because non provisiona nulla e non verifica i `GRANT` del server.

### Confirmation

- `php -l`, Pint e PHPStan (livello 10) sui file toccati: exit 0.
- Smoke: `php artisan xot:staging:check` esce 0 («niente da controllare»); con `--env=staging` esce 1 e stampa una
  violazione per l'elenco di produzione vuoto e una per ogni connessione che non finisce per `_staging` (nessuna connessione
  apre il database: il comando legge solo la configurazione).
- Test Pest scritto (7 casi) e **non eseguito**.

## Acceptance Criteria

- [x] Meccanismo di isolamento verificabile e fail-closed
- [x] Procedura di promozione: `php artisan xot:staging:check` prima di aprire e a ogni rilascio
- [ ] Host e DNS dello staging, database e account separati: chi gestisce l'hosting
- [ ] Nomi dei database e degli host di produzione nelle due variabili: chi amministra il server
- [ ] Verifica del contenuto dei `*_test` e dei `GRANT`: serve accesso al server
- [ ] Rilascio completo (`laraxot/base_quaeris_fila5#219`)

## Esito

Il meccanismo c'e'. Lo staging no: e' un'operazione di hosting.

## Seguito 2026-12-15 sera: suffisso esatto, dato del test corretto

Alla prima esecuzione il caso «un database di produzione col suffisso giusto resta una violazione, senza
distinguere le maiuscole» era rosso: 2 violazioni invece di 1. Il database del caso, `Quaeris_Data_Staging`, finisce
per `_Staging` e non per `_staging`, e l'Action confronta il suffisso esatto.

- **Opzione A:** confrontare il suffisso senza maiuscole nell'Action.
- **Opzione B:** scrivere giusto il suffisso nel dato del test.

Scelta **B**. L'ADR 0058 e' fail-closed, e il confronto esatto e' il piu' severo: un `_STAGING` resta una
violazione e si corregge il nome del database. Il caso voleva provare che l'elenco di produzione si confronta senza
maiuscole, e con `Quaeris_Data_staging` lo prova ancora. Un caso nuovo fissa la decisione: `quaeris_data_STAGING` e'
una violazione di suffisso.

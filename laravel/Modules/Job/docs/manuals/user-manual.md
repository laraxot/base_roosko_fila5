---
title: "Manuale utente Job"
type: user-manual
status: active
module: Job
updated: 2026-11-30
---

# Manuale utente Job

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Job gestisce code, job falliti e operazioni tecniche autorizzate.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite/utente autenticato | Nessuno: Job non espone funzioni cittadine. |
| Gruppo/ruolo | Nessuna capacità sulla pagina di stato; eventuali permessi valgono solo sui modelli. |
| `job::admin` | Supera le policy dei modelli Job, ma non apre le operazioni riservate al super-admin. |
| Super-admin | Apre JobStatus ed esegue solo i comandi in whitelist (alcuni `queue:`, `worker:check`, `route:list`; elenco nel manuale utente). |

Non eseguire comandi arbitrari dal pannello.

## Evidenza visuale

![Front office condiviso; Job non ha una schermata pubblica](assets/front-office-home.png)

Front office condiviso; Job non ha una schermata pubblica.

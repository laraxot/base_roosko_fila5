---
title: "Manuale utente UI"
type: user-manual
status: active
module: UI
updated: 2026-11-30
---

# Manuale utente UI

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel manuale actor-oriented.
UI fornisce componenti riusabili, non autorizzazioni.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Riceve la resa pubblica; nessun dato utente. |
| Utente autenticato/gruppo | Vede i propri dati (nome, email, avatar, ruolo) e le preferenze esposte, come il tema scuro. |
| `ui::admin` | Supera la policy UI. |
| Super-admin | Supera la policy e modifica le impostazioni UI del tenant. |

La UI non sostituisce policy, query o ownership.

## Evidenza visuale

![Front office condiviso reso con i componenti UI](assets/front-office-home.png)

Front office condiviso reso con i componenti UI.

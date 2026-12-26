---
title: "Manuale utente Gdpr"
type: user-manual
status: active
module: Gdpr
updated: 2026-11-30
---

# Manuale utente Gdpr

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Gdpr raccoglie i consensi in registrazione e li tratta nel backoffice.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Si registra accettando privacy e termini (obbligatori) ed eventualmente il marketing. |
| Utente autenticato/gruppo | Non vede il widget di registrazione; nel backoffice opera solo con i permessi `consent.*`, `treatment.*`, `profile.*`, `event.*`. |
| `gdpr::admin` | Supera le policy Gdpr. |
| Super-admin | Supera le policy Gdpr. |

Non salvare il consenso solo nel browser. La registrazione è limitata a 10 tentativi per IP ogni 600 secondi.

## Evidenza visuale

![Front office condiviso; il widget di registrazione è descritto nel manuale utente](assets/front-office-home.png)

Front office condiviso; il widget di registrazione è descritto nel manuale utente.

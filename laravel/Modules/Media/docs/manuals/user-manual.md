---
title: "Manuale utente Media"
type: user-manual
status: active
module: Media
updated: 2026-11-30
---

# Manuale utente Media

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel manuale actor-oriented.
Media gestisce upload, conversioni e allegati collegati a un record owner.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuna gestione; lo streaming di un media noto richiede autenticazione. |
| Utente autenticato/gruppo | Carica o consulta allegati solo nel form ospitante e con i permessi `media.*`, `media_convert.*`, `temporary_upload.*`. |
| `media::admin` | Supera le policy Media. |
| Super-admin | Supera le policy e imposta dimensione massima e MIME type. |

Verificare sempre ownership, MIME, dimensione e visibilità.

## Evidenza visuale

![Front office condiviso; Media non ha un portale pubblico autonomo](assets/front-office-home.png)

Front office condiviso; Media non ha un portale pubblico autonomo.

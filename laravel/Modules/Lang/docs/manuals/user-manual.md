---
title: "Manuale utente Lang"
type: user-manual
status: active
module: Lang
updated: 2026-11-30
---

# Manuale utente Lang

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel manuale actor-oriented.
Lang governa lingue e traduzioni.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite/utente autenticato | Seleziona una delle lingue supportate dal selettore del tema. |
| Gruppo/ruolo | Modifica traduzioni solo con i permessi `translation.*`, `translation_file.*`, `post.*`. |
| `lang::admin` | Supera le policy Lang. |
| Super-admin | Supera le policy Lang e sceglie lingua predefinita e lingue supportate. |

Le chiavi di traduzione devono avere una sorgente owner e un fallback.

## Evidenza visuale

![Front office condiviso con il selettore lingua](assets/front-office-home.png)

Front office condiviso con il selettore lingua.

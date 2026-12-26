---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 1 file oltre target 100.

### `contracts/INDEX.md` — Indice dei contratti — Notify


<!-- File: docs/contracts/index.md · inventario dei contratti comportamentali di Notify. -->

# Indice dei contratti — Notify

Elenco operativo delle operazioni coperte da un contratto in `docs/contracts/`. Formato e
regole: [README.md](README.md); template: [_template.md](_template.md). Le invarianti hanno
ID `NOTIFY-<AREA>-INV-N`; i gruppi Pest esistono per 45 invarianti su 215
(vedi «Stato di copertura» e «Backlog test» in [README](README.md)); il resto e' debito dichiarato.

## Orchestrazione e template

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Invio da template multi-canale | [send-notification-action](../contracts/send-notification-action.md) | `Actions\SendNotificationAction` | NOTIFY-SEND-INV-1..5 |
| Invio a email arbitraria | [send-notification-to-recipient-action

---
title: "Manuale utente Activity"
type: user-manual
status: active
module: Activity
updated: 2026-11-30
---

# Manuale utente Activity

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel manuale actor-oriented.
Activity conserva audit, eventi e snapshot usati dai moduli autorizzati.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuno. |
| Utente autenticato/gruppo | Non gestisce direttamente l'audit; le sue operazioni possono essere registrate. Con i permessi `activity.*`, `stored_event.*`, `snapshot.*` esegue le azioni corrispondenti. |
| `activity::admin` | Supera tutte le policy Activity (bypass di `XotBasePolicy`). |
| Super-admin | Supera tutte le policy e consulta i log. |

La cronologia non va modificata per correggere una visualizzazione. L'elenco di eventi e snapshot richiede `stored_event.viewAny` o `snapshot.viewAny`; senza il permesso (o se non esiste nel database) è negato senza errore.

## Evidenza visuale

![Elenco degli eventi archiviati nel pannello Activity](assets/activity-admin-stored-events.webp)

Elenco degli eventi archiviati (`/activity/admin/stored-events`, voce *Eventi Archiviati*), qui ancora vuoto. Le altre schermate del pannello sono nel [manuale admin](admin.md).

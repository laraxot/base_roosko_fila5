---
title: "Manuale utente Xot"
type: user-manual
status: active
module: Xot
updated: 2026-11-30
---

# Manuale utente Xot

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../wiki/reference/raccolta-funzionalita.md#manuale-uso-attori-6680cd78d3).
Xot fornisce infrastruttura condivisa, basi dei moduli e convenzioni.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite/utente autenticato | Beneficia indirettamente dei contratti Xot usati dai moduli. |
| Gruppo/ruolo | Nessuna capacità: Xot non trasforma ruoli in permessi di business. |
| Admin (`<modulo>::admin`) | Supera le policy del proprio modulo tramite `XotBasePolicy::before()`. |
| Super-admin | Supera tutte le policy e apre le pagine protette da `SuperAdminOnlyTrait`. |

Xot non va usato per aggirare policy del modulo owner.

## Evidenza visuale

![Front office condiviso; Xot non espone una schermata utente autonoma](assets/front-office-home.png)

Front office condiviso; Xot non espone una schermata utente autonoma.

---
<<<<<<< .merge_file_lanUyT
title: "best practices"
=======
title: "Best Practices"
>>>>>>> .merge_file_mmqz89
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
<<<<<<< .merge_file_lanUyT
qmd: "best practices"
=======
qmd: "Best Practices"
>>>>>>> .merge_file_mmqz89
issues: []
discussions: []
---

# Best Practices – Geo Module

## Principi DRY/KISS

- **DRY**: Centralizza la logica di geolocalizzazione in `GeoService`. Usa metodi statici solo per costanti.
- **KISS**: Mantieni i componenti Leaflet leggeri; usa `L.divIcon` con SVG inline per evitare dipendenze CDN esterne.
- **Clean Code**: Segui la regola `CoordinatePicker Multi-Column Save` – evita `dehydrated(false)` e usa `dehydrateStateUsing()`.

## Componenti

- Usa `LatitudeLongitudeInput` per campi diretti lat/lng (non estendere `CoordinatePicker`).
- Usa `CoordinatePicker` per selezione interattiva mappa con stato composito.
- Usa `AddressInput` per input testuale con suggerimenti e geocodifica.

## Test

- Implementa test unitari per `GeoService::geocode()`.
- Implementa test E2E per componenti Lit.
- Verifica assenza di `unpkg` o `L.Icon.Default` in bundle JS.

## Documentazione

<<<<<<< .merge_file_lanUyT
- Aggiorna sempre `docs/INDEX.md` quando aggiungi file.
=======
- Aggiorna sempre `docs/index.md` quando aggiungi file.
>>>>>>> .merge_file_mmqz89
- Riferisciti alle regole in `bashscripts/ai/.claude/rules/` per approfondimenti.

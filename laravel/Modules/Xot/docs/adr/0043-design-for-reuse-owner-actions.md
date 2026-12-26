---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Design for reuse — Action/Data nell'owner, mai one-off locali"
type: decision
qmd: "ADR Xot 0043 design for reuse Queueable Action owner module DRY KISS GetAnno RatingData GetEffective"
related:
  - ./0001-actions-over-services.md
  - ./0016-action-names-get-not-resolve.md
  - ./0076-export-filter-state-merge-parity.md
  - ../../../Ptv/docs/adr/0006-get-anno-from-anno-valutatore-filters.md
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../../../.cursor/rules/design-for-reuse.mdc
  - ../../../../../bashscripts/ai/wiki/memories/design-for-reuse.md
---

# Design for reuse — Action/Data nell'owner

## Context and Problem Statement

Ogni fix “locale” (helper inline, `Arr::get` ripetuto, `groupBy` in una Resource)
diventa debito al secondo call site. Come obbligare agenti e umani a progettare
**sempre** pezzi riusabili con ownership chiara?

## Decision Drivers

- DRY + KISS + Actions over Services (ADR 0001)
- Naming `Get*` mai `Resolve*` (ADR 0016)
- Owner = modulo del meccanismo (filtro Ptv, catalogo Rating, export framework Xot)
- Standing order utente: ottica riuso su tutto

## Considered Options

- Documentare solo in chat — rifiutato
- Copiare helper in ogni modulo — rifiutato
- **Regola + ADR + promozione immediata al secondo uso** — scelta

## Decision Outcome

Chosen: **ogni pezzo di logica riutilizzabile nasce (o viene promosso) come
Queueable Action / metodo Data nell’owner**, con ADR del owner e consumer thin.

| Bisogno | Owner | Artefatto |
|---|---|---|
| Anno da `AnnoValutatoreFilter` | Ptv | `GetAnnoFromAnnoValutatoreFiltersAction` |
| Catalogo XLS rating (tipo / multi-tipo) | Rating | `RatingData::getXlsFields` / `getXlsFieldsForYear` / `getXlsFieldsGroupedByType` |
| Filtri effettivi export (applied + deferred + query) | Xot | `GetEffectiveTableFiltersAction` |
| Merge singolo filtro Livewire | Xot | `MergeListTableFilterStateAction` |

Vietato:

- Nuovi `Resolve*Action`
- Duplicare path filtro / groupBy catalogo in Resource o Action di consumer
- Alias `@deprecated` oltre una sprint senza piano di rimozione

### Consequences

- Good: un fix serve IR + Progressioni + Performance + Ptv.
- Bad: richiede identificare l’owner prima del codice (mitigato da TRIGGER_MAP / questa ADR).

### Confirmation

- Pest source-guard consumer (es. IR `GetXlsFieldsCompilaParityTest`)
- Nessun `Resolve*Action.php` sotto `Modules/*/app/Actions`
- Story 0177 + rule Cursor `design-for-reuse.mdc`

## Checklist agente (prima di ogni edit)

1. Quale **modulo possiede** il meccanismo (non il caso IR/Ptv)?
2. Esiste gia' Action/Data/ADR owner? → **estendi**, non duplicare.
3. Secondo call site prevedibile? → nasce subito come Queueable Action / metodo Data.
4. Consumer = thin (Resource/Page chiamano l'owner, zero `Arr::get` filtro / `groupBy` catalogo inline).
5. Aggiorna **ADR owner** + related bidirezionali + memoria second brain + story BMAD nel modulo.
6. Guardia Pest nel modulo owner che scopre i consumatori (Finder), non un test per modulo.

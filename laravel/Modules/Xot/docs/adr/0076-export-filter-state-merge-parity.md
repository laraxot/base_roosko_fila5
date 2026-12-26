---
title: "MergeListTableFilterStateAction — parity canali export"
document_type: decision
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
qmd: "ADR Xot 0042 MergeListTableFilterStateAction export_xls export_xlsx parity getTableFilterState"
related:
  - ./0041-no-docs-archive-folders.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
---

# MergeListTableFilterStateAction — parity canali export

## Context and Problem Statement

`ExportXlsAction` (sync) mergeava `getTableFilterState('anno_valutatore')` in
`tableFilters`; `XotBaseExporter::getColumns()` (nativo/job) no. Un canale vedeva
l’anno e le colonne rating, l’altro no. Come unificare senza duplicare?

## Decision Drivers

- Un contratto `getXlsFields($filters)` per entrambi i canali.
- Helper generico (nome filtro parametro), non hardcode IR.
- KISS: una Action Queueable riusabile.

## Considered Options

- Solo documentare il merge in ExportXlsAction — rifiutato (xlsx resta rotto).
- Trait su ListRecords — rifiutato (troppo invasivo).
- **`MergeListTableFilterStateAction`** usata da ExportXlsAction + XotBaseExporter — scelta.

## Decision Outcome

Chosen: **Action Xot** `execute(array $tableFilters, ?ListRecords $livewire, string $filterName)`.

### Consequences

- Good, because export_xls e export_xlsx vedono lo stesso anno.
- Bad, because job asincrono senza Livewire resta su options serializzati (già true).
- Neutral, because `$filterName` default `anno_valutatore` ma override-abile.
- **Estensione design-for-reuse (ADR 0043):** i consumer export chiamano
  `GetEffectiveTableFiltersAction`, che **compone** Merge (applied + deferred +
  query). Merge resta il building block riusabile; GetEffective è il contratto
  pubblico per i canali export.

### Confirmation

- Pest source guard / unit MergeListTableFilterStateAction (+ GetEffective)
- PHPStan Action + ExportXlsAction + XotBaseExporter
- Consumer: `ExportXlsAction` / Lazy / `XotBaseExportAction` / `XotBaseExporter`
  → `GetEffectiveTableFiltersAction` (compose Merge)

## Estensione 2026-11-25 — deferred + anni query

Oltre al merge di `getTableFilterState`, l'Action (via GetEffective → Merge):

1. se l'anno manca nello stato applicato, legge `getTableFilterFormState` (filtri deferred);
2. se manca ancora e la query ha colonna `anno`, valorizza `anno_valutatore.anno` / `_export_anni`.

Cosi' export_xls ed export_xlsx non perdono valutazioni/totali/importi di /compila
quando l'utente ha l'anno nel form ma non ancora in `tableFilters` applicati.


## Contratto pubblico vs building block (2026-11-25)

- **Pubblico (canali export):** `GetEffectiveTableFiltersAction` — applied vs deferred, poi Merge.
- **Building block riusabile:** `MergeListTableFilterStateAction` — merge filtro + `withQueryAnni`.
Non fondere le due in un solo file: ADR 0043 (owner Actions + composizione).
Lock docs riuso: `bashscripts/lock/Xot/design-for-reuse-docs.lock`.

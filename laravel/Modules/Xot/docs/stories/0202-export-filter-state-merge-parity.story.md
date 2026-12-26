---
document_type: story
updated: 2026-12-16
title: "MergeListTableFilterStateAction — parity export canali"
status: done
date: 2026-11-25
module: Xot
qmd: "bmad story MergeListTableFilterStateAction export_xls export_xlsx parity"
related:
  - ../adr/0076-export-filter-state-merge-parity.md
---

# MergeListTableFilterStateAction

## Context and Problem Statement

export_xls mergeava getTableFilterState; export_xlsx no. Come unificare?

## Decision Drivers

- Stesso array filtri a getXlsFields
- Helper generico per nome filtro

## Considered Options

- Solo ExportXlsAction — rifiutato
- Action Xot condivisa — scelta

## Decision Outcome

Chosen: **`MergeListTableFilterStateAction`** in ExportXlsAction + XotBaseExporter::getColumns.

### Consequences

- Good, because parity canali
- Neutral, because job async resta su options

### Confirmation

Pest source + PHPStan

## Acceptance Criteria

- [x] Action + ADR 0042
- [x] Entrambi i canali
- [x] Pest + PHPStan

## Esito

Pest: MergeListTableFilterStateActionTest **2 passed**
PHPStan: Action + ExportXlsAction + XotBaseExporter — **[OK]**
Sprint: `Xot/0176-export-filter-state-merge-parity` → done

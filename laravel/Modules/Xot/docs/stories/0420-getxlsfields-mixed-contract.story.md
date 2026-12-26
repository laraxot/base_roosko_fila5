---
document_type: story
updated: 2026-12-16
title: "getXlsFields — contratto misto path/label (SSoT Xot)"
status: done
date: 2026-11-25
module: Xot
qmd: "bmad story getXlsFields mixed contract ExportXls CollectionExport philosophy"
related:
  - ../adr/0044-getxlsfields-mixed-contract.md
  - ../adr/0076-export-filter-state-merge-parity.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
---

# getXlsFields — senso e contratto

## Context and Problem Statement

L’utente chiede di capire a fondo `getXlsFields` sulle Filament Resource: non è
`getTableColumns`, è il catalogo Excel. Come formalizzare il senso e il formato
misto così che ogni host (IR, Performance, …) lo riusi senza reinventarlo?

## Decision Drivers

- Un contratto per export_xls e export_xlsx
- Label Compila esplicite vs TransArray host
- Documentazione grepabile (ADR), non solo memoria

## Considered Options

- Solo memoria pdf-xls-export — insufficiente come SSoT formale
- ADR Xot 0044 sul contratto misto — scelta

## Decision Outcome

Chosen: **ADR Xot 0044** + story; IR già thin con `getXlsFieldsForYear`.

### Consequences

- Good, because filosofia e tabella entry int/string sono canoniche
- Bad, because Resource con docblock `list<string>` restano da allineare

### Confirmation

Pest source IR CompilaParity + Xot stub; PHPStan IR Resource

## Acceptance Criteria

- [x] ADR 0044 MADR
- [x] INDEX Xot
- [x] Test allineati a `getXlsFieldsForYear`
- [x] Pest + PHPStan scope

## Esito

Pest: 8 passed (29 assertions) — GetXlsFieldsContractTest + GetXlsFieldsCompilaParityTest + RatingDataGetXlsFieldsGroupedByTypeTest  
PHPStan: IR Resource + RatingData + CollectionExport OK (0 errors)  
Sprint: `Xot/0178-getxlsfields-mixed-contract` → done

## Analisi approfondita 2026-11-25 15:16

Utente: «quello che esce sull'xls … c'e' getXlsFields … analizza meglio …
capisci il senso».

Senso confermato in ADR 0044: catalogo Excel ≠ tabella UI; formato misto;
pipeline GetEffective → Resource → CollectionExport/Exporter; inventario
moduli (IR dinamico RatingData; ICL/Progressioni/Ptv flat; Performance criteri
inline = debito riuso). Memoria `xls-export-is-getxlsfields` allineata a 0044.

---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Export XLS multi-sheet — split per colonna (type scheda) riusabile"
type: decision
qmd: "ADR Xot 0045 ExportXlsSheetsByCollection sheetsByColumn WithMultipleSheets type scheda"
related:
  - ./0044-getxlsfields-mixed-contract.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0004-xls-one-sheet-per-worker-type.md
  - ../../../Rating/docs/stories/0105-xls-one-sheet-per-worker-type.story.md
  - ../../../../../docs/wiki/memories/xls-one-sheet-per-worker-type.md
---

# Export XLS: un foglio per valore di colonna (schede STI)

## Contesto

Le label/criteri rating dipendono da **anno × type**. Qualsiasi modulo scheda
(IR, Performance, Progressioni, …) che esporta una lista mista ha lo stesso
problema: un foglio unico sparge cataloghi diversi. Owner del canale export = Xot.

## Driver della decisione

- Le intestazioni di colonna (`getXlsFields`, [0044](0044-getxlsfields-mixed-contract.md)) dipendono dal type: un foglio per type le rende corrette.
- Riuso: la regola serve a ogni modulo scheda, quindi vive nell'owner del canale export ([0043](0043-design-for-reuse-owner-actions.md)).
- Nessun costo per le liste con un solo type.

## Alternative scartate

- **Foglio unico con colonne di tutti i type**: cataloghi mescolati, colonne vuote per meta' delle righe.
- **Split implementato in ogni Resource**: stessa logica duplicata in IR, Performance, Progressioni.

## Decisione

- `ExportXlsSheetsByCollection` + `SheetsExport` + `TitledCollectionExport`
  (Maatwebsite `WithMultipleSheets`).
- `sheetsByColumn($rows, 'type', $fieldsFor)`: se ≥2 valori non vuoti → un
  foglio per valore; altrimenti `[]` e il chiamante resta su foglio unico.
- `ExportXlsAction` chiama `sheetsByColumn` su ogni lista; Resource thin:
  resta `getXlsFields($filters)` con `type.type` per foglio.
- Gap: canale nativo `export_xlsx` (`XotBaseExporter`) non ancora multi-sheet.

## Conseguenze

- Un fix in Xot serve tutti i moduli scheda (design-for-reuse).
- Liste tipizzate / un solo type: zero overhead (foglio unico).
- Debito: `export_xlsx` (`XotBaseExporter`) resta a foglio unico finche' non adotta lo stesso split.

## Conferma

- In revisione: un export misto che produce un foglio unico con piu' type si respinge con un rimando a questo ADR.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Actions/Export/ExportXlsSheetsByCollectionTest.php`: split per colonna e caso a foglio unico (`Modules/Xot/app/Actions/Export/ExportXlsSheetsByCollection.php`).

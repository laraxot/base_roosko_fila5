---
document_type: story
updated: 2026-12-16
title: "Export Excel a piu' fogli: Interface Maatwebsite\\Excel\\Concerns\\Export not found con maatwebsite/excel 3.x"
status: done
date: 2026-12-02
module: Xot
epic: export/xls
related:
  - ../adr/0044-getxlsfields-mixed-contract.md
qmd: "Interface Maatwebsite Excel Concerns Export not found SheetsExport WithMultipleSheets maatwebsite excel 3.x 4.x polyfill class_alias export xls piu fogli schede personale2022"
---

# SheetsExport e maatwebsite/excel 3.x

## Context and Problem Statement

Export Excel delle schede (`personale2022.prov.tv.local/progressioni/admin/schedas`, anno 2026): 500
`Interface "Maatwebsite\Excel\Concerns\Export" not found` in `SheetsExport.php:13`.

L'export a piu' fogli (un foglio per `type`, commit Xot e49219214 del 2026-12-02) fa
`SheetsExport implements Export, WithMultipleSheets`. `Concerns\Export` esiste solo da maatwebsite/excel 4.x
(dove `Excel::download(Export $export)` lo richiede e `WithMultipleSheets` non lo estende). Xot dichiara
`"maatwebsite/excel": "^3.1"` e `composer.lock` e' gitignored: lo sviluppo ha 4.0.7, il server 3.x.

## Decision Drivers

- Il server deve funzionare senza `composer update` (non fattibile da qui, e cambia dipendenze).
- Stesso codice valido su 3.x e 4.x; nessun cambio a `ExportXlsAction`.
- Nessuna interfaccia di Concerns presente in entrambe le versioni estende `Export` in 4.x senza effetti sull'export.

## Considered Options

1. Togliere `Export` (rompe la 4.x: `download()` lo tipizza).
2. Ripiegare su un foglio solo quando manca `Export` (perde la feature sul server).
3. **Alias: se `Concerns\Export` non esiste, `class_alias` verso l'interfaccia vuota `Xot\Contracts\ExcelExportPolyfillContract`** (scelta).
4. Allineare le versioni (constraint `^4` + lock versionato + `composer update` sul server): soluzione strutturale, fuori portata qui.

## Decision Outcome

Chosen: **opzione 3**, con l'opzione 4 segnalata come lavoro di infrastruttura.

### Consequences

- Good, because l'export a piu' fogli funziona sul server cosi' com'e' e in sviluppo.
- Bad, because l'alias definisce un nome nel namespace del vendor; se il server passa a 4.x non scatta (interface_exists true).
- Bad, because la divergenza 3.x/4.x resta: altri usi di API solo-4.x romperanno allo stesso modo.

### Confirmation

- `Xot/tests/Unit/Exports/SheetsExportMaatwebsiteCompatibilityTest.php` 2/2: 4.x implementa `Export`; 3.x simulata in un processo con autoloader senza `Export` → la classe si carica.
- Controprova: col file originale la stessa simulazione da `Interface "Maatwebsite\Excel\Concerns\Export" not found` (errore del server).
- xlsx reale 4.x (modelli in memoria, niente DB): 2 fogli, intestazioni tradotte, celle numeriche (tipo `n`).
- PHPStan/Pint ok. `ExportXlsSheetsByCollectionTest` non eseguibile qui (guardia DB remoto 10.100.200.53, preesistente).

## Esito

Fix in Xot; il server riceve la correzione al prossimo aggiornamento del modulo Xot. Non verificato sul server.

### Addendum 2026-12-11: conflitto committato risolto dal lato sbagliato

`SheetsExport.php` e il suo test erano committati con marker di conflitto (merge `laraxot/dev` in `dev`). Una
ripulitura automatica ha tenuto sempre il lato `laraxot/dev`, che non ha l'alias e fa implementare alla classe solo
`ExcelExportPolyfillContract`. Con maatwebsite/excel 4.0.7 (quello di `composer.lock` qui) `Excel::download(Export $export)`
avrebbe lanciato `TypeError` al click su Esporta. PHPStan lo segnalava (`argument.type` in
`ExportXlsSheetsByCollection`); i test no, perche' asserivano `instanceof ExcelExportPolyfillContract`.

Ripristinato il lato di `dev` (alias + `implements Export`); il test ora asserisce `instanceof Export`, vero su 3.x
(alias) e su 4.x (interfaccia reale). Controprova: la versione scartata non e' `Export` su 4.0.7 (`false`), quella
ripristinata si' (`true`). `SheetsExportMaatwebsiteCompatibilityTest` 2/2, PHPStan Modules 0 errori.

Aperto: la divergenza con `laraxot/dev` resta, e allo stesso sync il conflitto si ripresenta finche' l'alias non e' nel
modulo Xot upstream. Spingere nel repo del modulo e' una decisione del proprietario.

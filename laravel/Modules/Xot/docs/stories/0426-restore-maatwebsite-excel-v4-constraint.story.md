---
document_type: story
updated: 2026-12-16
title: "Fix maatwebsite/excel ^4.0 in Xot composer.json dopo merge laraxot"
status: done
date: 2026-12-12
module: Xot
epic: deps/composer
qmd: "maatwebsite excel composer constraint merge revert export xls SheetsExport"
---

# Context and Problem Statement

Export XLS su `personale2022.prov.tv.local` falliva con `Interface "Maatwebsite\Excel\Concerns\Export" not found` (`SheetsExport`). Il merge `17d66330da` ha revertito `Modules/Xot/composer.json` da `^4.0` a `^3.1`, cancellando l'allineamento del commit `c3109b9028` (excel 4.x + phpspreadsheet 5.x).

# Decision Drivers

- Codice installato e vendor locale: `maatwebsite/excel 4.0.7` — `^3.1` lo esclude.
- `^4.0` era lo stato voluto pre-merge.

# Considered Options

1. Ripristinare `^4.0` (scelto).
2. Lasciare `^3.1` e downgrader codice (rifiutato: phpspreadsheet 5 richiesto da PHPStan).

# Decision Outcome

`Modules/Xot/composer.json`: `maatwebsite/excel: ^3.1 → ^4.0`.

# Consequences

- `composer update`/install sui deploy risolve 4.x; niente downgrade.
- Il deploy produzione deve comunque reinstallare le dipendenze: il package era assente nel vendor di `personale2022` (codice deployato, dep no).

# Confirmation

`git diff c3109b9028 HEAD -- Modules/Xot/composer.json` → solo questa riga divergeva; ora allineato.

# Acceptance Criteria

- [x] Constraint `^4.0` ripristinato
- [ ] `composer install` eseguito sul deploy (operazione server, fuori repo)

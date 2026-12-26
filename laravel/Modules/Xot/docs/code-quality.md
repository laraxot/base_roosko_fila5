---
title: "Qualità del codice Xot"
type: note
tags: [code-quality, phpstan, pest, pint]
created: 2026-09-26
updated: 2026-12-22
qmd: "qualità codice Xot PHPStan max senza baseline Pint Pest strict_types"
issues: []
discussions: []
status: active
related:
  - ../../../../docs/wiki/concepts/ai-semantics-code-quality.md
  - glossary.md
---

# Qualità del codice

Il canone trasversale è [Semantica AI e qualità del codice](../../../../docs/wiki/concepts/ai-semantics-code-quality.md). Questa pagina dice solo i gate di questo repo.

- Ogni file PHP di produzione dichiara `declare(strict_types=1);`.
- PHPStan gira a livello **max** su `Modules/`, senza baseline. Gli errori si correggono.
- Ogni `@phpstan-ignore` ha una motivazione in linea (`reportIgnoresWithoutComments`).
- Pint decide lo stile.
- Pest è il gate di comportamento. Le guardie di naming stanno in `tests/Unit/Actions/NoResolveActionNamingTest.php` e `tests/Unit/Architecture/AiSemanticGuardsTest.php`.
- La logica applicativa sta in una Queueable Action, non in un Service. Vedi [ADR 0001](adr/0001-actions-over-services.md).

Comandi, da `laravel/`:

```bash
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Xot
./vendor/bin/pint --test
./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php
```

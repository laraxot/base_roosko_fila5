---
title: "DeprecatedResourceWidget: avviso 'deprecato, utilizzare …' in testa a un elenco"
module: Xot
type: reference
qmd: "DeprecatedResourceWidget widget deprecato utilizzare risorsa sostitutiva pulsante getHeaderWidgets scheda_criteri ratings Locked"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
---

# DeprecatedResourceWidget

Avviso in testa a una pagina elenco i cui dati restano solo come storico: "Deprecato: utilizzare <risorsa>" e
pulsante "Vai a <risorsa>".

```php
protected function getHeaderWidgets(): array
{
    return [
        DeprecatedResourceWidget::make([
            'replacementResource' => RatingResource::class,
        ]),
    ];
}
```

* Va nella **pagina** elenco (`getHeaderWidgets()` e' un metodo di Page, non di Resource).
* `replacementResource` e' `#[Locked]`: il client non puo' cambiare la destinazione.
* View per convenzione `xot::filament.widgets.deprecated-resource`; testi in `xot::deprecated_resource_widget`.
* Uso: `Progressioni\...\SchedaCriteriResource\Pages\ListSchedaCriteris` (→ Ratings).
* Test: `Xot/tests/Unit/Filament/DeprecatedResourceWidgetTest.php`.

---
id: module-xot-readme
title: "Xot — Fondazione Architetturale di Laraxot"
type: module-readme
category: module-documentation
module: Xot
status: active
tags: [xot, foundation, laraxot, filament, architecture]
created: 2026-09-14
updated: 2026-12-23
qmd: "xot laraxot foundation base classes xotbase filament architecture module documentation"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/154"
related:
  - "./docs/"
sources: []
---

# Xot

Xot raccoglie i contratti e le classi base che i moduli Laraxot usano per integrare Laravel e Filament. Il namespace è `Modules\Xot`.

## Responsabilità

- **Modelli**. `XotBaseModel`, `XotBaseUuidModel`, `XotBasePivot`, `XotBaseMorphPivot` e `XotBaseTreeModel` condividono convenzioni Eloquent. `InteractsWithExtra` gestisce gli attributi aggiuntivi.
- **Filament**. Risorse, pagine e widget estendono le classi `XotBase*`. Le tabelle nei widget usano `XotBaseTableWidget`.
- **Infrastruttura**. Provider, migrazioni, contratti, sessioni, cache e log seguono le convenzioni comuni. Le operazioni riutilizzabili risiedono in `app/Actions/`.
- **Confini**. Ogni modulo di dominio mantiene le proprie regole. I componenti visivi condivisi appartengono a [UI](../UI/README.md).

## Integrazione e verifica

Il progetto monta il modulo in `laravel/Modules/Xot` dal repository [module_xot_fila5](https://github.com/laraxot/module_xot_fila5). Il ramo di lavoro è `dev`. Il [manifest](composer.json) dichiara Laravel 13, Filament 5 e licenza MIT.

Dalla radice del progetto, con un database di test isolato e configurato, eseguire i controlli del modulo.

```bash
cd laravel
php artisan module:list
./vendor/bin/phpstan analyse Modules/Xot
./vendor/bin/pint --test Modules/Xot
./vendor/bin/pest Modules/Xot/tests
```

Per ogni modifica mantenere `declare(strict_types=1);` e aggiornare la documentazione quando cambia un contratto.

## Documentazione

- [Indice tecnico](docs/00-index.md) e [wiki](docs/wiki/)
- [Manuali](docs/manuals/)
- [Decisioni BMAD](docs/bmad/) e [storie](docs/stories/)
- [Regole condivise](../../../docs/wiki/) e [progetto](../../../README.md)

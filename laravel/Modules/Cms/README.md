---
id: module-cms-readme
title: "CMS — Content Management e Pagine Componibili"
type: module-readme
category: module-documentation
module: Cms
status: active
tags:
- cms
- pages
- builder
- folio
- content
created: 2026-09-14
updated: 2026-12-05
qmd: "cms pages builder blocks folio content localization module documentation"
issues:
  - "https://github.com/laraxot/module_cms_fila5/issues/53"
discussions:
  - "https://github.com/laraxot/module_cms_fila5/discussions/54"
related:
  - "./docs/"
sources: []
---

# 🧱 CMS

**Content management e pagine componibili per applicazioni Laravel**

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5.x-FFAB00.svg)](https://filamentphp.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

> Gestisce pagine, Builder Blocks, localizzazione e rendering Folio/Blade.

Modulo Laravel per il **content management**: pagine pubblicabili, blocchi builder riutilizzabili, contenuti JSON strutturati e rendering verso tema e front office.

È un package standalone: l'applicazione ospite decide branding, tema, ruoli e configurazione dei contenuti. Il modulo espone contratti riusabili agli altri moduli; la logica applicativa vive nelle Action (`app/Actions/`).

## Cosa offre

- **Pagine pubblicabili** – CRUD per contenuti
- **Builder Blocks** – componenti riutilizzabili
- **Contenuti JSON** – dati strutturati
- **Folio e temi** – tematiche e layout
- **Supporto multi-lingua** dei contenuti
- Sanificazione HTML dei contenuti (`ezyang/htmlpurifier`, `laravel/head`)
- Rendering tramite Folio e componenti Blade del tema ospite

## Confini architetturali

This module publishes contracts usable by other modules. Logic resides in `Actions`; admin UI follows Laraxot/XotBase.

## Integrazione rapida

```bash
cd laravel
php artisan module:list
./vendor/bin/phpstan analyse Modules/Cms
```

See local docs for integration patterns.

## Documentazione

The technical map is in [docs/README.md](./docs/README.md).

- [Story BMAD del modulo](./docs/stories/)
- [Regole del progetto](../../../docs/wiki/)
- [README del progetto](../../../README.md)

## Qualità e manutenzione

Consulta [le decisioni](docs/adr/) e [i contratti](docs/contracts/) prima di intervenire sul modulo.

Maintain `declare(strict_types=1);` in PHP, adhere to project PHPStan config, and update docs when contracts change.

---

**Modulo** `cms` · **Laraxot ecosystem** · **Project-agnostic** · MIT

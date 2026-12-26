---
id: module-ui-readme
title: "UI — Componenti Visuali Condivisi"
type: module-readme
category: module-documentation
module: UI
status: active
tags: [ui, components, filament, module, blade, livewire, accessibility]
created: 2026-09-14
updated: 2026-11-26
qmd: "ui blade livewire filament components accessibility module documentation"
issues:
  - "https://github.com/laraxot/module_ui_fila5/issues/33"
  - "https://github.com/laraxot/module_ui_fila5/issues/39"
discussions:
  - "https://github.com/laraxot/module_ui_fila5/discussions/34"
related:
  - "./docs/"
sources: []
---

# UI

> **Componenti UI e design system per applicazioni Laravel.**

Modulo Composer standalone (`laraxot/module_ui_fila5`): un'applicazione ospite
ottiene componenti Blade/Livewire riusabili, integrazione Filament e icone,
senza logica di dominio. Il branding e i temi restano nell'app ospite.

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_ui_fila5/dev/docs/manuals/assets/dashboard.webp" width="880" alt="Dashboard admin del modulo UI">
</p>

[![PHP](https://img.shields.io/badge/PHP-%5E8.4-777BB4.svg)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](#contribuire)

## Cosa fa

- **Componenti Blade/Livewire riusabili** — elementi di interfaccia condivisi
  senza logica di dominio.
- **Integrazione Filament** — base e pattern per pannelli admin.
- **Icone** — Heroicons (Blade UI Kit) e Font Awesome
  (owenvoke/blade-fontawesome) pronti all'uso.
- **Form e media** — componenti di form con parità di colonne e upload media
  documentati in `docs/`.
- **Blocks e CMS** — componenti pensati per essere alimentati da blocchi JSON
  e contenuti gestiti dal CMS dell'app ospite.

## Documentazione

- [Indice della documentazione](docs/index.md)
- [Manuale utente](docs/manuals/manuale-utente.md)
- [ADR — decisioni architetturali](docs/adr)
- [Contratti delle Action](docs/contracts)
- [Profilo GitHub del repository](.github/README.md)
- [Changelog](CHANGELOG.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con convenzione
  [Conventional Commits](https://www.conventionalcommits.org/) e riferimento
  all'issue (`#N`) nel titolo o nel corpo.
- Test Pest eseguiti nel contesto dell'applicazione Laravel ospite
  (`cd laravel && vendor/bin/pest Modules/UI` nel checkout di sviluppo).
- La documentazione del modulo vive in `docs/` e non supera le 100 pagine
  Markdown per cartella.

## Contribuire

Issue e pull request sono benvenuti su
[GitHub](https://github.com/laraxot/module_ui_fila5). Leggi prima
`docs/index.md` e i contratti in `docs/contracts/`; ogni modifica deve citare
l'issue di riferimento.

---

**Modulo** `UI` · **Laraxot ecosystem** · package standalone per applicazioni Laravel

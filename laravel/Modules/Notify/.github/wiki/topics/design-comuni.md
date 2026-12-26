---
title: "Topic design-comuni"
type: digest
status: active
qmd: "digest ceiling 100 design-comuni"
---

# Topic design-comuni

Sintesi automatica di 4 documenti (chiave `design-comuni`).

## Design Comuni Italia - Architectural Decisions

_Fonte: `DISCUSSIONS/design-comuni-architecture.md`_

# Design Comuni Italia - Architectural Decisions

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

This discussion documents the key architectural decisions for replicating the 38 static pages from [Design Comuni Italia](https://italia.github.io/design-comuni-pagine-statiche/) in the FixCity project.

---

## 🎯 Goal

Replicate **EXACTLY** 38 static pages with:
- **100% HTML Parity** inside `<body>` tag (excluding scripts)
- **100% Visual Parity** (screenshot match)
- **Tailwind CSS** with @apply (NOT Bootstrap imports)
- **JSON-driven content** (NOT hardcoded HTML)
- **Universal reusable blocks** (NOT page-specific)

---

## 🏗️ Architecture Decisions

### 1. ONE [slug].blade.php for ALL Pages ✅

**Decision**: Use single dynamic blade file for all 38 pages.

## 🎯 Obiettivo

_Fonte: `ISSUE_TEMPLATE/design-comuni-page-replication.md`_

## 🎯 Obiettivo

Replicare la pagina **[pagina-name].html** da Design Comuni Italia.

**Source**: https://italia.github.io/design-comuni-pagine-statiche/sito/[pagina-name].html  
**Target**: http://fixcity.local/it/tests/[pagina-name]  
**Target**: http://ptv.local/it/tests/[pagina-name]  
**HTML Parity**: 100% match dentro `<body>` (esclusi scripts)

---

## ✅ Checklist

### 1. JSON Content
- [ ] Creare `laravel/config/local/fixcity/database/content/pages/tests.[pagina-name].json`
- [ ] Creare `laravel/config/local/ptv/database/content/pages/tests.[pagina-name].json`
- [ ] Definire blocchi con type generici (hero, card, navigation, etc.)
- [ ] Set weight per ordinamento
- [ ] Verificare nodo `"slug": "tests.[pagina-name]"`

### 2. Block Views
- [ ] Creare block views mancanti in `laravel/Themes/Sixteen/resources/views/components/blocks/<type>/`
- [ ] Usare classi Bootstrap Italia (replicate con Tailwind @apply)
- [ ] Assicurarsi che blocchi siano universali (NOT page-specific)

### 3. Test Pagina
- [ ] Visitare `http://fixcity.local/it/tests/[pagina-name]`
- [ ] Visitare `http://ptv.local/it/tests/[pagina-name]`
- [ ] Verificare rendering corretto

## GitHub Issues & Discussions - Design Comuni Replication

_Fonte: `design-comuni-issue-tracking.md`_

# GitHub Issues & Discussions - Design Comuni Replication

Benvenuto nel sistema di tracking delle issue per il progetto **Design Comuni Replication**.

## 📋 Quick Links

- **🗺️ Roadmap**: [View 12-week plan](../.planning/ROADMAP.md)
- **🗺️ Roadmap**: [View 12-week plan](../.planning/roadmap.md)
- **📊 Project Summary**: [View status](../laravel/Themes/Sixteen/docs/DESIGN_COMUNI_PROJECT_SUMMARY.md)
- **📚 Team Guide**: [Read guide](../laravel/Themes/Sixteen/docs/DESIGN_COMUNI_TEAM_GUIDE.md)
- **🏗️ Architecture**: [View decisions](../_bmad-output/design-comuni-architecture.md)
- **🔍 Research**: [View analysis](../.planning/research/design-comuni-pages.md)

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
## 🎯 What We're Building

Replicating **38 Design Comuni static pages** using **Tailwind CSS + Alpine.js** with **JSON-driven content blocks**.

**Source**: https://italia.github.io/design-comuni-pagine-statiche/  
**Target**: http://fixcity.local/it/tests/[page-slug]

## Design Comuni Italia - Architectural Decisions

_Fonte: `discussions/design-comuni-architecture.md`_

# Design Comuni Italia - Architectural Decisions

> **Obsoleto: `npm run copy` non esiste piu' (2026-11-11).** Gli asset dei temi
> arrivano nella document root con un symlink, non con una copia. Per il
> procedimento valido vedi
> [Xot/docs/theme-assets-workflow.md](/laravel/Modules/Xot/docs/theme-assets-workflow.md).
> Le istruzioni di copia qui sotto sono lasciate come documentazione storica.

This discussion documents the key architectural decisions for replicating the 38 static pages from [Design Comuni Italia](https://italia.github.io/design-comuni-pagine-statiche/) in the FixCity project.

---

## 🎯 Goal

Replicate **EXACTLY** 38 static pages with:
- **100% HTML Parity** inside `<body>` tag (excluding scripts)
- **100% Visual Parity** (screenshot match)
- **Tailwind CSS** with @apply (NOT Bootstrap imports)
- **JSON-driven content** (NOT hardcoded HTML)
- **Universal reusable blocks** (NOT page-specific)

---

## 🏗️ Architecture Decisions

### 1. ONE [slug].blade.php for ALL Pages ✅

**Decision**: Use single dynamic blade file for all 38 pages.

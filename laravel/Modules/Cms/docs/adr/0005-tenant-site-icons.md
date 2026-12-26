---
title: "ADR - Le icone del sito (favicon, icona iOS, manifest) sono configurazione del tenant"
type: decision
module: Cms
tags: [adr, cms, head, favicon, tenant, branding]
created: 2026-12-14
updated: 2026-12-14
status: "accepted"
date: 2026-12-14
decision-makers:
related:
  - ../../app/View/Components/Head.php
  - ../../../Xot/app/Datas/MetatagData.php
  - ../../../../config/local/techplanner/metatag.php
  - ../../tests/Feature/Head/SiteIconsTest.php
  - ../../../TechPlanner/tests/Unit/Content/SiteIconsContractTest.php
qmd: "ADR 0005 tenant site icons quaeris"
---

# ADR: le icone del sito sono configurazione del tenant

## Context and Problem Statement

- Moduli e temi sono condivisi fra più siti. `Head::applyIcons` cercava le icone solo nel tema (`Themes/<T>/public`) e,
  per il favicon, nel `favicon.ico` del public root: nessun sito poteva avere le proprie icone senza toccare un file
  condiviso con gli altri.
- Risultato su sottana.com (2026-12-14): favicon = elmo di Iron Man (il `public_html/favicon.ico` di default, marchio di
  terzi), apple-touch-icon del tema Two corrotto da una conversione CRLF→LF fin dal commit che l'ha aggiunto, pannelli
  Filament con il favicon di Xot.

Domanda: dove si dichiara l'identità visiva di un sito?

## Decision Drivers

- Moduli e temi condivisi: nessuna identità di un sito dentro codice o asset comuni.
- Configurazione di un sito solo nel tenant (`config/<tenant>`), letta a runtime senza `config:cache`.
- Gli altri tenant non devono cambiare comportamento.
- Mai linkare un file che non esiste o che sta fuori dal public root.

## Considered Options

- Icone nel tema (`Themes/Two/public`): il tema è condiviso, l'elefantino comparirebbe su ogni sito che lo usa.
- Sostituire `public_html/favicon.ico`: file tracciato e condiviso dai checkout dello stesso repository.
- **Icone dichiarate dal tenant in `metatag.php`, file nel modulo cliente del sito** (scelta).

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta: **icone dichiarate dal tenant**, perché tenant e modulo cliente sono gli unici posti che appartengono a un solo sito.


- Il tenant dichiara le icone in `config/<tenant>/metatag.php`: `favicon` (ICO 16/32/48), `favicon_svg`,
  `apple_touch_icon` (PNG 180 pieno), `web_manifest`. Proprietà nullable di `Xot\Datas\MetatagData`, null di default.
- `Head::applyIcons` usa per ciascuna, in ordine: icona del tenant → icona del tema → `favicon.ico` del public root. Un
  percorso del tenant vale solo se inizia con `/`, non contiene `..` e il file esiste non vuoto sotto il public root.
  ICO con `sizes="32x32"` accanto all'SVG con `type`, così i browser moderni prendono l'SVG.
- I pannelli Filament leggono lo stesso `metatag.favicon` (`ApplyMetatagToPanelAction`).
- I file stanno nel **modulo cliente** del sito (per sottana.com `Modules/TechPlanner/public/icons`, logo in `.../public/brand`),
  pubblicati dal symlink standard `public_html/assets/<modulo>`. Il modulo cliente è l'unico modulo di un solo sito: può avere
  tutte le personalizzazioni; Cms, Xot, i temi e gli altri moduli servono molti progetti e restano neutri.
- `MetatagData` legge il file del tenant a ogni richiesta (`GetTenantConfigArrayAction`): non serve `config:cache`.

### Consequences

- Positiva: ogni sito ha la sua identità senza toccare codice condiviso; gli altri tenant non cambiano (proprietà null).
- Negativa/debito: i file del modulo cliente in `public/` vanno versionati con `git add -f` (`public/` è in `.gitignore`).
- `public_html/favicon.ico` resta raggiungibile a `/favicon.ico` per i client che non leggono i `<link>`.

### Confirmation

- `Modules/Cms/tests/Feature/Head/SiteIconsTest.php`: icone del tenant linkate (SVG compreso), ripiego invariato senza,
  percorsi mancanti / `modulo::` / con `..` mai linkati.
- `Modules/TechPlanner/tests/Unit/Content/SiteIconsContractTest.php`: file dichiarati esistenti, PNG con firma valida e misura
  giusta, ICO 16/32/48, SVG, logo, manifest con icone esistenti e maskable, file nel modulo cliente.

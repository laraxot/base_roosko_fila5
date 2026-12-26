---
created: 2026-12-14
document_type: story
updated: 2026-12-16
title: "Dashboard vuote: le viste stub vincono sulla vista di Filament"
status: review
date: 2026-12-14
module: Xot
related:
  - ../../../Quaeris/docs/stories/0054-audit-issue-chiuse-riapertura.story.md
qmd: "bmad dashboard vuota GetViewByClass XotBaseDashboard stub dashboard.blade.php x-filament::page"
---

# Dashboard di modulo vuote dopo la risoluzione vista per classe

## Context and Problem Statement

Da `ea2acb798d` (10/12) `XotBaseDashboard` sceglie la vista per convenzione di nome. In 12 moduli esisteva un file `dashboard.blade.php` vuoto (`<x-filament::page></x-filament::page>`), rimasto inutilizzato fino ad allora: la dashboard lo ha adottato e non disegna piu' `$this->content`, quindi niente filtri ne' widget. Come si torna a mostrare il contenuto?

## Decision Drivers

- La correzione va nel punto comune, non in ogni dashboard.
- `GetViewByClassTest` richiede il trait su `XotBaseDashboard`.
- Senza file per convenzione il trait ricade sulla vista di Filament, che rende `$this->content`.

## Considered Options

- Togliere il trait da `XotBaseDashboard`.
- Scrivere `{{ $this->content }}` nei 12 file.
- Cancellare i 12 file vuoti.

## Decision Outcome

Chosen option: "cancellare i 12 file vuoti", because non hanno contenuto ne' riferimenti per nome, e il test sul trait resta valido.

Moduli: Activity, Cms, Gdpr, Geo, Job, Lang, Media, Notify, Quaeris, Tenant, UI, User. `Chart` e `Limesurvey` dichiarano `$view` esplicito su un file vuoto: erano cosi' anche prima, fuori da questa story.

### Consequences

- Good, because le dashboard tornano al comportamento precedente al 10/12 senza nuovo codice.
- Bad, because un file vista vuoto creato in futuro riprodurrebbe il difetto in silenzio.

### Confirmation

`(new $class)->getView()` per ogni sottoclasse di `Filament\Pages\Dashboard`: le 12 danno `filament-panels::pages.page` (prima davano la vista del modulo). Non provato in un browser. Nessun test eseguito.

## Acceptance Criteria

- [x] Nessuna dashboard senza `$view` esplicito risolve su una vista priva di contenuto
- [ ] Prova visiva della dashboard Quaeris nel pannello

## Esito

In attesa della prova visiva.

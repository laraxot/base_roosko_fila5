---
title: "Togliere i gemelli Resolve delle lingue traducibili"
type: story
status: review
date: 2026-12-22
module: Lang
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../glossary.md
qmd: "bmad story lang ResolveTranslatableLocalesAction GetDefaultTranslatableLocaleAction"
---

# Togliere i gemelli Resolve delle lingue traducibili

## Context and Problem Statement

Editor e selettore lingua chiamano `GetTranslatableLocalesAction` e `GetDefaultTranslatableLocaleAction`. Le copie `Resolve*` hanno lo stesso corpo e nessun chiamante di produzione. Quale nome resta?

## Decision Drivers

- ADR Xot 0016.
- Resource, switcher e `LangConfigData` importano già le classi `Get*`.

## Considered Options

- Tenere le copie.
- Cancellare `ResolveTranslatableLocalesAction` e `ResolveDefaultTranslatableLocaleAction`.

## Decision Outcome

Chosen option: "cancellare le copie", because il comportamento è già nelle classi `Get*`.

### Consequences

- Good, because la ricerca di una lingua trova un solo file.
- Neutral, because non esistono test dedicati col nome `Resolve*` da spostare.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`

## Acceptance Criteria

- [x] Assenti i due file `Resolve*` in `app/Actions`
- [x] Glossario Lang compilato
- [x] Sprint key aggiornata

## Esito

- Rimossi `ResolveDefaultTranslatableLocaleAction` e `ResolveTranslatableLocalesAction`.
- Glossario Lang compilato. Guardia naming verde nella story Xot 4105.

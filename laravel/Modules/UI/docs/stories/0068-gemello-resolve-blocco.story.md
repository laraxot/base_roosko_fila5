---
title: "Togliere il gemello Resolve della localizzazione blocchi"
type: story
status: review
date: 2026-12-22
module: UI
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../contracts/get-localized-block-data-action.md
  - ../adr/0004-optional-cms-delegation-for-block-data.md
qmd: "bmad story ui ResolveLocalizedBlockDataAction GetLocalizedBlockDataAction Cms"
---

# Togliere il gemello Resolve della localizzazione blocchi

## Context and Problem Statement

`Block` chiama `GetLocalizedBlockDataAction`, che delega a `Modules\Cms\Actions\GetLocalizedBlockDataAction`. La copia `ResolveLocalizedBlockDataAction` punta ancora alla classe Cms col nome vecchio. Se qualcuno la richiamasse, i blocchi non verrebbero localizzati. Quale file resta?

## Decision Drivers

- ADR Xot 0016 e ADR UI 0004.
- Il test vivo usa già la stringa Cms `GetLocalizedBlockDataAction`.

## Considered Options

- Tenere la copia e correggerne la stringa Cms.
- Cancellare copia, test e contratto col nome `resolve-*`.

## Decision Outcome

Chosen option: "cancellare la copia", because il componente e il test usano già `Get*`, e la copia punta a una classe Cms che non è il nome attuale.

### Consequences

- Good, because la delega Cms ha un solo nome, allineato al commento dell'Action viva.
- Neutral, because il modulo Cms non è in questo checkout: la stringa resta il contratto tra UI e Cms.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`

## Acceptance Criteria

- [x] Assenti classe, test e contratto `ResolveLocalizedBlockData`
- [x] ADR 0004 punta al contratto `get-localized-block-data-action.md`
- [x] Glossario UI compilato
- [x] Sprint key aggiornata

## Esito

- Rimossi classe, test e contratto `ResolveLocalizedBlockData`.
- ADR aggiornati sul nome `GetLocalizedBlockDataAction`. Glossario UI compilato.
- Guardia naming verde nella story Xot 4105.

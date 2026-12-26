---
created: 2026-12-10
document_type: story
updated: 2026-12-16
title: "Una sola regola di nome per la vista: unire ripiego piatto e GetViewByClassAction"
status: proposed
date: 2026-12-09
module: Xot
related:
  - ../adr/0050-view-per-convenzione-mai-dichiarata.md
  - 0217-view-ricavata-dalla-classe.story.md
qmd: "vista per convenzione ripiego piatto filament.pages classe-kebab GetViewByClassAction executeInHierarchy checkPrev nome vuoto XotBasePage unificare"
---

# Una sola regola di nome per la vista

## Context and Problem Statement

`XotBasePage::getView()` oggi ha due regole di nome: il percorso completo del namespace
(`GetViewByClassAction`, `trade::filament.clusters.portfolios.pages.alpaca`) e un ripiego piatto
`{modulo}::filament.pages.{classe-kebab}` che serve le figlie di una astratta (`PortfolioPage` ->
`trade::filament.pages.portfolio-page`, fuori dalla cartella del cluster). Widget, colonne, entry e campi usano solo la prima.
Inoltre `GetViewByClassAction::checkPrev` fa collassare a vuoto il nome di una classe uguale al suo gruppo
(`PortfolioPage` in `Portfolios\Pages`). Quale regola di nome tiene il codice e quale si toglie?

## Decision Drivers

- Chi sposta un blade deve poter prevedere il percorso da una sola regola.
- Il ripiego piatto e' nato per aggirare il nome vuoto: se il nome non collassa, non serve.
- Xot e' condiviso con altri progetti: nessuna rottura per chi usa `HasConventionalView` (Ptv, «la convenzione vince»).

## Considered Options

- Tenere le due regole (stato attuale).
- Correggere `checkPrev` (non togliere il singolare se resta vuoto) e spostare `portfolio-page` in
  `filament/clusters/portfolios/pages/portfolio`; togliere il ripiego piatto.
- Tenere il ripiego piatto e usarlo anche per widget e trait.

## Decision Outcome

Da decidere. Proposta: seconda opzione, con foto di `getView()` prima/dopo
(`bashscripts/tools/filament/view-snapshot.php`) e md5 del blade spostato.

### Consequences

- Good, because una regola sola, documentata nell'ADR 0050.
- Bad, because cambia il percorso atteso in Trade e puo' toccare altri progetti che condividono Xot.

### Confirmation

Test unitario di `checkPrev` sul nome vuoto; diff vuoto della foto su tutte le classi; `ViewIsResolvedByClassGuardTest`.

## Acceptance Criteria

- [ ] `XotBasePage::getView()` usa solo `executeInHierarchy()`, nessun `conventionalViewName()` privato.
- [ ] `checkPrev` non produce segmenti vuoti (test).
- [ ] Trade: `portfolio-page` nel percorso del cluster, 17 test di pannello verdi.
- [ ] Verificato con i progetti che condividono Xot (Ptv, restaurant) prima del push.

---
title: "Togliere i gemelli Resolve del percorso log"
type: story
status: review
date: 2026-12-22
module: Activity
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../adr/0003-log-viewer-single-path-resolver.md
  - ../contracts/get-log-file-path-action.md
qmd: "bmad story activity ResolveLogFilePathAction GetLogFilePathAction gemello log viewer"
---

# Togliere i gemelli Resolve del percorso log

## Context and Problem Statement

Il visualizzatore log usa `GetLogDirectoryAction` e `GetLogFilePathAction`. Accanto restano `ResolveLogDirectoryAction` e `ResolveLogFilePathAction`, con lo stesso corpo eseguibile, più il test e il contratto col nome vecchio. Quale file deve restare?

## Decision Drivers

- ADR Xot 0016: lettura e derivazione si chiamano `Get*`.
- I chiamanti di produzione (`LogViewer`, download, stato del viewer) usano già `Get*`.

## Considered Options

- Tenere entrambi i nomi.
- Cancellare le copie `Resolve*` e lasciare contratto e test del `Get*`.

## Decision Outcome

Chosen option: "cancellare le copie `Resolve*`", because il comportamento vive già nelle classi `Get*` chiamate dal viewer.

### Consequences

- Good, because un solo percorso di file per la cartella e il file di log.
- Bad, because lo stub ADR `log-viewer-single-path-resolver.md` va riallineato al contratto `get-*`.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`
- Il test `GetLogFilePathActionTest` resta; il gemello `Resolve*` viene tolto.

## Acceptance Criteria

- [x] Assenti `ResolveLogDirectoryAction.php` e `ResolveLogFilePathAction.php`
- [x] Assente `resolve-log-file-path-action.md`
- [x] Sprint key aggiornata

## Esito

- Rimossi `ResolveLogDirectoryAction`, `ResolveLogFilePathAction`, il test gemello e `resolve-log-file-path-action.md`.
- Guardia `NoResolveActionNamingTest`: inclusa nei 9 passed della story Xot 4105.
- `GetLogFilePathActionTest` non eseguito fino alle asserzioni: bootstrap rifiuta il DB remoto `10.100.200.53`.

---
updated: 2026-12-16
title: "PHPStan Modules: bootstrap marker + Safe\\glob EmptyBody"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ./0388-phpstan-modules-zero-swarm-root-cause.story.md
  - ./0390-testcase-file-declares-group-ssot.story.md
  - ../../Activity/docs/stories/0030-folio-routing-centralization.story.md
qmd: "phpstan bootstrap conflict marker Activity Folio test Safe glob EmptyBodyMultiline"
---

# PHPStan Modules: bootstrap marker + Safe\\glob

## Context and Problem Statement

`phpstan analyse Modules` falliva al bootstrap Larastan con
`syntax error, unexpected token "<<"` durante `discoverPages` Activity. Come
tornare a zero senza ignore/baseline?

## Decision Drivers

- Marker mai in PHP eseguibile (ADR root 0008)
- `theCodingMachineSafe.function`: `glob` → `Safe\glob`
- Root cause, non soppressione

## Considered Options

- Escludere il test dal path PHPStan (scartato)
- Risolvere il marker + Safe\\glob

## Decision Outcome

Chosen option: "fix marker + Safe\\glob", because sblocca il bootstrap e
allinea il test EmptyBody al pattern già usato nel modulo.

### Consequences

- Good, because gate Modules riparte
- Neutral, because citazioni `<<<<<<<` nei test NoConflictMarkers restano in stringa

### Confirmation

- `phpstan analyse Modules` → `[OK] No errors`
- Pest sui due file toccati

## Acceptance Criteria

- [x] Nessun `<<<<<<<` in PHP che rompe il parse
- [x] EmptyBodyMultilineTest usa Safe\\glob
- [x] PHPStan Modules OK

## Esito

2026-12-16: Activity `ActivityServiceProviderNoFolioMountTest` — merge use
Assert + Safe\\file_get_contents. Xot EmptyBody — `use function Safe\\glob` +
`array_filter` is_string. Gate `[OK] No errors`.

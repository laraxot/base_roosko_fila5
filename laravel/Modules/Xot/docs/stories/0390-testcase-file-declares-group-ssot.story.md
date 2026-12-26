---
updated: 2026-12-16
title: "TestCase: fileDeclaresGroup SSoT su XotBaseTestCase"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ./0388-phpstan-modules-zero-swarm-root-cause.story.md
qmd: "phpstan testcase fileDeclaresGroup resolvePestTestFile camelCase method.notFound icl ptv"
---

# TestCase: fileDeclaresGroup SSoT su XotBaseTestCase

## Context and Problem Statement

PHPStan segnalava 6 errori su ICL/Ptv `TestCase`: chiamate a
`testFileDeclaresGroup` / `fileDeclaresGroup` con metodo assente o
`test_file_declares_group` unused. Come si evita la deriva di naming tra moduli?

## Decision Drivers

- English camelCase identifiers (mai snake per metodi nuovi)
- DRY: helper Pest-group in un solo posto
- Nessuna baseline / ignore

## Considered Options

- Fix solo ICL/Ptv con rename locale
- SSoT su `XotBaseTestCase` + TestCase foglia thin

## Decision Outcome

Chosen option: "SSoT `XotBaseTestCase::fileDeclaresGroup` + `resolvePestTestFile`",
because i moduli condividono lo stesso problema Pest/`groups()` e la deriva
camel/snake ripete method.notFound.

### Consequences

- Good, because un solo contratto di naming
- Bad, because altri TestCase (Sigma, UI, …) hanno ancora copie inline di
  `resolvePestTestFile` — follow-up boy-scout
- Neutral, because comportamento skip DB invariato

### Confirmation

- `phpstan analyse Modules` → `[OK] No errors`
- ICL/Ptv TestCase senza metodi duplicati

## Acceptance Criteria

- [x] Helper su `XotBaseTestCase` (camelCase)
- [x] ICL + Ptv usano il parent, no duplicati
- [x] PHPStan Modules 0

## Esito

2026-12-16g: SSoT in `XotBaseTestCase` (`fileDeclaresGroup` + `resolvePestTestFile`);
ICL/Ptv thin; rimossi override `private resolvePestTestFile` da 7 moduli (visibility).
`phpstan analyse Modules` → `[OK] No errors`. Pest Ptv CompilaShowsWorkerHeader **5 passed**.
Causa errori utente = mismatch `testFileDeclaresGroup` / `test_file_declares_group`.

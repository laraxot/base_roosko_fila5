---
updated: 2026-12-16
title: "Classi stub vuote: sempre `// ...`, mai `{}` né commenti morti"
type: story
status: done
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0074-corpi-vuoti-sempre-su-piu-righe.md
  - ./0411-corpi-vuoti-multiriga-pint.story.md
qmd: "story 0412 empty body placeholder // ... Dashboard XotBaseDashboard UX leggibilità EmptyBodyMultilineTest ADR 0074"
---

# Classi stub vuote: sempre `// ...`, mai `{}` né commenti morti

## Context and Problem Statement

Marco: «non fare `class Dashboard extends XotBaseDashboard {}` — fa `{\n    // ...\n}` per dare leggibilità e
aumentare l'esperienza utente; cerca e sistema gli errori simili; aggiorna docs/ADR». La story 0411 ha spento
`single_line_empty_body` e ha espanso i `{}` in linea. Restava il senso del segnaposto: un corpo solo whitespace
(o con commenti morti) non comunica «stub intenzionale che eredita tutto». Come chiudere la regola UX?

## Decision Drivers

- Chi apre un Dashboard/Register/Policy stub deve capire subito che è vuoto per scelta, non dimenticato.
- Una sola forma condivisa (`// ...`) batte commenti ad hoc (`//`, `// inherits`).
- Il gate Pest deve rifiutare anche i commenti morti, non solo `{\n}`.

## Considered Options

1. Solo graffe multilinea, senza segnaposto.
2. Segnaposto `// ...` obbligatorio + ADR/test rafforzati.
3. Docblock o attributo PHP su ogni stub.

## Decision Outcome

Chosen option: "2", because è KISS, già usato in 0411, e rende l'intento leggibile senza API nuova.

### Consequences

- Good, because UX di lettura uniforme su Dashboard e stub simili.
- Good, because ADR 0074 spiega il *perché* (contratto di ereditarietà), non solo il *come*.
- Bad, because chi scrive un commento diverso nel corpo vuoto fallisce il gate (voluto).

### Confirmation

- Scanner produzione Modules/Themes/app: 0 stub senza `// ...`.
- Fix espliciti: Media/ICL/Performance `Dashboard`, User `Register`, `app/Http/Controllers/Controller`.
- Pest `EmptyBodyMultilineTest` (3 test) verde.
- ADR 0074 aggiornato (perché del placeholder) + riga in `adr/index.md`.

## Acceptance Criteria

- [x] Nessuna classe di produzione senza membri ha corpo diverso da `// ...`.
- [x] ADR 0074 documenta UX/intent del segnaposto.
- [x] Gate Pest rifiuta commenti morti nel corpo vuoto (esclusi `tests/`).

## Tasks

- [x] Inventario + fix stub Dashboard/Register/Controller.
- [x] Rafforzare `EmptyBodyMultilineTest` (solo `// ...` conta).
- [x] Aggiornare ADR 0074 + indice + memoria second brain.
- [x] Pest gate eseguito.

## References

- `laravel/Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`
- `laravel/Modules/Xot/docs/adr/0074-corpi-vuoti-sempre-su-piu-righe.md`

---
updated: 2026-12-16
title: "Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
informed:
  - agenti
related:
  - ../adr/0074-corpi-vuoti-sempre-su-piu-righe.md
  - ./0412-empty-body-placeholder-ux.story.md
qmd: "story 0411 corpo vuoto {} classe costruttore Pint single_line_empty_body leggibilità EmptyBodyMultilineTest"
---

# Corpi vuoti `{}` su una riga: spenta single_line_empty_body di Pint, corpi espansi su più righe

## Context and Problem Statement

Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità; cerca e sistema gli errori
simili, capisci la regola». Il 2026-12-16 655 file di moduli, temi e `app/` avevano un corpo vuoto `{}` sulla riga
della firma (266 dichiarazioni di classe/interfaccia/trait/enum, il resto costruttori con property promotion e
metodi vuoti). Causa: il preset `laravel` di Pint attiva `single_line_empty_body`; nessun `pint.json` la spegneva.

## Decision Drivers

* Leggibilità: inizio e fine della classe visibili, corpo vuoto riconoscibile come scelta.
* Correggere la causa (il formatter), non i sintomi: altrimenti il prossimo `pint` li ricollassa.
* Gate automatico, perché la regola sopravviva a nuovi file e nuovi `pint.json`.

## Considered Options

1. Correzione a mano dei file.
2. `single_line_empty_body: false` in ogni `pint.json` e riformattazione con Pint.
3. Commento segnaposto in ogni corpo vuoto.

## Decision Outcome

Opzione 2, motivata in ADR 0074.

### Consequences

* Diff di soli spazi in molti file di 18 repo; nessun cambio di comportamento.
* Test `EmptyBodyMultilineTest` blocca regressioni.

### Confirmation

- [x] RED: gate fallito prima del fix (655 file, 8 `pint.json`).
- [x] `single_line_empty_body: false` in `laravel/pint.json` e nei 7 `pint.json` di modulo.
- [x] Pint eseguito sui 391 file segnalati; 652 file toccati in 18 repo, tutti con diff di soli spazi o `// ...`
  (verifica normalizzata contro HEAD), `php -l` pulito.
- [x] Gate `EmptyBodyMultilineTest` verde (3 test: pint.json, nessun `{}` in linea, classi vuote con `// ...`).
- [x] PHPStan `Modules` 0 errori prima della riformattazione (solo spazi/commenti dopo: nessun impatto sui tipi).
- [x] ADR 0074 + indice ADR + memoria aggiornati.

## Tasks

- [x] Censimento e causa (Pint preset `laravel` → `single_line_empty_body`).
- [x] Test di gate `Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`.
- [x] Config Pint.
- [x] Riformattazione e commit locale per repo (nessun push: remote condivisi con sync in corso).

## Coordinamento

Sessioni `395609091911` e `bbd01ceb` hanno lavorato sulla stessa richiesta dalle 12:00, senza lock né story:
hanno aggiunto `// ...` nelle 279 classi vuote. Il risultato è compatibile e uniforme (verificato); i commit per
repo includono il loro lavoro sugli stessi file.

## Seguiti (fuori scope)

- `BmadStoriesAreMadrFormatTest` / `StoryFilenamesAreNumberedTest`: 444 story esistenti senza sezioni MADR o con
  numero duplicato (es. Lang 0074, Media 0074), probabilmente rientrate col merge `laraxot/dev` a storie scollegate.

## References

- `laravel/pint.json`, `laravel/Modules/*/pint.json`
- php-cs-fixer rule `single_line_empty_body` (preset Laravel di Pint)

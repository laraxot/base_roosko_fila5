---
title: "Tutti gli ADR e le story BMAD seguono MADR 4.0.0"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-09
decision-makers: [Xot]
consulted: [adr.github.io/madr 4.0.0]
informed: [tutti i moduli e temi Laraxot]
qmd: "ADR 0049 MADR 4.0.0 adozione ADR story formato intestazioni inglesi Chosen option Good because status superseded by ADR-NNNN template 0000 gate AdrsAreMadrFormatTest"
related:
  - ./0000-template.md
  - ./0039-bmad-stories-use-madr.md
  - ./0040-bmad-stories-numbered-filenames.md
  - ../stories/0000-template.story.md
  - ../../tests/Unit/Docs/AdrsAreMadrFormatTest.php
---

# Tutti gli ADR e le story BMAD seguono MADR 4.0.0

## Context and Problem Statement

Al 2026-12-09 i 108 ADR numerati di moduli e temi usano tre forme: 89 con intestazioni italiane (Contesto/Decisione, imposte dalla regola 2 di [0039](./0039-bmad-stories-use-madr.md)), 13 MADR inglese, 6 fuori da ogni formato. Il template Xot `0000-template.md`, citato da 38 file, era stato cancellato dal sync `17d66330da`, e nessun test controllava il corpo degli ADR. Quale formato rende gli ADR leggibili, cercabili e verificabili come le story, e come lo facciamo rispettare?

## Decision Drivers

* Uno standard esterno, documentato e versionato, invece di un formato locale che deriva a ogni agente.
* Stessa grammatica per ADR e story BMAD (ADR 0039 l'ha già data alle story).
* Intestazioni stabili per `grep`, QMD e gate Pest.
* Nessuna riscrittura di massa: dati e storia restano, si migra al tocco.

## Considered Options

* MADR 4.0.0 con intestazioni e formule fisse inglesi, testo libero italiano
* MADR tradotto in italiano (stato attuale degli ADR, regola 2 di 0039)
* Nygard classico (Status/Context/Decision/Consequences)
* Forma libera per pacchetto

## Decision Outcome

Chosen option: "MADR 4.0.0 con intestazioni e formule fisse inglesi, testo libero italiano", because è l'unica opzione che usa lo standard alla lettera (strumenti e agenti lo riconoscono), allinea ADR e story sulle stesse intestazioni e permette un gate meccanico.

Regole:

1. Ogni ADR **nuovo** nasce da [0000-template.md](./0000-template.md) (MADR 4.0.0 completo). Obbligatorie per MADR: titolo, `## Context and Problem Statement`, `## Considered Options`, `## Decision Outcome` con la riga `Chosen option: "…", because …`. Nel progetto sono attese anche `## Decision Drivers`, `### Consequences` (`Good, because` / `Bad, because` / `Neutral, because`) e `### Confirmation` con il test che fa da fitness function. Facoltative: `## Pros and Cons of the Options`, `## More Information`.
2. Frontmatter MADR: `status` tra virgolette (`"proposed"`, `"accepted"`, `"rejected"`, `"deprecated"`, `"superseded by ADR-NNNN"` — solo l'identificativo, senza link), `date` = ultimo aggiornamento, `decision-makers`, `consulted`, `informed`; più `qmd` (obbligo del progetto).
3. Nome file `NNNN-titolo-con-trattini.md`, invariato (Xot 0040 e memoria `adr-numbered-madr-template`). La cartella resta `docs/adr/` del pacchetto owner, non `docs/decisions/` di MADR: rinominare 20+ cartelle e 38 link non porta valore.
4. Titolo senza numero; un ADR = una decisione; elenchi con `*`.
5. Supersede: il vecchio ADR passa a `status: "superseded by ADR-NNNN"`, il nuovo lo cita in `## More Information`. Superamento parziale: il vecchio resta `accepted` e annota la regola superata.
6. La regola 2 di 0039 (intestazioni italiane per gli ADR) è **superata da questo ADR**. Gli ADR italiani legacy restano validi e si migrano quando vengono modificati (boy-scout).
7. Le story BMAD continuano a seguire 0039/0040 e il template [0000-template.story.md](../wiki/reference/raccolta-storie-e-requisiti.md#0000-template-story-db2282d44a), ora allineato a MADR 4.0.0 (formula `Chosen option`, `Pros and Cons`, `More Information`, ruoli RACI) più le estensioni BMAD Acceptance Criteria ed Esito.

### Consequences

* Good, because ADR e story hanno una sola grammatica e lo standard pubblico fa da documentazione.
* Good, because il gate rende misurabile il debito invece di affidarlo alla review.
* Bad, because per un periodo convivono ADR inglesi e italiani (89 legacy).
* Neutral, because `docs/adr/` diverge da `docs/decisions/` di MADR; è una scelta di path, non di formato.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php`:
  * ogni ADR numerato ha le tre sezioni obbligatorie MADR (o, se legacy, gli equivalenti italiani `## Contesto` + `## Decisione`/`## Esito`); nessun ADR fuori formato è ammesso (i 6 trovati il 2026-12-09 sono stati convertiti in MADR 4.0.0, story 0187);
  * ogni ADR con `date`/`created` dal 2026-12-09 in poi usa le intestazioni inglesi MADR e la riga `Chosen option:`;
  * `status` del frontmatter è un valore MADR.
* `BmadStoriesAreMadrFormatTest.php` resta il gate delle story.

## Pros and Cons of the Options

### MADR 4.0.0 con intestazioni inglesi

* Good, because coincide con lo standard e con le story.
* Bad, because intestazioni inglesi accanto a prosa italiana.

### MADR tradotto in italiano

* Good, because tutto in una lingua.
* Bad, because non è più MADR alla lettera e diverge dalle story.

### Nygard classico

* Good, because minimo.
* Bad, because senza opzioni considerate né conferma: perde il trade-off.

### Forma libera

* Bad, because è la causa dei 6 ADR non verificabili.

## More Information

* Fonte: <https://adr.github.io/madr/> (MADR 4.0.0, 2024-09-17). Differenze 3.x → 4.x: `Validation` → `### Confirmation` sotto Decision Outcome, `deciders` → `decision-makers`, status tra virgolette senza link, template minimal/bare.
* Supera parzialmente ADR-0039 (regola 2). Story: [0187-adopt-madr-4](../digests/stories-log.md).

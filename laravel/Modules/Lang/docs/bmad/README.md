---
title: "Lang — Documentazione BMAD"
type: note
tags: [documentation, bmad, lang]
created: 2026-10-06
updated: 2026-12-03
module: Lang
bmad: true
qmd: "Lang BMAD docs readme indice struttura architettura stories epics decision log wiki"
issues: []
discussions: []
---

# Lang — documentazione BMAD

Questa cartella contiene la documentazione con metodo BMAD del modulo Lang:
sistema completo di gestione di traduzioni e localizzazione per applicazioni
Laravel.

Punto di ingresso per il contenuto tecnico verificato:
[architecture.md](./architecture.md). Scopo del modulo:
[purpose.md](./purpose.md). Indice della cartella:
[00-index.md](./00-index.md) e [index.md](./index.md).

## Struttura

`bmad/` — architettura e decisioni:

```
bmad/
├── README.md                     # questo file
├── 00-index.md, index.md         # indici della cartella
├── architecture.md               # architettura verificata sul codice
├── architecture/                 # specifiche e regole di progetto
│   ├── core-architecture.md
│   ├── api-reference.md
│   ├── rules.md
│   ├── structure.md
│   ├── module-boundary.md
│   ├── module-architecture-legacy.md
│   ├── autolabel-flow-complete.md
│   ├── translation-structure-expanded.md
│   └── translation-field-structure-complete.md
├── audits/                       # audit del modulo (lang-audit.md)
├── stories/                      # story BMAD
├── epics/                        # roadmap per epic
├── brainstorming/                # artefatti di brainstorming
├── bugfix/                       # analisi e correzioni
├── decision-log.md               # storico delle decisioni
├── analysis-results.md           # risultati delle analisi
├── code-quality-report.md        # quality gate
├── code-quality-improvement-report.md
├── code-redundancy-audit.md
├── coverage.md
├── database-model-coverage.md
└── bottlenecks.md
```

La base di conoscenza non sta qui ma un livello sopra, in
[`docs/wiki/`](../wiki/index.md), con fra le altre `how-to/` (guide pratiche:
cambio lingua, traduzioni automatiche…), `reference/` (pattern di lingua:
case sensitivity, errori di traduzione tipici…), `rules/` (vincoli locali),
`memories/` (protocolli per gli agenti: confidence, edit discipline,
metodologie AI), `product/`, `overviews/`, `concepts/`.

## Da dove partire

1. **Capire il modulo:** [00-index.md](./00-index.md) e
   [purpose.md](./purpose.md).
2. **Architettura:** [architecture.md](./architecture.md) — è la versione
   verificata sul codice; `architecture/core-architecture.md` e
   `architecture/module-architecture-legacy.md` sono materiale di progetto più
   vecchio e vanno letti dopo, non prima.
3. **Come si implementa:** `../wiki/how-to/`.
4. **Pattern e terminologia:** `../wiki/reference/` e `../wiki/concepts/`.
5. **Versione inglese della panoramica:** [readme-en.md](../readme-en.md).

## Stato del consolidamento

Riordino del 2026-10-06: rimossi 13 file duplicati (varianti di caso, versioni
superate), riorganizzati 37 file orfani nella struttura BMAD, ripulite le
cartelle legacy — 87 artefatti documentati, zero orfani al termine di quella
passata.

Il 2026-12-03 sono state fuse le ultime due coppie di questa cartella che
differivano solo per maiuscole (`ARCHITECTURE.md`/`architecture.md` e
`README.md`/`readme.md`): due file tracciati che differiscono solo per il caso
rendono il repository non clonabile su macOS e Windows
([convenzione-file-md-rule.md](../../../../../docs/rules/convenzione-file-md-rule.md)).
Nella cartella restano altre coppie con la variante a underscore
(`advanced-language-switching.md`/`advanced_language_switching.md`,
`automatic-translations.md`/`automatic_translations.md`,
`cms-link.md`/`cms_link.md`), che non sono collisioni di caso ma restano
duplicati da riconciliare.

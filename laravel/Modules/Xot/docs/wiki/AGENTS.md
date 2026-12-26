---
title: "Istruzioni Agenti Per Le Wiki Di Moduli E Temi"
type: rule
tags: [agents, llm-wiki, documentation]
created: 2026-04-15
updated: 2026-12-16
qmd: "istruzioni agenti wiki moduli temi ingest query lint"
issues: [179]
discussions: []
---

# Wiki di moduli e temi: istruzioni per gli agenti

Fonte unica per `docs/wiki/` (e `docs/llm-wiki/`, dove esiste) di ogni modulo e tema: gli
`AGENTS.md` delle singole wiki rimandano qui. Segue il pattern *LLM Wiki* di Karpathy.

## Cartelle

- `docs/raw/`: fonti grezze, sola lettura. Non si modificano e non si cancellano.
- `docs/wiki/`: pagine scritte dagli agenti; `index.md` è il catalogo, `log.md` registra gli ingest.
- `_archive/` e `_templates/` dentro la wiki, dove esistono, restano intatte.
- Le story non stanno nella wiki ma in `docs/stories/` ([ADR 0059](../adr/0059-story-solo-in-docs-stories.md)).

## Regole

- Un concetto, una pagina: prima di crearne una, cerca quella esistente.
- Ciò che riguarda un solo modulo o tema sta nella sua wiki. Ciò che è trasversale sta in
  [docs/](../../../../../docs/index.md), alla radice del repository, e dal modulo si linka.
- Se una fonte nuova contraddice una pagina non sovrascrivere: annota la contraddizione
  nella pagina (sezione «Contraddizioni») e chiedi.
- Ogni pagina ha almeno un link uscente che apre un file esistente.
- Nomi dei file e frontmatter:
  [convenzione dei file markdown](../../../../../docs/rules/convenzione-file-md-rule.md)
  (`title`, `created`, `updated` obbligatori, verificati in CI).
- Un ingest, un commit: `docs: {azione} {descrizione}`, con la issue GitHub nell'oggetto.

## Workflow

- **Ingest**: leggi la fonte in `raw/`, estrai concetti ed entità, crea o aggiorna le pagine,
  aggiorna `index.md` e `log.md`.
- **Query**: parti da `index.md`, leggi le pagine pertinenti, rispondi citandole.
- **Lint**: cerca contraddizioni, pagine orfane, affermazioni scadute e link rotti; riporta i
  percorsi.

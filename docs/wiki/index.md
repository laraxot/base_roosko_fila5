---
title: "Second brain di Roosko — indice"
type: index
created: 2026-12-26
updated: 2026-12-26
qmd: "indice wiki roosko second brain regole memorie progetto bootstrap agente"
---

# Second brain di Roosko

Questa wiki raccoglie le regole, le decisioni e le lezioni di **questo** progetto. Funziona così:
- **Regole:** una regola ha una sola fonte canonica; gli altri file la linkano.
- **Moduli e tema:** la conoscenza di un modulo sta nel `docs/` del modulo.
- **Fonti trasversali:** quelle comuni a tutti i progetti Laraxot (skill, comandi, concetti) stanno in `bashscripts/ai/wiki/`. È il repo `laraxot/bashscripts_fila5`, clonato nella radice e ignorato da git.

Modello operativo (capture → organize → distill → express): `bashscripts/ai/concepts/second-brain-canonical-operating-model.md`.

## Da leggere per primi

1. [Identità del progetto e mappa delle decisioni](project/identity-and-decision-map.md): cosa è Roosko, invarianti, decisioni prese.
2. [Ripresa del contesto](project/context-recovery.md): ambiente, comandi di verifica, dove si trova cosa.
3. [Trigger map](rules/00-TRIGGER_MAP.md): quale regola caricare per quale lavoro.

## Regole

| Regola | Di cosa parla |
|---|---|
| [Git](rules/git-workflow.md) | solo `dev`, niente branch né PR, forward-only, commit con issue, conflitti a mano, niente hook |
| [Architettura modulare](rules/modular-architecture.md) | repo del modulo come fonte, riallineamento del base, test nel modulo, regole di codice |
| [Controlli di qualità](rules/quality-gates.md) | PHPStan a zero, Pest, PHPMD e PHPInsights, CI |
| [Asset pubblici](rules/public-assets-symlinks.md) | `public_html` document root, symlink di temi e moduli |
| [Story BMAD e coordinamento](rules/bmad-stories-and-coordination.md) | dove stanno story e decisioni, come si coordinano gli agenti |
| [UI/UX](rules/ui-ux.md) | tre lenti di valutazione, modalità per superficie, tabelle, numeri, telefono, verifica su app vera |
| [Nomi dei file Markdown](rules/markdown-filenames.md) | niente date nei nomi, kebab-case |

## Memorie (lezioni con evidenza)

[Indice delle memorie](memories/INDEX.md)

## Altrove

- Prodotto: [`PRODUCT.md`](../../PRODUCT.md), stato: [`PROJECT.md`](../../PROJECT.md), avvio: [`README.md`](../../README.md).
- Specifica e audit: [`laravel/Modules/Roosko/docs/SPEC.md`](../../laravel/Modules/Roosko/docs/SPEC.md), [`laravel/Modules/Roosko/docs/audit/backlog.md`](../../laravel/Modules/Roosko/docs/audit/backlog.md).
- Story: `laravel/Modules/*/docs/stories/` e `laravel/Themes/TwentyOne/docs/stories/`.
- Skill e comandi condivisi: `bashscripts/ai/wiki/skills/INDEX.md`, `bashscripts/ai/wiki/commands/INDEX.md`.
- Registro delle modifiche a questa wiki: [log.md](log.md).

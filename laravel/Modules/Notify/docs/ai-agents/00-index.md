---
title: "00 index"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "00 index"
issues: []
discussions: []
status: draft
---

# AI agents docs index

**Path**: `bashscripts/ai/.agents/docs/`
**Last updated**: 2026-03-26
**Principio**: un argomento, un documento canonico, molti link, zero cloni.

## Hub canonici

| File | Scopo |
|---|---|
| [agents-overview.md](../wiki/reference/raccolta-interfaccia.md#agents-overview-a7470bc87f) | Preferenze utente stabili e orientamento generale |
| [architecture/00-index.md](../wiki/reference/raccolta-architettura.md#00-index-845ab44c09) | Decisioni architetturali canoniche |
| [architecture/filament-table-vs-blade-component.md](../wiki/reference/raccolta-interfaccia.md#filament-table-vs-blade-component-bfa49832c0) | Regola su Blade bridge-only e `XotBaseTableWidget` |
| [../ralph/00-index.md](../ralph/00-index.md) | Albero canonico Ralph locale: template, prompt e governance del loop |
| [../../../../docs/project/gsd-and-bmad-workflow.md](../../../../docs/project/gsd-and-bmad-workflow.md) | Workflow canonico BMAD + GSD + Ralph a livello progetto |
| [frontend/semantic-css.md](../wiki/reference/raccolta-interfaccia.md#semantic-css-6bf1036998) | Semantic CSS principles da MaintainableCSS |
| [../../../../docs/project/migration-philosophy-rule.md](../../../../docs/project/migration-philosophy-rule.md) | Regola canonica migrazioni: 1 modello = 1 migrazione |
| [openviking-setup.md](../wiki/reference/raccolta-strumenti.md#openviking-setup-1dca181a6e) | OpenViking context database: runtime globale, workspace progetto, comandi, MCP |
| [09-notebooklm-skill.md](../wiki/reference/raccolta-strumenti.md#09-notebooklm-skill-874ece4b2a) | NotebookLM skill: query notebook Google con browser automation, zero allucinazioni |

## Regole vive di questa fase

- riuso prima di invenzione;
- liste e collezioni strutturate su Filament table widget;
- i table widget del progetto estendono `XotBaseTableWidget`;
- gli indici sono il punto di ingresso, non i cloni documentali;
- una migrazione canonica per modello/tabella;
- Ralph resta nel suo albero dedicato; evitare nuove guide Ralph sparse in `docs/project/`, moduli o temi.

## Regole condivise agenti

| File | Scopo |
|------|-------|
| [accessor-auto-persistence.md](./accessor-auto-persistence.md) | Pattern SACRO Accessor con Auto-Persistenza |
| [ai-agents/index.md](./ai-agents/index.md) | Master index regole condivise Claude/Gemini/Qwen |
| [ai-agents/shared/accessor-mutator.md](./ai-agents/shared/accessor-mutator.md) | Pattern Accessor/Mutator: Livelli 1–4, auto-persistenza |
| [ai-agents/shared/critical-rules.md](../wiki/reference/raccolta-strumenti.md#critical-rules-3f09418459) | PHPStan L10, array syntax, DI, MCP |
| [ai-agents/shared/critical-rules.md](../wiki/reference/raccolta-strumenti.md#critical-rules-3f09418459) | PHPStan L10, array syntax, DI, MCP |
| [ai-agents/shared/translation-rules.md](./ai-agents/shared/translation-rules.md) | Struttura obbligatoria 5 chiavi per campo |

## Riferimenti bidirezionali

- [Architecture index](../wiki/reference/raccolta-architettura.md#00-index-845ab44c09)
- [Agents overview](../wiki/reference/raccolta-interfaccia.md#agents-overview-a7470bc87f)
- [AGENTS.md](../../../AGENTS.md)
- [CLAUDE.md](../../../CLAUDE.md)
- [gemini-2.md](../wiki/integrations/_da-riconciliare/gemini-2.md)
- [qwen-2.md](../wiki/integrations/_da-riconciliare/qwen-2.md)
- [Predict docs index](../../../laravel/Modules/Predict/docs/00-index.md)
- [TwentyOne docs index](../../../laravel/Themes/TwentyOne/docs/00-index.md)
- [AGENTS.md](../../../../AGENTS.md)
- [CLAUDE.md](../../../Geo/docs/root-md-files/claude.md)
- [gemini-2.md](../wiki/integrations/_da-riconciliare/gemini-2.md)
- [qwen-2.md](../wiki/integrations/_da-riconciliare/qwen-2.md)
- [Predict docs index](../../../laravel/Modules/Predict/docs/00-index.md)
- [TwentyOne docs index](../../../../Themes/TwentyOne/docs/00-index.md)
- [Frontend rules index](../rules/frontend/00-index.md)
- [Semantic CSS Rule](../rules/frontend/semantic-css-rule.md)

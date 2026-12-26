---
title: "ECC — indice operativo Xot"
type: index
status: review
updated: 2026-11-25
module: Xot
qmd: "ECC indice Xot verification gates esito phpstan saturazione swarm action naming"
---

# ECC — modulo Xot

<!-- supersedes: indice senza nota saturazione PHPStan; linked-from: ecc-ptvx-workflow SKILL, workflows.md; user: "fa tutto in parallelo utilizzando swarm + subagents + bmad + ecc + second brain" -->

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).
Ordine sintetico: [workflows.md](../wiki/reference/raccolta-funzionalita.md#workflows-edc5c27424).

Su worktree condiviso: prima di PHPStan rispettare saturazione HARD
([37-phpstan](../../../../../bashscripts/docs/prompts/quality-gates.md),
[04-swarm-multi-agente](../../../../../bashscripts/docs/prompts/agent-workflow.md),
[memoria](../../../../../bashscripts/ai/wiki/memories/phpstan-swarm-config.md#phpstan-host-saturation-max-three),
[STOP thrashing](../../../../../docs/chat/STOP-phpstan-process-thrashing.md)).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit](../bmad/audits/xot-audit.md) |
| PHPStan `Modules/Xot` | ultimo stato storico: 0 errori; gate globale corrente bloccato da parse error in `Modules/User` | `phpstan analyse Modules/Xot` storico; gate globale 2026-11-24 documentato in [xot-ecc-audit.md](./xot-ecc-audit.md) |
| Pest | skip documentato | DB di test configurato irraggiungibile + `TestDatabaseGuard` |
| Security review | parziale | P2-X3 `HandleArtisanActRequestAction`; `--force` solo su SQLite di test e symlink opt-in |
| Docs pack | aggiornato | audit, epics, decision-log, brainstorming, story |
| Action naming `Resolve*` → `Get*` | verificato staticamente (2026-12-11); Pest non eseguito | ADR [0016](../adr/0016-action-names-get-not-resolve.md) (ripristino 2026-12-11); Pest `NoResolveActionNamingTest` (ora anche `Resolves*` e `app/` intero); story [0199](../stories/0226-resolve-action-tornate-copia-non-spostamento.story.md); il 2026-11-25 era dato per verificato ma 25 file erano tornati su `dev` |
| Design for reuse (owner Actions) | verificato (2026-11-25) |
| getXlsFields contratto misto | verificato (2026-11-25) | ADR [0044](../adr/0044-getxlsfields-mixed-contract.md); story [0178](../stories/0205-getxlsfields-mixed-contract.story.md) | ADR [0043](../adr/0043-design-for-reuse-owner-actions.md); root [0007](../../../../../docs/adr/0007-design-for-reuse-owner-actions.md); GetEffective compose Merge (ADR [0042](../adr/0076-export-filter-state-merge-parity.md)); story [0177](../stories/0204-design-for-reuse-standing-order.story.md) |
| No docs archive folders | verificato (2026-11-25) | ADR [0041](../adr/0041-no-docs-archive-folders.md); root [0006](../../../../../docs/adr/0006-no-docs-archive-folders.md); Pest `NoDocsArchiveFoldersTest`; gitignore fleet |

Dettaglio: [xot-ecc-audit.md](./xot-ecc-audit.md)

## Audit convenzioni e qualità — 2026-11-24

L'audit corrente ha verificato AGENTS.md, le story BMAD attive, il contratto
`@see` e il perimetro ECC. Le correzioni consentite sono state limitate a
questa documentazione Xot. I marker Git rilevati in `Modules/UI` e `Modules/User`
restano fuori perimetro: non sono stati modificati.

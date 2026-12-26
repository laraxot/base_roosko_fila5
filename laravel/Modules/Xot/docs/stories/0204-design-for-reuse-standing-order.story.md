---
updated: 2026-12-16
status: done
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Standing order — design for reuse (owner Actions)"
type: story
qmd: "story 0177 design for reuse GetEffective GetAnno RatingData ADR 0043"
related:
  - ../adr/0043-design-for-reuse-owner-actions.md
  - ../adr/0076-export-filter-state-merge-parity.md
  - ../../../Ptv/docs/adr/0006-get-anno-from-anno-valutatore-filters.md
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
  - ../../../../../.cursor/rules/design-for-reuse.mdc
---

# Story 0177 — Design for reuse standing order

## Context and Problem Statement

L’utente impone: ogni intervento deve essere pensato e progettato riusabile.
I pezzi export (anno, catalogo rating, filtri Livewire) erano già spezzati in
owner diversi; mancava il principio standing + allineamento consumer residui.

## Decision Drivers

- ADR 0043 + dogfood stack IR/Ptv/Rating/Xot
- Eliminare `Resolve*` e path filtro duplicati
- ECC / second brain aggiornati

## Considered Options

- Solo memoria — rifiutato
- **ADR + rule + promozione consumer a SSoT** — scelta

## Decision Outcome

Chosen: ADR Xot 0043, rule Cursor, root pointer 0007, memoria; Export canali su
`GetEffectiveTableFiltersAction`; rimozione alias IR `ResolveAnno*`; header
Progressioni/Ptv su `GetAnno*`.

### Consequences

- Good: un solo posto per anno/filtri/catalogo.
- Bad: ADR 0042 Merge resta utile ma secondario a GetEffective per export.

### Confirmation

- **Wiring completo (2026-11-25):** `GetEffectiveTableFiltersAction` su
  `ExportXlsAction` + Lazy + `XotBaseExportAction` + `XotBaseExporter`;
  alias IR `ResolveAnno*` eliminato; MakePdf/Ricalcola (Ptv/Progressioni) usano
  `GetAnnoFromAnnoValutatoreFiltersAction`.
- Pest: **15 passed** (32 assertions) — GetEffective, Merge, CompilaParity,
  GetAnno (IR+Ptv).
- PHPStan level max file toccati: **0 errors**.
- Sprint `Xot/design-for-reuse-standing-order` → `done`.

## Riaffermazione utente 2026-11-25 15:12

«devi sempre agire pensare e progettare in ottica che tutto quello che fai sia
riutilizzabile, aggiorna docs/adr, fa tutto con bmad + ecc + second brain».

Esito: ADR 0042 contratto GetEffective→Merge chiarito; checklist in 0043;
rule Cursor `design-for-reuse.mdc` alwaysApply; memorie docs/wiki + bashscripts/ai;
ECC indice gia' punta 0043. Nessun nuovo pezzo one-off.

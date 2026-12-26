---
title: "Marker di conflitto committati in bashscripts: resolver annidato e bonifica"
type: story
status: in-progress
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "conflict markers committati bashscripts nested resolver ai_conflict_resolver settings.json malformed"
updated_at: "2026-12-16"
related:
  - "bashscripts/templates/github/ai_conflict_resolver.py"
  - "bashscripts/ai/wiki/rules/git-conflicts-merge.md"
  - "bashscripts/docs/git-conflict-markers-ai-fix.md"
  - "laravel/Modules/Xot/docs/stories/0240-phpstan-modules-zero-marker-recurrence.story.md"
---

# Story 0243 — Marker committati in bashscripts: resolver annidato + bonifica

## Context and Problem Statement

Claude Code segnalava `.claude/settings.json: Invalid or malformed JSON`. `.claude` è un
symlink a `bashscripts/ai/.agents`: il file conteneva marker di conflitto annidati
(`HEAD` ↔ `laraxot/dev`, doppio merge). La radice `first` (a62fb12, 2026-12-14) del repo
`bashscripts` — identica a `laraxot/dev` — contiene 364 file / 3.990 blocchi in conflitto,
quasi tutti annidati; nessun antenato pulito in storia. Il resolver SSoT
(`templates/github/ai_conflict_resolver.py`) scarta i file annidati e scrive solo file
risolti al 100%, quindi non poteva bonificare. Come si ripulisce senza perdere contenuto?

## Decision Drivers

- Zero perdita di contenuto: "prendi sempre un lato" cancella 198 blocchi unici di `HEAD`
  o 554 di `laraxot/dev`.
- SSoT: migliorare il resolver esistente, non crearne un secondo.
- Niente hook git (scelta utente, `install-conflict-marker-hooks.sh` deprecato); niente
  invio del contenuto a servizi esterni (OpenRouter) dalla sessione locale.
- Niente push: `laraxot/dev` è condiviso da altri progetti.

## Considered Options

- `git checkout --theirs`/`--ours` globale.
- Risoluzione manuale file per file.
- Resolver deterministico annidato (dal più interno) + scrittura parziale, residuo a
  sub-agenti per cartella con giudizio semantico.

## Decision Outcome

Chosen option: "resolver annidato + residuo a sub-agenti", because massimizza la parte
deterministica verificabile e lascia al giudizio solo i blocchi realmente divergenti.

### Consequences

- Good, because il resolver ora gestisce conflitti annidati (caso reale dominante) e
  progressi parziali (`--partial`).
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta non ottimale,
  mitigata da review a campione e validazione json/toml/yaml/frontmatter.

### Confirmation

- `pytest bashscripts/templates/github/test_ai_conflict_resolver.py` verde.
- `git -C bashscripts grep -lIE '^(<{7,}|>{7,})( |$)'` → 0 file.
- JSON/TOML/YAML del repo validi; Pest `BmadStoriesAreMadrFormatTest` verde.

## Esito

(in corso)

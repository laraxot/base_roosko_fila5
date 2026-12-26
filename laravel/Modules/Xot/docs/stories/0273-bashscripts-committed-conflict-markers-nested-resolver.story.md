---
title: "Marker di conflitto committati in bashscripts: resolver annidato e bonifica"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "conflict markers committati bashscripts nested resolver ai_conflict_resolver settings.json malformed"
updated_at: "2026-12-16"
related:
  - "bashscripts/templates/github/ai_conflict_resolver.py"
  - "bashscripts/ai/wiki/rules/git-conflicts-merge.md"
  - "bashscripts/docs/git-conflict-markers-ai-fix.md"
  - "laravel/Modules/Xot/docs/stories/0270-phpstan-modules-zero-marker-recurrence.story.md"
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
- Adottare versioni pulite già curate (laraxot/dev, copie in altri progetti) e poi rivedere
  a mano le righe scartate (scelta finale, emersa durante il lavoro).

## Decision Outcome

Chosen option: "adozione di versioni curate + revisione manuale delle righe scartate, residuo
risolto a mano", because laraxot/dev era già stato curato da un altro progetto e la regola
vincolante 2026-12-02 (git-conflicts-merge.md) vieta agli agenti la risoluzione scritta da
script: il resolver resta strumento di misura (`--dry-run`), il giudizio è manuale.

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

- **Causa**: `merge_remote_repo_2.sh` committava i merge aperti (`commit -am .`) e li pushava;
  `bashscripts` è condiviso via symlink (anche `base_quaeris_fila5`) e due sync paralleli lo hanno
  rimesso in merge due volte durante il lavoro. Guardia aggiunta (repo saltato), ADR
  `bashscripts/docs/adr/committed-conflict-markers-sync-guard.md`.
- **Bonifica** (400 file / ~4.000 blocchi → 0): 253 file allineati a laraxot/dev, 96 a copie
  pulite equivalenti, 40 chiusure orfane, 11 a mano (9 quality-scan da sub-agenti, `docs/html/INDEX.md`,
  lockfile orfano rimosso). Poi 6 sub-agenti hanno rivisto a mano le 1.947 righe scartate dalle
  adozioni (241 file): reintegri reali in ~60 file, tra cui `setup-llm-wiki-structure.sh`
  (`--owner/--all` persi), `config.json`/`opencode.json` appiattiti (config non valida), password DB
  in chiaro → `${DB_*}`, `code-improvement.yml` riportato a solo `workflow_dispatch`, path relativi
  GSD, log wiki con 19 voci storiche.
- **Merge** con laraxot/dev chiuso: di nuovo una base comune (niente più storie scollegate).
- **Hook**: `agent-standing-order.sh` registrato su UserPromptSubmit/SessionStart (AGENTS.md lo
  dichiarava, mai registrato).
- **Resolver**: `resolve_nested`, chiusure orfane, duplicati, `--partial`, TOML/YAML; 14 test pytest verdi.
- **Pest**: nuovo `Modules/Xot/tests/Unit/Agents/ClaudeSettingsJsonIsValidTest.php` 3/3 verde.
  `BmadStoriesAreMadrFormatTest` rosso per 347 violazioni preesistenti di altre story (nessuna su 0243).
- **Ammissione**: prima di leggere la regola vincolante ho fatto scrivere al resolver 40+15 file e
  adottato 349 file via script; verificato a posteriori (righe tolte = duplicati; righe scartate
  riviste a mano). Lezione registrata nella regola e nella memoria `git-merge-markers.md`.
- **Aperti**: push lasciato al sync dell'utente; `qmd` non installato (MCP qmd giù);
  `git_delete_history` ricrea radici scollegate (da decidere); `.harness/bin/guard` assente
  (hook PreToolUse no-op); link `00-index.md` minuscoli rotti in molti indici generati.

---
title: "Nomi dei file Markdown"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "nomi file markdown date timestamp kebab-case cartelle frontmatter suffissi duplicati"
---

# Nomi dei file Markdown

## Regole

- **Mai date o timestamp** nel nome di un file `.md` né di una cartella. La data va nel frontmatter (`created`, `updated`).
- **Mai suffissi di copia o di versione:** `-1`, `-2`, `-copy`, `-backup`, `-v2`, `-final`. Una cosa ha un file solo, che si aggiorna.
- **kebab-case minuscolo.** Le eccezioni sono i file convenzionali della radice (`README.md`, `CHANGELOG.md`, `SECURITY.md`, `PRODUCT.md`, `PROJECT.md`) e i bootstrap degli agenti (`CLAUDE.md`, `AGENTS.md`, `GEMINI.md`, `QWEN.md`).
- **Story:** `<NN>.<slug>.story.md`, dove `NN` è il numero progressivo nel modulo.
- **Verifica** prima di creare un file: `python3 -I bashscripts/tools/docs/md-filenames.py name <percorso>`.

## Perché

Un nome con la data invita a creare un file nuovo invece di aggiornare quello esistente: le versioni si moltiplicano e nessuno sa qual è quella valida.

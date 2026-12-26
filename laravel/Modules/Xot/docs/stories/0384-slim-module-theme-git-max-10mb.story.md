---
updated: 2026-12-16
title: "Slim .git moduli/temi ≤10 MiB + remote snelle (no submodule)"
type: story
status: done
date: 2026-12-16
module: Xot
epic: git-hygiene
decision-makers:
  - cursor-auto
related:
  - ./0272-slim-module-theme-git-refs.story.md
  - ./0242-slim-module-theme-git-refs.story.md
  - ../../../../../bashscripts/docs/operations/module-theme-git-slim.md
  - ../../../../../bashscripts/docs/stories/0053-restore-slim-git-repos.story.md
qmd: "slim git moduli temi max 10mb orphan force-with-lease shallow no submodule nested git"
---

# Slim `.git` moduli/temi a ≤10 MiB e remote snelle

## Context and Problem Statement

Ogni modulo/tema ha una `.git` propria (modello voluto: **no submodule**). Sette
repo locali superavano 10 MiB (Notify ~379, User ~46, Xot ~41, UI ~18, Activity ~15,
Progressioni ~13, Lang ~11); il remoto restava gonfio. Come scendere a ≤10 MiB in
locale **e** snellire il remoto senza submodule?

## Decision Drivers

- Soglia utente: **max 10 MiB** per ogni `.git` di modulo/tema
- Nested `.git` obbligatorio (no submodule)
- Script canone `slim-git-repos.sh` (livello 1 + `--shallow` dove ammissibile)
- Remoto: orphan snapshot + `--force-with-lease` (mandato utente esplicito)
- Ordine **random** sulle repo indipendenti; backup bundle prima dei rewrite

## Considered Options

- Solo `gc` livello 1
- `--apply --shallow` dove HEAD == remote/dev
- Orphan single-commit + force-with-lease sul remoto
- Convertire a submodule: **escluso**

## Decision Outcome

Chosen option: "livello 1 + shallow dove possibile, altrimenti orphan + force-with-lease
sul remoto", because preserva nested-git e attacca storia/asset che tengono il pack sopra soglia.

### Consequences

- Good, because 21/21 locali ≤10 MiB (~571→~48 MiB)
- Good, because i clone da laraxot/provtv ripartono da tip snello
- Bad, because la storia remota pre-slim non e' piu' sul branch `dev` (recuperabile da bundle `/tmp`)
- Neutral, because agent concorrenti possono ri-gonfiare con commit `.` — tenere lock

### Confirmation

- `du -sb` post su tutti i `Modules/*/.git` e `Themes/*/.git` ≤ 10 MiB
- `git submodule status` vuoto
- Sprint key aggiornata

## Acceptance Criteria

- [x] Tutte le `.git` moduli/temi ≤ 10 MiB
- [x] Nessun passaggio a git submodule
- [x] Remoti snelliti (laraxot; Progressioni anche provtv)
- [x] Sprint `Xot/slim-module-theme-git-max-10mb`
- [x] Ordine random

## Esito

Locale **21/21 OK**, totale ~48 MiB (prima ~571). Metodo: `slim-git-repos.sh --apply`
(+ `--shallow` Notify/User/Activity); orphan+gc dove serviva; UI senza screenshot
`public/` + `graphify-out`; Notify senza `front-office-home.png` in git.
Remoti: force-with-lease/force su `dev` per tutti i moduli/temi (Progressioni: laraxot+provtv).
Backup: `/tmp/*slim*backup*.bundle`. Doc: `bashscripts/docs/operations/module-theme-git-slim.md`.
Sprint: `Xot/slim-module-theme-git-max-10mb` → done

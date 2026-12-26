---
updated: 2026-12-16
title: "Il root vede ogni modifica di moduli e temi, che tengono la propria .git (niente submodule)"
type: story
status: review
date: 2026-12-16
module: Xot
decision-makers:
  - Marco
related:
  - "../../../../../docs/adr/0010-root-traccia-moduli-con-git-annidate.md"
  - "../../../../../docs/adr/0009-root-non-versiona-moduli-e-temi.md"
  - "../../../../../docs/adr/0004-independent-repository-sync.md"
  - "0385-git-dir-max-10mb-per-repo.story.md"
  - "0391-git-conflict-marker-guard.story.md"
qmd: "root git status vede moduli temi .git annidata niente submodule gitlink 160000 restore nested git dirs gitmodules.ini laraxot provtv ADR 0010 supersede 0009"
---

# 0410 — Il root vede ogni modifica di moduli e temi, che tengono la propria .git

## Context and Problem Statement

Marco (2026-12-16): «ogni modulo e tema ha la sua cartella .git separata e dalla root del progetto devo vedere
tutte le modifiche, non voglio utilizzare git submodules». Fatti alla presa in carico:

- ADR 0009 (mattina) aveva tolto moduli e temi dall'indice del root e li ignorava in `.gitignore`:
  `git status` dal root non vedeva `laravel/Modules/Notify/composer.json`.
- Commit `30c0e28` (11:54, marco76tv) ha riaggiunto 21306 file e tolto l'ignore; nel working tree
  qualcuno (lock `.gitignore` di `claude-opus-0391`, 11:52) ha rimesso l'ignore di ADR 0009.
- 21/21 cartelle di `gitmodules.ini` sotto `laravel/Modules|Themes` erano **senza `.git`** (prima delle 11:00
  ICL e Ptv l'avevano: `7bee689`, `695cedc`). Backup completi solo di Activity e Xot.
- Le storie sono intatte sui remote: i tip locali coincidono con `laraxot/<repo>` `dev`.

## Decision Drivers

- Requisito di Marco: `.git` per modulo/tema + visibilità totale dal root + niente submodule.
- Verificato con git 2.51 (esperimento in scratchpad): se il root traccia già file dentro la cartella,
  la `.git` annidata non impedisce a `git status`/`git add -A` del root di vedere modifiche e file nuovi,
  e non nasce gitlink. Se la cartella con `.git` non ha file tracciati, `git add -A` crea un gitlink
  `160000` e da lì `git add <dir>/<file>` fallisce («is in submodule»).
- Bootstrap sicuro di una cartella nuova: `git update-index --add <dir>/<file>` (funziona anche con `.git`).

## Considered Options

- Submodule: escluso da Marco e da ADR 0004.
- Root non versiona i moduli (ADR 0009): viola la visibilità dal root.
- Root traccia i file dei moduli + `.git` annidata per modulo + guardia anti-gitlink. **Scelta.**

## Decision Outcome

Chosen option: "doppio versionamento esplicito con guardia anti-gitlink" — ADR 0010 sostituisce ADR 0009.

Task:

- [x] ADR 0010 + ADR 0009 `superseded` (`superseded-by`) + INDEX (righe 0008, 0009, 0010).
- [x] `.gitignore` senza `/laravel/Modules/*/` e `/laravel/Themes/*/` (STOP inviato a 0391; lock libero al momento dell'edit).
- [x] `bashscripts/git/restore-nested-git-dirs.sh`: per ogni path di `gitmodules.ini` senza `.git`, clone
      `--no-checkout` da laraxot, `.git` spostata nella cartella, `core.fileMode=false`, `git reset` misto
      (working tree intatto), remote `laraxot` + `provtv`. Dry-run di default, `--apply`.
- [x] `bashscripts/git/guard-no-gitlinks.sh`: fallisce se l'indice del root ha voci `160000`, con la procedura di correzione.
- [x] Workflow `.github/workflows/no-gitlinks.yml` (autosufficiente) + mirror `bashscripts/ai/.github/workflows/`.
- [x] Second brain: `bashscripts/ai/wiki/memories/git-sync-fleet-remotes.md#root-tracks-nested-module-repos` + `qmd update`.

### Consequences

- Good, because `git status` dal root mostra tutto e ogni modulo resta un repo pushabile da solo.
- Bad, because due storie per lo stesso file e `.git` del root più grande (obiettivo 10MB di 0385 non vale per il root).

### Confirmation

- `git status` dal root mostra una modifica di prova in `laravel/Modules/Notify/composer.json`.
- `git -C laravel/Modules/<X> rev-parse --show-toplevel` = cartella del modulo, per 21/21.
- `git ls-files -s | grep -c ^160000` = 0; `git check-ignore laravel/Modules/Xot/composer.json` non risponde.

## Esito

Verifiche reali (2026-12-16, claude-opus-0410):

- Situazione trovata alla ripresa: le 21 `.git` erano già state ripristinate da qualcun altro (Notify con remote
  `origin`, gli altri `laraxot`); `restore-nested-git-dirs.sh` (dry-run) → `ripristinate=0 saltate=21 errori=0`.
- Commit `d3c084e` («tolte da .gitignore le righe…»): in realtà **aggiungeva** le 5 righe di ignore (`git show
  HEAD:.gitignore`); `git check-ignore laravel/Modules/Notify/composer.json` rispondeva ancora. Corretto qui.
- `--apply` provato su una copia di `laravel/Themes/Zero` senza `.git` (scratchpad): `RIPRISTINATA HEAD=1edab73
  modifiche=0`, `diff -rq` contro l'originale vuoto, remote `laraxot` + `provtv`.
  Prima versione con `--filter=blob:none`: 151 modifiche di sola mode (644→755, WSL) e `git status` rotto dal fetch
  lazy («in the commit graph file but not in the object database») → tolto il filter, aggiunto `core.fileMode=false`.
- `git -C <path> rev-parse --show-toplevel` = path: **21/21**.
- Root: append di prova a `laravel/Modules/Notify/composer.json` → ` M laravel/Modules/Notify/composer.json` (root)
  e ` M composer.json` (modulo); file nuovo `zz-probe-0410.txt` → `??` in entrambi; entrambi ripristinati.
- `git check-ignore laravel/Modules/Notify/composer.json laravel/Modules/Xot/docs/x.md` → rc 1 (non ignorati).
- `guard-no-gitlinks.sh` → `no-gitlinks: OK` sul root; su un repo di prova con gitlink → rc 1 e procedura di
  correzione verificata (`git ls-files -o` del root vede solo `<dir>/`: per questo l'hint usa `git -C <dir> ls-files`).
- Workflow YAML valido (`yaml.safe_load`).
- Pest: non applicabile (solo bash, YAML, docs; nessun file PHP toccato).

Blocchi:

- `docs/sprint-status.yaml`: lock di `collisions-random-20261216b` (dalle 10:38), non rubato → riga 0410 da aggiungere.
- Commit nei repo dei moduli e push: fuori scopo (niente push in questa story).

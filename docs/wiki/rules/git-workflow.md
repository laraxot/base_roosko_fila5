---
title: "Git: dev, forward-only, commit con issue, conflitti a mano"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "git dev branch forward-only commit issue pull request hook conflitti marcatori push"
---

# Git

Valgono per il base e per ogni repo di modulo, tema e `bashscripts`.

## Regole

- **Solo `dev`.** Mai creare branch o cambiare branch (`checkout -b`, `switch -c`). Mai pull request: si lavora e si fa push direttamente su `dev`. Se un clone parte da `master` o `develop`, ci si sposta su `dev` con `git fetch origin dev:refs/remotes/origin/dev && git checkout -B dev origin/dev`.
- **Forward-only.** Niente `reset --hard` su commit pubblicati, niente `push --force`, niente riscrittura della storia. Un errore si corregge con un nuovo commit. Un `revert` è ammesso, ma non come scorciatoia per evitare di capire il problema.
- **Ogni commit di un agente cita la sua issue** (`Refs #N`, `Fixes #N`; per un altro repo `owner/repo#N`). Si apre la issue prima di lavorare e vi si scrive la percentuale di avanzamento. La regola vale per i commit degli agenti, non per quelli di Marco.
- **Commit e push senza chiedere conferma**, dopo le verifiche: `git fetch origin dev && git rebase origin/dev && git push origin HEAD:dev`.
- **Conflitti a mano.** Si legge cosa voleva ottenere ciascun lato e si scrive il codice che fa entrambe le cose. Mai script, mai `--ours`/`--theirs` alla cieca. Il codice deve funzionare: niente `return` fittizi per far tacere PHPStan. Dopo la risoluzione: `php -l`, PHPStan, Pest.
- **Niente git hook** nei progetti. I controlli automatici stanno in GitHub Actions.
- **Permessi dei file:** dopo aver copiato file tra repo, ripristina i permessi prima del commit, altrimenti restano diff di soli permessi che bloccano il rebase:
  ```bash
  git diff --summary | sed -n 's/^ mode change \([0-9]*\) => [0-9]* \(.*\)$/\1\t\2/p' \
    | while IFS=$'\t' read m f; do [ "$m" = 100755 ] && chmod +x -- "$f" || chmod -x -- "$f"; done
  ```

## Perché

Il base e i moduli sono condivisi da più progetti e da più agenti in parallelo. Una storia lineare e un commit legato alla sua issue permettono di capire chi ha cambiato cosa e perché, senza perdere il lavoro degli altri.

Il commit `449077ba` ha mostrato il costo di un merge risolto in fretta: 18 file PHP con i marcatori di conflitto ([memoria](../memories/conflict-markers-in-base.md)).

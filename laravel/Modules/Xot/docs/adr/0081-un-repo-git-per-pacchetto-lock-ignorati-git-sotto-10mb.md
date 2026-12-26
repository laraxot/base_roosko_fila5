---
title: "Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0057 repo git per modulo tema niente submodule gitignore *.lock package-lock pnpm-lock bun.lockb composer.lock lock agenti budget .git 10MB shallow filter-repo force-push laraxot/dev Notify"
related:
  - ./0079-ignore-node-modules-and-vendor-in-every-package.md
  - ../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md
  - ../../tests/Unit/Harness/PackagesIgnoreLockFilesTest.php
---

# Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB

## Context and Problem Statement

Ogni modulo (`laravel/Modules/*`) e ogni tema (`laravel/Themes/*`) ha la **propria** cartella `.git`, con remote
`laraxot/module_<nome>_fila5` o `theme_<nome>_fila5`. Lo stesso remote è clonato da tre basi (`base_quaeris_fila5`,
`base_ptvx_fila5`, `base_fixcity_fila5`). Marco, il 2026-12-15: «ogni modulo e ogni tema ha la sua cartella .git
separata e io voglio che sia così, non voglio utilizzare git submodules»; «dentro i .gitignore delle root dei moduli e
dei temi deve esserci `*.lock`»; «le cartelle .git devono diventare al max di 10MB», anche `laraxot/dev` sul remoto.

Misure del 2026-12-15 (prima di ogni intervento): 20 repo, 1.040 MB di `.git` in totale; Notify 486 MB, User 91, UI 70,
Geo 46, Xot 44. Tutti già shallow. Le cause:

1. **Storia inquinata sul remoto.** In `laraxot/module_notify_fila5` dal 2026-06-16 al 2026-07-07 1.014 commit di `dev`
   contengono un intero monorepo (`laravel/`, 375 MB) e `node_modules/` (19 MB). Quei commit sono raggiungibili da
   `laraxot/dev`: ogni fetch li riscarica. User ha `node_modules/` (esbuild 10 MB, rollup, sass) in storia.
2. **File pesanti nell'albero corrente.** Anche con `--depth=1` restano sopra i 10 MB Chart (13,5 MB: PDF di 7,4 MB,
   immagini duplicate in `docs/assets`, `docs/images`), Geo (14,3: `geo-points.js`, dump SQL, `docs/raw`), Notify (14,9:
   `.github/skills` 13 MB, `docs/graphify`, `ruvector.db`), UI (16,1: screenshot doppi in `public/img` e `resources/img`).
3. **Lock versionati.** Geo, Notify e User tracciavano `package-lock.json`; in storia ci sono 70 `<file>.php.lock` degli
   agenti (User) e `yarn.lock` dentro `node_modules/` committato.

## Decision Drivers

* Ordine di Marco: un `.git` per pacchetto, **mai** submodule, mai monorepo.
* Un pacchetto è una libreria: le versioni le fissa il lock della app root (`laravel/composer.lock`, il merge-plugin
  carica i `composer.json` dei moduli). Il lock di un pacchetto non viene mai letto e invecchia.
* Il sync fa `git add -A` in ogni repo: ciò che non è ignorato viene pubblicato.
* Il sync fa `merge --allow-unrelated-histories`: una storia senza antenato comune trasforma ogni file in conflitto
  add/add (story 0242).
* Tre basi e più agenti lavorano sugli stessi remote: riscrivere `dev` li tocca tutti.

## Considered Options

* Git submodule (`.gitmodules` nel root).
* Monorepo unico con `git subtree split` per pubblicare i pacchetti.
* Un `.git` per pacchetto, lock ignorati, budget di 10 MB tenuto in tre livelli (ignore, albero, storia).

## Decision Outcome

Chosen option: "Un `.git` per pacchetto, lock ignorati, budget di 10 MB tenuto in tre livelli", because è il modello
che Marco ha scelto e l'unico in cui ogni pacchetto resta un repo autonomo, clonabile e pubblicabile da solo.

Regole:

1. **Niente submodule.** Nessun `.gitmodules`, nessun gitlink (modo `160000`) nel root: i pacchetti sono elencati in
   `gitmodules.ini`, un elenco per gli script e non un file di git. Oggi il root traccia anche una copia dei file dei
   pacchetti come file normali (23.879 sotto `laravel/Modules` il 2026-12-15): è una scelta a parte, fuori da questo ADR.
2. **Lock ignorati.** Il `.gitignore` alla radice di ogni modulo e tema contiene `*.lock` (composer.lock, yarn.lock,
   bun.lock e i `<file>.lock` degli agenti di `bashscripts/lock/lock.sh`), `package-lock.json`, `pnpm-lock.yaml` e
   `bun.lockb`, che `*.lock` non copre. Nessun lock è tracciato: se c'è, `git rm --cached`.
3. **Budget: `.git` ≤ 10 MB per pacchetto**, misurato con `du -sm <pacchetto>/.git` dopo `gc`. Lo si tiene così:
   * *ignore*: dipendenze, build, output di tool (`node_modules/`, `vendor/`, `docs/graphify`, `.github/skills`, db
     locali) non entrano mai (ADR 0044 e `ModuleRootHygieneTest`);
   * *albero*: niente file binari grandi nel pacchetto. Il pavimento è `git clone --depth=1`: se supera 10 MB si
     tolgono dall'albero, con un commit normale, PDF, screenshot doppi, dump, dati generati; i manuali e gli asset grandi
     vanno fuori dal repo;
   * *storia*: in locale lo script `bashscripts/git/slim-git-repos.sh` (livello 1 sempre, livello 2 `--shallow` solo se
     ammissibile). Sul remoto la storia di `dev` si riscrive (`git filter-repo` o nuova radice) **solo** con il via di
     Marco per quel repo, dopo che le tre basi hanno pushato il lavoro locale, con l'archivio della storia vecchia in un
     ref `archive/*` e la procedura di riallineamento delle basi della story 0243.

### Consequences

* Good, because i lock non generano più conflitti, rumore nei diff né PR di dependabot sui pacchetti.
* Good, because un lock d'agente dimenticato non finisce più in un commit.
* Good, because il budget ha una misura e un pavimento (`--depth=1`) che dice subito se basta lavorare sulla storia.
* Bad, because un pacchetto clonato da solo non ha versioni bloccate: per riprodurre una build si usa la app root.
* Bad, because riscrivere `dev` sul remoto cambia tutti gli hash: ogni base deve riallinearsi (`fetch` + `reset --soft`),
  altrimenti il merge successivo è add/add su ogni file.

### Confirmation

* `cd laravel && vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Unit/Harness/PackagesIgnoreLockFilesTest.php`:
  ogni repo di modulo e tema ignora i quattro schemi e non traccia lock (verificato verde e rosso il 2026-12-15).
* Budget: `du -sm laravel/Modules/*/.git laravel/Themes/*/.git | awk '$1>10'` non stampa nulla (non ancora vero: la
  tabella dei numeri e il piano sono nella story 0243).

## More Information

* Story: [0243](../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md); slim locale: story 0242.
* Procedura operativa: `bashscripts/docs/operations/module-theme-git-slim.md`.

### Misure in `base_predict_fila5`, 2026-12-23 (circa le 16:00)

Ultimo commit compresso (`git pack-objects`), cioè il minimo raggiungibile tagliando la sola storia: Sixteen 127 MB,
Two 100, Predict 17, UI 15, Notify 12, Geo 11. Per questi sei il livello *storia* non basta: serve il livello *albero*.
In Gdpr, Job, Media, Predict e Seo la visita della storia falliva con `Could not read <sha>`. I valori vanno rimisurati:
dopo le 17:00 la storia di Xot e UI risultava riscritta (segnalato da un'altra sessione, non verificato). La storia git
locale non è quindi un backup: prima di rimozioni di massa serve un archivio fuori dal repo.

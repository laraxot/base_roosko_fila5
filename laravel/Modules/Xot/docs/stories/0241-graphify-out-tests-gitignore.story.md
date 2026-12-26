# Story 0241 — tests/graphify-out escluso da tutti i .gitignore di moduli e temi

Status: review
Data: 2026-12-14
Modulo owner (story): Xot — la modifica tocca i `.gitignore` di tutti i moduli/temi con repo nested propri.

## Context and Problem Statement

`graphify update .` eseguito dentro un modulo genera `tests/graphify-out/` (output HTML/JSON del grafo). La cartella è output generato, non sorgente: va esclusa dal versionamento come il `graphify-out/` di root. Inventario 2026-12-14: la cartella esisteva solo in `Modules/Activity/tests/graphify-out` (6 file tracciati nel repo nested); la voce `tests/graphify-out/` mancava nei `.gitignore` di `Modules/Rating`, `Themes/One`, `Themes/Three` (presente negli altri 18 moduli/temi). Inoltre `Xot/tests/Unit/ModuleRootHygieneTest.php:184` vieta esplicitamente `tests/graphify-out` nella root del modulo: Activity lo violava.

## Decision Drivers

- Output generato non va committato (come `graphify-out/` root, già in `.gitignore`).
- Il gate esistente (`ModuleRootHygieneTest`) richiede l'assenza fisica della cartella, non solo l'esclusione git.
- Forward-only: niente `rm --cached` senza commit, niente rewrite; la rimozione va storicizzata con un commit nuovo nel repo del modulo (come già fatto per i marker, commit e91ead8f8 in Xot).

## Considered Options

1. Solo voce in `.gitignore` (cartella resta su disco) — respinta: il test di igiene fallirebbe comunque e la cartella continuerebbe a essere rigenerata/committata dai merge di sync.
2. Voce in tutti i `.gitignore` + cancellazione cartella con `git rm` e commit locale nel repo Activity (scelta).
3. Anche cancellare `Modules/graphify-out/` — fuori scope: non è un modulo/tema (è output graphify a livello `Modules/`); segnalato all'utente, decisione sua.

## Decision Outcome

Aggiunta `tests/graphify-out/` ai `.gitignore` di Rating, Themes/One, Themes/Three (gli altri 18 moduli/temi l'avevano già). Cancellata `Modules/Activity/tests/graphify-out` con `git -C Activity rm -r` + commit locale (nessun push). Lock affiancati su ogni `.gitignore` toccato e su questa story (task `gitignore-graphify-out-20261214`).

## Consequences

- I file tracciati rimossi spariscono dalla storia futura del repo Activity (sigla nei commit successivi); chi aveva clonato la cartella la rigenera con `graphify update .` se serve (fuori da `tests/` non è più prodotta).
- `graphify update .` dentro un modulo non sporcherà più `git status` (voce in `.gitignore` ovunque).
- Rischio residuo: checkout storici/altre copie (`_bases/`) hanno ancora la cartella; il prossimo sync la riporterà solo se presente nel sorgente remoto — con la voce in `.gitignore` del repo Activity non verrà più tracciata in commit nuovi.

## Confirmation

- `grep tests/graphify-out` su tutti i `.gitignore` di `Modules/*` e `Themes/*`: voce presente ovunque (escluso `Modules/graphify-out`, non modulo).
- `test ! -e Modules/Activity/tests/graphify-out`: assente; `git -C Activity ls-files tests/graphify-out`: 0 file.
- Pest gate `ModuleRootHygieneTest` (dataset Activity) verde nella verifica finale della sessione (story 0240).

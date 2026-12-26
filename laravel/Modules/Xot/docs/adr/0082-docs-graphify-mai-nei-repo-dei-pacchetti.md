---
title: "`docs/graphify/` non sta mai nei repo dei moduli e dei temi"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0058 docs/graphify gitignore modulo tema graph.json cache manifest output generato graphify update cancellare cartella"
related:
  - ./0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
  - ../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md
  - ../../tests/Unit/Harness/PackagesIgnoreGraphifyTest.php
  - ../../tests/Unit/ModuleRootHygieneTest.php
---

# `docs/graphify/` non sta mai nei repo dei moduli e dei temi

## Context and Problem Statement

Graphify scrive in `docs/graphify/graphify-out/` il grafo di un pacchetto: `graph.json` (fino a 3 MB), `manifest.json`,
`.graphify_analysis.json` e una `cache/` con un json per file analizzato, più un README standard. Tutto generato e
rigenerabile con `graphify update .`, tutto riscritto a ogni run.

Il 2026-12-15 la cartella era tracciata in UI (1.303 file, 5,2 MB), Notify (731, 11 MB) e Lang (5), e ri-aggiunta nei
commit di sync della stessa mattina, anche dove il `.gitignore` aveva già la riga `docs/graphify`: un ignore non toglie
ciò che è già tracciato. `ModuleRootHygieneTest` (regola 6) la vietava, ma solo per i moduli e senza che nessuno la
lanciasse. Marco: «dentro i .gitignore di tutte le root dei moduli e dei temi devi mettere `docs/graphify/` [...] poi
cancella anche quella cartella».

## Decision Drivers

* Un output generato nel repo pesa sul `.git` a ogni rigenerazione (budget 10 MB, ADR 0057) e sporca ogni diff.
* Il sync fa `git add -A`: ciò che non è ignorato e tolto dall'indice torna nel commit successivo.
* La riga deve essere la stessa in tutti i pacchetti, così una guardia la controlla in modo esatto.

## Considered Options

* Tenere il grafo versionato nel pacchetto, per averlo subito dopo un clone.
* Ignorarlo senza cancellarlo dal disco.
* Riga `docs/graphify/` in ogni `.gitignore`, cartella tolta dall'indice e dal disco, guardia su moduli e temi.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Chosen option: "Riga `docs/graphify/` in ogni `.gitignore`, cartella tolta dall'indice e dal disco, guardia su moduli e temi", because
il grafo si rigenera in pochi secondi e il suo posto è la macchina di chi lo usa, non la storia del pacchetto.

Regole:

1. Il `.gitignore` alla radice di ogni modulo e tema contiene la riga esatta `docs/graphify/` (le altre grafie già
   presenti possono restare).
2. `docs/graphify` non è tracciata (`git rm -r --cached docs/graphify`) e non esiste su disco nel pacchetto.
3. Chi vuole il grafo lo rigenera in locale (`graphify update .`); il grafo del progetto resta in `graphify-out/` del root,
   come dice il CLAUDE.md.

### Consequences

* Good, because UI e Notify perdono rispettivamente 1.303 e 731 file tracciati, e il `.git` smette di crescere a ogni run.
* Good, because la guardia copre anche i temi, che la regola 6 di `ModuleRootHygieneTest` non vedeva.
* Bad, because dopo un clone il grafo del pacchetto non c'è finché non lo si rigenera.
* Bad, because i commit vecchi che lo contengono restano nella storia finché non la si snellisce (ADR 0057, livello storia).

### Confirmation

* `cd laravel && vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Unit/Harness/PackagesIgnoreGraphifyTest.php`:
  riga presente, cartella assente, niente tracciato in ogni repo di modulo e tema.
* Applicato il 2026-12-15: 20 `.gitignore` aggiornati, cartella tolta da Lang, Notify e UI (story 0243).

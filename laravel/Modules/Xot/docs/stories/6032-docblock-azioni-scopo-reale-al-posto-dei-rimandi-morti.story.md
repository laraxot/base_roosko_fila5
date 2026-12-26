---
updated: 2026-12-22
title: "Docblock delle Action: lo scopo reale al posto dei rimandi morti"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ../adr/0011-contract-docblock-reference.md
  - ./6031-ai-semantics-code-quality-improvements.story.md
  - ./6033-semantica-ai-e-qualita-del-codice.story.md
  - ../../tests/Unit/Docs/PhpDocReferencesExistTest.php
  - ../../tests/Unit/Architecture/ClassDocblockIsSingleTest.php
qmd: "bmad story 6032 docblock scopo @see @contract rimandi morti contratti cancellati semantica ai commenti fuorvianti guardia PhpDocReferencesExistTest istruzioni agenti doppie"
---

# Docblock delle Action: lo scopo reale al posto dei rimandi morti

## Context and Problem Statement

Il 2026-11-25 il commit `5eaff45af5` ha tolto dal repo i contratti per-Action (tetto dei 100 `.md`), ma i docblock hanno
continuato a citarli. Misurato il 2026-12-22 con `check-php-docs-refs.py`: **1083** `@see`/`@contract` verso file inesistenti in
18 moduli, e circa 230 docblock di classe che non dicevano altro. Un agente che apre una Action trova un indirizzo che non porta
da nessuna parte e deve ricostruire lo scopo da solo. Gli studi citati sotto indicano che un commento sbagliato o superato
danneggia un modello piu' di un commento assente. Come si ridà significato a quei docblock senza inventarlo?

Le story parallele 6031 (ignore PHPStan motivati) e 6033 (concept e guardia sui nomi) trattano altri pezzi della stessa richiesta.

## Decision Drivers

- Il testo deve essere vero: niente frasi generate dal nome della classe.
- Nessuna modifica al codice eseguibile.
- Il difetto non deve poter tornare in silenzio.
- Istruzioni sempre caricate: poche, vere, non contraddittorie.

## Considered Options

- Ripristinare i 774 contratti: torna il superamento del tetto `.md` che li aveva fatti togliere.
- Togliere soltanto i rimandi: i docblock restano vuoti.
- Recuperare lo scopo dai contratti in git e scriverlo nel docblock, solo dove il codice e' ancora quello descritto.

## Decision Outcome

Chosen option: "recuperare lo scopo dai contratti in git", because quel testo fu scritto leggendo il codice, e il confronto dei token
(commenti esclusi) fra il commit `69c5e4aaf0` e oggi dice dove vale ancora: 372 file identici. Gli altri sono stati riletti; per sei
Action lo scopo e' scritto a mano.

### Consequences

- Good, because 223 docblock dicono ora che cosa fa la classe, compresi gli stub («non implementato, lancia `LogicException`»).
- Good, because `PhpDocReferencesExistTest` diventa rosso al primo rimando verso un documento inesistente.
- Good, because `ClassDocblockIsSingleTest` ora funziona anche sui docblock lunghi: prima falliva con `PREG_JIT_STACKLIMIT_ERROR`
  proprio su `IndividualeAdm` e `Organizzativa`, i due modelli col docblock doppio.
- Bad, because invarianti ed errori dei contratti restano solo nella storia git (`git show 69c5e4aaf0:laravel/Modules/<M>/docs/contracts/<file>.md`).
- Bad, because i rimandi senza alcun bersaglio sono stati tolti: chi cercava quei documenti ha solo il nome in git.

### Confirmation

- `python3 bashscripts/tools/docs/check-php-docs-refs.py --max 0`
- `cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Docs/PhpDocReferencesExistTest.php Modules/Xot/tests/Unit/Architecture/ClassDocblockIsSingleTest.php`
- `./vendor/bin/phpstan analyse Modules`

## Acceptance Criteria

- [x] Rimandi rotti da 1083 a 0
- [x] Codice eseguibile dei file toccati identico (confronto token)
- [x] Guardia provata anche in rosso, con un file finto
- [x] Docblock doppi uniti in `IndividualeAdm`, `Organizzativa`, `EditActivity`
- [x] Regole sempre caricate senza meta' doppie e senza percorsi inesistenti
- [x] Sprint key aggiornata in `docs/sprint-status.yaml`

## Esito

- Rimandi rotti: 1083 -> 0 (420 file coi contratti morti, poi 81 rimandi riscritti verso il documento giusto e il resto tolto).
- PHPStan `analyse Modules`: 0 errori, prima e dopo Pint. Pint: passed sui file toccati.
- Pest: `PhpDocReferencesExistTest`, `ClassDocblockIsSingleTest` e `InstructionReferencesExistTest` 9 passed; su MySQL temporaneo
  locale `Xot/tests/Unit/Actions/Model` 9 passed, `Query` 4 passed, widget auth di User 14 passed e 2 failed (vedi sotto).
- Rossi non risolti qui: `BmadStoriesAreMadrFormatTest`, `StoryFilenamesAreNumberedTest` (story vecchie), `ActionContractsAreCompleteTest`
  (contratti Activity, Lang, Pdnd; nove `resolve-*.md` di UI e User, doppioni dei `get-*.md`), 2 casi di `AuthWidgetsResolveConventionalViewTest`.
  Suite completa non eseguita.
- Il sync `merge_remote_repo_2.sh`, lanciato in parallelo, ha incluso parte del lavoro nei propri commit «.» dei moduli.

Regole degli agenti: tolte le meta' doppie da `common/{agents,testing,coding-style,performance,development-workflow,git-workflow}.md`,
`00-INDEX.md`, `00-ON_DEMAND_*.md`; corretti in `AGENTS.md`, `laravel/AGENTS.md` e nelle regole i percorsi inesistenti (ADR `0017` -> `0001`,
`docs/wiki/rules/*`, skill Ponytail, copie `.bak`).

## Fonti

- arXiv 2404.03114, *Testing the Effect of Code Documentation on Large Language Model Code Understanding*.
- DOI 10.1145/3832783.3834359, *When Comments Mislead: An Empirical Study of Outdated Comments in LLM-Based Code Completion*.
- arXiv 2609.26388, *On the Lexical Superstition of Large Language Models for Code Comprehension*.
- arXiv 2602.11988, *Evaluating AGENTS.md: Are Repository-Level Context Files Helpful for Coding Agents?*
- code.claude.com/docs/en/memory (istruzioni in conflitto: il modello puo' sceglierne una a caso).

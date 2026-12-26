---
# MADR 4.0.0 (https://adr.github.io/madr/) — metadati opzionali secondo MADR; `qmd` obbligatorio nel progetto.
status: "proposed" # "proposed | rejected | accepted | deprecated | superseded by ADR-NNNN"
date: YYYY-MM-DD # data dell'ultimo aggiornamento della decisione
decision-makers: # chi decide
consulted: # chi viene consultato (dialogo a due vie)
informed: # chi viene solo informato (una via)
qmd: "ADR template MADR 4.0.0 NNNN-slug context considered options decision outcome confirmation"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md (4 cifre, prossimo numero libero del pacchetto owner).
     Formato: MADR 4.0.0 — ADR Xot 0049. Intestazioni e formule fisse in inglese
     (Chosen option / Good, because / Bad, because), testo libero in italiano.
     Obbligatorie: titolo, Context and Problem Statement, Considered Options, Decision Outcome.
     Nel progetto sono attese anche Decision Drivers, Consequences e Confirmation (gate Pest).
     Un ADR = una decisione. Si scrive solo se la decisione è difficile da invertire,
     sorprendente o frutto di un trade-off reale. Elenchi con `*` (MADR ADR-0011).
     Gate: Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php -->

# {titolo breve: il problema risolto e la soluzione scelta}

## Context and Problem Statement

{2-3 frasi o una breve storia; chiudi con la domanda a cui la decisione risponde. Rendi esplicito il perimetro (moduli, classi, componenti) e linka issue/story.}

<!-- This is an optional element. Feel free to remove. -->
## Decision Drivers

* {driver 1: qualità desiderata, vincolo, forza in gioco}
* {driver 2}
* … <!-- numbers of drivers can vary -->

## Considered Options

* {titolo opzione 1}
* {titolo opzione 2}
* {titolo opzione 3}
* … <!-- numbers of options can vary -->

## Decision Outcome

Chosen option: "{titolo opzione 1}", because {giustificazione: unica che soddisfa il driver k.o. | risolve la forza X | migliore nel confronto sotto}.

<!-- This is an optional element. Feel free to remove. -->
### Consequences

* Good, because {conseguenza positiva}
* Bad, because {conseguenza negativa}
* … <!-- numbers of consequences can vary -->

<!-- This is an optional element. Feel free to remove. -->
### Confirmation

{Come si verifica il rispetto della decisione: test Pest/arch (fitness function), PHPStan, voce di review. Indicare il file del test.}

<!-- This is an optional element. Feel free to remove. -->
## Pros and Cons of the Options

### {titolo opzione 1}

{esempio | descrizione | link}

* Good, because {argomento a}
* Neutral, because {argomento b}
* Bad, because {argomento c}
* …

### {titolo altra opzione}

{esempio | descrizione | link}

* Good, because {argomento a}
* Neutral, because {argomento b}
* Bad, because {argomento c}
* …

<!-- This is an optional element. Feel free to remove. -->
## More Information

{Evidenze aggiuntive, accordo del team, quando/come rivedere la decisione, link ad altri ADR (es. "supersedes ADR-NNNN"), story BMAD e issue.}

---
updated: 2026-12-23
title: "Job: gli stati della coda sono un enum"
type: story
status: review
date: 2026-12-23
module: Job
related:
  - ../README.md
qmd: "job coda QueuedJobState enum stati running expired waiting delayed DescribeQueuedJobAction const"
---

# Job: gli stati della coda sono un enum

## Context and Problem Statement

`DescribeQueuedJobAction` esponeva quattro costanti stringa (`STATE_*`). Elenco, etichette, colori e filtri erano ricomposti a
mano in tabella, lista d'attesa e scheda, e la scheda mostrava lo stato senza colore. Quale forma tiene insieme questi dati?

## Decision Drivers

- Insieme chiuso di valori con etichetta e colore: e' la definizione di enum Filament (`HasLabel`, `HasColor`).
- Le traduzioni esistono gia' in `job::jobs.states`: non duplicarle.

## Considered Options

- Lasciare le costanti.
- Enum con `EnumTrait` e un nuovo file di lingua.
- Enum che legge `job::jobs.states`.

## Decision Outcome

Chosen option: "enum che legge `job::jobs.states`", because toglie i `match` ripetuti senza spostare traduzioni.

Le altre costanti dei moduli (239) sono state scorse: limiti, regex, prefissi, nomi di colonna, `DEFAULT_NAME`. Restano costanti:
sono valori singoli, non insiemi chiusi con comportamento.

### Consequences

- Good, because `match` esaustivo: uno stato nuovo senza query o colore e' un errore PHPStan, non un `default` silenzioso.
- Good, because la scheda del job ora ha lo stesso colore della tabella.
- Neutral, because i valori (`running`, ...) non cambiano: gli URL con filtri restano validi.

### Confirmation

`DescribeQueuedJobActionTest` 6 passed, `QueueAndScheduleListsTest` 13 passed (uno nuovo sui filtri), MySQL locale temporaneo.

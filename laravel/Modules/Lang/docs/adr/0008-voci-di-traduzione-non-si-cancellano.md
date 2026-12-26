---
updated: 2026-12-16
title: "ADR — Le voci dei file di traduzione non si cancellano: AutoLabel le crea, si migliorano"
type: decision
status: accepted
date: 2026-12-09
module: Lang
decision-makers: [utente, Lang]
qmd: "ADR Lang 0008 voci traduzione non si cancellano AutoLabel crea chiavi segnaposto placeholder email mario@example.com valore vuoto CleanPlaceholderTranslationsAction distruttiva ripristino"
related:
  - ./0004-filament-labels-from-module-translation-files.md
  - ./0007-missing-translations-written-only-in-local.md
  - ../stories/0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
---

# ADR — Le voci dei file di traduzione non si cancellano

## Context and Problem Statement

2026-12-09 un agente ha lanciato `CleanPlaceholderTranslationsAction` su `Progressioni/lang` e `Ptv/lang`: 9582 voci
tolte da 249 file (es. `'placeholder' => 'email'`) e cancellati file `it/.php`. L'utente: "non possiamo perdere pezzi
e contenuti dai file di traduzioni, anche perche' vengono ricreati da AutoLabel, ed e' una cosa che voglio che faccia
AutoLabel". Ripristinato tutto (unione HEAD + stato corrente, 0 errori di sintassi). Che cosa si fa di una voce
"segnaposto" (valore uguale al nome)?

## Decision Drivers

* AutoLabel che crea le chiavi e' voluto: mostra cosa va tradotto (ADR 0007).
* Nessuna perdita di contenuto nei file di traduzione.
* Un segnaposto si rende utile, non si elimina.

## Considered Options

* Cancellare i segnaposto (pulizia automatica).
* Tenere sempre le voci; se un testo non deve comparire, valore `''`; meglio ancora un valore utile.

## Decision Outcome

Chosen option: "Tenere sempre le voci; se un testo non deve comparire, valore `''`; meglio ancora un valore utile", because AutoLabel le ricrea comunque e la chiave e' l'elenco di cio' che va tradotto: toglierla perde contenuto e lavoro.

* Mai `unset`/cancellazione di chiavi o file nei `lang/` (anche se "doppie" o uguali al nome), mai lanciare
  `CleanPlaceholderTranslationsAction` / il suo comando finche' cancella (story 0032).
* Migliorare: `'placeholder' => 'email'` → `'mario@example.com'`; aiuto inutile → `''`; etichetta → testo vero.
* Un valore sbagliato che finisce a schermo (es. `navigation.group = "compila scheda po.navigation"`) si corregge con
  il valore vero, non si toglie (guardia Progressioni `.navigation`).

### Consequences

* Good, because i file di traduzione crescono solo, e ogni chiave e' un posto da migliorare.
* Bad, because i file restano lunghi e con valori grezzi finche' qualcuno non li migliora.

### Confirmation

Ripristino 2026-12-09: `git diff --shortstat` di `Progressioni/lang` e `Ptv/lang` rispetto a HEAD = solo righe
aggiunte; `'placeholder' => 'email'` presente in `ptv::worker_section`; guardia Progressioni Lang 10 passed.

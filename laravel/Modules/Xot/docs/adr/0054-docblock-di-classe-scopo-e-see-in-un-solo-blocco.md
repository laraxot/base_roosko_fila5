---
updated: 2026-12-22
status: "accepted"
date: 2026-12-10
decision-makers: [Xot, utente]
title: "ADR — Ogni classe porta un docblock con scopo e @see, in un solo blocco"
type: decision
module: Xot
qmd: "ADR 0054 docblock di classe scopo @see un solo blocco semantica AI property method mixin ultimo docblock PHPStan Activity Snapshot property.notFound documentazione ceiling 100 md"
related:
  - ./0011-contract-docblock-reference.md
  - ./0045-docs-ceiling-100-md-enforced.md
  - ./0050-view-per-convenzione-mai-dichiarata.md
  - ../stories/0224-composer-update-w-e-toolchain-phpstan.story.md
  - ../../tests/Unit/Architecture/ClassDocblockIsSingleTest.php
---

# Ogni classe porta un docblock con scopo e `@see`, in un solo blocco

## Context and Problem Statement

L'utente chiede che sopra ogni classe ci sia un `/** @see ... */`, perche' il codice deve poter essere letto per significato
e non solo per forma: un agente (o una persona) che apre una classe deve trovare **a cosa serve** e **dove e' spiegato**, invece
di ricostruirlo dal diff. E' anche la contropartita della regola che toglie dichiarazioni dalle sottoclassi (`$view`,
`$navigationIcon`, ADR 0050): la dichiarazione sparisce, quindi il legame con la vista o con la chiave di traduzione deve restare
visibile altrove.

Misurato il 2026-12-10 su `Modules/*/app` (3.547 classi): 1.572 senza alcun docblock, 2.716 senza `@see`, 831 con `@see`.

Lo stesso giorno la regola, applicata in fretta, ha prodotto un danno: su `Activity\Models\Activity` e `Snapshot` e' stato
aggiunto un **secondo** docblock sopra la classe. PHPStan e l'IDE leggono solo l'ultimo blocco prima della dichiarazione, quindi
le `@property` e le `@method` del primo sono sparite e sono comparsi 50 errori `property.notFound` in una volta. Lo stesso difetto
c'era, silenzioso, in `Job\Models\JobManager`. Come si ottiene il `@see` ovunque senza perdere le tag?

## Decision Drivers

- Semantica leggibile da agenti e persone: scopo in una riga, rimando al documento che lo spiega.
- Un `@see` che punta nel vuoto, o uguale su tutte le classi, e' peggio di nessun `@see`.
- Il tetto di 100 `.md` per `docs/` (ADR 0045) obbliga i bersagli a essere pochi documenti durevoli, non report generati.
- Nessuna regressione per PHPStan: le tag di classe devono restare nell'unico blocco che viene letto.
- Niente backfill di massa fatto a macchina: la regola vale per cio' che si crea o si tocca.

## Considered Options

- Backfill automatico di un `@see` su tutte le classi.
- Un solo docblock per classe, `@see` dentro, applicato a cio' che si crea o si tocca, con una guardia sul difetto noto.
- Lasciare la convenzione solo a parole.

## Decision Outcome

Chosen option: "un solo docblock per classe, `@see` dentro, su cio' che si crea o si tocca", because il backfill automatico scriverebbe rimandi senza significato su 2.716 classi e il primo tentativo di applicare la regola in fretta ha gia' staccato le tag di due modelli; la guardia rende impossibile ripeterlo.

La regola:

1. **Un solo docblock sopra la classe** (anche sopra interfacce, trait ed enum). Il `@see` si aggiunge dentro quello esistente,
   dopo le tag `@property`/`@method`/`@template`/`@mixin` e una riga vuota.
2. **Prima riga: lo scopo**, in una frase («Mappa interattiva della dashboard di Geo»), non il nome della classe ripetuto.
3. **`@see` con un motivo**: `@see Modules/Geo/docs/widgets/geo-map-widget.md architettura, dataset e custom element`. Il bersaglio
   e' un documento di `docs/` del modulo o tema, un ADR, una story, una vista Blade o un file di traduzione, e **deve esistere**
   (guardia: `tests/Unit/Docs/PhpDocReferencesExistTest.php`; elenco e correzione: `python3 bashscripts/tools/docs/check-php-docs-refs.py`).
   Senza un documento pertinente si scrive solo lo scopo: un rimando morto o fuori tema e' peggio di nessun rimando
   (story [6032](../wiki/reference/raccolta-storie-e-requisiti.md#6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti--24c040adcf)).
4. **Le classi XotBase senza `$view`/`$navigationIcon`** rimandano con `@see` alla vista che la convenzione risolve e, se serve,
   alla chiave `navigation.icon` del lang: e' il modo di tenere visibile cio' che la base ricava.
5. **Si applica a cio' che si crea o si tocca.** Il numero di classi senza `@see` si misura e si riporta nelle story, non diventa
   un test rosso: un ratchet sul totale farebbe fallire ogni passata che migliora le cose.

### Consequences

- Good, because chi apre una classe trova scopo e documento senza leggere la storia git.
- Good, because la guardia statica (`ClassDocblockIsSingleTest`) impedisce il secondo docblock che stacca le tag, senza avviare
  l'app e quindi anche quando i marker di merge la fanno cadere.
- Good, because i `@see` proteggono i documenti citati dal taglio del tetto di 100 `.md` (`docs-ceiling-100.py` salta le pagine
  citate da `@see`): sono un motivo in piu' per citare pochi documenti buoni.
- Bad, because il debito resta visibile (2.716 classi senza `@see`) e si riduce solo nel tempo, classe per classe.
- Neutral, because la guardia controlla solo il difetto che fa danni (tag staccate), non la qualita' del `@see`: quella resta alla
  revisione e a `check-php-docs-refs.py`.

### Confirmation

```bash
cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/ClassDocblockIsSingleTest.php   # 4 test, statico
python3 bashscripts/tools/docs/check-php-docs-refs.py                                                   # @see rotti: zero
cd laravel && ./vendor/bin/phpstan analyse Modules                                                       # a cache pulita
```

La prova in negativo: sul `JobManager` com'era in HEAD (due blocchi, `@property`/`@method` nel primo) la guardia scatta; dopo
l'unione dei blocchi nessuna classe del progetto la fa scattare.

## Pros and Cons of the Options

### Backfill automatico di un `@see` su tutte le classi

- Good, because il numero sale subito.
- Bad, because i rimandi sarebbero generici o inesistenti, e un secondo docblock stacca le tag (e' successo).

### Un solo docblock, `@see` dentro, su cio' che si tocca

- Good, because ogni `@see` e' scritto da chi ha capito la classe.
- Bad, because la copertura cresce lentamente.

### Solo a parole

- Bad, because una convenzione senza controllo si perde, come e' successo ai tetti di `docs/` (ADR 0045).

## More Information

- Danno e correzione: story [0196](../stories/0224-composer-update-w-e-toolchain-phpstan.story.md) (Activity, Job).
- Contratti delle Action e `@contract`: [0011](./0011-contract-docblock-reference.md). Eccezioni alla `$view` con `@see`: [0050](./0050-view-per-convenzione-mai-dichiarata.md).
- Regola operativa nella wiki: `bashscripts/ai/wiki/rules/documentation.md` («ogni classe o metodo toccato porta un `@see`»).

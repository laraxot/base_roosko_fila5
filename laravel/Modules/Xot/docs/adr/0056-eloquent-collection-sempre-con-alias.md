---
status: "accepted"
date: 2026-12-14
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0056 use Illuminate Database Eloquent Collection as EloquentCollection alias Support Collection conflitto generics PHPStan"
---

# `Illuminate\Database\Eloquent\Collection` si importa sempre come `EloquentCollection`

## Context and Problem Statement

In Laravel due classi molto usate si chiamano `Collection`: `Illuminate\Support\Collection` (generica) e
`Illuminate\Database\Eloquent\Collection` (sottoclasse per i soli modelli: `load`, `loadMissing`, `modelKeys`, `fresh`,
`find`; e `map`/`pluck`/`keys` restituiscono di nuovo una **Support** Collection). Il 2026-12-14 119 file importavano la
versione Eloquent col nome nudo `Collection`, 31 con l'alias `EloquentCollection`. Marco: «facciamo sempre
`use Illuminate\Database\Eloquent\Collection as EloquentCollection`». Come rendiamo la regola vera e stabile?

## Decision Drivers

* Leggendo `Collection` in una firma o in un `@property` non si capisce quale delle due sia, né i metodi disponibili.
* Quando in un file servono entrambe, il nome nudo obbliga ad alias diversi caso per caso (`EloquentCollection`,
  `BaseCollection`, nomi qualificati) o a FQCN sparsi nei docblock.
* I generics PHPStan (`EloquentCollection<int, Model>` vs `Collection<int, mixed>`) devono dire il contratto vero.
* Pint (`fully_qualified_strict_types`) importa i FQCN scritti a mano con il nome nudo `Collection`: se quel nome è già
  la Eloquent, lo fa per la classe sbagliata o non può farlo.

## Considered Options

* Lasciare libero il nome (stato attuale, misto).
* Importare sempre la Eloquent come `EloquentCollection`, con conversione di tutti i file e un test architetturale.

## Decision Outcome

Chosen option: "sempre `EloquentCollection`", because rende esplicito il contratto in ogni file e lascia il nome
`Collection` alla Support Collection, che è quello che Laravel stesso intende col nome nudo.

Regole:

1. `use Illuminate\Database\Eloquent\Collection as EloquentCollection;` — mai senza alias, mai con un alias diverso.
2. Vale per codice e test di `Modules/*`, `Themes/*` e `app/`.
3. Conversione dei 119 file fatta col tokenizer PHP (identificatori e docblock, non i nomi qualificati): 533
   sostituzioni, nessun errore PHPStan nuovo (49 prima e dopo sugli stessi file, tutti preesistenti).

### Consequences

* Good, because chi legge (persona o LLM) sa subito quale Collection ha in mano.
* Good, because `Collection` resta libero per la Support Collection: Pint ora può importare i FQCN scritti a mano.
* Bad, because un diff largo (119 file in 17 moduli/temi) che tocca solo nomi.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Architecture/EloquentCollectionAliasTest.php`: nessun
  `use Illuminate\Database\Eloquent\Collection;` senza alias, né con un alias diverso da `EloquentCollection`.
* Story Xot `docs/stories/0201-eloquent-collection-alias.story.md`, issue #431.

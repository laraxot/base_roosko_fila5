---
title: "Il PHPDoc di id dichiara il tipo che il cast restituisce davvero"
type: story
status: review
date: 2026-12-23
created: 2026-12-23
updated: 2026-12-23
module: Xot
related:
  - ../models.md
  - ../../../../../docs/stories/6017-soppressioni-phpstan-mirate.story.md
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1287"
qmd: "id string cast XotBaseModel phpdoc property int id TypeError strict_types phpstan"
---

# Il PHPDoc di id dichiara il tipo che il cast restituisce davvero

## Context and Problem Statement

`XotBaseModel::casts()` converte `id` in stringa, ma 35 modelli dichiaravano `@property int $id`. PHPStan accettava `$model->id` dove serve un `int`; con `strict_types` a runtime arriva una stringa e PHP solleva un `TypeError`. Durante la correzione di #1284 togliere un `(int)` seguendo il PHPDoc avrebbe introdotto proprio questo guasto, con PHPStan a zero.

## Decision Drivers

- L'analisi statica vale solo se i tipi dichiarati sono veri.
- Cambiare il cast toccherebbe il runtime di tutti i moduli.

## Considered Options

- Correggere i PHPDoc
- Cambiare il cast in `integer` nei modelli con chiave numerica
- Lasciare la convenzione «usa sempre `(int)`» scritta nei documenti

## Decision Outcome

Chosen option: "Correggere i PHPDoc", because allinea la dichiarazione al comportamento reale senza cambiarlo.

### Consequences

- Good, because PHPStan segnala da ora l'uso di `$model->id` come `int`.
- Good, because sono emersi 14 errori (6 nel codice, 8 nei test). I 6 nel codice non erano guasti: PHP riporta a intero le chiavi numeriche degli array, e gli id di `ApplyIstatComuniAction` finiscono solo in una query.
- Neutral, because i modelli che ridefiniscono il cast (`Customer`, `FocusGroupRecord`) restano `int`, e quelli con chiave UUID restano `string`: la misura riguarda solo i modelli dichiarati `int` e convertiti in stringa.

### Confirmation

| Verifica | Esito |
|---|---|
| `IdPhpDocMatchesStringCastTest`, eseguito isolato | verde; rosso rimettendo `int` su `SurveyPdf` |
| PHPStan `Modules` completo | 0 errori, exit 0, su `6a8be47183` con queste modifiche e la correzione di `JobInfolist` |
| Pint sui file toccati | passed |
| Pest con applicazione e database | non eseguito |

---
title: "Contratto — LogActivityAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-11-26
action: "Modules\Activity\Actions\LogActivityAction"
tags: [contract, action, activity-log, audit]
qmd: "contract LogActivityAction activity activity_log causer subject properties type description"
related:
  - ../adr/0002-activity-models-on-dedicated-connection.md
  - ../../app/Actions/LogActivityAction.php
  - ../../tests/Unit/Actions/LogActivityActionConstructorTest.php
  - ../../tests/Unit/Actions/LogActivityActionExecuteValidationTest.php
---

# LogActivityAction

Scrive una riga in `activity_log` (modello `Modules\Activity\Models\Activity`, connessione `activity`). E' il mattone di `LogModel*Action`, `LogUser*Action` e dell'adapter `ActivityLogger`. Si costruisce con `new`, non con `app()`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/LogActivityActionConstructorTest.php Modules/Activity/tests/Unit/Actions/LogActivityActionExecuteValidationTest.php`.

## Input

- Costruttore: `string $type` (non vuoto), `?Model $user` (il causer, deve essere `UserContract`), `?Model $subject`, `?array $properties`, `?string $description`.
- `execute()`: nessun argomento.

## Output

- L'`Activity` creata.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOG-INV-1 | `$type` vuoto lancia `InvalidArgumentException('Type cannot be empty')` nel costruttore. | ACTIVITY-LOG-INV-1 |
| ACTIVITY-LOG-INV-2 | Un `$user` non nullo che non e' `UserContract` lancia `InvalidArgumentException('User must implement UserContract')` in `execute()`. | ACTIVITY-LOG-INV-2 |
| ACTIVITY-LOG-INV-3 | `causer_id` e' l'id dell'utente passato; senza utente e' `Auth::id()` solo se int o stringa. `causer_type` e' la classe dell'utente passato, altrimenti `null`. | — (non dimostrato) |
| ACTIVITY-LOG-INV-4 | `description` di default `Activity: <type>`; `log_name` e `event` valgono il tipo. | — (non dimostrato) |

## Effetti collaterali

- `INSERT` in `activity_log` tramite `Activity::typedQuery()->create()`. Nessuna transazione esplicita, nessun evento dispatchato dall'Action.

## Errori

- `InvalidArgumentException` (INV-1, INV-2). Gli errori di database si propagano.
- Errori del DB (tabella mancante, colonna `attribute_changes` assente con Spatie v4+) escono: chi scrive in un contesto che non deve fallire (registrazione utente) verifica prima con `IsActivityLogSchemaWritableAction`.

## Non fa

- Non redige le `properties` (lo fanno le Action `LogModel*`; `RedactModelAttributesAction` esiste ma nessuna Action la chiama oggi: debito — `LogModelUpdatedAction` passa `getOriginal()` e `getAttributes()` interi, password e token compresi).
- Non verifica che la classe del subject esista.
- Non controlla `activitylog.enabled` e non accoda: scrive in modo sincrono nella richiesta corrente.
- Incoerenze note: `causer_id` puo' valorizzarsi da `Auth::id()` con `causer_type = null` (INV-3), e l'attivita' non compare in `GetUserActivitiesAction`; `log_name` vale il tipo qui mentre `Actions\ActivityLogger::log()` e `RecordSubjectActivityAction` usano `default`.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/LogActivityAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

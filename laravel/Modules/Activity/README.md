# Activity — chi ha fatto cosa, quando, e cosa è cambiato

Modulo Laraxot per Laravel 13 e Filament 5.

## Scopo: perché esiste

In un gestionale modulare ogni modulo scrive i propri dati, ma la
domanda «chi ha modificato questo record, quando, e da che valore a
che valore» deve avere una risposta sola, uguale ovunque. Activity è
il mattoncino piattaforma che registra le azioni degli utenti e i
cambiamenti dei modelli in un audit trail unico, così gli altri
moduli non reinventano log, cronologie e tracciamenti propri.

## Cosa fa

Verificato nel codice (`app/Models`, `app/Actions`):

- Modelli `Activity`, `StoredEvent` e `Snapshot`: registro attività,
  eventi memorizzati e istantanee, la base per audit trail ed event
  sourcing leggero.
- Action di registrazione: `LogActivityAction`,
  `RecordSubjectActivityAction`, `LogModelCreatedAction`,
  `LogModelUpdatedAction`, `LogModelDeletedAction`,
  `LogUserLoginAction`, `LogUserLogoutAction`.
- `RedactModelAttributesAction`: oscuramento di attributi sensibili
  prima della registrazione.
- `RestoreActivityAction` e `ActivityMaintenanceAction`: ripristino e
  manutenzione del registro.
- Pannello Filament (`app/Filament` con Resources, Pages, Forms,
  Actions) per consultare le attività.

## Confini: cosa non fa

- Non è il log applicativo di Laravel e non sostituisce i log di
  sistema: registra azioni di dominio e utenti, non errori tecnici.
- Non invia notifiche: email, WhatsApp e push stanno in **Notify**.
- Non gestisce utenti e permessi: stanno in **User**.
- Non è una coda di lavoro: i job stanno in **Job**.

## Installazione come submodule Laraxot

Nella base Laraxot, il modulo si monta come submodule Git:

```bash
git submodule add git@github.com:laraxot/module_activity_fila5.git laravel/Modules/Activity
```

Poi va attivato in `laravel/modules_statuses.json` (`"Activity": true`)
e si eseguono le migrazioni del modulo. Namespace: `Modules\Activity\`.

## Stack

Laravel 13, Filament 5, PHP 8.3+, pattern Laraxot/XotBase, Spatie
Activitylog come riferimento dichiarato in `composer.json`.

## Documentazione

- [docs/](docs/) nella repo: indice, ADR, wiki e contratti del modulo.
- Da verificare: copertura reale dell'event sourcing (CQRS) oltre ai
  modelli `StoredEvent`/`Snapshot`, e stato dei test in `tests/`.

# Job — Code, scheduler e lavoro in background

## Scopo: perché esiste

Il lavoro lento o periodico non deve bloccare l'utente né sparire nel
nulla: deve essere visibile, riprovabile e schedulabile. Job è il
mattoncino Laraxot che rende code e task osservabili e governabili
da pannello, uguale in tutte le basi.

## Cosa fa

Verificato nel codice: modelli `Job`, `FailedJob`, `JobBatch`,
`JobsWaiting`, `Task`, `Schedule`, `ScheduleHistory`, `Frequency`,
`Import`, `Export`, `FailedImportRow`; Actions per eseguire task,
descrivere job in coda/falliti/batch, costruire il comando worker e
gestire lo scheduler; UI Filament di monitoraggio.

- Monitor delle code Laravel: in attesa, batch, falliti, retry.
- Scheduler di task persistiti su database, con frequenze e storico
  delle esecuzioni.
- Import/export tracciati, con righe fallite registrate.

## Confini: cosa non fa

Non sostituisce il sistema di code di Laravel né il worker di sistema:
lo osserva e lo governa. La logica dei singoli job resta nei moduli
che li definiscono; le notifiche di esito stanno in Notify.

## Installazione (submodule Laraxot)

Non è un pacchetto standalone da installare da solo: è un mattoncino
Laraxot, montato come submodule git nella base che lo usa.

```bash
git submodule add git@github.com:laraxot/module_job_fila5.git laravel/Modules/Job
git submodule update --init --recursive
```

Poi attivare il modulo in `laravel/modules_statuses.json` della base,
eseguire le migrazioni e verificare l'avvio con `php artisan about` e
`php artisan module:list` (se disponibile nella base). Dipendenze e
provider seguono le convenzioni Laraxot/Xot della base ospitante.

## Stack

PHP ^8.3, Laravel, Filament 5, convenzioni Laraxot/Xot. Richiede un
worker di coda e lo scheduler Laravel attivi nella base ospitante.

## Documentazione

- Indice: [docs/README.md](docs/README.md)
- Decisioni e contratti: [docs/adr/](docs/adr/), [docs/contracts/](docs/contracts/)

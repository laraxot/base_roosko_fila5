---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-23
qmd: "no services no support queueable actions"
issues: []
discussions: []
title: No Services/No Support — QueueableAction
---

# Regola

`app/Services/` e `app/Support/` non esistono in questo modulo. Ogni logica di dominio vive in `app/Actions/{Contesto}/FooAction.php`, con `use Spatie\QueueableAction\QueueableAction;` e unico metodo pubblico `execute()`.

## Conversione 2026-07-20

- `app/Services/ScheduleService.php` (2 responsabilità) → due Action distinte in `app/Actions/Schedule/`:
  - `GetActiveSchedulesAction` (era `getActives()` + `getFromCache()` privato)
  - `ClearScheduleCacheAction` (era `clearCache()`)
- Caller aggiornati: `ScheduleObserver::clearCache()`, `ScheduleClearCacheCommand::handle()` → `app(Modules\Job\Actions\Schedule\ClearScheduleCacheAction::class)->execute()`.
- Test `tests/Unit/Services/ScheduleServiceTest.php` (reflection sul vecchio Service) archiviato in `.bak`; sostituito da `tests/Unit/Actions/Schedule/ScheduleActionsTest.php` che verifica trait `QueueableAction` + metodo `execute()` su entrambe le Action in `app/Actions/Schedule/`.

## Duplicati orfani rimossi (2026-12-23, #1286)

Le due classi omonime a livello root di `app/Actions/` (`GetActiveSchedulesAction`,
`ClearScheduleCacheAction`, zero caller applicativi) e il risorto
`app/Services/ScheduleService.php` sono stati rimossi dopo verifica dei caller:
solo le classi in `Actions/Schedule/` sono agganciate a Observer e Command.
`tests/Arch/debt.php`: chiave `services` vuota.

## Perché

Un Service con due responsabilità indipendenti (lettura cache vs invalidazione cache) diventa due Action mono-responsabilità: più facile testare, più facile capire chi chiama cosa, nessuno stato condiviso tra le due operazioni.

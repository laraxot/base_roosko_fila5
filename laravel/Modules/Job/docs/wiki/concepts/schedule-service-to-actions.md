---
issues: []
discussions: []
title: "Job — ScheduleService → Actions"
type: concept
tags: [job, actions, queueable-action, schedule, migration]
created: 2026-07-13
updated: 2026-12-23
qmd: "Job module ScheduleService to QueueableAction schedule cache active schedules"
related:
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
  - ../../../User/docs/wiki/concepts/no-app-support-queueable-actions.md
---

# Job — `ScheduleService` → Actions

## Mapping

| Legacy `app/Services/ScheduleService.php` | Action | Pattern |
|---|---|---|
| `getActives()` (+ private `getFromCache()`) | `Modules\Job\Actions\Schedule\GetActiveSchedulesAction::execute()` | `QueueableAction`, cache read via `Cache::store()->rememberForever()` |
| `clearCache()` | `Modules\Job\Actions\Schedule\ClearScheduleCacheAction::execute()` | `QueueableAction`, `Cache::store()->forget()` |

Both actions use `Spatie\QueueableAction\QueueableAction` and expose a single public `execute()`.

## Callers updated

- `Modules\Job\Observers\ScheduleObserver::clearCache()` → `app(ClearScheduleCacheAction::class)->execute()`
- Il comando `schedule:clear-cache` del modulo e' stato tolto: copriva quello di Laravel e falliva sempre.

No caller of `getActives()` existed outside the service itself; `GetActiveSchedulesAction` is available for future use (e.g. schedule listing/dashboard widgets).

## Tests

- `Modules/Job/tests/Unit/Actions/ClearScheduleCacheActionTest.php`
- `Modules/Job/tests/Unit/Actions/GetActiveSchedulesActionTest.php`

Legacy `app/Services/ScheduleService.php`, its reflection test and the flat duplicate Actions in `app/Actions/` were removed on 2026-12-23 (#1286) once verified zero callers; canonical Actions live in `app/Actions/Schedule/`.

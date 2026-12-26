---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 10 file oltre target 100.

### `stories/0017-continuation.story.md` — Job Module — Continuation Task

# Job Module — Continuation Task

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0018-docs-index-audit.story.md` — Docs index audit — modulo Job

# Docs index audit — modulo Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0019-job-module-bmad-setup.story.md` — Job Module BMAD Setup

# Job Module BMAD Setup

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0020-job-services-to-actions.story.md` — JOB — Services → Actions

# JOB — Services → Actions

## Context and Problem Statement

Il modulo Job ha altre classi sotto `app/Actions/**` che sono Strategy/Handler (es.
`app/Actions/Console/GetScheduleStatusCommandsAction.php`, che ha gia' `execute()` — non
sotto scrutinio qui) ma **nessuna** di queste viveva sotto `app/Services/`: il censimento
iniziale ha trovato un solo file, gia' classificato sopra. Non c'era quindi nessun caso
Kind B da valutare in questa story.

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome


### `stories/0021-lang-files-pipe-corruption-job.story.md` — Story: file di lingua Job corrotti da una pipe prima di ogni carattere

# Story: file di lingua Job corrotti da una pipe prima di ogni carattere

## Context and Problem Statement

Stesso motivo di Activity: senza `<?php` contiguo, PHP tratta il file come testo
inline, non come codice — `php -l` dice "No syntax errors" a vuoto, non perche' il file
sia un array valido.

### File e conteggio chiavi verificato

| file | chiavi top-level |
|---|---:|
| `jobs_waiting.php` | 1 |
| `job_manager.php` | 2 |
| `edit_failed_import_row.php` | 1 |
| `import.php` | 2 |
| `failed_job.php` | 1 |
| `job_batch.php` | 2 |
| `job.php` | 10 |
| `failed_import_row.php` | 1 |

### `stories/0022-phpstan-cleanup-job.story.md` — [STORY] PHPStan cleanup — Job

# [STORY] PHPStan cleanup — Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0023-phpstan-merge-bootstrap.story.md` — PHPStan merge bootstrap — Job

# PHPStan merge bootstrap — Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0024-placeholder-translations-cleanup.story.md` — Via le traduzioni segnaposto dai file di lingua

# Via le traduzioni segnaposto dai file di lingua

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0025-services-to-actions-job.story.md` — Services -> Actions nel modulo Job

# Services -> Actions nel modulo Job

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.


### `stories/0026-story-504-phpinsights-charset-fix.story.md` — STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

# STORY-504 — PHPInsights crash su charset iso-8859-1 in lang it

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

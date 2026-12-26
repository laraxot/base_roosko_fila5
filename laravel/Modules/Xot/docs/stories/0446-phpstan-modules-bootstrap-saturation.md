---
updated: 2026-12-16
title: "PHPStan Modules: bootstrap << transient + saturazione host /tmp/phpstan"
type: story
status: done
date: 2026-12-16
module: Xot
related:
  - ./0445-gate-phpstan-pint-modules-zero.story.md
  - ./0444-phpstan-bootstrap-marker-and-safe-glob.story.md
  - ./0414-phpstan-modules-zero-safe-traits.md
  - ../../../../../bashscripts/docs/prompts/quality-gates.md
qmd: "story 0446 phpstan analyse Modules child process bootstrap unexpected token saturation tmpDir clear-result-cache NoConflictMarkers"
---

# PHPStan Modules: bootstrap transient e saturazione host

## Context and Problem Statement

`phpstan analyse Modules` ha riportato `errors: 1, file_errors: 0` con
`Child process error … parallel worker` e stderr `syntax error, unexpected token "<<"`
durante `discoverResources` (Progressioni panel). Subito dopo `BOOT_OK` e zero marker
`<<<<<<<` in `laravel/Modules`. Come ottenere una misura ufficiale affidabile senza
corrompere la cache condivisa?

## Decision Drivers

- Gate = neon ufficiale + `[OK] No errors` + json `file_errors: 0` senza errori interni
- Mai svuotare `/tmp/phpstan` se altri `phpstan analys[e]` sono attivi
- Marker merge = FAIL bootstrap (story 0444); qui il token `<<` era transient/WIP concorrente
- Host saturo (>20 processi) → `heavy-slot` / attendere

## Considered Options

- Dichiarare verde su `file_errors: 0` con child-process error — scartata (misura incompleta)
- Clear cache a caldo — scartata (rompe gli altri worker)
- Attesa saturazione + run ufficiale con cache idle — scelta

## Decision Outcome

Chosen option: "attendi host idle, poi analyse Modules ufficiale", because il bootstrap
era gia' verde e i marker assenti; il falso rosso nasce dalla corsa sulla `tmpDir`.

### Consequences

- Good, because non si inventano fix su codice sano
- Bad, because il gate aspetta la coda host

### Confirmation

- `pgrep -c -f 'phpstan analys[e]'` = 0 (o ≤2) prima del clear
- `phpstan analyse Modules` → `[OK] No errors`, rc 0
- `git grep` senza `<<<<<<<` / `>>>>>>>` sotto Modules
- Pest: skip se DB_HOST remoto (`10.100.200.53`) — documentato

## Acceptance Criteria

- [x] PHPStan Modules ufficiale verde
- [x] Nessun marker conflitto in Modules
- [x] Sprint `Xot/phpstan-modules-bootstrap-saturation`
- [x] Prompt quality-gates: reminder clear-tmpDir solo a idle

## Esito

PHPStan: `analyse Modules` → errors 0 / file_errors 0 / `[OK] No errors` (neon ufficiale, `/tmp/phpstan` svuotata a idle, artifact `laravel/storage/phpstan-runs/modules-0446.*`)
Marker: `git grep` senza `<<<<<<<`/`>>>>>>>` sotto Modules
Pest: skip — `DB_HOST=10.100.200.53` rifiutato da TestDatabaseGuard (non locale)
Lezione: non dichiarare verde su `file_errors: 0` se c'e' `Child process error`; non `rm -rf /tmp/phpstan` con altri worker attivi (puo' produrre bootstrap `<<` fantasma)
Sprint: Xot/phpstan-modules-bootstrap-saturation → done

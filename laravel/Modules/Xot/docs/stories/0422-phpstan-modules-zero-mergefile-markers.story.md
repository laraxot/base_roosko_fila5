---
document_type: story
updated: 2026-12-16
title: "PHPStan Modules zero — merge-file markers fleet cleanup"
status: done
date: 2026-12-01
module: Xot
qmd: "bmad story phpstan modules zero merge-file conflict markers fleet cleanup swarm"
related:
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - 0149-phpstan-modules-zero-swarm.story.md
---

# PHPStan Modules zero — merge-file markers fleet cleanup

## Context and Problem Statement

I commit "." del 2026-12-01 (056e428d14, 5c0858b47e) hanno committato il output di
`git merge-file` eseguito da una sync tra checkout `_bases/` diversi: 864 file in
HEAD con marker `<<<<<<<`/`>>>>>>>` e 231 file con marker `.merge_file_*` solo nel
worktree. PHPStan falliva al bootstrap (`syntax error, unexpected token "<<"`).

Obiettivo: zero marker in `laravel/Modules/**/*.php`, PHPStan Modules senza
errori, senza perdere lavoro WIP non correlato (reorg docs in corso).

## Decision Drivers

- Il lato "ours" di `git merge-file` = contenuto di questo checkout = autorevole.
- Il lato "theirs" = versione di un altro `_bases/` checkout = da scartare.
- Per i file con marker annidati (doppi passaggi merge-file) l'ultimo blob
  pulito in storia è la risoluzione precedente riuscita.
- PHPStan level max, nessun baseline, nessun `@phpstan-ignore`.

## Acceptance criteria

- [x] Zero file `.php` con marker in `laravel/Modules` (2026-12-01).
- [x] `phpstan analyse Modules` → 0 errori, exit 0, verificato il 2026-12-01.
- [x] File non-PHP con marker: 1087 → **0** repo-wide (2026-12-01, `rg '^<{7,}|^>{7,}'` = 0; ours-ricorsivo + blob pulito + fix frontmatter + strip orfani).
- [x] Pest gate documentato: `NoConflictMarkersInCodeTest` passa; gli altri test mirati non sono conclusivi perché `TestDatabaseGuard` rifiuta `10.100.200.53` e due asserzioni docs rilevano debito preesistente. Nessun test ha toccato il database remoto.

## Giro 2026-12-01

- Root cause: marker `.merge_file_*` producevano il parse error di bootstrap; il codice PHP è stato risolto preservando il contenuto valido.
- Correzioni semantiche PHPStan: payload ANPR tipizzato e validato, contratti Filament di `HasXotTable` esplicitati, fixture di test tipizzate con PHPDoc.
- Verifica finale: `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → `[OK] No errors`.
- Prompt PHP architettura: corretti due riferimenti documentali obsoleti verso l'ADR User numerato; `qmd update` resta da eseguire dopo la stabilizzazione dei docs concorrenti.

## Notes

- Resolver canonico: `bashscripts/templates/github/ai_conflict_resolver.py`
  (140 file risolti; 532 nested/malformed + 410 dirty saltati).
- 36 file PHP risolti manualmente: 23 con lato ours (verificato vs blob storici),
  13 con ultimo blob pulito (c4ff0df34/d24d597f8/5ebda7174/1ed54f34f).
- `phpstan.neon`: esclusi `Modules/*/lang/**/test*.php` (file gitignored locali).
- Debito legacy scoperto (non toccato): `Modules/User/database/Database/Migrations/`
  duplicata vs `database/migrations/` + decine di migration con stesso nome.

# CLAUDE — Roosko

Stub di avvio per gli agenti AI. Le regole **non** stanno qui: stanno nel second brain del progetto, in [`docs/wiki/`](docs/wiki/index.md), e si caricano quando servono.

## Leggi prima

1. [Identità del progetto e mappa delle decisioni](docs/wiki/project/identity-and-decision-map.md)
2. [Ripresa del contesto](docs/wiki/project/context-recovery.md): ambiente e comandi di verifica
3. [Trigger map](docs/wiki/rules/00-TRIGGER_MAP.md): quale regola per quale lavoro

## Regole che valgono sempre

- [Git](docs/wiki/rules/git-workflow.md): solo branch `dev`, niente branch né PR, forward-only, ogni commit cita la sua issue, conflitti risolti a mano, niente git hook.
- [Architettura modulare](docs/wiki/rules/modular-architecture.md): si corregge nel repo del modulo e poi si riallinea il base; test nel modulo, mai in `laravel/tests/`.
- [Controlli di qualità](docs/wiki/rules/quality-gates.md): PHPStan a zero su tutto `Modules`, niente ignore né baseline; Pest verde; `mixed` solo come ultima spiaggia.
- [Story BMAD](docs/wiki/rules/bmad-stories-and-coordination.md): piani, decisioni e handoff nella story del modulo owner (`laravel/Modules/*/docs/stories/`), mai in `bmad-output/` né nella radice.
- [Asset pubblici](docs/wiki/rules/public-assets-symlinks.md): `public_html` è la document root e non si cancella; temi e moduli sono serviti tramite symlink relativi.
- [Nomi dei file `.md`](docs/wiki/rules/markdown-filenames.md): mai date nei nomi.

## Strumenti condivisi

Skill, comandi e prompt comuni a tutti i progetti Laraxot stanno in `bashscripts/` (repo `laraxot/bashscripts_fila5`, clonato nella radice): `bashscripts/ai/wiki/skills/INDEX.md`, `bashscripts/ai/wiki/commands/INDEX.md`, `bashscripts/docs/prompts/`.

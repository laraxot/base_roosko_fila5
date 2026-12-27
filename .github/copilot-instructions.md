# Copilot — Roosko

Roosko è il gestionale di un impianto di trattamento e cernita dei rifiuti (Laravel 13, Filament 5, moduli nwidart).
Le regole non stanno qui: stanno nel second brain del progetto, in `docs/wiki/`.

Leggi prima:

1. `docs/wiki/project/identity-and-decision-map.md`: identità del progetto e decisioni prese;
2. `docs/wiki/project/context-recovery.md`: ambiente e comandi di verifica;
3. `docs/wiki/rules/00-TRIGGER_MAP.md`: quale regola per quale lavoro.

Sempre:
- solo branch `dev`, niente pull request, ogni commit cita la sua issue;
- correzioni nel repo del modulo, poi riallineamento del base;
- test nei moduli, mai in `laravel/tests/`;
- PHPStan a zero su `Modules`, senza ignore né baseline.

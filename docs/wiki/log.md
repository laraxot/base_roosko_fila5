---
title: "Registro della wiki"
type: log
created: 2026-12-26
updated: 2026-12-26
qmd: "log registro modifiche wiki roosko"
---

# Registro della wiki

Una riga per ogni cambiamento di regola o di struttura, con la issue di riferimento. Le voci più recenti vanno in alto.

- 2026-12-28: audit di sicurezza, permessi, accessibilità e dipendenze; memoria sui ruoli di pannello che portano permessi e riga nella trigger map (#37).
- 2026-12-27: riverifica UI/UX (back office 16/20, front office 17/20); memoria del riallineamento con cache di pdepend e lavoro in corso di altri agenti (#35).
- 2026-12-26: regola [UI/UX](rules/ui-ux.md) e riga nella trigger map, dopo il primo audit UI/UX (#35).
- 2026-12-26: PHPMD e PHPInsights standalone in `laravel/tools/` e job `phpmd-phpinsights` in `tests.yml` (#34). Un solo ruleset PHPMD portato a PHPMD 3 (prima tre copie, soglie con nomi di PHPMD 2), config PHPInsights senza gli insight in conflitto con Pint e PHPStan, baseline PHPMD che può solo calare, soglie PHPInsights per modulo. Regola in [quality-gates](rules/quality-gates.md).
- 2026-12-26: memoria `module-sync-is-integration` (lavoro di Media e Geo arrivato con il riallineamento, fermato dalla CI). Resolver dei conflitti ritirato dalla flotta (laraxot/bashscripts_fila5#62).
- 2026-12-26: CI ridotta a `tests.yml` (#33). Tolti 23 workflow ereditati (mai eseguiti su `dev`, duplicati, finti controlli con `|| true`, commit automatici, `stale` che marcava le decisioni aperte) e le configurazioni di release. Regola in [quality-gates](rules/quality-gates.md#ci-githubworkflows).
- 2026-12-26: wiki creata (#32). I bootstrap degli agenti (`CLAUDE.md`, `AGENTS.md`, `GEMINI.md`, `QWEN.md`, `MEMORY.md`) descrivevano FixCity e rimandavano a file inesistenti: ora rimandano a questa wiki. Tolti dalla radice i report di altri progetti.

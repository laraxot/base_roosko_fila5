---
title: "Memorie di Roosko — indice"
type: index
created: 2026-12-26
updated: 2026-12-26
qmd: "indice memorie lezioni evidenza roosko"
---

# Memorie

Ogni memoria è una lezione con evidenza: cosa è successo, perché, cosa fare. Le regole generali stanno in `../rules/`.

| Memoria | In una riga |
|---|---|
| [source-first-before-fix](source-first-before-fix.md) | davanti a un errore, prima capire lo scopo del codice; `mixed` solo come ultima spiaggia |
| [filament-undeclared-abilities-allowed](filament-undeclared-abilities-allowed.md) | Filament consente un'abilità che la policy non dichiara: `restore`/`forceDelete` erano aperti su 28 policy |
| [conflict-markers-in-base](conflict-markers-in-base.md) | il commit 449077ba ha portato 18 file PHP con marcatori; li ha trovati solo PHPStan su tutto `Modules` |
| [base-gitignore-hid-module-files](base-gitignore-hid-module-files.md) | una riga del `.gitignore` del base nascondeva i test di Tenant: verde in locale, rosso in CI |
| [composer-lock-and-ci](composer-lock-and-ci.md) | senza lock la CI installava un'altra Filament e il bundle del tema non coincideva |
| [test-database-guard](test-database-guard.md) | `TestDatabaseGuard` di Xot rifiuta i database senza «test» nel nome: `DB_DATABASE_USER=test_user` |
| [module-sync-is-integration](module-sync-is-integration.md) | riallineare porta anche il lavoro degli altri: verifica tutto il perimetro, correggi alla sorgente |
| [panel-role-carries-permissions](panel-role-carries-permissions.md) | il ruolo che apre un pannello portava anche permessi: provare con tutti i ruoli che l'utente ha davvero |

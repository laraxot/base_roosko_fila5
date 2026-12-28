---
title: "Trigger map di Roosko: quale regola per quale lavoro"
type: rule
created: 2026-12-26
updated: 2026-12-26
qmd: "trigger map routing regole roosko bootstrap sessione agente"
---

# Trigger map

Quando riconosci il lavoro, carica **solo** le fonti della riga corrispondente. La trigger map condivisa da tutti i progetti Laraxot è `bashscripts/ai/wiki/rules/00-TRIGGER_MAP.md`; qui ci sono le regole di Roosko.

| Stai per… | Carica |
|---|---|
| **iniziare una sessione** (sempre) | [identità e decisioni](../project/identity-and-decision-map.md), [ripresa del contesto](../project/context-recovery.md), la story aperta del modulo su cui lavori |
| fare commit, push, risolvere un conflitto | [git](git-workflow.md) |
| modificare un modulo o il tema, riallineare il base | [architettura modulare](modular-architecture.md), il `docs/` del modulo |
| correggere PHPStan, scrivere o sistemare test | [controlli di qualità](quality-gates.md), [source-first](../memories/source-first-before-fix.md), [guardia del database di test](../memories/test-database-guard.md) |
| toccare policy, permessi, ruoli | [abilità non dichiarate](../memories/filament-undeclared-abilities-allowed.md), [ruoli di pannello](../memories/panel-role-carries-permissions.md), [architettura modulare](modular-architecture.md#regole-di-codice) |
| progettare o cambiare un'interfaccia (pannelli, dashboard, tabelle, pagina pubblica) | [UI/UX](ui-ux.md), audit `laravel/Modules/Roosko/docs/audit/ui-ux.md` |
| audit di sicurezza, permessi, accessibilità, dipendenze | `laravel/Modules/Roosko/docs/audit/security-access-quality.md`: metodo, risultati, punti aperti |
| toccare JS/CSS, Vite, `public_html` | [asset pubblici](public-assets-symlinks.md) |
| CI rossa, `composer install` o lock | [controlli di qualità](quality-gates.md#ci-githubworkflows), [lock e CI](../memories/composer-lock-and-ci.md) |
| file del modulo che non arrivano nel base | [gitignore del base](../memories/base-gitignore-hid-module-files.md) |
| pianificare, decidere, passare il lavoro, coordinare agenti | [story BMAD](bmad-stories-and-coordination.md) |
| creare un file `.md` | [nomi dei file](markdown-filenames.md) |
| scrivere un manuale d'uso | `laravel/Modules/<Modulo>/docs/manuals/`: screenshot reali, spiegato a chi parte da zero, un capitolo per tipo di utente, versione `.md` e `.pdf` |
| scrivere o migliorare un prompt | `bashscripts/docs/prompts/` (ruolo, comportamento atteso, regole operative; niente cronologia) |
| RENTRI, FIR, registri | `laravel/Modules/Rentri/docs/`, `laravel/Modules/Waste/docs/`, [`SPEC.md`](../../../laravel/Modules/Roosko/docs/SPEC.md) |

## Chiusura di una sessione

1. Verifiche passate: `php -l`, PHPStan, Pest del modulo.
2. Commit con issue e push su `dev`; percentuale di avanzamento nella issue.
3. Story owner aggiornata con decisioni, risultati e prossimo passo.
4. Lezione nuova con evidenza → memoria qui o nel modulo, più `index.md` e `log.md`.

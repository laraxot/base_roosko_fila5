---
title: "Ripresa del contesto: ambiente, verifiche, dove si trova cosa"
type: project
created: 2026-12-26
updated: 2026-12-26
qmd: "ripresa contesto ambiente installazione verifiche comandi phpstan pest ci riallineamento moduli handoff"
---

# Ripresa del contesto

I risultati scritti qui sono una fotografia: **rifai le verifiche** prima di considerarli veri oggi.

## Ambiente minimo

- PHP 8.4 con `mbstring intl bcmath gd zip sqlite3 mysql xml curl exif sockets`, Composer, Node 22.
- `cd laravel && composer install` installa le versioni esatte del lock, comprese le dipendenze dei moduli unite da `wikimedia/composer-merge-plugin`.
- `.env`: copia di `.env.example` con sqlite, poi `php artisan key:generate`.
- `laravel/.env.testing` è versionato (MariaDB, database `_test`): **non sovrascriverlo**.
- Per lavorare su un modulo si clona il suo repo a parte, branch `dev`: `git@github.com:laraxot/module_<nome>_fila5.git`.
- `bashscripts`: `git clone git@github.com:laraxot/bashscripts_fila5.git bashscripts` nella radice (è ignorato da git).

## Verifiche

```bash
cd laravel
# PHPStan come la CI: tutto Modules, app e test (circa 30 minuti con 2 CPU)
php vendor/bin/phpstan analyse Modules --memory-limit=8G

# Pest con lo stesso ambiente della CI, senza toccare .env.testing
APP_ENV=testing DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_DATABASE_USER=test_user \
CACHE_STORE=array SESSION_DRIVER=array LOG_CHANNEL=single \
php vendor/bin/pest Modules/<Modulo>/tests
```

`DB_DATABASE_USER=test_user` è necessario: `TestDatabaseGuard` di Xot rifiuta i database sqlite che non hanno «test» nel nome ([memoria](../memories/test-database-guard.md)).

CI: `.github/workflows/tests.yml` contiene questi job:
- Pest dei 7 moduli di dominio;
- PHPStan su tutto `Modules`;
- bundle Vite di Geo, Roosko e TwentyOne;
- concorrenza su MariaDB;
- marcatori di conflitto.

È l'unico workflow: gli altri sono stati tolti con #33 (vedi [quality-gates](../rules/quality-gates.md)).

## Riallineare un modulo nel base

Si parte dal repo del modulo. Procedura e motivi nella [regola sull'architettura modulare](../rules/modular-architecture.md#riallineare-il-base).

## Dove si trova cosa

| Cosa | Dove |
|---|---|
| Story BMAD (lavoro, decisioni, handoff) | `laravel/Modules/<Modulo>/docs/stories/` |
| Ultimo handoff di qualità | [`Roosko/docs/stories/04.qualita-ci-phpstan-zero.story.md`](../../../laravel/Modules/Roosko/docs/stories/04.qualita-ci-phpstan-zero.story.md) |
| Second brain (questa wiki) | [`laravel/Modules/Roosko/docs/stories/05.second-brain-di-progetto.story.md`](../../../laravel/Modules/Roosko/docs/stories/05.second-brain-di-progetto.story.md) |
| Audit e backlog del prodotto | `laravel/Modules/Roosko/docs/audit/` |
| Manuali d'uso (.md e .pdf) | `docs/manuals/` e `laravel/Modules/*/docs/manuals/` |
| Configurazione del tenant | `laravel/config/local/roosko/` |
| Prompt degli agenti | `bashscripts/docs/prompts/` (indice nel README della cartella) |

# ADR Sentry error monitoring privacy strict

Data: 2026-12-30. Stato: accettato.

## Decisione
- Progetto Sentry Laravel `roosko-laravel`, org `quaeris` (EU), solo error monitoring, nessun acquisto.
- Pacchetto `sentry/sentry-laravel:^4.32` nel root Laravel (bootstrap eccezioni app-level), scrubbing riusabile `Modules\Xot\Logging\SentryBeforeSend`.
- DSN solo in `.env` server, mai repo/chat/report. `send_default_pii=false`, traces/profiles 0.0, breadcrumbs/tracing off, max_breadcrumbs 0.
- `data_collection`: user_info/cookies/query_params/database_query_data/graphql/gen_ai false, header e body vuoti: query bindings, request data e header sensibili non escono.
- MCP portatile `.mcp.json` e `.vscode/mcp.json`: server `sentry` http OAuth, Inspect read-only preferito, nessun token/DSN/home assoluta.

## Procedura errore
Sentry issue -> riprodurre -> fix causa radice -> test -> commit atomici path espliciti -> pull/rebase -> push dev -> deploy server pull --ff-only -> smoke -> resolve issue solo dopo verifica.

Config cache: abilitata (deploy.sh artisan optimize) dopo fix Tenant envValue con fallback parsing .env; verificata IT 200 e production-check senza bloccanti il 2026-12-30.

# Sentry MCP: fix immediato

1. Aprire issue `roosko-laravel` via MCP Sentry (OAuth, Inspect read-only) o UI.
2. Non copiare PII/segreti da eventi in chat, commit o issue.
3. Riprodurre, correggere causa radice, test mirati.
4. Commit atomici, pull/rebase, push `dev`, deploy, smoke URL.
5. Resolve in Sentry solo dopo smoke verde e assenza regressione.

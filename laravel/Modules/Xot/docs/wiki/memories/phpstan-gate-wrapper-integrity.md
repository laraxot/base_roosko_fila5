---
updated: 2026-12-16
title: "Affidabilita' del gate PHPStan Modules"
type: memory
module: Xot
status: active
tags: [phpstan, quality-gates, harness, testing, root-cause]
qmd: "phpstan modules gate wrappers run full tree real exit code cwd no module exclusions"
related:
  - ../../stories/0392-phpstan-gate-wrapper-completeness.story.md
  - ../reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab
---

# Gate PHPStan: script senza falsa vittoria

Il gate canonico e' `cd laravel && ./vendor/bin/phpstan analyse Modules`.
Non dedurre il successo da un `grep` sul banner: preservare l'exit status,
verificare analisi completa e il conteggio errori. Un inventario statico
di nomi modulo puo' omettere moduli nuovi; uno skip intenzionale nei
wrapper non rappresenta piu' il gate completo.

I vecchi `laravel/check_all_modules.sh` e
`laravel/run_phpstan_parallel.sh` sono mantenuti come interfacce
compatibili, con un solo comando sottostante. Senza argomenti controllano
`Modules` per intero; con `Modules/NomeModulo` controllano uno scope
mirato. La modifica non tocca `laravel/phpstan.neon` e non dimostra
di per se' che il progetto sia privo di errori.

Regola di verifica: parse -> bootstrap/vendor coerenti -> nessuna
collisione su cache/job -> full-tree PHPStan in un run -> Pest/Pint ->
revisione indipendente. Non considerare esito corrente report JSON
versionati o note di sessioni precedenti.

Stato: comportamento dei wrapper testato in isolamento; full-tree
da eseguire su un ambiente con repository e dipendenze reali.

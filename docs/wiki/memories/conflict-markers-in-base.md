---
title: "Marcatori di conflitto committati nel base"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "marcatori conflitto merge 449077ba sintassi php phpstan parse ci conflict-markers"
---

# Marcatori di conflitto committati nel base

## Cosa è successo

Il commit `449077ba` (21/11/2026, messaggio «.») ha portato nel base 18 file PHP con `<<<<<<<` e `>>>>>>>` non risolti. Tra questi `Cms/app/View/Components/Head.php` e `Foot.php` (testata e piè di pagina pubblici) e `User/app/Models/Scopes/TenantScope.php`.

La CI non se n'è accorta: eseguiva solo i test e PHPStan dei 7 moduli di dominio. Li ha trovati `phpstan analyse Modules` come `phpstan.parse`.

## Cosa si è fatto

- I repo dei moduli avevano già risolto i conflitti a mano: il base ha adottato la loro versione riallineandosi (base #30).
- Nuovo job CI `conflict-markers`: `git grep` di `<<<<<<<` e `>>>>>>>` su `laravel/`.
- PHPStan in CI ora analizza tutto `Modules`.

## Lezione

- Un merge si chiude solo dopo `php -l` e i test dei file toccati.
- Un controllo in CI che copre solo una parte del codice lascia scoperto il resto.
- I conflitti si risolvono a mano capendo entrambi i lati ([regola git](../rules/git-workflow.md)). Una risoluzione automatica tentata a novembre è stata scartata.

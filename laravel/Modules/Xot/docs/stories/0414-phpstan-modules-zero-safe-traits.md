---
updated: 2026-12-16
title: "PHPStan Modules a zero: Safe in test gate + rimozione trait Resolve* orfani"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ../adr/0075-migrations-only-create-owner.md
  - ../../User/docs/stories/0312-fold-query-indexes-into-owner-migrations.story.md
  - ../../Ptv/docs/stories/0127-stats-cateco-posfun-solo-servizi-qualifiche.story.md
  - ../../Progressioni/docs/adr/0016-categoria-eco-posfun-non-posizione-economica.md
qmd: "phpstan modules zero Safe preg_match glob GetLoginLogQuery GetPassportTokenUserRelation Resolve unused trait"
---

# PHPStan Modules a zero dopo regressioni test/trait

## Context and Problem Statement

`phpstan analyse Modules` riporta 39 errori su 4 moduli (Ptv 21, User 12, Progressioni 4, Xot 2): test architetturali usano `preg_match`/`glob` non-Safe o `require` tipizzato come `mixed`, e due trait `Resolves*` orfani (duplicati delle `Get*` canoniche) bloccano l'analisi. Come chiudere il gate a zero alla radice, senza ignore/baseline?

## Decision Drivers

- Gate PHPStan level max senza baseline (0 errori)
- Tipizzazione rigorosa; niente `@phpstan-ignore` / cast silenziatori
- Naming Get* (mai Resolve*) — design-for-reuse / english-only identifiers
- DRY: un solo trait owner per query login e relazione Passport token
- Pest gate obbligatorio sullo scope

## Considered Options

- Ignorare / baseline — scartata (regressione permanente)
- Re-introdurre `use Resolves*` nei consumer — scartata (viola Get*, ridondanza)
- Safe import + shape tipizzata + delete `Resolves*` orfani — scelta

## Decision Outcome

Chosen option: "Safe + tipi + delete Resolve* orfani", because i consumer usano già `GetLoginLogQuery` e `GetPassportTokenUserRelation`; i Resolve* sono copia morta post-rename; i test devono usare Safe e array shape come gli altri gate.

### Consequences

- Good, because PHPStan Modules torna a 0 e i duplicati spariscono
- Good, because i test naming/migrazioni restano assertabili
- Bad, because chi cercava ancora `Resolves*` deve usare `Get*`

### Confirmation

- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules` → 0 file_errors
- Pest sui test toccati verde
- Pint sullo scope

## Acceptance Criteria

- [ ] PHPStan Modules: 0 errori
- [ ] Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi
- [ ] Test Ptv/Progressioni/User/Xot tipizzati/Safe
- [ ] Sprint key `Xot/phpstan-modules-zero-safe-traits` → done

## Esito

Pest: 11 passed (43 assertions) su Ptv Naming + Progressioni Term + User QueryIndexes + Xot MigrationsOnlyCreateOwner
PHPStan: `analyse Modules` → 0 file_errors (dopo clear-result-cache)
Pint: scope test toccati OK
Fix radice:
- Safe `preg_match`/`glob` + liste stringhe nei test architetturali
- Shape tipizzata lang Ptv (niente `@var mixed` / toBeArray ridondante)
- Delete trait orfani `ResolvesLoginLogQuery` / `ResolvesPassportTokenUserRelation` (canonici: Get*)
- Delete 8 `add_`/`fix_` User già assorbiti nelle create owner 2026_12_16_1404xx (ADR 0075)
- Glob RoleHasPermission: `*_create_role_has_permission_table.php` (singolare)
Sprint: Xot/phpstan-modules-zero-safe-traits → done

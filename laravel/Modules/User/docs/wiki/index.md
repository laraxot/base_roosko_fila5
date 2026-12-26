---
title: "User Module Wiki Index"
type: index
module: User
tags: [user, wiki, index, auth, socialite, permissions]
created: 2026-04-15
updated: 2026-07-27
qmd: "user module wiki index auth socialite permissions filament forms"
issues:
discussions:
related:
  - "./agents.md"
  - "./architecture.md"
  - "./auth-patterns.md"
  - "reference/raccolta-storie-e-requisiti.md#bmad-method-58f06866a8"
  - "reference/raccolta-conoscenza.md#context-compression-80a5311294"
  - "./log.md"
  - "reference/raccolta-interfaccia.md#overview-a7c4ded483"
  - "reference/raccolta-strumenti.md#socialite-architecture-8884658915"
---

# User Module LLM Wiki

Indice operativo del wiki User.

## AI / second brain (root)

- [ai-harness-user-discipline](reference/raccolta-conoscenza.md#ai-harness-user-discipline-ba915d800e)
- [hackernoon-ai-coding-tips-fixcity-map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md) — tips 001–022
- [bmad/architecture](../../../../../docs/wiki/bmad/architecture.md) — pilastri schema/doc (ADR)
- [architecture-module-directory-structure](../../../../../docs/wiki/bmad/architecture-module-directory-structure.md) — PHP solo in `app/`
- [second-brain-local-discipline](reference/raccolta-conoscenza.md#second-brain-local-discipline-3dfc91984d) — stub → canon Xot

## Struttura canonica (sacred)

- [module-root-folder-violations](reference/raccolta-conoscenza.md#module-root-folder-violations-fe9a72f741) — bonifica root User ✅
- [directory-structure-checklist](reference/raccolta-funzionalita.md#directory-structure-checklist-b33a5546cc) — checklist percorsi
- [entities/](./entities/): Modelli e componenti chiave.
- [sources/](./sources/): Dati di ricerca e link esterni.
- [comparisons/](./comparisons/): Implementazioni alternative.
- [decisions/](./decisions/): ADL (Architectural Decision Log).
- [troubleshooting/](./troubleshooting/): Problemi noti e soluzioni.
  - [git-push-lfs-missing-objects](reference/raccolta-strumenti.md#git-push-lfs-missing-objects-0ef55ad319) — push rifiutato per LFS corrotto (squash)
  - [git-merge-conflict-inventory](./troubleshooting/git-merge-conflict-inventory.md) — marker merge / rebase
- [_archive/](./_archive/): Documentazione legacy.
- [_templates/](./_templates/): Template standard.

## Regole collegate

- [forbidden-folders-rule](../../../../../docs/wiki/concepts/forbidden-folders.md): Vincoli strutturali strict.
- [llm-wiki-standard](../../../../../docs/project/karpathy-llm-wiki-adoption.md): Mapping repository e ciclo di vita conoscenza.
- [hackernoon-ai-coding-tips-fixcity-map](../../../../../docs/wiki/concepts/hackernoon-ai-coding-tips-fixcity-map.md): Mappa tips 001-022.
- [laravel-socialite](../../../../docs/wiki/concepts/laravel-socialite.md): OAuth social authentication.
- [laravel-permission](../../../../docs/wiki/concepts/laravel-permission.md): RBAC Spatie Laravel Permission.

## Scopo User Module

Gestione utenti, profili, ruoli, permessi e autenticazione social (Socialite).

## Runtime config & schema (2026-07-27)

| Pagina | Argomento |
|--------|-----------|
| [bugfix-permission-table-names-singular](reference/raccolta-strumenti.md#bugfix-permission-table-names-singular-ae5f6ed36f) | `permission.php` table_names — non modificare |
| [spatie-permission-table-names](reference/raccolta-strumenti.md#spatie-permission-table-names-a02c9602e8) | Pivot da config |
| [spatie-permission-migration-no-table-name](reference/raccolta-strumenti.md#spatie-permission-migration-no-table-name-fac53ace7a) | Migrazioni pivot |
| [profile-id-bigint-uuid-fix](reference/raccolta-conoscenza.md#profile-id-bigint-uuid-fix-939bf44a02) | Profiles id/uuid |
| [migration-naming-religion-user](reference/raccolta-strumenti.md#migration-naming-religion-user-a0480c0f0a) | Naming migrazioni User |

## Compiled Pages

| Pagina | Tipo | Argomento | Data |
|--------|------|-----------|------|
| [socialite-development](./concepts/socialite-development.md) | Concept | Socialite multi-provider | 2026-04-21 |
| [filament-widget-resource-form-delegation](reference/raccolta-interfaccia.md#filament-widget-resource-form-delegation-696148e157) | Concept | RegisterWidget → UserForm (DRY) | 2026-06-04 |
| [filament-widget-no-validate-form](./concepts/filament-widget-no-validate-form.md) | Concept | Submit: getState(), no validateForm | 2026-06-04 |
| [filament-widget-linear-crud-model-create](reference/raccolta-interfaccia.md#filament-widget-linear-crud-model-create-39999f8f96) | Concept | `getUserClass()::create($data)`, no Action | 2026-06-04 |
| [filament-langserviceprovider-governance](reference/raccolta-interfaccia.md#filament-langserviceprovider-governance-f1c9bbcf2a) | Concept | LangServiceProvider | 2026-04-21 |
| [login-page-design-comuni](reference/raccolta-interfaccia.md#login-page-design-comuni-c358febc8a) | Concept | Login Design Comuni | 2026-04-21 |
| [profile-migration-uid-contract](./concepts/profile-migration-uid-contract.md) | Concept | Profile UID | 2026-04-21 |
| [socialite-admin-configuration](./concepts/socialite-admin-configuration.md) | Concept | Socialite admin | 2026-04-21 |
| [socialite-admin-tutorial](reference/raccolta-conoscenza.md#socialite-admin-tutorial-32227c6929) | Concept | Socialite tutorial | 2026-04-21 |
| [socialite-architecture-analysis](reference/raccolta-strumenti.md#socialite-architecture-analysis-57e106712a) | Concept | Socialite analysis | 2026-04-21 |
| [socialite-architecture](reference/raccolta-strumenti.md#socialite-architecture-8884658915) | Concept | Socialite arch | 2026-04-21 |
| [socialite-backoffice-google-setup](reference/raccolta-strumenti.md#socialite-backoffice-google-setup-21b85b503a) | Concept | Google setup | 2026-04-21 |
| [socialite-provider-governance](reference/raccolta-conoscenza.md#socialite-provider-governance-40291d8aa6) | Concept | Provider governance | 2026-04-21 |
| [translation-5-level-structure](reference/raccolta-conoscenza.md#translation-5-level-structure-586bd367dd) | Concept | Translation 5-level | 2026-04-22 |
| [xotbasepage-inheritance-rules](reference/raccolta-conoscenza.md#xotbasepage-inheritance-rules-d8dea8fecf) | Concept | XotBasePage | 2026-04-21 |
| [xotbasepage-inheritance](reference/raccolta-conoscenza.md#xotbasepage-inheritance-62dd5009fe) | Concept | XotBasePage | 2026-04-21 |
| [profiles-ownership-boundary-rule](reference/raccolta-conoscenza.md#profiles-ownership-boundary-rule-6f92745d6a) | Concept | Profile ownership | 2026-04-27 |
| [policy-inheritance-boundary](reference/raccolta-strumenti.md#policy-inheritance-boundary-6202bce7c8) | Concept | Policy cross-module | 2026-04-27 |
| [profile-tenant-scoping](./concepts/profile-tenant-scoping.md) | Concept | Profile tenant | 2026-04-27 |
| [socialite-microsoft-tenant](./concepts/socialite-microsoft-tenant.md) | Concept | OAuth Microsoft | 2026-04-27 |
| [socialite-google-tenant](./concepts/socialite-google-tenant.md) | Concept | OAuth Google | 2026-04-27 |
| [socialite-github-tenant](./concepts/socialite-github-tenant.md) | Concept | OAuth GitHub | 2026-04-27 |
| [socialite-facebook-tenant](./concepts/socialite-facebook-tenant.md) | Concept | OAuth Facebook | 2026-04-27 |
| [socialite-linkedin-tenant](./concepts/socialite-linkedin-tenant.md) | Concept | OAuth LinkedIn | 2026-04-27 |
| [phpstan-widget-property-types-2026-05-06](./troubleshooting/phpstan-widget-property-types-.md.md) | Troubleshooting | Widget property types PHPStan | 2026-05-06 |
| [phpstan-module-analysis-memory](./troubleshooting/phpstan-module-analysis-memory.md) | Troubleshooting | PHPStan User OOM/cache vs errori reali | 2026-06-18 |
| [xotbase-table-columns-enforcement](reference/raccolta-conoscenza.md#xotbase-table-columns-enforcement-4342b35c33) | Concept | 24 Table files populated — XotBaseResourceTable enforcement | 2026-05-07 |

## Best Practices

- Usare Spatie Laravel Permission per RBAC (vedi [laravel-permission](../../../../docs/wiki/concepts/laravel-permission.md))
- Implementare `casts()` method non `$casts` property (vedi [model-casts-phpstan](../../../../docs/wiki/concepts/model-casts-phpstan.md))
- Usare Socialite per OAuth (vedi [laravel-socialite](../../../../docs/wiki/concepts/laravel-socialite.md))
- Estendere XotBaseServiceProvider (vedi [laraxot-service-provider](../../../../docs/wiki/concepts/laraxot-service-provider.md))

## Bad Practices

- NON creare Service classes - usare Actions (vedi [actions-over-services-governance](https://github.com/laraxot/base_fixcity_fila5/blob/main/.opencode/skills/actions-over-services-governance/SKILL.md))
- NON usare `dehydrated(false)` nei trait - blocca salvataggio (vedi Geo CoordinatePicker fix)
- NON modificare `laravel/config/permission.php` → `table_names` per fix 1146 (vedi [bugfix-permission-table-names-singular](reference/raccolta-strumenti.md#bugfix-permission-table-names-singular-ae5f6ed36f))
- NON hardcodare nomi tabella pivot su modelli (`$table`) — usare `getTable()` da config

## False Friends

- `dehydrated(false)` sembra mantenere il campo nei dati ma blocca il salvataggio (vedi [coordinate-picker-filament5-save-pattern](../../../Geo/docs/wiki/concepts/coordinate-picker-filament5-save-pattern.md))
- `live()` in Filament non rende il campo sempre live - serve `$applyStateBindingModifiers()` (vedi [coordinate-picker-state-binding-rule](../../../Geo/docs/wiki/concepts/coordinate-picker-state-binding-rule.md))

## Troubleshooting

| Pagina | Tipo | Argomento |
|--------|------|-----------|
| [socialite-development](./concepts/socialite-development.md) | Concept | Socialite troubleshooting |
| [spatie-permission-team-model-not-configured](reference/raccolta-strumenti.md#spatie-permission-team-model-not-configured-8b63465098) | Troubleshooting | Team model mancante in config permission |
| [phpstan-widget-property-types-2026-05-06](./troubleshooting/phpstan-widget-property-types-.md.md) | Troubleshooting | Tipizzazione widget Livewire/Filament |
| [phpstan-module-analysis-memory](./troubleshooting/phpstan-module-analysis-memory.md) | Troubleshooting | PHPStan User OOM/cache vs errori reali |

Aggiornato: 2026-07-27

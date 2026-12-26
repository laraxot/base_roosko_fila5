---
title: "concepts index — User"
type: index
tags: [concepts, User]
created: 2026-05-11
updated: 2026-08-19
---

# concepts Index — User

Concetti specifici del modulo User. Carica on-demand via `qmd search` o consulta il [trigger map root](/docs/wiki/rules/00-TRIGGER_MAP.md).

## Runtime config & RBAC (2026-07-27)

- [bugfix-permission-table-names-singular](../reference/raccolta-strumenti.md#bugfix-permission-table-names-singular-ae5f6ed36f) — **`permission.php` `table_names` immutabili**; schema segue config
- [spatie-permission-table-names](../reference/raccolta-strumenti.md#spatie-permission-table-names-a02c9602e8) — contratto pivot Spatie
- [spatie-permission-migration-no-table-name](../reference/raccolta-strumenti.md#spatie-permission-migration-no-table-name-fac53ace7a) — migrazioni senza nome tabella hardcoded
- [profile-id-bigint-uuid-fix](../reference/raccolta-conoscenza.md#profile-id-bigint-uuid-fix-939bf44a02) — profiles `id` bigint + `uuid`
- [profile-migration-uuid-contract](../reference/raccolta-strumenti.md#profile-migration-uuid-contract-4a71bfbb9e) — owner migrazione profiles
- [migration-naming-religion-user](../reference/raccolta-strumenti.md#migration-naming-religion-user-a0480c0f0a) — 1 model = 1 `create_*`

## Filament auth FO

- [filament-widget-no-validate-form](filament-widget-no-validate-form.md) — validazione solo in `UserForm`; submit = `getState()`, no `validateForm()`
- [filament-widget-linear-crud-model-create](../reference/raccolta-interfaccia.md#filament-widget-linear-crud-model-create-39999f8f96) — `getUserClass()::create($data)`, no Action banale
- [filament-widget-resource-form-delegation](../reference/raccolta-interfaccia.md#filament-widget-resource-form-delegation-696148e157) — widget → `UserForm::get*FormSchema()`
- [filament-widget-no-validate-form](../reference/raccolta-interfaccia.md#filament-widget-no-validate-form-427b5c267a): validazione solo in `UserForm`; submit = `getState()`, no `validateForm()`
- [filament-widget-no-validate-form](../reference/raccolta-interfaccia.md#filament-widget-no-validate-form-427b5c267a): validazione solo in `UserForm`; submit = `getState()`, no `validateForm()`
- [filament-widget-linear-crud-model-create](../reference/raccolta-interfaccia.md#filament-widget-linear-crud-model-create-39999f8f96): `getUserClass()::create($data)`, no Action banale
- [filament-widget-resource-form-delegation](../reference/raccolta-interfaccia.md#filament-widget-resource-form-delegation-696148e157): widget → `UserForm::get*FormSchema()`


## Testing

- [pest-helpers-bootfiles](../reference/raccolta-verifiche.md#pest-helpers-bootfiles-6ee206c50b) — helper di dominio in `tests/Helpers.php`, caricato da `Pest\Bootstrappers\BootFiles`: niente `require_once`, niente `tests/Support`. Da 1264 a 0 errori PHPStan sul modulo.

## Altro
- [notifications-folio-page](../reference/raccolta-conoscenza.md#notifications-folio-page-782bf10671) — pagina `/notifications`, owner User
- [notifications-folio-route](../reference/raccolta-conoscenza.md#notifications-folio-route-2b20dae285) — quick ref `route('notifications')`

- [legacy-docs-duplication-pattern](../reference/raccolta-strumenti.md#legacy-docs-duplication-pattern-f256da5995) — debito nominativo `docs/legacy/` (dry)

## Notifiche e profili (2026-06-10)

- [notifications-runtime-model.md](../reference/raccolta-strumenti.md#notifications-runtime-model-8ba9bba6af) — runtime + `NotificationSchema`
- [notifications-folio-page.md](../reference/raccolta-conoscenza.md#notifications-folio-page-782bf10671) — `route('notifications')`
- [profiles-ownership-boundary-rule.md](../reference/raccolta-conoscenza.md#profiles-ownership-boundary-rule-6f92745d6a) — owner <nome progetto>
- [no-notifications-migration-in-user-module](../reference/raccolta-strumenti.md#no-notifications-migration-in-user-module-70b5134691)

## Folio FO

- [notifications-folio-page](../reference/raccolta-conoscenza.md#notifications-folio-page-782bf10671)
- [notifications-folio-route](../reference/raccolta-conoscenza.md#notifications-folio-route-2b20dae285)
- [folio-pages-owner-pattern](../reference/raccolta-strumenti.md#folio-pages-owner-pattern-a95208b0a6) — User owner pagine, zero web.php


## Folio FO (User = owner pagine)

- [folio-pages-owner-pattern](../reference/raccolta-strumenti.md#folio-pages-owner-pattern-a95208b0a6) — `pages/` nel modulo, mount Cms, zero `web.php`
- [notifications-folio-page](../reference/raccolta-conoscenza.md#notifications-folio-page-782bf10671) — centro notifiche in-app
- [notifications-folio-route](../reference/raccolta-conoscenza.md#notifications-folio-route-2b20dae285) — `route('notifications')` quick ref
- [notifications-runtime-model](../reference/raccolta-strumenti.md#notifications-runtime-model-8ba9bba6af) — model + `NotificationSchema`
- Cms: [folio-list-vs-route-list](../../../../Cms/docs/wiki/concepts/folio-list-vs-route-list.md) — `folio:list` audit
- Cms: [folio-filesystem-routing-no-web-php](../../../../Cms/docs/wiki/concepts/folio-filesystem-routing-no-web-php.md) — religione routing


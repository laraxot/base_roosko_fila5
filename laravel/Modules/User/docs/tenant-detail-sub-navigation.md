---
title: "Scheda Tenant: sub-navigation e relation manager"
type: concept
tags: [filament, tenant, sub-navigation, relation-managers, xotdata]
created: 2026-09-10
updated: 2026-09-10
qmd: "tenant detail sub navigation relation manager TenantResource ManageTenantUsers ManageTenantProfiles"
related:
  - "./filament-relation-managers.md"
  - "wiki/reference/raccolta-interfaccia.md#filament-nesting-opportunities-237c999233"
  - "../../Quaeris/docs/customers/tenant-detail.md"
---

# Scheda Tenant: sub-navigation e relation manager

Route: `/user/admin/tenants/{record}` (`TenantResource`, panel `user::admin`).

## Perché

Il tenant è **il perno del multi-tenant**: chi ci lavora (utenti), chi lo rappresenta
(profili) e cosa produce (nel progetto Quaeris: i `SurveyPdf`). Prima la scheda mostrava
solo l'infolist e un relation manager `users` in fondo alla pagina: relazioni nascoste
sotto il fold, nessuna vista dedicata, nessun collegamento ai dati di dominio.

Zen: la scheda di un record risponde a *«che cos'è, chi lo usa, cosa contiene»* con un
solo clic ciascuno. Politica: il modulo **User** non deve conoscere il progetto; il
progetto sì può estendere il modulo. Da qui i due meccanismi sotto.

## Sub-navigation (Filament 5 `getRecordSubNavigation`)

`TenantResource::getRecordSubNavigation()` genera le voci con `generateNavigationItems`:

| Voce      | Pagina                 | Route                       |
|-----------|------------------------|-----------------------------|
| Dettaglio | `ViewTenant`           | `/{record}`                 |
| Modifica  | `EditTenant`           | `/{record}/edit`            |
| Utenti    | `ManageTenantUsers`    | `/{record}/users`           |
| Profili   | `ManageTenantProfiles` | `/{record}/profiles`        |

Le pagine `Manage*` estendono `XotBaseManageRelatedRecords` (mai la classe Filament
diretta) e dichiarano `$relationship` (`users`, `profiles`, entrambe `BelongsToMany`
su `BaseTenant`). Header actions: `CreateAction` + `AttachAction`; detach è aggiunto
automaticamente da `HasXotTable` quando la relazione è `BelongsToMany`.

Posizione: `SubNavigationPosition::Top` (coerente con `SurveyPdfResource`).

Le etichette arrivano da `lang/{it,en}/manage_tenant_users.php` e
`manage_tenant_profiles.php` (chiave `navigation.label`), mai da `->label()`.

## Relation manager delegati al progetto

```php
// TenantResource
public static function getRelations(): array
{
    $tenantResource = XotData::make()->getTenantResourceClass(); // es. Quaeris\...\CustomerResource
    return $tenantResource::getRelations();                       // es. [SurveyPdfsRelationManager::class]
}
```

`XotData::getTenantResourceClass()` deriva la resource dal `tenant_class` configurato
(`Modules\Quaeris\Models\Customer` → `Modules\Quaeris\Filament\Resources\CustomerResource`).
Se la classe non esiste o è la `TenantResource` stessa, nessun relation manager extra.

Così un progetto aggiunge relazioni di dominio alla scheda tenant **solo** toccando la
propria `CustomerResource::getRelations()`, senza fork del modulo User.

## Modello

`BaseTenant::profiles()` è stata aggiunta accanto a `users()`/`members()`: risolve la
pivot via `belongsToManyX()` (`guessPivot` → `CustomerProfile` nel progetto Quaeris,
specchio di `Profile::customers()`).

## Regole

- Nuove sezioni del tenant → nuova pagina `Manage<Tenant><Relazione>` + voce in
  `getRecordSubNavigation()` + route in `getPages()` + file lang `manage_tenant_<relazione>.php`.
- Relazioni di dominio (specifiche del progetto) → relation manager nella resource del
  tenant concreto, **non** in `TenantResource`.
- Non duplicare la stessa relazione come pagina sub-nav *e* come relation manager.

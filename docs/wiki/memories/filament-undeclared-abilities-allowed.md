---
title: "Filament consente le abilità che la policy non dichiara"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "filament policy abilita non dichiarata consentita restore forceDelete softdeletes DeniesRestoreAndForceDelete DeniesUndeclaredFilamentAbilities fail closed"
---

# Filament consente le abilità che la policy non dichiara

## Cosa succede

Quando la policy di un modello **non ha il metodo** di un'abilità, Filament la considera consentita, e la decisione non passa nemmeno da `before()`. Con `SoftDeletes`, quindi, chi vedeva la risorsa poteva ripristinare o eliminare per sempre un record cestinato.

## Evidenza

A dicembre 2026 `PoliciesFailClosedGuardTest` (modulo User) ha trovato 28 policy dei moduli di dominio senza `restore` e `forceDelete`. 13 di quei modelli usano `SoftDeletes`, tra cui FIR, registri e movimenti di magazzino.

## Soluzione adottata

- `Xot\Models\Policies\Concerns\DeniesUndeclaredFilamentAbilities` nega le abilità di massa, il riordino e le relazioni.
- **Non può** coprire `restore` e `forceDelete`: le policy li ridefiniscono con il modello tipizzato (`restore(UserContract $user, Area $area)`), e una firma con `Model $record` nella base le renderebbe incompatibili.
- Per questo c'è `Concerns\DeniesRestoreAndForceDelete` (laraxot/module_xot_fila5#160), da usare **nella policy concreta** che non concede queste abilità. Il super-admin passa comunque da `XotBasePolicy::before()`.
- Una policy che le concede le dichiara con il modello tipizzato e un permesso, e il permesso va creato dal seeder del modulo.

## Controllo

`laravel/Modules/User/tests/Unit/Policies/PoliciesFailClosedGuardTest.php` verifica che ogni policy concreta dei moduli attivi dichiari tutte le abilità di Filament.

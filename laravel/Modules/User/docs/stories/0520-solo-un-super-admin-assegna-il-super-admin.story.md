---
updated: 2026-12-16
title: "Solo un super-admin assegna, crea o rinomina il ruolo super-admin"
type: story
status: review
date: 2026-12-16
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
related:
  - issue-104-vie-di-creazione-permessi-chiuse.story.md
qmd: "escalation super-admin ruoli caselle UserForm negate-super-admin"
---

# Solo un super-admin assegna il super-admin

## Context and Problem Statement

La regola esiste (`Role::mayAssignSuperAdmin`) ed era applicata ad `AttachRoleAction` e `SingleRoleSelect`,
non alle caselle "roles" di `UserForm`: `admin` e `user::admin` potevano spuntare `super-admin` su chiunque,
se stessi compresi. `user::admin` poteva anche rinominare un ruolo in `super-admin` (bypass di modulo su
`RolePolicy`). `negate-super-admin`, assegnabile da tutti, si trasforma in `super-admin` con
`toggleSuperAdmin()`. Come si chiudono tutte le vie senza togliere agli amministratori utenti la gestione
degli altri ruoli?

## Decision Drivers

- Privilegio minimo (gara art. 6 e 8.1).
- Una regola in un punto, non una per schermata.
- Seeder, console e `toggleSuperAdmin()` devono continuare a funzionare.

## Considered Options

- Togliere a `user::admin` il bypass su `RolePolicy`: toglie anche assegnazione e modifica dei ruoli ordinari.
- Listener sul model: quello di spatie su `deleting` stacca utenti e permessi prima.
- Guardia in `Role::save()`/`delete()` e filtro comune sulle caselle.

## Decision Outcome

Chosen option: "guardia in `Role::save()`/`delete()` e filtro comune", because vale per ogni schermata e non
cambia nulla sugli altri ruoli.

- `Role::SUPER_ADMIN_NAMES`: `super-admin` e `negate-super-admin` valgono uguale.
- `UserForm`: caselle ruoli filtrate con `Role::restrictAssignableBy` (opzioni, validazione, distacco).
- `BaseUserPolicy`: un amministratore non modifica ne' cancella chi ha il super-admin spento.
- `RolePolicy` e `RolesRelationManager`: `user::admin` non apre, modifica, cancella o stacca il ruolo super-admin,
  nemmeno col distacco di gruppo, che in Filament non interroga la policy senza controllo per record.

### Consequences

- Good, because le tre vie di autopromozione sono chiuse.
- Bad, because `negate-super-admin` non e' piu' assegnabile da `admin`/`user::admin`.
- Neutral, because chi oggi ha `super-admin` o `negate-super-admin` li conserva: vanno censiti.
  `php artisan quaeris:censimento-bypass` elenca `super-admin` e i `{modulo}::admin`, non
  `negate-super-admin`, che va cercato a parte.

### Confirmation

Prova senza database (caselle ruoli, salvataggio, cancellazione, distacco, policy utente): 20 controlli verdi,
rossi prima del fix quelli sulle vie di autopromozione. PHPStan livello 10 e Pint sui file toccati. Pest (`RoleAssignableByTest`) aggiornato e non
eseguito: l'ambiente di test punta a database veri.

## Acceptance Criteria

- [x] `admin` e `user::admin` non assegnano `super-admin` ne' `negate-super-admin` dalle caselle.
- [x] Nessun non super-admin crea, rinomina o cancella quei due ruoli.
- [x] `user::admin` non stacca quei ruoli da un utente.
- [ ] Censimento in produzione di chi li ha.

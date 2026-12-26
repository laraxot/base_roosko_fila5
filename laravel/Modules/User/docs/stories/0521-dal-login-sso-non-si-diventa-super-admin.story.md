---
updated: 2026-12-17
title: "Dal login SSO non si diventa super-admin"
type: story
status: review
date: 2026-12-16
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
related:
  - 0520-solo-un-super-admin-assegna-il-super-admin.story.md
  - issue-104-vie-di-creazione-permessi-chiuse.story.md
qmd: "SSO role_mapping super-admin SocialiteUser legame identita user::admin escalation"
---

# Dal login SSO non si diventa super-admin

## Context and Problem Statement

Le policy di `SsoProvider` e `SocialiteUser` lasciano passare `user::admin` (#104). Restavano due vie per
diventare super-admin: scrivere `super-admin` in `role_mapping`, che il login assegnava senza filtri, e riscrivere
`user_id` di un legame identita'-account per entrare come un super-admin. Come chiuderle senza togliere a
`user::admin` la configurazione dei provider?

## Decision Drivers

- Il super-admin lo assegna solo un super-admin (#104).
- La gestione dei provider a `user::admin` e' una scelta gia' presa, con un test che la fissa.
- Il confronto dei nomi ruolo lo fa il database, senza distinguere maiuscole e accenti.

## Considered Options

- Riservare i provider al super-admin: ribalta la scelta sulla gestione dei provider.
- Guardia al salvataggio di `role_mapping`: va rifatta la normalizzazione dei nomi, e non copre righe gia' scritte.
- Filtro nel punto in cui il login legge i ruoli da assegnare.

## Decision Outcome

Chosen option: "filtro al login", because e' un punto solo, vale per le righe gia' presenti e usa la stessa
query del confronto sui nomi.

- `SetDefaultRolesBySocialiteUserAction::existingRoles()`: passa da `Role::restrictAssignableBy(..., null)`, e
  anche l'ultimo ripiego usa quella porta. `super-admin` e `negate-super-admin` non escono mai dal login.
- `SocialiteUserPolicy::before()`: `create` e `update` del solo super-admin; vedere e scollegare restano.

### Consequences

- Good, because la mappa dei ruoli e il claim dell'IdP non possono piu' creare un super-admin.
- Bad, because un super-admin non puo' piu' provvedere super-admin dalla mappa: li assegna a mano.
- Neutral, because chi ha gia' il ruolo lo conserva, e le righe di `sso_providers` e `socialite_users` vanno
  controllate in produzione.

### Confirmation

Prova senza database: SQL di `existingRoles` con l'esclusione dei due nomi; `create` e `update` del legame negati
a `user::admin`, consentiti al super-admin. PHPStan livello 10 e Pint. Pest `SsoProviderPolicyTest` scritto e non
eseguito.

## Acceptance Criteria

- [x] Nessuna mappa o claim SSO assegna `super-admin` o `negate-super-admin`.
- [x] `user::admin` non crea ne' riscrive un legame identita'-account.
- [ ] Controllo in produzione delle righe di `sso_providers` e `socialite_users` esistenti.

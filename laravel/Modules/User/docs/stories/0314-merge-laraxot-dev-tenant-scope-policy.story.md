---
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano"
status: in-progress
date: 2026-12-02
module: User
epic: quality/git-merge
related:
  - ../../../Xot/docs/stories/0091-merge-conflict-markers-committed-bonifica.story.md
  - ../../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md
qmd: "merge laraxot dev user policy tenant scope inSameTenantScope tenantKeys migrazione app_authentication static closure mfa test conflitti"
---

# Merge laraxot/dev in User: scope tenant della policy, migrazione MFA e test unificati a mano

## Context and Problem Statement

Il sync `merge_remote_repo_2.sh laraxot` del 2026-12-02 ha lasciato aperto il merge
`laraxot/dev` (ee894c3e9) su `dev` (2c393d305) nel repo User: 7 file in conflitto.
Entrambi i lati avevano implementato **la stessa correzione di sicurezza**
(module_quaeris_fila5#110: un admin legato a un gestore agisce solo sugli utenti dei propri
gestori) in modo indipendente, con nomi e query diversi. Quale versione e' corretta, e cosa
di ciascun lato va conservato?

## Decision Drivers

- Sicurezza: la policy deve dare la stessa risposta in ogni pannello e non deve fallire in SQL.
- Nessuna regressione di boot/migrazione (dati sacri: solo migrazioni additive e idempotenti).
- Gate: PHPStan livello max senza ignore/cast, Pest verde.
- Forward-only: niente `--ours/--theirs`, decisione per file motivata.

## Considered Options

- Tenere in blocco un lato (vietato: ogni lato ha un difetto reale).
- Unione semantica file per file (scelta).

## Decision Outcome

Chosen: **unione semantica file per file**:

| File | Decisione | Motivo verificato |
|---|---|---|
| `app/Models/Policies/BaseUserPolicy.php` | implementazione upstream (`inSameTenantScope`, `tenantKeys` con `getQualifiedKeyName()` + `withoutGlobalScopes()`) + `@see` a questa story | il lato locale usava `getKeyName()` non qualificato: nel `pluck` su BelongsToMany con pivot dotata di `id` la colonna e' ambigua; senza `withoutGlobalScopes()` la risposta dipende dal tenant del pannello corrente. Nessun chiamante esterno di `inTenantScope` (rg). |
| `tests/Unit/Policies/UserPolicyTenantScopeTest.php` | intestazione/issue upstream + chiave mappa con `SafeStringCastAction` (locale) | `(int)` su `mixed` di `getAuthIdentifier()` e' un cast a vuoto; docblock `hasRole` allineato a `UserContract::hasRole`. |
| `database/migrations/2026_12_01_000001_add_filament_app_authentication_to_users_table.php` | lato locale | upstream usa `static function` ma chiama `$this->hasColumn()` → fatal "Using $this when not in object context"; senza `$model_class` esplicito `XotBaseMigration::getModelClass()` non deriva il modello da un nome `add_..._to_users_table`. |
| `tests/Unit/MultiFactorAuthenticationContractTest.php` | lato locale | usa `app(Panel::class)`: serve `uses(TestCase::class)` (`tests/Pest.php` non lega TestCase); docblock `hasRole` piu' preciso. |
| `.gitignore`, `docs/README.md`, `docs/digests/overflow-history.md` | vedi sezione Esito | documentazione/config, dopo il codice. |

### Consequences

- Good, because la policy resta corretta in multi-pannello e la migrazione gira.
- Bad, because il metodo protetto locale `inTenantScope` sparisce: eventuali override futuri usano `inSameTenantScope`.

### Confirmation

`php -l`, PHPStan `Modules/User`, Pest `Modules/User/tests` (host di sviluppo, non 10.100.200.15).

## Acceptance Criteria

- [ ] Nessun marker nei file User; `git diff --name-only --diff-filter=U` vuoto.
- [ ] PHPStan `Modules/User` 0 errori.
- [ ] Pest `tests/Unit/Policies/UserPolicyTenantScopeTest.php` e `MultiFactorAuthenticationContractTest.php` verdi.
- [ ] Sprint key `User/merge-laraxot-dev-tenant-scope-policy` aggiornata in `docs/sprint-status.yaml`

## Esito

PHPStan `Modules/Notify Modules/User Modules/Xot`: **0 errori** (2026-12-02). Pest: `UserPolicyTenantScopeTest` 7 passed; `MultiFactorAuthenticationContractTest` non eseguibile qui (TestDatabaseGuard rifiuta `.env.testing` → 10.100.200.53). Trovato e corretto anche `app/Models/BaseUser.php`: merge "pulito" con `use` MFA duplicati → fatal al boot. Merge User: 0 unmerged, **non ancora committato**.

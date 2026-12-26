---
title: "Issue #110 — Disattivazione account da parte del gestore"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/110"
status: "done"
date: 2026-12-11
---

# Story — Disattivazione account (REQ-01)

## Contesto

Checklist 1.1/1.4 del capitolato: un gestore disattiva una persona che se ne è andata e
quella persona non deve più entrare. Misurata il 2026-12-01, la guardia `canAccessPanel()`
non leggeva `is_active` (solo PHPDoc, fillable, default e cast). Due residui di un altro
progetto vivevano nella stessa guardia: il pannello `restaurant::admin` in
`canAccessPanel()` e il ruolo omonimo in `BaseUserPolicy::ADMIN_ROLES`.

## Decisione

- `is_active = false|0|'0'` nega l'accesso a ogni pannello; `null`/attributo assente vale
  attivo (colonna non sempre castata; una query con `select` parziale non è un utente
  sospeso). Ai tre confronti, non `!== true` (provata e rimessa il 2026-12-03).
- La password scaduta NON è un rifiuto: obbliga al cambio via `PasswordExpiryMiddleware`
  (durata 60 giorni, `PasswordData:29`).
- Un amministratore legato a gestori agisce solo sugli utenti dei propri gestori
  (`inSameTenantScope`); senza gestori resta amministratore di piattaforma. `restore`
  solo super-admin; la riattivazione del gestore passa dal toggle `is_active` in update
  tenant-scoped.
- Ogni cambio di stato va in audit; la disattivazione revoca token Passport e cookie
  "ricordami" (`RevokeUserAccessAction`); le sessioni aperte cadono alla richiesta
  successiva via `BuildActiveUserProviderAction`.

## Implementazione

Verifica puntuale 2026-12-11 sul codice (modulo User):

- `BaseUser::canAccessPanel()` nega `false|0|'0'` su `is_active` (`BaseUser.php:345-352`);
  ramo `restaurant::admin` assente (grep vuoto) e test dedicato in
  `SecurityCriticalPathsTest` («user panel access has no foreign restaurant panel bypass»).
- `BaseUser::findForPassport()` esclude gli inattivi (`BaseUser.php:443-447`); il provider
  utenti esclude inattivi e cancellati (`BuildActiveUserProviderAction`).
- Hook `booted()` (`BaseUser.php:301-319`): su `wasChanged('is_active')` chiama
  `LogUserActivationChangeAction` (evento `activated`/`deactivated`, solo lo stato nuovo)
  e, se disattivato, `RevokeUserAccessAction`.
- `BaseUserPolicy::ADMIN_ROLES = ['admin', 'user::admin']` (`BaseUserPolicy.php:24`);
  `inSameTenantScope()` a `:174`, applicato in view/update/delete; `restore` solo
  `super-admin`; toggle `is_active` nel form utente (`UserForm.php:104`).
- Scadenza password: `PasswordData.php:29` (`expires_in = 60`), middleware registrato in
  `XotBasePanelProvider.php:153`; prova in `PasswordExpiryFlowTest` (Unit).
- Test esistenti: `LoginUserActiveGuardTest`, `PasswordExpiryFlowTest`,
  `ProviderAwareAllowlistContractTest`, `UserPolicyTenantScopeTest`,
  `SecurityCriticalPathsTest`.
- Gap chiusi in questo batch: (a) docblock con esempi del progetto ristorante
  neutralizzati in `Models/Scopes/TenantScope.php` e nel duplicato deprecato
  `Support/AuthenticatedTenantKey.php` (checklist #110, ultimo punto; nessun nome di
  pannello/ruolo in logica di guardia); (b) nuovo test
  `tests/Unit/Models/UserActivationAuditTest.php` sul hook di audit/ revoca, con lo stesso
  pattern auto-guardato di `LogRegistrationActionTest`.

## Verifica

- `php -l` sui file toccati (eseguito in questo batch).
- I test Pest NON sono stati eseguiti qui (regola di batch): vanno lanciati in centrale con
  il comando del modulo (`vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests`).
  `LoginUserActiveGuardTest`, `PasswordExpiryFlowTest` e `ProviderAwareAllowlistContractTest`
  risultavano già verdi in centrale; il nuovo `UserActivationAuditTest` va confermato lì.
- La pubblicazione del codice User in `laraxot/module_quaeris_fila5` è compito
  dell'integrazione centrale (nessun git in questo batch).

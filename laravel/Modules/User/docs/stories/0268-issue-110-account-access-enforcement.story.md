---
updated: 2026-12-16
title: "Issue #110 — enforcement accesso account"
type: story
bmad_phase: build
status: review
issue: https://github.com/laraxot/module_quaeris_fila5/issues/110
---

# Issue #110 — enforcement accesso account

## Scope

Nel modulo User, `BaseUser::canAccessPanel()` rifiuta l'accesso a un account
disattivato (`is_active = false`) prima della verifica del pannello. Una data
`password_expires_at` già scaduta continua a rifiutare l'accesso; la durata
della validità della password non viene decisa da questa issue e resta una
decisione di policy da formalizzare.

`BaseUserPolicy` mantiene come ruoli amministrativi del modello solo `admin` e
`user::admin`. Il riferimento stale `restaurant::admin` è stato rimosso dai
test User; non è una responsabilità del core User.

## Verifica

- Test mirati in `tests/Unit/SecurityCriticalPathsTest.php` coprono account
  disattivato e password scaduta.
- I test di policy verificano che i ruoli non amministrativi non possano
  amministrare altri utenti.

## Blocco residuo

Non è stata inventata una durata per la scadenza password. Serve una decisione
del titolare del requisito prima di cambiare `PasswordData` o i flussi che
valorizzano `password_expires_at`.

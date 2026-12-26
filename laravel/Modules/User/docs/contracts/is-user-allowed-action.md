---
title: "Contratto — IsUserAllowedAction"
type: contract
action: "Modules\\User\\Actions\\Socialite\\IsUserAllowedAction"
module: User
status: accepted
updated: 2026-12-16
qmd: "IsUserAllowedAction allowlist domini login socialite email dominio ammesso"
---

# IsUserAllowedAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/IsUserAllowedAction.php`.
Primo cancello del ritorno OAuth: chiamata da `ProcessCallbackAction.php:36` (e dal controller `Http/Controllers/Socialite/ProcessCallbackController.php:50`)
prima di cercare o creare qualunque utente. Legge la lista da [GetDomainAllowListAction](get-domain-allow-list-action.md) (`config('socialite.domain_allowlist')`).
Punto di autorizzazione: decide quali account del provider possono entrare.

## Input

- `Laravel\Socialite\Contracts\User $user`: l'utente restituito dal provider; serve solo `getEmail()`.

## Output

- `bool`: `true` se l'accesso è consentito, `false` se il dominio dell'email non è in lista.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-ALLOWED-INV-1 | Con allowlist mai configurata ritorna `true` (filtro spento, contratto modulo condiviso), salvo `socialite.require_domain_allowlist=true` che la rende fail-closed; allowlist scritta ma senza domini validi/attivi (whitelist tutta disattivata o voci illeggibili) ritorna `false` sempre; email nulla/malformata ritorna sempre `false` (#121, quarto giro). | `SsoProviderAdversarialTest` |
| SOCIALITE-ALLOWED-INV-2 | Con allowlist non vuota vale solo il dominio dopo l'ultima `@`, in minuscolo, uguale a una voce della lista; nessun altro valore dell'email conta (righe 38-44). | — (non dimostrato) |
| SOCIALITE-ALLOWED-INV-3 | Email nulla/malformata (niente `@`, parte locale/dominio vuoti, spazi) ritorna `false`, mai eccezione e mai match con una voce di allowlist uguale all'intera stringa. | `ISSUE-121-SSO-TABLE-9` |

Il test esistente (`tests/Unit/Actions/IsUserAllowedActionTest.php`, «returns true for allowed email domain») imposta `socialite.domain_allowlist = []`:
dimostra INV-1, non il ramo con una lista.

## Effetti collaterali

- Nessuno: sola lettura della configurazione (`GetDomainAllowListAction`). Non scrive, non emette eventi, non usa cache.
  L'evento `UserNotAllowed` lo emette il chiamante quando riceve `false`.

## Errori

- `Webmozart\Assert\InvalidArgumentException` con email nulla e allowlist non vuota (INV-3).

## Non fa

- Non verifica che il provider abbia dichiarato l'email verificata.
- Non controlla `socialite.registration`, ruoli o `deleted_at`: sono passi successivi di [ProcessCallbackAction](process-callback-action.md) e [LoginUserAction](login-user-action.md).
- Normalizza voci ed email con `SsoProvider::normalizeDomain()`/`emailDomain()` (trim, minuscolo, `@` iniziale, punto finale); voce `*` esplicita ammette ogni dominio, nessun wildcard di sottodominio.

## Limiti noti

- Limite noto: `config/socialite.php:11` ha `'domain_allowlist' => []` e `:14` ha `'registration' => true`. Con questi valori di serie **qualunque account** del provider
  configurato può accedere e, se nuovo, registrarsi. Eventuali override locali
  appartengono all'applicazione host e devono essere dichiarati nella sua
  configurazione; il modulo non assume un path o un prodotto specifico.
- Il confronto è esatto: `comune.example.it` non ammette `mail.comune.example.it`.

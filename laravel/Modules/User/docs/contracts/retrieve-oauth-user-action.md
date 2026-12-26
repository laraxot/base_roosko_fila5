---
title: "RetrieveOauthUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-12-16
action: "Modules\\User\\Actions\\Socialite\\RetrieveOauthUserAction"
qmd: "RetrieveOauthUserAction scambio codice OAuth socialite driver user InvalidStateException evento InvalidState"
---

# RetrieveOauthUserAction

Completa lo scambio OAuth con il provider e restituisce l'utente. Su `InvalidStateException` dispatcha `InvalidState` e ritorna `null`; su **qualunque altro fallimento** dello scambio (consenso negato, `code` scaduto, rete, token endpoint che rifiuta) ritorna `null` registrando solo provider e classe dell'eccezione — mai messaggio, `error_description`, `code` o token (ritorno SSO fail-safe, module_quaeris_fila5#122). Codice: `app/Actions/Socialite/RetrieveOauthUserAction.php`.

## Input

- `string $provider`.

## Output

- `?SocialiteUserContract`: utente del provider, oppure `null` in caso di stato OAuth non valido o di qualunque fallimento dello scambio.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-RETRIEVE-OAUTH-INV-1 | `InvalidStateException` produce evento `InvalidState` e `null`. Prova nel codice: `execute()`, `handleInvalidStateException()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:86,115`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-OAUTH-INV-2 | Ogni altra eccezione dello scambio torna `null` con log di sola classe (niente dati IdP/utente). Prova: `tests/Feature/Socialite/OauthCallbackFailSafeTest.php`. | — |

## Effetti collaterali

Chiamata di rete verso il provider (`Socialite::driver()->user()`). Evento `InvalidState` solo nel ramo di errore di stato.

## Errori

- Nessuna eccezione dello scambio si propaga: il chiamante rimanda al login generico. `ProviderNotConfigured` resta a monte (`ValidateProviderAction`), fuori da questa Action.

## Non fa

- Non decide chi entra: restituisce l'utente o `null`, la policy e' di `ProcessCallbackAction`.

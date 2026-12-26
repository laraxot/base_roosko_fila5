---
title: "Client OAuth e token Passport — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "oauth client token passport crea rigenera revoca contratto"
---

# Client OAuth e token Passport

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## CreateClientAction

`Modules\User\Actions\Passport\CreateClientAction`

Crea e salva un client OAuth2 Passport (`oauth_clients`). Codice: `app/Actions/Passport/CreateClientAction.php`.

### Input

- `string $name`, `string $redirect`: nome e URI di redirect del client; nessuna validazione nell'Action.
- `?UserContract $user = null`: proprietario; se assente `user_id` non viene valorizzato.
- `bool $personalAccess = false`, `bool $password = false`: flag del tipo di client, passati senza controlli incrociati.
- `?string $provider = null`: se assente vale `'users'`.

### Output

- `OauthClient`: il modello appena salvato, con `id` (UUID v4) e `secret` (40 caratteri casuali) in chiaro.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-CREATE-CLIENT-INV-1 | `id` è un UUID generato a ogni chiamata. Prova nel codice: `execute()`, `Str::uuid()`. Test esistente senza group: chiamata in `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:36`. | — (non dimostrato) |
| PASSPORT-CREATE-CLIENT-INV-2 | Il client nasce non revocato (`revoked = false`). Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |
| PASSPORT-CREATE-CLIENT-INV-3 | `provider` vale `'users'` quando l'argomento è `null`. Prova nel codice: `execute()`, `?? 'users'`. | — (non dimostrato) |

### Effetti collaterali

Ordine: costruzione del modello, assegnazioni, `save()` (un INSERT). Nessuna transazione esplicita, nessun evento dell'Action, nessuna coda, nessun servizio esterno. Gli eventi Eloquent del `save()` restano quelli del modello.

### Errori

- Nessuna eccezione propria. Gli errori del database si propagano.

### Non fa

- Non valida il formato di `redirect` né l'unicità del `name`.
- Non impedisce di impostare insieme `personalAccess` e `password`.
- Il `secret` è salvato così com'è (la classe non lo cifra né lo sottopone a hashing): da verificare se il modello `OauthClient` applica un cast.
- Duplica il corpo di `CreateGenericClientAction` (vedi il relativo contract): nessun codice condiviso.

## CreateGenericClientAction

`Modules\User\Actions\Passport\CreateGenericClientAction`

Crea e salva un client OAuth2 Passport con i flag di tipo passati dal chiamante. È la base usata da `CreatePasswordClientAction` e `CreatePersonalAccessClientAction`. Codice: `app/Actions/Passport/CreateGenericClientAction.php`.

### Input

- `string $name`, `string $redirect`.
- `bool $personalAccess`, `bool $password`: obbligatori, passati senza controlli.
- `?UserContract $user = null`, `?string $provider = null` (default `'users'`).

### Output

- `OauthClient`: modello salvato, con `id` UUID e `secret` di 40 caratteri in chiaro.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-GENERIC-CLIENT-INV-1 | `personal_access_client` e `password_client` riflettono esattamente i due argomenti. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:66`, `CreateSpecificClientActionsTest.php`. | — (non dimostrato) |
| PASSPORT-GENERIC-CLIENT-INV-2 | `id` UUID, `secret` 40 caratteri, `revoked = false`, `provider` default `'users'`. Prova nel codice: `execute()`. Test esistente senza group: nessuno sulle asserzioni specifiche. | — (non dimostrato) |

### Effetti collaterali

Un `save()` (INSERT) su `oauth_clients`. Nessuna transazione, evento, coda o servizio esterno.

### Errori

- Nessuna eccezione propria. Errori di database propagati.

### Non fa

- Non impedisce la combinazione `personalAccess = true` e `password = true`.
- Non valida `redirect`.

## CreatePasswordClientAction

`Modules\User\Actions\Passport\CreatePasswordClientAction`

Crea un client OAuth2 di tipo *password grant* delegando a `CreateGenericClientAction` con `password: true` e `personalAccess: false`. Codice: `app/Actions/Passport/CreatePasswordClientAction.php`.

### Input

- `string $name`, `string $redirect`, `?UserContract $user = null`, `?string $provider = null`.

### Output

- `OauthClient`: il valore restituito da `CreateGenericClientAction::execute()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-PWD-CLIENT-INV-1 | Il client restituito ha `password_client = true` e `personal_access_client = false`. Prova nel codice: `execute()`, argomenti fissi. Test esistente senza group: `tests/Unit/Actions/Passport/CreateSpecificClientActionsTest.php:29`. | — (non dimostrato) |
| PASSPORT-PWD-CLIENT-INV-2 | Nessun comportamento proprio: tutto il resto è delegato. Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |

### Effetti collaterali

Quelli di `CreateGenericClientAction`: un INSERT su `oauth_clients`. Nessuna transazione o evento propri.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non risolve l'istanza tramite iniezione nel costruttore: usa `app(...)` a ogni chiamata.

## CreatePersonalAccessClientAction

`Modules\User\Actions\Passport\CreatePersonalAccessClientAction`

Crea un client OAuth2 di tipo *personal access* delegando a `CreateGenericClientAction` con `personalAccess: true` e `password: false`. Codice: `app/Actions/Passport/CreatePersonalAccessClientAction.php`.

### Input

- `string $name`, `string $redirect`, `?UserContract $user = null`, `?string $provider = null`.

### Output

- `OauthClient`: il valore restituito da `CreateGenericClientAction::execute()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-PAT-CLIENT-INV-1 | Il client restituito ha `personal_access_client = true` e `password_client = false`. Prova nel codice: `execute()`, argomenti fissi. Test esistente senza group: `tests/Unit/Actions/Passport/CreateSpecificClientActionsTest.php:45`. | — (non dimostrato) |

### Effetti collaterali

Quelli di `CreateGenericClientAction`: un INSERT su `oauth_clients`.

### Errori

- Nessuna eccezione propria.

### Non fa

- Il docblock della classe cita ancora `CreateClientAction` e `app(CreateClientAction::class)`: è un residuo di copia; il codice invoca `CreateGenericClientAction`.

## RegenerateClientSecretAction

`Modules\User\Actions\Passport\RegenerateClientSecretAction`

Sostituisce il `secret` di un client OAuth2 con uno nuovo casuale e lo restituisce in chiaro. Codice: `app/Actions/Passport/RegenerateClientSecretAction.php`.

### Input

- `OauthClient|string $client`: istanza, oppure id da cercare con `findOrFail`.

### Output

- `string`: il nuovo secret di 40 caratteri, in chiaro. È l'unico punto in cui il valore è disponibile.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REGEN-SECRET-INV-1 | Il secret precedente è sovrascritto: dopo il `save()` non è più valido. Prova nel codice: `execute()`, assegnazione e `save()`. Test esistente senza group: riferimento in `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:107` (verifica asserzioni non eseguita). | — (non dimostrato) |
| PASSPORT-REGEN-SECRET-INV-2 | Un id inesistente produce `ModelNotFoundException`. Prova nel codice: `findOrFail`. | — (non dimostrato) |

### Effetti collaterali

Un `save()` sul client. Nessuna revoca di token esistenti, nessun evento, nessuna coda.

### Errori

- `ModelNotFoundException` se la stringa non corrisponde a nessun client.

### Non fa

- Non revoca i token già emessi con il vecchio secret.
- Non cifra né hasha il secret: viene salvato in chiaro, come in `CreateClientAction`.

## RevokeClientAction

`Modules\User\Actions\Passport\RevokeClientAction`

Marca un client OAuth2 come revocato e, se richiesto, revoca in blocco i suoi access token. Codice: `app/Actions/Passport/RevokeClientAction.php`.

### Input

- `OauthClient|string $client`: istanza o id.
- `bool $revokeTokens`: se `true` revoca anche i token del client.

### Output

- `bool`: `true` se il client è stato trovato e marcato; `false` se non esiste (nessuna eccezione).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-CLIENT-INV-1 | Con id inesistente ritorna `false` senza scritture. Prova nel codice: `execute()`, controllo `instanceof`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:282`. | — (non dimostrato) |
| PASSPORT-REVOKE-CLIENT-INV-2 | Con `$revokeTokens = true` i token non revocati del client sono revocati prima del client. Prova nel codice: `execute()`, primo blocco. Test esistente senza group: nessuno sull'ordine. | — (non dimostrato) |
| PASSPORT-REVOKE-CLIENT-INV-3 | Il client finisce con `revoked = true`. Prova nel codice: `execute()`, `save()`. Test esistente senza group: stesso file (riferimento). | — (non dimostrato) |

### Effetti collaterali

Ordine: (opzionale) UPDATE in blocco su `oauth_tokens` filtrata per `client_id`; poi `save()` del client. Nessuna transazione: se il `save()` fallisce, i token restano già revocati. Nessun evento, nessuna coda.

### Errori

- Nessuna eccezione propria. Errori di database propagati.

### Non fa

- Non revoca i refresh token dei token del client.
- Le istanze `app(OauthClient::class)` e `app(OauthToken::class)` sono risolte nel corpo del metodo, non iniettate.

## RevokeTokenAction

`Modules\User\Actions\Passport\RevokeTokenAction`

Revoca un access token Passport e, se presente, il suo refresh token. Codice: `app/Actions/Passport/RevokeTokenAction.php`.

### Input

- `OauthToken|string $token`: istanza o id.

### Output

- `bool`: `true` se il token è stato trovato; `false` se l'id non esiste.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-TOKEN-INV-1 | L'access token è revocato tramite `OauthToken::revoke()`. Prova nel codice: `execute()`. Test esistente senza group: riferimento in `tests/Unit/Actions/AdditionalActionsTest.php:76-79` (solo istanziazione). | — (non dimostrato) |
| PASSPORT-REVOKE-TOKEN-INV-2 | Se la relazione `refreshToken` esiste, anche il refresh token è revocato tramite `revoke()`. Prova nel codice: `execute()`, ramo `if ($token->refreshToken)`. | — (non dimostrato) |
| PASSPORT-REVOKE-TOKEN-INV-3 | Id inesistente: `false`, nessuna scrittura. Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Ordine: `revoke()` sull'access token, poi `revoke()` sul refresh token se presente. Due scritture separate, senza transazione: se la seconda fallisce, la prima resta.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non revoca altri token dell'utente o del client.
- Il comportamento interno di `OauthToken::revoke()` e `OauthRefreshToken::revoke()` non è stato riletto in questo contract: da verificare nei modelli.

## RevokeRefreshTokenAction

`Modules\User\Actions\Passport\RevokeRefreshTokenAction`

Revoca un singolo refresh token Passport. Codice: `app/Actions/Passport/RevokeRefreshTokenAction.php`.

### Input

- `OauthRefreshToken|string $token`: istanza o id.

### Output

- `bool`: `true` se trovato e marcato; `false` se l'id non esiste.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-REFRESH-INV-1 | Il token trovato finisce con `revoked = true` tramite `save()`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:163`. | — (non dimostrato) |
| PASSPORT-REVOKE-REFRESH-INV-2 | Id inesistente: `false`, nessuna scrittura. Prova nel codice: `execute()`, controllo `instanceof`. | — (non dimostrato) |

### Effetti collaterali

Un `save()` su `oauth_refresh_tokens`. Nessuna transazione, evento o coda.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non tocca l'access token collegato.
- Su un token già revocato esegue comunque un `save()` e ritorna `true`.

## RevokeAllUserTokensAction

`Modules\User\Actions\Passport\RevokeAllUserTokensAction`

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Passport/RevokeAllUserTokensAction.php`.
Revoca in blocco gli access token Passport ancora attivi di un utente. Chiamanti: l'azione di massa `revoke_all_for_user` della risorsa Filament
`Filament/Clusters/Passport/Resources/OauthAccessTokenResource.php` (righe 144 e 292), per ogni `user_id` dei token selezionati. È un'operazione di amministrazione:
chiude accessi API già concessi. Non è quella usata dalla cancellazione dell'account (quella è [RevokeUserAccessAction](oauth-client-e-token.md)).

### Input

- `UserContract|string $user`: l'istanza (usa `->id`) oppure l'id utente come stringa (`Modules\Xot\Contracts\UserContract`).

### Output

- `int`: numero di token che erano attivi e sono stati revocati; `0` se non ce n'erano.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-ALL-INV-1 | Revoca solo i token dell'utente indicato e solo quelli non già revocati: i token di altri utenti restano attivi, quelli già revocati non sono contati (righe 33-35). | `PASSPORT-REVOKE-ALL-INV-1` |
| PASSPORT-REVOKE-ALL-INV-2 | Il valore di ritorno è il numero di righe aggiornate; senza token attivi è `0` (riga 35). | `PASSPORT-REVOKE-ALL-INV-2` |

Test: `tests/Feature/Actions/Passport/RevokeAllUserTokensActionTest.php` («revokes tokens for specific user only» e «does not revoke already revoked tokens» per INV-1; «returns count of revoked tokens» e «handles user with no tokens» per INV-2),
con database di test (connessione `user`, tabelle `oauth_access_tokens` e `oauth_clients`). Esiste una copia in `tests/Feature/Actions/RevokeAllUserTokensActionTest.php` (stessi casi, nessun group).

### Effetti collaterali

- Una sola `UPDATE oauth_access_tokens SET revoked = 1 WHERE user_id = ? AND revoked = 0` sulla connessione `user` (`OauthToken::where(...)->update(...)`, modello `app/Models/OauthToken.php`).
- Aggiornamento in massa: non passa dagli eventi Eloquent dei singoli modelli. Nessuna transazione, nessun evento, nessuna coda, nessuna notifica.

### Errori

- Nessuna eccezione propria. Errori del database risalgono al chiamante.

### Non fa

- Non revoca i refresh token (`oauth_refresh_tokens`): un refresh token valido può emettere un nuovo access token. [RevokeUserAccessAction](oauth-client-e-token.md) li revoca.
- Non ruota il remember token né invalida le sessioni web.
- Non cancella i token e non controlla chi la invoca: l'autorizzazione è del chiamante (la risorsa Filament).
- Non verifica che l'utente esista.

### Limiti noti

- Limite noto: con un `user_id` letto dalla selezione di record in `OauthAccessTokenResource`, il chiamante converte in stringa (righe 144, 292); l'Action non valida il valore (una stringa vuota non corrisponde a nessun token e ritorna `0`).
- Limite noto: l'accesso API di chi ha un refresh token non si chiude con questa Action sola.

## RevokeUserAccessAction

`Modules\User\Actions\Auth\RevokeUserAccessAction`

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché esiste: [ADR 0004](../adr/0004-deleted-accounts-are-filtered-by-auth-provider.md).
Sorgente: `app/Actions/Auth/RevokeUserAccessAction.php`. Unico chiamante nel repo: `Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php:85`, dentro la
transazione di cancellazione dell'account. Chiude gli accessi già concessi: token Passport, refresh token, cookie «ricordami».

### Input

- `Modules\User\Models\BaseUser $user`: l'utente (già salvato) di cui chiudere gli accessi.

### Output

- `int`: numero di **access token** revocati ora (i refresh token non sono contati).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-REVOKE-INV-1 | Tutti gli access token non revocati dell'utente passano a `revoked = true`, i suoi refresh token pure, e i token di altri utenti restano intatti; il ritorno è il numero di access token revocati (righe 34-51). | `USER-REVOKE-INV-1` |
| USER-REVOKE-INV-2 | Se l'utente ha un remember token, questo è **ruotato** (nuova stringa casuale di 60 caratteri, scritta solo su quella colonna senza `save()`: un save annidato nell'evento `updated` della disattivazione rilanciava la revoca all'infinito), non azzerato: il vecchio cookie «ricordami» non vale più. | `USER-REVOKE-INV-2` |
| USER-REVOKE-INV-3 | Un utente senza remember token (stringa vuota) non viene salvato né modificato (riga 55). | `USER-REVOKE-INV-3` |
| USER-REVOKE-INV-4 | I refresh token sono revocati per **tutti** i token dell'utente, anche per quelli già revocati: un refresh token valido rigenererebbe l'accesso (righe 42-45, sottoquery su `oauth_access_tokens`). | — (non dimostrato) |

I test (`tests/Feature/Auth/DeletedAccountAccessTest.php`) creano righe in `oauth_access_tokens` e `oauth_refresh_tokens` e richiedono un database di test migrato.

### Effetti collaterali

In quest'ordine:

1. `SELECT id FROM oauth_access_tokens WHERE user_id = ? AND revoked = 0` (elenco in memoria).
2. `UPDATE oauth_refresh_tokens SET revoked = 1` per tutti i refresh token non revocati dei token dell'utente (una sola query con sottoquery).
3. `UPDATE oauth_access_tokens SET revoked = 1` per gli id letti al punto 1 (solo se l'elenco non è vuoto).
4. `users.remember_token` ruotato con `save()` sul modello passato (solo se non vuoto): scattano gli eventi Eloquent del modello utente.

Nessuna transazione propria (la apre il chiamante), nessuna coda, nessuna email, nessuna chiamata esterna.

### Errori

- Nessuna eccezione propria. Errori del database (connessione `user`, tabelle Passport assenti) risalgono al chiamante e, in `DeleteAccountAction`, annullano la transazione.

### Non fa

- Non cancella l'utente né imposta `deleted_at`: lo fa il chiamante (`DeleteAccountAction`, modulo Gdpr).
- Non chiude le sessioni web su altri dispositivi: cadono alla richiesta successiva perché [BuildActiveUserProviderAction](build-active-user-provider-action.md) non trova più l'utente.
- Non revoca i client OAuth dell'utente né altri token (Sanctum, personal access token fuori da `oauth_access_tokens`).
- Non controlla i permessi di chi la invoca.

### Limiti noti

- Limite noto: il tipo del parametro è la classe interna `BaseUser`, non `UserContract`. Un modello utente di progetto che non estende `BaseUser` non può usarla.
- Esiste [RevokeAllUserTokensAction](oauth-client-e-token.md) (solo access token, senza refresh né remember token): non è un sostituto di questa.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RevokeUserAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

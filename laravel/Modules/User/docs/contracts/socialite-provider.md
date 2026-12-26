---
title: "Provider Socialite — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "socialite provider pulsanti scope redirect attributi utente contratto"
---

# Provider Socialite

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## GetProviderButtonsAction

`Modules\User\Actions\Socialite\GetProviderButtonsAction`

Dovrebbe restituire i pulsanti di login per i provider. Oggi restituisce sempre una lista vuota. Codice: `app/Actions/Socialite/GetProviderButtonsAction.php`.

### Input

- Nessuno.

### Output

- `array<int, never>`: sempre `[]`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-BUTTONS-INV-1 | Il risultato è sempre vuoto. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:114`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Non genera pulsanti: è un segnaposto. Nessun chiamante in produzione nel perimetro cercato.

## GetProviderRedirectUriAction

`Modules\User\Actions\Socialite\GetProviderRedirectUriAction`

Restituisce l'URI di callback da registrare presso il provider, costruito nella lingua predefinita e non in quella della pagina. Codice: `app/Actions/Socialite/GetProviderRedirectUriAction.php`.

### Input

- `string $provider`.

### Output

- `string`: URL assoluto della rotta `oauth.callback` con il provider.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REDIRECT-URI-INV-1 | L'URI è generato con la lingua predefinita di `LaravelLocalization`. Prova nel codice: `execute()`, `setLocale`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:86-87`. | — (non dimostrato) |
| SOCIALITE-REDIRECT-URI-INV-2 | La lingua corrente è ripristinata anche se `route()` lancia eccezione (`finally`). Prova nel codice: `execute()`, `try/finally`. | — (non dimostrato) |

### Effetti collaterali

Modifica temporanea della locale globale dell'applicazione durante la generazione dell'URL; ripristinata in `finally`.

### Errori

- `RouteNotFoundException` (da `route()`) se `oauth.callback` non esiste: si propaga.

### Non fa

- Non verifica che l'URI sia accettato dal provider.
- Il test `ProviderSettingsActionsTest.php:95` controlla il sorgente della classe con una stringa: copertura fragile.

## GetProviderScopesAction

`Modules\User\Actions\Socialite\GetProviderScopesAction`

Restituisce gli scope OAuth configurati per un provider in `config('services.<provider>.scopes')`. Codice: `app/Actions/Socialite/GetProviderScopesAction.php`.

### Input

- `string $provider`.

### Output

- `array<int, string>`: lista indicizzata; vuota se mancante o non array.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SCOPES-INV-1 | Scalari e `Stringable` sono convertiti in stringa; `null` e altri tipi sono scartati. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:71,79`. | — (non dimostrato) |
| SOCIALITE-SCOPES-INV-2 | Scope mancanti: `[]`. Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione.

### Non fa

- Non applica scope di default per provider.
- Nessun chiamante in produzione nel perimetro cercato.

## GetProviderSetupGuideAction

`Modules\User\Actions\Socialite\GetProviderSetupGuideAction`

Prepara i segnaposto del testo di guida `user::auth.provider-setup-guide`: nome del provider, variabili mancanti, console per creare le credenziali, URI da registrare, pagina del back office. Codice: `app/Actions/Socialite/GetProviderSetupGuideAction.php`.

### Input

- `string $provider`, `list<string> $missing` (output di `GetMissingProviderSettingsAction`).

### Output

- `array<string, string>` con le chiavi `provider`, `missing`, `console`, `redirect`, `admin`, `hint`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SETUP-GUIDE-INV-1 | Per Google un redirect con IP, senza dominio o non https è sostituito con `http://localhost[:porta]` e `hint` contiene il testo LAN. Prova nel codice: `execute()`, `isAcceptedByGoogle()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-2 | `provider` è l'etichetta nota o `ucfirst`; `console` è vuota per i provider sconosciuti. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-3 | `admin` è vuoto se la rotta del back office non esiste (`Route::has`). Prova nel codice: `execute()`. | — (non dimostrato) |

### Effetti collaterali

Nessuno sullo stato. Chiama `GetProviderRedirectUriAction`, che cambia temporaneamente la locale.

### Errori

- `InvalidArgumentException`/`AssertionFailedException` se la traduzione non è stringa.

### Non fa

- Non scrive i file di lingua: il testo vive in `Lang`.
- Il dato sul caso LAN di Google è una regola di dominio: se Google cambia la policy, va aggiornata qui.

## GetMissingProviderSettingsAction

`Modules\User\Actions\Socialite\GetMissingProviderSettingsAction`

Elenca le variabili d'ambiente che mancano, o sono segnaposto, perché un provider OAuth sia utilizzabile. Codice: `app/Actions/Socialite/GetMissingProviderSettingsAction.php`.

### Input

- `string $provider`: chiave di `config/services.php`.

### Output

- `list<string>`: nomi delle variabili da impostare, nell'ordine `CLIENT_ID`, `CLIENT_SECRET`, `REDIRECT_URI` con prefisso del provider in maiuscolo (es. `GOOGLE_CLIENT_ID`). Vuota se il provider è configurato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-MISSING-ENV-INV-1 | Una chiave è "reale" solo se è stringa, non vuota dopo `trim` e non corrisponde al pattern segnaposto. Prova nel codice: `isRealValue()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:27,34,47`. | — (non dimostrato) |
| SOCIALITE-MISSING-ENV-INV-2 | Lista vuota se e solo se tutte e tre le chiavi sono reali. Prova nel codice: `execute()`. Test esistente senza group: `ProviderSettingsActionsTest.php:47`. | — (non dimostrato) |

### Effetti collaterali

Nessuno: sola lettura di config.

### Errori

- Nessuna eccezione. Config assente: tutte le variabili risultano mancanti.

### Non fa

- Non verifica le credenziali presso il provider.
- Il pattern segnaposto (`your-`, `xxx`, `changeme`, ...) è una lista chiusa nel codice.
- Chiamanti in produzione: `ValidateProviderAction`, `IsProviderConfiguredAction`.

## IsProviderConfiguredAction

`Modules\User\Actions\Socialite\IsProviderConfiguredAction`

Dice se un provider OAuth ha tutte le impostazioni reali. Codice: `app/Actions/Socialite/IsProviderConfiguredAction.php`.

### Input

- `string $provider`.

### Output

- `bool`: `true` se `GetMissingProviderSettingsAction` non ritorna variabili mancanti.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-IS-CONFIGURED-INV-1 | `true` se e solo se la lista delle mancanti è vuota. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:65,68`. | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Non verifica le credenziali presso il provider.
- Nessun chiamante in produzione nel perimetro cercato: `ValidateProviderAction` chiama direttamente `GetMissingProviderSettingsAction`.

## GetUserModelAttributesFromSocialiteAction

`Modules\User\Actions\Socialite\GetUserModelAttributesFromSocialiteAction`

Traduce l'identità OAuth in un DTO di attributi per il modello utente, con validazioni esplicite. Codice: `app/Actions/Socialite/GetUserModelAttributesFromSocialiteAction.php`.

### Input

- `string $provider`, `SocialiteUserContract $oauthUser`.

### Output

- `SocialiteUserAttributesData`: `name`, `firstName`, `lastName`, `email`, `provider`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-USER-ATTR-INV-1 | `provider` vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:44`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-2 | Nome o cognome non stringa: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-3 | Email non stringa o vuota: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-4 | `firstName` coincide con `name` (nome completo), non con il primo nome. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:28` (riferimento). | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- `InvalidArgumentException` e `RuntimeException` come indicato sopra.

### Non fa

- Il controllo `if ($nameFieldsResolver === null)` non può essere vero: `app()` non restituisce null. È codice morto.
- Risolve i nomi con `Utils/UserNameFieldsResolver`, che duplica la logica di `GetUserNameFieldsFromSocialiteAction`.

## GetUserNameFieldsFromSocialiteAction

`Modules\User\Actions\Socialite\GetUserNameFieldsFromSocialiteAction`

Nome file storico: la classe si chiamava `ResolveUserNameFieldsFromSocialiteAction` e il docblock di `GetUserNameFieldsFromSocialiteAction` cita ancora `docs/contracts/socialite-provider.md`.

Ricava nome e cognome da un'identità OAuth, con tre fonti in ordine: attributo `name`, campo `name` dei dati grezzi, parte locale dell'email. Codice: `app/Actions/Socialite/GetUserNameFieldsFromSocialiteAction.php`.

### Input

- `Laravel\Socialite\Contracts\User $oauthUser`.

### Output

- `SocialiteNameFieldsData`: `name`, `firstName` (uguale a `name`), `lastName`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-NAME-FIELDS-INV-1 | Il nome viene dall'attributo `name` se produce un risultato non vuoto. Prova nel codice: `determineNameField()`. Test esistente senza group: `tests/Unit/Actions/Socialite/GetUserNameFieldsFromSocialiteActionTest.php:24,32,40`. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-2 | Il campo grezzo `name` è scartato se sembra un'email. Prova nel codice: `determineNameField()`, `FILTER_VALIDATE_EMAIL`. Test esistente senza group: stesso file. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-3 | Senza altre fonti, si usa la parte locale dell'email in formato titolo. Prova nel codice: `analyzeEmailForNameSection()`. Test esistente senza group: stesso file. | — (non dimostrato) |

### Effetti collaterali

Nessuno. Legge i dati grezzi con reflection (`getRaw()` o proprietà `user`).

### Errori

- Nessuna eccezione propria. Gli errori di reflection non sono catturati in questa classe.

### Non fa

- Nessun chiamante in produzione nel perimetro cercato: il flusso reale usa `Utils/UserNameFieldsResolver`, che contiene la stessa logica.
- Due implementazioni della stessa regola: candidata alla rimozione in una story dedicata.

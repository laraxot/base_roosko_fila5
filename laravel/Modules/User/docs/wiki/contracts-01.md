# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
status: active
title: "Contratti — modulo User"
type: index
module: User
tags: [contracts, actions, interfaces, user, autenticazione]
created: 2026-11-18
updated: 2026-12-08
owner: User
qmd: "User contract comportamentali autenticazione ruoli permessi SPID CIE invarianti pest group copertura backlog"
---

# Contratti del modulo User

Cosa promettono le Action di User che scrivono utenti, token, log o mandano email, e le interfacce di `app/Contracts` documentate qui. Un contratto descrive una singola operazione pubblica (input, output, invarianti con ID stabile, effetti collaterali, errori, cosa non fa), senza trasformare ogni metodo interno in un contratto, e distingue il **promesso** dal **dimostrato**: la colonna `Group Pest` contiene l'ID solo se esiste un test con `->group('<ID>')` (`cd laravel && vendor/bin/pest --group=<ID>`), altrimenti «— (non dimostrato)».

Leggili prima di chiamare, modificare o imitare un'Action di autenticazione. Perché le scelte di User sono quelle: [ADR del modulo](decisions-01.md).

## Formato

Un file per Action, nome in kebab-case della classe, sei sezioni nell'ordine `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`. ID invariante nel formato `USER-INV-N` o, per operazione, `USER-<OPERAZIONE>-INV-<N>`.

Il docblock della classe contiene `@see` e il marker `@contract docs/contracts/<file>.md`, quello verificato dai test; la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare. Contratto, codice e test cambiano nello stesso commit.

Regola e formato: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md), ADR [0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md). Scheletro: [_template](contracts-01.md).

## Stato di copertura (misurato il 2026-11-26)

| Misura | Valore |
|---|---|
| Contratti con `action:` valido e classe esistente | 78 (84 file `.php` in `app/Actions`; i 6 senza contratto sono elencati nel backlog) |
| Invarianti con ID | 208 |
| Invarianti dimostrate (group Pest) | 36 (17%) |
| Invarianti non dimostrate | 172 |
| Contratti riscritti e verificati contro il codice il 2026-11-26 | 15 (sezione «Contratti sensibili»): 36/59 invarianti dimostrate |
| Bozze ereditate dal merge con `laraxot/dev` | 63: 0/149 invarianti dimostrate; sei sezioni e tabella portate al formato, controllate a campione (`create-client`, `revoke-token`), non rilette una per una |

I group sono stati aggiunti il 2026-11-26 ai test che provano davvero l'invariante (solo l'annotazione `->group()`, nessun test nuovo). Un gruppo non garantisce che il test sia verde:
i test con database richiedono un database di test migrato e non sono stati eseguiti in questo passaggio (nessuna esecuzione Pest, per non scrivere sul database di sviluppo).

## Contratti sensibili (verificati)

Autenticazione, registrazione, OAuth, identità SPID/CIE, token, ruoli: chi può fare cosa. Ogni riga è stata riletta contro il sorgente e i test.

| Contratto | Scopo | Invarianti dimostrate |
|---|---|---|
| [UpsertUserFromDigitalIdentityAction](contracts-02.md) | Trova o crea l'utente SPID/CIE per codice fiscale; collega per email solo se verificata. | 5/6 |
| [ProcessCallbackAction](contracts-01.md) | Ritorno OAuth: decide chi entra e chi viene registrato dopo il consenso del provider. | 2/7 |
| [LoginUserAction](contracts-01.md) | Apre la sessione per l'utente collegato al provider; rifiuta l'account cancellato. | 3/4 |
| [RegisterOauthUserAction](contracts-01.md) | Crea in transazione un nuovo utente e il collegamento OAuth per un cittadino sconosciuto. | 2/3 |
| [RegisterSocialiteUserAction](contracts-01.md) | Collega un provider OAuth a un utente locale già esistente (stessa email). | 0/3 |
| [SetDefaultRolesBySocialiteUserAction](contracts-02.md) | Assegna ruoli di default in base al dominio dell'email del provider. | 2/3 |
| [IsUserAllowedAction](contracts-01.md) | Allowlist dei domini email ammessi al login OAuth. | 1/3 |
| [HasVerifiedIdentityAction](contracts-01.md) | Cancello «identità verificata»: email verificata oppure accesso `spid`/`cie`. | 3/5 |
| [BuildActiveUserProviderAction](contracts-01.md) | Provider utenti che esclude gli account cancellati (`deleted_at`). | 4/4 |
| [RevokeUserAccessAction](contracts-01.md) | Revoca token Passport, refresh token e cookie «ricordami» alla cancellazione dell'account. | 3/4 |
| [RevokeAllUserTokensAction](contracts-01.md) | Revoca in blocco gli access token Passport di un utente (admin Filament). | 2/2 |
| [DeleteUserAction](contracts-01.md) | Cancellazione fisica dell'account con conferma password (percorso legacy del modulo User). | 1/4 |
| [SendOtpByUserAction](contracts-01.md) | Sostituisce la password con un OTP hashato e lo manda per email. | 2/3 |
| [ConsumeAuthSubmissionSlotAction](contracts-01.md) | Conta un invio di registrazione/recupero password per IP ed email (freno anti-bot). | 4/4 |
| [RecordAuthenticationLogAction](contracts-01.md) | Scrive il registro degli accessi senza mai rompere il login. | 2/4 |

## Altri contratti (bozze ereditate)

| Contratto | Scopo | Invarianti dimostrate |
|---|---|---|
| [AnalyzeSocialiteEmailDomainAction](contracts-01.md) | Dice se la email di un utente SSO appartiene al dominio di primo livello (`first_party`) o a quello cliente (`client`) configurati per il provider. Co | 0/3 |
| [AuthenticationLogQueryAction](contracts-01.md) | Unica query dei log di autenticazione di un modello autenticabile (stessi filtri morph e chiave). Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. Perché non ci sono copie: [issue 178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md). | 0/2 |
| [BuildApiLoginLimitAction](contracts-01.md) | Costruisce il limite di frequenza del `POST /api/user/login` (D-08, DCP-282), registrato come limiter `user-login` in `UserServiceProvider`. Codice: ` | 0/3 |
| [BuildPasswordResetUrlAction](contracts-01.md) | Costruisce l'URL assoluto del link di reset password inserito nell'email (SEC-007). Codice: `app/Actions/Auth/BuildPasswordResetUrlAction.php:16-42`. | 0/4 |
| [CreateClientAction](contracts-01.md) | Crea e salva un client OAuth2 Passport (`oauth_clients`). Codice: `app/Actions/Passport/CreateClientAction.php`. | 0/3 |
| [CreateGenericClientAction](contracts-01.md) | Crea e salva un client OAuth2 Passport con i flag di tipo passati dal chiamante. È la base usata da `CreatePasswordClientAction` e `CreatePersonalAcce | 0/2 |
| [CreatePasswordClientAction](contracts-01.md) | Crea un client OAuth2 di tipo *password grant* delegando a `CreateGenericClientAction` con `password: true` e `personalAccess: false`. Codice: `app/Ac | 0/2 |
| [CreatePersonalAccessClientAction](contracts-01.md) | Crea un client OAuth2 di tipo *personal access* delegando a `CreateGenericClientAction` con `personalAccess: true` e `password: false`. Codice: `app/A | 0/1 |
| [CreateSocialiteUserAction](contracts-01.md) | Crea il record `SocialiteUser` che collega un utente locale a un'identità del provider OAuth. Codice: `app/Actions/Socialite/CreateSocialiteUserAction | 0/2 |
| [CreateUserAction](contracts-01.md) | Crea un nuovo utente con nome, email e password hashata; include due passi che oggi sono solo log. Codice: `app/Actions/CreateUserAction.php` (namespa | 0/3 |
| [EnsureResetPasswordMailTemplateAction](contracts-01.md) | Garantisce il template `reset-password` della mail di reimpostazione password, in tutte le lingue del sito (DCP-285, D-05). Codice: `app/Actions/Auth/ | 0/4 |
| [GetCurrentDeviceAction](contracts-01.md) | Trova o crea la riga `Device` del dispositivo che sta facendo la richiesta, e ne aggiorna browser e versione. Codice: `app/Actions/GetCurrentDeviceAct | 0/3 |
| [GetDomainAllowListAction](contracts-01.md) | Restituisce la lista dei domini ammessi al login SSO da `config('socialite.domain_allowlist')`, normalizzata. Codice: `app/Actions/Socialite/GetDomain | 0/2 |
| [GetGuardAction](contracts-01.md) | Restituisce il guard di autenticazione indicato da `config('filament.auth.guard')`. Codice: `app/Actions/Socialite/GetGuardAction.php`. | 0/1 |
| [GetLoginHistoryAction](contracts-01.md) | Serie storica degli accessi, bucket per giorno o per mese, letta da `authentication_logs`. Codice: `app/Actions/Login/GetLoginHistoryAction.php:23-113 | 0/4 |
| [GetLoginRedirectRouteAction](contracts-01.md) | Restituisce il nome di rotta verso cui reindirizzare dopo il login SSO. Codice: `app/Actions/Socialite/GetLoginRedirectRouteAction.php`. | 0/1 |
| [GetLoginStatsAction](contracts-01.md) | Statistiche di accesso per il widget di monitoraggio: totale, oggi, ieri, ultimi 7 e 30 giorni, variazione e trend a 7 giorni. Codice: `app/Actions/Lo | 0/4 |
| [GetMissingProviderSettingsAction](contracts-02.md) | Elenca le variabili d'ambiente che mancano, o sono segnaposto, perché un provider OAuth sia utilizzabile. Codice: `app/Actions/Socialite/GetMissingPro | 0/2 |
| [GetNewPasswordAction](contracts-01.md) | Genera una nuova password temporanea pronunciabile, ne salva l'hash sull'utente e restituisce il valore in chiaro da comunicare una sola volta. Codice | 0/3 |
| [GetPermissionModelAction](contracts-02.md) | Restituisce il nome della classe modello dei permessi, da config, con default Spatie. Codice: `app/Actions/GetPermissionModelAction.php:11-24`. | 0/2 |
| [GetPostLoginUrlAction](contracts-01.md) | Restituisce la pagina d'arrivo dopo login e registrazione quando nessuna pagina l'ha richiesta: l'area personale localizzata. Codice: `app/Actions/Aut | 0/2 |
| [GetProviderButtonsAction](contracts-02.md) | Dovrebbe restituire i pulsanti di login per i provider. Oggi restituisce sempre una lista vuota. Codice: `app/Actions/Socialite/GetProviderButtonsActi | 0/1 |
| [GetProviderRedirectUriAction](contracts-02.md) | Restituisce l'URI di callback da registrare presso il provider, costruito nella lingua predefinita e non in quella della pagina. Codice: `app/Actions/ | 0/2 |
| [GetProviderScopesAction](contracts-02.md) | Restituisce gli scope OAuth configurati per un provider in `config('services.<provider>.scopes')`. Codice: `app/Actions/Socialite/GetProviderScopesAct | 0/2 |
| [GetProviderSetupGuideAction](contracts-02.md) | Prepara i segnaposto del testo di guida `user::auth.provider-setup-guide`: nome del provider, variabili mancanti, console per creare le credenziali, U | 0/3 |
| [GetUserModelAttributesFromSocialiteAction](contracts-02.md) | Traduce l'identità OAuth in un DTO di attributi per il modello utente, con validazioni esplicite. Codice: `app/Actions/Socialite/GetUserModelAttribute | 0/4 |
| [GetUserTeamsOptionAction](contracts-01.md) | Costruisce le opzioni di una Select con i team dell'utente corrente. Codice: `app/Actions/Team/GetUserTeamsOptionAction.php:10-31`. | 0/3 |
| [HashOtpValueAction](contracts-01.md) | Calcola l'hash di un valore OTP con l'hasher Illuminate. Codice: `app/Actions/Otp/HashOtpValueAction.php:10-21`. | 0/1 |
| [IsNotificationSchemaReadableAction](contracts-01.md) | Verifica che la tabella `notifications` esista sulla connessione del modello prima di interrogarla dal front office. Codice: `app/Actions/Notification | 0/2 |
| [IsProviderConfiguredAction](contracts-02.md) | Dice se un provider OAuth ha tutte le impostazioni reali. Codice: `app/Actions/Socialite/IsProviderConfiguredAction.php`. | 0/1 |
| [IsRegistrationEnabledAction](contracts-01.md) | Dice se la registrazione di nuovi utenti via SSO è abilitata. Codice: `app/Actions/Socialite/IsRegistrationEnabledAction.php`. | 0/1 |
| [IsUserDatabaseConfiguredAction](contracts-01.md) | Dice se la connessione `user` ha un database configurato, senza aprirla. Codice: `app/Actions/Database/IsUserDatabaseConfiguredAction.php:23-33`. | 0/2 |
| [LogRegistrationAction](contracts-01.md) | Scrive nel log di attività la registrazione di un nuovo utente. Codice: `app/Actions/Activity/LogRegistrationAction.php:10-28`. | 0/2 |
| [LogoutUserAction](contracts-01.md) | Chiude l'accesso di un utente: revoca il suo access token Passport e i refresh token collegati, e marca il logout sui dispositivi. Codice: `app/Action | 0/3 |
| [OtpHashNeedsRehashAction](contracts-01.md) | Dice se un hash OTP va ricalcolato con l'algoritmo corrente. Codice: `app/Actions/Otp/OtpHashNeedsRehashAction.php:10-21`. | 0/1 |
| [RecordLoginPulseAction](contracts-01.md) | Registra un accesso nel contatore aggregato di Laravel Pulse. Codice: `app/Actions/Login/RecordLoginPulseAction.php:10-22`. | 0/2 |
| [RedirectToLoginAction](contracts-01.md) | Riporta l'utente alla pagina di login FO con un messaggio di errore, mostrato sia come notifica Filament sia come errore sul campo `email`. Codice: `a | 0/3 |
| [RegenerateClientSecretAction](contracts-01.md) | Sostituisce il `secret` di un client OAuth2 con uno nuovo casuale e lo restituisce in chiaro. Codice: `app/Actions/Passport/RegenerateClientSecretActi | 0/2 |
| [RememberLoginReturnUrlAction](contracts-01.md) | Ricorda la pagina che ha mandato l'utente al login, così che `redirectIntended()` lo riporti indietro. Codice: `app/Actions/Auth/RememberLoginReturnUr | 0/4 |
| [ResendEmailVerificationAction](contracts-01.md) | Reinvia la mail di verifica dell'indirizzo, senza verificare nulla (DCP-285, D-04). Codice: `app/Actions/Auth/ResendEmailVerificationAction.php:16-33` | 0/2 |
| [GetExclusionsConfigurationAction](contracts-02.md) | Legge da `config/filament-shield.php` la configurazione delle esclusioni (generale, risorse, pagine, widget) e la normalizza. Codice: `app/Actions/Shi | 0/2 |
| [GetFilamentUserConfigurationAction](contracts-02.md) | Riassume la configurazione del ruolo "filament user" di Shield, leggendola da `FilamentShieldData`. Codice: `app/Actions/Shield/GetFilamentUserConfigu | 0/2 |
| [GetNotifiableEmailAction](contracts-01.md) | Risolve l'indirizzo a cui spedire le email di autenticazione (reset password, verifica email). Codice: `app/Actions/Auth/GetNotifiableEmailAction.php: | 0/3 |
| [GetPermissionsConfigurationAction](contracts-02.md) | Raccoglie in un array la configurazione di permessi ed entità di Filament Shield (prefissi, flag di entità, modelli Role/Permission) e fornisce due he | 0/2 |
| [GetShieldAuthenticationConfigurationAction](contracts-02.md) | Riassume guard e modello di autenticazione usati da Filament Shield. Codice: `app/Actions/Shield/GetShieldAuthenticationConfigurationAction.php`. | 0/3 |
| [GetShieldResourceConfigurationAction](contracts-02.md) | Riassume la configurazione della risorsa Shield (slug, navigazione, ricerca globale) e verifica se la RoleResource è pubblicata. Codice: `app/Actions/ | 0/3 |
| [GetSuperAdminConfigurationAction](contracts-02.md) | Riassume la configurazione del super admin di Filament Shield (abilitazione, nome, definizione via gate, stato di intercettazione del gate). Codice: ` | 0/1 |
| [GetUserNameFieldsFromSocialiteAction](contracts-02.md) | Ricava nome e cognome da un'identità OAuth, con tre fonti in ordine: attributo `name`, campo `name` dei dati grezzi, parte locale dell'email. Codice:  | 0/3 |
| [RetrieveOauthUserAction](contracts-01.md) | Completa lo scambio OAuth con il provider e restituisce l'utente. Su `InvalidStateException` dispatcha `InvalidState` e ritorna `null`. Codice: `app/A | 0/2 |
| [RetrieveSocialiteUserAction](contracts-01.md) | Cerca il collegamento SSO per provider e id esterno e ne aggiorna il campo `token` con il token ricevuto dal provider. Codice: `app/Actions/Socialite/ | 0/3 |
| [RevokeClientAction](contracts-01.md) | Marca un client OAuth2 come revocato e, se richiesto, revoca in blocco i suoi access token. Codice: `app/Actions/Passport/RevokeClientAction.php`. | 0/3 |
| [RevokeRefreshTokenAction](contracts-01.md) | Revoca un singolo refresh token Passport. Codice: `app/Actions/Passport/RevokeRefreshTokenAction.php`. | 0/2 |
| [RevokeTokenAction](contracts-01.md) | Revoca un access token Passport e, se presente, il suo refresh token. Codice: `app/Actions/Passport/RevokeTokenAction.php`. | 0/3 |
| [GetPermissionModelAction](contracts-02.md) | Restituisce il FQCN del modello Permission da usare, letto da `config('permission.models.permission')` con default `Spatie\Permission\Models\Permissio | 0/2 |
| [ShieldUtilsAction](contracts-02.md) | Contenitore legacy di una cinquantina di metodi statici che leggono la configurazione di Filament Shield. Il `execute()` d'istanza non fa nulla. Il do | 0/3 |
| [CreateUserAction](contracts-02.md) | Crea un utente locale a partire dagli attributi dell'identità OAuth, gli assegna i ruoli di default e restituisce l'istanza aggiornata. Codice: `app/A | 0/3 |
| [StoreIntendedUrlAction](contracts-02.md) | Ricorda la pagina a cui tornare dopo il login, per gli ospiti che non passano dal middleware `auth` (CMT-022). Codice: `app/Actions/Auth/StoreIntended | 0/3 |
| [UpdateUserAction](contracts-02.md) | Aggiorna un utente dentro una transazione: esclude i campi di sistema, gestisce password ed email, valida l'unicità dell'email e rilegge il modello. C | 0/4 |
| [CreateUserAction](contracts-02.md) | Crea un utente dal form di registrazione, riempiendo il campo `name` quando manca (NOT NULL senza default). Codice: `app/Actions/User/CreateUserAction | 0/3 |
| [ValidateProviderAction](contracts-02.md) | Si assicura che il provider OAuth sia configurato, altrimenti lancia `ProviderNotConfigured`. Codice: `app/Actions/Socialite/ValidateProviderAction.ph | 0/2 |
| [VerifyOtpHashAction](contracts-02.md) | Verifica che un valore OTP in chiaro corrisponda all'hash salvato. Codice: `app/Actions/Otp/VerifyOtpHashAction.php:10-21`. | 0/1 |

Le Action rinominate `Get*Action` (ADR Xot [0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)) hanno un solo contratto, `get-*-action.md`, citato dal docblock `@contract`. I duplicati `resolve-*-action.md` sono stati tolti il 2026-12-22.

## Backlog contract

Action in `app/Actions` senza contratto (nessuna scrive dati o chiama servizi esterni):

| File | Motivo |
|---|---|
| `Filament/NormalizeFormSchemaAction.php` | normalizza uno schema di form in memoria; nessun effetto esterno |
| `Login/Concerns/GetLoginLogQuery.php` | trait di supporto, non è un'Action |
| `Otp/Hasher.php` | adattatore di hashing senza stato |
| `Socialite/ProcessCallbackSession.php` | contiene la chiave di sessione `KEY` (coperta da [process-callback-action](contracts-01.md)) |
| `Socialite/Utils/EmailDomainAnalyzer.php` | riconoscimento del dominio che decide i ruoli di default: coperto indirettamente da [set-default-roles-by-socialite-user-action](contracts-02.md); un contratto proprio è utile se la configurazione `email_domains` viene attivata |
| `Socialite/Utils/UserNameFieldsResolver.php` | ricava nome e cognome dai dati del provider; coperta da [get-user-name-fields-from-socialite-action](contracts-02.md) |

Da rileggere contro il codice per prime, tra le bozze ereditate (scrivono dati personali o credenziali): `create-client-action`, `create-generic-client-action`,
`create-password-client-action`, `create-personal-access-client-action`, `regenerate-client-secret-action`, `revoke-client-action`, `revoke-token-action`,
`revoke-refresh-token-action` (client e token Passport); `logout-user-action`, `update-user-action`, `create-user-action`, `user-create-user-action`,
`socialite-create-user-action`, `get-new-password-action` (utenti e password); `resend-email-verification-action`, `ensure-reset-password-mail-template-action` (posta).

## Backlog test

Invarianti non dimostrate dei contratti sensibili (ognuna ha bisogno di un test nuovo o di un'annotazione su un test che oggi non esiste):

| Contratto | Invarianti senza group |
|---|---|
| [UpsertUserFromDigitalIdentityAction](contracts-02.md) | USER-SPID-UPSERT-INV-6 |
| [ProcessCallbackAction](contracts-01.md) | USER-SOCIAL-CALLBACK-INV-2, USER-SOCIAL-CALLBACK-INV-4, USER-SOCIAL-CALLBACK-INV-5, USER-SOCIAL-CALLBACK-INV-6, USER-SOCIAL-CALLBACK-INV-7 |
| [LoginUserAction](contracts-01.md) | SOCIALITE-LOGIN-INV-2 |
| [RegisterOauthUserAction](contracts-01.md) | SOCIALITE-REGISTER-OAUTH-INV-3 |
| [RegisterSocialiteUserAction](contracts-01.md) | SOCIALITE-REGISTER-SU-INV-1, SOCIALITE-REGISTER-SU-INV-2, SOCIALITE-REGISTER-SU-INV-3 |
| [SetDefaultRolesBySocialiteUserAction](contracts-02.md) | SOCIALITE-DEFAULT-ROLES-INV-3 |
| [IsUserAllowedAction](contracts-01.md) | SOCIALITE-ALLOWED-INV-2, SOCIALITE-ALLOWED-INV-3 |
| [HasVerifiedIdentityAction](contracts-01.md) | USER-VERIFIED-INV-4, USER-VERIFIED-INV-5 |
| [RevokeUserAccessAction](contracts-01.md) | USER-REVOKE-INV-4 |
| [DeleteUserAction](contracts-01.md) | DELETE-USER-INV-2, DELETE-USER-INV-3, DELETE-USER-INV-4 |
| [SendOtpByUserAction](contracts-01.md) | USER-OTP-SEND-INV-3 |
| [RecordAuthenticationLogAction](contracts-01.md) | USER-AUTHLOG-INV-2, USER-AUTHLOG-INV-4 |

Casi particolari:

- `login-user-action` (SOCIALITE-LOGIN-INV-2): esistono due test («throws when related user is not authenticatable») ma sono rossi, perché confrontano il messaggio
  `User instance must implement Authenticatable.` mentre il codice lancia `User instance must implement Authenticatable and UserContract.`
  (`LoginUserAction.php:44`). Va allineato il test, poi si può annotare.
- `set-default-roles-by-socialite-user-action` (INV-3): il test «assigns default roles for first party domain» chiude con `assertGreaterThanOrEqual(0, ...)`, sempre vero.
- `record-authentication-log-action` (INV-1, INV-3): i due group sono su test source-level che leggono il sorgente, non eseguono l'Action.
- `process-callback-action` (INV-1, INV-3): il test prova lettura/consumo della lingua e il redirect 302 senza `code`, non il ripiego su `$lang` né la chiave del messaggio.

Per le bozze ereditate, gli ID senza group sono elencati nella tabella `Invarianti` di ciascun file.

## Difetti di codice emersi (non corretti: solo documentazione)

- `UpsertUserFromDigitalIdentityAction.php:77`: un utente trovato per email verificata con un `fiscal_code` diverso viene sovrascritto col nuovo codice fiscale.
- `ProcessCallbackAction.php:54-57` con `canAccessSocialite()` sempre vero (`app/Models/User.php:169-173`): un provider che accetta email non verificate può agganciarsi a un account locale con la stessa email.
- `SetDefaultRolesBySocialiteUserAction.php:57-64`: con `role_names_search` vuoto su un dominio riconosciuto si assegnano tutti i ruoli della guard.
- `config/socialite.php:11,14`: allowlist vuota e registrazione abilitata di serie.
- `DeleteUserAction.php:43`: cancellazione fisica senza revoca dei token; `DeleteAccountWidget.php:52` scarta il risultato.

## Altri file della cartella

- INDEX: inventario machine-readable di tutti i contratti. index: registro operativo di tutti i contratti con invarianti e comandi per i group. L'elenco storico `archive/docs-legacy/contracts/INDEX.md` non è più nel repository (verificato il 2026-12-08).
- [HasTeamsAndUserContract](contracts-01.md) e [TeamContract](contracts-02.md): appunti sulle due interfacce, `type: concept` e senza invarianti: non sono contratti di Action e l'audit li segnala. Proposta: spostarli in `docs/models/` (non spostati).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/User** (repository Git `module_user_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamentale"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/analyze-socialite-email-domain-action.md`

---
title: "AnalyzeSocialiteEmailDomainAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\AnalyzeSocialiteEmailDomainAction"
qmd: "AnalyzeSocialiteEmailDomainAction analisi dominio email SSO first_party client services tld"
---

# AnalyzeSocialiteEmailDomainAction

Dice se la email di un utente SSO appartiene al dominio di primo livello (`first_party`) o a quello cliente (`client`) configurati per il provider. Codice: `app/Actions/Socialite/AnalyzeSocialiteEmailDomainAction.php`.

## Input

- `SocialiteUserContract $oauthUser`: utente restituito dal provider.
- `string $provider`: chiave in `config/services.php`; non può essere vuota.

## Output

- `SocialiteEmailDomainAnalysisData`: `hasFirstPartyDomain` e `hasClientDomain`, entrambi `bool`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-DOMAIN-INV-1 | Provider vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/AnalyzeSocialiteEmailDomainActionTest.php:30`. | — (non dimostrato) |
| SOCIALITE-DOMAIN-INV-2 | Il confronto è sulla parte dopo `@` di email e di `services.<provider>.email_domains.<kind>.tld`, con `===` (sensibile alle maiuscole). Prova nel codice: `matchesConfiguredDomain()`. Test esistente senza group: `AnalyzeSocialiteEmailDomainActionTest.php:39`. | — (non dimostrato) |
| SOCIALITE-DOMAIN-INV-3 | Email o configurazione mancanti/vuote: `false`, senza eccezione. Prova nel codice: `matchesConfiguredDomain()`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: sola lettura di config e dell'utente SSO.

## Errori

- `InvalidArgumentException` se `$provider` è vuoto.

## Non fa

- Non assegna ruoli (lo fa `SetDefaultRolesBySocialiteUserAction`).
- Duplica la logica di confronto di `Utils/EmailDomainAnalyzer`.
- Nessun chiamante in produzione nel perimetro cercato (solo test).


---

## Fonte: `docs/contracts/authentication-log-query-action.md`

---
title: "AuthenticationLogQueryAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-12-16

action: "Modules\\User\\Actions\\Activity\\AuthenticationLogQueryAction"
qmd: "AuthenticationLogQueryAction query builder authentication_logs authenticatable morph class key attività"
---

# AuthenticationLogQueryAction

Costruisce la query dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. È l'unica query per-autenticabile sul registro: le due copie con lo stesso corpo sono state tolte perché una restrizione nuova non deve restare indietro su una di esse ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).


## Input

- `Model $authenticatable`: il modello di cui si cercano i log (`execute`, riga 24).

## Output

- `Builder<AuthenticationLog>` non eseguito: filtra `authenticatable_type` = `getMorphClass()` e `authenticatable_id` = `getKey()` (righe 26-28).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| AUTH-LOG-QUERY-INV-1 | Il filtro usa solo morph class e chiave del modello passato; nessun altro vincolo. Prova nel codice: righe 26-28. L'unicità della query è guardata da `ISSUE-178-AUTHLOG-QUERY` (non esegue il builder). | — (non dimostrato) |
| AUTH-LOG-QUERY-INV-2 | Il builder non viene eseguito: la query parte solo al consumo del chiamante. Prova nel codice: riga 26 (nessun `get`/`count`). | — (non dimostrato) |

## Effetti collaterali

Nessuno. Nessuna lettura né scrittura: l'Action restituisce solo il builder.

## Errori

- Nessun errore proprio. Un modello senza `getMorphClass()` o chiave produce un errore del framework.

## Non fa

- Non applica ordinamento, paginazione o `whereNotNull` sul timestamp: li aggiunge il chiamante.
- Non decide chi può vedere il registro: quello resta `ScopeAuthenticationLogsToViewerAction`.
- Non ha copie. `GetAuthenticationLogQueryAction` e `GetAuthenticationLogQueryForAuthenticatableAction` facevano la stessa query e sono state tolte ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).
- La guardia che impedisce di riscriverle e' in
  `tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`: pretende che la query grezza
  sul registro si costruisca in un posto solo, cosi' la prossima restrizione non ne tocca una
  lasciandone indietro due.

## Sync negli altri progetti (migrazione, #178)

`User` è condiviso (`module_user_fila5`): chi sincronizza il modulo in un
altro progetto deve sapere che le due copie cancellate non esistono più.
La firma è identica (`execute(Model $authenticatable): Builder`), quindi la
migrazione di un eventuale chiamante è un rinomino, senza cambi di logica:

| Classe cancellata | Sostituta |
|---|---|
| `Modules\User\Actions\Auth\GetAuthenticationLogQueryAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |
| `Modules\User\Actions\Authentication\GetAuthenticationLogQueryForAuthenticatableAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |

Riverifica 2026-12-16 (secondo giro #178) sulle dieci altre basi presenti
sulla macchina di sviluppo (`base_fixcity_fila5`, `base_laravelpizza_fila5`,
`base_passaparola_fila5`, `base_predict_fila5`, `base_ptvx_fila5`,
`base_restaurant_fila5`, `base_roosko_fila5`, `base_techplanner_fila5`,
`base_trade_fila5`, `base_workorder_fila5`): nessun chiamante delle classi
cancellate fuori da `Modules/User` (cercati `laravel/app`, `config`,
`routes`, `database` e gli altri moduli). In ciascuna restano solo le due
vecchie classi e i due listener interni al modulo
(`LogoutListener`, `OtherDeviceLogoutListener`, 5 riferimenti), e tutte
hanno già `AuthenticationLogQueryAction`.

Conseguenza per il sync: è sicuro se viaggia il modulo intero, perché i
listener aggiornati (già sulla classe rimasta) arrivano insieme alle
cancellazioni. Un sync parziale delle sole cancellazioni romperebbe i
listener: in quel caso rinominare prima i loro `use` come da tabella.
La guardia `Issue178AuthenticationLogQueryGuardTest` (in
`tests/Unit/Actions/Activity/`) fallisce se un riferimento alle classi
cancellate resta in `Modules/*/app` o nell'`app/` ospite: eseguirla dopo
ogni sync.



---

## Fonte: `docs/contracts/build-active-user-provider-action.md`

---
title: "Contratto — BuildActiveUserProviderAction"
type: contract
action: "Modules\\User\\Actions\\Auth\\BuildActiveUserProviderAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-11-26
tags: [contract, action, autenticazione, account-cancellato, sec-05]
---

# BuildActiveUserProviderAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0004](decisions-01.md)
(0003 è la stessa decisione, superata da 0004). Sorgente: `app/Actions/Auth/BuildActiveUserProviderAction.php`.
Registrata da `UserServiceProvider::registerActiveUserProvider()` (`app/Providers/UserServiceProvider.php`, funzione che installa il driver `eloquent`)
al posto del driver di serie: è il punto che tiene fuori dal sistema gli account cancellati dal titolare. Punto di autorizzazione.

## Input

- `Illuminate\Contracts\Hashing\Hasher $hasher`.
- `string $model`: classe del modello autenticabile (`auth.providers.*.model`).

## Output

- Un `Illuminate\Auth\EloquentUserProvider` con una query di filtro (`withQuery`, riga 40): per i modelli `Modules\Xot\Contracts\UserContract` che hanno la
  colonna `deleted_at` aggiunge `whereNull(<tabella>.deleted_at)`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-PROVIDER-INV-1 | Un utente con `deleted_at` valorizzato non è mai restituito da `retrieveById`, `retrieveByCredentials` né `retrieveByToken`: non entra con credenziali, sessione già aperta o cookie «ricordami» (righe 42-44). | `USER-PROVIDER-INV-1` |
| USER-PROVIDER-INV-2 | Il filtro si applica solo se il modello è `UserContract` **e** ha la colonna `deleted_at` (`ModelHasColumnAction`): una tabella legacy senza la colonna non produce un `where` su colonna inesistente (righe 40-45). | `USER-PROVIDER-INV-2` |
| USER-PROVIDER-INV-3 | Il driver `eloquent` dei provider (per esempio `users`) risolve a questo provider: `Auth::createUserProvider('users')` ha la callback di filtro valorizzata. | `USER-PROVIDER-INV-3` |
| USER-PROVIDER-INV-4 | Il filtro vale anche per il grant password di Passport e per `POST /api/user/login`: nessun token a un account cancellato. | `USER-PROVIDER-INV-4` (tre test: login web, login API con 401 e nessun token, `findForPassport`) |

Tutti i test stanno in `tests/Feature/Auth/DeletedAccountAccessTest.php` e richiedono un database di test migrato (colonna `deleted_at` di `users`).

## Effetti collaterali

- Nessuno alla costruzione: non scrive e non legge dal database.
- Ogni query del provider (login, sessione, ricordami) porta la condizione `deleted_at IS NULL`; la verifica della colonna (`ModelHasColumnAction`) può leggere lo schema.

## Errori

- Nessuno proprio. Il `UserServiceProvider` fa `Assert::stringNotEmpty` sul nome del modello (`auth.providers.*.model` deve essere una stringa non vuota).

## Non fa

- Non cancella né revoca nulla: i token e il remember token si chiudono con [RevokeUserAccessAction](contracts-01.md).
- Non usa `SoftDeletes` né uno scope globale: `User::query()` direttamente vede anche gli account cancellati (voluto: back office e purga differita).
- Non protegge un provider custom o un driver diverso da `eloquent`: chi lo definisce aggira il filtro.
- Non decide se un account possa essere cancellato né chi lo cancella.

## Limiti noti

- Limite noto: la garanzia dipende dalla registrazione del driver in `register()` (non in `boot()`, per non lasciare guard già in cache col provider di serie).
  Chi risolve una guard prima di `UserServiceProvider::register()` ottiene il provider di serie finché `forgetGuards()` non l'ha ricreata.


---

## Fonte: `docs/contracts/build-api-login-limit-action.md`

---
title: "BuildApiLoginLimitAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\BuildApiLoginLimitAction"
qmd: "BuildApiLoginLimitAction limite frequenza login API throttle 429 email IP user-login"
---

# BuildApiLoginLimitAction

Costruisce il limite di frequenza del `POST /api/user/login` (D-08, DCP-282), registrato come limiter `user-login` in `UserServiceProvider`. Codice: `app/Actions/Auth/BuildApiLoginLimitAction.php:19-42`.

## Input

- `Request $request`: legge `email` (se stringa) e l'IP del client (`execute`, riga 27).

## Output

- `Illuminate\Cache\RateLimiting\Limit` con chiave `email|IP` (email in minuscolo e traslitterata), 5 richieste per 60 secondi, e una risposta 429 personalizzata (righe 32-41).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| API-LOGIN-LIMIT-INV-1 | Il limite è `MAX_ATTEMPTS = 5` richieste per `DECAY_SECONDS = 60` secondi. Prova nel codice: righe 21-25, 32. Test esistente senza group: Test: nessuno (il docblock cita un test di coerenza con `LoginWidget` non trovato in `tests/`). | — (non dimostrato) |
| API-LOGIN-LIMIT-INV-2 | Se l'email non è una stringa la parte email della chiave è vuota: tutte le richieste senza email dallo stesso IP condividono il contatore. Prova nel codice: riga 30. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| API-LOGIN-LIMIT-INV-3 | Alla risposta di blocco il corpo è JSON con `success` false, `data` vuoto, stato 429 e header `Retry-After` inoltrati; i secondi vengono dall'header o da `DECAY_SECONDS`. Prova nel codice: righe 33-41. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Nessuno al momento della costruzione. Il contatore è in cache, incrementato dal middleware di rate limiting (non da questa Action).

## Errori

- Nessuna eccezione propria. La risposta 429 è generata dalla closure di `response()`.

## Non fa

- Non conta solo i tentativi errati: a differenza del `LoginWidget` conta ogni richiesta (scelta dichiarata nel docblock, righe 15-17).
- Non azzera il contatore al successo.


---

## Fonte: `docs/contracts/build-password-reset-url-action.md`

---
title: "BuildPasswordResetUrlAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\BuildPasswordResetUrlAction"
qmd: "BuildPasswordResetUrlAction link reset password email app.url SEC-007 lingua token"
---

# BuildPasswordResetUrlAction

Costruisce l'URL assoluto del link di reset password inserito nell'email (SEC-007). Codice: `app/Actions/Auth/BuildPasswordResetUrlAction.php:16-42`.

## Input

- `string $token`: token di reset (`execute`, riga 21).
- `?string $email`: se non vuoto viene aggiunto come query `?email=` (precompilazione della pagina).

## Output

- `string`: `config('app.url')` senza slash finale, più il percorso `password.reset` relativo, con la lingua della richiesta e l'eventuale `email` (righe 23-40).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PWD-URL-INV-1 | La radice dell'URL viene da `config('app.url')`, mai dall'header `Host` della richiesta. Prova nel codice: righe 23, 40. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-2 | Se la lingua della richiesta è tra quelle supportate, il prefisso `/xx` del percorso è sostituito con quella lingua. Prova nel codice: righe 25-34. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-3 | `email` viene aggiunta solo se non vuota, con `&` se il percorso ha già una query. Prova nel codice: righe 36-38. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PWD-URL-INV-4 | Il locale dell'applicazione è ripristinato dopo la generazione del percorso. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Nessuno sul database. Modifica temporaneamente il locale dell'applicazione (`setLocale`) e lo ripristina nella stessa chiamata.

## Errori

- Nessuna eccezione propria. Se `app.url` non è una stringa la radice è vuota e il link risulta relativo (riga 40).

## Non fa

- Non genera né salva il token: lo riceve.
- Non invia l'email.


---

## Fonte: `docs/contracts/consume-auth-submission-slot-action.md`

---
title: "Contratto — ConsumeAuthSubmissionSlotAction"
type: contract
action: "Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, rate-limit, sicurezza, throttle, registrazione, recupero-password, sec-012]
---

# ConsumeAuthSubmissionSlotAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0001](decisions-01.md).
Sorgente: `app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php`, costanti in `app/Enums/AuthThrottleScope.php`.
Chiamanti: `RegisterWidget::submit()` (`app/Filament/Widgets/Auth/RegisterWidget.php:78`) e `ForgotPasswordWidget::sendResetLink()`
(`app/Filament/Widgets/Auth/ForgotPasswordWidget.php:51`). Protegge due moduli aperti agli anonimi: uno crea utenti, l'altro manda email.

## Input

- `AuthThrottleScope $scope`: `Register` (5 invii per email) o `ForgotPassword` (3 invii per email); `MAX_PER_IP` = 10 per entrambi.
- `string $email`: come digitata (anche vuota o non valida).
- `?string $ip`: IP del chiamante; `null` vale `unknown`.

## Output

- `int`: secondi da attendere; `0` = invio consentito **e già conteggiato**; `>= 1` = bloccato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-AUTH-THROTTLE-INV-1 | Ogni chiamata consentita conta in entrambe le finestre (IP ed email, se l'email non è vuota) e ritorna `0`; il limite per email scatta anche cambiando IP (righe 28-45). | `USER-AUTH-THROTTLE-INV-1` |
| USER-AUTH-THROTTLE-INV-2 | Oltre `maxPerEmail()` per email o `MAX_PER_IP` per IP ritorna almeno 1 secondo; quando blocca ritorna subito, senza contare l'invio bloccato (righe 36-38). | `USER-AUTH-THROTTLE-INV-2` |
| USER-AUTH-THROTTLE-INV-3 | L'email è normalizzata (`trim` + minuscolo) e i due scope sono separati: `Mario@Example.org` e `mario@example.org` condividono il contatore, `register` e `forgot-password` no (righe 28-31, 50). | `USER-AUTH-THROTTLE-INV-3` |
| USER-AUTH-THROTTLE-INV-4 | Le chiavi del rate limiter contengono solo l'hash `sha256` di IP ed email (`auth-submit:<scope>:<ip\|email>:<hash>`): in cache non restano dati personali in chiaro (riga 50). | `USER-AUTH-THROTTLE-INV-4` |

Test: `tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php` (store `array`, nessun database).
(Il vecchio ID `AUTH-SUBMIT-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-AUTH-THROTTLE-INV-*`, già nei test.)

## Effetti collaterali

1. Lettura dei contatori (`RateLimiter::tooManyAttempts`, `availableIn`) per la chiave IP e, se c'è un'email, per la chiave email.
2. Se nessuna finestra è piena: `RateLimiter::hit` su ogni chiave per `AuthThrottleScope::DECAY_SECONDS` (600 s).

Solo cache (store di default). Nessun database, nessuna coda, nessuna email, nessuna chiamata esterna.

## Errori

- Nessuna eccezione propria: un invio bloccato è un valore di ritorno (`>= 1`), non un errore. Un errore dello store di cache risale al chiamante.

## Non fa

- Non valida l'email né il resto del modulo, non scrive utenti, non invia posta.
- Non frena il login: ha il suo conteggio dei tentativi errati in `LoginWidget`.
- Non risponde con un messaggio: il widget traduce i secondi con `user::throttle.auth_form.retry.message`.
- Non distingue invii validi e non validi (INV-1: contano tutti).

## Limiti noti

- Limite noto: l'ordine «prima il controllo, poi `getState()`» è un dovere dei chiamanti e non ha test. Oggi vale: `RegisterWidget.php:78` precede `getState()` (riga 86),
  `ForgotPasswordWidget.php:51` precede `getState()` (riga 59). Un widget nuovo che dimentica la chiamata resta aperto ai bot.
- Dietro un proxy che non propaga l'IP reale, `request()->ip()` è quello del proxy e `MAX_PER_IP` colpisce tutti insieme.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/create-client-action.md`

---
title: "CreateClientAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\CreateClientAction"
qmd: "CreateClientAction crea client OAuth2 Passport uuid secret provider users revoked redirect"
---

# CreateClientAction

Crea e salva un client OAuth2 Passport (`oauth_clients`). Codice: `app/Actions/Passport/CreateClientAction.php`.

## Input

- `string $name`, `string $redirect`: nome e URI di redirect del client; nessuna validazione nell'Action.
- `?UserContract $user = null`: proprietario; se assente `user_id` non viene valorizzato.
- `bool $personalAccess = false`, `bool $password = false`: flag del tipo di client, passati senza controlli incrociati.
- `?string $provider = null`: se assente vale `'users'`.

## Output

- `OauthClient`: il modello appena salvato, con `id` (UUID v4) e `secret` (40 caratteri casuali) in chiaro.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-CREATE-CLIENT-INV-1 | `id` è un UUID generato a ogni chiamata. Prova nel codice: `execute()`, `Str::uuid()`. Test esistente senza group: chiamata in `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:36`. | — (non dimostrato) |
| PASSPORT-CREATE-CLIENT-INV-2 | Il client nasce non revocato (`revoked = false`). Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |
| PASSPORT-CREATE-CLIENT-INV-3 | `provider` vale `'users'` quando l'argomento è `null`. Prova nel codice: `execute()`, `?? 'users'`. | — (non dimostrato) |

## Effetti collaterali

Ordine: costruzione del modello, assegnazioni, `save()` (un INSERT). Nessuna transazione esplicita, nessun evento dell'Action, nessuna coda, nessun servizio esterno. Gli eventi Eloquent del `save()` restano quelli del modello.

## Errori

- Nessuna eccezione propria. Gli errori del database si propagano.

## Non fa

- Non valida il formato di `redirect` né l'unicità del `name`.
- Non impedisce di impostare insieme `personalAccess` e `password`.
- Il `secret` è salvato così com'è (la classe non lo cifra né lo sottopone a hashing): da verificare se il modello `OauthClient` applica un cast.
- Duplica il corpo di `CreateGenericClientAction` (vedi il relativo contract): nessun codice condiviso.


---

## Fonte: `docs/contracts/create-generic-client-action.md`

---
title: "CreateGenericClientAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\CreateGenericClientAction"
qmd: "CreateGenericClientAction client OAuth2 generico personalAccess password provider uuid secret"
---

# CreateGenericClientAction

Crea e salva un client OAuth2 Passport con i flag di tipo passati dal chiamante. È la base usata da `CreatePasswordClientAction` e `CreatePersonalAccessClientAction`. Codice: `app/Actions/Passport/CreateGenericClientAction.php`.

## Input

- `string $name`, `string $redirect`.
- `bool $personalAccess`, `bool $password`: obbligatori, passati senza controlli.
- `?UserContract $user = null`, `?string $provider = null` (default `'users'`).

## Output

- `OauthClient`: modello salvato, con `id` UUID e `secret` di 40 caratteri in chiaro.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-GENERIC-CLIENT-INV-1 | `personal_access_client` e `password_client` riflettono esattamente i due argomenti. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:66`, `CreateSpecificClientActionsTest.php`. | — (non dimostrato) |
| PASSPORT-GENERIC-CLIENT-INV-2 | `id` UUID, `secret` 40 caratteri, `revoked = false`, `provider` default `'users'`. Prova nel codice: `execute()`. Test esistente senza group: nessuno sulle asserzioni specifiche. | — (non dimostrato) |

## Effetti collaterali

Un `save()` (INSERT) su `oauth_clients`. Nessuna transazione, evento, coda o servizio esterno.

## Errori

- Nessuna eccezione propria. Errori di database propagati.

## Non fa

- Non impedisce la combinazione `personalAccess = true` e `password = true`.
- Non valida `redirect`.


---

## Fonte: `docs/contracts/create-password-client-action.md`

---
title: "CreatePasswordClientAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\CreatePasswordClientAction"
qmd: "CreatePasswordClientAction client OAuth2 password grant delega CreateGenericClientAction"
---

# CreatePasswordClientAction

Crea un client OAuth2 di tipo *password grant* delegando a `CreateGenericClientAction` con `password: true` e `personalAccess: false`. Codice: `app/Actions/Passport/CreatePasswordClientAction.php`.

## Input

- `string $name`, `string $redirect`, `?UserContract $user = null`, `?string $provider = null`.

## Output

- `OauthClient`: il valore restituito da `CreateGenericClientAction::execute()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-PWD-CLIENT-INV-1 | Il client restituito ha `password_client = true` e `personal_access_client = false`. Prova nel codice: `execute()`, argomenti fissi. Test esistente senza group: `tests/Unit/Actions/Passport/CreateSpecificClientActionsTest.php:29`. | — (non dimostrato) |
| PASSPORT-PWD-CLIENT-INV-2 | Nessun comportamento proprio: tutto il resto è delegato. Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |

## Effetti collaterali

Quelli di `CreateGenericClientAction`: un INSERT su `oauth_clients`. Nessuna transazione o evento propri.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non risolve l'istanza tramite iniezione nel costruttore: usa `app(...)` a ogni chiamata.


---

## Fonte: `docs/contracts/create-personal-access-client-action.md`

---
title: "CreatePersonalAccessClientAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\CreatePersonalAccessClientAction"
qmd: "CreatePersonalAccessClientAction client OAuth2 personal access delega CreateGenericClientAction"
---

# CreatePersonalAccessClientAction

Crea un client OAuth2 di tipo *personal access* delegando a `CreateGenericClientAction` con `personalAccess: true` e `password: false`. Codice: `app/Actions/Passport/CreatePersonalAccessClientAction.php`.

## Input

- `string $name`, `string $redirect`, `?UserContract $user = null`, `?string $provider = null`.

## Output

- `OauthClient`: il valore restituito da `CreateGenericClientAction::execute()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-PAT-CLIENT-INV-1 | Il client restituito ha `personal_access_client = true` e `password_client = false`. Prova nel codice: `execute()`, argomenti fissi. Test esistente senza group: `tests/Unit/Actions/Passport/CreateSpecificClientActionsTest.php:45`. | — (non dimostrato) |

## Effetti collaterali

Quelli di `CreateGenericClientAction`: un INSERT su `oauth_clients`.

## Errori

- Nessuna eccezione propria.

## Non fa

- Il docblock della classe cita ancora `CreateClientAction` e `app(CreateClientAction::class)`: è un residuo di copia; il codice invoca `CreateGenericClientAction`.


---

## Fonte: `docs/contracts/create-socialite-user-action.md`

---
title: "CreateSocialiteUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\CreateSocialiteUserAction"
qmd: "CreateSocialiteUserAction crea record socialite_users provider provider_id user_id avatar email"
---

# CreateSocialiteUserAction

Crea il record `SocialiteUser` che collega un utente locale a un'identità del provider OAuth. Codice: `app/Actions/Socialite/CreateSocialiteUserAction.php`.

## Input

- `string $provider`, `SocialiteUserContract $oauthUser`, `UserContract $user`.

## Output

- `SocialiteUser`: il record creato da `create()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-CREATE-SU-INV-1 | Il record ha `user_id`, `provider`, `provider_id`, `name`, `email`, `avatar` presi da input e provider. Prova nel codice: `execute()`, array attributi. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:133`. | — (non dimostrato) |
| SOCIALITE-CREATE-SU-INV-2 | Il nickname non è salvato (riga commentata). Prova nel codice: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Un INSERT su `socialite_users` via `create()` (eventi Eloquent del modello). Nessuna transazione propria: quando è chiamata da `RegisterOauthUserAction` è dentro la sua transazione. Nessun evento dell'Action.

## Errori

- Nessuna eccezione propria. Una violazione di vincolo di unicità (stesso provider e stesso id) si propagherebbe dal database: non verificato se esiste un indice unico.

## Non fa

- Non controlla se il collegamento esiste già.
- Non salva il token (lo fa `RetrieveSocialiteUserAction`).


---

## Fonte: `docs/contracts/create-user-action.md`

---
title: "CreateUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\CreateUserAction"
qmd: "CreateUserAction creazione utente password hash validazione nome email log welcome stub"
---

# CreateUserAction

Crea un nuovo utente con nome, email e password hashata; include due passi che oggi sono solo log. Codice: `app/Actions/CreateUserAction.php` (namespace `Modules\User\Actions`), righe 22-77. Non è il `execute()` standard: l'entrypoint è `handle()`.

## Input

- Costruttore: `string $name`, `string $email`, `string $password`, `?array $data` (righe 29-34).

## Output

- `User` appena creato (`handle()`, riga 45).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-USER-INV-1 | Nome e email non vuoti ed email valida, altrimenti `InvalidArgumentException` alla costruzione. Prova nel codice: righe 36-42. Test esistente senza group: Test: riferimenti per nome in `tests/Unit/Actions/AdditionalActionsTest.php`, `tests/Unit/Actions/User/CreateUserActionTest.php`, `tests/Unit/QuickWins/UserQuickWinsCoverageTest.php`; non attribuiti con certezza a questa classe (esiste anche `User/CreateUserAction`). | — (non dimostrato) |
| CREATE-USER-INV-2 | La password è salvata solo come hash `Hash::make`, salvo che `$data` contenga una chiave `password` che la sovrascrive (spread dopo). Prova nel codice: righe 48-53. Test esistente senza group: come sopra. | — (non dimostrato) |
| CREATE-USER-INV-3 | `$data` può sovrascrivere anche `name` ed `email` già impostati. Prova nel codice: riga 52. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Nell'ordine: INSERT in `users` tramite `User::create`; poi `Log::info` con l'indirizzo email (riga 69) e `Log::info` di audit (riga 75). Nessuna mail, nessun evento esplicito, nessuna transazione.

## Errori

- `InvalidArgumentException` dal costruttore per nome/email vuoti o email non valida.
- Errori del database si propagano.

## Non fa

- Non invia la mail di benvenuto: `sendWelcomeEmail` scrive solo un log.
- Non scrive un audit log: `createAuditLog` scrive solo un log.
- Problema: il log in riga 69 contiene l'email (dato personale) in chiaro.
- Non è richiamabile con `execute()` dal trait `QueueableAction`: va costruita e chiamata con `handle()`.


---

## Fonte: `docs/contracts/delete-user-action.md`

---
title: "Contratto — DeleteUserAction"
type: contract
action: "Modules\\User\\Actions\\User\\DeleteUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "DeleteUserAction cancellazione utente conferma password logout delete messaggio errore hard delete token"
---

# DeleteUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/User/DeleteUserAction.php`.
Cancella **in modo fisico** l'account dell'utente che conferma con la propria password. Chiamanti: `Http/Livewire/Profile/DeleteAccount.php:49` e
`Filament/Widgets/Profile/DeleteAccountWidget.php:52`. Operazione irreversibile su dati personali. Non è il percorso di cancellazione del front office: quello è
`Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php` (marca `deleted_at`, revoca i token con [RevokeUserAccessAction](contracts-01.md); vedi [ADR 0004](decisions-01.md)).

## Input

- `Modules\User\Contracts\UserContract $user`: l'utente da cancellare. Attenzione: è `Modules\User\Contracts\UserContract`, non quello di Xot.
- `string $confirmPassword`: password in chiaro da verificare contro `users.password`.

## Output

- `array{success: bool, message: string}`: `success` falso con messaggio fisso in caso di password errata o di eccezione; vero con `Account deleted successfully`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DELETE-USER-INV-1 | Con password mancante, non stringa o non corrispondente all'hash ritorna `success = false` e il messaggio `The password you entered is incorrect` (righe 33-39). | `DELETE-USER-INV-1` |
| DELETE-USER-INV-2 | Con password errata l'utente non viene cancellato e la sessione non viene chiusa: `logout()` e `delete()` non sono raggiunti (return alla riga 35 prima della riga 42). | — (non dimostrato: il test controlla solo il valore di ritorno) |
| DELETE-USER-INV-3 | Con password corretta il logout della guard avviene **prima** della cancellazione (righe 42-43). | — (non dimostrato) |
| DELETE-USER-INV-4 | Ogni `\Exception` durante logout o cancellazione è convertita in `success = false` senza rilancio (righe 49-53). | — (non dimostrato) |

Test: `tests/Unit/Actions/User/DeleteUserActionTest.php` («returns failure when password is incorrect») prova INV-1; `tests/Unit/Actions/AdditionalActionsTest.php:49` solo istanzia la classe.

## Effetti collaterali

In quest'ordine:

1. `Hasher::check($confirmPassword, $user->password)` (lettura, nessuna scrittura).
2. `Guard::logout()`: chiude la sessione dell'utente corrente.
3. `$user->delete()`: `DELETE FROM users WHERE id = ?`. I modelli utente non usano `SoftDeletes` (cercato con `rg` in `app/Models/BaseUser.php`, `User.php`, `Traits/`): la riga sparisce, e con essa i dati.

Nessuna transazione, nessun log, nessun evento propri (gli eventi Eloquent `deleting`/`deleted` del modello scattano). **Non revoca** token Passport, refresh token né remember token.

## Errori

- `\Exception` durante logout o cancellazione: assorbita e trasformata nel messaggio fisso `An error occurred while deleting the account` (INV-4). Non è registrata.

## Non fa

- Non controlla che l'utente stia cancellando se stesso: l'`$user` lo decidono i chiamanti.
- Non revoca i token e non gestisce cascate su altri dati (ticket, commenti, log di accesso).
- Non limita i tentativi di password: ogni chiamata prova l'hash.
- Non registra l'errore catturato (nessun `Log::`): una cancellazione fallita è invisibile all'operatore.

## Limiti noti

- Limite noto: i messaggi di ritorno sono stringhe inglesi fisse (righe 37, 47, 52), non chiavi di traduzione.
- Limite noto: `DeleteAccountWidget.php:52` scarta il risultato (`$result` non letto): password errata o errore non danno alcun riscontro all'utente (il Livewire `DeleteAccount.php:49-62` lo mostra).
- Se `delete()` fallisce, il logout è già avvenuto: l'utente resta disconnesso e non cancellato.
- Dopo la cancellazione fisica i token restano in `oauth_access_tokens` fino a una pulizia (non dimostrato qui il comportamento di Passport con un `user_id` inesistente).


---

## Fonte: `docs/contracts/ensure-reset-password-mail-template-action.md`

---
title: "EnsureResetPasswordMailTemplateAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\EnsureResetPasswordMailTemplateAction"
qmd: "EnsureResetPasswordMailTemplateAction template mail reset-password lingue it en de es placeholder reset_password_url DCP-285"
---

# EnsureResetPasswordMailTemplateAction

Garantisce il template `reset-password` della mail di reimpostazione password, in tutte le lingue del sito (DCP-285, D-05). Codice: `app/Actions/Auth/EnsureResetPasswordMailTemplateAction.php:20-78`.

## Input

- Nessuno.

## Output

- `MailTemplate` esistente o appena creato (riga 53).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MAIL-TPL-INV-1 | Il template è identificato da `mailable` = `SpatieEmail` e `slug` = `reset-password`; se manca viene creato con layout `base.html`. Prova nel codice: righe 24, 38-41. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-2 | Per ogni lingua in `it`, `en`, `de`, `es` il testo è scritto solo se la lingua è vuota oppure contiene ancora il default legacy e non il segnaposto URL. Prova nel codice: righe 27-30, 43-45, 56-65. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-3 | Un testo personalizzato non viene mai sovrascritto. Prova nel codice: righe 60-64. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| MAIL-TPL-INV-4 | Il salvataggio avviene solo se il modello è sporco: una seconda esecuzione a contenuto invariato non scrive. Prova nel codice: righe 49-51. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Ordine: `firstOrCreate` (eventuale INSERT), poi scrittura per lingua in memoria, poi un solo `save()` se sporco. Nessuna transazione esplicita, nessun invio di mail, nessuna coda.

## Errori

- Nessuna gestione esplicita: gli errori del database si propagano.

## Non fa

- Non invia mail né verifica che il layout `base.html` esista.
- Controlla solo il campo `html_template` per decidere se riscrivere una lingua: `subject` e `text_template` non sono valutati singolarmente (dubbio: una lingua con HTML personalizzato e `subject` vuoto resta senza oggetto).


---

## Fonte: `docs/contracts/get-authentication-log-query-action.md`

---
title: "GetAuthenticationLogQueryAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\GetAuthenticationLogQueryAction"
qmd: "GetAuthenticationLogQueryAction query builder log autenticazione authenticatable morph"
---

# GetAuthenticationLogQueryAction

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Auth/GetAuthenticationLogQueryAction.php:15-27`.

## Input

- `Model $authenticatable` (`execute`, riga 22).

## Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su `authenticatable_type` (morph class) e `authenticatable_id` (riga 24-26).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-INV-1 | Il filtro è esattamente morph class e chiave del modello; nessun altro vincolo. Prova nel codice: righe 24-26. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

## Effetti collaterali

Nessuno: solo costruzione del builder.

## Errori

- Nessuna eccezione propria.

## Non fa

- Stesso corpo di [authentication-log-query-action](contracts-01.md) e di [get-authentication-log-query-for-authenticatable-action](contracts-01.md): duplicazione da rimuovere in un intervento dedicato (non fatto qui).


---

## Fonte: `docs/contracts/get-authentication-log-query-for-authenticatable-action.md`

---
title: "GetAuthenticationLogQueryForAuthenticatableAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Authentication\\GetAuthenticationLogQueryForAuthenticatableAction"
qmd: "GetAuthenticationLogQueryForAuthenticatableAction query log autenticazione authenticatable namespace Authentication"
---

# GetAuthenticationLogQueryForAuthenticatableAction

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php:12-25`.

## Input

- `Model $authenticatable` (`execute`, riga 19).

## Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su morph class e chiave (righe 21-23).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-FOR-AUTH-INV-1 | Il filtro è esattamente morph class e chiave del modello. Prova nel codice: righe 21-23. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Corpo identico a [authentication-log-query-action](contracts-01.md) e a [get-authentication-log-query-action](contracts-01.md): tre copie, da consolidare in un intervento dedicato (non fatto qui).


---

## Fonte: `docs/contracts/get-current-device-action.md`

---
title: "GetCurrentDeviceAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\GetCurrentDeviceAction"
qmd: "GetCurrentDeviceAction dispositivo corrente user agent mobile_id Jenssegers Agent device platform browser firstOrCreate"
---

# GetCurrentDeviceAction

Trova o crea la riga `Device` del dispositivo che sta facendo la richiesta, e ne aggiorna browser e versione. Codice: `app/Actions/GetCurrentDeviceAction.php:14-92`.

## Input

- `?string $mobileId`: identificativo del dispositivo mobile, se disponibile (`execute`, riga 26).
- Dipendenze iniettate: `Agent` (user agent) e `Device` (modello).

## Output

- `Device` (riga 42 con `mobile_id`, riga 51 senza).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DEVICE-INV-1 | Con `$mobileId` non null il dispositivo si cerca per `mobile_id`; con stringa vuota (anche `"0"`) lancia `InvalidArgumentException`. Prova nel codice: righe 31-36. Test esistente senza group: `tests/Unit/Actions/GetCurrentDeviceActionTest.php`, `tests/Unit/Actions/User/UserMiscActionsTest.php` (riferimento alla classe). | — (non dimostrato) |
| DEVICE-INV-2 | Senza `$mobileId` il dispositivo si cerca per tutti i dati di `getDeviceInfo()`. Prova nel codice: righe 45-46. Test esistente senza group: come sopra. | — (non dimostrato) |
| DEVICE-INV-3 | Ad ogni chiamata browser, versione e robot sono riscritti sulla riga trovata. Prova nel codice: righe 40, 49, 84-90. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Due scritture per chiamata: `firstOrCreate` (eventuale INSERT) e `update` (UPDATE). Nessuna transazione, nessun evento esplicito.

## Errori

- `InvalidArgumentException` per `mobileId` vuoto.
- Il controllo `RuntimeException` su `null` (righe 37-39, 46-48) non è raggiungibile: `firstOrCreate` non restituisce `null`.

## Non fa

- Non associa il dispositivo all'utente.
- Il ramo senza `mobileId` cerca per tutti i campi: un cambio di versione del browser crea una nuova riga invece di aggiornare la vecchia (conseguenza del criterio di ricerca, da verificare in base ai dati reali).


---

## Fonte: `docs/contracts/get-domain-allow-list-action.md`

---
title: "GetDomainAllowListAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-12-16
action: "Modules\\User\\Actions\\Socialite\\GetDomainAllowListAction"
qmd: "GetDomainAllowListAction allowlist domini socialite config domain_allowlist login SSO"
---

# GetDomainAllowListAction

Restituisce la lista dei domini ammessi al login SSO: `config('socialite.domain_allowlist')` **piu'** la `domain_whitelist` del provider attivo in `sso_providers` agganciato per solo `name` normalizzato (trim/minuscolo, anche su righe gia' salvate) quando il provider e' noto (#121; `type` e' la categoria e unirebbe le whitelist di gestori diversi). Senza provider noto, unione di tutti i provider attivi (compatibilita' legacy). Codice: `app/Actions/Socialite/GetDomainAllowListAction.php`.

## Input

- Nessuno. Riceve per iniezione `Illuminate\Support\Arr`, usato per `wrap()`.

## Output

- `array<int, string>`: lista indicizzata. Vuota se la config è assente o di tipo non gestito.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-ALLOW-INV-1 | Una stringa diventa lista di un elemento. Prova nel codice: `execute()`, ramo `is_string`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:31`. | — (non dimostrato) |
| SOCIALITE-ALLOW-INV-3 | `hasConfiguredAllowList()` distingue filtro mai scritto da filtro scritto ma effettivamente vuoto (voci invalide/disattivate): il secondo chiude cancello e ruoli, non riapre a ogni dominio (#121, quarto giro). | `SsoProviderAdversarialTest` |
| SOCIALITE-ALLOW-INV-2 | Elementi non scalari né `Stringable` sono scartati; resta una lista indicizzata. Prova nel codice: `execute()`, `array_filter`. Test esistente senza group: `SocialiteUtilityActionsTest.php:39,47`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Normalizza ogni voce (config stringa/lista e tabella) con `SsoProvider::normalizeDomain()`: trim, minuscolo, `@` iniziale e punto finale tolti, voci non-dominio scartate, `*` conservata come «tutti i domini».
- Chiamante in produzione: `IsUserAllowedAction`.


---

## Fonte: `docs/contracts/get-exclusions-configuration-action.md`

---
title: "GetExclusionsConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetExclusionsConfigurationAction"
qmd: "GetExclusionsConfigurationAction filament-shield exclude risorse pagine widget esclusioni config"
---

# GetExclusionsConfigurationAction

Nome file storico: la classe si chiamava `ResolveExclusionsConfigurationAction` e il docblock di `GetExclusionsConfigurationAction` cita ancora `docs/contracts/get-exclusions-configuration-action.md`.

Legge da `config/filament-shield.php` la configurazione delle esclusioni (generale, risorse, pagine, widget) e la normalizza. Codice: `app/Actions/Shield/GetExclusionsConfigurationAction.php`.

## Input

- Nessuno in `execute()`. I metodi pubblici `enableGeneralExclude()` e `disableGeneralExclude()` non hanno parametri.

## Output

- `execute()`: array con `general_exclude_enabled` (bool), `excluded_resources`, `excluded_pages`, `excluded_widgets` (`list<string>`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-EXCL-INV-1 | Un valore non booleano di `exclude.enabled` diventa `true`. Prova nel codice: `isGeneralExcludeEnabled()`. | — (non dimostrato) |
| SHIELD-EXCL-INV-2 | Liste non-array diventano `[]`; gli elementi non stringa sono scartati; le chiavi sono rinumerate. Prova nel codice: `getExcluded*()`. | — (non dimostrato) |

## Effetti collaterali

- `execute()`: nessuno.
- `enableGeneralExclude()` / `disableGeneralExclude()`: modificano in memoria `config('filament-shield.exclude.enabled')` per la durata della richiesta. Non scrivono su file.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non persiste le modifiche su disco.
- Nessun chiamante in produzione trovato nel perimetro cercato (Modules, app, Themes, routes, config).


---

## Fonte: `docs/contracts/get-filament-user-configuration-action.md`

---
title: "GetFilamentUserConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetFilamentUserConfigurationAction"
qmd: "GetFilamentUserConfigurationAction filament_user ruolo utente Filament Shield FilamentShieldData"
---

# GetFilamentUserConfigurationAction

Nome file storico: la classe si chiamava `ResolveFilamentUserConfigurationAction` e il docblock di `GetFilamentUserConfigurationAction` cita ancora `docs/contracts/get-filament-user-configuration-action.md`.

Riassume la configurazione del ruolo "filament user" di Shield, leggendola da `FilamentShieldData`. Codice: `app/Actions/Shield/GetFilamentUserConfigurationAction.php`.

## Input

- Nessuno.

## Output

- `array{enabled: bool, name: string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-FILAMENT-USER-INV-1 | `enabled` è `false` se la proprietà manca o è null. Prova nel codice: `execute()`, `?? false`. | — (non dimostrato) |
| SHIELD-FILAMENT-USER-INV-2 | `name` vale `'Filament User'` se la proprietà manca. Prova nel codice: `execute()`, `?? 'Filament User'`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: sola lettura del Data.

## Errori

- Nessuna eccezione propria.

## Non fa

- I metodi `toBoolean()` e `toString()` sono identità con tipo: non aggiungono controllo.
- Non è stato riletto `FilamentShieldData` (sorgente dei valori): fuori da questo contract.
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/get-guard-action.md`

---
title: "GetGuardAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetGuardAction"
qmd: "GetGuardAction guard autenticazione filament auth guard config StatefulGuard"
---

# GetGuardAction

Restituisce il guard di autenticazione indicato da `config('filament.auth.guard')`. Codice: `app/Actions/Socialite/GetGuardAction.php`.

## Input

- Nessuno.

## Output

- `StatefulGuard|Guard`: il guard risolto con `auth()->guard()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-GUARD-INV-1 | Il nome del guard deve essere una stringa. Prova nel codice: `Assert::string()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:102`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- `AssertionFailedException` se la configurazione non è stringa.
- Un nome di guard sconosciuto: comportamento di Laravel, non verificato qui.

## Non fa

- Non è usato in produzione nel perimetro cercato. Il guard di `GetShieldAuthenticationConfigurationAction` è invece hardcoded a `'web'`.


---

## Fonte: `docs/contracts/get-login-history-action.md`

---
title: "GetLoginHistoryAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Login\\GetLoginHistoryAction"
qmd: "GetLoginHistoryAction storico accessi bucket giorno mese authentication_logs Pulse granularity max bucket"
---

# GetLoginHistoryAction

Serie storica degli accessi, bucket per giorno o per mese, letta da `authentication_logs`. Codice: `app/Actions/Login/GetLoginHistoryAction.php:23-113`.

## Input

- `?CarbonImmutable $since`: inizio della serie; se nullo parte dal giorno del primo log (righe 46-55).
- `string $granularity`: `day` o `month` (riga 36).

## Output

- `array{labels: list<string>, data: list<int>}`: un bucket per giorno o mese fino a ora, con zeri dove non ci sono accessi (righe 90-110).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-HIST-INV-1 | Granularità diverse da `day` e `month` sono rifiutate con `InvalidArgumentException`. Prova nel codice: righe 36-40. Test esistente senza group: `tests/Feature/Actions/GetLoginHistoryActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| LOGIN-HIST-INV-2 | Sono contate tutte le righe con timestamp valorizzato, anche con `login_successful` false. Prova nel codice: righe 61-71, docblock righe 17-19. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-3 | I bucket sono continui: ogni giorno o mese tra inizio e ora compare, anche se vuoto. Prova nel codice: righe 90-110. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-4 | Oltre 5000 bucket l'Action lancia `InvalidArgumentException` (il messaggio cita solo il giorno, ma il limite vale per entrambe le granularità). Prova nel codice: righe 91-96. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Sola lettura: un `min()` (se `since` manca) e un `pluck()` sul timestamp. Nessuna scrittura.

## Errori

- `InvalidArgumentException` per granularità non valida, configurazione non valida (ereditata da `GetLoginLogQuery`) e serie oltre 5000 bucket.

## Non fa

- Non aggrega in SQL: la scansione è in PHP (commento ponytail righe 59-60).
- Non filtra per esito del login.
- Non usa il fuso di `user.login-monitoring.timezone`: i bucket sono sul timestamp UTC della colonna.


---

## Fonte: `docs/contracts/get-login-redirect-route-action.md`

---
title: "GetLoginRedirectRouteAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetLoginRedirectRouteAction"
qmd: "GetLoginRedirectRouteAction rotta redirect dopo login socialite dashboard filament admin"
---

# GetLoginRedirectRouteAction

Restituisce il nome di rotta verso cui reindirizzare dopo il login SSO. Codice: `app/Actions/Socialite/GetLoginRedirectRouteAction.php`.

## Input

- Nessuno.

## Output

- `string`: sempre `'filament.admin.pages.dashboard'`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGIN-ROUTE-INV-1 | Il valore è costante. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:108`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione.

## Non fa

- Ignora la configurazione `filament-socialite.login_redirect_route` (riga commentata).
- Nessun chiamante in produzione nel perimetro cercato. Il redirect effettivo del login è in `LoginUserAction` (`redirect()->intended('/')`).


---

## Fonte: `docs/contracts/get-login-stats-action.md`

---
title: "GetLoginStatsAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Login\\GetLoginStatsAction"
qmd: "GetLoginStatsAction statistiche accessi oggi ieri 7 giorni 30 giorni variazione percentuale trend fuso orario"
---

# GetLoginStatsAction

Statistiche di accesso per il widget di monitoraggio: totale, oggi, ieri, ultimi 7 e 30 giorni, variazione e trend a 7 giorni. Codice: `app/Actions/Login/GetLoginStatsAction.php:10-126`.

## Input

- Nessuno: legge la config `user.login-monitoring` (modello, colonna, fuso) tramite `GetLoginLogQuery`.

## Output

- `array` con `total`, `today`, `yesterday`, `last_7_days`, `last_30_days`, `previous_7_days`, `change_percentage` (float), `trend` (7 interi), `labels` (7 stringhe `d/m`) (righe 98-125).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-STATS-INV-1 | Ogni conteggio è un numero di righe del modello configurato con colonna non nulla. Prova nel codice: righe 59, 65-68, 99. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-2 | Se entrambi i periodi valgono 0 la variazione è `0.0`; se il periodo precedente è 0 è `100.0`; altrimenti variazione arrotondata a due decimali. Prova nel codice: righe 89-96. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-3 | Le finestre sono calcolate sui giorni locali del fuso configurato e convertite in UTC per il confronto. Prova nel codice: righe 38-52. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-4 | Nessuna cache: scelta esplicita per evitare fughe fra tenant (righe 54-58). Prova nel codice: righe 54-58. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Sola lettura: 13 query di conteggio (7 per il trend, più last 7, previous 7, totale, oggi, ieri, ultimi 30).

## Errori

- Nessuna gestione esplicita; eccezioni della configurazione (ereditate da `GetLoginLogQuery`) e del database si propagano.

## Non fa

- Non conta gli utenti distinti: il docblock (righe 17-19) dice "each user is counted once", ma il codice conta le righe di `authentication_logs`. Il contratto descrive il codice; la discrepanza va risolta nel docblock o nel codice.


---

## Fonte: `docs/contracts/get-missing-provider-settings-action.md`

---
title: "GetMissingProviderSettingsAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetMissingProviderSettingsAction"
qmd: "GetMissingProviderSettingsAction variabili ambiente mancanti provider OAuth client_id client_secret redirect segnaposto DCP-271"
---

# GetMissingProviderSettingsAction

Elenca le variabili d'ambiente che mancano, o sono segnaposto, perché un provider OAuth sia utilizzabile. Codice: `app/Actions/Socialite/GetMissingProviderSettingsAction.php`.

## Input

- `string $provider`: chiave di `config/services.php`.

## Output

- `list<string>`: nomi delle variabili da impostare, nell'ordine `CLIENT_ID`, `CLIENT_SECRET`, `REDIRECT_URI` con prefisso del provider in maiuscolo (es. `GOOGLE_CLIENT_ID`). Vuota se il provider è configurato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-MISSING-ENV-INV-1 | Una chiave è "reale" solo se è stringa, non vuota dopo `trim` e non corrisponde al pattern segnaposto. Prova nel codice: `isRealValue()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:27,34,47`. | — (non dimostrato) |
| SOCIALITE-MISSING-ENV-INV-2 | Lista vuota se e solo se tutte e tre le chiavi sono reali. Prova nel codice: `execute()`. Test esistente senza group: `ProviderSettingsActionsTest.php:47`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: sola lettura di config.

## Errori

- Nessuna eccezione. Config assente: tutte le variabili risultano mancanti.

## Non fa

- Non verifica le credenziali presso il provider.
- Il pattern segnaposto (`your-`, `xxx`, `changeme`, ...) è una lista chiusa nel codice.
- Chiamanti in produzione: `ValidateProviderAction`, `IsProviderConfiguredAction`.


---

## Fonte: `docs/contracts/get-new-password-action.md`

---
title: "GetNewPasswordAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\User\\GetNewPasswordAction"
qmd: "GetNewPasswordAction nuova password temporanea pronunciabile hash salvataggio utente una sola volta"
---

# GetNewPasswordAction

Genera una nuova password temporanea pronunciabile, ne salva l'hash sull'utente e restituisce il valore in chiaro da comunicare una sola volta. Codice: `app/Actions/User/GetNewPasswordAction.php:14-34`.

## Input

- `UserContract $record`: deve essere un `Model` (riga 24).

## Output

- `string`: la password in chiaro, lunga 12 caratteri (riga 26).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NEW-PWD-INV-1 | Sul modello è salvato solo l'hash `Hash::make`, mai il valore in chiaro. Prova nel codice: righe 28-30. Test esistente senza group: `tests/Unit/Actions/User/GetNewPasswordActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| NEW-PWD-INV-2 | Il valore restituito è quello generato da `GetPronounceablePasswordAction` (Xot) con lunghezza 12. Prova nel codice: riga 26. Test esistente senza group: come sopra. | — (non dimostrato) |
| NEW-PWD-INV-3 | Un record che non è un `Model` lancia `InvalidArgumentException`. Prova nel codice: riga 24. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Un `save()` sul modello (eventi Eloquent inclusi). Nessuna transazione, nessuna notifica, nessuna invalidazione di sessioni.

## Errori

- `InvalidArgumentException` (Webmozart Assert) se il record non è un `Model`.

## Non fa

- Non notifica l'utente: il chiamante deve comunicare la password.
- Non imposta scadenza né `is_otp`.


---

## Fonte: `docs/contracts/get-notifiable-email-action.md`

---
title: "GetNotifiableEmailAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\GetNotifiableEmailAction"
qmd: "GetNotifiableEmailAction indirizzo email notifica reset password verifica getEmailForPasswordReset attributo email"
---

# GetNotifiableEmailAction

Nome file storico: la classe si chiamava `ResolveNotifiableEmailAction` e il docblock di `GetNotifiableEmailAction` cita ancora `docs/contracts/get-notifiable-email-action.md`.

Risolve l'indirizzo a cui spedire le email di autenticazione (reset password, verifica email). Codice: `app/Actions/Auth/GetNotifiableEmailAction.php:18-40`.

## Input

- `Model $notifiable` (`execute`, riga 22).

## Output

- `?string`: l'indirizzo, oppure `null` se il modello non ne ha.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-EMAIL-INV-1 | Se il modello espone `getEmailForPasswordReset()` il suo valore ha la precedenza sull'attributo `email`. Prova nel codice: righe 24-29. Test esistente senza group: `tests/Unit/Actions/Auth/GetNotifiableEmailActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| RESOLVE-EMAIL-INV-2 | Un valore non stringa lancia un'eccezione (`Webmozart Assert`) e la mail non parte. Prova nel codice: righe 26, 36. Test esistente senza group: come sopra. | — (non dimostrato) |
| RESOLVE-EMAIL-INV-3 | Senza metodo e senza attributo `email` valorizzato il risultato è `null`. Prova nel codice: righe 31-33. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- `InvalidArgumentException` (Webmozart Assert) se il valore non è stringa.

## Non fa

- Non valida il formato dell'indirizzo.
- Incoerenza: il docblock (riga 15) promette `null` quando il modello non ha un indirizzo, ma se `getEmailForPasswordReset()` esiste e restituisce `null` l'`Assert::string` lancia (riga 26). Il contratto segue il codice; la discrepanza va sistemata in un intervento dedicato.


---

## Fonte: `docs/contracts/get-permission-model-action.md`

---
title: "GetPermissionModelAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\GetPermissionModelAction"
qmd: "GetPermissionModelAction modello permessi spatie permission config classe esistente"
---

# GetPermissionModelAction

Restituisce il nome della classe modello dei permessi, da config, con default Spatie. Codice: `app/Actions/GetPermissionModelAction.php:11-24`.

## Input

- Nessuno: legge `permission.models.permission`.

## Output

- `class-string`: il valore configurato o `Spatie\Permission\Models\Permission` (righe 20-23).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PERM-MODEL-INV-1 | Senza config il risultato è `Spatie\Permission\Models\Permission`. Prova nel codice: riga 20. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| PERM-MODEL-INV-2 | Il valore deve essere una stringa e una classe esistente, altrimenti eccezione Webmozart. Prova nel codice: righe 20-21. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- `InvalidArgumentException` (Webmozart Assert) se il valore non è stringa o la classe non esiste.

## Non fa

- Non verifica che la classe estenda `Permission`.


---

## Fonte: `docs/contracts/get-permissions-configuration-action.md`

---
title: "GetPermissionsConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetPermissionsConfigurationAction"
qmd: "GetPermissionsConfigurationAction prefissi permessi entità resource page widget custom_permissions HasShieldPermissions"
---

# GetPermissionsConfigurationAction

Nome file storico: la classe si chiamava `ResolvePermissionsConfigurationAction` e il docblock di `GetPermissionsConfigurationAction` cita ancora `docs/contracts/get-permissions-configuration-action.md`.

Raccoglie in un array la configurazione di permessi ed entità di Filament Shield (prefissi, flag di entità, modelli Role/Permission) e fornisce due helper per i permessi delle singole risorse. Codice: `app/Actions/Shield/GetPermissionsConfigurationAction.php`.

## Input

- `execute()`: nessuno.
- `doesResourceHaveCustomPermissions(string $resourceClass)`, `getResourcePermissionPrefixes(string $resourceFQCN)`: FQCN di una risorsa Filament.

## Output

- `execute()`: array con 13 chiavi (prefissi `list<string>`, prefissi page/widget `string`, flag entità `bool`, `generator_option`, `role_policy_registered`, `role_model`, `permission_model`, `role_resource_exists`).
- `doesResourceHaveCustomPermissions()`: `bool`; `false` se la classe non esiste.
- `getResourcePermissionPrefixes()`: `list<string>`: prefissi della risorsa se implementa `HasShieldPermissions`, altrimenti quelli generali.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-PERM-CFG-INV-1 | Ogni flag di entità non booleano ricade sul default (`true`, tranne `custom_permissions` che vale `false`). Prova nel codice: metodi `is*EntityEnabled()`. | — (non dimostrato) |
| SHIELD-PERM-CFG-INV-2 | Una risorsa senza `HasShieldPermissions` usa i prefissi generali. Prova nel codice: `getResourcePermissionPrefixes()`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: letture di configurazione e un controllo di esistenza file (`role_resource_exists`).

## Errori

- Nessuna eccezione propria. Le classi in `class_implements` sono protette da `class_exists`.

## Non fa

- `role_resource_exists` cerca il file in `base_path('Modules/User/app/Filament/Resources/RoleResource.php')`: percorso diverso da quello usato in `GetShieldResourceConfigurationAction` (`app_path(...)`). Da verificare quale sia quello reale.
- `doesResourceHaveCustomPermissions()` duplica la logica di `ShieldUtilsAction`.
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/get-post-login-url-action.md`

---
title: "GetPostLoginUrlAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\GetPostLoginUrlAction"
qmd: "GetPostLoginUrlAction pagina dopo login area-personale post_login_path locale localizeURL tenant"
---

# GetPostLoginUrlAction

Restituisce la pagina d'arrivo dopo login e registrazione quando nessuna pagina l'ha richiesta: l'area personale localizzata. Codice: `app/Actions/Auth/GetPostLoginUrlAction.php:21-39`.

## Input

- Nessuno: legge la lingua corrente e la config.

## Output

- `string`: URL localizzato con `LaravelLocalization::localizeURL` (riga 37).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| POST-LOGIN-INV-1 | Se la lingua corrente non è tra quelle supportate si usa `app.locale` (default `it`). Prova nel codice: righe 28-31. Test esistente senza group: `tests/Feature/Auth/AuthFlowRedirectsTest.php` e `tests/Unit/Filament/Widgets/Auth/LoginWidgetLocalizationTest.php` (riferimento alla classe). | — (non dimostrato) |
| POST-LOGIN-INV-2 | Il percorso è letto da `auth.post_login_path`, con default `/area-personale`. Prova nel codice: righe 35-37. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non verifica che la pagina di arrivo esista né che l'utente sia autenticato.
- Incoerenza da correggere: il docblock (riga 18) cita la chiave `xra.post_login_path`, mentre il codice legge `auth.post_login_path` (riga 35). Il contratto segue il codice.


---

## Fonte: `docs/contracts/get-provider-buttons-action.md`

---
title: "GetProviderButtonsAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetProviderButtonsAction"
qmd: "GetProviderButtonsAction pulsanti provider socialite segnaposto lista vuota"
---

# GetProviderButtonsAction

Dovrebbe restituire i pulsanti di login per i provider. Oggi restituisce sempre una lista vuota. Codice: `app/Actions/Socialite/GetProviderButtonsAction.php`.

## Input

- Nessuno.

## Output

- `array<int, never>`: sempre `[]`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-BUTTONS-INV-1 | Il risultato è sempre vuoto. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:114`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione.

## Non fa

- Non genera pulsanti: è un segnaposto. Nessun chiamante in produzione nel perimetro cercato.


---

## Fonte: `docs/contracts/get-provider-redirect-uri-action.md`

---
title: "GetProviderRedirectUriAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetProviderRedirectUriAction"
qmd: "GetProviderRedirectUriAction URI callback OAuth lingua predefinita route oauth.callback locale"
---

# GetProviderRedirectUriAction

Restituisce l'URI di callback da registrare presso il provider, costruito nella lingua predefinita e non in quella della pagina. Codice: `app/Actions/Socialite/GetProviderRedirectUriAction.php`.

## Input

- `string $provider`.

## Output

- `string`: URL assoluto della rotta `oauth.callback` con il provider.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REDIRECT-URI-INV-1 | L'URI è generato con la lingua predefinita di `LaravelLocalization`. Prova nel codice: `execute()`, `setLocale`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:86-87`. | — (non dimostrato) |
| SOCIALITE-REDIRECT-URI-INV-2 | La lingua corrente è ripristinata anche se `route()` lancia eccezione (`finally`). Prova nel codice: `execute()`, `try/finally`. | — (non dimostrato) |

## Effetti collaterali

Modifica temporanea della locale globale dell'applicazione durante la generazione dell'URL; ripristinata in `finally`.

## Errori

- `RouteNotFoundException` (da `route()`) se `oauth.callback` non esiste: si propaga.

## Non fa

- Non verifica che l'URI sia accettato dal provider.
- Il test `ProviderSettingsActionsTest.php:95` controlla il sorgente della classe con una stringa: copertura fragile.


---

## Fonte: `docs/contracts/get-provider-scopes-action.md`

---
title: "GetProviderScopesAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetProviderScopesAction"
qmd: "GetProviderScopesAction scope OAuth provider config services scopes normalizzazione"
---

# GetProviderScopesAction

Restituisce gli scope OAuth configurati per un provider in `config('services.<provider>.scopes')`. Codice: `app/Actions/Socialite/GetProviderScopesAction.php`.

## Input

- `string $provider`.

## Output

- `array<int, string>`: lista indicizzata; vuota se mancante o non array.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SCOPES-INV-1 | Scalari e `Stringable` sono convertiti in stringa; `null` e altri tipi sono scartati. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:71,79`. | — (non dimostrato) |
| SOCIALITE-SCOPES-INV-2 | Scope mancanti: `[]`. Prova nel codice: `execute()`. Test esistente senza group: stesso file. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione.

## Non fa

- Non applica scope di default per provider.
- Nessun chiamante in produzione nel perimetro cercato.


---

## Fonte: `docs/contracts/get-provider-setup-guide-action.md`

---
title: "GetProviderSetupGuideAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetProviderSetupGuideAction"
qmd: "GetProviderSetupGuideAction guida configurazione provider OAuth console redirect localhost Google LAN DCP-271"
---

# GetProviderSetupGuideAction

Prepara i segnaposto del testo di guida `user::auth.provider-setup-guide`: nome del provider, variabili mancanti, console per creare le credenziali, URI da registrare, pagina del back office. Codice: `app/Actions/Socialite/GetProviderSetupGuideAction.php`.

## Input

- `string $provider`, `list<string> $missing` (output di `GetMissingProviderSettingsAction`).

## Output

- `array<string, string>` con le chiavi `provider`, `missing`, `console`, `redirect`, `admin`, `hint`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-SETUP-GUIDE-INV-1 | Per Google un redirect con IP, senza dominio o non https è sostituito con `http://localhost[:porta]` e `hint` contiene il testo LAN. Prova nel codice: `execute()`, `isAcceptedByGoogle()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-2 | `provider` è l'etichetta nota o `ucfirst`; `console` è vuota per i provider sconosciuti. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-SETUP-GUIDE-INV-3 | `admin` è vuoto se la rotta del back office non esiste (`Route::has`). Prova nel codice: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Nessuno sullo stato. Chiama `GetProviderRedirectUriAction`, che cambia temporaneamente la locale.

## Errori

- `InvalidArgumentException`/`AssertionFailedException` se la traduzione non è stringa.

## Non fa

- Non scrive i file di lingua: il testo vive in `Lang`.
- Il dato sul caso LAN di Google è una regola di dominio: se Google cambia la policy, va aggiornata qui.


---

## Fonte: `docs/contracts/get-shield-authentication-configuration-action.md`

---
title: "GetShieldAuthenticationConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetShieldAuthenticationConfigurationAction"
qmd: "GetShieldAuthenticationConfigurationAction guard auth provider HasRoles Filament Shield class_uses"
---

# GetShieldAuthenticationConfigurationAction

Nome file storico: la classe si chiamava `ResolveShieldAuthenticationConfigurationAction` e il docblock di `GetShieldAuthenticationConfigurationAction` cita ancora `docs/contracts/get-shield-authentication-configuration-action.md`.

Riassume guard e modello di autenticazione usati da Filament Shield. Codice: `app/Actions/Shield/GetShieldAuthenticationConfigurationAction.php`.

## Input

- Nessuno.

## Output

- `array{auth_guard: string, auth_provider_fqcn: string, auth_provider_configured: bool}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-AUTH-CFG-INV-1 | `auth_guard` è sempre `'web'`. Prova nel codice: `getFilamentAuthGuard()`. | — (non dimostrato) |
| SHIELD-AUTH-CFG-INV-2 | `auth_provider_configured` è `true` solo se la classe esiste e usa direttamente il trait `HasRoles`. Prova nel codice: `isAuthProviderConfigured()`. | — (non dimostrato) |
| SHIELD-AUTH-CFG-INV-3 | Se `fqcn` non è stringa, vale `Illuminate\Foundation\Auth\User`. Prova nel codice: `getAuthProviderFQCN()`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Il guard è hardcoded a `'web'` e non legge `filament.auth.guard` (che invece usa `GetGuardAction`): possibile incoerenza da verificare.
- `class_uses()` non vede i trait ereditati dal parent: un modello che eredita `HasRoles` da una classe base risulta "non configurato".
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/get-shield-resource-configuration-action.md`

---
title: "GetShieldResourceConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetShieldResourceConfigurationAction"
qmd: "GetShieldResourceConfigurationAction shield_resource slug navigazione sort badge gruppo ricerca globale"
---

# GetShieldResourceConfigurationAction

Nome file storico: la classe si chiamava `ResolveShieldResourceConfigurationAction` e il docblock di `GetShieldResourceConfigurationAction` cita ancora `docs/contracts/get-shield-resource-configuration-action.md`.

Riassume la configurazione della risorsa Shield (slug, navigazione, ricerca globale) e verifica se la RoleResource è pubblicata. Codice: `app/Actions/Shield/GetShieldResourceConfigurationAction.php`.

## Input

- Nessuno.

## Output

- `array{slug: string, published: bool, navigation_registered: bool, navigation_sort: int, navigation_badge: bool, navigation_group: bool, globally_searchable: bool}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-RES-CFG-INV-1 | `slug` vale `'shield'` se la configurazione non è stringa. Prova nel codice: `execute()`. | — (non dimostrato) |
| SHIELD-RES-CFG-INV-2 | `published` è vero se il file `app/Filament/Resources/Shield/RoleResource.php` esiste. Prova nel codice: `isResourcePublished()`. | — (non dimostrato) |
| SHIELD-RES-CFG-INV-3 | `navigation_registered` non booleano vale `true`. Prova nel codice: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Nessuno: letture e controllo di esistenza file.

## Errori

- Nessuna eccezione propria.

## Non fa

- Il controllo di pubblicazione usa `app_path` e non `base_path` (confronta `GetPermissionsConfigurationAction`): da verificare il percorso reale.
- `isResourcePublished()` è duplicato in `ShieldUtilsAction`.
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/get-super-admin-configuration-action.md`

---
title: "GetSuperAdminConfigurationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Shield\\GetSuperAdminConfigurationAction"
qmd: "GetSuperAdminConfigurationAction super admin Filament Shield gate intercept_gate define_via_gate"
---

# GetSuperAdminConfigurationAction

Nome file storico: la classe si chiamava `ResolveSuperAdminConfigurationAction` e il docblock di `GetSuperAdminConfigurationAction` cita ancora `docs/contracts/get-super-admin-configuration-action.md`.

Riassume la configurazione del super admin di Filament Shield (abilitazione, nome, definizione via gate, stato di intercettazione del gate). Codice: `app/Actions/Shield/GetSuperAdminConfigurationAction.php`.

## Input

- Nessuno.

## Output

- `array{enabled: bool, name: string, defined_via_gate: bool, gate_interception_status: string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SHIELD-SUPER-ADMIN-INV-1 | I valori mancanti valgono: `enabled` e `defined_via_gate` `false`, `name` `'Super Admin'`, `gate_interception_status` `'block'`. Prova nel codice: `execute()`, operatori `??`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- `gate_interception_status` è una stringa libera: non è validata contro un insieme di valori ammessi.
- I metodi `toBoolean()` e `toString()` sono identità con tipo.
- Nessun chiamante in produzione trovato nel perimetro cercato.


---

## Fonte: `docs/contracts/get-user-model-attributes-from-socialite-action.md`

---
title: "GetUserModelAttributesFromSocialiteAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetUserModelAttributesFromSocialiteAction"
qmd: "GetUserModelAttributesFromSocialiteAction attributi utente da identità socialite nome cognome email validazione"
---

# GetUserModelAttributesFromSocialiteAction

Traduce l'identità OAuth in un DTO di attributi per il modello utente, con validazioni esplicite. Codice: `app/Actions/Socialite/GetUserModelAttributesFromSocialiteAction.php`.

## Input

- `string $provider`, `SocialiteUserContract $oauthUser`.

## Output

- `SocialiteUserAttributesData`: `name`, `firstName`, `lastName`, `email`, `provider`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-USER-ATTR-INV-1 | `provider` vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteCoreActionsCoverageTest.php:44`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-2 | Nome o cognome non stringa: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-3 | Email non stringa o vuota: `RuntimeException`. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:58`. | — (non dimostrato) |
| SOCIALITE-USER-ATTR-INV-4 | `firstName` coincide con `name` (nome completo), non con il primo nome. Prova nel codice: `execute()`. Test esistente senza group: `SocialiteCoreActionsCoverageTest.php:28` (riferimento). | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- `InvalidArgumentException` e `RuntimeException` come indicato sopra.

## Non fa

- Il controllo `if ($nameFieldsResolver === null)` non può essere vero: `app()` non restituisce null. È codice morto.
- Risolve i nomi con `Utils/UserNameFieldsResolver`, che duplica la logica di `GetUserNameFieldsFromSocialiteAction`.


---

## Fonte: `docs/contracts/get-user-name-fields-from-socialite-action.md`

---
title: "GetUserNameFieldsFromSocialiteAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\GetUserNameFieldsFromSocialiteAction"
qmd: "GetUserNameFieldsFromSocialiteAction nome cognome da identità OAuth NameSearchEnum email fallback reflection getRaw"
---

# GetUserNameFieldsFromSocialiteAction

Nome file storico: la classe si chiamava `ResolveUserNameFieldsFromSocialiteAction` e il docblock di `GetUserNameFieldsFromSocialiteAction` cita ancora `docs/contracts/get-user-name-fields-from-socialite-action.md`.

Ricava nome e cognome da un'identità OAuth, con tre fonti in ordine: attributo `name`, campo `name` dei dati grezzi, parte locale dell'email. Codice: `app/Actions/Socialite/GetUserNameFieldsFromSocialiteAction.php`.

## Input

- `Laravel\Socialite\Contracts\User $oauthUser`.

## Output

- `SocialiteNameFieldsData`: `name`, `firstName` (uguale a `name`), `lastName`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-NAME-FIELDS-INV-1 | Il nome viene dall'attributo `name` se produce un risultato non vuoto. Prova nel codice: `determineNameField()`. Test esistente senza group: `tests/Unit/Actions/Socialite/GetUserNameFieldsFromSocialiteActionTest.php:24,32,40`. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-2 | Il campo grezzo `name` è scartato se sembra un'email. Prova nel codice: `determineNameField()`, `FILTER_VALIDATE_EMAIL`. Test esistente senza group: stesso file. | — (non dimostrato) |
| SOCIALITE-NAME-FIELDS-INV-3 | Senza altre fonti, si usa la parte locale dell'email in formato titolo. Prova nel codice: `analyzeEmailForNameSection()`. Test esistente senza group: stesso file. | — (non dimostrato) |

## Effetti collaterali

Nessuno. Legge i dati grezzi con reflection (`getRaw()` o proprietà `user`).

## Errori

- Nessuna eccezione propria. Gli errori di reflection non sono catturati in questa classe.

## Non fa

- Nessun chiamante in produzione nel perimetro cercato: il flusso reale usa `Utils/UserNameFieldsResolver`, che contiene la stessa logica.
- Due implementazioni della stessa regola: candidata alla rimozione in una story dedicata.


---

## Fonte: `docs/contracts/get-user-teams-option-action.md`

---
title: "GetUserTeamsOptionAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Team\\GetUserTeamsOptionAction"
qmd: "GetUserTeamsOptionAction opzioni select team utente team_user placeholder authId"
---

# GetUserTeamsOptionAction

Costruisce le opzioni di una Select con i team dell'utente corrente. Codice: `app/Actions/Team/GetUserTeamsOptionAction.php:10-31`.

## Input

- Nessuno: usa l'utente della richiesta tramite `authId()` (riga 19).

## Output

- `array<int|string, string>`: placeholder `'' => '--- Select ---'` seguito da `id team => nome team` (righe 22-29).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEAMS-OPT-INV-1 | Il placeholder è sempre la prima voce. Prova nel codice: riga 22. Test esistente senza group: `tests/Unit/Actions/Team/GetUserTeamsOptionActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| TEAMS-OPT-INV-2 | Compaiono solo i team collegati tramite `team_user` all'utente corrente. Prova nel codice: riga 19. Test esistente senza group: come sopra. | — (non dimostrato) |
| TEAMS-OPT-INV-3 | Le righe orfane (team cancellato) sono saltate. Prova nel codice: riga 24. Test esistente senza group: come sopra; anche `tests/Unit/QuickWins/UserQuickWinsCoverageTest.php` (riferimento). | — (non dimostrato) |

## Effetti collaterali

Sola lettura (eager load di `team`).

## Errori

- Nessuna gestione esplicita.

## Non fa

- Non pagina: restituisce tutti i team dell'utente.
- Dubbio: se `authId()` è `null` la clausola diventa `user_id IS NULL` (comportamento di `where` con valore null), non un risultato vuoto esplicito. Da verificare.


---

## Fonte: `docs/contracts/has-verified-identity-action.md`

---
title: "Contratto — HasVerifiedIdentityAction"
type: contract
action: "Modules\\User\\Actions\\Auth\\HasVerifiedIdentityAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-11-26
tags: [contract, action, autorizzazione, identita, spid, cie]
---

# HasVerifiedIdentityAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Auth/HasVerifiedIdentityAction.php`.
Decide se un utente ha «identità verificata»: è il cancello che il middleware `app/Http/Middleware/EnsureVerifiedIdentity.php`
e i widget del progetto host usano per proteggere i flussi autenticati. Sbagliare qui significa far passare
(o bloccare) chi non dovrebbe: è un punto di autorizzazione. (Il vecchio ID `HAS-VERIFIED-INV-*` non è mai stato usato in un test: qui diventa `USER-VERIFIED-INV-*`.)

## Input

- `?Authenticatable $user`: l'utente corrente, anche `null`.

## Output

- `bool`: `true` se l'identità è verificata, `false` altrimenti. Nessuna eccezione propria.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-VERIFIED-INV-1 | Senza utente (`null`, ospite) risponde sempre `false` (riga 34). | `USER-VERIFIED-INV-1` |
| USER-VERIFIED-INV-2 | Un utente con email verificata è verificato; un utente con email non verificata e senza `auth_method` fidato (`spid`/`cie`) non lo è (righe 38-45). | `USER-VERIFIED-INV-2` |
| USER-VERIFIED-INV-3 | Un utente che ha fatto accesso con `spid` o `cie` è verificato anche con `email_verified_at` null, e `hasVerifiedEmail()` resta falso: l'email segnaposto `@noemail.local` non diventa mai «verificata» (righe 44-45). | `USER-VERIFIED-INV-3` |
| USER-VERIFIED-INV-4 | Un utente il cui modello non implementa `MustVerifyEmail` è considerato verificato (riga 38). | — (non dimostrato) |
| USER-VERIFIED-INV-5 | `auth_method` si legge dagli attributi grezzi (`getAttributes()`), mai con `getAttribute()`: su un database non migrato non scatta `preventAccessingMissingAttributes()` (riga 45). | — (non dimostrato) |

Test: `tests/Unit/Actions/Auth/HasVerifiedIdentityActionTest.php` (modelli non salvati, nessun database).

## Effetti collaterali

- Nessuno: non scrive, non chiama servizi, non usa cache. Chiama `hasVerifiedEmail()` del modello (lettura di un attributo già caricato).

## Errori

- Nessuno proprio. Il valore fidato di `auth_method` è la costante `TRUSTED_IDENTITY_METHODS = ['spid', 'cie']`: un altro valore non verifica l'utente.

## Non fa

- Non verifica l'email né invia link di verifica.
- Non controlla ruoli, permessi o `deleted_at`: un account cancellato è bloccato dal provider utenti ([BuildActiveUserProviderAction](contracts-01.md)).
- Non controlla che `auth_method` sia stato scritto da un flusso SPID/CIE reale: si fida della colonna (la scrive [UpsertUserFromDigitalIdentityAction](contracts-02.md)).

## Limiti noti

- Limite noto: INV-4 apre il cancello a ogni `Authenticatable` senza `MustVerifyEmail` (per esempio un modello utente legacy). Con il modello di progetto
  (`BaseUser`) non succede; chi introduce un altro modello autenticabile deve saperlo.
- Una modifica a `users.auth_method` da qualunque altro percorso (admin Filament, import) rende l'utente verificato senza passare dall'IdP.


---

## Fonte: `docs/contracts/hash-otp-value-action.md`

---
title: "HashOtpValueAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Otp\\HashOtpValueAction"
qmd: "HashOtpValueAction hash OTP valore one-time password Illuminate Hasher make"
---

# HashOtpValueAction

Calcola l'hash di un valore OTP con l'hasher Illuminate. Codice: `app/Actions/Otp/HashOtpValueAction.php:10-21`.

## Input

- `string $value`: il valore in chiaro (`execute`, riga 18).

## Output

- `string`: l'hash prodotto da `Hasher::make()` (riga 20).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| HASH-OTP-INV-1 | Il risultato è esattamente `make()` dell'hasher iniettato (contratto Illuminate, non il wrapper `Otp\Hasher`). Prova nel codice: righe 14-20. Test esistente senza group: `tests/Unit/Actions/Otp/OtpHashActionsTest.php` (riferimento alla classe). | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna gestione esplicita.

## Non fa

- Non salva né scade il valore.


---

## Fonte: `docs/contracts/hasteamsandusercontract.md`

---
title: "HasTeamsAndUserContract"
type: concept
tags: [hasteamsandusercontract]
created: 2026-07-14
updated: 2026-07-14
qmd: "hasteamsandusercontract hasteamsandusercontract"
issues: []
discussions: []
related:
  - "./teamcontract.md"
---

# HasTeamsAndUserContract

L'interfaccia `HasTeamsAndUserContract` estende sia `HasTeamsContract` che `UserContract`, fornendo un'unica interfaccia che combina le funzionalità di entrambe.

## Metodi

### Team Management

- `teamRole(Team $team): ?string`
  - Ottiene il ruolo dell'utente nel team specificato
  - Restituisce `null` se l'utente non appartiene al team
  - Restituisce `'owner'` se l'utente è il proprietario del team
  - Restituisce il ruolo specifico altrimenti

- `canRemoveTeamMember(Team $team, HasTeamsContract $user): bool`
  - Determina se l'utente può rimuovere un membro del team
  - Richiede che l'utente sia proprietario del team o abbia il permesso 'remove-member'

- `canUpdateTeamMember(Team $team, HasTeamsContract $user): bool`
  - Determina se l'utente può aggiornare un membro del team
  - Richiede che l'utente sia proprietario del team o abbia il permesso 'update-member'

## Interfacce Estese

- [[HasTeamsContract]] - Per la gestione dei team
- [[UserContract]] - Per la gestione degli utenti

## Implementazioni

- [[BaseUser]] - Implementazione principale dell'interfaccia

## Note Importanti

- L'interfaccia è stata creata per risolvere problemi di compatibilità tra `HasTeamsContract` e `UserContract`
- Tutti i metodi devono essere implementati rispettando i tipi di parametri e di ritorno specificati
- I metodi di gestione dei team richiedono il tipo `HasTeamsContract` per il parametro `$user`

## Collegamenti Correlati

- [[Team]]
- [[Models]]
- [[Contracts]]


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice operativo dei contratti — User"
type: index
module: User
status: active
updated: 2026-12-24
---

# Indice operativo dei contratti — User

Registro dei 78 contratti `type: contract` presenti in questa cartella (ADR 0012 di Xot). Ogni file ha le sei sezioni
canoniche (`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker `action:`; la classe
implementatrice rimanda al file con `@contract docs/contracts/<file>.md`. Copertura = invarianti il cui group Pest
esiste davvero in `tests/` del modulo (conteggio del 2026-11-27). Comandi da `laravel/`; un gruppo = una promessa:
`vendor/bin/pest Modules/User/tests --group=<ID>`.

## Accesso social e provider OAuth

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AnalyzeSocialiteEmailDomainAction | [analyze-socialite-email-domain-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\AnalyzeSocialiteEmailDomainAction` | `SOCIALITE-DOMAIN-INV-1..3` | 0/3 | — |
| CreateSocialiteUserAction | [create-socialite-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\CreateSocialiteUserAction` | `SOCIALITE-CREATE-SU-INV-1..2` | 0/2 | — |
| GetDomainAllowListAction | [get-domain-allow-list-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetDomainAllowListAction` | `SOCIALITE-ALLOW-INV-1..2` | 0/2 | — |
| GetGuardAction | [get-guard-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetGuardAction` | `SOCIALITE-GUARD-INV-1` | 0/1 | — |
| GetLoginRedirectRouteAction | [get-login-redirect-route-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetLoginRedirectRouteAction` | `SOCIALITE-LOGIN-ROUTE-INV-1` | 0/1 | — |
| GetMissingProviderSettingsAction | [get-missing-provider-settings-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetMissingProviderSettingsAction` | `SOCIALITE-MISSING-ENV-INV-1..2` | 0/2 | — |
| GetProviderButtonsAction | [get-provider-buttons-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetProviderButtonsAction` | `SOCIALITE-BUTTONS-INV-1` | 0/1 | — |
| GetProviderRedirectUriAction | [get-provider-redirect-uri-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetProviderRedirectUriAction` | `SOCIALITE-REDIRECT-URI-INV-1..2` | 0/2 | — |
| GetProviderScopesAction | [get-provider-scopes-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetProviderScopesAction` | `SOCIALITE-SCOPES-INV-1..2` | 0/2 | — |
| GetProviderSetupGuideAction | [get-provider-setup-guide-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetProviderSetupGuideAction` | `SOCIALITE-SETUP-GUIDE-INV-1..3` | 0/3 | — |
| GetUserModelAttributesFromSocialiteAction | [get-user-model-attributes-from-socialite-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetUserModelAttributesFromSocialiteAction` | `SOCIALITE-USER-ATTR-INV-1..4` | 0/4 | — |
| IsProviderConfiguredAction | [is-provider-configured-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\IsProviderConfiguredAction` | `SOCIALITE-IS-CONFIGURED-INV-1` | 0/1 | — |
| IsRegistrationEnabledAction | [is-registration-enabled-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\IsRegistrationEnabledAction` | `SOCIALITE-REG-ENABLED-INV-1` | 0/1 | — |
| IsUserAllowedAction | [is-user-allowed-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\IsUserAllowedAction` | `SOCIALITE-ALLOWED-INV-1..3` | 1/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-ALLOWED-INV-1 |
| LoginUserAction | [login-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\LoginUserAction` | `SOCIALITE-LOGIN-INV-1..4` | 3/4 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-LOGIN-INV-1 |
| LogoutUserAction | [logout-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\LogoutUserAction` | `SOCIALITE-LOGOUT-INV-1..3` | 0/3 | — |
| ProcessCallbackAction | [process-callback-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\ProcessCallbackAction` | `USER-SOCIAL-CALLBACK-INV-1..7` | 2/7 | vendor/bin/pest Modules/User/tests --group=USER-SOCIAL-CALLBACK-INV-1 |
| RedirectToLoginAction | [redirect-to-login-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\RedirectToLoginAction` | `SOCIALITE-REDIRECT-LOGIN-INV-1..3` | 0/3 | — |
| RegisterOauthUserAction | [register-oauth-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\RegisterOauthUserAction` | `SOCIALITE-REGISTER-OAUTH-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-REGISTER-OAUTH-INV-1 |
| RegisterSocialiteUserAction | [register-socialite-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\RegisterSocialiteUserAction` | `SOCIALITE-REGISTER-SU-INV-1..3` | 0/3 | — |
| GetUserNameFieldsFromSocialiteAction | [get-user-name-fields-from-socialite-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\GetUserNameFieldsFromSocialiteAction` | `SOCIALITE-NAME-FIELDS-INV-1..3` | 0/3 | — |
| RetrieveOauthUserAction | [retrieve-oauth-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\RetrieveOauthUserAction` | `SOCIALITE-RETRIEVE-OAUTH-INV-1..2` | 0/2 | — |
| RetrieveSocialiteUserAction | [retrieve-socialite-user-action.md](contracts-01.md) | `Modules\User\Actions\Socialite\RetrieveSocialiteUserAction` | `SOCIALITE-RETRIEVE-SU-INV-1..3` | 0/3 | — |
| SetDefaultRolesBySocialiteUserAction | [set-default-roles-by-socialite-user-action.md](contracts-02.md) | `Modules\User\Actions\Socialite\SetDefaultRolesBySocialiteUserAction` | `SOCIALITE-DEFAULT-ROLES-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=SOCIALITE-DEFAULT-ROLES-INV-1 |
| CreateUserAction | [socialite-create-user-action.md](contracts-02.md) | `Modules\User\Actions\Socialite\CreateUserAction` | `SOCIALITE-CREATE-USER-INV-1..3` | 0/3 | — |
| ValidateProviderAction | [validate-provider-action.md](contracts-02.md) | `Modules\User\Actions\Socialite\ValidateProviderAction` | `SOCIALITE-VALIDATE-PROVIDER-INV-1..2` | 0/2 | — |

## Registro attività

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| AuthenticationLogQueryAction | [authentication-log-query-action.md](contracts-01.md) | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` | `AUTH-LOG-QUERY-INV-1..2` | 0/2 | — |
| LogRegistrationAction | [log-registration-action.md](contracts-01.md) | `Modules\User\Actions\Activity\LogRegistrationAction` | `LOG-REG-INV-1..2` | 0/2 | — |

## Autenticazione e identità

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| BuildActiveUserProviderAction | [build-active-user-provider-action.md](contracts-01.md) | `Modules\User\Actions\Auth\BuildActiveUserProviderAction` | `USER-PROVIDER-INV-1..4` | 4/4 | vendor/bin/pest Modules/User/tests --group=USER-PROVIDER-INV-1 |
| BuildApiLoginLimitAction | [build-api-login-limit-action.md](contracts-01.md) | `Modules\User\Actions\Auth\BuildApiLoginLimitAction` | `API-LOGIN-LIMIT-INV-1..3` | 0/3 | — |
| BuildPasswordResetUrlAction | [build-password-reset-url-action.md](contracts-01.md) | `Modules\User\Actions\Auth\BuildPasswordResetUrlAction` | `PWD-URL-INV-1..4` | 0/4 | — |
| ConsumeAuthSubmissionSlotAction | [consume-auth-submission-slot-action.md](contracts-01.md) | `Modules\User\Actions\Auth\ConsumeAuthSubmissionSlotAction` | `USER-AUTH-THROTTLE-INV-1..4` | 4/4 | vendor/bin/pest Modules/User/tests --group=USER-AUTH-THROTTLE-INV-1 |
| EnsureResetPasswordMailTemplateAction | [ensure-reset-password-mail-template-action.md](contracts-01.md) | `Modules\User\Actions\Auth\EnsureResetPasswordMailTemplateAction` | `MAIL-TPL-INV-1..4` | 0/4 | — |
| GetPostLoginUrlAction | [get-post-login-url-action.md](contracts-01.md) | `Modules\User\Actions\Auth\GetPostLoginUrlAction` | `POST-LOGIN-INV-1..2` | 0/2 | — |
| HasVerifiedIdentityAction | [has-verified-identity-action.md](contracts-01.md) | `Modules\User\Actions\Auth\HasVerifiedIdentityAction` | `USER-VERIFIED-INV-1..5` | 3/5 | vendor/bin/pest Modules/User/tests --group=USER-VERIFIED-INV-1 |
| RecordAuthenticationLogAction | [record-authentication-log-action.md](contracts-01.md) | `Modules\User\Actions\Auth\RecordAuthenticationLogAction` | `USER-AUTHLOG-INV-1..4` | 2/4 | vendor/bin/pest Modules/User/tests --group=USER-AUTHLOG-INV-1 |
| RememberLoginReturnUrlAction | [remember-login-return-url-action.md](contracts-01.md) | `Modules\User\Actions\Auth\RememberLoginReturnUrlAction` | `REMEMBER-RET-INV-1..4` | 0/4 | — |
| ResendEmailVerificationAction | [resend-email-verification-action.md](contracts-01.md) | `Modules\User\Actions\Auth\ResendEmailVerificationAction` | `RESEND-VERIFY-INV-1..2` | 0/2 | — |
| GetNotifiableEmailAction | [get-notifiable-email-action.md](contracts-01.md) | `Modules\User\Actions\Auth\GetNotifiableEmailAction` | `RESOLVE-EMAIL-INV-1..3` | 0/3 | — |
| RevokeUserAccessAction | [revoke-user-access-action.md](contracts-01.md) | `Modules\User\Actions\Auth\RevokeUserAccessAction` | `USER-REVOKE-INV-1..4` | 3/4 | vendor/bin/pest Modules/User/tests --group=USER-REVOKE-INV-1 |
| StoreIntendedUrlAction | [store-intended-url-action.md](contracts-02.md) | `Modules\User\Actions\Auth\StoreIntendedUrlAction` | `STORE-INTENDED-INV-1..3` | 0/3 | — |
| UpsertUserFromDigitalIdentityAction | [upsert-user-from-digital-identity-action.md](contracts-02.md) | `Modules\User\Actions\Auth\UpsertUserFromDigitalIdentityAction` | `USER-SPID-UPSERT-INV-1..6` | 5/6 | vendor/bin/pest Modules/User/tests --group=USER-SPID-UPSERT-INV-1 |

## Token e client Passport

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| CreateClientAction | [create-client-action.md](contracts-01.md) | `Modules\User\Actions\Passport\CreateClientAction` | `PASSPORT-CREATE-CLIENT-INV-1..3` | 0/3 | — |
| CreateGenericClientAction | [create-generic-client-action.md](contracts-01.md) | `Modules\User\Actions\Passport\CreateGenericClientAction` | `PASSPORT-GENERIC-CLIENT-INV-1..2` | 0/2 | — |
| CreatePasswordClientAction | [create-password-client-action.md](contracts-01.md) | `Modules\User\Actions\Passport\CreatePasswordClientAction` | `PASSPORT-PWD-CLIENT-INV-1..2` | 0/2 | — |
| CreatePersonalAccessClientAction | [create-personal-access-client-action.md](contracts-01.md) | `Modules\User\Actions\Passport\CreatePersonalAccessClientAction` | `PASSPORT-PAT-CLIENT-INV-1` | 0/1 | — |
| RegenerateClientSecretAction | [regenerate-client-secret-action.md](contracts-01.md) | `Modules\User\Actions\Passport\RegenerateClientSecretAction` | `PASSPORT-REGEN-SECRET-INV-1..2` | 0/2 | — |
| RevokeAllUserTokensAction | [revoke-all-user-tokens-action.md](contracts-01.md) | `Modules\User\Actions\Passport\RevokeAllUserTokensAction` | `PASSPORT-REVOKE-ALL-INV-1..2` | 2/2 | vendor/bin/pest Modules/User/tests --group=PASSPORT-REVOKE-ALL-INV-1 |
| RevokeClientAction | [revoke-client-action.md](contracts-01.md) | `Modules\User\Actions\Passport\RevokeClientAction` | `PASSPORT-REVOKE-CLIENT-INV-1..3` | 0/3 | — |
| RevokeRefreshTokenAction | [revoke-refresh-token-action.md](contracts-01.md) | `Modules\User\Actions\Passport\RevokeRefreshTokenAction` | `PASSPORT-REVOKE-REFRESH-INV-1..2` | 0/2 | — |
| RevokeTokenAction | [revoke-token-action.md](contracts-01.md) | `Modules\User\Actions\Passport\RevokeTokenAction` | `PASSPORT-REVOKE-TOKEN-INV-1..3` | 0/3 | — |

## Azioni generali

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| CreateUserAction | [create-user-action.md](contracts-01.md) | `Modules\User\Actions\CreateUserAction` | `CREATE-USER-INV-1..3` | 0/3 | — |
| GetCurrentDeviceAction | [get-current-device-action.md](contracts-01.md) | `Modules\User\Actions\GetCurrentDeviceAction` | `DEVICE-INV-1..3` | 0/3 | — |
| GetPermissionModelAction | [get-permission-model-action.md](contracts-01.md) | `Modules\User\Actions\GetPermissionModelAction` | `PERM-MODEL-INV-1..2` | 0/2 | — |

## Utenti

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| DeleteUserAction | [delete-user-action.md](contracts-01.md) | `Modules\User\Actions\User\DeleteUserAction` | `DELETE-USER-INV-1..4` | 1/4 | vendor/bin/pest Modules/User/tests --group=DELETE-USER-INV-1 |
| GetNewPasswordAction | [get-new-password-action.md](contracts-01.md) | `Modules\User\Actions\User\GetNewPasswordAction` | `NEW-PWD-INV-1..3` | 0/3 | — |
| UpdateUserAction | [update-user-action.md](contracts-02.md) | `Modules\User\Actions\User\UpdateUserAction` | `UPDATE-USER-INV-1..4` | 0/4 | — |
| CreateUserAction | [user-create-user-action.md](contracts-02.md) | `Modules\User\Actions\User\CreateUserAction` | `USER-CREATE-INV-1..3` | 0/3 | — |

## Registro accessi

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|

## Login e statistiche

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetLoginHistoryAction | [get-login-history-action.md](contracts-01.md) | `Modules\User\Actions\Login\GetLoginHistoryAction` | `LOGIN-HIST-INV-1..4` | 0/4 | — |
| GetLoginStatsAction | [get-login-stats-action.md](contracts-01.md) | `Modules\User\Actions\Login\GetLoginStatsAction` | `LOGIN-STATS-INV-1..4` | 0/4 | — |
| RecordLoginPulseAction | [record-login-pulse-action.md](contracts-01.md) | `Modules\User\Actions\Login\RecordLoginPulseAction` | `PULSE-LOGIN-INV-1..2` | 0/2 | — |

## Team

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetUserTeamsOptionAction | [get-user-teams-option-action.md](contracts-01.md) | `Modules\User\Actions\Team\GetUserTeamsOptionAction` | `TEAMS-OPT-INV-1..3` | 0/3 | — |

## OTP

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| HashOtpValueAction | [hash-otp-value-action.md](contracts-01.md) | `Modules\User\Actions\Otp\HashOtpValueAction` | `HASH-OTP-INV-1` | 0/1 | — |
| OtpHashNeedsRehashAction | [otp-hash-needs-rehash-action.md](contracts-01.md) | `Modules\User\Actions\Otp\OtpHashNeedsRehashAction` | `OTP-REHASH-INV-1` | 0/1 | — |
| SendOtpByUserAction | [send-otp-by-user-action.md](contracts-01.md) | `Modules\User\Actions\Otp\SendOtpByUserAction` | `USER-OTP-SEND-INV-1..3` | 2/3 | vendor/bin/pest Modules/User/tests --group=USER-OTP-SEND-INV-1 |
| VerifyOtpHashAction | [verify-otp-hash-action.md](contracts-02.md) | `Modules\User\Actions\Otp\VerifyOtpHashAction` | `VERIFY-OTP-INV-1` | 0/1 | — |

## Notifiche

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| IsNotificationSchemaReadableAction | [is-notification-schema-readable-action.md](contracts-01.md) | `Modules\User\Actions\Notification\IsNotificationSchemaReadableAction` | `NOTIF-SCHEMA-INV-1..2` | 0/2 | — |

## Database

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| IsUserDatabaseConfiguredAction | [is-user-database-configured-action.md](contracts-01.md) | `Modules\User\Actions\Database\IsUserDatabaseConfiguredAction` | `USER-DB-CONFIGURED-INV-1..2` | 0/2 | — |

## Shield e permessi

| Operazione | Contratto | Classe | Invarianti | Copertura | Comando di esempio |
|---|---|---|---|---|---|
| GetExclusionsConfigurationAction | [get-exclusions-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetExclusionsConfigurationAction` | `SHIELD-EXCL-INV-1..2` | 0/2 | — |
| GetFilamentUserConfigurationAction | [get-filament-user-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetFilamentUserConfigurationAction` | `SHIELD-FILAMENT-USER-INV-1..2` | 0/2 | — |
| GetPermissionsConfigurationAction | [get-permissions-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetPermissionsConfigurationAction` | `SHIELD-PERM-CFG-INV-1..2` | 0/2 | — |
| GetShieldAuthenticationConfigurationAction | [get-shield-authentication-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetShieldAuthenticationConfigurationAction` | `SHIELD-AUTH-CFG-INV-1..3` | 0/3 | — |
| GetShieldResourceConfigurationAction | [get-shield-resource-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetShieldResourceConfigurationAction` | `SHIELD-RES-CFG-INV-1..3` | 0/3 | — |
| GetSuperAdminConfigurationAction | [get-super-admin-configuration-action.md](contracts-01.md) | `Modules\User\Actions\Shield\GetSuperAdminConfigurationAction` | `SHIELD-SUPER-ADMIN-INV-1` | 0/1 | — |
| GetPermissionModelAction | [shield-get-permission-model-action.md](contracts-02.md) | `Modules\User\Actions\Shield\GetPermissionModelAction` | `SHIELD-PERM-MODEL-INV-1..2` | 0/2 | — |
| ShieldUtilsAction | [shield-utils-action.md](contracts-02.md) | `Modules\User\Actions\Shield\ShieldUtilsAction` | `SHIELD-UTILS-INV-1..3` | 0/3 | — |

## Note

- L'inventario machine-readable e' questa pagina; il formato e' descritto in [README.md](contracts-01.md) e il template in [_template.md](contracts-01.md).
- `hasteamsandusercontract.md` e `teamcontract.md` sono `type: concept` (note sulle interfacce), non contratti di Action: non sono elencati qui.
- Le decisioni dietro i contratti stanno in [../adr/](decisions-01.md).


---

## Fonte: `docs/contracts/is-notification-schema-readable-action.md`

---
title: "IsNotificationSchemaReadableAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Notification\\IsNotificationSchemaReadableAction"
qmd: "IsNotificationSchemaReadableAction tabella notifications connessione User verifica schema front office"
---

# IsNotificationSchemaReadableAction

Verifica che la tabella `notifications` esista sulla connessione del modello prima di interrogarla dal front office. Codice: `app/Actions/Notification/IsNotificationSchemaReadableAction.php:14-30`.

## Input

- Nessuno.

## Output

- `bool`: `hasTable` della tabella del modello `Notification` (riga 28).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIF-SCHEMA-INV-1 | Se il modello non dichiara connessione si usa la connessione di default (`mysql` se la config non è una stringa). Prova nel codice: righe 22-26. Test esistente senza group: `tests/Unit/UserExecuteCoverage50Test.php` (riferimento alla classe). | — (non dimostrato) |
| NOTIF-SCHEMA-INV-2 | Restituisce solo l'esistenza della tabella, non le colonne. Prova nel codice: riga 28. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Interrogazione dello schema (information_schema). Nessuna scrittura.

## Errori

- Nessuna gestione esplicita: un errore di connessione si propaga.

## Non fa

- Non verifica le colonne né i permessi.


---

## Fonte: `docs/contracts/is-provider-configured-action.md`

---
title: "IsProviderConfiguredAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\IsProviderConfiguredAction"
qmd: "IsProviderConfiguredAction provider OAuth configurato client_id client_secret redirect booleano"
---

# IsProviderConfiguredAction

Dice se un provider OAuth ha tutte le impostazioni reali. Codice: `app/Actions/Socialite/IsProviderConfiguredAction.php`.

## Input

- `string $provider`.

## Output

- `bool`: `true` se `GetMissingProviderSettingsAction` non ritorna variabili mancanti.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-IS-CONFIGURED-INV-1 | `true` se e solo se la lista delle mancanti è vuota. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/ProviderSettingsActionsTest.php:65,68`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non verifica le credenziali presso il provider.
- Nessun chiamante in produzione nel perimetro cercato: `ValidateProviderAction` chiama direttamente `GetMissingProviderSettingsAction`.


---

## Fonte: `docs/contracts/is-registration-enabled-action.md`

---
title: "IsRegistrationEnabledAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\IsRegistrationEnabledAction"
qmd: "IsRegistrationEnabledAction registrazione abilitata socialite config registration default attiva"
---

# IsRegistrationEnabledAction

Dice se la registrazione di nuovi utenti via SSO è abilitata. Codice: `app/Actions/Socialite/IsRegistrationEnabledAction.php`.

## Input

- Nessuno.

## Output

- `bool`: `true` se `config('socialite.registration')` è null o assente; altrimenti `(bool)` del valore.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REG-ENABLED-INV-1 | Config assente o null: registrazione attiva. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:55,63`. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione.

## Non fa

- Il cast `(bool)` di una stringa è `true` anche per `'false'`: se la config arriva da una variabile d'ambiente come stringa, un valore `false` testuale abilita comunque la registrazione. Da verificare in `config/socialite.php`.
- Chiamante in produzione: `ProcessCallbackAction`.


---

## Fonte: `docs/contracts/is-user-allowed-action.md`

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
prima di cercare o creare qualunque utente. Legge la lista da [GetDomainAllowListAction](contracts-01.md) (`config('socialite.domain_allowlist')`).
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
- Non controlla `socialite.registration`, ruoli o `deleted_at`: sono passi successivi di [ProcessCallbackAction](contracts-01.md) e [LoginUserAction](contracts-01.md).
- Normalizza voci ed email con `SsoProvider::normalizeDomain()`/`emailDomain()` (trim, minuscolo, `@` iniziale, punto finale); voce `*` esplicita ammette ogni dominio, nessun wildcard di sottodominio.

## Limiti noti

- Limite noto: `config/socialite.php:11` ha `'domain_allowlist' => []` e `:14` ha `'registration' => true`. Con questi valori di serie **qualunque account** del provider
  configurato può accedere e, se nuovo, registrarsi. Eventuali override locali
  appartengono all'applicazione host e devono essere dichiarati nella sua
  configurazione; il modulo non assume un path o un prodotto specifico.
- Il confronto è esatto: `comune.example.it` non ammette `mail.comune.example.it`.


---

## Fonte: `docs/contracts/is-user-database-configured-action.md`

---
title: "IsUserDatabaseConfiguredAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Database\\IsUserDatabaseConfiguredAction"
qmd: "IsUserDatabaseConfiguredAction connessione user database configurato DB_DATABASE_USER audit login skip"
---

# IsUserDatabaseConfiguredAction

Dice se la connessione `user` ha un database configurato, senza aprirla. Codice: `app/Actions/Database/IsUserDatabaseConfiguredAction.php:23-33`.

## Input

- Nessuno: legge `database.connections.user.database`.

## Output

- `bool`: `true` se il valore è una stringa non vuota dopo `trim` (riga 31).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-DB-CONFIGURED-INV-1 | Non apre la connessione né interroga lo schema. Prova nel codice: righe 27-32. Test esistente senza group: `tests/Unit/Actions/Database/IsUserDatabaseConfiguredActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| USER-DB-CONFIGURED-INV-2 | Un valore non stringa o vuoto dà `false`. Prova nel codice: riga 31. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna eccezione.

## Non fa

- Non verifica che il database sia raggiungibile né che la tabella esista.


---

## Fonte: `docs/contracts/log-registration-action.md`

---
title: "LogRegistrationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Activity\\LogRegistrationAction"
qmd: "LogRegistrationAction registrazione utente activity log ip user agent GDPR RegisterWidget"
---

# LogRegistrationAction

Scrive nel log di attività la registrazione di un nuovo utente. Codice: `app/Actions/Activity/LogRegistrationAction.php:10-28`.

## Input

- `User $user`: l'utente appena registrato (usato solo per `type`).
- `array<string, mixed> $properties`: proprietà extra (default `[]`).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOG-REG-INV-1 | Le proprietà registrate sono `type` dell'utente, `ip_address` e `user_agent` della richiesta, unite con `$properties`; in caso di chiave uguale vince `$properties`. Prova nel codice: righe 22-26. Test esistente senza group: `tests/Unit/Actions/Activity/LogRegistrationActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| LOG-REG-INV-2 | La descrizione del log è fissa: `User registered via GDPR-compliant RegisterWidget`. Prova nel codice: riga 27. Test esistente senza group: `tests/Unit/Actions/Activity/LogRegistrationActionTest.php` (riferimento alla classe). | — (non dimostrato) |

## Effetti collaterali

Una riga nel log di attività (`activity()` di spatie/activitylog). Nessuna transazione, nessun evento, nessuna coda.

## Errori

- Nessun errore proprio. Fuori da una richiesta HTTP `request()->ip()` e `userAgent()` possono valere `null`.

## Non fa

- Non verifica che l'utente sia persistito né che la registrazione sia andata a buon fine: lo decide il chiamante.
- Registra indirizzo IP e user agent: dati personali (il nome della descrizione cita un widget specifico, accoppiamento da notare).


---

## Fonte: `docs/contracts/login-user-action.md`

---
title: "Contratto — LoginUserAction"
type: contract
action: "Modules\\User\\Actions\\Socialite\\LoginUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "LoginUserAction login SSO Filament auth utente collegato evento SocialiteUserConnected deleted_at redirect"
---

# LoginUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché l'account cancellato resta chiuso: [ADR 0004](decisions-01.md).
Sorgente: `app/Actions/Socialite/LoginUserAction.php`. Chiamanti: `ProcessCallbackAction.php:44` (collegamento già esistente) e `:68` (dopo una registrazione),
più il controller `Http/Controllers/Socialite/ProcessCallbackController.php:66,103`. Apre la sessione autenticata: è il punto di ingresso del login con provider.

## Input

- `Modules\User\Models\SocialiteUser $socialiteUser`: usa la relazione `user` se già caricata (anche `null`), altrimenti la legge dal database (righe 35-37).

## Output

- `Illuminate\Http\RedirectResponse`: `redirect()->intended('/')` se l'utente è autenticato (riga 60); redirect al login con `auth.user-not-allowed` se l'account ha `deleted_at` (riga 53).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGIN-INV-1 | Senza utente collegato lancia `InvalidArgumentException` e non autentica nessuno (righe 39-41). | `SOCIALITE-LOGIN-INV-1` |
| SOCIALITE-LOGIN-INV-2 | Un utente collegato che non è `Authenticatable` **e** `UserContract` lancia `LogicException` (righe 43-45). | — (non dimostrato: il test esistente è rosso, vedi sotto) |
| SOCIALITE-LOGIN-INV-3 | Un account con `deleted_at` valorizzato non viene autenticato: redirect al login, nessun evento `SocialiteUserConnected`, nessun `login()`. Il valore si legge dagli attributi grezzi (righe 51-54). | `SOCIALITE-LOGIN-INV-3` |
| SOCIALITE-LOGIN-INV-4 | Un account attivo viene autenticato sulla guard Filament e l'evento `SocialiteUserConnected` parte **prima** del `login()` (righe 56-58). | `SOCIALITE-LOGIN-INV-4` |

Test: INV-3 e INV-4 in `tests/Feature/Actions/LoginUserActionTest.php` («refuses a Google login for an account its owner deleted»; «authenticates connected socialite user and dispatches event»);
INV-1 in `tests/Feature/Actions/Socialite/LoginUserActionTest.php` («handles null user assertion gracefully»). Tutti richiedono un database di test migrato.
Il test INV-3 verifica ospite + nessun evento, non la chiave del messaggio di errore.

Test rosso: «throws when related user is not authenticatable» (in entrambi i file) confronta il messaggio con `User instance must implement Authenticatable.` mentre il codice (riga 44) dice
`User instance must implement Authenticatable and UserContract.`: il confronto `assertSame` fallisce. Non porta il group finché non è allineato (backlog test).

## Effetti collaterali

In quest'ordine, nel percorso di successo:

1. Lettura della relazione `user` (una query se non caricata).
2. Evento `SocialiteUserConnected` (dispatch sincrono, riga 56).
3. `Filament::auth()->login($related)`: la sessione viene aperta; nessun `remember` (nessun secondo argomento).
4. Redirect `intended('/')`.

Nel percorso «account cancellato»: solo [RedirectToLoginAction](contracts-01.md) con la chiave `auth.user-not-allowed` (notifica Filament persistente), nessun evento, nessun login.

## Errori

- `InvalidArgumentException` (INV-1), `LogicException` (INV-2): risalgono al chiamante; nessuna eccezione per account cancellato (è un redirect).

## Non fa

- Non verifica l'allowlist né la registrazione: sono passi precedenti di `ProcessCallbackAction`.
- Non controlla `is_active`, ruoli o email verificata.
- Non applica il freno del login: lo ha solo `LoginWidget` (password).
- Non usa `hasVerifiedEmail()`; un utente creato da OAuth entra con `email_verified_at` null.

## Limiti noti

- Limite noto: il fallback `redirect()->intended('/')` è fisso, senza prefisso lingua.
- Nel flusso di registrazione via [RegisterSocialiteUserAction](contracts-01.md) `SocialiteUserConnected` parte due volte (nella registrazione e qui): `ProcessCallbackAction.php:56` poi `:68`.


---

## Fonte: `docs/contracts/logout-user-action.md`

---
title: "LogoutUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\LogoutUserAction"
qmd: "LogoutUserAction logout revoca access token refresh token Passport device logout_at"
---

# LogoutUserAction

Chiude l'accesso di un utente: revoca il suo access token Passport e i refresh token collegati, e marca il logout sui dispositivi. Codice: `app/Actions/Socialite/LogoutUserAction.php`.

## Input

- `UserContract $user`: deve avere un token attivo (`$user->token()`).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-LOGOUT-INV-1 | Senza token: `AssertionFailedException`. Prova nel codice: `Assert::notNull`. | — (non dimostrato) |
| SOCIALITE-LOGOUT-INV-2 | I refresh token con `access_token_id` del token sono revocati (non cancellati). Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:152` (chiamata). | — (non dimostrato) |
| SOCIALITE-LOGOUT-INV-3 | I `DeviceUser` dell'utente hanno `logout_at` = ora. Prova nel codice: `execute()`. Test esistente senza group: stesso riferimento. | — (non dimostrato) |

## Effetti collaterali

Ordine: UPDATE su `oauth_refresh_tokens`, `revoke()` sull'access token, UPDATE su `device_users`. Nessuna transazione: un errore dopo la prima scrittura lascia le modifiche parziali. Nessun evento.

## Errori

- `AssertionFailedException` se il token manca.

## Non fa

- Non cancella nulla: la revoca lascia il token per audit.
- Il logout dei dispositivi mobile (`MobileDeviceUser`) è commentato nel codice.
- Non invalida la sessione web.


---

## Fonte: `docs/contracts/oauth-client-e-token.md`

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
chiude accessi API già concessi. Non è quella usata dalla cancellazione dell'account (quella è [RevokeUserAccessAction](contracts-01.md)).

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

- Non revoca i refresh token (`oauth_refresh_tokens`): un refresh token valido può emettere un nuovo access token. [RevokeUserAccessAction](contracts-01.md) li revoca.
- Non ruota il remember token né invalida le sessioni web.
- Non cancella i token e non controlla chi la invoca: l'autorizzazione è del chiamante (la risorsa Filament).
- Non verifica che l'utente esista.

### Limiti noti

- Limite noto: con un `user_id` letto dalla selezione di record in `OauthAccessTokenResource`, il chiamante converte in stringa (righe 144, 292); l'Action non valida il valore (una stringa vuota non corrisponde a nessun token e ritorna `0`).
- Limite noto: l'accesso API di chi ha un refresh token non si chiude con questa Action sola.

## RevokeUserAccessAction

`Modules\User\Actions\Auth\RevokeUserAccessAction`

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché esiste: [ADR 0004](decisions-01.md).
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
- Non chiude le sessioni web su altri dispositivi: cadono alla richiesta successiva perché [BuildActiveUserProviderAction](contracts-01.md) non trova più l'utente.
- Non revoca i client OAuth dell'utente né altri token (Sanctum, personal access token fuori da `oauth_access_tokens`).
- Non controlla i permessi di chi la invoca.

### Limiti noti

- Limite noto: il tipo del parametro è la classe interna `BaseUser`, non `UserContract`. Un modello utente di progetto che non estende `BaseUser` non può usarla.
- Esiste [RevokeAllUserTokensAction](contracts-01.md) (solo access token, senza refresh né remember token): non è un sostituto di questa.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RevokeUserAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/otp-hash-needs-rehash-action.md`

---
title: "OtpHashNeedsRehashAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Otp\\OtpHashNeedsRehashAction"
qmd: "OtpHashNeedsRehashAction hash OTP needsRehash ricalcolo algoritmo"
---

# OtpHashNeedsRehashAction

Dice se un hash OTP va ricalcolato con l'algoritmo corrente. Codice: `app/Actions/Otp/OtpHashNeedsRehashAction.php:10-21`.

## Input

- `string $hashedValue`: l'hash salvato (`execute`, riga 18).

## Output

- `bool`: esito di `needsRehash()` dell'hasher iniettato (riga 20).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| OTP-REHASH-INV-1 | Il risultato è esattamente `needsRehash()` dell'hasher Illuminate. Prova nel codice: riga 20. Test esistente senza group: `tests/Unit/Actions/Otp/OtpHashActionsTest.php` (riferimento alla classe). | — (non dimostrato) |

## Effetti collaterali

Nessuno.

## Errori

- Nessuna gestione esplicita.

## Non fa

- Non riscrive l'hash: chi riceve `true` deve chiamare `HashOtpValueAction`.


---

## Fonte: `docs/contracts/process-callback-action.md`

---
title: "Contratto — ProcessCallbackAction (callback OAuth)"
type: contract
action: "Modules\\User\\Actions\\Socialite\\ProcessCallbackAction"
module: User
status: accepted
created: 2026-11-26
updated: 2026-12-16
tags: [contract, action, oauth, socialite, login, registrazione, autorizzazione]
---

# ProcessCallbackAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/ProcessCallbackAction.php`.
È la pagina Folio di ritorno da Google/Microsoft/Auth0 (`/{lang}/auth/login/{provider}/callback`, test `tests/Feature/Socialite/OauthCallbackFolioPageTest.php`):
decide **chi entra e chi viene registrato** dopo il consenso OAuth. Orchestra altre Action (`ValidateProviderAction`, `RetrieveOauthUserAction`,
[IsUserAllowedAction](contracts-01.md), `RetrieveSocialiteUserAction`, [LoginUserAction](contracts-01.md),
`IsRegistrationEnabledAction`, [RegisterSocialiteUserAction](contracts-01.md), [RegisterOauthUserAction](contracts-01.md)).

## Input

- `string $lang`: lingua dell'URL di ritorno.
- `string $provider`: nome del provider (`google`, `auth0`, …).
- Dalla sessione: `ProcessCallbackSession::KEY`, la lingua d'ingresso salvata alla partenza (letta e consumata con `session()->pull`).

## Output

- Sempre un `Illuminate\Http\RedirectResponse`: verso il login localizzato con un errore, oppure (da `LoginUserAction`) verso `intended('/')` con l'utente autenticato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-SOCIAL-CALLBACK-INV-1 | La lingua d'ingresso è letta e **consumata** dalla sessione e usata solo se è tra le lingue supportate; altrimenti vale `$lang` (righe 27-29). | `USER-SOCIAL-CALLBACK-INV-1` (il test prova lettura, consumo e uso di `en`; non il ripiego su `$lang`) |
| USER-SOCIAL-CALLBACK-INV-2 | Un provider senza `client_id`, `client_secret` o `redirect` validi lancia `ProviderNotConfigured` prima di leggere l'utente OAuth (riga 31). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-3 | Se il provider non restituisce un utente (stato non valido, consenso negato, `code` assente, scambio fallito), o il `provider_id` e' vuoto/soli spazi, o l'email e' assente o dichiarata non verificata (`email_verified`/`verified_email`/`xms_edov` falsi in ogni serializzazione, anche `no`/`off`), il cittadino torna al login localizzato con `auth.login-failed` generico: nessun utente letto o creato, nessun dettaglio IdP riflesso (#122, `OauthCallbackFailSafeTest`). | `USER-SOCIAL-CALLBACK-INV-3` (il test prova il redirect 302 a `/it/auth/login` senza `code`; non la chiave del messaggio) |
| USER-SOCIAL-CALLBACK-INV-4 | Se `IsUserAllowedAction` rifiuta (dominio fuori allowlist), parte l'evento `UserNotAllowed` e si torna al login con `auth.user-not-allowed`: nessun login, nessuna creazione (righe 36-40). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-5 | Un collegamento già esistente (`provider` + `provider_id`) porta direttamente al login, senza creare né cercare utenti per email (righe 42-45). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-6 | Con `socialite.registration` falso e nessun collegamento, parte `RegistrationNotEnabled` e si torna al login con `auth.registration-not-enabled`: nessuna creazione (righe 46-50). | — (non dimostrato) |
| USER-SOCIAL-CALLBACK-INV-7 | Se esiste già un utente con la stessa email (`firstWhere(['email' => ...])`) il nuovo collegamento si aggancia a quell'utente; altrimenti si crea un utente nuovo (righe 52-57). | — (non dimostrato) |

## Effetti collaterali

In quest'ordine (ogni passo può terminare il flusso con un redirect):

1. Sessione: `pull(ProcessCallbackSession::KEY)` e `app()->setLocale()`.
2. Chiamata esterna al provider OAuth: `Socialite::driver($provider)->user()` (scambio del `code`), dentro `RetrieveOauthUserAction`.
3. Eventi `UserNotAllowed`, `RegistrationNotEnabled`, `InvalidState` (dispatch, non in coda per definizione di questa Action).
4. `RetrieveSocialiteUserAction`: `UPDATE socialite_users SET token` sul collegamento esistente.
5. Creazione: `INSERT users` + `INSERT socialite_users` in transazione ([RegisterOauthUserAction](contracts-01.md)) oppure solo `INSERT socialite_users` ([RegisterSocialiteUserAction](contracts-01.md)), con ruoli di default ([SetDefaultRolesBySocialiteUserAction](contracts-02.md)).
6. Login: guard Filament `login($user)` ed evento `SocialiteUserConnected` ([LoginUserAction](contracts-01.md)); notifica Filament persistente per gli errori (`RedirectToLoginAction`).

## Errori

- `Modules\User\Exceptions\ProviderNotConfigured` (INV-2): non è catturata qui, risale alla pagina (la cattura il gestore eccezioni).
- `UnexpectedValueException`/`RuntimeException` di Action interne (email vuota nei dati OAuth in `GetUserModelAttributesFromSocialiteAction`) risalgono; durante la registrazione nuova annullano la transazione.
- Gli esiti «attesi» (INV-3, INV-4, INV-6) sono redirect, non eccezioni.

## Non fa

- Rifiuta un `email_verified: false` esplicito, ma se il claim e' assente si fida di `getEmail()` (tenant concordato, #84): la prova su IdP reale deve confermare quali claim emette il gestore.
- Non assegna `email_verified_at` e non invia mail di verifica.
- Non sostituisce il login con password né applica il freno del login (`LoginWidget`).
- Non gestisce SPID/CIE: hanno controller propri nel tema ([UpsertUserFromDigitalIdentityAction](contracts-02.md)).

## Limiti noti

- Limite noto residuo (rischio di presa di un account): INV-7 collega il provider a un utente locale con la stessa email senza chiedere la password locale. Dal 2026-12-16 un
  `email_verified: false` esplicito blocca il giro (#122); resta il caso claim **assente** da un provider che accetta email non verificate: li' la protezione e' la scelta del
  provider/tenant concordato col gestore (#84) e la whitelist per provider (#121), non questo codice. Il controllo `canAccessSocialite()` non protegge: i modelli di progetto
  lo implementano come `return true`.
- La stessa email in maiuscolo/minuscolo diversa dal record locale dipende dalla collation di `users.email`: nessuna normalizzazione qui.
- Le righe 58-66 (`canAccessSocialite`) sono oggi codice che non respinge mai nessuno con i modelli di progetto.


---

## Fonte: `docs/contracts/record-authentication-log-action.md`

---
title: "Contratto — RecordAuthenticationLogAction"
type: contract
action: "Modules\User\Actions\Auth\RecordAuthenticationLogAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, audit, login, log-accessi, dati-personali]
---

# RecordAuthenticationLogAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0002](decisions-01.md).
Sorgente: `app/Actions/Auth/RecordAuthenticationLogAction.php`. Chiamanti: `app/Listeners/LoginListener.php:75` (accesso riuscito) e
`app/Listeners/FailedLoginListener.php:38` (accesso fallito). Scrive dati personali: IP, user agent, orario dell'accesso.

## Input

- `UserContract&HasAuthentications $user`: l'utente (identità + capacità di avere registri di accesso). Mai la classe concreta `BaseUser`.
- `array $attributes`: `ip_address`, `user_agent`, `login_at`, `login_successful` (bool), `location` (array); passati così come sono a `authentications()->create()`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-AUTHLOG-INV-1 | Se la tabella `authentication_logs` manca sulla connessione del modello (`user`) scrive un `Log::warning` e ritorna: il login non diventa mai un errore 500 per colpa dell'audit (righe 50-58). | `USER-AUTHLOG-INV-1` (source-level: il test controlla che nel sorgente compaiano `hasTable` e `Log::warning`, non esegue l'Action) |
| USER-AUTHLOG-INV-2 | Se il database utenti non è configurato (`IsUserDatabaseConfiguredAction` falso) scrive un `Log::warning` e ritorna senza toccare il database (righe 40-48). | — (non dimostrato) |
| USER-AUTHLOG-INV-3 | Il parametro è tipizzato `UserContract&HasAuthentications` e non importa `BaseUser`: i listener controllano le stesse interfacce (riga 34). | `USER-AUTHLOG-INV-3` (source-level, come INV-1) |
| USER-AUTHLOG-INV-4 | Con database e tabella presenti la riga è creata sulla relazione `authentications()` dell'utente, sulla connessione `user` (`BaseModel::$connection`, riga 61). | — (non dimostrato) |

Test: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php`.
(Il vecchio ID `RECORD-AUTH-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-AUTHLOG-INV-*`, già nei test.)

## Effetti collaterali

1. `IsUserDatabaseConfiguredAction`: lettura della configurazione della connessione `user`.
2. `Schema::connection(<connessione>)->hasTable('authentication_logs')`: lettura dello schema.
3. `INSERT INTO authentication_logs` (via `$user->authentications()->create($attributes)`) con gli eventi Eloquent del modello `AuthenticationLog`.
4. In caso di salto: una riga di log applicativo con `connection`, `table`, `user_id` (e `database` se manca la tabella). Nessuna coda, nessuna email.

## Errori

- Nessuna eccezione per configurazione o tabella mancante (INV-1/INV-2): solo `Log::warning`.
- Gli altri errori del database durante l'`INSERT` (colonna mancante, vincolo) risalgono al listener.

## Non fa

- Non decide se l'accesso riesce e non lo blocca mai.
- Non calcola la posizione né legge l'IP: `location`, `ip_address`, `user_agent` arrivano dal listener.
- Non registra il metrico Pulse (lo fa `RecordLoginPulseAction`, chiamato dai listener subito dopo).
- Non ripulisce né ruota i registri vecchi: nessuna retention in questa Action.

## Limiti noti

- Limite noto: con la tabella mancante gli accessi **non sono registrati**, senza alcun segnale all'utente: serve monitorare i warning (`authentication_logs missing on user connection`).
- I due group presenti sono test source-level: dimostrano che certe righe di codice esistono, non il comportamento a runtime. INV-2 e INV-4 sono nel backlog test.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RecordAuthenticationLogAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/record-login-pulse-action.md`

---
title: "RecordLoginPulseAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Login\\RecordLoginPulseAction"
qmd: "RecordLoginPulseAction Laravel Pulse user_login bucket conteggio accesso onlyBuckets"
---

# RecordLoginPulseAction

Registra un accesso nel contatore aggregato di Laravel Pulse. Codice: `app/Actions/Login/RecordLoginPulseAction.php:10-22`.

## Input

- `DateTimeInterface $loginAt`: momento dell'accesso (`execute`, riga 12).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PULSE-LOGIN-INV-1 | Registra il tipo `user_login` con chiave `all`, come conteggio. Prova nel codice: righe 14-19. Test esistente senza group: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php` (riferimento alla classe, non dedicato). | — (non dimostrato) |
| PULSE-LOGIN-INV-2 | Scrive solo bucket aggregati (`onlyBuckets`), nessuna riga di dettaglio. Prova nel codice: riga 20. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Scrittura nello storage di Pulse (bucket). Nessuna transazione, nessun evento.

## Errori

- Nessuna gestione esplicita.

## Non fa

- Non conta utenti distinti né esiti di login.
- Pulse conserva al massimo 7 giorni (vedi docblock di [get-login-history-action](contracts-01.md)): la storia lunga viene da `authentication_logs`.


---

## Fonte: `docs/contracts/redirect-to-login-action.md`

---
title: "RedirectToLoginAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\RedirectToLoginAction"
qmd: "RedirectToLoginAction redirect login messaggio errore notifica Filament traduzione lingua corrente"
---

# RedirectToLoginAction

Riporta l'utente alla pagina di login FO con un messaggio di errore, mostrato sia come notifica Filament sia come errore sul campo `email`. Codice: `app/Actions/Socialite/RedirectToLoginAction.php`.

## Input

- `string $message`: chiave di traduzione relativa a `user::`.
- `array<string, string> $replace = []`: segnaposto `:chiave`.

## Output

- `RedirectResponse` verso l'URL di `GetLoginUrlAction` (Folio `/{lang}/auth/login` se la rotta `login` esiste, altrimenti il login del pannello) con `withErrors(['email' => [testo]])`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REDIRECT-LOGIN-INV-1 | L'URL di login è quello servito: Folio localizzato se `Route::has('login')`, altrimenti `filament.admin.auth.login`. Prova nel codice: `GetLoginUrlAction::execute()`. Test esistente senza group: `tests/Unit/Actions/Socialite/SocialiteUtilityActionsTest.php:166` (chiamata). | — (non dimostrato) |
| SOCIALITE-REDIRECT-LOGIN-INV-2 | Il testo ha i segnaposti sostituiti e i bordi tagliati. Prova nel codice: `execute()`, `strtr`. | — (non dimostrato) |
| SOCIALITE-REDIRECT-LOGIN-INV-3 | Ogni chiamata invia una notifica persistente di tipo danger. Prova nel codice: `Notification::make()`. | — (non dimostrato) |

## Effetti collaterali

Notifica Filament inviata (persistente, in sessione) e redirect con error bag. Nessun evento, nessuna scrittura su database.

## Errori

- `Assert` se l'URL o la traduzione non sono stringhe.
- Una chiave mancante non lancia eccezione: `__()` restituisce la chiave stessa, che finisce nell'interfaccia.

## Non fa

- Non registra log del motivo del rifiuto.
- Chiamanti in produzione: 4 riferimenti nel perimetro cercato (`ProcessCallbackAction`, `LoginUserAction` e altri).


---

## Fonte: `docs/contracts/regenerate-client-secret-action.md`

---
title: "RegenerateClientSecretAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\RegenerateClientSecretAction"
qmd: "RegenerateClientSecretAction rigenera secret client OAuth2 Passport 40 caratteri salvataggio"
---

# RegenerateClientSecretAction

Sostituisce il `secret` di un client OAuth2 con uno nuovo casuale e lo restituisce in chiaro. Codice: `app/Actions/Passport/RegenerateClientSecretAction.php`.

## Input

- `OauthClient|string $client`: istanza, oppure id da cercare con `findOrFail`.

## Output

- `string`: il nuovo secret di 40 caratteri, in chiaro. È l'unico punto in cui il valore è disponibile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REGEN-SECRET-INV-1 | Il secret precedente è sovrascritto: dopo il `save()` non è più valido. Prova nel codice: `execute()`, assegnazione e `save()`. Test esistente senza group: riferimento in `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:107` (verifica asserzioni non eseguita). | — (non dimostrato) |
| PASSPORT-REGEN-SECRET-INV-2 | Un id inesistente produce `ModelNotFoundException`. Prova nel codice: `findOrFail`. | — (non dimostrato) |

## Effetti collaterali

Un `save()` sul client. Nessuna revoca di token esistenti, nessun evento, nessuna coda.

## Errori

- `ModelNotFoundException` se la stringa non corrisponde a nessun client.

## Non fa

- Non revoca i token già emessi con il vecchio secret.
- Non cifra né hasha il secret: viene salvato in chiaro, come in `CreateClientAction`.


---

## Fonte: `docs/contracts/register-oauth-user-action.md`

---
title: "Contratto — RegisterOauthUserAction"
type: contract
action: "Modules\\User\\Actions\\Socialite\\RegisterOauthUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "RegisterOauthUserAction registrazione nuovo utente OAuth transazione CreateUserAction CreateSocialiteUserAction evento Registered"
---

# RegisterOauthUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/RegisterOauthUserAction.php`.
Registra un cittadino sconosciuto che arriva da un provider OAuth: **crea un nuovo account**. Chiamanti: `ProcessCallbackAction.php:57` (solo se `socialite.registration` è vero e non esiste un utente con quell'email)
e il controller `Http/Controllers/Socialite/ProcessCallbackController.php:86`. Scrive dati personali (nome, email, avatar dal provider).

## Input

- `string $provider`: nome del provider.
- `Laravel\Socialite\Contracts\User $oauthUser`: id, nome, email, avatar dal provider (l'email è obbligatoria per `GetUserModelAttributesFromSocialiteAction`).

## Output

- `Modules\User\Models\SocialiteUser`: il collegamento creato (con la relazione `user`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REGISTER-OAUTH-INV-1 | Crea un utente locale (`name`, `first_name`, `last_name`, `email`, senza password né `email_verified_at`) e un collegamento `socialite_users` con `provider`, `provider_id` e avatar del provider; ritorna il collegamento (righe 31-41; `CreateUserAction.php:44-49`). | `SOCIALITE-REGISTER-OAUTH-INV-1` |
| SOCIALITE-REGISTER-OAUTH-INV-2 | `Modules\User\Events\Registered` parte **dopo** la transazione, con il `SocialiteUser` creato: una registrazione annullata non lo emette (righe 29-44). | `SOCIALITE-REGISTER-OAUTH-INV-2` (parte «dopo la transazione» non dimostrata) |
| SOCIALITE-REGISTER-OAUTH-INV-3 | Utente e collegamento sono atomici: se uno dei due inserimenti fallisce, nessuno dei due resta (`DatabaseManager::transaction`, riga 29). | — (non dimostrato: nessun test fa fallire il secondo inserimento) |

Test: `tests/Feature/Actions/Socialite/RegisterOauthUserActionTest.php` («registers oauth user successfully»; «dispatches registered event»), con database di test. Esiste una copia
parziale in `tests/Unit/Actions/RegisterOauthUserActionTest.php` (stessi nomi, nessun group).
Il vecchio ID INV-1 prometteva l'atomicità: qui è INV-3, perché i test provano la creazione e non il rollback.

## Effetti collaterali

In quest'ordine:

1. Transazione sulla connessione di default (`DatabaseManager::transaction`): `INSERT users` (`CreateUserAction` di Socialite, `app/Actions/Socialite/CreateUserAction.php:44`),
   assegnazione dei ruoli di default (`CreateUserAction.php:56`, [SetDefaultRolesBySocialiteUserAction](contracts-02.md)), `refresh()` dell'utente, poi `INSERT socialite_users`.
2. Fuori dalla transazione: dispatch sincrono di `Registered` (riga 44).

Nessuna email, nessuna coda dall'Action; i listener di `Registered` possono farne.

## Errori

- Errori del database o eccezioni di `CreateUserAction` (email vuota nei dati OAuth): la transazione è annullata e l'eccezione risale al chiamante.

## Non fa

- Non apre la sessione: il login nell'Action è commentato (righe 46-47); lo fa [LoginUserAction](contracts-01.md) dal chiamante.
- Non controlla che l'email esista già, né l'allowlist, né `socialite.registration`: sono passi precedenti di [ProcessCallbackAction](contracts-01.md).
- Non imposta una password né `email_verified_at`: l'utente creato entra solo con il provider finché non imposta una password.
- Non verifica che l'email sia verificata dal provider.

## Limiti noti

- Limite noto: se `Registered` ha listener che falliscono, l'account è già stato creato (l'evento è fuori dalla transazione).
- La transazione usa la connessione di default, mentre `users` e `socialite_users` stanno sulla connessione `user` (`BaseModel::$connection = 'user'`): se le due connessioni sono diverse,
  `DatabaseManager::transaction` copre solo la prima. Non verificato in questo passo (richiede la configurazione del database).


---

## Fonte: `docs/contracts/register-socialite-user-action.md`

---
title: "Contratto — RegisterSocialiteUserAction"
type: contract
action: "Modules\\User\\Actions\\Socialite\\RegisterSocialiteUserAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "RegisterSocialiteUserAction collega utente esistente SSO socialite_users ruoli default evento SocialiteUserConnected"
---

# RegisterSocialiteUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Socialite/RegisterSocialiteUserAction.php`.
Collega un provider OAuth a un utente locale **già esistente** (stessa email). Chiamanti: `ProcessCallbackAction.php:56` (quando trova l'utente per email) e il controller
`Http/Controllers/Socialite/ProcessCallbackController.php:84`. È il passo che trasforma «ha la stessa email» in «può entrare con quel provider»: punto di autorizzazione.

## Input

- `string $provider`: nome del provider.
- `Laravel\Socialite\Contracts\User $oauthUser`: id, nome, email, avatar dal provider.
- `Modules\Xot\Contracts\UserContract $user`: l'utente locale già salvato a cui collegare.

## Output

- `Modules\User\Models\SocialiteUser`: il collegamento appena creato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-REGISTER-SU-INV-1 | Crea sempre una nuova riga `socialite_users` per l'utente fornito, con `provider`, `provider_id`, nome, email, avatar del provider (`CreateSocialiteUserAction.php:34-44`, `create`, non `updateOrCreate`; riga 36 di questa Action). | — (non dimostrato) |
| SOCIALITE-REGISTER-SU-INV-2 | I ruoli di default si assegnano **dopo** il collegamento, delegati a [SetDefaultRolesBySocialiteUserAction](contracts-02.md), che non fa nulla se l'utente ha già ruoli (righe 42-46). | — (non dimostrato) |
| SOCIALITE-REGISTER-SU-INV-3 | L'evento `SocialiteUserConnected` parte per ultimo, con il collegamento creato (riga 48). | — (non dimostrato: `tests/Unit/Actions/AdditionalActionsTest.php:17-20` istanzia soltanto la classe) |

## Effetti collaterali

In quest'ordine, senza transazione:

1. `INSERT INTO socialite_users` (connessione `user`).
2. Eventuale `assignRole()` sulla tabella pivot dei ruoli.
3. Dispatch sincrono di `Modules\User\Events\SocialiteUserConnected`.

## Errori

- Errori del database o del dispatch risalgono al chiamante. Un errore al passo 2 o 3 lascia il collegamento già inserito (nessun rollback).

## Non fa

- Non apre la sessione: la apre [LoginUserAction](contracts-01.md), che il chiamante invoca subito dopo.
- Non crea né modifica l'utente locale.
- Non controlla che l'email del provider sia verificata, né che `provider` + `provider_id` esistano già.
- Non verifica `deleted_at` dell'utente: lo fa `LoginUserAction` (INV-3 di quel contratto).

## Limiti noti

- Limite noto: nessuna transazione e nessuna unicità controllata dall'Action; un secondo collegamento per lo stesso `provider_id` dipende da un eventuale indice unico del database (non verificato qui).
- Limite noto (rischio di presa di un account): collegare un provider a un utente locale per sola uguaglianza di email è deciso da `ProcessCallbackAction.php:54-57`; vedi il limite in [ProcessCallbackAction](contracts-01.md).
- `SocialiteUserConnected` parte due volte nel flusso (qui e in `LoginUserAction`).


---

## Fonte: `docs/contracts/registro-accessi.md`

---
title: "Registro accessi e dispositivi — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "authentication log registro accessi storico login dispositivo contratto"
---

# Registro accessi e dispositivi

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## GetLoginHistoryAction

`Modules\User\Actions\Login\GetLoginHistoryAction`

Serie storica degli accessi, bucket per giorno o per mese, letta da `authentication_logs`. Codice: `app/Actions/Login/GetLoginHistoryAction.php:23-113`.

### Input

- `?CarbonImmutable $since`: inizio della serie; se nullo parte dal giorno del primo log (righe 46-55).
- `string $granularity`: `day` o `month` (riga 36).

### Output

- `array{labels: list<string>, data: list<int>}`: un bucket per giorno o mese fino a ora, con zeri dove non ci sono accessi (righe 90-110).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-HIST-INV-1 | Granularità diverse da `day` e `month` sono rifiutate con `InvalidArgumentException`. Prova nel codice: righe 36-40. Test esistente senza group: `tests/Feature/Actions/GetLoginHistoryActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| LOGIN-HIST-INV-2 | Sono contate tutte le righe con timestamp valorizzato, anche con `login_successful` false. Prova nel codice: righe 61-71, docblock righe 17-19. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-3 | I bucket sono continui: ogni giorno o mese tra inizio e ora compare, anche se vuoto. Prova nel codice: righe 90-110. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-4 | Oltre 5000 bucket l'Action lancia `InvalidArgumentException` (il messaggio cita solo il giorno, ma il limite vale per entrambe le granularità). Prova nel codice: righe 91-96. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Sola lettura: un `min()` (se `since` manca) e un `pluck()` sul timestamp. Nessuna scrittura.

### Errori

- `InvalidArgumentException` per granularità non valida, configurazione non valida (ereditata da `GetLoginLogQuery`) e serie oltre 5000 bucket.

### Non fa

- Non aggrega in SQL: la scansione è in PHP (commento ponytail righe 59-60).
- Non filtra per esito del login.
- Non usa il fuso di `user.login-monitoring.timezone`: i bucket sono sul timestamp UTC della colonna.

## GetLoginStatsAction

`Modules\User\Actions\Login\GetLoginStatsAction`

Statistiche di accesso per il widget di monitoraggio: totale, oggi, ieri, ultimi 7 e 30 giorni, variazione e trend a 7 giorni. Codice: `app/Actions/Login/GetLoginStatsAction.php:10-126`.

### Input

- Nessuno: legge la config `user.login-monitoring` (modello, colonna, fuso) tramite `GetLoginLogQuery`.

### Output

- `array` con `total`, `today`, `yesterday`, `last_7_days`, `last_30_days`, `previous_7_days`, `change_percentage` (float), `trend` (7 interi), `labels` (7 stringhe `d/m`) (righe 98-125).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-STATS-INV-1 | Ogni conteggio è un numero di righe del modello configurato con colonna non nulla. Prova nel codice: righe 59, 65-68, 99. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-2 | Se entrambi i periodi valgono 0 la variazione è `0.0`; se il periodo precedente è 0 è `100.0`; altrimenti variazione arrotondata a due decimali. Prova nel codice: righe 89-96. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-3 | Le finestre sono calcolate sui giorni locali del fuso configurato e convertite in UTC per il confronto. Prova nel codice: righe 38-52. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-4 | Nessuna cache: scelta esplicita per evitare fughe fra tenant (righe 54-58). Prova nel codice: righe 54-58. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Sola lettura: 13 query di conteggio (7 per il trend, più last 7, previous 7, totale, oggi, ieri, ultimi 30).

### Errori

- Nessuna gestione esplicita; eccezioni della configurazione (ereditate da `GetLoginLogQuery`) e del database si propagano.

### Non fa

- Non conta gli utenti distinti: il docblock (righe 17-19) dice "each user is counted once", ma il codice conta le righe di `authentication_logs`. Il contratto descrive il codice; la discrepanza va risolta nel docblock o nel codice.

## AuthenticationLogQueryAction

`Modules\User\Actions\Activity\AuthenticationLogQueryAction`

Costruisce la query dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. È l'unica query per-autenticabile sul registro: le due copie con lo stesso corpo sono state tolte perché una restrizione nuova non deve restare indietro su una di esse ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).


### Input

- `Model $authenticatable`: il modello di cui si cercano i log (`execute`, riga 24).

### Output

- `Builder<AuthenticationLog>` non eseguito: filtra `authenticatable_type` = `getMorphClass()` e `authenticatable_id` = `getKey()` (righe 26-28).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| AUTH-LOG-QUERY-INV-1 | Il filtro usa solo morph class e chiave del modello passato; nessun altro vincolo. Prova nel codice: righe 26-28. L'unicità della query è guardata da `ISSUE-178-AUTHLOG-QUERY` (non esegue il builder). | — (non dimostrato) |
| AUTH-LOG-QUERY-INV-2 | Il builder non viene eseguito: la query parte solo al consumo del chiamante. Prova nel codice: riga 26 (nessun `get`/`count`). | — (non dimostrato) |

### Effetti collaterali

Nessuno. Nessuna lettura né scrittura: l'Action restituisce solo il builder.

### Errori

- Nessun errore proprio. Un modello senza `getMorphClass()` o chiave produce un errore del framework.

### Non fa

- Non applica ordinamento, paginazione o `whereNotNull` sul timestamp: li aggiunge il chiamante.
- Non decide chi può vedere il registro: quello resta `ScopeAuthenticationLogsToViewerAction`.
- Non ha copie. `GetAuthenticationLogQueryAction` e `GetAuthenticationLogQueryForAuthenticatableAction` facevano la stessa query e sono state tolte ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).
- La guardia che impedisce di riscriverle e' in
  `tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`: pretende che la query grezza
  sul registro si costruisca in un posto solo, cosi' la prossima restrizione non ne tocca una
  lasciandone indietro due.

### Sync negli altri progetti (migrazione, #178)

`User` è condiviso (`module_user_fila5`): chi sincronizza il modulo in un
altro progetto deve sapere che le due copie cancellate non esistono più.
La firma è identica (`execute(Model $authenticatable): Builder`), quindi la
migrazione di un eventuale chiamante è un rinomino, senza cambi di logica:

| Classe cancellata | Sostituta |
|---|---|
| `Modules\User\Actions\Auth\GetAuthenticationLogQueryAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |
| `Modules\User\Actions\Authentication\GetAuthenticationLogQueryForAuthenticatableAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |

Riverifica 2026-12-16 (secondo giro #178) sulle dieci altre basi presenti
sulla macchina di sviluppo (`base_fixcity_fila5`, `base_laravelpizza_fila5`,
`base_passaparola_fila5`, `base_predict_fila5`, `base_ptvx_fila5`,
`base_restaurant_fila5`, `base_roosko_fila5`, `base_techplanner_fila5`,
`base_trade_fila5`, `base_workorder_fila5`): nessun chiamante delle classi
cancellate fuori da `Modules/User` (cercati `laravel/app`, `config`,
`routes`, `database` e gli altri moduli). In ciascuna restano solo le due
vecchie classi e i due listener interni al modulo
(`LogoutListener`, `OtherDeviceLogoutListener`, 5 riferimenti), e tutte
hanno già `AuthenticationLogQueryAction`.

Conseguenza per il sync: è sicuro se viaggia il modulo intero, perché i
listener aggiornati (già sulla classe rimasta) arrivano insieme alle
cancellazioni. Un sync parziale delle sole cancellazioni romperebbe i
listener: in quel caso rinominare prima i loro `use` come da tabella.
La guardia `Issue178AuthenticationLogQueryGuardTest` (in
`tests/Unit/Actions/Activity/`) fallisce se un riferimento alle classi
cancellate resta in `Modules/*/app` o nell'`app/` ospite: eseguirla dopo
ogni sync.

## GetAuthenticationLogQueryAction

`Modules\User\Actions\Auth\GetAuthenticationLogQueryAction`

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Auth/GetAuthenticationLogQueryAction.php:15-27`.

### Input

- `Model $authenticatable` (`execute`, riga 22).

### Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su `authenticatable_type` (morph class) e `authenticatable_id` (riga 24-26).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-INV-1 | Il filtro è esattamente morph class e chiave del modello; nessun altro vincolo. Prova nel codice: righe 24-26. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

### Effetti collaterali

Nessuno: solo costruzione del builder.

### Errori

- Nessuna eccezione propria.

### Non fa

- Stesso corpo di [authentication-log-query-action](contracts-01.md) e di [get-authentication-log-query-for-authenticatable-action](contracts-01.md): duplicazione da rimuovere in un intervento dedicato (non fatto qui).

## GetAuthenticationLogQueryForAuthenticatableAction

`Modules\User\Actions\Authentication\GetAuthenticationLogQueryForAuthenticatableAction`

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php:12-25`.

### Input

- `Model $authenticatable` (`execute`, riga 19).

### Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su morph class e chiave (righe 21-23).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-FOR-AUTH-INV-1 | Il filtro è esattamente morph class e chiave del modello. Prova nel codice: righe 21-23. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Corpo identico a [authentication-log-query-action](contracts-01.md) e a [get-authentication-log-query-action](contracts-01.md): tre copie, da consolidare in un intervento dedicato (non fatto qui).

## GetCurrentDeviceAction

`Modules\User\Actions\GetCurrentDeviceAction`

Trova o crea la riga `Device` del dispositivo che sta facendo la richiesta, e ne aggiorna browser e versione. Codice: `app/Actions/GetCurrentDeviceAction.php:14-92`.

### Input

- `?string $mobileId`: identificativo del dispositivo mobile, se disponibile (`execute`, riga 26).
- Dipendenze iniettate: `Agent` (user agent) e `Device` (modello).

### Output

- `Device` (riga 42 con `mobile_id`, riga 51 senza).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DEVICE-INV-1 | Con `$mobileId` non null il dispositivo si cerca per `mobile_id`; con stringa vuota (anche `"0"`) lancia `InvalidArgumentException`. Prova nel codice: righe 31-36. Test esistente senza group: `tests/Unit/Actions/GetCurrentDeviceActionTest.php`, `tests/Unit/Actions/User/UserMiscActionsTest.php` (riferimento alla classe). | — (non dimostrato) |
| DEVICE-INV-2 | Senza `$mobileId` il dispositivo si cerca per tutti i dati di `getDeviceInfo()`. Prova nel codice: righe 45-46. Test esistente senza group: come sopra. | — (non dimostrato) |
| DEVICE-INV-3 | Ad ogni chiamata browser, versione e robot sono riscritti sulla riga trovata. Prova nel codice: righe 40, 49, 84-90. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Due scritture per chiamata: `firstOrCreate` (eventuale INSERT) e `update` (UPDATE). Nessuna transazione, nessun evento esplicito.

### Errori

- `InvalidArgumentException` per `mobileId` vuoto.
- Il controllo `RuntimeException` su `null` (righe 37-39, 46-48) non è raggiungibile: `firstOrCreate` non restituisce `null`.

### Non fa

- Non associa il dispositivo all'utente.
- Il ramo senza `mobileId` cerca per tutti i campi: un cambio di versione del browser crea una nuova riga invece di aggiornare la vecchia (conseguenza del criterio di ricerca, da verificare in base ai dati reali).

## RecordAuthenticationLogAction

`Modules\User\Actions\Auth\RecordAuthenticationLogAction`

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0002](decisions-01.md).
Sorgente: `app/Actions/Auth/RecordAuthenticationLogAction.php`. Chiamanti: `app/Listeners/LoginListener.php:75` (accesso riuscito) e
`app/Listeners/FailedLoginListener.php:38` (accesso fallito). Scrive dati personali: IP, user agent, orario dell'accesso.

### Input

- `UserContract&HasAuthentications $user`: l'utente (identità + capacità di avere registri di accesso). Mai la classe concreta `BaseUser`.
- `array $attributes`: `ip_address`, `user_agent`, `login_at`, `login_successful` (bool), `location` (array); passati così come sono a `authentications()->create()`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-AUTHLOG-INV-1 | Se la tabella `authentication_logs` manca sulla connessione del modello (`user`) scrive un `Log::warning` e ritorna: il login non diventa mai un errore 500 per colpa dell'audit (righe 50-58). | `USER-AUTHLOG-INV-1` (source-level: il test controlla che nel sorgente compaiano `hasTable` e `Log::warning`, non esegue l'Action) |
| USER-AUTHLOG-INV-2 | Se il database utenti non è configurato (`IsUserDatabaseConfiguredAction` falso) scrive un `Log::warning` e ritorna senza toccare il database (righe 40-48). | — (non dimostrato) |
| USER-AUTHLOG-INV-3 | Il parametro è tipizzato `UserContract&HasAuthentications` e non importa `BaseUser`: i listener controllano le stesse interfacce (riga 34). | `USER-AUTHLOG-INV-3` (source-level, come INV-1) |
| USER-AUTHLOG-INV-4 | Con database e tabella presenti la riga è creata sulla relazione `authentications()` dell'utente, sulla connessione `user` (`BaseModel::$connection`, riga 61). | — (non dimostrato) |

Test: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php`.
(Il vecchio ID `RECORD-AUTH-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-AUTHLOG-INV-*`, già nei test.)

### Effetti collaterali

1. `IsUserDatabaseConfiguredAction`: lettura della configurazione della connessione `user`.
2. `Schema::connection(<connessione>)->hasTable('authentication_logs')`: lettura dello schema.
3. `INSERT INTO authentication_logs` (via `$user->authentications()->create($attributes)`) con gli eventi Eloquent del modello `AuthenticationLog`.
4. In caso di salto: una riga di log applicativo con `connection`, `table`, `user_id` (e `database` se manca la tabella). Nessuna coda, nessuna email.

### Errori

- Nessuna eccezione per configurazione o tabella mancante (INV-1/INV-2): solo `Log::warning`.
- Gli altri errori del database durante l'`INSERT` (colonna mancante, vincolo) risalgono al listener.

### Non fa

- Non decide se l'accesso riesce e non lo blocca mai.
- Non calcola la posizione né legge l'IP: `location`, `ip_address`, `user_agent` arrivano dal listener.
- Non registra il metrico Pulse (lo fa `RecordLoginPulseAction`, chiamato dai listener subito dopo).
- Non ripulisce né ruota i registri vecchi: nessuna retention in questa Action.

### Limiti noti

- Limite noto: con la tabella mancante gli accessi **non sono registrati**, senza alcun segnale all'utente: serve monitorare i warning (`authentication_logs missing on user connection`).
- I due group presenti sono test source-level: dimostrano che certe righe di codice esistono, non il comportamento a runtime. INV-2 e INV-4 sono nel backlog test.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RecordAuthenticationLogAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

## RecordLoginPulseAction

`Modules\User\Actions\Login\RecordLoginPulseAction`

Registra un accesso nel contatore aggregato di Laravel Pulse. Codice: `app/Actions/Login/RecordLoginPulseAction.php:10-22`.

### Input

- `DateTimeInterface $loginAt`: momento dell'accesso (`execute`, riga 12).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PULSE-LOGIN-INV-1 | Registra il tipo `user_login` con chiave `all`, come conteggio. Prova nel codice: righe 14-19. Test esistente senza group: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php` (riferimento alla classe, non dedicato). | — (non dimostrato) |
| PULSE-LOGIN-INV-2 | Scrive solo bucket aggregati (`onlyBuckets`), nessuna riga di dettaglio. Prova nel codice: riga 20. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Scrittura nello storage di Pulse (bucket). Nessuna transazione, nessun evento.

### Errori

- Nessuna gestione esplicita.

### Non fa

- Non conta utenti distinti né esiti di login.
- Pulse conserva al massimo 7 giorni (vedi docblock di [get-login-history-action](contracts-01.md)): la storia lunga viene da `authentication_logs`.


---

## Fonte: `docs/contracts/remember-login-return-url-action.md`

---
title: "RememberLoginReturnUrlAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\RememberLoginReturnUrlAction"
qmd: "RememberLoginReturnUrlAction redirect login url.intended referer stesso host open redirect pagine auth"
---

# RememberLoginReturnUrlAction

Ricorda la pagina che ha mandato l'utente al login, così che `redirectIntended()` lo riporti indietro. Codice: `app/Actions/Auth/RememberLoginReturnUrlAction.php:22-79`.

## Input

- `Request $request`: query `redirect` e header `Referer` (`execute`, riga 26).

## Output

- `void`. Effetto: eventuale scrittura di `url.intended` in sessione.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| REMEMBER-RET-INV-1 | Sono accettati solo URL http/https sullo stesso host della richiesta; `//`, backslash, caratteri di controllo e altri schemi sono rifiutati. Prova nel codice: righe 46-78. Test esistente senza group: `tests/Feature/Auth/AuthFlowRedirectsTest.php` (riferimento alla classe). | — (non dimostrato) |
| REMEMBER-RET-INV-2 | Percorsi che contengono un segmento `auth` non sono mai memorizzati (non si torna al login). Prova nel codice: righe 72-74. Test esistente senza group: come sopra. | — (non dimostrato) |
| REMEMBER-RET-INV-3 | Il parametro `redirect` esplicito prevale e sovrascrive `url.intended` già presente. Prova nel codice: righe 29-34. Test esistente senza group: come sopra. | — (non dimostrato) |
| REMEMBER-RET-INV-4 | Senza `redirect` valido, un `url.intended` già presente non viene sovrascritto dal Referer. Prova nel codice: righe 36-38. Test esistente senza group: come sopra. | — (non dimostrato) |

## Effetti collaterali

Solo scrittura di sessione (`url.intended`). Nessun redirect, nessun database.

## Errori

- Errori di `parse_url` (`UrlException`) sono catturati e trattati come candidato non valido.

## Non fa

- Non esegue il redirect: lo fa `redirectIntended()` del chiamante.


---

## Fonte: `docs/contracts/resend-email-verification-action.md`

---
title: "ResendEmailVerificationAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Auth\\ResendEmailVerificationAction"
qmd: "ResendEmailVerificationAction reinvia mail verifica indirizzo email DCP-285 evento Verified"
---

# ResendEmailVerificationAction

Reinvia la mail di verifica dell'indirizzo, senza verificare nulla (DCP-285, D-04). Codice: `app/Actions/Auth/ResendEmailVerificationAction.php:16-33`.

## Input

- `MustVerifyEmail $user` (`execute`, riga 23).

## Output

- `bool`: `true` se la notifica è stata inviata, `false` se l'indirizzo era già verificato (righe 25-31).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESEND-VERIFY-INV-1 | Un indirizzo già verificato non riceve alcuna notifica. Prova nel codice: righe 25-27. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| RESEND-VERIFY-INV-2 | L'Action non emette l'evento `Verified`: lo emettono solo i controller che hanno validato id e hash. Prova nel codice: docblock righe 13-14, nessun dispatch nel corpo. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

## Effetti collaterali

Invia la notifica di verifica tramite `sendEmailVerificationNotification()` dell'utente. Se la notifica è in coda, l'invio effettivo è asincrono: non verificato per il tipo di notifica usato. Nessuna scrittura diretta.

## Errori

- Nessuna gestione esplicita: errori di invio si propagano.

## Non fa

- Non marca l'indirizzo come verificato.
- Non applica limiti di frequenza: il freno, se c'è, è del chiamante (vedi [consume-auth-submission-slot-action](contracts-01.md)).


---

## Fonte: `docs/contracts/retrieve-oauth-user-action.md`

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


---

## Fonte: `docs/contracts/retrieve-socialite-user-action.md`

---
title: "RetrieveSocialiteUserAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Socialite\\RetrieveSocialiteUserAction"
qmd: "RetrieveSocialiteUserAction ricerca socialite_users provider provider_id aggiorna token reflection placeholder no_token"
---

# RetrieveSocialiteUserAction

Cerca il collegamento SSO per provider e id esterno e ne aggiorna il campo `token` con il token ricevuto dal provider. Codice: `app/Actions/Socialite/RetrieveSocialiteUserAction.php`.

## Input

- `string $provider` (non vuoto), `SocialiteUserContract $user`.

## Output

- `?SocialiteUser`: il collegamento con `user` caricato e `token` aggiornato, oppure `null` se non esiste.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SOCIALITE-RETRIEVE-SU-INV-1 | Provider vuoto: `InvalidArgumentException`. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-SU-INV-2 | ID non stringa né intero: `RuntimeException`. Prova nel codice: `execute()`. | — (non dimostrato) |
| SOCIALITE-RETRIEVE-SU-INV-3 | Senza token leggibile, il campo riceve `'no_token_'.time()`. Prova nel codice: `execute()`, fallback. Test esistente senza group: `tests/Unit/UserGapAttackCoverageTest.php:175-187` (istanza). | — (non dimostrato) |

## Effetti collaterali

Una SELECT con eager load di `user`. Se il collegamento esiste: UPDATE di `socialite_users.token`. Nessuna transazione, evento o coda.

## Errori

- `InvalidArgumentException` e `RuntimeException` come sopra.
- `ReflectionException` è catturata e ignorata in silenzio.

## Non fa

- Scrive nel database il token di accesso del provider. Se il modello non lo cifra (cast), il token è in chiaro: da verificare in `SocialiteUser`.
- Il valore placeholder `no_token_<timestamp>` finisce nel database come se fosse un token.
- Il token è letto con reflection da più fonti; l'ordine è `getToken()`, `token()`, proprietà `token`, accesso diretto.
- Chiamanti in produzione: 2 riferimenti nel perimetro cercato.


---

## Fonte: `docs/contracts/revoke-all-user-tokens-action.md`

---
title: "Contratto — RevokeAllUserTokensAction"
type: contract
action: "Modules\\User\\Actions\\Passport\\RevokeAllUserTokensAction"
module: User
status: accepted
updated: 2026-11-26
qmd: "RevokeAllUserTokensAction revoca tutti access token Passport utente revoked update logout forzato"
---

# RevokeAllUserTokensAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Passport/RevokeAllUserTokensAction.php`.
Revoca in blocco gli access token Passport ancora attivi di un utente. Chiamanti: l'azione di massa `revoke_all_for_user` della risorsa Filament
`Filament/Clusters/Passport/Resources/OauthAccessTokenResource.php` (righe 144 e 292), per ogni `user_id` dei token selezionati. È un'operazione di amministrazione:
chiude accessi API già concessi. Non è quella usata dalla cancellazione dell'account (quella è [RevokeUserAccessAction](contracts-01.md)).

## Input

- `UserContract|string $user`: l'istanza (usa `->id`) oppure l'id utente come stringa (`Modules\Xot\Contracts\UserContract`).

## Output

- `int`: numero di token che erano attivi e sono stati revocati; `0` se non ce n'erano.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-ALL-INV-1 | Revoca solo i token dell'utente indicato e solo quelli non già revocati: i token di altri utenti restano attivi, quelli già revocati non sono contati (righe 33-35). | `PASSPORT-REVOKE-ALL-INV-1` |
| PASSPORT-REVOKE-ALL-INV-2 | Il valore di ritorno è il numero di righe aggiornate; senza token attivi è `0` (riga 35). | `PASSPORT-REVOKE-ALL-INV-2` |

Test: `tests/Feature/Actions/Passport/RevokeAllUserTokensActionTest.php` («revokes tokens for specific user only» e «does not revoke already revoked tokens» per INV-1; «returns count of revoked tokens» e «handles user with no tokens» per INV-2),
con database di test (connessione `user`, tabelle `oauth_access_tokens` e `oauth_clients`). Esiste una copia in `tests/Feature/Actions/RevokeAllUserTokensActionTest.php` (stessi casi, nessun group).

## Effetti collaterali

- Una sola `UPDATE oauth_access_tokens SET revoked = 1 WHERE user_id = ? AND revoked = 0` sulla connessione `user` (`OauthToken::where(...)->update(...)`, modello `app/Models/OauthToken.php`).
- Aggiornamento in massa: non passa dagli eventi Eloquent dei singoli modelli. Nessuna transazione, nessun evento, nessuna coda, nessuna notifica.

## Errori

- Nessuna eccezione propria. Errori del database risalgono al chiamante.

## Non fa

- Non revoca i refresh token (`oauth_refresh_tokens`): un refresh token valido può emettere un nuovo access token. [RevokeUserAccessAction](contracts-01.md) li revoca.
- Non ruota il remember token né invalida le sessioni web.
- Non cancella i token e non controlla chi la invoca: l'autorizzazione è del chiamante (la risorsa Filament).
- Non verifica che l'utente esista.

## Limiti noti

- Limite noto: con un `user_id` letto dalla selezione di record in `OauthAccessTokenResource`, il chiamante converte in stringa (righe 144, 292); l'Action non valida il valore (una stringa vuota non corrisponde a nessun token e ritorna `0`).
- Limite noto: l'accesso API di chi ha un refresh token non si chiude con questa Action sola.


---

## Fonte: `docs/contracts/revoke-client-action.md`

---
title: "RevokeClientAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\RevokeClientAction"
qmd: "RevokeClientAction revoca client OAuth2 Passport opzionale token associati revokeTokens"
---

# RevokeClientAction

Marca un client OAuth2 come revocato e, se richiesto, revoca in blocco i suoi access token. Codice: `app/Actions/Passport/RevokeClientAction.php`.

## Input

- `OauthClient|string $client`: istanza o id.
- `bool $revokeTokens`: se `true` revoca anche i token del client.

## Output

- `bool`: `true` se il client è stato trovato e marcato; `false` se non esiste (nessuna eccezione).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-CLIENT-INV-1 | Con id inesistente ritorna `false` senza scritture. Prova nel codice: `execute()`, controllo `instanceof`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:282`. | — (non dimostrato) |
| PASSPORT-REVOKE-CLIENT-INV-2 | Con `$revokeTokens = true` i token non revocati del client sono revocati prima del client. Prova nel codice: `execute()`, primo blocco. Test esistente senza group: nessuno sull'ordine. | — (non dimostrato) |
| PASSPORT-REVOKE-CLIENT-INV-3 | Il client finisce con `revoked = true`. Prova nel codice: `execute()`, `save()`. Test esistente senza group: stesso file (riferimento). | — (non dimostrato) |

## Effetti collaterali

Ordine: (opzionale) UPDATE in blocco su `oauth_tokens` filtrata per `client_id`; poi `save()` del client. Nessuna transazione: se il `save()` fallisce, i token restano già revocati. Nessun evento, nessuna coda.

## Errori

- Nessuna eccezione propria. Errori di database propagati.

## Non fa

- Non revoca i refresh token dei token del client.
- Le istanze `app(OauthClient::class)` e `app(OauthToken::class)` sono risolte nel corpo del metodo, non iniettate.


---

## Fonte: `docs/contracts/revoke-refresh-token-action.md`

---
title: "RevokeRefreshTokenAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\RevokeRefreshTokenAction"
qmd: "RevokeRefreshTokenAction revoca refresh token OAuth2 Passport revoked save"
---

# RevokeRefreshTokenAction

Revoca un singolo refresh token Passport. Codice: `app/Actions/Passport/RevokeRefreshTokenAction.php`.

## Input

- `OauthRefreshToken|string $token`: istanza o id.

## Output

- `bool`: `true` se trovato e marcato; `false` se l'id non esiste.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-REFRESH-INV-1 | Il token trovato finisce con `revoked = true` tramite `save()`. Prova nel codice: `execute()`. Test esistente senza group: `tests/Unit/Actions/Passport/PassportActionsCoverageBatch2Test.php:163`. | — (non dimostrato) |
| PASSPORT-REVOKE-REFRESH-INV-2 | Id inesistente: `false`, nessuna scrittura. Prova nel codice: `execute()`, controllo `instanceof`. | — (non dimostrato) |

## Effetti collaterali

Un `save()` su `oauth_refresh_tokens`. Nessuna transazione, evento o coda.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non tocca l'access token collegato.
- Su un token già revocato esegue comunque un `save()` e ritorna `true`.


---

## Fonte: `docs/contracts/revoke-token-action.md`

---
title: "RevokeTokenAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-11-24
action: "Modules\\User\\Actions\\Passport\\RevokeTokenAction"
qmd: "RevokeTokenAction revoca access token OAuth2 Passport e refresh token associato revoke"
---

# RevokeTokenAction

Revoca un access token Passport e, se presente, il suo refresh token. Codice: `app/Actions/Passport/RevokeTokenAction.php`.

## Input

- `OauthToken|string $token`: istanza o id.

## Output

- `bool`: `true` se il token è stato trovato; `false` se l'id non esiste.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PASSPORT-REVOKE-TOKEN-INV-1 | L'access token è revocato tramite `OauthToken::revoke()`. Prova nel codice: `execute()`. Test esistente senza group: riferimento in `tests/Unit/Actions/AdditionalActionsTest.php:76-79` (solo istanziazione). | — (non dimostrato) |
| PASSPORT-REVOKE-TOKEN-INV-2 | Se la relazione `refreshToken` esiste, anche il refresh token è revocato tramite `revoke()`. Prova nel codice: `execute()`, ramo `if ($token->refreshToken)`. | — (non dimostrato) |
| PASSPORT-REVOKE-TOKEN-INV-3 | Id inesistente: `false`, nessuna scrittura. Prova nel codice: `execute()`. | — (non dimostrato) |

## Effetti collaterali

Ordine: `revoke()` sull'access token, poi `revoke()` sul refresh token se presente. Due scritture separate, senza transazione: se la seconda fallisce, la prima resta.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non revoca altri token dell'utente o del client.
- Il comportamento interno di `OauthToken::revoke()` e `OauthRefreshToken::revoke()` non è stato riletto in questo contract: da verificare nei modelli.


---

## Fonte: `docs/contracts/revoke-user-access-action.md`

---
title: "Contratto — RevokeUserAccessAction"
type: contract
action: "Modules\User\Actions\Auth\RevokeUserAccessAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, passport, account, sicurezza, token, account-cancellato, sec-05]
---

# RevokeUserAccessAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché esiste: [ADR 0004](decisions-01.md).
Sorgente: `app/Actions/Auth/RevokeUserAccessAction.php`. Unico chiamante nel repo: `Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php:85`, dentro la
transazione di cancellazione dell'account. Chiude gli accessi già concessi: token Passport, refresh token, cookie «ricordami».

## Input

- `Modules\User\Models\BaseUser $user`: l'utente (già salvato) di cui chiudere gli accessi.

## Output

- `int`: numero di **access token** revocati ora (i refresh token non sono contati).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-REVOKE-INV-1 | Tutti gli access token non revocati dell'utente passano a `revoked = true`, i suoi refresh token pure, e i token di altri utenti restano intatti; il ritorno è il numero di access token revocati (righe 34-51). | `USER-REVOKE-INV-1` |
| USER-REVOKE-INV-2 | Se l'utente ha un remember token, questo è **ruotato** (nuova stringa casuale di 60 caratteri, scritta solo su quella colonna senza `save()`: un save annidato nell'evento `updated` della disattivazione rilanciava la revoca all'infinito), non azzerato: il vecchio cookie «ricordami» non vale più. | `USER-REVOKE-INV-2` |
| USER-REVOKE-INV-3 | Un utente senza remember token (stringa vuota) non viene salvato né modificato (riga 55). | `USER-REVOKE-INV-3` |
| USER-REVOKE-INV-4 | I refresh token sono revocati per **tutti** i token dell'utente, anche per quelli già revocati: un refresh token valido rigenererebbe l'accesso (righe 42-45, sottoquery su `oauth_access_tokens`). | — (non dimostrato) |

I test (`tests/Feature/Auth/DeletedAccountAccessTest.php`) creano righe in `oauth_access_tokens` e `oauth_refresh_tokens` e richiedono un database di test migrato.

## Effetti collaterali

In quest'ordine:

1. `SELECT id FROM oauth_access_tokens WHERE user_id = ? AND revoked = 0` (elenco in memoria).
2. `UPDATE oauth_refresh_tokens SET revoked = 1` per tutti i refresh token non revocati dei token dell'utente (una sola query con sottoquery).
3. `UPDATE oauth_access_tokens SET revoked = 1` per gli id letti al punto 1 (solo se l'elenco non è vuoto).
4. `users.remember_token` ruotato con `save()` sul modello passato (solo se non vuoto): scattano gli eventi Eloquent del modello utente.

Nessuna transazione propria (la apre il chiamante), nessuna coda, nessuna email, nessuna chiamata esterna.

## Errori

- Nessuna eccezione propria. Errori del database (connessione `user`, tabelle Passport assenti) risalgono al chiamante e, in `DeleteAccountAction`, annullano la transazione.

## Non fa

- Non cancella l'utente né imposta `deleted_at`: lo fa il chiamante (`DeleteAccountAction`, modulo Gdpr).
- Non chiude le sessioni web su altri dispositivi: cadono alla richiesta successiva perché [BuildActiveUserProviderAction](contracts-01.md) non trova più l'utente.
- Non revoca i client OAuth dell'utente né altri token (Sanctum, personal access token fuori da `oauth_access_tokens`).
- Non controlla i permessi di chi la invoca.

## Limiti noti

- Limite noto: il tipo del parametro è la classe interna `BaseUser`, non `UserContract`. Un modello utente di progetto che non estende `BaseUser` non può usarla.
- Esiste [RevokeAllUserTokensAction](contracts-01.md) (solo access token, senza refresh né remember token): non è un sostituto di questa.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RevokeUserAccessAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/send-otp-by-user-action.md`

---
title: "Contratto — SendOtpByUserAction"
type: contract
action: "Modules\User\Actions\Otp\SendOtpByUserAction"
module: User
status: accepted
created: 2026-11-24
updated: 2026-11-26
tags: [contract, action, otp, mail, password, email, credenziali]
---

# SendOtpByUserAction

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Sorgente: `app/Actions/Otp/SendOtpByUserAction.php`.
Unico chiamante: l'azione di tabella Filament `app/Filament/Resources/UserResource/Actions/SendOtpAction.php:24` (richiede conferma nel modale).
**Sostituisce la password dell'utente**: è un'operazione sulle credenziali, da usare solo dietro l'autorizzazione della risorsa Filament.

## Input

- `Modules\Xot\Contracts\UserContract $user`: l'utente che riceve la password temporanea.
- Dipendenze del costruttore: `PasswordData` (`otp_expiration_minutes`, default 5), `Str`, `Modules\User\Actions\Otp\Hasher`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-OTP-SEND-INV-1 | Dopo l'esecuzione `users.password` è l'**hash** della password temporanea (12 caratteri casuali), `is_otp` è `true` e `password_expires_at` è adesso + `otp_expiration_minutes` (righe 55-83). | `USER-OTP-SEND-INV-1` |
| USER-OTP-SEND-INV-2 | La password temporanea in chiaro non viene salvata: sta solo nella notifica `Otp`, mandata via route mail on-demand all'indirizzo `$user->email` (righe 92-95). | `USER-OTP-SEND-INV-2` |
| USER-OTP-SEND-INV-3 | L'ordine è: aggiornamento dell'utente, poi la mail, poi la notifica Filament di successo; se l'`update` fallisce non parte nessuna mail (righe 44-46). | — (non dimostrato) |

Test: `tests/Unit/Actions/Otp/SendOtpByUserActionTest.php` (database di test e `Notification::fake()`; `Str` e `Hasher` sono finti, il test non prova la casualità della password).
(Il vecchio ID `SEND-OTP-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-OTP-SEND-INV-*`.)

## Effetti collaterali

In quest'ordine:

1. `UPDATE users SET password = <hash>, is_otp = 1, password_expires_at = <scadenza>` (`$user->update([...])`, riga 79): scattano gli eventi Eloquent e gli observer del modello utente.
2. Notifica mail on-demand `Modules\User\Notifications\Auth\Otp` all'email dell'utente (`Notification::route('mail', ...)->notify(...)`, riga 94). Se la notifica è in coda dipende dalla classe `Otp`, non da questa Action.
3. Notifica Filament di successo alla sessione del chiamante (`FilamentNotification::make()->success()->send()`, riga 102).

## Errori

- Nessuna eccezione propria. Errori del database, della mail o della sessione risalgono al chiamante.
- Se la mail fallisce dopo l'`UPDATE`, la password è già stata sostituita (nessuna transazione, nessun rollback): l'utente non ha più la vecchia password e non ha ricevuto la nuova.

## Non fa

- Non controlla chi la invoca né se il destinatario è l'utente corrente: l'autorizzazione è del chiamante (policy della risorsa Filament).
- Non limita la frequenza: richiamarla due volte sostituisce di nuovo la password.
- Non verifica né consuma l'OTP: lo fanno `VerifyOtpHashAction`, `HashOtpValueAction`, `OtpHashNeedsRehashAction`.
- Non invalida sessioni, remember token o token Passport esistenti dell'utente.
- Non verifica che `$user->email` sia un indirizzo reale (un utente SPID/CIE ha `@noemail.local`).

## Limiti noti

- Limite noto: nessuna transazione tra `UPDATE` e invio mail (vedi Errori).
- Limite noto: con email segnaposto `@noemail.local` (utenti SPID/CIE, [UpsertUserFromDigitalIdentityAction](contracts-02.md)) la password viene sostituita e la mail non arriva a nessuno.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Otp/SendOtpByUserAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

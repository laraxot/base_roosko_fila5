# Manuale admin — User




## Scopo

Amministrare identità e accessi dal pannello Filament del modulo,
`/user/admin`. Resource reali (`app/Filament/Resources/`, verificato
2026-12-25): `UserResource`, `ProfileResource`, `RoleResource`,
`PermissionResource`, `TeamResource`, `TeamUserResource`,
`TeamInvitationResource`, `TeamPermissionResource`,
`DeviceResource`, `AuthenticationLogResource`,
`PasswordResetResource`, `ClientResource`, `OauthClientResource`,
`OauthAccessTokenResource`, `OauthAuthCodeResource`,
`OauthRefreshTokenResource`, `OauthPersonalAccessClientResource`,
`PersonalAccessTokenResource`, `SocialProviderResource`,
`SocialiteUserResource`, `SsoProviderResource`, `FeatureResource`,
`TenantResource`, `TenantUserResource` (più le basi
`BaseUserResource`/`BaseProfileResource`). Ruoli seminati
(`RoleSeeder`, guard `web`): `super-admin`, `admin`, `moderator`,
`editor`, `user`, `guest`.

## Accesso

1. Accedi a `/user/admin/login` con un account con ruolo `admin`
   (o `super-admin`) o permessi di gestione concessi.
2. Apri `/user/admin`: dashboard e Resource del modulo.

![Login pannello User](assets/user-admin-login.webp)

![Dashboard pannello User](assets/user-admin-dashboard.webp)
3. Se non vedi le sezioni di gestione, il tuo ruolo non ha i
   permessi: non è aggirabile da User, va corretto da chi assegna i
   ruoli.

## Operazioni passo passo

### Utenti e profili
1. Apri l'elenco utenti (`UserResource`) nel pannello.

![Utenti](assets/user-admin-users.webp)
2. Cerca per nome/email, apri la scheda e verifica `Profile`,
   dispositivi (`Device`) e log (`AuthenticationLog`).
3. Correggi i dati anagrafici di sistema; per dati da dipendente
   (contratti, ferie) rimanda a Employee.

### Ruoli e permessi
1. Apri ruoli (`Role`) e permessi (`Permission`).
2. Assegna a un ruolo solo i permessi necessari (minimo privilegio).
3. Assegna il ruolo all'utente o al team e verifica con un account
   di prova che l'accesso sia quello atteso.
4. Le policy stanno in `app/Models/Policies/`, non in
   `app/Policies/` (vedi errori in [README.md](README.md)).

![Ruoli](assets/user-admin-roles.webp)

![Permessi](assets/user-admin-permissions.webp)

### Team e inviti
1. Crea o apri un team (`Team`).
2. Invita membri (`TeamInvitation`) o aggiungi appartenenze
   (`TeamUser`, `Membership`) secondo il flusso esposto dall'ospite.
3. Revoca inviti pendenti non più validi e rimuovi appartenenze
   obsolete: i permessi derivati devono sparire con esse.

### OAuth e login social
1. Per le API, gestisci client e token Laravel Passport secondo
   `config/passport.php`; non condividere mai segreti client.
2. Per il login social verifica provider abilitati
   (`SocialProvider`, `SsoProvider`, `config/socialite.php`).
3. In caso di compromissione, revoca token/dispositivi (`Device`)
   e forza il reset password (`PasswordReset`) dell'utente.

### Configurazioni collegate
`config/passport.php`, `config/socialite.php`,
`config/password.php` e retention dei dati sono dichiarate nel
README verificato: modificarle è attività da sviluppatore/ospite,
non da pannello, salvo quanto l'ospite espone.

## Cosa non puoi fare

- Non configuri domini/isolamento per organizzazione: è Tenant.
  I modelli `Tenant`/`TenantUser` in User sono solo il lato
  appartenenza e vanno tenuti allineati con Tenant.
- Non gestisci il personale come dipendenti: è Employee.
- Non invii notifiche da User: passano da Notify.
- Non devi creare un ruolo «tutto permesso» senza decisione
  esplicita dell'ospite: vedi `superadmin.md`.

## Errori frequenti

- **Utente creato ma senza accesso**: manca ruolo/permesso o
  appartenenza al team giusto.
- **Permessi residui dopo rimozione dal team**: verifica
  `TeamUser`/`Membership` e ruoli diretti sull'utente.
- **Due anagrafiche Tenant divergenti**: `Tenant`/`TenantUser` in
  User non allineati con il modulo Tenant.
- **Token OAuth esposto**: revoca subito client/token Passport e
  ruota il segreto; non incollarlo in ticket o chat.
- **Login social duplicato**: collega `SocialiteUser` all'account
  esistente invece di crearne un secondo.
- **Policy non trovate**: stanno in `app/Models/Policies/`, non in
  `app/Policies/`; controllare lì prima di cercare un bug.

## Screenshot da catturare

Reali già in repo (`assets/*.webp`, catture 2026-12-01, metadati
in `screenshots.json`): login, dashboard, utenti, creazione utente,
ruoli, permessi, team, tenant, impostazioni, profilo. Da catturare
ancora, ruolo admin, dati fittizi, segreti oscurati: scheda utente
con dispositivi/log, inviti team, client/token OAuth.



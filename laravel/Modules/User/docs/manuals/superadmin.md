# Manuale superadmin — User

## Scopo

Il superadmin è il ruolo `super-admin` seminato dal modulo
(`database/seeders/RoleSeeder.php`, verificato 2026-12-25): guard
`web`, riceve **tutti** i permessi (`syncPermissions` su tutti i
`Permission` guard `web`) e, per commento nel seeder, passa anche
da `Gate::before`. Gli altri ruoli seminati sono `admin`,
`moderator`, `editor`, `user`, `guest`; `moderator`/`editor`/`guest`
restano seminati perché il modulo è condiviso fra progetti e si
tolgono solo dopo censimento a zero titolari in produzione
(decisione R1 citata nel seeder).

Non esiste un pannello separato: il superadmin usa `/user/admin`
come l'admin (vedi [admin.md](admin.md)), ma senza limiti di
permesso. Il dettaglio campo per campo è in
[manuale-super-admin.md](./manuale-super-admin.md) (client
OAuth/Passport, provider sociali, template mail, allow-list domini,
impostazioni di sistema).

## Accesso

`/user/admin/login` con un account nominativo con ruolo
`super-admin`. Mai account condivisi: azioni e accessi devono
essere attribuibili in `AuthenticationLog`/`Device`.

## Operazioni passo passo

1. Assegnare `super-admin` a pochissimi account nominativi da
   `RoleResource`/`UserResource`; registrare ogni assegnazione e
   revoca.
2. Controllare periodicamente `AuthenticationLog` e `Device` degli
   account `super-admin`; revocare dispositivi/token anomali.
3. OAuth Passport (`ClientResource`, `OauthClientResource`,
   `OauthAccessTokenResource`, `config/passport.php`) e provider
   sociali (`SocialProviderResource`, `SsoProviderResource`,
   `config/socialite.php`): mai segreti in chiaro in ticket/chat;
   in caso di esposizione revocare e ruotare subito.
4. Verificare dopo ogni seed che `super-admin` abbia tutti i
   permessi attesi e che gli altri ruoli abbiano solo i propri
   (minimo privilegio): un permesso nuovo non deve finire a ruoli
   generici per errore.
5. Provider dichiarati in `module.json`: `UserServiceProvider`,
   `Filament\AdminPanelProvider`, `PassportServiceProvider`,
   `SocialiteServiceProvider`; richiede Xot e UI, `phpVersion: ^8.3`.

## Cosa non può fare (confini, anche con tutti i permessi)

- Non sostituisce Tenant (domini, isolamento, configurazione per
  organizzazione) né Employee (contratti, timbrature, ferie).
  `Tenant`/`TenantUser` in User sono il lato appartenenza: una sola
  anagrafica tenant, in Tenant.
- Non invia notifiche da User: passano da Notify (canali
  email/SMS/WhatsApp/Telegram/push dentro Notify).
- Non rende vere funzionalità assenti dal codice: se una Resource
  non esiste in `app/Filament/Resources/`, nessun ruolo la crea.

## Errori frequenti

- **`super-admin` assegnato per comodità**: viola il minimo
  privilegio; preferire `admin` o ruoli mirati.
- **Account superadmin condiviso**: impossibile attribuire le
  azioni nei log.
- **Token/segreto OAuth esposto**: revoca immediata di
  client/token e rotazione del segreto.
- **Ruoli generici con permessi residui**: `moderator`/`editor`/
  `guest` possono esistere senza lettori in alcuni progetti;
  censire i titolari prima di rimuoverli o assegnarli.

## Screenshot

Reali in `assets/*.webp` (login, dashboard, utenti, ruoli,
permessi, team, tenant, impostazioni; catture 2026-12-01, metadati
in `screenshots.json`). Da catturare, segreti oscurati: schermata
ruoli con `super-admin` e permessi assegnati, client OAuth.

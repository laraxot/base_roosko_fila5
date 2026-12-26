# User — identità e accessi Laraxot

## Scopo: perché esiste

Ogni applicazione Laraxot deve sapere chi sei, cosa puoi fare e a
quale squadra appartieni, senza riscrivere login, ruoli e OAuth in
ogni base. User è il mattoncino dell'identità: autenticazione,
autorizzazione e appartenenza, uguali ovunque, configurati
dall'applicazione ospite.

## Cosa fa

- Autenticazione web e API: utenti, profili, dispositivi collegati,
  log di autenticazione, reset password (`User`, `Profile`, `Device`,
  `AuthenticationLog`, `PasswordReset`).
- Autorizzazione con ruoli e permessi (`Role`, `Permission` e pivot),
  policy configurabili, pannello Filament di gestione.
- Team e appartenenze con inviti (`Team`, `TeamUser`,
  `TeamInvitation`, `Membership`).
- OAuth per le API con Laravel Passport (client, token, device code)
  e login social con Socialite (`SocialProvider`, `SocialiteUser`,
  `SsoProvider`), provider dichiarati in `module.json` e
  `app/Providers/`.
- Configurazioni dedicate: `config/passport.php`,
  `config/socialite.php`, `config/password.php`, retention dei dati.

## Confini: cosa non fa

- Non è il modulo Tenant: qui stanno persone, team e accessi;
  domini, isolamento dati e configurazione per organizzazione stanno
  in Tenant. I modelli `Tenant`/`TenantUser` presenti qui sono il
  lato appartenenza dell'utente, **da tenere allineati** con Tenant
  per non creare due anagrafiche.
- Non gestisce il personale come dipendenti (contratti, timbrature,
  ferie): quello è Employee. Un utente del sistema e un dipendente
  sono concetti diversi.
- Non invia notifiche per conto proprio: le comunicazioni passano
  dal modulo Notify.

## Installazione come submodule Laraxot

Nelle basi Laraxot si monta come submodule Git in
`laravel/Modules/User` (branch `dev`), attivo in
`modules_statuses.json`; `module.json` dichiara provider User,
Filament, Passport e Socialite e richiede Xot e UI.

## Stack

Laravel 13, Filament 5, PHP ^8.3 dichiarato in `module.json`
(badge README ^8.4: **da allineare**). Dipendenze da
`composer.json`: Laravel Passport, SocialiteProviders, export dati
personali Spatie.

## Documentazione

- Indice: `docs/00-index.md`, manuali per figura: `docs/manuals/`
- Autenticazione: `docs/auth-login-implementation.md`,
  `docs/auth-pages-implementation.md`, SSO: `docs/sso/`
- Decisioni: `docs/adr/`, contratti: `docs/contracts/`,
  second brain: `docs/wiki/`, `docs/bmad/`

---
title: "Manuali utente — modulo User"
type: index
status: active
qmd: "manuali utente admin super admin altre figure indice"
---

# Manuali utente — modulo User

Manuali per figura, in italiano, con screenshot reali dell'istanza di
prova (`assets/`, metadati in `screenshots.json`, catture
2026-12-01). Le pagine pubbliche del frontoffice finale appartengono
al tema ospitante: i manuali qui documentano le capacità del modulo
e le schermate del pannello `/user/admin`.

User è il mattoncino identità Laraxot: autenticazione,
autorizzazione e appartenenza (ruoli, permessi, team, OAuth),
montato come submodule in `laravel/Modules/User` (branch `dev`),
richiede Xot e UI (`module.json`, `phpVersion: ^8.3`). Confini: non
è Tenant (domini, isolamento dati, configurazione per
organizzazione), non è Employee (personale come dipendenti), le
comunicazioni passano da Notify.

Ruoli reali seminati (`RoleSeeder`, guard `web`): `super-admin`
(tutti i permessi), `admin`, `moderator`, `editor`, `user`, `guest`.

## Manuali per figura

| Manuale | Pubblico | Contenuto |
|---|---|---|
| [user.md](user.md) | Utente normale | Accesso, profilo, dispositivi, team, reset password, login social |
| [admin.md](admin.md) | Admin | Utenti, ruoli, permessi, team, OAuth dal pannello `/user/admin`, con screenshot reali |
| [superadmin.md](superadmin.md) | Super-admin | Ruolo `super-admin`, assegnazioni, OAuth/provider, cautele |
| [manuale-utente-frontoffice.md](manuale-utente-frontoffice.md) | Cittadino / utente finale | Registrazione, accesso, recupero password, verifica email, dispositivi e cronologia accessi lato self-service |
| [manuale-admin.md](manuale-admin.md) | Amministratore di tenant | Lavoro quotidiano nel pannello: utenti, ruoli, permessi, team, tenant, audit |
| [manuale-super-admin.md](manuale-super-admin.md) | Super admin / tecnico | Client OAuth/Passport, provider sociali, template mail, allow-list domini, impostazioni di sistema |
| [manuale-altre-figure.md](manuale-altre-figure.md) | Operatori, lettori, supporto | Cosa vede un utente non admin: profilo, sezioni permesse, propri dispositivi/accessi |
| [manuale-utente.md](../wiki/manuals-extended-01.md) | Riferimento completo | Descrizione campo per campo di ogni schermata del pannello, con difetti noti |

Regole: nomi kebab-case senza date; solo funzionalità verificate nel
codice (`app/`, `routes/`, `docs/contracts/`); gli screenshot
provengono solo da `assets/*.webp` esistenti.

## Screenshot reali verificati

`assets/auth-login.png`, `assets/user-admin-login.webp`,
`assets/user-admin-dashboard.webp`, `assets/user-admin-users.webp`,
`assets/user-admin-users-create.webp`,
`assets/user-admin-roles.webp`, `assets/user-admin-permissions.webp`,
`assets/user-admin-teams.webp`, `assets/user-admin-tenants.webp`,
`assets/user-admin-setting.webp`,
`assets/user-admin-my-profile.webp` — esistenza e metadati
(`screenshots.json`: path `/user/admin/...`, status 200, catture
2026-12-01) riverificati 2026-12-25; contenuto visivo da
ricontrollare prima del push. Liste di cattura residue in ciascun
manuale.

## Errori e incoerenze (segnalati, non corretti nel codice)

1. **File obsoleti/duplicati — NON cancellati**:
   `manuale-utente.pdf` e `user-manual.md` duplicano i manuali
   sopra con nomi vecchi. Assorbire e rimuovere con decisione
   esplicita. Anche la doppia serie `user/admin/superadmin.md` +
   `manuale-*.md` va consolidata in una sola per figura.
2. **Policy fuori posto**: `app/Models/Policies/` invece di
   `app/Policies/`. Spostare o documentare registrazione.
3. **Residui nei modelli**: `OauthAccessToken.php.old`,
   `Membership.Jetstream`, `TeamInvitation.Jetstream` in
   `app/Models/`. Rimuovere o spostare fuori dal codice attivo.
4. **Root affollata**: `ANALYST-REPORT.md`,
   `STORY-USER-AUDIT-IMPROVEMENTS.md`, `PHILOSOPHY.md`,
   `MAX_GIT_OBJECTS` (0 byte), `apache-local.conf`,
   `package-lock.json`. Spostare report/storie in `docs/wiki/` o
   `docs/bmad/`, rimuovere il file vuoto.
5. **Badge PHP incoerente**: README repo `^8.4` vs `module.json`
   `^8.3`; `composer.json` senza vincolo `php`. Allineare a `^8.3`.
6. **Duplicazione Tenant**: `Tenant`/`TenantUser` in User da tenere
   allineati con il modulo Tenant; una sola anagrafica in Tenant,
   qui solo appartenenza, con contratto in `docs/contracts/`.
7. **`.php-cs-fixer.dist.php` in `app/Filament/Resources/`**:
   configurazione fuori posto, spostare in root.

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/User/docs/manuals/manuale-utente.md
@see laravel/Modules/User/docs/manuals/manuale-admin.md
@see laravel/Modules/User/docs/manuals/manuale-super-admin.md
@see laravel/Modules/User/docs/manuals/manuale-utente-frontoffice.md
@see laravel/Modules/User/docs/manuals/manuale-altre-figure.md
@see laravel/Modules/User/docs/manuals/screenshots.json

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.py` da eseguire prima di ogni push che tocca `docs/`.

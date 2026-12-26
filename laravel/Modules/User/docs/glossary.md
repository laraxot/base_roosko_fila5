---
title: "Glossario di dominio User"
type: glossary
owner: User
updated: 2026-12-22
qmd: "glossario User BaseUser profilo team tenant dispositivo autenticazione"
related:
  - README.md
  - contracts/get-notifiable-email-action.md
---

# Glossario di dominio User

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/User/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Utente | Persona che accede al back office; modello autenticabile del modulo. | `app/Models/BaseUser.php` |
| Profilo | Dati anagrafici collegati all'utente. | `app/Models/BaseProfile.php` |
| Team | Gruppo di appartenenza dell'utente. | `app/Models/BaseTeam.php`, `app/Models/BaseTeamUser.php` |
| Tenant | Contesto multi-ente a cui l'utente può appartenere. | `app/Models/BaseTenant.php` |
| Dispositivo | Dispositivo associato all'accesso. | `app/Models/Device.php`, `app/Models/DeviceUser.php` |
| Email di notifica | Indirizzo per reset password e verifica email. | `app/Actions/Auth/GetNotifiableEmailAction.php` |
| Ruoli e permessi | Configurazione Shield letta dalle Action `Get*Configuration`. | `app/Actions/Shield/GetPermissionsConfigurationAction.php` |

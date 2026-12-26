---
id: module-notify-readme
title: "Notify — Consegna delle Comunicazioni Applicative"
type: module-readme
category: module-documentation
module: Notify
status: active
tags: [notify, notifications, channels, templates]
created: 2026-09-14
updated: 2026-12-23
qmd: "notify notifications mail push sms templates queue module documentation"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/68"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/69"
related:
  - "./docs/"
sources: []
---

# Notify

Il modulo chiamante decide quando notificare e cosa comunicare. Notify gestisce la consegna via email, SMS, WhatsApp, Telegram e push FCM, con template versionati, temi, contatti e log. I provider leggono le credenziali dalla configurazione dell’applicazione ospite.

## Integrazione

Il modulo vive in `laravel/Modules/Notify`. Controlla [dipendenze e provider](module.json), [pacchetti Composer](composer.json) e attivazione con `php artisan module:list` da `laravel/`. User gestisce i destinatari, Media gli allegati e Tenant la configurazione per cliente. Le Actions di consegna e le pagine di amministrazione Filament seguono i contratti Laraxot.

- [Indice tecnico](docs/wiki/reference/raccolta-funzionalita.md#00-index-047232544f) e [canali](docs/wiki/reference/raccolta-funzionalita.md#notification-channels-implementation-b940b0b8cc)
- [Contratti delle Actions](docs/contracts/) e [decisioni](docs/adr/)
- [Storie BMAD](docs/stories/) e [wiki](docs/wiki/)
- [Controlli prima di proporre modifiche](docs/wiki/reference/raccolta-funzionalita.md#contributing-notify-d8296fceee)

I test con provider simulati verificano il comportamento locale. Consegna esterna, code e tentativi automatici richiedono una verifica separata nell’ambiente ospite.

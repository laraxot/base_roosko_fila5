---
qmd: "index"
issues:
  - "https://github.com/laraxot/module_quaeris_fila5/issues/163"
  - "https://github.com/laraxot/module_quaeris_fila5/issues/72"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
title: "concepts index — Notify"
type: index
tags: [concepts, Notify]
created: 2026-05-11
updated: 2026-12-22
---

# Contratti di Notify

## Notifiche nel database

Il [contratto dei destinatari](notifications-database-contract.md) distingue
le connessioni del pannello Notify e delle notifiche utente.

## SMS

[SmsChannel](../../../app/Channels/SmsChannel.php) delega a
[SmsActionFactory](../../../app/Factories/SmsActionFactory.php) la scelta
del driver. In assenza di una preferenza esplicita, la factory legge
`sms.default` da `SMS_DRIVER`. Per la storia dei provider vedere la
[decisione sulle azioni SMS](../reference/raccolta-architettura.md#sms-actions-consolidation-ec083325ef).

## Modelli email

[MailTemplate](../../../app/Models/MailTemplate.php) protegge lo slug
con `preventOverwrite()`. Anche l'aggiornamento del contatore operato da
[SpatieEmail](../../../app/Emails/SpatieEmail.php) deve lasciare valido
lo slug usato da `findForMailable()`. Vedere la
[migrazione del modello](../../../database/migrations/2026_12_16_140101_create_mail_templates_table.php).

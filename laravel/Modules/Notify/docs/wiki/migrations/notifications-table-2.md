---
title: "notifications table — migrazione owner Notify"
type: reference
tags: [notify, migration, notifications, user-connection]
created: 2026-06-10
updated: 2026-12-22
qmd: "create_notifications_table Notify XotBaseMigration user connection"
issues:
  - "https://github.com/laraxot/module_quaeris_fila5/issues/163"
  - "https://github.com/laraxot/module_quaeris_fila5/issues/72"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
---

# Migrazione delle notifiche utente

La [migrazione utente](../../../database/migrations/2026_06_10_134000_create_notifications_table.php)
usa `XotBaseMigration` e il modello `Modules\User\Models\Notification`.
Il database fisico dipende dalla configurazione della connessione `user`.
Per il pannello e gli aggiornamenti fare riferimento al
[contratto dei destinatari](../concepts/notifications-database-contract.md).

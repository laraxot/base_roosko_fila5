---
title: "Registro delle verifiche Notify"
type: log
created: 2026-12-22
updated: 2026-12-22
tags: [notify, wiki]
qmd: "verifiche Notify"
issues:
  - "https://github.com/laraxot/module_quaeris_fila5/issues/163"
  - "https://github.com/laraxot/module_quaeris_fila5/issues/72"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
---

# Registro delle verifiche Notify

Il 22 dicembre 2026 il [contratto dei destinatari](concepts/notifications-database-contract.md)
è stato verificato su MariaDB temporaneo con dati sintetici. Il test di
segregazione falliva prima della migrazione perché l'UUID riletto era un intero.
Dopo la conversione sono passati i sette test dei pannelli, anche in aggiornamento.

---
title: "Glossario di dominio Activity"
type: glossary
owner: Activity
updated: 2026-12-22
qmd: "glossario Activity log attività StoredEvent Snapshot LogViewer GetLogFilePathAction"
related:
  - index.md
  - contracts/get-log-file-path-action.md
---

# Glossario di dominio Activity

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Activity/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Attività | Riga del registro delle operazioni, sul modello Spatie activity log. | `app/Models/Activity.php` |
| Evento memorizzato | Evento persistito per la ricostruzione dello storico. | `app/Models/StoredEvent.php` |
| Snapshot | Stato salvato di un aggregato. | `app/Models/Snapshot.php` |
| Visualizzatore log | Pagina Filament che elenca e legge i file di `storage/logs`. | `app/Filament/Pages/LogViewer.php` |
| Percorso del file di log | Unico punto che trasforma il nome scelto in un percorso dentro la cartella dei log. | `app/Actions/Log/GetLogFilePathAction.php` |
| Cartella dei log | Percorso reale della cartella, `storage/logs` salvo diversa indicazione. | `app/Actions/Log/GetLogDirectoryAction.php` |

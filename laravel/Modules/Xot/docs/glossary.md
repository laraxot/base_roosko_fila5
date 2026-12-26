---
title: "Glossario di dominio Xot"
type: glossary
owner: Xot
updated: 2026-12-22
qmd: "glossario Xot XotBase QueueableAction XotData AssetAction public_html contratto"
related:
  - README.md
  - contracts/xotbase-classes.md
  - code-quality.md
---

# Glossario di dominio Xot

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Xot/`.

| Termine | Significato | Nel codice |
|---|---|---|
| XotBase | Classi base Filament che gli altri moduli estendono: resource, pagina, form, tabella, infolist. | `app/Filament/Resources/XotBaseResource.php`, `app/Filament/Resources/Pages/XotBaseResourcePage.php` |
| Queueable Action | Un caso d'uso in una classe con `execute()`, eseguibile subito o in coda. | `app/Actions/`, ADR [0001](adr/0001-actions-over-services.md) |
| Get, non Resolve | Le Action di lettura e derivazione si chiamano `Get*`. | ADR [0016](adr/0016-action-names-get-not-resolve.md) |
| XotData | Dati di configurazione del framework letti dai moduli. | `app/Datas/XotData.php` |
| AssetAction | Restituisce l'URL pubblico di un asset, senza copiare il file. | `app/Actions/File/AssetAction.php` |
| Document root | `public_path()` punta a `public_html/`, non a `laravel/public`. | `laravel/app/Application.php` |
| Contratto di classe | Cosa una `XotBase*` garantisce a chi la estende. | [contracts/xotbase-classes.md](contracts/xotbase-classes.md) |

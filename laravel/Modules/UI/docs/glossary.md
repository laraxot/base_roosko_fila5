---
title: "Glossario di dominio UI"
type: glossary
owner: UI
updated: 2026-12-22
qmd: "glossario UI blocco GetLocalizedBlockDataAction Cms tema componente"
related:
  - README.md
  - contracts/get-localized-block-data-action.md
---

# Glossario di dominio UI

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/UI/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Blocco | Componente di rendering di una sezione di pagina. | `app/View/Components/Render/Block.php` |
| Dati localizzati del blocco | Parametri della vista, delegati a Cms solo se quella classe esiste. | `app/Actions/Block/GetLocalizedBlockDataAction.php` |
| Delega Cms | UI non importa Cms: usa il nome della classe come stringa. | [adr/0004-optional-cms-delegation-for-block-data.md](adr/0004-optional-cms-delegation-for-block-data.md) |

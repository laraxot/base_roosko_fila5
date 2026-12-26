---
title: "Glossario di dominio Lang"
type: glossary
owner: Lang
updated: 2026-12-22
qmd: "glossario Lang traduzione locale GetTranslatableLocalesAction editor file"
related:
  - README.md
---

# Glossario di dominio Lang

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Lang/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Lingue traducibili | Elenco delle lingue su cui si possono modificare le traduzioni. | `app/Actions/GetTranslatableLocalesAction.php` |
| Lingua predefinita | Lingua con cui si apre l'editor: quella salvata se è tra le lingue scelte, altrimenti il fallback del chiamante. | `app/Actions/GetDefaultTranslatableLocaleAction.php` |
| File di traduzione | File PHP o JSON modificato dall'editor Filament. | `app/Filament/Resources/TranslationFileResource.php` |
| Pubblicazione | Scrittura delle traduzioni verso i file del progetto. | `app/Actions/PublishTranslationAction.php` |
| Unione | Fusione di chiavi di traduzione. | `app/Actions/MergeTranslationsAction.php` |

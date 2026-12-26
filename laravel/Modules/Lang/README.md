---
id: module-lang-readme
title: "Lang — Localizzazione e Traduzioni"
type: module-readme
module: Lang
status: active
created: 2026-09-14
updated: 2026-11-26
tags: [lang, i18n, localization, translations]
qmd: "lang localization translations editor synchronization fallback module documentation"
issues:
  - "https://github.com/laraxot/module_lang_fila5/issues/54"
discussions:
  - "https://github.com/laraxot/module_lang_fila5/discussions/55"
related:
  - "./docs/"
sources: []
---

# Lang — Lingue e traduzioni

## Scopo: perché esiste

Un'applicazione Laraxot deve parlare la lingua dell'utente senza che
ogni modulo inventi il suo sistema di traduzioni. Lang è il
mattoncino unico per locale, chiavi di traduzione, contenuti
traducibili e cambio lingua, coerente in tutte le basi.

## Cosa fa

Verificato nel codice: modelli `Translation`, `TranslationFile`,
`LanguageLine`, `TranslatableModel`; Actions per leggere/scrivere
file di traduzione, sincronizzare e unire le chiavi, pubblicare,
elencare i locale traducibili e le opzioni lingua; dipendenze
`mcamara/laravel-localization`, `lara-zeus/spatie-translatable`,
`rinvex/countries`, `spatie/laravel-sluggable`; UI Filament con
editor delle traduzioni e switcher di lingua.

- File di traduzione e chiavi sincronizzate tra moduli e base.
- Editor admin delle traduzioni in Filament.
- Contenuti di modello traducibili e gestione dei locale.

## Confini: cosa non fa

Non traduce automaticamente i contenuti e non decide i testi: fornisce
strumenti e convenzioni. I testi di dominio restano nei moduli
proprietari (`lang/` di ciascun modulo); Lang li raccoglie e li rende
modificabili.

## Installazione (submodule Laraxot)

Non è un pacchetto standalone da installare da solo: è un mattoncino
Laraxot, montato come submodule git nella base che lo usa.

```bash
git submodule add git@github.com:laraxot/module_lang_fila5.git laravel/Modules/Lang
git submodule update --init --recursive
```

Poi attivare il modulo in `laravel/modules_statuses.json` della base,
eseguire le migrazioni e verificare l'avvio con `php artisan about` e
`php artisan module:list` (se disponibile nella base). Dipendenze e
provider seguono le convenzioni Laraxot/Xot della base ospitante.

## Stack

PHP ^8.3, Laravel, Filament 5, convenzioni Laraxot/Xot; localization
via mcamara e contenuti traducibili via spatie-translatable.

## Documentazione

- Indice: [docs/README.md](docs/README.md) e [docs/00-index.md](docs/00-index.md)
- Switcher e bandiere: [docs/language-switcher-and-flags.md](docs/language-switcher-and-flags.md)
- Traduzioni di modello: [docs/model-translations.md](docs/model-translations.md)

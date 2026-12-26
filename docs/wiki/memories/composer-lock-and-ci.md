---
title: "composer.lock versionato: CI e bundle del tema riproducibili"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "composer lock versionato ci filament versione bundle tema riproducibile merge plugin package discover storage"
---

# `composer.lock` versionato

## Cosa è successo

Il job «Bundle del tema TwentyOne» era rosso da novembre, per due cause:
1. il bundle non era stato ricompilato dopo una modifica ai sorgenti;
2. senza lock, la CI risolveva una Filament diversa da quella locale, e il CSS compilato cambiava (`app-BDAB_bSH.css` in CI contro `app-BN5tB-v2.css` in locale).

## Cosa si è fatto (base #15)

- `laravel/composer.lock` versionato. Una seconda regola `*.lock` nel `.gitignore` annullava l'eccezione `!laravel/composer.lock` ed è stata tolta.
- La CI esegue solo `composer install`. Dopo aver cambiato il `composer.json` dell'app o di un modulo: `composer update <pacchetto>` e commit del lock.
- Il composer interno di `wikimedia/composer-merge-plugin` («Running composer update to apply merge settings») lancia `package:discover` anche con `--no-scripts`. Per questo i job creano `storage/framework/{cache,sessions,views}` prima dell'installazione.

## Avvisi noti

`composer audit`: `tecnickcom/tcpdf` < 7 tramite `spipu/html2pdf`. Non c'è un aggiornamento applicabile (base #19).

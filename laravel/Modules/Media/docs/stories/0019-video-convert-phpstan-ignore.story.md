---
document_type: story
updated: 2026-12-16
title: "Media: conversione video senza phpstan-ignore, formato via inFormat()"
status: review
date: 2026-12-02
module: Media
related:
  - ../contracts/convert-video-by-convert-data-action.md
  - ../contracts/convert-video-by-media-convert-action.md
  - ../../tests/Unit/Actions/ConvertVideoFormatTest.php
qmd: "media ConvertVideoByConvertDataAction ConvertVideoByMediaConvertAction phpstan-ignore method.notFound addFilter inFormat preset laravel-ffmpeg"
---

# Media: conversione video senza phpstan-ignore, formato via inFormat()

## Context and Problem Statement

`ConvertVideoByConvertDataAction` e `ConvertVideoByMediaConvertAction` avevano un
`@phpstan-ignore-next-line method.notFound` sulla chiamata
`->addFilter('-preset', 'ultrafast')->save($file_new, $formatInstance)`.

Causa (letta nel vendor `pbmedia/laravel-ffmpeg` 8.10.0):

- `MediaExporter` dichiara `@mixin PHPFFMpeg`; `addFilter()` vive in `Drivers/InteractsWithFilters`
  con ritorno `self` = `PHPFFMpeg`. PHPStan quindi vede `save()` su `PHPFFMpeg`, che non lo ha.
- A runtime `MediaExporter::__call` restituisce il `MediaExporter`, ma `MediaExporter::save(?string $path)`
  accetta **un solo** argomento: `$formatInstance` veniva scartato e ffmpeg usava `NullFormat`.
- `new $format` su un oggetto `WebM` gia' configurato creava un `WebM` vuoto: codec e bitrate del DTO persi.
- `ConvertVideoByMediaConvertAction` chiudeva con `update(['status' => 'completed'])`, ma
  `media_converts` non ha la colonna `status`.

L'ignore nascondeva quindi un bug reale. Contratti (`docs/contracts/convert-video-by-*.md`, accepted)
e `tests/Unit/Actions/ConvertVideoFormatTest.php` descrivevano gia' il comportamento corretto, mai arrivato nel codice.

## Decision Drivers

- Niente `@phpstan-ignore`, `@var` falsi, baseline; PHPStan `Modules/` a 0 errori.
- Rispettare i contratti accepted (INV-3 / INV-2 / INV-4) e il test esistente.
- DRY: le due Action duplicavano la stessa pipeline FFmpeg.
- Firme pubbliche invariate (`execute(ConvertData)`, `execute(ConvertData, MediaConvert)`).

## Considered Options

1. Stub PHPStan per `InteractsWithFilters::addFilter()` che ritorni `static`: tace l'errore ma lascia il formato scartato.
2. Spezzare la catena (`$export->addFilter(...); $export->save(...)`): versione 767fcbdfc7, poi persa in un merge; formato ancora fisso a `ultrafast`.
3. Formato completo in `ConvertData::getFFMpegFormat()` (preset nei parametri aggiuntivi), `->inFormat($format)->save($path)`, nucleo condiviso.

## Decision Outcome

Opzione 3.

- `ConvertData::getFFMpegFormat()` aggiunge `setAdditionalParameters(['-preset', $this->preset])`.
- `ConvertVideoByConvertDataAction::convert(ConvertData, Closure $resolvePath, ?Closure $onProgress)`:
  nucleo unico (controllo esistenza, nome di uscita, `onProgress` opzionale, `inFormat()`, `save($path)`).
  `execute()` lo usa con `getConvertedFilename()`.
- `ConvertVideoByMediaConvertAction` riceve `ConvertVideoByConvertDataAction` nel costruttore (default),
  passa `converted_file` e la callback di progresso, poi `update(['percentage' => 100])`.
- Messaggi e ordine delle eccezioni invariati.

### Consequences

- Buono: formato, codec, bitrate e preset del DTO arrivano davvero a ffmpeg; nessun ignore; una sola pipeline.
- Buono: niente piu' `update` su colonna inesistente `status`.
- Neutro: il preset non e' piu' fisso a `ultrafast` ma quello di `ConvertData::$preset`.
- Rischio residuo (gia' nel contratto): `MediaConvertsTable` costruisce `ConvertData` senza codec/preset/bitrate.

### Confirmation

- `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media --no-progress` → 0 errori.
- `./vendor/bin/pint` sui 3 file → passed.
- Pest: `tests/Unit/Actions/ConvertVideoFormatTest.php`, `MediaActionsCoverageTest.php`, `Datas/MediaDatasTest.php`.

## Esito

- PHPStan Media: `[OK] No errors` (cache `/tmp/phpstan` svuotata).
- Pint: `passed`.
- Pest: **non eseguibile** su questo host. `TestDatabaseGuard` rifiuta il bootstrap
  (`mysql` → host `10.100.200.53` non locale; con override sqlite resta `ptv` → `ptv_lara` senza `_test`).
  Nessun RefreshDatabase/migrate tentato. Da rilanciare dove esiste un DB `_test` locale.
- Verifica puntuale vendor: `WebM::setAdditionalParameters()` e' fluente e conserva bitrate.

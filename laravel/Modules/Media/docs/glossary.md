---
title: "Glossario di dominio Media"
type: glossary
owner: Media
updated: 2026-12-22
qmd: "glossario Media file TemporaryUpload MediaConvert GetMediaExporterAction S3"
related:
  - index.md
---

# Glossario di dominio Media

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Media/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Media | File della libreria, sul modello Spatie media library. | `app/Models/Media.php` |
| Upload temporaneo | File caricato e non ancora associato in modo definitivo. | `app/Models/TemporaryUpload.php` |
| Conversione | Richiesta di conversione di un media, per esempio video. | `app/Models/MediaConvert.php` |
| Exporter | Oggetto che esegue la conversione; la scelta passa da una sola Action. | `app/Actions/Ffmpeg/GetMediaExporterAction.php` |
| Soluzione errore S3 | Messaggio operativo a partire dal codice errore della diagnostica AWS. | `app/Actions/Diagnostic/Aws/GetAwsS3ErrorSolutionAction.php` |

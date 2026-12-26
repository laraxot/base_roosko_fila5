---
title: "Architettura — Media"
type: architecture
status: review
tags: [architecture, structure, module, media, storage]
created: 2026-07-14
updated: 2026-12-03
module: Media
qmd: "architettura Media spatie medialibrary Media MediaConvert TemporaryUpload Filament Resource Actions S3 CloudFront MediaConvert FFmpeg MediaBasePolicy verificata sul codice"
issues: []
discussions: []
related:
  - ./purpose.md
  - ./audits/media-audit.md
  - ./decision-log.md
  - ../purpose.md
---

# Architettura — Media

Il modulo Media fornisce all'ecosistema Laraxot la gestione dei file:
memorizzazione, elaborazione e distribuzione di immagini, video, documenti e
audio, con i relativi metadati; costruito su spatie/laravel-medialibrary.

Verificata sul codice il 2026-11-16 e ricontrollata il 2026-12-03 (129 PHP in
`app/`, 53 Action, 0 Services, 42 file di test). Scopo:
[purpose.md](./purpose.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Modelli | `Media` (estende `Spatie\MediaLibrary\MediaCollections\Models\Media`), `MediaConvert`, `TemporaryUpload` (connessione `media`, `MassPrunable` senza `prunable()`), `BaseModel` |
| Provider | `MediaServiceProvider`, `EventServiceProvider`, `RouteServiceProvider` (route `web`/`api` vuote) |
| Filament | `MediaResource` (+ `ConvertWidget` in `MediaResource/Widgets/`), `MediaConvertResource`, `TemporaryUploadResource`, `HasMediaResource`; cluster `Test` con `AwsTest`, `S3Test`; `ConvertAction` |
| Storage / CDN | `Actions/Storage/GetFilesystemAdapterAction`, `Actions/S3/*` (Upload, Delete, CheckFileExists, GetFileInfo), `Actions/CloudFront/GetCloudFrontSignedUrlAction`, `Datas/CloudFrontData` |
| Video / immagini | `Actions/Video/*` (Convert via FFmpeg o AWS MediaConvert, durata, screenshot), `Actions/Ffmpeg/GetMediaExporterAction`, `Actions/Image/*`, `Conversions/{ImageGenerators,VideoGenerators}`, `Console/Commands/ConvertVideoCommand` |
| Sottotitoli | `Actions/Subtitle/*` (SRT→VTT, estrazione testo, aggiornamento campo modello) |
| Upload | `Actions/TemporaryUpload/*`, `Actions/Upload/GetEffectiveUploadLimitAction`, `GenerateTemporaryUploadPathAction`, `AttachMediaAction`, `SaveAttachmentsAction`, `GetAttachmentsSchemaAction`, `Rules/FileExtensionRule`, `Enums/AttachmentTypeEnum` |
| Diagnostica | `Actions/Diagnostic/{Aws,S3}/*` (usate dalle pagine del cluster `Test`) |
| Senza caller | `Actions/Stream/StreamVideoAction`, `Http/Controllers/ConvertController`, `Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest` ([P1-5](./audits/media-audit.md#p1-5--codice-senza-caller-che-se-cablato-è-insicuro)) |

## Flussi

1. **Allegato.** `GetAttachmentsSchemaAction` (chiamata da `XotBaseResource` e `Datas/MediaConfigData`) costruisce il campo; `SaveAttachmentsAction` (via `Datas/SaveAttachmentsData`) salva su libreria media-library → disco (S3 o locale). Il file nasce in `TemporaryUpload` prima dell'entità proprietaria; la pulizia dei non confermati **non funziona** (P1-2). `AttachMediaAction` non ha caller in produzione.
2. **Conversione video.** Oggi l'unico percorso raggiunto è `ConvertAction` (azione di tabella) e `MediaConvertsTable` → `ConvertVideoByMediaConvertAction` (AWS MediaConvert); stato in `MediaConvert`. `ConvertVideoAction` e `ConvertVideoByConvertDataAction` (FFmpeg) non hanno caller fuori dai test; `ConvertVideoCommand` non è referenziato. Esecuzione asincrona: perimetro del modulo Job.
3. **URL privati.** `GetCloudFrontSignedUrlAction` genera URL firmati CloudFront.
4. **Diagnostica.** Pagine `AwsTest`/`S3Test` → Action `Diagnostic/*` e chiamate dirette al client S3 (`putObject`/`deleteObject`, `AwsTest.php:345,360`).

## Schema della tabella `media`

Da `database/migrations/2026_07_23_150000_create_medias_table.php`: `id`,
`model_type` + `model_id` (da `uuidMorphs('model')`), `uuid`,
`collection_name`, `name`, `file_name`, `mime_type`, `disk`,
`conversions_disk`, `size`, `manipulations`, `custom_properties`,
`generated_conversions`, `responsive_images`, `order_column`, timestamp.
**Non c'è una colonna `url`**: l'URL si ricava dal disco e dalle conversioni,
non è persistito (la vecchia `ARCHITECTURE.md` lo elencava fra le colonne).

Le collezioni non sono dichiarate dal modulo: le registrano i modelli che
usano la libreria, con `registerMediaCollections()`/`addMediaCollection()`
(es. `Modules/Cms/app/Models/Attachment.php:129-131`,
`Modules/Notify/app/Models/NotificationTemplate.php:98-100`). È il modo in cui
si separano i file per tipo e per caso d'uso.

## Autorizzazione

`MediaBasePolicy::before()` → `true` per `super-admin` e `media::admin`
(bypass voluto, ADR Xot module-admin-role-policy-bypass); `MediaPolicy`,
`MediaConvertPolicy`, `TemporaryUploadPolicy` decidono per permesso
(`media.viewAny`, `media.delete`, `media.forceDelete`, …). **Nessun guard**
sulle pagine del cluster `Test` (P1-1).

## Confini e dipendenze

- Dipende da Xot (64 `use` nel modulo, probe) e UI (7).
- **Usato da** (file con `use Modules\Media\`, esclusi i test; conteggio
  2026-12-03): Notify 8, User 4, Cms 2, Xot 1, Setting 1, Quaeris 1. **Non da
  Activity né Lang**, nonostante quanto dichiaravano le versioni precedenti.
- Vincolo trasversale: `public_path()` = `public_html/` ([purpose](./purpose.md)).

## Pattern e convenzioni

- Logica in Spatie Queueable Action, nessun Service, estensione di
  `XotBaseResource`/`XotBasePage`, `strict_types` ovunque.
- Modelli al singolare (`Media`, `MediaConvert`, `TemporaryUpload`); Action
  `{Verb}{Noun}Action` (es. `ConvertVideoAction`).
- Test in `tests/` (Pest, mai PHPUnit diretto), suddivisi in `Feature/` e
  `Unit/`; niente `RefreshDatabase`, database dedicato da `.env.testing`.
- Dipendenze iniettate nel costruttore delle Action; binding nei Service
  Provider.
- Scelta di fondo: Spatie MediaLibrary, collaudata e già capace delle
  trasformazioni, invece di una gestione file propria.
- Driver di storage verificati: locale e S3 (lo stesso codice
  `GetFilesystemAdapterAction` serve entrambi; le pagine del cluster `Test`
  esistono per provarli a mano su un ambiente reale).

## Affermazioni delle versioni precedenti non riscontrate nel codice

Questo documento sostituisce `ARCHITECTURE.md` (2026-08-04, fusa qui il
2026-12-03) e la precedente `architecture.md`. Insieme dichiaravano:

- `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`,
  `MediaCollections`, `MediaItem`, `CollectionResource`: **nessuno esiste**
  ([audit P1-6](./audits/media-audit.md#p1-6--documentazione-che-contraddice-il-codice)).
  Verifica 2026-12-03: compaiono solo in documentazione; `MediaCollections` è
  un segmento del namespace Spatie (`Spatie\MediaLibrary\MediaCollections\…`),
  non un modello del modulo.
- streaming HLS/DASH: nessuna occorrenza nel codice.
- watermark automatico: `Actions/Image/Merge.php:15` fa una sovrapposizione
  «watermark-like» su richiesta, non automatica.
- storage con isolamento per tenant e dipendenza da Tenant e User: 0
  `use Modules\Tenant` e 0 `use Modules\User` in `app/`.
- uso da parte di Activity, Lang e generazione PDF: i consumatori reali sono
  quelli elencati in «Confini e dipendenze».
- «97 file PHP»: i file PHP in `app/` sono 129.
- lazy loading come scelta di performance per librerie grandi: nessun
  riscontro nel codice del modulo. Resta un'intenzione, non una proprietà.

Nessuna di queste va ripristinata senza una verifica sul codice.

## Quality gate

Suite Pest in `Modules/Media/tests/` (42 file di test). PHPStan e PHPMD si
eseguono dalla radice `laravel/` come per gli altri moduli; gli esiti stanno
negli audit ([audits/media-audit.md](./audits/media-audit.md)) e non qui.

## Decisioni collegate

[decision-log.md](./decision-log.md): D-1 (prune), D-2 (cast `id`), D-3 (allegati-prova), D-4 (guard diagnostica), D-5 (codice morto).

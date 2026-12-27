# product-stories-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/bmad/00-index.md`

---
title: "Indice BMAD — Media"
type: index
status: active
updated: 2026-11-16
module: Media
qmd: "indice BMAD Media audit purpose piano stories"
---

# Indice BMAD — Media

- [Purpose](product-stories-01.md)
- [Audit](product-stories-01.md)
- [Audit dettagliato](product-stories-01.md)
- [Architettura](product-stories-01.md)
- [Decision log](product-stories-01.md)
- [Epics](product-stories-01.md)
- [Brainstorming](product-stories-01.md)
- [Piano di miglioramento](product-stories-01.md)
- [ECC audit](domain-03.md)
- [Story audit modulo](product-stories-03.md)
- [ECC](domain-03.md)
- [Purpose root](domain-04.md)


---

## Fonte: `docs/bmad/README.md`

---
title: "Media — Documentazione BMAD"
type: note
tags: [documentation, bmad, media, storage]
created: 2026-10-06
updated: 2026-12-03
module: Media
bmad_id: MEDIA-readme
domain: media-module
status: active
version: 1.0.0
qmd: "Media BMAD docs readme punto di ingresso architettura scopo dipendenze"
issues: []
discussions: []
---

# Media — documentazione BMAD

Questa cartella contiene la documentazione con metodo BMAD del modulo Media:
gestione multimediale (immagini, video, documenti, audio) nell'ecosistema
Laraxot — memorizzazione, elaborazione e distribuzione dei file e dei loro
metadati.

## File canonici

1. **[README.md](product-stories-01.md)** — questo file, punto di ingresso.
2. **[architecture.md](product-stories-01.md)** — architettura verificata sul
   codice: componenti reali, flussi, autorizzazione, dipendenze, schema della
   tabella `media`.
3. **[purpose.md](product-stories-01.md)** — scopo e vincoli del modulo.
4. **[audits/media-audit.md](product-stories-01.md)** — audit con i problemi
   aperti (P1-1…P1-6) citati dall'architettura.
5. **[decision-log.md](product-stories-01.md)** — storico delle decisioni (D-1…D-5).
6. **[00-index.md](product-stories-01.md)** e **[index.md](product-stories-01.md)** — indici della
   cartella, usati per la discovery.

## Scopo del modulo

- Memorizzazione, elaborazione e distribuzione di file multimediali.
- Supporto multi-formato: immagini, video, documenti, audio.
- Conversione: immagini (Intervention Image) e video (FFmpeg oppure AWS
  MediaConvert).
- Distribuzione via CDN con URL firmati CloudFront
  (`GetCloudFrontSignedUrlAction`).
- Upload in due fasi con `TemporaryUpload`, allegati su S3 o disco locale.

Due voci che le versioni precedenti di questo file elencavano fra gli scopi
**non hanno riscontro nel codice** e sono state rimosse (verifica 2026-12-03,
dettagli in [architecture.md](product-stories-01.md#affermazioni-delle-versioni-precedenti-non-riscontrate-nel-codice)):

- **streaming video**: nessun HLS/DASH nel modulo;
  `Actions/Stream/StreamVideoAction` non ha caller;
- **isolamento per tenant**: 0 `use Modules\Tenant` in `app/`.

## Dipendenze

- **Dipende da:** Xot (base) e UI. **Non** da Tenant né da User: entrambi
  erano dichiarati qui, nessuno dei due è importato dal modulo.
- **Usato da:** Notify, User, Cms, Xot, Setting, Quaeris, oltre a temi e
  moduli applicativi (conteggi in
  [architecture.md](product-stories-01.md#confini-e-dipendenze)).
- Standard di documentazione: [`docs/rules/`](../../../../../docs/rules/) nella
  radice del repository.

Per i dettagli architetturali, **[architecture.md](product-stories-01.md)**.


---

## Fonte: `docs/bmad/architecture/module-boundary.md`

---
title: "Media — architettura BMAD"
type: architecture
status: active
module: Media
created: 2026-09-28
updated: 2026-09-28
qmd: "Media architettura confini componenti PHP Laravel Filament"
---
# Media — architettura

## Scopo osservato

Gestione media e conversioni. Scheda derivata da `module.json`, struttura `app/` e conteggi del repository; non sostituisce decisioni architetturali non ancora approvate.

## Inventario verificato

- PHP in `app/`: 126 file.
- Test PHP in `tests/`: 56 file.
- Aree applicative: `Enums`, `conversions`, `Http`, `Filament`, `Conversions`, `Support`, `Exceptions`, `Services`, `Contracts`, `Models`, `Console`, `Actions`, `Providers`, `View`, `Rules`, `Datas`.
- Persistenza: `database/factories`, `database/migrations`, `database/seeders` presenti.

## Confini

Il modulo espone risorse, azioni e contratti verso i consumatori; la logica di dominio deve restare nelle Action e nei modelli del modulo. Le dipendenze verso Xot, User, Tenant e UI vanno verificate tramite namespace/import reali prima di ogni estensione.

## Decisioni da confermare

1. API pubblica e invarianti.
2. Flussi che richiedono transazioni, autorizzazione e audit.
3. Copertura Pest rappresentativa.
4. Integrazioni esterne obbligatorie od opzionali.

## Gate

PHPStan level max con `laravel/phpstan.neon` immutabile, Pint, Pest nello scope e verifica dei marker di merge. Ogni modifica deve avere lock e story BMAD.



---

## Fonte: `docs/bmad/architecture-rules.md`

---
qmd: "media bmad architecture rules md"
title: architecture rules — puntatore
type: reference
updated: 2026-05-21
---

# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../docs/wiki/rules/00-TRIGGER_MAP.md).


---

## Fonte: `docs/bmad/architecture-variante-del-modulo.md`

---
status: active
qmd: "media bmad architecture md"
title: "Architecture: Media Module"
type: architecture
tags: [module, architecture, media, storage]
created: 2026-08-04
updated: 2026-08-04
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `architecture.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Media Module — Architecture

## Purpose
Media module provides file handling, storage, and processing infrastructure for the Laraxot ecosystem. Manages uploads, transformations, and media metadata.

## Core Components

**Models:**
- `Media` — Primary media model (spatie/laravel-medialibrary)
- `MediaCollections` — Collection definitions
- `MediaItem` — Extended media metadata

**Actions:**
- `UploadMediaAction` — Primary entrypoint for file uploads
- `ProcessMediaAction` — Image/video processing pipeline
- `DeleteMediaAction` — Cleanup associated files

**Filament Resources:**
- `MediaResource` — Browse and manage media library
- `CollectionResource` — Manage media collections

## Database Schema
- `media` table: id, model_type, model_id, collection_name, name, file_name, mime_type, size, url, custom_properties

## Design Decisions
| Decision | Rationale |
|----------|-----------|
| Spatie MediaLibrary | Battle-tested, handles transformations |
| Custom collections | Separate by media type/use case |
| Lazy loading | Optimize performance for large libraries |

## Integration Points
**Depends On:** Xot module (BaseModel), Laravel Storage
**Depended On By:** Activity, Lang, PDF generation

## Quality Gates
- **PHPStan L10**: Pending verification
- **Storage**: Tested with local/S3 drivers


---

## Fonte: `docs/bmad/architecture.md`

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
[purpose.md](product-stories-01.md).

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
| Senza caller | `Actions/Stream/StreamVideoAction`, `Http/Controllers/ConvertController`, `Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest` ([P1-5](product-stories-01.md#p1-5--codice-senza-caller-che-se-cablato-è-insicuro)) |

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
- Vincolo trasversale: `public_path()` = `public_html/` ([purpose](product-stories-01.md)).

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
  ([audit P1-6](product-stories-01.md#p1-6--documentazione-che-contraddice-il-codice)).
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
negli audit ([audits/media-audit.md](product-stories-01.md)) e non qui.

## Decisioni collegate

[decision-log.md](product-stories-01.md): D-1 (prune), D-2 (cast `id`), D-3 (allegati-prova), D-4 (guard diagnostica), D-5 (codice morto).


---

## Fonte: `docs/bmad/audit.md`

---
title: "Audit BMAD — Media"
type: audit
status: review
updated: 2026-11-16
module: Media
qmd: "audit BMAD Media source-first qualità sintesi gate AwsTest S3Test guard TemporaryUpload prunable Media id cast cancellazione fisica codice morto"
related:
  - ./audits/media-audit.md
  - ./piano-miglioramento.md
  - ../ecc/media-ecc-audit.md
---

# Audit BMAD — Media

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/media-audit.md](product-stories-01.md).

**Scopo in una frase:** Media custodisce i file che fanno da prova a una decisione e li rende utilizzabili nei formati che servono, senza che il dominio sappia nulla di dischi e conversioni ([purpose.md](product-stories-01.md)).

## Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / `*Test.php` | 127 / 47 / 41 |
| Test | 47 |
| Resources | 3 |
| Actions / Services / Migration / Lang IT | 51 / 0 / 5 / 24 |
| Services | 0 |
| Policy `return true` | 2 (`before()`) |
| Marker conflitto / `RefreshDatabase` / `@phpstan-ignore` | 0 / 0 / 2 |
| Models / Policy / Resource / Widget | 4 / 4 / 3 / 1 |
| `.md` in `docs/` | 512 (16 senza frontmatter, 31 nome non conforme) |

## Finding principali

| # | Sev | Finding |
|---|---|---|
| 1 | P1 | `AwsTest`/`S3Test`: `putObject`/`deleteObject` sul bucket e dettagli di config, senza `canAccess` (`AwsTest.php:345,360`) — non provato a runtime |
| 2 | P1 | `TemporaryUpload` usa `MassPrunable` ma `prunable()` è commentato (`:241-244`): `model:prune --model=…` → `LogicException` (verificato) |
| 3 | P1 | `Media::id` cast `string` su PK bigint (`Media.php:144`); `MediaTest.php:369` fallisce (49 pass / 1 fail) |
| 4 | P1 | Cancellazione fisica degli allegati (`MediaTable.php:90`, nessun `SoftDeletes`) contro lo scopo «prova» |
| 5 | P1 | Senza caller e insicuri se cablati: `StreamVideoAction` (controllo aggirabile, `:71`), `ConvertController` (variabile `$id` mai passata, route vuote), Request S3 |
| 6 | P1 | Docs: architecture con 6 classi inesistenti (gap-fill fatto) |

Nessun P0 dimostrato. Policy corrette (`MediaBasePolicy::before()` con bypass `super-admin`/`media::admin`, deny-by-default sul resto).

## Gate

- PHPStan `Modules/Media`: **0 errori**.
- Pest: **parziale** — `tests/Unit/Models` 49 pass / 1 fail (`MediaTest.php:369`, P1-3), 14 pending dopo lo stop; resto non eseguito (macchina con load ≈ 50); da completare in ambiente testing non produttivo.
- Security/runtime: story figlie sui finding P1 ([epics](product-stories-01.md)).
- Gap-fill BMAD: [architecture](product-stories-01.md), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [purpose](product-stories-01.md).

## Riferimenti

[Piano](product-stories-01.md) · [Epics](product-stories-01.md) · [Decision log](product-stories-01.md) · [ECC](domain-03.md) · [Story](product-stories-03.md)


---

## Fonte: `docs/bmad/audits/media-audit.md`

---
title: "Audit approfondito modulo Media"
type: audit
status: review
updated: 2026-11-16
module: Media
qmd: "audit approfondito Media inventario policy Filament Actions AwsTest S3Test senza guard TemporaryUpload prunable commentato Media id cast string bigint cancellazione fisica StreamVideoAction ConvertController codice morto PHPStan Pest"
related:
  - ../audit.md
  - ../piano-miglioramento.md
  - ../purpose.md
  - ../architecture.md
  - ../epics.md
  - ../../ecc/media-ecc-audit.md
  - ../stories/0069-module-bmad-audit.story.md
---

# Audit approfondito — Media

## Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura di policy, pagine del cluster `Test`, `TemporaryUpload`, `StreamVideoAction`, `ConvertController`, migration; `php artisan model:prune --pretend --model=…` (sola lettura); PHPStan sul modulo; Pest sullo scratch DB del repo. La documentazione è stata trattata come ipotesi: **dove codice e docs divergono vince il codice.** Nessuna UI o screenshot inventati; nessun comportamento a runtime del pannello è stato provato in un browser.

## Scopo (perché esiste)

Media custodisce i file che fanno da prova a una decisione e li rende utilizzabili nei formati che servono, senza che il dominio sappia di dischi e conversioni ([purpose.md](product-stories-01.md)). Criteri usati: (1) un file-prova non si perde; (2) i caricamenti mai confermati si ripuliscono con una regola; (3) un'operazione sul bucket la fa solo chi è autorizzato; (4) il modello rispecchia lo schema.

## Inventario misurato

| Area | Conteggio | Come |
|---|---:|---|
| PHP in `app/` | 127 | `find app -name '*.php'` |
| PHP in `tests/` / `*Test.php` | 47 / 41 | |
| Models top-level | 4 | `BaseModel`, `Media`, `MediaConvert`, `TemporaryUpload` (+ 1 `.backup-…` in `app/Models`) |
| Policy | 4 file | `MediaBasePolicy` (abstract, `before()`) + `MediaPolicy`, `MediaConvertPolicy`, `TemporaryUploadPolicy` |
| Filament Resource | 3 | `Media`, `MediaConvert`, `TemporaryUpload` |
| Pagine di Resource / pagine del cluster `Test` | 15 / 2 | `AwsTest`, `S3Test` |
| Widget | 1 | `MediaResource/Widgets/ConvertWidget` |
| Actions | 51 | `find app/Actions -name '*.php'` |
| Services | **0** | nessuna directory `app/Services` |
| Migration | 5 | 2 `create_medias_table` (`2022_01_01_000011`, `2026_07_23_150000`) |
| Lang IT | 24 file | (un conteggio precedente indicava 48: errato) |
| Marker conflitto / `RefreshDatabase` / `migrate:fresh` | 0 / 0 / 0 | |
| `strict_types` mancante | 0 | |
| `@phpstan-ignore` in `app/` | 2 | `Actions/Video/ConvertVideoByMediaConvertAction.php:55`, `ConvertVideoByConvertDataAction.php:47` |
| `return true` in Policy | 2 | solo `MediaBasePolicy::before()` (`:17,:22`): bypass `super-admin`/`media::admin` voluto |
| Doc `.md` in `docs/` | 512 | 16 senza frontmatter, 31 con nome maiuscolo/datato |

Consumatori fuori modulo (file con `use Modules\Media\`, esclusi i test): Notify 8, User 4, Rating 2, IndennitaResponsabilita 1, Progressioni 1, Ptv 1, Xot 1. **Activity e Lang non usano Media.**

## Quadro per area

| Area | Evidenza | Sev |
|---|---|---|
| Pagine `AwsTest`/`S3Test` | scrivono e cancellano oggetti sul bucket, mostrano prefisso chiave e bucket; nessun `canAccess` | **P1** |
| `TemporaryUpload` | `MassPrunable` senza `prunable()`: `model:prune` → `LogicException` (verificato) | **P1** |
| `Media::id` | cast `string` su PK bigint; test fallisce | **P1** |
| Cancellazione | `DeleteAction` senza `SoftDeletes`: contraddice lo scopo «prova» | **P1** |
| `StreamVideoAction`, `ConvertController`, Request S3 | 0 caller in produzione; autorizzazione aggirabile se cablata | **P1** (latente) |
| Docs vs codice | architecture con 6 classi inesistenti; purpose con numeri e «zero Widget» errati | **P1** |
| Hardcoded, ignore, junk, debug, `$guarded=[]`, test «coverage» | vedi P2 | P2 |

## Finding

### P1-1 — Le pagine di diagnostica AWS/S3 operano sul bucket senza autorizzazione esplicita

- `app/Filament/Clusters/Test/Pages/AwsTest.php:345,360` — il test «S3 File Operations» esegue `putObject` e `deleteObject` sul bucket configurato (`filesystems.disks.s3`); `:256-258` mostra prefisso (8 caratteri) di `AWS_ACCESS_KEY_ID`, regione e bucket; `S3Test.php:285-286` mostra prefisso chiave e presenza del secret.
- Nessuna delle due pagine né il cluster `Test` (`Filament/Clusters/Test.php`) definisce `canAccess()` o usa `SuperAdminOnlyTrait` (`rg canAccess app` in Media → 0); `XotBasePage` non lo impone. Il trait di Xot esiste ed è il pattern già usato da Job/Xot (`Xot/app/Filament/Traits/SuperAdminOnlyTrait.php`).
- Effetto atteso: chiunque entri nel pannello Media può avviare scritture/cancellazioni di prova sul bucket di produzione e leggere dettagli di configurazione. **Non provato a runtime**; prerequisito: poter entrare nel pannello.

**Fix:** `SuperAdminOnlyTrait` su `AwsTest` e `S3Test` (o sul cluster); Pest `actingAs` utente senza ruolo → 403.

### P1-2 — `TemporaryUpload` non viene mai ripulito (`prunable()` commentato)

- `app/Models/TemporaryUpload.php:82` — `use MassPrunable;` ma `prunable()` è commentato (`:241-244`, con nota «Call to an undefined method … ::old()»).
- **Verificato:** `php artisan model:prune --pretend --model='Modules\Media\Models\TemporaryUpload'` → `LogicException: Please implement the prunable method on your model.` (`MassPrunable.php:50`).
- Effetto sullo scopo (criterio 2, purpose § 2): i file caricati e mai confermati si accumulano; nessuna regola di scadenza. Inoltre qualunque job di prune che includa il modello fallisce.

**Fix:** implementare `prunable()` (scadenza esplicita, es. 24 h) con scope `old()` corretto, loggando i record rimossi; Pest sul prune.

### P1-3 — `Media::id` è cast a `string` ma la chiave è bigint

- `app/Models/Media.php:144` e `app/Models/BaseModel.php:21` — `'id' => 'string'`; `database/migrations/2022_01_01_000011_create_medias_table.php:23` e `2026_07_23_150000_create_medias_table.php:23` — `$table->id()` (bigint auto-increment).
- Pest `Modules/Media/tests/Unit/Models` su scratch DB: **49 pass, 1 fail** — `tests/Unit/Models/MediaTest.php:369` («media has casts») si aspetta `'id' => 'integer'`, il modello dà `'string'`; lo stesso file asserisce `expect($media->id)->toBeGreaterThan(0)` (`:342`).
- Effetto: `$media->id` è una stringa per una chiave intera; i confronti stretti con interi (`===`, `in_array(..., true)`) falliscono in silenzio. Chi ha ragione, test o modello, va deciso (D-2): lo schema dice intero.

**Fix:** togliere il cast `id` da `Media` (lasciando `Model` gestire `int`), oppure aggiornare il test se esiste un motivo documentato per la stringa. 14 test restano «pending» dopo il primo fallimento (`--stop-on-failure`).

### P1-4 — Cancellazione fisica degli allegati: contraddice lo scopo «prova»

- `app/Filament/Resources/MediaResource/Tables/MediaTable.php:90` — `'delete' => DeleteAction::make()->requiresConfirmation()`; `Pages/EditMedia.php:23` — `DeleteAction::make()`.
- `Media` non usa `SoftDeletes` (`rg SoftDeletes app` → 0; compare solo come `@property $deleted_at`/cast, `Media.php:75,148`); `MediaPolicy.php:47-50` consente `delete` con il solo permesso `media.delete`.
- Dal purpose § 1: un allegato che motiva un'esclusione o un'indennità è **prova**; la cancellazione fisica distrugge la motivazione. Non esiste distinzione fra media «di lavoro» (rigenerabili) e «documentali» (unici). Cosa succeda ai file su disco alla cancellazione è dedotto dalla libreria `spatie/laravel-medialibrary`, **non provato**.

**Fix (D-3):** collection «documentale» con sola cancellazione logica; `delete` ammesso solo sulle collection rigenerabili.

### P1-5 — Codice senza caller che, se cablato, è insicuro

- `app/Actions/Stream/StreamVideoAction.php:71` — l'autorizzazione è applicata solo se `$media !== null && Auth::check()`: con `$media = null` o utente non autenticato **nessun controllo**, e `$disk`/`$path` sono arbitrari (`:79` `exists($path)`); anche quando c'è, vale solo `created_by == utente` o `super-admin`, non la policy (`media::admin` escluso). Lo stream scrive con `echo` e termina con `exit` (`:123,133,161,176`), fuori dal ciclo di risposta di Laravel. La prima analisi lo classificava P0; qui è P1 latente perché non ha caller. Callers: nessuno in `app/` di alcun modulo (`rg` → solo `tests/…Coverage…Test.php`).
- `app/Http/Controllers/ConvertController.php:17` — `view('media::convert')` senza dati, mentre `resources/views/convert.blade.php:12` usa `{{ $id }}`: variabile non definita. `routes/web.php` e `routes/api.php` sono vuoti: il controller non è raggiungibile.
- `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php` — nessun caller in `app/`, nessun `authorize()` (default dei `FormRequest`: `true`).

**Fix:** cancellare le 3 classi o cablarle con policy; se si cabla lo streaming, autorizzare sempre via `Gate`.

### P1-6 — Documentazione che contraddice il codice

- `docs/bmad/architecture.md` (versione precedente) elencava `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`, `MediaCollections`, `MediaItem`, `CollectionResource` (**non esistono**: `find app -name '<nome>*.php'` → 0 per tutte), «streaming HLS/DASH» e «watermark automatico» (nessuna Action dedicata) e «usato da Activity, Lang» (non importano Media). Riscritta: [architecture.md](product-stories-01.md).
- `docs/bmad/purpose.md`: «Zero Widget» (esiste `ConvertWidget`), «49 Action / 124 file PHP» (ora 51 / 127). Aggiornato con la sezione di stato.
- `decision-log.md` ed `epics.md` erano template; sistemati.

### P2

- **Stringhe letterali nel modulo.** `Filament/Clusters/Test/Pages/AwsTest.php:55,71,92,113,135` (`->description`/`->label` in inglese), `:308-557` (titoli notifica in inglese), `Filament/Actions/Table/ConvertAction.php:21` `->tooltip('convert')`.
- **Soppressioni PHPStan.** 2 `@phpstan-ignore-next-line method.notFound` (`ConvertVideoByMediaConvertAction.php:55`, `ConvertVideoByConvertDataAction.php:47`) in un progetto «senza baseline: gli errori vanno corretti».
- **Junk.** `app/Models/BaseModel.php.backup-20251015-092511`, `app/Actions/Image/SvgExistsAction.to_xot`, `app/Console/Commands/_components.json`.
- **Debug.** `Console/Commands/ConvertVideoCommand.php:26-27` `print_r` di disco e file.
- **`TemporaryUpload::$guarded = []`** (`:99`): assegnazione di massa totale su un modello alimentato da richieste di upload; oggi nessun caller visibile lo riempie da input (`rg` → nessuno).
- **Test.** 2 `->todo()` con closure vuota (`MediaActionsCoverageTest.php:55,71`); 5 file «coverage» (`Media{HighestMiss,GapCloser,GapAttack}Coverage…`, `MediaCoverage100RemainingTest`, `ModuleCoverageBoostTest`: 719 righe) nominati per la percentuale.
- **Action senza caller.** `ConvertVideoAction`, `ConvertVideoByConvertDataAction` (percorso FFmpeg) e `AttachMediaAction`: nessun riferimento in `app/` di alcun modulo (`rg` → solo `tests/`); la conversione raggiunta oggi passa da `ConvertVideoByMediaConvertAction` (`Filament/Actions/Table/ConvertAction.php`, `MediaConvertsTable.php`).
- **Migration doppia.** Due `create_medias_table` (2022 e 2026): sicure se `tableCreate()` salta a tabella esistente, ma ridondanti.

## Verificato e non è un finding

- Resource su base Xot (`XotBaseResource`/`XotBasePage`).
- Policy: `MediaBasePolicy::before()` con bypass `super-admin`/`media::admin`; le tre figlie decidono per permesso (`media.viewAny`, `media.delete`, `media.forceDelete`, …), nessun `return true`.
- 0 SQL grezzo, 0 `property_exists`, 100% `strict_types`, 0 marker, 0 `RefreshDatabase`.
- `env()` solo in commenti (`Datas/CloudFrontData.php:19-27`).

## Gate

| Gate | Esito |
|---|---|
| PHPStan `Modules/Media` (`php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media --no-progress`) | **0 errori** (exit 0) |
| Pest `Modules/Media/tests/Unit/Models` (scratch DB, host 127.0.0.1) | **parziale: 49 pass, 1 fail** (`MediaTest.php:369`, P1-3), 14 pending dopo lo stop; resto della suite non eseguito per carico macchina (load ≈ 50) |

Nessun `migrate:fresh`, nessun `--force`, nessun `RefreshDatabase` lanciati dall'audit. Suite completa, solo fuori dalla produzione e con DB testing raggiungibile:

```bash
cd laravel
./vendor/bin/pest Modules/Media/tests --no-coverage
```

## Piano

[piano-miglioramento.md](product-stories-01.md) · [epics.md](product-stories-01.md) · [decision-log.md](product-stories-01.md).

## Riferimenti

[Sintesi](product-stories-01.md) · [ECC](domain-03.md) · [Story](product-stories-03.md) · [Brainstorming](product-stories-01.md)


---

## Fonte: `docs/bmad/bad-practices-variante-del-modulo.md`

---
status: active
title: "Bad Practices – Media Module"
module: "Media"
type: concept
tags: [BAD, PRACTICES]
created: 2026-07-14
updated: 2026-07-14
qmd: "bad practices"
related:
  - "./webm.md"
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `bad-practices.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Bad Practices – Media Module

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

## Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
```


---

## Fonte: `docs/bmad/bad-practices.md`

---
title: "Bad Practices — Modulo Media"
type: concept
tags: [media, docs, bad-practices, svg]
created: 2026-07-14
updated: 2026-12-03
module: Media
bmad_id: MEDIA-bad-practices
domain: media-module
status: active
version: 1.0.0
qmd: "media bad practices SVG asset location resources/svg DRY sanitizzazione inline"
issues: []
discussions: []
related:
  - ../wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f
  - ../../../Geo/docs/wiki/reference/raccolta-conoscenza.md#svg-asset-location-5ebe7f805d
---

# Bad Practices — modulo Media

Cosa **non** fare quando si gestiscono asset grafici nel modulo Media.

- ❌ Violare la regola sulla collocazione degli SVG (vedi
  [svg-asset-location.md](../../../Geo/docs/wiki/reference/raccolta-conoscenza.md#svg-asset-location-5ebe7f805d)) usando
  percorsi arbitrari.
- ❌ Usare `img/svg` invece della cartella corretta `resources/svg/` del
  modulo.
- ❌ Duplicare gli stessi file SVG fra più moduli (viola DRY).
- ❌ Omettere gli attributi di dimensione nel markup SVG.
- ❌ Inserire SVG inline senza sanitizzazione.

## Violazione critica

```php
// ❌ SBAGLIATO: SVG in una posizione non standard
<img src="public/images/markers/default.svg">

// ✅ CORRETTO: SVG nella posizione standard, risolto dal componente
@svg('map-marker.svg')
```

Il percorso standard esiste in tutti i moduli (`Modules/<Modulo>/resources/svg/`):
è quello che `@svg()` risolve, ed è il motivo per cui un `<img src="public/...">`
funziona in locale e si rompe appena il deploy cambia `public_path()` — in
questo progetto `public_path()` è `public_html/` ([purpose.md](product-stories-01.md)).


---

## Fonte: `docs/bmad/bad_practices.md`

---
title: "Bad Practices – Media Module"
module: "Media"
type: concept
tags: [BAD, PRACTICES]
created: 2026-07-14
updated: 2026-07-14
qmd: "bad practices"
related:
  - "./webm.md"
---
# Bad Practices – Media Module

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

## Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
```


---

## Fonte: `docs/bmad/best-practices.md`

---
title: "Best Practices"
module: "Media"
type: concept
tags: [best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "best practices"
related:
  - "./webm.md"
---
# Best Practices

---

## Fonte: `docs/bmad/bmad-dossier.md`

---
title: "Media — BMAD dossier"
type: bmad-dossier
module: Media
updated: 2026-10-07
tags: [bmad, media, uploads, privacy]
qmd: "Media module product brief PRD architecture UX security epics gaps release"
issues: ["https://github.com/laraxot/base_fixcity_fila5/issues/383"]
discussions: ["https://github.com/laraxot/base_fixcity_fila5/discussions/392"]
---
# Media — BMAD dossier
## Product brief / PRD
Store validated evidence and conversions without turning personal media into uncontrolled data.
## Architecture / UX / security
Media owns file lifecycle/storage; domain modules own attachment meaning; public serializers are allowlists.
## Epics and stories
Upload reliability; conversions/storage; privacy/retention.
## Gaps / release
Object-storage recovery, metadata scrubbing, orphan cleanup and retention require candidate evidence.


---

## Fonte: `docs/bmad/boost-skill-fix-summary-variante-del-modulo.md`

---
title: "Boost Skill Fix Summary - Media Module"
document_type: story
qmd: "media bmad boost skill fix summary md"
bmad_id: MEDIA-boost_skill_fix_summary
domain: media-module
version: 1.0.0
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-10-06
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `boost-skill-fix-summary.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Boost Skill Fix Summary - Media Module

**Date**: 2026-03-02  
**Module**: Media (Media File Management)

## Issue Overview

The Media module was unable to function due to missing Laravel framework dependencies.

## Root Cause

Missing Laravel framework dependencies prevented media file operations.

## Impact on Media Module

The Media module couldn't:
- Upload files
- Generate thumbnails
- Serve media
- Manage media collections
- Integrate with other modules

## Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

## Dependencies Restored

Critical dependencies for Media module:
- `laravel/framework: ^12.0` - Core Laravel
- Filesystem services
- Storage services

## Media Module Status

✅ **Restored functionality**:
- File uploads
- Thumbnail generation
- Media serving
- Collection management
- Module integration

## Related Documentation

- `/docs/BOOST_SKILL_INSTALLATION_ERROR.md` - Issue analysis
- `/docs/BOOST_SKILL_SOLUTION_PLAN.md` - Solution plan

## Lessons Learned

1. **Media operations require Laravel services**
   - Filesystem needs framework
   - Storage needs config
   - Cannot operate in isolation



---

## Fonte: `docs/bmad/boost-skill-fix-summary.md`

---
title: "Boost Skill Fix Summary — Modulo Media"
type: concept
tags: [media, docs, boost, skill, fix, summary]
created: 2026-07-14
updated: 2026-12-03
module: Media
bmad_id: MEDIA-boost-skill-fix-summary
domain: media-module
status: active
version: 1.0.0
qmd: "media boost skill fix summary dipendenze laravel framework filesystem storage"
issues: []
discussions: []
related:
  - ../wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f
---

# Boost Skill Fix Summary — modulo Media

**Data dell'intervento**: 2026-03-02
**Modulo**: Media (gestione file multimediali)

## Il problema

Il modulo Media non era in grado di funzionare: mancavano le dipendenze del
framework Laravel, e senza di esse nessuna operazione sui file poteva partire.

## Causa

Dipendenze del framework Laravel assenti.

## Impatto sul modulo Media

Con le dipendenze mancanti il modulo non poteva:

- caricare file;
- generare thumbnail;
- servire i media;
- gestire le collezioni;
- integrarsi con gli altri moduli.

## Soluzione applicata

Ripristino delle dipendenze critiche per il modulo:

- `laravel/framework: ^12.0` — core Laravel;
- servizi Filesystem;
- servizi Storage.

> Il vincolo `^12.0` è lo stato al 2026-03-02. Oggi il progetto richiede
> `"laravel/framework": "^13.0"` (`Modules/Xot/composer.json:31`): il numero
> qui sopra è il valore storico dell'intervento, non il vincolo corrente.

## Stato dopo l'intervento

✅ Funzionalità ripristinate:

- caricamento file;
- generazione thumbnail;
- distribuzione dei media;
- gestione delle collezioni;
- integrazione con gli altri moduli.

## Cosa si è imparato

**Le operazioni sui media richiedono i servizi Laravel.** Il Filesystem ha
bisogno del framework, lo Storage ha bisogno della configurazione: il modulo
non può funzionare in isolamento. È il motivo per cui un errore di dipendenze
si presenta come «il modulo Media è rotto» anche quando nel modulo non è
cambiata una riga.

## Documentazione collegata

Le due versioni di questo documento rimandavano a
`/docs/BOOST_SKILL_INSTALLATION_ERROR.md` (analisi del problema) e
`/docs/BOOST_SKILL_SOLUTION_PLAN.md` (piano di soluzione): **nessuno dei due
esiste più a quel percorso** (verifica 2026-12-03). Copie del piano
sopravvivono, non canoniche, sotto
`Modules/Notify/docs/wiki/integrations/_da-riconciliare/boost-skill-solution-plan-*.md`.


---

## Fonte: `docs/bmad/boost_skill_fix_summary.md`

---
title: "Boost Skill Fix Summary - Media Module"
module: "Media"
type: concept
tags: [boost, skill, fix, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "boost skill fix summary"
related:
  - "./webm.md"
---
# Boost Skill Fix Summary - Media Module

**Date**: 2026-03-02  
**Module**: Media (Media File Management)

## Issue Overview

The Media module was unable to function due to missing Laravel framework dependencies.

## Root Cause

Missing Laravel framework dependencies prevented media file operations.

## Impact on Media Module

The Media module couldn't:
- Upload files
- Generate thumbnails
- Serve media
- Manage media collections
- Integrate with other modules

## Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

## Dependencies Restored

Critical dependencies for Media module:
- `laravel/framework: ^12.0` - Core Laravel
- Filesystem services
- Storage services

## Media Module Status

✅ **Restored functionality**:
- File uploads
- Thumbnail generation
- Media serving
- Collection management
- Module integration

## Related Documentation

- `/docs/BOOST_SKILL_INSTALLATION_ERROR.md` - Issue analysis
- `/docs/BOOST_SKILL_SOLUTION_PLAN.md` - Solution plan

## Lessons Learned

1. **Media operations require Laravel services**
   - Filesystem needs framework
   - Storage needs config
   - Cannot operate in isolation


---

## Fonte: `docs/bmad/bottlenecks-detailed.md`

---
title: "Analisi Dettagliata dei Colli di Bottiglia - Modulo Media"
module: "Media"
type: concept
tags: [bottlenecks, detailed]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks detailed"
related:
  - "./webm.md"
---
# Analisi Dettagliata dei Colli di Bottiglia - Modulo Media

## Panoramica
Il modulo Media gestisce l'elaborazione e la manipolazione dei file multimediali nell'applicazione. L'analisi ha identificato diverse aree critiche che impattano le performance.

## 1. Elaborazione Immagini
**Problema**: Processamento inefficiente delle immagini
- Impatto: Latenza durante il caricamento e la manipolazione
- Causa: Elaborazione sincrona e mancanza di ottimizzazione

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Spatie\QueueableAction\QueueableAction;

final class ImageProcessingService
{
    use QueueableAction;

    public function processImage(string $path, array $operations): string
    {
        // Processamento asincrono per operazioni pesanti
        if ($this->isHeavyOperation($operations)) {
            return $this->processAsync($path, $operations);
        }

        return $this->processSync($path, $operations);
    }

    private function processSync(string $path, array $operations): string
    {
        $image = Image::make(Storage::path($path));

        foreach ($operations as $operation => $params) {
            match ($operation) {
                'resize' => $this->applyResize($image, $params),
                'optimize' => $this->applyOptimization($image, $params),
                'watermark' => $this->applyWatermark($image, $params)
            };
        }

        return $this->saveProcessedImage($image);
    }

    private function isHeavyOperation(array $operations): bool
    {
        return isset($operations['resize']) &&
            ($operations['resize']['width'] > 2000 ||
             $operations['resize']['height'] > 2000);
    }

    private function applyOptimization($image, array $params): void
    {
        $image->encode(null, $params['quality'] ?? 85)
              ->interlace()
              ->sharpen($params['sharpen'] ?? 10);
    }
}
```

## 2. Gestione Cache Media
**Problema**: Caching non ottimizzato delle risorse media
- Impatto: Overhead nelle richieste ripetute
- Causa: Strategia di caching inefficiente

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Cache;
use Spatie\QueueableAction\QueueableAction;

final class MediaCacheService
{
    use QueueableAction;

    private const CACHE_TTL = 604800; // 1 settimana

    public function getCachedMedia(string $path, array $transformations = []): ?string
    {
        $cacheKey = $this->generateCacheKey($path, $transformations);

        return Cache::tags(['media', $this->getPathTag($path)])
            ->remember($cacheKey, self::CACHE_TTL, function() use ($path, $transformations) {
                return $this->processAndCache($path, $transformations);
            });
    }

    private function generateCacheKey(string $path, array $transformations): string
    {
        return sprintf(
            'media_%s_%s',
            md5($path),
            empty($transformations) ? 'original' : md5(serialize($transformations))
        );
    }

    private function processAndCache(string $path, array $transformations): ?string
    {
        try {
            if (empty($transformations)) {
                return Storage::get($path);
            }

            return app(ImageProcessingService::class)
                ->processImage($path, $transformations);
        } catch (\Exception $e) {
            Log::error('Media processing failed', [
                'path' => $path,
                'transformations' => $transformations,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
```

## 3. Ottimizzazione Storage
**Problema**: Gestione inefficiente dello storage media
- Impatto: Spazio disco non ottimizzato
- Causa: Mancanza di politiche di gestione storage

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Storage;
use Spatie\QueueableAction\QueueableAction;

final class MediaStorageService
{
    use QueueableAction;

    public function optimizeStorage(): void
    {
        // Pulizia file temporanei
        $this->cleanupTempFiles();

        // Ottimizzazione storage
        $this->optimizeMediaFiles();

        // Deduplicazione
        $this->deduplicateFiles();
    }

    private function cleanupTempFiles(): void
    {
        $tempFiles = Storage::files('temp');

        collect($tempFiles)
            ->filter(fn($file) =>
                Storage::lastModified($file) < now()->subDay()->timestamp
            )
            ->each(fn($file) => Storage::delete($file));
    }

    private function optimizeMediaFiles(): void
    {
        $mediaFiles = Storage::allFiles('media');

        collect($mediaFiles)
            ->filter(fn($file) => $this->shouldOptimize($file))
            ->each(fn($file) => $this->optimizeFile($file));
    }

    private function shouldOptimize(string $file): bool
    {
        $size = Storage::size($file);
        $type = Storage::mimeType($file);

        return $size > 1024 * 1024 && // > 1MB
               str_starts_with($type, 'image/');
    }
}
```

## Metriche di Performance

### Obiettivi
- Tempo elaborazione immagine: < 2s
- Cache hit rate: > 90%
- Spazio storage ottimizzato: -30%
- Tempo caricamento media: < 1s

### Monitoraggio
```php
// In: Providers/MediaServiceProvider.php
private function setupPerformanceMonitoring(): void
{
    // Monitoring elaborazione
    Event::listen(MediaProcessing::class, function ($event) {
        $start = microtime(true);

        return function () use ($start) {
            $duration = microtime(true) - $start;

            if ($duration > 2.0) { // 2 secondi
                Log::channel('media_performance')
                    ->warning('Elaborazione media lenta', [
                        'path' => $event->path,
                        'duration' => $duration
                    ]);
            }

            Metrics::timing('media.processing', $duration * 1000);
        };
    });

    // Monitoring storage
    Event::listen(MediaStored::class, function ($event) {
        $size = Storage::size($event->path);

        Metrics::gauge('media.storage', $size, [
            'type' => Storage::mimeType($event->path)
        ]);
    });
}
```

## Piano di Implementazione

### Fase 1 (Immediata)
- Implementare elaborazione asincrona
- Ottimizzare caching
- Migliorare gestione storage

### Fase 2 (Medio Termine)
- Implementare CDN
- Ottimizzare compressione
- Migliorare resilienza

### Fase 3 (Lungo Termine)
- Implementare sharding
- Ottimizzare distribuzione
- Migliorare scalabilità

## Note Tecniche Aggiuntive

### 1. Configurazione Media
```php
// In: config/media.php
return [
    'processing' => [
        'max_width' => env('MEDIA_MAX_WIDTH', 2000),
        'max_height' => env('MEDIA_MAX_HEIGHT', 2000),
        'quality' => env('MEDIA_QUALITY', 85),
        'formats' => ['jpg', 'png', 'webp']
    ],
    'cache' => [
        'ttl' => env('MEDIA_CACHE_TTL', 604800),
        'versions' => env('MEDIA_CACHE_VERSIONS', 3)
    ],
    'storage' => [
        'temp_ttl' => env('MEDIA_TEMP_TTL', 86400),
        'dedup_enabled' => env('MEDIA_DEDUP_ENABLED', true)
    ]
];
```

### 2. Ottimizzazione Immagini
```php
// In: Services/ImageOptimizer.php
declare(strict_types=1);

namespace Modules\Media\Services;

use Spatie\ImageOptimizer\OptimizerChainFactory;
use Spatie\QueueableAction\QueueableAction;

final class ImageOptimizer
{
    use QueueableAction;

    public function optimize(string $path): void
    {
        $optimizerChain = OptimizerChainFactory::create();

        $optimizerChain
            ->setTimeout(60)
            ->useLogger(Log::channel('media_optimization'))
            ->optimize($path);
    }

    public function optimizeMultiple(array $paths): void
    {
        collect($paths)
            ->chunk(10)
            ->each(fn($chunk) =>
                dispatch(new OptimizeImagesJob($chunk))
                    ->onQueue('media-optimization')
            );
    }
}
```

### 3. Gestione Versioni
```php
// In: Models/Media.php
declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

final class Media extends Model
{
    protected $casts = [
        'metadata' => 'array',
        'transformations' => 'array'
    ];

    public function addVersion(array $transformations): self
    {
        $this->versions = collect($this->versions ?? [])
            ->push([
                'transformations' => $transformations,
                'path' => $this->generateVersionPath($transformations),
                'created_at' => now()
            ])
            ->sortByDesc('created_at')
            ->take(config('media.cache.versions'))
            ->values()
            ->all();

        $this->save();

        return $this;
    }

    private function generateVersionPath(array $transformations): string
    {
        return sprintf(
            '%s_%s.%s',
            pathinfo($this->path, PATHINFO_FILENAME),
            md5(serialize($transformations)),
            pathinfo($this->path, PATHINFO_EXTENSION)
        );
    }
}
### Versione HEAD

```
## Collegamenti tra versioni di bottlenecks_detailed.md
* [bottlenecks_detailed.md](../../../xot/docs/bottlenecks_detailed.md)
* [bottlenecks_detailed.md](../../../job/docs/bottlenecks_detailed.md)
* [bottlenecks_detailed.md](../../../media/docs/bottlenecks_detailed.md)

### Versione Incoming

```

---

```


---

## Fonte: `docs/bmad/bottlenecks.md`

---
title: "Colli di Bottiglia e Soluzioni - Modulo Media"
module: "Media"
type: concept
tags: [bottlenecks]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks"
related:
  - "./webm.md"
---
# Colli di Bottiglia e Soluzioni - Modulo Media

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Media e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Elaborazione Sincrona delle Immagini

### Problema
Il modulo Media elabora le immagini in modo sincrono durante l'upload, causando tempi di attesa lunghi per gli utenti e possibili timeout per immagini di grandi dimensioni.

### Impatto
- Tempi di attesa elevati durante l'upload di immagini
- Timeout per immagini di grandi dimensioni
- Utilizzo eccessivo di CPU durante l'elaborazione
- Esperienze utente degradate durante upload multipli

### Soluzione Passo-Passo

1. **Implementare Elaborazione Asincrona con Code**

```php
// In Modules\Media\Jobs\ProcessImage.php
namespace Modules\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Media\Models\Media;
use Intervention\Image\Facades\Image;

class ProcessImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mediaId;
    protected $formats;

    public function __construct($mediaId, array $formats = [])
    {
        $this->mediaId = $mediaId;
        $this->formats = $formats ?: config('media.formats');
        $this->queue = 'media';
    }

    public function handle()
    {
        $media = Media::findOrFail($this->mediaId);
        $originalPath = storage_path('app/public/' . $media->path);

        if (!file_exists($originalPath)) {
            return;
        }

        foreach ($this->formats as $format => $dimensions) {
            $this->processFormat($media, $format, $dimensions, $originalPath);
        }

        // Aggiorna lo stato del media
        $media->update(['status' => 'processed']);
    }

    protected function processFormat($media, $format, $dimensions, $originalPath)
    {
        $width = $dimensions['width'] ?? null;
        $height = $dimensions['height'] ?? null;
        $quality = $dimensions['quality'] ?? 90;

        $formatPath = $this->getFormatPath($media->path, $format);
        $fullPath = storage_path('app/public/' . $formatPath);

        // Crea la directory se non esiste
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Elabora l'immagine
        $image = Image::make($originalPath);

        if ($width && $height) {
            $image->fit($width, $height);
        } elseif ($width) {
            $image->widen($width, function ($constraint) {
                $constraint->upsize();
            });
        } elseif ($height) {
            $image->heighten($height, function ($constraint) {
                $constraint->upsize();
            });
        }

        $image->save($fullPath, $quality);

        // Salva il percorso del formato nel database
        $media->formats()->updateOrCreate(
            ['format' => $format],
            ['path' => $formatPath]
        );
    }

    protected function getFormatPath($originalPath, $format)
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_' . $format . '.' . $pathInfo['extension'];
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Media;
use Modules\Media\Jobs\ProcessImage;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('media', 'public');

        // Salva il record nel database con stato 'pending'
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }

    public function status($id)
    {
        $media = Media::with('formats')->findOrFail($id);

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => $media->status,
            'formats' => $media->formats->pluck('path', 'format'),
        ]);
    }
}
```

3. **Creare un Modello per i Formati**

```php
// In Modules\Media\Models\MediaFormat.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFormat extends Model
{
    protected $fillable = [
        'media_id', 'format', 'path',
    ];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'status',
    ];

    public function formats()
    {
        return $this->hasMany(MediaFormat::class);
    }

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }
}
```

5. **Configurare le Code**

```php
// In config/queue.php
'connections' => [
    // ...
    'database' => [
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
    ],
],
```

6. **Creare un Worker Dedicato per le Immagini**

```bash

# Supervisor config (/etc/supervisor/conf.d/laravel-media-worker.conf)
[program:laravel-media-worker]
process_name=%(program_name)s_%(process_num)02d
command=php artisan queue:work database --queue=media --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=storage/logs/media-worker.log
```

7. **Implementare Interfaccia per Monitoraggio Stato**

```javascript
// In resources/js/components/MediaUploader.vue
<template>
  <div>
    <input type="file" @change="uploadFile" />
    <div v-if="uploading">Uploading...</div>
    <div v-if="processing">
      Processing image...
      <button @click="checkStatus">Check Status</button>
    </div>
    <div v-if="processed">
      <img :src="thumbnailUrl" alt="Thumbnail" />
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      uploading: false,
      processing: false,
      processed: false,
      mediaId: null,
      thumbnailUrl: null,
    };
  },
  methods: {
    async uploadFile(event) {
      const file = event.target.files[0];
      if (!file) return;

      this.uploading = true;

      const formData = new FormData();
      formData.append('file', file);

      try {
        const response = await axios.post('/api/media/upload', formData);
        this.mediaId = response.data.id;
        this.uploading = false;
        this.processing = true;

        // Controlla lo stato automaticamente dopo 5 secondi
        setTimeout(() => {
          this.checkStatus();
        }, 5000);
      } catch (error) {
        console.error('Upload failed', error);
        this.uploading = false;
      }
    },
    async checkStatus() {
      if (!this.mediaId) return;

      try {
        const response = await axios.get(`/api/media/${this.mediaId}/status`);

        if (response.data.status === 'processed') {
          this.processing = false;
          this.processed = true;
          this.thumbnailUrl = `/storage/${response.data.formats.thumbnail}`;
        } else {
          // Ricontrolla dopo 3 secondi
          setTimeout(() => {
            this.checkStatus();
          }, 3000);
        }
      } catch (error) {
        console.error('Status check failed', error);
      }
    },
  },
};
</script>
```

## 2. Storage Inefficiente

### Problema
Il modulo Media memorizza tutti i file in un'unica directory, causando problemi di performance con l'aumentare del numero di file.

### Impatto
- Rallentamento delle operazioni di filesystem con molti file
- Difficoltà nella gestione e backup dei file
- Problemi di scalabilità con l'aumentare dei media

### Soluzione Passo-Passo

1. **Implementare una Struttura di Directory Gerarchica**

```php
// In Modules\Media\Services\MediaStorageService.php
namespace Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaStorageService
{
    public function store(UploadedFile $file, $directory = 'media')
    {
        // Genera un nome file unico
        $filename = $this->generateFilename($file);

        // Crea una struttura di directory basata sulla data
        $datePath = date('Y/m/d');
        $relativePath = "{$directory}/{$datePath}";

        // Salva il file
        $path = $file->storeAs($relativePath, $filename, 'public');

        return $path;
    }

    protected function generateFilename(UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $uniqueId = Str::random(10);

        return "{$name}_{$uniqueId}.{$extension}";
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
use Modules\Media\Services\MediaStorageService;

class MediaController extends Controller
{
    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        $this->mediaStorage = $mediaStorage;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');

        // Utilizza il servizio di storage
        $path = $this->mediaStorage->store($file);

        // Salva il record nel database
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }
}
```

3. **Implementare Migrazione per Supportare la Nuova Struttura**

```php
// Crea una migrazione per aggiungere campi utili
php artisan make:migration add_metadata_to_media_table

// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetadataToMediaTable extends Migration
{
    public function up()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->json('metadata')->nullable()->after('size');
            $table->string('disk')->default('public')->after('path');
            $table->string('directory')->nullable()->after('disk');
            $table->string('filename')->nullable()->after('directory');
        });
    }

    public function down()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['metadata', 'disk', 'directory', 'filename']);
        });
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'metadata', 'disk', 'directory', 'filename', 'status',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // ...

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }

    public function setMetadataAttribute($value)
    {
        $this->attributes['metadata'] = json_encode($value);
    }

    public function getMetadataAttribute($value)
    {
        return json_decode($value, true);
    }
}
```

5. **Implementare un Comando per Migrare i File Esistenti**

```php
// In Modules\Media\Console\Commands\ReorganizeMediaFiles.php
namespace Modules\Media\Console\Commands;

use Illuminate\Console\Command;
use Modules\Media\Models\Media;
use Modules\Media\Services\MediaStorageService;
use Illuminate\Support\Facades\Storage;

class ReorganizeMediaFiles extends Command
{
    protected $signature = 'media:reorganize {--chunk=100}';

    protected $description = 'Reorganize media files into a hierarchical structure';

    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        parent::__construct();
        $this->mediaStorage = $mediaStorage;
    }

    public function handle()
    {
        $chunkSize = $this->option('chunk');

        Media::where('directory', null)
            ->chunkById($chunkSize, function ($medias) {
                foreach ($medias as $media) {
                    $this->reorganizeMedia($media);
                }
            });

        $this->info('Media files reorganized successfully.');
    }

    protected function reorganizeMedia(Media $media)
    {
        $oldPath = $media->path;

        if (!Storage::disk('public')->exists($oldPath)) {
            $this->warn("File not found: {$oldPath}");
            return;
        }

        // Crea nuova struttura di directory basata sulla data di creazione
        $datePath = $media->created_at->format('Y/m/d');
        $directory = "media/{$datePath}";

        // Genera un nuovo nome file
        $filename = pathinfo($oldPath, PATHINFO_BASENAME);
        $newPath = "{$directory}/{$filename}";

        // Crea la directory se non esiste
        Storage::disk('public')->makeDirectory($directory);

        // Sposta il file
        if (Storage::disk('public')->move($oldPath, $newPath)) {
            // Aggiorna il record nel database
            $media->update([
                'path' => $newPath,
                'directory' => $directory,
                'filename' => $filename,
            ]);

            $this->info("Moved: {$oldPath} -> {$newPath}");
        } else {
            $this->error("Failed to move: {$oldPath}");
        }
    }
}
```

## 3. Caricamento Inefficiente di Gallerie di Immagini

### Problema
Il modulo Media carica tutte le immagini di una galleria contemporaneamente, causando tempi di caricamento lunghi per gallerie con molte immagini.

### Impatto
- Tempi di caricamento pagina elevati per gallerie con molte immagini
- Utilizzo eccessivo di banda
- Esperienze utente degradate su dispositivi mobili

### Soluzione Passo-Passo

1. **Implementare Caricamento Lazy per Gallerie**

```php
// In Modules\Media\Http\Controllers\GalleryController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Gallery;

class GalleryController extends Controller
{
    public function show($id)
    {
        $gallery = Gallery::with(['media' => function ($query) {
            $query->select('id', 'name', 'path', 'mime_type')
                  ->where('status', 'processed')
                  ->orderBy('position')
                  ->limit(12); // Carica solo le prime 12 immagini
        }])->findOrFail($id);

        return view('media::galleries.show', compact('gallery'));
    }

    public function loadMore(Request $request, $id)
    {
        $request->validate([
            'offset' => 'required|integer|min:0',
            'limit' => 'required|integer|min:1|max:24',
        ]);

        $offset = $request->input('offset');
        $limit = $request->input('limit');

        $gallery = Gallery::findOrFail($id);

        $media = $gallery->media()
            ->select('id', 'name', 'path', 'mime_type')
            ->where('status', 'processed')
            ->orderBy('position')
            ->offset($offset)
            ->limit($limit)
            ->get();

        return response()->json([
            'media' => $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'thumbnail' => $item->getUrl('thumbnail'),
                    'medium' => $item->getUrl('medium'),
                    'large' => $item->getUrl('large'),
                ];
            }),
            'has_more' => $gallery->media()->count() > ($offset + $limit),
        ]);
    }
}
```

2. **Implementare Interfaccia Frontend con Lazy Loading**

```javascript
// In resources/js/components/Gallery.vue
<template>
  <div class="gallery">
    <div class="gallery-grid">
      <div v-for="item in items" :key="item.id" class="gallery-item">
        <img
          :data-src="item.thumbnail"
          class="lazyload"
          :alt="item.name"
          @click="openLightbox(item)"
        />
      </div>
    </div>

    <div v-if="hasMore" class="load-more">
      <button @click="loadMore" :disabled="loading">
        {{ loading ? 'Loading...' : 'Load More' }}
      </button>
    </div>

    <div v-if="lightbox.open" class="lightbox">
      <button class="close" @click="closeLightbox">&times;</button>
      <img :src="lightbox.current.large" :alt="lightbox.current.name" />
    </div>
  </div>
</template>

<script>
export default {
  props: {
    galleryId: {
      type: Number,
      required: true
    },
    initialItems: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      items: this.initialItems,
      offset: this.initialItems.length,
      limit: 12,
      hasMore: true,
      loading: false,
      lightbox: {
        open: false,
        current: null
      }
    };
  },
  mounted() {
    // Inizializza lazysizes
    if (window.lazySizes) {
      window.lazySizes.init();
    }
  },
  methods: {
    async loadMore() {
      if (this.loading) return;

      this.loading = true;

      try {
        const response = await axios.get(`/api/galleries/${this.galleryId}/load-more`, {
          params: {
            offset: this.offset,
            limit: this.limit
          }
        });

        this.items = [...this.items, ...response.data.media];
        this.offset += response.data.media.length;
        this.hasMore = response.data.has_more;

        // Reinizializza lazysizes per le nuove immagini
        this.$nextTick(() => {
          if (window.lazySizes) {
            window.lazySizes.autoSizer.checkElems();
          }
        });
      } catch (error) {
        console.error('Failed to load more images', error);
      } finally {
        this.loading = false;
      }
    },
    openLightbox(item) {
      this.lightbox.current = item;
      this.lightbox.open = true;

      // Disabilita lo scroll della pagina
      document.body.style.overflow = 'hidden';
    },
    closeLightbox() {
      this.lightbox.open = false;
      this.lightbox.current = null;

      // Riabilita lo scroll della pagina
      document.body.style.overflow = '';
    }
  }
};
</script>
```

3. **Aggiungere Script Lazy Loading**

```html
<!-- In layouts/app.blade.php -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>
```

4. **Ottimizzare il Modello Gallery**

```php
// In Modules\Media\Models\Gallery.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'name', 'description', 'slug',
    ];

    public function media()
    {
        return $this->belongsToMany(Media::class, 'gallery_media')
            ->withPivot('position')
            ->orderBy('position');
    }

    public function getCoverImage()
    {
        return $this->media()
            ->where('status', 'processed')
            ->orderBy('pivot_position')
            ->first();
    }

    public function getCoverUrl($format = 'medium')
    {
        $cover = $this->getCoverImage();

        if (!$cover) {
            return asset('images/no-image.jpg');
        }

        return $cover->getUrl($format);
    }
}
```

## Conclusione

Implementando queste soluzioni, il modulo Media potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.

## Collegamenti
- [Roadmap Principale](./roadmap.md)
- [Sintesi Colli di Bottiglia](../../../docs/performance_bottlenecks.md)
- [Best Practices](../xot/docs/best-practices.md)
- [Struttura Moduli](../xot/docs/module_structure.md)

## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](../../../xot/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../user/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../media/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../cms/docs/bottlenecks.md)

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/bottlenecks.md)
* [bottlenecks.md](../../gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/bottlenecks.md)
* [bottlenecks.md](../../user/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../lang/docs/bottlenecks.md)
* [bottlenecks.md](../../lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../job/docs/performance/bottlenecks.md)
* [bottlenecks.md](performance/bottlenecks.md)
* [bottlenecks.md](../../activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../cms/docs/bottlenecks.md)

---

## Fonte: `docs/bmad/brainstorming/module-opportunities.md`

---
title: "Media — brainstorming BMAD"
type: brainstorming
status: active
module: Media
created: 2026-09-28
updated: 2026-09-28
qmd: "Media brainstorming rischi opportunità domande aperte"
---
# Media — brainstorming

## Punto di partenza

Gestione media e conversioni. L'inventario corrente misura 126 file applicativi e 56 file di test.

## Domande ad alto valore

- Quale problema utente risolve il modulo e quale comportamento è vincolante?
- Quali dati sono autorevoli e quali sono proiezioni o cache?
- Quali ruoli possono leggere, creare, modificare o approvare?
- Quale errore deve essere osservabile senza esporre dati sensibili?
- Quale parte è riusabile e quale è specifica del dominio PTVX?

## Ipotesi da validare

- Le Action sono il punto di orchestrazione del caso d'uso.
- Le Resource Filament sono adattatori, non il luogo della regola di business.
- I test esistenti sono evidenza parziale e vanno confrontati con i flussi esposti.

## Rischi

- Duplicazione tra moduli o tra Form/Table.
- Contratti impliciti nei modelli Eloquent.
- Drift tra documentazione, codice e story status.
- WIP concorrente e marker di merge che falsano i gate.

## Output atteso

Le risposte devono diventare story BMAD con acceptance criteria misurabili, riferimenti a file reali e gate di verifica.



---

## Fonte: `docs/bmad/brainstorming.md`

---
status: active
title: "Media - brainstorming"
type: brainstorming
module: "Media"
tags: [media, brainstorming, risks, open-questions, decisions]
created: 2026-09-28
updated: 2026-10-07
qmd: "Media brainstorming decisioni aperte scartate rischi validazione"
related:
  - ./README.md
  - ./architecture.md
  - ./brainstorming/module-opportunities.md
  - ./epics/module-roadmap.md
  - ./coverage.md
---

# Media - brainstorming

> **SUMMARY**: indice dei contenuti di brainstorming per `Modules\Media`.
> Le domande ad alto valore, ipotesi, rischi e output attesi sono nei **shard**
> sottostanti (non sovrascritti). Questo file root funge da indice.

## Shard brainstorming

| Shard | Descrizione |
|---|---|
| [brainstorming/module-opportunities.md](product-stories-01.md) | domande ad alto valore, ipotesi da validare, rischi |

## Decisioni prese

| Decisione | Stato | Riferimento |
|---|---|---|
| Connessione DB `media` separata, fissata in `BaseModel` | approvata | `app/Models/BaseModel.php` |
| `Media` estende `SpatieMedia` | approvata | `app/Models/Media.php` |
| `TemporaryUpload` implementa `HasMedia` | approvata | `app/Models/TemporaryUpload.php` |
| Conversioni FFmpeg orchestrate da `GetMediaExporterAction` | approvata | `app/Actions/Ffmpeg/GetMediaExporterAction.php` |
| Diagnostica AWS in `app/Actions/Diagnostic/` | approvata | `app/Actions/Diagnostic/` |

## Domande aperte

| Domanda | Fonte | Priorita' |
|---|---|---|
| API pubblica e invarianti del modulo | `architecture/module-boundary.md` sezione "Decisioni da confermare" | alta |
| Flussi con transazioni, autorizzazione e audit | `architecture/module-boundary.md` sezione "Decisioni da confermare" | alta |
| Copertura Pest rappresentativa (vedi [coverage.md](product-stories-01.md)) | `tests/` | media |
| Integrazioni esterne obbligatorie vs opzionali | `composer.json`, `app/Actions/` | media |

## Rischi

| Rischio | Evidenza |
|---|---|
| Duplicazione tra Form/Table | `app/Filament/Resources/MediaResource/Tables/MediaTable.php` vs `MediasTable.php` |
| Contratti impliciti Eloquent | `app/Models/Media.php` relazioni via `@property` |
| Drift docs / codice / stories | `docs/stories/` multipli |
| WIP concorrente e marker merge | `stories/0061-git-status-fleet-merge-markers-media.story.md` |
| Directory duplicate (`app/conversions` vs `app/Conversions`) | `app/conversions/`, `app/Conversions/` |
| Directory duplicate (`tests/unit` vs `tests/Unit`) | `tests/unit/`, `tests/Unit/` (story [16-4](product-stories-02.md)) |

## Elementi non approvati (scartati o fuori scope)

| Elemento | Motivo |
|---|---|
| Clone annidato `Activity/Activity/` | fuori scope (vedi story 5.249) |
| Refactor proposto in architettura | da marcare esplicitamente come proposta non applicata |

## Opzioni sui finding dell'audit 2026-11-16

Evidenze in [audits/media-audit.md](product-stories-01.md); decisioni in [decision-log.md](product-stories-01.md).

| Opzione | Idea | Pro | Contro |
|---|---|---|---|
| O1 | Collection «documentale» protetta (D-3, B) | protegge solo ciò che è prova | serve classificare le collection esistenti |
| O2 | `SoftDeletes` su `Media` (D-3, A) | cancellazione reversibile ovunque | il file su disco resta |
| O3 | Cancellare il codice senza caller (D-5) | meno superficie d'attacco | se serve in futuro va riscritto con policy |
| O4 | Spostare la diagnostica AWS/S3 in un modulo ops con guard (D-4) | confini più chiari | migrazione di 2 pagine e delle relative Action |

Domande aperte per il committente: quali collection contengono allegati-prova? Lo streaming video e la conversione FFmpeg servono ancora?

## Vedi anche

- [README](product-stories-01.md)
- [Architecture](product-stories-01.md)
- [Epic roadmap](product-stories-01.md)
- [Module opportunities (shard)](product-stories-01.md)


---

## Fonte: `docs/bmad/case-sensitivity-rules.md`

---
title: "Case Sensitivity Rules - Media Module"
module: "Media"
type: rule
tags: [case, sensitivity, rules]
created: 2026-07-14
updated: 2026-07-14
qmd: "case sensitivity rules"
related:
  - "./webm.md"
---
# Case Sensitivity Rules - Media Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File Rimossi da Media Module

I seguenti file sono stati eliminati perché violavano le regole:

```
✗ Removed: tests/Filament/Resources/mediaconvertresourcetest.php
✓ Kept:    tests/Filament/Resources/MediaConvertResourceTest.php
```

## Convenzioni

### Test Files (Filament Resources)
- **Formato**: PascalCase
- **Esempio**: `MediaConvertResourceTest.php`
- ❌ **Errato**: `mediaconvertresourcetest.php`

## Update Log

- **[DATE]**: Removed `mediaconvertresourcetest.php` duplicate

---

## Fonte: `docs/bmad/competitors.md`

---
qmd: "media bmad competitors md"
title: 'Competitors — risorse esterne'
module: Media
type: reference
slug: competitors
description: 'Elenco di 1 riferimenti esterni raccolti per competitors, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, media]
converted_from: _competitors.txt
created: 2026-08-24
updated: 2026-08-24
---

# Competitors — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://github.com/outer-web/filament-image-library>


---

## Fonte: `docs/bmad/coverage.md`

---
title: "Media Module Test Coverage"
module: "Media"
type: concept
tags: [coverage, documentation]
created: 2026-07-14
updated: 2026-10-07
qmd: "coverage"
issues: []
discussions: []
related:
  - "../wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---

# Media Module Test Coverage

## Coverage Results

**Date**: [DATE]  
**Module**: Media  
**Status**: Tests pass but 0.00% per-module code coverage

## Test Execution Summary

- **Tests Passed**: 59
- **Tests Skipped**: 5
- **Assertions**: 122
- **Coverage (Modules/Media/app)**: 0.00% (0/2140 statements)

## Running Tests

```bash
./vendor/bin/pest Modules/Media/tests
```

## Running Coverage (Clover)

```bash
./vendor/bin/pest Modules/Media/tests --coverage-clover /tmp/media-clover.xml
```

## Compute per-module coverage

Filter the Clover report on `Modules/Media/app` and compute statement coverage:

```bash
python3 - <<'PY'
import xml.etree.ElementTree as ET
from pathlib import Path

root = ET.parse(Path('/tmp/media-clover.xml')).getroot()
covered = total = 0
for file_el in root.findall('.//file'):
    name = file_el.get('name') or ''
    if '/Modules/Media/app/' not in name:
        continue
    for line_el in file_el.findall('line'):
        if line_el.get('type') != 'stmt':
            continue
        total += 1
        if int(line_el.get('count') or '0') > 0:
            covered += 1

pct = (covered / total * 100) if total else 0.0
print(f'coverage_pct={pct:.2f}')
print(f'statements_covered={covered}')
print(f'statements_total={total}')
PY
```

## Notes

- The Media module test suite is now stable and reflects the actual runtime schema.
- Coverage is currently 0% because the executed tests do not hit code paths under `Modules/Media/app` that are counted as executable statements by the coverage driver.




---

## Fonte: `docs/bmad/decision-log.md`

---
title: "Decision log — Media"
type: decision-log
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-11-16
bmad: true
module: Media
qmd: "decision log Media AwsTest S3Test guard TemporaryUpload prunable Media id cast cancellazione logica documentale StreamVideoAction codice morto"
related:
  - ./audits/media-audit.md
  - ./architecture.md
  - ./epics.md
---

# Decision log — Media

Le voci di esempio del template precedente sono state rimosse: non descrivevano il modulo.
Stati ammessi: PROPOSTA, APERTA, APPROVATA, RIFIUTATA, OBSOLETA; ogni voce dichiara il perché e l'evidenza nel codice.

| ID | Data | Stato | Decisione | Perché | Evidenza |
|---|---|---|---|---|---|
| D-5 | 2026-11-16 | PROPOSTA | Cancellare o cablare con policy `StreamVideoAction`, `ConvertController`, `CreateTemporaryUploadFromDirectS3UploadRequest` | 0 caller; autorizzazione di `StreamVideoAction` aggirabile (`$media === null` o non autenticato) | `StreamVideoAction.php:71`, `ConvertController.php:17`, `routes/*.php` vuoti |
| D-4 | 2026-11-16 | PROPOSTA | `AwsTest`/`S3Test` solo `super-admin` (`SuperAdminOnlyTrait`) | Scrivono/cancellano oggetti sul bucket e mostrano config; oggi nessun `canAccess` | `AwsTest.php:345,360` |
| D-3 | 2026-11-16 | **APERTA** | Media «documentali» con sola cancellazione logica; `delete` fisico solo sui rigenerabili | Lo scopo dichiara l'allegato come prova; oggi `DeleteAction` fisico su tutto | `MediaTable.php:90`, `EditMedia.php:23`, purpose § 1 |
| D-2 | 2026-11-16 | **APERTA** | `Media::id`: togliere il cast `string` (schema bigint) o aggiornare il test | Cast contraddice `$table->id()`; test `MediaTest.php:369` fallisce | `Media.php:144`, `create_medias_table.php:23` |
| D-1 | 2026-11-16 | PROPOSTA | Implementare `prunable()` su `TemporaryUpload` con scadenza esplicita e log | `model:prune` → `LogicException`; i temporanei non si ripuliscono | `TemporaryUpload.php:82,241-244` |
| D-0 | 2026-09 | APPROVATA (storica) | `public_path()` = `public_html/`, mai `laravel/public` | Errore muto: 404 solo in produzione | [purpose § vincolo](product-stories-01.md) |

## D-3 — opzioni

| Opzione | Pro | Contro |
|---|---|---|
| A. `SoftDeletes` su `Media` | cancellazione reversibile ovunque | il file su disco resta; serve politica di pulizia |
| B. Collection «documentale» protetta | protegge solo ciò che è prova | serve classificare le collection esistenti |

Raccomandazione: B (più piccola, aderente allo scopo). Decide il committente.


---

## Fonte: `docs/bmad/epics/architecture-contract.epic.md`

---
title: "Media — epic 5.250: architettura e contratto API modulo"
type: epic
tags: [media, architecture, contract, module-boundary]
created: 2026-09-28
updated: 2026-09-28
qmd: "Media epic architettura contratto API modulo confini dipendenze"
related:
  - ../architecture.md
  - ../architecture/module-boundary.md
  - ./module-roadmap.md
  - ../stories/module-bmad-audit-20260928.story.md
  - ../../../../Xot/docs/bmad-method.md
---

# Epic 5.250 — architettura e contratto API modulo Media

> **SUMMARY**: epic per stabilire e documentare il contratto API pubblica del
> modulo `Modules\Media`, i confini di dipendenza e le invarianti architetturali.
> Scope: documentazione derivata dal codice reale, zero modifiche PHP.
> Grounded in `module.json`, `composer.json`, `app/Models/`, `app/Actions/`,
> `app/Filament/Resources/`, `app/Contracts/`.

## Scope

Il modulo Media gestisce upload, conversioni (FFmpeg, Intervention), diagnostica
AWS/S3/CloudFront e integrazione con Spatie MediaLibrary. Questa epic documenta:

1. Namespace e providers ufficiali (`module.json`)
2. Modelli e relazioni (Eloquent magic properties)
3. API pubblica: Action, Contracts, Resource Filament
4. Dipendenze esterne (`composer.json`)
5. Invarianti e confini (connessione DB `media`, estensione `XotBaseModel`)

## Fonti verificate

| Fonte | Path |
|---|---|
| `module.json` | `module.json` |
| `composer.json` | `composer.json` |
| Models | `app/Models/` (4 file) |
| Policies | `app/Models/Policies/` (4 file) |
| Resources | `app/Filament/Resources/` (4 resource + shard) |
| Actions | `app/Actions/` (32 file in sottodir) |
| Contracts | `app/Contracts/` (2 file) |
| Providers | `app/Providers/` (3 file) |
| Console | `app/Console/Commands/` (1 file) |
| Enums | `app/Enums/` (1 file) |
| Services | `app/Services/` (2 file) |
| Migrations | `database/migrations/` (6 file) |
| Shard architettura | `docs/bmad/architecture/module-boundary.md` |
| Shard brainstorming | `docs/bmad/brainstorming/module-opportunities.md` |

## Task

- [x] T1 — Inventariare modelli e relazioni in `app/Models/`
- [x] T2 — Mappare resource Filament e schemi in `app/Filament/Resources/`
- [x] T3 — Catalogare action per area (`S3/`, `CloudFront/`, `Ffmpeg/`, `Subtitle/`, `Diagnostic/`)
- [x] T4 — Verificare dipendenze in `composer.json`
- [x] T5 — Redigere `architecture.md` (indice root → shard)
- [x] T6 — Redigere `README.md` (indice verificato)
- [x] T7 — Redigere `quick-reference.md` e `setup-guide.md`

## Acceptance Criteria

- [AC1] `docs/bmad/README.md` esiste e linka tutti i file canonici verificati
- [AC2] `docs/bmad/architecture.md` è un indice con link a
  `architecture/module-boundary.md` (non sovrascritto)
- [AC3] `docs/bmad/brainstorming.md` è un indice con link a
  `brainstorming/module-opportunities.md` (non sovrascritto)
- [AC4] Tabella "file → responsabilità" in `README.md` con path reali
- [AC5] Nessun file PHP modificato (`git status` mostra solo `docs/`)
- [AC6] Ogni path citato nel corpo esiste: `test -e <path>` verificato

## Dependencies

- Nessuna dipendenza da altre epiche per la fase di documentazione.
- La fase di refactoring (se futura) dipenderà da story BMAD separate.

## DoD

- Documentazione architetturale completa e linkata
- Tutti i path verificati con `test -e`
- Lock rispettati per ogni scrittura
- Esito riportato in story correlata


---

## Fonte: `docs/bmad/epics/module-roadmap.md`

---
title: "Media — epic roadmap BMAD"
type: epic
status: active
module: Media
created: 2026-09-28
updated: 2026-09-28
qmd: "Media epic roadmap qualità architettura test documentazione"
---
# Media — epic roadmap

## Epic A — Contratto e architettura

Documentare API pubbliche, dipendenze, confini e invarianti del modulo.

## Epic B — Qualità verificabile

Ridurre finding PHPStan, mantenere test Pest eseguibili e registrare evidence ripetibile.

## Epic C — UX e integrazione

Verificare parità Form/Table, traduzioni, autorizzazioni, error handling e integrazioni dichiarate.

## Epic D — Documentazione viva

Collegare ogni decisione a story BMAD, mantenere il second brain e chiudere i duplicati senza cancellare storia.

## Definition of Done

- acceptance criteria verificabili;
- lock rispettati;
- PHPStan/Pest/gate applicabili eseguiti;
- documentazione del modulo aggiornata;
- esito reale riportato in `docs/sprint-status.yaml`.



---

## Fonte: `docs/bmad/epics.md`

---
title: "Epics — Media"
type: epics
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-11-16
bmad: true
module: Media
qmd: "epics Media guard AwsTest S3Test prunable TemporaryUpload cast id cancellazione logica codice morto test coverage story acceptance"
related:
  - ./audits/media-audit.md
  - ./decision-log.md
  - ./piano-miglioramento.md
---

# Epics — Media

## Epics
Sostituisce il template. Ogni epic nasce da un finding dell'[audit](product-stories-01.md); formato: obiettivo, Acceptance (AC), task.

## E1 — Guard sulle pagine di diagnostica (P1-1, D-4)

- AC1: `AwsTest` e `S3Test` usano `SuperAdminOnlyTrait` (o il cluster).
- AC2: Pest `actingAs` utente senza ruolo → 403/non accessibile; `super-admin` → accessibile.

## E2 — Pulizia dei caricamenti temporanei (P1-2, D-1)

- AC1: `TemporaryUpload::prunable()` implementato (scadenza dichiarata, scope `old()` corretto).
- AC2: `php artisan model:prune --pretend --model='Modules\Media\Models\TemporaryUpload'` non solleva eccezioni; Pest sul prune.
- AC3: conteggio dei record rimossi registrato (log).

## E3 — `Media::id` coerente con lo schema (P1-3, D-2)

- AC1: decisione D-2 presa; cast e test allineati.
- AC2: `Modules/Media/tests/Unit/Models` → 0 fail.

## E4 — Allegati-prova non cancellabili (P1-4, D-3)

- AC1: D-3 decisa dal committente.
- AC2: Pest: la cancellazione fisica di un media «documentale» è negata; ammessa su un rigenerabile.

## E5 — Codice senza caller (P1-5, D-5)

- AC1: `StreamVideoAction`, `ConvertController`, Request S3 cancellati o cablati con policy.
- AC2: se cablato, Pest: utente non autenticato → 401/403 sullo streaming.

## E6 — Docs e debito (P1-6, P2)

- AC1: nessuna classe inesistente nelle docs (`rg 'UploadMediaAction|ProcessMediaAction|MediaCollections' docs/bmad` → solo nel decision-log/audit come «inesistenti»).
- AC2: stringhe letterali di `AwsTest`/`ConvertAction` in `lang/it`; 2 `@phpstan-ignore` risolti.
- AC3: junk rimosso (`BaseModel.php.backup-…`, `.to_xot`, `Commands/_components.json`); `print_r` tolto.
- AC4: 5 file «coverage» sostituiti da test di comportamento; 2 `->todo()` chiusi.


---

## Fonte: `docs/bmad/filament-blueprint.md`

---
title: "Filament Blueprint: Media"
type: filament-blueprint
status: active
module: Media
created: 2026-10-16
updated: 2026-10-16
tags: [bmad, filament, blueprint, media]
qmd: "filament blueprint media xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
---

# Scopo

Contratto Filament del modulo **Media**: chrome BO e/o widget FO senza violare
i confini di dominio.

## Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette.
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: widget montati esplicitamente; non abusare `discoverWidgets` per chrome.

## Resource / widget

- `MediaResource`
- `TemporaryUploadResource`

## Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

## Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

## Related

- Planning: [bmad-planning.md](../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](domain-14.md#bmad-brainstorming-e796c49dcf)


---

## Fonte: `docs/bmad/index.md`

---
created: 2026-12-01
status: active
updated: 2026-12-16
title: Media — indice BMAD
type: index
tags: [docs, bmad, media]
qmd: "Media indice BMAD documentazione"
---

# Media — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](product-stories-01.md): [purpose](product-stories-01.md), [architecture](product-stories-01.md), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [audit](product-stories-01.md), [piano](product-stories-01.md), [story](product-stories-03.md)
- [README BMAD](product-stories-01.md)
- [Architettura](./architecture/)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](../stories/)
- [Wiki del modulo](../wiki/)

## Legacy da consultare, non da estendere

- [Integration](../_integration/)
- [Archivio wiki](../wiki/_archive/)
- [Superseded wiki](../wiki/superseded/)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)

La documentazione nuova va in `docs/bmad/`; i duplicati restano referenziati finché una story dedicata non ne decide la migrazione.


---

## Fonte: `docs/bmad/livewire-inventory.md`

---
title: "Inventario Http/Livewire → Filament widget — Media"
type: inventory
module: Media
status: approved
track: livewire-to-filament-widget
related:
  - ./livewire-widget-conversion.md
  - ../wiki/reference/raccolta-storie-e-requisiti.md#livewire-widget-architecture-e6c9bc4da1
  - ./livewire-widget-brainstorming.md
  - ./livewire-widget-decision-log.md
  - ./livewire-widget-epics.md
  - ./livewire-widget-prd.md
  - ../wiki/reference/raccolta-storie-e-requisiti.md#livewire-widget-product-brief-c720f95d37
  - ./livewire-widget-project-context.md
  - ../wiki/reference/raccolta-storie-e-requisiti.md#livewire-widget-tech-spec-ad798516f2
  - ../wiki/reference/raccolta-storie-e-requisiti.md#livewire-widget-ux-66994ff207
  - ../stories/0028-media-clip-not-widget.story.md
---

# Inventario: Livewire HTTP → Filament widget, modulo Media

**Solo documentazione. Nessun PHP convertito, nessun widget creato.**

Questo file è la fonte canonica per il modulo Media sulla campagna di conversione Livewire → Filament widget. Sostituisce nei contenuti tecnici `livewire-widget-conversion.md` (2026-08-25), la cui proposta di conversione era basata su un'ipotesi non verificata; quel file resta in linea come puntatore superseded, non va cancellato. Esisteva in due varianti di caso (`LIVEWIRE-WIDGET-CONVERSION.md` e `livewire-widget-conversion.md`), fuse nella sola minuscola il 2026-12-03.

Una sessione concorrente ha scritto in parallelo, lo stesso giorno (21/09/2026), un pacchetto di stub BMAD (`livewire-widget-*.md`) e la story `0028-media-clip-not-widget.story.md`, arrivando allo stesso verdetto di merito (Clip non è candidato a widget). Questo documento ne verifica ogni affermazione contro il codice reale, aggiunge le citazioni file:riga mancanti e corregge un'imprecisione (si veda "Correzione rispetto ai documenti paralleli" più sotto), invece di duplicare l'inventario.

## Metodo (comandi eseguiti, non a memoria)

```bash
find Modules/Media/app/Http/Livewire -name '*.php'
grep -rn "card.video.clip\|Card\\\\Video\\\\Clip" --include="*.php" --include="*.blade.php" .
grep -rn "@livewire(" Modules/Media --include="*.blade.php"
grep -rn "Livewire::component" Modules/Media
grep -rln "showModal\|editClip\|updateDataFromModal" --include="*.php" --include="*.blade.php" --include="*.js" .
find Modules/Media/app/Filament -type f -iname "*.php"
cat Modules/Media/app/Providers/Filament/AdminPanelProvider.php
cat Modules/Media/routes/web.php Modules/Media/routes/api.php
```

## Componenti Livewire nel modulo Media

Il modulo aveva **una sola** classe sotto `app/Http/Livewire` — rimossa il 21/09/2026, vedi "Riverifica" in fondo:

| File | Namespace | Alias registrato |
|------|-----------|-------------------|
| `Modules/Media/app/Http/Livewire/Card/Video/Clip.php:15` (cancellato 21/09) | `Modules\Media\Http\Livewire\Card\Video` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:5`) | `card.video.clip` (era in `Modules/Media/app/Http/Livewire/_components.json`; la cache è ora `[]`) |

`_components.json` è il registro di auto-discovery dei componenti Livewire del modulo (generato dal pacchetto, non un punto di montaggio): registrava che l'alias `card.video.clip` *esiste ed è invocabile*, non che qualcosa lo invocasse davvero. La verifica dell'uso reale va fatta a parte, sezione seguente.

## Cosa fa Clip (analisi storica — file rimosso il 21/09/2026)

`Clip` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`, cancellato) riceve un `Model` in `mount()` (riga 34-37), espone `editClip()` (righe 58-62) che raccoglie i dati del model e li invia con `$this->dispatch('showModal', ['editClip', $data])` a un modale generico, e `updateDataFromModal()` (righe 69-85) che, ricevuto l'evento di ritorno dal modale con id `editClip`, aggiorna solo i campi `title` e `subtitle` del model e lo ricarica. `render()` (righe 42-53) risolve la vista tramite `GetViewAction` sul template `edit` (proprietà `$tpl`, riga 17). Il pattern `dispatch('showModal', [...])` è lo stesso meccanismo generico usato da `Modules/UI/resources/views/components/ui/modal.blade.php` e da `Modules/User/resources/views/components/ui/modal.blade.php`: un listener JS/Blade condiviso che apre un modale in base al primo elemento dell'array. Non è quindi un meccanismo specifico di Clip, ma non basta da solo a dimostrare che Clip sia effettivamente montato da qualche parte.

## Verifica di montaggio: risultato negativo su tutti i canali controllati

Come richiesto dal punto 2 della procedura, sono stati controllati tutti i canali possibili di montaggio, non solo l'hook Filament:

1. **Hook render nel panel provider Filament.** `Modules/Media/app/Providers/Filament/AdminPanelProvider.php` ha 20 righe totali ed è composto solo da `protected string $module = 'Media';` e da un `panel()` che chiama `parent::panel($panel)` senza aggiungere alcun `renderHook`. Zero hook nel modulo Media, quindi zero possibilità che Clip sia montato nel chrome del pannello admin.
2. **Direttiva `@livewire('card.video.clip')` o `<livewire:card.video.clip>` in blade.** Grep su tutto il repository (moduli, temi in `Themes/` e `themes/`) per l'alias `card.video.clip` e per il namespace `Card\Video\Clip`: zero corrispondenze al di fuori del file sorgente stesso e del suo `_components.json`.
3. **Registrazione esplicita via `Livewire::component(...)`.** Nessuna occorrenza nel modulo Media (il pacchetto usa solo l'auto-discovery via `_components.json`).
4. **Instradamento come pagina a sé.** `Modules/Media/routes/web.php` e `Modules/Media/routes/api.php` contengono solo l'intestazione PHP (`declare(strict_types=1);`), nessuna rotta definita. Non esiste `routes/livewire.php` nel modulo. Nessun `Route::get(..., Livewire::class)` che punti a Clip.
5. **Componente Blade nelle view del modulo che lo referenzi dinamicamente** (es. costruzione dell'alias a partire dal mime-type del media). `Modules/Media/resources/views/components/` contiene solo un `.gitkeep`; nessuna vista del modulo referenzia `card.video.clip` o `Card\Video\Clip` in forma statica o dinamica.
6. **Vista associata al render.** `GetViewAction::execute('edit')` (chiamata da `Clip::render()`, riga 47) risolverebbe una vista tipo `media::card.video.clip.edit` o `pub_theme::card.video.clip.edit`; non esiste alcuna directory `card/video/clip` sotto `Modules/Media/resources/views` né in nessun tema del repository. Se Clip venisse effettivamente montato oggi, il `render()` fallirebbe per vista mancante.
7. **Test.** Nessun test in `Modules/Media/tests` referenzia `Clip`. Esiste un artefatto di coverage HTML storico (`build/coverage/html/Media/app/Http/Livewire/Card/Video/Clip.php.html`), segno che la classe è stata inclusa in una run di coverage generica del modulo, non prova di un test dedicato o di un utilizzo funzionale.

**Conclusione verificata:** `Clip` non ha, allo stato attuale del codice, alcun punto di montaggio vivo — né hook Filament, né blade statico o dinamico, né rotta, né vista di supporto. È codice orfano, non un componente front-office attivo.

## Correzione rispetto ai documenti paralleli

Il file `livewire-inventory.md` scritto in parallelo dalla sessione concorrente (stessa cartella, stesso timestamp di questa verifica) descrive Clip come "Card FO video + modal edit" lasciando intendere un uso reale in front-office. La verifica sopra non trova nessuna evidenza di montaggio, nemmeno lato FO: non solo manca l'hook Filament (che la nota concorrente aveva già escluso correttamente), manca anche la vista che `render()` cercherebbe. La correzione non cambia il verdetto operativo (nessun widget da creare), ma cambia la diagnosi: non è "componente FO attualmente in uso ma fuori scope Filament", è "componente orfano, probabilmente dead code, da valutare per rimozione in una story separata di pulizia — non oggetto di questa campagna che riguarda solo widget Filament".

## Widget Filament esistenti nel modulo Media (ricerca gemelli)

Come richiesto dal punto 3 della procedura, prima di escludere un widget nuovo è stata cercata la presenza di un gemello funzionale. L'unico widget presente nell'albero `Modules/Media/app/Filament` è:

- `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:18` — estende `XotBaseWidget` (`Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:14`, `use Modules\Xot\Filament\Widgets\XotBaseWidget`), è legato a `MediaResource` (riga 29, `protected static string $resource = MediaResource::class;`) e mostra l'avanzamento di una conversione FFMpeg (proprietà `time`, `percentage`, `remaining`, `rate`). Non ha nulla in comune con la funzione di `Clip` (editing inline di `title`/`subtitle` di un media con modale) e non ne è un gemello.

Non esiste una directory `Modules/Media/app/Filament/Widgets` autonoma: gli unici widget del modulo vivono sotto `MediaResource/Widgets`, legati alla resource. **Nessun gemello esistente per Clip.**

## Classificazione

| Cluster | Definizione | Esito per Clip |
|---------|-------------|-----------------|
| A — chrome Filament | montato via render hook nel panel provider, candidato a `XotBaseWidget` nuovo | **No.** Zero hook (vedi sezione verifica, punto 1). |
| B — gemello esistente | Livewire orfano con un widget Filament funzionante da agganciare | **No.** Nessun gemello (sezione precedente). |
| C — pagina/struttura non di chrome | instradato a tutto schermo o componente strutturale non-chrome, non candidato widget | **Applicabile solo in parte**, vedi nota sotto. |

`Clip` non rientra in modo pulito nella definizione stretta del Cluster C (che presuppone un componente strutturale comunque vivo, es. una pagina instradata). Non è instradato e non risulta montato da nessuna vista attiva del repository: è più precisamente un **quarto caso, "orfano puro"** — zero punti di montaggio verificabili — che condivide con il Cluster C la conclusione operativa (non è un candidato a conversione in widget Filament, perché non c'è nulla di "chrome" da convertire) ma non la premessa (non è "strutturale e vivo", è probabilmente dead code). Ai fini di questa campagna (solo widget Filament) il trattamento è identico a un Cluster C: **escluso dalla conversione**, nessuna story di conversione a widget.

## Perché non si crea un widget nuovo

Costruire un `ClipWidget` (o `MediaVideoWidget`, come proponeva `livewire-widget-conversion.md`) per un componente che non risulta montato da nessuna parte del codice sarebbe scrivere codice nuovo per rimpiazzare codice morto, cioè introdurre superficie senza rimuoverne — l'opposto dell'obiettivo della campagna (ridurre gli alias Livewire nel chrome Filament). Se in futuro emergesse un uso reale di `Clip` in front-office (es. via un tema non ancora ispezionato o un piano di rilascio non ancora mergiato), la story corretta sarebbe comunque valutare quell'uso concreto, non anticipare un widget dashboard che oggi non ha nessun consumatore.

## Story collegate

- `../stories/0028-media-clip-not-widget.story.md` — story di verdetto/lock di scope aperta dalla sessione concorrente il 21/09/2026, arricchita in questa sessione con Acceptance Criteria citate, Dev Notes e Testing (vedi il file per il dettaglio). Nessuna nuova story di conversione è necessaria: zero candidati reali Cluster A/B nel modulo.

## File paralleli (non SSoT)

Scritti dalla sessione concorrente in parallelo a questa verifica. Non contengono errori di merito (il verdetto coincide), ma sono stub telegrafici senza citazioni: restano come satelliti, questo file è la fonte canonica per chi deve verificare un'affermazione.

- [livewire-widget-conversion.md](product-stories-01.md) — versione precedente (2026-08-25), marcata superseded in questa sessione perché proponeva la conversione senza aver verificato il montaggio.
- livewire-widget-architecture.md, livewire-widget-brainstorming.md, livewire-widget-decision-log.md, livewire-widget-epics.md, livewire-widget-prd.md, livewire-widget-product-brief.md, livewire-widget-project-context.md, livewire-widget-tech-spec.md, livewire-widget-ux.md — satelliti allineati nella revisione del 21/09/2026 alla diagnosi corretta ("orfano puro", non "FO in uso"), con puntatore a questo file per le citazioni file:riga.

## Riverifica del 21/09/2026 — `Clip` rimosso

Audit ripetuto sullo stato corrente: `Modules/Media/app/Http/Livewire/Card/Video/Clip.php` è stato **cancellato** il 21/09/2026 (task `12.1-retire-media-clip-livewire` dell'agente concorrente `claude-quaeris-task-agent`; il file non era tracciato in git — `git ls-files` su `Http/Livewire` elenca solo `.gitkeep` e `_components.json` — quindi non appare come `D`). `Modules/Media/app/Http/Livewire/_components.json` è ora `[]` (identico a HEAD) e la directory `Card/Video/` non esiste più. Il `grep` repo-wide resta a zero hit, coerente con la diagnosi di orfano: la rimozione non ha richiesto la migrazione di nessun consumatore.

Le sezioni precedenti ("Cosa fa Clip", "Verifica di montaggio") restano come analisi storica del codice com'era prima della rimozione (86 righe, `mount()` righe 34-37, `editClip()` righe 58-62, `updateDataFromModal()` righe 69-85).

## Stato del modulo

Il modulo Media ha **0 classi Livewire** residue sotto `app/Http/Livewire` (Clip ritirato come dead code il 21/09/2026) e **0 candidati** a conversione in Filament widget (0 Cluster A, 0 Cluster B). Non serve nessuna story di implementazione. La traccia scritta della verifica è questo file.
## Follow-up: rimozione effettiva del dead code (21/09/2026, sessione successiva)

**Aggiornamento che rende obsoleta la sezione "Riverifica del 21/09/2026" sopra**: da questo momento `Clip.php` non esiste più. Questa sessione esegue la pulizia che la story 12.1 e la sezione "Correzione rispetto ai documenti paralleli" avevano esplicitamente rimandato ("una eventuale story di pulizia... è fuori scope per questa campagna... non aperta qui"). Non è una nuova valutazione di merito: il verdetto (nessun widget, componente orfano) resta quello già stabilito sopra; qui si esegue solo la rimozione già raccomandata.

### Riverifica pre-cancellazione (comandi rieseguiti da `laravel/`)

```bash
grep -rn "Card\\Video\\Clip\|media::livewire.card.video.clip\|<livewire:card.video.clip\|@livewire('card.video.clip'" Modules Themes --include="*.php" --include="*.blade.php"
# nessuna corrispondenza (exit 1)
find Modules/Media/app/Filament -iname "*clip*"     # vuoto
find Modules/Media/resources/views -iname "*clip*"  # vuoto
grep -rln "Clip" Modules/Media/tests                # vuoto
```

Esito identico a quello già documentato in "Verifica di montaggio" sopra: nessun cambiamento di merito, solo conferma che vale ancora al momento della cancellazione.

### Race multi-agente rilevata durante l'operazione

Alla prima `rm` di `Clip.php` in questa sessione, il file è ricomparso identico (stesso contenuto) pochi secondi dopo (`stat` con `Birth` alle 16:15:02, pochi secondi dopo la cancellazione). `ps aux` nello stesso istante mostrava sulla stessa macchina: due sessioni `claude --dangerously-skip-permissions` (pts/5 e pts/2), due processi Codex/omniroute, un `opencode`, e un server Devin attivo dalle 15:55 (VS Code server + language server + estensione Windsurf/Devin). Nessun lock era presente su `Clip.php.lock` al momento (`bashscripts/lock/check.sh` → `FREE`). Operazione ripetuta sotto `bashscripts/lock/lock.sh laravel/Modules/Media/app/Http/Livewire/Card/Video/Clip.php`, poi riverificata stabile dopo 5s e 8s di attesa.

Verifica successiva su `git log`/`git show` (dal path corretto, relativo alla root reale del repo `/var/www/_bases/base_quaeris_fila5`, non a `laravel/`) ha chiarito il meccanismo: **una sessione concorrente separata (Claude Sonnet 5, stesso pattern di co-autoria) aveva già completato e committato la stessa identica cancellazione** — commit `29e8e978400a4a56c51cfd4bde9ea76bc8529491` "fix(media): retire dead Card/Video/Clip Livewire component" (2026-09-21 16:21:10), che nello stesso commit ha ritirato anche `Geo/Http/Livewire/Test.php` e ripulito viste admin `manage_lang_module.blade.php`/`test.blade.php` in Lang. Il messaggio di quel commit cita esplicitamente questa story (`Modules/Media/docs/stories/0028-media-clip-not-widget.story.md`) come riferimento, pur non avendola aggiornata/committata contestualmente. La ricomparsa del file osservata alle 16:15 è quasi certamente un artefatto del flusso di lavoro di quella sessione concorrente (checkout/stash/re-add) nei minuti immediatamente precedenti al suo commit delle 16:21, non una vera race distruttiva: il contenuto finale su disco e in HEAD coincide con quanto già verificato qui come dead code.

Verifica: `git status --short -- laravel/Modules/Media/app/Http/Livewire/` (dalla root del repo) risulta pulito — il working tree locale già coincide con HEAD per questi file, quindi **non è stato necessario né corretto creare qui un secondo commit di codice**: si aggiornano solo story e log per chiudere la documentazione lasciata indietro da quel commit.

### Cosa risulta rimosso (in HEAD, commit `29e8e9784`)

- `Modules/Media/app/Http/Livewire/Card/Video/Clip.php` — cancellato.
- Directory `Card/Video/` e `Card/` — rimosse in questa sessione (erano vuote dopo la cancellazione già committata; la loro rimozione fisica non genera diff git perché le directory vuote non sono tracciate).
- `Modules/Media/app/Http/Livewire/_components.json` — già `[]` in HEAD (era `[{"name":"card.video.clip",...}]` prima del commit `29e8e9784`).

### Classificazione (convenzione di campagna)

Confermato "orfano puro" come sopra: non Cluster A (chrome Filament, zero hook), non Cluster B (nessun gemello widget), trattamento operativo da Cluster C. Nessuna decisione di prodotto necessaria: zero utenti impattati, zero funzionalità rimossa (la funzionalità non era raggiungibile da nessun canale verificato).

### Verifica post-cancellazione (da `laravel/`)

- `./vendor/bin/phpstan analyse Modules/Media/app --level=10` → `[OK] No errors` (123 file analizzati), exit 0.
- `XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media --coverage` → 282 passed, 9 failed, 3 risky, 4 skipped (1085 assertion), 161.8s. I 9 fallimenti sono in `Modules/Media/tests/Unit/Models/MediaTest.php`/`MediaModelTest.php` (conteggi di factory su query, cast `user_id` mancante nell'atteso, `order_column` nullo) — preesistenti, nessuna relazione con `Clip`/Livewire (il modulo non aveva test su `Clip`).
- PHPMD (`tools/phpmd.sh Modules/Media/app`) → nessun finding residuo su `Http/Livewire` (directory ormai vuota di classi); i finding riportati sono tutti preesistenti altrove nel modulo (S3/AWS diagnostics, `VideoEntry`, policy).
- `./vendor/bin/pint --dirty` eseguito come richiesto dalla checklist di verifica: essendo `--dirty` relativo a **tutti** i file con modifiche non committate nel repo (non solo quelli di questa sessione), ha riformattato file in molti altri moduli (Gdpr, CloudStorage, Geo, Setting, AI, Chart, Quaeris, Job, User, DbForge, Lang) già dirty per lavoro di sessioni concorrenti. Queste riformattazioni non sono state committate da questa sessione (restano nel working tree condiviso) per non interferire con lavoro altrui in corso; il commit di questa sessione include solo i file effettivamente di sua competenza (story, log).

### Story collegata

`../stories/0028-media-clip-not-widget.story.md` aggiornata con AC 4-6 e Dev Agent Record per questo follow-up; status portato a `done`.


---

## Fonte: `docs/bmad/livewire-widget-brainstorming.md`

---
title: "Brainstorming — Media"
type: brainstorming
module: Media
related:
  - ./livewire-inventory.md
---

# Brainstorming

Scartato: widget dashboard clip. Motivo: `Clip` era **orfano puro** — nessun blade, hook, rotta o vista di supporto lo raggiungeva ([livewire-inventory.md](product-stories-01.md)). Esito: file rimosso il 21/09/2026 come dead code, nessuna conversione.


---

## Fonte: `docs/bmad/livewire-widget-conversion-variante-del-modulo.md`

---
document_type: story
status: active
updated: 2026-12-16
title: "Puntatore — Media Livewire → Filament widget"
canonical: ./livewire-inventory.md
superseded: true
related:
  - ./livewire-inventory.md
created: 2026-12-16
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `livewire-widget-conversion.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Media module — Livewire → Filament widget (superato)

**Canone:** [livewire-inventory.md](product-stories-01.md).

Questo documento (2026-08-25) proponeva di convertire `Clip` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`) in un `MediaVideoWidget` sotto `Media/Filament/Widgets/Videos/`, sulla base dell'unica considerazione "il componente gestisce la riproduzione di video nel modulo Media", senza verificare se e dove Clip fosse effettivamente montato.

Verifica successiva (21/09/2026, vedi [livewire-inventory.md](product-stories-01.md)): zero hook nel panel provider Filament del modulo (`Modules/Media/app/Providers/Filament/AdminPanelProvider.php`, 20 righe, nessun `renderHook`), zero `@livewire('card.video.clip')` o `<livewire:...>` in tutto il repository, zero rotta dedicata, zero vista di supporto per il `render()` del componente (che cercherebbe una vista `.../card.video.clip.edit` inesistente). `Clip` è codice orfano, non un componente da convertire in widget: costruire un widget nuovo per codice senza consumatori avrebbe aggiunto superficie invece di ridurla.

Non è stato scritto nessun `MediaVideoWidget`. Non seguire più i checkbox di questo file (`project-context.md`, `tech-spec-media-widgets.md`, `epics.md`, `10.1.media-video-widget.story.md`): sono stati sostituiti dalla story [`12.1.media-clip-not-widget.story.md`](product-stories-03.md), che chiude la questione con verdetto negativo.


---

## Fonte: `docs/bmad/livewire-widget-conversion.md`

---
title: "Conversione Livewire → Widget — Media (Superata)"
type: pointer
tags: [media, livewire, filament, widget, superseded]
created: 2026-08-25
updated: 2026-12-03
module: Media
canonical: ./livewire-inventory.md
superseded: true
qmd: "Media Livewire widget Clip MediaVideoWidget codice orfano dead code verdetto superseded"
issues: []
discussions: []
related:
  - ./livewire-inventory.md
  - ../stories/0028-media-clip-not-widget.story.md
---

# Media — Livewire → widget Filament (documento superato)

**Canone:** [livewire-inventory.md](product-stories-01.md). Il verdetto è
nella story [`0028-media-clip-not-widget.story.md`](product-stories-02.md).

## Cosa proponeva questo documento

La versione del 2026-08-25 proponeva di convertire `Clip`
(`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`, che esponeva
`editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un
media via modale) in un `MediaVideoWidget` sotto
`Media/Filament/Widgets/Videos/`. L'unica motivazione era «il componente
gestisce la riproduzione di video nel modulo Media»: nessuna verifica di **se
e dove** `Clip` fosse effettivamente montato.

## Perché è stata respinta

Verifica del 21/09/2026 (dettagli in [livewire-inventory.md](product-stories-01.md)):

- zero hook nel panel provider Filament del modulo
  (`Modules/Media/app/Providers/Filament/AdminPanelProvider.php`, 20 righe,
  nessun `renderHook` — riconfermato il 2026-12-03);
- zero `@livewire('card.video.clip')` o `<livewire:card.video.clip>` in tutto
  il repository;
- zero rotta dedicata;
- zero vista di supporto per il `render()` del componente, che avrebbe cercato
  una vista `.../card.video.clip.edit` inesistente.

`Clip` era codice orfano, non un componente da convertire: costruire un widget
nuovo per codice senza consumatori avrebbe **aggiunto** superficie invece di
ridurla — l'opposto dell'obiettivo della campagna, che era ridurre gli alias
Livewire nel chrome Filament.

## Esito

Nessun `MediaVideoWidget` è stato scritto. `Clip` è stato **rimosso come dead
code** il 21/09/2026: file cancellato, `app/Http/Livewire/_components.json`
svuotato a `[]`, cartelle `Card/Video/` e `Card/` rimosse perché vuote (story
12.1, criteri 4-6). Verifica 2026-12-03: in `Modules/Media/app` non esiste più
alcuna directory `Http/Livewire`, e `Clip` compare solo in documentazione.

L'unico widget del modulo resta
`app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php`, legato a
`MediaResource` per lo stato di conversione, senza alcuna relazione con `Clip`.

## Non seguire più

I checkbox di conversione in `livewire-widget-project-context.md`,
`livewire-widget-tech-spec.md` ed `epics.md` appartengono a questa proposta e
sono superati dalla story 12.1. Le versioni precedenti di questo documento
citavano anche una story `10.1.media-video-widget.story.md`: non esiste più in
`docs/stories/` (verifica 2026-12-03).

Se in futuro emergesse un uso reale di un componente video in front-office, la
story corretta sarebbe valutare **quell'uso concreto**, non anticipare un
widget dashboard senza consumatori.


---

## Fonte: `docs/bmad/livewire-widget-decision-log.md`

---
title: "Decision log — Media"
type: decision-log
module: Media
related:
  - ./livewire-inventory.md
---

# Decision log

## [2026-09-21] Clip is FO card

Docs only.

## [2026-09-21] Correzione diagnosi: Clip era orfano, non "FO in uso"

La verifica repo-wide ([livewire-inventory.md](product-stories-01.md)) non trovava alcun montaggio di `card.video.clip` — né hook Filament, né tag/direttiva blade, né rotta; mancava anche la vista che `render()` avrebbe risolto.

## [2026-09-21] Clip rimosso come dead code

`Modules/Media/app/Http/Livewire/Card/Video/Clip.php` cancellato (file mai tracciato in git; task `12.1-retire-media-clip-livewire`). `_components.json` ora `[]`. Il modulo non ha più classi Livewire HTTP. Nessun widget creato — il verdetto "non convertire" resta il riferimento.


---

## Fonte: `docs/bmad/livewire-widget-epics.md`

---
title: "Epics — Media Livewire"
type: epics
module: Media
related:
  - ../stories/0028-media-clip-not-widget.story.md
  - ./livewire-inventory.md
---

# Epic 12

Verdetto: non convertire. Story 12.1 è il lock di scope. `Clip` è stato rimosso come dead code il 21/09/2026 (zero consumatori — verifica in [livewire-inventory.md](product-stories-01.md)).


---

## Fonte: `docs/bmad/livewire-widget-prd.md`

---
title: "PRD — Media"
type: prd
module: Media
related:
  - ./livewire-inventory.md
---

# PRD Media

### FR-M001 [MUST] Clip non diventa XotBaseWidget KPI. — soddisfatto; Clip rimosso (dead code), non convertito.
### FR-M002 [MUST] Nessun widget nuovo per codice senza consumatori ([livewire-inventory.md](product-stories-01.md)).


---

## Fonte: `docs/bmad/livewire-widget-project-context.md`

---
title: "Project context — Media clip"
type: constitution
module: Media
related:
  - ./livewire-inventory.md
---

# Context Media

Media serve file e card. Clip era UI di contenuto (edit inline title/subtitle via modale), non chrome admin — e non era montato da nessuna parte: rimosso come dead code il 21/09/2026 (verifica in [livewire-inventory.md](product-stories-01.md)).


---

## Fonte: `docs/bmad/piano-miglioramento.md`

---
title: "Piano di miglioramento — Media"
type: plan
status: review
updated: 2026-11-16
module: Media
qmd: "piano miglioramento Media P0 P1 P2 BMAD guard diagnostica prunable cast id cancellazione logica codice morto sequenza criteri"
related:
  - ./audits/media-audit.md
  - ./epics.md
  - ./decision-log.md
---

# Piano di miglioramento — Media

Derivato dall'[audit profondo](product-stories-01.md). Epic e AC: [epics.md](product-stories-01.md). Nessun P0 dimostrato.

## P1 (ordine consigliato)

1. **E1** — `SuperAdminOnlyTrait` su `AwsTest`/`S3Test` (D-4): chiude la superficie più esposta con una riga per pagina.
2. **E2** — `TemporaryUpload::prunable()` (D-1): oggi `model:prune` solleva eccezione.
3. **E3** — `Media::id` coerente con lo schema (D-2): sblocca i 14 test pending.
4. **E4** — allegati-prova non cancellabili (D-3): serve decisione del committente.
5. **E5** — `StreamVideoAction`/`ConvertController`/Request S3: cancellare o cablare con policy (D-5).
6. Docs: gap-fill fatto (architecture, decision-log, epics, purpose); restano 31 `.md` con nome non conforme.

## P2

1. Stringhe letterali in `AwsTest` e `ConvertAction` → `lang/it`.
2. 2 `@phpstan-ignore` → correggere il tipo.
3. Junk: `BaseModel.php.backup-…`, `SvgExistsAction.to_xot`, `Commands/_components.json`; `print_r` in `ConvertVideoCommand`.
4. `TemporaryUpload::$guarded = []` → `$fillable` esplicito.
5. Action senza caller: `ConvertVideoAction`, `ConvertVideoByConvertDataAction`, `AttachMediaAction`.
6. 5 file «coverage» e 2 `->todo()` → test di comportamento.
7. Docs BMAD/ECC storici: deduplicare; frontmatter YAML + `qmd` su ogni `.md` attivo.
8. Profiling N+1 sulle tabelle Filament; i18n con zero label hardcoded.

## Sequenza e gate

1. Story disgiunte + lock (`bashscripts/lock/`).
2. PHPStan `Modules/Media` = 0.
3. Pest mirato su scratch DB: nessun `migrate:fresh`/`RefreshDatabase`/`--force`.
4. Aggiornare [ECC](domain-03.md) e `qmd update`.

## Criteri di completamento

- [ ] Utente senza ruolo → 403 su `AwsTest`/`S3Test` (Pest)
- [ ] `model:prune --pretend --model=TemporaryUpload` senza eccezioni
- [ ] `Modules/Media/tests/Unit/Models` → 0 fail
- [ ] D-3 decisa e attuata
- [ ] PHPStan `Modules/Media` = 0
- [ ] Pest osservabile o skip motivato
- [ ] ECC `00-index` aggiornato con gli esiti


---

## Fonte: `docs/bmad/purpose.md`

---
title: "Media — scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [media, purpose, allegati, conversioni, storage, public-path]
qmd: "media scopo modulo allegati conversioni temporary upload storage public html path prova documentale"
updated: 2026-09-02
issues:
  # DA CREARE — `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_media_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_media_fila5/issues/"
discussions:
  # DA CREARE — vedi sopra.
  - "https://github.com/provtv/module_media_fila5/discussions/"
---

# Media — perche' esiste

## Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

## L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

## Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

## Come raggiungerlo **meglio**

### 1. Gli allegati che sostengono un provvedimento non si cancellano

Un allegato che motiva un'esclusione o un'indennita' e' **prova**. La cancellazione
fisica distrugge la motivazione retroattivamente.

**Azione:** distinguere i media "di lavoro" (rigenerabili: anteprime, conversioni) dai
media "documentali" (unici). Per i secondi, solo cancellazione logica. Vale la regola
dei dati sacri.

### 2. `TemporaryUpload` va ripulito, con una regola dichiarata

I file caricati e mai confermati si accumulano. Senza una politica, crescono per anni.

**Azione:** scadenza esplicita (es. 24 ore) e un lavoro pianificato che la applichi —
registrando quanti file ha rimosso. Una pulizia silenziosa e una pulizia non eseguita
si assomigliano troppo.

### 3. Le conversioni vanno accodate e il fallimento deve essere visibile

`MediaConvert` genera derivati. Se una conversione fallisce, il sintomo tipico e'
un'anteprima mancante che nessuno collega alla causa.

**Azione:** conversioni via coda (modulo Job), con stato leggibile sul media. Se manca
l'anteprima si deve poter sapere **perche'**.

### 4. Il tipo di file va verificato dal contenuto, non dall'estensione

Un modulo che accetta caricamenti da utenti e' una superficie d'attacco. L'estensione
la sceglie chi carica.

**Azione:** validazione MIME reale, dimensione massima, e nessuna esecuzione dal
percorso di caricamento. Va scritto in `docs/security.md`: e' il tipo di requisito che
si da' per scontato finche' non viene disatteso.

### 5. 49 Action vogliono un catalogo

Come per Xot: senza un elenco con una riga di scopo, la 50esima Action sara' un
duplicato della 12esima.

## Confini — cosa **non** appartiene a Media

- Il **significato** del file: dominio. Media sa che e' un PDF di 2 MB, non che e' una
  certificazione.
- I **permessi** su chi lo vede: User + Policy del dominio.
- L'**esecuzione asincrona**: Job.

## Stato del codice rispetto allo scopo (verificato 2026-11-16)

I numeri sopra («49 Action», «124 file PHP», «zero Widget») sono datati: oggi 51 Action, 127 file PHP e un `ConvertWidget`.

| Promessa | Stato | Evidenza |
|---|---|---|
| Gli allegati-prova non si cancellano | **violata** | `DeleteAction` fisico, nessun `SoftDeletes` ([P1-4](product-stories-01.md#p1-4--cancellazione-fisica-degli-allegati-contraddice-lo-scopo-prova)) |
| I temporanei si ripuliscono con una regola | **non mantenuta** | `TemporaryUpload.php:241-244`, `model:prune` → `LogicException` ([P1-2](product-stories-01.md#p1-2--temporaryupload-non-viene-mai-ripulito-prunable-commentato)) |
| Conversioni accodate, fallimento visibile | **da verificare** | `MediaConvert` esiste; accodamento via Job non verificato |
| Tipo di file dal contenuto | **non verificato** | solo `Rules/FileExtensionRule` (estensione) |
| Azioni sul bucket solo a chi è autorizzato | **violata** | pagine `AwsTest`/`S3Test` senza guard ([P1-1](product-stories-01.md#p1-1--le-pagine-di-diagnostica-awss3-operano-sul-bucket-senza-autorizzazione-esplicita)) |

Riferimenti: [Audit](product-stories-01.md) · [Architettura](product-stories-01.md) · [Decision log](product-stories-01.md) · [Epics](product-stories-01.md)

## Collegamenti

- `docs/wiki/memories/public-path-is-public-html.md` — il vincolo dei percorsi
- `laravel/Modules/Job/docs/purpose.md` — conversioni accodate


---

## Fonte: `docs/bmad/quick-reference.md`

---
title: "Media - quick reference"
description: "Riferimento rapido per lo sviluppo su Modules\\Media: classi chiave, comandi, verifiche e comandi BMAD"
type: note
module: "Media"
alias: "media"
tags: [media, quick-reference, commands, actions, spatie-media-library, bmad]
created: 2026-09-28
updated: 2026-10-07
documentation_date: "2026-09-29"
bmad_version: "6.2.0"
qmd: "Media quick reference comandi azioni conversioni ffmpeg s3 bmad"
related:
  - ./README.md
  - ./setup-guide.md
  - ./architecture/module-boundary.md
  - ./epics/module-roadmap.md
---

# Media - quick reference

> **SUMMARY**: riferimento rapido per lo sviluppo su `Modules\Media`:
> namespace, modelli chiave, action orchestrative, comandi console, path
> delle conversioni, dipendenze e comandi BMAD. Derivato da file reali del modulo.

## Namespace e connessione

- Namespace: `Modules\Media`
- Connessione DB dei model: `media` (vedi `app/Models/BaseModel.php`)

## Modelli principali

| Modello | File | Estende / Implementa | Note |
|---|---|---|---|
| `Media` | `app/Models/Media.php` | `SpatieMedia` | tabella derivata dal model |
| `MediaConvert` | `app/Models/MediaConvert.php` | `BaseModel` | `media_converts` |
| `TemporaryUpload` | `app/Models/TemporaryUpload.php` | `BaseModel`, `HasMedia` | `temporary_uploads` |
| `BaseModel` | `app/Models/BaseModel.php` | `XotBaseModel` | classe astratta, fissa la connessione |

## Relazioni chiave

- `Media::mediaConverts()` -> `HasMany`
- `Media::temporaryUpload()` -> `BelongsTo`
- `Media::creator()` -> `BelongsTo`
- `MediaConvert::media()` -> `BelongsTo` (inversa)

## Contracts ed enum

| Elemento | Ruolo |
|---|---|
| `PathGeneratorContract` (`app/Contracts/`) | Genera i path di storage in modo pluggable |
| `PathGenerator` (`app/Contracts/`) | Implementazione concreta del generatore path |
| `AttachmentTypeEnum` (`app/Enums/`) | `image`, `video`, `document`, `manual` |

## Actions (`app/Actions/`): un dominio per cartella

| Dominio | Action principali |
|---------|-------------------|
| root | `AttachMediaAction`, `SaveAttachmentsAction`, `GetAttachmentsSchemaAction`, `GenerateTemporaryUploadPathAction` |
| `Video/` | `ConvertVideoAction`, `ConvertVideoByMediaConvertAction`, `ConvertVideoByConvertDataAction`, `GetVideoDurationAction`, `GetVideoScreenshotAction`, `GetVideoFrameContentAction` |
| `Image/` | `Merge`, `SvgExistsAction` |
| `Ffmpeg/` | `GetMediaExporterAction` |
| `Stream/` | `StreamVideoAction`, `SubtitleService` |
| `Subtitle/` | `ConvertSrtToVttAction`, `ExtractSubtitlePlainTextAction`, `ParseSubtitleXmlAction`, `UpdateModelSubtitleFieldAction` |
| `CloudFront/` | `GetCloudFrontSignedUrlAction` |
| `S3/` | `UploadFileAction`, `DeleteFileAction`, `CheckFileExistsAction`, `GetFileInfoAction` |
| `Storage/` | `GetFilesystemAdapterAction` (disco tipizzato `FilesystemAdapter`, da usare al posto di `Storage::disk()` per `url()` e `mimeType()`) |
| `TemporaryUpload/` | `GetTemporaryUploadPathAction`, `GetTemporaryUploadConversionPathAction`, `GetTemporaryUploadResponsivePathAction` |
| `Diagnostic/` | `Aws/` (CloudFront, IAM, S3), `S3/` (connessione, credenziali, permessi), `Support/` (client S3/STS) |

## Console

| Comando | File | Descrizione |
|---|---|---|
| `php artisan media:convert-video {disk} {file}` | `app/Console/Commands/ConvertVideoCommand.php` | transcodifica un mp4 in WebM via FFmpeg |

## Conversioni (Spatie)

- Conversioni immagine: `app/Conversions/ImageGenerators/` (esiste anche un residuo `app/conversions/` in minuscolo, case-variant)
- Conversioni video: `app/Conversions/VideoGenerators/`
- Conversione FFmpeg: `app/Actions/Ffmpeg/GetMediaExporterAction.php`

## Filament

- **Resources** (`app/Filament/Resources/`): `MediaResource`, `MediaConvertResource`, `TemporaryUploadResource`, `HasMediaResource`
- **Extra**: `Clusters/`, `RelationManagers/`, `Infolists/`, `Actions/`, `Tables/`
- Le list page sono sottili: tabelle in `Resources/<R>/Tables/<Plurale>Table`, schemi in `Schemas/`.
- **Livewire**: nessun controller residuo, i Conversion manager sono il target widget.

## Pattern del modulo

- Un path di storage non e' mai hardcoded: passa da `PathGeneratorContract`
- `MediaConvert` e' asincrono: la conversione parte e il record si aggiorna via queue
- Streaming via URL firmato CloudFront, mai file pubblico esposto
- `TemporaryUpload` precede l'attach: ciclo separato, cleanup a parte
- Immagini con `intervention/image`, video con `pbmedia/laravel-ffmpeg` `^8.5`

## Comandi rapidi (da laravel/)

```bash
# PHPStan solo su questo modulo
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media

# Pint su questo modulo
./vendor/bin/pint Modules/Media

# Pest su questo modulo
./vendor/bin/pest Modules/Media
```

## Comandi BMAD per Media

### Help

```bash
bmad-help
```

### Workflow

```bash
# Phase 1
bmad-domain-research      # Studio dominio: immagini, video, streaming, S3
bmad-technical-research   # Fattibilita' FFmpeg, CloudFront, conversione

# Phase 2
bmad-create-prd           # PRD: upload, conversioni, streaming, allegati
bmad-create-architecture  # Architettura Media <-> MediaConvert <-> TemporaryUpload

# Phase 3
bmad-create-epics-and-stories            # Epic: immagini, video, allegati
bmad-check-implementation-readiness      # Quality gate

# Phase 4
bmad-sprint-planning      # Sprint iniziale
bmad-create-story         # Story: modello MediaConvert, migrazione
bmad-dev-story            # Implementazione
bmad-code-review          # Review con focus path, storage, ffmpeg
```

### Agenti per Media

| Agente | Skill | Scopo |
|--------|-------|-------|
| Mary (analyst) | `skill: "bmad-agent-analyst"` | ricerca gestione media |
| John (pm) | `skill: "bmad-agent-pm"` | PRD conversioni e streaming |
| Winston (architect) | `skill: "bmad-agent-architect"` | architettura storage e path |
| Amelia (dev) | `skill: "bmad-agent-dev"` | implementazione Actions |
| Quinn (qa) | `skill: "bmad-agent-qa"` | test upload, conversione, signed URL |

### Quick flow

```bash
bmad-quick-dev "Aggiungi thumbnail alla tabella media"
bmad-quick-spec "Specifica retention dei temporary upload"
```

## Vedi anche

- [README](product-stories-01.md)
- [Setup guide](product-stories-01.md)
- [Architettura: module boundary](product-stories-01.md)
- [Epic roadmap](product-stories-01.md)


---

## Fonte: `docs/bmad/readme-en.md`

---
title: "🖼️ Media — English presentation"
module: "Media"
type: concept
tags: [readme, en]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme en"
related:
  - "./webm.md"
---
# 🖼️ Media — English presentation

[![Domain-Media](https://img.shields.io/badge/Domain-Media%20Library-AD1457.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![Media Module](https://img.shields.io/badge/Module-Media-008758.svg)](#)

> **Attachments, report photos, PDFs.** Typed media library — uploads that don't break the wizard.

---

## Why it exists

Digital assets tied to tickets, profiles, and CMS content.

## Superpowers

- Filament and frontoffice uploads
- Collections and conversions
- Ticket/CMS integration
- Performance and storage policies

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Every pixel **tracked and secure** — media done right.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](./) |

---

**Module** `media` · **Laraxot** · **Media Module** · PHPStan 10 · Filament 5


---

## Fonte: `docs/bmad/readme-variante-del-modulo.md`

---
title: "Modulo Media — Documentazione Bridge"
document_type: story
qmd: "media bmad readme md"
bmad_id: MEDIA-readme
domain: media-module
version: 1.0.0
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-10-06
---

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

# Modulo Media — Documentazione Bridge

Documentazione canonica per il modulo Media: gestione multimediale (immagini, video, documenti, audio) in Laraxot.

## File Canonici

1. **[README.md](product-stories-01.md)** — questo file, punto di ingresso
2. **[architecture.md](product-stories-01.md)** — architettura, namespace, dipendenze, struttura, funzionalità
3. **[index.md](product-stories-01.md)** — bridge per discovery (legacy)

## Scopo Modulo

- Memorizzazione, elaborazione, distribuzione file multimediali
- Supporto multi-format (immagini, video, documenti, audio)
- Integrazione CDN e streaming video
- Isolamento tenant
- Conversione automatica (FFmpeg, immagini)

## Linkage

- Dipende da: Xot (base), Tenant, User, UI
- Utilizzato da: temi e moduli applicativi
- Standard di documentazione: vedi `/docs/` root

Per dettagli architetturali, vedi **architecture.md**.


---

## Fonte: `docs/bmad/setup-guide.md`

---
title: "Media - setup guide"
description: "Setup dell'ambiente di sviluppo e convenzioni BMAD del modulo Media"
type: note
module: "Media"
alias: "media"
tags: [media, setup, environment, aws, ffmpeg, s3, cloudfront, bmad]
created: 2026-09-28
updated: 2026-10-07
documentation_date: "2026-09-29"
bmad_version: "6.2.0"
qmd: "Media setup ambiente ffmpeg s3 cloudfront dipendenze bmad"
related:
  - ./README.md
  - ./quick-reference.md
  - ./architecture/module-boundary.md
  - ./epics/module-roadmap.md
  - ../../composer.json
  - ../../config/config.php
---

# Media - setup guide

> **SUMMARY**: guida per configurare l'ambiente di sviluppo del modulo
> `Modules\Media` e per lavorarci con il metodo BMAD. Copre composer, config,
> dipendenze esterne (FFmpeg, S3, CloudFront), migrazioni, verifica della
> connessione e convenzioni di codice. Derivata da `composer.json`,
> `module.json`, `config/config.php` e `app/Actions/Diagnostic/`.

## Scopo

Rendere ripetibile e verificabile l'uso del BMAD Method per il modulo Media.

## Prerequisiti

| Requisito | Versione | Verifica |
|---|---|---|
| PHP | ^8.2 | `php -v` |
| FFmpeg | presente (binario di sistema) | `ffmpeg -version` |
| AWS CLI | presente | `aws --version` |
| Connessione S3 | configurata | vedi diagnostica |

## Installazione dipendenze

Da `laravel/`:

```bash
composer install
```

Dipendenze del modulo (`composer.json`):

- `pbmedia/laravel-ffmpeg` ^8.5 (usata da `app/Actions/Ffmpeg/GetMediaExporterAction.php`)
- `intervention/image` `*` (usata da `app/Actions/Image/`)
- `spatie/laravel-medialibrary` (non dichiarata nel `composer.json` del modulo, arriva dal root: il model `app/Models/Media.php` estende `Spatie\MediaLibrary\...\Media`)

## Configurazione

1. `.env` con le variabili S3/CloudFront (lette da
   `app/Actions/Diagnostic/Aws/GetAwsConfigSnapshotAction.php`).
2. Binario FFmpeg: `FFMPEG_BINARIES` (config `laravel-ffmpeg`) e `FFMPEG_PATH`
   (config `media-library`, default `/usr/bin/ffmpeg`).
3. `config/config.php` del modulo:
   - icona: `heroicon-o-photo`
   - navigazione abilitata, ordine 60
   - route con middleware `['web', 'auth']`
4. Link simbolico pubblico, se serve: `php artisan storage:link`.
5. Provider registrati in `module.json` e in `composer.json` (`extra.laravel.providers`):
   - `Modules\Media\Providers\MediaServiceProvider`
   - `Modules\Media\Providers\Filament\AdminPanelProvider`

   `Providers/RouteServiceProvider` esiste nel modulo ma non e' elencato in questi due file (da verificare se e' caricato dal `MediaServiceProvider`).

## Migrazioni

Da `laravel/` (forward-only, mai `migrate:fresh`):

```bash
php artisan module:migrate Media
```

Migrazioni in `database/migrations/` (il nome tabella e' derivato dal model, convenzione Xot `tableCreate`; connessione `media`):

| File | Tabella |
|---|---|
| `2022_01_01_000000_create_media_converts_table.php` | `media_converts` |
| `2022_01_01_000011_create_medias_table.php` | tabella del model `Media` |
| `2023_01_01_000000_create_temporary_uploads_table.php` | `temporary_uploads` |
| `2026_01_18_152545_create_temporary_uploads_table.php` | `temporary_uploads` (seconda create, da verificare) |
| `2026_01_18_152545_add_columns_to_temporary_uploads_table.php` | colonne aggiuntive di `temporary_uploads` |
| `2026_07_23_150000_create_medias_table.php` | tabella del model `Media` (seconda create, da verificare) |

> **Dati sacri**: mai `migrate:fresh`, mai `--force`, mai `RefreshDatabase`.
> Solo migrate additivi. Su host `10.100.200.15` non si lanciano test Pest.

## Diagnostica ambiente

Eseguire prima di ogni lavoro:

| Action | File | Verifica |
|---|---|---|
| `TestS3ConnectionAction` | `app/Actions/Diagnostic/Aws/TestS3ConnectionAction.php` | connessione S3 |
| `TestCredentialsAction` | `app/Actions/Diagnostic/S3/TestCredentialsAction.php` | credenziali AWS |
| `TestCloudFrontConfigAction` | `app/Actions/Diagnostic/Aws/TestCloudFrontConfigAction.php` | CloudFront |
| `RunFullAwsDiagnosticAction` | `app/Actions/Diagnostic/Aws/RunFullAwsDiagnosticAction.php` | diagnostica completa |

## Conversione video

```bash
php artisan media:convert-video {disk} {file}
```

La conversione e' asincrona e deve poter essere ritentata.

## Verifica ambiente

```bash
# PHPStan solo su questo modulo
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media
# Pest
./vendor/bin/pest Modules/Media
```

## Cosa e' "BMAD" qui (Business Logic)

In questo modulo BMAD serve a:

- **Garantire la riproducibilita'**: la conversione video e' asincrona e deve poter essere ritentata
- **Tracciare ogni decisione**: path, disk, formato di uscita sono scelte documentate
- **Supportare il code review**: ogni Action tocca un solo dominio (Video, Image, Stream, ...)
- **Governare la sicurezza**: nessun file pubblico oltre ai link firmati

## Best practices

- Documentare prima di implementare: PRD prima di codice
- Estendere XotBase: modelli da `BaseModel`
- Actions, non Services: un dominio per cartella sotto `Actions/`
- PHPStan Level max: nessun `ignoreErrors`
- Traduzioni dai file: mai label hardcoded
- Array PHP: una chiave per riga
- Tipizzare su `PathGeneratorContract`, mai sulla classe concreta

## Bad practices (mai fare)

- Mai estendere Filament direttamente
- Mai silenziare PHPStan
- Mai hardcode label
- Mai creare Services
- Mai modificare `phpstan.neon`
- Mai hardcodare un path di storage
- Mai esporre file su disco pubblico: usare signed URL

## False friends

| Termine | Sembra significare | In realta' significa |
|---|---|---|
| **Media** | File generico | Record con metadati, path e relazione al modello host |
| **MediaConvert** | Conversione | Coda/processo di conversione con stato, non il risultato |
| **TemporaryUpload** | Upload definitivo | File orfano in attesa di attach, con cleanup |
| **PathGenerator** | Generico | Implementazione di `PathGeneratorContract` |
| **Service** | Servizio generico | **Vietato** in Xot, usare `Actions` |

## Struttura directory (canonica)

- **`app/Actions/`**: `Image/`, `Video/`, `Ffmpeg/`, `Stream/`, `Subtitle/`, `S3/`,
  `CloudFront/`, `Storage/`, `TemporaryUpload/`, `Diagnostic/` + Action root
- **`app/Contracts/`**: `PathGenerator`, `PathGeneratorContract`
- **`app/Enums/AttachmentTypeEnum.php`**: `image` / `video` / `document` / `manual`
- **`app/Models/`**: `Media`, `MediaConvert`, `TemporaryUpload`
- **`app/Filament/`**: Resource + `Clusters/`, `RelationManagers/`, `Infolists/`
- **`app/Conversions/`**: generatori immagine/video (le directory `conversions/` in minuscolo sono residui)
- **`app/Support/Ffmpeg/`, `app/Exceptions/`**: supporto runtime
- **`docs/bmad/`**: questa documentazione

## Vedi anche

- [README](product-stories-01.md)
- [Quick reference](product-stories-01.md)
- [Architettura: module boundary](product-stories-01.md)
- [Epic roadmap](product-stories-01.md)


---

## Fonte: `docs/bmad/status.md`

---
qmd: "media bmad status md"
bmad_id: MEDIA-status
domain: media-module
version: 1.0.0
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-10-06
---

# BMAD Status — Media (2026-10-06)

## Inventario docs
- `docs/`: architecture.md, bmad/, concepts/, contracts/, development/, epics/, filament/, html2pdf/, llm-wiki/, outputs/, performance/, prompts/, raw/, readme.md, roadmap/, stories/, relation_managers/, resources/, competitors.md.
- Wiki: aggiunto `media-purpose.md` (scopo + nota errore PHPStan).

## PHPStan
1 errore: `ConvertController extends unknown class App\Http\Controllers\Controller` (`class.notFound`). Non corretto (solo studio/docs).

## SCOPO (wiki/media-purpose.md)
Asset multimediali: upload, conversione, embedding. Provider con `$name = 'Media'`.

## File toccati
- `docs/wiki/media-purpose.md` (nuovo)
- `docs/bmad/status.md` (nuovo)


---

## Fonte: `docs/roadmap/00-index.md`

---
issues: []
discussions: []
title: "Media Module - Roadmap"
module: "Media"
type: concept
tags: [00, index]
created: 2026-07-14
updated: 2026-07-14
qmd: "00 index"
related:
  - "./webm.md"
---
# Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

## Indice

- [Visione](domain-14.md#vision-319851775c)
- [Fasi di sviluppo](domain-14.md#phases-81f59e1e87)
- [Checklist qualità](product-stories-01.md)
- [Current State](domain-14.md#current-state-05986e5471)
- [Goals](domain-14.md#goals-448c91a16c)
- [Workstreams](domain-14.md#workstreams-339f4d7238)
- [Milestones](domain-14.md#milestones-81deae39bb)
- [Risks](domain-14.md#05-risks-a3c00940d0)
- [Chaos Readiness 2026-03-02](chaos-readiness-2026-03-02.md)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

## Collegamenti

- [00-index modulo](domain-01.md)

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Media Module - Roadmap"
module: "Media"
type: concept
tags: [00, INDEX]
created: 2026-07-14
updated: 2026-07-14
qmd: "00 index"
related:
  - "./webm.md"
---
# Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

## Indice

- [Visione](domain-14.md#vision-319851775c)
- [Fasi di sviluppo](domain-14.md#phases-81f59e1e87)
- [Checklist qualità](product-stories-01.md)
- [Current State](domain-14.md#current-state-05986e5471)
- [Goals](domain-14.md#goals-448c91a16c)
- [Workstreams](domain-14.md#workstreams-339f4d7238)
- [Milestones](domain-14.md#milestones-81deae39bb)
- [Risks](domain-14.md#05-risks-a3c00940d0)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

## Collegamenti

- [00-index modulo](domain-01.md)


---

## Fonte: `docs/roadmap/README.md`

---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Media Module Roadmap

> "Media and file management system for the Laraxot ecosystem with support for images, videos, and documents."

## 🎯 Vision

Provide a **comprehensive media management** system that handles:

- ✅ Image upload and processing
- ✅ Video management and streaming
- ✅ Document storage and retrieval
- ✅ Media collections and galleries
- ✅ Image optimization and compression
- ✅ CDN integration for global delivery

## 📊 Current Status

### Overall Progress: 70% Complete

| Category | Status | Progress |
|----------|--------|----------|
| Image Management | ✅ Complete | 100% |
| Video Management | 🔄 In Progress | 80% |
| Document Management | ✅ Complete | 100% |
| Media Collections | ✅ Complete | 100% |
| Image Processing | 🔄 In Progress | 70% |
| CDN Integration | ⏳ Planned | 0% |

## 🏗️ Key Features

### 1. Image Management
- Upload and storage
- Image optimization
- Image resizing
- Image cropping
- Image filtering

### 2. Video Management
- Video upload
- Video transcoding
- Video streaming
- Video thumbnails
- Video analytics

### 3. Document Management
- Document upload
- Document preview
- Document conversion
- Document indexing
- Document security

### 4. Media Collections
- Gallery creation
- Collection management
- Collection filtering
- Collection sorting
- Collection sharing

## 📅 Upcoming Milestones

### M2: Video System (Q1 2026)
- Complete video transcoding
- Add video streaming
- Implement video analytics
- Video thumbnails

### M3: CDN Integration (Q2 2026)
- CDN configuration
- Automatic CDN sync
- CDN analytics
- Global delivery optimization

---

title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []


---

## Fonte: `docs/roadmap/chaos-readiness.md`

---
issues: []
discussions: []
title: "Media Chaos Readiness - 2026-03-02"
module: "Media"
type: concept
tags: [chaos, readiness]
created: 2026-07-14
updated: 2026-07-14
qmd: "chaos readiness"
related:
  - "./webm.md"
---
# Media Chaos Readiness - 2026-03-02

## Scope
- FFMpeg export flow resilience.

## Completed
- Reworked video conversion action to guard exporter API availability.
- Verified `Modules/Media` passes PHPStan.

## Next Chaos Steps
- Simulate unsupported exporter methods and assert controlled exception path.
- Add chaos test for broken media conversion format class.

---

## Fonte: `docs/roadmap/index.md`

---
issues: []
discussions: []
title: "Media Module - Roadmap"
module: "Media"
type: concept
tags: [00, index]
created: 2026-07-14
updated: 2026-07-14
qmd: "00 index"
related:
  - "./webm.md"
---
# Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

## Indice

- [Visione](domain-14.md#vision-319851775c)
- [Fasi di sviluppo](domain-14.md#phases-81f59e1e87)
- [Checklist qualità](product-stories-01.md)
- [Current State](domain-14.md#current-state-05986e5471)
- [Goals](domain-14.md#goals-448c91a16c)
- [Workstreams](domain-14.md#workstreams-339f4d7238)
- [Milestones](domain-14.md#milestones-81deae39bb)
- [Risks](domain-14.md#05-risks-a3c00940d0)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

## Collegamenti

- [00-index modulo](domain-01.md)


---

## Fonte: `docs/roadmap/quality.md`

---
issues: []
discussions: []
title: "Checklist qualità - Media Module"
module: "Media"
type: concept
tags: [quality]
created: 2026-07-14
updated: 2026-07-14
qmd: "quality"
related:
  - "./webm.md"
---
# Checklist qualità - Media Module

- [x] PHPStan Level 10
- [ ] Copertura Test (Pest) > 85%
- [ ] Performance di caricamento e trasformazione ottimizzate
- [ ] Traduzioni dei campi media in tutte le lingue supportate

---

## Fonte: `docs/stories/0000-template.story.md`

---
created: 2026-12-03
updated: 2026-12-16
title: "STORY — <!-- problema + soluzione in una riga -->"
type: story
status: proposed            # proposed | in-progress | review | done | cancelled
date: YYYY-MM-DD
module: <!-- NomeModulo -->
decision-makers:
qmd: "bmad story MADR template Context Drivers Options Outcome Confirmation"
related: []
---

<!-- File: docs/bmad/stories/<slug>.story.md (o docs/stories/).
     Formato obbligatorio: MADR breve (stesso scheletro del harness ADR).
     SSoT template: Modules/Xot/docs/stories/0000-template.story.md
     Gate: Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Context and Problem Statement

<!-- 2-3 frasi. Chiudi con la domanda a cui la story risponde. -->

## Decision Drivers

- <!-- forza, vincolo, reclamo utente, invariante di dominio -->

## Considered Options

- <!-- status quo / non fare -->
- <!-- opzione scelta -->

## Decision Outcome

Scelta: **<!-- opzione -->**, perché <!-- driver -->.

### Consequences

- Buono, perché <!-- … -->
- Cattivo, perché <!-- … -->

### Confirmation

<!-- Pest (exit code + conteggio), PHPStan, o skip documentato host 10.100.200.15. -->


---

## Fonte: `docs/stories/0009-media-sync-marker-repair.story.md`

---
qmd: "media sync marker repair story"
issues: []
discussions: []
title: "Media: marcatori di conflitto committati dal sync nelle Action"
type: story
scope: module:Media
module: Media
story_id: "MEDIA-SYNC-MARKERS"
slug: media-sync-marker-repair
status: review
created: 2026-11-24
updated: 2026-11-24
tags: [sync, git, conflitti, phpstan]
related:
  - "../conflict-resolution.md"
  - "../../../Xot/docs/lessons/module-sync-merge-conflicts.md"
---
# Media: marcatori di conflitto committati dal sync nelle Action

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Obiettivo

Tre Action del modulo Media contenevano marcatori di conflitto (annidati) committati da `merge_remote_repo_2.sh`, e bloccavano l'avvio di PHPStan.
Obiettivo: file coerenti con il loro scopo.

## Perimetro

Solo `laravel/Modules/Media/app/Actions` (php).

## File, scopo e risoluzione

| File | Scopo | Risoluzione | Righe scartate |
|---|---|---|---|
| `app/Actions/Image/Merge.php` | unire piu' PNG (chart, conversioni) in un asset con Intervention Image v4 | unito: descrizione + `@see` + `@contract` | solo righe di marcatore |
| `app/Actions/Image/StripImageMetadataAction.php` | riscrivere JPEG/PNG senza EXIF/GPS/XMP | unito: `@see` + `@contract` | solo righe di marcatore |
| `app/Actions/SaveAttachmentsAction.php` | copiare gli allegati nelle collezioni Media Library e salvare i percorsi sul record | unite le due righe del docblock in conflitto: descrizione di un lato, `@see` dell'altro, `@contract` | solo righe di marcatore |

Il corpo delle tre classi coincide con il riferimento buono (commit root `6e32612c`): in conflitto c'erano solo docblock.

## Nota di processo

All'avvio della lane i marcatori risultavano gia' tolti nel working tree (file modificati tra le 20:59:21 e le 21:00:15 del 24/11/2026 da un'altra
passata, prima di qualsiasi scrittura di questa lane; `git diff HEAD` mostrava solo cancellazioni, cioe' il primo lato di ogni blocco). Questa lane non ha
sovrascritto quel lavoro: ha verificato **ogni file** contro lo scopo (chiamanti, test, contratto) e contro il riferimento buono (commit root `6e32612c`),
poi ha completato cio' che mancava (docblock `@see` nel formato di progetto, documentazione, verifica). Backup dello stato di partenza
prima delle scritture: archivio nello scratchpad della sessione (18 file). Lo stato con i marcatori resta leggibile con `git show 6291f121d:<percorso>`.

## Verifica

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Media --include='*.php'`: 0 file (prima 3).
- `php -l` sui tre file: nessun errore.
- Controllo `@see` di `18-struttura-file-php.md`: `@see Modules/Media/docs/contracts/...` verso file esistenti; `@contract` mantenuto (richiesto da `ActionContractsAreCompleteTest`).
- Pint `--test`: pulito.

## Residui fuori perimetro

- `Media/tests/TestCase.php` (riga 66) elenca la connessione `quaeris_data`, assente in questo progetto: `StripImageMetadataActionTest` e `SaveAttachmentsActionTest`
  falliscono nel `setUp` con `Database connection [quaeris_data] not configured`, prima di eseguire le Action; non dipende dalla risoluzione dei marcatori.
- Il contratto `docs/contracts/strip-image-metadata-action.md` ha sezioni doppie e `save-attachments-action.md` marcatori: lane docs.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- `grep -rlE '^(<<<<<<<|>>>>>>>|=======$)' Modules/Media --include='*.php'`: 0 file (prima 3).
- `php -l` sui tre file: nessun errore.
- Controllo `@see` di `18-struttura-file-php.md`: `@see Modules/Media/docs/contracts/...` verso file esistenti; `@contract` mantenuto (richiesto da `ActionContractsAreCompleteTest`).
- Pint `--test`: pulito.


---

## Fonte: `docs/stories/0010-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Media"
type: story
status: review
updated: 2026-11-16
module: Media
bmad: true
qmd: "story BMAD audit modulo Media inventario gate pest phpstan finding guard prunable cast id"
related:
  - ../bmad/audits/media-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---
# Story: audit BMAD profondo del modulo Media

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Contesto

Audit source-first del modulo che custodisce i file-prova e le loro conversioni ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Gap-fill: [architecture](product-stories-01.md) (riscritta), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [purpose](product-stories-01.md) (stato del codice).
- [x] Audit + piano in `docs/bmad/`; pack ECC in `docs/ecc/`.
- [x] PHPStan `Modules/Media`: 0 errori.
- [ ] Pest `Modules/Media`: `tests/Unit/Models` 49 pass / 1 fail (`MediaTest.php:369`, E3); resto non eseguito.
- [ ] Pest modulo eseguito per intero in ambiente testing stabile.
- [ ] E1–E6 (finding P1) chiuse con test di regressione.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Procedura seguita

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Esito

Baseline audit aggiornata: PHPStan `Modules/Media` a 0; Pest parziale. 0 P0 dimostrati, 6 P1, P2 elencati. Il primo da chiudere è E1 (guard sulle pagine di diagnostica S3), poi E2 (prune).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0018-readme-changelog-conflict-markers.story.md`

---
document_type: story
id: "media-readme-changelog-conflict-markers"
title: "Media: marker README + CHANGELOG in HEAD"
status: review
scope: module:Media
created: 2026-09-22
updated: 2026-09-22
qmd: "media readme changelog committed conflict markers frontmatter"
related:
  - ../../README.md
  - ../../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---
# Media — marker in README/CHANGELOG a git status pulito

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

**Perché.** HEAD README era un unico hunk (frontmatter canonico vs README datato 2026-07-28). CHANGELOG: HEAD aveva `[0.0.3-dev.12]`, theirs vuoto.

## Scelta

README: lato frontmatter `id: module-media-readme`. CHANGELOG: tenere la versione extra HEAD.

`.gitignore` `graphify-out/` è claim di `graphify-out-gitignore-all-modules` — non toccato qui.

## Gate

PHPStan `Modules/Media`: 0. Commit deferred.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).


---

## Fonte: `docs/stories/0019-video-convert-phpstan-ignore.story.md`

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


---

## Fonte: `docs/stories/0020-readme-changelog-conflict-markers.story.md`

---
document_type: story
id: "media-readme-changelog-conflict-markers"
title: "Media: marker README + CHANGELOG in HEAD"
status: review
scope: module:Media
created: 2026-09-22
updated: 2026-09-22
qmd: "media readme changelog committed conflict markers frontmatter"
related:
  - ../../README.md
  - ../../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---

# Media — marker in README/CHANGELOG a git status pulito

**Perché.** HEAD README era un unico hunk (frontmatter canonico vs README datato 2026-07-28). CHANGELOG: HEAD aveva `[0.0.3-dev.12]`, theirs vuoto.

## Scelta

README: lato frontmatter `id: module-media-readme`. CHANGELOG: tenere la versione extra HEAD.

`.gitignore` `graphify-out/` è claim di `graphify-out-gitignore-all-modules` — non toccato qui.

## Gate

PHPStan `Modules/Media`: 0. Commit deferred.


---

## Fonte: `docs/stories/0021-quality-gates-phpstan-swarm.story.md`

---
qmd: "media bmad stories quality gates phpstan swarm story md"
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 0025-media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`0020-readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.


---

## Fonte: `docs/stories/0022-quality-gates-phpstan-swarm-23.story.md`

---
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 0025-media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`0020-readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.

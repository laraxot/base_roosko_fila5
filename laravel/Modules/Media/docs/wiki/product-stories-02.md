# product-stories-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0024-media-mobile-camera-upload.story.md`

---
title: "Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser"
type: story
status: review
priority: P1
module: Media
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, media, upload, fotocamera, mobile, capture, filepond, heic, livewire]
qmd: "upload fotocamera mobile capture environment galleria filepond imageResizeTargetWidth heic riduzione foto 2 MB"
related:
  - ../../../Fixcity/docs/stories/dcp-378-foto-da-fotocamera-oltre-il-limite-di-upload.story.md
  - ../../../Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php
  - ../../../../Themes/Sixteen/resources/js/components/camera-upload.js
---
# Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser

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

Fase BMAD: Analisi, Solutioning, Dev, Verifica.

## Richiesta

Come cittadino che segnala da telefono voglio scattare una foto **oppure** scegliere una foto o un PDF gia' salvati,
e voglio che il caricamento riesca anche se la foto pesa 4-8 MB.
Come operatore nel pannello admin voglio lo stesso dal campo allegati del ticket.

## Ricerca (fonti studiate)

| Fonte | Come risolve | Cosa prendiamo |
|---|---|---|
| [filament#11974](https://github.com/filamentphp/filament/discussions/11974) | `->extraInputAttributes(['capture' => 'environment'])`: il telefono apre la fotocamera. Il core non lo prevede per il desktop. Chiesta la riduzione prima dell'upload | `capture`, ma **non** sull'unico input: vedi difetto 1 |
| [filament-take-picture-field](https://github.com/emmanpbarrameda/filament-take-picture-field) (v1.4) | `getUserMedia` + `<video>` + canvas, stato Livewire come data URL base64, salvato con `Storage::put` in `dehydrateStateUsing`. Opzioni `captureMaxDimensions`, `imageQuality`. Serve HTTPS | La riduzione lato client (lato massimo, qualita' JPEG). Scartato il resto, vedi sotto |
| [dev-notes take-picture](https://emmanpbarrameda.github.io/dev-notes/filament-take-picture-field/) | `getUserMedia` solo in contesto sicuro (HTTPS o localhost) | Nota: niente `crypto.randomUUID` fuori da HTTPS (gia' rispettato) |
| [uppy-upload-plugin](https://github.com/SpykApp/uppy-upload-plugin) | Uppy (Webcam, Compressor) e **upload a blocchi da 5 MB** su rotte proprie per superare i limiti nginx/Cloudflare | Idea dei blocchi annotata per i PDF; non adottata ora |
| answeroverflow, Medium (3 articoli) | Non leggibili (HTTP 429/403) | Nessuna |

## Stato misurato (prima)

1. Wizard pubblico `dc-file-upload.blade.php`: un solo input con `multiple` **e** `capture="environment"`.
   Su Android Chrome e iOS Safari `capture` apre direttamente la fotocamera: il cittadino non puo' scegliere
   una foto dalla galleria ne' un PDF, anche se il campo li accetta. Test attuale lo blinda (`assertSame('environment', capture)`).
2. Riduzione foto (DCP-378): logica scritta inline nella vista Fixcity, HEIC in `Themes/Sixteen/resources/js/components/camera-upload.js`.
   Non riusabile da altri moduli.
3. Pannello admin (`TicketForm`, ramo non Design Comuni): `SpatieMediaLibraryFileUpload` FilePond senza riduzione.
   Foto da 4 MB, limite server 2 MB (nginx + PHP, vedi DCP-378): HTTP 413.

## Decisioni (Ponytail)

| Problema | Soluzione | Perche' |
|---|---|---|
| `capture` blocca galleria e PDF | Due pulsanti: "Scatta una foto" (input `capture="environment"`, `accept="image/*"`) e "Scegli file" (input senza `capture`, `multiple`, mime del campo) | Schema nativo: la fotocamera del sistema ha messa a fuoco, flash, HDR; nessuna dipendenza, nessun HTTPS richiesto |
| Logica di riduzione chiusa in Fixcity | Modulo JS `Modules/Media/resources/js/camera-image.js`: `window.MediaCameraImage.normalize(file)` (HEIC -> JPEG con `heic2any` caricato solo se serve, poi lato lungo 2048 px JPEG 0,85 sopra 1 MB). Il tema lo importa con `@modules` come per Geo | Media e' il proprietario degli upload; un solo punto per tutti i moduli |
| Admin FilePond senza riduzione | `CameraPhotoUpload::make('images')` (Media, story parallela [camera-photo-upload-component](domain-16.md#camera-photo-upload-component-story-72608dc717)): resize nativo FilePond 1920 `contain`, senza upscale | Funzione gia' presente in Filament 5 (plugin FilePond image-transform); il limite `maxSize` si controlla prima della riduzione, quindi resta 10 MB |

Scartati:

- `filament-take-picture-field` / `getUserMedia`: anteprima a bassa risoluzione, permessi del browser, stato base64
  nel payload Livewire (soggetto allo stesso limite di 2 MB), non gestisce galleria ne' PDF. Utile solo per webcam desktop: YAGNI.
- Uppy / upload a blocchi: risolverebbe i PDF oltre 2 MB, ma aggiunge rotte, riassemblaggio e un secondo flusso accanto a Livewire.
  La via semplice resta alzare il limite da Ploi (azione del proprietario, DCP-378).
- `capture` nel campo admin: blocca i PDF su mobile, stesso difetto 1.

## Criteri di accettazione

- [x] Wizard: due input file; solo quello della fotocamera ha `capture="environment"` (senza `multiple`, `accept="image/*"`); quello "Scegli file" ha `multiple` e solo i mime del campo.
- [x] Accessibilita': gruppo con `role="group"`, input fuori dal Tab, pulsanti senza `aria-label`.
- [x] Wizard: entrambi passano dalla stessa coda (`pick`) e da `window.MediaCameraImage.normalize`.
- [x] `Modules/Media/resources/js/camera-image.js` esiste; `Themes/Sixteen/resources/js/components/camera-upload.js` rimosso; `window.FixcityCameraUpload` non piu' usato.
- [x] Build del tema riuscita; `heic2any` resta in un chunk separato.
- [x] Admin: il campo `images` ha resize 2048 contain senza upscale.
- [x] Una foto JPEG 4000x3000 da circa 10 MB esce dal modulo sotto 2 MB, orientata (Chrome headless, profilo iPhone).
- [x] PHPStan 0 errori sui file PHP toccati; test Pest aggiornati.

## Discussione con altri agenti

Due revisori indipendenti hanno letto story e codice prima dell'implementazione. Entrambi: "approvo con modifiche".

| Agente | Osservazione | Esito |
|---|---|---|
| Architettura Laravel | `heic2any` sta solo in `Themes/Sixteen/node_modules`: importato da `Modules/Media` la build fallisce senza `resolve.dedupe` | **Accolto**: `heic2any` in `dedupe` |
| Architettura Laravel | FilePond valida `maxFileSize` prima del transform: 4 MB con limite 10 MB passa | Confermato, `maxSize` resta 10 MB |
| Architettura Laravel | Forzare l'output JPEG di FilePond (`imageTransformOutputMimeType`) per i PNG grandi | **Non applicabile**: Filament 5.10 non espone l'opzione (cercata in `FileUpload.php` e `file-upload.js`). Rischio residuo: PNG 2048 px oltre 2 MB, raro da fotocamera |
| Architettura Laravel | Il canvas perde il GPS, che serve a localizzare | **Scartato**: il server lo toglie gia' apposta (`StripTicketPhotoMetadataListener`, privacy); la posizione arriva dal passo indirizzo |
| UX mobile | Due pulsanti giusti: su Android con `application/pdf` in `accept` la voce Fotocamera spesso non compare | Accolto |
| UX mobile | Togliere HEIC/HEIF da `accept` di "Scegli file": se dichiarati, iOS consegna HEIC; se no, li converte in JPEG da solo | **Accolto**. `heic2any` resta solo come rete per HEIC da desktop/Android |
| UX mobile | Niente `multiple` sull'input fotocamera (uno scatto per tocco) | Accolto |
| UX mobile | Accessibilita': `role="group"` + `aria-labelledby`, input nascosti fuori dal Tab (`tabindex="-1"`, `aria-hidden`), via l'`aria-label` che copre il testo visibile (WCAG 2.5.3) | Accolto |
| UX mobile | Memoria: liberare il canvas dopo ogni foto (`width = height = 0`) | Accolto |
| Sessione parallela (story [camera-photo-upload-component](domain-16.md#camera-photo-upload-component-story-72608dc717)) | **Collisione 17:30**: le due sessioni hanno toccato `TicketForm` insieme. Oggi il campo e' `CameraPhotoUpload::make('images')` (Media, default 1920 `contain`, no upscale, nomi non deprecati) **piu'** le 4 chiamate inline `imageResize*` 2048 di questa story, che vincono perche' vengono dopo | Da decidere qui: proposta = togliere le 4 chiamate inline (PHPStan: 4 errori `Call to deprecated method imageResize*()` alla riga 337) e lasciare il componente |
| Sessione parallela | **Misura** col `file-upload.js` vero di Filament 5.10 (qualita' JPEG non configurabile, circa 0,92), foto 4000x3000 9,9 MB caso peggiore: 2048 px = **1,84 MB**, 1920 px = **1,51 MB**. Con l'overhead multipart 2048 sta a ridosso dei 2 MB | Proposta: 1920 anche in `camera-image.js` per avere un solo numero (`CameraPhotoUpload::MAX_SIDE`) |
| Sessione parallela | Resize globale (`FileUpload::configureUsing`) misurato e scartato: SVG riscritti, GIF animate diventano PNG, PNG piccoli ingrassano. Dettagli: [camera-photo-upload-research.md](../camera-photo-upload-research.md) | Coerente con questa story (opt-in) |
| Sessione parallela | `maxSize` limitato al limite del server: **misurato** che FilePond scarta l'originale da 9,9 MB prima del resize | Coerente con questa story (`maxSize` resta 10 MB) |
| Utente | «forse installando imagick era piu' semplice» | No per il 413: nginx rifiuta il corpo prima che PHP lo veda, e serve root. Si' come miglioramento per HEIC lato server (GD non legge HEIC) insieme all'aumento del limite in Ploi |

## Imagick (richiesta dell'utente durante il lavoro)

Il server ha Imagick 6.9.12 con HEIC, HEIF, AVIF e WEBP; e' gia' il `image_driver` di Media Library.
Ipotesi: passare `StripImageMetadataAction` (Media) da GD a Imagick per non sforare il `memory_limit` FPM (128 MB) con foto da 48 MP.
Misura (JPEG 8000x6000, EXIF Orientation=6, `memory_limit=128M`): **GD** ok in 11,8 s, picco PHP 59 MB; **Imagick** ok in 19,4 s, picco 59 MB.
Entrambi ruotano e tolgono l'EXIF. La libgd di sistema alloca fuori dal `memory_limit`: l'ipotesi e' falsa, la modifica e' stata annullata.
Dove Imagick servirebbe davvero: convertire HEIC sul server (GD non lo legge) e togliere `heic2any` (1,35 MB di JS) dal client.
Richiede di ammettere `image/heic` nella collezione `attachments` e convertire prima del salvataggio: decisione rimandata all'utente.

## Fusione con la story parallela (2026-10-27, 18:00)

Accolta la proposta della sessione parallela: un solo numero e un solo componente.
- `TicketForm`: tolte le 4 chiamate inline 2048; resta `CameraPhotoUpload::make('images')`.
- `dc-file-upload`: `maxSide` = `$getAutomaticallyResizeImagesWidth()` del campo (fallback `CameraPhotoUpload::MAX_SIDE`), passato a `normalize(file, { maxSide })`.
- `camera-image.js`: default 1920.
- Punto 9 della loro discussione (stato "Preparazione foto" + `error_prepare` in it, en, de, es): implementato qui, la voce compare prima della riduzione;
  una voce tolta mentre si riduce non parte.
- Test: `TicketFormImagesUploadTypesTest` verifica `CameraPhotoUpload` e `MAX_SIDE`; le stringhe dei test di render seguono la nuova chiamata.

Prova del componente Alpine **vero** (attributo `x-data` estratto dal render, Chrome headless iPhone 13, `$wire` simulato):
foto 11,61 MB, PDF 3 KB e GIF in un'unica scelta: stato `preparing` subito; foto inviata a 1,06 MB, 1920x1440, `image/jpeg`;
PDF inviato intatto; GIF rifiutato con «Formato non consentito». Build ricompilata: `maxSide=1920` nel bundle.

## Verifica

- Render reale del widget (`Livewire::test(CreateTicketWizardWidget::class)->html()` via tinker, app di produzione, sola lettura):
  input fotocamera `capture=environment`, `accept=image/*`, senza `multiple`; input file `accept=image/jpeg,image/png,application/pdf`, `multiple`;
  entrambi `tabindex=-1`; gruppo `role=group` con `aria-labelledby`; testi "Scatta una foto" e "Scegli file"; aiuto invariato.
- Campo admin: `contain`, `2048`, `2048`, upscale `false` (getter Filament).
- `camera-image.js` in Chrome headless 155, profilo iPhone 13: JPEG 4000x3000 rumore da 11,28 MB con EXIF Orientation=6 diventa
  1,61 MB, 1536x2048, `image/jpeg`, riquadro rosso in alto a destra (rotazione corretta), 2,9 s. PDF restituito intatto. `a.HEIC` riconosciuto.
- Build del tema (`npm run build`): `window.MediaCameraImage` in `app-*.js`; `heic2any` solo in `vendor-image-conversion-*.js`,
  import dinamico (manifest: `dynamicImports`).
- PHPStan sui 4 file PHP toccati: 0 errori. Pint: passed. `php -l` sulle 4 traduzioni: ok.
- Pest **non eseguibile** su questo server (`.env.testing` usa l'utente DB `marco` della macchina dev, `SQLSTATE[HY000] [1045]`): 14 test falliscono
  al bootstrap, prima delle asserzioni. Test aggiornati per CI: `CreateTicketWizardDataStepTest`, `WizardUploadHelpTextTest`, `TicketFormImagesUploadTypesTest`.
- Non verificato: prova su iPhone e Android reali (menu della fotocamera e della galleria), HEIC reale.

## Prossimi passi

- **nginx ancora a 2 MB.** Alle 17:30 del 2026-10-27 PHP e' passato a 20 MB (`upload_max_filesize`, `post_max_size`, FPM e CLI), ma
  `/etc/nginx/conf.d/upload.conf` dice ancora `client_max_body_size 2M`. Il client ora controlla 10 MB (regola del campo): un PDF da 3-10 MB
  passa il browser e muore con 413. Le foto no, perche' vengono ridotte sotto 2 MB. Da Ploi alzare anche nginx a 20 MB (serve root).
- Decidere sulla conversione HEIC con Imagick sul server (vedi sopra).

## Aggiornamento (2026-10-27 17:42, sessione camera-photo-upload-component)

Il commit `354ef7b492` (componente `CameraPhotoUpload`) ha incluso per errore la cancellazione **gia' in stage** di
`Themes/Sixteen/resources/js/components/camera-upload.js` fatta da questa story. Working tree invariato (il file era gia' cancellato
su disco), ma in git la cancellazione precede l'aggiunta di `Modules/Media/resources/js/camera-image.js`, ancora non tracciato.
Forward-only: nessun revert. Va chiuso committando `camera-image.js` con il resto di questa story.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

- Render reale del widget (`Livewire::test(CreateTicketWizardWidget::class)->html()` via tinker, app di produzione, sola lettura):
  input fotocamera `capture=environment`, `accept=image/*`, senza `multiple`; input file `accept=image/jpeg,image/png,application/pdf`, `multiple`;
  entrambi `tabindex=-1`; gruppo `role=group` con `aria-labelledby`; testi "Scatta una foto" e "Scegli file"; aiuto invariato.
- Campo admin: `contain`, `2048`, `2048`, upscale `false` (getter Filament).
- `camera-image.js` in Chrome headless 155, profilo iPhone 13: JPEG 4000x3000 rumore da 11,28 MB con EXIF Orientation=6 diventa
  1,61 MB, 1536x2048, `image/jpeg`, riquadro rosso in alto a destra (rotazione corretta), 2,9 s. PDF restituito intatto. `a.HEIC` riconosciuto.
- Build del tema (`npm run build`): `window.MediaCameraImage` in `app-*.js`; `heic2any` solo in `vendor-image-conversion-*.js`,
  import dinamico (manifest: `dynamicImports`).
- PHPStan sui 4 file PHP toccati: 0 errori. Pint: passed. `php -l` sulle 4 traduzioni: ok.
- Pest **non eseguibile** su questo server (`.env.testing` usa l'utente DB `marco` della macchina dev, `SQLSTATE[HY000] [1045]`): 14 test falliscono
  al bootstrap, prima delle asserzioni. Test aggiornati per CI: `CreateTicketWizardDataStepTest`, `WizardUploadHelpTextTest`, `TicketFormImagesUploadTypesTest`.
- Non verificato: prova su iPhone e Android reali (menu della fotocamera e della galleria), HEIC reale.


---

## Fonte: `docs/stories/0025-media-phpstan-fix.story.md`

---
type: note
qmd: "01.Media phpstan fix.story"
issues: []
discussions: []
id: 01.Media-phpstan-fix
slug: media-phpstan-fix
title: "Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist"
description: "Elimina gli 8 errori method.staticCall residui in Modules/Media chiamando come istanza i metodi getFormSchema()/getInfolistSchema() delle classi Schemas/*Form e Schemas/*Infolist, invece che staticamente sulla classe."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-09-06
updated: 2026-09-07
tags: [bmad, story, phpstan, quality-gate, media, method-static-call]
related:
  - ./phpstan-media-fix.md
  - ./0059-intervention-image-phpstan.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../coverage.md
  - ../../../../docs/chat/2026-09-07-claim-media-phpstan-swarm.md
---

# Media PHPStan zero: method.staticCall

## Fase BMAD: Build + Measure

## Contesto

Precedenti sessioni (2026-09-04, 2026-09-06) avevano gia' portato
`phpstan analyse Modules/Media` a 0 errori sistemando cast e generics.
Una scansione full-tree del 2026-09-07 ~19:08 ha rilevato una regressione:
8 nuovi errori `method.staticCall`, introdotti quando le classi
`Schemas/{Model}Form` e `Schemas/{Model}Infolist` sono state convertite da
metodi statici a metodi d'istanza (pattern comune a molti moduli in questo
refactor epocale: `XotBaseResourceForm::getFormSchema()` e
`XotBaseResourceInfolist::getInfolistSchema()` sono astratti **non statici**,
si risolvono via `app(static::class)` in `configure()`), senza aggiornare i
chiamanti che restavano `ClassName::getFormSchema()`.

## Causa radice

`Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm::getFormSchema()`
e' `abstract public function getFormSchema(): array` (istanza, non
static). Stesso per `XotBaseResourceInfolist::getInfolistSchema()`.
Quattro punti nel modulo Media chiamavano ancora questi metodi in stile
statico (`MediaConvertForm::getFormSchema()` ecc.), un residuo della vecchia
API prima della migrazione a `Schemas/` dedicate.

## Errori trovati (8, error-format=json, phpstan.neon invariato)

| File | Riga | Chiamata errata |
|---|---|---|
| `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` | 46 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/Filament/MediaConvertSchemasTest.php` | 31, 46, 58 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/MediaFilamentAndActionsTest.php` | 27, 39, 44 | `MediaForm::getFormSchema()`, `TemporaryUploadForm::getFormSchema()`, `HasMediaForm::getFormSchema()` |
| `tests/Unit/MediaHighestMissCoverageTest.php` | 223 | `MediaInfolist::getInfolistSchema()` |

## Soluzione applicata

Sostituita ogni chiamata statica con la risoluzione via container,
convenzione gia' in uso in `Modules/Geo`, `Modules/Activity`, `Modules/Notify`,
`Modules/Tenant`:

```php
// prima
$schema = MediaConvertForm::getFormSchema();

// dopo
$schema = app(MediaConvertForm::class)->getFormSchema();
```

Nessuna alternativa scartata: e' l'unico pattern coerente col resto del
repo, non introduce un nuovo metodo statico sulla classe base (che
romperebbe il contratto `abstract public function` di
`XotBaseResourceForm`/`XotBaseResourceInfolist` e la firma richiesta da
`HasXotForm::form()`).

## File toccati (4)

1. `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` — fix produzione (Action `convert` dentro l'infolist)
2. `tests/Unit/Filament/MediaConvertSchemasTest.php` — 3 occorrenze
3. `tests/Unit/MediaFilamentAndActionsTest.php` — 3 occorrenze
4. `tests/Unit/MediaHighestMissCoverageTest.php` — 1 occorrenza

## Verifica

- `phpstan analyse Modules/Media --no-progress --memory-limit=-1`: 8 → 0 errori, `phpstan.neon` invariato, nessuna soppressione.
- Pest sui 3 file di test toccati (`MediaConvertSchemasTest`, `MediaFilamentAndActionsTest`, `MediaHighestMissCoverageTest`): 23/24 verdi. L'unico fallimento (`GenerateTemporaryUploadPathAction costruisce path distinti per purpose`) e' preesistente e indipendente da questa story: `Assert::string($media->getKey())` in `app/Actions/GenerateTemporaryUploadPathAction.php:28` fallisce perche' la chiave primaria di `Media` e' un intero, non una stringa. File non toccato da questa story, nessuna riga modificata. Segnalato come follow-up (vedi sotto), non risolto qui per restare nello scope dichiarato (8 errori `method.staticCall`).
- Copertura statement su `MediaInfolist.php` nella suite mirata: 44/50 (88%), invariata dal fix (la riga toccata resta eseguita, cambia solo la modalita' di chiamata, non il branch coperto).
- PHPInsights (config ephemerale in `/tmp` che rimuove solo `ForbiddenSecurityIssues`, che fallisce sempre se scoped a un singolo modulo per mancanza di `composer.lock` nell'ancestor comune — nessuna modifica a `config/insights.php` condiviso): Code 91.1, Complexity 92.7, Architecture 93.8, Style 89.0 — tutti ≥ 80, invariati da questa story (nessuno dei 4 file toccati introduce nuove violazioni di stile rilevanti).
- PHPMD (`./tools/phpmd.sh Modules/Media phpmd.xml`... ndr uso del ruleset radice, l'argomento `../docs/phpmd.ruleset.xml` suggerito dal runbook generico non esiste in questo repo): centinaia di finding preesistenti su file NON toccati da questa story (naming camelCase, ExitExpression, ecc.), tracciati da `0048-media-services-to-actions.story.md` e `0042-media-mixed-type-reduction.story.md`. Fuori scope qui.

## Follow-up aperti (non risolti in questa story)

- `GenerateTemporaryUploadPathAction::getBasePath()` assume `Media::getKey()`
  stringa; il modello ha chiave intera. Da story dedicata.
- WIP non committato preesistente in `Modules/Media` (rimozione file `.bak`,
  pulizia Resource legacy `getFormSchema()`/pagine, conflitti di merge in
  `docs/`) trovato gia' presente nel working tree all'apertura di questa
  story, non generato da questa sessione: lasciato intatto, non incluso nel
  commit di questa story (si committano solo i file elencati sopra).

## Definition of Done

- [x] `phpstan analyse Modules/Media` → 0 errori, `phpstan.neon` invariato
- [ ] PHPMD → 0 violazioni (debito preesistente, fuori scope, tracciato altrove)
- [x] PHPInsights → soglie rispettate (tutte ≥ 80)
- [x] Pest → nessuna regressione sui file toccati (1 failure preesistente non correlata, documentata)
- [x] Nessuna soppressione aggiunta, nessun pacchetto nuovo
- [x] `docs/` e second brain aggiornati
- [x] `git status` pulito sui file di questa story, push completato
- [x] Story BMAD chiusa con esito


---

## Fonte: `docs/stories/0026-media-root-txt-hygiene.story.md`

---
qmd: "media root txt hygiene.story"
issues: []
discussions: []
title: "Media root .txt hygiene"
module: "Media"
type: story
status: done
tags: [root, hygiene, txt, docs]
created: 2026-09-07
updated: 2026-09-07
---

# Story: Media root .txt hygiene

## Contesto

Regola di igiene root modulo (canon: `bashscripts/docs/prompts/03-quality-gates.md`,
sezione "Igiene root modulo/tema"): la root di ogni `Modules/<Nome>/` ammette al
massimo 6 file `.md` e ZERO file `.txt`. Verifica del 2026-09-07 ha trovato
`Modules/Media/` con 3 file `.md` in root (sotto soglia, ok) e 2 file `.txt` in
root (0 ammessi, violazione).

## File coinvolti

- `Media_phpmd.txt` — output effimero di un run PHPMD (report path riferiscono
  `base_techplanner_fila5`, run storico non riproducibile in questo albero).
- `pest_results.txt` — output effimero (con codici ANSI) di un run Pest storico.

Entrambi sono log/output di tool, non documentazione viva.

## Azione

Spostati (mai cancellati, `git mv` per preservare history) sotto
`docs/archived/`:

- `Media_phpmd.txt` → `docs/archived/Media_phpmd.txt`
- `pest_results.txt` → `docs/archived/pest_results.txt`

## Verifica

```
find laravel/Modules/Media -maxdepth 1 -iname '*.txt' | wc -l
# => 0
find laravel/Modules/Media -maxdepth 1 -iname '*.md' | wc -l
# => 3 (invariato, sotto soglia 6)
```

## Note

- Non toccato `laravel/phpstan.neon`.
- Nessun conflitto di lock: nessun altro agente aveva lock attivo su questi due
  file al momento dell'operazione (2026-09-07).
- `docs/chat/document-media-table-collision-blocker.md` e
  `docs/chat/ide-helper-models-write-fqn.log` sono stati controllati: nessuna
  relazione con questo task (collisione tabella `media` cross-modulo, e log
  ide-helper cross-repo), nessun conflitto.
- Convenzione locale del modulo (`docs/root-file-policy.md`) referenzia una
  cartella `docs/root-txt-files/` per normalizzazioni precedenti (0 file al
  momento). Per questi due file, trattandosi di output di tool effimeri, si è
  scelto `docs/archived/` come da procedura assegnata.


---

## Fonte: `docs/stories/0027-xotbaseresourcetable-model-audit-media-batch.story.md`

---
tags: [documentation]
qmd: "xotbaseresourcetable model audit media batch.story"
issues: []
discussions: []
title: "XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali"
type: story
module: Media
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-media-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_media_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "1-2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "app/Filament/Resources/HasMediaResource/Tables/HasMediasTable.php (deleted 2026-09-11, see Follow-up)"
  - "app/Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php"
  - "app/Filament/Resources/MediaResource/Tables/MediasTable.php (deleted 2026-09-11, see Follow-up)"
  - "app/Filament/Resources/MediaResource/Tables/MediaTable.php"
  - "app/Filament/Resources/TemporaryUploadResource/Tables/TemporaryUploadsTable.php"
  - "tests/Unit/MediaFilamentAndActionsTest.php"
related:
  - "app/Filament/Resources/MediaResource.php"
  - "app/Filament/Resources/MediaConvertResource.php"
  - "app/Filament/Resources/TemporaryUploadResource.php"
  - "app/Filament/Resources/HasMediaResource/RelationManagers/MediaRelationManager.php"
---

# XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali

## Story

Come sviluppatore che lavora su `XotBaseResourceTable` nel modulo Media,
voglio che ogni classe `*Table` dichiari `protected static string $model`
in modo esplicito e verificato contro la Resource sorella (o l'unica fonte
disponibile), cosi' che il model non vada mai indovinato dal nome del file
e le colonne esposte in tabella corrispondano a colonne reali dello schema.

## Contesto / Baseline

Batch di audit su 5 file `*Table extends XotBaseResourceTable` del modulo
Media. Al momento di iniziare, 4 dei 5 file risultavano gia' modificati nel
working tree (verificato con `git diff`, non committato) con
`protected static string $model` gia' aggiunto da una sessione precedente:
`MediaConvertsTable.php`, `MediaTable.php`, `MediasTable.php`,
`TemporaryUploadsTable.php`. Solo `HasMediasTable.php` era ancora privo del
model. Ho verificato che i 4 model gia' assegnati sono corretti contro la
Resource sorella (vedi tabella sotto) e completato il quinto.

Verifica colonne reale via tinker (sola lettura, nessuna scrittura DB):

```
php artisan tinker --execute="echo (new \Modules\Media\Models\Media)->getTable(); echo implode(',', Schema::getColumnListing(...));"
```

## Acceptance Criteria

1. Ogni file della lista ha `protected static string $model = X::class;`
   con `X` verificato contro la Resource sorella (o, quando non esiste una
   Resource, contro l'unica fonte disponibile con evidenza scritta).
2. Ogni chiave diretta (senza punto) di `getTableColumns()` esiste nello
   schema reale della tabella del model dichiarato; le chiavi con punto
   (relazioni) sono saltate.
3. Nessuna colonna esistente rimossa; migliorie UX solo additive e a basso
   rischio.
4. `php -l` pulito su tutti i file toccati; `vendor/bin/phpstan analyse`
   sui file toccati a 0 errori.

## File toccati / Model aggiunto

| File | Model aggiunto | Fonte autorevole |
|---|---|---|
| `HasMediaResource/Tables/HasMediasTable.php` | `Modules\Media\Models\Media` | Nessuna `HasMediaResource` esiste (solo cartella con `Schemas/`, `Tables/`, `Actions/`). `MediaRelationManager` (stessa cartella, relationship `media`) dichiara esplicitamente `protected static string $resource = MediaResource::class;` con un commento che spiega perche' (namespace fuorviante). La relazione `media` restituisce sempre record `Media`, quindi ho usato lo stesso model di `MediaResource` per coerenza, documentando nel file perche' non c'e' una Resource propria. |
| `MediaConvertResource/Tables/MediaConvertsTable.php` | `Modules\Media\Models\MediaConvert` | Gia' presente (sessione precedente). Verificato contro `MediaConvertResource::$model = MediaConvert::class` — corretto. |
| `MediaResource/Tables/MediasTable.php` | `Modules\Media\Models\Media` | Gia' presente (sessione precedente). Verificato contro `MediaResource::$model = Media::class` — corretto. |
| `MediaResource/Tables/MediaTable.php` | `Modules\Media\Models\Media` | Gia' presente (sessione precedente). Verificato contro `MediaResource::$model = Media::class` — corretto. |
| `TemporaryUploadResource/Tables/TemporaryUploadsTable.php` | `Modules\Media\Models\TemporaryUpload` | Gia' presente (sessione precedente). Verificato contro `TemporaryUploadResource::$model = TemporaryUpload::class` — corretto. |

## Verifica colonne (Task 2)

Colonne reali (via `Schema::getColumnListing`, sola lettura):

- `media`: `id,model_type,model_id,uuid,collection_name,name,file_name,mime_type,disk,conversions_disk,size,manipulations,custom_properties,generated_conversions,responsive_images,order_column,created_at,updated_at,created_by,updated_by,user_id,deleted_at,deleted_by`
- `media_converts`: `id,media_id,format,codec_video,codec_audio,preset,bitrate,width,height,threads,speed,percentage,remaining,rate,execution_time,created_at,updated_at,updated_by,created_by,deleted_at,deleted_by`
- `temporary_uploads`: `id,session_id,created_at,created_by,updated_at,updated_by,user_id,file_name,file_size,mime_type,status`

Esito per file:

- `HasMediasTable.php`: chiavi `id`, `name`, `created_at` — tutte presenti in `media`. OK.
- `MediaTable.php`: chiavi `id, name, file_name, mime_type, collection_name, disk, size, order_column, model_type, model_id, created_at, updated_at` — tutte presenti in `media`. OK.
- `MediasTable.php`: chiavi `id, model_type, model_id, collection_name, name, file_name, mime_type, disk, size, created_at` — tutte presenti in `media`. OK.
- `MediaConvertsTable.php`: chiavi dirette tutte presenti in `media_converts`. `media.file_name` e' una relazione (punto), saltata come da istruzioni.
- `TemporaryUploadsTable.php`: chiavi `file_name, mime_type, file_size, status, created_at` — tutte presenti in `temporary_uploads`. OK.

Nessuna colonna sospetta/rimossa trovata. Nessun `git log -S` necessario:
tutte le chiavi dirette hanno riscontro diretto nello schema.

## Dead code segnalato (non toccato, solo evidenza — Task/regola 7)

- **`MediaResource/Tables/MediasTable.php` e' probabile dead code.**
  `XotBaseResource::getTableClass()` deriva la Table da
  `Str::plural(class_basename(getModel()))`. Verificato:
  `Str::plural('Media')` restituisce `'Media'` (invariato, non `'Medias'`),
  quindi per `MediaResource` (model `Media`) la classe risolta e'
  `MediaResource\Tables\MediaTable` (esiste, usata) e MAI
  `MediaResource\Tables\MediasTable`. `grep -rn "MediasTable\b" app`
  restituisce solo la propria dichiarazione di classe — nessun'altra
  Resource/pagina la referenzia con `getTableClass()` o esplicitamente.
  Ho comunque applicato Task 1/2/3 come richiesto, senza cancellare il
  file.
- **`HasMediaResource/Tables/HasMediasTable.php` e' dead code.** La classe
  `HasMediaResource` non esiste affatto (solo le sottocartelle
  `Schemas/Tables/Actions`); nessuna Resource puo' quindi mai risolverla
  via `getTableClass()`. `grep -rn "HasMediasTable" app` non trova alcun
  riferimento fuori dal file stesso. Segnalato, non cancellato.

## Migliorie UX (Task 3, additive, basso rischio)

- `MediasTable.php`: aggiunto `->sortable()` alla colonna `size` (colonna
  numerica reale, gia' sortable nel file gemello `MediaTable.php`; nessuna
  colonna rimossa, solo capacita' di ordinamento aggiunta).
- `MediaConvertsTable.php`: aggiunto `->sortable()` a `format`,
  `codec_video`, `codec_audio`, `preset`, `bitrate`, `width`, `height`,
  `threads`, `speed`, `remaining`, `rate`, `execution_time` — tutte colonne
  scalari dirette della tabella `media_converts`, gia' seguivano il
  pattern di `percentage` (unica gia' sortable prima di questo giro).
  Nessuna label/formattazione cambiata, nessuna colonna rimossa.
- `MediaTable.php`, `TemporaryUploadsTable.php`, `HasMediasTable.php`: gia'
  ben coperte (searchable/sortable/dateTime/badge dove pertinente), nessuna
  modifica UX necessaria.

## Testing

```
php -l <ognuno dei 5 file>                              # tutti: No syntax errors detected
cd laravel && vendor/bin/phpstan analyse <5 file> --no-progress   # [OK] No errors
```

Nessun comando di scrittura database eseguito (solo `Schema::getColumnListing`
in tinker, sola lettura).

## Dev Agent Record

### Agent Model Used

Claude Sonnet 5

### Completion Notes List

- 2026-09-11: audit completato sui 5 file; 4 avevano gia' `$model` da una
  sessione precedente (verificato corretto); aggiunto il quinto
  (`HasMediasTable.php`) con motivazione documentata inline; migliorie UX
  additive su 2 file; 2 file segnalati come probabile dead code senza
  cancellarli.

### File List

- `app/Filament/Resources/HasMediaResource/Tables/HasMediasTable.php` (modificato: $model aggiunto)
- `app/Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php` (modificato: sortable() su colonne scalari)
- `app/Filament/Resources/MediaResource/Tables/MediasTable.php` (modificato: sortable() su size)
- `app/Filament/Resources/MediaResource/Tables/MediaTable.php` (nessuna modifica in questo giro, gia' a posto)
- `app/Filament/Resources/TemporaryUploadResource/Tables/TemporaryUploadsTable.php` (nessuna modifica in questo giro, gia' a posto)

## Follow-up (2026-09-11) — cancellazione del dead code segnalato

Riferimento: `docs/stories/xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`
(root del monorepo, sincronizzato dall'orchestratore — non modificato da qui),
righe Media. Le due classi segnalate sopra come "dead code, non toccato" sono
state riverificate in modo indipendente e cancellate:

### 1. `HasMediaResource/Tables/HasMediasTable.php` — CANCELLATO

Verifiche eseguite (oltre a quelle gia' in questa story):

- `grep -rn "HasMediaResource" laravel` (tutto il monorepo): nessuna classe
  `class HasMediaResource extends ...` esiste da nessuna parte. La cartella
  `HasMediaResource/` contiene solo sottocartelle (`Actions/`, `Pages/`
  vuota, `RelationManagers/`, `Schemas/`, e la `Tables/` ora rimossa) — mai
  una Resource. Nessuna Resource puo' quindi mai chiamare
  `HasMediaResource::getTableClass()`.
- `grep -rn "HasMediasTable\b" laravel`: prima della cancellazione, l'unico
  riferimento fuori dalla propria dichiarazione era
  `tests/Unit/MediaFilamentAndActionsTest.php` (istanziazione diretta in un
  test, non una risoluzione a runtime via convenzione).
- `git log --follow -- app/Filament/Resources/HasMediaResource/Tables/HasMediasTable.php`:
  4 commit, tutti del 2026-09-10/11 (creazione + audit `$model` di questa
  stessa story). Nessun segnale di refactor a meta' in corso.
- La cartella `HasMediaResource/Tables/` e' stata rimossa (era vuota dopo la
  cancellazione del file). La cartella `HasMediaResource/` **non** e' stata
  rimossa: contiene `Actions/AddAttachmentAction.php`,
  `RelationManagers/MediaRelationManager.php`,
  `Schemas/HasMediaForm.php` e `Schemas/HasMediaInfolist.php`, tutti vivi
  (usati o referenziati da test reali) — non nel perimetro di questo task.

Azione: cancellato `HasMediasTable.php`; aggiornato
`tests/Unit/MediaFilamentAndActionsTest.php` rimuovendo l'istanziazione
diretta e l'import (il test residuo copre solo `TemporaryUploadsTable`,
rinominato di conseguenza).

### 2. `MediaResource/Tables/MediasTable.php` — CANCELLATO

Verifiche eseguite:

- `Str::plural('Media')` confermato via tinker: restituisce `'Media'`
  (invariato). `XotBaseResource::getTableClass()` calcola
  `$name = Str::plural(class_basename(getModel()))` e cerca
  `{Resource}\Tables\{$name}Table`, quindi per `MediaResource` (model
  `Media`) risolve sempre a `MediaResource\Tables\MediaTable` (esiste, la
  classe con `$name = 'Media'` + `'Table'`), mai a `MediasTable`.
- `MediaResource.php` verificato: non fa `override` di `table()`, quindi
  usa il default di `XotBaseResource` — nessuna scorciatoia che potrebbe
  far risolvere `MediasTable` per altra via.
- `grep -rn "MediasTable\b" laravel`: solo la propria dichiarazione di
  classe + l'istanziazione diretta nel test (rimossa in questo giro).
- Confronto riga per riga con `MediaTable.php` (la classe viva): `MediaTable`
  espone **piu'** colonne (`order_column`, `updated_at`, assenti in
  `MediasTable`), rende sortable `model_type`/`model_id` (in `MediasTable`
  restano solo searchable), e ha in piu' `getTableBulkActions()` (bulk
  delete) che `MediasTable` non ha affatto. L'azione `download` in
  `MediaTable` e' gia' tipizzata `Media $record` con ritorno
  `BinaryFileResponse`, piu' pulita della versione difensiva
  `mixed $record` + `RuntimeException` di `MediasTable`. L'unica differenza
  a favore di `MediasTable` e' cosmetica: formatta `size` in KB
  (`number_format($state / 1024, 2).' KB'`) invece che in byte grezzi con
  suffisso `' B'`. Non e' logica di business mancante, solo una preferenza
  di formattazione — **non migrata** per restare nel perimetro del task
  (cancellazione dead code) senza toccare la formattazione della classe
  viva senza un mandato esplicito. Annotato qui come possibile follow-up UX
  separato, se qualcuno lo vuole.
- `MediaTable.php` ha gia' copertura test dedicata e superiore in
  `tests/Unit/Filament/MediaTableTest.php` (4 test su colonne, ordine,
  searchable, toggle) — la cancellazione di `MediasTable.php` non riduce la
  copertura reale della classe viva.

Azione: cancellato `MediasTable.php`; stesso aggiornamento del test di cui
sopra.

### Verifica finale

- `cd laravel && vendor/bin/phpstan analyse Modules/Media --no-progress`
- `cd laravel/Modules/Media && bash ../../../tools/phpmd.sh Media` (o script
  equivalente)
- `cd laravel && vendor/bin/pest Modules/Media`
- `docs/coverage.md` aggiornato con numeri reali della run.

Risultati riportati nel commit di questo follow-up.


---

## Fonte: `docs/stories/0028-media-clip-not-widget.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.media clip not widget.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "12.1"
title: "Clip video non è un widget dashboard"
slug: media-clip-not-widget
status: done
scope: module:Media
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues/59
  discussions: https://github.com/laraxot/module_media_fila5/discussions/60
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../bmad/livewire-widget-conversion.md
---

# 12.1 Verdetto Clip

**Nessun PHP. Solo documentazione.**

Story di verdetto/lock di scope, non di implementazione: chiude la valutazione "Clip → widget Filament" della campagna Livewire-to-widget per il modulo Media con esito negativo, e fissa l'inventario come riferimento canonico per non farla riaprire senza nuova evidenza.

## Contesto

Il modulo Media ha una sola classe sotto `app/Http/Livewire`: `Modules/Media/app/Http/Livewire/Card/Video/Clip.php`. Espone `editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un media tramite un modale generico (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:58-85`). Una prima nota BMAD (`Modules/Media/docs/bmad/livewire-widget-conversion.md`, 2026-08-25, ora marcata superseded) proponeva di convertirlo in un `MediaVideoWidget` senza aver verificato se fosse effettivamente montato da qualche parte.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#59](https://github.com/laraxot/module_media_fila5/issues/59) | issue |
| [#60](https://github.com/laraxot/module_media_fila5/discussions/60) | discussion |

```bash
gh -R laraxot/module_media_fila5 issue create --title "12.1 Clip non convertire a widget dashboard" --body "Canon: laravel/Modules/Media/docs/stories/0028-media-clip-not-widget.story.md"
```

## Acceptance Criteria

1. Nessun `ClipWidget` (o `MediaVideoWidget`) KPI/dashboard viene creato per `Clip`. [Source: `Modules/Media/app/Filament` non contiene una directory `Widgets` autonoma; l'unico widget del modulo, `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:18-29`, è legato a `MediaResource` per lo stato di conversione FFMpeg e non ha relazione con `Clip`]
2. `Modules/Media/docs/bmad/livewire-inventory.md` resta la fonte canonica sull'inventario Livewire→widget del modulo Media e documenta la verifica di montaggio (zero hook Filament, zero `@livewire`, zero rotta, zero vista di supporto). [Source: `Modules/Media/docs/bmad/livewire-inventory.md`, sezione "Verifica di montaggio"]
3. `Modules/Media/app/Providers/Filament/AdminPanelProvider.php` non guadagna nuovi `renderHook` per `Clip` in questa campagna. [Source: `Modules/Media/app/Providers/Filament/AdminPanelProvider.php:1-20`, oggi senza alcun hook]
4. [x] `Clip.php` cancellato (era dead code puro, come stabilito sopra): nessun caller residuo verificato con grep ripetuto su `Modules` e `Themes` (classname, tag `<livewire:card.video.clip>`, `@livewire('card.video.clip')`).
5. [x] `Modules/Media/app/Http/Livewire/_components.json` svuotato a `[]` (era `[{"name":"card.video.clip",...}]`), stessa convenzione già adottata da Lang/Job in questa campagna.
6. [x] Directory `Card/Video/` e `Card/` rimosse (vuote dopo la cancellazione).


## Dev Agent Record

### Agent Model Used

claude-quaeris-task-agent (Claude Sonnet 5)

### Completion Notes List

- 2026-09-21: eseguita la pulizia che questa story (Dev Notes originali) aveva esplicitamente rimandato: cancellato `Clip.php`, svuotato `_components.json`, rimosse le directory vuote `Card/Video/` e `Card/`. Riverifica pre-cancellazione ripetuta (grep classname/tag/alias, `find` su Filament/views/tests): stesso esito negativo già documentato nell'inventario.
- 2026-09-21: durante l'operazione rilevata una race multi-agente (il file è ricomparso identico pochi secondi dopo la prima cancellazione; `ps aux` mostrava sessioni concorrenti Claude/Codex/opencode/Devin attive sulla stessa working tree). Operazione ripetuta sotto lock (`bashscripts/lock/lock.sh`) e verificata stabile. Successivamente chiarito via `git log`/`git show`: una sessione concorrente aveva già committato la stessa identica cancellazione nel commit `29e8e9784` ("fix(media): retire dead Card/Video/Clip Livewire component", 2026-09-21 16:21:10, insieme a Geo e Lang), che cita questa story senza averla aggiornata. `git status` sui file Livewire risultava già pulito: nessun secondo commit di codice necessario, solo chiusura della documentazione lasciata indietro.
- 2026-09-21 QA (da `laravel/`): `./vendor/bin/phpstan analyse Modules/Media/app --level=10` → `[OK] No errors` (123 file, exit 0). `XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media --coverage` → 282 passed, 9 failed, 3 risky, 4 skipped (1085 assertion, 161.80s); i 9 fallimenti sono in `MediaTest.php`/`MediaModelTest.php` (conteggi factory, cast `user_id`, `order_column`), preesistenti e indipendenti da Clip/Livewire. PHPMD (`tools/phpmd.sh`) senza finding su `Http/Livewire` (ormai vuota di classi). `phpinsights` assente dal repo → skip, come da istruzione. `./vendor/bin/pint --dirty` eseguito: essendo relativo a tutto il git-dirty del repo (non solo ai file di questa sessione), ha riformattato file in altri moduli già dirty per lavoro concorrente (Gdpr, CloudStorage, Geo, Setting, AI, Chart, Quaeris, Job, User, DbForge, Lang) — non committati da questa sessione per non interferire con sessioni altrui.

### File List

- `laravel/Modules/Media/app/Http/Livewire/Card/Video/Clip.php` (deleted — già in HEAD via commit `29e8e9784`, non prodotto da questa sessione)
- `laravel/Modules/Media/app/Http/Livewire/_components.json` (updated to `[]` — già in HEAD via commit `29e8e9784`)
- `laravel/Modules/Media/docs/bmad/livewire-inventory.md` (updated — gitignored, non committato)
- `laravel/Modules/Media/docs/stories/0028-media-clip-not-widget.story.md` (questo file, updated)
- `laravel/Modules/Media/docs/wiki/log.md` (updated)

## Dev Notes

- Verifica di montaggio ripetuta indipendentemente in questa sessione (grep su `@livewire(`, `Livewire::component`, alias `card.video.clip`, rotte in `Modules/Media/routes/web.php` e `routes/api.php`, viste in `Modules/Media/resources/views`): esito negativo su tutti i canali. Dettaglio completo in `Modules/Media/docs/bmad/livewire-inventory.md`.
- `Clip::render()` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:42-53`) risolve la vista tramite `GetViewAction::execute('edit')`; non esiste nessuna directory `card/video/clip` sotto `Modules/Media/resources/views` né sotto i temi del repository. Se il componente venisse montato oggi, il render fallirebbe per vista mancante: ulteriore indizio che è codice orfano, non un componente FO attivo.
- Non rientra in modo pulito nella definizione stretta di "Cluster C" (pagina instradata o componente strutturale vivo) usata come riferimento nel modulo User: è più precisamente un componente senza alcun punto di montaggio verificabile ("orfano puro"). Ai fini di questa campagna il trattamento è identico: nessuna conversione a widget.
- ~~Una eventuale story di **pulizia** (rimozione del file `Clip.php` come dead code) è fuori scope per questa campagna...~~ **Superato il 21/09/2026**: la pulizia è stata comunque eseguita (AC 4-6 sopra), come follow-up operativo dell'inventario che già la raccomandava. Nessuna nuova story aperta: tracciata qui per non moltiplicare gli artefatti.

## Testing

Nessun test applicabile: la story non introduce, modifica o rimuove codice. La verifica è documentale (lettura integrale del file, grep repo-wide, controllo panel provider e rotte), riportata per esteso in `Modules/Media/docs/bmad/livewire-inventory.md`.

## Owned File / Module Scope

- Modulo owner: `Media`.
- File toccati da questa story: solo documentazione in `Modules/Media/docs/bmad/` e `Modules/Media/docs/stories/`.
- Nessun file applicativo (`app/**`) modificato **da questa story/commit**: la cancellazione di `Clip.php` e lo svuotamento di `_components.json` risultavano già in HEAD (commit `29e8e9784`, sessione concorrente) al momento della chiusura — vedi Dev Agent Record.


---

## Fonte: `docs/stories/0029-2-case-variant-dirs-guard.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 2 case variant dirs guard"
issues: []
discussions: []
id: story-162-case-variant-dirs-guard
slug: story-162-case-variant-dirs-guard
title: "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests"
description: "Due directory sorelle che differiscono solo per case producono classi omonime nello stesso namespace PSR-4: PHPStan ne analizza una sola e l'altra degrada in silenzio. Aggiungere il guard e consolidare Media/tests/Feature + feature."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, psr4, no-case-variations, media]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/wiki/rules/no-case-variations.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
---

# STORY-162 — Guard sulle directory case-variant e bonifica `Media/tests`

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16

## Story

As a **manutentore**,
I want **che due directory sorelle che differiscono solo per case facciano
fallire la build**,
so that **nessuna porzione di codice resti fuori dall'analisi statica senza
che nessuno lo sappia**.

## Perche' non e' una pulizia cosmetica

Su filesystem case-sensitive, `Factories/` e `factories/` sono due directory
reali distinte. Se entrambe contengono classi con lo stesso namespace PSR-4 e
lo stesso nome, autoloader e PHPStan ne risolvono **una sola**. L'altra non
viene mai analizzata.

Prova raccolta il 2026-08-06 in `Modules/Cms/database/`:

- `Factories/` e `factories/` con 8 classi omonime
- 6 coppie su 8 con contenuto **divergente**
- nella copia non analizzata sopravviveva `$faker->boolean(80)` — variabile
  non definita, errore fatale a runtime — con PHPStan a zero errori

Il caso Cms e' stato consolidato durante quella sessione. Ne resta uno:

```
laravel/Modules/Media/tests/Feature
laravel/Modules/Media/tests/feature
```

## Acceptance Criteria

### Parte 1 — il guard

- [ ] Esiste `bashscripts/tools/check-case-variant-dirs.sh`
- [ ] Cerca sotto `laravel/Modules` e `laravel/Themes` le directory sorelle
      (stesso genitore) i cui nomi coincidono a meno del case
- [ ] Esce con codice diverso da zero elencando **ogni** coppia trovata, con
      path completo di entrambe
- [ ] Esclude `vendor`, `node_modules`, `.git`
- [ ] Segue le convenzioni degli altri guard in `bashscripts/tools/`
      (`set -uo pipefail`, `cd` relativo a `BASH_SOURCE`, commento iniziale con
      motivazione e riferimento alla regola canonica)
- [ ] E' invocato dal workflow della Story 16.1

### Parte 2 — la bonifica

- [ ] `Modules/Media/tests/feature` e `Modules/Media/tests/Feature` sono
      consolidate in una sola directory
- [ ] Il consolidamento **confronta file per file prima di unire**: le coppie
      omonime possono essere divergenti, non si assume che una sia copia
      dell'altra
- [ ] `./vendor/bin/phpstan analyse` resta `[OK] No errors`
- [ ] Il numero di file analizzati **non cala oltre i file effettivamente
      rimossi**: il conteggio va annotato prima e dopo

## Il controllo che conta davvero

Il conteggio dei file analizzati e' l'unico segnale che distingue
"analisi pulita" da "analisi muta". Un calo inatteso dopo il consolidamento
significa che si e' rimosso codice ancora referenziato, non che si e' pulito.

```bash
cd laravel && ./vendor/bin/phpstan analyse 2>&1 | grep -E '[0-9]+/[0-9]+'
```

Riferimento: 8037 file al 2026-08-06.

## Direzione del consolidamento

PSR-4 e la convenzione Laravel per le directory dei test vogliono
`tests/Feature` (PascalCase). La directory da eliminare e' quindi la
lowercase — **dopo** aver verificato che ogni suo file sia gia' presente e
identico in `Feature/`, o averlo spostato se manca o diverge.

Nota: `Modules/Media/tests/feature/MediaBusinessLogicTest.php` e' stato
modificato il 2026-08-06 (sostituzione dei cast `(int)` con
`SafeIntCastAction::cast()`). Se `Feature/` contiene un omonimo, e' quasi
certo che sia la versione **vecchia**: il confronto va fatto sul contenuto,
non sulla data.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" --body-file 0029-2-case-variant-dirs-guard.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" -f body="vedi la story"
```


---

## Fonte: `docs/stories/0030-4-media-case-variant-consolidation.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 4 media case variant consolidation"
issues: []
discussions: []
id: story-164-media-case-variant-consolidation
slug: story-164-media-case-variant-consolidation
title: "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media"
description: "Tre coppie di directory case-variant in Media producono due test con lo stesso FQCN di cui uno solo viene eseguito, e due generatori di conversione duplicati. Consolidare confrontando il contenuto, non le date."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
blocks: [16.2]
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, psr4, no-case-variations, media, pest]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/stories/0029-2-case-variant-dirs-guard.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
---

# STORY-164 — Consolidamento delle coppie case-variant in Media

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16
Blocca: 16.2 (il guard non puo' entrare finche' Media e' rosso)

## Story

As a **sviluppatore che esegue la suite Media**,
I want **una sola directory per ogni nome**,
so that **il test che leggo sia quello che gira davvero**.

## Il danno, misurato

```bash
ls -la laravel/Modules/Media/tests/feature laravel/Modules/Media/tests/Feature
```

| Coppia | Contenuto | Esito |
|--------|-----------|-------|
| `tests/feature` + `tests/Feature` | `MediaBusinessLogicTest.php` — 16504 vs 16510 byte | **divergenti** |
| `tests/filament` + `tests/Filament` | `resources/` vs `Resources/` (a loro volta case-variant) | da ispezionare |
| `app/conversions` + `app/Conversions` | `imagegenerators`/`videogenerators` vs `ImageGenerators`; `PowerPoint.php`, `Webm.php` | **divergenti** |

## Perche' non basta cancellarne una

I due `MediaBusinessLogicTest.php` **non sono lo stesso test in due copie**:

| | `tests/feature/` | `tests/Feature/` |
|---|---|---|
| Framework asserzioni | `expect()` di Pest | `PHPUnit\Framework\Assert` |
| Cast dei valori | `SafeIntCastAction::cast()` | helper locale `mediaIntegerish()` |

Sono **due test diversi con lo stesso nome pienamente qualificato**
(`Modules\Media\Tests\Feature\MediaBusinessLogicTest`). PHPStan li analizza
entrambi e resta verde. L'autoloader ne carica uno solo: l'altro non e' mai
stato eseguito, quindi non c'e' alcuna garanzia che passi.

Scegliere per data e' l'errore da non fare. La copia in `tests/feature/` e'
piu' recente (2026-08-06 21:39) perche' e' stata modificata durante la
sessione di fix PHPStan — non perche' sia la versione buona.

## Acceptance Criteria

- [ ] Per ognuna delle tre coppie resta **una sola** directory, con nome
      PascalCase (`Feature`, `Filament`, `Conversions`) secondo PSR-4 e la
      convenzione Laravel
- [ ] Il contenuto conservato e' scelto **leggendo i due file**, non per data
      ne' per dimensione, e la scelta e' motivata in una riga nel commit
- [ ] Se i due test coprono casi diversi, i casi mancanti sono **portati** nel
      file conservato invece che persi
- [ ] Il test conservato **viene eseguito e passa**:
      `cd laravel && ./vendor/bin/pest --filter=MediaBusinessLogic`
- [ ] `./vendor/bin/phpstan analyse` resta a 0 errori
- [ ] Il conteggio dei file analizzati cala **esattamente** del numero di file
      rimossi, non di piu'
- [ ] `tests/filament/resources` + `tests/Filament/Resources` sono risolte
      anche al livello annidato

## Il controllo che conta

Il test conservato non e' mai stato eseguito nella sua variante non caricata.
Il criterio "PHPStan resta verde" **non e' sufficiente**: PHPStan era verde
anche prima, con entrambe le copie. L'unica prova che il consolidamento non ha
rotto niente e' eseguire Pest.

Vincolo di progetto sui test: mai `RefreshDatabase`, mai `migrate:fresh`,
isolamento con `DatabaseTransactions` sulle repliche MySQL `*_test`. Vedi
`docs/wiki/rules/data-sacred-no-destructive-db.md`.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" --body-file 0030-4-media-case-variant-consolidation.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" -f body="vedi la story"
```


---

## Fonte: `docs/stories/0031-spatie-medialibrary.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "16.5.spatie medialibrary.story"
issues: []
discussions: []
slug: spatie-medialibrary-install
epic: 5
story: 16.5
title: Install and integrate spatie/laravel-medialibrary
owner_module: Media
owner_theme: null
status: READY_FOR_DEV
priority: HIGH
created_at: 2026-09-06T00:00:00Z
---

# Story 16.5: Install and integrate spatie/laravel-medialibrary

## GitHub (tracciamento)

| Risorsa | URL | Stato |
|---------|-----|-------|
| Issue | https://github.com/laraxot/base_techplanner_fila5/issues/56 | OPEN |

## Context

**Problem**: Media modulo manca core dependency `spatie/laravel-medialibrary`.

**Symptoms**:
- No polymorphic media collections support
- No automatic image conversions (WebP, AVIF, thumbnails)
- No CDN integration built-in
- FFmpeg pipeline (pbmedia/laravel-ffmpeg) works standalone, but no unified media abstraction

**Why matters**: Media modulo should be the canonical media layer for Laraxot ecosystem. Without medialibrary, every consuming module reinvents collections/conversions/CDN handling independently.

## Deliverables

### 1. Add spatie/laravel-medialibrary to composer.json
- Package version: `^11.0` (current stable, Filament 5 compatible)
- Installation: `cd laravel && composer require spatie/laravel-medialibrary`
- Commit: "Add spatie/laravel-medialibrary as core Media dependency"

### 2. Create ServiceProvider integration
File: `laravel/Modules/Media/app/Providers/MediaServiceProvider.php`

Requirements:
- Publish medialibrary config: `php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="config"`
- Register Filament form component for media input (see below)
- Declare medialibrary database migration as publishable
- Document in module's ServiceProvider how consuming modules register media models

### 3. Create Filament media form component
File: `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php`

Usage in consuming modules:
```php
use Modules\Media\Filament\Forms\Components\MediaInput;

MediaInput::make('media')
    ->label('Upload Media')
    ->collection('default')
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'video/mp4'])
```

Requirements:
- Extend `XotBaseField` (for native Filament integration)
- Support single/multiple file collections
- Support file type restrictions
- Support lazy loading via `spatie/laravel-medialibrary` lazy collection

### 4. Update docs/RECOMMENDED_PACKAGES.md
File: `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md`

Content per package:

**spatie/laravel-medialibrary**
- What: Polymorphic media collections, automatic conversions, CDN abstraction
- Why for Media: Canonical abstraction for all media operations (images, videos, documents)
- Pros: +Conversions (WebP/AVIF), +Polymorphic support, +Lazy loading, +CDN agnostic
- Cons: −New dependency, −Database migration required
- Installation: `composer require spatie/laravel-medialibrary:^11.0`
- Example usage:
  ```php
  // In model
  use Spatie\MediaLibrary\HasMedia;
  use Spatie\MediaLibrary\InteractsWithMedia;

  class Product extends BaseModel implements HasMedia {
      use InteractsWithMedia;
  }

  // Register collection with conversions
  $product->registerMediaCollections();
  $product->registerMediaConversions();

  // Attach media
  $product->addMedia($file)->toMediaCollection('images');

  // Get conversions
  $product->getMedia('images')->first()->getUrl('thumb');
  ```

**pbmedia/laravel-ffmpeg** (already present)
- Keep as-is for FFmpeg operations
- Medialibrary + FFmpeg integration: Chain FFmpeg processing in medialibrary conversions

**intervention/image** (already present)
- Keep as-is for image manipulation
- Medialibrary uses intervention/image internally for thumbnails

## Acceptance Criteria

- [ ] `composer.json` requires `spatie/laravel-medialibrary:^11.0`
- [ ] ServiceProvider published and functional
- [ ] MediaInput Filament component exists + tested
- [ ] docs/RECOMMENDED_PACKAGES.md written with usage examples
- [ ] PHPStan L10: 0 new errors (verify with `vendor/bin/phpstan analyse Modules/Media --memory-limit=-1`)
- [ ] Pest: new MediaInput integration test passes
- [ ] coverage.md updated: "2026-09-06: Medialibrary integration verified"

## Related Files

- `laravel/Modules/Media/composer.json` — add dependency
- `laravel/Modules/Media/app/Providers/MediaServiceProvider.php` — wire integration
- `laravel/Modules/Media/app/Filament/Forms/Components/MediaInput.php` — new component
- `laravel/Modules/Media/docs/RECOMMENDED_PACKAGES.md` — usage guide
- `laravel/Modules/Media/docs/philosophy.md` — update Architecture section

## Notes

**Dependency dedup note**: Xot/composer.json already requires `spatie/laravel-medialibrary:^11.0` (dependency chain through Filament). Verify no version conflict after install.

**Database migration**: Run `php artisan migrate` to create medialibrary tables. Migration published via ServiceProvider.

## Blockers

None — straightforward integration, no architectural conflicts.

---

*Story created: 2026-09-06 via bmad create-story workflow*


---

## Fonte: `docs/stories/0032-git-lfs-backfill.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.3.git lfs backfill.story"
issues: []
discussions: []
id: '5.3'
epic: 5
story: '3'
title: 'Git LFS: backfill 11 missing image objects'
slug: git-lfs-backfill
status: backlog
scope: module:Media
epic_title: 5 — Code Quality & Infrastructure
---

---
# 5.3: Git LFS: backfill 11 missing image objects

**Story ID:** 5.3
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** git-lfs-backfill
**Status:** backlog

## Story

As the DevOps owner accountable for image assets not 404ing in PDF exports and the admin UI,
I want every tracked image object audited and, where broken, repaired back to real committed binary content,
so that NFR-OP-002's underlying integrity goal — no missing/unrecoverable image objects — is met using the project's current, actually-enforced no-Git-LFS mechanism instead of a contradicted, no-longer-applicable LFS backfill.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. All image binaries implicated by NFR-OP-002's "11 total tracked" image objects are located and audited: each is confirmed to be real git blob content, not LFS pointer text and not a hybrid pointer+payload blob. [Source: prd.md#NFR-OP-002 — "Backfill: recover/re-upload 4 missing image objects (11 total tracked)"; Source: docs/wiki/rules/no-git-lfs.md — "Blob ibrido: puntatore e contenuto nello stesso file... Non e' ne' un puntatore valido ne' un [valid file]"]
2. Any image found to be a pure LFS pointer (first committed line matching `version https://git-lfs.github.com/spec/v1`) or a hybrid pointer+payload blob is repaired by replacing it with the real binary content — recovered from `.git/lfs/objects/` cache, a historical commit with real content, or re-upload from the original source — and recommitted as a normal git blob. [Source: docs/wiki/rules/no-git-lfs.md — "In un conflitto tra un lato puntatore LFS e un lato con contenuto reale: tenere sempre il contenuto reale, mai il puntatore"; "La riparazione e' riscrivere il file col solo payload e committarlo"]
3. After repair, `bash bashscripts/tools/check-no-git-lfs.sh` exits `0` for the whole monorepo, confirming zero committed LFS pointer text, zero active `filter=lfs` directives, and zero local LFS config/hooks remain anywhere the check scans. [Source: bashscripts/tools/check-no-git-lfs.sh — "Uscita: 0 pulito, 1 tracce di lfs trovate."]
4. A written audit report enumerates each tracked image object named or implied by NFR-OP-002, its repair status (already-clean / repaired / not-found-needs-re-upload), and the recovery method used. [Inference — "backfill" implies an accounted-for list of the specific objects touched, not just a pass/fail signal]
5. No `.gitattributes` file anywhere in the monorepo gains a `filter=lfs`, `diff=lfs`, or `merge=lfs` directive as part of this repair — every affected image remains (or becomes) a normal `binary !filter` git blob per the project's current no-LFS policy. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto... Vietato: aggiungere filter=lfs diff=lfs merge=lfs in un qualsiasi .gitattributes"]

## Tasks / Subtasks

- [ ] Enumerate the tracked image objects referenced by NFR-OP-002 (search Media module and other module image paths for pointer-signature or unexpectedly small/large binaries) (AC: #1, #4)
- [ ] For each candidate, inspect the first committed line for the LFS pointer signature, and check for the hybrid pointer+payload pattern (committed size = payload + pointer header) described in `no-git-lfs.md` (AC: #1)
- [ ] Repair each broken file found: source real content from `.git/lfs/objects/<oid[0:2]>/<oid[2:2]>/<oid>`, a historical commit with real content, or re-upload; recommit as a plain blob (AC: #2)
- [ ] Run `bash bashscripts/tools/check-no-git-lfs.sh` and confirm exit code `0` (AC: #3)
- [ ] Write the audit report listing every object, its status, and its recovery method (AC: #4)
- [ ] Confirm `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns nothing new introduced by this story (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST — Git LFS Validation / Backfill: recover/re-upload 4 missing image objects (11 total tracked) / CI gate: `git lfs ls-files` verifies all pointers have remote objects / Quota: 2TB LFS quota (current 1TB insufficient for 5-year growth) / Recovery: document LFS restore procedure; test quarterly." [Source: prd.md#NFR-OP-002]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002" — "Decision: ...Add... CI validation for Git LFS pointers..." [Source: architecture.md#adr-010]
- **CONFLICT CALLOUT (read before implementing):** `NFR-OP-002` and `ADR-010` describe an active Git-LFS-based strategy — tracking images in LFS, backfilling missing LFS objects, and gating CI on `git lfs ls-files`. The project's current, dated-later, actually-enforced policy is the **opposite**: "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi." Rationale recorded in the same doc: "Gli asset del progetto sono piccoli (~10 MB totali): LFS non porta beneficio," and LFS "ha prodotto ripetutamente pointer orfani" causing broken images/SVGs and rejected pushes (`GH008: unknown Git LFS objects`) in the multi-org (`laraxot`/`provtv`) workflow. [Source: docs/wiki/rules/no-git-lfs.md] This story satisfies NFR-OP-002's underlying business intent — no missing/broken image objects — via the currently-enforced mechanism (real git blobs, `binary !filter`), not by re-introducing Git LFS. Treat `no-git-lfs.md` as authoritative over `NFR-OP-002`'s literal LFS-specific wording for *how* integrity is achieved; NFR-OP-002 still governs *what* must be true (no missing image objects).
- **PRD figure precision note:** the PRD's own NFR-OP-002 text says "recover/re-upload **4** missing image objects (**11** total tracked)" — the epics.md story title's "backfill 11 missing image objects" overstates the missing count; only 4 of the 11 tracked objects are stated as missing. AC #1 and #4 therefore scope the *audit* to all 11 tracked objects but expect repair action on however many are actually found broken (up to 4 per the PRD figure, though the live count may differ by the time this story runs). [Source: prd.md#NFR-OP-002 — "recover/re-upload 4 missing image objects (11 total tracked)"]
- **Recovery mechanics (verbatim):** "Se entrambi i lati sono puntatori, recuperare dall'oggetto in cache locale: `oid=$(sed -n 's|^oid sha256:||p' path/to/file.svg | head -1); cp \".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid\" path/to/file.svg`." Hybrid-blob detection: "il blob committato pesa esattamente il payload piu' l'intestazione (2861 contro 2732 byte)... La riparazione e' riscrivere il file col solo payload." [Source: docs/wiki/rules/no-git-lfs.md]
- **Verification tool already exists:** `bashscripts/tools/check-no-git-lfs.sh` — "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." This story does not need to write a new checker; it repairs data and confirms the existing one still passes. [Source: bashscripts/tools/check-no-git-lfs.sh]
- [Inference] The exact filenames/paths of the 11 tracked image objects are not named in any source document (PRD, architecture, or Media module docs — a targeted search of `laravel/Modules/Media/docs/module.md` found no enumeration). Task #1 (enumeration) is therefore a discovery step, not a lookup, and the Owned File/Module Scope below cannot name the specific image paths in advance.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** this is a one-time data-repair/audit operation, not application logic — verification is via the existing shell checker (`check-no-git-lfs.sh`) plus manual/scripted content inspection (pointer-signature grep, byte-size hybrid check), not new Pest unit tests. A lightweight regression assertion (shell or Pest) confirming zero pointer-signature matches remain is reasonable to leave behind, but is not the primary verification mechanism.
- **Fixtures:** none beyond the repository's own git history and the `.git/lfs/objects/` cache (if not yet purged) as a recovery source.
- **Scenarios to prove each AC:**
  - AC #1: run a pointer-signature grep (`git grep -l "version https://git-lfs.github.com/spec" HEAD`) across all module/theme image paths; confirm the enumerated 11 objects are all accounted for as clean or flagged.
  - AC #2: for each repaired file, confirm its post-repair `sha256sum` matches a known-good source (cache object OID, or a historical commit's real-content blob).
  - AC #3: run `bash bashscripts/tools/check-no-git-lfs.sh`; confirm exit code `0` and "OK: nessuna traccia di git-lfs nel progetto." output.
  - AC #4: confirm the audit report lists all 11 objects with a status and recovery method for each.
  - AC #5: `git grep -n "filter=lfs" -- '*.gitattributes' | grep -v ':[0-9]*:#'` returns empty (only the prototype's forbidding comment line may mention the string, and that's excluded by the grep).
- **Edge cases:** an image whose real content cannot be recovered from any source (LFS cache already purged, no clean historical commit, original source unavailable) — must be flagged "not-found-needs-re-upload" in the report rather than silently left broken; an image clean in the current working tree but still broken in an older reachable commit/tag (repair should not stop at HEAD if other refs matter); a file that is byte-identical to a pointer's expected hybrid size by coincidence but is actually a legitimately small real image (avoid false-positive "repair" of a genuinely clean file).

## Dependency Maps

- Blocked by: none.
- Blocks: none hard — story 5.4 (LFS validation in CI) adds a CI gate that is more meaningful once this story's repair work has landed, but 5.4's gate itself does not require 5.3 to be complete first (the gate would simply also catch any objects 5.3 has not yet fixed).
- External: `.git/lfs/objects/` local cache (if still present on the machine that performs the repair) and/or access to the original image sources for any object that cannot be recovered from git history.

## Owned File/Module Scope

- `laravel/Modules/Media/docs/git-lfs-image-backfill-audit.md` — new audit report file
- The specific image binary files found broken (paths to be determined by the Task #1 enumeration — cannot be named in advance since no source document lists the 11 tracked objects by path) — content-only repairs (recommit real binary), no filename/location changes. [Inference — exact file list is a discovery output, not a pre-known scope]
- Explicitly excluded: any `.gitattributes` file (this story repairs content, not tracking rules — see AC #5), `.github/workflows/**` (owned by 5.4), `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).

## Learnings from Previous Stories

(none — no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


---

## Fonte: `docs/stories/0033-lfs-ci-validation.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "5.4.lfs ci validation.story"
issues: []
discussions: []
id: '5.4'
epic: 5
story: '4'
title: LFS validation in CI
slug: lfs-ci-validation
status: backlog
scope: module:Media
epic_title: 5 — Code Quality & Infrastructure
---

---
# 5.4: LFS validation in CI

**Story ID:** 5.4
**Epic:** 5 — Code Quality & Infrastructure
**Slug:** lfs-ci-validation
**Status:** backlog

## Story

As the tech lead accountable for the project's no-Git-LFS policy actually holding on `dev`,
I want a dedicated CI job that runs the existing `check-no-git-lfs.sh` verification on every push and pull request,
so that a reintroduced LFS pointer, hybrid blob, or `filter=lfs` directive is caught and blocked before merge instead of relying on manual review.

## Acceptance Criteria

<!-- LOCKED. External dev tools must not edit Acceptance Criteria. -->

1. A new workflow file `.github/workflows/no-git-lfs.yml` runs `bash bashscripts/tools/check-no-git-lfs.sh` on every push and pull request targeting `dev`. [Source: bashscripts/tools/check-no-git-lfs.sh — existing, working checker; Source: docs/wiki/rules/no-git-lfs.md — describes this check as the project's LFS-absence verification mechanism]
2. The workflow job fails (the GitHub Actions job goes red, no trailing `|| true`) when the script detects any of its four violation classes: an active `filter=lfs`/`diff=lfs`/`merge=lfs` directive in any `.gitattributes`, a committed file starting with the LFS pointer signature, a local `filter.lfs.*` git config section, or an LFS-related git hook. [Source: bashscripts/tools/check-no-git-lfs.sh]
3. This story does not modify `.github/workflows/ci.yml` or `.github/workflows/quality.yml` — it creates only the new, separate `no-git-lfs.yml` file. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md — Owned Scope: "SHARED boundary with 5.4: 5.6 owns `ci.yml`; 5.4 owns a new, separate `.github/workflows/no-git-lfs.yml` file"]
4. The required-status-check name for this new job (e.g. `no-git-lfs`) is documented in this story's Dev Notes handoff for whoever configures branch protection on `dev`. [Inference — same pattern as 5.6 AC #3, since a CI job only blocks merge once branch protection names it as required]
5. The workflow itself never installs, configures, or invokes Git LFS (no `git lfs install`, no `actions/checkout` with `lfs: true`) — it only validates LFS's continued absence. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto"]

## Tasks / Subtasks

- [ ] Create `.github/workflows/no-git-lfs.yml` with a checkout step and a run step invoking `bash bashscripts/tools/check-no-git-lfs.sh`, triggered on `push` and `pull_request` to `dev` (AC: #1)
- [ ] Confirm the run step has no trailing `|| true` so the script's exit code propagates to the job result (AC: #2)
- [ ] Confirm no lines in `.github/workflows/ci.yml` or `.github/workflows/quality.yml` are touched by this story's diff (AC: #3)
- [ ] Document the required-status-check name (`no-git-lfs`) in this story's Dev Notes handoff (AC: #4)
- [ ] Review the new workflow YAML and confirm it contains no `git lfs install` step and no `lfs: true` checkout option (AC: #5)

## Dev Notes

<!-- LOCKED. External dev tools must not edit Dev Notes. -->

- **Sourced requirement (verbatim):** "NFR-OP-002: MUST — Git LFS Validation ... CI gate: `git lfs ls-files` verifies all pointers have remote objects." [Source: prd.md#NFR-OP-002]
- **CONFLICT CALLOUT (read before implementing) — same conflict already flagged in story 5.3:** the PRD's literal CI-gate wording (`git lfs ls-files`) presumes Git LFS is actively used and its CLI is installed in the CI runner. The project's current, actually-enforced policy is the opposite: Git LFS is forbidden monorepo-wide. [Source: docs/wiki/rules/no-git-lfs.md — "Git LFS non si usa in questo progetto... vale per il repo root, per `bashscripts/` e per ogni path di moduli e temi."] Running `git lfs ls-files` in CI would require installing the LFS CLI, which itself would contradict the no-LFS policy and risk reintroducing the "pointer orfani" failure mode the policy exists to prevent. This story therefore implements NFR-OP-002's CI-gate *intent* — catch broken/missing LFS-related artifacts before merge — using the project's actual enforcement mechanism (`check-no-git-lfs.sh`), not the PRD's literal `git lfs ls-files` command.
- **Existing script being wired in (verbatim description):** "Verifica che git-lfs non sia in uso in QUESTO progetto... Uscita: 0 pulito, 1 tracce di lfs trovate." Four checks: no active `filter=lfs` in any `.gitattributes` (excluding rule-doc comment lines), no committed file whose first line is the LFS pointer signature `version https://git-lfs.github.com/spec/v1`, no local `filter.lfs.*` git config section in any nested repo, no LFS-related hooks (`pre-push`, `post-checkout`, `post-commit`, `post-merge`) installed. [Source: bashscripts/tools/check-no-git-lfs.sh]
- **Wiki doc's CI claim was aspirational, not real, prior to this story:** `docs/wiki/rules/no-git-lfs.md` describes this verification as something that also runs in CI, implying a workflow of this kind should exist. A repo-wide glob of `.github/workflows/*.yml` (28 files) prior to this story confirmed no `no-git-lfs.yml` file existed — the doc's description was ahead of the actual repository state. This story is what makes the doc's own description true. [Source: docs/wiki/rules/no-git-lfs.md; Inference from absence confirmed via a full `.github/workflows/*.yml` glob]
- **ADR grounding:** "ADR-010 | Deploy EU-Only with Health Checks, Backups, and LFS Validation | Accepted | NFR-REL-001, NFR-SEC-004, NFR-OP-002" — "Decision: ...Add... CI validation for Git LFS pointers..." — same ADR cited by story 5.3; this story is the CI-side half of that decision, 5.3 is the data-repair half. [Source: architecture.md#adr-010]
- **Shared-boundary confirmation:** story 5.6 (`ci.yml`) has already reserved `no-git-lfs.yml` as a distinct file this story owns, avoiding a merge conflict between the two CI-facing stories. [Source: laravel/Modules/Xot/docs/stories/5.6.ci-quality-gates.story.md]
- [Inference] This story does not need to install the Git LFS CLI on the CI runner, since `check-no-git-lfs.sh` only inspects committed file content, `.gitattributes`, local git config, and hooks — none of which require the `git-lfs` binary to be present.

## Testing

<!-- LOCKED. External dev tools must not edit Testing. -->

- **Test type:** CI workflow verification — this is a YAML/workflow change, not application code; verification is via observed GitHub Actions run outcomes, consistent with how 5.6 verifies its own workflow edits.
- **Fixtures:** none new — the script under test already exists and is exercised directly.
- **Scenarios to prove each AC:**
  - AC #1: push a branch that only adds `.github/workflows/no-git-lfs.yml`; confirm the job runs automatically on that push and on a subsequent pull request.
  - AC #2: on a throwaway scratch branch, commit a file whose first line is the literal LFS pointer signature text in a path outside any real module (e.g. a temp fixture file removed before merge); confirm the job fails; remove it and confirm the job passes.
  - AC #3: `git diff --stat` against `dev` for the story's branch shows only `.github/workflows/no-git-lfs.yml` added — `ci.yml` and `quality.yml` are byte-identical to before.
  - AC #4: confirm the Dev Notes/handoff text naming `no-git-lfs` as the required check is present and legible for whoever configures branch protection.
  - AC #5: manual review of the new YAML confirms no `git lfs install` or `lfs: true` checkout option appears anywhere in the file.
- **Edge cases:** a legitimate documentation file (like `no-git-lfs.md` itself) that mentions `filter=lfs` in prose as a *forbidden example* rather than an active directive — the underlying script already excludes rule-doc comment lines from its `.gitattributes` check, so this workflow should not need extra handling, but the dev agent should confirm that exclusion still holds when run inside the CI runner's checkout (not just locally); a fork-based pull request where checkout behavior or permissions differ from a same-repo push; the workflow running against a fresh, shallow CI clone rather than a full local working tree with `.git/lfs/objects/` cache — the script's checks (pointer signature, `.gitattributes`, git config, hooks) are all content/config checks that work identically on a shallow clone, so this should not be a blocker, but is worth a first-run sanity check.

## Dependency Maps

- Blocked by: none — `check-no-git-lfs.sh` already exists and works standalone; this story only wires it into a new CI workflow.
- Blocks: none within Epic 5.
- Complements (non-blocking): story 5.3 (image-asset integrity audit and repair) — this gate benefits from 5.3 landing first, since the repository will already be clean by the time the gate is enforced, but this story does not strictly require 5.3 to land first; if violations still exist when this gate is added, the job will simply fail until 5.3's repairs land.
- External: GitHub Actions (existing), repository branch-protection settings (may require GitHub admin access outside the dev agent's tooling, same caveat as 5.6 AC #3).

## Owned File/Module Scope

- `.github/workflows/no-git-lfs.yml` — new file only.
- No edits to `bashscripts/tools/check-no-git-lfs.sh` (pre-existing, read-only for this story).
- Explicitly excluded: `.github/workflows/ci.yml` and `.github/workflows/quality.yml` (owned by 5.6, out of scope per the SHARED-boundary note), any `laravel/Modules/**` application code, any `.gitattributes` file.

## Learnings from Previous Stories

(none — no completed (status: done) sibling stories exist yet in this project)

## Dev Agent Record

_(empty — to be completed by the external dev tool)_


---

## Fonte: `docs/stories/0034-deprecated-gettableactions-migration.story.md`

---
status: active
title: "7.1.deprecated gettableactions migration.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "7.1.deprecated gettableactions migration.story"
issues: []
discussions: []
---

# Story 7.1: Migrate Deprecated getTableActions() → table() — Media Module

**Status**: awaiting-analysis  
**Module**: Media  
**Pattern**: Filament v4→v5 API migration  
**Errors known**: 2 (getTableActions() deprecated)  
**Effort**: small  
**Owned by**: TBD

## Problem

Filament v5 deprecated `getTableActions()` method. Replaced with new `table()` pattern or schema-based approach.

**Known occurrences**: 2 in Media module (exact files TBD)

## Workflow

1. **Locate all occurrences**:
   ```bash
   grep -rn "getTableActions" Modules/Media --include="*.php"
   ```

2. **For each occurrence**:
   - Read context (which class, what it returns)
   - Understand what the old API did
   - Convert to v5 equivalent (likely schema-based)
   - Verify type hints

3. **Filament v5 reference**:
   - Check Filament 5 docs for table actions pattern
   - May need to move logic from getTableActions → table() method
   - Or use new `->actions([...])` API

4. **Fix**:
   - Replace deprecated calls
   - Update imports if needed
   - Ensure compatibility

5. **Verify**:
   ```bash
   phpstan analyse Modules/Media --no-progress
   pest Modules/Media/tests -c Modules/Media/phpunit.xml --no-coverage
   ```

6. **Git sync**

## Success Criteria

- PHPStan: 0 errors (post-Cms unblock)
- No getTableActions() references remain
- Pest: all pass
- Git: clean

## Notes

- Filament migration is ongoing in repo (seen in Employee module)
- Pattern may be similar across modules
- Consider extracting common pattern for reuse


---

## Fonte: `docs/stories/0035-continuation.story.md`

---
status: active
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-media-module
title: "Media Module — Table Audit and $model Property"
type: continuation
scope: module:Media
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
---
# Media Module — Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()` — verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


---

## Fonte: `docs/stories/0038-docs-index-audit.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "docs index audit.story"
issues: []
discussions: []
id: story-docs-index-audit
slug: docs-index-audit
title: "Audit indice documentazione Modules/Media/docs"
description: "Audit e riscrittura di docs/index.md per coprire i 479 file .md del modulo, raggruppati per argomento, senza rinominare o cancellare nulla; duplicati e cartelle storiche raccolti in 'Storico / da consolidare'."
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created_at: '2026-09-03'
updated_at: '2026-09-03'
tags: [bmad, story, docs, index, media]
---

# Audit indice documentazione Modules/Media/docs

- Contesto: `docs/index.md`, `docs/00-index.md` e `docs/README.md` erano disallineati e linkavano file inesistenti; 479 file `.md` totali (256 in radice) mai indicizzati per intero.
- Fatto: riscritto `docs/index.md` con sezioni per argomento (panoramica, media/ffmpeg, storage, Filament, migrazioni, qualita/PHPStan, conflitti Git, prodotto/roadmap, regole), indice completo delle sottocartelle (`actions/`, `roadmap/`, `wiki/`, ecc.) e sezione "Storico / da consolidare" per `archive/`, `legacy/`, `raw/`, `root-md-files/`, `_integration/` e i cluster di duplicati (maiuscole/underscore/suffisso `-1`).
- Nessun file esistente rinominato, spostato o cancellato.
- Verifica: script di confronto tra link generati e lista completa `find docs -name "*.md"` conferma copertura 100% (479/479).
- Follow-up proposto (non eseguito qui): story di consolidamento dedicata per i ~80 cluster di duplicati/cartelle storiche elencati nell'indice.


---

## Fonte: `docs/stories/0039-media-docs-conflict-marker-cleanup.story.md`

---
status: active
title: "media docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "media docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
---

# Story: Media — pulizia marker di conflitto residui in docs/

## Status
Done.

## Contesto
Task ricorrente su 3 repo indipendenti nello stesso monorepo (Activity, Media,
Lang): verificare `docs/` per marker di merge Git irrisolti e verificare la
coerenza dell'indice. Causa radice gia' diagnosticata per l'intera fleet in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md` (repo
principale): il daemon locale di auto-commit ("Marco Xot", msg ".") a volte
fa merge con un remote divergente e committa marker non risolti.

## Trovato
47 file sotto `docs/` con marker `<<<<<<< HEAD` / `=======` / `>>>>>>> `
committati (struttura piatta, un blocco per conflitto, nessun annidamento —
verificato con conteggio bilanciato `<<<`/`===`/`>>>` per file).

## Azione
Classificazione automatica per blocco (head/dev vuoto o sottoinsieme →
risoluzione automatica; contenuto divergente → giudizio manuale):
- 34 blocchi risolti automaticamente (un lato vuoto o sottoinsieme dell'altro).
- 13 blocchi divergenti risolti a mano, criteri principali: tenuto il lato
  con informazione reale quando l'altro era stub/generico; unite le sezioni
  quando entrambe portavano contenuto nuovo (es. `00-index.md`: sia "Ultimo
  Aggiornamento" sia "Dependency Intelligence"); preferita la denominazione
  generica "laraxot" ai nomi di progetti ospiti (FixCity, SaluteOra)
  hardcoded — Media e' un modulo condiviso fra piu' progetti (`git remote
  -v`: remote `laraxot` e `provtv`); normalizzati alcuni link a target
  minuscoli coerenti con le altre occorrenze nello stesso file, verificando
  via `find` l'esistenza reale del file target prima di scegliere.

`docs/README.md`, `docs/index.md`, `docs/purpose.md` verificati coerenti ed
esistenti, nessuna modifica necessaria oltre alla risoluzione del conflitto
in README.md/index.md stessi.

## Verifica
```bash
cd laravel/Modules/Media
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `61140006a7697a142cfa7f92834553ca544dfda3`.


---

## Fonte: `docs/stories/0040-media-docs-conflict-marker-cleanup-22.story.md`

---
status: active
title: "media docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "media docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
---

# Story: Media — pulizia marker di conflitto residui in docs/

## Status
Done.

## Contesto
Task ricorrente su 3 repo indipendenti nello stesso monorepo (Activity, Media,
Lang): verificare `docs/` per marker di merge Git irrisolti e verificare la
coerenza dell'indice. Causa radice gia' diagnosticata per l'intera fleet in
`docs/stories/5.122-gitmodules-sync-2026-09-15-safe-subset.story.md` (repo
principale): il daemon locale di auto-commit ("Marco Xot", msg ".") a volte
fa merge con un remote divergente e committa marker non risolti.

## Trovato
47 file sotto `docs/` con marker `<<<<<<< HEAD` / `=======` / `>>>>>>> `
committati (struttura piatta, un blocco per conflitto, nessun annidamento —
verificato con conteggio bilanciato `<<<`/`===`/`>>>` per file).

## Azione
Classificazione automatica per blocco (head/dev vuoto o sottoinsieme →
risoluzione automatica; contenuto divergente → giudizio manuale):
- 34 blocchi risolti automaticamente (un lato vuoto o sottoinsieme dell'altro).
- 13 blocchi divergenti risolti a mano, criteri principali: tenuto il lato
  con informazione reale quando l'altro era stub/generico; unite le sezioni
  quando entrambe portavano contenuto nuovo (es. `00-INDEX.md`: sia "Ultimo
  Aggiornamento" sia "Dependency Intelligence"); preferita la denominazione
  generica "laraxot" ai nomi di progetti ospiti (FixCity, SaluteOra)
  hardcoded — Media e' un modulo condiviso fra piu' progetti (`git remote
  -v`: remote `laraxot` e `provtv`); normalizzati alcuni link a target
  minuscoli coerenti con le altre occorrenze nello stesso file, verificando
  via `find` l'esistenza reale del file target prima di scegliere.

`docs/README.md`, `docs/index.md`, `docs/purpose.md` verificati coerenti ed
esistenti, nessuna modifica necessaria oltre alla risoluzione del conflitto
in README.md/index.md stessi.

## Verifica
```bash
cd laravel/Modules/Media
grep -rl '^<<<<<<< \|^=======$\|^>>>>>>> ' docs/ --include='*.md'
# atteso: nessun output (verificato, exit 1)
```

Commit: `61140006a7697a142cfa7f92834553ca544dfda3`.


---

## Fonte: `docs/stories/0042-media-mixed-type-reduction.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media mixed type reduction.story"
issues: []
discussions: []
id: story-media-mixed-type-reduction
slug: media-mixed-type-reduction
title: "Riduzione uso di mixed nel modulo Media"
description: "Sostituzione best-effort di mixed con tipi concreti dove il tipo reale e' desumibile dal codice, senza toccare i file gia' modificati da un'altra sessione concorrente sullo stesso modulo."
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, phpstan, mixed, type-safety, media]
---

# Riduzione uso di mixed nel modulo Media

## Contesto

Convenzione di progetto: "cerchiamo di non usare mixed, quando lo troviamo
cerchiamo di sostituirlo con qualcosa di adeguato" — best effort, non 100%
coverage. Il modulo Media aveva 51 file con `mixed` (nativo o solo docblock).

Prima di iniziare, `git status --short` su `Modules/Media` ha mostrato 124
file gia' modificati e non committati da un'altra sessione concorrente (vedi
memoria `multi-agent-same-repo-race`), inclusi alcuni file con `mixed` — in
un caso (`GetAttachmentsSchemaAction.php`) con esattamente lo stesso tipo di
fix che questa story si proponeva di fare. Per non rischiare di sovrascrivere
lavoro altrui, lo scope si e' ristretto ai 30 file con `mixed` che **non**
risultavano gia' sporchi.

## Fatto

- Confrontato l'elenco `grep -rlE '\bmixed\b' Modules/Media --include="*.php"`
  (51 file) con `git status --short` (124 file) via `comm`: isolati 30 file
  sicuri da editare.
- Letti tutti i 30 file per distinguere shape realmente stabili (fix) da
  payload genuinamente eterogenei o parametri intenzionalmente polimorfici
  (skip motivato).
- Applicati 3 fix in 2 file di alto valore (shape completamente desumibile
  dal corpo del metodo, poche righe sotto la firma):
  - `app/Actions/Subtitle/ParseSubtitleXmlAction.php` — array-shape esplicita
    con le 6 chiavi tipizzate al posto di un union `float|int|string|mixed`
    ridondante (il `mixed` finale rendeva inutile l'intero union).
  - `app/Actions/Diagnostic/S3/RunS3SaveTestAction.php` — array-shape
    annidata, verificando a monte che `GetCloudFrontSignedUrlAction::execute()`
    e `FilesystemAdapter::temporaryUrl()` restituiscano `string`.
  - `app/Filament/Resources/MediaResource/Pages/ConvertMedia.php` —
    `array<string, \Filament\Schemas\Components\Component>`, riallineato al
    contratto reale usato da `XotBaseResource::getInfolistSchema()`.
- Lasciate `mixed` (documentate in dettaglio in `docs/coverage.md`, sezione
  2026-09-04) le ~28 occorrenze restanti nei 30 file: payload diagnostici
  AWS/S3 con shape diversa per branch successo/eccezione (15+ Actions),
  parametri di resolver FFmpeg intenzionalmente polimorfici (validano un
  valore arbitrario prima di restringerlo), dati form Filament, dati da
  `Model::toArray()` generico, convenzione standard delle Eloquent Factory,
  helper di test via reflection.
- Nessun file gia' modificato da altre sessioni (Models, Actions Video/Image,
  Filament Resources principali) e' stato toccato.

## Verifica

- PHPStan: `./vendor/bin/phpstan analyse Modules/Media --no-progress
  --error-format=table` → `[OK] No errors` prima e dopo i 3 edit (nessuna
  regressione).
- PHPMD: crash noto su tutto il modulo (`visitAnonymousClass`); scoped sui 3
  file toccati → pulito su 2, 3 warning di stile pre-esistenti (variabili non
  camelCase) su `ParseSubtitleXmlAction.php`, non legati al diff.
- Pest: `./vendor/bin/pest Modules/Media/tests -c Modules/Media/phpunit.xml
  --no-coverage` lanciato con timeout 180s: nessun output, terminato per
  timeout senza risultati. Non ritentato; dettagli in `docs/coverage.md`.

## Collisione rilevata

`Modules/Media` aveva gia' 124 file non committati da un'altra sessione al
momento di iniziare questo task, in parte sulla stessa campagna mixed/PHPStan.
Non toccati per evitare sovrascritture; segnalazione lasciata al coordinatore
(fuori scope diretto modificare `docs/chat/` per istruzione esplicita del
task).


---

## Fonte: `docs/stories/0043-media-phpstan-swarm-15-pest-uses-group.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media phpstan swarm 2026 09 15 pest uses group.story"
issues: []
discussions: []
id: story-media-phpstan-swarm-2026-09-15-pest-uses-group
slug: media-phpstan-swarm-2026-09-15-pest-uses-group
title: "Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest"
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-15'
updated_at: '2026-09-15'
tags: [bmad, story, phpstan, pest, media, phpstan-swarm]
related:
  - ./media-quality-gate-2026-09-04.story.md
---

# Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest

## Fase BMAD: Build

## Contesto

Sono uno tra 10 subagent lanciati in parallelo per sistemare i 775 errori
trovati dalla run `php -d memory_limit=-1 ./vendor/bin/phpstan analyse
Modules --no-progress` del 2026-09-15 ~17:57. Scope esclusivo assegnato dal
coordinatore: `Modules/Media`, 68 errori in 34 file, tutti in
`tests/Unit/**`. Report sorgente:
`phpstan-swarm/Media.txt` (scratchpad della sessione).

## Diagnosi

Tutti i 68 errori sono UNA SOLA causa ripetuta 34 volte (33 file con lo
stesso pattern + 1 variante in `MediaTest.php`):

```
[method.nonObject] Cannot call method group() on null.
[function.void] Result of function uses (void) is used.
```

sulla riga `uses(TestCase::class)->group('no-media-db');` (o
`describe(...)->group(...)` in `MediaTest.php`).

Root cause verificata leggendo `vendor/pestphp/pest/src/Functions.php`:
`uses()` e `describe()` sono dichiarate dentro `if (! function_exists(...))`
con return type reale (`UsesCall`, `DescribeCall`), quindi la catena
`->group()` e' legittima a runtime. PHPStan pero' non vede questa
dichiarazione condizionale senza l'estensione dedicata — e in
`laravel/phpstan.neon` (SACRO, non toccato) le righe:

```
# - ./vendor/pestphp/pest-plugin-phpstan/extension.neon
# - ./vendor/pestphp/pest/extension.neon
```

sono commentate. Senza quell'extension PHPStan tratta `uses()`/`describe()`
come funzione sconosciuta → `void`, da cui i due errori. **Falso positivo
noto delle API interne Pest**, esattamente il caso previsto dalla standing
order (punto 4) per l'uso di `@phpstan-ignore` inline.

Non e' un problema specifico di Media: lo stesso pattern esiste
verosimilmente in tutti i moduli con test Pest (altri subagent del fleet
avranno lo stesso identico fix da fare nel loro scope).

## Fix applicato

Convenzione seguita (gia' in uso in `Modules/UI/tests/Unit/Models/
ThemeModelTest.php`): commento `/** @phpstan-ignore-next-line
<identifier...> (motivo) */` sulla riga precedente a quella con l'errore,
con gli identifier esatti riportati da PHPStan e una motivazione inline.

- 33 file: una riga di commento sopra `uses(TestCase::class)->group(...)`
  con `method.nonObject, function.void`.
- `tests/Unit/Models/MediaTest.php`: la catena e' `describe(...)->group(...)`
  spezzata su 322 righe (apertura riga 24, chiusura riga 345), quindi due
  commenti separati — uno sopra `describe(` (`function.void`) e uno sopra
  `})->group('media-db');` (`method.nonObject`) — perche' l'ignore-next-line
  copre solo la riga immediatamente seguente.

Nessun file aveva marker di conflitto (`<<<<<<<`/`=======`/`>>>>>>>`), tutti
liberi da lock, tutti passano `php -l`. Verificato prima di ogni edit che la
riga corrispondesse esattamente al testo del report (nessun file gia'
risolto da altri agenti nel frattempo).

Totale: **68/68 errori fixati**, 34 file toccati, +35 righe (solo
inserimenti di commenti, zero righe di codice logico toccate).

## Blocker per la verifica gate (non causato da me, non nel mio scope)

**Impossibile eseguire una verifica end-to-end con
`vendor/bin/phpstan analyse` o `vendor/bin/pest` in questo momento**, per
QUALSIASI path (anche uno scratch file fuori da `Modules/`): il processo PHP
va in fatal error prima ancora di iniziare l'analisi:

```
PHP Fatal error:  Cannot override final method
Modules\Xot\Filament\Resources\Pages\XotBaseListRecords::getTableColumns()
in Modules/Ptv/app/Filament/Resources/CategoriaProproResource/Pages/
BaseListCategoriaPropros.php on line 28
```

Causa: `Modules/Xot/app/Filament/Resources/Pages/XotBaseListRecords.php`
ha reso `getTableColumns()` `final` (commit `14e52081f`, 2026-09-15 18:01,
tracciato come story `18.23b-xotbaselistrecords-gettablecolumns-final-
phpstan: in-progress` in `docs/sprint-status.yaml` root), ma
`Modules/Ptv/.../BaseListCategoriaPropros.php` (commit `c93cedd64`,
16:48, precedente) continua a fare override non-final. E' un conflitto
cross-modulo Xot/Ptv attivamente tracciato dal coordinatore centrale, fuori
dal mio scope (Media) e dalla mia autorita' (non tocco altri moduli). Ho
verificato con un repro isolato in uno scratch neon fuori progetto che il
crash si verifica comunque (l'autoloader del progetto viene comunque
caricato), quindi non e' aggirabile restringendo i path.

Verifica sostitutiva fatta senza il gate PHPStan/Pest live:
- Sintassi: `php -l` su tutti i 34 file — 0 errori.
- Grammatica dell'ignore comment: verificata con repro isolato (stub locale
  di `uses()`/`->group()` con firme reali) in un neon minimo separato dal
  progetto — `/** @phpstan-ignore-next-line method.nonObject, function.void
  (...) */` sopprime esattamente i due identifier attesi.
- PHPMD (`./tools/phpmd.sh Modules/Media text
  Modules/Media/phpmd.ruleset.xml --exclude
  'vendor,node_modules,bootstrap,caches,tests,docs'`): gira (esclude
  `tests/`, quindi non tocca i file di questa story), tutti i finding sono
  preesistenti in `app/` (CamelCase, BooleanArgumentFlag, complessita',
  ecc.), nessuno introdotto da me — non ne ho risolto nessuno, fuori dal
  report assegnato.
- PHPInsights (`./tools/phpinsights.sh analyse Modules/Media
  --no-interaction --composer=composer.lock`): score 92.9/100/92.9/87.7,
  tutti i finding preesistenti in `app/`, nessuno introdotto da me.
- Pest: bloccato dallo stesso fatal error Xot/Ptv (Pest boota l'intera app
  Laravel/Filament). Non eseguibile finche' il blocker non e' risolto da chi
  possiede quello scope.

Da ripetere (chi coordina il fleet o chiude 18.23b) appena il blocker
Xot/Ptv e' risolto: `php -d memory_limit=-1 ./vendor/bin/phpstan analyse
Modules/Media --no-progress` per confermare 0 errori residui su questo
scope.

## Second brain — pattern da ricordare

Pattern ricorrente non ovvio: **qualunque file `tests/Unit/**Test.php` che
apre con `uses(TestCase::class)->group(...)` o `describe(...)->group(...)`
a livello di file produce sempre la coppia `method.nonObject` +
`function.void` sotto questo `phpstan.neon`**, perche' l'estensione
`pestphp/pest-plugin-phpstan` e' disabilitata li' (riga commentata,
intenzionale/sacra, non toccare). Non e' un bug del modulo: e' strutturale
a ogni modulo con test Pest in questo repo. Altri subagent del fleet
troveranno lo stesso identico pattern nel loro scope e possono riusare
questa stessa convenzione di `@phpstan-ignore-next-line`.

## Igiene root modulo (richiesta dal coordinatore)

Verificato `Modules/Media/` root: 3 file `.md` (`CHANGELOG.md`, `README.md`,
`test11.md`), 0 file `.txt`. Sotto la soglia di 6 `.md` indicata dal
coordinatore — nessuno spostamento necessario.

## File toccati

34 file in `Modules/Media/tests/Unit/**` (vedi commit). Nessun file in
`app/`, `docs/stories/` root o `docs/sprint-status.yaml` root toccato.


---

## Fonte: `docs/stories/0045-media-quality-gate.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media quality gate 2026 09 04.story"
issues: []
discussions: []
id: story-media-quality-gate-2026-09-04
slug: media-quality-gate-2026-09-04
title: "Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)"
description: "Verifica baseline PHPStan (0 errori confermato), fix mirati PHPMD (5 finding reali risolti su 163), tentativo Pest sotto ambiente concorrente pesante con root-cause di un bootstrap crash intermittente in Modules/Xot non correlato al modulo."
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, quality-gate, phpmd, phpstan, pest, media]
related:
  - ./0048-media-services-to-actions.story.md
  - ./0042-media-mixed-type-reduction.story.md
  - ../coverage.md
  - ../../../../docs/chat/xot-blade-component-bootstrap-crash-wip.md
---

# Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)

## Fase BMAD: Build + Measure

## Contesto

Task di chiusura del pillar 5 (quality gate) per `Modules/Media`, dopo che
PHPStan era gia' stato verificato a 0 errori in una sessione precedente
(2026-09-04, refresh `ide-helper:generate/meta/models`). Compito: verificare
la baseline PHPStan, poi phpmd, phpinsights, pest, coverage, git.

Coordinamento: nessuna nota attiva su Media in `docs/chat/` al momento
dell'avvio (solo storico su marker di conflitto gia' risolti il 2026-08-25).
Lock preso: `bashscripts/lock/lock.sh laravel/Modules/Media
quality-gate-2026-09-04 agent-Media` → acquisito senza conflitti.

## Cosa ho trovato

- `php -l` su tutti i 246 file `.php` del modulo: nessun errore di sintassi.
- PHPStan baseline (`clear-result-cache` + `analyse Modules/Media
  --no-progress --error-format=table`): **0 errori**, confermato prima e
  dopo i fix.
- PHPMD (`./tools/phpmd.sh Modules/Media/app text
  ../docs/phpmd.ruleset.xml`): **163 finding** reali (nessun crash
  `visitAnonymousClass` su questo giro, a differenza di una nota precedente).
  La maggioranza sono falsi positivi rispetto alle convenzioni del repo
  (parametri Policy `$_ability`/`$_media` con prefisso `_` per segnalare
  volutamente-inutilizzato, usato in 20+ Policy di altri moduli; variabili
  snake_case che rispecchiano chiavi config/DB come `$disk_mp4`;
  `$s3` come nome idiomatico per un client AWS SDK).
- PHPInsights: `vendor/bin/phpinsights` non installato nel progetto (rimosso,
  incompatibile con Pest 5 — memoria second brain
  `pest5-incompatibile-con-phpinsights`). Step saltato, nessun punteggio
  misurabile prima/dopo.
- Pest: ambiente sotto carico pesante da piu' sessioni concorrenti (Activity,
  AI, altri moduli in esecuzione parallela + una sessione con
  `Modules/Xot/app/Actions/Blade/RegisterBladeComponentsAction.php`
  modificato e non committato). Un primo giro ha fatto fallire **ogni** test
  al bootstrap, incluso un test mai toccato da nessuno (`FileExtensionRuleTest.php`,
  isolato per verifica) con `Typed property
  Modules\Xot\Datas\ComponentFileData::$name must not be accessed before
  initialization`. Root cause verificata leggendo tutti i `_components.json`
  del monorepo: `Modules/Xot/app/View/Components/_components.json` (file
  **committato**, non di un'altra sessione WIP) usa ancora lo schema legacy
  di `ComponentFileData` (`class_name`/`comp_name`/`comp_ns` invece di
  `name`/`class`/`ns`) — stessa classe di bug gia' documentata in
  `docs/chat/xot-blade-component-bootstrap-crash-wip.md` per un file
  analogo di Cms (li' gia' corretto), ma questa istanza dentro Xot stesso
  non era stata trovata. Fuori dal lock/scope di questo task (modulo Xot,
  non Media, nessun lock preso su Xot): non toccato.
- `Modules/Media/README.md` ha 3 blocchi di marker di merge reali
  (`<<<<<<< .merge_file_...` / `=======` / `>>>>>>> .merge_file_...`) nel
  working tree, non committati da me (`HEAD` e' pulito, `git status` segna
  `M`) — presumibilmente lavoro di un'altra sessione in corso. Non toccato,
  segnalato come bloccante.
- `git status --short` su `Modules/Media` mostrava **122 file gia' modificati
  o non committati** prima di qualunque mio edit (docs, lang, test, Actions),
  confermando drift esteso di sessioni concorrenti gia' documentato in note
  precedenti dello stesso `coverage.md`. Non toccati, non aggiunti al commit.

## Cosa ho fatto

Fix minimi, root-cause, verificati (nessuna @phpstan-ignore, nessuna
soppressione phpmd):

1. `app/Filament/Actions/Table/ConvertAction.php` — `MissingImport`
   (PHPMD): la `\RuntimeException` lanciata usava il leading-backslash
   invece di un `use` statement. Aggiunto `use RuntimeException;`, tolto il
   backslash dall'uso.
2. `app/Filament/Clusters/Test/Pages/AwsTest.php` — 3x
   `UnusedLocalVariable` (PHPMD): `$result = $s3->headBucket(...)` /
   `listObjectsV2(...)` / `getObject(...)` in `test_s3_connection()`,
   `test_s3_permissions()`, `test_s3_file_operations()`. Il valore di
   ritorno non veniva mai letto (la chiamata serve solo a innescare
   `AwsException` in caso di errore, gestita nel `catch`). Rimossa
   l'assegnazione, mantenuta la chiamata per l'effetto collaterale.
3. `app/Models/Policies/MediaBasePolicy.php` — `UnusedLocalVariable`
   (PHPMD): `$xotData = XotData::make()` in `before()` non era mai
   referenziato. `XotData::make()` e' un singleton cacheato (`self::$instance`)
   senza side-effect osservabile qui. Rimossa riga e `use
   Modules\Xot\Datas\XotData` inutilizzato.

PHPMD: **163 → 158 finding** (5 fix reali). PHPStan: 0 → 0 (nessuna
regressione, verificato con `clear-result-cache` prima e dopo).

## Cosa NON ho fatto (documentato, non fixato)

- ~40 finding `CamelCase*Name` su nomi snake_case che rispecchiano
  config/DB o la convenzione repo-wide del prefisso `_` per parametri Policy
  volutamente inutilizzati — non sono difetti, sono conformi alla
  convenzione osservata in `Modules/User`, `Modules/Notify` e altri.
- 15 `ShortVariable $s3` — nome idiomatico per un client SDK AWS, non un
  problema di leggibilita' reale.
- `ExcessiveClassComplexity`/`CouplingBetweenObjects`/`TooManyFields` su
  `S3Test.php` (825 righe) e `VideoEntry.php` (446 righe, gia' annotato in
  testa al file con un commento che riconosce esplicitamente questi
  finding come accettati) — refactor strutturale reale, fuori dal
  minimal-impact di una chiusura gate.
- Duplicazione confermata tra `app/Filament/Actions/AddAttachmentAction.php`
  e `app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php`
  (quasi identiche, usate da due `RelationManager` diversi) — consolidamento
  e' una decisione di ownership, non un fix minimale.
- `README.md` con marker di merge reali — non mio, non toccato, segnalato.
- Bug bootstrap in `Modules/Xot/app/View/Components/_components.json` — fuori
  modulo/lock, non toccato.
- PHPInsights — non installato nel repo, step non eseguibile.
- Coverage `--coverage-clover` non ri-misurato in questa sessione: due run
  Pest completi (senza coverage) hanno gia' richiesto rispettivamente
  ~40s (bootstrap-crash, non valido) e 260.88s (valido) sotto il carico
  attuale; un terzo run con `--coverage` (piu' lento) non e' stato
  giustificato dal ROI, dato che nessun branch/metodo intero e' stato
  rimosso dai 3 fix (solo variabili locali morte).

## Come l'ho verificato

- PHPStan: `php -d memory_limit=2048M ./vendor/bin/phpstan analyse
  Modules/Media --no-progress --error-format=table` → `[OK] No errors`,
  prima e dopo, con `clear-result-cache` immediatamente precedente ogni
  misura.
- PHPMD: `./tools/phpmd.sh Modules/Media/app text
  ../docs/phpmd.ruleset.xml` → 163 righe di finding prima, 158 dopo (diff
  verificato riga per riga, corrisponde esattamente ai 5 fix).
- Pest: `./vendor/bin/pest -c Modules/Media/phpunit.xml --no-coverage` →
  run valido: **269 passed, 29 failed, 1 risky, 1162 assertions**
  (260.88s). Verificato che nessuno dei 29 fallimenti coinvolge i 3 file
  toccati in questa sessione (`ConvertAction`, `AwsTest`, `MediaBasePolicy`
  non compaiono tra i nomi dei test falliti in nessuno dei run). Isolamento
  di un singolo test mai toccato (`FileExtensionRuleTest.php`) per
  confermare che il bootstrap-crash e' pre-esistente e non legato al mio
  diff.
- Dettagli completi: `Modules/Media/docs/coverage.md`, sezione "2026-09-04
  — quality-gate closure".

## Bloccanti

1. `Modules/Xot/app/View/Components/_components.json` — schema legacy di
   `ComponentFileData`, rompe il bootstrap dell'intera app in modo
   intermittente sotto carico concorrente. Fuori scope/lock (modulo Xot).
2. `Modules/Media/README.md` — 3 blocchi di marker di merge reali, non
   committati, non miei.
3. Ambiente sotto carico pesante da sessioni concorrenti (Activity, AI,
   altri moduli + WIP su Xot) durante l'intera sessione — ha reso ogni
   misura Pest instabile e ha richiesto piu' tentativi per ottenere un
   numero affidabile.

## Git

Repo del modulo (`.git` separato, remote `laraxot`,
`git@github.com:laraxot/module_media_fila5.git`, branch `dev`). Prima dei
miei edit: `dev` in sync con `laraxot/dev` (0 ahead, 0 behind). Aggiunti
solo i 3 file intenzionalmente modificati piu' `docs/coverage.md` e questa
story; **non** aggiunto nient'altro dei 122 file di drift pre-esistente.
Commit e push: vedi output strutturato finale per SHA e conferma remote.


---

## Fonte: `docs/stories/0048-media-services-to-actions.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media services to actions.story"
issues: []
discussions: []
id: story-media-services-to-actions
slug: media-services-to-actions
title: "Conversione app/Services in QueueableAction nel modulo Media"
description: "Retiro delle classi sotto app/Services/: la migrazione a QueueableAction era gia' stata eseguita da una sessione precedente, restava solo un residuo duplicato non convertito e i test che referenziavano ancora le classi Service."
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, queueable-action, no-services-rule, media]
related:
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
  - ../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md
---

# Conversione app/Services in QueueableAction nel modulo Media

## Contesto

Regola di progetto (RELIGION, no eccezioni): nessuna classe `app/Services/*Service`
per business logic, tutto sotto `app/Actions/` come `Spatie\QueueableAction\QueueableAction`
con un solo entrypoint `execute(...)`. Vedi
`bashscripts/ai/wiki/rules/no-services-rule.md`.

`Modules/Media/app/Services/` conteneva 2 file (piu' 2 `.bak` orfani, mai in
uso, cancellati insieme agli originali):

- `SubtitleService.php`
- `VideoStream.php`

## Scoperta iniziale — il lavoro pesante era gia' fatto

Prima di editare, `git status --short` + lettura del codice hanno mostrato che
**un'altra sessione concorrente aveva gia' completato la conversione Kind A**
per entrambi i file, con commit gia' presenti in `git log` (`d0d8a784 fix(phpstan):
analyse Modules a zero errori`, `0593e8c4 Reduce mixed type usage in Media module`,
`0407edcb .`):

- `VideoStream::__construct()` + `start()` → `Modules\Media\Actions\Stream\StreamVideoAction`
  (`execute(string $disk, string $path, ?Media $media = null): void`, `use QueueableAction`).
  Aggiunge anche un controllo di autorizzazione (`Auth::check()` + owner/`super-admin`)
  assente nell'originale — non toccato, fuori scope di questa story.
- `SubtitleService::getFromXml()`/`get()` → `Modules\Media\Actions\Subtitle\ParseSubtitleXmlAction::execute(string $filePath): array`
- `SubtitleService::getPlain()` → `Modules\Media\Actions\Subtitle\ExtractSubtitlePlainTextAction::execute(string $filePath): string`
- `SubtitleService::upateModel()` → `Modules\Media\Actions\Subtitle\UpdateModelSubtitleFieldAction::execute(Model $model, string $filePath, string $fieldName = 'txt'): Model`
  (compone `ExtractSubtitlePlainTextAction` via `app(...)->execute()`, come da regola)

Nessun call site di produzione usava piu' `Modules\Media\Services\SubtitleService`
o `Modules\Media\Services\VideoStream` — confermato con grep sull'intero albero
`Modules/` (nessun'altra modulo referenzia queste classi). Gli unici referenziatori
rimasti erano 3 blocchi di test dentro lo stesso modulo Media.

## Classificazione per file

| File originale | Kind | Metodo → Action | Stato trovato | Azione presa |
|---|---|---|---|---|
| `app/Services/VideoStream.php` | A (god-facade a 2 responsabilita': init + streaming) | `__construct`+`start()` → `Modules\Media\Actions\Stream\StreamVideoAction::execute()` | Gia' migrato da altra sessione, Service ancora presente e referenziato solo dai test | Cancellata la classe Service; aggiornati i 2 test che la istanziavano direttamente |
| `app/Services/SubtitleService.php` | A (god-facade, 6 metodi pubblici indipendenti) | `getFromXml`/`get` → `ParseSubtitleXmlAction`; `getPlain` → `ExtractSubtitlePlainTextAction`; `upateModel` → `UpdateModelSubtitleFieldAction`; `setFilePath`/`setModel`/`getModel`/`srtToVtt`/`getInstance`/`make` → non migrati (statici singleton/setter, non usati da nessun caller di produzione) | Gia' migrato da altra sessione | Cancellata la classe Service |
| `app/Actions/Stream/SubtitleService.php` | Scarto — duplicato residuo, non un Kind A/B valido | n/a | Copia letterale e non convertita di `app/Services/SubtitleService.php`, lasciata sotto `app/Actions/Stream/` senza `QueueableAction` ne' `execute()` (probabile file intermedio dimenticato dalla sessione che ha fatto la migrazione) | Cancellata: per la regola stessa ("una classe senza un vero execute() non vive in Actions/"), un duplicato statico del vecchio Service non ha nessun titolo per stare in `Actions/` |
| `app/Services/SubtitleService.php.bak`, `app/Services/VideoStream.php.bak` | Scarto — backup orfani | n/a | Copie `.bak` tracciate in git, mai referenziate da nessun autoload/require | Cancellate insieme agli originali |

Nessun file era Kind B (nessuno strategy/handler/adapter registrato in questo
gruppo).

## Cosa e' stato fatto in questa sessione

1. `git rm` di `app/Services/SubtitleService.php`, `app/Services/VideoStream.php`,
   `app/Actions/Stream/SubtitleService.php` e dei 2 `.bak`; rimossa la directory
   `app/Services/` (ora inesistente nel modulo).
2. Aggiornati i call site nei test (unici referenziatori rimasti, nessun altro
   modulo coinvolto):
   - `tests/Unit/MediaHighestMissCoverageTest.php`:
     - rimossi `use Modules\Media\Services\SubtitleService;` e
       `use Modules\Media\Services\VideoStream;`;
     - test `'SubtitleService parses xml and formats timestamps'` sostituito con
       `'ExtractSubtitlePlainTextAction concatenates every subtitle item'`
       (nuova copertura reale: prima non esisteva nessun test dedicato per
       `ExtractSubtitlePlainTextAction`);
     - test `'VideoStream rejects missing files and accepts faked disk files'`
       rimosso: il ramo "file mancante" era gia' duplicato in
       `MediaCoverage100RemainingTest.php` via `StreamVideoAction`; il ramo
       "successo" non e' riproducibile su `StreamVideoAction::execute()` senza
       isolare il processo (chiama `exit()` a fine streaming, a differenza del
       vecchio `VideoStream` che separava costruzione da `start()`) — nessuna
       perdita di garanzie comportamentali verificabili in test;
     - test `'stream SubtitleService parses xml like the domain service'`
       (che usava il duplicato residuo `Modules\Media\Actions\Stream\SubtitleService`)
       sostituito con `'UpdateModelSubtitleFieldAction extracts the plain text
       and stores it on the model field'` — nuova copertura reale per
       `UpdateModelSubtitleFieldAction`, prima non testata.
   - `tests/Unit/MediaCoverage100RemainingTest.php`: rimosso
     `use Modules\Media\Services\VideoStream;` e il ramo del test che
     istanziava `new VideoStream(...)`, mantenuto il ramo equivalente su
     `StreamVideoAction::execute()` (test rinominato
     `'StreamVideoAction rifiuta un path inesistente sul disco'`).
3. `secondsToHms()` — privato sia nel vecchio `SubtitleService` sia nel nuovo
   `ParseSubtitleXmlAction` — resta coperto indirettamente dal test
   `'timecodes carry hours, minutes and milliseconds'` gia' presente in
   `tests/Unit/Actions/Subtitle/ParseSubtitleXmlActionTest.php`: nessuna
   perdita di copertura nel passaggio dal test via Reflection rimosso.

## Verifica

- **PHPStan**: baseline vera (`clear-result-cache` + `analyse Modules/Media
  --no-progress --error-format=table`) → `[OK] No errors` prima e dopo.
- **PHPMD**: scoped sui 2 file di test toccati
  (`./tools/phpmd.sh Modules/Media/tests/Unit/MediaHighestMissCoverageTest.php text ../docs/phpmd.ruleset.xml`
  e l'analogo per `MediaCoverage100RemainingTest.php`) → nessun warning.
  Non rilanciato sull'intero modulo: crash noto e pre-esistente
  (`No node to visit provided for visitAnonymousClass`), vedi memoria
  `quality-tooling-real-commands`.
- **Pest**: `./vendor/bin/pest Modules/Media/tests -c Modules/Media/phpunit.xml
  --no-coverage` → 288 passed, 6 failed, 1 risky, 4 skipped. I 6 fallimenti
  sono su `Modules/Media/tests/Unit/Models/MediaModelTest.php`,
  `MediaTest.php` e `MediaFilamentAndActionsTest.php` — tutti relativi a cast
  del model `Media` (`id`/`uuid`/`user_id`) e a conteggi su query DB
  (`toHaveCount`), nessuno tocca `SubtitleService`, `VideoStream`,
  `StreamVideoAction` o le Actions `Subtitle/*`; nessuno di questi file e'
  stato toccato in questa story. Rilancio mirato dei soli file toccati
  (`MediaHighestMissCoverageTest.php`, `MediaCoverage100RemainingTest.php`,
  `Actions/Subtitle/ParseSubtitleXmlActionTest.php`,
  `MediaGapAttackCoverageTest.php`) → 24 passed, 0 failed.

## File toccati in questa sessione

- `app/Services/SubtitleService.php` — cancellato
- `app/Services/SubtitleService.php.bak` — cancellato
- `app/Services/VideoStream.php` — cancellato
- `app/Services/VideoStream.php.bak` — cancellato
- `app/Actions/Stream/SubtitleService.php` — cancellato (duplicato residuo)
- `tests/Unit/MediaHighestMissCoverageTest.php` — aggiornato
- `tests/Unit/MediaCoverage100RemainingTest.php` — aggiornato

Nessun altro modulo referenziava le classi Service di Media: nessun commit
cross-modulo necessario.


---

## Fonte: `docs/stories/0049-phpstan-cleanup-media.dev.md`

---
title: "[DEV] PHPStan cleanup — Media"
type: dev
module: Media
story: "./2026-10-06-phpstan-cleanup-media.story.md"
status: done
created: 2026-10-06
updated: 2026-10-06
tags: [phpstan, cleanup, bmad, media]
---

# [DEV] PHPStan cleanup — Media

## Technical Plan

- Per ogni variabile 'mai letta' capire cosa il codice doveva fare (non solo toglierla)
- Eliminare duplicazioni tra pagina Filament e Action di diagnostica

## Files to Modify

- `app/Console/Commands/ConvertVideoCommand.php`
- `app/Actions/Diagnostic/S3/TestBucketPermissionsAction.php`, `TestCloudFrontConnectionAction.php`, `Support/CreateFilesystemS3ClientAction.php`, `Support/CreateFilesystemStsClientAction.php`, `Aws/GetAwsConfigSnapshotAction.php`
- `app/Filament/Clusters/Test/Pages/S3Test.php`, `AwsTest.php`
- `app/Filament/Actions/AddAttachmentAction.php`, `app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php` (duplicati: corretti entrambi)
- `app/Models/Policies/MediaBasePolicy.php`
- `docs/bmad/quick-reference.md`, `docs/README.md` (write-back)

## Implementation Steps

- [x] Letti i chiamanti (`MediaDiagnosticPagesCoverageTest` invoca `test_s3_permissions` via reflection: il metodo resta)
- [x] Tipizzate le 12 costanti (`const string` / `const int`)
- [x] Ristrutturata la sonda permessi con ritorni diretti; S3Test delega all'Action
- [x] ConvertVideoCommand: una sola assegnazione e una sola transcodifica
- [x] AddAttachmentAction x2: tolta la prima `setName` sovrascritta
- [x] AwsTest: tolti i `$result` inutili, aggiunta la verifica del contenuto scaricato (Psr `StreamInterface`)
- [x] MediaBasePolicy: tolto `XotData::make()` inutilizzato
- [x] PHPStan + `php -l`

## Testing

Test eseguiti: nessuno (nessuna garanzia di DB di test isolato). `MediaDiagnosticPagesCoverageTest` accetta qualsiasi array/stringa o eccezione dai metodi privati della pagina, quindi la delega all'Action non lo rompe.

## Verification

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Tenant Modules/Activity Modules/Media Modules/AI Modules/UI Modules/Job Modules/Gdpr Modules/TechPlanner Modules/Seo --memory-limit=-1 --no-progress
php -l <file toccati>

```

Esito: 0 errori sui 9 moduli del gruppo (anche con run completo `./vendor/bin/phpstan analyse` senza argomenti).

## Lessons Learned

- Un `$result` non letto dopo una chiamata che lancia in caso di errore e' un controllo di esito, non un valore: meglio nessuna variabile. Ma `getObject()` scaricato e mai confrontato era un test incompleto.
- Se una pagina Filament contiene una copia di una Action esistente, la pagina deve delegare: elimina l'errore e la duplicazione insieme.
- Il codice duplicato per copia (due `setName`, due `save`, due `AddAttachmentAction`) e' un segnale di refactor meccanico incompleto: leggere il git log prima di scegliere quale copia tenere.
- Duplicati lasciati intatti: i due `AddAttachmentAction`; esistono anche gli equivalenti inline in `S3Test` per altre sonde (connection, cloudfront, file upload) che hanno gia' un'Action in `Actions/Diagnostic/S3/`.


---

## Fonte: `docs/stories/0049-phpstan-cleanup-media.story.md`

---
title: "[STORY] PHPStan cleanup — Media"
type: story
module: Media
status: done
priority: medium
created: 2026-10-06
updated: 2026-12-01
tags: [phpstan, cleanup, bmad, media]
---

# [STORY] PHPStan cleanup — Media

## User Request

«sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalità, non sull'errore; aumenta la qualità del codice; usa enum al posto delle costanti».

Perimetro: segnalazioni PHPStan (level max) del modulo Media. Errori di partenza: 12 `constantTypeCoverage` (4 action diagnostiche, AwsTest, S3Test), 2 `array.offsetOverwritten`/`assign.overwritten` (diagnostica S3), 1 `assign.overwritten` (ConvertVideoCommand), 2 `assign.overwritten` (AddAttachmentAction x2), 3 `variable.unused` (AwsTest), 1 `variable.unused` (MediaBasePolicy).

## Analysis

**Scopo del codice.** Il modulo gestisce allegati/media (Spatie MediaLibrary), conversioni FFmpeg e una console di diagnostica AWS/S3/CloudFront
(`Test/Pages/S3Test`, `AwsTest`, con la logica estratta in `Actions/Diagnostic/*`).

| File | Cosa faceva davvero | Correzione |
| --- | --- | --- |
| `ConvertVideoCommand` | converte un MP4 in WebM e stampa l'URL. `$format` assegnato due volte; la transcodifica veniva **salvata due volte** (catena diretta + catena via `MediaExporterResolver`) | una assegnazione, una sola catena `MediaExporterResolver::from($export->toDisk($disk))->inFormat($format)->save($file_new)` (meta' del lavoro FFmpeg) |
| `TestBucketPermissionsAction` | sonda i permessi S3 (List/Put/Get/Delete) e restituisce `title/status/data`. `status='info'` iniziale sempre sovrascritto | ritorni diretti in `try/catch` come le action sorelle; titolo in `private const string TITLE` |
| `S3Test::test_s3_permissions` | duplicato di ~60 righe della stessa sonda (l'action non era referenziata da nessuno) | delega a `TestBucketPermissionsAction` (la logica sta nelle Action) |
| `AddAttachmentAction` (2 file identici) | aggiunge un file a una collection e imposta `created_by/updated_by`; `setName()` chiamato due volte (la prima in versione "lenient" sempre sovrascritta) | tenuta la seconda (comportamento effettivo, con `Assert::string`); rimossi import e `@param` duplicato |
| `AwsTest::test_s3_connection` / `test_s3_permissions` | `headBucket`/`listObjectsV2` lanciano `AwsException` in caso di errore: il `Result` non serve | chiamata senza assegnazione (con commento) |
| `AwsTest::test_s3_file_operations` | put -> get -> delete e dichiara `Download: OK`, ma il contenuto scaricato **non veniva mai confrontato** con `$testContent` | **logica mancante implementata**: confronto del `Body` con il contenuto caricato, esito `error` e notifica `danger` se diverso |
| `MediaBasePolicy` | `$xotData = XotData::make()` mai letto (residuo meccanico), la logica e' il bypass `super-admin` | rimosso |
| 12 costanti | non sono insiemi di valori (regione AWS, prefissi file di test, lunghezze di preview) | restano costanti, `private const string|int` |

## Acceptance Criteria

- [x] Costanti dei file segnalati tipizzate nativamente
- [x] `ConvertVideoCommand` esegue una sola transcodifica verso WebM
- [x] La sonda dei permessi S3 esiste in un solo posto (Action) e la pagina la usa
- [x] Il test file-operations AWS verifica il contenuto scaricato
- [x] Nessun `$result`/`$xotData` inutilizzato; nessuna doppia assegnazione
- [x] PHPStan: 0 errori sul modulo Media (run per path e run completo)

## GitHub (tracciamento)

- Issue: TODO (gh non installato su questa macchina)
- Discussion: TODO

Dev story: [2026-10-06-phpstan-cleanup-media.dev.md](./2026-10-06-phpstan-cleanup-media.dev.md)

## Segnalazioni `theCodingMachineSafe.function` nel test di strip dei metadati (2)

`tests/Unit/Actions/Image/StripImageMetadataActionTest.php` usava `getimagesizefromstring` e `imagecolorallocate` nativi, che in
errore ritornano `false` invece di lanciare. Le due funzioni esistono in `Safe\` (thecodingmachine/safe 3.5.0,
`generated/8.x/image.php`) e lanciano `Safe\Exceptions\ImageException`.

| Funzione | Cosa fa nel test | Cambio |
|---|---|---|
| `getimagesizefromstring` | misura la fixture in memoria prima e dopo lo strip (la rotazione EXIF si vede dallo scambio larghezza/altezza) | `use function Safe\getimagesizefromstring;`; il controllo `is_array` resta, perche' il tipo di ritorno Safe e' `?array` |
| `imagecolorallocate` | colora le fixture JPEG e PNG | `use function Safe\imagecolorallocate;`; tolto il ramo `=== false` con `RuntimeException`, che ora e' codice morto: l'errore e' l'`ImageException` di Safe |

Il test prova la stessa cosa di prima: la fixture contiene davvero GPS, `Orientation=6` o chunk `tEXt`/`iTXt` PRIMA dello strip e non li ha DOPO.
Nessun assert e nessuna fixture toccati. Corretti due commenti che dicevano il falso («Safe non lo copre»).

Verifica:

- `php -l` e Pint: ok. `phpstan analyse` sul test e su `StripImageMetadataAction.php`, neon privato: exit 0, `[OK] No errors`.
- Pest sul file: **non eseguibile in questo ambiente**. Muore in `setUp()` (`XotBaseTestCase.php:187`, prima di ogni asserzione) con
  `PDOException 1698 Access denied for user 'forge28'@'localhost'`: `Media\tests\TestCase::$connectionsToTransact` include la
  connessione `mysql`, che `config/localhost/database.php` punta al database `base_trade_test` (`DB_DATABASE_TEST`), che qui non esiste,
  con l'utente di default `forge28`. Il guasto e' identico sul codice precedente. Non ho creato ne' database ne' utenti.
- In sostituzione, script fuori repo che carica il file di test con stub di Pest e chiama gli helper sulle fixture vere:
  `stripActionImageSize` ritorna `[64, 48]` per il JPEG con GPS e `[32, 32]` per il PNG con testo, `stripActionExif` legge ancora
  `45/1, 27/1, 51/1` e `Orientation=6`, `stripActionColor` ritorna `255` per il blu, e dei byte non-immagine producono
  `Safe\Exceptions\ImageException`. L'Action in test non e' stata modificata.

## Seguito 2026-12-01: il test dipendeva da Safe 3.5.0 (6 segnalazioni)

Fase BMAD: dev. Nota in coda alla sezione precedente (commit `76f072d8`), che resta com'era.

**Errori**: 4 `function.notFound` e 2 `return.type`, tutti in
`tests/Unit/Actions/Image/StripImageMetadataActionTest.php` (righe 16, 17, 58, 63, 74).

**Causa radice**: `Safe\getimagesizefromstring` e `Safe\imagecolorallocate` esistono solo da thecodingmachine/safe 3.5.0
(2026-11-26). In questo progetto `vendor` e `composer.lock` hanno la 3.4.0, e il vincolo in `Modules/Xot/composer.json` e' `*`:
il modulo usava un'API che nessun vincolo garantisce. Non e' un falso positivo: a runtime sarebbe un errore fatale.

**Perche' non aggiornare Safe**: la 3.5.0 copre 6 funzioni in piu', fra cui `imagecolorallocate`, usata nativa 6 volte in
`Chart/app/Actions/ExportChartToPngAction.php` e `Quaeris/app/Actions/Charts/Export/ExportFilamentWidgetToPngAction.php`:
6 errori risolti qui, altri 6 (`theCodingMachineSafe.function`) la'. E il modulo e' condiviso fra progetti con versioni diverse.

**Decisione**: il test usa solo funzioni valide con entrambe le versioni.

| Prima | Dopo | Perche' |
|---|---|---|
| `Safe\getimagesizefromstring($bytes)` | `Safe\getimagesize('data://...;base64,'.base64_encode($bytes))` | presente e tipizzata in 3.4.0 e 3.5.0, lancia `ImageException`; la fixture resta in memoria, niente file temporaneo. Stesso idioma di `Quaeris/tests/Support/ChartImageSandbox.php` |
| `Safe\imagecolorallocate(...)` | `imagecolorresolve(...)` | restituisce sempre `int`, nessuna versione di Safe la copre; su un'immagine truecolor da' lo stesso colore |

`imagesx`/`imagesy` scartate: la 3.5.0 le copre e le farebbe segnalare. Nessun assert e nessuna fixture toccati.

**Verifica** (PHP 8.4.21, Safe 3.4.0):

- `php -l` e Pint: ok. `phpstan analyse Modules`: da 6 errori a `[OK] No errors`.
- PHPInsights: code 95,6, complexity 100, architecture 100, style 95,1.
- PHPMD: 4 segnalazioni prima e 4 dopo, le stesse: `@exif_read_data`, complessita' 12 di `stripActionExif()`, accesso statico a
  `Storage` e `Str`. Non introdotte qui e non toccate: sono fuori dalla richiesta.
- Pest non eseguibile in questo ambiente: il database rifiuta l'utente configurato per i test (1045), prima di ogni asserzione.
- In sostituzione, script fuori repo che carica il file di test vero con stub di Pest ed esegue helper e Action su un media in memoria:
  13 controlli su 13 (dimensioni, colori, `ImageException` sui byte non immagine, invarianti 1, 2, 4 e 5). Lo stesso script sul file di
  prima muore con `Call to undefined function Safe\imagecolorallocate()`.
- MEDIA-STRIP-INV-3 (PDF identico) non passa dagli helper modificati e non e' stata rieseguita.

**Aperto**: rieseguire Pest quando le credenziali del database di test saranno a posto.

**Sovrapposizione con `85a91feb` (issue base_quaeris_fila5#281, stesso giorno)**: una sessione parallela ha corretto lo stesso file con
le funzioni native e il controllo del `false` a mano. Con la 3.4.0 da' 0 errori come questa. Non e' stata tenuta perche' il suo
presupposto («Safe non avvolge quelle funzioni») vale solo fino alla 3.4.0: con la 3.5.0 le native tornano
`theCodingMachineSafe.function`, cioe' la segnalazione che `76f072d8` voleva togliere, e il file rimbalzerebbe fra i progetti.


---

## Fonte: `docs/stories/0050-media-merge-conflict-resolution.story.md`

---
type: note
qmd: "02.Media merge conflict resolution.story"
issues: []
discussions: []
id: 02.Media-merge-conflict-resolution
slug: media-merge-conflict-resolution
title: "Media: risoluzione dei marker di merge committati in e7e667b11"
description: "Il commit e7e667b11 ha portato in Modules/Media il merge HEAD vs laraxot/dev con marker non risolti. 92 file PHP risolti per scopo (86 theirs, 6 merged), 6 file docs risolti in un documento coerente, PHPStan Modules/Media a zero errori."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-10-07
updated: 2026-10-07
tags: [bmad, story, merge-conflict, phpstan, quality-gate, media, docs]
related:
  - ./0025-media-phpstan-fix.story.md
  - ./2026-10-06-phpstan-cleanup-media.story.md
  - ./2026-10-06-phpstan-cleanup-media.dev.md
  - ./0030-4-media-case-variant-consolidation.md
  - ./0048-media-services-to-actions.story.md
  - ./media-docs-conflict-marker-cleanup-2026-09-22.story.md
---

# Media: risoluzione dei marker di merge committati in e7e667b11

## Fase BMAD: Docs/Review (fase D), dopo Build + Measure (batch 05, 06, 07)

## Problema

Il commit `e7e667b11` ha portato nel repo un merge `HEAD` vs `laraxot/dev` con i
marker `<<<<<<<` / `=======` / `>>>>>>>` non risolti. In `Modules/Media` erano
coinvolti 92 file PHP (app, lang, migrazioni, test) e 6 file `.md` in `docs/` e
nella root del modulo. Con i marker, PHPStan e Pest non potevano nemmeno
caricare i file.

Causa radice gia' diagnosticata per la fleet in
[media-docs-conflict-marker-cleanup-2026-09-22](./media-docs-conflict-marker-cleanup-2026-09-22.story.md):
il daemon locale di auto-commit fa merge con un remote divergente e committa i
marker. Questa story e' la ricorrenza del 2026-10-06.

## Regola di risoluzione

- Il lato `HEAD` e' la baseline PHPStan a zero errori; il lato upstream
  (`laraxot/dev`, "theirs") e' stato adottato solo dove i simboli che usa esistono
  davvero nel codice (`GetFilesystemAdapterAction`, `Lang::string()`,
  `Modules\Xot\Contracts\UserContract`, `MediaExporterResolver`, ...).
- Ogni file e' stato valutato per scopo (campo `purpose` dei report batch), non per
  hunk alla cieca. Nei file in conflitto il lato `ours` era la versione
  pre-cleanup (errori `constantTypeCoverage`, `assign.overwritten`,
  `variable.unused` gia' risolti in theirs): nessun file ha tenuto `ours` intero.
- Dove theirs introduceva una regressione, e' stato fuso a mano (6 file).
- Nei file lang i placeholder (`Missing Label`, nome-chiave grezzo) sono stati
  sostituiti dalla traduzione reale nella lingua della cartella.

## Conteggi

| Batch | File | Report |
|---|---|---|
| 05 | 31 | `results/batch_05.json` |
| 06 | 31 | `results/batch_06.json` |
| 07 | 30 | `results/batch_07.json` |
| **Totale** | **92** | **86 theirs, 6 merged, 0 ours** |

Nota: al momento della lettura dei batch il working tree non conteneva piu' marker
(file gia' uguali a theirs o ibridi con righe duplicate); ogni file e' stato
rivalutato contro ours e theirs invece di fidarsi dello stato corrente.

## Scopo dei file per area

| Area | File | Scopo |
|---|---|---|
| `app/Actions` (Diagnostic, Image, Stream, Subtitle, Video) | 8 | Actions queueable: sonda permessi S3, merge immagini (GD), streaming video con HTTP Range, sottotitoli XML in testo piano, conversioni video FFmpeg (`ConvertVideo*Action`) |
| `app/Console`, `app/Enums` | 2 | `media:convert-video` (mp4 in WebM); `AttachmentTypeEnum` (image, video, document, manual) |
| `app/Filament` (Actions, Clusters, Infolists, RelationManagers, Resources, Tables) | 21 | Risorse Media, MediaConvert, TemporaryUpload, HasMedia; pagine diagnostiche `S3Test` e `AwsTest`; colonne icona allegato; `VideoEntry`. Le list page sono sottili: tabelle in `Resources/<R>/Tables`, schemi in `Schemas/` |
| `app/Http` | 3 | `BaseController` del modulo, `ConvertController` (vista `media::convert`), request per upload diretto S3 |
| `app/Models` | 4 | `Media` (Spatie, connessione `media`), `MediaConvert`, `TemporaryUpload`, `MediaBasePolicy` |
| `app/Services` | 2 | `SubtitleService` e `VideoStream` (streaming con Range) |
| `database/migrations` | 4 | Migrazioni `temporary_uploads` e `medias`: solo stile (`strict_types`, `new class extends`) |
| `lang` (de, en, it) | 13 | Navigazione, label e azioni: placeholder sostituiti con traduzioni reali |
| `tests` | 35 | Pest su model, policy, azioni, Filament, diagnostica; in gran parte solo stile (`new X` senza parentesi, convenzione Pint del repo) |

## Decisioni notevoli

1. **`ConvertVideoCommand`**: theirs. Una sola transcodifica (ours salvava due volte e
   duplicava `new WebM`); URL del file via `GetFilesystemAdapterAction`.
2. **`S3Test` / `TestBucketPermissionsAction`**: theirs. La pagina delega a
   `TestBucketPermissionsAction` (via ~60 righe duplicate e l'`assign.overwritten`).
   Coerente con la story [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md).
3. **`AwsTest`**: theirs. Il test file-operations confronta il contenuto scaricato con
   quello caricato.
4. **`UserContract` (merged in `MediaBusinessLogicTest`; stesso contratto in `StreamVideoAction`)**:
   theirs importava `Modules\User\Contracts\UserContract`, un alias che nessun model
   implementa, quindi `instanceof` sempre falso nel test. Si usa il contratto SSoT
   `Modules\Xot\Contracts\UserContract`. In `Media.php` l'import `UserContract` inutilizzato e' stato rimosso.
5. **`Media.php` (merged)**: docblock e import di theirs, ma costruzione esplicita di
   `MediaCollection<int, Media>` (robusta con Larastan).
6. **`MediaTable.php` (merged)**: theirs, ma `is_string` al posto di `Assert::string`:
   `mime_type` e' nullable e `Assert` avrebbe lanciato sul filtro.
7. **`VideoStream.php`, `StreamVideoAction.php` (merged)**: theirs piu' rimozione
   dell'import `Storage` rimasto inutilizzato; accesso ai dischi tipizzato con
   `GetFilesystemAdapterAction`.
8. **`ConvertController.php` (merged)**: base theirs (estende `BaseController` del
   modulo), formattazione ripulita; nessuna route lo usa.
9. **`Lang::string()`** al posto di `__()`/`trans()` nelle pagine e request del modulo
   (garantisce `string` per PHPStan max).
10. **Docs (6 file)**: `README.md` (root modulo), `docs/README.md`, `docs/bmad/coverage.md`,
    `docs/bmad/quick-reference.md`, `docs/bmad/brainstorming.md`, `docs/bmad/setup-guide.md`.
    Per ogni file un solo documento coerente con le informazioni uniche di entrambi i
    lati; fatti rivalutati sul codice (migrazioni 6 e non 3 o 13, provider da
    `composer.json`, `composer clear`/`fix-storage` non esistenti rimossi, link rotti
    corretti, template vuoto di brainstorming scartato).

## Verifica

- Marker residui nel modulo: `grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Media` ->
  nessun file (esclusi vendor e node_modules).
- `php -l` su `app/`, `tests/`, `lang/`, `database/` (file non vuoti): nessun errore di sintassi.
- `./vendor/bin/phpstan analyse Modules/Media`: `[OK] No errors` (exit 0, eseguito il
  2026-10-07). Per l'intero albero `analyse Modules` exit 0, `[OK] No errors`.

## Followups aperti

Verificati nel codice corrente il 2026-10-07 (i report batch sono stati scritti mentre
altri file cambiavano). Ordinati per priorita'.

### Alta

1. **`ConvertVideoAction::execute()` salva due volte** (verificato): prima
   `toDisk()/inFormat()/save()` e poi una seconda catena con un `X264` senza
   `setKiloBitrate`, che sovrascrive il file. Applicare la stessa semplificazione "una
   sola transcodifica" di `ConvertVideoCommand`, tenendo il bitrate 1000.
   File: `app/Actions/Video/ConvertVideoAction.php`.
2. **Chiavi lang `media::attachments.types.*` e `media::attachments.type_notes.*`
   senza file** (verificato): `AttachmentTypeEnum` le legge, ma non esiste nessun
   `lang/*/attachments.php`, quindi label e note ricadono sul nome-chiave grezzo.
   Esiste `lang/it/attachment_type_enum.php` (chiavi `values.*`), usato da `EnumTrait`:
   decidere se allineare l'enum a quel file o creare `attachments.php`.

### Media

3. **`SubtitleService` duplicato** (verificato con `diff`: identici salvo namespace):
   `app/Services/SubtitleService.php` e `app/Actions/Stream/SubtitleService.php`. La
   prima viola la regola no-services. Consolidare in un'unica Action e aggiornare
   `tests/Unit/MediaHighestMissCoverageTest.php` (referenzia la classe). Vedi
   [media-services-to-actions](product-stories-02.md).
4. **`MediasTable` accanto a `MediaTable`** (verificato):
   `app/Filament/Resources/MediaResource/Tables/MediasTable.php` non e' referenziata
   dall'app (`getTableClass` risolve `MediaTable` perche' `Str::plural('Media')` e'
   `Media`), ma e' importata da `tests/Unit/MediaFilamentAndActionsTest.php`. Rimuovere
   o unire con `MediaTable` aggiornando il test.
5. **Directory case-variant residue** (verificato, aggiorna la story
   [16-4](product-stories-02.md)): nel working tree `tests/unit` e
   `tests/feature` (minuscolo) risultano rimosse (cancellazioni non ancora committate),
   restano `tests/filament` vs `tests/Filament` (con `MediaConvertResourceTest.php` vs
   `mediaconvertresourcetest.php` in entrambe) e `app/conversions` vs `app/Conversions`.
6. **File spuri tracciati** (nuovo, verificato): `app/Filament/Clusters/极est/Pages/AwsTest.php`
   (0 byte, nome directory corrotto) e residui `app/Services/*.bak`,
   `app/Support/TemporaryUploadPathGenerator.php.bak`,
   `app/Actions/Image/SvgExistsAction.to_xot`.

### Bassa

7. **Lang con placeholder** (verificato):
   - `lang/{it,en,de}/temporary_upload.php` e `media_convert.php`: `navigation.icon`
     contiene l'etichetta testuale invece di un nome icona (`SvgExistsAction` ripiega su
     `heroicon-o-question-mark-circle`).
   - `lang/en/temporary_upload.php` e `lang/de/temporary_upload.php`: `label` =
     `Missing Label`, `plural_label` = `Missing Plural label`.
   - `lang/it/temporary_upload.php`: `label` = `Temporary Upload`, `plural_label` =
     `Temporary Upload (Plurale)`.
8. **Import inutilizzati preesistenti** (verificato, non bloccanti):
   `Filament\Schemas\Schema` in `app/Filament/Clusters/Test/Pages/S3Test.php`;
   `Illuminate\Database\Eloquent\Factories\Factory` in `app/Models/Media.php`.
9. **Sonde inline in `S3Test`** (parzialmente verificato): `test_s3_permissions` delega a
   `TestBucketPermissionsAction`; per le altre sonde non e' stato verificato se restano
   inline (notato in
   [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md)).
10. **`docs/README.md` vs `docs/README.md`** (nuovo): coppia case-variant nei docs;
    `README.md` e' un bridge legacy sottoinsieme di `README.md`.

### Chiusi (non piu' veri)

- Commento `// Media Pest/PHPUnit claude-audit documentation ratio.` ripetuto in
  `MediaBusinessLogicTest`: 0 occorrenze.
- Verifica Larastan su `Media::findWithTemporaryUploadInCurrentSession` e
  `TemporaryUpload::findByMediaUuid/moveMedia`: PHPStan `Modules/Media` a zero errori,
  nessun fallback su `ours` necessario.
- `ConvertController` su `BaseController`: informativo, nessuna azione.

## Definition of Done

- [x] Marker di merge risolti in 92 file PHP e 6 file docs
- [x] `php -l` senza errori
- [x] `phpstan analyse Modules/Media`: 0 errori
- [x] Followups verificati nel codice, non copiati dai report
- [x] Indice docs aggiornato (`docs/index.md`, `docs/00-index.md`)
- [ ] Pest sul modulo (non eseguito in questa story: regola "dati sacri", host di test dedicato)


---

## Fonte: `docs/stories/0051-services-to-actions-media.story.md`

---
title: "[STORY] Services -> Actions nel modulo Media (residui VideoStream e SubtitleService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Media
tags: [bmad, services, queueable-actions, no-services-rule, subtitle, video-stream, cleanup]
qmd: "media VideoStream SubtitleService residui StreamVideoAction ParseSubtitleXmlAction ConvertSrtToVttAction exit queueable"
related:
  - ./0048-media-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
---

# Services -> Actions nel modulo Media

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action
con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`).

## Analisi (lo scopo, non il messaggio)

La story di settembre [`media-services-to-actions`](product-stories-02.md) aveva gia' mappato
`VideoStream` e `SubtitleService` sulle Action e cancellato i residui. I file sono ricomparsi (commit `d16b681c`,
2026-10-06) e `Actions/Stream/SubtitleService.php` e' di nuovo una copia identica di `Services/SubtitleService.php`
(`diff`: differisce solo la riga `namespace`). Nessuna delle due e' una Action: niente `QueueableAction`, niente `execute()`.

| Classe residua | Use case | Action che lo copre gia' | Chiamanti di produzione |
|---|---|---|---|
| `Services/VideoStream` (init + headers Range + streaming) | stream video con supporto HTTP Range | `Actions/Stream/StreamVideoAction` (stesso codice piu' il controllo autorizzazione owner / super-admin) | nessuno; solo test |
| `Services/SubtitleService::get()`, `getFromXml()` | righe sottotitolo da XML | `Actions/Subtitle/ParseSubtitleXmlAction` | nessuno |
| `SubtitleService::getPlain()` | testo semplice | `Actions/Subtitle/ExtractSubtitlePlainTextAction` | nessuno |
| `SubtitleService::upateModel()` | salva il testo su un campo del model | `Actions/Subtitle/UpdateModelSubtitleFieldAction` | nessuno |
| `SubtitleService::srtToVtt()` | conversione SRT -> WebVTT | `Actions/Subtitle/ConvertSrtToVttAction` | nessuno |
| `setFilePath/setModel/getModel/getInstance/make`, proprieta' `disk`, `subtitles` | stato del singleton | superfluo: le Action ricevono i parametri | nessuno |

`StreamVideoAction` non ha chiamanti di produzione nemmeno lei (solo test): lo streaming oggi non e' agganciato a
nessuna route. Non e' un residuo da togliere, e' un'Action pronta; lo annoto in "Aperto".

## Modifiche

- Eliminati (recuperabili da `HEAD` di `Modules/Media`): `app/Services/VideoStream.php`,
  `app/Services/SubtitleService.php`, `app/Actions/Stream/SubtitleService.php`, i due `.php.bak` tracciati; la directory
  `app/Services/` non esiste piu'.
- Difetto trovato nell'Action successora `ConvertSrtToVttAction` (copiato dal Service): chiamava `exit()` se la lettura
  falliva (in un job in coda ammazza il worker), non chiudeva il file handle, leggeva a pezzi da 8192 byte e
  conteneva un `if ($fileHandle)` sempre vero (`Safe\fopen` lancia). Ora lancia `RuntimeException`, chiude l'handle e
  legge righe intere.
- `ParseSubtitleXmlAction`: il ritorno era `array<int, array<string, float|int|string|mixed>>`, il `mixed` era entrato
  nella migrazione e aveva perso la shape del Service (`@phpstan-type SubtitleItem`). Ripristinata come
  `list<SubtitleRow>` con shape `array{sentence_i: int, item_i: int, start: float|int, end: float|int, time: string, text: string}`.
- Test: tolti i tre blocchi che istanziavano le classi eliminate (`MediaHighestMissCoverageTest`: SubtitleService,
  VideoStream, SubtitleService delle Action; erano anche in parte `try/catch Throwable` che accettavano qualsiasi
  esito); `MediaCoverage100RemainingTest` ora controlla solo `StreamVideoAction` con path inesistente. Nuovi test sulle
  Action: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` (testo semplice e salvataggio sul campo scelto,
  dalla fixture XML) e `ConvertSrtToVttActionTest.php` (solo le righe dei tempi cambiano la virgola in punto).

Nessuna `const` nel perimetro.

## Verifica

- `rg` su `VideoStream`, `SubtitleService`, `Modules\Media\Services` in `Modules`, `Themes`, `app`, `config`,
  `routes`, `resources`, `tests` (esclusi docs/vendor): zero risultati nel codice.
- Pest senza DB (`group no-media-db`): `Modules/Media/tests/Unit/Actions/Subtitle` 7 passed (la suite
  `ParseSubtitleXmlActionTest` esistente piu' i due file nuovi).
- PHPStan (`nice -n 10 vendor/bin/phpstan analyse` da `laravel/`, config `phpstan.neon`, un'unica esecuzione per i cinque
  moduli) su: `Media/app/Actions/{Subtitle,Stream}`, `Media/tests/Unit/Actions/Subtitle`, i due test Media modificati,
  `Seo/app/Adapters/MetatagFacadeAdapter.php`, `Job/app/Actions`, `Lang/app/Adapters`, `UI/app/Adapters`:
  `[OK] No errors`. Alla prima esecuzione un errore `argument.type` nel mio test nuovo (mock Mockery passato come
  `Model`): risolto con una classe anonima che estende `Model`, non con un'asserzione.
- `php -l` pulito su tutti i PHP modificati.
- Pest (host senza accesso al MySQL di test): le suite `no-media-db` girano. `MediaCoverage100RemainingTest`:
  5 passed. `MediaHighestMissCoverageTest`: 12 passed, 3 failed (`resources expose model pages and form`, `list pages
  expose table columns`, `ViewMedia infolist schema`: chiavi Filament `file`, `file_name`, `media_grid` assenti).
  Non riguardano le classi eliminate (non le referenziano); non ho potuto provare il prima senza stash/checkout, quindi
  li dichiaro come limite, non come verde.

## Decisioni

- `upateModel` (typo nel nome originale) e il suo stato singleton non tornano: `UpdateModelSubtitleFieldAction`
  e' gia' la forma corretta, con model e campo come parametri.
- Stesso schema (residuo di un Service gia' convertito, riapparso) nelle story fratelli `2026-10-08-services-to-actions-*` di UI, Job, Lang e Seo.

## Aperto

- `StreamVideoAction` non e' agganciata a nessuna route o controller: da decidere se serve davvero (il file usa
  `exit` per chiudere la risposta).
- I test `MediaHighestMissCoverageTest` e simili restano in parte sweep di coverage con `try/catch Throwable`; non toccati
  (fuori perimetro).


---

## Fonte: `docs/stories/0053-media-mobile-camera-upload.story.md`

---
title: "Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser"
type: story
status: review
priority: P1
module: Media
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, media, upload, fotocamera, mobile, capture, filepond, heic, livewire]
qmd: "upload fotocamera mobile capture environment galleria filepond imageResizeTargetWidth heic riduzione foto 2 MB"
related:
  - ../../../Fixcity/docs/stories/dcp-378-foto-da-fotocamera-oltre-il-limite-di-upload.story.md
  - ../../../Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php
  - ../../../../Themes/Sixteen/resources/js/components/camera-upload.js
---

# Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser

Fase BMAD: Analisi, Solutioning, Dev, Verifica.

## Richiesta

Come cittadino che segnala da telefono voglio scattare una foto **oppure** scegliere una foto o un PDF gia' salvati,
e voglio che il caricamento riesca anche se la foto pesa 4-8 MB.
Come operatore nel pannello admin voglio lo stesso dal campo allegati del ticket.

## Ricerca (fonti studiate)

| Fonte | Come risolve | Cosa prendiamo |
|---|---|---|
| [filament#11974](https://github.com/filamentphp/filament/discussions/11974) | `->extraInputAttributes(['capture' => 'environment'])`: il telefono apre la fotocamera. Il core non lo prevede per il desktop. Chiesta la riduzione prima dell'upload | `capture`, ma **non** sull'unico input: vedi difetto 1 |
| [filament-take-picture-field](https://github.com/emmanpbarrameda/filament-take-picture-field) (v1.4) | `getUserMedia` + `<video>` + canvas, stato Livewire come data URL base64, salvato con `Storage::put` in `dehydrateStateUsing`. Opzioni `captureMaxDimensions`, `imageQuality`. Serve HTTPS | La riduzione lato client (lato massimo, qualita' JPEG). Scartato il resto, vedi sotto |
| [dev-notes take-picture](https://emmanpbarrameda.github.io/dev-notes/filament-take-picture-field/) | `getUserMedia` solo in contesto sicuro (HTTPS o localhost) | Nota: niente `crypto.randomUUID` fuori da HTTPS (gia' rispettato) |
| [uppy-upload-plugin](https://github.com/SpykApp/uppy-upload-plugin) | Uppy (Webcam, Compressor) e **upload a blocchi da 5 MB** su rotte proprie per superare i limiti nginx/Cloudflare | Idea dei blocchi annotata per i PDF; non adottata ora |
| answeroverflow, Medium (3 articoli) | Non leggibili (HTTP 429/403) | Nessuna |

## Stato misurato (prima)

1. Wizard pubblico `dc-file-upload.blade.php`: un solo input con `multiple` **e** `capture="environment"`.
   Su Android Chrome e iOS Safari `capture` apre direttamente la fotocamera: il cittadino non puo' scegliere
   una foto dalla galleria ne' un PDF, anche se il campo li accetta. Test attuale lo blinda (`assertSame('environment', capture)`).
2. Riduzione foto (DCP-378): logica scritta inline nella vista Fixcity, HEIC in `Themes/Sixteen/resources/js/components/camera-upload.js`.
   Non riusabile da altri moduli.
3. Pannello admin (`TicketForm`, ramo non Design Comuni): `SpatieMediaLibraryFileUpload` FilePond senza riduzione.
   Foto da 4 MB, limite server 2 MB (nginx + PHP, vedi DCP-378): HTTP 413.

## Decisioni (Ponytail)

| Problema | Soluzione | Perche' |
|---|---|---|
| `capture` blocca galleria e PDF | Due pulsanti: "Scatta una foto" (input `capture="environment"`, `accept="image/*"`) e "Scegli file" (input senza `capture`, `multiple`, mime del campo) | Schema nativo: la fotocamera del sistema ha messa a fuoco, flash, HDR; nessuna dipendenza, nessun HTTPS richiesto |
| Logica di riduzione chiusa in Fixcity | Modulo JS `Modules/Media/resources/js/camera-image.js`: `window.MediaCameraImage.normalize(file)` (HEIC -> JPEG con `heic2any` caricato solo se serve, poi lato lungo 2048 px JPEG 0,85 sopra 1 MB). Il tema lo importa con `@modules` come per Geo | Media e' il proprietario degli upload; un solo punto per tutti i moduli |
| Admin FilePond senza riduzione | `CameraPhotoUpload::make('images')` (Media, story parallela [camera-photo-upload-component](domain-16.md#camera-photo-upload-component-story-72608dc717)): resize nativo FilePond 1920 `contain`, senza upscale | Funzione gia' presente in Filament 5 (plugin FilePond image-transform); il limite `maxSize` si controlla prima della riduzione, quindi resta 10 MB |

Scartati:

- `filament-take-picture-field` / `getUserMedia`: anteprima a bassa risoluzione, permessi del browser, stato base64
  nel payload Livewire (soggetto allo stesso limite di 2 MB), non gestisce galleria ne' PDF. Utile solo per webcam desktop: YAGNI.
- Uppy / upload a blocchi: risolverebbe i PDF oltre 2 MB, ma aggiunge rotte, riassemblaggio e un secondo flusso accanto a Livewire.
  La via semplice resta alzare il limite da Ploi (azione del proprietario, DCP-378).
- `capture` nel campo admin: blocca i PDF su mobile, stesso difetto 1.

## Criteri di accettazione

- [x] Wizard: due input file; solo quello della fotocamera ha `capture="environment"` (senza `multiple`, `accept="image/*"`); quello "Scegli file" ha `multiple` e solo i mime del campo.
- [x] Accessibilita': gruppo con `role="group"`, input fuori dal Tab, pulsanti senza `aria-label`.
- [x] Wizard: entrambi passano dalla stessa coda (`pick`) e da `window.MediaCameraImage.normalize`.
- [x] `Modules/Media/resources/js/camera-image.js` esiste; `Themes/Sixteen/resources/js/components/camera-upload.js` rimosso; `window.FixcityCameraUpload` non piu' usato.
- [x] Build del tema riuscita; `heic2any` resta in un chunk separato.
- [x] Admin: il campo `images` ha resize 2048 contain senza upscale.
- [x] Una foto JPEG 4000x3000 da circa 10 MB esce dal modulo sotto 2 MB, orientata (Chrome headless, profilo iPhone).
- [x] PHPStan 0 errori sui file PHP toccati; test Pest aggiornati.

## Discussione con altri agenti

Due revisori indipendenti hanno letto story e codice prima dell'implementazione. Entrambi: "approvo con modifiche".

| Agente | Osservazione | Esito |
|---|---|---|
| Architettura Laravel | `heic2any` sta solo in `Themes/Sixteen/node_modules`: importato da `Modules/Media` la build fallisce senza `resolve.dedupe` | **Accolto**: `heic2any` in `dedupe` |
| Architettura Laravel | FilePond valida `maxFileSize` prima del transform: 4 MB con limite 10 MB passa | Confermato, `maxSize` resta 10 MB |
| Architettura Laravel | Forzare l'output JPEG di FilePond (`imageTransformOutputMimeType`) per i PNG grandi | **Non applicabile**: Filament 5.10 non espone l'opzione (cercata in `FileUpload.php` e `file-upload.js`). Rischio residuo: PNG 2048 px oltre 2 MB, raro da fotocamera |
| Architettura Laravel | Il canvas perde il GPS, che serve a localizzare | **Scartato**: il server lo toglie gia' apposta (`StripTicketPhotoMetadataListener`, privacy); la posizione arriva dal passo indirizzo |
| UX mobile | Due pulsanti giusti: su Android con `application/pdf` in `accept` la voce Fotocamera spesso non compare | Accolto |
| UX mobile | Togliere HEIC/HEIF da `accept` di "Scegli file": se dichiarati, iOS consegna HEIC; se no, li converte in JPEG da solo | **Accolto**. `heic2any` resta solo come rete per HEIC da desktop/Android |
| UX mobile | Niente `multiple` sull'input fotocamera (uno scatto per tocco) | Accolto |
| UX mobile | Accessibilita': `role="group"` + `aria-labelledby`, input nascosti fuori dal Tab (`tabindex="-1"`, `aria-hidden`), via l'`aria-label` che copre il testo visibile (WCAG 2.5.3) | Accolto |
| UX mobile | Memoria: liberare il canvas dopo ogni foto (`width = height = 0`) | Accolto |
| Sessione parallela (story [camera-photo-upload-component](domain-16.md#camera-photo-upload-component-story-72608dc717)) | **Collisione 17:30**: le due sessioni hanno toccato `TicketForm` insieme. Oggi il campo e' `CameraPhotoUpload::make('images')` (Media, default 1920 `contain`, no upscale, nomi non deprecati) **piu'** le 4 chiamate inline `imageResize*` 2048 di questa story, che vincono perche' vengono dopo | Da decidere qui: proposta = togliere le 4 chiamate inline (PHPStan: 4 errori `Call to deprecated method imageResize*()` alla riga 337) e lasciare il componente |
| Sessione parallela | **Misura** col `file-upload.js` vero di Filament 5.10 (qualita' JPEG non configurabile, circa 0,92), foto 4000x3000 9,9 MB caso peggiore: 2048 px = **1,84 MB**, 1920 px = **1,51 MB**. Con l'overhead multipart 2048 sta a ridosso dei 2 MB | Proposta: 1920 anche in `camera-image.js` per avere un solo numero (`CameraPhotoUpload::MAX_SIDE`) |
| Sessione parallela | Resize globale (`FileUpload::configureUsing`) misurato e scartato: SVG riscritti, GIF animate diventano PNG, PNG piccoli ingrassano. Dettagli: [camera-photo-upload-research.md](../camera-photo-upload-research.md) | Coerente con questa story (opt-in) |
| Sessione parallela | `maxSize` limitato al limite del server: **misurato** che FilePond scarta l'originale da 9,9 MB prima del resize | Coerente con questa story (`maxSize` resta 10 MB) |
| Utente | «forse installando imagick era piu' semplice» | No per il 413: nginx rifiuta il corpo prima che PHP lo veda, e serve root. Si' come miglioramento per HEIC lato server (GD non legge HEIC) insieme all'aumento del limite in Ploi |

## Imagick (richiesta dell'utente durante il lavoro)

Il server ha Imagick 6.9.12 con HEIC, HEIF, AVIF e WEBP; e' gia' il `image_driver` di Media Library.
Ipotesi: passare `StripImageMetadataAction` (Media) da GD a Imagick per non sforare il `memory_limit` FPM (128 MB) con foto da 48 MP.
Misura (JPEG 8000x6000, EXIF Orientation=6, `memory_limit=128M`): **GD** ok in 11,8 s, picco PHP 59 MB; **Imagick** ok in 19,4 s, picco 59 MB.
Entrambi ruotano e tolgono l'EXIF. La libgd di sistema alloca fuori dal `memory_limit`: l'ipotesi e' falsa, la modifica e' stata annullata.
Dove Imagick servirebbe davvero: convertire HEIC sul server (GD non lo legge) e togliere `heic2any` (1,35 MB di JS) dal client.
Richiede di ammettere `image/heic` nella collezione `attachments` e convertire prima del salvataggio: decisione rimandata all'utente.

## Fusione con la story parallela (2026-10-27, 18:00)

Accolta la proposta della sessione parallela: un solo numero e un solo componente.
- `TicketForm`: tolte le 4 chiamate inline 2048; resta `CameraPhotoUpload::make('images')`.
- `dc-file-upload`: `maxSide` = `$getAutomaticallyResizeImagesWidth()` del campo (fallback `CameraPhotoUpload::MAX_SIDE`), passato a `normalize(file, { maxSide })`.
- `camera-image.js`: default 1920.
- Punto 9 della loro discussione (stato "Preparazione foto" + `error_prepare` in it, en, de, es): implementato qui, la voce compare prima della riduzione;
  una voce tolta mentre si riduce non parte.
- Test: `TicketFormImagesUploadTypesTest` verifica `CameraPhotoUpload` e `MAX_SIDE`; le stringhe dei test di render seguono la nuova chiamata.

Prova del componente Alpine **vero** (attributo `x-data` estratto dal render, Chrome headless iPhone 13, `$wire` simulato):
foto 11,61 MB, PDF 3 KB e GIF in un'unica scelta: stato `preparing` subito; foto inviata a 1,06 MB, 1920x1440, `image/jpeg`;
PDF inviato intatto; GIF rifiutato con «Formato non consentito». Build ricompilata: `maxSide=1920` nel bundle.

## Verifica

- Render reale del widget (`Livewire::test(CreateTicketWizardWidget::class)->html()` via tinker, app di produzione, sola lettura):
  input fotocamera `capture=environment`, `accept=image/*`, senza `multiple`; input file `accept=image/jpeg,image/png,application/pdf`, `multiple`;
  entrambi `tabindex=-1`; gruppo `role=group` con `aria-labelledby`; testi "Scatta una foto" e "Scegli file"; aiuto invariato.
- Campo admin: `contain`, `2048`, `2048`, upscale `false` (getter Filament).
- `camera-image.js` in Chrome headless 155, profilo iPhone 13: JPEG 4000x3000 rumore da 11,28 MB con EXIF Orientation=6 diventa
  1,61 MB, 1536x2048, `image/jpeg`, riquadro rosso in alto a destra (rotazione corretta), 2,9 s. PDF restituito intatto. `a.HEIC` riconosciuto.
- Build del tema (`npm run build`): `window.MediaCameraImage` in `app-*.js`; `heic2any` solo in `vendor-image-conversion-*.js`,
  import dinamico (manifest: `dynamicImports`).
- PHPStan sui 4 file PHP toccati: 0 errori. Pint: passed. `php -l` sulle 4 traduzioni: ok.
- Pest **non eseguibile** su questo server (`.env.testing` usa l'utente DB `marco` della macchina dev, `SQLSTATE[HY000] [1045]`): 14 test falliscono
  al bootstrap, prima delle asserzioni. Test aggiornati per CI: `CreateTicketWizardDataStepTest`, `WizardUploadHelpTextTest`, `TicketFormImagesUploadTypesTest`.
- Non verificato: prova su iPhone e Android reali (menu della fotocamera e della galleria), HEIC reale.

## Prossimi passi

- **nginx ancora a 2 MB.** Alle 17:30 del 2026-10-27 PHP e' passato a 20 MB (`upload_max_filesize`, `post_max_size`, FPM e CLI), ma
  `/etc/nginx/conf.d/upload.conf` dice ancora `client_max_body_size 2M`. Il client ora controlla 10 MB (regola del campo): un PDF da 3-10 MB
  passa il browser e muore con 413. Le foto no, perche' vengono ridotte sotto 2 MB. Da Ploi alzare anche nginx a 20 MB (serve root).
- Decidere sulla conversione HEIC con Imagick sul server (vedi sopra).

## Aggiornamento (2026-10-27 17:42, sessione camera-photo-upload-component)

Il commit `354ef7b492` (componente `CameraPhotoUpload`) ha incluso per errore la cancellazione **gia' in stage** di
`Themes/Sixteen/resources/js/components/camera-upload.js` fatta da questa story. Working tree invariato (il file era gia' cancellato
su disco), ma in git la cancellazione precede l'aggiunta di `Modules/Media/resources/js/camera-image.js`, ancora non tracciato.
Forward-only: nessun revert. Va chiuso committando `camera-image.js` con il resto di questa story.


---

## Fonte: `docs/stories/0054-media-module-bmad-setup.story.md`

---
updated: 2026-12-16
type: epic-story
title: Media Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Media
---

# Media Module BMAD Setup

## Overview
Initial BMAD documentation setup for the Media module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/Media/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on Media module
- [ ] Pint --dirty passes

## Notes
Module has 2 Controllers and 4 Service directories that may need refactoring.

---

## Fonte: `docs/stories/0055-phpstan-ignore-removal.story.md`

---
title: "Modulo Media: rimozione di @phpstan-ignore dalla causa radice"
type: story
module: Media
status: review
created: 2026-10-30
updated: 2026-10-30
tags: [phpstan, qualita, intervention-image, filament, ffmpeg]
qmd: "phpstan-ignore Media Merge S3Test TemporaryUpload ConvertVideo"
---

# Modulo Media: rimozione di @phpstan-ignore dalla causa radice

La regola del progetto e' «mai `@phpstan-ignore`, mai baseline». In `Modules/Media/app` c'erano 14 annotazioni in 5 file. Ne sono state tolte 12 correggendo la causa; 2 restano (vedi sotto).

## Esito

| File | Prima | Dopo | Correzione |
|---|---|---|---|
| `Actions/Image/Merge.php` | 6 | 0 | Le chiamate `read()`, `create()`, `place()` sono l'API di Intervention Image v3. La versione installata e' la 4.4.0, dove quei metodi non esistono: l'annotazione nascondeva un errore che avrebbe fatto fallire l'azione a runtime. Ora usa `decodePath()`, `createImage()`, `insert($img, $x, $y, $allineamento)`. Tolti anche i `@var` inline, ora inutili perche' i metodi sono tipizzati. |
| `Filament/Clusters/Test/Pages/S3Test.php` | 5 | 0 | `$this->form` e' una proprieta' magica di Filament. Dichiarata con `@property Schema $form` nel docblock di classe, come in Cms `Breadcrumb`, `Footer`, `Headernav`. |
| `Models/TemporaryUpload.php` | 1 | 0 | `config('media-library.media_model')` e' una `string` e non permette `::query()` tipizzato. Aggiunto `Assert::isAOf($mediaModelClass, Media::class)`, che restringe a `class-string<Media>`. Tolto il `@var` inline. |
| `Actions/Video/ConvertVideoByConvertDataAction.php` | 1 | 1 | Non rimosso, vedi sotto. |
| `Actions/Video/ConvertVideoByMediaConvertAction.php` | 1 | 1 | Non rimosso, vedi sotto. |

Totale: 14 prima, 2 dopo.

Verifica per file: `./vendor/bin/phpstan analyse <file> --memory-limit=-1 --no-progress` ha dato `[OK] No errors` su `Merge.php`, `S3Test.php` e `TemporaryUpload.php`. Gli altri due file sono tornati allo stato originale.

## Non rimosso (con motivo)

`ConvertVideoByConvertDataAction.php:47` e `ConvertVideoByMediaConvertAction.php:55`, identificatore `method.notFound`.

- Il pacchetto `protonemedia/laravel-ffmpeg` dichiara `@mixin PHPFFMpeg` su `MediaExporter`. `addFilter()` e' un metodo del driver con ritorno `self`, quindi PHPStan vede il tipo del driver e non trova `save()`. A runtime `__call` restituisce l'exporter.
- Separare `addFilter()` dalla catena (`$exporter->addFilter(...); $exporter->save(...)`) risolve `method.notFound`, ma porta alla luce l'errore vero: `MediaExporter::save(?string $path = null)` accetta un solo argomento, mentre il codice passa anche `$formatInstance`. Quel secondo argomento viene ignorato, quindi il formato WebM non e' mai applicato (l'exporter usa `NullFormat`).
- Le due correzioni possibili cambiano il comportamento: usare `->inFormat($formatInstance)` cambia il comando ffmpeg; togliere l'argomento lascia `$format` e `$formatInstance` come codice morto e nasconde il difetto. In piu' `new $format` crea un'istanza nuova con i codec predefiniti e perde bitrate e codec di `ConvertData::getFFMpegFormat()`.
- Serve una decisione di prodotto: quale formato deve ricevere la conversione. Poi si applica `inFormat()` con l'istanza di `getFFMpegFormat()` e si tolgono le due annotazioni.

## Non verificato

- Nessun test Pest eseguito (il database di test contiene dati reali), nessuna conversione immagine o video, nessuna chiamata a S3.
- `Merge::handle()` e `Merge::execute()` non sono stati eseguiti con immagini vere: il passaggio da `place()` a `insert()` e' stato verificato leggendo la firma di Intervention 4.4.0 (stessi punto di ancoraggio e offset, argomenti in ordine diverso).
- `Assert::isAOf` in `TemporaryUpload::findByMediaUuid()` lancia un'eccezione se la configurazione indica una classe che non e' un `Media`. Con la configurazione attuale (`Modules\Media\Models\Media`) non cambia nulla.
- `Modules/Media/composer.json` richiede `intervention/image: *`: con una v3 reinstallata `Merge.php` andrebbe riadattato.
- Non e' stato lanciato PHPStan sull'intero modulo (lo fa il coordinatore).


---

## Fonte: `docs/stories/0056-placeholder-translations-cleanup.story.md`

---
qmd: "media stories placeholder translations cleanup story md"
type: story
slug: placeholder-translations-cleanup
title: "Via le traduzioni segnaposto dai file di lingua"
status: done
created: 2026-11-10
updated: 2026-11-10
related:
  - "../../../Lang/docs/stories/0063-placeholder-translations.story.md"
---

# Via le traduzioni segnaposto dai file di lingua

Rimosse le voci `helper_text`, `placeholder`, `description`, `tooltip`, `label`, `heading` e `hint` uguali al nome del
campo. Le aveva scritte il salvataggio automatico delle chiavi mancanti (`AutoLabelAction`, solo in locale) e
comparivano in produzione come testo sotto e dentro i campi. Eliminati anche i file `.php` senza nome.

Strumento: `php artisan lang:clean-placeholders {Modulo} [--dry-run]` (modulo Lang). Tocca solo i file di soli
dati: quelli che chiamano funzioni restano come sono.


---

## Fonte: `docs/stories/0057-audit-qualita.story.md`

---
title: "Audit qualita' modulo Media"
type: story
status: in-review
module: Media
created: 2026-11-19
updated: 2026-11-19
issues: ["laraxot/base_techplanner_fila5#64"]
tags: [audit, qualita, docs, phpstan, pest]
---

# Audit qualita' — modulo Media

Story BMAD dell'audit di qualita' coordinato nella issue
[#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Ambito: solo `Modules/Media` (documentazione e `app/`).

## Baseline e risultato

| Verifica | Prima | Dopo |
|---|---|---|
| PHPStan max (`Modules/Media`) | 0 errori | 0 errori |
| Pest (`Modules/Media/tests`) | 14 falliti / 286 passati / 5 skipped / 2 todo | 14 falliti / 286 passati / 5 skipped / 2 todo |
| Occorrenze `mixed` in `app/` | 60 | 58 |

## Documentazione

- File `.md` con data/timestamp nel nome: 6 rinominati, 2 uniti al file canonico
  omonimo (contenuto unico conservato sotto "Contenuto unito da ..."), 2 rimossi perche' vuoti
  o gia' contenuti nel canonico. La data originale e' ora nel frontmatter `created:`.
- Duplicati esatti (contenuto identico) rimossi: 35; tenuta la copia meglio collocata
  (no `archive/`, `raw/`, suffissi `-1`/`_1`, maiuscole o underscore) e link interni aggiornati.
- `docs/index.md` (indice canonico): aggiunta la sezione "Mappa delle cartelle" con link relativi
  a tutte le aree; link rotti agli altri moduli corretti dove la destinazione era determinabile.

## Codice (`app/`)

- `Actions/Diagnostic/S3/TestCloudFrontConnectionAction.php`: `incompleteConfiguration(mixed, mixed, mixed)` sostituito da `incompleteConfiguration(list<string> $missing)` con array shape di ritorno; il calcolo delle chiavi mancanti e' fatto una sola volta
- Rimosso `Actions/Image/SvgExistsAction.to_xot` (file morto, la versione attiva e' `SvgExistsAction.php`; Xot ha la sua)

## Scoperte da gestire (non risolte in questo audit)

- Le azioni `Diagnostic/S3/*` restituiscono `array<string, mixed>`: introdurre una Data `DiagnosticResultData` (title/status/data) per tiparle
- Due `AddAttachmentAction` e due `MediaRelationManager` (Filament/ e HasMediaResource/) entrambi referenziati: da unificare
- Nell'indice restano link rotti verso file mai esistiti o di altri progetti: da rivedere a mano.
- `docs/` contiene ancora `INDEX.md`, `README.md` e `index.md` affiancati (collisione su filesystem
  case-insensitive): da consolidare in un solo indice con decisione condivisa.

## Criteri di accettazione

- [x] PHPStan max a 0 errori senza ignore/baseline
- [x] Nessun `.md` con data nel nome
- [x] Nessun duplicato esatto in `docs/`
- [x] Test Pest non peggiorati
- [ ] Punti aperti sopra risolti


---

## Fonte: `docs/stories/0058-media-sync-marker-repair.story.md`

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

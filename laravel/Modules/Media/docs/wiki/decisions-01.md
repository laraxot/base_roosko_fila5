# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed            # proposed | accepted | rejected | deprecated | superseded
superseded_by:              # solo se status: superseded, nome file dell'ADR che lo sostituisce
created: AAAA-MM-GG
updated: AAAA-MM-GG
module: Media
decision-makers: [<chi decide>]
qmd: "0000 template adr MADR NNNN-slug"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md · formato MADR breve in italiano.
     Il basename inizia con NNNN- (es. 0006-...). Eccezioni: README.md, index.md, 0000-template.md.
     Scrivi un ADR solo se la decisione e' difficile da invertire, sorprendente e frutto di un trade-off reale.
     Le intestazioni qui sotto sono quelle controllate da Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php. -->

# <!-- Titolo: il problema risolto e la soluzione scelta -->

## Contesto

<!-- 2-3 frasi con i fatti e i vincoli. Chiudi con la domanda a cui la decisione risponde. -->

## Driver della decisione

- <!-- forza o vincolo che pesa sulla scelta -->

## Alternative scartate

- <!-- opzione scartata e motivo -->

## Decisione

<!-- Cosa si fa, in concreto, e dove sta nel codice (file e riga). -->

## Conseguenze

- Buono: <!-- ... -->
- Cattivo: <!-- ... -->

## Conferma

<!-- Come si controlla che il codice rispetti la decisione. Una sola delle tre, ma vera:
     - un test esistente (percorso verificato) e il comando da `laravel/`: `vendor/bin/pest Modules/Media/tests/<percorso>`;
     - un comando eseguibile da `laravel/` con l'esito atteso;
     - una regola di review.
     Se oggi non esiste nessuna conferma: «Nessuna conferma automatica oggi; proposta: ...». Mai inventare un test. -->

<!-- ## Stato attuale
     Aggiungi questa sezione solo se il codice di oggi contraddice la decisione: cosa fa davvero (file e riga). -->


---

## Fonte: `docs/adr/0001-upload-temporanei-con-percorso-scopato-e-policy.md`

---
title: "ADR — Upload temporanei con percorso scopato e policy"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Media
decision-makers: [Media]
qmd: "0001 upload temporanei percorso scopato policy"
---

# ADR: upload temporanei con percorso scoped e policy

## Contesto

Gli upload temporanei possono esistere prima dell'associazione definitiva a
un modello e possono avere originale, conversione e versione responsive. Il
percorso non deve collidere tra media e non deve confondere il file originale
con i derivati; l'accesso ai record deve restare governato da policy.

Domanda: come si costruisce il percorso di un upload temporaneo e chi puo' agire sul record?

## Driver della decisione

- Separare i tre scopi di storage senza duplicare la logica del percorso.
- Rendere il percorso deterministico rispetto all'identità del media, non al
  nome fornito dal client.
- Applicare permessi espliciti sia a `media.*` sia a `temporary_upload.*`.

## Alternative scartate

- Usare il nome originale o una cartella pubblica: collisioni e maggiore
  esposizione del contenuto.
- Mettere originali e derivati nella stessa posizione: impossibile distinguere
  chiaramente i cicli di elaborazione.
- Affidarsi soltanto a controlli nella UI Filament: le policy devono coprire
  anche chiamate e risorse non originate dalla UI.

## Decisione

`GenerateTemporaryUploadPathAction` genera percorsi sotto `tmp/` usando
`media->uuid` e id, con suffissi distinti per `original`, `conversion` e
`responsive`. `MediaPolicy` e `TemporaryUploadPolicy` autorizzano le azioni
tramite i rispettivi permessi CRUD; `super-admin` e `media::admin` hanno il
bypass previsto dalla policy base. La validazione degli upload diretti richiede
UUID, chiave, bucket, nome, tipo MIME e dimensione.

## Conseguenze

- Buono: percorsi separati e riproducibili riducono collisioni e ambiguità tra
  file e conversioni.
- Buono: l'autorizzazione è applicata al modello, non solo al pannello.
- Cattivo: il percorso dipende dalla stabilità dell'identità del media e i
  temporanei richiedono una pulizia esplicita.
- Cattivo: il client deve fornire tutti i metadati richiesti per l'upload
  diretto.
- Cattivo: il percorso usa `md5`, elencato come debito `security` in `tests/Arch/debt.php`.

## Conferma

- Percorsi: `tests/Unit/Support/TemporaryUploadPathGeneratorTest.php`, con le invarianti `MEDIA-PATH-INV-2`..`4` del
  contratto [GenerateTemporaryUploadPathAction](contracts-01.md);
  da `laravel/`: `vendor/bin/pest Modules/Media/tests --group=MEDIA-PATH-INV-2`.
- Policy: `tests/Unit/MediaPolicyBehaviorTest.php` (bypass `super-admin` della policy base, permessi `media.*` e
  `temporary_upload.*`); `app/Models/Policies/MediaPolicy.php`, `app/Models/Policies/TemporaryUploadPolicy.php` e
  `app/Models/Policies/MediaBasePolicy.php:14-21` devono mantenere i permessi espliciti.
- Validazione dei metadati: `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php:14-29`; nessun test la
  prova davvero: `tests/Unit/MediaHighestMissCoverageTest.php:127-133` ne chiama `rules()` ma intercetta ogni `Throwable`,
  quindi passa anche se la chiamata fallisce.

## Stato attuale

Il codice di oggi non usa le parti della decisione che riguardano il flusso di upload (`rg` su `Modules/*/app`):

- `app/Actions/GenerateTemporaryUploadPathAction.php:11-55` non ha chiamanti in `app/`: la usano solo i test.
- `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php:12` non e' referenziata da nessuna rotta o classe di `app/`, `routes/` e `config/` (solo da quel test).

La decisione vale dunque per la classe e per le policy (queste ultime sono provate dai test), non per un flusso di
produzione che le attraversi. Se il flusso diretto su S3 viene attivato, i percorsi devono passare dall'Action.


---

## Fonte: `docs/adr/0002-camera-photo-browser-resize-opt-in.md`

---
title: "ADR — Le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload"
type: decision
module: Media
tags: [adr, media, upload, fotocamera, filepond, resize, mobile]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [Media]
related:
  - ../../app/Filament/Forms/Components/CameraPhotoUpload.php
  - ../../resources/js/camera-image.js
qmd: "camera photo browser resize opt foto"
---

# ADR: le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload

## Contesto

- Una foto da telefono pesa 3-10 MB; il server di riferimento accetta 2 MB per richiesta (nginx e PHP): HTTP 413 su
  `/livewire/upload-file` prima che PHP veda il file.
- Misura (story `../stories/0053-media-mobile-camera-upload.story.md`, `file-upload.js` di Filament 5.10): foto 4000x3000 da
  9,9 MB ridotta a 2048 px = 1,84 MB, a 1920 px = 1,51 MB.
- Applicare il resize di FilePond a ogni campo (`FileUpload::configureUsing`) e' stato misurato: riscrive gli SVG, appiattisce
  le GIF animate in PNG, ingrassa i PNG piccoli.

Domanda: come far passare le foto grandi senza toccare gli altri upload e senza dipendere dai limiti del server?

## Driver della decisione

- Le foto da fotocamera superano il limite di richiesta del server (HTTP 413 prima di PHP): il file va ridotto prima dell'invio.
- Gli altri upload (SVG, GIF animate, PNG piccoli, PDF) non devono cambiare: il resize globale e' stato misurato dannoso.
- Il limite di nginx non e' leggibile da PHP ([ADR 0003](decisions-01.md)): la soluzione non puo' basarsi su una configurazione del server.

## Alternative scartate

- Resize globale su ogni `FileUpload`: danni misurati su SVG, GIF e PNG piccoli.
- `filament-take-picture-field` / `getUserMedia`: anteprima a bassa risoluzione, permessi del browser, stato base64 nel
  payload Livewire (stesso limite di 2 MB), niente galleria ne' PDF.
- Upload a blocchi (Uppy): rotte e riassemblaggio in piu', un secondo flusso accanto a Livewire.
- Alzare il limite del server: utile e fuori dal codice (proprietario dell'hosting), ma non basta per foto da 10 MB su reti lente.
- `capture` sull'unico input: su Android e iOS apre solo la fotocamera, niente galleria ne' PDF.

## Decisione

- Pannello: campo `CameraPhotoUpload` (`app/Filament/Forms/Components/CameraPhotoUpload.php`, estende
  `XotBaseSpatieMediaLibraryFileUpload`) con resize FilePond `contain`, lato massimo `MAX_SIDE` = 2048 px
  (`CameraPhotoUpload.php:20`), senza upscale. E' **opt-in**: lo usa solo il campo che riceve foto.
- Front office: `resources/js/camera-image.js` (`window.MediaCameraImage.normalize(file)`) riduce e converte HEIC prima
  dell'upload; due pulsanti, "Scatta una foto" (`capture="environment"`) e "Scegli file" (galleria e PDF).
- `maxSize` del campo resta sul file originale (FilePond lo controlla prima del resize); la validazione server non cambia.

## Conseguenze

- Pro: foto sotto 2 MB senza cambiare il server; gli altri upload restano intatti.
- Contro: la riduzione dipende dal browser; un PNG grande a 2048 px puo' ancora superare 2 MB (FilePond di Filament 5.10 non
  permette di forzare l'output JPEG).
- Debito: il commento della classe (`CameraPhotoUpload.php:14`) e il test (`tests/Unit/Filament/CameraPhotoUploadTest.php:14`)
  citano `docs/camera-photo-upload-research.md`, che non esiste piu' nel modulo; le misure sono nella story. Due numeri
  divergenti: `CameraPhotoUpload::MAX_SIDE` = 2048, default di `normalize()` in `camera-image.js:71` = 1920 (il chiamante
  puo' passare `maxSide`); la story voleva un solo numero.

## Conferma

- `tests/Unit/Filament/CameraPhotoUploadTest.php`: resize `MAX_SIDE` x `MAX_SIDE`, modo `contain`, niente upscale
  (`shouldAutomaticallyUpscaleImagesWhenResizing()` falso), un campo puo' scegliere una misura propria; da `laravel/`: `vendor/bin/pest Modules/Media/tests/Unit/Filament/CameraPhotoUploadTest.php`
  (runner con DB isolato: `bashscripts/tools/pest-scratch-db.sh`).
- Nessun resize globale: `rg -n "configureUsing" Modules/*/app --glob '*.php' | rg -i "FileUpload"` dal dir `laravel/` non
  deve dare risultati (oggi vuoto); la regola resta anche una voce di review.


---

## Fonte: `docs/adr/0003-effective-upload-limit-in-web-request.md`

---
title: "ADR — Il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web"
type: decision
module: Media
tags: [adr, media, upload, livewire, php, limiti]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [Media]
related:
  - ../../app/Actions/Upload/GetEffectiveUploadLimitAction.php
  - ../../app/Filament/Pages/SettingPage.php
  - ../contracts/get-effective-upload-limit-action.md
qmd: "effective upload limit web request limite"
---

# ADR: il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web

## Contesto

- Su un upload Livewire si sommano tre limiti: PHP (`upload_max_filesize`, `post_max_size`), la regola Livewire
  `temporary_file_upload.rules` (`max:12288` KB se nulla) e il `maxSize()` del campo. Vince il piu' piccolo.
- Una foto da fotocamera (3-15 MB) falliva con `validation.uploaded` (422) perche' il campo prometteva 10 MB e il PHP del web
  server ne accettava 2: il form non vedeva mai il file e l'utente non capiva perche'.
- Il PHP da CLI legge un `php.ini` diverso da FPM o dal server che riceve l'upload: un valore calcolato in un comando o in un
  test non e' quello vero.

Domanda: quale numero mostrare e far rispettare a campi e impostazioni?

## Driver della decisione

- Il numero mostrato all'utente deve essere quello che l'upload accetta davvero, non quello che il campo promette.
- Il valore va letto dove vive il `php.ini` che riceve il file (la richiesta web), non nel CLI.
- Un solo punto di calcolo, riusabile da ogni campo e da ogni pagina di impostazioni.

## Alternative scartate

- Usare il solo `maxSize()` del campo: e' la causa del difetto (promette piu' di quanto PHP accetti).
- Leggere `ini_get` una volta e scriverlo in config: vale per il processo che lo legge (spesso il CLI), non per FPM.
- Alzare i limiti del server: azione del proprietario dell'hosting, non del codice; non elimina la discrepanza quando cambiano.

## Decisione

- `GetEffectiveUploadLimitAction` restituisce in byte `min(PHP * 0,9, regola Livewire, campo)`: il 10% di margine copre
  l'involucro multipart (boundary e altri campi).
- Si chiama dentro la richiesta web: `Filament/Pages/SettingPage.php:30` la usa come `maxValue` della dimensione massima
  degli allegati, cosi' un super-admin non puo' impostare piu' di quanto il server accetti; il campo di upload del front
  office la usa in `Modules/Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php:25`.
- Nginx `client_max_body_size` non e' visibile da PHP: per le foto resta la riduzione nel browser
  (ADR [camera-photo-browser-resize-opt-in](decisions-01.md)).

## Conseguenze

- Pro: il numero mostrato e' quello che passa davvero; un solo punto di calcolo.
- Contro: il limite di nginx resta invisibile; se e' sotto quello di PHP, l'errore e' un 413 prima di PHP.
- Chi aggiunge un campo di upload con `maxSize()` grande deve limitarlo con questa Action, non con un numero scritto a mano.
- Contro: il limite effettivo si applica quando il valore viene impostato in `SettingPage`; `GetAttachmentsSchemaAction`
  (usata da `XotBaseResource`) passa a `maxSize()` il valore salvato in `MediaConfigData` senza ricalcolarlo
  (`app/Actions/GetAttachmentsSchemaAction.php:38`): se il `php.ini` scende dopo il salvataggio, il campo promette di nuovo
  piu' di quanto PHP accetti.

## Conferma

- `tests/Unit/Actions/Upload/GetEffectiveUploadLimitActionTest.php`: mai oltre PHP*0,9, margine multipart, limite del campo
  piu' piccolo rispettato, regola Livewire (array e stringa); invarianti `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`, `-3` e `-4` del
  contratto [GetEffectiveUploadLimitAction](contracts-01.md); da `laravel/`:
  `vendor/bin/pest Modules/Media/tests --group=GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`.
- Il default di 12 MB senza regola Livewire non e' provato: il test «falls back to the Livewire default of 12 MB» asserisce
  solo `<= 12288 * 1024`, e il limite PHP puo' essere piu' basso (`GET-EFFECTIVE-UPLOAD-LIMIT-INV-2`, non dimostrata).


---

## Fonte: `docs/adr/0004-media-visibility-follows-owner.md`

---
title: "La visibilità dei media segue il record owner"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-11-26
module: Media
decision-makers: [Media]
qmd: "media visibility follows owner visibilità segue"
---

# La visibilità dei media segue il record owner

## Contesto

Gli allegati possono essere temporanei, privati, condivisi o pubblici e non costituiscono un dominio autonomo.

Domanda: chi decide se un file allegato e' visibile, il modulo Media o il record a cui e' allegato?

## Driver della decisione

- Evitare esposizione involontaria di dati allegati.

## Alternative scartate

- Rendere ogni upload pubblico per default.
- Delegare l'autorizzazione alla sola estensione MIME.

## Decisione

Media valida e conserva file tramite i contratti del record ospitante; ownership e policy del dominio owner determinano la visibilità.

## Conseguenze

Gli allegati rispettano il contesto applicativo; ogni integrazione deve verificare ownership, MIME, dimensione e storage.

## Conferma

Nessuna conferma automatica oggi: `tests/Unit/MediaPolicyBehaviorTest.php` prova i permessi `media.*` della policy, non la
derivazione della visibilità dal record owner. Proposta: un test che, per un `Media` collegato a un record la cui policy
nega la lettura, fallisca se `MediaPolicy::view` risponde sì; fino ad allora, voce di review su ogni nuovo campo di upload.

## Stato attuale

Il codice di `Modules/Media/app` non deriva la visibilità dal record owner (verificato con `rg -n visibility app`):

- `app/Actions/GetAttachmentsSchemaAction.php:39` imposta `->visibility('public')` su ogni campo allegato, qualunque sia il record.
- `app/Filament/Actions/AddAttachmentAction.php:57` e `app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php:61`
  impostano invece `->visibility('private')`: due scelte fisse e opposte, non una regola.
- `app/Models/Policies/MediaPolicy.php:23-26` autorizza `view` con il solo permesso `media.view`, senza guardare il record owner.
- `app/Actions/Stream/StreamVideoAction.php:75-79` confronta `created_by` del media con l'utente (chi ha caricato, non chi possiede il
  record), e solo se riceve un `Media`.
- Il disco predefinito di Media Library e' `public` (`config/local/fixcity/media-library.php:34`).

Resta valida come direzione, non come comportamento: la visibilità oggi la sceglie ogni punto di ingresso. Nessun ADR la
sostituisce; la decisione se confermarla (e implementarla) o riscriverla spetta al proprietario del modulo.


---

## Fonte: `docs/adr/0005-strip-image-metadata-server-side.md`

---
title: "ADR — I metadati delle foto si tolgono sul server ri-codificando con GD"
type: decision
module: Media
tags: [adr, media, privacy, exif, gps, gd, imagick]
created: 2026-11-24
updated: 2026-11-26
status: accepted
decision-makers: [Media]
related:
  - ../../app/Actions/Image/StripImageMetadataAction.php
  - ../contracts/strip-image-metadata-action.md
qmd: "strip image metadata server side metadati"
---

# ADR: i metadati delle foto si tolgono sul server ri-codificando con GD

## Contesto

- Una foto da telefono porta nell'Exif la posizione GPS, il modello del dispositivo e la data; un PNG puo' portare testo e
  XMP. Allegata a una segnalazione pubblica, rivela dove abita o si trovava chi l'ha scattata.
- La riduzione nel browser (canvas, `camera-image.js`) perde gia' l'Exif, ma non copre tutti i percorsi: upload senza
  riduzione, client diversi, PDF e immagini piccole che non vengono ridotte.
- Misura nella story `../stories/0053-media-mobile-camera-upload.story.md` (JPEG 8000x6000, Orientation=6, `memory_limit=128M`):
  GD ok in 11,8 s con picco PHP 59 MB; Imagick ok in 19,4 s con lo stesso picco. Entrambi ruotano e tolgono l'Exif.

Domanda: dove e con quale libreria garantire che nessun metadato resti nel file salvato?

## Driver della decisione

- Il server riceve cio' che il client manda: la garanzia di privacy non puo' dipendere dal browser.
- Nessuna dipendenza di sistema in piu': Intervention Image con GD e' gia' installata.
- L'orientamento della foto deve restare corretto dopo la rimozione dell'Exif.
- Tempi e memoria entro `memory_limit` su foto da 48 MP.

## Alternative scartate

- Affidarsi alla riduzione nel browser: non e' una garanzia, il server riceve cio' che il client manda.
- Imagick: misurato piu' lento (19,4 s contro 11,8 s) e con lo stesso picco di memoria; l'ipotesi che servisse per restare
  sotto `memory_limit` era falsa (libgd alloca fuori dal limite PHP). Resta utile solo per leggere HEIC sul server.
- Togliere solo i tag Exif senza ri-codificare (exiftool, riscrittura dei segmenti APP1): una dipendenza di sistema in piu' e
  il rischio di lasciare blocchi che non si conoscono (XMP, chunk PNG); la ri-codifica porta via tutto cio' che non e' pixel.
- Tenere l'originale con i metadati in un disco privato: e' proprio il dato da non conservare.

## Decisione

- `StripImageMetadataAction` (`app/Actions/Image/`) riscrive l'originale sul suo disco: Intervention Image con driver GD
  decodifica (applicando l'orientamento Exif ai pixel) e ri-codifica con `strip: true` (JPEG qualita' 90, PNG).
- Solo `image/jpeg` e `image/png`, scelti dal `mime_type` del record; ogni altro tipo resta intatto.
- Aggiorna `size` sul record. La chiama il modulo del progetto ospite dopo il salvataggio della foto: in FixCity il listener
  `Modules\Fixcity\Listeners\StripTicketPhotoMetadataListener`, registrato su `MediaHasBeenAddedEvent`
  (`Modules/Fixcity/app/Providers/EventServiceProvider.php:29`) e attivo solo per i media di un `Ticket`.

## Conseguenze

- Pro: il file salvato porta solo pixel; l'orientamento resta corretto anche per viewer che ignorano l'Exif.
- Contro: ri-codifica JPEG con perdita (qualita' 90); GD non legge HEIC, che quindi non e' gestito.
- Le conversioni gia' generate prima della chiamata non vengono riscritte: chiamarla prima di generarle.
- Un'immagine che GD non sa decodificare fa lanciare l'Action: in FixCity la blocca a monte `TicketForm::decodableImageRule()`
  (`Modules/Fixcity/app/Filament/Resources/TicketResource/Schemas/TicketForm.php:243`).

## Conferma

- `tests/Unit/Actions/Image/StripImageMetadataActionTest.php`, invarianti `MEDIA-STRIP-INV-1`..`5` del contratto
  [StripImageMetadataAction](contracts-01.md): fixture con GPS e Orientation=6 costruite byte per
  byte, controllo che il GPS ci fosse prima, PNG con `tEXt`/`iTXt`, PDF intatto, caso di controllo sul mime. Da `laravel/`:
  `vendor/bin/pest Modules/Media/tests --group=MEDIA-STRIP-INV-1` (runner con DB isolato: `bashscripts/tools/pest-scratch-db.sh`).
- La registrazione del listener in FixCity non ha una conferma automatica citata qui: voce di review su ogni nuovo percorso
  di upload di foto verso un record che non passa da `MediaHasBeenAddedEvent`.


---

## Fonte: `docs/adr/0006-upload-temporanei-con-percorso-scopato-e-policy.md`

---
title: "ADR — Upload temporanei con percorso scoping e policy (copia superseded)"
type: stub
status: "superseded by ADR-0001"
created: 2026-11-23
updated: 2026-11-23
module: Media
qmd: "upload temporanei percorso scopato policy scoping"
---

Superseded da [0001-upload-temporanei-con-percorso-scopato-e-policy.md](decisions-01.md).


# ADR: upload temporanei con percorso scoped e policy

## Contesto

Gli upload temporanei possono esistere prima dell'associazione definitiva a
un modello e possono avere originale, conversione e versione responsive. Il
percorso non deve collidere tra media e non deve confondere il file originale
con i derivati; l'accesso ai record deve restare governato da policy.

## Driver

- Separare i tre scopi di storage senza duplicare la logica del percorso.
- Rendere il percorso deterministico rispetto all'identità del media, non al
  nome fornito dal client.
- Applicare permessi espliciti sia a `media.*` sia a `temporary_upload.*`.

## Alternative scartate

- Usare il nome originale o una cartella pubblica: collisioni e maggiore
  esposizione del contenuto.
- Mettere originali e derivati nella stessa posizione: impossibile distinguere
  chiaramente i cicli di elaborazione.
- Affidarsi soltanto a controlli nella UI Filament: le policy devono coprire
  anche chiamate e risorse non originate dalla UI.

## Decisione

`GenerateTemporaryUploadPathAction` genera percorsi sotto `tmp/` usando
`media->uuid` e id, con suffissi distinti per `original`, `conversion` e
`responsive`. `MediaPolicy` e `TemporaryUploadPolicy` autorizzano le azioni
tramite i rispettivi permessi CRUD; `super-admin` e `media::admin` hanno il
bypass previsto dalla policy base. La validazione degli upload diretti richiede
UUID, chiave, bucket, nome, tipo MIME e dimensione.

## Conseguenze

- Buono: percorsi separati e riproducibili riducono collisioni e ambiguità tra
  file e conversioni.
- Buono: l'autorizzazione è applicata al modello, non solo al pannello.
- Cattivo: il percorso dipende dalla stabilità dell'identità del media e i
  temporanei richiedono una pulizia esplicita.
- Cattivo: il client deve fornire tutti i metadati richiesti per l'upload
  diretto.

## Conferma

- `app/Actions/GenerateTemporaryUploadPathAction.php:11-49` deve mantenere
  base `tmp/` e separazione per scopo.
- `app/Models/Policies/MediaPolicy.php:13-67` e
  `app/Models/Policies/TemporaryUploadPolicy.php:15-65` devono mantenere i
  permessi espliciti.
- `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php:12-29`
  deve mantenere la validazione dei metadati.
- Verificare `tests/Unit/Support/TemporaryUploadPathGeneratorTest.php` e
  `tests/Unit/MediaPolicyBehaviorTest.php`.

## Verifica

- `Modules/Media/tests/Unit/Support/TemporaryUploadPathGeneratorTest.php`: percorsi generati sotto `tmp/` con suffisso
  per scopo.
- `Modules/Media/tests/Unit/MediaPolicyBehaviorTest.php`: `MediaPolicy` e `TemporaryUploadPolicy` negano senza i
  permessi `media.*` / `temporary_upload.*` e concedono con essi; `super-admin` passa da `before()`.
- Validazione dei metadati di `Modules/Media/app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php`:
  `Modules/Media/tests/Unit/MediaHighestMissCoverageTest.php` controlla solo che `rules()` dichiari la chiave `key`;
  le altre regole (UUID, bucket, nome, MIME, dimensione) restano a revisione del codice.


---

## Fonte: `docs/adr/README.md`

---
title: "Architecture Decision Records — Media"
type: index
module: Media
tags: [adr, decisioni]
created: 2026-11-18
updated: 2026-12-08
qmd: "media architecture decision records formato adr decisione contesto alternative scartate conseguenze conferma decisioni readme"
---

# Architecture Decision Records — Media

Il **perche'** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate e una conferma
ripetibile. Un ADR si scrive solo per una scelta difficile da invertire, sorprendente e con un trade-off reale.
Il nome del file e' `NNNN-argomento.md`, senza date (la data sta nella frontmatter). Modello: [0000-template](decisions-01.md);
regole condivise: [Xot ADR](../../../Xot/docs/adr/README.md). Le intestazioni sono controllate da
`Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

Leggili prima di: cambiare un limite di upload, aggiungere un campo che riceve foto, toccare il trattamento delle immagini
salvate o "semplificare" la ri-codifica con un'altra libreria.

## Formato

Frontmatter: `title`, `type: decision`, `status` (`proposed`, `accepted`, `rejected`, `deprecated`, `superseded` con
`superseded_by`), `created`, `updated`, `module`, `decision-makers`. Sezioni `##` in quest'ordine: `Contesto`,
`Driver della decisione`, `Alternative scartate`, `Decisione`, `Conseguenze`, `Conferma`. Se il codice di oggi contraddice
la decisione si aggiunge `Stato attuale` con file e riga; non si riscrive la storia. Chi cambia una decisione scrive un nuovo
ADR e segna il vecchio `superseded`.

## Decisioni

| ADR | Stato | Scopo | Conferma oggi |
|---|---|---|---|
| [0001](decisions-01.md) | accepted | Percorso `tmp/` scopato per gli upload temporanei e policy `media.*`/`temporary_upload.*`. Ha `Stato attuale`: l'Action dei percorsi e la Request S3 non hanno chiamanti. | Test percorsi (`MEDIA-PATH-INV-2`..`4`) e policy; la Request non e' provata. |
| [0002](decisions-01.md) | accepted | Foto da fotocamera ridotte nel browser con un campo dedicato (`CameraPhotoUpload`), non su ogni `FileUpload`. | `CameraPhotoUploadTest` e `rg configureUsing`. |
| [0003](decisions-01.md) | accepted | Limite di upload annunciato = minimo tra PHP, Livewire e campo, letto nella richiesta web. | `GetEffectiveUploadLimitActionTest` (`GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`, `-3`, `-4`); il default 12 MB non e' provato. |
| [0004](decisions-01.md) | accepted | La visibilita' dei media segue il record owner. Ha `Stato attuale`: il codice non la implementa, ogni punto di ingresso fissa la sua. | Nessuna conferma automatica; proposta nel file. |
| [0005](decisions-01.md) | accepted | Metadati Exif/GPS tolti sul server ri-codificando con GD (`StripImageMetadataAction`). | `StripImageMetadataActionTest` (`MEDIA-STRIP-INV-1`..`5`). |
| [0006](decisions-01.md) | superseded da 0001 | Doppione numerato di 0001. | — |
| [upload-temporanei-con-percorso-scopato-e-policy](decisions-01.md) | accepted nel file | Copia senza numero di 0001. | — |
| [camera-photo-browser-resize-opt-in](decisions-01.md) | accepted nel file | Copia senza numero di 0002. | — |
| [effective-upload-limit-in-web-request](decisions-01.md) | accepted nel file | Copia senza numero di 0003. | — |
| [media-visibility-follows-owner](decisions-01.md) | accepted nel file | Copia senza numero di 0004, tenuta per non rompere i link. | — |
| [strip-image-metadata-server-side](decisions-01.md) | accepted nel file | Copia senza numero di 0005. | — |
| [0000-template](decisions-01.md) | — | Modello per un nuovo ADR. | — |

## Stato di copertura

- 5 ADR numerati vivi (0006 e le copie senza numero non sono contati), tutti con le sei sezioni; 4 con una conferma automatica (0001, 0002, 0003, 0005), 1 senza (0004).
- Decisioni che il codice contraddice o non usa: 0001 (flusso di upload non collegato) e 0004 (visibilita' decisa nei singoli punti).
  Vanno riviste dal proprietario del modulo.

## Da ripulire (richiede una decisione umana)

- `0004-media-visibility-follows-owner.md` duplica 0004: proposta, eliminarlo dopo aver aggiornato i link in `index.md`. Lo stesso vale per 0006 e per le altre copie senza numero (verificato il 2026-12-08).
- `index.md` ripete l'elenco di questo README: proposta, tenere questo README e togliere l'altro; fino ad allora è allineato a questa tabella.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Media** (repository Git `module_media_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Upload temporanei con percorso scoping e policy (copia superseded)](decisions-01.md) — superseded by ADR-0001
- [ADR — Le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload](decisions-01.md) — superseded
- [ADR — Il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web](decisions-01.md) — superseded
- [INDEX ADR — Media](decisions-01.md) — active
- [ADR — La visibilità dei media segue il record owner](decisions-01.md) — superseded
- [ADR — I metadati delle foto si tolgono sul server ri-codificando con GD](decisions-01.md) — superseded
- [ADR — Upload temporanei con percorso scoping e policy](decisions-01.md) — superseded


---

## Fonte: `docs/adr/camera-photo-browser-resize-opt-in.md`

---
title: "ADR — Le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload"
type: stub
module: Media
tags: [adr, media, upload, fotocamera, filepond, resize, mobile]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Filament/Forms/Components/CameraPhotoUpload.php
  - ../../resources/js/camera-image.js
  - ../stories/0053-media-mobile-camera-upload.story.md
superseded_by: ./0002-camera-photo-browser-resize-opt-in.md
---

Superseded da [0002-camera-photo-browser-resize-opt-in.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload

## Contesto

- Una foto da telefono pesa 3-10 MB; il server di riferimento accetta 2 MB per richiesta (nginx e PHP): HTTP 413 su
  `/livewire/upload-file` prima che PHP veda il file.
- Misura (story `../stories/0053-media-mobile-camera-upload.story.md`, `file-upload.js` di Filament 5.10): foto 4000x3000 da
  9,9 MB ridotta a 2048 px = 1,84 MB, a 1920 px = 1,51 MB.
- Applicare il resize di FilePond a ogni campo (`FileUpload::configureUsing`) e' stato misurato: riscrive gli SVG, appiattisce
  le GIF animate in PNG, ingrassa i PNG piccoli.

Domanda: come far passare le foto grandi senza toccare gli altri upload e senza dipendere dai limiti del server?

## Decisione

- Pannello: campo `CameraPhotoUpload` (`app/Filament/Forms/Components/CameraPhotoUpload.php`, estende
  `XotBaseSpatieMediaLibraryFileUpload`) con resize FilePond `contain`, lato massimo `MAX_SIDE` = 2048 px, senza upscale.
  E' **opt-in**: lo usa solo il campo che riceve foto.
- Front office: `resources/js/camera-image.js` (`window.MediaCameraImage.normalize(file)`) riduce e converte HEIC prima
  dell'upload; due pulsanti, "Scatta una foto" (`capture="environment"`) e "Scegli file" (galleria e PDF).
- `maxSize` del campo resta sul file originale (FilePond lo controlla prima del resize); la validazione server non cambia.

## Alternative scartate

- Resize globale su ogni `FileUpload`: danni misurati su SVG, GIF e PNG piccoli.
- `filament-take-picture-field` / `getUserMedia`: anteprima a bassa risoluzione, permessi del browser, stato base64 nel
  payload Livewire (stesso limite di 2 MB), niente galleria ne' PDF.
- Upload a blocchi (Uppy): rotte e riassemblaggio in piu', un secondo flusso accanto a Livewire.
- Alzare il limite del server: utile e fuori dal codice (proprietario dell'hosting), ma non basta per foto da 10 MB su reti lente.
- `capture` sull'unico input: su Android e iOS apre solo la fotocamera, niente galleria ne' PDF.

## Conseguenze

- Pro: foto sotto 2 MB senza cambiare il server; gli altri upload restano intatti.
- Contro: la riduzione dipende dal browser; un PNG grande a 2048 px puo' ancora superare 2 MB (FilePond di Filament 5.10 non
  permette di forzare l'output JPEG).
- Debito: il commento della classe e il test citano `docs/camera-photo-upload-research.md`, che non esiste piu' nel modulo;
  le misure sono nella story. Due numeri divergenti: `CameraPhotoUpload::MAX_SIDE` = 2048, default di `normalize()` in `camera-image.js` = 1920 (il
  chiamante puo' passare `maxSide`); la story voleva un solo numero.

## Verifica

- `Modules/Media/tests/Unit/Filament/CameraPhotoUploadTest.php`: resize `MAX_SIDE` x `MAX_SIDE`, modo `contain`, niente
  upscale; un campo puo' scegliere una misura propria.
- Solo revisione: nessun `FileUpload::configureUsing(...)` con resize nei service provider.


---

## Fonte: `docs/adr/effective-upload-limit-in-web-request.md`

---
title: "ADR — Il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web"
type: stub
module: Media
tags: [adr, media, upload, livewire, php, limiti]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Actions/Upload/GetEffectiveUploadLimitAction.php
  - ../../app/Filament/Pages/SettingPage.php
superseded_by: ./0003-effective-upload-limit-in-web-request.md
---

Superseded da [0003-effective-upload-limit-in-web-request.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web

## Contesto

- Su un upload Livewire si sommano tre limiti: PHP (`upload_max_filesize`, `post_max_size`), la regola Livewire
  `temporary_file_upload.rules` (`max:12288` KB se nulla) e il `maxSize()` del campo. Vince il piu' piccolo.
- Una foto da fotocamera (3-15 MB) falliva con `validation.uploaded` (422) perche' il campo prometteva 10 MB e il PHP del web
  server ne accettava 2: il form non vedeva mai il file e l'utente non capiva perche'.
- Il PHP da CLI legge un `php.ini` diverso da FPM o dal server che riceve l'upload: un valore calcolato in un comando o in un
  test non e' quello vero.

Domanda: quale numero mostrare e far rispettare a campi e impostazioni?

## Decisione

- `GetEffectiveUploadLimitAction` restituisce in byte `min(PHP * 0,9, regola Livewire, campo)`: il 10% di margine copre
  l'involucro multipart (boundary e altri campi).
- Si chiama dentro la richiesta web: oggi `Filament/Pages/SettingPage.php` la usa come `maxValue` della dimensione massima
  degli allegati, cosi' un super-admin non puo' impostare piu' di quanto il server accetti.
- Nginx `client_max_body_size` non e' visibile da PHP: per le foto resta la riduzione nel browser
  (ADR [camera-photo-browser-resize-opt-in](decisions-01.md)).

## Alternative scartate

- Usare il solo `maxSize()` del campo: e' la causa del difetto (promette piu' di quanto PHP accetti).
- Leggere `ini_get` una volta e scriverlo in config: vale per il processo che lo legge (spesso il CLI), non per FPM.
- Alzare i limiti del server: azione del proprietario dell'hosting, non del codice; non elimina la discrepanza quando cambiano.

## Conseguenze

- Pro: il numero mostrato e' quello che passa davvero; un solo punto di calcolo.
- Contro: il limite di nginx resta invisibile; se e' sotto quello di PHP, l'errore e' un 413 prima di PHP.
- Chi aggiunge un campo di upload con `maxSize()` grande deve limitarlo con questa Action, non con un numero scritto a mano.

## Verifica

- `Modules/Media/tests/Unit/Actions/Upload/GetEffectiveUploadLimitActionTest.php`: mai oltre PHP*0,9, margine multipart,
  limite del campo piu' piccolo rispettato, regola Livewire (array e stringa), default 12 MB.


---

## Fonte: `docs/adr/index.md`

---
title: "INDEX ADR — Media"
type: index
module: Media
status: active
created: 2026-11-23
updated: 2026-12-24
qmd: "Media adr index stato decisioni"
---

# Indice ADR — Media

Stato letto dalla frontmatter di ciascun file. Formato, scopo e copertura di ogni ADR: [README.md](decisions-01.md).

| ADR | Stato | Titolo |
|---|---|---|
| [0001-upload-temporanei-con-percorso-scopato-e-policy](decisions-01.md) | accepted | Upload temporanei con percorso scopato e policy |
| [0002-camera-photo-browser-resize-opt-in](decisions-01.md) | accepted | Foto da fotocamera ridotte nel browser, con un campo dedicato |
| [0003-effective-upload-limit-in-web-request](decisions-01.md) | accepted | Limite di upload effettivo letto nella richiesta web |
| [0004-media-visibility-follows-owner](decisions-01.md) | accepted | La visibilita' dei media segue il record owner |
| [0005-strip-image-metadata-server-side](decisions-01.md) | accepted | Metadati delle foto tolti sul server con GD |


---

## Fonte: `docs/adr/media-visibility-follows-owner.md`

---
title: "ADR — La visibilità dei media segue il record owner"
type: stub
status: superseded
module: Media
updated: 2026-11-24
superseded_by: ./0004-media-visibility-follows-owner.md
---

Superseded da [0004-media-visibility-follows-owner.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# La visibilità dei media segue il record owner

## Contesto

Gli allegati possono essere temporanei, privati, condivisi o pubblici e non costituiscono un dominio autonomo.

## Decisione

Media valida e conserva file tramite i contratti del record ospitante; ownership e policy del dominio owner determinano la visibilità.

## Driver della decisione

- Evitare esposizione involontaria di dati allegati.

## Alternative scartate

- Rendere ogni upload pubblico per default.
- Delegare l'autorizzazione alla sola estensione MIME.

## Conseguenze

Gli allegati rispettano il contesto applicativo; ogni integrazione deve verificare ownership, MIME, dimensione e storage.

## Conferma

Verificare policy del record owner e test di upload e visibilità.

## Verifica

- `Modules/Media/app/Actions/SaveAttachmentsAction.php`: salva gli allegati sul record ospitante (`HasMedia`), non su un
  dominio Media autonomo.
- `Modules/Media/tests/Unit/MediaPolicyBehaviorTest.php`: le policy `Media` e `TemporaryUpload` decidono per permessi
  espliciti, con bypass solo per `super-admin`.
- Non esiste un test che provi la visibilità ereditata dal record owner (ownership, MIME, dimensione): da scrivere.


---

## Fonte: `docs/adr/strip-image-metadata-server-side.md`

---
title: "ADR — I metadati delle foto si tolgono sul server ri-codificando con GD"
type: stub
module: Media
tags: [adr, media, privacy, exif, gps, gd, imagick]
created: 2026-11-24
updated: 2026-11-24
status: superseded
related:
  - ../../app/Actions/Image/StripImageMetadataAction.php
  - ../contracts/strip-image-metadata-action.md
  - ../stories/0053-media-mobile-camera-upload.story.md
superseded_by: ./0005-strip-image-metadata-server-side.md
---

Superseded da [0005-strip-image-metadata-server-side.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: i metadati delle foto si tolgono sul server ri-codificando con GD

## Contesto

- Una foto da telefono porta nell'Exif la posizione GPS, il modello del dispositivo e la data; un PNG puo' portare testo e
  XMP. Allegata a una segnalazione pubblica, rivela dove abita o si trovava chi l'ha scattata.
- La riduzione nel browser (canvas, `camera-image.js`) perde gia' l'Exif, ma non copre tutti i percorsi: upload senza
  riduzione, client diversi, PDF e immagini piccole che non vengono ridotte.
- Misura nella story `../stories/0053-media-mobile-camera-upload.story.md` (JPEG 8000x6000, Orientation=6, `memory_limit=128M`):
  GD ok in 11,8 s con picco PHP 59 MB; Imagick ok in 19,4 s con lo stesso picco. Entrambi ruotano e tolgono l'Exif.

Domanda: dove e con quale libreria garantire che nessun metadato resti nel file salvato?

## Decisione

- `StripImageMetadataAction` (`app/Actions/Image/`) riscrive l'originale sul suo disco: Intervention Image con driver GD
  decodifica (applicando l'orientamento Exif ai pixel) e ri-codifica con `strip: true` (JPEG qualita' 90, PNG).
- Solo `image/jpeg` e `image/png`, scelti dal `mime_type` del record; ogni altro tipo resta intatto.
- Aggiorna `size` sul record. La chiama il modulo del progetto ospite dopo il salvataggio della foto.

## Alternative scartate

- Affidarsi alla riduzione nel browser: non e' una garanzia, il server riceve cio' che il client manda.
- Imagick: misurato piu' lento (19,4 s contro 11,8 s) e con lo stesso picco di memoria; l'ipotesi che servisse per restare
  sotto `memory_limit` era falsa (libgd alloca fuori dal limite PHP). Resta utile solo per leggere HEIC sul server.
- Togliere solo i tag Exif senza ri-codificare (exiftool, riscrittura dei segmenti APP1): una dipendenza di sistema in piu' e
  il rischio di lasciare blocchi che non si conoscono (XMP, chunk PNG); la ri-codifica porta via tutto cio' che non e' pixel.
- Tenere l'originale con i metadati in un disco privato: e' proprio il dato da non conservare.

## Conseguenze

- Pro: il file salvato porta solo pixel; l'orientamento resta corretto anche per viewer che ignorano l'Exif.
- Contro: ri-codifica JPEG con perdita (qualita' 90); GD non legge HEIC, che quindi non e' gestito.
- Le conversioni gia' generate prima della chiamata non vengono riscritte: chiamarla prima di generarle.

## Verifica

- `Modules/Media/tests/Unit/Actions/Image/StripImageMetadataActionTest.php` (group `MEDIA-STRIP-INV-1` ... `MEDIA-STRIP-INV-5`):
  fixture con GPS e Orientation=6 costruite byte per byte, controllo che il GPS ci fosse prima, PNG con `tEXt`/`iTXt`, PDF intatto.


---

## Fonte: `docs/adr/upload-temporanei-con-percorso-scopato-e-policy.md`

---
title: "ADR — Upload temporanei con percorso scoping e policy"
type: stub
status: superseded
created: 2026-11-23
updated: 2026-11-23
module: Media
superseded_by: ./0001-upload-temporanei-con-percorso-scopato-e-policy.md
---

Superseded da [0001-upload-temporanei-con-percorso-scopato-e-policy.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: upload temporanei con percorso scoped e policy

## Contesto

Gli upload temporanei possono esistere prima dell'associazione definitiva a
un modello e possono avere originale, conversione e versione responsive. Il
percorso non deve collidere tra media e non deve confondere il file originale
con i derivati; l'accesso ai record deve restare governato da policy.

## Driver

- Separare i tre scopi di storage senza duplicare la logica del percorso.
- Rendere il percorso deterministico rispetto all'identità del media, non al
  nome fornito dal client.
- Applicare permessi espliciti sia a `media.*` sia a `temporary_upload.*`.

## Alternative scartate

- Usare il nome originale o una cartella pubblica: collisioni e maggiore
  esposizione del contenuto.
- Mettere originali e derivati nella stessa posizione: impossibile distinguere
  chiaramente i cicli di elaborazione.
- Affidarsi soltanto a controlli nella UI Filament: le policy devono coprire
  anche chiamate e risorse non originate dalla UI.

## Decisione

`GenerateTemporaryUploadPathAction` genera percorsi sotto `tmp/` usando
`media->uuid` e id, con suffissi distinti per `original`, `conversion` e
`responsive`. `MediaPolicy` e `TemporaryUploadPolicy` autorizzano le azioni
tramite i rispettivi permessi CRUD; `super-admin` e `media::admin` hanno il
bypass previsto dalla policy base. La validazione degli upload diretti richiede
UUID, chiave, bucket, nome, tipo MIME e dimensione.

## Conseguenze

- Buono: percorsi separati e riproducibili riducono collisioni e ambiguità tra
  file e conversioni.
- Buono: l'autorizzazione è applicata al modello, non solo al pannello.
- Cattivo: il percorso dipende dalla stabilità dell'identità del media e i
  temporanei richiedono una pulizia esplicita.
- Cattivo: il client deve fornire tutti i metadati richiesti per l'upload
  diretto.

## Conferma

- `app/Actions/GenerateTemporaryUploadPathAction.php:11-49` deve mantenere
  base `tmp/` e separazione per scopo.
- `app/Models/Policies/MediaPolicy.php:13-67` e
  `app/Models/Policies/TemporaryUploadPolicy.php:15-65` devono mantenere i
  permessi espliciti.
- `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php:12-29`
  deve mantenere la validazione dei metadati.
- Verificare `tests/Unit/Support/TemporaryUploadPathGeneratorTest.php` e
  `tests/Unit/MediaPolicyBehaviorTest.php`.

## Verifica

- `Modules/Media/tests/Unit/Support/TemporaryUploadPathGeneratorTest.php`: percorsi generati sotto `tmp/` con suffisso
  per scopo.
- `Modules/Media/tests/Unit/MediaPolicyBehaviorTest.php`: `MediaPolicy` e `TemporaryUploadPolicy` negano senza i
  permessi `media.*` / `temporary_upload.*` e concedono con essi; `super-admin` passa da `before()`.
- Validazione dei metadati di `Modules/Media/app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php`:
  `Modules/Media/tests/Unit/MediaHighestMissCoverageTest.php` controlla solo che `rules()` dichiari la chiave `key`;
  le altre regole (UUID, bucket, nome, MIME, dimensione) restano a revisione del codice.

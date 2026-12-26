---
title: "Media · Storie e requisiti parte c"
type: reference
qmd: "Media Storie e requisiti parte c indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Storie e requisiti parte c

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [7.1.deprecated gettableactions migration.story](#7-1-deprecated-gettableactions-migration-story-d3fa28efed) · `stories/7.1.deprecated-gettableactions-migration.story.md`
- [Niente testi fissi nelle Blade del modulo Media (multilingua it/en/de/es)](#blade-i18n-no-hardcoded-text-story-b5a327b667) · `stories/blade-i18n-no-hardcoded-text.story.md`
- [Componente Media per foto da fotocamera: resize nel browser per tutti i campi foto](#camera-photo-upload-component-story-72608dc717) · `stories/camera-photo-upload-component.story.md`
- [Media Module: Table Audit and $model Property](#continuation-story-40fba35a1b) · `stories/continuation.story.md`
- [DCP-428: upload temporaneo, proprieta, MIME, pulizia e rollback](#dcp-428-upload-temporaneo-proprieta-mime-pulizia-e-rollback--659ca1ace3) · `stories/dcp-428-upload-temporaneo-proprieta-mime-pulizia-e-rollback.story.md`
- [DCP-429: conversione HEIC lato server, decisione su Imagick](#dcp-429-conversione-heic-lato-server-decisione-su-imagick-st-2703a89939) · `stories/dcp-429-conversione-heic-lato-server-decisione-su-imagick.story.md`
- [STORY  Rimozione delle chiamate di debug dal codice di produzione (Media)](#debug-calls-removal-media-story-335851bf21) · `stories/debug-calls-removal-media.story.md`
- [Audit indice documentazione Modules/Media/docs](#docs-index-audit-story-c3fe3fa749) · `stories/docs-index-audit.story.md`
- [STORY  Ingressi docs del modulo Media verificati sul codice](#docs-ingressi-media-story-0e1ad33d71) · `stories/docs-ingressi-media.story.md`
- [Diritti e accessibilità dei media editoriali](#inbound-media-rights-story-1d1c7c084a) · `stories/inbound-media-rights.story.md`
- [ConvertWidget - commento phpstan-ignore che non copre piu' nessun errore](#media-convertwidget-unmatched-ignore-story-5fe0eeed6f) · `stories/media-convertwidget-unmatched-ignore.story.md`
- [media docs conflict marker cleanup 2026 09 22.story](#media-docs-conflict-marker-cleanup-story-35b6c6b1b3) · `stories/media-docs-conflict-marker-cleanup.story.md`
- [Riduzione uso di mixed nel modulo Media](#media-mixed-type-reduction-story-1a6e7005e6) · `stories/media-mixed-type-reduction.story.md`
- [Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser](#media-mobile-camera-upload-story-e0937c8aca) · `stories/media-mobile-camera-upload.story.md`
- [Media Module BMAD Setup](#media-module-bmad-setup-story-f9ba4050a4) · `stories/media-module-bmad-setup.story.md`
- [Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest](#media-phpstan-swarm-pest-uses-group-fix-falsi-positivi-descr-2b5e92b8b2) · `stories/media-phpstan-swarm-pest-uses-group-fix-falsi-positivi-describe.story.md`
- [Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest](#media-phpstan-swarm-pest-uses-group-story-f4cf44c2fd) · `stories/media-phpstan-swarm-pest-uses-group.story.md`
- [Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit](#media-phpstan-swarm-verifica-fonti-story-24ea00883f) · `stories/media-phpstan-swarm-verifica-fonti.story.md`
- [Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)](#media-quality-gate-story-a99fdd2cc9) · `stories/media-quality-gate.story.md`
- [Media root .txt hygiene](#media-root-txt-hygiene-story-80691af4d2) · `stories/media-root-txt-hygiene.story.md`
- [Conversione app/Services in QueueableAction nel modulo Media](#media-services-to-actions-story-6803417b89) · `stories/media-services-to-actions.story.md`
- [Media: test mai eseguiti e doppioni per sole maiuscole](#media-test-mai-eseguiti-e-doppioni-maiuscole-story-9b89da373f) · `stories/media-test-mai-eseguiti-e-doppioni-maiuscole.story.md`
- [Media: generatore Webm non registrato e componente Livewire Clip](#media-webm-non-registrato-e-clip-livewire-story-1a0a404b49) · `stories/media-webm-non-registrato-e-clip-livewire.story.md`
- [STORY  Services -  Actions nel modulo Media (residui VideoStream e SubtitleService)](#services-to-actions-media-story-88fcb58dd4) · `stories/services-to-actions-media.story.md`
- [XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali](#xotbaseresourcetable-model-audit-media-batch-story-397680ba61) · `stories/xotbaseresourcetable-model-audit-media-batch.story.md`
- [BMAD Method v6.3 operativo nel progetto](#bmad-method-58f06866a8) · `wiki/bmad-method.md`

<a id="7-1-deprecated-gettableactions-migration-story-d3fa28efed"></a>

## 7.1.deprecated gettableactions migration.story

Fonte `stories/7.1.deprecated-gettableactions-migration.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "7.1.deprecated gettableactions migration.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "7.1.deprecated gettableactions migration.story"
issues: []
discussions: []
~~~

</details>

# Story 7.1: Migrate Deprecated getTableActions() → table(): Media Module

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


<a id="blade-i18n-no-hardcoded-text-story-b5a327b667"></a>

## Niente testi fissi nelle Blade del modulo Media (multilingua it/en/de/es)

Fonte `stories/blade-i18n-no-hardcoded-text.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Niente testi fissi nelle Blade del modulo Media (multilingua it/en/de/es)"
type: story
status: implemented
module: Media
updated: 2026-10-30
tags: [i18n, blade, multilingua]
~~~

</details>

# Niente testi fissi nelle Blade del modulo Media

## Scopo

Il sito risponde in italiano, inglese, tedesco e spagnolo: un testo scritto dentro una Blade esce uguale in ogni lingua. Il `fallback_locale` e' `it`, quindi una chiave mancante in `en`/`de`/`es` non da' errore e mostra l'italiano.

## Regola operativa

- Ogni testo visibile passa da `{{ __('media::contesto.collezione.chiave.tipo') }}`: cinque elementi, dove `contesto` e' il nome del file lingua e `tipo` il genere di testo (`label`, `title`, `description`, `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt`; [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md)). Mai la frase come chiave: nessun file la traduce, e il traduttore ignora `['default' => ...]`.
- La stringa va in `Modules/Media/lang/{it,en,de,es}/<contesto>.php`, con le stesse chiavi e gli stessi `:parametri` nelle quattro lingue. `it` e' l'originale; `en`, `de`, `es` sono traduzioni vere.
- Vale anche per `aria-label`, `placeholder`, `title`, `alt` e, in PHP, per `->label()`, `->placeholder()`, `->tooltip()`, `->helperText()`.
- Frasi con variabili: segnaposto `:param` e `trans_choice` per i plurali; il markup resta nella Blade e la frase si spezza solo dove serve.
- Link a pagine CMS: niente `href="/it/..."`, niente `url('/...')`, niente nomi di rotta inventati per pagina. Si usa la rotta generica della shell Folio, `route('container0.view', ['container0' => 'area-personale', 'slug0' => 'notifiche'])`: il prefisso lingua lo aggiunge Folio. L'indice ha un nome diverso per tema (`container0` in Two e Meetup, `container0.index` in Sixteen e TwentyOne): una vista di modulo condivisa tra temi usa `view` oppure riceve l'URL dal chiamante. I nomi Folio veri (`home`, `login`, `logout`) restano validi.
- Non sono errori: marchi e nomi propri, sigle, numeri, valori che arrivano dal modello.

## Cosa e' stato fatto

- Rilevatore `bashscripts/tools/i18n/find-hardcoded-blade-text.py` sul modulo: da 10 occorrenze in 5 file a 3 in 2 file (stesso strumento, commit di partenza contro stato attuale).
- 3 Blade convertite: widget di conversione, voce infolist del video, pagina di conversione.
- Creati 4 file lingua per ognuna delle quattro lingue, 7 chiavi per lingua: `common` (2), `convert_widget` (1), `video_entry` (1), `convert_page` (3).

## Residui dichiarati (3 occorrenze)

| Categoria | N |
|---|---:|
| Scaffold nWidart non instradato (indice e layout master) | 3 |

Testi in PHP non toccati: circa 6 chiamate `->label()`, `->placeholder()`, `->tooltip()` con testo fisso (conteggio euristico).

## Limiti

- Nessuna verifica a video: chiavi e compilazione sono controllate in modo statico.
- Verifica del 2026-10-30: PHPStan sui moduli senza errori, compilazione Blade dei file convertiti senza errori, nessuna chiave usata dalla campagna manca in `it`, `en`, `de`, `es`.

## Riferimenti

Metodo e regola completa: [story del tema Two](../../../../Themes/Two/docs/stories/blade-i18n-no-hardcoded-text.story.md); protocollo a cinque elementi: [regola 008](../../../../../docs/wiki/rules/008-translation-5-level-protocol.md). Il dettaglio per file e' nel repo privato di audit.

## Seguito: forma delle chiavi

Le chiavi a 2-3 segmenti create da questa campagna sono state in parte portate a `ns::file.collezione.chiave.tipo`: **3 chiavi spostate** in questo proprietario (stesso testo, tutte le lingue, usi riscritti, nessun uso della vecchia chiave rimasto). La frase sui «tre o quattro elementi» qui sopra descrive lo stato precedente: le chiavi rimaste a 3-4 elementi non sono state verificate una per una; la misura assoluta, lo strumento e i residui sono in [la story di Lang](../../../../Lang/docs/stories/translation-key-shape-rekey.story.md).

### Passata 2026-10-30 (sessione 97f16a39, i18n-small-modules: Media)

Scanner `Modules/Media`: prima 3 occorrenze in 2 file (3 text), dopo 3 in 2 file (invariato: stub).

- Nessuna modifica. `check-blade-keys` su `Modules/Media`: 11 usi, 0 mancanti; compilazione 9 file OK.
- Residui (3): stub `index` e `layouts/master` («Media Module -» nel `<title>`). `convert.blade.php` estende `media::layouts.master` ma `ConvertController` non ha rotte (`routes/web.php` vuoto).
- Non verificato: nessuna pagina guardata.


<a id="camera-photo-upload-component-story-72608dc717"></a>

## Componente Media per foto da fotocamera: resize nel browser per tutti i campi foto

Fonte `stories/camera-photo-upload-component.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Componente Media per foto da fotocamera: resize nel browser per tutti i campi foto"
type: story
status: review
module: Media
created: 2026-10-27
updated: 2026-10-27
qmd: "camera photo upload component media filament resize contain 1920 spatie media library fileupload mobile 413"
claim:
  - laravel/Modules/Media/app/Filament/Forms/Components/CameraPhotoUpload.php
  - laravel/Modules/Media/config/config.php
  - laravel/Modules/Media/tests/
  - laravel/Modules/Fixcity/app/Filament/Resources/TicketResource/Schemas/TicketForm.php
  - laravel/Modules/Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php
related:
  - ../camera-photo-upload-research.md
  - ../../../Fixcity/docs/stories/dcp-378-foto-da-fotocamera-oltre-il-limite-di-upload.story.md
~~~

</details>

# Componente Media per foto da fotocamera

## Richiesta

«cerca di capire come hanno risolto il problema dell'upload da mobile camera, e risolvilo anche te, di sicuro dovrai lavorare
nel modulo Media, crea tutti i documenti di bmad prima di implementare, poi discuti con gli altri agenti ai, poi implementa poi controlla»

## Contesto

- DCP-378 ha corretto il solo wizard cittadino: il resize vive nella vista `dc-file-upload` di Fixcity, con 2048 px scritto nel JS.
- I campi Filament standard (pannello admin, compreso `TicketForm` senza Design Comuni) mandano ancora la foto intera: 413.
- Ricerca e misure: [camera-photo-upload-research.md](../../camera-photo-upload-research.md).

## Architettura proposta

1. **Media** possiede la regola "una foto da fotocamera si riduce prima di partire":
   `Modules\Media\Filament\Forms\Components\CameraPhotoUpload` (un `SpatieMediaLibraryFileUpload`).
   In `setUp()` attiva il resize nativo di Filament: lato lungo `CameraPhotoUpload::MAX_SIDE` (1920) in larghezza e altezza,
   modo `contain`, niente ingrandimento. Nessun JS nuovo: FilePond lo fa gia'. Estende il nuovo
   `Modules\Xot\Filament\Forms\Components\XotBaseSpatieMediaLibraryFileUpload` (regola XotBase).
2. **Un solo numero**: la vista `dc-file-upload` di Fixcity legge `$getAutomaticallyResizeImagesWidth()` dal campo invece del 2048 fisso.
   Admin (FilePond) e cittadino (Alpine) riducono allo stesso lato.
3. **Fixcity** `TicketForm` usa `CameraPhotoUpload::make('images')`. Collezione, mime e limiti del campo restano dove sono.
4. **Opt-in, mai globale**: niente `configureUsing` su `FileUpload` (SVG riscritti, GIF animate appiattite, PNG piccoli ingrassati).

Scartati: Take Picture Field (base64 da video), Uppy (controller non sicuro), modifica di php.ini/nginx (serve root, resta azione Ploi).

## Criteri di accettazione

- [x] `CameraPhotoUpload` configura resize 1920x1920 `contain` senza upscale; una chiamata del campo lo sovrascrive (verificato con tinker; test scritto).
- [x] `TicketForm` usa il componente (le 4 chiamate inline tolte dalla story parallela); i test esistenti del campo (`SEC-04`: mime, 5 file, 10 MB) restano verdi.
- [x] La vista `dc-file-upload` usa il lato del campo (render: `maxSide: 1920`; test aggiornati).
- [x] Prova reale: JS di Filament con la stessa config (1920, `contain`, no upscale), foto 9,9 MB: inviato 1,51 MB, 1440x1920, Orientation=1.
- [x] Prova reale: vista cittadino renderizzata, foto 11,61 MB inviata a 1,06 MB 1920x1440 (dettagli in [media-mobile-camera-upload](raccolta-storie-e-requisiti-parte-c.md#media-mobile-camera-upload-story-e0937c8aca)).
- [x] PHPStan 0 errori su componente, base Xot e test; Pint passed.

## Discussione tra agenti

Partecipanti: agente di ricerca (10 fonti), architetto Laravel/Laraxot, scettico mobile e sicurezza, agente implementatore (questa sessione).

| # | Chi | Posizione o obiezione | Verifica | Decisione |
|---|---|---|---|---|
| 1 | Ricerca | Campi standard: resize nativo Filament 1920 `contain`, niente upscale. Scartare Take Picture (base64) e Uppy (controller insicuro) | Misurato col JS vero: 9,9 MB diventano 1,51 MB | Accolta |
| 2 | Implementatore | Resize globale con `FileUpload::configureUsing` | Misurato: SVG riscritto, GIF animata diventa PNG, PNG piccoli ingrassano | Respinta, componente opt-in |
| 3 | Architetto | Subclass o factory statica come `UI\SpatieDocumentUpload`? Media e' l'owner giusto? | Media ospita gia' componenti Filament (`VideoEntry extends XotBaseEntry`); Fixcity dipende gia' da Media (`StripTicketPhotoMetadataListener`); i test usano `instanceof`; `setUp()` gira dentro `make()` prima delle chiamate del campo | Subclass in Media su una base `XotBase*` (regola `xotbase-migration-religion`): resta un `SpatieMediaLibraryFileUpload` per test e tipi |
| 4 | Architetto | Config e' YAGNI con un solo chiamante: costante di classe | Nessun secondo valore richiesto | Accolta: `MAX_SIDE = 1920`, sovrascrivibile per campo |
| 5 | Architetto | Il Blade che legge il getter: fallback se `null` | `getAutomaticallyResizeImagesWidth(): ?string` esiste in 5.10.2 | Accolta: fallback a `CameraPhotoUpload::MAX_SIDE` |
| 6 | Scettico | `capture="environment"` impedisce la galleria (Android sicuro, iOS quasi) e Android puo' uccidere la scheda mentre la fotocamera e' aperta | Comportamento noto dei browser | Accolta: tolto `capture`; senza, iOS e Android offrono fotocamera **e** galleria |
| 7 | Scettico | `image/heic` in `accept` spegne la conversione automatica di iOS in JPEG e forza `heic2any` | Ricerca, rischi trasversali | Accolta: `accept` = whitelist del server; il convertitore resta come ripiego per `.heic` da altri sistemi |
| 8 | Scettico | Limitare `maxSize` di FilePond al limite reale del server | **Misurato**: con `maxSize` 2 MB FilePond scarta la foto da 9,9 MB *prima* del resize, nessun upload | **Respinta**: romperebbe il caso principale. PNG grandi e PDF oltre 2 MB nel pannello admin restano legati all'aumento del limite in Ploi |
| 9 | Scettico | Stato "Preparazione foto" e messaggio specifico se la foto non si elabora | Oggi la lista resta vuota durante il resize | Accolta: voce in lista subito, testo `preparing` ed `error_prepare` in it, en, de, es |
| 10 | Scettico | La rimozione EXIF vale solo per Ticket; metadati PDF non tolti | `StripTicketPhotoMetadataListener` e' di Fixcity | Annotata: fuori scope, il componente non promette privacy |
| 11 | Architetto | Review fatta senza poter leggere i file (guasto degli strumenti) | Punti 3-5 verificati dall'implementatore con grep e lettura del vendor | Nessun blocco residuo |

## Aggiornamento (2026-10-27 17:40, sessione implementatore)

**Collisione con la story [media-mobile-camera-upload](raccolta-storie-e-requisiti-parte-c.md#media-mobile-camera-upload-story-e0937c8aca)**, aperta in parallelo da un'altra sessione con la
stessa richiesta e gia' a meta' implementazione sugli stessi file (`dc-file-upload`, `TicketForm`, traduzioni, test Fixcity).
Applicata la regola nuova (coordinamento nelle story, [agent-chat-directory](../../../../../docs/wiki/rules/agent-chat-directory.md)):

| Parte | Chi | Stato |
|---|---|---|
| Vista cittadino `dc-file-upload` (due pulsanti, `MediaCameraImage`, `accept` senza HEIC) | media-mobile-camera-upload | Suo; approccio migliore del mio "togliere `capture`". Non toccato |
| `Modules/Media/resources/js/camera-image.js` | media-mobile-camera-upload | Suo. Proposto 1920 al posto di 2048 (misure nella sua story) |
| `CameraPhotoUpload` + `XotBaseSpatieMediaLibraryFileUpload` + test + ricerca | questa story | Committato |
| `TicketForm` campo `images` | entrambe | Nel working tree c'e' `CameraPhotoUpload::make` (mio) **piu'** le sue 4 chiamate `imageResize*` 2048 (deprecate, 4 errori PHPStan). Proposta di merge scritta nella sua story; non committato da qui |

Criteri ancora aperti: uso di `CameraPhotoUpload` in `TicketForm` e lettura del lato nella vista cittadino dipendono dalla decisione nell'altra story.

## Aggiornamento (2026-10-27 18:00, sessione media-mobile-camera-upload)

Proposta di fusione accolta e applicata; punto 9 (stato `preparing`, `error_prepare`) implementato nella vista. Dettagli e prove nella story [media-mobile-camera-upload](raccolta-storie-e-requisiti-parte-c.md#media-mobile-camera-upload-story-e0937c8aca).

## Verifica

- `tinker`: `CameraPhotoUpload::make('images')` = `SpatieMediaLibraryFileUpload`, `1920`, `1920`, `contain`, upscale `false`; con `->automaticallyResizeImagesToWidth('1280')` diventa `1280`.
- Banco di prova FilePond (vendor `file-upload.js`, Chrome headless 155, iPhone 13): numeri nella [ricerca](../../camera-photo-upload-research.md).
- Pest: `CameraPhotoUploadTest` non eseguibile qui (`TestCase` di Media apre il DB: `Access denied for user 'marco'`).
- PHPStan sui tre file PHP nuovi: 0 errori.

## Note operative per altre sessioni

- Imagick (domanda dell'utente): non risolve il 413, nginx rifiuta il corpo prima di PHP e l'installazione richiede root.
  Utile in futuro per leggere HEIC lato server (GD non lo legge), insieme all'aumento del limite da Ploi.

## Nota 2026-10-28
`Modules\Xot\Filament\Forms\Components\XotBaseSpatieMediaLibraryFileUpload` non esiste piu' nel working tree di Xot (ne' nella sua storia git).
Per tenere PHPStan a zero `CameraPhotoUpload` estende direttamente `Filament\Forms\Components\SpatieMediaLibraryFileUpload`;
se Xot ripristina la base, e' una riga da cambiare.


<a id="continuation-story-40fba35a1b"></a>

## Media Module: Table Audit and $model Property

Fonte `stories/continuation.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "continuation 2026 09 11.story"
issues: []
discussions: []
id: story-continuation-media-module
title: "Media Module: Table Audit and $model Property"
type: continuation
scope: module:Media
github: {issues: "https://github.com/laraxot/module_xot_fila5/issues/115", discussions: "https://github.com/laraxot/module_xot_fila5/discussions/117"}
~~~

</details>

# Media Module: Continuation Task

## Stato
Modulo con modifiche non ancora sincronizzate nel proprio .git.

## Task
1. Aggiungere `protected static string $model =` a tutte le table class mancanti
2. Audit `getTableColumns()`: verificare campi modello
3. Migliorare UI/UX (badge, toggleable, sortable)
4. `php -l` su tutti i file toccati
5. `git commit -m "BMAD: table audit"`

## Modelli attesi (da verificare)
- Tabella: `Modules\$m\Filament\Resources\*`
- Modello: `Modules\$m\Models\*`


<a id="dcp-428-upload-temporaneo-proprieta-mime-pulizia-e-rollback--659ca1ace3"></a>

## DCP-428: upload temporaneo, proprieta, MIME, pulizia e rollback

Fonte `stories/dcp-428-upload-temporaneo-proprieta-mime-pulizia-e-rollback.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DCP-428: upload temporaneo, proprieta, MIME, pulizia e rollback"
type: story
status: ready-for-dev
module: Media
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, media, upload, sicurezza, test, medialibrary, livewire]
qmd: "media upload temporaneo ownership MIME reale finfo cleanup rollback saveRelationships orfani test contratto"
related:
  - ../bmad/stories/fix-mobile-camera-upload.story.md
  - ../../../Fixcity/docs/bmad/stories/mobile-camera-upload.story.md
issues: []
discussions: []
~~~

</details>

# DCP-428: lato server dell'upload da fotocamera

## Origine

La story di supporto [fix-mobile-camera-upload](raccolta-storie-e-requisiti-parte-a.md#fix-mobile-camera-upload-story-4f41870e20) elenca criteri lato server tutti non spuntati, e la story madre di Fixcity dichiara che «AC server (MIME reale, cleanup, rollback, ownership) non sono stati provati». La sessione che ha fatto il lato client ha provato 200 con foto ridotte, ma non cosa succede al file dopo l'upload.

## Acceptance criteria

1. **Proprieta'**: un file temporaneo e' legato alla sessione e all'utente autenticato; un altro utente non puo' collegarlo a una propria segnalazione. Prova: due account, il secondo usa il nome temporaneo del primo, e viene rifiutato.
2. **MIME reale**: il contenuto e' verificato lato server (`finfo`, estensione `fileinfo` presente), non solo il MIME dichiarato dal client. Casi: MIME vuoto, MIME contraffatto (un file di testo con `.jpg`), estensione sbagliata, HEIC normalizzato in JPEG.
3. **Whitelist invariata**: restano `image/jpeg`, `image/png`, `application/pdf`; nessun `image/*` indiscriminato.
4. **Pulizia**: i temporanei scaduti e le conversioni fallite non restano; si descrive come e quando vengono rimossi (Livewire e Media), dopo averlo verificato, non assunto.
5. **Rollback**: se il trasferimento o `saveRelationships()` fallisce, non restano media orfani ne' una segnalazione a meta'.
6. **Oversize**: un file oltre il limite produce un errore leggibile nella lingua della pagina (chiave `validation.uploaded` o equivalente), mai la frase inglese del framework.
7. Test automatici per i criteri 1, 2, 5 e 6 nel modulo Media o Fixcity (dove sta il punto di integrazione), con nomi che descrivono il comportamento.

## Tasks

- [ ] Individuare in Media e Fixcity il punto in cui il temporaneo diventa un `Media` (Livewire `TemporaryUploadedFile` e `SpatieMediaLibraryFileUpload` di `TicketForm`).
- [ ] Scrivere i test del criterio 7; far girare con `bashscripts/tools/pest-scratch-db.sh` (mai `DB_DATABASE=:memory:`: ha creato uno schema vero nel MariaDB di sviluppo il 2026-10-27).
- [ ] Correggere cio' che i test mostrano fallire, con il minimo cambiamento.
- [ ] PHPStan sui file toccati.
- [ ] Aggiornare la checklist della story di supporto con l'esito.

## Verifica richiesta

Output reale dei test su database isolato, per un caso fallito prima e passato dopo. Il criterio 4 richiede la lettura del codice o una prova su disco, con la data dei file.

## Owned file scope

`laravel/Modules/Media/` (azioni, regole), `laravel/Modules/Fixcity/app/Filament/Resources/TicketResource/Schemas/TicketForm.php` solo per il collegamento, test dei due moduli.

## Coordinamento

| Data | Agente | Scope | Nota |
|------|--------|-------|------|
| 2026-10-27 | Claude | stesura | nessun lavoro avviato |


<a id="dcp-429-conversione-heic-lato-server-decisione-su-imagick-st-2703a89939"></a>

## DCP-429: conversione HEIC lato server, decisione su Imagick

Fonte `stories/dcp-429-conversione-heic-lato-server-decisione-su-imagick.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "DCP-429: conversione HEIC lato server, decisione su Imagick"
type: story
status: needs-decision
module: Media
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, media, imagick, heic, gd, decisione]
qmd: "imagick heic libheif gd image_driver conversione lato server fixcity.eu exif privacy decisione"
related:
  - ../bmad/stories/fix-mobile-camera-upload.story.md
  - ../../../Fixcity/docs/bmad/stories/mobile-camera-upload.story.md
issues: []
discussions: []
~~~

</details>

# DCP-429: Imagick lato server?

In attesa dell'utente. L'utente ha chiesto (2026-10-27) se installare Imagick sarebbe stato piu' semplice. Per l'errore segnalato non lo sarebbe: il rifiuto (422 o 413) avviene prima di qualunque codice PHP, quindi un ridimensionamento lato server non vede mai il file. Imagick servirebbe solo dopo l'upload.

## Fatti misurati

- Su questa macchina `php -m` mostra `gd`, `exif`, `fileinfo`; Imagick non e' caricato. GD ha WebP e AVIF.
- `config/media-library.php:207`: `'image_driver' => env('IMAGE_DRIVER', 'gd')`.
- `TicketForm` accetta `image/jpeg`, `image/png`, `application/pdf`. Il browser converte HEIC in JPEG con `heic2any` (caricato su richiesta) e riduce le foto prima dell'upload.
- La produzione (fixcity.eu, altro server) non e' stata ispezionata: non si sa se ha Imagick ne' se la build include il delegato HEIC (libheif).

## Domande da chiudere

1. Cosa fa il client con una foto gia' sotto la soglia di peso: la ricodifica (e quindi perde i metadati EXIF, compresa la posizione GPS) o la invia intatta? Le foto delle segnalazioni sono pubbliche: se partono con EXIF, la posizione puo' finire online. Da verificare nel codice di `camera-upload.js` e con un file con GPS.
2. Serve una rete di sicurezza lato server per HEIC quando il decoder del browser non e' disponibile?
3. Il server ripulisce i metadati delle immagini caricate, con GD (che ricodifica e non conserva EXIF) o con altro?

## Acceptance criteria

1. Domanda 1 chiusa con una prova: un JPEG con GPS passa dal flusso reale e il file salvato si ispeziona (`exiftool` o `exif_read_data`); l'esito e' scritto qui.
2. L'utente decide: (a) niente Imagick, solo browser e GD; (b) Imagick come fallback HEIC lato server, con requisiti (estensione, libheif, `policy.xml` di ImageMagick, memoria e tempo limite); (c) altro.
3. Se (b): la richiesta di installare un pacchetto di sistema e' fatta all'utente, che la esegue o la autorizza; niente `apt` dal repo. Il passaggio da `gd` a `imagick` dell'`image_driver` e' valutato sulle conversioni esistenti di medialibrary.
4. Se (a): nota nella story madre che la scelta e' consapevole.
5. Se la domanda 1 mostra EXIF in uscita, si apre una story di sicurezza a parte con priorita' alta.

## Tasks

- [ ] Rispondere alla domanda 1 con una prova.
- [ ] Presentare le opzioni all'utente con la raccomandazione ponytail: (a) finche' non c'e' un bisogno misurato.
- [ ] Registrare la decisione e chiudere o riscrivere in `ready-for-dev`.

## Owned file scope

`laravel/Modules/Media/` e `laravel/config/media-library.php` solo se la decisione e' (b).

## Coordinamento

| Data | Agente | Scope | Nota |
|------|--------|-------|------|
| 2026-10-27 | Claude | stesura | nessuna installazione eseguita |


<a id="debug-calls-removal-media-story-335851bf21"></a>

## STORY  Rimozione delle chiamate di debug dal codice di produzione (Media)

Fonte `stories/debug-calls-removal-media.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Rimozione delle chiamate di debug dal codice di produzione (Media)"
type: story
status: done
priority: high
created: 2026-10-20
updated: 2026-10-20
module: Media
tags: [bmad, debug, dddx, media-library, video, generator, quality]
qmd: "media dddx Webm VideoGenerators ImageGenerator convert LogicException media-library image_generators"
related:
  - ../../../User/docs/stories/debug-calls-removal-user.story.md
  - ./16-4-media-case-variant-consolidation.md
~~~

</details>

# Rimozione delle chiamate di debug dal codice di produzione (Media)

## Fase BMAD

Fase di implementazione e verifica (quality gate), parte della wave sulle chiamate che fermano la richiesta (`dddx()` termina
con `dd()`).

## Sito: `Conversions/VideoGenerators/Webm.php`

**Scopo capito.** Un `ImageGenerator` di Spatie media-library che avrebbe dovuto produrre un'anteprima da video (`mp4`). E' nato come
copia di un generatore webp-to-png (il corpo commentato usava `imagecreatefromwebp` e `imagepng`) e non e' mai stato completato: il
percorso di uscita termina in `.webmXXX`, segnaposto. In piu' c'era un bug: `${$pathToImageFile}` e' una variabile variabile su
una stringa percorso, quindi anche senza il `dd()` quella riga avrebbe sollevato "Undefined variable".

La classe non e' registrata: `config/media-library.php` (`image_generators`) elenca solo i generatori di Spatie, tra cui
`Video::class`, che e' proprio l'anteprima video via ffmpeg. Il ramo e' quindi gia' coperto. Riferimenti alla classe: solo il test
`GeneratorsAndAttachmentDataTest` (verificato con `rg -P` e `git grep -w`). Nessun chiamante di `convert()`.

**Cosa ho fatto.** `convert()` ora fa `throw new \LogicException('Webm::convert() non implementato')`. Non ho tolto solo il
`dddx`: avrei riattivato `return $pathToImageFile`, cioe' la restituzione di un percorso di file inesistente, che media-library
avrebbe usato come anteprima. Tolto anche il commento morto del generatore webp. La classe non e' cancellata (nessun chiamante: si
segnala).

**Codice riattivato.** Nessuno, ed e' il motivo per cui ho sostituito invece di cancellare la riga.

**Rischio.** Nullo oggi (classe non registrata). Se la si registra, l'errore e' esplicito.

**Test.** In `tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php` ho aggiunto "the webm generator refuses to convert instead of
returning a bogus path" e aggiornato il commento di testa, che dichiarava `convert()` "non invocabile". Pest (gruppo `no-media-db`,
solo memoria): 6 test, 27 asserzioni, verdi.

## Non toccato

- `Console/Commands/ConvertVideoCommand.php:26-27`: `print_r($x, true)` restituisce una stringa, legittimo.
- La copia `app/conversions/videogenerators/Webm.php` (minuscolo) e' nell'indice git ma sul disco c'e' solo la cartella vuota:
  e' la variante di maiuscole della story [16-4](raccolta-storie-e-requisiti-parte-b.md#16-4-media-case-variant-consolidation-0a66e30fc8), fuori da questo perimetro.

## Decisioni aperte

1. **Cancellare `Webm` e il suo test di capability** (la classe e' ridondante con `Spatie\...\Video`) oppure completarla: oggi
   dichiara `mp4` ma non converte nulla.
2. Il commento di `Webm::requirementsAreInstalled()` e' il blocco GD copiato dal generatore webp e restituisce sempre `true`: se la
   classe resta, deve controllare `ffmpeg`.

## Verifica

- Tokenizer su `Modules/Media/app`: restano solo i due `print_r(..., true)` legittimi.
- `php -l` sui file toccati: nessun errore.
- PHPStan gated su `Modules/Media` intero: exit 0, nessun errore.


<a id="docs-index-audit-story-c3fe3fa749"></a>

## Audit indice documentazione Modules/Media/docs

Fonte `stories/docs-index-audit.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

# Audit indice documentazione Modules/Media/docs

- Contesto: `docs/index.md`, `docs/00-index.md` e `docs/README.md` erano disallineati e linkavano file inesistenti; 479 file `.md` totali (256 in radice) mai indicizzati per intero.
- Fatto: riscritto `docs/index.md` con sezioni per argomento (panoramica, media/ffmpeg, storage, Filament, migrazioni, qualita/PHPStan, conflitti Git, prodotto/roadmap, regole), indice completo delle sottocartelle (`actions/`, `roadmap/`, `wiki/`, ecc.) e sezione "Storico / da consolidare" per `archive/`, `legacy/`, `raw/`, `root-md-files/`, `_integration/` e i cluster di duplicati (maiuscole/underscore/suffisso `-1`).
- Nessun file esistente rinominato, spostato o cancellato.
- Verifica: script di confronto tra link generati e lista completa `find docs -name "*.md"` conferma copertura 100% (479/479).
- Follow-up proposto (non eseguito qui): story di consolidamento dedicata per i ~80 cluster di duplicati/cartelle storiche elencati nell'indice.


<a id="docs-ingressi-media-story-0e1ad33d71"></a>

## STORY  Ingressi docs del modulo Media verificati sul codice

Fonte `stories/docs-ingressi-media.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Ingressi docs del modulo Media verificati sul codice"
type: story
status: done
priority: medium
created: 2026-10-14
updated: 2026-10-14
module: Media
tags: [bmad, docs, indice, verifica, docs-organizer, DOC-002, DOC-010]
qmd: "media docs ingressi README 00-INDEX INDEX architecture ARCHITECTURE stale superseded Tenant Services HLS watermark docs-organizer busy"
related:
  - ../README.md
  - ../00-INDEX.md
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ../../../../../bmad-output/docs-architecture/module-theme-docs-contract.md
~~~

</details>

# Ingressi docs del modulo Media verificati sul codice

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare il modulo Media (codice e `docs/`), correggere gli ingressi (`README.md`, `00-INDEX.md`, `index.md`) solo con fatti verificati, dichiarare directory canoniche, evidence e legacy, collegare solo file esistenti. Vietato spostare, rinominare o cancellare file; vietato `dups --fix`.

## Analisi (cosa fa il modulo, confrontato con cio' che i docs dicevano)

Codice letto: `app/` (124 file PHP), `routes/`, `config/`, `database/migrations`, `lang/`, `tests/`, `composer.json`, `laravel/config/media-library.php`.

Cosa e' vero:

- `Media` estende il modello Spatie MediaLibrary; `TemporaryUpload` implementa `HasMedia`; `MediaConvert` traccia le conversioni; connessione `media` in `Models/BaseModel`. `laravel/config/media-library.php` imposta `media_model` e `temporary_upload_model` sulle classi del modulo.
- 49 Action in `app/Actions` (Video, Subtitle, Stream, S3, CloudFront, Diagnostic/Aws, Diagnostic/S3, Ffmpeg, Image, Storage, TemporaryUpload), un comando `media:convert-video {disk} {file}`, 3 Resource Filament piu' `HasMediaResource`, cluster `Test` con `AwsTest` e `S3Test`.
- Nessuna rotta propria: `routes/web.php` e `routes/api.php` sono vuoti; il pannello `media::admin` espone 19 rotte (`php artisan route:list --name=media`).
- Dipendenze reali dal codice: Xot 85 righe `use`, User 3, UI 2, Job 1. Consumatori (file in `Modules/*/app` e `Themes/*/app`): Blog 9, Notify 8, User 4, Rating 2, Fixcity 2, Cms 2, Xot 1.

Cosa i docs dicevano di falso o non provato:

| Dove | Affermazione | Esito |
|------|--------------|-------|
| `README.md`, `readme.md`, `architecture.md` | dipende da `Tenant` e isola per tenant | nessun riferimento a `Tenant` in `app/`; solo nei `repositories` di `composer.json` |
| `README.md` | wiki legacy in `docs-archive-2026/` | la directory non esiste ne' nel modulo ne' nella radice del repo |
| `INDEX.md` | Services 2 (`SubtitleService`, `VideoStream`) | `app/Services` non esiste; `Actions/Stream` contiene solo `StreamVideoAction` |
| `INDEX.md` | Models 8, Migrations 3, Filament Resources 30, "101+ classi" | Models 4 (+4 Policy), 5 file di migrazione, 41 file in `app/Filament` (3 Resource), 124 file PHP |
| `index.md` | `SubtitleService`, `VideoStream`, `MediaService` come servizi disponibili | nessuno dei tre esiste |
| `index.md`, `architecture.md` | HLS/DASH, watermark automatico, CDN generico | HLS 0 riscontri, DASH 0, watermark 0; esiste solo CloudFront (12 file) |
| `ARCHITECTURE.md` | `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`, `MediaItem`, `CollectionResource`, consumatori Activity e Lang | classi assenti (0 riscontri in `app/` e `tests/`); consumatori non confermati |
| `index.md` | 55 link a file inesistenti (27 bersagli distinti, ripetuti per concatenazione di due indici) | resi testo "non presente" |
| `00-index.md`, `wiki/00-index.md` | 4 e 10 link rotti, emoji, "Compliant" non provato | copie per variante di maiuscole, marcate `superseded` |
| `docs/lambda_function.py`, `lambda-function.py` | (nessun docs li cita) | identici (`cmp`), esempio AWS Lambda con ffmpeg; nessun uso nel modulo: zero riscontri di "lambda" in `app/`, `config/`, `tests/` |

Struttura dei docs (548 file `.md`): radice 275, `wiki/` 94, `bmad/` 68, `roadmap/` 29, `stories/` 22, `_integration/` 13, `llm-wiki/` 7, `html2pdf/` 7, `raw/` 6, `performance/` 5. Radice per famiglia (regole sul nome del file, non sul contenuto): PHPStan e qualita' 54, altro 46, prodotto 33, conflitti di merge 33, architettura 27, duplicati 20, MCP e AI 19, FFmpeg e video 18, Filament e migrazioni 15, S3 e AWS 10. 45 gruppi di nomi con varianti di maiuscole o separatori (103 file su 217 nomi distinti), 0 file `superseded` prima di questa passata.

## Modifiche

File toccati (tutti con mtime piu' vecchio di 10 minuti al momento della modifica; nessuna riga altrui sovrascritta, sostituzioni di stringhe esatte):

- `docs/README.md`: scopo, linkage, quick start e limiti verificati; rimossa la citazione di `docs-archive-2026/`.
- `docs/00-INDEX.md`: stato verificato, documenti canonici, mappa delle directory (canonica, evidence, legacy), famiglie della radice con conteggi; frontmatter `type: index`, `status: active`.
- `docs/index.md`: tabella "Module Content Overview" corretta, riferimento a `architecture.md`, riga story aggiornata.
- `docs/index.md`: nota di bridge, link inesistenti ridotti a testo, blocco "Servizi disponibili" corretto, intestazione spuria di 9 righe (residuo di merge) rimossa.
- `docs/architecture.md`: correzioni su Tenant, Services, HLS/DASH, watermark, CDN, conteggi; nota sulla sezione copiata da `ARCHITECTURE.md`; frontmatter spurio interno rimosso.
- `docs/ARCHITECTURE.md`: `docs-organizer.py stale --file ARCHITECTURE.md --fix` (status `stale` e nota).
- `docs/00-index.md`, `docs/wiki/00-index.md`, `docs/wiki/00-INDEX.md`, `docs/wiki/index.md`: `status: superseded` con `superseded_by`; contenuto conservato; `wiki/00-INDEX.md` non aveva frontmatter.
- `docs/wiki/index.md`, `docs/wiki/README.md`: inventario reale della wiki (94 file, 13 sottocartelle); il vecchio README descriveva una struttura inesistente.
- `docs/wiki/log.md`, `docs/decision-log.md`: voce datata del 2026-10-14.

Nessun file cancellato, spostato o rinominato.

## Verifica (output reale)

- `docs-organizer.py --busy-minutes 0 links laravel/Modules/Media/docs --by-name` (sola lettura), eventi `unresolved` sui file toccati: prima 69, dopo 0. Per file: `index.md` 55 a 0, `wiki/00-index.md` 10 a 0, `00-index.md` 4 a 0, gli altri gia' 0 (i riferimenti alla presente story sono stati risolti scrivendola). Totale modulo: 769 a 700.
- Baseline errata: alle 07:38 lo stesso comando senza `--busy-minutes 0` dava 3 eventi, perche' i file toccati da meno di 10 minuti (le passate meccaniche delle 07:28) venivano esclusi senza segnalarlo; con `--busy-minutes 0` i file e gli eventi erano 548 e 769.
- `docs-organizer.py --busy-minutes 0 frontmatter` (dry-run): nessun evento sui 14 file toccati dopo la rimozione dei blocchi spuri; YAML letto con `yaml.safe_load` su tutti e 14, chiavi `title`, `type`, `status`, `updated`, `tags`, `qmd` presenti.
- `php artisan list media`: `media:convert-video  Convert Video`. `php artisan route:list --name=media`: `Showing [19] routes`, tutte `media/admin/...`.
- `vendor/bin/phpstan analyse Modules/Media --memory-limit=3G --no-progress --error-format=raw` da `laravel/`: exit 0, nessun errore.
- Pest non eseguito: la suite usa la connessione `media` e non e' stato verificato l'isolamento dal DB di sviluppo con config cache attiva.

## Decisioni

1. `00-INDEX.md` e' l'unico indice operativo; le copie per variante di maiuscole sono `superseded`, non cancellate (nessun indice con nome alternativo).
2. `ARCHITECTURE.md` e' `stale` e non viene riscritto: la fonte e' `README.md` piu' `architecture.md` corretta.
3. I link inesistenti negli ingressi diventano testo "non presente" invece di essere puntati a file "simili": nessun bersaglio inventato. `--annotate` non e' stato usato perche' lavora su tutta la cartella e non su un file.
4. Le righe aggiunte sono in italiano senza emoji; le copie `superseded` conservano il testo originale, emoji compresi.

## Aperto

- 700 eventi `unresolved` restano in 230 file del modulo (primi: `duplicate-methods-analysis.md` 189, `wiki/bottlenecks.md` e `bmad/bottlenecks.md` 17 ciascuno, `bottlenecks.md` 15, `conflitti-merge-risolti*.md` 13): sono copie e cronaca, da trattare con DOC-004.
- Dry-run `frontmatter` con `--busy-minutes 0` dopo le mie correzioni: 67 file senza chiavi richieste (per lo piu' `status`) e 5 blocchi spuri da correggere a mano; l'esclusione silenziosa dei file recenti ha lasciato fuori questi file dalla passata del lead.
- 45 gruppi di nomi con varianti di maiuscole nella radice: servono migration map e revisione umana (DOC-004, DOC-006).
- Contenuto non verificato riga per riga: `ffmpeg-usage.md`, `queueable-actions.md`, `testing.md`, `MIGRATIONS.md`, `phpstan-level10-fixes.md`, `dependency-intelligence.md` (versioni da `composer show` del 2026-03-02) e i documenti di prodotto.
- Codice (fuori perimetro docs): `app/Filament/Clusters/` contiene un file tracciato da 0 byte in una directory dal nome corrotto accanto a `Test/`; due file di create per `medias` e per `temporary_uploads` (la nota `wiki/concepts/temporary-uploads-migration-consolidation.md` dichiara una sola migrazione per modello); `ConvertController` e `resources/views/convert.blade.php` senza rotta; `app/Conversions` e `app/conversions`, `tests/Filament` e `tests/filament` (story 16-4).
- Nessun commit eseguito; il second brain (`bashscripts/ai/wiki/memories/`) e `llm-wiki-qmd.sh update` restano al lead.


<a id="inbound-media-rights-story-1d1c7c084a"></a>

## Diritti e accessibilità dei media editoriali

Fonte `stories/inbound-media-rights.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
id: IM-MEDIA-001
title: "Diritti e accessibilità dei media editoriali"
type: story
module: Media
epic: "I Governance editoriale"
status: backlog
priority: P1
owner: module:Media
scope: "laravel/Modules/Media/docs/"
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, media, copyright, accessibility]
qmd: "cover article event alt text diritti media"
related: [IM-BLOG-001, IM-UI-001]
issues: []
discussions: []
~~~

</details>

# Diritti e accessibilità dei media editoriali

## Richiesta / scopo
Come redazione voglio pubblicare cover e allegati con diritti verificati, testo alternativo utile e dimensioni adeguate.

## Acceptance Criteria
- [ ] Ogni media pubblicato ha titolarità/licenza e scadenza quando applicabile.
- [ ] Il testo alternativo descrive lo scopo e non duplica la didascalia.
- [ ] Immagini decorative e informative sono distinguibili.
- [ ] Il tema non nasconde informazioni essenziali solo nell'immagine.

## Tasks / Subtasks
- [ ] Riutilizzare metadata Media esistenti.
- [ ] Aggiornare checklist editoriale.
- [ ] Verificare card e dettaglio nei temi.

## Owned File / Module Scope
Docs e contratti Media; nessun upload system nuovo.

## Testing / Verifica
Audit manuale alt text, diritti e responsive image.

## Dipendenze
IM-BLOG-001, IM-UI-001.


<a id="media-convertwidget-unmatched-ignore-story-5fe0eeed6f"></a>

## ConvertWidget - commento phpstan-ignore che non copre piu' nessun errore

Fonte `stories/media-convertwidget-unmatched-ignore.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: ConvertWidget - commento phpstan-ignore che non copre piu' nessun errore
status: review
owner: Media
created: 2026-10-29
related:
  - ../../../Geo/docs/stories/geo-exposed-attribute-filament-511.story.md
~~~

</details>

# ConvertWidget: commento phpstan-ignore che non copre piu' nessun errore

## Fase BMAD

Dev, correzione di errori PHPStan dopo il pull dei sottomoduli e il `composer update -W` (2026-10-29).

## Problema

`app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:33`: PHPStan segnala
`ignore.unmatchedIdentifier`. Sulla proprieta' `$view` c'e' `/** @phpstan-ignore property.defaultValue */`,
ma quell'errore non viene piu' riportato.

## Analisi

- Il commento arriva dal commit upstream `af9cc1b0` (2026-10-28, messaggio ".").
- Sopra c'e' anche `/** @var view-string */`. PHP legge solo l'ultimo docblock prima della proprieta',
  quindi finora valeva il commento di ignore e il `@var` restava senza effetto.
- `property.defaultValue` nasce dal controllo di Larastan sui `view-string`. Dopo l'aggiornamento
  (Larastan da 3.13.0 a 3.13.2) il valore `media::filament.widgets.convert` e' accettato. La vista
  esiste: `resources/views/filament/widgets/convert.blade.php`.
- Le regole del progetto non ammettono `@phpstan-ignore` (`phpstan.neon` con `ignoreErrors` vuoto).

## Decisione

Si toglie la riga `/** @phpstan-ignore property.defaultValue */`. Resta `/** @var view-string */`, che
torna a valere ed e' lo stesso tipo della proprieta' `$view` in `Filament\Widgets\Widget`.

Nello stesso file Pint segnalava `ordered_imports` (gia' su HEAD): l'`use` di
`ResolveMediaExporterAction` e' tornato in ordine alfabetico. Nessun altro cambiamento.

## Verifica (2026-10-29)

- `php -l` pulito, Pint passed.
- PHPStan sull'intero progetto: **0 errori**. Togliere il commento non fa riapparire `property.defaultValue`.
- Pest `tests/Unit/MediaGapAttackCoverageTest.php` (l'unico che usa `ConvertWidget`): 3/3.
- PHPMD non eseguibile dopo il `composer update -W` del 2026-10-29 (vedi
  `Quaeris/docs/stories/quaeris-tests-filament-511-islazyloaded.story.md`).

## PHPMD dopo il ripristino del PHAR (2026-10-29)

PHPMD 2.15.0 da `laravel/tools/phpmd.phar` (story `docs/stories/phpmd-phar-wrapper-restore.story.md`) sui file
toccati qui, confrontati con la versione HEAD: nessun finding nuovo, nessun fatal. I finding presenti c'erano gia'.


<a id="media-docs-conflict-marker-cleanup-story-35b6c6b1b3"></a>

## media docs conflict marker cleanup 2026 09 22.story

Fonte `stories/media-docs-conflict-marker-cleanup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "media docs conflict marker cleanup 2026 09 22.story"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "media docs conflict marker cleanup 2026 09 22.story"
issues: []
discussions: []
~~~

</details>

# Story: Media: pulizia marker di conflitto residui in docs/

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
committati (struttura piatta, un blocco per conflitto, nessun annidamento -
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
  hardcoded: Media e' un modulo condiviso fra piu' progetti (`git remote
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


<a id="media-mixed-type-reduction-story-1a6e7005e6"></a>

## Riduzione uso di mixed nel modulo Media

Fonte `stories/media-mixed-type-reduction.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

# Riduzione uso di mixed nel modulo Media

## Contesto

Convenzione di progetto: "cerchiamo di non usare mixed, quando lo troviamo
cerchiamo di sostituirlo con qualcosa di adeguato": best effort, non 100%
coverage. Il modulo Media aveva 51 file con `mixed` (nativo o solo docblock).

Prima di iniziare, `git status --short` su `Modules/Media` ha mostrato 124
file gia' modificati e non committati da un'altra sessione concorrente (vedi
memoria `multi-agent-same-repo-race`), inclusi alcuni file con `mixed`: in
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
  - `app/Actions/Subtitle/ParseSubtitleXmlAction.php`: array-shape esplicita
    con le 6 chiavi tipizzate al posto di un union `float|int|string|mixed`
    ridondante (il `mixed` finale rendeva inutile l'intero union).
  - `app/Actions/Diagnostic/S3/RunS3SaveTestAction.php`: array-shape
    annidata, verificando a monte che `GetCloudFrontSignedUrlAction::execute()`
    e `FilesystemAdapter::temporaryUrl()` restituiscano `string`.
  - `app/Filament/Resources/MediaResource/Pages/ConvertMedia.php` -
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


<a id="media-mobile-camera-upload-story-e0937c8aca"></a>

## Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser

Fonte `stories/media-mobile-camera-upload.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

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
| Admin FilePond senza riduzione | `CameraPhotoUpload::make('images')` (Media, story parallela [camera-photo-upload-component](raccolta-storie-e-requisiti-parte-c.md#camera-photo-upload-component-story-72608dc717)): resize nativo FilePond 1920 `contain`, senza upscale | Funzione gia' presente in Filament 5 (plugin FilePond image-transform); il limite `maxSize` si controlla prima della riduzione, quindi resta 10 MB |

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
| Sessione parallela (story [camera-photo-upload-component](raccolta-storie-e-requisiti-parte-c.md#camera-photo-upload-component-story-72608dc717)) | **Collisione 17:30**: le due sessioni hanno toccato `TicketForm` insieme. Oggi il campo e' `CameraPhotoUpload::make('images')` (Media, default 1920 `contain`, no upscale, nomi non deprecati) **piu'** le 4 chiamate inline `imageResize*` 2048 di questa story, che vincono perche' vengono dopo | Da decidere qui: proposta = togliere le 4 chiamate inline (PHPStan: 4 errori `Call to deprecated method imageResize*()` alla riga 337) e lasciare il componente |
| Sessione parallela | **Misura** col `file-upload.js` vero di Filament 5.10 (qualita' JPEG non configurabile, circa 0,92), foto 4000x3000 9,9 MB caso peggiore: 2048 px = **1,84 MB**, 1920 px = **1,51 MB**. Con l'overhead multipart 2048 sta a ridosso dei 2 MB | Proposta: 1920 anche in `camera-image.js` per avere un solo numero (`CameraPhotoUpload::MAX_SIDE`) |
| Sessione parallela | Resize globale (`FileUpload::configureUsing`) misurato e scartato: SVG riscritti, GIF animate diventano PNG, PNG piccoli ingrassano. Dettagli: [camera-photo-upload-research.md](../../camera-photo-upload-research.md) | Coerente con questa story (opt-in) |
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
- Build del tema (`npm run build && npm run copy`): `window.MediaCameraImage` in `app-*.js`; `heic2any` solo in `vendor-image-conversion-*.js`,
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


<a id="media-module-bmad-setup-story-f9ba4050a4"></a>

## Media Module BMAD Setup

Fonte `stories/media-module-bmad-setup.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: epic-story
title: Media Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Media
~~~

</details>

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


<a id="media-phpstan-swarm-pest-uses-group-fix-falsi-positivi-descr-2b5e92b8b2"></a>

## Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest

Fonte `stories/media-phpstan-swarm-pest-uses-group-fix-falsi-positivi-describe.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest"
type: alias
status: superseded
canonical: "stories/media-phpstan-swarm-pest-uses-group.story.md"
qmd: "media-phpstan-swarm-pest-uses-group-fix-falsi-positivi-describe.story alias superseded"
~~~

</details>

# Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest

Documento identico al canonico: [media-phpstan-swarm-pest-uses-group.story.md](raccolta-storie-e-requisiti-parte-c.md#media-phpstan-swarm-pest-uses-group-story-f4cf44c2fd).

Canonico: `laravel/Modules/Media/docs/stories/media-phpstan-swarm-pest-uses-group.story.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="media-phpstan-swarm-pest-uses-group-story-f4cf44c2fd"></a>

## Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest

Fonte `stories/media-phpstan-swarm-pest-uses-group.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - ./media-quality-gate.story.md
~~~

</details>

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
dichiarazione condizionale senza l'estensione dedicata: e in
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
  commenti separati: uno sopra `describe(` (`function.void`) e uno sopra
  `})->group('media-db');` (`method.nonObject`): perche' l'ignore-next-line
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
- Sintassi: `php -l` su tutti i 34 file: 0 errori.
- Grammatica dell'ignore comment: verificata con repro isolato (stub locale
  di `uses()`/`->group()` con firme reali) in un neon minimo separato dal
  progetto: `/** @phpstan-ignore-next-line method.nonObject, function.void
  (...) */` sopprime esattamente i due identifier attesi.
- PHPMD (`./tools/phpmd.sh Modules/Media text
  Modules/Media/phpmd.ruleset.xml --exclude
  'vendor,node_modules,bootstrap,caches,tests,docs'`): gira (esclude
  `tests/`, quindi non tocca i file di questa story), tutti i finding sono
  preesistenti in `app/` (CamelCase, BooleanArgumentFlag, complessita',
  ecc.), nessuno introdotto da me: non ne ho risolto nessuno, fuori dal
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

## Second brain: pattern da ricordare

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
coordinatore: nessuno spostamento necessario.

## File toccati

34 file in `Modules/Media/tests/Unit/**` (vedi commit). Nessun file in
`app/`, `docs/stories/` root o `docs/sprint-status.yaml` root toccato.


<a id="media-phpstan-swarm-verifica-fonti-story-24ea00883f"></a>

## Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit

Fonte `stories/media-phpstan-swarm-verifica-fonti.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
id: media-phpstan-swarm-verifica-fonti
slug: media-phpstan-swarm-verifica-fonti
title: "Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit"
description: "Verifica scope-prima-errore sui file Media del brief swarm: il FATAL Media.php:458 e gli internal error non sono riproducibili, il codice usa gia' Safe/generics. Nessuna modifica al codice."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
priority: high
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, story, phpstan, quality-gate, media, swarm, second-brain]
related:
  - ./01.Media-phpstan-fix.story.md
  - ./media-quality-gate.story.md
  - ./media-mixed-type-reduction.story.md
~~~

</details>

# Media PHPStan swarm: verifica fonti, nessun edit necessario

## Fase BMAD: Analysis (Quick Flow, fix/probe)

## Richiesta

Brief swarm PHPStan, scope `laravel/Modules/Media/`: FATAL `Media.php:458`
Unterminated comment + internal error ambiente su `UploadFileAction`
(`is_readable`), `SaveAttachmentsAction` (`basename`), `MediaFactory`
(`random_int`), `TemporaryUpload` (`is_a`), `FileExtensionRule`
(`mb_strtolower`), `SubtitleService` (`SimpleXMLElement`); cercare altri
errori Media; story BMAD; no QMD; vincoli neon/baseline/ignore e git
intoccabili, forward-only.

## Scopo ricostruito per file (prima dell'errore)

| File | Scopo | Stato rilevato 2026-10-15 |
|---|---|---|
| `app/Models/Media.php` | Modello Spatie esteso: query per sessione, relazioni creator/temporaryUpload/mediaConverts, helper URL conversioni | Sano: ~240 righe, chiude con `}`. Riga 458 non esiste. Nessun commento unterminated, docblock property/method integri |
| `app/Actions/S3/UploadFileAction.php` | Upload file locale su S3 via ObjectUploader con logging | Sano: `Safe\fopen/fclose/filesize/mime_content_type`; `file_exists`/`is_readable` nativi (Safe non li wrappa, corretto non wrappare) |
| `app/Actions/SaveAttachmentsAction.php` | Salva allegati in media library via file temporaneo | Sano: `Safe\file_put_contents/tempnam/unlink`; `basename`/`file_exists` nativi (corretto) |
| `database/factories/MediaFactory.php` | Factory stati default/image/document + mime map | Sano: `@extends Factory<Media>`, `random_int` nativo (lancia ValueError nativo, nessun wrapper Safe richiesto) |
| `app/Models/TemporaryUpload.php` | Upload temporanei con session affinity, conversioni preview, move | Sano: nessun `is_a`; `\is_string` nativo in `getDiskName` (corretto) |
| `app/Rules/FileExtensionRule.php` | ValidationRule estensioni ammesse | Sano: `mb_strtolower` nativo (Safe non lo wrappa); closure tipizzata `lowercase-string` |
| `SubtitleService` | Non esiste nel modulo | Superato da `Actions/Subtitle/ParseSubtitleXmlAction.php` + `ExtractSubtitlePlainTextAction.php`, entrambi con `Safe\simplexml_load_string/realpath` e throw tipizzate |
| `app/Models/MediaConvert.php`, `BaseModel.php`, factories restanti, `AttachMediaAction`, `GenerateTemporaryUploadPathAction`, `GetAttachmentsSchemaAction`, subtitle actions restanti | Supporto conversioni/casts, path temporanei, schema allegati | Letti interi: sintassi sana, generics presenti (`BelongsTo<Media, $this>`, `list<string>`, `array<string, mixed>`) |

## Causa radice: ground truth stale, non codice rotto

1. `phpstan_modules_initial.json` e `phpstan_output.txt` **non esistono** nel
   repo (verificato listing root, `.tmp/`, `bmad-output/`). Il brief descrive
   uno stato superato: swarm/story precedenti (v. `01.Media-phpstan-fix`,
   `media-quality-gate`, `media-mixed-type-reduction`) hanno gia' portato
   Media a zero errori con esattamente le tipizzazioni richieste
   (`Safe\`, string, generics).
2. Gli "internal error ambiente" citati sono per natura **ambiente**
   (symbol discovery Larastan), non correggibili nel codice senza workaround
   vietati: correttamente **segnalati, non aggirati**.
3. Report esistenti a root confermano: `media_report.json` (internal error su
   `tests/Unit/Models/MediaTest.php`) e `media_report_2.json`
   (`function.notFound` Pest nella stessa fixture) riguardano solo `tests/`,
   che `phpstan.neon` **esclude dal gate** (`excludePaths:
   laravel/Modules/*/tests`). Fuori gate, nessuna azione.

## Modifiche

Nessuna. `phpstan.neon`, baseline, ignore, git: intoccati. Principio
ponytail: il diff piu' corto che risolve un problema gia' risolto e' nessun
diff.

## Verifica

- Lettura integrale dei file in tabella (scope-prima-errore); nessun marker
  `<<<<<<<`, nessun commento unterminated, docblock preservati.
- Gate canonico (`./vendor/bin/phpstan analyse Modules/Media`, `php -l`,
  Pest mirato) **non eseguibile in questa sessione**: tool bash legato a
  sandbox Daytona senza `DAYTONA_API_KEY`, quindi niente esecuzione. La
  verifica resta statica e va ripetuta dal coordinatore con env funzionante.
- Lock/unlock file: non applicabili (nessun edit, nessun comando eseguibile);
  nessun conflitto di ownership.
- QMD/second-brain update: omesso su istruzione del brief ("No QMD"); spetta
  al coordinatore a swarm fermo.

## Decisioni

- D1: nessun edit su codice sano: rifare tipizzazioni esistenti sarebbe churn.
- D2: internal error ambiente si segnalano, mai si workaroundano (coerente con
  divieto baseline/ignore).
- D3: report `media_report*.json` su `tests/` esclusi dal gate: nessuna azione.

## Aperto

- TODO(coordinatore): run canonico `cd laravel && ./vendor/bin/phpstan analyse
  Modules` con exit code + conteggi json a swarm fermo; questa verifica Media
  e' statica in attesa di env con shell.
- Claim: perimetro `laravel/Modules/Media/` verificato senza modifiche; file
  condivisi/base (Xot, vendor) non toccati.


<a id="media-quality-gate-story-a99fdd2cc9"></a>

## Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)

Fonte `stories/media-quality-gate.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - ./media-services-to-actions.story.md
  - ./media-mixed-type-reduction.story.md
  - ../coverage.md
  - ../../../../docs/chat/xot-blade-component-bootstrap-crash-wip.md
~~~

</details>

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
  incompatibile con Pest 5: memoria second brain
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
  `name`/`class`/`ns`): stessa classe di bug gia' documentata in
  `docs/chat/xot-blade-component-bootstrap-crash-wip.md` per un file
  analogo di Cms (li' gia' corretto), ma questa istanza dentro Xot stesso
  non era stata trovata. Fuori dal lock/scope di questo task (modulo Xot,
  non Media, nessun lock preso su Xot): non toccato.
- `Modules/Media/README.md` ha 3 blocchi di marker di merge reali
  (`<<<<<<< .merge_file_...` / `=======` / `>>>>>>> .merge_file_...`) nel
  working tree, non committati da me (`HEAD` e' pulito, `git status` segna
  `M`): presumibilmente lavoro di un'altra sessione in corso. Non toccato,
  segnalato come bloccante.
- `git status --short` su `Modules/Media` mostrava **122 file gia' modificati
  o non committati** prima di qualunque mio edit (docs, lang, test, Actions),
  confermando drift esteso di sessioni concorrenti gia' documentato in note
  precedenti dello stesso `coverage.md`. Non toccati, non aggiunti al commit.

## Cosa ho fatto

Fix minimi, root-cause, verificati (nessuna @phpstan-ignore, nessuna
soppressione phpmd):

1. `app/Filament/Actions/Table/ConvertAction.php`: `MissingImport`
   (PHPMD): la `\RuntimeException` lanciata usava il leading-backslash
   invece di un `use` statement. Aggiunto `use RuntimeException;`, tolto il
   backslash dall'uso.
2. `app/Filament/Clusters/Test/Pages/AwsTest.php`: 3x
   `UnusedLocalVariable` (PHPMD): `$result = $s3->headBucket(...)` /
   `listObjectsV2(...)` / `getObject(...)` in `test_s3_connection()`,
   `test_s3_permissions()`, `test_s3_file_operations()`. Il valore di
   ritorno non veniva mai letto (la chiamata serve solo a innescare
   `AwsException` in caso di errore, gestita nel `catch`). Rimossa
   l'assegnazione, mantenuta la chiamata per l'effetto collaterale.
3. `app/Models/Policies/MediaBasePolicy.php`: `UnusedLocalVariable`
   (PHPMD): `$xotData = XotData::make()` in `before()` non era mai
   referenziato. `XotData::make()` e' un singleton cacheato (`self::$instance`)
   senza side-effect osservabile qui. Rimossa riga e `use
   Modules\Xot\Datas\XotData` inutilizzato.

PHPMD: **163 → 158 finding** (5 fix reali). PHPStan: 0 → 0 (nessuna
regressione, verificato con `clear-result-cache` prima e dopo).

## Cosa NON ho fatto (documentato, non fixato)

- ~40 finding `CamelCase*Name` su nomi snake_case che rispecchiano
  config/DB o la convenzione repo-wide del prefisso `_` per parametri Policy
  volutamente inutilizzati: non sono difetti, sono conformi alla
  convenzione osservata in `Modules/User`, `Modules/Notify` e altri.
- 15 `ShortVariable $s3`: nome idiomatico per un client SDK AWS, non un
  problema di leggibilita' reale.
- `ExcessiveClassComplexity`/`CouplingBetweenObjects`/`TooManyFields` su
  `S3Test.php` (825 righe) e `VideoEntry.php` (446 righe, gia' annotato in
  testa al file con un commento che riconosce esplicitamente questi
  finding come accettati): refactor strutturale reale, fuori dal
  minimal-impact di una chiusura gate.
- Duplicazione confermata tra `app/Filament/Actions/AddAttachmentAction.php`
  e `app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php`
  (quasi identiche, usate da due `RelationManager` diversi): consolidamento
  e' una decisione di ownership, non un fix minimale.
- `README.md` con marker di merge reali: non mio, non toccato, segnalato.
- Bug bootstrap in `Modules/Xot/app/View/Components/_components.json`: fuori
  modulo/lock, non toccato.
- PHPInsights: non installato nel repo, step non eseguibile.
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
 : quality-gate closure".

## Bloccanti

1. `Modules/Xot/app/View/Components/_components.json`: schema legacy di
   `ComponentFileData`, rompe il bootstrap dell'intera app in modo
   intermittente sotto carico concorrente. Fuori scope/lock (modulo Xot).
2. `Modules/Media/README.md`: 3 blocchi di marker di merge reali, non
   committati, non miei.
3. Ambiente sotto carico pesante da sessioni concorrenti (Activity, AI,
   altri moduli + WIP su Xot) durante l'intera sessione: ha reso ogni
   misura Pest instabile e ha richiesto piu' tentativi per ottenere un
   numero affidabile.

## Git

Repo del modulo (`.git` separato, remote `laraxot`,
`git@github.com:laraxot/module_media_fila5.git`, branch `dev`). Prima dei
miei edit: `dev` in sync con `laraxot/dev` (0 ahead, 0 behind). Aggiunti
solo i 3 file intenzionalmente modificati piu' `docs/coverage.md` e questa
story; **non** aggiunto nient'altro dei 122 file di drift pre-esistente.
Commit e push: vedi output strutturato finale per SHA e conferma remote.


<a id="media-root-txt-hygiene-story-80691af4d2"></a>

## Media root .txt hygiene

Fonte `stories/media-root-txt-hygiene.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

# Story: Media root .txt hygiene

## Contesto

Regola di igiene root modulo (canon: `bashscripts/docs/prompts/03-quality-gates.md`,
sezione "Igiene root modulo/tema"): la root di ogni `Modules/<Nome>/` ammette al
massimo 6 file `.md` e ZERO file `.txt`. Verifica del 2026-09-07 ha trovato
`Modules/Media/` con 3 file `.md` in root (sotto soglia, ok) e 2 file `.txt` in
root (0 ammessi, violazione).

## File coinvolti

- `Media_phpmd.txt`: output effimero di un run PHPMD (report path riferiscono
  `base_techplanner_fila5`, run storico non riproducibile in questo albero).
- `pest_results.txt`: output effimero (con codici ANSI) di un run Pest storico.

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


<a id="media-services-to-actions-story-6803417b89"></a>

## Conversione app/Services in QueueableAction nel modulo Media

Fonte `stories/media-services-to-actions.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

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

## Scoperta iniziale: il lavoro pesante era gia' fatto

Prima di editare, `git status --short` + lettura del codice hanno mostrato che
**un'altra sessione concorrente aveva gia' completato la conversione Kind A**
per entrambi i file, con commit gia' presenti in `git log` (`d0d8a784 fix(phpstan):
analyse Modules a zero errori`, `0593e8c4 Reduce mixed type usage in Media module`,
`0407edcb .`):

- `VideoStream::__construct()` + `start()` → `Modules\Media\Actions\Stream\StreamVideoAction`
  (`execute(string $disk, string $path, ?Media $media = null): void`, `use QueueableAction`).
  Aggiunge anche un controllo di autorizzazione (`Auth::check()` + owner/`super-admin`)
  assente nell'originale: non toccato, fuori scope di questa story.
- `SubtitleService::getFromXml()`/`get()` → `Modules\Media\Actions\Subtitle\ParseSubtitleXmlAction::execute(string $filePath): array`
- `SubtitleService::getPlain()` → `Modules\Media\Actions\Subtitle\ExtractSubtitlePlainTextAction::execute(string $filePath): string`
- `SubtitleService::upateModel()` → `Modules\Media\Actions\Subtitle\UpdateModelSubtitleFieldAction::execute(Model $model, string $filePath, string $fieldName = 'txt'): Model`
  (compone `ExtractSubtitlePlainTextAction` via `app(...)->execute()`, come da regola)

Nessun call site di produzione usava piu' `Modules\Media\Services\SubtitleService`
o `Modules\Media\Services\VideoStream`: confermato con grep sull'intero albero
`Modules/` (nessun'altra modulo referenzia queste classi). Gli unici referenziatori
rimasti erano 3 blocchi di test dentro lo stesso modulo Media.

## Classificazione per file

| File originale | Kind | Metodo → Action | Stato trovato | Azione presa |
|---|---|---|---|---|
| `app/Services/VideoStream.php` | A (god-facade a 2 responsabilita': init + streaming) | `__construct`+`start()` → `Modules\Media\Actions\Stream\StreamVideoAction::execute()` | Gia' migrato da altra sessione, Service ancora presente e referenziato solo dai test | Cancellata la classe Service; aggiornati i 2 test che la istanziavano direttamente |
| `app/Services/SubtitleService.php` | A (god-facade, 6 metodi pubblici indipendenti) | `getFromXml`/`get` → `ParseSubtitleXmlAction`; `getPlain` → `ExtractSubtitlePlainTextAction`; `upateModel` → `UpdateModelSubtitleFieldAction`; `setFilePath`/`setModel`/`getModel`/`srtToVtt`/`getInstance`/`make` → non migrati (statici singleton/setter, non usati da nessun caller di produzione) | Gia' migrato da altra sessione | Cancellata la classe Service |
| `app/Actions/Stream/SubtitleService.php` | Scarto: duplicato residuo, non un Kind A/B valido | n/a | Copia letterale e non convertita di `app/Services/SubtitleService.php`, lasciata sotto `app/Actions/Stream/` senza `QueueableAction` ne' `execute()` (probabile file intermedio dimenticato dalla sessione che ha fatto la migrazione) | Cancellata: per la regola stessa ("una classe senza un vero execute() non vive in Actions/"), un duplicato statico del vecchio Service non ha nessun titolo per stare in `Actions/` |
| `app/Services/SubtitleService.php.bak`, `app/Services/VideoStream.php.bak` | Scarto: backup orfani | n/a | Copie `.bak` tracciate in git, mai referenziate da nessun autoload/require | Cancellate insieme agli originali |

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
       vecchio `VideoStream` che separava costruzione da `start()`): nessuna
       perdita di garanzie comportamentali verificabili in test;
     - test `'stream SubtitleService parses xml like the domain service'`
       (che usava il duplicato residuo `Modules\Media\Actions\Stream\SubtitleService`)
       sostituito con `'UpdateModelSubtitleFieldAction extracts the plain text
       and stores it on the model field'`: nuova copertura reale per
       `UpdateModelSubtitleFieldAction`, prima non testata.
   - `tests/Unit/MediaCoverage100RemainingTest.php`: rimosso
     `use Modules\Media\Services\VideoStream;` e il ramo del test che
     istanziava `new VideoStream(...)`, mantenuto il ramo equivalente su
     `StreamVideoAction::execute()` (test rinominato
     `'StreamVideoAction rifiuta un path inesistente sul disco'`).
3. `secondsToHms()`: privato sia nel vecchio `SubtitleService` sia nel nuovo
   `ParseSubtitleXmlAction`: resta coperto indirettamente dal test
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
  `MediaTest.php` e `MediaFilamentAndActionsTest.php`: tutti relativi a cast
  del model `Media` (`id`/`uuid`/`user_id`) e a conteggi su query DB
  (`toHaveCount`), nessuno tocca `SubtitleService`, `VideoStream`,
  `StreamVideoAction` o le Actions `Subtitle/*`; nessuno di questi file e'
  stato toccato in questa story. Rilancio mirato dei soli file toccati
  (`MediaHighestMissCoverageTest.php`, `MediaCoverage100RemainingTest.php`,
  `Actions/Subtitle/ParseSubtitleXmlActionTest.php`,
  `MediaGapAttackCoverageTest.php`) → 24 passed, 0 failed.

## File toccati in questa sessione

- `app/Services/SubtitleService.php`: cancellato
- `app/Services/SubtitleService.php.bak`: cancellato
- `app/Services/VideoStream.php`: cancellato
- `app/Services/VideoStream.php.bak`: cancellato
- `app/Actions/Stream/SubtitleService.php`: cancellato (duplicato residuo)
- `tests/Unit/MediaHighestMissCoverageTest.php`: aggiornato
- `tests/Unit/MediaCoverage100RemainingTest.php`: aggiornato

Nessun altro modulo referenziava le classi Service di Media: nessun commit
cross-modulo necessario.


<a id="media-test-mai-eseguiti-e-doppioni-maiuscole-story-9b89da373f"></a>

## Media: test mai eseguiti e doppioni per sole maiuscole

Fonte `stories/media-test-mai-eseguiti-e-doppioni-maiuscole.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media: test mai eseguiti e doppioni per sole maiuscole"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Media
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente su quale variante tenere e su quale lato allineare i 3 test rossi", "guardia DB dentro", "verdetto Pest P0 dell'utente"]
related: [./16-4-media-case-variant-consolidation.md, ./16-2-case-variant-dirs-guard.md, ./phpstan-test-wave-media.story.md, ./services-to-actions-media.story.md, ./media-quality-gate.story.md, ./media-webm-non-registrato-e-clip-livewire.story.md, ../case-sensitivity-rules.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, media, pest, phpunit, suffix, case-sensitivity, tests]
~~~

</details>

# Media: test mai eseguiti e doppioni per sole maiuscole

Fase BMAD: Analisi (nessun test eseguito, nessun file di test toccato).

## Richiesta

Come maintainer del modulo Media voglio che ogni file di test scritto venga davvero raccolto da Pest e che esista una sola copia per nome, cosi' che "verde" voglia dire che i test girano.
Il perche': `laravel/phpunit.xml:11-12` raccoglie solo i file che finiscono per `Test.php` (con la T maiuscola), quindi un test salvato in minuscolo non gira mai e nessuno se ne accorge; in piu' la stessa coppia esiste in due cartelle che differiscono per le maiuscole. Il tema dei doppioni e' gia' in [16-4](raccolta-storie-e-requisiti-parte-b.md#16-4-media-case-variant-consolidation-0a66e30fc8) e in [phpstan-test-wave-media](./phpstan-test-wave-media.story.md) ("Aperto" punto 3); qui c'e' il delta: il difetto del suffisso, il confronto dei quattro file e il triage dei 3 test rossi.

## Scopo

`MediaConvertResourceTest` verifica che il form di conversione (`MediaConvertForm`) esponga un `Radio` e un `TextInput`: serve a non rompere in silenzio la scelta del formato di conversione. `MediaHighestMissCoverageTest` e' uno sweep di copertura sulle classi Filament e sui comandi del modulo.

## Stato misurato

Misure del 2026-10-20 13:54 UTC, da `laravel/`.
- Suffisso: `sed -n 11,12p phpunit.xml` stampa `<directory suffix="Test.php">tests</directory>` e `<directory suffix="Test.php">Modules/*/tests</directory>`; il suffisso e' confrontato in modo sensibile alle maiuscole.
- Media: `/usr/bin/find Modules/Media/tests -type f -name '*.php' | wc -l` stampa `48`; con `-name '*Test.php'` stampa `40`; i 6 di supporto sono stub, fixture, `TestCase.php`, `Pest.php`; i 2 non raccolti sono `tests/Filament/Resources/mediaconvertresourcetest.php` e `tests/filament/resources/mediaconvertresourcetest.php`. Controprova: `/usr/bin/find Modules/Media/tests -type f -iname '*test.php' | wc -l` stampa `42` (40 + 2): il filtro vede i nomi in minuscolo.
- Stesso difetto fuori da Media, due metodi concordi: `git ls-files -- 'Modules/*/tests/*' | grep -iP 'test\.php$' | grep -vP 'Test\.php$' | wc -l` e `/usr/bin/find Modules/*/tests -type f -iname '*test.php' ! -name '*Test.php'` danno `17`: Cms 10, Media 2, Notify 2, Gdpr 1, Geo 1, Xot 1. Non sono di Media: vanno segnalati ai rispettivi moduli.
- Doppioni: `git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d` stampa 1 chiave, che raccoglie 4 file (l'altra sessione parla di "4": sono 4 file di un solo gruppo, non 4 coppie). Le directory `tests/Feature` e `tests/feature` della 16-4 sono gia' risolte (`ls Modules/Media/tests` mostra solo `Filament` e `filament` come coppia).
- Fuori da `tests/` restano altre 2 coppie per maiuscole in `app/conversions` (`PowerPoint`, `Webm`): le tratta [media-webm-non-registrato-e-clip-livewire](raccolta-storie-e-requisiti-parte-c.md#media-webm-non-registrato-e-clip-livewire-story-1a0a404b49).
- I 4 file hanno lo stesso namespace `Modules\Media\Tests\Filament\Resources` e lo stesso test "get form schema returns expected components". Differenze lette con `diff`: `Filament/Resources/MediaConvertResourceTest.php` (23 righe) chiama `(new MediaConvertForm)->getFormSchema()` e usa `Modules\Media\Tests\TestCase`; `filament/resources/MediaConvertResourceTest.php` e `filament/resources/mediaconvertresourcetest.php` sono identici fra loro (stesso md5) e chiamano `app(MediaConvertResource::class)->getFormSchema()`; `Filament/Resources/mediaconvertresourcetest.php` fa lo stesso ma con `Tests\TestCase` (la base dell'app, non del modulo). Solo 2 dei 4 vengono raccolti (quelli in `Test.php`).
- Storia: i tre doppioni sono comparsi con il commit `4d58d665` del 2026-10-08 (`git -C Modules/Media log --name-status -- tests/Filament tests/filament`); [case-sensitivity-rules](raccolta-funzionalita.md#case-sensitivity-rules-c94f3d8346) dice che la variante minuscola era stata rimossa: non e' vero.
- 3 test rossi (riportati da [phpstan-test-wave-media](./phpstan-test-wave-media.story.md) e [services-to-actions-media](raccolta-storie-e-requisiti-parte-c.md#services-to-actions-media-story-88fcb58dd4), non rieseguiti oggi). Cause lette nel codice: `tests/Unit/MediaHighestMissCoverageTest.php:66` pretende la chiave `file` in `MediaForm::getFormSchema()`, che restituisce `name`, `file_name`, `mime_type`, `disk`, `size`, `collection_name` (`MediaResource/Schemas/MediaForm.php:18-25`); `:78` chiama `ListMedia::getTableColumns()`, che e' `final` in `Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:85` e restituisce `[]` (le colonne vivono in `Tables/MediaTable.php:28`, dove `file_name` c'e'); `:140` riflette `ViewMedia::getInfolistSchema()`, che nella pagina non esiste (`grep -n getInfolistSchema Media/app/Filament/Resources/MediaResource/Pages/*.php` e `Xot/app/Filament/Resources/Pages/*.php`: 0 righe; il metodo e' in `Schemas/MediaInfolist.php:16`) e `media_grid` non e' tra le sue chiavi. Quindi i test 2 e 3 cercano il dato nella pagina invece che nella classe Table/Schema.

## Lavoro

1. Scegliere la copia da tenere leggendo i file, non per data (regola della 16-4). Raccomandata: `tests/Filament/Resources/MediaConvertResourceTest.php`: chiama lo schema direttamente e usa la `TestCase` del modulo.
2. Portare nel file tenuto il caso che solo le altre copie coprono: un secondo `test()` che passa dal `MediaConvertResource` e controlla le stesse chiavi (cosi' si verifica anche la delega). Poi rimuovere con `git rm` i tre doppioni (`Filament/Resources/mediaconvertresourcetest.php`, `filament/resources/*`) e la cartella `tests/filament`. Non rinominare la variante minuscola in `...Test.php`: creerebbe un terzo doppione.
3. Rendere il difetto non ripetibile: una guardia (test di architettura o Pest) che fallisca se un file sotto `tests/` finisce per `test.php` senza la T maiuscola. Per Media in questa story; per gli altri 15 file serve una riga ai moduli e, per la guardia globale, a Xot.
4. I 3 test rossi, solo dopo la ripresa di Pest: allineare il test al prodotto (usare `MediaTable`, `MediaInfolist`, le chiavi reali di `MediaForm`), salvo decisione diversa sul prodotto.
Rischio: alla ripresa di Pest i 2 test oggi invisibili possono rivelarsi rossi; sono comunque codice mai provato.

## Acceptance criteria

- [ ] `git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d | wc -l` stampa `0` (oggi `1`).
- [ ] `/usr/bin/find Modules/Media/tests -type f -name '*.php' -iname '*test.php' ! -name '*Test.php' | wc -l` stampa `0` (oggi `2`); controprova: stesso comando senza `! -name` stampa il numero dei test.
- [ ] `ls Modules/Media/tests/filament` fallisce con "No such file".
- [ ] `grep -c "^test(" Modules/Media/tests/Filament/Resources/MediaConvertResourceTest.php` stampa almeno `2`.
- [ ] Esiste la guardia sul suffisso e fallisce se si aggiunge un file `tests/x/fooboartest.php` di prova (poi rimosso).
- [ ] I 3 test di `MediaHighestMissCoverageTest.php` passano o sono rimossi con motivazione scritta; PHPStan gated su `Modules/Media/tests`: exit 0.

## Verifica

- I comandi degli AC. Dopo la guardia DB e il verdetto Pest: `cd laravel && XDEBUG_MODE=off ./vendor/bin/pest --no-coverage Modules/Media/tests/Filament/Resources/MediaConvertResourceTest.php Modules/Media/tests/Unit/MediaHighestMissCoverageTest.php`, con output atteso "passed" e nessun "skipped" per DB.
- Controprova del `0` sul suffisso: creare un file di prova `Modules/Media/tests/Unit/zztest.php` in una copia temporanea (non nel repo) e vedere che il comando lo conta; oppure applicare lo stesso `find` a `Modules/Cms/tests`, che deve stampare 10.
- `php -l` sui test toccati e PHPStan col gate dei Vincoli.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: niente `RefreshDatabase`/`migrate:fresh` nei test; non toccare `laravel/phpunit.xml` per cambiare il suffisso (cambierebbe cosa si esegue in tutto il repo); non cancellare i file di test senza decisione scritta dell'utente.

## Decisioni aperte

1. Quale copia tenere e se cancellare le altre tre. Raccomando di si: sono varianti di un test da 22 righe.
2. Per i 3 test rossi, allineare il test al prodotto (raccomando) o il prodotto al test (aggiungere `file` a `MediaForm`, `media_grid` all'infolist).
3. Una guardia globale sul suffisso, che toccherebbe i 15 file di altri moduli: serve il consenso di Xot e dei moduli.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d` e `/usr/bin/find Modules/Media/tests -type f -iname '*test.php' ! -name '*Test.php'`, per rimisurare.
2. Leggere i 4 file con `diff` (comandi nello Stato misurato), chiedere all'utente le decisioni 1 e 2.
3. Eseguire il Lavoro 1-3 con il lock, poi gli AC con i comandi indicati; il punto 4 solo quando Pest riprende.


<a id="media-webm-non-registrato-e-clip-livewire-story-1a0a404b49"></a>

## Media: generatore Webm non registrato e componente Livewire Clip

Fonte `stories/media-webm-non-registrato-e-clip-livewire.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media: generatore Webm non registrato e componente Livewire Clip"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Media
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente: cancellare Webm o completarlo", "decisione dell'utente sulla variante di maiuscole di app/conversions"]
related: [./debug-calls-removal-media.story.md, ./16-4-media-case-variant-consolidation.md, ./12.1.media-clip-not-widget.story.md, ./media-test-mai-eseguiti-e-doppioni-maiuscole.story.md, ../bmad/livewire-inventory.md, ../../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md, ../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md]
tags: [bmad, media, media-library, image-generator, ffmpeg, livewire, retire]
~~~

</details>

# Media: generatore Webm non registrato e componente Livewire Clip

Fase BMAD: Analisi e decisione (nessun PHP toccato; `Webm.php` ha una modifica non committata della story [debug-calls-removal-media](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-media-story-335851bf21)).

## Richiesta

Come maintainer del modulo Media voglio che nel modulo non resti codice che dichiara una capacita' che non ha (un generatore video che lancia sempre) ne' un componente Livewire senza vista ne' chiamanti, cosi' che il codice dica quello che fa e la regola "niente Livewire custom" sia vera anche per Media.
Il perche': `Webm::convert()` e' stato svuotato il 2026-10-20 e lancia `LogicException`; `Clip` e' un componente che la story 12.1 dava per cancellato il 2026-09-21 ed e' invece tracciato.

## Scopo

- `Conversions/VideoGenerators/Webm.php` voleva essere un `ImageGenerator` di Spatie media-library: dato un video, produrre l'immagine di anteprima, per chi carica video nelle collezioni media. E' nato da un generatore webp-to-png ed e' rimasto a meta'.
- `Http/Livewire/Card/Video/Clip.php` (86 righe) mostrava un clip e apriva un modale per cambiare `title` e `subtitle` di un modello qualsiasi (`public Model $model`), per chi cura i contenuti video lato front.

## Stato misurato

Misure del 2026-10-20 13:57 UTC, da `laravel/`.
- Non registrato: `grep -n "Webm\|VideoGenerators\|PowerPoint" config/media-library.php | wc -l` stampa `0`; controprova: `grep -n "Video::class" config/media-library.php` stampa la riga 193 (`image_generators`, righe 187-194: Image, Webp, Avif, Pdf, Svg, Video). Il solo file di config e' `laravel/config/media-library.php` (`/usr/bin/find . -name media-library.php -not -path './vendor/*'`).
- Chiamanti: `git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml'` e `rg -n -P "\bWebm\b" Modules --glob '*.php' --glob '!**/docs/**'` danno entrambi `7` righe: 2 definizioni (`app/Conversions/VideoGenerators/Webm.php:11,16` e la copia minuscola `app/conversions/videogenerators/Webm.php:11`) e 4 nel test `tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php:9,19,26,41`. Nessun chiamante di produzione.
- Ridondanza: lo `ImageGenerator` incluso in Spatie (`vendor/spatie/laravel-medialibrary/src/Conversions/ImageGenerators/Video.php:54-61`) gestisce `webm, mov, mp4, m4v` e i mime corrispondenti; `Webm` dichiara solo `mp4`, `video/mpeg`, `video/mp4` (`Webm.php:40` e `:52`) e `requirementsAreInstalled()` torna sempre `true` senza controllare ffmpeg. La factory sceglie il primo generatore in ordine di config che sa trattare il file (`ImageGeneratorFactory::forMedia`): registrato prima di `Video`, `Webm` intercetterebbe ogni mp4 e lancerebbe.
- ffmpeg: la libreria PHP c'e' (`vendor/php-ffmpeg/php-ffmpeg/src/FFMpeg/FFMpeg.php`), il binario no su questo host (`test -x /usr/bin/ffmpeg` fallisce; `config/media-library.php:213` `FFMPEG_PATH` default `/usr/bin/ffmpeg`): non so se in produzione c'e'.
- La trascodifica vera (non l'anteprima) sta altrove: `app/Actions/Video/ConvertVideoByMediaConvertAction.php` e `app/Console/Commands/ConvertVideoCommand.php`. Un `ImageGenerator` non trascodifica: il nome "Webm" e' fuorviante.
- Coppie per maiuscole in `app/`: `git -C Modules/Media ls-files app | awk '{print tolower($0)}' | sort | uniq -d` stampa 2 chiavi (`PowerPoint`, `Webm`), cioe' 4 file, tutti presenti su disco (`/usr/bin/find Modules/Media/app -ipath '*conversions*' -type f | wc -l` stampa `4`). La story [debug-calls-removal-media](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-media-story-335851bf21) scriveva che il minuscolo era solo una cartella vuota: oggi non e' vero. La copia minuscola di `Webm` ha ancora il corpo vecchio (restituisce un percorso `.webmXXX` inesistente); quella di `PowerPoint` differisce dalla maiuscola solo per la posizione di `declare(strict_types=1)`. Anche `PowerPoint` non e' in `image_generators`.
- Clip: `/usr/bin/find Modules/Media \( -path '*/Http/Livewire*' -o -path '*/app/Livewire*' \) ! -path './vendor/*'` stampa `app/Http/Livewire`, `.gitkeep`, `_components.json` (`[]`) e `Card/Video/Clip.php`. `git -C Modules/Media log -n1 --format='%h %ad' --date=short -- app/Http/Livewire/Card/Video/Clip.php` stampa `f30fc50e 2026-10-15`: il file e' vivo e modificato dopo il "cancellato" della 12.1.
- Chiamanti di Clip: 0 con due metodi. `git grep -nE "Card\\\\Video\\\\Clip|card\.video\.clip|livewire:card" -- Modules Themes app resources routes config ':!*.md'` e `rg -n -P "Card\\\\+Video\\\\+Clip|card\.video\.clip|<livewire:card\.|@livewire\(\s*['\"]card\."` non stampano nulla; controprova: `git grep -nE "<livewire:" -- Modules Themes ':!*.md' | wc -l` stampa `22`.
- Senza vista e senza ascoltatori: `render()` chiede `GetViewAction::execute('edit')` ma `/usr/bin/find Modules/Media/resources/views -ipath '*clip*' -o -ipath '*livewire*'` non stampa nulla; l'evento `showModal` emesso da `editClip()` (`Clip.php:61`) non ha ascoltatori Livewire in `Modules`, `Themes`, `resources`.
- Il piano Livewire dell'altra sessione lo classifica `RETIRE`, gemello "nessuno": [fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-fleet-story-777239ec79) tabella per classe, e [inventory](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-inventory-89565a841d). `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` (glob `Modules/*/app/Http/Livewire`) e' quindi rosso per Media per lettura (non eseguito).

## Lavoro

1. `Webm`, decisione (utente). Raccomandata A, cancellare: `app/Conversions/VideoGenerators/Webm.php`, la copia minuscola, le due `test()` su Webm in `GeneratorsAndAttachmentDataTest.php` (righe 25-48; il file ha modifiche non committate, usare il lock) e il riferimento nel commento di testa (riga 19). Il lavoro che voleva fare lo fa gia' `Video` di Spatie. Alternativa B, completare: servirebbe ffmpeg verificato, `requirementsAreInstalled()` reale, registrazione dopo `Video` in `image_generators` e test con un file vero; costo alto per un risultato che Spatie gia' offre.
2. Copie minuscole di `app/conversions/**` (`Webm`, `PowerPoint`): secondo la [16-4](raccolta-storie-e-requisiti-parte-b.md#16-4-media-case-variant-consolidation-0a66e30fc8) si leggono entrambe le copie e si tiene la PascalCase. Qui: `git rm` delle due minuscole dopo conferma. Se `PowerPoint` resta, decidere se registrarlo o cancellarlo (oggi non lo e').
3. `Clip`, ritiro: cancellare `app/Http/Livewire/Card/Video/Clip.php`, `_components.json`, `.gitkeep`; la cartella `app/Http/Livewire` sparisce. Nessun gemello da scrivere: senza chiamanti, vista e ascoltatore non c'e' funzione da portare. Se serve modificare `title` e `subtitle` di un modello da modale, e' un `EditAction` Filament con schema sulla risorsa proprietaria del modello, fuori da Media.
4. Dopo l'esecuzione aggiornare [12.1](raccolta-storie-e-requisiti-parte-b.md#12-1-media-clip-not-widget-story-2888cf21e0), [debug-calls-removal-media](raccolta-storie-e-requisiti-parte-c.md#debug-calls-removal-media-story-335851bf21) e `docs/bmad/livewire-inventory.md` con lo stato reale, e rimisurare dopo il prossimo pull: `Clip.php` e' gia' tornato una volta.
Rischio: basso; l'unico cambiamento di comportamento e' che una futura registrazione di `Webm` non sara' piu' possibile.

## Acceptance criteria

- [ ] `git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml' | wc -l` stampa `0` (variante A; oggi `7`); controprova: `git grep -nw PowerPoint -- Modules/Media/app ':!*.md' | wc -l` stampa un numero maggiore di zero.
- [ ] `/usr/bin/find Modules/Media/app -maxdepth 1 -type d -name conversions | wc -l` stampa `0` (oggi `1`).
- [ ] `/usr/bin/find Modules/Media -type d \( -path '*/app/Http/Livewire' -o -path '*/app/Livewire' \) | wc -l` stampa `0` (oggi `1`); controprova: `/usr/bin/find Modules/Media -type d -path '*/app/Http' | wc -l` stampa `1` (`app/Http` ha altro: Controllers, Middleware, Requests).
- [ ] `git grep -nE "Card\\\\Video\\\\Clip" -- Modules Themes ':!*.md' | wc -l` stampa `0`.
- [ ] `grep -c "Webm" Modules/Media/tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php` stampa `0`, mentre il test di `PowerPoint` resta.
- [ ] PHPStan gated su `Modules/Media/app/Conversions` e sul test: exit 0.

## Verifica

- I comandi degli AC, con le controprove indicate.
- `php -l` sul test toccato e PHPStan col gate dei Vincoli.
- Dopo la guardia DB: Pest sul solo `Modules/Media/tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php` (gruppo `no-media-db`, solo memoria), atteso "passed" per i test rimasti.
- Verifica funzionale dell'anteprima video: fuori da questa story, serve ffmpeg (`command -v ffmpeg` in produzione).

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare `laravel/config/media-library.php` (i generatori registrati restano quelli di Spatie); non ricreare cartelle Livewire; prima di cancellare rimisurare i chiamanti il giorno stesso.

## Decisioni aperte

1. `Webm`: cancellare (raccomando) o completare.
2. `PowerPoint`: cancellare, registrare o lasciare; oggi non e' in `image_generators` ed e' fuori da questa story. Raccomando di decidere insieme a `Webm`, per lo stesso criterio.
3. Se in produzione serve davvero un'anteprima di video: verificare che ffmpeg esista; e' una domanda di operations, non di codice.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml'` e il `find` di `app/Http/Livewire`, per rimisurare.
2. Chiedere all'utente le decisioni 1 e 2; poi, sotto lock, cancellare nell'ordine: test su Webm, `Webm` (due copie), `PowerPoint` minuscolo, `Clip` e cartella.
3. Eseguire gli AC, `php -l`, PHPStan col gate; aggiornare 12.1, la story di debug e l'inventario.


<a id="services-to-actions-media-story-88fcb58dd4"></a>

## STORY  Services -  Actions nel modulo Media (residui VideoStream e SubtitleService)

Fonte `stories/services-to-actions-media.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - ./media-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

# Services -> Actions nel modulo Media

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action
con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`).

## Analisi (lo scopo, non il messaggio)

La story di settembre [`media-services-to-actions`](raccolta-storie-e-requisiti-parte-c.md#media-services-to-actions-story-6803417b89) aveva gia' mappato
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


<a id="xotbaseresourcetable-model-audit-media-batch-story-397680ba61"></a>

## XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali

Fonte `stories/xotbaseresourcetable-model-audit-media-batch.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
~~~

</details>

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
| `MediaConvertResource/Tables/MediaConvertsTable.php` | `Modules\Media\Models\MediaConvert` | Gia' presente (sessione precedente). Verificato contro `MediaConvertResource::$model = MediaConvert::class`: corretto. |
| `MediaResource/Tables/MediasTable.php` | `Modules\Media\Models\Media` | Gia' presente (sessione precedente). Verificato contro `MediaResource::$model = Media::class`: corretto. |
| `MediaResource/Tables/MediaTable.php` | `Modules\Media\Models\Media` | Gia' presente (sessione precedente). Verificato contro `MediaResource::$model = Media::class`: corretto. |
| `TemporaryUploadResource/Tables/TemporaryUploadsTable.php` | `Modules\Media\Models\TemporaryUpload` | Gia' presente (sessione precedente). Verificato contro `TemporaryUploadResource::$model = TemporaryUpload::class`: corretto. |

## Verifica colonne (Task 2)

Colonne reali (via `Schema::getColumnListing`, sola lettura):

- `media`: `id,model_type,model_id,uuid,collection_name,name,file_name,mime_type,disk,conversions_disk,size,manipulations,custom_properties,generated_conversions,responsive_images,order_column,created_at,updated_at,created_by,updated_by,user_id,deleted_at,deleted_by`
- `media_converts`: `id,media_id,format,codec_video,codec_audio,preset,bitrate,width,height,threads,speed,percentage,remaining,rate,execution_time,created_at,updated_at,updated_by,created_by,deleted_at,deleted_by`
- `temporary_uploads`: `id,session_id,created_at,created_by,updated_at,updated_by,user_id,file_name,file_size,mime_type,status`

Esito per file:

- `HasMediasTable.php`: chiavi `id`, `name`, `created_at`: tutte presenti in `media`. OK.
- `MediaTable.php`: chiavi `id, name, file_name, mime_type, collection_name, disk, size, order_column, model_type, model_id, created_at, updated_at`: tutte presenti in `media`. OK.
- `MediasTable.php`: chiavi `id, model_type, model_id, collection_name, name, file_name, mime_type, disk, size, created_at`: tutte presenti in `media`. OK.
- `MediaConvertsTable.php`: chiavi dirette tutte presenti in `media_converts`. `media.file_name` e' una relazione (punto), saltata come da istruzioni.
- `TemporaryUploadsTable.php`: chiavi `file_name, mime_type, file_size, status, created_at`: tutte presenti in `temporary_uploads`. OK.

Nessuna colonna sospetta/rimossa trovata. Nessun `git log -S` necessario:
tutte le chiavi dirette hanno riscontro diretto nello schema.

## Dead code segnalato (non toccato, solo evidenza: Task/regola 7)

- **`MediaResource/Tables/MediasTable.php` e' probabile dead code.**
  `XotBaseResource::getTableClass()` deriva la Table da
  `Str::plural(class_basename(getModel()))`. Verificato:
  `Str::plural('Media')` restituisce `'Media'` (invariato, non `'Medias'`),
  quindi per `MediaResource` (model `Media`) la classe risolta e'
  `MediaResource\Tables\MediaTable` (esiste, usata) e MAI
  `MediaResource\Tables\MediasTable`. `grep -rn "MediasTable\b" app`
  restituisce solo la propria dichiarazione di classe: nessun'altra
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
  `threads`, `speed`, `remaining`, `rate`, `execution_time`: tutte colonne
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

## Follow-up (2026-09-11): cancellazione del dead code segnalato

Riferimento: `docs/stories/xotbaseresourcetable-dead-code-duplicate-table-classes-followup.story.md`
(root del monorepo, sincronizzato dall'orchestratore: non modificato da qui),
righe Media. Le due classi segnalate sopra come "dead code, non toccato" sono
state riverificate in modo indipendente e cancellate:

### 1. `HasMediaResource/Tables/HasMediasTable.php`: CANCELLATO

Verifiche eseguite (oltre a quelle gia' in questa story):

- `grep -rn "HasMediaResource" laravel` (tutto il monorepo): nessuna classe
  `class HasMediaResource extends ...` esiste da nessuna parte. La cartella
  `HasMediaResource/` contiene solo sottocartelle (`Actions/`, `Pages/`
  vuota, `RelationManagers/`, `Schemas/`, e la `Tables/` ora rimossa): mai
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
  (usati o referenziati da test reali): non nel perimetro di questo task.

Azione: cancellato `HasMediasTable.php`; aggiornato
`tests/Unit/MediaFilamentAndActionsTest.php` rimuovendo l'istanziazione
diretta e l'import (il test residuo copre solo `TemporaryUploadsTable`,
rinominato di conseguenza).

### 2. `MediaResource/Tables/MediasTable.php`: CANCELLATO

Verifiche eseguite:

- `Str::plural('Media')` confermato via tinker: restituisce `'Media'`
  (invariato). `XotBaseResource::getTableClass()` calcola
  `$name = Str::plural(class_basename(getModel()))` e cerca
  `{Resource}\Tables\{$name}Table`, quindi per `MediaResource` (model
  `Media`) risolve sempre a `MediaResource\Tables\MediaTable` (esiste, la
  classe con `$name = 'Media'` + `'Table'`), mai a `MediasTable`.
- `MediaResource.php` verificato: non fa `override` di `table()`, quindi
  usa il default di `XotBaseResource`: nessuna scorciatoia che potrebbe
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
  di formattazione: **non migrata** per restare nel perimetro del task
  (cancellazione dead code) senza toccare la formattazione della classe
  viva senza un mandato esplicito. Annotato qui come possibile follow-up UX
  separato, se qualcuno lo vuole.
- `MediaTable.php` ha gia' copertura test dedicata e superiore in
  `tests/Unit/Filament/MediaTableTest.php` (4 test su colonne, ordine,
  searchable, toggle): la cancellazione di `MediasTable.php` non riduce la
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


<a id="bmad-method-58f06866a8"></a>

## BMAD Method v6.3 operativo nel progetto

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "BMAD Method v6.3 operativo nel progetto"
module: "Media"
type: concept
tags: [bmad, method]
created: 2026-07-14
updated: 2026-07-14
qmd: "bmad method"
related:
  - "./webm.md"
status: draft
~~~

</details>

# BMAD Method v6.3 operativo nel progetto

## Regola pratica

BMAD non e' un generatore casuale di codice: e' il processo di delivery. Prima si sceglie il track, poi si produce il minimo artefatto utile, poi si implementa con story verificabili.

## Track da usare

- Quick Flow: bug fix, manutenzioni piccole, refactor localizzati, modifiche chiare gia' comprese.
- BMad Method: feature di prodotto, dashboard, workflow utente, cambiamenti con requisiti e architettura da allineare.
- Enterprise: compliance, multi-tenant, sicurezza, integrazioni critiche, impatti cross-progetto.

## Flusso obbligatorio quando il task non e' banale

1. Consultare LLM Wiki/QMD prima di toccare codice o documentazione.
2. Invocare `bmad-help` se lo stato del lavoro non e' evidente.
3. Usare chat/contesto fresco per ogni workflow BMAD sostanziale.
4. Per BMad Method: `bmad-create-prd` -> `bmad-create-architecture` -> `bmad-create-epics-and-stories` -> `bmad-check-implementation-readiness` -> `bmad-sprint-planning` -> `bmad-create-story` -> `bmad-dev-story` -> `bmad-code-review`.
5. Per Quick Flow: `bmad-quick-dev`, ma solo se scope e impatti sono realmente contenuti.
6. Aggiornare `docs/wiki` del modulo/tema coinvolto e reindicizzare con QMD.

## Regole Laraxot da mantenere

- Non creare nuovi moduli: riusare quelli esistenti.
- Git forward-only: leggere la storia e' consentito, tornare indietro con checkout/reset/revert no, salvo richiesta esplicita.
- Prima di operazioni GitHub o sincronizzazione git: `git remote -v`.
- Logica applicativa in Actions/Queueable Actions, non in Services.
- Quality gate proporzionati al cambio; per PHP almeno `php -l`, PHPStan mirato e `git diff --check`.

## LLM Wiki locale

- Raw ufficiale BMAD: `docs/raw/bmad/llms-full.txt`.
- Sintesi progetto: `docs/wiki/bmad-method-v63.md`.
- Ogni modulo/tema mantiene questa nota in `docs/wiki/bmad-method.md` come promemoria operativo.

# Manuali Media — indice

Scopo: file, documenti e firma, upload, immagini, video, storage
S3/CDN e libreria media. Documenti e firma stanno dentro Media, mai
in un modulo Document separato. Provider
`Modules\Media\Providers\Filament\AdminPanelProvider` in `module.json`.

## Stato reale e pianificato

Reale nel codice censito: modelli `Media`, `MediaConvert`,
`TemporaryUpload`; Actions per upload temporanei, allegati, storage,
immagini, video/FFmpeg, sottotitoli, streaming, S3 e CloudFront, con
diagnostica; dipendenze `pbmedia/laravel-ffmpeg` e
`intervention/image`; risorse `MediaResource`,
`MediaConvertResource`, `TemporaryUploadResource`.

Confine da non confondere: «documenti e firma in Media» è la regola
di composizione Laraxot (dove vivono file e firma), non la prova che
esista già un flusso di firma completo nel codice censito: nessun
modello/resource di firma risulta dal censimento. Finché un flusso
di firma non è verificato nella base, non promettere valore legale
(FEA/FEQ o altro) della firma: lo decide il modulo di dominio con
la base ospitante.

## Ruoli veri

Il modulo non definisce ruoli propri nel codice censito (nessuna
cartella `app/Policies`, nessun riferimento a superadmin): chi entra
nel pannello `admin` lo decide la base ospitante con il modulo User.

| Ruolo | Interagisce? | Dove |
|---|---|---|
| Utente normale | Sì, dentro le schermate della base | Upload/allegati/download: [user.md](user.md) |
| Admin della base | Sì | Libreria, conversioni, upload temporanei: [admin.md](admin.md) |
| Superadmin della base | Come admin, nessuna funzione in più | [superadmin.md](superadmin.md) |
| Cliente esterno senza account | No schermata verificata | Eventuali link pubblici li decide la base/dominio |

## Confini

Non decide il significato dei documenti: dichiarazioni di
conformità, contratti e adempimenti restano nei moduli di dominio
(Compliance, Billing, Employee), che conservano i file in Media.
Non è un DAM aziendale né un editor video.

## Screenshot

Solo `docs/manuals/assets/front-office-home.png`, superficie
condivisa, non una schermata Media: non usarla come prova del
modulo. Nessuno screenshot Media reale in repo. Da catturare:

| File da produrre | Ruolo | Schermata | Dati | Deve vedersi |
|---|---|---|---|---|
| `assets/media-upload-field-filled.webp` | Utente normale | Form ospitante con allegato | Documento sintetico | Nome file e caricamento completato |
| `assets/media-attachment-preview.webp` | Utente normale | Pratica con immagine allegata | Immagine sintetica | Anteprima dell'allegato |
| `assets/media-list.webp` | Admin della base | Elenco `MediaResource` | File sintetici | Nome, tipo, metadati essenziali |
| `assets/media-detail-conversions.webp` | Admin della base | Dettaglio media | 1 file con conversioni | Stato conversioni immagine/video |
| `assets/media-temporary-uploads-list.webp` | Admin della base | Elenco `TemporaryUploadResource` | Upload sintetici | File non ancora collegati |
| `assets/media-setting.webp` | Admin della base | `SettingPage` | Nessuna credenziale visibile | Solo opzioni esposte in UI |

## Ospite non loggato e cap docs

- [Ospite non loggato (guest)](guest.md)

Regola: `docs/` max 100 file `.md` ricorsivi e 10 sottocartelle ricorsive; guard `scripts/check-docs-cap.mjs` da eseguire prima di ogni push che tocca `docs/`.

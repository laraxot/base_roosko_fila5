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

1. **[README.md](./README.md)** — questo file, punto di ingresso.
2. **[architecture.md](./architecture.md)** — architettura verificata sul
   codice: componenti reali, flussi, autorizzazione, dipendenze, schema della
   tabella `media`.
3. **[purpose.md](./purpose.md)** — scopo e vincoli del modulo.
4. **[audits/media-audit.md](./audits/media-audit.md)** — audit con i problemi
   aperti (P1-1…P1-6) citati dall'architettura.
5. **[decision-log.md](./decision-log.md)** — storico delle decisioni (D-1…D-5).
6. **[00-index.md](./00-index.md)** e **[index.md](./index.md)** — indici della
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
dettagli in [architecture.md](./architecture.md#affermazioni-delle-versioni-precedenti-non-riscontrate-nel-codice)):

- **streaming video**: nessun HLS/DASH nel modulo;
  `Actions/Stream/StreamVideoAction` non ha caller;
- **isolamento per tenant**: 0 `use Modules\Tenant` in `app/`.

## Dipendenze

- **Dipende da:** Xot (base) e UI. **Non** da Tenant né da User: entrambi
  erano dichiarati qui, nessuno dei due è importato dal modulo.
- **Usato da:** Notify, User, Cms, Xot, Setting, Quaeris, oltre a temi e
  moduli applicativi (conteggi in
  [architecture.md](./architecture.md#confini-e-dipendenze)).
- Standard di documentazione: [`docs/rules/`](../../../../../docs/rules/) nella
  radice del repository.

Per i dettagli architetturali, **[architecture.md](./architecture.md)**.

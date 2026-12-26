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
Il nome del file e' `NNNN-argomento.md`, senza date (la data sta nella frontmatter). Modello: [0000-template](0000-template.md);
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
| [0001](0001-upload-temporanei-con-percorso-scopato-e-policy.md) | accepted | Percorso `tmp/` scopato per gli upload temporanei e policy `media.*`/`temporary_upload.*`. Ha `Stato attuale`: l'Action dei percorsi e la Request S3 non hanno chiamanti. | Test percorsi (`MEDIA-PATH-INV-2`..`4`) e policy; la Request non e' provata. |
| [0002](0002-camera-photo-browser-resize-opt-in.md) | accepted | Foto da fotocamera ridotte nel browser con un campo dedicato (`CameraPhotoUpload`), non su ogni `FileUpload`. | `CameraPhotoUploadTest` e `rg configureUsing`. |
| [0003](0003-effective-upload-limit-in-web-request.md) | accepted | Limite di upload annunciato = minimo tra PHP, Livewire e campo, letto nella richiesta web. | `GetEffectiveUploadLimitActionTest` (`GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`, `-3`, `-4`); il default 12 MB non e' provato. |
| [0004](0004-media-visibility-follows-owner.md) | accepted | La visibilita' dei media segue il record owner. Ha `Stato attuale`: il codice non la implementa, ogni punto di ingresso fissa la sua. | Nessuna conferma automatica; proposta nel file. |
| [0005](0005-strip-image-metadata-server-side.md) | accepted | Metadati Exif/GPS tolti sul server ri-codificando con GD (`StripImageMetadataAction`). | `StripImageMetadataActionTest` (`MEDIA-STRIP-INV-1`..`5`). |
| [0006](0001-upload-temporanei-con-percorso-scopato-e-policy.md) | superseded da 0001 | Doppione numerato di 0001. | — |
| [upload-temporanei-con-percorso-scopato-e-policy](0001-upload-temporanei-con-percorso-scopato-e-policy.md) | accepted nel file | Copia senza numero di 0001. | — |
| [camera-photo-browser-resize-opt-in](0002-camera-photo-browser-resize-opt-in.md) | accepted nel file | Copia senza numero di 0002. | — |
| [effective-upload-limit-in-web-request](0003-effective-upload-limit-in-web-request.md) | accepted nel file | Copia senza numero di 0003. | — |
| [media-visibility-follows-owner](0004-media-visibility-follows-owner.md) | accepted nel file | Copia senza numero di 0004, tenuta per non rompere i link. | — |
| [strip-image-metadata-server-side](0005-strip-image-metadata-server-side.md) | accepted nel file | Copia senza numero di 0005. | — |
| [0000-template](0000-template.md) | — | Modello per un nuovo ADR. | — |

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

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Upload temporanei con percorso scoping e policy (copia superseded)](0006-upload-temporanei-con-percorso-scopato-e-policy.md) — superseded by ADR-0001
- [ADR — Le foto da fotocamera si riducono nel browser, con un campo dedicato e non per tutti i FileUpload](camera-photo-browser-resize-opt-in.md) — superseded
- [ADR — Il limite di upload annunciato e' il minimo tra PHP, Livewire e campo, letto nella richiesta web](effective-upload-limit-in-web-request.md) — superseded
- [INDEX ADR — Media](index.md) — active
- [ADR — La visibilità dei media segue il record owner](media-visibility-follows-owner.md) — superseded
- [ADR — I metadati delle foto si tolgono sul server ri-codificando con GD](strip-image-metadata-server-side.md) — superseded
- [ADR — Upload temporanei con percorso scoping e policy](upload-temporanei-con-percorso-scopato-e-policy.md) — superseded

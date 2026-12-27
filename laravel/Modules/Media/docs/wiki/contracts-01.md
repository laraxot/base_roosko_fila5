# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Media"
type: index
tags: [contracts, actions, interfaces, media]
module: Media
status: active
created: 2026-11-18
updated: 2026-12-08
qmd: "media contracts readme azioni invarianti pest group upload percorsi s3 diagnostica"
---

# Contratti del modulo Media

Cosa promettono le Action di `app/Actions` e le interfacce di `app/Contracts`. Ogni Action ha il suo contratto e porta nel
docblock il marker `@contract docs/contracts/<file>.md`: il controllo e' in
`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`. Tabella operativa con la copertura Pest: index.md.

Leggili prima di chiamare o imitare il salvataggio degli allegati, il trattamento delle foto, la conversione dei video, i
percorsi degli upload temporanei o le diagnostiche AWS/S3: «Non fa» dice cosa l'Action lascia ad altri (validazione,
conversioni, transazioni) e «Limite noto» dice dove il codice di oggi non fa quello che ci si aspetta.

## Formato

Un file per Action, nome in kebab-case della classe (`strip-image-metadata-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, queste sei sezioni nell'ordine `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`, e una
sezione finale `Prove` che dice quale test dimostra quale invariante (o perche' nessuno).

- Ogni invariante ha un ID stabile `<OPERAZIONE>-INV-<N>` (non si rinumera; un'invariante nuova prende il numero successivo).
  La colonna «Group Pest» contiene l'ID solo se un test lo ha come `->group('<ID>')`, altrimenti «— (non dimostrato)».
- Gli ID `RESOLVE-*` di `get-aws-s3-error-solution-action` e `get-media-exporter-action` restano quelli di prima del rename in `Get*`
  ([ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).
- Contratto, codice e test cambiano nello stesso commit.
- Regola canonica: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md); standard:
  [contract-authoring-standard](../../../Xot/docs/contracts/contract-authoring-standard.md); governance:
  [ADR 0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md); scheletro:
  behavioral-contract-template.

Lanciare le invarianti provate, da `laravel/`: `vendor/bin/pest Modules/Media/tests --group=<ID>` (per le altre darebbe zero test).
Pest scrive sul DB: usare il runner `bashscripts/tools/pest-scratch-db.sh`.

## Contratti

### Allegati, upload e percorsi

- [attach-media-action](contracts-01.md) — Classe vuota che usa solo il trait `QueueableAction`. Invarianti provate: 0/1.
- [generate-temporary-upload-path-action](contracts-01.md) — Genera il percorso di storage sotto `tmp/` per originale, conversioni e immagini responsive di un `Media`. Invarianti provate: 3/4.
- [get-attachments-schema-action](contracts-01.md) — Costruisce un `FileUpload` Filament per ogni nome di allegato, con i limiti letti da `MediaConfigData`. Invarianti provate: 2/4.
- [get-effective-upload-limit-action](contracts-01.md) — Calcola il numero massimo di byte che un upload temporaneo Livewire può davvero portare nella richiesta web. Invarianti provate: 3/4.
- [get-temporary-upload-conversion-path-action](contracts-01.md) — Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Invarianti provate: 0/2.
- [get-temporary-upload-path-action](contracts-01.md) — Calcola il percorso `tmp/` dell'upload originale di un media. Invarianti provate: 0/2.
- [get-temporary-upload-responsive-path-action](contracts-01.md) — Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Invarianti provate: 0/2.
- [save-attachments-action](contracts-01.md) — Importa in media library gli allegati caricati su un disco temporaneo e salva sul record il percorso relativo di ciascun media. Invarianti provate: 2/5.

### Immagini, video e sottotitoli

- [convert-srt-to-vtt-action](contracts-01.md) — Converte un file SRT in WebVTT: aggiunge l'intestazione `WEBVTT` e cambia la virgola in punto nei timestamp. Invarianti provate: 2/2.
- [convert-video-action](contracts-01.md) — Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Invarianti provate: 0/2.
- [convert-video-by-convert-data-action](contracts-01.md) — Converte un video secondo un `ConvertData` e restituisce il nome del file prodotto. Invarianti provate: 1/3.
- [convert-video-by-media-convert-action](contracts-01.md) — Converte un video secondo `ConvertData`, aggiorna il record `MediaConvert` con il progresso e ne registra la fine con `percentage = 100`. Invarianti provate: 2/4.
- [extract-subtitle-plain-text-action](contracts-01.md) — Estrae il testo di un file di sottotitoli XML concatenando gli `item` di ogni `sentence`. Invarianti provate: 1/2.
- [get-media-exporter-action](contracts-01.md) — Verifica che il valore prodotto da una catena fluent FFmpeg sia un `MediaExporter` e lo restituisce invariato. Invarianti provate: 2/2.
- [get-video-duration-action](contracts-01.md) — Restituisce la durata in secondi di un video sul disco. Invarianti provate: 0/1.
- [get-video-frame-content-action](contracts-01.md) — Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Invarianti provate: 0/2.
- [get-video-screenshot-action](contracts-01.md) — Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Invarianti provate: 0/1.
- [merge](contracts-01.md) — Unisce più immagini in verticale in un unico file PNG. Espone due punti di ingresso: `handle()` con percorsi assoluti e `execute()` con percorsi relativi a `public_path()`. Invarianti provate: 0/3.
- [parse-subtitle-xml-action](contracts-01.md) — Legge un file di sottotitoli XML e produce una riga per ogni `item`, con inizio, fine, intervallo `HH:MM:SS,mmm` e testo. Invarianti provate: 3/3.
- [stream-video-action](contracts-01.md) — Invia un file video dal disco al client con supporto all'header `Range`. Invarianti provate: 0/4.
- [strip-image-metadata-action](contracts-01.md) — Riscrive l'originale JPEG o PNG di un media senza metadati (EXIF, posizione GPS, fotocamera, XMP, chunk di testo). Invarianti provate: 5/5.
- [svg-exists-action](contracts-01.md) — Dice se un nome di icona è registrato in uno dei set BladeUI Icons. Invarianti provate: 0/3.
- [update-model-subtitle-field-action](contracts-01.md) — Estrae il testo di un sottotitolo e lo salva in un campo del modello. Invarianti provate: 1/1.

### Storage S3 e CloudFront

- [base-s3-action](contracts-01.md) — Classe astratta base delle Action S3: costruisce il client S3 e risolve bucket, region e credenziali. Invarianti provate: 0/2.
- [check-file-exists-action](contracts-01.md) — Dice se una chiave esiste nel bucket con `headObject`. Invarianti provate: 0/2.
- [delete-file-action](contracts-01.md) — Cancella un oggetto dal bucket e restituisce un array di esito. Invarianti provate: 0/2.
- [get-cloud-front-signed-url-action](contracts-01.md) — Genera un URL CloudFront firmato per una chiave S3. Invarianti provate: 0/2.
- [get-file-info-action](contracts-01.md) — Legge i metadati di un oggetto con `headObject`, senza scaricarlo. Invarianti provate: 0/2.
- [get-filesystem-adapter-action](contracts-01.md) — Restituisce un disco come `FilesystemAdapter`, il tipo che espone `mimeType()`, `url()` e `temporaryUrl()`. Invarianti provate: 0/1.
- [upload-file-action](contracts-01.md) — Carica un file locale su S3 con `ObjectUploader` (multipart automatico per i file grandi). Invarianti provate: 0/3.

### Diagnostica AWS e S3

- [build-config-debug-data-action](contracts-01.md) — Compone il blocco «Configurazione» della diagnostica S3, mostrando i valori senza esporre i segreti. Invarianti provate: 0/2.
- [check-bucket-policy-action](contracts-01.md) — Legge la policy del bucket e la mostra formattata. Invarianti provate: 0/2.
- [create-filesystem-s3-client-action](contracts-01.md) — Costruisce il client S3 e legge il nome del bucket dalla configurazione del disco `s3`. Invarianti provate: 0/2.
- [create-filesystem-sts-client-action](contracts-01.md) — Costruisce il client STS con le stesse credenziali e region del disco `s3`. Invarianti provate: 0/1.
- [format-debug-output-action](contracts-01.md) — Trasforma i blocchi di diagnostica in testo leggibile. Invarianti provate: 2/3.
- [get-aws-config-snapshot-action](contracts-01.md) — Restituisce uno snapshot delle variabili AWS e CloudFront, con la chiave di accesso troncata. Invarianti provate: 0/2.
- [get-aws-s3-error-solution-action](contracts-01.md) — Traduce un codice di errore AWS S3 in un suggerimento testuale. Invarianti provate: 2/2.
- [run-full-aws-diagnostic-action](contracts-01.md) — Esegue in sequenza sette diagnostiche AWS e raccoglie i risultati per chiave. Invarianti provate: 0/1.
- [run-s3-save-test-action](contracts-01.md) — Salva un file di prova sul disco `s3`, genera URL CloudFront e temporanei, poi cancella il file di prova. Invarianti provate: 0/2.
- [test-bucket-permissions-action](contracts-01.md) — Prova in sequenza i permessi del bucket: list, put, get, delete di un oggetto di prova. Invarianti provate: 0/2.
- [test-cloud-front-config-action](contracts-01.md) — Mostra i valori CloudFront letti dalla config, senza verificarli. Invarianti provate: 0/2.
- [test-cloud-front-connection-action](contracts-01.md) — Controlla che la config CloudFront sia completa e genera un URL firmato di prova. Invarianti provate: 0/2.
- [test-cloud-front-signed-urls-action](contracts-01.md) — Controlla che siano presenti URL base, key pair e chiave privata CloudFront. Invarianti provate: 0/2.
- [test-connection-details-action](contracts-01.md) — Verifica il bucket con `headBucket`, legge la sua region con `getBucketLocation` e la confronta con la config. Invarianti provate: 0/2.
- [test-credentials-action](contracts-01.md) — Verifica le credenziali con STS `GetCallerIdentity` e restituisce account e ARN. Invarianti provate: 0/2.
- [test-file-upload-download-action](contracts-01.md) — Prova upload, download, confronto del contenuto, esistenza e dimensione di un file su S3. Invarianti provate: 0/2.
- [test-iam-credentials-action](contracts-01.md) — Verifica le credenziali chiamando STS `GetCallerIdentity`. Invarianti provate: 0/2.
- [test-iam-policies-action](contracts-01.md) — Verifica indirettamente le policy IAM provando `headBucket` e `listObjectsV2` sul bucket. Invarianti provate: 0/1.
- [test-s3-connection-action](contracts-01.md) — Verifica la raggiungibilità del bucket con `headBucket`. Invarianti provate: 0/2.
- [test-s3-file-operations-action](contracts-01.md) — Prova su S3 un ciclo completo: scrittura di un file di test, lettura, cancellazione. Invarianti provate: 0/2.
- [test-s3-permissions-action](contracts-01.md) — Verifica il permesso di listare il bucket con `listObjectsV2` (`MaxKeys=1`). Invarianti provate: 0/1.

### Interfacce

- [path-generator](contracts-01.md) — Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: tre metodi che restituiscono la cartella di un `Modules\Media\Models\Media`. Invarianti provate: 0/2.

## Stato di copertura

- 52 contratti: 51 Action e 1 per le interfacce di `app/Contracts`; ogni Action di `app/Actions` ha il marker `@contract` tranne i due doppioni `Resolve*` (vedi sotto).
- Invarianti: **31 provate su 117** (26%): per ciascuna esiste un `->group('<ID>')` in un test che la verifica per lettura.
  Le 86 restanti sono dichiarate «— (non dimostrato)».
- I test sono stati abbinati leggendoli, non eseguendoli (Pest non e' stato lanciato nella passata che li ha annotati).
  Prima di fidarsi di un gruppo: `vendor/bin/pest Modules/Media/tests --group=<ID>`.
- I contratti delle 51 Action erano stati cancellati dal working tree dalla sync dell'altra macchina (commit `9a3f852f`,
  «tetto 100 md»); sono stati riscritti dalla versione di `0b4d7d39`, riletti uno a uno contro il codice di oggi e portati al
  formato corrente. Il testo storico compresso resta in [../digests/overflow-history.md](domain-10.md#documenti-condensati-a67bf47cb7) (fonte da verificare, non verita').

## Backlog contract

- Nessuna Action di `app/Actions` e' senza contratto. I due doppioni `Resolve*` (`ResolveMediaExporterAction`, `ResolveAwsS3ErrorSolutionAction`, copie senza chiamanti delle classi `Get*`) sono stati rimossi il 2026-12-11 (issue #320; [ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).
- Le due interfacce di `app/Contracts` hanno il contratto [path-generator](contracts-01.md); la proposta e' eliminarle (nessun uso).

## Backlog test

Nessun test nuovo e' stato scritto: ogni riga e' un'invariante da dimostrare con un test Pest che porti `->group('<ID>')`.
«Nessun test» (67 invarianti) = nessun test tocca la regola; «debole o difettoso» (19) = un test tocca la classe ma non la regola, o la prova solo in parte, o e' scritto in modo da passare comunque (dettaglio nella sezione `Prove` del contratto). Gli ID sono `<SCOPE>-INV-<N>`: lo scope e' nel contratto.

| Contratto | Nessun test | Test debole o difettoso (vedi `Prove`) |
|---|---|---|
| [attach-media-action](contracts-01.md) | `INV-1` | — |
| [base-s3-action](contracts-01.md) | `INV-2` | `INV-1` |
| [build-config-debug-data-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [check-bucket-policy-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [check-file-exists-action](contracts-01.md) | `INV-2` | `INV-1` |
| [convert-video-action](contracts-01.md) | `INV-2` | `INV-1` |
| [convert-video-by-convert-data-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [convert-video-by-media-convert-action](contracts-01.md) | `INV-1`, `INV-3` | — |
| [create-filesystem-s3-client-action](contracts-01.md) | `INV-2` | `INV-1` |
| [create-filesystem-sts-client-action](contracts-01.md) | — | `INV-1` |
| [delete-file-action](contracts-01.md) | `INV-2` | `INV-1` |
| [extract-subtitle-plain-text-action](contracts-01.md) | `INV-1` | — |
| [format-debug-output-action](contracts-01.md) | `INV-3` | — |
| [generate-temporary-upload-path-action](contracts-01.md) | — | `INV-1` |
| [get-attachments-schema-action](contracts-01.md) | `INV-3` | `INV-4` |
| [get-aws-config-snapshot-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [get-cloud-front-signed-url-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [get-effective-upload-limit-action](contracts-01.md) | — | `INV-2` |
| [get-file-info-action](contracts-01.md) | `INV-1` | `INV-2` |
| [get-filesystem-adapter-action](contracts-01.md) | `INV-1` | — |
| [get-temporary-upload-conversion-path-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [get-temporary-upload-path-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [get-temporary-upload-responsive-path-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [get-video-duration-action](contracts-01.md) | `INV-1` | — |
| [get-video-frame-content-action](contracts-01.md) | `INV-2` | `INV-1` |
| [get-video-screenshot-action](contracts-01.md) | — | `INV-1` |
| [merge](contracts-01.md) | `INV-1`, `INV-2`, `INV-3` | — |
| [path-generator](contracts-01.md) | — | `INV-1`, `INV-2` |
| [run-full-aws-diagnostic-action](contracts-01.md) | `INV-1` | — |
| [run-s3-save-test-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [save-attachments-action](contracts-01.md) | `INV-3` | `INV-1`, `INV-2` |
| [stream-video-action](contracts-01.md) | `INV-2`, `INV-4` | `INV-1`, `INV-3` |
| [svg-exists-action](contracts-01.md) | `INV-1`, `INV-2`, `INV-3` | — |
| [test-bucket-permissions-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-cloud-front-config-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-cloud-front-connection-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-cloud-front-signed-urls-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-connection-details-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-credentials-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-file-upload-download-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-iam-credentials-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-iam-policies-action](contracts-01.md) | `INV-1` | — |
| [test-s3-connection-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-s3-file-operations-action](contracts-01.md) | `INV-1`, `INV-2` | — |
| [test-s3-permissions-action](contracts-01.md) | `INV-1` | — |
| [upload-file-action](contracts-01.md) | `INV-2`, `INV-3` | `INV-1` |

Difetti di test visti: `tests/Unit/Actions/GetAttachmentsSchemaActionTest.php` («has correct max size») asserisce byte contro un valore in KB;
`tests/Unit/MediaCoverage100RemainingTest.php` avvolge molte chiamate in `try/catch (\Throwable)` e passa anche se l'Action lancia.

## Da ripulire (richiede una decisione umana)

- `index.md` e questo README descrivono lo stesso elenco: proposta, tenere solo il README.
- `path-generator-1.md.old`: copia con suffisso numerico di `path-generator.md`; proposta, eliminarla.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Media** (repository Git `module_media_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/attach-media-action.md`

---
title: "Contratto — AttachMediaAction"
type: contract
action: "Modules\Media\Actions\AttachMediaAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "AttachMediaAction stub vuoto nessun execute media allegato trait QueueableAction"
---

# AttachMediaAction

Classe vuota che usa solo il trait `QueueableAction`. Codice: `app/Actions/AttachMediaAction.php:12-20`.

## Input

- Nessuno: la classe non dichiara `execute()`.

## Output

- Nessuno.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ATTACH-MEDIA-INV-1 | La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`, perché il trait definisce `execute()` solo sul proxy restituito da `onQueue()`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Error` di PHP (metodo inesistente) alla chiamata diretta di `execute()`.

## Non fa

- Non allega nulla a un modello. L'associazione reale tra file e record avviene in `SaveAttachmentsAction` (`addMedia()`).
- Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep).
- Il docblock di file rimanda a laravel-ffmpeg, ma la classe non usa FFmpeg.

## Prove

- `ATTACH-MEDIA-INV-1`: nessun test: `tests/Unit/Actions/AttachMediaActionTest.php` istanzia la classe e verifica il trait, non l'assenza di `execute()`.


---

## Fonte: `docs/contracts/base-s3-action.md`

---
title: "Contratto — BaseS3Action"
type: contract
action: "Modules\Media\Actions\S3\BaseS3Action"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "BaseS3Action classe astratta S3 configurazione media.aws fallback filesystems bucket region credenziali"
---

# BaseS3Action

Classe astratta base delle Action S3: costruisce il client S3 e risolve bucket, region e credenziali. Codice: `app/Actions/S3/BaseS3Action.php:11-73`.

## Input

- Costruttore: `LoggerInterface $logger`.

## Output

- Nessun `execute()`: è astratta. Le sottoclassi sono `CheckFileExistsAction`, `DeleteFileAction`, `GetFileInfoAction`, `UploadFileAction`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| BASE-S3-INV-1 | Ogni valore è letto prima da `media.aws.*`, poi da `filesystems.disks.s3.*`, infine dal default: il primo valore stringa non vuoto vince. | — (non dimostrato) |
| BASE-S3-INV-2 | Il default della region è `us-east-1`; il bucket e le credenziali hanno default `''`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno a costruzione: crea solo il client `S3Client` in memoria (versione `2006-03-01`).

## Errori

- Nessuno dichiarato.

## Non fa

- Il nome `AWS_*` nel metodo `getStringConfig()` serve solo a scegliere la chiave di fallback: il codice non legge mai le variabili d'ambiente direttamente.
- Usa una configurazione diversa da `Diagnostic/Aws/*` (`filesystems.disks.s3` senza il ramo `media.aws`). Le due risoluzioni possono divergere.

## Prove

- `BASE-S3-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (verifica l'ereditarietà, non i valori).
- `BASE-S3-INV-2`: nessuno.


---

## Fonte: `docs/contracts/build-config-debug-data-action.md`

---
title: "Contratto — BuildConfigDebugDataAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\BuildConfigDebugDataAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "BuildConfigDebugDataAction diagnostica S3 configurazione debug segreto mascherato presenza CloudFront"
---

# BuildConfigDebugDataAction

Compone il blocco «Configurazione» della diagnostica S3, mostrando i valori senza esporre i segreti. Codice: `app/Actions/Diagnostic/S3/BuildConfigDebugDataAction.php:9-44`.

## Input

- Nessuno. Legge `filesystems.disks.s3.*` e `services.cloudfront.*`.

## Output

- `array<string, mixed>`: `title` (`📋 Configuration`), `status=info`, `data` con chiave AWS troncata, presenza (✅/❌) di secret e chiave privata CloudFront, region, bucket, `AWS_USE_PATH_STYLE_ENDPOINT` (default `'false'`), URL e key pair CloudFront.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| BUILD-CONFIG-DEBUG-DATA-INV-1 | Il segreto AWS e la chiave privata CloudFront compaiono solo come presenza, mai come valore. | — (non dimostrato) |
| BUILD-CONFIG-DEBUG-DATA-INV-2 | La chiave di accesso è troncata a 8 caratteri più `...`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno.

## Non fa

- Non valida la configurazione.
- Legge CloudFront da `services.cloudfront`, mentre `Aws/GetAwsConfigSnapshotAction` e `Aws/TestCloudFrontConfigAction` leggono `filesystems.cloudfront` (non definito): le due diagnostiche danno risultati diversi.
- Limite noto: `services.cloudfront` non e' definito in `config/`: `CLOUDFRONT_*` risultano `null` e la chiave privata «❌ Missing».

## Prove

- `BUILD-CONFIG-DEBUG-DATA-INV-1`: nessuno.
- `BUILD-CONFIG-DEBUG-DATA-INV-2`: nessuno.


---

## Fonte: `docs/contracts/check-bucket-policy-action.md`

---
title: "Contratto — CheckBucketPolicyAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\CheckBucketPolicyAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CheckBucketPolicyAction diagnostica policy bucket S3 NoSuchBucketPolicy JSON"
---

# CheckBucketPolicyAction

Legge la policy del bucket e la mostra formattata. Codice: `app/Actions/Diagnostic/S3/CheckBucketPolicyAction.php:14-63`.

## Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

## Output

- Policy presente: `status=info`, `data` con `Policy Exists` e la policy in JSON indentato.
- `NoSuchBucketPolicy`: `status=info`, `Policy Exists = ℹ️ No (This is usually OK)`.
- Altro `AwsException`: `status=error`, `Error` (codice) e `Message`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CHECK-BUCKET-POLICY-INV-1 | L'assenza di policy (`NoSuchBucketPolicy`) non è un errore. | — (non dimostrato) |
| CHECK-BUCKET-POLICY-INV-2 | Il JSON della policy viene decodificato e ricodificato con indentazione. | — (non dimostrato) |

## Effetti collaterali

- Una richiesta di sola lettura (`getBucketPolicy`).

## Errori

- `AwsException` convertito in `status=error`.
- JSON non valido: `Safe\json_decode` lancia un'eccezione che non viene catturata e si propaga.

## Non fa

- Non valuta la policy (nessun controllo di permessi effettivi).

## Prove

- `CHECK-BUCKET-POLICY-INV-1`: nessuno.
- `CHECK-BUCKET-POLICY-INV-2`: nessuno.


---

## Fonte: `docs/contracts/check-file-exists-action.md`

---
title: "Contratto — CheckFileExistsAction"
type: contract
action: "Modules\Media\Actions\S3\CheckFileExistsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CheckFileExistsAction S3 headObject esistenza file 404 bool logging"
---

# CheckFileExistsAction

Dice se una chiave esiste nel bucket con `headObject`. Codice: `app/Actions/S3/CheckFileExistsAction.php:10-49`.

## Input

- `string $key`: chiave dell'oggetto.

## Output

- `bool`: `true` se la HEAD riesce; `false` se S3 risponde 404.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CHECK-FILE-EXISTS-INV-1 | Solo lo status 404 produce `false`; ogni altro `S3Exception` viene registrato come errore e rilanciato. | — (non dimostrato) |
| CHECK-FILE-EXISTS-INV-2 | Ogni esito è registrato a livello `info` (esistenza) o `error` (eccezione). | — (non dimostrato) |

## Effetti collaterali

- Una richiesta HEAD di sola lettura e scrittura nel log.

## Errori

- `S3Exception` diverso da 404 rilanciato dopo il log.

## Non fa

- Un 403 (senza permesso di lista, S3 risponde così per un oggetto mancante) viene rilanciato, non tradotto in `false`.
- Non riprova le richieste.

## Prove

- `CHECK-FILE-EXISTS-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (solo classe, metodo e superclasse).
- `CHECK-FILE-EXISTS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/convert-srt-to-vtt-action.md`

---
title: "Contratto — ConvertSrtToVttAction"
type: contract
action: "Modules\Media\Actions\Subtitle\ConvertSrtToVttAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ConvertSrtToVttAction converte sottotitoli SRT in WebVTT virgola punto timestamp file public_path"
---

# ConvertSrtToVttAction

Converte un file SRT in WebVTT: aggiunge l'intestazione `WEBVTT` e cambia la virgola in punto nei timestamp. Codice: `app/Actions/Subtitle/ConvertSrtToVttAction.php:14-50`.

## Input

- `string $srtFile`: percorso relativo a `public_path()`.
- `string $webVttFile`: percorso di destinazione relativo a `public_path()`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-SRT-TO-VTT-INV-1 | Il file di output inizia con `WEBVTT` e una riga vuota. | `CONVERT-SRT-TO-VTT-INV-1` |
| CONVERT-SRT-TO-VTT-INV-2 | La virgola è sostituita con il punto solo nella riga dei timestamp: la riga a indice 1 e ogni riga che segue una riga vuota più un'altra riga. | `CONVERT-SRT-TO-VTT-INV-2` |

## Effetti collaterali

- Sovrascrive il file di destinazione senza controllo di esistenza.

## Errori

- `Safe\fopen` lancia se il sorgente non esiste.
- `RuntimeException` se `fgets` fallisce prima della fine del file.

## Non fa

- Non valida la struttura SRT.
- L'indice 0 non è mai convertito: un file che inizia direttamente con un timestamp (senza numero di cue) non viene corretto nella prima riga (dubbio, non verificato).
- Non rimuove i numeri di cue: restano validi in WebVTT.

## Prove

- `CONVERT-SRT-TO-VTT-INV-1`: `tests/Unit/Actions/Subtitle/ConvertSrtToVttActionTest.php` («timing lines get a dot, cue text keeps its commas»: confronta l'intero file prodotto).
- `CONVERT-SRT-TO-VTT-INV-2`: stesso test: la virgola resta nel testo della cue («Ciao, mondo») e diventa punto nelle righe dei tempi.


---

## Fonte: `docs/contracts/convert-video-action.md`

---
title: "Contratto — ConvertVideoAction"
type: contract
action: "Modules\Media\Actions\Video\ConvertVideoAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ConvertVideoAction conversione video FFmpeg X264 bitrate 1000 disco salva URL"
---

# ConvertVideoAction

Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Codice: `app/Actions/Video/ConvertVideoAction.php:17-47`.

## Input

- `string $disk_mp4`: disco di lettura e scrittura.
- `string $file_mp4`: video sorgente.
- `string $file_new`: percorso di destinazione sul disco.

## Output

- `string`: URL del file (`FilesystemAdapter::url()`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-INV-1 | Il formato è `X264` con bitrate fisso di 1000 kbps. | — (non dimostrato) |
| CONVERT-VIDEO-INV-2 | L'URL restituito appartiene allo stesso disco di scrittura. | — (non dimostrato) |

## Effetti collaterali

- Esegue FFmpeg in modo sincrono e scrive `$file_new` sul disco.

## Errori

- Le eccezioni di FFmpeg si propagano. `GetMediaExporterAction` lancia `RuntimeException` se la catena non restituisce un exporter.

## Non fa

- Non registra lo stato della conversione né il progresso.
- Non verifica che `$file_mp4` esista.
- `url()` può lanciare su dischi che non lo supportano.

## Prove

- `CONVERT-VIDEO-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (solo classe e metodo).
- `CONVERT-VIDEO-INV-2`: nessuno.


---

## Fonte: `docs/contracts/convert-video-by-convert-data-action.md`

---
title: "Contratto — ConvertVideoByConvertDataAction"
type: contract
action: "Modules\Media\Actions\Video\ConvertVideoByConvertDataAction"
module: Media
status: accepted
created: 2026-11-25
updated: 2026-11-26
qmd: "ConvertVideoByConvertDataAction conversione video ConvertData formato preset webm percorso"
---

# ConvertVideoByConvertDataAction

Converte un video secondo un `ConvertData` e restituisce il nome del file prodotto. Codice: `app/Actions/Video/ConvertVideoByConvertDataAction.php:16-56`;
il formato nasce in `app/Datas/ConvertData.php:53-80`. Nessun chiamante in `app/` (`rg ConvertVideoByConvertDataAction`: solo test).

## Input

- `ConvertData $data`: usa `disk`, `file`, `codec_video`, `codec_audio`, `bitrate`, `preset` e i metodi `exists()`, `getFFMpegFormat()`, `getConvertedFilename()`.

## Output

- `string`: `ConvertData::getConvertedFilename()`, cioe' `file` con l'ultimo `.mp4` sostituito da `.webm` (percorso sul disco, non URL).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-1 | Sorgente inesistente (`Storage::disk($data->disk)->exists($data->file)` falso) → `Exception('Il file non esiste')` prima di ogni elaborazione. | — (non dimostrato) |
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-2 | Nome di uscita vuoto → `Exception('Il nome del file convertito non è stato specificato')`. | — (non dimostrato) |
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-3 | Il formato applicato e' quello descritto da `ConvertData::getFFMpegFormat()`: WebM con codec audio, codec video e bitrate (kbps) del DTO e `-preset <ConvertData::$preset>` (non piu' un `ultrafast` fisso), passato a `inFormat()`; `save()` riceve solo il nome di uscita. | `CONVERT-VIDEO-BY-CONVERT-DATA-INV-3` |

## Effetti collaterali

1. `Storage::disk($data->disk)->exists($data->file)`.
2. FFmpeg in modo sincrono: `FFMpeg::fromDisk($data->disk)->open($data->file)->export()->inFormat($format)->save($file_new)`; scrive l'output sul disco `$data->disk`.

Nessun aggiornamento del database; la sorgente non viene cancellata.

## Errori

- `Exception` — sorgente mancante (INV-1) o nome di uscita vuoto (INV-2; dopo il controllo di esistenza e' raggiungibile solo con `file` vuoto).
- Le eccezioni di FFmpeg si propagano.

## Non fa

- Non registra progresso ne' stato (lo fa [ConvertVideoByMediaConvertAction](contracts-01.md) sul record `MediaConvert`).
- Limite noto: l'estensione di uscita e' sempre `webm` (`class_basename` del formato); se `file` non finisce in `.mp4`, `replaceLast` non cambia nulla e il nome di uscita coincide con quello della sorgente (`ConvertData.php:74-80`), senza alcun controllo.

## Prove

- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-1`: nessun test; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo struttura.
- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-2`: nessun test (stesso motivo).
- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-3`: `tests/Unit/Actions/ConvertVideoFormatTest.php` («passa a inFormat() il formato con codec, bitrate e preset scelti»: FFMpeg simulato, controlla codec `libvpx-vp9`/`libvorbis`, 1000 kbps e `['-preset', 'veryfast']`).


---

## Fonte: `docs/contracts/convert-video-by-media-convert-action.md`

---
title: "Contratto — ConvertVideoByMediaConvertAction"
type: contract
action: "Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction"
module: Media
status: accepted
created: 2026-11-25
updated: 2026-11-26
qmd: "ConvertVideoByMediaConvertAction conversione video MediaConvert progresso percentuale record"
---

# ConvertVideoByMediaConvertAction

Converte un video secondo `ConvertData`, aggiorna il record `MediaConvert` con il progresso e ne registra la fine con `percentage = 100`.
Codice: `app/Actions/Video/ConvertVideoByMediaConvertAction.php:18-68`.

Chiamante: `Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php:76` (azione di tabella `convert`, accodata con `dispatch(new ActionJob(...))`).

## Input

- `ConvertData $data`: come in [ConvertVideoByConvertDataAction](contracts-01.md).
- `MediaConvert $record`: il record da aggiornare. Il percorso di uscita e' `$record->converted_file`, un accessor calcolato da `MediaConvertMutator::getConvertedFile()`
  (`app/Models/Traits/MediaConvertMutator.php`): `<media.path>/conversions/<nome senza estensione>_<id>.<format>`, `null` se manca la relazione `media`.

## Output

- `string`: `$record->converted_file`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1 | Ad ogni avanzamento riportato da FFmpeg (`onProgress`) il record riceve `percentage`, `remaining`, `rate` con un `update()` per tick. | — (non dimostrato) |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2 | A conversione riuscita (dopo `save()`) il record riceve un solo `update(['percentage' => 100])`: `onProgress` non scatta a 100 e la tabella `media_converts` non ha una colonna `status`. | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2` |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3 | Sorgente inesistente o `converted_file` vuoto → `Exception` prima di avviare FFmpeg. | — (non dimostrato) |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4 | Il formato applicato e' `ConvertData::getFFMpegFormat()` (codec, bitrate e `-preset` da `ConvertData::$preset`), passato a `inFormat()`; `save()` riceve solo il percorso. | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4` |

## Effetti collaterali

1. `Storage::disk($data->disk)->exists($data->file)`.
2. FFmpeg in modo sincrono su `FFMpeg::fromDisk($data->disk)`: per ogni tick `UPDATE media_converts SET percentage, remaining, rate`.
3. Scrive il file convertito sul disco.
4. `UPDATE media_converts SET percentage = 100`.

## Errori

- `Exception` — sorgente mancante o `converted_file` vuoto (INV-3).
- Le eccezioni di FFmpeg si propagano: il record resta all'ultimo `percentage` salvato (ne' 100 ne' un marcatore di errore).

## Non fa

- Non scrive uno stato di errore e non usa transazioni.
- `percentage = 100` e' l'unico segnale di fine; nessuna colonna `status` (colonne di progresso: `database/migrations/2022_01_01_000000_create_media_converts_table.php`).
- Limite noto, non verificato in esecuzione: la tabella costruisce `ConvertData::from(['file' => ..., 'disk' => ...])` (`MediaConvertsTable.php:69-72`) senza `format`, `codec_video`, `codec_audio`,
  `preset`, `bitrate`, che sono `string` non nullable senza default (`ConvertData.php:24-36`); nessun test copre quel percorso.

## Prove

- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1`: nessun test; «passa a inFormat()…» simula `onProgress` ma non invoca mai la callback.
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2`: `tests/Unit/Actions/ConvertVideoFormatTest.php` («passa a inFormat() il formato con codec, bitrate e preset scelti»: `update` atteso una volta con `['percentage' => 100]`;
  il mock non impone l'ordine rispetto a `save()`, che si legge in `ConvertVideoByMediaConvertAction.php:60-64`).
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3`: nessun test; `MediaActionsCoverageTest` verifica solo struttura.
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4`: stesso test di INV-2 (controlla bitrate 1000 e `['-preset', 'veryfast']`; i codec sono controllati dal test gemello di `ConvertVideoByConvertDataAction`, stesso `getFFMpegFormat()`).


---

## Fonte: `docs/contracts/create-filesystem-s3-client-action.md`

---
title: "Contratto — CreateFilesystemS3ClientAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\CreateFilesystemS3ClientAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CreateFilesystemS3ClientAction diagnostica AWS client S3 bucket filesystems config credenziali"
---

# CreateFilesystemS3ClientAction

Costruisce il client S3 e legge il nome del bucket dalla configurazione del disco `s3`. Codice: `app/Actions/Diagnostic/Aws/CreateFilesystemS3ClientAction.php:10-39`.

## Input

- Nessuno. Legge `filesystems.disks.s3.{region,key,secret,bucket}`.

## Output

- `execute()`: `S3Client` (versione `latest`, region con default `eu-west-1` se la chiave non esiste).
- `bucket()`: `string`, oppure `''` se il valore non è una stringa.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-FILESYSTEM-S3-CLIENT-INV-1 | Il client usa le credenziali del disco `s3` e la region di config, con default `eu-west-1` solo quando la chiave manca. | — (non dimostrato) |
| CREATE-FILESYSTEM-S3-CLIENT-INV-2 | `bucket()` non lancia mai: un valore non stringa diventa `''`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: il client è costruito in memoria, nessuna chiamata di rete.

## Errori

- Nessuno gestito. Un valore `null` esplicito nella config non attiva il default della region.

## Non fa

- Non verifica le credenziali: quello è compito dei consumer (`Test*Action`).
- Non è un `BaseS3Action`: legge la config `filesystems.disks.s3`, mentre `S3/BaseS3Action` legge `media.aws.*`.

## Prove

- `CREATE-FILESYSTEM-S3-CLIENT-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` (verifica il tipo di ritorno, nient'altro).
- `CREATE-FILESYSTEM-S3-CLIENT-INV-2`: nessuno.


---

## Fonte: `docs/contracts/create-filesystem-sts-client-action.md`

---
title: "Contratto — CreateFilesystemStsClientAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\CreateFilesystemStsClientAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CreateFilesystemStsClientAction diagnostica AWS STS client credenziali filesystems config"
---

# CreateFilesystemStsClientAction

Costruisce il client STS con le stesse credenziali e region del disco `s3`. Codice: `app/Actions/Diagnostic/Aws/CreateFilesystemStsClientAction.php:10-32`.

## Input

- Nessuno. Legge `filesystems.disks.s3.{region,key,secret}`.

## Output

- `StsClient` (versione `latest`, region default `eu-west-1`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-FILESYSTEM-STS-CLIENT-INV-1 | Il client usa le stesse credenziali e la stessa region del client S3 costruito da `CreateFilesystemS3ClientAction`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: nessuna chiamata di rete alla costruzione.

## Errori

- Nessuno gestito.

## Non fa

- Non chiama `getCallerIdentity()`: lo fanno `Diagnostic/Aws/TestIamCredentialsAction` e `Diagnostic/S3/TestCredentialsAction`.

## Prove

- `CREATE-FILESYSTEM-STS-CLIENT-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` (solo tipo di ritorno).


---

## Fonte: `docs/contracts/delete-file-action.md`

---
title: "Contratto — DeleteFileAction"
type: contract
action: "Modules\Media\Actions\S3\DeleteFileAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "DeleteFileAction S3 deleteObject cancellazione file errore array success delete marker"
---

# DeleteFileAction

Cancella un oggetto dal bucket e restituisce un array di esito. Non lancia. Codice: `app/Actions/S3/DeleteFileAction.php:10-58`.

## Input

- `string $key`: chiave dell'oggetto.

## Output

- Successo: `['success' => true, 'key', 'deleteMarker', 'versionId']`.
- Errore S3: `['success' => false, 'key', 'error' => messaggio, 'errorCode' => status HTTP]`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DELETE-FILE-INV-1 | Ogni `S3Exception` diventa `success=false`: il chiamante deve leggere `success`. | — (non dimostrato) |
| DELETE-FILE-INV-2 | `deleteMarker` e `versionId` sono `false` e `null` quando il bucket non ha versioning. | — (non dimostrato) |

## Effetti collaterali

- Una richiesta DELETE su S3; sui bucket versionati aggiunge un delete marker. Log `info` o `error`.

## Errori

- `S3Exception` convertito nell'array di errore. Altre eccezioni si propagano.

## Non fa

- Non verifica che la chiave esista prima di cancellare.
- `errorCode` è lo status HTTP (intero), non il codice AWS.

## Prove

- `DELETE-FILE-INV-1`: nessun test che prova la regola: «S3 actions con Storage fake e path inesistente» (`tests/Unit/MediaCoverage100RemainingTest.php`) avvolge tutto in `try/catch (\Throwable)` e passa anche se l'Action lancia; `MediaActionsCoverageTest` verifica solo struttura.
- `DELETE-FILE-INV-2`: nessuno.


---

## Fonte: `docs/contracts/extract-subtitle-plain-text-action.md`

---
title: "Contratto — ExtractSubtitlePlainTextAction"
type: contract
action: "Modules\Media\Actions\Subtitle\ExtractSubtitlePlainTextAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ExtractSubtitlePlainTextAction estrae testo semplice sottotitoli XML sentence item"
---

# ExtractSubtitlePlainTextAction

Estrae il testo di un file di sottotitoli XML concatenando gli `item` di ogni `sentence`. Codice: `app/Actions/Subtitle/ExtractSubtitlePlainTextAction.php:13-44`.

## Input

- `string $filePath`: percorso del file XML.

## Output

- `string`: testo degli item in ordine, ognuno seguito da uno spazio (nessun `trim`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1 | Si leggono solo i percorsi `annotation/type/sentence/item`; altre strutture danno stringa vuota. | — (non dimostrato) |
| EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2 | Il testo e' la concatenazione degli `item` nell'ordine del file, ciascuno seguito da uno spazio (nessun `trim`). | `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2` |

## Effetti collaterali

- Nessuno: lettura del file.

## Errori

- `Safe\realpath` e `Safe\simplexml_load_string` lanciano se il file non esiste o l'XML non è valido.

## Non fa

- Non usa i tempi dei sottotitoli.
- Non rimuove lo spazio finale.

## Prove

- `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1`: nessun test sul caso di struttura XML diversa.
- `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2`: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` («plain text joins every item of the subtitle file»: `'Buongiorno a tutti Arrivederci '`).


---

## Fonte: `docs/contracts/format-debug-output-action.md`

---
title: "Contratto — FormatDebugOutputAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\FormatDebugOutputAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "FormatDebugOutputAction formatta output diagnostica testo blocchi title status data"
---

# FormatDebugOutputAction

Trasforma i blocchi di diagnostica in testo leggibile. Codice: `app/Actions/Diagnostic/S3/FormatDebugOutputAction.php:11-108`.

## Input

- `array<string, mixed> $debugResults`: lista di blocchi con `title`, `status`, `data`.
- `string $emptyMessage`: testo restituito se la lista è vuota.

## Output

- `string`: blocchi uniti con `\n`. Ogni blocco ha intestazione `=== title ===`, riga `Status:`, righe `chiave: valore` (array in JSON indentato) e una linea di 50 trattini.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FORMAT-DEBUG-OUTPUT-INV-1 | Lista vuota → `$emptyMessage` invariato. | `FORMAT-DEBUG-OUTPUT-INV-1` |
| FORMAT-DEBUG-OUTPUT-INV-2 | Un valore che non e' un array, o un blocco a cui manca `title`, `status` o `data`, viene ignorato in silenzio (`isset`: anche un `data` presente ma `null`). | `FORMAT-DEBUG-OUTPUT-INV-2` |
| FORMAT-DEBUG-OUTPUT-INV-3 | Valori non stringa né scalari né `Stringable` diventano stringa vuota. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno dichiarato. `Safe\json_encode` lancia se la codifica fallisce.

## Non fa

- Non applica escape: il testo è destinato a un blocco preformattato, non a HTML.

## Prove

- `FORMAT-DEBUG-OUTPUT-INV-1`: `tests/Unit/Actions/Diagnostic/FormatDebugOutputActionTest.php` («empty results fall back to the given message»).
- `FORMAT-DEBUG-OUTPUT-INV-2`: stesso file: «entries that are not arrays or lack the required keys are skipped» (un valore scalare e un blocco con solo `title`); nessun test usa un `data` `null`.
- `FORMAT-DEBUG-OUTPUT-INV-3`: nessun test.


---

## Fonte: `docs/contracts/generate-temporary-upload-path-action.md`

---
title: "Contratto — GenerateTemporaryUploadPathAction"
type: contract
action: "Modules\Media\Actions\GenerateTemporaryUploadPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "contract GenerateTemporaryUploadPathAction media upload temporaneo percorso tmp MEDIA-PATH-INV"
---

# GenerateTemporaryUploadPathAction

Genera il percorso di storage sotto `tmp/` per originale, conversioni e immagini responsive di un `Media`. Decisione di fondo: [ADR 0001](decisions-01.md).
Codice: `app/Actions/GenerateTemporaryUploadPathAction.php:11-55`. Espone gli stessi tre metodi di [PathGenerator](contracts-01.md) (`getPath()`, `getPathForConversions()`, `getPathForResponsiveImages()`) senza dichiararne `implements`.

Nessun chiamante in `app/` (`rg GenerateTemporaryUploadPathAction`): la usano solo i test (`tests/Unit/Support/TemporaryUploadPathGeneratorTest.php`, `tests/Unit/MediaFilamentAndActionsTest.php`, `tests/Unit/MediaGapCloserCoverageTest.php`).

## Input

- `Media $media`: servono solo `id` (chiave) e `uuid`.
- `string $purpose`: `original` (default), `conversion`, `responsive`; qualsiasi altro valore e' trattato come `original`.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+suffisso)>`; per `original` il percorso termina con `/`, per gli altri no.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-PATH-INV-1 | Il percorso dipende solo da `uuid` e `id` del media, mai dal nome file fornito dal client. | — (non dimostrato) |
| MEDIA-PATH-INV-2 | Originale, conversione e responsive dello stesso media hanno tre percorsi distinti e condividono la stessa cartella base. | `MEDIA-PATH-INV-2` |
| MEDIA-PATH-INV-3 | Il percorso originale termina con `/`. | `MEDIA-PATH-INV-3` |
| MEDIA-PATH-INV-4 | Una chiave primaria intera e' accettata (`Assert::scalar`). | `MEDIA-PATH-INV-4` |

## Effetti collaterali

- Nessuno: non scrive su disco ne' su database.

## Errori

- `InvalidArgumentException` di Webmozart Assert se la chiave del media non e' scalare.

## Non fa

- Non e' un controllo di accesso e non offusca in modo sicuro: usa `md5`, voce elencata come debito `security` in `tests/Arch/debt.php`. L'accesso e' governato da `MediaPolicy` / `TemporaryUploadPolicy`.
- Non crea cartelle ne' pulisce i temporanei (la pulizia resta esplicita, come da ADR).
- Divergenza nota: `Actions/TemporaryUpload/GetTemporaryUploadPathAction.php` calcola lo stesso percorso con `Assert::string($media->getKey())`; per `Modules\Media\Models\Media` non si manifesta, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa.

## Prove

- `MEDIA-PATH-INV-1`: parziale: `tests/Unit/Support/TemporaryUploadPathGeneratorTest.php` («separates two media that share the uuid but not the key») prova la dipendenza da `id`; nessun test varia il nome file per mostrare che non conta.
- `MEDIA-PATH-INV-2`: stesso file: «keeps the three paths distinct for the same media», «shares the base path across the three variants of the same media».
- `MEDIA-PATH-INV-3`: stesso file: «closes the original path with a slash».
- `MEDIA-PATH-INV-4`: stesso file: «accepts the integer primary key the model actually declares».


---

## Fonte: `docs/contracts/get-attachments-schema-action.md`

---
title: "Contratto — GetAttachmentsSchemaAction"
type: contract
action: "Modules\Media\Actions\GetAttachmentsSchemaAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetAttachmentsSchemaAction schema form FileUpload allegati mime size MediaConfigData Filament"
---

# GetAttachmentsSchemaAction

Costruisce un `FileUpload` Filament per ogni nome di allegato, con i limiti letti da `MediaConfigData`. Codice: `app/Actions/GetAttachmentsSchemaAction.php:14-69`.

Chiamante: `Modules/Xot/app/Filament/Resources/XotBaseResource.php:439`, che passa sempre il disco `attachments`.

## Input

- `array<array-key, string> $attachments`: nomi dei campi (uno per allegato).
- `string $disk = 'attachments'`: disco di destinazione.

## Output

- `list<FileUpload>`: un componente per allegato, nello stesso ordine.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-ATTACHMENTS-SCHEMA-INV-1 | Ogni componente e' obbligatorio, singolo (`multiple(false)`), non riordinabile, con anteprima e download, e accetta almeno uno dei tipi MIME di `MediaConfigData`. | `GET-ATTACHMENTS-SCHEMA-INV-1` |
| GET-ATTACHMENTS-SCHEMA-INV-2 | Il percorso di upload e' `temp`, la visibilita' `public`, il disco `attachments` se non indicato. | `GET-ATTACHMENTS-SCHEMA-INV-2` |
| GET-ATTACHMENTS-SCHEMA-INV-3 | Nella callback `afterStateUpdated` uno stato vuoto non viene toccato; uno stato valorizzato viene normalizzato in lista e riscritto nel campo con `Set`. | — (non dimostrato) |
| GET-ATTACHMENTS-SCHEMA-INV-4 | La dimensione massima e' `attachment_max_size_kb` di `MediaConfigData` (default 10240 KB), passata a `maxSize()` in KB. | — (non dimostrato) |

## Effetti collaterali

- Nessuno sul database. La callback scrive lo stato del form Filament, non il record.

## Errori

- `Assert::string` nella callback: lancia se il nome dell'allegato non è stringa (in pratica non accade con l'input tipizzato).

## Non fa

- Non salva né valida i file oltre le regole di `FileUpload`.
- Pur con `multiple(false)`, la callback memorizza lo stato come array.
- Limite noto: il disco `attachments` (default del parametro e valore fisso di `XotBaseResource`) non e' definito in `config/filesystems.php` ne' in `config/local/fixcity/filesystems.php` (nessuna riga `attachments`, `rg -n attachments`): finche' il tenant non lo configura, `Storage::disk('attachments')` lancia `InvalidArgumentException`.

## Prove

- `GET-ATTACHMENTS-SCHEMA-INV-1`: `tests/Unit/Actions/GetAttachmentsSchemaActionTest.php`: «has correct validation» (obbligatorio e almeno un tipo MIME atteso tra quelli accettati), «has correct multiple setting», «has correct preview setting», «has correct download setting», «has correct reorder setting».
- `GET-ATTACHMENTS-SCHEMA-INV-2`: stesso file: «has correct storage», «has correct directory», «has correct visibility».
- `GET-ATTACHMENTS-SCHEMA-INV-3`: nessun test sulla callback `afterStateUpdated`.
- `GET-ATTACHMENTS-SCHEMA-INV-4`: nessun test valido: «has correct max size» (`tests/Unit/Actions/GetAttachmentsSchemaActionTest.php`) asserisce `10 * 1024 * 1024`, ma l'Action passa 10240 e `BaseFileUpload::getMaxSize()` restituisce il valore memorizzato senza conversione (`vendor/filament/forms/src/Components/BaseFileUpload.php:636-639`): per lettura il test non puo' passare. Non eseguito (Pest vietato); correzione del test fuori da questa passata.


---

## Fonte: `docs/contracts/get-aws-config-snapshot-action.md`

---
title: "Contratto — GetAwsConfigSnapshotAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\GetAwsConfigSnapshotAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetAwsConfigSnapshotAction snapshot configurazione AWS diagnostica chiave mascherata CloudFront"
---

# GetAwsConfigSnapshotAction

Restituisce uno snapshot delle variabili AWS e CloudFront, con la chiave di accesso troncata. Codice: `app/Actions/Diagnostic/Aws/GetAwsConfigSnapshotAction.php:9-37`.

## Input

- Nessuno. Legge `filesystems.disks.s3.{key,region,bucket}` e `filesystems.cloudfront.{url,key_pair_id}`.

## Output

- `array<string, mixed>` con le chiavi `AWS_ACCESS_KEY_ID`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `CLOUDFRONT_URL`, `CLOUDFRONT_KEY_PAIR_ID`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AWS-CONFIG-SNAPSHOT-INV-1 | `AWS_ACCESS_KEY_ID` mostra i primi 8 caratteri seguiti da `...`; il segreto non compare mai nell'output. | — (non dimostrato) |
| GET-AWS-CONFIG-SNAPSHOT-INV-2 | Se la chiave non è una stringa il valore è `''`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: sola lettura di configurazione, nessuna I/O.

## Errori

- Nessuno.

## Non fa

- Una chiave con meno di 8 caratteri viene mostrata intera, seguita da `...`.
- `filesystems.cloudfront` non esiste in `config/filesystems.php`: i due valori CloudFront sono sempre `null`. Nemmeno `services.cloudfront` (letta da `CloudFrontData::make()`) e' definita in `config/` (`grep -rIli cloudfront config Modules/*/config` senza risultati).

## Prove

- `GET-AWS-CONFIG-SNAPSHOT-INV-1`: nessuno.
- `GET-AWS-CONFIG-SNAPSHOT-INV-2`: nessuno.


---

## Fonte: `docs/contracts/get-aws-s3-error-solution-action.md`

---
title: "Contratto — GetAwsS3ErrorSolutionAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\GetAwsS3ErrorSolutionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ResolveAwsS3ErrorSolutionAction codice errore AWS S3 soluzione suggerita diagnostica"
---

# GetAwsS3ErrorSolutionAction

Traduce un codice di errore AWS S3 in un suggerimento testuale. Codice: `app/Actions/Diagnostic/Aws/GetAwsS3ErrorSolutionAction.php:9-34`.

Era `ResolveAwsS3ErrorSolutionAction`: rinominata in `Get*` dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md); gli ID `RESOLVE-*` restano invariati (ID stabili). Il vecchio file `Diagnostic/Aws/ResolveAwsS3ErrorSolutionAction.php` era un doppione senza chiamanti ed e' stato rimosso il 2026-12-11 (issue #320).

## Input

- `?string $errorCode`: codice AWS, oppure `null`.

## Output

- `string`: suggerimento. Mappa fissa di cinque codici (`SignatureDoesNotMatch`, `AccessDenied`, `NoSuchBucket`, `InvalidAccessKeyId`, `BucketRegionError`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1 | `null` restituisce il messaggio fisso «Unknown error - check AWS credentials and configuration». | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1` |
| RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2 | Un codice fuori mappa produce «Consult AWS documentation for error: <codice>». | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2` |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno.

## Non fa

- Non chiama AWS e non verifica che il codice sia reale.

## Prove

- `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` («keeps AWS S3 error solution behavior»).
- `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2`: stesso test (codice `UnknownCode`; la mappa dei cinque codici e' provata solo per `AccessDenied`).


---

## Fonte: `docs/contracts/get-cloud-front-signed-url-action.md`

---
title: "Contratto — GetCloudFrontSignedUrlAction"
type: contract
action: "Modules\Media\Actions\CloudFront\GetCloudFrontSignedUrlAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetCloudFrontSignedUrlAction URL firmato CloudFront chiave privata scadenza minuti media"
---

# GetCloudFrontSignedUrlAction

Genera un URL CloudFront firmato per una chiave S3. Codice: `app/Actions/CloudFront/GetCloudFrontSignedUrlAction.php:11-38`.

Chiamanti (`rg GetCloudFrontSignedUrlAction`): `Filament/Tables/Columns/CloudFrontIconMediaColumn.php:57`, `Filament/Clusters/Test/Pages/S3Test.php:265`, `Actions/Diagnostic/S3/RunS3SaveTestAction.php:29`, `Actions/Diagnostic/S3/TestCloudFrontConnectionAction.php:42`.

## Input

- `string $key`: chiave dell'oggetto; gli slash iniziali sono rimossi (`ltrim`).
- `int $expiry = 30`: durata in **minuti** (moltiplicata per 60 in `GetCloudFrontSignedUrlAction.php:33`).

## Output

- `string`: URL firmato restituito da `CloudFrontClient::getSignedUrl()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-CLOUD-FRONT-SIGNED-URL-INV-1 | L'URL è `base_url` + `/` + chiave senza slash iniziali; la scadenza è `time() + expiry * 60`. | — (non dimostrato) |
| GET-CLOUD-FRONT-SIGNED-URL-INV-2 | Configurazione letta da `CloudFrontData::make()` (namespace `services.cloudfront`: `base_url`, `key_pair_id`, chiave privata, `region`). | — (non dimostrato) |

## Effetti collaterali

- Nessuna scrittura. Crea un `CloudFrontClient` a ogni chiamata; la firma è calcolata localmente con la chiave privata.

## Errori

- Le eccezioni del SDK AWS (chiave privata non valida, configurazione mancante) si propagano; l'Action non le gestisce.

## Non fa

- Non verifica che la chiave esista nel bucket.
- Non valida `$expiry`: valori zero o negativi producono URL senza controllo.
- Il tipo di chiave privata è gestito da `CloudFrontData::getPrivateKey()`, non qui.
- Limite noto: con la config attuale `services.cloudfront` non e' definito (`grep -rIli cloudfront config Modules/*/config` senza risultati): `CloudFrontData::make()` usa `Config::array()`, che lancia `InvalidArgumentException` prima di qualunque firma.

## Prove

- `GET-CLOUD-FRONT-SIGNED-URL-INV-1`: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo classe e metodo `execute`.
- `GET-CLOUD-FRONT-SIGNED-URL-INV-2`: nessuno.


---

## Fonte: `docs/contracts/get-effective-upload-limit-action.md`

---
title: "Contratto — GetEffectiveUploadLimitAction"
type: contract
action: "Modules\Media\Actions\Upload\GetEffectiveUploadLimitAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetEffectiveUploadLimitAction limite upload effettivo byte PHP upload_max_filesize Livewire max campo"
---

# GetEffectiveUploadLimitAction

Calcola il numero massimo di byte che un upload temporaneo Livewire può davvero portare nella richiesta web. Codice: `app/Actions/Upload/GetEffectiveUploadLimitAction.php:10-61`.

Chiamanti: `Filament/Pages/SettingPage.php:30` (`maxValue` della dimensione massima degli allegati) e `Modules/Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php:25`. Perche': [ADR 0003](decisions-01.md).

## Input

- `?int $fieldMaxKb = null`: limite del campo, in kilobyte; `null` non lo applica.

## Output

- `int`: il minimo tra tre limiti in byte: 90% di `UploadedFile::getMaxFilesize()` (PHP), `livewire.temporary_file_upload.rules` (regola `max:` in kilobyte, default 12288) e il limite del campo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-1 | Il risultato non supera mai il limite PHP ridotto del 10% per il multipart. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1` |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-2 | Senza regola `max:` in Livewire il default è 12288 KB. | — (non dimostrato) |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-3 | Un limite di campo piu' piccolo di quello di runtime vince (`execute(1)` = 1024 byte); uno piu' grande e' ignorato. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-3` |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-4 | La regola `max:` di `livewire.temporary_file_upload.rules` (array o stringa con `\|`) vince quando e' la piu' piccola. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-4` |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno.

## Non fa

- Non legge il limite di nginx (`client_max_body_size`): PHP non lo vede.
- Una regola `max:` con valore non numerico diventa `0` e il limite risultante è `0` (dubbio: nessun test lo copre).
- Va valutato dentro la richiesta web: la CLI può leggere un `php.ini` diverso.

## Prove

- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`: `tests/Unit/Actions/Upload/GetEffectiveUploadLimitActionTest.php` («never promises more than the PHP runtime accepts», «keeps headroom for the multipart envelope»).
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-2`: nessuna prova esatta: «falls back to the Livewire default of 12 MB» asserisce solo `<= 12288 KB` (il limite PHP puo' essere piu' basso), quindi non dimostra il default.
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-3`: stesso file: «honours a field limit smaller than the runtime», «ignores a field limit larger than the runtime».
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-4`: stesso file: «honours the Livewire temporary upload rule» (due casi: array e stringa).


---

## Fonte: `docs/contracts/get-file-info-action.md`

---
title: "Contratto — GetFileInfoAction"
type: contract
action: "Modules\Media\Actions\S3\GetFileInfoAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetFileInfoAction S3 headObject metadati dimensione content type etag esistenza"
---

# GetFileInfoAction

Legge i metadati di un oggetto con `headObject`, senza scaricarlo. Codice: `app/Actions/S3/GetFileInfoAction.php:10-71`.

## Input

- `string $key`: chiave dell'oggetto.

## Output

- Successo: `exists=true` con `key`, `effectiveUri`, `contentLength`, `contentType`, `lastModified`, `etag`, `metadata` (valori `null` o `[]` se assenti).
- Errore S3: `exists=false` con `error` e `errorCode` (status HTTP).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-FILE-INFO-INV-1 | Il successo non scarica il corpo dell'oggetto. | — (non dimostrato) |
| GET-FILE-INFO-INV-2 | Ogni `S3Exception` diventa `exists=false`: anche un 403 risulta come «non esiste». | — (non dimostrato) |

## Effetti collaterali

- Una richiesta HEAD di sola lettura e una riga di log.

## Errori

- `S3Exception` convertito nell'array di esito.

## Non fa

- Non distingue «assente» da «negato» (vedi INV-2).

## Prove

- `GET-FILE-INFO-INV-1`: nessuno.
- `GET-FILE-INFO-INV-2`: stessa situazione di `DELETE-FILE-INV-1`: nessun test che prova la regola.


---

## Fonte: `docs/contracts/get-filesystem-adapter-action.md`

---
title: "Contratto — GetFilesystemAdapterAction"
type: contract
action: "Modules\Media\Actions\Storage\GetFilesystemAdapterAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetFilesystemAdapterAction FilesystemAdapter disco Storage cast tipo mimeType url temporaryUrl"
---

# GetFilesystemAdapterAction

Restituisce un disco come `FilesystemAdapter`, il tipo che espone `mimeType()`, `url()` e `temporaryUrl()`. Codice: `app/Actions/Storage/GetFilesystemAdapterAction.php:12-35`.

Chiamanti: `Actions/Video/ConvertVideoAction.php:45`, `Actions/Stream/StreamVideoAction.php:81`, `Console/Commands/ConvertVideoCommand.php:50`, `Filament/Clusters/Test/Pages/S3Test.php:272`.

## Input

- `string $disk`: nome del disco.

## Output

- `FilesystemAdapter`: il disco richiesto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-FILESYSTEM-ADAPTER-INV-1 | Un disco che non è `FilesystemAdapter` lancia `RuntimeException`; un adapter valido è restituito così com'è. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `RuntimeException`: «Il disco [...] non e' un FilesystemAdapter.»
- Un nome di disco non configurato fa lanciare `Storage::disk()` prima del controllo di tipo.

## Non fa

- Non crea dischi né verifica che il disco sia raggiungibile.

## Prove

- `GET-FILESYSTEM-ADAPTER-INV-1`: nessuno.


---

## Fonte: `docs/contracts/get-media-exporter-action.md`

---
title: "Contratto — GetMediaExporterAction"
type: contract
action: "Modules\Media\Actions\Ffmpeg\GetMediaExporterAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ResolveMediaExporterAction FFmpeg MediaExporter normalizza catena fluent eccezione RuntimeException"
---

# GetMediaExporterAction

Verifica che il valore prodotto da una catena fluent FFmpeg sia un `MediaExporter` e lo restituisce invariato. Codice: `app/Actions/Ffmpeg/GetMediaExporterAction.php:11-35`.

Era `ResolveMediaExporterAction`: rinominata in `Get*` dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md); gli ID `RESOLVE-*` restano invariati (ID stabili). Il vecchio file `Ffmpeg/ResolveMediaExporterAction.php` era un doppione senza chiamanti ed e' stato rimosso il 2026-12-11 (issue #320).

## Input

- `mixed $value`: risultato della catena fluent.

## Output

- `MediaExporter`: lo stesso oggetto ricevuto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-MEDIA-EXPORTER-INV-1 | Un `MediaExporter` è restituito senza modifiche (stessa istanza). | `RESOLVE-MEDIA-EXPORTER-INV-1` |
| RESOLVE-MEDIA-EXPORTER-INV-2 | Ogni altro valore lancia `RuntimeException` con il tipo ricevuto nel messaggio. | `RESOLVE-MEDIA-EXPORTER-INV-2` |

## Effetti collaterali

- Nessuno.

## Errori

- `RuntimeException`: «La catena FFmpeg deve restituire un MediaExporter; ricevuto: <tipo>.»

## Non fa

- Non esegue FFmpeg né converte il valore.

## Prove

- `RESOLVE-MEDIA-EXPORTER-INV-1`: `tests/Unit/Support/Ffmpeg/MediaExporterResolverTest.php` («returns the value unchanged when it is already a MediaExporter», `assertSame`).
- `RESOLVE-MEDIA-EXPORTER-INV-2`: stesso file: «rejects a value that is not a MediaExporter», «names the received type in the error message» (oggetto e scalare), «rejects null».


---

## Fonte: `docs/contracts/get-temporary-upload-conversion-path-action.md`

---
title: "Contratto — GetTemporaryUploadConversionPathAction"
type: contract
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadConversionPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadConversionPathAction percorso conversioni upload temporaneo tmp md5 chiave intera Assert"
---

# GetTemporaryUploadConversionPathAction

Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadConversionPathAction.php:11-29`.

## Input

- `Media $media`: servono `uuid` e chiave.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'conversion')>`, senza slash finale.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1 | Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'conversion')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia (il fratello `GenerateTemporaryUploadPathAction` usa `Assert::scalar`); per `Modules\Media\Models\Media` non accade, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa.

## Non fa

- Duplica il calcolo di `GenerateTemporaryUploadPathAction`; la versione corretta è quella.
- `md5` è nel debito `security` di `tests/Arch/debt.php`.

## Prove

- `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2`: nessuno.


---

## Fonte: `docs/contracts/get-temporary-upload-path-action.md`

---
title: "Contratto — GetTemporaryUploadPathAction"
type: contract
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadPathAction percorso upload temporaneo originale tmp md5 chiave intera Assert"
---

# GetTemporaryUploadPathAction

Calcola il percorso `tmp/` dell'upload originale di un media. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadPathAction.php:11-29`.

## Input

- `Media $media`: servono `uuid` e la chiave primaria.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'original')>/`, con slash finale.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-PATH-INV-1 | Per una chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'original')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia `InvalidArgumentException`; per `Modules\Media\Models\Media` non accade, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa (vedi INV-2).

## Non fa

- Non crea cartelle né pulisce i temporanei.
- `md5` non è una funzione di sicurezza: l'Action è nel debito `security` di `tests/Arch/debt.php`.

## Prove

- `GET-TEMPORARY-UPLOAD-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-PATH-INV-2`: nessuno. Divergenza documentata in `generate-temporary-upload-path-action.md`.


---

## Fonte: `docs/contracts/get-temporary-upload-responsive-path-action.md`

---
title: "Contratto — GetTemporaryUploadResponsivePathAction"
type: contract
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadResponsivePathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadResponsivePathAction percorso immagini responsive upload temporaneo tmp md5 chiave intera Assert"
---

# GetTemporaryUploadResponsivePathAction

Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadResponsivePathAction.php:11-29`.

## Input

- `Media $media`: servono `uuid` e chiave.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'responsive')>`, senza slash finale.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1 | Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'responsive')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia; per `Modules\Media\Models\Media` non accade (`Media.php:144`, `id` come stringa). | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa.

## Non fa

- Duplica il calcolo di `GenerateTemporaryUploadPathAction`.
- `md5` è nel debito `security` di `tests/Arch/debt.php`.

## Prove

- `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2`: nessuno.


---

## Fonte: `docs/contracts/get-video-duration-action.md`

---
title: "Contratto — GetVideoDurationAction"
type: contract
action: "Modules\Media\Actions\Video\GetVideoDurationAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoDurationAction durata video secondi FFprobe disco file mancante null"
---

# GetVideoDurationAction

Restituisce la durata in secondi di un video sul disco. Codice: `app/Actions/Video/GetVideoDurationAction.php:14-31`.

## Input

- `string $disk`, `string $file`.

## Output

- `?int`: `null` se il file non esiste; altrimenti la durata restituita da `getDurationInSeconds()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-DURATION-INV-1 | File assente → `null`, senza avviare FFmpeg. | — (non dimostrato) |

## Effetti collaterali

- Lettura del file tramite FFprobe. Nessuna scrittura.

## Errori

- Le eccezioni di FFmpeg su file corrotto si propagano.

## Non fa

- Non cachea il risultato.

## Prove

- `GET-VIDEO-DURATION-INV-1`: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo classe e metodo.


---

## Fonte: `docs/contracts/get-video-frame-content-action.md`

---
title: "Contratto — GetVideoFrameContentAction"
type: contract
action: "Modules\Media\Actions\Video\GetVideoFrameContentAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoFrameContentAction fotogramma video contenuto cache file un'ora immagine placeholder fallback"
---

# GetVideoFrameContentAction

Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Se FFmpeg fallisce restituisce un'immagine segnaposto. Codice: `app/Actions/Video/GetVideoFrameContentAction.php:17-55`.

## Input

- `string $disk_mp4`, `string $file_mp4`: video.
- `int $time`: secondo del fotogramma.

## Output

- `?string`: contenuto binario del frame; `''` se il file non esiste; contenuto di `img/video_not_exists.jpg` (disco `public_html`) se FFmpeg fallisce.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-FRAME-CONTENT-INV-1 | File assente → `''` senza avviare FFmpeg. | — (non dimostrato) |
| GET-VIDEO-FRAME-CONTENT-INV-2 | Il risultato, anche il placeholder, è salvato nel store `file` per 3600 secondi con chiave `Str::slug` di disco, file e secondo. | — (non dimostrato) |

## Effetti collaterali

- Scrittura nello store di cache `file`. Esecuzione FFmpeg quando la cache è vuota.

## Errori

- Qualsiasi `Exception` di FFmpeg è catturata senza log e sostituita dal placeholder.
- Se il placeholder manca sul disco, `get()` lancia.

## Non fa

- Un errore transitorio di FFmpeg viene servito come placeholder e memorizzato per un'ora: nessun log, nessun ritento.
- Due percorsi che producono lo stesso slug (es. `a/b` e `a-b`) condividono la chiave di cache (dubbio, non verificato).

## Prove

- `GET-VIDEO-FRAME-CONTENT-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (solo classe e metodo).
- `GET-VIDEO-FRAME-CONTENT-INV-2`: nessuno.


---

## Fonte: `docs/contracts/get-video-screenshot-action.md`

---
title: "Contratto — GetVideoScreenshotAction"
type: contract
action: "Modules\Media\Actions\Video\GetVideoScreenshotAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoScreenshotAction screenshot video stub backoff nessun execute non implementata"
---

# GetVideoScreenshotAction

Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Codice: `app/Actions/Video/GetVideoScreenshotAction.php:12-27`.

## Input

- Nessuno.

## Output

- Nessuno.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-SCREENSHOT-INV-1 | La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Error` di PHP alla chiamata di `execute()`.

## Non fa

- Non genera screenshot. Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep): è uno stub.

## Prove

- `GET-VIDEO-SCREENSHOT-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo la proprietà `backoff`.


---

## Fonte: `docs/contracts/index.md`

---
title: "INDEX contratti — Media"
type: index
module: Media
status: active
created: 2026-11-23
updated: 2026-12-24
qmd: "media contracts index copertura invarianti pest group"
---

# Indice dei contratti — Media

Un contratto per ognuna delle 51 Action di `app/Actions` piu' uno per le interfacce di `app/Contracts`. Formato, copertura e
backlog: [README.md](contracts-01.md). «Provate» = invarianti con un `->group('<ID>')` nei test su totale; comando, da `laravel/`:
`vendor/bin/pest Modules/Media/tests --group=<ID>`.

| Contratto | Classe (`Modules\Media\...`) | Invarianti | Provate |
|---|---|---|---|
| [attach-media-action](contracts-01.md) | `Actions\AttachMediaAction` | `ATTACH-MEDIA-INV-1` | 0/1 |
| [base-s3-action](contracts-01.md) | `Actions\S3\BaseS3Action` | `BASE-S3-INV-1`..`2` | 0/2 |
| [build-config-debug-data-action](contracts-01.md) | `Actions\Diagnostic\S3\BuildConfigDebugDataAction` | `BUILD-CONFIG-DEBUG-DATA-INV-1`..`2` | 0/2 |
| [check-bucket-policy-action](contracts-01.md) | `Actions\Diagnostic\S3\CheckBucketPolicyAction` | `CHECK-BUCKET-POLICY-INV-1`..`2` | 0/2 |
| [check-file-exists-action](contracts-01.md) | `Actions\S3\CheckFileExistsAction` | `CHECK-FILE-EXISTS-INV-1`..`2` | 0/2 |
| [convert-srt-to-vtt-action](contracts-01.md) | `Actions\Subtitle\ConvertSrtToVttAction` | `CONVERT-SRT-TO-VTT-INV-1`..`2` | 2/2 |
| [convert-video-action](contracts-01.md) | `Actions\Video\ConvertVideoAction` | `CONVERT-VIDEO-INV-1`..`2` | 0/2 |
| [convert-video-by-convert-data-action](contracts-01.md) | `Actions\Video\ConvertVideoByConvertDataAction` | `CONVERT-VIDEO-BY-CONVERT-DATA-INV-1`..`3` | 1/3 |
| [convert-video-by-media-convert-action](contracts-01.md) | `Actions\Video\ConvertVideoByMediaConvertAction` | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1`..`4` | 2/4 |
| [create-filesystem-s3-client-action](contracts-01.md) | `Actions\Diagnostic\Aws\CreateFilesystemS3ClientAction` | `CREATE-FILESYSTEM-S3-CLIENT-INV-1`..`2` | 0/2 |
| [create-filesystem-sts-client-action](contracts-01.md) | `Actions\Diagnostic\Aws\CreateFilesystemStsClientAction` | `CREATE-FILESYSTEM-STS-CLIENT-INV-1` | 0/1 |
| [delete-file-action](contracts-01.md) | `Actions\S3\DeleteFileAction` | `DELETE-FILE-INV-1`..`2` | 0/2 |
| [extract-subtitle-plain-text-action](contracts-01.md) | `Actions\Subtitle\ExtractSubtitlePlainTextAction` | `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1`..`2` | 1/2 |
| [format-debug-output-action](contracts-01.md) | `Actions\Diagnostic\S3\FormatDebugOutputAction` | `FORMAT-DEBUG-OUTPUT-INV-1`..`3` | 2/3 |
| [generate-temporary-upload-path-action](contracts-01.md) | `Actions\GenerateTemporaryUploadPathAction` | `MEDIA-PATH-INV-1`..`4` | 3/4 |
| [get-attachments-schema-action](contracts-01.md) | `Actions\GetAttachmentsSchemaAction` | `GET-ATTACHMENTS-SCHEMA-INV-1`..`4` | 2/4 |
| [get-aws-config-snapshot-action](contracts-01.md) | `Actions\Diagnostic\Aws\GetAwsConfigSnapshotAction` | `GET-AWS-CONFIG-SNAPSHOT-INV-1`..`2` | 0/2 |
| [get-aws-s3-error-solution-action](contracts-01.md) | `Actions\Diagnostic\Aws\GetAwsS3ErrorSolutionAction` | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1`..`2` | 2/2 |
| [get-cloud-front-signed-url-action](contracts-01.md) | `Actions\CloudFront\GetCloudFrontSignedUrlAction` | `GET-CLOUD-FRONT-SIGNED-URL-INV-1`..`2` | 0/2 |
| [get-effective-upload-limit-action](contracts-01.md) | `Actions\Upload\GetEffectiveUploadLimitAction` | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`..`4` | 3/4 |
| [get-file-info-action](contracts-01.md) | `Actions\S3\GetFileInfoAction` | `GET-FILE-INFO-INV-1`..`2` | 0/2 |
| [get-filesystem-adapter-action](contracts-01.md) | `Actions\Storage\GetFilesystemAdapterAction` | `GET-FILESYSTEM-ADAPTER-INV-1` | 0/1 |
| [get-media-exporter-action](contracts-01.md) | `Actions\Ffmpeg\GetMediaExporterAction` | `RESOLVE-MEDIA-EXPORTER-INV-1`..`2` | 2/2 |
| [get-temporary-upload-conversion-path-action](contracts-01.md) | `Actions\TemporaryUpload\GetTemporaryUploadConversionPathAction` | `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1`..`2` | 0/2 |
| [get-temporary-upload-path-action](contracts-01.md) | `Actions\TemporaryUpload\GetTemporaryUploadPathAction` | `GET-TEMPORARY-UPLOAD-PATH-INV-1`..`2` | 0/2 |
| [get-temporary-upload-responsive-path-action](contracts-01.md) | `Actions\TemporaryUpload\GetTemporaryUploadResponsivePathAction` | `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1`..`2` | 0/2 |
| [get-video-duration-action](contracts-01.md) | `Actions\Video\GetVideoDurationAction` | `GET-VIDEO-DURATION-INV-1` | 0/1 |
| [get-video-frame-content-action](contracts-01.md) | `Actions\Video\GetVideoFrameContentAction` | `GET-VIDEO-FRAME-CONTENT-INV-1`..`2` | 0/2 |
| [get-video-screenshot-action](contracts-01.md) | `Actions\Video\GetVideoScreenshotAction` | `GET-VIDEO-SCREENSHOT-INV-1` | 0/1 |
| [merge](contracts-01.md) | `Actions\Image\Merge` | `MERGE-INV-1`..`3` | 0/3 |
| [parse-subtitle-xml-action](contracts-01.md) | `Actions\Subtitle\ParseSubtitleXmlAction` | `PARSE-SUBTITLE-XML-INV-1`..`3` | 3/3 |
| [path-generator](contracts-01.md) | `Contracts\PathGenerator` | `PATH-GENERATOR-INV-1`..`2` | 0/2 |
| [run-full-aws-diagnostic-action](contracts-01.md) | `Actions\Diagnostic\Aws\RunFullAwsDiagnosticAction` | `RUN-FULL-AWS-DIAGNOSTIC-INV-1` | 0/1 |
| [run-s3-save-test-action](contracts-01.md) | `Actions\Diagnostic\S3\RunS3SaveTestAction` | `RUN-S3-SAVE-TEST-INV-1`..`2` | 0/2 |
| [save-attachments-action](contracts-01.md) | `Actions\SaveAttachmentsAction` | `MEDIA-ATTACH-INV-1`..`5` | 2/5 |
| [stream-video-action](contracts-01.md) | `Actions\Stream\StreamVideoAction` | `STREAM-VIDEO-INV-1`..`4` | 0/4 |
| [strip-image-metadata-action](contracts-01.md) | `Actions\Image\StripImageMetadataAction` | `MEDIA-STRIP-INV-1`..`5` | 5/5 |
| [svg-exists-action](contracts-01.md) | `Actions\Image\SvgExistsAction` | `SVG-EXISTS-INV-1`..`3` | 0/3 |
| [test-bucket-permissions-action](contracts-01.md) | `Actions\Diagnostic\S3\TestBucketPermissionsAction` | `TEST-BUCKET-PERMISSIONS-INV-1`..`2` | 0/2 |
| [test-cloud-front-config-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestCloudFrontConfigAction` | `TEST-CLOUD-FRONT-CONFIG-INV-1`..`2` | 0/2 |
| [test-cloud-front-connection-action](contracts-01.md) | `Actions\Diagnostic\S3\TestCloudFrontConnectionAction` | `TEST-CLOUD-FRONT-CONNECTION-INV-1`..`2` | 0/2 |
| [test-cloud-front-signed-urls-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestCloudFrontSignedUrlsAction` | `TEST-CLOUD-FRONT-SIGNED-URLS-INV-1`..`2` | 0/2 |
| [test-connection-details-action](contracts-01.md) | `Actions\Diagnostic\S3\TestConnectionDetailsAction` | `TEST-CONNECTION-DETAILS-INV-1`..`2` | 0/2 |
| [test-credentials-action](contracts-01.md) | `Actions\Diagnostic\S3\TestCredentialsAction` | `TEST-CREDENTIALS-INV-1`..`2` | 0/2 |
| [test-file-upload-download-action](contracts-01.md) | `Actions\Diagnostic\S3\TestFileUploadDownloadAction` | `TEST-FILE-UPLOAD-DOWNLOAD-INV-1`..`2` | 0/2 |
| [test-iam-credentials-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestIamCredentialsAction` | `TEST-IAM-CREDENTIALS-INV-1`..`2` | 0/2 |
| [test-iam-policies-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestIamPoliciesAction` | `TEST-IAM-POLICIES-INV-1` | 0/1 |
| [test-s3-connection-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestS3ConnectionAction` | `TEST-S3-CONNECTION-INV-1`..`2` | 0/2 |
| [test-s3-file-operations-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestS3FileOperationsAction` | `TEST-S3-FILE-OPERATIONS-INV-1`..`2` | 0/2 |
| [test-s3-permissions-action](contracts-01.md) | `Actions\Diagnostic\Aws\TestS3PermissionsAction` | `TEST-S3-PERMISSIONS-INV-1` | 0/1 |
| [update-model-subtitle-field-action](contracts-01.md) | `Actions\Subtitle\UpdateModelSubtitleFieldAction` | `UPDATE-MODEL-SUBTITLE-FIELD-INV-1` | 1/1 |
| [upload-file-action](contracts-01.md) | `Actions\S3\UploadFileAction` | `UPLOAD-FILE-INV-1`..`3` | 0/3 |

Totale: 31/117 invarianti provate.

## Altre voci

- Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.


---

## Fonte: `docs/contracts/merge.md`

---
title: "Contratto — Merge"
type: contract
action: "Modules\Media\Actions\Image\Merge"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "Merge immagini PNG unione verticale Intervention GD public_path copia singolo file"
---

# Merge

Unisce più immagini in verticale in un unico file PNG. Espone due punti di ingresso: `handle()` con percorsi assoluti e `execute()` con percorsi relativi a `public_path()`. Codice: `app/Actions/Image/Merge.php:14-130`.

## Input

- `handle(string $path1, string $path2, string $outputPath)`: percorsi assoluti.
- `execute(array $filenames, string $outputFilename, ?string $baseDirectory = null)`: lista di percorsi relativi a `public_path()`, oppure a `$baseDirectory` se dato (aggiunto il 17/12/2026 per le immagini private dei grafici Quaeris, laraxot/module_quaeris_fila5#72; chi non lo passa non cambia comportamento).

## Output

- Entrambi restituiscono `bool`: `true` se il file di output esiste dopo l'operazione.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MERGE-INV-1 | Con due immagini in `handle()`, l'altezza è la somma delle altezze e la larghezza è la massima. | — (non dimostrato) |
| MERGE-INV-2 | In `execute()` con un solo file il sorgente è copiato tale e quale; lista vuota o file mancante danno `false`. | — (non dimostrato) |
| MERGE-INV-3 | In `execute()` con più file ogni immagine è centrata orizzontalmente sulla larghezza massima. | — (non dimostrato) |

## Effetti collaterali

- Scrive il file di output (crea le cartelle con `ensureDirectoryExists`). Nessuna cancellazione dei sorgenti.
- Con file mancanti `execute()` scrive un log di errore (`logger()->error`).

## Errori

- Un sorgente non decodificabile fa propagare l'eccezione di Intervention Image (`handle()` non controlla l'esistenza dei file).

## Non fa

- Non è collegato a nessun flusso di produzione: nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep).
- Non è un `*Action` per nome, ma usa il trait `QueueableAction`.
- `execute()` accetta qualsiasi percorso relativo, incluso `..`: chi lo chiama con input esterno deve validarlo prima (dubbio, non verificato).

## Prove

- `MERGE-INV-1`: nessun test: «Image Merge con due png minimi» (`tests/Unit/MediaCoverage100RemainingTest.php`) invoca `execute()` con tre stringhe, ma la firma e' `execute(array, string)`: il `TypeError` e' inghiottito dal `catch (\Throwable)` e il test passa senza eseguire la fusione.
- `MERGE-INV-2`: nessuno esplicito per la copia.
- `MERGE-INV-3`: nessuno.


---

## Fonte: `docs/contracts/parse-subtitle-xml-action.md`

---
title: "Contratto — ParseSubtitleXmlAction"
type: contract
action: "Modules\Media\Actions\Subtitle\ParseSubtitleXmlAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ParseSubtitleXmlAction parsing sottotitoli XML timing start end millisecondi righe sentence item"
---

# ParseSubtitleXmlAction

Legge un file di sottotitoli XML e produce una riga per ogni `item`, con inizio, fine, intervallo `HH:MM:SS,mmm` e testo. Codice: `app/Actions/Subtitle/ParseSubtitleXmlAction.php:16-102`.

## Input

- `string $filePath`: percorso del file. Solo l'estensione `xml` (minuscola o no) viene elaborata.

## Output

- `list<SubtitleRow>`: `sentence_i`, `item_i`, `start` e `end` in secondi (`ms / 1000`), `time`, `text`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PARSE-SUBTITLE-XML-INV-1 | Un file senza estensione o con estensione diversa da `xml` produce `[]` senza errore. | `PARSE-SUBTITLE-XML-INV-1` |
| PARSE-SUBTITLE-XML-INV-2 | Gli indici `sentence_i` e `item_i` partono da 0 e si resettano per ogni sentence. | `PARSE-SUBTITLE-XML-INV-2` |
| PARSE-SUBTITLE-XML-INV-3 | Il campo `time` ha la forma `HH:MM:SS,mmm,HH:MM:SS,mmm` e `start`/`end` sono in secondi (millisecondi / 1000). | `PARSE-SUBTITLE-XML-INV-3` |

## Effetti collaterali

- Lettura del file. Nessuna scrittura.

## Errori

- Un `item` senza attributi lancia `Exception` con un messaggio che contiene riga e classe.
- `Safe` lancia se il file non esiste o l'XML non è valido.

## Non fa

- Non legge SRT né altri formati: restituisce `[]`.
- Il `time` è calcolato dai secondi arrotondati al millisecondo.

## Prove

- `PARSE-SUBTITLE-XML-INV-1`: `tests/Unit/Actions/Subtitle/ParseSubtitleXmlActionTest.php` («a non xml extension yields no rows», «a path without extension yields no rows»).
- `PARSE-SUBTITLE-XML-INV-2`: stesso file: «every item becomes a row with normalised timings» (indici su `tests/Fixtures/subtitle.xml`).
- `PARSE-SUBTITLE-XML-INV-3`: stesso file: «every item becomes a row with normalised timings», «timecodes carry hours, minutes and milliseconds».


---

## Fonte: `docs/contracts/path-generator.md`

---
issues: []
discussions: []
title: "Contratto — PathGenerator e PathGeneratorContract (interfacce)"
type: contract
interface: "Modules\\Media\\Contracts\\PathGenerator"
module: Media
status: accepted
tags: [path, generator, contracts, interface]
created: 2026-07-14
updated: 2026-11-26
qmd: "path generator interfaccia PathGeneratorContract Spatie DefaultPathGenerator"
related: []
---

# PathGenerator e PathGeneratorContract

Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: tre metodi che restituiscono la cartella di un
`Modules\Media\Models\Media`. Non sono un'Action: il contratto descrive cosa promettono le interfacce e dice che oggi nessuno le usa.

## Input

- `Media $media`: l'istanza del modello Media, per `getPath()`, `getPathForConversions()`, `getPathForResponsiveImages()`.

## Output

- `string`: cartella del file originale, delle conversioni, delle immagini responsive.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PATH-GENERATOR-INV-1 | `PathGenerator` e `PathGeneratorContract` dichiarano gli stessi tre metodi con la stessa firma `(Media): string`. | — (non dimostrato) |
| PATH-GENERATOR-INV-2 | Nessuna classe del repo implementa o usa le due interfacce (da `laravel/`: `rg -n 'Media\\Contracts\\' Modules Themes --glob '*.php'` senza risultati; le sole altre occorrenze del nome sono commenti di config e titoli di test): il generatore effettivo e' `Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator` (`config/media-library.php:106`, `config/local/fixcity/media-library.php:99`, percorsi da `laravel/`). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: sono interfacce.

## Errori

- Nessuno.

## Non fa

- Non e' implementata da `GenerateTemporaryUploadPathAction`, che espone gli stessi tre metodi senza `implements` (vedi [generate-temporary-upload-path-action](contracts-01.md)).
- Le due interfacce sono doppioni da eliminare, non un modello per codice nuovo: chi scrive un generatore implementa quello di Spatie. Un percorso generato non deve dipendere da input dell'utente (niente path traversal).
- Una versione precedente della pagina citava `TemporaryUploadPathGenerator` e una pagina `support/temporary_upload_path_generator.md`: ne' la classe ne' la pagina esistono.

## Prove

- `PATH-GENERATOR-INV-1`, `-2`: nessun test; verifica per lettura di `app/Contracts/*.php` e con il comando `rg` indicato.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Contracts/PathGenerator.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/run-full-aws-diagnostic-action.md`

---
title: "Contratto — RunFullAwsDiagnosticAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\RunFullAwsDiagnosticAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "RunFullAwsDiagnosticAction diagnostica completa AWS S3 CloudFront IAM esegue tutti i test"
---

# RunFullAwsDiagnosticAction

Esegue in sequenza sette diagnostiche AWS e raccoglie i risultati per chiave. Codice: `app/Actions/Diagnostic/Aws/RunFullAwsDiagnosticAction.php:9-33`.

## Input

- Nessuno. Le diagnostiche leggono la configurazione `filesystems`.

## Output

- `array<string, mixed>` con le chiavi `s3`, `s3_permissions`, `s3_operations`, `cloudfront`, `cloudfront_signed`, `iam_credentials`, `iam_policies`. Ogni valore è l'array restituito dalla singola `Test*Action`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RUN-FULL-AWS-DIAGNOSTIC-INV-1 | Le chiavi sono sempre queste sette, nello stesso ordine, e ognuna contiene il risultato della propria Action. | — (non dimostrato) |

## Effetti collaterali

- Chiamate AWS reali in sequenza: `TestS3FileOperationsAction` scrive, legge ed elimina un oggetto `test-file-<timestamp>.txt` nel bucket configurato; `TestIamCredentialsAction` chiama STS; le altre fanno solo letture (HEAD, list).
- Nessuna transazione, nessun evento, nessuna coda.

## Errori

- Gli `AwsException` sono assorbiti dalle singole Action. Altre eccezioni (es. errori di configurazione del client) si propagano e interrompono l'intera diagnostica.

## Non fa

- Non ha guardie: esegue la scrittura di test anche sul bucket di produzione se la configurazione lo punta lì.
- Non ha cache né timeout proprio.

## Prove

- `RUN-FULL-AWS-DIAGNOSTIC-INV-1`: nessuno.


---

## Fonte: `docs/contracts/run-s3-save-test-action.md`

---
title: "Contratto — RunS3SaveTestAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\RunS3SaveTestAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "RunS3SaveTestAction diagnostica salvataggio S3 file test URL CloudFront temporaneo allegato"
---

# RunS3SaveTestAction

Salva un file di prova sul disco `s3`, genera URL CloudFront e temporanei, poi cancella il file di prova. Codice: `app/Actions/Diagnostic/S3/RunS3SaveTestAction.php:12-56`.

## Input

- `?string $attachmentPath`: percorso di un allegato da includere nel test; `null` o vuoto lo salta.
- `string $testFilePrefix = 'test-upload-'`: prefisso del file di prova (il nome aggiunge `time()` e `.txt`).

## Output

- `array`: `test_file` con `path`, `cloudfront_url` (5 min), `temporary_url` (5 min); `uploaded_file` a `null` oppure con gli stessi campi per l'allegato (30 min).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RUN-S3-SAVE-TEST-INV-1 | Il file di prova è cancellato al termine del flusso normale. | — (non dimostrato) |
| RUN-S3-SAVE-TEST-INV-2 | `uploaded_file` è valorizzato solo se `$attachmentPath` non è vuoto. | — (non dimostrato) |

## Effetti collaterali

- Scrittura S3 (`put`) del file di prova, poi `delete`. L'esito di `put` e `delete` non viene verificato.
- Nessuna transazione. Se un'eccezione cade tra `put` e `delete`, il file di prova resta nel bucket.

## Errori

- Nessuno gestito: le eccezioni di S3 e della firma CloudFront si propagano.

## Non fa

- Non verifica che gli URL siano raggiungibili (nessuna richiesta HTTP).
- Non controlla che l'allegato esista sul disco.

## Prove

- `RUN-S3-SAVE-TEST-INV-1`: nessuno.
- `RUN-S3-SAVE-TEST-INV-2`: nessuno.


---

## Fonte: `docs/contracts/save-attachments-action.md`

---
title: "Contratto — SaveAttachmentsAction"
type: contract
action: "Modules\Media\Actions\SaveAttachmentsAction"
tags: [contract, action, media, allegati]
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "SaveAttachmentsAction salva allegati media library addMedia record update percorso relativo disco"
---

# SaveAttachmentsAction

Importa in media library gli allegati caricati su un disco temporaneo e salva sul record il percorso relativo di ciascun media.
Codice: `app/Actions/SaveAttachmentsAction.php:16-78`. Il dato di ingresso tipizzato `Datas/SaveAttachmentsData.php` descrive la stessa
forma, ma l'Action prende ancora gli array paralleli.

Chiamanti in `app/`: nessuno (`rg SaveAttachmentsAction` fuori da `Modules/Media/app/Actions` e dai test non trova riscontri).

## Input

- `HasMedia $record`: un modello Eloquent con media (deve avere anche `update()`; il doppio di test e' `tests/Fixtures/MediaRecordDouble.php`).
- `array<int, string> $attachments`: nomi dei campi allegato; sono anche i nomi delle collezioni media.
- `array<string, mixed> $data`: dati del form, `campo => percorso` del file gia' caricato su `$disk`.
- `string $disk = 'attachments'`: disco di origine e di destinazione.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-ATTACH-INV-1 | Un campo assente da `$data`, vuoto o il cui file non esiste sul disco e' saltato senza errori. | — (non dimostrato) |
| MEDIA-ATTACH-INV-2 | Il record si aggiorna una sola volta, alla fine, e solo se almeno un allegato e' stato salvato: valore del campo = percorso del media. | — (non dimostrato) |
| MEDIA-ATTACH-INV-3 | Il file temporaneo in `storage/framework/cache` viene cancellato anche se l'aggiunta del media fallisce (`finally`). | — (non dimostrato) |
| MEDIA-ATTACH-INV-4 | Il file di origine su `$disk` non viene cancellato. | `MEDIA-ATTACH-INV-4` |
| MEDIA-ATTACH-INV-5 | Un errore di `addMedia` risale al chiamante senza essere inghiottito. | `MEDIA-ATTACH-INV-5` |

## Effetti collaterali

Per ogni campo presente e con file esistente, nell'ordine:

1. Legge il file dal disco e lo scrive in un temporaneo (`tempnam` in `storage/framework/cache`).
2. `addMedia($tempPath)->usingFileName(basename($path))->toMediaCollection($campo, $disk)`: riga in `media` e file sul disco.
3. Cancella il temporaneo (`finally`).

Alla fine, se almeno un allegato e' stato salvato: un solo `UPDATE` del record con i percorsi dei media.

## Errori

- `UnexpectedValueException` — il valore di un campo presente in `$data` non e' una stringa (anche `null`, `SaveAttachmentsAction.php:44-46`), o il file non si legge come stringa (`:53-55`).
- Le eccezioni di Media Library (`addMedia`, collezione) risalgono al chiamante: gli allegati gia' aggiunti restano (INV-5).

## Non fa

- Non valida mime ne' dimensione (lo fanno il campo Filament e la configurazione di Media).
- Non toglie metadati Exif (vedi [StripImageMetadataAction](contracts-01.md)).
- Non e' transazionale: niente rollback dei media gia' aggiunti se un allegato successivo fallisce.
- Limite noto: il disco `attachments` (default del parametro) non e' definito in `config/filesystems.php` ne' in `config/local/fixcity/filesystems.php`
  (nessuna riga `attachments`, `rg -n attachments`): finche' il tenant non lo configura, `Storage::disk('attachments')` lancia `InvalidArgumentException`.

## Prove

- `MEDIA-ATTACH-INV-1`: parziale, `tests/Unit/Actions/SaveAttachmentsActionTest.php` («skips nonexistent files») copre solo il file inesistente; non coprono campo assente ne' valore vuoto.
- `MEDIA-ATTACH-INV-2`: parziale, «handles empty attachments» e «skips nonexistent files» provano che senza allegati salvati `update` non e' chiamato; nessun test conta le chiamate a `update` nel caso positivo.
- `MEDIA-ATTACH-INV-3`: nessun test; «cleans up temp files» controlla solo che il file di origine esista ancora.
- `MEDIA-ATTACH-INV-4`: stesso file: «executes save attachments successfully», «handles multiple attachments» (verificano che i file di origine esistano ancora).
- `MEDIA-ATTACH-INV-5`: stesso file: «handles storage errors gracefully» (`toThrow(Exception::class, 'Storage error')`).
- Il vecchio debito (6 test su 7 rossi per il mock di `update()` su `HasMedia`) e' superato: i test usano `MediaRecordDouble`. Non rieseguiti in questa passata (Pest vietato).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SaveAttachmentsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/stream-video-action.md`

---
title: "Contratto — StreamVideoAction"
type: contract
action: "Modules\Media\Actions\Stream\StreamVideoAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "StreamVideoAction streaming video HTTP range 206 416 autorizzazione owner super-admin disco path"
---

# StreamVideoAction

Invia un file video dal disco al client con supporto all'header `Range`. Codice: `app/Actions/Stream/StreamVideoAction.php:21-182`.

## Input

- `string $disk`, `string $path`: disco e percorso del file.
- `?Media $media`: se presente, il proprietario è verificato.

## Output

- `void`. Scrive header e corpo direttamente sulla risposta, poi termina il processo con `exit`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STREAM-VIDEO-INV-1 | Un utente non autenticato riceve `401` (`abort`). | — (non dimostrato) |
| STREAM-VIDEO-INV-2 | Se `$media` è presente, `created_by` deve coincidere con l'utente (confronto `!=`) oppure l'utente deve avere `super-admin`; altrimenti `403`. | — (non dimostrato) |
| STREAM-VIDEO-INV-3 | Un file inesistente o senza MIME leggibile lancia `Exception`. | — (non dimostrato) |
| STREAM-VIDEO-INV-4 | Un intervallo non valido (unità diversa da `bytes`, `start > end`, oltre la dimensione) risponde `416` e termina. | — (non dimostrato) |

## Effetti collaterali

- Header HTTP (`Content-Type`, `Cache-Control` 30 giorni, `Expires`, `Last-Modified`, `Accept-Ranges`, `Content-Length`/`Content-Range`).
- Lettura a blocchi da 100 KiB con `echo` e `flush`, `set_time_limit(0)`.
- `fclose` e `exit`: il ciclo di risposta Laravel non viene completato.

## Errori

- `abort(401)` e `abort(403)`; `Exception` per file mancante, MIME non determinabile o stream non valido.
- `416` senza eccezione, seguito da `exit`.

## Non fa

- Se `$media` è `null` non c'è nessun controllo di proprietà: chiunque sia autenticato può leggere qualunque percorso del disco indicato.
- Anche con `$media` presente, il `$path` non viene confrontato con il percorso del media: il controllo di proprietà autorizza un percorso qualsiasi.
- Range suffisso (`bytes=-500`) non è gestito come da RFC: `explode` produce inizio `0`, quindi restituisce i primi 501 byte invece degli ultimi 500.
- Nessun chiamante in produzione (verificato con grep); il contratto descrive il codice, non un flusso attivo.

## Prove

- `STREAM-VIDEO-INV-1`: `tests/Unit/MediaGapAttackCoverageTest.php` (solo presenza della classe; nessun test del caso 401 trovato).
- `STREAM-VIDEO-INV-2`: nessuno.
- `STREAM-VIDEO-INV-3`: nessun test affidabile: «StreamVideoAction rifiuta un path inesistente sul disco» (`tests/Unit/MediaCoverage100RemainingTest.php`) non autentica nessun utente e `abort(401)` precede il controllo del file (`StreamVideoAction.php:66-68`): per lettura il messaggio atteso (il path) non compare. Non eseguito (Pest vietato in questa passata).
- `STREAM-VIDEO-INV-4`: nessuno.


---

## Fonte: `docs/contracts/strip-image-metadata-action.md`

---
title: "Contratto — StripImageMetadataAction"
type: contract
action: "Modules\Media\Actions\Image\StripImageMetadataAction"
tags: [contract, action, media, privacy, exif, gps]
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "contract StripImageMetadataAction media exif gps privacy immagine MEDIA-STRIP-INV"
---

# StripImageMetadataAction

Riscrive l'originale JPEG o PNG di un media senza metadati (EXIF, posizione GPS, fotocamera, XMP, chunk di testo).
Codice: `app/Actions/Image/StripImageMetadataAction.php:15-57`. Perche': [ADR 0005](decisions-01.md);
misure e storia: [story 0024](domain-14.md#stories-aperte-9e9f97c4f0).

Chiamante: `Modules\Fixcity\Listeners\StripTicketPhotoMetadataListener` (registrato in
`Modules/Fixcity/app/Providers/EventServiceProvider.php:29` su `MediaHasBeenAddedEvent`; agisce solo se `model_type` e' il morph di `Ticket`).

## Input

- `Spatie\MediaLibrary\MediaCollections\Models\Media $media` gia' salvato, con il file sul suo `disk`: usa `mime_type`, `disk`, `getPathRelativeToRoot()`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-STRIP-INV-1 | Un JPEG esce senza Exif ne' GPS e con l'orientamento Exif gia' applicato ai pixel (larghezza e altezza scambiate per Orientation=6). | `MEDIA-STRIP-INV-1` |
| MEDIA-STRIP-INV-2 | Un PNG esce senza chunk `tEXt`/`iTXt` (testo, XMP), con le stesse dimensioni. | `MEDIA-STRIP-INV-2` |
| MEDIA-STRIP-INV-3 | Un mime diverso da `image/jpeg` e `image/png` (PDF, ...) resta identico byte per byte e il record non cambia. | `MEDIA-STRIP-INV-3` |
| MEDIA-STRIP-INV-4 | Dopo la riscrittura la colonna `size` del record e' la dimensione del nuovo file. | `MEDIA-STRIP-INV-4` |
| MEDIA-STRIP-INV-5 | La scelta si fa sul `mime_type` del record, non sul contenuto: un JPEG registrato come `application/octet-stream` non viene toccato. | `MEDIA-STRIP-INV-5` |

## Effetti collaterali

1. Legge l'originale dal disco del media.
2. Decodifica con Intervention Image (driver GD) e ri-codifica con `strip: true` (JPEG qualita' 90, PNG).
3. Sovrascrive il file sullo stesso percorso (`$disk->put`).
4. `UPDATE media SET size = ...` (`$media->save()`).

## Errori

- File mancante sul disco (`get()` restituisce `null`): ritorna senza fare nulla.
- Immagine non decodificabile da GD: l'eccezione di Intervention Image risale al chiamante; `StripTicketPhotoMetadataListener` non la cattura.
  In Fixcity la previene a monte `TicketForm::decodableImageRule()` (`Modules/Fixcity/app/Filament/Resources/TicketResource/Schemas/TicketForm.php:243`).

## Non fa

- Non tocca conversioni e immagini responsive gia' generate (vanno rigenerate dopo, se servono).
- Non converte formati (HEIC, WEBP restano come sono: il mime non e' gestito).
- Non conserva una copia dell'originale con i metadati: la posizione e' persa per sempre, ed e' voluto.
- JPEG ri-codificato a qualita' 90: non e' una copia lossless.

## Prove

- `MEDIA-STRIP-INV-1`..`5`: `tests/Unit/Actions/Image/StripImageMetadataActionTest.php`; `vendor/bin/pest Modules/Media/tests --group=MEDIA-STRIP-INV-1`.
  Fixture con GPS e Orientation=6 costruite byte per byte, precondizione che il GPS ci fosse prima, PNG con `tEXt`/`iTXt`, PDF intatto, caso di controllo per INV-5.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Image/StripImageMetadataAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/svg-exists-action.md`

---
title: "Contratto — SvgExistsAction"
type: contract
action: "Modules\Media\Actions\Image\SvgExistsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "SvgExistsAction verifica icona SVG BladeUI Icons registro set GetAllIconsAction"
---

# SvgExistsAction

Dice se un nome di icona è registrato in uno dei set BladeUI Icons. Codice: `app/Actions/Image/SvgExistsAction.php:11-55`.

## Input

- `string $svgName`: nome completo, es. `heroicon-o-user`.

## Output

- `bool`: `true` se il nome è nella lista di almeno un set.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SVG-EXISTS-INV-1 | Stringa vuota (`empty()`) restituisce `false` senza interrogare il registro. Attenzione: `empty('0')` è vero, quindi anche `'0'` restituisce `false`. | — (non dimostrato) |
| SVG-EXISTS-INV-2 | Il confronto è esatto e case-sensitive sul nome. | — (non dimostrato) |
| SVG-EXISTS-INV-3 | La struttura dei set (array con chiave `icons` iterabile) è verificata con `Assert`; una struttura diversa lancia eccezione. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` lancia se `GetAllIconsAction` restituisce una struttura non valida.

## Non fa

- Non controlla che il file SVG esista sul disco: legge solo il registro dei nomi.
- Dipende da `Modules\UI\Actions\Icon\GetAllIconsAction` (modulo UI).
- Non ha chiamanti in `Media` o altri moduli (verificato con grep: l'omonimo in `Xot` è un'altra classe).

## Prove

- `SVG-EXISTS-INV-1`: nessuno.
- `SVG-EXISTS-INV-2`: nessuno.
- `SVG-EXISTS-INV-3`: nessuno.


---

## Fonte: `docs/contracts/test-bucket-permissions-action.md`

---
title: "Contratto — TestBucketPermissionsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\TestBucketPermissionsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestBucketPermissionsAction diagnostica permessi bucket S3 list put get delete oggetto test"
---

# TestBucketPermissionsAction

Prova in sequenza i permessi del bucket: list, put, get, delete di un oggetto di prova. Codice: `app/Actions/Diagnostic/S3/TestBucketPermissionsAction.php:13-118`.

Chiamante: `Filament/Clusters/Test/Pages/S3Test.php:407`.

## Input

- `string $testKeyPrefix = 'test-permissions-'`: prefisso della chiave di prova (aggiunge `time()` e `.txt`).

## Output

- `array`: `title` (`🔒 S3 Permissions`), `status`, `data` con `ListBucket`, `PutObject`, `GetObject`, `DeleteObject` (✅ OK o ❌ codice). Se la put fallisce, get e delete sono `Skipped`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-BUCKET-PERMISSIONS-INV-1 | Se nessuna eccezione esce, lo `status` è sempre `success`, anche quando una probe fallisce: `success` indica solo che la diagnostica è stata completata. | — (non dimostrato) |
| TEST-BUCKET-PERMISSIONS-INV-2 | Se la put fallisce, get e delete non vengono provate. | — (non dimostrato) |

## Effetti collaterali

- Scrive un oggetto reale (`ACL private`) nel bucket, poi prova get e delete. Se la delete fallisce l'oggetto resta.

## Errori

- Qualsiasi `Exception` è catturata e restituita come `status=error` con il messaggio in `data.Error`.

## Non fa

- Non legge policy o IAM: prova solo le operazioni.
- Duplica la logica di `Aws/TestS3PermissionsAction` e `Aws/TestS3FileOperationsAction` con un'altra forma di output.

## Prove

- `TEST-BUCKET-PERMISSIONS-INV-1`: nessuno.
- `TEST-BUCKET-PERMISSIONS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-cloud-front-config-action.md`

---
title: "Contratto — TestCloudFrontConfigAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestCloudFrontConfigAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontConfigAction diagnostica configurazione CloudFront base url key pair"
---

# TestCloudFrontConfigAction

Mostra i valori CloudFront letti dalla config, senza verificarli. Codice: `app/Actions/Diagnostic/Aws/TestCloudFrontConfigAction.php:10-44`.

## Input

- Nessuno. Legge `filesystems.cloudfront.url` e `filesystems.cloudfront.key_pair_id`.

## Output

- `array`: `status` (`success` o `error`), `message`, `details` con `Base URL` e `Key Pair ID`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-CONFIG-INV-1 | Il percorso `success` è l'unico eseguito: nessun controllo sui valori, quindi risponde `success` anche con valori `null`. | — (non dimostrato) |
| TEST-CLOUD-FRONT-CONFIG-INV-2 | Il ramo `error` (`catch Exception`) è irraggiungibile: `config()` non lancia eccezioni. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno dichiarato. Il ramo di errore non è raggiungibile.

## Non fa

- Non verifica che le chiavi siano valorizzate: con la config attuale (`filesystems.cloudfront` non definito) risponde `success` con valori `null`.

## Prove

- `TEST-CLOUD-FRONT-CONFIG-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-CONFIG-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-cloud-front-connection-action.md`

---
title: "Contratto — TestCloudFrontConnectionAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\TestCloudFrontConnectionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontConnectionAction diagnostica connessione CloudFront URL firmato configurazione incompleta"
---

# TestCloudFrontConnectionAction

Controlla che la config CloudFront sia completa e genera un URL firmato di prova. Codice: `app/Actions/Diagnostic/S3/TestCloudFrontConnectionAction.php:11-83`.

## Input

- `string $testFile = 'test-file.txt'`: chiave usata per il URL di prova.

## Output

- Config incompleta: `status=error`, `Configuration = ❌ Incomplete`, `Missing` con i nomi dei valori assenti.
- Config completa e firma riuscita: `status=success`, `Sample URL` (primi 100 caratteri + `...`).
- Eccezione: `status=error` con `Error`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-CONNECTION-INV-1 | Senza `base_url`, `key_pair_id` o chiave privata non viene tentata nessuna firma. | — (non dimostrato) |
| TEST-CLOUD-FRONT-CONNECTION-INV-2 | Con config completa l'URL di prova è generato da `GetCloudFrontSignedUrlAction` con scadenza 5 minuti. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: la firma è locale, nessuna richiesta HTTP a CloudFront.

## Errori

- Eccezioni catturate e restituite come `status=error`.

## Non fa

- Non apre alcuna connessione a CloudFront: l'URL non viene richiesto.
- Limite noto: con `services.cloudfront` non definito in `config/` risponde sempre «❌ Incomplete».

## Prove

- `TEST-CLOUD-FRONT-CONNECTION-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-CONNECTION-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-cloud-front-signed-urls-action.md`

---
title: "Contratto — TestCloudFrontSignedUrlsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestCloudFrontSignedUrlsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontSignedUrlsAction diagnostica URL firmati CloudFront chiave privata configurazione"
---

# TestCloudFrontSignedUrlsAction

Controlla che siano presenti URL base, key pair e chiave privata CloudFront. Non firma alcun URL. Codice: `app/Actions/Diagnostic/Aws/TestCloudFrontSignedUrlsAction.php:10-53`.

## Input

- Nessuno. Legge `filesystems.cloudfront.{private_key,key_pair_id,url}`.

## Output

- `array`: `status`, `message`, `details`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-SIGNED-URLS-INV-1 | `success` solo se i tre valori sono truthy; altrimenti `error` con messaggio «Missing CloudFront configuration» (eccezione interna, catturata). | — (non dimostrato) |
| TEST-CLOUD-FRONT-SIGNED-URLS-INV-2 | La chiave privata non viene letta né validata: il dettaglio è la stringa fissa `Configured`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Eccezioni catturate e restituite come `status=error`.

## Non fa

- Nonostante il nome, non genera né verifica un URL firmato.
- Legge `filesystems.cloudfront`, che non è definito: il risultato è sempre `error` con la configurazione attuale. `services.cloudfront` (letta da `CloudFrontData`) non e' definito in `config/` (`grep -rIli cloudfront config Modules/*/config` senza risultati).

## Prove

- `TEST-CLOUD-FRONT-SIGNED-URLS-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-SIGNED-URLS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-connection-details-action.md`

---
title: "Contratto — TestConnectionDetailsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\TestConnectionDetailsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestConnectionDetailsAction diagnostica connessione S3 region bucket getBucketLocation mismatch"
---

# TestConnectionDetailsAction

Verifica il bucket con `headBucket`, legge la sua region con `getBucketLocation` e la confronta con la config. Codice: `app/Actions/Diagnostic/S3/TestConnectionDetailsAction.php:12-59`.

## Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

## Output

- Successo: `status=success`, `data` con `Bucket Accessible`, `Bucket Region`, `Config Region`, `Region Match` (✅ o ⚠️).
- `AwsException`: `status=error` con `Error Code`, `Message`, `Solution`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CONNECTION-DETAILS-INV-1 | Una `LocationConstraint` vuota è letta come `us-east-1`. | — (non dimostrato) |
| TEST-CONNECTION-DETAILS-INV-2 | Un mismatch di region non cambia lo `status`: resta `success` con l'avviso nel `Region Match`. | — (non dimostrato) |

## Effetti collaterali

- Due richieste di sola lettura (`headBucket`, `getBucketLocation`).

## Errori

- `AwsException` convertito in `status=error`.

## Non fa

- Non confronta le credenziali né le policy.

## Prove

- `TEST-CONNECTION-DETAILS-INV-1`: nessuno.
- `TEST-CONNECTION-DETAILS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-credentials-action.md`

---
title: "Contratto — TestCredentialsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\TestCredentialsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCredentialsAction diagnostica credenziali AWS STS account ARN valide"
---

# TestCredentialsAction

Verifica le credenziali con STS `GetCallerIdentity` e restituisce account e ARN. Codice: `app/Actions/Diagnostic/S3/TestCredentialsAction.php:11-49`.

## Input

- Nessuno. Usa `CreateFilesystemStsClientAction`.

## Output

- Successo: `status=success`, `data` con `Valid = ✅ Yes`, `Account ID`, `User ARN`.
- `AwsException`: `status=error`, `data` con `Valid = ❌ No`, `Error` (codice), `Message`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CREDENTIALS-INV-1 | Una risposta valida produce `success` con account e ARN. | — (non dimostrato) |
| TEST-CREDENTIALS-INV-2 | `AwsException` diventa `status=error`. | — (non dimostrato) |

## Effetti collaterali

- Una chiamata STS di sola lettura.

## Errori

- `AwsException` convertito in array di errore. Altre eccezioni si propagano.

## Non fa

- Non verifica le policy.
- Accede a `$result['Account']` e `$result['Arn']` senza fallback (a differenza di `Aws/TestIamCredentialsAction`): una risposta senza quelle chiavi produce un avviso PHP.

## Prove

- `TEST-CREDENTIALS-INV-1`: nessuno.
- `TEST-CREDENTIALS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-file-upload-download-action.md`

---
title: "Contratto — TestFileUploadDownloadAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\S3\TestFileUploadDownloadAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestFileUploadDownloadAction diagnostica upload download confronto contenuto S3 file temporaneo locale"
---

# TestFileUploadDownloadAction

Prova upload, download, confronto del contenuto, esistenza e dimensione di un file su S3. Codice: `app/Actions/Diagnostic/S3/TestFileUploadDownloadAction.php:14-88`.

## Input

- Nessuno. Il file è `test-file-<time()>.txt` con un contenuto fisso.

## Output

- Successo: `status=success`, `details` con `file_uploaded`, `file_downloaded`, `content_verified`, `file_exists_check`, `file_size`, `cleanup_completed`, `test_file`.
- Errore: `status=error` con `message` e `details` (per le eccezioni: classe, file e riga).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-FILE-UPLOAD-DOWNLOAD-INV-1 | Il successo richiede che il contenuto scaricato sia identico a quello caricato. | — (non dimostrato) |
| TEST-FILE-UPLOAD-DOWNLOAD-INV-2 | Se `put` restituisce falso l'Action risponde con errore senza leggere. | — (non dimostrato) |

## Effetti collaterali

- Scrive un file temporaneo locale in `sys_get_temp_dir()`.
- Su S3: `put`, `get`, `exists`, `size`, `delete` del file di prova.

## Errori

- Eccezioni catturate e restituite come `status=error`.

## Non fa

- `cleanup_completed` è sempre `true`: il risultato di `delete` su S3 non viene verificato.
- Il file locale non viene rimosso quando `put` fallisce o quando cade un'eccezione prima di `unlink`.

## Prove

- `TEST-FILE-UPLOAD-DOWNLOAD-INV-1`: nessuno.
- `TEST-FILE-UPLOAD-DOWNLOAD-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-iam-credentials-action.md`

---
title: "Contratto — TestIamCredentialsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestIamCredentialsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestIamCredentialsAction diagnostica credenziali IAM STS getCallerIdentity account ARN"
---

# TestIamCredentialsAction

Verifica le credenziali chiamando STS `GetCallerIdentity`. Codice: `app/Actions/Diagnostic/Aws/TestIamCredentialsAction.php:10-49`.

## Input

- Nessuno. Usa `CreateFilesystemStsClientAction`.

## Output

- Successo: `status=success`, `details` con `Account`, `ARN`, `User ID` (`Unknown` se assenti).
- `AwsException`: `status=error`, `message` = `IAM credentials error: <codice>`, `details` con `Error` e `Solution` fissa.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-IAM-CREDENTIALS-INV-1 | Una risposta STS valida produce `success` con i tre campi identità. | — (non dimostrato) |
| TEST-IAM-CREDENTIALS-INV-2 | `AwsException` non esce dall'Action: diventa `status=error`. | — (non dimostrato) |

## Effetti collaterali

- Una chiamata di rete STS `GetCallerIdentity` (sola lettura).

## Errori

- `AwsException` convertito in array di errore. Altre eccezioni si propagano.

## Non fa

- Non verifica le policy IAM (lo fa `TestIamPoliciesAction`, con S3).
- Duplica la chiamata STS di `Diagnostic/S3/TestCredentialsAction` con una forma di output diversa.

## Prove

- `TEST-IAM-CREDENTIALS-INV-1`: nessuno.
- `TEST-IAM-CREDENTIALS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-iam-policies-action.md`

---
title: "Contratto — TestIamPoliciesAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestIamPoliciesAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestIamPoliciesAction diagnostica policy IAM accesso S3 headBucket listObjects"
---

# TestIamPoliciesAction

Verifica indirettamente le policy IAM provando `headBucket` e `listObjectsV2` sul bucket. Codice: `app/Actions/Diagnostic/Aws/TestIamPoliciesAction.php:10-53`.

## Input

- Nessuno. Usa `CreateFilesystemS3ClientAction` (client e bucket).

## Output

- Successo: `status=success` con `S3 Access`, `List Objects`, `Bucket Access` sempre `OK`.
- `AwsException`: `status=error`, `message` = `IAM policies error: <codice>`, `Solution` fissa.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-IAM-POLICIES-INV-1 | Il successo richiede entrambe le chiamate (HEAD bucket e list con `MaxKeys=1`) senza eccezioni. | — (non dimostrato) |

## Effetti collaterali

- Due richieste di sola lettura ad AWS S3.

## Errori

- `AwsException` convertito in `status=error`.

## Non fa

- Non legge alcuna policy IAM: il nome è fuorviante, la verifica è solo operativa.
- I dettagli di successo sono costanti, non risultati di una verifica separata.

## Prove

- `TEST-IAM-POLICIES-INV-1`: nessuno.


---

## Fonte: `docs/contracts/test-s3-connection-action.md`

---
title: "Contratto — TestS3ConnectionAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3ConnectionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3ConnectionAction diagnostica connessione S3 headBucket bucket soluzione errore"
---

# TestS3ConnectionAction

Verifica la raggiungibilità del bucket con `headBucket`. Codice: `app/Actions/Diagnostic/Aws/TestS3ConnectionAction.php:10-51`.

## Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

## Output

- Successo: `status=success`, `message` fisso, `details` con `Bucket` e `Region` (dalla config).
- `AwsException`: `status=error`, `message` = solo il codice AWS (non il prefisso usato dalle altre diagnostiche), `details` con `Error` e `Solution` (da `GetAwsS3ErrorSolutionAction`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-CONNECTION-INV-1 | Il successo dipende solo da `headBucket` riuscito. | — (non dimostrato) |
| TEST-S3-CONNECTION-INV-2 | `AwsException` diventa `status=error`; il messaggio è il solo codice (o `UnknownError`). | — (non dimostrato) |

## Effetti collaterali

- Una richiesta HEAD di sola lettura.

## Errori

- `AwsException` convertito in array di errore.

## Non fa

- Non verifica permessi di lista o scrittura, né la region reale del bucket (lo fa `Diagnostic/S3/TestConnectionDetailsAction`).

## Prove

- `TEST-S3-CONNECTION-INV-1`: nessuno.
- `TEST-S3-CONNECTION-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-s3-file-operations-action.md`

---
title: "Contratto — TestS3FileOperationsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3FileOperationsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3FileOperationsAction diagnostica upload download delete oggetto test S3 bucket"
---

# TestS3FileOperationsAction

Prova su S3 un ciclo completo: scrittura di un file di test, lettura, cancellazione. Codice: `app/Actions/Diagnostic/Aws/TestS3FileOperationsAction.php:10-63`.

## Input

- Nessuno. Il nome del file è `test-file-<timestamp>.txt`, il contenuto una stringa fissa.

## Output

- Successo: `status=success` con `Upload`, `Download`, `Delete` sempre `OK` e il nome del file di test.
- `AwsException`: `status=error`, `message` = `S3 file operations error: <codice>`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-FILE-OPERATIONS-INV-1 | Il successo richiede `putObject`, `getObject` e `deleteObject` senza eccezioni. | — (non dimostrato) |
| TEST-S3-FILE-OPERATIONS-INV-2 | Il contenuto letto non viene confrontato con quello scritto. | — (non dimostrato) |

## Effetti collaterali

- Scrive, legge ed elimina un oggetto nel bucket configurato. Nessun `try/finally`: se `getObject` o `deleteObject` falliscono dopo la scrittura, l'oggetto di test resta nel bucket.

## Errori

- `AwsException` convertito in array di errore.

## Non fa

- Non pulisce il file residuo in caso di errore parziale.
- Non valida il contenuto letto.

## Prove

- `TEST-S3-FILE-OPERATIONS-INV-1`: nessuno.
- `TEST-S3-FILE-OPERATIONS-INV-2`: nessuno.


---

## Fonte: `docs/contracts/test-s3-permissions-action.md`

---
title: "Contratto — TestS3PermissionsAction"
type: contract
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3PermissionsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3PermissionsAction diagnostica permessi S3 listObjectsV2 bucket soluzione"
---

# TestS3PermissionsAction

Verifica il permesso di listare il bucket con `listObjectsV2` (`MaxKeys=1`). Codice: `app/Actions/Diagnostic/Aws/TestS3PermissionsAction.php:10-51`.

## Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

## Output

- Successo: `status=success`, `details` con `ListObjects=OK` e `Bucket`.
- `AwsException`: `status=error`, `message` = `S3 permissions error: <codice>`, `Solution` da `GetAwsS3ErrorSolutionAction`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-PERMISSIONS-INV-1 | Il successo dipende solo da `listObjectsV2` riuscito. | — (non dimostrato) |

## Effetti collaterali

- Una richiesta di sola lettura.

## Errori

- `AwsException` convertito in array di errore.

## Non fa

- Non prova scrittura né cancellazione (lo fa `TestS3FileOperationsAction`).
- Duplica la logica di `Diagnostic/S3/TestBucketPermissionsAction` con un'altra forma di output.

## Prove

- `TEST-S3-PERMISSIONS-INV-1`: nessuno.


---

## Fonte: `docs/contracts/update-model-subtitle-field-action.md`

---
title: "Contratto — UpdateModelSubtitleFieldAction"
type: contract
action: "Modules\Media\Actions\Subtitle\UpdateModelSubtitleFieldAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "UpdateModelSubtitleFieldAction salva testo sottotitoli su campo modello update fillable"
---

# UpdateModelSubtitleFieldAction

Estrae il testo di un sottotitolo e lo salva in un campo del modello. Codice: `app/Actions/Subtitle/UpdateModelSubtitleFieldAction.php:10-29`.

## Input

- `Model $model`: il modello da aggiornare.
- `string $filePath`: file XML di sottotitoli.
- `string $fieldName = 'txt'`: campo di destinazione.

## Output

- `Model`: lo stesso modello dopo `update()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPDATE-MODEL-SUBTITLE-FIELD-INV-1 | Il valore salvato è quello restituito da `ExtractSubtitlePlainTextAction`. | `UPDATE-MODEL-SUBTITLE-FIELD-INV-1` |

## Effetti collaterali

- Un `UPDATE` sul modello tramite `update()` (eventi Eloquent inclusi).

## Errori

- Le eccezioni di `ExtractSubtitlePlainTextAction` si propagano.

## Non fa

- Se `$fieldName` non è `$fillable` il valore è scartato in silenzio, oppure lancia se `preventSilentlyDiscardingAttributes` è attivo (dipende dal modello, non verificato qui).
- Non controlla `$fieldName`.

## Prove

- `UPDATE-MODEL-SUBTITLE-FIELD-INV-1`: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` («the plain text is stored on the requested model field»).


---

## Fonte: `docs/contracts/upload-file-action.md`

---
title: "Contratto — UploadFileAction"
type: contract
action: "Modules\Media\Actions\S3\UploadFileAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "UploadFileAction S3 upload file locale ObjectUploader ACL private content type multipart"
---

# UploadFileAction

Carica un file locale su S3 con `ObjectUploader` (multipart automatico per i file grandi). Codice: `app/Actions/S3/UploadFileAction.php:16-118`.

## Input

- `string $localFilePath`: file locale leggibile.
- `string $destinationFilePath`: chiave S3 di destinazione.
- `array<string, mixed> $options`: opzioni AWS, unite a un default (`ACL=private`, `ContentType` da `mime_content_type` o `application/octet-stream`); i valori passati vincono.

## Output

- Successo: `['success' => true, 'objectUrl', 'etag', 'key', 'bucket']`.
- Errore: `['success' => false, 'error' => messaggio]` (con `errorTrace` per le eccezioni in upload).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPLOAD-FILE-INV-1 | Un file inesistente o non leggibile non produce eccezione: restituisce `success=false` e registra un errore; nessuna richiesta a S3. | — (non dimostrato) |
| UPLOAD-FILE-INV-2 | L'ACL inviata è `private` salvo override esplicito in `$options`. | — (non dimostrato) |
| UPLOAD-FILE-INV-3 | Il file sorgente è chiuso sia in successo sia in eccezione. | — (non dimostrato) |

## Effetti collaterali

- Scrittura su S3 (oggetto con ACL `private` di default). Log `info` a inizio e fine, `error` in caso di errore.
- Nessuna cancellazione del file locale.

## Errori

- Eccezioni dell'upload o di `Safe` convertite in `success=false` con `errorTrace` (stack trace restituito al chiamante).

## Non fa

- Non verifica il checksum dopo il caricamento.
- Restituisce lo stack trace al chiamante: se il valore raggiunge l'interfaccia, espone dettagli interni (dubbio sull'uso reale, non verificato).

## Prove

- `UPLOAD-FILE-INV-1`: stessa situazione di `DELETE-FILE-INV-1`: nessun test che prova la regola.
- `UPLOAD-FILE-INV-2`: nessuno.
- `UPLOAD-FILE-INV-3`: nessuno.

# manuals-extended-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/manuals/manuale-utente.md`

---
title: "Manuale utente — Media"
type: user-manual
status: active
screenshot: assets/front-office-home.png
---

> Screenshot del front office condiviso, acquisito il 23 novembre 2026. È una superficie comune a più moduli: il manuale non attribuisce al modulo una UI propria se non documentata dalle fonti.

![Screenshot reale del front office](../manuals/assets/front-office-home.png)

# Modulo Media

## Scopo

Media gestisce upload, allegati, storage, conversioni di immagini e video,
metadati e distribuzione tramite storage/CDN. È un modulo infrastrutturale:
le applicazioni ospitanti lo usano attraverso Actions, modelli e componenti
Filament.

## Matrice attori

| Attore | Accesso o responsabilità verificata |
|---|---|
| Ospite | N/A per la gestione del modulo. Lo streaming richiede controllo di autenticazione quando il media è noto. |
| Utente autenticato | Può operare sui media solo tramite le abilità/permessi assegnati (`media.*`, `media_convert.*`, `temporary_upload.*`) e i form del modulo ospitante. |
| Gruppo/ruolo | `media::admin` supera le policy del modulo; gli altri accessi passano dalle abilità specifiche. |
| Admin | N/A come ruolo generico separato: il codice espone `media::admin`. |
| Super-admin | Bypass delle policy Media e accesso alla pagina impostazioni. |
| Operatore | N/A. |

## Flussi reali

1. Un form ospitante usa `GetAttachmentsSchemaAction`/`AddAttachmentAction` per
   validare e allegare file.
2. Gli upload temporanei vengono associati alla sessione e poi salvati dal
   record tramite `SaveAttachmentsAction`.
3. Media e conversioni sono gestiti dalle Resource Filament del modulo.
4. Le conversioni video usano le Actions dedicate; le integrazioni S3 e
   CloudFront espongono Actions diagnostiche e di storage.
5. Il super-admin modifica dimensione massima e MIME type dalla `SettingPage`.

## Prerequisiti

- Moduli User, Xot e Tenant caricati.
- Configurazione del filesystem/storage e, se usati, S3, FFmpeg o CDN.
- Autenticazione e permessi Spatie per le operazioni non coperte dal ruolo
  `media::admin`.
- Un modello ospitante che integri il contratto/trait media richiesto.

## Limiti

- Le route `web.php` e `api.php` del modulo sono vuote: non esiste un portale
  pubblico Media autonomo.
- Il modulo non definisce un ruolo operativo dedicato.
- Le pagine diagnostiche storage espongono operazioni sensibili e vanno trattate
  come area amministrativa.

## Link a codice/docs

- Architettura
- [Policy base](../../app/Models/Policies/MediaBasePolicy.php)
- [Policy media](../../app/Models/Policies/MediaPolicy.php)
- [Schema allegati](../../app/Actions/GetAttachmentsSchemaAction.php)
- [Salvataggio allegati](../../app/Actions/SaveAttachmentsAction.php)
- [Impostazioni](../../app/Filament/Pages/SettingPage.php)



---

## Fonte: `docs/manuals/user-manual.md`

---
title: "Manuale utente Media"
type: user-manual
status: active
module: Media
updated: 2026-11-30
---

# Manuale utente Media

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuals-extended-01.md) e nel manuale actor-oriented.
Media gestisce upload, conversioni e allegati collegati a un record owner.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuna gestione; lo streaming di un media noto richiede autenticazione. |
| Utente autenticato/gruppo | Carica o consulta allegati solo nel form ospitante e con i permessi `media.*`, `media_convert.*`, `temporary_upload.*`. |
| `media::admin` | Supera le policy Media. |
| Super-admin | Supera le policy e imposta dimensione massima e MIME type. |

Verificare sempre ownership, MIME, dimensione e visibilità.

## Evidenza visuale

![Front office condiviso; Media non ha un portale pubblico autonomo](../manuals/assets/front-office-home.png)

Front office condiviso; Media non ha un portale pubblico autonomo.

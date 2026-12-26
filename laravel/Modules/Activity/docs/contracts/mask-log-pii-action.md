---
title: "Contratto — MaskLogPiiAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-12-16
updated: 2026-12-16
action: "Modules\\Activity\\Actions\\Log\\MaskLogPiiAction"
tags: [contract, action, log-viewer, pii, privacy]
qmd: "contract MaskLogPiiAction activity log viewer mascheramento PII fail-closed email telefoni token issue 49"
related:
  - build-log-viewer-state-action.md
  - download-log-file-action.md
  - ../../app/Actions/Log/MaskLogPiiAction.php
  - ../../tests/Unit/Actions/Log/MaskLogPiiActionTest.php
---

# MaskLogPiiAction

Maschera dati personali e segreti nel testo dei log prima che esca dal server
(pagina LogViewer e download), issue laraxot/module_quaeris_fila5#49.

## Configurazione fail-closed

- `activity.log_viewer.mask_pii`, env `ACTIVITY_LOG_MASK_PII`, difetto attivo.
- Solo un falso esplicito disattiva: `false`, `0`, `'false'`, `'0'`, `'no'`, `'off'`.
- Refuso, chiave assente, `null`, tipo inatteso: resta mascherato.
- Se una regex fallisce, l'intero testo diventa `[masked]`: mai il grezzo.

## Cosa maschera

Valori di `password`/`secret`/`token`/`api_key`/`authorization` (incluso
`Bearer`), email, IBAN, codice fiscale, carte a 4 gruppi, telefoni
internazionali e italiani (con e senza separatori), IPv4.

Terzo giro (QA avversaria, test negativi prima del fix): la primitiva vive
in `Modules\Xot\Actions\Log\MaskLogPiiAction` e Activity la estende,
perche' anche `Xot\LogResource` mostra contenuto di log e col grezzo era la
scorciatoia che vanificava il mascheramento. Coperti anche: chiavi composte
(`access_token`, `client_secret`, `x-api-key`, camelCase, `session_id`,
cookie di sessione), `Authorization: Basic` e Digest, segreti tra
virgolette con spazi, credenziali in URL, email URL-encoded, IBAN
minuscolo, carte continue e Amex, IPv6, JWT, chiavi con prefisso noto
(AWS/GitHub/Slack/Stripe/Google), blocchi PEM, telefoni continui con
prefisso e fissi senza separatori. Ripiego config per host senza Activity:
`xot.log_viewer.mask_pii`.

## Limiti dichiarati

Filtro su pattern, non anonimizzazione: nomi propri, indirizzi postali e
formati esotici possono restare. L'accesso resta limitato
(`AuthorizeLogAccessAction`). Rovescio fail-closed: un id di 10 cifre che
inizia per 3 e' mascherato come cellulare. Timestamp, livelli e stack trace
restano leggibili (test dedicato).

## Segregazione

Il mascheramento avviene prima di ricerca e filtro in
`BuildLogViewerStateAction` (niente oracolo sulla presenza di un valore
grezzo), vale per il download completo (`DownloadLogFileAction`, streaming
riga per riga, nome file scaricato mascherato, riga oltre 256 KiB come
segnaposto) e per la coda mostrata da `Xot\LogResource`
(`LogMutators::getFileContent()`). Lo stato della pagina non porta il
contenuto grezzo della coda, solo i metadati. Nessuna via restituisce il
grezzo con la configurazione di difetto.

Residuo dichiarato: i nomi dei file nell'albero della pagina restano nel
payload Livewire (servono a selezionare il file); mascherare solo il testo
visibile non li toglierebbe dalla sorgente HTML. Servirebbero id opachi:
decisione separata.

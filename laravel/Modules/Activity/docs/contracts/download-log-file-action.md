---
title: "Contratto — DownloadLogFileAction"
type: contract
module: Activity
owner: Activity
status: accepted
created: 2026-11-24
updated: 2026-12-16
action: "Modules\Activity\Actions\Log\DownloadLogFileAction"
tags: [contract, action, log-viewer, download, filesystem]
qmd: "contract DownloadLogFileAction activity log download file BinaryFileResponse streaming storage logs folio /api/log-download"
related:
  - ../adr/0003-log-viewer-single-path-resolver.md
  - get-log-file-path-action.md
  - authorize-log-access-action.md
  - ../../app/Actions/Log/DownloadLogFileAction.php
  - ../../app/Filament/Pages/LogViewer.php
  - ../../resources/views/pages/api/log-download.blade.php
  - ../../tests/Unit/Actions/Log/DownloadLogFileActionTest.php
  - ../../tests/Feature/Filament/LogViewerPageTest.php
  - ../../tests/Feature/Filament/LogDownloadPageTest.php
---

# DownloadLogFileAction

Risposta HTTP del file di log intero. La chiama solo la pagina Folio [log-download.blade.php](../../resources/views/pages/api/log-download.blade.php): `GET /api/log-download?file=` con `file` percorso relativo a `storage/logs`. Il bottone download di [LogViewer](../../app/Filament/Pages/LogViewer.php) è il link a quella GET (`file` = percorso tenuto dalla pagina) e resta disabilitato se il percorso è vuoto. Il percorso passa da `GetLogFilePathAction`.

Il mount è quello già usato dalle pagine `pages/api` dei moduli: Cms `FolioVoltServiceProvider` monta la cartella su `/api` con il middleware `web`. `ActivityServiceProvider` non chiama `Folio::path`.

Test: `cd laravel && vendor/bin/pest Modules/Activity/tests/Unit/Actions/Log/DownloadLogFileActionTest.php Modules/Activity/tests/Feature/Filament/LogViewerPageTest.php Modules/Activity/tests/Feature/Filament/LogDownloadPageTest.php`.

## Input

- `string $file`: percorso relativo alla cartella dei log (`storage/logs`), come lo tiene la pagina.

## Output

- Nome file = percorso relativo con `/` sostituito da `_` (`reports/252/daily.log` diventa `reports_252_daily.log`), `Content-Type: text/plain; charset=UTF-8`.
- Con mascheramento PII attivo (difetto fail-closed, `activity.log_viewer.mask_pii`, vedi [mask-log-pii-action.md](mask-log-pii-action.md)): `StreamedResponse` con contenuto mascherato riga per riga, mai il file grezzo.
- Solo con mascheramento esplicitamente disattivato: `BinaryFileResponse` grezza.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ACTIVITY-LOGDOWNLOAD-INV-1 | Di difetto il download e' mascherato PII in streaming (`StreamedResponse`, riga per riga), `text/plain`, nome senza barre; il grezzo `BinaryFileResponse` esce solo con mascheramento esplicitamente disattivato. | ACTIVITY-LOGDOWNLOAD-INV-1 |
| ACTIVITY-LOGDOWNLOAD-INV-2 | Il percorso passa da `GetLogFilePathAction`: file fuori dalla cartella dei log, inesistenti, non `.log`, vuoti o assoluti sono rifiutati con `InvalidLogFileException`. | ACTIVITY-LOGDOWNLOAD-INV-2 |

## Effetti collaterali

- Nessuna scrittura. Il file viene letto quando la risposta e' inviata, non in questa Action.

## Errori

- `InvalidLogFileException`, propagata da `GetLogFilePathAction` e non catturata: la pagina Folio risponde 404.

## Non fa

- Non verifica l'autorizzazione: la verifica la pagina Folio con [AuthorizeLogAccessAction](authorize-log-access-action.md) (403). `LogViewer::canAccess()` usa la stessa Action per mostrare la pagina.
- Non passa da Livewire `SupportFileDownloads`: quel tratto fa `sendContent` e `base64_encode` dell'intero file. Il bottone della pagina è un URL, e il file esce da questa Action come `BinaryFileResponse` sulla GET Folio.
- Non comprime e non taglia il file: il download e' sempre il file intero (la pagina ne mostra solo la coda), mascherato salvo disattivazione esplicita.
- Se il file sparisce tra la risoluzione e l'invio vale il comportamento di Symfony (non verificato).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Log/DownloadLogFileAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


Terzo giro (#49): anche il nome del file scaricato e' mascherato (un percorso
con email o token non finisce nell'header `Content-Disposition`), i blocchi
PEM sono mascherati a stato riga per riga e una riga oltre 256 KiB esce come
`[masked-long-line]` scartando il resto fino al newline: memoria limitata e
mai grezzo, anche con una singola riga enorme.

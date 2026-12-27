# domain-20

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/topics/bottlenecks.md`

---
title: "Topic bottlenecks"
type: digest
status: active
qmd: "digest ceiling 100 bottlenecks"
---

# Topic bottlenecks

Sintesi automatica di 4 documenti (chiave `bottlenecks`).

## Colli di Bottiglia e Soluzioni - Modulo Media

_Fonte: `bmad/bottlenecks.md`_

# Colli di Bottiglia e Soluzioni - Modulo Media

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Media e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Elaborazione Sincrona delle Immagini

### Problema
Il modulo Media elabora le immagini in modo sincrono durante l'upload, causando tempi di attesa lunghi per gli utenti e possibili timeout per immagini di grandi dimensioni.

### Impatto
- Tempi di attesa elevati durante l'upload di immagini
- Timeout per immagini di grandi dimensioni
- Utilizzo eccessivo di CPU durante l'elaborazione
- Esperienze utente degradate durante upload multipli

### Soluzione Passo-Passo

1. **Implementare Elaborazione Asincrona con Code**

```php
// In Modules\Media\Jobs\ProcessImage.php
namespace Modules\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Media\Models\Media;

## Colli di Bottiglia e Soluzioni - Modulo Media

_Fonte: `bottlenecks.md`_

# Colli di Bottiglia e Soluzioni - Modulo Media

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Media e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Elaborazione Sincrona delle Immagini

### Problema
Il modulo Media elabora le immagini in modo sincrono durante l'upload, causando tempi di attesa lunghi per gli utenti e possibili timeout per immagini di grandi dimensioni.

### Impatto
- Tempi di attesa elevati durante l'upload di immagini
- Timeout per immagini di grandi dimensioni
- Utilizzo eccessivo di CPU durante l'elaborazione
- Esperienze utente degradate durante upload multipli

### Soluzione Passo-Passo

1. **Implementare Elaborazione Asincrona con Code**

```php
// In Modules\Media\Jobs\ProcessImage.php
namespace Modules\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Media\Models\Media;

## Media Module Performance Bottlenecks

_Fonte: `performance/bottlenecks.md`_

# Media Module Performance Bottlenecks

## File Upload and Processing

### 1. File Upload Management
File: `app/Services/FileUploadService.php`

**Bottlenecks:**
- Upload sincrono di file grandi
- Processamento immagini bloccante
- Memoria eccessiva durante upload multipli

**Soluzioni:**
```php
// 1. Upload asincrono
class ProcessMediaJob implements ShouldQueue {
    public function handle() {
        return Bus::chain([
            new ValidateMediaJob($this->file),
            new ProcessMediaJob($this->file),
            new OptimizeMediaJob($this->file),
        ])->dispatch();
    }
}

// 2. Chunked upload
public function handleChunkedUpload($file) {
    return $file->chunks(1024 * 1024)
        ->each(fn($chunk) =>
            $this->processChunk($chunk)

## Colli di Bottiglia e Soluzioni - Modulo Media

_Fonte: `wiki/bottlenecks.md`_

# Colli di Bottiglia e Soluzioni - Modulo Media

## Panoramica
Questo documento identifica i principali colli di bottiglia nel modulo Media e fornisce soluzioni dettagliate passo per passo per risolverli.

## 1. Elaborazione Sincrona delle Immagini

### Problema
Il modulo Media elabora le immagini in modo sincrono durante l'upload, causando tempi di attesa lunghi per gli utenti e possibili timeout per immagini di grandi dimensioni.

### Impatto
- Tempi di attesa elevati durante l'upload di immagini
- Timeout per immagini di grandi dimensioni
- Utilizzo eccessivo di CPU durante l'elaborazione
- Esperienze utente degradate durante upload multipli

### Soluzione Passo-Passo

1. **Implementare Elaborazione Asincrona con Code**

```php
// In Modules\Media\Jobs\ProcessImage.php
namespace Modules\Media\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Media\Models\Media;


---

## Fonte: `docs/wiki/topics/conflict-resolution.md`

---
title: "Topic conflict-resolution"
type: digest
status: active
qmd: "digest ceiling 100 conflict-resolution"
---

# Topic conflict-resolution

Sintesi automatica di 10 documenti (chiave `conflict-resolution`).

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

_Fonte: `conflict-resolution-convertvideobymediaconvertaction-2.md`_

# Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/Media/app/Actions/Video/ConvertVideoByMediaConvertAction.php`
**Linee**: 49-53
**Tipo**: Conflitto di annotazione PHPStan

## Descrizione del Conflitto
Il conflitto riguarda l'annotazione PHPStan per sopprimere un warning relativo al metodo FFMpeg:

### Versione HEAD
```php
// @phpstan-ignore method.notFound
FFMpeg::fromDisk($data->disk)
```

### Versione Branch
```php
// @phpstan-ignore-next-line
FFMpeg::fromDisk($data->disk)
```

## Analisi delle Differenze
- **HEAD**: Usa `@phpstan-ignore method.notFound` (annotazione specifica per il tipo di errore)
- **Branch**: Usa `@phpstan-ignore-next-line` (annotazione generica per tutta la linea)

## Strategia di Risoluzione: Mantenere Versione HEAD

### Motivazione
1. **Precisione dell'annotazione**: `method.notFound` è più specifico e preciso del generico `next-line`

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

_Fonte: `conflict-resolution-convertvideobymediaconvertaction-risoluzione-conflitti-php.md`_

# Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

## Contesto del Conflitto
**File**: `Modules/Media/app/Actions/Video/ConvertVideoByMediaConvertAction.php`
**Linee**: 49-53
**Tipo**: Conflitto di annotazione PHPStan

## Descrizione del Conflitto
Il conflitto riguarda l'annotazione PHPStan per sopprimere un warning relativo al metodo FFMpeg:

### Versione HEAD
```php
// @phpstan-ignore method.notFound
FFMpeg::fromDisk($data->disk)
```

### Versione Branch
```php
// @phpstan-ignore-next-line
FFMpeg::fromDisk($data->disk)
```

## Analisi delle Differenze
- **HEAD**: Usa `@phpstan-ignore method.notFound` (annotazione specifica per il tipo di errore)
- **Branch**: Usa `@phpstan-ignore-next-line` (annotazione generica per tutta la linea)

## Strategia di Risoluzione: Mantenere Versione HEAD

### Motivazione
1. **Precisione dell'annotazione**: `method.notFound` è più specifico e preciso del generico `next-line`

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

_Fonte: `conflict-resolution-convertvideobymediaconvertaction.md`_

# Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

## Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/Media/app/Actions/Video/ConvertVideoByMediaConvertAction.php`
**Linee**: 49-53
**Tipo**: Conflitto di annotazione PHPStan

## Descrizione del Conflitto
Il conflitto riguarda l'annotazione PHPStan per sopprimere un warning relativo al metodo FFMpeg:

### Versione HEAD
```php
// @phpstan-ignore method.notFound
FFMpeg::fromDisk($data->disk)
```

### Versione Branch
```php
// @phpstan-ignore-next-line
FFMpeg::fromDisk($data->disk)
```

## Analisi delle Differenze
- **HEAD**: Usa `@phpstan-ignore method.notFound` (annotazione specifica per il tipo di errore)
- **Branch**: Usa `@phpstan-ignore-next-line` (annotazione generica per tutta la linea)

## Strategia di Risoluzione: Mantenere Versione HEAD

### Motivazione
1. **Precisione dell'annotazione**: `method.notFound` è più specifico e preciso del generico `next-line`

## Risoluzione Conflitti per l'Integrazione FFmpeg nel Modulo Media

_Fonte: `conflict-resolution-ffmpeg.md`_

# Risoluzione Conflitti per l'Integrazione FFmpeg nel Modulo Media

## Panoramica

Questo documento descrive la risoluzione dei conflitti nei file relativi all'integrazione di FFmpeg nel modulo Media. I file principali interessati dai conflitti sono:

1. `laravel/Modules/Media/app/Actions/Image/Merge.php`
2. `laravel/Modules/Media/app/Actions/Video/ConvertVideoAction.php`

## Conflitti Risolti

### 1. File `Merge.php`

#### Problemi Identificati
- Duplicazione delle importazioni
- Spazi bianchi e righe vuote eccessive
- Struttura inconsistente del metodo `execute()`

#### Soluzione Implementata
- Rimossi duplicati di importazione
- Eliminati spazi e linee vuote eccessive
- Mantenuta una struttura coerente con il pattern utilizzato in altre azioni
- Conservata la logica di funzionamento del metodo che unisce più immagini in un'unica immagine

### 2. File `ConvertVideoAction.php`

#### Problemi Identificati
- Importazioni disordinate e duplicate
- Incoerenza nella chiamata al metodo finale (`url()` vs `path()`)
- Spaziatura inconsistente

## Risoluzione Conflitto IconMediaColumn.php

_Fonte: `conflict-resolution-iconmediacolumn-2.md`_

# Risoluzione Conflitto IconMediaColumn.php

## Problema Identificato

Il file `Modules/Media/app/Filament/Tables/Columns/IconMediaColumn.php` presenta conflitti Git relativi a:

1. **Linea 34-40**: Parametri del metodo action() - con/senza Request parameter
2. **Linea 46-50**: Metodo di risposta - toInlineResponse() vs toResponse()

## Analisi del Conflitto

### Conflitto 1 (Linea 34-40) - Parametri Action Method

```php
                ->action(function ($record,\Illuminate\Http\Request $request) use ($attachment) {
                    // @phpstan-ignore method.nonObject
```

**Problema**: Differenza nei parametri della closure - con/senza Request parameter

### Conflitto 2 (Linea 46-50) - Metodo di Risposta

```php
                    return $media->toInlineResponse($request);
                    //return $media->toResponse($request);
```

**Problema**: Differenza nel metodo di risposta utilizzato per servire il media

## Soluzione Implementata ✅

## Risoluzione Conflitto IconMediaColumn.php

_Fonte: `conflict-resolution-iconmediacolumn-risoluzione-conflitto-php.md`_

# Risoluzione Conflitto IconMediaColumn.php

## Problema Identificato

Il file `Modules/Media/app/Filament/Tables/Columns/IconMediaColumn.php` presenta conflitti Git relativi a:

1. **Linea 34-40**: Parametri del metodo action() - con/senza Request parameter
2. **Linea 46-50**: Metodo di risposta - toInlineResponse() vs toResponse()

## Analisi del Conflitto

### Conflitto 1 (Linea 34-40) - Parametri Action Method

```php
                ->action(function ($record,\Illuminate\Http\Request $request) use ($attachment) {
                    // @phpstan-ignore method.nonObject
```

**Problema**: Differenza nei parametri della closure - con/senza Request parameter

### Conflitto 2 (Linea 46-50) - Metodo di Risposta

```php
                    return $media->toInlineResponse($request);
                    //return $media->toResponse($request);
```

**Problema**: Differenza nel metodo di risposta utilizzato per servire il media

## Soluzione Implementata ✅

## Risoluzione Conflitto IconMediaColumn.php

_Fonte: `conflict-resolution-iconmediacolumn.md`_

# Risoluzione Conflitto IconMediaColumn.php

## Problema Identificato

Il file `Modules/Media/app/Filament/Tables/Columns/IconMediaColumn.php` presenta conflitti Git relativi a:

1. **Linea 34-40**: Parametri del metodo action() - con/senza Request parameter
2. **Linea 46-50**: Metodo di risposta - toInlineResponse() vs toResponse()

## Analisi del Conflitto

### Conflitto 1 (Linea 34-40) - Parametri Action Method

```php
                ->action(function ($record,\Illuminate\Http\Request $request) use ($attachment) {
                    // @phpstan-ignore method.nonObject
```

**Problema**: Differenza nei parametri della closure - con/senza Request parameter

### Conflitto 2 (Linea 46-50) - Metodo di Risposta

```php
                    return $media->toInlineResponse($request);
                    //return $media->toResponse($request);
```

**Problema**: Differenza nel metodo di risposta utilizzato per servire il media

## Soluzione Implementata ✅

## Risoluzione Conflitti Git - SubtitleService.php

_Fonte: `conflict-resolution-subtitleservice.md`_

# Risoluzione Conflitti Git - SubtitleService.php

## Intento
- Garantire che il metodo `upateModel()` aggiorni il modello in modo atomico assegnando l'istanza aggiornata correttamente.

## Cosa

- Rimozione dei marker di conflitto .

- Eliminazione delle righe duplicate e delle linee vuote ridondanti.
- Mantenimento dell'utilizzo di `tap($this->model)->update($up)` per garantire coerenza e robustezza.

## Collegamenti
- [Linee Guida Generali per la Risoluzione dei Conflitti Git](../../../../../docs/risoluzione_conflitti_git.md)
- [Documentazione Conflitti Git nei Moduli](../../../../../docs/conflitti_git_moduli.md)

## Risoluzione Conflitto in VideoEntry

_Fonte: `conflict-resolution-video-entry.md`_

# Risoluzione Conflitto in VideoEntry

## Panoramica

Questo documento descrive la risoluzione del conflitto git nel file `app/Filament/Infolists/VideoEntry.php` del modulo Media.

## Dettagli del Conflitto

Il componente VideoEntry è utilizzato nelle infolists di Filament per visualizzare i video nei pannelli di amministrazione. I principali conflitti riguardavano:

1. **Spaziatura nei metodi** - Alcune versioni aggiungevano righe vuote extra dopo i metodi fluent.
2. **Implementazione di getHeight()** - Diverse implementazioni dei metodi getter con differenze nella gestione dei tipi.
3. **Documentazione PHPDoc** - Variazioni nella completezza della documentazione.

## Analisi delle Versioni

Erano presenti tre versioni principali in conflitto identificate dai marker git:

```php
// Versione 1 con implementazione robusta
// Versione 2 con implementazione semplificata
// Versione 3 con leggere differenze
```

## Soluzione Adottata

La soluzione ha adottato l'implementazione più robusta e sicura, quella con controlli completi sui tipi di dati e gestione degli errori, combinata con la documentazione PHPDoc dettagliata.

### Esempio della soluzione implementata

## Conflict Resolution — Module Media

_Fonte: `conflict-resolution.md`_

# Conflict Resolution — Module Media

## Summary
- **Files resolved**: 9
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- app/Actions/SaveAttachmentsAction.php
- app/Filament/Clusters/Test/Pages/S3Test.php

## Documentation Files
- readme.md
- docs/dry-kiss-analysis.md
- docs/module-analysis.md
- docs/nestedset-migration-best-practices.md
- docs/quality-analysis.md
- docs/testing.md

## Config Files
- composer.json

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

## Marcatori di conflitto nel codice dopo il sync del 24/11/2026

`merge_remote_repo_2.sh` ha committato marcatori in tre Action del modulo. Storia: `stories/0058-media-sync-marker-repair.story.md`.

| File | A cosa serve | Risoluzione |


---

## Fonte: `docs/wiki/topics/convert-video.md`

---
title: "Topic convert-video"
type: digest
status: active
qmd: "digest ceiling 100 convert-video"
---

# Topic convert-video

Sintesi automatica di 5 documenti (chiave `convert-video`).

## ConvertVideoAction

_Fonte: `contracts/convert-video-action.md`_

# ConvertVideoAction

Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Codice: `app/Actions/Video/ConvertVideoAction.php:17-42`.

## Input

- `string $disk_mp4`: disco di lettura e scrittura.
- `string $file_mp4`: video sorgente.
- `string $file_new`: percorso di destinazione sul disco.

## Output

- `string`: URL del file (`FilesystemAdapter::url()`).

## Invarianti

- **CONVERT-VIDEO-INV-1** — Il formato è `X264` con bitrate fisso di 1000 kbps.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:66-74` (solo classe e metodo).
- **CONVERT-VIDEO-INV-2** — L'URL restituito appartiene allo stesso disco di scrittura.
  Test: nessuno.

## Effetti collaterali

- Esegue FFmpeg in modo sincrono e scrive `$file_new` sul disco.

## Errori

- Le eccezioni di FFmpeg si propagano. `GetMediaExporterAction` lancia `RuntimeException` se la catena non restituisce un exporter.

## ConvertVideoByConvertDataAction

_Fonte: `contracts/convert-video-by-convert-data-action.md`_

# ConvertVideoByConvertDataAction

Converte un video secondo un `ConvertData` (formato e nome di uscita) e restituisce il percorso del file prodotto. Codice: `app/Actions/Video/ConvertVideoByConvertDataAction.php:19-52`.

## Input

- `ConvertData $data`: fornisce `exists()`, `getFFMpegFormat()`, `getConvertedFilename()`, `disk`, `file`.

## Output

- `string`: il nome del file convertito (percorso, non URL).

## Invarianti

- **CONVERT-VIDEO-BY-CONVERT-DATA-INV-1** — Sorgente inesistente → `Exception('Il file non esiste')` prima di ogni elaborazione.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:86-92` (solo struttura).
- **CONVERT-VIDEO-BY-CONVERT-DATA-INV-2** — Nome di uscita vuoto → `Exception`.
  Test: nessuno.

## Effetti collaterali

- Esegue FFmpeg in modo sincrono con preset `ultrafast` e scrive l'output sul disco. Nessun aggiornamento del database.

## Errori

- `Exception` generiche per sorgente mancante o nome di uscita vuoto. Le eccezioni di FFmpeg si propagano.

## Non fa

## ConvertVideoByMediaConvertAction

_Fonte: `contracts/convert-video-by-media-convert-action.md`_

# ConvertVideoByMediaConvertAction

Converte un video secondo `ConvertData` e aggiorna il record `MediaConvert` con il progresso, fino allo stato `completed`. Codice: `app/Actions/Video/ConvertVideoByMediaConvertAction.php:21-64`.

## Input

- `ConvertData $data`: come in `ConvertVideoByConvertDataAction`.
- `MediaConvert $record`: il record da aggiornare; `converted_file` è il percorso di uscita.

## Output

- `string`: `converted_file` del record.

## Invarianti

- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1** — Ad ogni avanzamento di FFmpeg il record riceve `percentage`, `remaining`, `rate`.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:104-110` (solo struttura).
- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2** — Lo stato `completed` è scritto solo dopo un `save()` riuscito.
  Test: nessuno.
- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3** — Sorgente inesistente o `converted_file` vuoto → `Exception`.
  Test: nessuno.

## Effetti collaterali

- Un `UPDATE` sul record per ogni tick di progresso, più un `UPDATE` finale di `status`.
- FFmpeg eseguito in modo sincrono, file scritto sul disco.

## Errori

## ConvertVideoByMediaConvertAction

_Fonte: `wiki/actions/convert-video-by-media-convert.md`_

# ConvertVideoByMediaConvertAction

## Panoramica
Azione per la conversione di video utilizzando FFMpeg con tracciamento del progresso tramite il modello MediaConvert.

## Caratteristiche
- Conversione video con FFMpeg
- Tracciamento del progresso in tempo reale
- Notifiche Filament integrate
- Logging dettagliato
- Gestione delle code con QueueableAction
- Validazione dei dati di input

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input in metodo dedicato
4. Gestione del progresso in metodo dedicato
5. Documentazione PHPDoc completa

## Metodo Execute
```php
public function execute(ConvertData $data, MediaConvert $record): string
```

### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage

## ConvertVideoByConvertDataAction

_Fonte: `wiki/actions/convert-video.md`_

# ConvertVideoByConvertDataAction

## Panoramica
Azione per la conversione di video utilizzando FFMpeg e dati di conversione specificati.

## Caratteristiche
- Conversione video con FFMpeg
- Supporto per formati video personalizzati
- Monitoraggio del progresso della conversione
- Gestione delle code con QueueableAction
- Validazione dei dati di input

## Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input
4. Gestione corretta delle eccezioni
5. Implementazione delle interfacce FFMpeg

## Metodo Execute
```php
public function execute(ConvertData $data): string
```

### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage
  - `file`: Il file video da convertire


---

## Fonte: `docs/wiki/topics/duplicate-methods.md`

---
title: "Topic duplicate-methods"
type: digest
status: active
qmd: "digest ceiling 100 duplicate-methods"
---

# Topic duplicate-methods

Sintesi automatica di 4 documenti (chiave `duplicate-methods`).

## Analisi Metodi Duplicati - Modulo Media

_Fonte: `duplicate-methods-analysis.md`_

# Analisi Metodi Duplicati - Modulo Media

**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Media** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 2 |
| **Base Class** | 0 |
| **Interface** | 4 |
| **Altro** | 2 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `make`

**Tipo Refactoring**: `Trait` | **Complessità**: 🟢 Low | **Confidenza**: ✅ 100%

**Trovato in  file5 file**:

- `SubtitleService::make` - [Modules/Media/app/Services/SubtitleService.php:52](Modules/Media/app/Services/SubtitleService.php)
- `SmsService::make` - [Modules/Notify/app/Services/SmsService.php:53](Modules/Notify/app/Services/SmsService.php) (Modulo: Notify)
- `ConfigService::make` - [Modules/Xot/app/Services/ConfigService.php:39](Modules/Xot/app/Services/ConfigService.php) (Modulo: Xot)
- `ModuleService::make` - [Modules/Xot/app/Services/ModuleService.php:42](Modules/Xot/app/Services/ModuleService.php) (Modulo: Xot)
- `UrlService::make` - [Modules/Xot/app/Services/UrlService.php:37](Modules/Xot/app/Services/UrlService.php) (Modulo: Xot)

## Report: Metodi con nome duplicato nei moduli e nei temi

_Fonte: `duplicate-methods-report-2.md`_

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.  
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).  
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |

## Report: Metodi con nome duplicato nei moduli e nei temi

_Fonte: `duplicate-methods-report.md`_

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.  
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).  
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |

## Metodi duplicati — Media

_Fonte: `duplicate-methods.md`_

# Metodi duplicati — Media

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **115**
- Metodi duplicati trovati: **42**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `execute` | 14 | candidato a trait/helper |
| `getFormSchema` | 11 | candidato a trait/helper |
| `getTableColumns` | 8 | candidato a trait/helper |
| `getInfolistSchema` | 6 | candidato a trait/helper |
| `setUp` | 5 | candidato a trait/helper |
| `up` | 5 | candidato a trait/helper |
| `__construct` | 4 | candidato a trait/helper |
| `create` | 4 | candidato a trait/helper |
| `run` | 4 | candidato a trait/helper |
| `definition` | 3 | candidato a trait/helper |
| `delete` | 3 | candidato a trait/helper |
| `forceDelete` | 3 | candidato a trait/helper |
| `getHeaderActions` | 3 | candidato a trait/helper |
| `getPages` | 3 | candidato a trait/helper |
| `getRelations` | 3 | candidato a trait/helper |
| `getTableActions` | 3 | candidato a trait/helper |
| `getTableFilters` | 3 | candidato a trait/helper |
| `restore` | 3 | candidato a trait/helper |
| `update` | 3 | candidato a trait/helper |


---

## Fonte: `docs/wiki/topics/filament-table.md`

---
title: "Topic filament-table"
type: digest
status: active
qmd: "digest ceiling 100 filament-table"
---

# Topic filament-table

Sintesi automatica di 3 documenti (chiave `filament-table`).

## Risoluzione conflitto git su Filament Table ConvertAction

_Fonte: `filament-table-actions-conflict-resolution.md`_

# Risoluzione conflitto git su Filament Table ConvertAction

## Problema
Sono presenti marker di conflitto git nel file `app/Filament/Actions/Table/ConvertAction.php` del modulo Media. Le differenze riguardano la configurazione e la catena dei metodi nell'azione personalizzata di Filament.

## Analisi
- Il conflitto coinvolge la catena di metodi all'interno del metodo `setUp()` della classe `ConvertAction`.
- Alcune versioni aggiungono metodi come `->tooltip('convert')`, `->openUrlInNewTab()`, `->icon('convert01')` e la definizione del form con Radio.
- È necessario mantenere la versione più completa e coerente con le best practice Filament e con la UX desiderata.

## Scelta
- Verrà mantenuta la catena di metodi più completa e aggiornata, garantendo la presenza di tooltip, apertura in nuova tab, icona personalizzata e form con opzioni radio.
- Verrà verificata la sintassi e la coerenza dopo la correzione.

## Collegamenti
- [Documentazione root risoluzione conflitti](../../../../docs/risoluzione_conflitti_git.md#media-filament-actions-table-convertactionphp)

## Convenzioni per le Table Actions in Filament

_Fonte: `filament-table-actions.md`_

# Convenzioni per le Table Actions in Filament

## Regola Fondamentale
Tutte le azioni delle tabelle in Filament devono avere chiavi di tipo stringa nell'array restituito dai metodi getTable*Actions().

## Metodi Interessati
Questa convenzione si applica a tutti i seguenti metodi:
- `getTableHeaderActions()`
- `getTableActions()`
- `getBulkActions()`
- `getHeaderActions()`
- `getActions()`

## Esempi

### ✅ Corretto
```php
public function getTableHeaderActions(): array
{
    return [
        'add_new' => AddAction::make(),
        'export' => ExportAction::make(),
        'import' => ImportAction::make(),
    ];
}

public function getTableActions(): array
{
    return [
        'edit' => EditAction::make(),

## La tabella si configura nella Table class, non nella pagina

_Fonte: `filament-table-architecture.md`_

# La tabella si configura nella Table class, non nella pagina

Vale per ogni Resource di questo modulo.

## La regola

Colonne, filtri e azioni di una Resource stanno in
`app/Filament/Resources/<Nome>Resource/Tables/<Plurale>Table.php`, che estende
`Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable`.

**Non** nella pagina `Pages/List<Plurale>.php`. Quello che scrivi li' dentro non viene
letto da nessuno.

```php
namespace Modules\Media\Filament\Resources\FooResource\Tables;

use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class FoosTable extends XotBaseResourceTable
{
    /** @return array<string, Column> */
    public function getTableColumns(): array { return [...]; }

    /** @return array<string|int, BaseFilter> */
    public function getTableFilters(): array { return [...]; }
}
```

## Il percorso, per intero


---

## Fonte: `docs/wiki/topics/file-management.md`

---
title: "Topic file-management"
type: digest
status: active
qmd: "digest ceiling 100 file-management"
---

# Topic file-management

Sintesi automatica di 3 documenti (chiave `file-management`).

## Media Module - File Management Architecture

_Fonte: `file-management-architecture-2.md`_

# Media Module - File Management Architecture

## 🎯 Module Overview

Il modulo Media è il sistema centrale per la gestione di file, immagini, video e media assets nell'applicazione. Fornisce upload sicuro, processing automatico, storage distribuito (locale/S3), conversioni on-demand, e gestione avanzata di attachment con metadata completi.

## 🏗️ Core Architecture

### Multi-Layer Media System
```
Media Management Stack
├── Upload Layer
│   ├── Temporary Uploads (Session-based)
│   ├── Direct S3 Uploads
│   ├── Chunked Uploads (Large Files)
│   └── Drag & Drop Interface
├── Processing Layer
│   ├── Image Conversions
│   ├── Video Transcoding
│   ├── Thumbnail Generation
│   └── Metadata Extraction
├── Storage Layer
│   ├── Local Filesystem
│   ├── AWS S3
│   ├── CloudFront CDN
│   └── Multi-Region Replication
├── Access Layer
│   ├── Security Policies
│   ├── Signed URLs

## Media Module - File Management Architecture

_Fonte: `file-management-architecture.md`_

# Media Module - File Management Architecture

## 🎯 Module Overview

Il modulo Media è il sistema centrale per la gestione di file, immagini, video e media assets nell'applicazione. Fornisce upload sicuro, processing automatico, storage distribuito (locale/S3), conversioni on-demand, e gestione avanzata di attachment con metadata completi.

## 🏗️ Core Architecture

### Multi-Layer Media System
```
Media Management Stack
├── Upload Layer
│   ├── Temporary Uploads (Session-based)
│   ├── Direct S3 Uploads
│   ├── Chunked Uploads (Large Files)
│   └── Drag & Drop Interface
├── Processing Layer
│   ├── Image Conversions
│   ├── Video Transcoding
│   ├── Thumbnail Generation
│   └── Metadata Extraction
├── Storage Layer
│   ├── Local Filesystem
│   ├── AWS S3
│   ├── CloudFront CDN
│   └── Multi-Region Replication
├── Access Layer
│   ├── Security Policies
│   ├── Signed URLs
│   ├── Access Logging

## Gestione dei File in <nome progetto>

_Fonte: `file-management.md`_

# Gestione dei File in <nome progetto>

## Panoramica

Questo documento descrive le best practice per la gestione dei file in <nome progetto>, inclusi il caricamento, l'archiviazione e l'accesso ai file in diverse parti dell'applicazione.

## Struttura delle Directory

<nome progetto> utilizza una struttura organizzata per l'archiviazione dei file:

```
/storage
  /app
    /public
      /avatars            # Avatar degli utenti
      /certifications     # Certificazioni dei dottori
      /documents          # Documenti generali
      /reports            # Report e documenti generati
      /temp               # File temporanei
```

## Caricamento dei File

### Utilizzo di Filament

Per i form amministrativi, <nome progetto> utilizza il componente `FileUpload` di Filament:

```php
use Filament\Forms\Components\FileUpload;


---

## Fonte: `docs/wiki/topics/get-temporary.md`

---
title: "Topic get-temporary"
type: digest
status: active
qmd: "digest ceiling 100 get-temporary"
---

# Topic get-temporary

Sintesi automatica di 3 documenti (chiave `get-temporary`).

## GetTemporaryUploadConversionPathAction

_Fonte: `contracts/get-temporary-upload-conversion-path-action.md`_

# GetTemporaryUploadConversionPathAction

Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadConversionPathAction.php:14-25`.

## Input

- `Media $media`: servono `uuid` e chiave.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'conversion')>`, senza slash finale.

## Invarianti

- **GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1** — Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'conversion')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2** — Con chiave intera fa fallire `Assert::string`: diverso dal fratello `GenerateTemporaryUploadPathAction`, che usa `Assert::scalar`.
  Test: nessuno.

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa.

## Non fa

## GetTemporaryUploadPathAction

_Fonte: `contracts/get-temporary-upload-path-action.md`_

# GetTemporaryUploadPathAction

Calcola il percorso `tmp/` dell'upload originale di un media. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadPathAction.php:14-25`.

## Input

- `Media $media`: servono `uuid`, `id` (chiave) e `uuid`.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'original')>/`, con slash finale.

## Invarianti

- **GET-TEMPORARY-UPLOAD-PATH-INV-1** — Per una chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'original')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-PATH-INV-2** — Una chiave intera fa fallire `Assert::string` (`InvalidArgumentException`).
  Test: nessuno. Divergenza documentata in `generate-temporary-upload-path-action.md`.

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa (vedi INV-2).

## Non fa

## GetTemporaryUploadResponsivePathAction

_Fonte: `contracts/get-temporary-upload-responsive-path-action.md`_

# GetTemporaryUploadResponsivePathAction

Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadResponsivePathAction.php:14-25`.

## Input

- `Media $media`: servono `uuid` e chiave.

## Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'responsive')>`, senza slash finale.

## Invarianti

- **GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1** — Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'responsive')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2** — Con chiave intera fa fallire `Assert::string`.
  Test: nessuno.

## Effetti collaterali

- Nessuno.

## Errori

- `Webmozart\Assert` per chiave non stringa.

## Non fa


---

## Fonte: `docs/wiki/topics/get-video.md`

---
title: "Topic get-video"
type: digest
status: active
qmd: "digest ceiling 100 get-video"
---

# Topic get-video

Sintesi automatica di 3 documenti (chiave `get-video`).

## GetVideoDurationAction

_Fonte: `contracts/get-video-duration-action.md`_

# GetVideoDurationAction

Restituisce la durata in secondi di un video sul disco. Codice: `app/Actions/Video/GetVideoDurationAction.php:14-25`.

## Input

- `string $disk`, `string $file`.

## Output

- `?int`: `null` se il file non esiste; altrimenti la durata restituita da `getDurationInSeconds()`.

## Invarianti

- **GET-VIDEO-DURATION-INV-1** — File assente → `null`, senza avviare FFmpeg.
  Test: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php:158-164` verifica solo classe e metodo.

## Effetti collaterali

- Lettura del file tramite FFprobe. Nessuna scrittura.

## Errori

- Le eccezioni di FFmpeg su file corrotto si propagano.

## Non fa

- Non cachea il risultato.

## GetVideoFrameContentAction

_Fonte: `contracts/get-video-frame-content-action.md`_

# GetVideoFrameContentAction

Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Se FFmpeg fallisce restituisce un'immagine segnaposto. Codice: `app/Actions/Video/GetVideoFrameContentAction.php:17-49`.

## Input

- `string $disk_mp4`, `string $file_mp4`: video.
- `int $time`: secondo del fotogramma.

## Output

- `?string`: contenuto binario del frame; `''` se il file non esiste; contenuto di `img/video_not_exists.jpg` (disco `public_html`) se FFmpeg fallisce.

## Invarianti

- **GET-VIDEO-FRAME-CONTENT-INV-1** — File assente → `''` senza avviare FFmpeg.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:140-146` (solo classe e metodo).
- **GET-VIDEO-FRAME-CONTENT-INV-2** — Il risultato, anche il placeholder, è salvato nel store `file` per 3600 secondi con chiave `Str::slug` di disco, file e secondo.
  Test: nessuno.

## Effetti collaterali

- Scrittura nello store di cache `file`. Esecuzione FFmpeg quando la cache è vuota.

## Errori

- Qualsiasi `Exception` di FFmpeg è catturata senza log e sostituita dal placeholder.
- Se il placeholder manca sul disco, `get()` lancia.

## GetVideoScreenshotAction

_Fonte: `contracts/get-video-screenshot-action.md`_

# GetVideoScreenshotAction

Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Codice: `app/Actions/Video/GetVideoScreenshotAction.php:12-21`.

## Input

- Nessuno.

## Output

- Nessuno.

## Invarianti

- **GET-VIDEO-SCREENSHOT-INV-1** — La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:122-128` verifica solo la proprietà `backoff`.

## Effetti collaterali

- Nessuno.

## Errori

- `Error` di PHP alla chiamata di `execute()`.

## Non fa

- Non genera screenshot. Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep): è uno stub.


---

## Fonte: `docs/wiki/topics/index-2.md`

---
title: "Topic index-2"
type: digest
status: active
qmd: "digest ceiling 100 index-2"
---

# Topic index-2

Sintesi automatica di 7 documenti (chiave `index-2`).

## Indice — Media

_Fonte: `index-2.md`_

# Indice — Media

- [Purpose](domain-20.md)
- [BMAD](./bmad/00-index.md)
- [ECC](./ecc/00-index.md)
- [Audit](./bmad/audit.md)
- [Piano di miglioramento](product-stories-01.md)

## Media Module - commands Index

_Fonte: `wiki/commands/index-2.md`_

# Media Module - commands Index

## Purpose
Index for Media module commands.

## On-Demand Loading

```bash
qmd search "Media commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module - concepts Index

_Fonte: `wiki/concepts/index-2.md`_

# Media Module - concepts Index

## Purpose
Index for Media module concepts.

## On-Demand Loading

```bash
qmd search "Media concepts" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module Wiki

_Fonte: `wiki/index-2.md`_

# Media Module Wiki

## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-05.md) — root skeleton nwidart (modello laraxot)

## Media Module - memories Index

_Fonte: `wiki/memories/index-2.md`_

# Media Module - memories Index

## Purpose
Index for Media module memories.

## On-Demand Loading

```bash
qmd search "Media memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module - rules Index

_Fonte: `wiki/rules/index-2.md`_

# Media Module - rules Index

## Purpose
Index for Media module rules.

## On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

## Media Module - skills Index

_Fonte: `wiki/skills/index-2.md`_

# Media Module - skills Index

## Purpose
Index for Media module skills.

## On-Demand Loading

```bash
qmd search "Media skills" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/topics/index.md`

---
title: "Topic index"
type: digest
status: active
qmd: "digest ceiling 100 index"
---

# Topic index

Sintesi automatica di 12 documenti (chiave `index`).

## Media — indice BMAD

_Fonte: `bmad/index.md`_

# Media — indice BMAD

## Canonico

- [Entry point audit 2026-11-16](domain-19.md): [purpose](domain-20.md), [architecture](./architecture.md), [decision-log](./decision-log.md), [epics](./epics.md), [brainstorming](./brainstorming.md), [audit](./audit.md), [piano](product-stories-01.md), [story](./stories/0031-module-bmad-audit.story.md)
- [README BMAD](./readme.md)
- [Architettura](./architecture/)
- [Brainstorming](./brainstorming/)
- [Epiche](./epics/)
- [Stories](./stories/)
- [Wiki del modulo](../wiki/)

## Legacy da consultare, non da estendere

- [Integration](../_integration/)
- [Archivio wiki](../wiki/_archive/)
- [Superseded wiki](../wiki/superseded/)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)

La documentazione nuova va in `docs/bmad/`; i duplicati restano referenziati finché una story dedicata non ne decide la migrazione.

## Html2Pdf - Panoramica e Installazione

_Fonte: `html2pdf/index.md`_

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---

## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

## Media Module Wiki Index

_Fonte: `llm-wiki/index.md`_

# Media Module Wiki Index

> **Module**: Media
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

## Media Module - Roadmap

_Fonte: `roadmap/index.md`_

# Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

## Indice

- [Visione](vision.md)
- [Fasi di sviluppo](phases.md)
- [Checklist qualità](quality.md)
- [Current State](01-current-state.md)
- [Goals](02-goals.md)
- [Workstreams](03-workstreams.md)
- [Milestones](04-milestones.md)
- [Risks](domain-14.md#05-risks-a3c00940d0)

## Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

## Collegamenti

- [00-index modulo](domain-04.md)

## Media Module Wiki

_Fonte: `wiki/INDEX.md`_

# Media Module Wiki

## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-05.md) — root skeleton nwidart (modello laraxot)

## Media Module - commands Index

_Fonte: `wiki/commands/INDEX.md`_

# Media Module - commands Index

## Purpose
Index for Media module commands.

## On-Demand Loading

```bash
qmd search "Media commands" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module - concepts Index

_Fonte: `wiki/concepts/INDEX.md`_

# Media Module - concepts Index

## Purpose
Index for Media module concepts.

## On-Demand Loading

```bash
qmd search "Media concepts" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module Wiki

_Fonte: `wiki/index.md`_

# Media Module Wiki

## Indices
- [Rules](rules/index.md)
- [Skills](skills/index.md)
- [Commands](commands/index.md)
- [Memories](memories/index.md)
- [Concepts](concepts/index.md)

## On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

## Composer / nwidart

- [composer-root-minimal-nwidart](domain-05.md) — root skeleton nwidart (modello ptv)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Media Wiki Index"
module: "Media"

## Media Module - memories Index

_Fonte: `wiki/memories/INDEX.md`_

# Media Module - memories Index

## Purpose
Index for Media module memories.

## On-Demand Loading

```bash
qmd search "Media memories" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

## Media Module - rules Index

_Fonte: `wiki/rules/INDEX.md`_

# Media Module - rules Index

## Purpose
Index for Media module rules.

## On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

## Indice regole — Modulo Media

_Fonte: `wiki/rules/index.md`_

# Indice regole — Modulo Media

## Scopo

Raccoglie le regole operative specifiche del modulo `Media`.

## Ricerca rapida (on-demand)

```bash
qmd search "Media rules" --limit 5
```

## Regole

- [commit e push dopo modifiche al modulo](domain-08.md#module-commit-push-after-change-a7b5931953)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

# Media Module - rules Index

## Purpose
Index for Media module rules.

## On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

## Media Module - skills Index

_Fonte: `wiki/skills/INDEX.md`_

# Media Module - skills Index

## Purpose
Index for Media module skills.

## On-Demand Loading

```bash
qmd search "Media skills" --limit 5
```

## See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../../../docs/wiki/)

---
*Updated: 2026-05-11*


---

## Fonte: `docs/wiki/topics/livewire-widget.md`

---
title: "Topic livewire-widget"
type: digest
status: active
qmd: "digest ceiling 100 livewire-widget"
---

# Topic livewire-widget

Sintesi automatica di 11 documenti (chiave `livewire-widget`).

## Architecture Media

_Fonte: `bmad/livewire-widget-architecture.md`_

# Architecture Media

Clip era componente card + modal (`dispatch('showModal', ['editClip', $data])`). **Orfano verificato** (zero montaggi repo-wide, vista `card.video.clip.edit` inesistente) → **rimosso** il 21/09/2026 come dead code; `_components.json` ora `[]`. Nessun widget creato.

Dettaglio e citazioni: [livewire-inventory.md](product-stories-01.md).

## Brainstorming

_Fonte: `bmad/livewire-widget-brainstorming.md`_

# Brainstorming

Scartato: widget dashboard clip. Motivo: `Clip` era **orfano puro** — nessun blade, hook, rotta o vista di supporto lo raggiungeva ([livewire-inventory.md](product-stories-01.md)). Esito: file rimosso il 21/09/2026 come dead code, nessuna conversione.

## Media module — Livewire → Filament widget (superato)

_Fonte: `bmad/livewire-widget-conversion-2.md`_

# Media module — Livewire → Filament widget (superato)

**Canone:** [livewire-inventory.md](product-stories-01.md).

Questo documento (2026-08-25) proponeva di convertire `Clip` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`) in un `MediaVideoWidget` sotto `Media/Filament/Widgets/Videos/`, sulla base dell'unica considerazione "il componente gestisce la riproduzione di video nel modulo Media", senza verificare se e dove Clip fosse effettivamente montato.

Verifica successiva (21/09/2026, vedi [livewire-inventory.md](product-stories-01.md)): zero hook nel panel provider Filament del modulo (`Modules/Media/app/Providers/Filament/AdminPanelProvider.php`, 20 righe, nessun `renderHook`), zero `@livewire('card.video.clip')` o `<livewire:...>` in tutto il repository, zero rotta dedicata, zero vista di supporto per il `render()` del componente (che cercherebbe una vista `.../card.video.clip.edit` inesistente). `Clip` è codice orfano, non un componente da convertire in widget: costruire un widget nuovo per codice senza consumatori avrebbe aggiunto superficie invece di ridurla.

Non è stato scritto nessun `MediaVideoWidget`. Non seguire più i checkbox di questo file (`project-context.md`, `tech-spec-media-widgets.md`, `epics.md`, `10.1.media-video-widget.story.md`): sono stati sostituiti dalla story [`0028-media-clip-not-widget.story.md`](product-stories-02.md), che chiude la questione con verdetto negativo.

## Media — canone

_Fonte: `bmad/livewire-widget-conversion.md`_

# Media — canone

SSoT: [livewire-inventory.md](product-stories-01.md). `Card/Video/Clip` era **codice orfano** (zero punti di montaggio verificati repo-wide, vista di render mancante) ed è stato rimosso il 21/09/2026 come dead code. Nessuna conversione, nessun widget.

## Decision log

_Fonte: `bmad/livewire-widget-decision-log.md`_

# Decision log

## [2026-09-21] Clip is FO card

Docs only.

## [2026-09-21] Correzione diagnosi: Clip era orfano, non "FO in uso"

La verifica repo-wide ([livewire-inventory.md](product-stories-01.md)) non trovava alcun montaggio di `card.video.clip` — né hook Filament, né tag/direttiva blade, né rotta; mancava anche la vista che `render()` avrebbe risolto.

## [2026-09-21] Clip rimosso come dead code

`Modules/Media/app/Http/Livewire/Card/Video/Clip.php` cancellato (file mai tracciato in git; task `12.1-retire-media-clip-livewire`). `_components.json` ora `[]`. Il modulo non ha più classi Livewire HTTP. Nessun widget creato — il verdetto "non convertire" resta il riferimento.

## Epic 12

_Fonte: `bmad/livewire-widget-epics.md`_

# Epic 12

Verdetto: non convertire. Story 12.1 è il lock di scope. `Clip` è stato rimosso come dead code il 21/09/2026 (zero consumatori — verifica in [livewire-inventory.md](product-stories-01.md)).

## PRD Media

_Fonte: `bmad/livewire-widget-prd.md`_

# PRD Media

### FR-M001 [MUST] Clip non diventa XotBaseWidget KPI. — soddisfatto; Clip rimosso (dead code), non convertito.
### FR-M002 [MUST] Nessun widget nuovo per codice senza consumatori ([livewire-inventory.md](product-stories-01.md)).

## Brief

_Fonte: `bmad/livewire-widget-product-brief.md`_

# Brief

Clip era orfano (nessun montaggio repo-wide, vista mancante) ed è stato rimosso il 21/09/2026. Zero `ClipWidget`/`MediaVideoWidget`: creare un widget per dead code avrebbe aggiunto superficie senza ridurla. Metrica: `app/Http/Livewire` senza classi.

## Context Media

_Fonte: `bmad/livewire-widget-project-context.md`_

# Context Media

Media serve file e card. Clip era UI di contenuto (edit inline title/subtitle via modale), non chrome admin — e non era montato da nessuna parte: rimosso come dead code il 21/09/2026 (verifica in [livewire-inventory.md](product-stories-01.md)).

## Tech spec Media

_Fonte: `bmad/livewire-widget-tech-spec.md`_

# Tech spec Media

Nessun PHP in questa campagna. Verifica eseguita prima della rimozione (citazioni in [livewire-inventory.md](product-stories-01.md)):

```bash
grep -rn "card\.video\.clip\|Card\\\\Video\\\\Clip" --include="*.php" --include="*.blade.php" .   # 0 hit attivi
cat Modules/Media/app/Providers/Filament/AdminPanelProvider.php                                 # 20 righe, 0 renderHook
find Modules/Media/resources/views -path "*card/video/clip*"                                    # vista assente
```

Esito: `Clip.php` rimosso il 21/09/2026 (file untracked), `_components.json` → `[]`, directory `Card/Video/` eliminata. Modulo senza classi Livewire HTTP.

## UX

_Fonte: `bmad/livewire-widget-ux.md`_

# UX

Nessun impatto: Clip non era montato in nessuna interfaccia viva (verifica in [livewire-inventory.md](product-stories-01.md)); la rimozione del file non cambia nulla per l'utente.


---

## Fonte: `docs/wiki/topics/media-relation.md`

---
title: "Topic media-relation"
type: digest
status: active
qmd: "digest ceiling 100 media-relation"
---

# Topic media-relation

Sintesi automatica di 3 documenti (chiave `media-relation`).

## MediaRelationManager Documentation

_Fonte: `filament/relation-managers/media-relation-manager.md`_

# MediaRelationManager Documentation

## Overview
Il `MediaRelationManager` è un gestore di relazioni Filament che gestisce le relazioni media seguendo le convenzioni Laraxot.

## Caratteristiche

### Relazioni
- `media`: Relazione principale con i media
- `model`: Relazione inversa con il modello associato

### Azioni
- `AddAttachmentAction`: Azione per aggiungere nuovi allegati
  - Accessibile dall'header della tabella
  - Integrata con Spatie Media Library

### Funzionalità
- Gestione polimorfiche dei media
- Supporto per upload multipli
- Integrazione con Spatie Media Library
- Interfaccia utente Filament standard

## Utilizzo

### Configurazione Base
```php
use Modules\Media\Filament\Resources\HasMediaResource\RelationManagers\MediaRelationManager;

class YourResource extends Resource
{

## MediaRelationManager

_Fonte: `relation_managers/media-relation-manager.md`_

# MediaRelationManager

## Descrizione
Questo file gestisce la relazione media all'interno del sistema Filament, seguendo le best practices di Laraxot.

## Modifiche Effettuate
- Risoluzione dei conflitti di merge
- Implementazione corretta delle azioni della tabella secondo le convenzioni Filament
- Aggiunta di tipizzazione stretta per i metodi
- Rimozione di codice duplicato

## Struttura
- Namespace: `Modules\Media\Filament\Resources\HasMediaResource\RelationManagers`
- Classe Base: `XotBaseRelationManager`
- Relazione: `media`
- Relazione Inversa: `model`

## Azioni della Tabella
Le azioni sono implementate seguendo le convenzioni documentate in `filament_table_actions.md`:
- Chiavi in snake_case
- Tipizzazione stretta
- Documentazione PHPDoc completa

## Collegamenti
- [Convenzioni Table Actions](../filament_table_actions.md)
- [Documentazione Media Module](../module_media.md)

## Note di Manutenzione
- Mantenere la coerenza con le convenzioni di naming
- Assicurarsi che tutte le azioni abbiano chiavi stringa

## MediaRelationManager

_Fonte: `resources/media-relation-manager.md`_

# MediaRelationManager

Il MediaRelationManager è un componente Filament che gestisce le relazioni media seguendo le convenzioni Laraxot.

## Caratteristiche principali

- Gestione delle relazioni media
- Supporto per azioni personalizzate
- Integrazione con il sistema di risorse Filament
- Estensione di XotBaseRelationManager

## Configurazione

### Relazioni
```php
protected static string $relationship = 'media';
protected static ?string $inverseRelationship = 'model';
```

## Azioni disponibili

### Header della tabella
- `AddAttachmentAction`: Permette di aggiungere nuovi allegati

## Integrazione

### Traits utilizzati
- `NavigationLabelTrait`: Per la gestione delle etichette di navigazione

### Classi base


---

## Fonte: `docs/wiki/topics/ponytail-audit.md`

---
title: "Topic ponytail-audit"
type: digest
status: active
qmd: "digest ceiling 100 ponytail-audit"
---

# Topic ponytail-audit

Sintesi automatica di 3 documenti (chiave `ponytail-audit`).

## Ponytail audit — Media (over-engineering)

_Fonte: `ponytail-audit-over-engineering.md`_

# Ponytail audit — Media (over-engineering)

**Ultimo run:** 2026-06-30  
**Modulo:** upload, library, media Filament.  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)  
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)  
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_ptvx_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_ptvx_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_ptvx_fila5/discussions/228)

## Findings

| # | Tag | Cosa | Sostituzione | Path |
|---|-----|------|--------------|------|
| M1 | `delete`→`.bak` | `BaseController` abstract vuoto, zero `extends` nel modulo | `Illuminate\Routing\Controller` o nessun base | `app/Http/Controllers/BaseController.php` |
| M2 | `stdlib` | `intervention/image` (da valutare in hub) | GD/Imagick se copertura sufficiente | `composer.json` |

## Azione proposta

Rename `.bak` su `BaseController.php` dopo grep globale. Nessun impatto se nessun riferimento.

## Collegamenti

- [00-index.md](domain-19.md)
---
- [00-index.md](domain-19.md)

## Ponytail-audit 2026-07-02: Media module findings

_Fonte: `ponytail-audit.md`_

# Ponytail-audit 2026-07-02: Media module findings

Source: repo-wide ponytail-audit pattern (same pass as Xot and Notify module findings, see
`Modules/Xot/docs/ponytail-audit-2.md` and `Modules/Notify/docs/ponytail-audit-2.md`).

## Finding

`Modules/Media/app/Contracts/PathGenerator.php` was an interface with a single near-implementer,
`Modules/Media/app/Support/TemporaryUploadPathGenerator.php`, whose `implements PathGenerator`
line was already commented out (along with the `use` imports for the interface and for
`Spatie\MediaLibrary\Support\PathGenerator\PathGenerator`). A repo-wide grep for `PathGenerator`
across `Modules/` confirmed no other class implements it and nothing binds it in a service
container/provider.

## Why this is yagni

Per ponytail YAGNI rung: an interface earns its keep only when there are two or more concrete
consumers sharing a boundary. Here there was exactly zero live implementers (the one candidate
implementation had already opted out, in code, via the commented `implements`). The interface
was dead weight: an abstraction with no callers and no swap-need.

## Fix

Deleted `Modules/Media/app/Contracts/PathGenerator.php`. No replacement introduced.
`TemporaryUploadPathGenerator.php` left as-is (still works standalone, commented-out lines
left in place as a minimal-diff choice).

## Verification

## Ponytail audit — Media

_Fonte: `wiki/concepts/ponytail-audit.md`_

# Ponytail audit — Media

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/project/ponytail-audit-remediation.md)
- [Findings Media](domain-04.md)

Aggiornare solo finding e stato specifici di questo modulo.


---

## Fonte: `docs/wiki/topics/purpose.md`

---
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
---

# Topic purpose

Sintesi automatica di 3 documenti (chiave `purpose`).

## Media — perche' esiste

_Fonte: `bmad/purpose.md`_

# Media — perche' esiste

## Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

## L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

## Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

## Come raggiungerlo **meglio**

## Media — perche' esiste

_Fonte: `purpose.md`_

# Media — perche' esiste

## Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

## L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

## Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

## Come raggiungerlo **meglio**

## Media — perche' esiste

_Fonte: `wiki/purpose.md`_

# Media — perche' esiste

## Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

## L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

## Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

## Come raggiungerlo **meglio**


---

## Fonte: `docs/wiki/topics/sprint-planning.md`

---
title: "Topic sprint-planning"
type: digest
status: active
qmd: "digest ceiling 100 sprint-planning"
---

# Topic sprint-planning

Sintesi automatica di 3 documenti (chiave `sprint-planning`).

## Media Module - Sprint Planning

_Fonte: `sprint-planning-2.md`_

# Media Module - Sprint Planning

**Module:** Media  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Implement core media upload and storage system with basic transformations.

**Success Criteria:**
- ✅ File upload working
- ✅ Cloud storage integration
- ✅ Basic image transformations
- ✅ Media library UI
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| MEDIA-101 | Upload system | 8 |
| MEDIA-102 | Storage integration | 5 |
| MEDIA-103 | Image transformations | 5 |

## Media - Sprint Planning Meeting

_Fonte: `sprint-planning-meeting.md`_

# Media - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 63%.

## Obiettivo sprint

Spostare **Media** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

## Input richiesti

- [PRD](prd.md)
- [Product Roadmap](domain-04.md)
- issue e discussion aperte
- quality gates del componente

## Proposta agenda

1. Stato attuale e percentuali
2. Gap bloccanti
3. Decisioni di scope
4. Task candidati per sprint
5. Rischi e dipendenze
6. Definizione di done

## Candidate stories

- chiusura gap P0
- aggiornamento test e smoke test
- riallineamento docs e backlog

## Sprint Planning: Media Module

_Fonte: `sprint-planning.md`_

# Sprint Planning: Media Module
# Media Module - Sprint Planning

**Module:** Media  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

## Sprint Goal

Implement core media upload and storage system with basic transformations.

**Success Criteria:**
- ✅ File upload working
- ✅ Cloud storage integration
- ✅ Basic image transformations
- ✅ Media library UI
- ✅ Test coverage >80%

---

## Sprint Backlog

### User Stories

| ID | Story | Points |
|----|-------|--------|
| MEDIA-101 | Upload system | 8 |
| MEDIA-102 | Storage integration | 5 |


---

## Fonte: `docs/wiki/topics/stream.md`

---
title: "Topic stream"
type: digest
status: active
qmd: "digest ceiling 100 stream"
---

# Topic stream

Sintesi automatica di 4 documenti (chiave `stream`).

## stream

_Fonte: `stream.md`_

https://laravel-news.com/temporary-directory

-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------

## stream

_Fonte: `wiki/_integration/archive/stream.md`_

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules

## __stream

_Fonte: `wiki/_integration/stream.md`_

# __stream

<!-- Contenuto migrato da _docs/__stream.txt -->

https://laravel-news.com/temporary-directory

-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------

## stream

_Fonte: `wiki/stream.md`_

https://laravel-news.com/temporary-directory


-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------


---

## Fonte: `docs/xml-to-srt.md`

---
issues: []
discussions: []
title: "Xml To Srt"
module: "Media"
type: concept
tags: [xml, srt]
created: 2026-07-14
updated: 2026-07-14
qmd: "xml to srt"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
https://github.com/mokhosh/laravel-xml2srt
---
https://github.com/mokhosh/laravel-xml2srt


---

## Fonte: `docs/xml_to_srt.md`

---
qmd: "xml to srt"
issues: []
discussions: []
title: 'Xml to srt — risorse esterne'
module: Media
type: reference
slug: xml-to-srt
description: 'Elenco di 1 riferimenti esterni raccolti per xml to srt, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, media]
converted_from: xml_to_srt.txt
created: 2026-08-24
updated: 2026-08-24
---

# Xml to srt — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://github.com/mokhosh/laravel-xml2srt>

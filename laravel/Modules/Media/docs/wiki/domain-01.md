# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

---
issues: []
discussions: []
title: "📚 **Indice Documentazione Modulo Media**"
module: "Media"
type: concept
tags: [00, index]
created: 2026-07-14
updated: 2026-07-14
qmd: "00 index"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# 📚 **Indice Documentazione Modulo Media**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

## 🎯 **Lettura Essenziale**
1. [README.md](README.md) - Panoramica completa, Upload e Processing.
2. [roadmap.md](domain-04.md) - Obiettivi di trasformazione e AI 2026.
3. [philosophy.md](domain-04.md) - "Il file come entità": la nostra visione del media.

## 🎞️ **Video & Image Processing**
- 🎥 **[FFmpeg Integration](integrations-01.md)** - Guida alla gestione video e codec.
- 🖼️ **[Image Optimization](domain-07.md#file-management-architecture-250fc52b31)** - Architettura di trasformazione immagini.
- 🔄 **[Auto Conversions](domain-01.md)** - Logic per preview e watermark.

## ☁️ **Cloud & Storage**
- ☁️ **[S3 Integration](testing-quality-01.md)** - Guida alla configurazione AWS S3/Minio.
- 📁 **[File Management](domain-11.md#file-management-0d0dceda50)** - Organizzazione directory e disk strategy.
- 📄 **[Responsive Images](domain-11.md#webm-fb8ae4fe9f)** - Gestione formati moderni (WebP, AVIF).

## 🎨 **Filament & UI**
- 🖼️ **[Media Library](./filament.md)** - La libreria media in Filament.
- 🛠️ **[Table Actions](domain-03.md)** - Azioni di massa su file e directory.

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](domain-19.md#phpstan-level10-fixes-9ce6efe9a4)** - Report di conformità totale.
- ✅ **[PHPStan Intervention Image v4](product-stories-03.md)** - `class.notFound` su Merge/Strip EXIF.
- 🔬 **[Testing Guidelines](domain-04.md)** - Strategie per testare upload e stream.
- 🧹 **[PHPMD Analysis](domain-10.md#cyclomatic-complexity-report-021c74e22e)** - Pulizia degli algoritmi di conversione.

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)
- `pbmedia/laravel-ffmpeg` - Elaborazione video
- `intervention/image` ^4.4 - Elaborazione immagini (API v4 tipizzata; vedi [story](product-stories-03.md))

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Base framework e Trait `HasMedia`.
- [CloudStorage](../../CloudStorage/docs/README.md) - Astrazione per provider cloud.
- [Cms](../../Cms/docs/README.md) - Integrazione media nei blocchi di contenuto.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](domain-10.md#dependency-intelligence-535a24e29f)

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

# 📚 MEDIA Module - Documentation Index

**Path**: `laravel/Modules/Media/docs/`  
**Modulo**: @Modules/Media

## 📄 Documenti

### Product
| File | Scopo |
|------|-------|
| PRD.md | Product Requirements |
| product_roadmap.md | Roadmap |
| product_strategy.md | Strategy |
| product_launch_plan.md | Launch Plan |

### Development
| File | Scopo |
|------|-------|
| gsd_workflow.md | GSD Workflow |
| sprint_planning.md | Sprint Planning |
| user_research.md | User Research |

## 🔗 Riferimenti

- [Xot Module](../Xot/docs/00-index.md) - Base classes
- [AGENTS.md](../../../../AGENTS.md) - Project guidelines

---

**Ultimo Aggiornamento**: 2026-03-24


---

## Fonte: `docs/_competitors.md`

---
qmd: " competitors"
issues: []
discussions: []
title: 'Competitors — risorse esterne'
module: Media
type: reference
slug: competitors
description: 'Elenco di 1 riferimenti esterni raccolti per competitors, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, media]
converted_from: _competitors.txt
created: 2026-08-24
updated: 2026-08-24
---

# Competitors — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://github.com/outer-web/filament-image-library>


---

## Fonte: `docs/actions/convert-video-by-media-convert.md`

---
issues: []
discussions: []
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert"
related:
  - "./webm.md"
---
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
  - `file`: Il file video da convertire
  - `format`: Il formato di output desiderato
- `$record`: Modello MediaConvert per il tracciamento del progresso

### Return
- `string`: Il percorso del file convertito

### Eccezioni
- `\Exception`: Se il file non esiste o il nome del file convertito non è specificato

## Tracciamento del Progresso
Il progresso della conversione viene tracciato attraverso:
1. Aggiornamento del record MediaConvert
2. Logging con Laravel Log
3. Notifiche Filament (quando disponibili)

## Best Practices
1. Validare sempre i dati di input
2. Utilizzare formati video appropriati
3. Monitorare il progresso della conversione
4. Implementare logging appropriato
5. Gestire le eccezioni FFMpeg

## Esempi di Utilizzo
```php
use Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction;
use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;

$data = new ConvertData([
    'disk' => 'local',
    'file' => 'videos/input.mp4',
    'format' => 'mp4'
]);

$record = MediaConvert::create([
    'converted_file' => 'videos/output.mp4',
    'status' => 'pending'
]);

$action = new ConvertVideoByMediaConvertAction();
$convertedPath = $action->execute($data, $record);
```

## Fix PHPStan (2026-07-15)

`->addFilter()` viene inoltrato al driver `PHPFFMpeg` sottostante tramite
`__call`/`@mixin` (trait `InteractsWithFilters`, usato solo da `PHPFFMpeg`, non
da `MediaExporter`): la sua firma dichiarata restituisce l'istanza del driver,
non del `MediaExporter`. Concatenare `->addFilter(...)->inFormat(...)->save(...)`
dopo `->export()` rompeva quindi la chiamata (metodo `inFormat`/`save` inesistente
sul tipo restituito). Fix: si mantiene il riferimento a `$export` (il
`MediaExporter`) in una variabile, si applica `->inFormat()` in chain, e si
chiama `addFilter()` e `save()` come chiamate separate su `$export`, non concatenate.

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)

---

## Fonte: `docs/actions/convert-video.md`

---
issues: []
discussions: []
title: "ConvertVideoByConvertDataAction"
module: "Media"
type: concept
tags: [convert, video]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video"
related:
  - "./webm.md"
---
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
  - `format`: Il formato di output desiderato

### Return
- `string`: Il percorso del file convertito

### Eccezioni
- `\Exception`: Se il file non esiste o il nome del file convertito non è specificato

## Best Practices
1. Validare sempre i dati di input
2. Utilizzare formati video appropriati
3. Gestire il progresso della conversione
4. Implementare logging appropriato
5. Gestire le eccezioni FFMpeg

## Esempi di Utilizzo
```php
use Modules\Media\Actions\Video\ConvertVideoByConvertDataAction;
use Modules\Media\Datas\ConvertData;

$data = new ConvertData([
    'disk' => 'local',
    'file' => 'videos/input.mp4',
    'format' => 'mp4'
]);

$action = new ConvertVideoByConvertDataAction();
$convertedPath = $action->execute($data);
```

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)

---

## Fonte: `docs/aws.md`

---
issues: []
discussions: []
title: "Aws"
module: "Media"
type: concept
tags: [aws]
created: 2026-07-14
updated: 2026-07-14
qmd: "aws"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js
---
https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js


---

## Fonte: `docs/bad_practices.md`

---
issues: []
discussions: []
title: "Bad Practices – Media Module"
module: "Media"
type: concept
tags: [BAD, PRACTICES]
created: 2026-07-14
updated: 2026-07-14
qmd: "bad practices"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Bad Practices – Media Module

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

## Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
---
```


---

## Fonte: `docs/best-practices.md`

---
issues: []
discussions: []
title: "Best Practices"
module: "Media"
type: concept
tags: [best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "best practices"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Best Practices

---

## Fonte: `docs/boost-skill-fix-summary.md`

---
issues: []
discussions: []
title: "Boost Skill Fix Summary - Media Module"
module: "Media"
type: concept
tags: [boost, skill, fix, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "boost skill fix summary"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Boost Skill Fix Summary - Media Module

**Date**: 2026-03-02  
**Module**: Media (Media File Management)

## Issue Overview

The Media module was unable to function due to missing Laravel framework dependencies.

## Root Cause

Missing Laravel framework dependencies prevented media file operations.

## Impact on Media Module

The Media module couldn't:
- Upload files
- Generate thumbnails
- Serve media
- Manage media collections
- Integrate with other modules

## Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

## Dependencies Restored

Critical dependencies for Media module:
- `laravel/framework: ^12.0` - Core Laravel
- Filesystem services
- Storage services

## Media Module Status

✅ **Restored functionality**:
- File uploads
- Thumbnail generation
- Media serving
- Collection management
- Module integration

## Related Documentation

- `/docs/BOOST_SKILL_INSTALLATION_ERROR.md` - Issue analysis
- `/docs/BOOST_SKILL_SOLUTION_PLAN.md` - Solution plan

## Lessons Learned

1. **Media operations require Laravel services**
   - Filesystem needs framework
   - Storage needs config
   - Cannot operate in isolation
---
   - Cannot operate in isolation


---

## Fonte: `docs/bottlenecks-detailed.md`

---
issues: []
discussions: []
title: "Analisi Dettagliata dei Colli di Bottiglia - Modulo Media"
module: "Media"
type: concept
tags: [bottlenecks, detailed]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks detailed"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Analisi Dettagliata dei Colli di Bottiglia - Modulo Media

## Panoramica
Il modulo Media gestisce l'elaborazione e la manipolazione dei file multimediali nell'applicazione. L'analisi ha identificato diverse aree critiche che impattano le performance.

## 1. Elaborazione Immagini
**Problema**: Processamento inefficiente delle immagini
- Impatto: Latenza durante il caricamento e la manipolazione
- Causa: Elaborazione sincrona e mancanza di ottimizzazione

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Spatie\QueueableAction\QueueableAction;

final class ImageProcessingService
{
    use QueueableAction;

    public function processImage(string $path, array $operations): string
    {
        // Processamento asincrono per operazioni pesanti
        if ($this->isHeavyOperation($operations)) {
            return $this->processAsync($path, $operations);
        }

        return $this->processSync($path, $operations);
    }

    private function processSync(string $path, array $operations): string
    {
        $image = Image::make(Storage::path($path));

        foreach ($operations as $operation => $params) {
            match ($operation) {
                'resize' => $this->applyResize($image, $params),
                'optimize' => $this->applyOptimization($image, $params),
                'watermark' => $this->applyWatermark($image, $params)
            };
        }

        return $this->saveProcessedImage($image);
    }

    private function isHeavyOperation(array $operations): bool
    {
        return isset($operations['resize']) &&
            ($operations['resize']['width'] > 2000 ||
             $operations['resize']['height'] > 2000);
    }

    private function applyOptimization($image, array $params): void
    {
        $image->encode(null, $params['quality'] ?? 85)
              ->interlace()
              ->sharpen($params['sharpen'] ?? 10);
    }
}
```

## 2. Gestione Cache Media
**Problema**: Caching non ottimizzato delle risorse media
- Impatto: Overhead nelle richieste ripetute
- Causa: Strategia di caching inefficiente

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Cache;
use Spatie\QueueableAction\QueueableAction;

final class MediaCacheService
{
    use QueueableAction;

    private const CACHE_TTL = 604800; // 1 settimana

    public function getCachedMedia(string $path, array $transformations = []): ?string
    {
        $cacheKey = $this->generateCacheKey($path, $transformations);

        return Cache::tags(['media', $this->getPathTag($path)])
            ->remember($cacheKey, self::CACHE_TTL, function() use ($path, $transformations) {
                return $this->processAndCache($path, $transformations);
            });
    }

    private function generateCacheKey(string $path, array $transformations): string
    {
        return sprintf(
            'media_%s_%s',
            md5($path),
            empty($transformations) ? 'original' : md5(serialize($transformations))
        );
    }

    private function processAndCache(string $path, array $transformations): ?string
    {
        try {
            if (empty($transformations)) {
                return Storage::get($path);
            }

            return app(ImageProcessingService::class)
                ->processImage($path, $transformations);
        } catch (\Exception $e) {
            Log::error('Media processing failed', [
                'path' => $path,
                'transformations' => $transformations,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
```

## 3. Ottimizzazione Storage
**Problema**: Gestione inefficiente dello storage media
- Impatto: Spazio disco non ottimizzato
- Causa: Mancanza di politiche di gestione storage

**Soluzione Proposta**:
```php
declare(strict_types=1);

namespace Modules\Media\Services;

use Illuminate\Support\Facades\Storage;
use Spatie\QueueableAction\QueueableAction;

final class MediaStorageService
{
    use QueueableAction;

    public function optimizeStorage(): void
    {
        // Pulizia file temporanei
        $this->cleanupTempFiles();

        // Ottimizzazione storage
        $this->optimizeMediaFiles();

        // Deduplicazione
        $this->deduplicateFiles();
    }

    private function cleanupTempFiles(): void
    {
        $tempFiles = Storage::files('temp');

        collect($tempFiles)
            ->filter(fn($file) =>
                Storage::lastModified($file) < now()->subDay()->timestamp
            )
            ->each(fn($file) => Storage::delete($file));
    }

    private function optimizeMediaFiles(): void
    {
        $mediaFiles = Storage::allFiles('media');

        collect($mediaFiles)
            ->filter(fn($file) => $this->shouldOptimize($file))
            ->each(fn($file) => $this->optimizeFile($file));
    }

    private function shouldOptimize(string $file): bool
    {
        $size = Storage::size($file);
        $type = Storage::mimeType($file);

        return $size > 1024 * 1024 && // > 1MB
               str_starts_with($type, 'image/');
    }
}
```

## Metriche di Performance

### Obiettivi
- Tempo elaborazione immagine: < 2s
- Cache hit rate: > 90%
- Spazio storage ottimizzato: -30%
- Tempo caricamento media: < 1s

### Monitoraggio
```php
// In: Providers/MediaServiceProvider.php
private function setupPerformanceMonitoring(): void
{
    // Monitoring elaborazione
    Event::listen(MediaProcessing::class, function ($event) {
        $start = microtime(true);

        return function () use ($start) {
            $duration = microtime(true) - $start;

            if ($duration > 2.0) { // 2 secondi
                Log::channel('media_performance')
                    ->warning('Elaborazione media lenta', [
                        'path' => $event->path,
                        'duration' => $duration
                    ]);
            }

            Metrics::timing('media.processing', $duration * 1000);
        };
    });

    // Monitoring storage
    Event::listen(MediaStored::class, function ($event) {
        $size = Storage::size($event->path);

        Metrics::gauge('media.storage', $size, [
            'type' => Storage::mimeType($event->path)
        ]);
    });
}
```

## Piano di Implementazione

### Fase 1 (Immediata)
- Implementare elaborazione asincrona
- Ottimizzare caching
- Migliorare gestione storage

### Fase 2 (Medio Termine)
- Implementare CDN
- Ottimizzare compressione
- Migliorare resilienza

### Fase 3 (Lungo Termine)
- Implementare sharding
- Ottimizzare distribuzione
- Migliorare scalabilità

## Note Tecniche Aggiuntive

### 1. Configurazione Media
```php
// In: config/media.php
return [
    'processing' => [
        'max_width' => env('MEDIA_MAX_WIDTH', 2000),
        'max_height' => env('MEDIA_MAX_HEIGHT', 2000),
        'quality' => env('MEDIA_QUALITY', 85),
        'formats' => ['jpg', 'png', 'webp']
    ],
    'cache' => [
        'ttl' => env('MEDIA_CACHE_TTL', 604800),
        'versions' => env('MEDIA_CACHE_VERSIONS', 3)
    ],
    'storage' => [
        'temp_ttl' => env('MEDIA_TEMP_TTL', 86400),
        'dedup_enabled' => env('MEDIA_DEDUP_ENABLED', true)
    ]
];
```

### 2. Ottimizzazione Immagini
```php
// In: Services/ImageOptimizer.php
declare(strict_types=1);

namespace Modules\Media\Services;

use Spatie\ImageOptimizer\OptimizerChainFactory;
use Spatie\QueueableAction\QueueableAction;

final class ImageOptimizer
{
    use QueueableAction;

    public function optimize(string $path): void
    {
        $optimizerChain = OptimizerChainFactory::create();

        $optimizerChain
            ->setTimeout(60)
            ->useLogger(Log::channel('media_optimization'))
            ->optimize($path);
    }

    public function optimizeMultiple(array $paths): void
    {
        collect($paths)
            ->chunk(10)
            ->each(fn($chunk) =>
                dispatch(new OptimizeImagesJob($chunk))
                    ->onQueue('media-optimization')
            );
    }
}
```

### 3. Gestione Versioni
```php
// In: Models/Media.php
declare(strict_types=1);

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

final class Media extends Model
{
    protected $casts = [
        'metadata' => 'array',
        'transformations' => 'array'
    ];

    public function addVersion(array $transformations): self
    {
        $this->versions = collect($this->versions ?? [])
            ->push([
                'transformations' => $transformations,
                'path' => $this->generateVersionPath($transformations),
                'created_at' => now()
            ])
            ->sortByDesc('created_at')
            ->take(config('media.cache.versions'))
            ->values()
            ->all();

        $this->save();

        return $this;
    }

    private function generateVersionPath(array $transformations): string
    {
        return sprintf(
            '%s_%s.%s',
            pathinfo($this->path, PATHINFO_FILENAME),
            md5(serialize($transformations)),
            pathinfo($this->path, PATHINFO_EXTENSION)
        );
    }
}
### Versione HEAD

```
## Collegamenti tra versioni di bottlenecks_detailed.md
* [bottlenecks_detailed.md](../../../xot/docs/bottlenecks_detailed.md)
* [bottlenecks_detailed.md](../../../job/docs/bottlenecks_detailed.md)
* [bottlenecks_detailed.md](../../../media/docs/bottlenecks_detailed.md)

### Versione Incoming

```

---

```
---
---


---

## Fonte: `docs/bottlenecks.md`

---
issues: []
discussions: []
title: "Colli di Bottiglia e Soluzioni - Modulo Media"
module: "Media"
type: concept
tags: [bottlenecks]
created: 2026-07-14
updated: 2026-07-14
qmd: "bottlenecks"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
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
use Intervention\Image\Facades\Image;

class ProcessImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $mediaId;
    protected $formats;

    public function __construct($mediaId, array $formats = [])
    {
        $this->mediaId = $mediaId;
        $this->formats = $formats ?: config('media.formats');
        $this->queue = 'media';
    }

    public function handle()
    {
        $media = Media::findOrFail($this->mediaId);
        $originalPath = storage_path('app/public/' . $media->path);

        if (!file_exists($originalPath)) {
            return;
        }

        foreach ($this->formats as $format => $dimensions) {
            $this->processFormat($media, $format, $dimensions, $originalPath);
        }

        // Aggiorna lo stato del media
        $media->update(['status' => 'processed']);
    }

    protected function processFormat($media, $format, $dimensions, $originalPath)
    {
        $width = $dimensions['width'] ?? null;
        $height = $dimensions['height'] ?? null;
        $quality = $dimensions['quality'] ?? 90;

        $formatPath = $this->getFormatPath($media->path, $format);
        $fullPath = storage_path('app/public/' . $formatPath);

        // Crea la directory se non esiste
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        // Elabora l'immagine
        $image = Image::make($originalPath);

        if ($width && $height) {
            $image->fit($width, $height);
        } elseif ($width) {
            $image->widen($width, function ($constraint) {
                $constraint->upsize();
            });
        } elseif ($height) {
            $image->heighten($height, function ($constraint) {
                $constraint->upsize();
            });
        }

        $image->save($fullPath, $quality);

        // Salva il percorso del formato nel database
        $media->formats()->updateOrCreate(
            ['format' => $format],
            ['path' => $formatPath]
        );
    }

    protected function getFormatPath($originalPath, $format)
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_' . $format . '.' . $pathInfo['extension'];
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Media;
use Modules\Media\Jobs\ProcessImage;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('media', 'public');

        // Salva il record nel database con stato 'pending'
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }

    public function status($id)
    {
        $media = Media::with('formats')->findOrFail($id);

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => $media->status,
            'formats' => $media->formats->pluck('path', 'format'),
        ]);
    }
}
```

3. **Creare un Modello per i Formati**

```php
// In Modules\Media\Models\MediaFormat.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFormat extends Model
{
    protected $fillable = [
        'media_id', 'format', 'path',
    ];

    public function media()
    {
        return $this->belongsTo(Media::class);
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'status',
    ];

    public function formats()
    {
        return $this->hasMany(MediaFormat::class);
    }

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }
}
```

5. **Configurare le Code**

```php
// In config/queue.php
'connections' => [
    // ...
    'database' => [
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
    ],
],
```

6. **Creare un Worker Dedicato per le Immagini**

```bash

# Supervisor config (/etc/supervisor/conf.d/laravel-media-worker.conf)
[program:laravel-media-worker]
process_name=%(program_name)s_%(process_num)02d
command=php artisan queue:work database --queue=media --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=storage/logs/media-worker.log
```

7. **Implementare Interfaccia per Monitoraggio Stato**

```javascript
// In resources/js/components/MediaUploader.vue
<template>
  <div>
    <input type="file" @change="uploadFile" />
    <div v-if="uploading">Uploading...</div>
    <div v-if="processing">
      Processing image...
      <button @click="checkStatus">Check Status</button>
    </div>
    <div v-if="processed">
      <img :src="thumbnailUrl" alt="Thumbnail" />
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      uploading: false,
      processing: false,
      processed: false,
      mediaId: null,
      thumbnailUrl: null,
    };
  },
  methods: {
    async uploadFile(event) {
      const file = event.target.files[0];
      if (!file) return;

      this.uploading = true;

      const formData = new FormData();
      formData.append('file', file);

      try {
        const response = await axios.post('/api/media/upload', formData);
        this.mediaId = response.data.id;
        this.uploading = false;
        this.processing = true;

        // Controlla lo stato automaticamente dopo 5 secondi
        setTimeout(() => {
          this.checkStatus();
        }, 5000);
      } catch (error) {
        console.error('Upload failed', error);
        this.uploading = false;
      }
    },
    async checkStatus() {
      if (!this.mediaId) return;

      try {
        const response = await axios.get(`/api/media/${this.mediaId}/status`);

        if (response.data.status === 'processed') {
          this.processing = false;
          this.processed = true;
          this.thumbnailUrl = `/storage/${response.data.formats.thumbnail}`;
        } else {
          // Ricontrolla dopo 3 secondi
          setTimeout(() => {
            this.checkStatus();
          }, 3000);
        }
      } catch (error) {
        console.error('Status check failed', error);
      }
    },
  },
};
</script>
```

## 2. Storage Inefficiente

### Problema
Il modulo Media memorizza tutti i file in un'unica directory, causando problemi di performance con l'aumentare del numero di file.

### Impatto
- Rallentamento delle operazioni di filesystem con molti file
- Difficoltà nella gestione e backup dei file
- Problemi di scalabilità con l'aumentare dei media

### Soluzione Passo-Passo

1. **Implementare una Struttura di Directory Gerarchica**

```php
// In Modules\Media\Services\MediaStorageService.php
namespace Modules\Media\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaStorageService
{
    public function store(UploadedFile $file, $directory = 'media')
    {
        // Genera un nome file unico
        $filename = $this->generateFilename($file);

        // Crea una struttura di directory basata sulla data
        $datePath = date('Y/m/d');
        $relativePath = "{$directory}/{$datePath}";

        // Salva il file
        $path = $file->storeAs($relativePath, $filename, 'public');

        return $path;
    }

    protected function generateFilename(UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $uniqueId = Str::random(10);

        return "{$name}_{$uniqueId}.{$extension}";
    }
}
```

2. **Modificare il Controller di Upload**

```php
// In Modules\Media\Http\Controllers\MediaController.php
use Modules\Media\Services\MediaStorageService;

class MediaController extends Controller
{
    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        $this->mediaStorage = $mediaStorage;
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
        ]);

        $file = $request->file('file');

        // Utilizza il servizio di storage
        $path = $this->mediaStorage->store($file);

        // Salva il record nel database
        $media = Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'pending',
        ]);

        // Dispatch del job per l'elaborazione asincrona
        ProcessImage::dispatch($media->id)->onQueue('media');

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'status' => 'pending',
            'message' => 'Upload completato. L\'immagine sarà elaborata a breve.',
        ]);
    }
}
```

3. **Implementare Migrazione per Supportare la Nuova Struttura**

```php
// Crea una migrazione per aggiungere campi utili
php artisan make:migration add_metadata_to_media_table

// Implementazione
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetadataToMediaTable extends Migration
{
    public function up()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->json('metadata')->nullable()->after('size');
            $table->string('disk')->default('public')->after('path');
            $table->string('directory')->nullable()->after('disk');
            $table->string('filename')->nullable()->after('directory');
        });
    }

    public function down()
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['metadata', 'disk', 'directory', 'filename']);
        });
    }
}
```

4. **Aggiornare il Modello Media**

```php
// In Modules\Media\Models\Media.php
class Media extends Model
{
    protected $fillable = [
        'name', 'path', 'mime_type', 'size', 'metadata', 'disk', 'directory', 'filename', 'status',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // ...

    public function getUrl($format = null)
    {
        if (!$format) {
            return asset('storage/' . $this->path);
        }

        $format = $this->formats()->where('format', $format)->first();

        if (!$format) {
            return asset('storage/' . $this->path);
        }

        return asset('storage/' . $format->path);
    }

    public function setMetadataAttribute($value)
    {
        $this->attributes['metadata'] = json_encode($value);
    }

    public function getMetadataAttribute($value)
    {
        return json_decode($value, true);
    }
}
```

5. **Implementare un Comando per Migrare i File Esistenti**

```php
// In Modules\Media\Console\Commands\ReorganizeMediaFiles.php
namespace Modules\Media\Console\Commands;

use Illuminate\Console\Command;
use Modules\Media\Models\Media;
use Modules\Media\Services\MediaStorageService;
use Illuminate\Support\Facades\Storage;

class ReorganizeMediaFiles extends Command
{
    protected $signature = 'media:reorganize {--chunk=100}';

    protected $description = 'Reorganize media files into a hierarchical structure';

    protected $mediaStorage;

    public function __construct(MediaStorageService $mediaStorage)
    {
        parent::__construct();
        $this->mediaStorage = $mediaStorage;
    }

    public function handle()
    {
        $chunkSize = $this->option('chunk');

        Media::where('directory', null)
            ->chunkById($chunkSize, function ($medias) {
                foreach ($medias as $media) {
                    $this->reorganizeMedia($media);
                }
            });

        $this->info('Media files reorganized successfully.');
    }

    protected function reorganizeMedia(Media $media)
    {
        $oldPath = $media->path;

        if (!Storage::disk('public')->exists($oldPath)) {
            $this->warn("File not found: {$oldPath}");
            return;
        }

        // Crea nuova struttura di directory basata sulla data di creazione
        $datePath = $media->created_at->format('Y/m/d');
        $directory = "media/{$datePath}";

        // Genera un nuovo nome file
        $filename = pathinfo($oldPath, PATHINFO_BASENAME);
        $newPath = "{$directory}/{$filename}";

        // Crea la directory se non esiste
        Storage::disk('public')->makeDirectory($directory);

        // Sposta il file
        if (Storage::disk('public')->move($oldPath, $newPath)) {
            // Aggiorna il record nel database
            $media->update([
                'path' => $newPath,
                'directory' => $directory,
                'filename' => $filename,
            ]);

            $this->info("Moved: {$oldPath} -> {$newPath}");
        } else {
            $this->error("Failed to move: {$oldPath}");
        }
    }
}
```

## 3. Caricamento Inefficiente di Gallerie di Immagini

### Problema
Il modulo Media carica tutte le immagini di una galleria contemporaneamente, causando tempi di caricamento lunghi per gallerie con molte immagini.

### Impatto
- Tempi di caricamento pagina elevati per gallerie con molte immagini
- Utilizzo eccessivo di banda
- Esperienze utente degradate su dispositivi mobili

### Soluzione Passo-Passo

1. **Implementare Caricamento Lazy per Gallerie**

```php
// In Modules\Media\Http\Controllers\GalleryController.php
namespace Modules\Media\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Media\Models\Gallery;

class GalleryController extends Controller
{
    public function show($id)
    {
        $gallery = Gallery::with(['media' => function ($query) {
            $query->select('id', 'name', 'path', 'mime_type')
                  ->where('status', 'processed')
                  ->orderBy('position')
                  ->limit(12); // Carica solo le prime 12 immagini
        }])->findOrFail($id);

        return view('media::galleries.show', compact('gallery'));
    }

    public function loadMore(Request $request, $id)
    {
        $request->validate([
            'offset' => 'required|integer|min:0',
            'limit' => 'required|integer|min:1|max:24',
        ]);

        $offset = $request->input('offset');
        $limit = $request->input('limit');

        $gallery = Gallery::findOrFail($id);

        $media = $gallery->media()
            ->select('id', 'name', 'path', 'mime_type')
            ->where('status', 'processed')
            ->orderBy('position')
            ->offset($offset)
            ->limit($limit)
            ->get();

        return response()->json([
            'media' => $media->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'thumbnail' => $item->getUrl('thumbnail'),
                    'medium' => $item->getUrl('medium'),
                    'large' => $item->getUrl('large'),
                ];
            }),
            'has_more' => $gallery->media()->count() > ($offset + $limit),
        ]);
    }
}
```

2. **Implementare Interfaccia Frontend con Lazy Loading**

```javascript
// In resources/js/components/Gallery.vue
<template>
  <div class="gallery">
    <div class="gallery-grid">
      <div v-for="item in items" :key="item.id" class="gallery-item">
        <img
          :data-src="item.thumbnail"
          class="lazyload"
          :alt="item.name"
          @click="openLightbox(item)"
        />
      </div>
    </div>

    <div v-if="hasMore" class="load-more">
      <button @click="loadMore" :disabled="loading">
        {{ loading ? 'Loading...' : 'Load More' }}
      </button>
    </div>

    <div v-if="lightbox.open" class="lightbox">
      <button class="close" @click="closeLightbox">&times;</button>
      <img :src="lightbox.current.large" :alt="lightbox.current.name" />
    </div>
  </div>
</template>

<script>
export default {
  props: {
    galleryId: {
      type: Number,
      required: true
    },
    initialItems: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      items: this.initialItems,
      offset: this.initialItems.length,
      limit: 12,
      hasMore: true,
      loading: false,
      lightbox: {
        open: false,
        current: null
      }
    };
  },
  mounted() {
    // Inizializza lazysizes
    if (window.lazySizes) {
      window.lazySizes.init();
    }
  },
  methods: {
    async loadMore() {
      if (this.loading) return;

      this.loading = true;

      try {
        const response = await axios.get(`/api/galleries/${this.galleryId}/load-more`, {
          params: {
            offset: this.offset,
            limit: this.limit
          }
        });

        this.items = [...this.items, ...response.data.media];
        this.offset += response.data.media.length;
        this.hasMore = response.data.has_more;

        // Reinizializza lazysizes per le nuove immagini
        this.$nextTick(() => {
          if (window.lazySizes) {
            window.lazySizes.autoSizer.checkElems();
          }
        });
      } catch (error) {
        console.error('Failed to load more images', error);
      } finally {
        this.loading = false;
      }
    },
    openLightbox(item) {
      this.lightbox.current = item;
      this.lightbox.open = true;

      // Disabilita lo scroll della pagina
      document.body.style.overflow = 'hidden';
    },
    closeLightbox() {
      this.lightbox.open = false;
      this.lightbox.current = null;

      // Riabilita lo scroll della pagina
      document.body.style.overflow = '';
    }
  }
};
</script>
```

3. **Aggiungere Script Lazy Loading**

```html
<!-- In layouts/app.blade.php -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>
```

4. **Ottimizzare il Modello Gallery**

```php
// In Modules\Media\Models\Gallery.php
namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'name', 'description', 'slug',
    ];

    public function media()
    {
        return $this->belongsToMany(Media::class, 'gallery_media')
            ->withPivot('position')
            ->orderBy('position');
    }

    public function getCoverImage()
    {
        return $this->media()
            ->where('status', 'processed')
            ->orderBy('pivot_position')
            ->first();
    }

    public function getCoverUrl($format = 'medium')
    {
        $cover = $this->getCoverImage();

        if (!$cover) {
            return asset('images/no-image.jpg');
        }

        return $cover->getUrl($format);
    }
}
```

## Conclusione

Implementando queste soluzioni, il modulo Media potrà superare i principali colli di bottiglia e migliorare significativamente le performance dell'applicazione. È consigliabile implementare le soluzioni in modo incrementale, misurando l'impatto di ciascuna modifica per garantire miglioramenti effettivi.

## Collegamenti
- [Roadmap Principale](domain-04.md)
- [Sintesi Colli di Bottiglia](../../../docs/performance_bottlenecks.md)
- [Best Practices](../xot/docs/best-practices.md)
- [Struttura Moduli](../xot/docs/module_structure.md)

## Collegamenti tra versioni di BOTTLENECKS.md
* [BOTTLENECKS.md](../../../xot/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../user/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../media/docs/bottlenecks.md)
* [BOTTLENECKS.md](../../../cms/docs/bottlenecks.md)

## Collegamenti tra versioni di bottlenecks.md
* [bottlenecks.md](../../../../bashscripts/docs/bottlenecks.md)
* [bottlenecks.md](../../chart/docs/bottlenecks.md)
* [bottlenecks.md](../../Chart/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-a.md#bottlenecks-162feaeb51)
* [bottlenecks.md](../../Gdpr/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../xot/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../dental/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/bottlenecks.md)
* [bottlenecks.md](../../User/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/bottlenecks.md)
* [bottlenecks.md](../../ui/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/bottlenecks.md)
* [bottlenecks.md](../../Lang/docs/performance/bottlenecks.md)
* [bottlenecks.md](../../Job/docs/wiki/reference/raccolta-interfaccia.md#bottlenecks-47e430327f)
* [bottlenecks.md](domain-04.md)
* [bottlenecks.md](../../Activity/docs/bottlenecks.md)
* [bottlenecks.md](../../patient/docs/roadmap/bottlenecks.md)
* [bottlenecks.md](../../Cms/docs/bottlenecks.md)


---

## Fonte: `docs/case-sensitivity-rules.md`

---
issues: []
discussions: []
title: "Case Sensitivity Rules - Media Module"
module: "Media"
type: rule
tags: [case, sensitivity, rules]
created: 2026-07-14
updated: 2026-07-14
qmd: "case sensitivity rules"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Case Sensitivity Rules - Media Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File Rimossi da Media Module

I seguenti file sono stati eliminati perché violavano le regole:

```
✗ Removed: tests/Filament/Resources/mediaconvertresourcetest.php
✓ Kept:    tests/Filament/Resources/MediaConvertResourceTest.php
```

## Convenzioni

### Test Files (Filament Resources)
- **Formato**: PascalCase
- **Esempio**: `MediaConvertResourceTest.php`
- ❌ **Errato**: `mediaconvertresourcetest.php`

## Update Log

- **[DATE]**: Removed `mediaconvertresourcetest.php` duplicate

---

## Fonte: `docs/code-redundancy-audit.md`

---
qmd: "code redundancy audit"
issues: []
discussions: []
title: "Code redundancy audit — Media"
type: source
status: draft
tags: [code-audit, redundancy, dry, second-brain, module]
created: "2026-05-26"
updated: "2026-05-26"
owner: "Media"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/150"
---

# Code redundancy audit — Media

## Scopo

Ridurre rumore, duplicazione e ambiguita' nel codice di questo module, senza perdere conoscenza storica.

## Metriche

| Voce | Valore |
|---|---:|
| File PHP analizzati | 109 |
| Rischio ridondanza | high |
| Basename duplicati locali | 3 |
| Hash normalizzati duplicati cross-owner | 3 |
| Class/trait/interface name ripetuti nel monorepo | 11 |
| File grandi >=350 righe | 4 |
| File PHP con marker Git | 0 |

## Evidenze

### Basename duplicati locali
- `AddAttachmentAction.php` x2
- `MediaRelationManager.php` x2
- `AwsTest.php` x2

### File grandi
- `app/Filament/Clusters/Test/Pages/S3Test.php`: 835 righe
- `app/Filament/Clusters/Test/Pages/AwsTest.php`: 519 righe
- `app/Filament/Infolists/VideoEntry.php`: 448 righe
- `app/Models/Media.php`: 356 righe

### Nomi classe ripetuti
- `RouteServiceProvider`
- `EventServiceProvider`
- `extends`
- `BaseModel`
- `Dashboard`
- `AdminPanelProvider`
- `AddAttachmentAction`
- `Test`
- `MediaRelationManager`
- `SvgExistsAction`
- `wit`

## Consigli

- Unificare codice uguale in classi base Xot, trait o action riusabili.
- Prima di estrarre astrazioni, verificare se la duplicazione rappresenta differenze di dominio reali.
- Spostare decisioni stabili nel wiki owner; lasciare nei docs solo puntatori DRY.

## Dubbi e perplessita

- Alcuni duplicati possono essere intenzionali per isolamento modulare.
- I file grandi non sono automaticamente sbagliati: sono priorita' di review, non condanne.
- Evitare refactor globali senza test o issue dedicata.

## Zen, politica, religione, filosofia

- Zen: togliere il superfluo prima di inventare architettura.
- Politica: ogni modulo deve custodire il proprio confine; la base comune non deve diventare dominio nascosto.
- Religione: DRY e KISS sono dogmi utili solo se servono lo scopo.
- Filosofia: il codice e' memoria operativa; la documentazione spiega perche' esiste.

## Second Brain 2026 — note operative

- Markdown locale + Git restano la base piu' portabile: gli agenti leggono/scrivono file senza database esterni.
- AGENTS.md/SKILL.md devono restare manifest leggeri, con YAML/front matter e routing on-demand.
- I descrittori architetturali navigabili riducono i passi di localizzazione: ogni owner dovrebbe avere mappa scopo -> file chiave.
- AI utile = recupero mirato, non pre-caricamento: report atomici, QMD, issue e log.

## Prossimo passo

Aprire issue mirata per i primi 3 file grandi o per il duplicato cross-owner piu' evidente, poi validare con PHPStan/PHPMD/PHPInsights se si modifica codice.


---

## Fonte: `docs/competitors-1.md`

---
issues: []
discussions: []
title: "Competitors 1"
module: "Media"
type: concept
tags: [competitors, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "competitors 1"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
https://github.com/outer-web/filament-image-library


---

## Fonte: `docs/configuration.md`

---
issues: []
discussions: []
title: "Configuration"
module: "Media"
type: concept
tags: [configuration]
created: 2026-07-14
updated: 2026-07-14
qmd: "configuration"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Configuration

---

## Fonte: `docs/conflict-resolution-convertvideobymediaconvertaction.md`

---
issues: []
discussions: []
title: "Risoluzione Conflitti ConvertVideoByMediaConvertAction.php"
module: "Media"
type: concept
tags: [conflict, resolution, convertvideobymediaconvertaction]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict resolution convertvideobymediaconvertaction"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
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
2. **Best practice PHPStan**: Le annotazioni specifiche sono preferibili a quelle generiche
3. **Manutenibilità**: L'annotazione specifica rende più chiaro quale tipo di errore viene soppresso
4. **Coerenza con progetto**: Il progetto Laraxot PTVX preferisce annotazioni PHPStan specifiche
5. **Debugging**: In caso di problemi, è più facile capire cosa viene ignorato

### Vantaggi della Versione HEAD
- Annotazione più precisa e mirata
- Migliore documentazione del codice
- Facilita la manutenzione futura
- Coerente con le best practice PHPStan

### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con l'annotazione specifica `@phpstan-ignore method.notFound`.

## Codice Finale
```php
// @phpstan-ignore method.notFound
FFMpeg::fromDisk($data->disk)
    ->open($data->file)
    ->export()
    ->onProgress(function (float $percentage, float $remaining, float $rate) use ($record): void {
        $record->update([
            'percentage' => $percentage,
            'remaining' => $remaining,
            'rate' => $rate,
        ]);
    })
    ->addFilter('-preset', 'ultrafast')
```

## Note Tecniche
- Il metodo `FFMpeg::fromDisk()` potrebbe non essere riconosciuto da PHPStan a causa di dynamic method calls
- L'annotazione specifica `method.notFound` è la soluzione più appropriata
- Nessun impatto sulla funzionalità, solo miglioramento della qualità del codice

## Pattern Identificato
**Pattern**: Preferire annotazioni PHPStan specifiche (`method.notFound`, `property.nonObject`, ecc.) invece di annotazioni generiche (`@phpstan-ignore-next-line`)

**Anti-pattern**: Uso di annotazioni generiche quando sono disponibili annotazioni specifiche

## Collegamenti
- [Media Module Documentation](module_media.md)
- [FFMpeg Integration Guide](ffmpeg_integration.md)
- [PHPStan Fixes Documentation](phpstan_fixes.md)
- [Root Conflict Resolution Guidelines](../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*
---
*Ultimo aggiornamento: giugno 2025*


---

## Fonte: `docs/conflict-resolution.md`

---
issues: []
discussions: []
title: "Conflict Resolution — Module Media"
module: "Media"
type: concept
tags: [conflict, resolution]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict resolution"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Conflict Resolution — Module Media

## Summary
- **Files resolved**: 9
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## PHP Files
- app/Actions/SaveAttachmentsAction.php
- app/Filament/Clusters/Test/Pages/S3Test.php

## Documentation Files
- README.md
- docs/dry-kiss-analysis.md
- docs/module-analysis.md
- docs/nestedset-migration-best-practices.md
- docs/quality-analysis.md
- docs/testing.md

## Config Files
- composer.json

## Backlinks
- [Root conflict resolution report](../../../../docs/conflict-resolution-report.md)

---

## Fonte: `docs/conflicts-analysis-1.md`

---
title: "conflicts analysis 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflicts analysis 1"
issues: []
discussions: []
module: theme
topic: conflicts-analysis-1
canonical: ../../../../Themes/docs/shared-components/conflicts-analysis.md
---

See canonical documentation: ../../../../Themes/docs/shared-components/conflicts-analysis.md


---

## Fonte: `docs/conflitti-merge-risolti.md`

---
issues: []
discussions: []
title: "Risoluzione dei Conflitti Git nel Modulo Media"
module: "Media"
type: concept
tags: [conflitti, merge, risolti]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflitti merge risolti"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Risoluzione dei Conflitti Git nel Modulo Media

## Panoramica

Questo documento descrive i conflitti di merge Git risolti nel modulo Media e fornisce esempi delle soluzioni adottate. La risoluzione dei conflitti è stata effettuata seguendo le linee guida generali del progetto, con particolare attenzione alla tipizzazione forte, alla documentazione completa e alla coerenza del codice.

## Collegamenti con la Documentazione Principale

Per una panoramica generale sulla risoluzione dei conflitti Git nel progetto, consultare:

- [Risoluzione Conflitti Git](../../../../../docs/risoluzione_conflitti_git.md)
- [Report completo di intervento](../../../../../docs/logs/conflict_resolution_report.md)
- [Gestione Git con Script Bash](../../../../../docs/bashscripts/gestione_git.md)

## Collegamenti alle Risoluzioni Specifiche

- [Risoluzione conflitto VideoEntry](./risoluzione_conflitti_video_entry.md)
- [Risoluzione conflitto MediaConvertResource](../../../../../docs/media_convert_resource_conflict.md)

## File Risolti

### 1. TemporaryUploadPathGenerator.php

**Problema**: Conflitto nella definizione dei metodi e nella gestione dei percorsi dei file temporanei.

**Soluzione**: È stata mantenuta l'implementazione più recente con percorsi basati su ID e prefissi configurabili, aggiungendo documentazione PHPDoc completa.

```php
/**
 * Ottiene un percorso base univoco per il media dato.
 *
 * @param \Modules\Media\Models\Media $media Il modello media per cui generare il percorso base
 */
protected function getBasePath(Media $media): string
{
    Assert::string($prefix = config('media-library.prefix', ''));
    Assert::string($id = $media->getKey());
    $key = md5($media->uuid.$id);

    if ($prefix !== '') {
        return $prefix.'/'.$key;
    }

    return $key;
}
```

### 2. ConvertVideoByMediaConvertAction.php

**Problema**: Conflitto nell'implementazione del metodo `execute()` con differenze nel ritorno della funzione e nella gestione delle notifiche.

**Soluzione**: È stata combinata l'implementazione che include le notifiche Filament con la documentazione PHPDoc completa e il controllo degli errori più dettagliato.

```php
/**
 * Esegue la conversione del video.
 *
 * @param ConvertData $data I dati di configurazione per la conversione
 * @param MediaConvert $record Il record MediaConvert che tiene traccia della conversione
 *
 * @throws \Exception Se il file non esiste o se mancano parametri essenziali
 *
 * @return string|null L'URL del file convertito o null in caso di errore
 */
public function execute(ConvertData $data, MediaConvert $record): ?string
{
    $starting_time = microtime(true);

    if (!$data->exists()) {
        throw new \Exception('Il file non esiste');
    }

    // Resto dell'implementazione...
}
```

### 3. MediaConvert.php

**Problema**: Conflitto nei metodi getter che accedono alle proprietà del media collegato.

**Soluzione**: È stata adottata la sintassi con l'operatore di accesso sicuro alle proprietà nullable (`?->`) per una maggiore leggibilità e robustezza, aggiungendo documentazione PHPDoc chiara.

```php
/**
 * Ottiene il disco di storage dal media collegato.
 */
public function getDiskAttribute(?string $value): ?string
{
    return $this->media?->disk;
}

/**
 * Ottiene il percorso del file originale dal media collegato.
 */
public function getFileAttribute(?string $value): ?string
{
    return $this->media?->id.'/'.$this->media?->file_name;
}
```

### 4. ConvertVideoByConvertDataAction.php

**Problema**: Conflitto nell'implementazione del metodo principale con differenze nella gestione dell'output e nelle notifiche.

**Soluzione**: È stata integrata la versione con le notifiche Filament e il tracciamento del progresso, mantenendo i controlli di validità più rigorosi.

### 5. SubtitleService.php

**Problema**: Conflitto nella modalità di aggiornamento del modello Eloquent nel metodo `upateModel()`. Le versioni in conflitto differivano nella gestione dell'assegnazione e nell'utilizzo di `tap($this->model)->update($up)`.

**Intento funzionale**: Garantire che il modello venga aggiornato in modo atomico e che l'istanza aggiornata venga sempre assegnata correttamente alla proprietà. L'obiettivo è mantenere la robustezza, evitare duplicazioni e assicurare coerenza con il resto della codebase.

**Decisione architetturale**: È stata adottata la versione che utilizza `tap($this->model)->update($up)`, eliminando linee ridondanti e mantenendo lo stile coerente. Questa scelta garantisce che l'oggetto model sia sempre aggiornato e pronto per un utilizzo successivo.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

```php
/**
 * @return array<int, array<string, float|int|string|mixed>>
 *
 * @psalm-return list{0?: array{sentence_i: int<0, max>, item_i: int<0, max>, start: float|int, end: float|int, time: string, text: mixed},...}
 */
public function getFromXml(): array
{
    // Implementazione...
}
```

**Problema**: Conflitto nella definizione dei tipi di ritorno PHPDoc per il metodo `getFromXml()` con diverse versioni di tipizzazione dei dati.

**Soluzione**: È stata adottata la versione con la tipizzazione più dettagliata e completa, preservando anche il commento psalm che fornisce informazioni più specifiche sulla struttura dell'array.

```php
/**
 * @return array<int, array{
 *  start: int,
 *  end: int,
 *  text: string,
 * }>
 *
 * @psalm-return array<int, array{
 *  start: int,
 *  end: int,
 *  text: string,
 * }>
 */
public function getFromXml($xmlFile)
{
    // Implementazione...
}
```

### 6. ConvertVideoAction.php

**Problema**: Conflitto nella gestione degli import e nella struttura del metodo execute. Le versioni in conflitto differivano nell'ordine degli import e nella presenza di linee vuote superflue tra i blocchi di codice.

**Intento funzionale**: Garantire chiarezza e leggibilità, mantenendo la coerenza con il resto del modulo e assicurando che la logica di conversione video sia atomica e facilmente manutenibile.

**Decisione architetturale**: È stata adottata la versione che mantiene gli import ordinati e privi di duplicazioni, eliminando linee vuote inutili e assicurando che la logica del metodo sia compatta e leggibile. Nessuna modifica funzionale è stata introdotta, ma solo miglioramenti di stile e mantenibilità.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

### 6. VideoStream.php

**Problema**: Conflitto nella modalità di restituzione del percorso del file convertito. Le versioni in conflitto differivano nell'utilizzo di `Storage::disk()->url()` vs `Storage::disk()->path()`.

**Intento funzionale**: Standardizzare la modalità di restituzione dei percorsi file in tutto il modulo Media.

**Decisione architetturale**: È stata adottata la versione che utilizza `Storage::disk($disk_mp4)->path($file_new)` per mantenere coerenza con le altre azioni di conversione e per evitare la generazione di URL quando non necessaria.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

### 7. VideoStream.php

**Problema**: Conflitto nella costruzione e inizializzazione del servizio VideoStream, con differenze nell'implementazione delle tipizzazioni e nel metodo di ottenere il MIME type.

**Soluzione**: È stata adottata la versione più robusta che determina il MIME type in base all'estensione del file anziché utilizzare il metodo `mimeType()` di Laravel. Questo approccio è più efficiente e riduce la dipendenza da metodi esterni potenzialmente instabili.

```php
/**
 * Initialize the video stream.
 *
 * @param  string $disk  The disk storage name
 * @param  string $path  The path to the video file
 *
 * @throws Exception If the file does not exist or other errors
 */
public function __construct(string $disk, string $path)
{
    $filesystem = Storage::disk($disk);

    if (! $filesystem->exists($path)) {
        throw new Exception("File does not exist at path: {$path}");
    }

    // Determina il MIME type in base all'estensione del file
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = $this->mimeTypes[$extension] ?? 'application/octet-stream';

    // Resto dell'implementazione...
}
```

### 8. MediaResource.php

**Problema**: Conflitto nella struttura dello schema del form per la risorsa Media, con differenze nell'uso di chiavi nominate vs componenti Filament direttamente.

**Soluzione**: È stata adottata la versione più moderna e conforme alle convenzioni Filament, utilizzando i componenti direttamente senza chiavi nominate, mantenendo l'icona di navigazione e le funzionalità complete.

```php
protected static ?string $model = Media::class;
protected static ?string $navigationIcon = 'fas-photo-film';

/**
 * @return array<string, \Filament\Forms\Components\Component>
 */
public static function getFormSchema(): array
{
    return [
        FileUpload::make('file')
            ->hint(static::trans('fields.file_hint'))
            ->storeFileNamesIn('original_file_name')
            ->visibility('private')
            ->required()
            ->columnSpanFull(),
        Radio::make('attachment_type'),
        TextInput::make('name')
            ->translateLabel()
            ->hint(static::trans('fields.name.hint'))
            ->autocomplete(false)
            ->maxLength(255)
            ->columnSpanFull(),
    ];
}
```

### 9. test.blade.php

**Problema**: Conflitto nelle variabili utilizzate nel template Blade per accedere alle proprietà degli oggetti, con errori di sintassi nelle proprietà.

**Soluzione**: È stata adottata la versione che utilizza correttamente le proprietà dell'oggetto con il riferimento `->id` invece della versione incompleta `->` che causava errori di sintassi.

```blade
<h4>[{{ $change_cat->id }}]{{ $change_cat->title }}</h4>
@foreach ($changes->where('id_cat', $change_cat->id) as $change)
    <h5>[{{ $change->id }}]{{ $change->title }}</h5>

    <div class="btn-group btn-group-toggle">
        <x-filament-forms::field-wrapper.label class="btn btn-danger">
            <input type="radio" wire:model="qty.{{ $change_cat->id }}.{{ $change->id }}"
                name="qty[{{ $change_cat->id }}][{{ $change->id }}]" autocomplete="off" value="-1">
            @if (isset($qty[$change_cat->id][$change->id]) && $qty[$change_cat->id][$change->id] == -1)
                [-]
            @else
                -
            @endif
        </label>
        <!-- Resto dell'implementazione... -->
    </div>
@endforeach
```

### 10. MediaConvertResource.php

**Problema**: Conflitto tra tre versioni della stessa risorsa Filament, con differenze nell'implementazione dello schema del form e nella navigazione.

**Soluzione**: È stata adottata la versione che segue le best practice Filament più recenti, unendo la completezza della documentazione PHPDoc di una versione con la struttura moderna della definizione del form dell'altra versione.

```php
protected static ?string $model = MediaConvert::class;
protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

/**
 * Restituisce lo schema del form per la risorsa MediaConvert.
 * @return array<int, \Filament\Forms\Components\Component>
 */
public static function getFormSchema(): array
{
    return [
        Radio::make('format')
            ->options([
                'webm' => 'webm',
                // 'webm02' => 'webm02',
            ])
            ->inline()
            ->inlineLabel(false),
        Radio::make('codec_video')
            ->options([
                'libvpx-vp9' => 'libvpx-vp9',
                'libvpx-vp8' => 'libvpx-vp8',
            ])
            ->inline()
            ->inlineLabel(false),
        // Resto dell'implementazione...
    ];
}
```

Per dettagli completi sulla risoluzione di MediaConvertResource, vedere [documentazione dedicata](../../../../../docs/media_convert_resource_conflict.md).

### 11. Merge.php

**Problema**: Conflitti storici nella gestione dei driver di Intervention Image, nella modalità di composizione delle immagini e nella gestione dei parametri di input/output.

**Intento funzionale**: Garantire una composizione orizzontale delle immagini robusta, efficiente e compatibile con la pipeline Media, mantenendo la massima leggibilità e manutenibilità del codice.

**Decisione architetturale**: È stata adottata la versione che utilizza il driver Gd di Intervention Image, con gestione esplicita delle dimensioni della canvas e posizionamento progressivo delle immagini. La soluzione mantiene la compatibilità con l'ecosistema Laravel e assicura la massima chiarezza del flusso di composizione.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

---

**Collegamento bidirezionale:** questo file è referenziato anche nella documentazione principale in `/docs/risoluzione_conflitti_git.md`.

### 10. VideoEntry.php

**Decisione architetturale**: È stata adottata la versione che utilizza il driver Gd di Intervention Image, con gestione esplicita delle dimensioni della canvas e posizionamento progressivo delle immagini. La soluzione mantiene la compatibilità con l'ecosistema Laravel e assicura la massima chiarezza del flusso di composizione.

Per approfondimenti generali sulle strategie di risoluzione dei conflitti, fare riferimento alla [documentazione centrale](../../../../../docs/risoluzione_conflitti_git.md).

### 12. VideoEntry.php

**Problema**: Conflitto nell'implementazione del componente VideoEntry, con differenze nella gestione dei tipi e nella formattazione.

**Soluzione**: È stata adottata l'implementazione più robusta con controlli di tipo completi e documentazione dettagliata, mantenendo la coerenza stilistica senza linee vuote superflue. Per dettagli completi, vedere [documentazione dedicata](./risoluzione_conflitti_video_entry.md).

## Principi di Risoluzione Applicati

Nella risoluzione dei conflitti sono stati applicati i seguenti principi:

1. **Tipizzazione Forte**: Mantenere e migliorare la tipizzazione dei parametri e dei valori di ritorno.
2. **Documentazione Completa**: Aggiungere o preservare la documentazione PHPDoc dettagliata.
3. **Robustezza**: Preferire implementazioni che gestiscono correttamente i casi limite.
4. **Compatibilità**: Assicurare la compatibilità con il resto del sistema, in particolare con Filament.
5. **Modernità**: Adottare funzionalità moderne di PHP come l'operatore `?->`.
6. **Leggibilità**: Migliorare la leggibilità del codice con nomi descrittivi e commenti utili.

## Verifica e Test

Dopo la risoluzione, i file sono stati verificati con:

1. **Analisi Statica**: Esecuzione di PHPStan per identificare errori di tipo.
2. **Test Funzionali**: Verifica delle funzionalità principali tramite test manuali.

## Best Practices Future

Per prevenire o gestire meglio i conflitti Git in futuro:

1. **Lavoro su File Separati**: Evitare modifiche simultanee agli stessi file da parte di diversi sviluppatori.
2. **Pull Frequenti**: Aggiornare regolarmente la propria copia di lavoro con gli ultimi cambiamenti.
3. **Commit Piccoli e Frequenti**: Preferire commit più piccoli e ben documentati.
4. **Documentazione**: Documentare le decisioni prese durante la risoluzione dei conflitti.
5. **Standardizzazione**: Seguire le convenzioni di codice e documentazione del progetto.

## Riferimenti

- [Documentazione Laravel FFMpeg](https://github.com/protonemedia/laravel-ffmpeg)
- [PHP 8.x Nullsafe Operator](https://www.php.net/manual/en/migration80.new-features.php#migration80.new-features.nullsafe-operator)

- [PHPStan Documentation](https://phpstan.org/user-guide/getting-started)

## Conflitti nell'integrazione FFmpeg (15/06/2024)

I problemi di conflitto nei file relativi all'integrazione di FFmpeg erano principalmente legati a:

1. **Duplicazione di importazioni**: Diversi namespace erano importati più volte.
2. **Incoerenza nelle restituzioni**: Alcune azioni convertivano i path in URL, altre restituivano solo il path.
3. **Spazi bianchi e linee vuote eccessive**: Lo stile di codice era inconsistente.

### Azioni intraprese

#### 1. File `Merge.php`
- Rimossi duplicati delle importazioni
- Eliminati spazi e linee vuote eccessive
- Mantenuta una struttura coerente con il pattern utilizzato in altre azioni

#### 2. File `ConvertVideoAction.php`
- Ordinato e deduplicato le importazioni
- Standardizzato a `Storage::disk($disk_mp4)->path($file_new)` per coerenza
- Uniformato lo stile di codice

### Documentazione

Per maggiori dettagli, consultare il [documento dedicato alla risoluzione dei conflitti FFmpeg](risoluzione_conflitti_ffmpeg.md).

---

## Fonte: `docs/conversione-media.md`

---
issues: []
discussions: []
title: "Conversione Media"
module: "Media"
type: concept
tags: [conversione, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "conversione media"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Conversione Media

## Risorse Utili

### Conversione Video
- [Guida alla conversione video in Laravel](https://tobyokeke.com/how-to-convert-uploaded-videos-in-laravel-1d605baf5033)
- [Conversione di file video di grandi dimensioni con PHP FFmpeg](https://stackoverflow.com/questions/76302960/convert-large-video-files-with-php-ffmpeg)
- [Esempio di implementazione FFmpeg](https://gist.github.com/Nks/b3b1cd7398a560eda8ddb7e37901869e?permalink_comment_id=3450216)

### Streaming e Gestione File Temporanei
- [Gestione directory temporanee in Laravel](https://laravel-news.com/temporary-directory)

```php
use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalizzazione URL video e ottenimento filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Creazione directory temporanea e download file
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Elaborazione file
// ...

// Pulizia file temporaneo
$tmpFile->delete();
```

### AWS MediaConvert
- [Lambda Transcoder per AWS](https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js)

## Note Tecniche

### Filtri Audio
Per il rilevamento del volume audio:
```php
->addFilter(['-filter:a', 'volumedetect', '-f', 'null'])
```

---

## Fonte: `docs/convert.md`

---
issues: []
discussions: []
title: "Convert"
module: "Media"
type: concept
tags: [convert]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
https://tobyokeke.com/how-to-convert-uploaded-videos-in-laravel-1d605baf5033

https://stackoverflow.com/questions/76302960/convert-large-video-files-with-php-ffmpeg


->addFilter(['-filter:a', 'volumedetect', '-f', 'null'])




https://gist.github.com/Nks/b3b1cd7398a560eda8ddb7e37901869e?permalink_comment_id=3450216
---
https://gist.github.com/Nks/b3b1cd7398a560eda8ddb7e37901869e?permalink_comment_id=3450216


---

## Fonte: `docs/copilot-redundancy-audit.md`

---
issues: []
discussions: []
title: "Copilot Redundancy Audit"
module: "Media"
type: concept
tags: [copilot, redundancy, audit]
created: 2026-07-14
updated: 2026-07-14
qmd: "copilot redundancy audit"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
Copilot Redundancy Audit — 2026-05-25

Sintesi
- Presenza di file e documenti simili in molti moduli; suggerisce opportunità di consolidamento (es.: upload.txt, image.txt, README.md).

Raccomandazioni
- Centralizzare esempi di upload e gestione media in un documento condiviso e referenziarlo da ogni modulo.
- Standardizzare nomi e posizioni dei file docs per miglior ricerca automatica.

Autore: Copilot CLI

---

## Fonte: `docs/cosa-migliorare.md`

---
tags: [documentation]
created: 2026-09-26
issues: []
discussions: []
title: "Cosa migliorare: modulo Media"
type: report
module: Media
updated: 2026-09-01
qmd: "cosa migliorare media phpstan phpmd phpinsights coverage debito priorita"
---

# Cosa migliorare — modulo Media

Ogni affermazione qui sotto viene da un comando eseguito il 1 settembre 2026, dopo il
ripristino di `vendor/` a 330 pacchetti. Le misure precedenti a quella data giravano su
un autoloader dimezzato e non valgono.

## I numeri

| | |
|---|---:|
| Errori PHPStan (modulo isolato) | 0 |
| Rilievi PHPMD su `app/` | 171 |
| PHPInsights — Code | 91.8 % |
| PHPInsights — Architecture | 100 % |
| PHPInsights — Style | 90.1 % |
| File PHP | 243 |
| Casi di test | 314 |
| Casi di test per file | 1.29 |
| Coverage di riga | **mai misurata** |
| `@phpstan-ignore` | 0 |
| `TODO`/`FIXME`/`HACK` | 0 |
| File `.md` sotto `docs/` | 452 |

## Il quadro

Media è l'unico modulo con **`Architecture 100 %`**. È la prova che in questo
progetto la struttura pulita è raggiungibile, non un'aspirazione: qualcuno l'ha già fatta,
qui.

Restano **171 rilievi PHPMD** e nessun `coverage.md`. Il modulo che ha vinto sulla
struttura non ha ancora misurato quanto lo si esercita.

## Cosa fare, in ordine di resa

1. **Misurare la coverage e scriverla in `docs/coverage.md`.** Non è mai stata misurata: senza, "quanto è testato" è un'opinione.

## Come rifare ogni numero

```bash
cd laravel
php -d memory_limit=-1 ./vendor/bin/phpstan analyse Modules/Media
./tools/phpmd.sh Modules/Media/app     # non la root: aborta sulle classi anonime
./tools/phpinsights.sh Modules/Media
XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media/tests -c Modules/Media/phpunit.xml --coverage --min=0
```

Prima di fidarsi di qualunque numero: il tree deve essere fermo e `vendor/` completo.

```bash
/usr/bin/find Modules -newermt '-70 seconds' -type f | wc -l   # deve dare 0
php -r 'echo count(require "vendor/composer/autoload_classmap.php");'   # ~25358, non 13041
```

Quadro comparativo di tutte le unità: [`docs/quality-audit.md`](../../../../docs/quality-audit.md).



---

## Fonte: `docs/coverage.md`

---
title: "coverage"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "coverage"
issues: []
discussions: []
---

# Media Module Test Coverage

## Coverage Results

**Date**: [DATE]  
**Module**: Media  
**Status**: Tests pass but 0.00% per-module code coverage

## Test Execution Summary

- **Tests Passed**: 59
- **Tests Skipped**: 5
- **Assertions**: 122
- **Coverage (Modules/Media/app)**: 0.00% (0/2140 statements)

## Running Tests

```bash
./vendor/bin/pest Modules/Media/tests
```

## Running Coverage (Clover)

```bash
./vendor/bin/pest Modules/Media/tests --coverage-clover /tmp/media-clover.xml
```

## Compute per-module coverage

Filter the Clover report on `Modules/Media/app` and compute statement coverage:

```bash
python3 - <<'PY'
import xml.etree.ElementTree as ET
from pathlib import Path

root = ET.parse(Path('/tmp/media-clover.xml')).getroot()
covered = total = 0
for file_el in root.findall('.//file'):
    name = file_el.get('name') or ''
    if '/Modules/Media/app/' not in name:
        continue
    for line_el in file_el.findall('line'):
        if line_el.get('type') != 'stmt':
            continue
        total += 1
        if int(line_el.get('count') or '0') > 0:
            covered += 1

pct = (covered / total * 100) if total else 0.0
print(f'coverage_pct={pct:.2f}')
print(f'statements_covered={covered}')
print(f'statements_total={total}')
PY
```

## Notes

- The Media module test suite is now stable and reflects the actual runtime schema.
- Coverage is currently 0% because the executed tests do not hit code paths under `Modules/Media/app` that are counted as executable statements by the coverage driver.




---

## Fonte: `docs/custom-properties-guide.md`

---
issues: []
discussions: []
title: "Custom Properties — spatie/laravel-medialibrary"
module: "Media"
type: how-to
tags: [custom, properties, guide]
created: 2026-07-14
updated: 2026-07-14
qmd: "custom properties guide"
related:
  - "wiki/reference/raccolta-funzionalita-parte-b.md#webm-fb8ae4fe9f"
---
# Custom Properties — spatie/laravel-medialibrary

**Package**: [`spatie/laravel-medialibrary`](https://spatie.be/docs/laravel-medialibrary/v11/advanced-usage/using-custom-properties)
**Relation**: Conceptually similar to `spatie/laravel-schemaless-attributes` — both store JSON metadata

---

## Overview

Custom properties let you attach arbitrary metadata to media items as JSON. They are stored in the `custom_properties` column of the `media` table.

---

## Setting Custom Properties

```php
// During upload
$model->addMedia($pathToFile)
    ->withCustomProperties([
        'primary_color' => 'red',
        'category' => 'featured',
        'metadata' => ['width' => 1920, 'height' => 1080],
    ])
    ->toMediaCollection('images');

// After upload
$mediaItem = $model->getFirstMedia('images');
$mediaItem->setCustomProperty('primary_color', 'blue');
$mediaItem->save();

// Forget
$mediaItem->forgetCustomProperty('category');
$mediaItem->save();
```

---

## Getting Custom Properties

```php
// Single property
$color = $mediaItem->getCustomProperty('primary_color');

// With default
$category = $mediaItem->getCustomProperty('category', 'uncategorized');

// Dot notation for nested values
$width = $mediaItem->getCustomProperty('metadata.width');

// Check existence
if ($mediaItem->hasCustomProperty('primary_color')) {
    // ...
}
```

---

## Filtering by Custom Properties

```php
// Filter media collection by custom properties
$filteredMedia = $model->getMedia('images', ['primary_color' => 'red']);

// Filter with callback
$filteredMedia = $model->getMedia('images', function ($media) {
    return $media->getCustomProperty('category') === 'featured';
});
```

---

## ZIP Folder Support

When exporting media as ZIP, custom properties control the folder structure:

```php
$model->addMedia($pathToFile)
    ->withCustomProperties(['zip_folder' => 'documents/2024'])
    ->toMediaCollection('downloads');
```

---

## PHPStan Compliance

```php
// ✅ Type-safe access
/** @var string|null $color */
$color = $mediaItem->getCustomProperty('primary_color');

// ✅ With assertion
$color = $mediaItem->getCustomProperty('primary_color');
assert(is_string($color));
```

---

## Comparison with SchemalessAttributes

| Feature | `custom_properties` (Media) | `extra_attributes` (Schemaless) |
|---------|---------------------------|-------------------------------|
| Storage | `media` table JSON column | Model's own JSON column |
| Scope | Per-media-item | Per-model-record |
| Package | `laravel-medialibrary` | `laravel-schemaless-attributes` |
| Query | `getMedia()` filter | `where('extra_attributes->key', v)` |
| Dot notation | ✅ | ✅ |
| Auto-save | ❌ (call `save()`) | ❌ (call `save()`) |

---

## References

- [Official Docs: Custom Properties](https://spatie.be/docs/laravel-medialibrary/v11/advanced-usage/using-custom-properties)
- [Xot Schemaless Guide](../../xot/docs/spatie-schemaless-attributes.md)

---

## Fonte: `docs/decision-log.md`

---
title: "Decision Log — Media"
qmd: "media decision log md"
type: note
tags: [documentation]
---

# Decision Log — Media

A threaded, append-only record of decisions made across BMAD planning workflows.
Every later skill (brief, PRD, architecture, stories) appends here so the reasoning
behind the plan stays visible and consistent.

**How to use:** add a new entry at the top of the log (newest first). Never rewrite
or delete past entries — supersede them with a new entry that references the old one.

### YYYY-MM-DD — Initial commit
- **Decision:** Initial BMAD documentation setup for Media module
- **Rationale:** Establish decision trail for module development
- **Made by:** bmad-init
- **Supersedes:** none


---

## Fonte: `docs/development/roadmap.md`

---
issues: []
discussions: []
title: "Media Module Roadmap"
module: "Media"
type: concept
tags: [roadmap]
created: 2026-07-14
updated: 2026-07-14
qmd: "roadmap"
related:
  - "./webm.md"
---
# Media Module Roadmap

## Module Progress Overview
Overall Module Completion: 60%
- Core Features: 75% complete
- High Priority Features: 70% complete
- Medium Priority Features: 50% complete
- Low Priority Features: 30% complete
- Technical Debt: 60% complete

## Technical Metrics Overview

### Code Quality
* Maintainability Index: 85/100
* Cyclomatic Complexity: Avg 2.5
* Technical Debt Ratio: 15%
* PHPStan Level: 5 (target: Level 7)
* Code Duplication: 5%
* Clean Code Score: 85/100
* Type Safety: 80%

### Performance
* Average Response Time: 200ms
* 95th Percentile Response: 400ms
* Database Query Time: 150ms
* Cache Hit Rate: 85%
* Memory Peak Usage: 75MB
* CPU Utilization: 40%

### Security
* OWASP Compliance: 95%
* Security Scan Issues: 0 Critical, 3 Medium
* Authentication Coverage: 100%
* Authorization Coverage: 95%
* Input Validation: 98%
* XSS Protection: 100%

### Testing
* Overall Test Coverage: 75%
* Unit Test Pass Rate: 100%
* Integration Test Pass Rate: 95%
* E2E Test Pass Rate: 90%
* Security Test Coverage: 85%
* Performance Test Coverage: 70%

## Current Sprint Focus
1. PHPStan Level 7 Compliance
   - Fix return type declarations
   - Add missing parameter types
   - Complete property annotations
   - Priority: High

2. Code Quality Improvements
   - Implement missing tests
   - Reduce code duplication
   - Priority: High

3. Documentation
   - Complete API documentation
   - Update integration guides
   - Priority: Medium

## Technical Debt
1. Code Quality
   - Complete PHPStan fixes
   - Improve test coverage
   - Priority: High

2. Documentation
   - API documentation
   - Integration guides
   - Priority: Medium

3. Performance
   - Query optimization
   - Cache implementation
   - Priority: High
### Versione HEAD

## Collegamenti tra versioni di roadmap.md
* [roadmap.md](bashscripts/docs/roadmap.md)
* [roadmap.md](docs/roadmap.md)
* [roadmap.md](../../../Gdpr/docs/wiki/reference/raccolta-storie-e-requisiti.md#roadmap-51abe96bc4)
* [roadmap.md](../../../Notify/docs/roadmap.md)
* [roadmap.md](../../../xot/docs/roadmap.md)
* [roadmap.md](../../../dental/docs/roadmap.md)
* [roadmap.md](../../../User/docs/roadmap.md)
* [roadmap.md](../../../UI/docs/roadmap.md)
* [roadmap.md](../../../Lang/docs/roadmap.md)
* [roadmap.md](../../../Job/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md#roadmap-51abe96bc4)
* [roadmap.md](domain-04.md)
* [roadmap.md](../../../Tenant/docs/roadmap.md)
* [roadmap.md](../../../Activity/docs/roadmap.md)
* [roadmap.md](../../../patient/docs/roadmap.md)
* [roadmap.md](../../../Cms/docs/roadmap.md)

* [roadmap.md](../../../../themes/one/docs/roadmap.md)

### Versione Incoming

---

---

## Fonte: `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 13 stub alias/superseded:

- `bmad/stories/0002-cleanup-media.story.md`
- `bmad/stories/0014-quality-gates-phpstan-swarm.story.md`
- `stories/0001-media-phpstan-fix.story.md`
- `stories/0006-services-to-actions-media.story.md`
- `stories/0014-continuation.story.md`
- `stories/0015-continuation-11.story.md`
- `stories/0016-continuation-2.story.md`
- `stories/0019-media-docs-conflict-marker-cleanup.story.md`
- `stories/0020-media-docs-conflict-marker-cleanup-2.story.md`
- `stories/0026-media-phpstan-swarm-15-pest-uses-group.story.md`
- `stories/0028-media-quality-gate.story.md`
- `stories/0029-media-quality-gate-04.story.md`
- `stories/0030-media-quality-gate-2.story.md`


---

## Fonte: `docs/digests/archive-raw.md`

---
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
---

# Digest raw

Sorgenti fuse da `raw/` (6 file):

- `raw/README.md` — Raw LLM Wiki Sources
- `raw/index.md` — Raw Sources — Media
- `raw/root-import/changelog-1.md` — [0.0.3-dev.2](https://github.com/laraxot/module_media_fila5/compare/v0.0.3-dev.1...v0.0.3-dev.2) (2026-07-08)
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/test11-1.md` — test11-1
- `raw/root-import/test11.md` — test11

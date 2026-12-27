# domain-07

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-architettura.md`

---
title: "Media · Architettura"
type: reference
qmd: "Media Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Media Module - File Management Architecture](#file-management-architecture-eeb51a8ea8) · `FILE_MANAGEMENT_ARCHITECTURE.md`
- [On-Demand Pattern: Module Media](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [Architectural Patterns: Media Module](#patterns-33b2d9ba43) · `PATTERNS.md`
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-convertvideobymediaconvertact-52ebfb11ef) · `actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md`
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-9b2c4fe0bc) · `actions/convert-video-by-media-convert.md`
- [ConvertVideoByConvertDataAction](#convert-video-convertvideobyconvertdataaction-e2bd240215) · `actions/convert-video-convertvideobyconvertdataaction.md`
- [ConvertVideoByConvertDataAction](#convert-video-2c822834ce) · `actions/convert-video.md`
- [Modulo Media](#structure-21124eb80b) · `architecture/structure.md`
- [architecture rules: puntatore](#architecture-rules-0166b43811) · `architecture-rules.md`
- [Risoluzione Conflitti ConvertVideoByMediaConvertAction.php](#conflict-resolution-convertvideobymediaconvertaction-risoluz-46f1281158) · `conflict-resolution-convertvideobymediaconvertaction-risoluzione-conflitti-php.md`
- [Risoluzione Conflitti ConvertVideoByMediaConvertAction.php](#conflict-resolution-convertvideobymediaconvertaction-483b5902cb) · `conflict-resolution-convertvideobymediaconvertaction.md`
- [Risoluzione Conflitti ConvertVideoByMediaConvertAction.php](#conflict-resolution-convertvideobymediaconvertaction-bbc3b7d1ef) · `conflict_resolution_convertvideobymediaconvertaction.md`
- [Contracts Naming & Placement](#contracts-naming-8570a3aea6) · `contracts-naming.md`
- [Data Models](#data-models-597474d653) · `data-models.md`
- [Media Module - File Management Architecture](#file-management-architecture-250fc52b31) · `file-management-architecture.md`

<a id="file-management-architecture-eeb51a8ea8"></a>

## Media Module - File Management Architecture

Fonte `FILE_MANAGEMENT_ARCHITECTURE.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media Module - File Management Architecture"
module: "Media"
type: concept
tags: [FILE, MANAGEMENT, ARCHITECTURE]
created: 2026-07-14
updated: 2026-07-14
qmd: "file management architecture"
related:
  - "./webm.md"
status: draft
~~~

</details>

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
│   └── Rate Limiting
└── Analytics Layer
    ├── Usage Tracking
    ├── Performance Metrics
    ├── Cost Analysis
    └── Storage Optimization
```

## 📁 File Upload System

### Temporary Upload System
```php
// Secure temporary file handling
class TemporaryUpload extends BaseModel
{
    protected $fillable = [
        'session_id', 'file_name', 'mime_type', 'size',
        'disk', 'path', 'hash', 'metadata', 'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'expires_at' => 'datetime',
            'uploaded_at' => 'datetime',
        ];
    }

    // Automatic cleanup of expired uploads
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '<', now());
    }

    // Convert temporary upload to permanent media
    public function convertToPermanentMedia(Model $model, string $collection = 'default'): Media
    {
        // Move file from temporary to permanent storage
        $permanentPath = $this->generatePermanentPath($model, $collection);
        Storage::disk($this->disk)->move($this->path, $permanentPath);

        // Create permanent media record
        $media = $model->addMedia(Storage::disk($this->disk)->path($permanentPath))
            ->usingName($this->file_name)
            ->usingFileName($this->generateSafeFileName())
            ->withCustomProperties($this->metadata ?? [])
            ->toMediaCollection($collection);

        // Clean up temporary record
        $this->delete();

        return $media;
    }
}

// Advanced upload service
class FileUploadService
{
    public function __construct(
        private readonly StorageManager $storageManager,
        private readonly SecurityService $securityService,
        private readonly ConversionService $conversionService
    ) {}

    public function uploadTemporary(UploadedFile $file, array $options = []): TemporaryUpload
    {
        // Security validation
        $this->validateFileUpload($file, $options);

        // Generate secure paths and names
        $sessionId = session()->getId();
        $hash = hash_file('sha256', $file->getRealPath());
        $safeName = $this->generateSafeFileName($file);
        $path = $this->generateTemporaryPath($sessionId, $safeName);

        // Store file
        $disk = $options['disk'] ?? config('media.temporary_disk', 'local');
        $storedPath = $file->storeAs(dirname($path), basename($path), $disk);

        // Extract metadata
        $metadata = $this->extractMetadata($file);

        // Create temporary record
        return TemporaryUpload::create([
            'session_id' => $sessionId,
            'file_name' => $file->getClientOriginalName(),
            'safe_name' => $safeName,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => $disk,
            'path' => $storedPath,
            'hash' => $hash,
            'metadata' => $metadata,
            'expires_at' => now()->addHours(config('media.temporary_ttl', 24)),
        ]);
    }

    public function uploadDirect(UploadedFile $file, Model $model, string $collection = 'default'): Media
    {
        // Security and validation
        $this->validateFileUpload($file, ['direct' => true]);

        // Direct upload to permanent storage
        $mediaAdder = $model->addMediaFromRequest('file');

        if ($this->shouldConvert($file)) {
            $mediaAdder->performOnConversions(function (ConversionConfiguration $conversion) {
                $conversion->quality(85)->optimize();
            });
        }

        return $mediaAdder->toMediaCollection($collection);
    }

    private function validateFileUpload(UploadedFile $file, array $options = []): void
    {
        // File size validation
        $maxSize = $options['max_size'] ?? config('media.max_file_size', 10 * 1024 * 1024);
        if ($file->getSize() > $maxSize) {
            throw new FileTooLargeException("File size exceeds maximum allowed size of {$maxSize} bytes");
        }

        // MIME type validation
        $allowedMimes = $options['allowed_mimes'] ?? config('media.allowed_mime_types', []);
        if (!empty($allowedMimes) && !in_array($file->getMimeType(), $allowedMimes)) {
            throw new InvalidMimeTypeException("MIME type {$file->getMimeType()} is not allowed");
        }

        // Virus scanning (if enabled)
        if (config('media.virus_scanning_enabled', false)) {
            $this->securityService->scanForViruses($file);
        }

        // Content validation (check file headers)
        $this->securityService->validateFileContent($file);
    }
}
```

### Direct S3 Upload System
```php
// S3 direct upload for large files
class S3DirectUploadService
{
    public function generatePresignedUrl(array $parameters): array
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $region = config('filesystems.disks.s3.region');
        $key = $this->generateSecureKey($parameters);

        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => $region,
            'credentials' => [
                'key' => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        $cmd = $s3Client->getCommand('PutObject', [
            'Bucket' => $bucket,
            'Key' => $key,
            'ContentType' => $parameters['content_type'],
            'ContentLength' => $parameters['file_size'],
            'Metadata' => [
                'uploaded-by' => auth()->id(),
                'session-id' => session()->getId(),
                'upload-timestamp' => now()->toISOString(),
            ],
        ]);

        $presignedUrl = $s3Client->createPresignedRequest($cmd, '+20 minutes');

        return [
            'url' => (string) $presignedUrl->getUri(),
            'key' => $key,
            'bucket' => $bucket,
            'expires_at' => now()->addMinutes(20)->toISOString(),
            'fields' => [
                'Content-Type' => $parameters['content_type'],
                'Content-Length' => $parameters['file_size'],
            ],
        ];
    }

    public function confirmUpload(string $key, array $metadata = []): Media
    {
        // Verify file exists in S3
        $s3Client = $this->getS3Client();

        try {
            $result = $s3Client->headObject([
                'Bucket' => config('filesystems.disks.s3.bucket'),
                'Key' => $key,
            ]);

            // Create media record
            $media = new Media([
                'file_name' => basename($key),
                'path' => $key,
                'disk' => 's3',
                'mime_type' => $result['ContentType'],
                'size' => $result['ContentLength'],
                'metadata' => array_merge($metadata, [
                    's3_etag' => $result['ETag'],
                    's3_last_modified' => $result['LastModified']->toISOString(),
                ]),
                'uploaded_at' => now(),
            ]);

            $media->save();

            // Queue post-processing if needed
            if ($this->shouldProcessAfterUpload($media)) {
                dispatch(new ProcessMediaJob($media));
            }

            return $media;

        } catch (S3Exception $e) {
            throw new MediaNotFoundException("File not found in S3: {$key}");
        }
    }
}
```

## 🖼️ Image & Video Processing

### Advanced Media Conversions
```php
// Media conversion system with Spatie integration
class MediaConversionService
{
    public function registerConversions(Media $media): void
    {
        $media->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->quality(85)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('medium')
            ->width(800)
            ->height(600)
            ->quality(90)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('large')
            ->width(1920)
            ->height(1080)
            ->quality(95)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        // Video conversions
        if ($media->mime_type && str_starts_with($media->mime_type, 'video/')) {
            $this->registerVideoConversions($media);
        }
    }

    private function registerVideoConversions(Media $media): void
    {
        // Video thumbnail
        $media->addMediaConversion('video-thumb')
            ->extractVideoFrameAtSecond(5)
            ->width(640)
            ->height(480)
            ->quality(85)
            ->format('jpg');

        // Video preview (animated GIF)
        $media->addMediaConversion('video-preview')
            ->extractVideoFrameAtSecond(5, 3) // 3 frames starting at 5 seconds
            ->width(320)
            ->height(240)
            ->format('gif');

        // Compressed video versions
        $media->addMediaConversion('video-720p')
            ->width(1280)
            ->height(720)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');

        $media->addMediaConversion('video-480p')
            ->width(854)
            ->height(480)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');
    }

    public function convertImage(Media $media, string $conversionName, array $options = []): string
    {
        $conversion = $media->getMediaConversion($conversionName);

        if (!$conversion) {
            throw new ConversionNotFoundException("Conversion '{$conversionName}' not found for media {$media->id}");
        }

        // Check if conversion already exists
        if ($media->hasGeneratedConversion($conversionName)) {
            return $media->getUrl($conversionName);
        }

        // Queue conversion job for large files
        if ($media->size > config('media.sync_conversion_threshold', 5 * 1024 * 1024)) {
            dispatch(new ConvertMediaJob($media, $conversionName, $options));
            return $media->getUrl(); // Return original while converting
        }

        // Synchronous conversion for small files
        $media->performConversions();
        return $media->getUrl($conversionName);
    }
}

// Advanced image manipulation
class ImageProcessingService
{
    public function applyWatermark(Media $media, array $watermarkConfig): Media
    {
        $conversionName = 'watermarked';

        $media->addMediaConversion($conversionName)
            ->watermark($watermarkConfig['path'])
            ->watermarkOpacity($watermarkConfig['opacity'] ?? 50)
            ->watermarkPosition($watermarkConfig['position'] ?? 'bottom-right')
            ->watermarkPadding($watermarkConfig['padding'] ?? 10)
            ->quality($watermarkConfig['quality'] ?? 90);

        $media->performConversions();

        return $media;
    }

    public function cropImage(Media $media, int $width, int $height, int $x = 0, int $y = 0): Media
    {
        $conversionName = "cropped_{$width}x{$height}";

        $media->addMediaConversion($conversionName)
            ->crop($width, $height, $x, $y)
            ->quality(90);

        $media->performConversions();

        return $media;
    }

    public function resizeImage(Media $media, int $width, int $height, bool $maintainAspectRatio = true): Media
    {
        $conversionName = "resized_{$width}x{$height}";

        $conversion = $media->addMediaConversion($conversionName)
            ->quality(90);

        if ($maintainAspectRatio) {
            $conversion->fit(Manipulations::FIT_CONTAIN, $width, $height);
        } else {
            $conversion->width($width)->height($height);
        }

        $media->performConversions();

        return $media;
    }
}
```

### Video Processing System
```php
// Advanced video processing
class VideoProcessingService
{
    public function extractSubtitles(Media $videoMedia): Collection
    {
        if (!$this->isVideo($videoMedia)) {
            throw new InvalidMediaTypeException('Media is not a video file');
        }

        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        $subtitles = collect();

        // Extract embedded subtitles
        foreach ($video->getStreams()->subtitles() as $index => $subtitle) {
            $subtitlePath = $this->extractSubtitleTrack($video, $index);

            $subtitleMedia = $videoMedia->model->addMedia($subtitlePath)
                ->usingName("Subtitles Track {$index}")
                ->withCustomProperties([
                    'subtitle_index' => $index,
                    'language' => $subtitle->get('language'),
                    'codec' => $subtitle->get('codec_name'),
                ])
                ->toMediaCollection('subtitles');

            $subtitles->push($subtitleMedia);
        }

        return $subtitles;
    }

    public function generateVideoPreview(Media $videoMedia, int $durationSeconds = 10): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Extract frames at regular intervals
        $frames = [];
        $interval = $durationSeconds / 10; // 10 frames

        for ($i = 0; $i < 10; $i++) {
            $timeCode = $i * $interval;
            $framePath = $this->extractFrame($video, $timeCode);
            $frames[] = $framePath;
        }

        // Create animated GIF from frames
        $gifPath = $this->createAnimatedGif($frames);

        // Add as media conversion
        return $videoMedia->model->addMedia($gifPath)
            ->usingName($videoMedia->name . ' - Preview')
            ->withCustomProperties([
                'type' => 'video_preview',
                'duration' => $durationSeconds,
                'parent_media_id' => $videoMedia->id,
            ])
            ->toMediaCollection('previews');
    }

    public function transcodeVideo(Media $videoMedia, string $format, array $options = []): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Configure video codec
        $videoCodec = match($format) {
            'mp4' => new X264(),
            'webm' => new WebM(),
            'avi' => new X264('libxvid'),
            default => throw new UnsupportedFormatException("Format {$format} not supported")
        };

        // Configure audio codec
        $audioCodec = match($format) {
            'mp4' => new AAC(),
            'webm' => new Vorbis(),
            'avi' => new Mp3(),
            default => new AAC()
        };

        // Apply options
        if (isset($options['bitrate'])) {
            $videoCodec->setKiloBitrate($options['bitrate']);
        }

        if (isset($options['width'], $options['height'])) {
            $video->filters()->resize(new Dimension($options['width'], $options['height']));
        }

        // Save transcoded video
        $outputPath = $this->generateTranscodedPath($videoMedia, $format);
        $video->save($videoCodec, $outputPath);

        // Create media record for transcoded version
        return $videoMedia->model->addMedia($outputPath)
            ->usingName($videoMedia->name . " - {$format}")
            ->withCustomProperties([
                'type' => 'transcoded_video',
                'format' => $format,
                'parent_media_id' => $videoMedia->id,
                'transcode_options' => $options,
            ])
            ->toMediaCollection('videos');
    }
}
```

## 🔐 Security & Access Control

### Advanced Security System
```php
// Media security service
class MediaSecurityService
{
    public function validateFileContent(UploadedFile $file): void
    {
        // Check file signature against MIME type
        $expectedSignatures = $this->getMimeTypeSignatures($file->getMimeType());
        $fileSignature = $this->getFileSignature($file);

        if (!in_array($fileSignature, $expectedSignatures)) {
            throw new SuspiciousFileException("File signature doesn't match declared MIME type");
        }

        // Scan for embedded malicious content
        $this->scanForEmbeddedMalware($file);

        // Check for suspicious metadata
        $this->validateMetadata($file);
    }

    private function scanForEmbeddedMalware(UploadedFile $file): void
    {
        // Use ClamAV or similar antivirus
        if (config('media.antivirus.enabled', false)) {
            $scanner = new ClamAVScanner();
            $result = $scanner->scan($file->getRealPath());

            if ($result->isInfected()) {
                throw new MalwareDetectedException("Malware detected: {$result->getVirusName()}");
            }
        }
    }

    public function generateSecureUrl(Media $media, array $options = []): string
    {
        // Check access permissions
        if (!$this->canAccess(auth()->user(), $media)) {
            throw new UnauthorizedAccessException("User cannot access this media");
        }

        $expiration = $options['expires'] ?? now()->addHours(1);
        $action = $options['action'] ?? 'read';

        // Generate signed URL
        $signature = hash_hmac('sha256', implode('|', [
            $media->id,
            $action,
            $expiration->timestamp,
            auth()->id(),
        ]), config('app.key'));

        return route('media.secure', [
            'media' => $media->id,
            'action' => $action,
            'expires' => $expiration->timestamp,
            'signature' => $signature,
            'user' => auth()->id(),
        ]);
    }

    public function validateSecureAccess(string $mediaId, string $action, int $expires, string $signature, string $userId): bool
    {
        // Check expiration
        if (now()->timestamp > $expires) {
            throw new ExpiredUrlException("Secure URL has expired");
        }

        // Verify signature
        $expectedSignature = hash_hmac('sha256', implode('|', [
            $mediaId,
            $action,
            $expires,
            $userId,
        ]), config('app.key'));

        if (!hash_equals($expectedSignature, $signature)) {
            throw new InvalidSignatureException("Invalid URL signature");
        }

        // Verify user permissions
        $media = Media::findOrFail($mediaId);
        $user = User::findOrFail($userId);

        return $this->canAccess($user, $media, $action);
    }

    private function canAccess(User $user, Media $media, string $action = 'read'): bool
    {
        // Check if user owns the media
        if ($media->user_id === $user->id) {
            return true;
        }

        // Check if user has access to the model that owns the media
        if ($media->model && method_exists($media->model, 'canBeAccessedBy')) {
            return $media->model->canBeAccessedBy($user, $action);
        }

        // Check permissions based on collection
        return $user->can("{$action}_media", $media);
    }
}

// Access logging and analytics
class MediaAccessLogger
{
    public function logAccess(Media $media, User $user, string $action, array $context = []): void
    {
        MediaAccessLog::create([
            'media_id' => $media->id,
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
            'context' => $context,
            'accessed_at' => now(),
        ]);

        // Real-time analytics
        $this->updateAccessMetrics($media, $action);
    }

    private function updateAccessMetrics(Media $media, string $action): void
    {
        // Update access counters
        $media->increment("{$action}_count");
        $media->touch('last_accessed_at');

        // Update daily metrics
        $today = now()->format('Y-m-d');
        MediaMetrics::updateOrCreate([
            'media_id' => $media->id,
            'date' => $today,
        ], [
            "{$action}_count" => DB::raw("{$action}_count + 1"),
        ]);
    }

    public function getAccessAnalytics(Media $media, string $period = '30d'): array
    {
        $startDate = match($period) {
            '24h' => now()->subDay(),
            '7d' => now()->subWeek(),
            '30d' => now()->subMonth(),
            '1y' => now()->subYear(),
            default => now()->subMonth()
        };

        return [
            'total_views' => $media->view_count,
            'total_downloads' => $media->download_count,
            'unique_viewers' => MediaAccessLog::where('media_id', $media->id)
                ->where('action', 'view')
                ->where('accessed_at', '>=', $startDate)
                ->distinct('user_id')
                ->count(),
            'popular_times' => $this->getPopularAccessTimes($media, $startDate),
            'geographic_distribution' => $this->getGeographicDistribution($media, $startDate),
            'device_breakdown' => $this->getDeviceBreakdown($media, $startDate),
        ];
    }
}
```

## 📊 Storage Management & Optimization

### Multi-Storage Architecture
```php
// Storage manager with intelligent routing
class StorageManager
{
    public function __construct(
        private array $disks = [],
        private StorageOptimizer $optimizer
    ) {}

    public function getBestDiskForFile(UploadedFile $file, array $requirements = []): string
    {
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Route based on file type and size
        if (str_starts_with($mimeType, 'image/') && $fileSize < 5 * 1024 * 1024) {
            return 'images_fast'; // SSD storage for small images
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'videos_archive'; // Archive storage for videos
        }

        if ($fileSize > 100 * 1024 * 1024) {
            return 's3_ia'; // S3 Infrequent Access for large files
        }

        // Default to standard storage
        return 'standard';
    }

    public function migrateToOptimalStorage(Media $media): bool
    {
        $currentDisk = $media->disk;
        $optimalDisk = $this->getOptimalDiskForMedia($media);

        if ($currentDisk === $optimalDisk) {
            return true; // Already on optimal storage
        }

        try {
            // Copy file to new storage
            $sourceFile = Storage::disk($currentDisk)->get($media->path);
            $newPath = $this->generatePathForDisk($media, $optimalDisk);

            Storage::disk($optimalDisk)->put($newPath, $sourceFile);

            // Update media record
            $media->update([
                'disk' => $optimalDisk,
                'path' => $newPath,
                'migrated_at' => now(),
            ]);

            // Clean up old file after delay (safety measure)
            dispatch(new CleanupOldMediaFileJob($currentDisk, $media->path))
                ->delay(now()->addHours(24));

            return true;

        } catch (Exception $e) {
            Log::error('Failed to migrate media to optimal storage', [
                'media_id' => $media->id,
                'from_disk' => $currentDisk,
                'to_disk' => $optimalDisk,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function getOptimalDiskForMedia(Media $media): string
    {
        $accessFrequency = $this->getAccessFrequency($media);
        $fileAge = $media->created_at->diffInDays(now());

        // Frequently accessed recent files -> Fast storage
        if ($accessFrequency > 10 && $fileAge < 30) {
            return 'fast_ssd';
        }

        // Moderately accessed files -> Standard storage
        if ($accessFrequency > 1 && $fileAge < 180) {
            return 'standard';
        }

        // Rarely accessed old files -> Archive storage
        return 'archive';
    }
}

// Storage cost optimization
class StorageCostOptimizer
{
    public function analyzeStorageCosts(): array
    {
        $disks = config('filesystems.disks');
        $analysis = [];

        foreach ($disks as $diskName => $config) {
            $analysis[$diskName] = [
                'total_files' => Media::where('disk', $diskName)->count(),
                'total_size' => Media::where('disk', $diskName)->sum('size'),
                'estimated_monthly_cost' => $this->calculateMonthlyCost($diskName),
                'optimization_opportunities' => $this->getOptimizationOpportunities($diskName),
            ];
        }

        return $analysis;
    }

    public function getOptimizationRecommendations(): array
    {
        return [
            'migrate_to_archive' => $this->getFilesForArchive(),
            'compress_images' => $this->getImagesForCompression(),
            'delete_unused' => $this->getUnusedFiles(),
            'cleanup_temp' => $this->getTempFilesForCleanup(),
        ];
    }

    private function getFilesForArchive(): Collection
    {
        return Media::where('created_at', '<', now()->subMonths(6))
            ->whereHas('accessLogs', function ($query) {
                $query->where('accessed_at', '<', now()->subMonths(3));
            }, '<', 5) // Less than 5 accesses in last 3 months
            ->where('disk', '!=', 'archive')
            ->get();
    }

    private function getImagesForCompression(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 1024 * 1024) // Larger than 1MB
            ->whereNull('compressed_at')
            ->get();
    }
}
```

## 🎨 Media Collections & Organization

### Advanced Collection System
```php
// Media collection with advanced features
class MediaCollectionManager
{
    public function createSmartCollection(string $name, array $rules): MediaCollection
    {
        $collection = MediaCollection::create([
            'name' => $name,
            'rules' => $rules,
            'auto_organize' => true,
        ]);

        // Apply rules to existing media
        $this->applyCollectionRules($collection);

        return $collection;
    }

    public function applyCollectionRules(MediaCollection $collection): void
    {
        $rules = $collection->rules;

        $query = Media::query();

        // Apply MIME type filters
        if (isset($rules['mime_types'])) {
            $query->whereIn('mime_type', $rules['mime_types']);
        }

        // Apply size filters
        if (isset($rules['min_size'])) {
            $query->where('size', '>=', $rules['min_size']);
        }
        if (isset($rules['max_size'])) {
            $query->where('size', '<=', $rules['max_size']);
        }

        // Apply date filters
        if (isset($rules['created_after'])) {
            $query->where('created_at', '>=', $rules['created_after']);
        }

        // Apply custom metadata filters
        if (isset($rules['metadata'])) {
            foreach ($rules['metadata'] as $key => $value) {
                $query->whereJsonContains("custom_properties->{$key}", $value);
            }
        }

        // Add matching media to collection
        $matchingMedia = $query->get();
        foreach ($matchingMedia as $media) {
            $media->update(['collection_name' => $collection->name]);
        }
    }

    public function organizeByAI(Collection $mediaItems): array
    {
        // Use AI/ML to automatically categorize media
        $categories = [];

        foreach ($mediaItems as $media) {
            if ($media->isImage()) {
                $category = $this->categorizeImage($media);
            } elseif ($media->isVideo()) {
                $category = $this->categorizeVideo($media);
            } else {
                $category = $this->categorizeDocument($media);
            }

            $categories[$category][] = $media;
        }

        // Create collections for each category
        foreach ($categories as $categoryName => $items) {
            $this->createOrUpdateCollection($categoryName, $items);
        }

        return $categories;
    }

    private function categorizeImage(Media $media): string
    {
        // Extract image features and categorize
        $metadata = $media->custom_properties;

        // Check for faces
        if (isset($metadata['faces_detected']) && $metadata['faces_detected'] > 0) {
            return 'people';
        }

        // Check dimensions for category
        if ($media->width > $media->height && ($media->width / $media->height) > 2) {
            return 'panoramic';
        }

        // Use image analysis service
        return $this->analyzeImageContent($media);
    }
}
```

## 📈 Analytics & Performance Monitoring

### Comprehensive Media Analytics
```php
// Media analytics service
class MediaAnalyticsService
{
    public function getUsageStatistics(string $period = '30d'): array
    {
        $startDate = $this->getPeriodStartDate($period);

        return [
            'storage_usage' => $this->getStorageUsage($startDate),
            'bandwidth_usage' => $this->getBandwidthUsage($startDate),
            'popular_media' => $this->getPopularMedia($startDate),
            'upload_trends' => $this->getUploadTrends($startDate),
            'conversion_metrics' => $this->getConversionMetrics($startDate),
            'cost_analysis' => $this->getCostAnalysis($startDate),
        ];
    }

    private function getStorageUsage(Carbon $startDate): array
    {
        $disks = config('filesystems.disks');
        $usage = [];

        foreach (array_keys($disks) as $diskName) {
            $diskUsage = Media::where('disk', $diskName)
                ->where('created_at', '>=', $startDate)
                ->select([
                    DB::raw('COUNT(*) as file_count'),
                    DB::raw('SUM(size) as total_size'),
                    DB::raw('AVG(size) as average_size'),
                ])
                ->first();

            $usage[$diskName] = [
                'file_count' => $diskUsage->file_count,
                'total_size' => $diskUsage->total_size,
                'average_size' => $diskUsage->average_size,
                'size_formatted' => $this->formatBytes($diskUsage->total_size),
            ];
        }

        return $usage;
    }

    private function getBandwidthUsage(Carbon $startDate): array
    {
        return [
            'downloads' => MediaAccessLog::where('action', 'download')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'streams' => MediaAccessLog::where('action', 'stream')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'previews' => MediaAccessLog::where('action', 'preview')
                ->where('accessed_at', '>=', $startDate)
                ->count(),
        ];
    }

    public function generateOptimizationReport(): array
    {
        return [
            'duplicate_files' => $this->findDuplicateFiles(),
            'large_unused_files' => $this->findLargeUnusedFiles(),
            'conversion_opportunities' => $this->findConversionOpportunities(),
            'archive_candidates' => $this->findArchiveCandidates(),
            'cost_optimization' => $this->getCostOptimizationSuggestions(),
        ];
    }

    private function findDuplicateFiles(): Collection
    {
        return Media::select('hash', DB::raw('COUNT(*) as count'))
            ->whereNotNull('hash')
            ->groupBy('hash')
            ->having('count', '>', 1)
            ->with('media')
            ->get();
    }

    private function findConversionOpportunities(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 500 * 1024) // Larger than 500KB
            ->whereDoesntHave('conversions', function ($query) {
                $query->where('conversion_name', 'webp');
            })
            ->get();
    }
}
```

## 🚀 Modern Laravel 12 + PHP 8.3 Optimizations

### Enhanced Type Safety & Enums
```php
// Modern media enums
enum MediaType: string
{
    case IMAGE = 'image';
    case VIDEO = 'video';
    case AUDIO = 'audio';
    case DOCUMENT = 'document';
    case ARCHIVE = 'archive';

    public function allowedMimeTypes(): array
    {
        return match($this) {
            self::IMAGE => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            self::VIDEO => ['video/mp4', 'video/webm', 'video/quicktime'],
            self::AUDIO => ['audio/mpeg', 'audio/wav', 'audio/ogg'],
            self::DOCUMENT => ['application/pdf', 'application/msword'],
            self::ARCHIVE => ['application/zip', 'application/x-rar'],
        };
    }

    public function maxFileSize(): int
    {
        return match($this) {
            self::IMAGE => 10 * 1024 * 1024,    // 10MB
            self::VIDEO => 500 * 1024 * 1024,   // 500MB
            self::AUDIO => 50 * 1024 * 1024,    // 50MB
            self::DOCUMENT => 25 * 1024 * 1024, // 25MB
            self::ARCHIVE => 100 * 1024 * 1024, // 100MB
        };
    }
}

enum StorageTier: string
{
    case HOT = 'hot';           // Frequently accessed
    case WARM = 'warm';         // Occasionally accessed
    case COLD = 'cold';         // Rarely accessed
    case ARCHIVE = 'archive';   // Long-term storage

    public function diskName(): string
    {
        return match($this) {
            self::HOT => 'fast_ssd',
            self::WARM => 'standard',
            self::COLD => 's3_standard',
            self::ARCHIVE => 's3_glacier',
        };
    }

    public function costPerGB(): float
    {
        return match($this) {
            self::HOT => 0.25,
            self::WARM => 0.15,
            self::COLD => 0.10,
            self::ARCHIVE => 0.05,
        };
    }
}
```

### Readonly Configuration Objects
```php
// Immutable upload configuration
readonly class UploadConfiguration
{
    public function __construct(
        public MediaType $mediaType,
        public StorageTier $storageTier,
        public bool $virusScanning,
        public bool $autoConversions,
        public array $allowedMimes,
        public int $maxFileSize,
        public string $uploadPath,
        public ?int $expiresAfterDays = null
    ) {}
}

readonly class ConversionConfiguration
{
    public function __construct(
        public string $name,
        public int $width,
        public int $height,
        public int $quality,
        public string $format,
        public bool $optimize,
        public array $filters = []
    ) {}
}
```

## 🎯 Success Metrics & Monitoring

### Performance Targets
- **Upload Speed**: <5s for files up to 10MB
- **Conversion Time**: <30s for standard image conversions
- **Storage Efficiency**: >95% utilization
- **Access Speed**: <200ms for cached files
- **Uptime**: 99.9% availability

### Quality Metrics
- **File Integrity**: 100% (hash verification)
- **Security Compliance**: Zero breaches
- **Storage Cost Optimization**: 20% reduction through tiering
- **User Satisfaction**: >95% upload success rate
- **System Performance**: <2GB memory usage per worker

Il modulo Media rappresenta un componente critico per user experience e richiede particolare attenzione per security, performance e scalabilità, specialmente con grandi volumi di file e traffico elevato.


<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern: Module Media

Fonte `ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern: Module Media"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: superseded
superseded_by: on-demand-pattern.md
~~~

</details>

# On-Demand Pattern: Module **Media**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki**: ../../docs/wiki/
- ✅ **Caricati on-demand**: via trigger map o `qmd search`
- ❌ **NON pre-caricati**: mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione**: wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo**: Carico solo le regole pertinenti al task corrente
2. **Token efficient**: Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile**: Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile**: Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/Media/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/INDEX.md      # Indice rules modulo-specifiche
    ├── skills/INDEX.md     # Indice skills modulo-specifiche
    ├── commands/INDEX.md   # Indici commands
    └── memories/INDEX.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c media` |
| Wiki locale | `Read ./laravel/Modules/Media/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante**: Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need**: Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata**: Dopo ogni task, aggiorna ./laravel/Modules/Media/docs/wiki/log.md
4. **Rispetta la trigger map**: Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](domain-05.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="patterns-33b2d9ba43"></a>

## Architectural Patterns: Media Module

Fonte `PATTERNS.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
created: 2026-09-26
updated: 2026-09-26
qmd: "PATTERNS"
issues: []
discussions: []
title: "Architectural Patterns: Media Module"
module: "Media"
type: architecture
tags: [patterns, best-practices]
last_updated: 2026-07-28
status: draft
~~~

</details>

# Architectural Patterns: Media Module

**Last updated:** 2026-07-28

This document describes common architectural patterns in the Media module and anti-patterns to avoid.

---

## 1. Media Processing Pipeline Pattern

**Purpose:** Decouple upload, validation, and processing into discrete, testable steps.

**Core Idea:**
```
Input → Validation → Temporary Storage → Processing Queue → Final Storage → Attach to Model
```

**Implementation:**

```php
// Pattern: Use Actions for each step
public function handle(UploadRequest $request): void
{
    $tempPath = app(GenerateTemporaryUploadPathAction::class)->execute();

    $tempFile = $request->file('media')->storeAs(
        dirname($tempPath),
        basename($tempPath),
        'temporary'
    );

    app(SaveAttachmentsAction::class)->execute(
        model: $this->model,
        attachments: [
            new AttachmentToSaveData(
                disk: 'public',
                path: 'uploads/media',
                temporaryPath: $tempFile,
            )
        ]
    );
}
```

**Benefits:**
- Testable steps (mock storage, temporary paths)
- Reusable actions across controllers/commands
- Clear error boundaries for recovery

**Checklist:**
- [ ] Use separate Actions for upload, validation, processing
- [ ] Store temporary files with unique session identifiers
- [ ] Implement atomic attachment operations
- [ ] Log each step for debugging

---

## 2. Video Transformation Pattern

**Purpose:** Standardize video encoding workflows with FFmpeg for consistency and performance.

**Core Idea:**
```
Input Video → FFmpeg Pipeline → Multiple Formats → Storage → Link to Model
```

**Implementation:**

```php
// Pattern: FFmpeg conversion with format chaining
public function execute(string $disk, string $inputPath, string $outputDir): void
{
    FFMpeg::fromDisk($disk)
        ->open($inputPath)
        ->export()
        ->toDisk($disk)
        ->inFormat(new X264)
        ->save("{$outputDir}/video.mp4");

    FFMpeg::fromDisk($disk)
        ->open($inputPath)
        ->export()
        ->toDisk($disk)
        ->inFormat(new WebM)
        ->save("{$outputDir}/video.webm");
}
```

**Why not shell_exec:**
- No manual FFmpeg command construction
- Proper error handling via EncodingException
- Built-in progress tracking hooks
- Version management via composer

**Checklist:**
- [ ] Always use FFMpeg facade, never shell_exec
- [ ] Implement format fallback chains (MP4 → WebM → fallback)
- [ ] Use QueueableAction for background encoding
- [ ] Catch EncodingException and log getCommand() + getErrorOutput()
- [ ] Store conversion metadata in MediaConvert table

---

## 3. Image Transformation Pattern

**Purpose:** Optimize images at upload time with multiple output formats.

**Core Idea:**
```
Uploaded Image → Intervention Image → Multiple Sizes + Formats → Disk → Attach
```

**Implementation:**

```php
// Pattern: Generate variants (original, webp, thumbnail)
public function execute(string $sourcePath): array
{
    $image = Image::read("disk://public/{$sourcePath}");

    // Original: optimize and validate
    $image->save("disk://public/{$sourcePath}", quality: 85);

    // WebP variant for modern browsers
    $webpPath = str_replace('.jpg', '.webp', $sourcePath);
    $image->toWebp(quality: 80)->save("disk://public/{$webpPath}");

    // Thumbnail for listings
    $thumbPath = "thumbnails/" . basename($sourcePath, '.jpg') . '-thumb.jpg';
    $image->scaleDown(width: 200)->save("disk://public/{$thumbPath}", quality: 75);

    return [
        'original' => $sourcePath,
        'webp' => $webpPath,
        'thumbnail' => $thumbPath,
    ];
}
```

**Benefits:**
- Lazy-load WebP with jpg fallback
- Consistent thumbnail sizing
- Reduced storage with format optimization
- Progressive enhancement for older browsers

**Checklist:**
- [ ] Generate at least 3 variants (original, webp, thumb)
- [ ] Use quality: 75-85 for web delivery
- [ ] Store variant paths in media_conversions table
- [ ] Implement cache-busting strategy for CDN
- [ ] Test EXIF sanitization for security

---

## 4. Cloud Storage Strategy Pattern

**Purpose:** Abstract cloud provider differences behind a unified disk interface.

**Core Idea:**
```
Local Upload → Validate → Sync to Cloud (S3/CloudFront) → Serve via CDN
```

**Implementation:**

```php
// Pattern: Disk-agnostic storage with fallback
$disk = config('media.default_disk', 'local');

$path = $file->storeAs(
    'uploads',
    $file->hashName(),
    disk: $disk  // config controls cloud vs local
);

// For S3: generate signed URLs for private content
if ($disk === 's3') {
    $url = Storage::disk('s3')->temporaryUrl(
        $path,
        now()->addHours(24)
    );
}
```

**Why CloudFront:**
- Lower latency globally via CDN
- Automatic compression + caching
- Cost reduction for high-volume serving
- DDoS protection at CDN edge

**Checklist:**
- [ ] Configure default disk in config/media.php
- [ ] Implement disk fallback (s3 → local → error)
- [ ] Use temporary URLs for private content
- [ ] Set CloudFront cache-control headers
- [ ] Implement S3 bucket policy validation
- [ ] Test Minio compatibility for self-hosted

---

## 5. Cache Strategy Pattern

**Purpose:** Reduce compute cost with strategic caching of transformations.

**Core Idea:**
```
Image Request → Cache Hit → Serve → Or → Transform → Cache → Serve
```

**Implementation:**

```php
// Pattern: Cache-aware transformation
public function execute(string $path, int $width): string
{
    $cacheKey = "media:transform:{$path}:{$width}";

    return cache()->remember($cacheKey, hours: 24, function () use ($path, $width) {
        $image = Image::read("disk://public/{$path}");
        $transformed = $image->scaleDown(width: $width);

        $cachePath = "cache/{$width}/" . basename($path);
        $transformed->save("disk://public/{$cachePath}");

        return $cachePath;
    });
}
```

**Cache Invalidation:**
- On original image update: flush cache
- On config change: flush specific pattern
- Daily: auto-refresh stale transforms

**Checklist:**
- [ ] Cache key includes all transform parameters
- [ ] Use cache()->remember() for atomic generation
- [ ] Implement cache flush on image update
- [ ] Monitor cache hit rates in logs
- [ ] Set appropriate TTL based on usage patterns

---

## Anti-Patterns to Avoid

### ❌ Anti-Pattern 1: Direct shell_exec for FFmpeg

**Wrong:**
```php
$output = shell_exec("ffmpeg -i {$input} {$output}");
```

**Why it breaks:**
- No error context from EncodingException
- Security vulnerability (command injection)
- Impossible to test
- Version mismatch with composer package
- No progress tracking

**Correct:**
```php
FFMpeg::fromDisk('public')
    ->open($input)
    ->export()
    ->inFormat(new X264)
    ->save($output);
```

---

### ❌ Anti-Pattern 2: Storing raw files without validation

**Wrong:**
```php
$path = $request->file('media')->store('uploads');
// No format check, size check, MIME validation
```

**Why it breaks:**
- Malicious uploads (executables masked as images)
- Uncontrolled storage growth
- No audit trail for compliance
- Vulnerable to XXE attacks in XML metadata

**Correct:**
```php
$request->validate([
    'media' => 'required|image|mimes:jpg,png,webp|max:10240|dimensions:min_width=100',
]);

$path = $request->file('media')->storeAs(
    'uploads',
    $this->generateSecureFileName(),
    config('media.default_disk')
);
```

---

### ❌ Anti-Pattern 3: Synchronous processing for large files

**Wrong:**
```php
public function store(Request $request)
{
    $video = $request->file('video')->store('uploads');

    // Blocks request for 5+ minutes
    FFMpeg::fromDisk('public')->open($video)->export()->save(...);

    return response('Done');
}
```

**Why it breaks:**
- Client timeout (default 30-60s)
- User sees spinner indefinitely
- No recovery mechanism
- Locks database connections

**Correct:**
```php
public function store(Request $request)
{
    $video = $request->file('video')->store('uploads');

    // Queue processing in background
    ConvertVideoAction::dispatch(
        disk: 'public',
        path: $video,
        formats: ['mp4', 'webm']
    );

    return response()->json(['message' => 'Processing started']);
}
```

---

## Summary Table

| Pattern | Use When | Key Files |
|---------|----------|-----------|
| **Media Processing Pipeline** | Handling file uploads | AttachMediaAction, SaveAttachmentsAction |
| **Video Transformation** | Encoding video formats | ConvertVideoAction, VideoGenerators |
| **Image Transformation** | Optimizing images | Image generators, Intervention Image |
| **Cloud Storage Strategy** | Multi-disk deployments | Storage facade, CloudFront config |
| **Cache Strategy** | High-volume image serving | Cache drivers, Redis integration |

---

**Related:** [Architecture](../../ARCHITECTURE.md) | [Troubleshooting](operations-01.md) | [Contributing](./CONTRIBUTING.md)
---
**Related:** [Architecture](../../ARCHITECTURE.md) | [Troubleshooting](domain-09.md#troubleshooting-04b06f404c) | [Contributing](./CONTRIBUTING.md)


<a id="convert-video-by-media-convert-convertvideobymediaconvertact-52ebfb11ef"></a>

## ConvertVideoByMediaConvertAction

Fonte `actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert 1"
related:
  - "./webm.md"
status: draft
~~~

</details>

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

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)


<a id="convert-video-by-media-convert-9b2c4fe0bc"></a>

## ConvertVideoByMediaConvertAction

Fonte `actions/convert-video-by-media-convert.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
status: draft
~~~

</details>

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

[Torna alla documentazione Media](/docs/modules/module_media.md#actions)


<a id="convert-video-convertvideobyconvertdataaction-e2bd240215"></a>

## ConvertVideoByConvertDataAction

Fonte `actions/convert-video-convertvideobyconvertdataaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "ConvertVideoByConvertDataAction"
module: "Media"
type: concept
tags: [convert, video, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video 1"
related:
  - "./webm.md"
status: draft
~~~

</details>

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


<a id="convert-video-2c822834ce"></a>

## ConvertVideoByConvertDataAction

Fonte `actions/convert-video.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
status: draft
~~~

</details>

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


<a id="structure-21124eb80b"></a>

## Modulo Media

Fonte `architecture/structure.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Modulo Media"
module: "Media"
type: concept
tags: [structure]
created: 2026-07-14
updated: 2026-07-14
qmd: "structure"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Modulo Media

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\Media
Modules\\Media\\Database\\Factories
Modules\\Media\\Database\\Seeders
Modules\\Media\\Tests
- **Pacchetto Composer**: laraxot/module_media_fila5
Marco Sottana
- **Dipendenze**: php ^8.2 pbmedia/laravel-ffmpeg ^8.5 intervention/image * repositories type path url ../User type path url ../Tenant type path url ../UI type path
- **Totale file PHP**: 97
- **Totale classi/interfacce**: 64

## Struttura delle directory

```

.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/24
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2b
.git/objects/2c
.git/objects/2e
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/38
.git/objects/39
.git/objects/3b
.git/objects/3c
.git/objects/3e
.git/objects/3f
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/45
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4e
.git/objects/4f
.git/objects/51
.git/objects/52
.git/objects/54
.git/objects/57
.git/objects/59
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/62
.git/objects/63
.git/objects/65
.git/objects/66
.git/objects/68
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/79
.git/objects/7b
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/94
.git/objects/95
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9d
.git/objects/9e
.git/objects/a1
.git/objects/a2
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/ae
.git/objects/af
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b9
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/ca
.git/objects/cd
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/db
.git/objects/dc
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/eb
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fd
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
View
View/Components
_docs
app
app/Actions
app/Actions/Image
app/Actions/Video
app/Console
app/Console/Commands
app/Contracts
app/Conversions
app/Conversions/ImageGenerators
app/Conversions/VideoGenerators
app/Datas
app/Enums
app/Exceptions
app/Filament
app/Filament/Actions
app/Filament/Actions/Table
app/Filament/Infolists
app/Filament/Pages
app/Filament/Resources
app/Filament/Resources/HasMediaResource
app/Filament/Resources/HasMediaResource/Actions
app/Filament/Resources/HasMediaResource/Pages
app/Filament/Resources/HasMediaResource/RelationManagers
app/Filament/Resources/MediaConvertResource
app/Filament/Resources/MediaConvertResource/Pages
app/Filament/Resources/MediaResource
app/Filament/Resources/MediaResource/Pages
app/Filament/Resources/MediaResource/Widgets
app/Filament/Resources/TemporaryUploadResource
app/Filament/Resources/TemporaryUploadResource/Pages
app/Http
app/Http/Controllers
app/Http/Livewire
app/Http/Livewire/Card
app/Http/Livewire/Card/Video
app/Http/Middleware
app/Http/Requests
app/Models
app/Providers
app/Providers/Filament
app/Rules
app/Services
app/Support
app/View
app/View/Components
app/View/View
app/View/View/Components
app_old
app_old/Enums
app_old/Filament
app_old/Filament/Resources
app_old/Filament/Resources/HasMediaResource
app_old/Filament/Resources/HasMediaResource/RelationManagers
app_old/Filament/Resources/MediaConvertResource
app_old/Filament/Resources/MediaConvertResource/Pages
app_old/Filament/Resources/MediaResource
app_old/Filament/Resources/MediaResource/Pages
app_old/Filament/Resources/TemporaryUploadResource
app_old/Filament/Resources/TemporaryUploadResource/Pages
config
config_old
database
database/factories
database/migrations
database/seeders
database_old
database_old/factories
database_old/migrations
database_old/seeders
docs
docs/actions
docs/archived
docs/contracts
docs/filament
docs/filament/relation-managers
docs/performance
docs/phpstan
docs/relation_managers
docs/resources
docs/support
lang
lang/it
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/svg
resources/views
resources/views/components
resources/views/filament
resources/views/filament/infolists
resources/views/filament/pages
resources/views/filament/widgets
resources/views/layouts
resources_old
resources_old/assets
resources_old/assets/js
resources_old/assets/sass
resources_old/svg
resources_old/views
resources_old/views/filament
resources_old/views/filament/infolists
resources_old/views/filament/pages
resources_old/views/filament/widgets
resources_old/views/layouts
routes
routes_old
tests
tests/Feature
tests/Filament
tests/Filament/Resources
tests/Unit
tests_old
tests_old/Feature
tests_old/Unit
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\Media\\": "app/",
            "Modules\\Media\\Database\\Factories\\": "database/factories/",
            "Modules\\Media\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Modules\\Media\\Tests\\": "tests/"
        }
    },
    "scripts": {
        "post-autoload-dump1": "@php ./vendor/bin/testbench package:discover --ansi",
        "analyse": "vendor/bin/phpstan analyse",
        "test": "vendor/bin/pest",
        "test-coverage": "vendor/bin/pest --coverage",
        "format": "vendor/bin/pint"
    },
    "minimum-stability": "dev",
    "prefer-stable": true,
    "config": {
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "wikimedia/composer-merge-plugin": true
        }
    }
}
```

## Dipendenze da altri moduli

-       6 Modules\Xot\Database\Migrations\XotBaseMigration;
-       4 Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
-       3 Modules\Xot\Filament\Resources\XotBaseResource;
-       3 Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
-       3 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-       2 Modules\Xot\Traits\Updater;
-       2 Modules\Xot\Filament\Traits\NavigationLabelTrait;
-       2 Modules\Xot\Filament\Resources\XotBaseResource\RelationManager\XotBaseRelationManager;
-       2 Modules\Xot\Actions\GetViewAction;
-       1 Modules\Xot\Providers\XotBaseServiceProvider;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/docs/phpstan/)

## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/docs/structure.md)
* [structure.md](../../../../Gdpr/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](../../../../Notify/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../xot/docs/structure.md)
* [structure.md](../../../xot/docs/base/structure.md)
* [structure.md](../../../xot/docs/config/structure.md)
* [structure.md](../../../../User/docs/wiki/reference/raccolta-funzionalita.md#structure-762facfb81)
* [structure.md](../../../ui/docs/structure.md)
* [structure.md](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
* [structure.md](../../../../Job/docs/wiki/reference/raccolta-funzionalita-parte-c.md#structure-762facfb81)
* [structure.md](domain-11.md#structure-762facfb81)
* [structure.md](../../../Tenant/docs/structure.md)
* [structure.md](../../../../Activity/docs/wiki/reference/raccolta-funzionalita-parte-b.md#structure-762facfb81)
* [structure.md](../../../cms/docs/structure.md)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-c.md#structure-2200f7bb08)
* [structure.md](../../../../Cms/docs/wiki/reference/raccolta-interfaccia-parte-a.md#structure-ea3521961a)


<a id="architecture-rules-0166b43811"></a>

## architecture rules: puntatore

Fonte `architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "architecture rules"
issues: []
discussions: []
title: architecture rules: puntatore
type: reference
updated: 2026-05-21
status: draft
~~~

</details>

# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md).


<a id="conflict-resolution-convertvideobymediaconvertaction-risoluz-46f1281158"></a>

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

Fonte `conflict-resolution-convertvideobymediaconvertaction-risoluzione-conflitti-php.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitti ConvertVideoByMediaConvertAction.php"
module: "Media"
type: concept
tags: [conflict, resolution, convertvideobymediaconvertaction, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflict resolution convertvideobymediaconvertaction 1"
related:
  - "./webm.md"
status: draft
~~~

</details>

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
- [Media Module Documentation](domain-11.md#module-media-a76dacc68b)
- [FFMpeg Integration Guide](ffmpeg_integration.md)
- [PHPStan Fixes Documentation](phpstan_fixes.md)
- [Root Conflict Resolution Guidelines](../../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*


<a id="conflict-resolution-convertvideobymediaconvertaction-483b5902cb"></a>

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

Fonte `conflict-resolution-convertvideobymediaconvertaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione Conflitti ConvertVideoByMediaConvertAction.php"
module: "Media"
type: concept
tags: [conflict, resolution, convertvideobymediaconvertaction]
created: 2026-07-14
updated: 2026-10-23
qmd: "conflict resolution convertvideobymediaconvertaction"
related:
  - "./webm.md"
status: draft
~~~

</details>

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
- [Media Module Documentation](domain-11.md#module-media-a76dacc68b)
- [FFMpeg Integration Guide](ffmpeg_integration.md)
- [PHPStan Fixes Documentation](phpstan_fixes.md)
- [Root Conflict Resolution Guidelines](../../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*
---
*Ultimo aggiornamento: giugno 2025*


<a id="conflict-resolution-convertvideobymediaconvertaction-bbc3b7d1ef"></a>

## Risoluzione Conflitti ConvertVideoByMediaConvertAction.php

Fonte `conflict_resolution_convertvideobymediaconvertaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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
  - "./webm.md"
status: draft
~~~

</details>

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
- [Media Module Documentation](domain-11.md#module-media-a76dacc68b)
- [FFMpeg Integration Guide](ffmpeg_integration.md)
- [PHPStan Fixes Documentation](phpstan_fixes.md)
- [Root Conflict Resolution Guidelines](../../../docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*


<a id="contracts-naming-8570a3aea6"></a>

## Contracts Naming & Placement

Fonte `contracts-naming.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "contracts naming"
issues: []
discussions: []
title: "Contracts Naming & Placement"
type: concept
created: 2026-07-12
updated: 2026-07-12
tags: [contract, naming, architecture, laraxot, media]
related:
  - ../../../../docs/wiki/rules/module-contracts-naming-placement.md
status: draft
~~~

</details>

# Contracts Naming & Placement in Media

> A contract is an **agreement**, not a PHP keyword. We name it `*Contract` and place it under `app/Contracts/`.

## Rule

- ✅ `app/Contracts/ExampleContract.php`
- ❌ `app/Interfaces/ExampleInterface.php`

## Why

- `Contract` describes the domain concept (a pact between components).
- `interface` describes a PHP implementation detail.
- One folder (`app/Contracts/`) keeps the module language consistent and reduces cognitive noise.
- Aligned with Laravel `Illuminate\Contracts\*` convention.

## Verification

```bash
bash bashscripts/tools/check-module-contracts-naming.sh
```

See the project rule for full rationale: `docs/wiki/rules/module-contracts-naming-placement.md`.


<a id="data-models-597474d653"></a>

## Data Models

Fonte `data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Data Models"
module: "Media"
type: concept
tags: [data, models]
created: 2026-07-14
updated: 2026-07-14
qmd: "data models"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Data Models


<a id="file-management-architecture-250fc52b31"></a>

## Media Module - File Management Architecture

Fonte `file-management-architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media Module - File Management Architecture"
module: "Media"
type: concept
tags: [FILE, MANAGEMENT, ARCHITECTURE]
created: 2026-07-14
updated: 2026-07-14
qmd: "file management architecture"
related:
  - "./webm.md"
status: draft
~~~

</details>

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
│   └── Rate Limiting
└── Analytics Layer
    ├── Usage Tracking
    ├── Performance Metrics
    ├── Cost Analysis
    └── Storage Optimization
```

## 📁 File Upload System

### Temporary Upload System
```php
// Secure temporary file handling
class TemporaryUpload extends BaseModel
{
    protected $fillable = [
        'session_id', 'file_name', 'mime_type', 'size',
        'disk', 'path', 'hash', 'metadata', 'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'expires_at' => 'datetime',
            'uploaded_at' => 'datetime',
        ];
    }

    // Automatic cleanup of expired uploads
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '<', now());
    }

    // Convert temporary upload to permanent media
    public function convertToPermanentMedia(Model $model, string $collection = 'default'): Media
    {
        // Move file from temporary to permanent storage
        $permanentPath = $this->generatePermanentPath($model, $collection);
        Storage::disk($this->disk)->move($this->path, $permanentPath);

        // Create permanent media record
        $media = $model->addMedia(Storage::disk($this->disk)->path($permanentPath))
            ->usingName($this->file_name)
            ->usingFileName($this->generateSafeFileName())
            ->withCustomProperties($this->metadata ?? [])
            ->toMediaCollection($collection);

        // Clean up temporary record
        $this->delete();

        return $media;
    }
}

// Advanced upload service
class FileUploadService
{
    public function __construct(
        private readonly StorageManager $storageManager,
        private readonly SecurityService $securityService,
        private readonly ConversionService $conversionService
    ) {}

    public function uploadTemporary(UploadedFile $file, array $options = []): TemporaryUpload
    {
        // Security validation
        $this->validateFileUpload($file, $options);

        // Generate secure paths and names
        $sessionId = session()->getId();
        $hash = hash_file('sha256', $file->getRealPath());
        $safeName = $this->generateSafeFileName($file);
        $path = $this->generateTemporaryPath($sessionId, $safeName);

        // Store file
        $disk = $options['disk'] ?? config('media.temporary_disk', 'local');
        $storedPath = $file->storeAs(dirname($path), basename($path), $disk);

        // Extract metadata
        $metadata = $this->extractMetadata($file);

        // Create temporary record
        return TemporaryUpload::create([
            'session_id' => $sessionId,
            'file_name' => $file->getClientOriginalName(),
            'safe_name' => $safeName,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => $disk,
            'path' => $storedPath,
            'hash' => $hash,
            'metadata' => $metadata,
            'expires_at' => now()->addHours(config('media.temporary_ttl', 24)),
        ]);
    }

    public function uploadDirect(UploadedFile $file, Model $model, string $collection = 'default'): Media
    {
        // Security and validation
        $this->validateFileUpload($file, ['direct' => true]);

        // Direct upload to permanent storage
        $mediaAdder = $model->addMediaFromRequest('file');

        if ($this->shouldConvert($file)) {
            $mediaAdder->performOnConversions(function (ConversionConfiguration $conversion) {
                $conversion->quality(85)->optimize();
            });
        }

        return $mediaAdder->toMediaCollection($collection);
    }

    private function validateFileUpload(UploadedFile $file, array $options = []): void
    {
        // File size validation
        $maxSize = $options['max_size'] ?? config('media.max_file_size', 10 * 1024 * 1024);
        if ($file->getSize() > $maxSize) {
            throw new FileTooLargeException("File size exceeds maximum allowed size of {$maxSize} bytes");
        }

        // MIME type validation
        $allowedMimes = $options['allowed_mimes'] ?? config('media.allowed_mime_types', []);
        if (!empty($allowedMimes) && !in_array($file->getMimeType(), $allowedMimes)) {
            throw new InvalidMimeTypeException("MIME type {$file->getMimeType()} is not allowed");
        }

        // Virus scanning (if enabled)
        if (config('media.virus_scanning_enabled', false)) {
            $this->securityService->scanForViruses($file);
        }

        // Content validation (check file headers)
        $this->securityService->validateFileContent($file);
    }
}
```

### Direct S3 Upload System
```php
// S3 direct upload for large files
class S3DirectUploadService
{
    public function generatePresignedUrl(array $parameters): array
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $region = config('filesystems.disks.s3.region');
        $key = $this->generateSecureKey($parameters);

        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => $region,
            'credentials' => [
                'key' => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        $cmd = $s3Client->getCommand('PutObject', [
            'Bucket' => $bucket,
            'Key' => $key,
            'ContentType' => $parameters['content_type'],
            'ContentLength' => $parameters['file_size'],
            'Metadata' => [
                'uploaded-by' => auth()->id(),
                'session-id' => session()->getId(),
                'upload-timestamp' => now()->toISOString(),
            ],
        ]);

        $presignedUrl = $s3Client->createPresignedRequest($cmd, '+20 minutes');

        return [
            'url' => (string) $presignedUrl->getUri(),
            'key' => $key,
            'bucket' => $bucket,
            'expires_at' => now()->addMinutes(20)->toISOString(),
            'fields' => [
                'Content-Type' => $parameters['content_type'],
                'Content-Length' => $parameters['file_size'],
            ],
        ];
    }

    public function confirmUpload(string $key, array $metadata = []): Media
    {
        // Verify file exists in S3
        $s3Client = $this->getS3Client();

        try {
            $result = $s3Client->headObject([
                'Bucket' => config('filesystems.disks.s3.bucket'),
                'Key' => $key,
            ]);

            // Create media record
            $media = new Media([
                'file_name' => basename($key),
                'path' => $key,
                'disk' => 's3',
                'mime_type' => $result['ContentType'],
                'size' => $result['ContentLength'],
                'metadata' => array_merge($metadata, [
                    's3_etag' => $result['ETag'],
                    's3_last_modified' => $result['LastModified']->toISOString(),
                ]),
                'uploaded_at' => now(),
            ]);

            $media->save();

            // Queue post-processing if needed
            if ($this->shouldProcessAfterUpload($media)) {
                dispatch(new ProcessMediaJob($media));
            }

            return $media;

        } catch (S3Exception $e) {
            throw new MediaNotFoundException("File not found in S3: {$key}");
        }
    }
}
```

## 🖼️ Image & Video Processing

### Advanced Media Conversions
```php
// Media conversion system with Spatie integration
class MediaConversionService
{
    public function registerConversions(Media $media): void
    {
        $media->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->quality(85)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('medium')
            ->width(800)
            ->height(600)
            ->quality(90)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('large')
            ->width(1920)
            ->height(1080)
            ->quality(95)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        // Video conversions
        if ($media->mime_type && str_starts_with($media->mime_type, 'video/')) {
            $this->registerVideoConversions($media);
        }
    }

    private function registerVideoConversions(Media $media): void
    {
        // Video thumbnail
        $media->addMediaConversion('video-thumb')
            ->extractVideoFrameAtSecond(5)
            ->width(640)
            ->height(480)
            ->quality(85)
            ->format('jpg');

        // Video preview (animated GIF)
        $media->addMediaConversion('video-preview')
            ->extractVideoFrameAtSecond(5, 3) // 3 frames starting at 5 seconds
            ->width(320)
            ->height(240)
            ->format('gif');

        // Compressed video versions
        $media->addMediaConversion('video-720p')
            ->width(1280)
            ->height(720)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');

        $media->addMediaConversion('video-480p')
            ->width(854)
            ->height(480)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');
    }

    public function convertImage(Media $media, string $conversionName, array $options = []): string
    {
        $conversion = $media->getMediaConversion($conversionName);

        if (!$conversion) {
            throw new ConversionNotFoundException("Conversion '{$conversionName}' not found for media {$media->id}");
        }

        // Check if conversion already exists
        if ($media->hasGeneratedConversion($conversionName)) {
            return $media->getUrl($conversionName);
        }

        // Queue conversion job for large files
        if ($media->size > config('media.sync_conversion_threshold', 5 * 1024 * 1024)) {
            dispatch(new ConvertMediaJob($media, $conversionName, $options));
            return $media->getUrl(); // Return original while converting
        }

        // Synchronous conversion for small files
        $media->performConversions();
        return $media->getUrl($conversionName);
    }
}

// Advanced image manipulation
class ImageProcessingService
{
    public function applyWatermark(Media $media, array $watermarkConfig): Media
    {
        $conversionName = 'watermarked';

        $media->addMediaConversion($conversionName)
            ->watermark($watermarkConfig['path'])
            ->watermarkOpacity($watermarkConfig['opacity'] ?? 50)
            ->watermarkPosition($watermarkConfig['position'] ?? 'bottom-right')
            ->watermarkPadding($watermarkConfig['padding'] ?? 10)
            ->quality($watermarkConfig['quality'] ?? 90);

        $media->performConversions();

        return $media;
    }

    public function cropImage(Media $media, int $width, int $height, int $x = 0, int $y = 0): Media
    {
        $conversionName = "cropped_{$width}x{$height}";

        $media->addMediaConversion($conversionName)
            ->crop($width, $height, $x, $y)
            ->quality(90);

        $media->performConversions();

        return $media;
    }

    public function resizeImage(Media $media, int $width, int $height, bool $maintainAspectRatio = true): Media
    {
        $conversionName = "resized_{$width}x{$height}";

        $conversion = $media->addMediaConversion($conversionName)
            ->quality(90);

        if ($maintainAspectRatio) {
            $conversion->fit(Manipulations::FIT_CONTAIN, $width, $height);
        } else {
            $conversion->width($width)->height($height);
        }

        $media->performConversions();

        return $media;
    }
}
```

### Video Processing System
```php
// Advanced video processing
class VideoProcessingService
{
    public function extractSubtitles(Media $videoMedia): Collection
    {
        if (!$this->isVideo($videoMedia)) {
            throw new InvalidMediaTypeException('Media is not a video file');
        }

        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        $subtitles = collect();

        // Extract embedded subtitles
        foreach ($video->getStreams()->subtitles() as $index => $subtitle) {
            $subtitlePath = $this->extractSubtitleTrack($video, $index);

            $subtitleMedia = $videoMedia->model->addMedia($subtitlePath)
                ->usingName("Subtitles Track {$index}")
                ->withCustomProperties([
                    'subtitle_index' => $index,
                    'language' => $subtitle->get('language'),
                    'codec' => $subtitle->get('codec_name'),
                ])
                ->toMediaCollection('subtitles');

            $subtitles->push($subtitleMedia);
        }

        return $subtitles;
    }

    public function generateVideoPreview(Media $videoMedia, int $durationSeconds = 10): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Extract frames at regular intervals
        $frames = [];
        $interval = $durationSeconds / 10; // 10 frames

        for ($i = 0; $i < 10; $i++) {
            $timeCode = $i * $interval;
            $framePath = $this->extractFrame($video, $timeCode);
            $frames[] = $framePath;
        }

        // Create animated GIF from frames
        $gifPath = $this->createAnimatedGif($frames);

        // Add as media conversion
        return $videoMedia->model->addMedia($gifPath)
            ->usingName($videoMedia->name . ' - Preview')
            ->withCustomProperties([
                'type' => 'video_preview',
                'duration' => $durationSeconds,
                'parent_media_id' => $videoMedia->id,
            ])
            ->toMediaCollection('previews');
    }

    public function transcodeVideo(Media $videoMedia, string $format, array $options = []): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Configure video codec
        $videoCodec = match($format) {
            'mp4' => new X264(),
            'webm' => new WebM(),
            'avi' => new X264('libxvid'),
            default => throw new UnsupportedFormatException("Format {$format} not supported")
        };

        // Configure audio codec
        $audioCodec = match($format) {
            'mp4' => new AAC(),
            'webm' => new Vorbis(),
            'avi' => new Mp3(),
            default => new AAC()
        };

        // Apply options
        if (isset($options['bitrate'])) {
            $videoCodec->setKiloBitrate($options['bitrate']);
        }

        if (isset($options['width'], $options['height'])) {
            $video->filters()->resize(new Dimension($options['width'], $options['height']));
        }

        // Save transcoded video
        $outputPath = $this->generateTranscodedPath($videoMedia, $format);
        $video->save($videoCodec, $outputPath);

        // Create media record for transcoded version
        return $videoMedia->model->addMedia($outputPath)
            ->usingName($videoMedia->name . " - {$format}")
            ->withCustomProperties([
                'type' => 'transcoded_video',
                'format' => $format,
                'parent_media_id' => $videoMedia->id,
                'transcode_options' => $options,
            ])
            ->toMediaCollection('videos');
    }
}
```

## 🔐 Security & Access Control

### Advanced Security System
```php
// Media security service
class MediaSecurityService
{
    public function validateFileContent(UploadedFile $file): void
    {
        // Check file signature against MIME type
        $expectedSignatures = $this->getMimeTypeSignatures($file->getMimeType());
        $fileSignature = $this->getFileSignature($file);

        if (!in_array($fileSignature, $expectedSignatures)) {
            throw new SuspiciousFileException("File signature doesn't match declared MIME type");
        }

        // Scan for embedded malicious content
        $this->scanForEmbeddedMalware($file);

        // Check for suspicious metadata
        $this->validateMetadata($file);
    }

    private function scanForEmbeddedMalware(UploadedFile $file): void
    {
        // Use ClamAV or similar antivirus
        if (config('media.antivirus.enabled', false)) {
            $scanner = new ClamAVScanner();
            $result = $scanner->scan($file->getRealPath());

            if ($result->isInfected()) {
                throw new MalwareDetectedException("Malware detected: {$result->getVirusName()}");
            }
        }
    }

    public function generateSecureUrl(Media $media, array $options = []): string
    {
        // Check access permissions
        if (!$this->canAccess(auth()->user(), $media)) {
            throw new UnauthorizedAccessException("User cannot access this media");
        }

        $expiration = $options['expires'] ?? now()->addHours(1);
        $action = $options['action'] ?? 'read';

        // Generate signed URL
        $signature = hash_hmac('sha256', implode('|', [
            $media->id,
            $action,
            $expiration->timestamp,
            auth()->id(),
        ]), config('app.key'));

        return route('media.secure', [
            'media' => $media->id,
            'action' => $action,
            'expires' => $expiration->timestamp,
            'signature' => $signature,
            'user' => auth()->id(),
        ]);
    }

    public function validateSecureAccess(string $mediaId, string $action, int $expires, string $signature, string $userId): bool
    {
        // Check expiration
        if (now()->timestamp > $expires) {
            throw new ExpiredUrlException("Secure URL has expired");
        }

        // Verify signature
        $expectedSignature = hash_hmac('sha256', implode('|', [
            $mediaId,
            $action,
            $expires,
            $userId,
        ]), config('app.key'));

        if (!hash_equals($expectedSignature, $signature)) {
            throw new InvalidSignatureException("Invalid URL signature");
        }

        // Verify user permissions
        $media = Media::findOrFail($mediaId);
        $user = User::findOrFail($userId);

        return $this->canAccess($user, $media, $action);
    }

    private function canAccess(User $user, Media $media, string $action = 'read'): bool
    {
        // Check if user owns the media
        if ($media->user_id === $user->id) {
            return true;
        }

        // Check if user has access to the model that owns the media
        if ($media->model && method_exists($media->model, 'canBeAccessedBy')) {
            return $media->model->canBeAccessedBy($user, $action);
        }

        // Check permissions based on collection
        return $user->can("{$action}_media", $media);
    }
}

// Access logging and analytics
class MediaAccessLogger
{
    public function logAccess(Media $media, User $user, string $action, array $context = []): void
    {
        MediaAccessLog::create([
            'media_id' => $media->id,
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
            'context' => $context,
            'accessed_at' => now(),
        ]);

        // Real-time analytics
        $this->updateAccessMetrics($media, $action);
    }

    private function updateAccessMetrics(Media $media, string $action): void
    {
        // Update access counters
        $media->increment("{$action}_count");
        $media->touch('last_accessed_at');

        // Update daily metrics
        $today = now()->format('Y-m-d');
        MediaMetrics::updateOrCreate([
            'media_id' => $media->id,
            'date' => $today,
        ], [
            "{$action}_count" => DB::raw("{$action}_count + 1"),
        ]);
    }

    public function getAccessAnalytics(Media $media, string $period = '30d'): array
    {
        $startDate = match($period) {
            '24h' => now()->subDay(),
            '7d' => now()->subWeek(),
            '30d' => now()->subMonth(),
            '1y' => now()->subYear(),
            default => now()->subMonth()
        };

        return [
            'total_views' => $media->view_count,
            'total_downloads' => $media->download_count,
            'unique_viewers' => MediaAccessLog::where('media_id', $media->id)
                ->where('action', 'view')
                ->where('accessed_at', '>=', $startDate)
                ->distinct('user_id')
                ->count(),
            'popular_times' => $this->getPopularAccessTimes($media, $startDate),
            'geographic_distribution' => $this->getGeographicDistribution($media, $startDate),
            'device_breakdown' => $this->getDeviceBreakdown($media, $startDate),
        ];
    }
}
```

## 📊 Storage Management & Optimization

### Multi-Storage Architecture
```php
// Storage manager with intelligent routing
class StorageManager
{
    public function __construct(
        private array $disks = [],
        private StorageOptimizer $optimizer
    ) {}

    public function getBestDiskForFile(UploadedFile $file, array $requirements = []): string
    {
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Route based on file type and size
        if (str_starts_with($mimeType, 'image/') && $fileSize < 5 * 1024 * 1024) {
            return 'images_fast'; // SSD storage for small images
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'videos_archive'; // Archive storage for videos
        }

        if ($fileSize > 100 * 1024 * 1024) {
            return 's3_ia'; // S3 Infrequent Access for large files
        }

        // Default to standard storage
        return 'standard';
    }

    public function migrateToOptimalStorage(Media $media): bool
    {
        $currentDisk = $media->disk;
        $optimalDisk = $this->getOptimalDiskForMedia($media);

        if ($currentDisk === $optimalDisk) {
            return true; // Already on optimal storage
        }

        try {
            // Copy file to new storage
            $sourceFile = Storage::disk($currentDisk)->get($media->path);
            $newPath = $this->generatePathForDisk($media, $optimalDisk);

            Storage::disk($optimalDisk)->put($newPath, $sourceFile);

            // Update media record
            $media->update([
                'disk' => $optimalDisk,
                'path' => $newPath,
                'migrated_at' => now(),
            ]);

            // Clean up old file after delay (safety measure)
            dispatch(new CleanupOldMediaFileJob($currentDisk, $media->path))
                ->delay(now()->addHours(24));

            return true;

        } catch (Exception $e) {
            Log::error('Failed to migrate media to optimal storage', [
                'media_id' => $media->id,
                'from_disk' => $currentDisk,
                'to_disk' => $optimalDisk,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function getOptimalDiskForMedia(Media $media): string
    {
        $accessFrequency = $this->getAccessFrequency($media);
        $fileAge = $media->created_at->diffInDays(now());

        // Frequently accessed recent files -> Fast storage
        if ($accessFrequency > 10 && $fileAge < 30) {
            return 'fast_ssd';
        }

        // Moderately accessed files -> Standard storage
        if ($accessFrequency > 1 && $fileAge < 180) {
            return 'standard';
        }

        // Rarely accessed old files -> Archive storage
        return 'archive';
    }
}

// Storage cost optimization
class StorageCostOptimizer
{
    public function analyzeStorageCosts(): array
    {
        $disks = config('filesystems.disks');
        $analysis = [];

        foreach ($disks as $diskName => $config) {
            $analysis[$diskName] = [
                'total_files' => Media::where('disk', $diskName)->count(),
                'total_size' => Media::where('disk', $diskName)->sum('size'),
                'estimated_monthly_cost' => $this->calculateMonthlyCost($diskName),
                'optimization_opportunities' => $this->getOptimizationOpportunities($diskName),
            ];
        }

        return $analysis;
    }

    public function getOptimizationRecommendations(): array
    {
        return [
            'migrate_to_archive' => $this->getFilesForArchive(),
            'compress_images' => $this->getImagesForCompression(),
            'delete_unused' => $this->getUnusedFiles(),
            'cleanup_temp' => $this->getTempFilesForCleanup(),
        ];
    }

    private function getFilesForArchive(): Collection
    {
        return Media::where('created_at', '<', now()->subMonths(6))
            ->whereHas('accessLogs', function ($query) {
                $query->where('accessed_at', '<', now()->subMonths(3));
            }, '<', 5) // Less than 5 accesses in last 3 months
            ->where('disk', '!=', 'archive')
            ->get();
    }

    private function getImagesForCompression(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 1024 * 1024) // Larger than 1MB
            ->whereNull('compressed_at')
            ->get();
    }
}
```

## 🎨 Media Collections & Organization

### Advanced Collection System
```php
// Media collection with advanced features
class MediaCollectionManager
{
    public function createSmartCollection(string $name, array $rules): MediaCollection
    {
        $collection = MediaCollection::create([
            'name' => $name,
            'rules' => $rules,
            'auto_organize' => true,
        ]);

        // Apply rules to existing media
        $this->applyCollectionRules($collection);

        return $collection;
    }

    public function applyCollectionRules(MediaCollection $collection): void
    {
        $rules = $collection->rules;

        $query = Media::query();

        // Apply MIME type filters
        if (isset($rules['mime_types'])) {
            $query->whereIn('mime_type', $rules['mime_types']);
        }

        // Apply size filters
        if (isset($rules['min_size'])) {
            $query->where('size', '>=', $rules['min_size']);
        }
        if (isset($rules['max_size'])) {
            $query->where('size', '<=', $rules['max_size']);
        }

        // Apply date filters
        if (isset($rules['created_after'])) {
            $query->where('created_at', '>=', $rules['created_after']);
        }

        // Apply custom metadata filters
        if (isset($rules['metadata'])) {
            foreach ($rules['metadata'] as $key => $value) {
                $query->whereJsonContains("custom_properties->{$key}", $value);
            }
        }

        // Add matching media to collection
        $matchingMedia = $query->get();
        foreach ($matchingMedia as $media) {
            $media->update(['collection_name' => $collection->name]);
        }
    }

    public function organizeByAI(Collection $mediaItems): array
    {
        // Use AI/ML to automatically categorize media
        $categories = [];

        foreach ($mediaItems as $media) {
            if ($media->isImage()) {
                $category = $this->categorizeImage($media);
            } elseif ($media->isVideo()) {
                $category = $this->categorizeVideo($media);
            } else {
                $category = $this->categorizeDocument($media);
            }

            $categories[$category][] = $media;
        }

        // Create collections for each category
        foreach ($categories as $categoryName => $items) {
            $this->createOrUpdateCollection($categoryName, $items);
        }

        return $categories;
    }

    private function categorizeImage(Media $media): string
    {
        // Extract image features and categorize
        $metadata = $media->custom_properties;

        // Check for faces
        if (isset($metadata['faces_detected']) && $metadata['faces_detected'] > 0) {
            return 'people';
        }

        // Check dimensions for category
        if ($media->width > $media->height && ($media->width / $media->height) > 2) {
            return 'panoramic';
        }

        // Use image analysis service
        return $this->analyzeImageContent($media);
    }
}
```

## 📈 Analytics & Performance Monitoring

### Comprehensive Media Analytics
```php
// Media analytics service
class MediaAnalyticsService
{
    public function getUsageStatistics(string $period = '30d'): array
    {
        $startDate = $this->getPeriodStartDate($period);

        return [
            'storage_usage' => $this->getStorageUsage($startDate),
            'bandwidth_usage' => $this->getBandwidthUsage($startDate),
            'popular_media' => $this->getPopularMedia($startDate),
            'upload_trends' => $this->getUploadTrends($startDate),
            'conversion_metrics' => $this->getConversionMetrics($startDate),
            'cost_analysis' => $this->getCostAnalysis($startDate),
        ];
    }

    private function getStorageUsage(Carbon $startDate): array
    {
        $disks = config('filesystems.disks');
        $usage = [];

        foreach (array_keys($disks) as $diskName) {
            $diskUsage = Media::where('disk', $diskName)
                ->where('created_at', '>=', $startDate)
                ->select([
                    DB::raw('COUNT(*) as file_count'),
                    DB::raw('SUM(size) as total_size'),
                    DB::raw('AVG(size) as average_size'),
                ])
                ->first();

            $usage[$diskName] = [
                'file_count' => $diskUsage->file_count,
                'total_size' => $diskUsage->total_size,
                'average_size' => $diskUsage->average_size,
                'size_formatted' => $this->formatBytes($diskUsage->total_size),
            ];
        }

        return $usage;
    }

    private function getBandwidthUsage(Carbon $startDate): array
    {
        return [
            'downloads' => MediaAccessLog::where('action', 'download')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'streams' => MediaAccessLog::where('action', 'stream')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'previews' => MediaAccessLog::where('action', 'preview')
                ->where('accessed_at', '>=', $startDate)
                ->count(),
        ];
    }

    public function generateOptimizationReport(): array
    {
        return [
            'duplicate_files' => $this->findDuplicateFiles(),
            'large_unused_files' => $this->findLargeUnusedFiles(),
            'conversion_opportunities' => $this->findConversionOpportunities(),
            'archive_candidates' => $this->findArchiveCandidates(),
            'cost_optimization' => $this->getCostOptimizationSuggestions(),
        ];
    }

    private function findDuplicateFiles(): Collection
    {
        return Media::select('hash', DB::raw('COUNT(*) as count'))
            ->whereNotNull('hash')
            ->groupBy('hash')
            ->having('count', '>', 1)
            ->with('media')
            ->get();
    }

    private function findConversionOpportunities(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 500 * 1024) // Larger than 500KB
            ->whereDoesntHave('conversions', function ($query) {
                $query->where('conversion_name', 'webp');
            })
            ->get();
    }
}
```

## 🚀 Modern Laravel 12 + PHP 8.3 Optimizations

### Enhanced Type Safety & Enums
```php
// Modern media enums
enum MediaType: string
{
    case IMAGE = 'image';
    case VIDEO = 'video';
    case AUDIO = 'audio';
    case DOCUMENT = 'document';
    case ARCHIVE = 'archive';

    public function allowedMimeTypes(): array
    {
        return match($this) {
            self::IMAGE => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            self::VIDEO => ['video/mp4', 'video/webm', 'video/quicktime'],
            self::AUDIO => ['audio/mpeg', 'audio/wav', 'audio/ogg'],
            self::DOCUMENT => ['application/pdf', 'application/msword'],
            self::ARCHIVE => ['application/zip', 'application/x-rar'],
        };
    }

    public function maxFileSize(): int
    {
        return match($this) {
            self::IMAGE => 10 * 1024 * 1024,    // 10MB
            self::VIDEO => 500 * 1024 * 1024,   // 500MB
            self::AUDIO => 50 * 1024 * 1024,    // 50MB
            self::DOCUMENT => 25 * 1024 * 1024, // 25MB
            self::ARCHIVE => 100 * 1024 * 1024, // 100MB
        };
    }
}

enum StorageTier: string
{
    case HOT = 'hot';           // Frequently accessed
    case WARM = 'warm';         // Occasionally accessed
    case COLD = 'cold';         // Rarely accessed
    case ARCHIVE = 'archive';   // Long-term storage

    public function diskName(): string
    {
        return match($this) {
            self::HOT => 'fast_ssd',
            self::WARM => 'standard',
            self::COLD => 's3_standard',
            self::ARCHIVE => 's3_glacier',
        };
    }

    public function costPerGB(): float
    {
        return match($this) {
            self::HOT => 0.25,
            self::WARM => 0.15,
            self::COLD => 0.10,
            self::ARCHIVE => 0.05,
        };
    }
}
```

### Readonly Configuration Objects
```php
// Immutable upload configuration
readonly class UploadConfiguration
{
    public function __construct(
        public MediaType $mediaType,
        public StorageTier $storageTier,
        public bool $virusScanning,
        public bool $autoConversions,
        public array $allowedMimes,
        public int $maxFileSize,
        public string $uploadPath,
        public ?int $expiresAfterDays = null
    ) {}
}

readonly class ConversionConfiguration
{
    public function __construct(
        public string $name,
        public int $width,
        public int $height,
        public int $quality,
        public string $format,
        public bool $optimize,
        public array $filters = []
    ) {}
}
```

## 🎯 Success Metrics & Monitoring

### Performance Targets
- **Upload Speed**: <5s for files up to 10MB
- **Conversion Time**: <30s for standard image conversions
- **Storage Efficiency**: >95% utilization
- **Access Speed**: <200ms for cached files
- **Uptime**: 99.9% availability

### Quality Metrics
- **File Integrity**: 100% (hash verification)
- **Security Compliance**: Zero breaches
- **Storage Cost Optimization**: 20% reduction through tiering
- **User Satisfaction**: >95% upload success rate
- **System Performance**: <2GB memory usage per worker

Il modulo Media rappresenta un componente critico per user experience e richiede particolare attenzione per security, performance e scalabilità, specialmente con grandi volumi di file e traffico elevato.

---

<!-- Merged from FILE_MANAGEMENT_ARCHITECTURE.md, which collided with this file on case-insensitive filesystems. -->

---
module: "Media"
type: concept
tags: [FILE, MANAGEMENT, ARCHITECTURE]
created: 2026-07-14
updated: 2026-07-14
qmd: "file management architecture"
related:
  - "./webm.md"
---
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
│   └── Rate Limiting
└── Analytics Layer
    ├── Usage Tracking
    ├── Performance Metrics
    ├── Cost Analysis
    └── Storage Optimization
```

## 📁 File Upload System

### Temporary Upload System
```php
// Secure temporary file handling
class TemporaryUpload extends BaseModel
{
    protected $fillable = [
        'session_id', 'file_name', 'mime_type', 'size',
        'disk', 'path', 'hash', 'metadata', 'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'expires_at' => 'datetime',
            'uploaded_at' => 'datetime',
        ];
    }

    // Automatic cleanup of expired uploads
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '<', now());
    }

    // Convert temporary upload to permanent media
    public function convertToPermanentMedia(Model $model, string $collection = 'default'): Media
    {
        // Move file from temporary to permanent storage
        $permanentPath = $this->generatePermanentPath($model, $collection);
        Storage::disk($this->disk)->move($this->path, $permanentPath);

        // Create permanent media record
        $media = $model->addMedia(Storage::disk($this->disk)->path($permanentPath))
            ->usingName($this->file_name)
            ->usingFileName($this->generateSafeFileName())
            ->withCustomProperties($this->metadata ?? [])
            ->toMediaCollection($collection);

        // Clean up temporary record
        $this->delete();

        return $media;
    }
}

// Advanced upload service
class FileUploadService
{
    public function __construct(
        private readonly StorageManager $storageManager,
        private readonly SecurityService $securityService,
        private readonly ConversionService $conversionService
    ) {}

    public function uploadTemporary(UploadedFile $file, array $options = []): TemporaryUpload
    {
        // Security validation
        $this->validateFileUpload($file, $options);

        // Generate secure paths and names
        $sessionId = session()->getId();
        $hash = hash_file('sha256', $file->getRealPath());
        $safeName = $this->generateSafeFileName($file);
        $path = $this->generateTemporaryPath($sessionId, $safeName);

        // Store file
        $disk = $options['disk'] ?? config('media.temporary_disk', 'local');
        $storedPath = $file->storeAs(dirname($path), basename($path), $disk);

        // Extract metadata
        $metadata = $this->extractMetadata($file);

        // Create temporary record
        return TemporaryUpload::create([
            'session_id' => $sessionId,
            'file_name' => $file->getClientOriginalName(),
            'safe_name' => $safeName,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'disk' => $disk,
            'path' => $storedPath,
            'hash' => $hash,
            'metadata' => $metadata,
            'expires_at' => now()->addHours(config('media.temporary_ttl', 24)),
        ]);
    }

    public function uploadDirect(UploadedFile $file, Model $model, string $collection = 'default'): Media
    {
        // Security and validation
        $this->validateFileUpload($file, ['direct' => true]);

        // Direct upload to permanent storage
        $mediaAdder = $model->addMediaFromRequest('file');

        if ($this->shouldConvert($file)) {
            $mediaAdder->performOnConversions(function (ConversionConfiguration $conversion) {
                $conversion->quality(85)->optimize();
            });
        }

        return $mediaAdder->toMediaCollection($collection);
    }

    private function validateFileUpload(UploadedFile $file, array $options = []): void
    {
        // File size validation
        $maxSize = $options['max_size'] ?? config('media.max_file_size', 10 * 1024 * 1024);
        if ($file->getSize() > $maxSize) {
            throw new FileTooLargeException("File size exceeds maximum allowed size of {$maxSize} bytes");
        }

        // MIME type validation
        $allowedMimes = $options['allowed_mimes'] ?? config('media.allowed_mime_types', []);
        if (!empty($allowedMimes) && !in_array($file->getMimeType(), $allowedMimes)) {
            throw new InvalidMimeTypeException("MIME type {$file->getMimeType()} is not allowed");
        }

        // Virus scanning (if enabled)
        if (config('media.virus_scanning_enabled', false)) {
            $this->securityService->scanForViruses($file);
        }

        // Content validation (check file headers)
        $this->securityService->validateFileContent($file);
    }
}
```

### Direct S3 Upload System
```php
// S3 direct upload for large files
class S3DirectUploadService
{
    public function generatePresignedUrl(array $parameters): array
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $region = config('filesystems.disks.s3.region');
        $key = $this->generateSecureKey($parameters);

        $s3Client = new S3Client([
            'version' => 'latest',
            'region' => $region,
            'credentials' => [
                'key' => config('filesystems.disks.s3.key'),
                'secret' => config('filesystems.disks.s3.secret'),
            ],
        ]);

        $cmd = $s3Client->getCommand('PutObject', [
            'Bucket' => $bucket,
            'Key' => $key,
            'ContentType' => $parameters['content_type'],
            'ContentLength' => $parameters['file_size'],
            'Metadata' => [
                'uploaded-by' => auth()->id(),
                'session-id' => session()->getId(),
                'upload-timestamp' => now()->toISOString(),
            ],
        ]);

        $presignedUrl = $s3Client->createPresignedRequest($cmd, '+20 minutes');

        return [
            'url' => (string) $presignedUrl->getUri(),
            'key' => $key,
            'bucket' => $bucket,
            'expires_at' => now()->addMinutes(20)->toISOString(),
            'fields' => [
                'Content-Type' => $parameters['content_type'],
                'Content-Length' => $parameters['file_size'],
            ],
        ];
    }

    public function confirmUpload(string $key, array $metadata = []): Media
    {
        // Verify file exists in S3
        $s3Client = $this->getS3Client();

        try {
            $result = $s3Client->headObject([
                'Bucket' => config('filesystems.disks.s3.bucket'),
                'Key' => $key,
            ]);

            // Create media record
            $media = new Media([
                'file_name' => basename($key),
                'path' => $key,
                'disk' => 's3',
                'mime_type' => $result['ContentType'],
                'size' => $result['ContentLength'],
                'metadata' => array_merge($metadata, [
                    's3_etag' => $result['ETag'],
                    's3_last_modified' => $result['LastModified']->toISOString(),
                ]),
                'uploaded_at' => now(),
            ]);

            $media->save();

            // Queue post-processing if needed
            if ($this->shouldProcessAfterUpload($media)) {
                dispatch(new ProcessMediaJob($media));
            }

            return $media;

        } catch (S3Exception $e) {
            throw new MediaNotFoundException("File not found in S3: {$key}");
        }
    }
}
```

## 🖼️ Image & Video Processing

### Advanced Media Conversions
```php
// Media conversion system with Spatie integration
class MediaConversionService
{
    public function registerConversions(Media $media): void
    {
        $media->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->quality(85)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('medium')
            ->width(800)
            ->height(600)
            ->quality(90)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        $media->addMediaConversion('large')
            ->width(1920)
            ->height(1080)
            ->quality(95)
            ->format('webp')
            ->optimize()
            ->performOnCollections('images');

        // Video conversions
        if ($media->mime_type && str_starts_with($media->mime_type, 'video/')) {
            $this->registerVideoConversions($media);
        }
    }

    private function registerVideoConversions(Media $media): void
    {
        // Video thumbnail
        $media->addMediaConversion('video-thumb')
            ->extractVideoFrameAtSecond(5)
            ->width(640)
            ->height(480)
            ->quality(85)
            ->format('jpg');

        // Video preview (animated GIF)
        $media->addMediaConversion('video-preview')
            ->extractVideoFrameAtSecond(5, 3) // 3 frames starting at 5 seconds
            ->width(320)
            ->height(240)
            ->format('gif');

        // Compressed video versions
        $media->addMediaConversion('video-720p')
            ->width(1280)
            ->height(720)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');

        $media->addMediaConversion('video-480p')
            ->width(854)
            ->height(480)
            ->videoCodec('libx264')
            ->audioCodec('aac')
            ->format('mp4');
    }

    public function convertImage(Media $media, string $conversionName, array $options = []): string
    {
        $conversion = $media->getMediaConversion($conversionName);

        if (!$conversion) {
            throw new ConversionNotFoundException("Conversion '{$conversionName}' not found for media {$media->id}");
        }

        // Check if conversion already exists
        if ($media->hasGeneratedConversion($conversionName)) {
            return $media->getUrl($conversionName);
        }

        // Queue conversion job for large files
        if ($media->size > config('media.sync_conversion_threshold', 5 * 1024 * 1024)) {
            dispatch(new ConvertMediaJob($media, $conversionName, $options));
            return $media->getUrl(); // Return original while converting
        }

        // Synchronous conversion for small files
        $media->performConversions();
        return $media->getUrl($conversionName);
    }
}

// Advanced image manipulation
class ImageProcessingService
{
    public function applyWatermark(Media $media, array $watermarkConfig): Media
    {
        $conversionName = 'watermarked';

        $media->addMediaConversion($conversionName)
            ->watermark($watermarkConfig['path'])
            ->watermarkOpacity($watermarkConfig['opacity'] ?? 50)
            ->watermarkPosition($watermarkConfig['position'] ?? 'bottom-right')
            ->watermarkPadding($watermarkConfig['padding'] ?? 10)
            ->quality($watermarkConfig['quality'] ?? 90);

        $media->performConversions();

        return $media;
    }

    public function cropImage(Media $media, int $width, int $height, int $x = 0, int $y = 0): Media
    {
        $conversionName = "cropped_{$width}x{$height}";

        $media->addMediaConversion($conversionName)
            ->crop($width, $height, $x, $y)
            ->quality(90);

        $media->performConversions();

        return $media;
    }

    public function resizeImage(Media $media, int $width, int $height, bool $maintainAspectRatio = true): Media
    {
        $conversionName = "resized_{$width}x{$height}";

        $conversion = $media->addMediaConversion($conversionName)
            ->quality(90);

        if ($maintainAspectRatio) {
            $conversion->fit(Manipulations::FIT_CONTAIN, $width, $height);
        } else {
            $conversion->width($width)->height($height);
        }

        $media->performConversions();

        return $media;
    }
}
```

### Video Processing System
```php
// Advanced video processing
class VideoProcessingService
{
    public function extractSubtitles(Media $videoMedia): Collection
    {
        if (!$this->isVideo($videoMedia)) {
            throw new InvalidMediaTypeException('Media is not a video file');
        }

        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        $subtitles = collect();

        // Extract embedded subtitles
        foreach ($video->getStreams()->subtitles() as $index => $subtitle) {
            $subtitlePath = $this->extractSubtitleTrack($video, $index);

            $subtitleMedia = $videoMedia->model->addMedia($subtitlePath)
                ->usingName("Subtitles Track {$index}")
                ->withCustomProperties([
                    'subtitle_index' => $index,
                    'language' => $subtitle->get('language'),
                    'codec' => $subtitle->get('codec_name'),
                ])
                ->toMediaCollection('subtitles');

            $subtitles->push($subtitleMedia);
        }

        return $subtitles;
    }

    public function generateVideoPreview(Media $videoMedia, int $durationSeconds = 10): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Extract frames at regular intervals
        $frames = [];
        $interval = $durationSeconds / 10; // 10 frames

        for ($i = 0; $i < 10; $i++) {
            $timeCode = $i * $interval;
            $framePath = $this->extractFrame($video, $timeCode);
            $frames[] = $framePath;
        }

        // Create animated GIF from frames
        $gifPath = $this->createAnimatedGif($frames);

        // Add as media conversion
        return $videoMedia->model->addMedia($gifPath)
            ->usingName($videoMedia->name . ' - Preview')
            ->withCustomProperties([
                'type' => 'video_preview',
                'duration' => $durationSeconds,
                'parent_media_id' => $videoMedia->id,
            ])
            ->toMediaCollection('previews');
    }

    public function transcodeVideo(Media $videoMedia, string $format, array $options = []): Media
    {
        $ffmpeg = FFMpeg::create();
        $video = $ffmpeg->open($videoMedia->getPath());

        // Configure video codec
        $videoCodec = match($format) {
            'mp4' => new X264(),
            'webm' => new WebM(),
            'avi' => new X264('libxvid'),
            default => throw new UnsupportedFormatException("Format {$format} not supported")
        };

        // Configure audio codec
        $audioCodec = match($format) {
            'mp4' => new AAC(),
            'webm' => new Vorbis(),
            'avi' => new Mp3(),
            default => new AAC()
        };

        // Apply options
        if (isset($options['bitrate'])) {
            $videoCodec->setKiloBitrate($options['bitrate']);
        }

        if (isset($options['width'], $options['height'])) {
            $video->filters()->resize(new Dimension($options['width'], $options['height']));
        }

        // Save transcoded video
        $outputPath = $this->generateTranscodedPath($videoMedia, $format);
        $video->save($videoCodec, $outputPath);

        // Create media record for transcoded version
        return $videoMedia->model->addMedia($outputPath)
            ->usingName($videoMedia->name . " - {$format}")
            ->withCustomProperties([
                'type' => 'transcoded_video',
                'format' => $format,
                'parent_media_id' => $videoMedia->id,
                'transcode_options' => $options,
            ])
            ->toMediaCollection('videos');
    }
}
```

## 🔐 Security & Access Control

### Advanced Security System
```php
// Media security service
class MediaSecurityService
{
    public function validateFileContent(UploadedFile $file): void
    {
        // Check file signature against MIME type
        $expectedSignatures = $this->getMimeTypeSignatures($file->getMimeType());
        $fileSignature = $this->getFileSignature($file);

        if (!in_array($fileSignature, $expectedSignatures)) {
            throw new SuspiciousFileException("File signature doesn't match declared MIME type");
        }

        // Scan for embedded malicious content
        $this->scanForEmbeddedMalware($file);

        // Check for suspicious metadata
        $this->validateMetadata($file);
    }

    private function scanForEmbeddedMalware(UploadedFile $file): void
    {
        // Use ClamAV or similar antivirus
        if (config('media.antivirus.enabled', false)) {
            $scanner = new ClamAVScanner();
            $result = $scanner->scan($file->getRealPath());

            if ($result->isInfected()) {
                throw new MalwareDetectedException("Malware detected: {$result->getVirusName()}");
            }
        }
    }

    public function generateSecureUrl(Media $media, array $options = []): string
    {
        // Check access permissions
        if (!$this->canAccess(auth()->user(), $media)) {
            throw new UnauthorizedAccessException("User cannot access this media");
        }

        $expiration = $options['expires'] ?? now()->addHours(1);
        $action = $options['action'] ?? 'read';

        // Generate signed URL
        $signature = hash_hmac('sha256', implode('|', [
            $media->id,
            $action,
            $expiration->timestamp,
            auth()->id(),
        ]), config('app.key'));

        return route('media.secure', [
            'media' => $media->id,
            'action' => $action,
            'expires' => $expiration->timestamp,
            'signature' => $signature,
            'user' => auth()->id(),
        ]);
    }

    public function validateSecureAccess(string $mediaId, string $action, int $expires, string $signature, string $userId): bool
    {
        // Check expiration
        if (now()->timestamp > $expires) {
            throw new ExpiredUrlException("Secure URL has expired");
        }

        // Verify signature
        $expectedSignature = hash_hmac('sha256', implode('|', [
            $mediaId,
            $action,
            $expires,
            $userId,
        ]), config('app.key'));

        if (!hash_equals($expectedSignature, $signature)) {
            throw new InvalidSignatureException("Invalid URL signature");
        }

        // Verify user permissions
        $media = Media::findOrFail($mediaId);
        $user = User::findOrFail($userId);

        return $this->canAccess($user, $media, $action);
    }

    private function canAccess(User $user, Media $media, string $action = 'read'): bool
    {
        // Check if user owns the media
        if ($media->user_id === $user->id) {
            return true;
        }

        // Check if user has access to the model that owns the media
        if ($media->model && method_exists($media->model, 'canBeAccessedBy')) {
            return $media->model->canBeAccessedBy($user, $action);
        }

        // Check permissions based on collection
        return $user->can("{$action}_media", $media);
    }
}

// Access logging and analytics
class MediaAccessLogger
{
    public function logAccess(Media $media, User $user, string $action, array $context = []): void
    {
        MediaAccessLog::create([
            'media_id' => $media->id,
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
            'context' => $context,
            'accessed_at' => now(),
        ]);

        // Real-time analytics
        $this->updateAccessMetrics($media, $action);
    }

    private function updateAccessMetrics(Media $media, string $action): void
    {
        // Update access counters
        $media->increment("{$action}_count");
        $media->touch('last_accessed_at');

        // Update daily metrics
        $today = now()->format('Y-m-d');
        MediaMetrics::updateOrCreate([
            'media_id' => $media->id,
            'date' => $today,
        ], [
            "{$action}_count" => DB::raw("{$action}_count + 1"),
        ]);
    }

    public function getAccessAnalytics(Media $media, string $period = '30d'): array
    {
        $startDate = match($period) {
            '24h' => now()->subDay(),
            '7d' => now()->subWeek(),
            '30d' => now()->subMonth(),
            '1y' => now()->subYear(),
            default => now()->subMonth()
        };

        return [
            'total_views' => $media->view_count,
            'total_downloads' => $media->download_count,
            'unique_viewers' => MediaAccessLog::where('media_id', $media->id)
                ->where('action', 'view')
                ->where('accessed_at', '>=', $startDate)
                ->distinct('user_id')
                ->count(),
            'popular_times' => $this->getPopularAccessTimes($media, $startDate),
            'geographic_distribution' => $this->getGeographicDistribution($media, $startDate),
            'device_breakdown' => $this->getDeviceBreakdown($media, $startDate),
        ];
    }
}
```

## 📊 Storage Management & Optimization

### Multi-Storage Architecture
```php
// Storage manager with intelligent routing
class StorageManager
{
    public function __construct(
        private array $disks = [],
        private StorageOptimizer $optimizer
    ) {}

    public function getBestDiskForFile(UploadedFile $file, array $requirements = []): string
    {
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Route based on file type and size
        if (str_starts_with($mimeType, 'image/') && $fileSize < 5 * 1024 * 1024) {
            return 'images_fast'; // SSD storage for small images
        }

        if (str_starts_with($mimeType, 'video/')) {
            return 'videos_archive'; // Archive storage for videos
        }

        if ($fileSize > 100 * 1024 * 1024) {
            return 's3_ia'; // S3 Infrequent Access for large files
        }

        // Default to standard storage
        return 'standard';
    }

    public function migrateToOptimalStorage(Media $media): bool
    {
        $currentDisk = $media->disk;
        $optimalDisk = $this->getOptimalDiskForMedia($media);

        if ($currentDisk === $optimalDisk) {
            return true; // Already on optimal storage
        }

        try {
            // Copy file to new storage
            $sourceFile = Storage::disk($currentDisk)->get($media->path);
            $newPath = $this->generatePathForDisk($media, $optimalDisk);

            Storage::disk($optimalDisk)->put($newPath, $sourceFile);

            // Update media record
            $media->update([
                'disk' => $optimalDisk,
                'path' => $newPath,
                'migrated_at' => now(),
            ]);

            // Clean up old file after delay (safety measure)
            dispatch(new CleanupOldMediaFileJob($currentDisk, $media->path))
                ->delay(now()->addHours(24));

            return true;

        } catch (Exception $e) {
            Log::error('Failed to migrate media to optimal storage', [
                'media_id' => $media->id,
                'from_disk' => $currentDisk,
                'to_disk' => $optimalDisk,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function getOptimalDiskForMedia(Media $media): string
    {
        $accessFrequency = $this->getAccessFrequency($media);
        $fileAge = $media->created_at->diffInDays(now());

        // Frequently accessed recent files -> Fast storage
        if ($accessFrequency > 10 && $fileAge < 30) {
            return 'fast_ssd';
        }

        // Moderately accessed files -> Standard storage
        if ($accessFrequency > 1 && $fileAge < 180) {
            return 'standard';
        }

        // Rarely accessed old files -> Archive storage
        return 'archive';
    }
}

// Storage cost optimization
class StorageCostOptimizer
{
    public function analyzeStorageCosts(): array
    {
        $disks = config('filesystems.disks');
        $analysis = [];

        foreach ($disks as $diskName => $config) {
            $analysis[$diskName] = [
                'total_files' => Media::where('disk', $diskName)->count(),
                'total_size' => Media::where('disk', $diskName)->sum('size'),
                'estimated_monthly_cost' => $this->calculateMonthlyCost($diskName),
                'optimization_opportunities' => $this->getOptimizationOpportunities($diskName),
            ];
        }

        return $analysis;
    }

    public function getOptimizationRecommendations(): array
    {
        return [
            'migrate_to_archive' => $this->getFilesForArchive(),
            'compress_images' => $this->getImagesForCompression(),
            'delete_unused' => $this->getUnusedFiles(),
            'cleanup_temp' => $this->getTempFilesForCleanup(),
        ];
    }

    private function getFilesForArchive(): Collection
    {
        return Media::where('created_at', '<', now()->subMonths(6))
            ->whereHas('accessLogs', function ($query) {
                $query->where('accessed_at', '<', now()->subMonths(3));
            }, '<', 5) // Less than 5 accesses in last 3 months
            ->where('disk', '!=', 'archive')
            ->get();
    }

    private function getImagesForCompression(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 1024 * 1024) // Larger than 1MB
            ->whereNull('compressed_at')
            ->get();
    }
}
```

## 🎨 Media Collections & Organization

### Advanced Collection System
```php
// Media collection with advanced features
class MediaCollectionManager
{
    public function createSmartCollection(string $name, array $rules): MediaCollection
    {
        $collection = MediaCollection::create([
            'name' => $name,
            'rules' => $rules,
            'auto_organize' => true,
        ]);

        // Apply rules to existing media
        $this->applyCollectionRules($collection);

        return $collection;
    }

    public function applyCollectionRules(MediaCollection $collection): void
    {
        $rules = $collection->rules;

        $query = Media::query();

        // Apply MIME type filters
        if (isset($rules['mime_types'])) {
            $query->whereIn('mime_type', $rules['mime_types']);
        }

        // Apply size filters
        if (isset($rules['min_size'])) {
            $query->where('size', '>=', $rules['min_size']);
        }
        if (isset($rules['max_size'])) {
            $query->where('size', '<=', $rules['max_size']);
        }

        // Apply date filters
        if (isset($rules['created_after'])) {
            $query->where('created_at', '>=', $rules['created_after']);
        }

        // Apply custom metadata filters
        if (isset($rules['metadata'])) {
            foreach ($rules['metadata'] as $key => $value) {
                $query->whereJsonContains("custom_properties->{$key}", $value);
            }
        }

        // Add matching media to collection
        $matchingMedia = $query->get();
        foreach ($matchingMedia as $media) {
            $media->update(['collection_name' => $collection->name]);
        }
    }

    public function organizeByAI(Collection $mediaItems): array
    {
        // Use AI/ML to automatically categorize media
        $categories = [];

        foreach ($mediaItems as $media) {
            if ($media->isImage()) {
                $category = $this->categorizeImage($media);
            } elseif ($media->isVideo()) {
                $category = $this->categorizeVideo($media);
            } else {
                $category = $this->categorizeDocument($media);
            }

            $categories[$category][] = $media;
        }

        // Create collections for each category
        foreach ($categories as $categoryName => $items) {
            $this->createOrUpdateCollection($categoryName, $items);
        }

        return $categories;
    }

    private function categorizeImage(Media $media): string
    {
        // Extract image features and categorize
        $metadata = $media->custom_properties;

        // Check for faces
        if (isset($metadata['faces_detected']) && $metadata['faces_detected'] > 0) {
            return 'people';
        }

        // Check dimensions for category
        if ($media->width > $media->height && ($media->width / $media->height) > 2) {
            return 'panoramic';
        }

        // Use image analysis service
        return $this->analyzeImageContent($media);
    }
}
```

## 📈 Analytics & Performance Monitoring

### Comprehensive Media Analytics
```php
// Media analytics service
class MediaAnalyticsService
{
    public function getUsageStatistics(string $period = '30d'): array
    {
        $startDate = $this->getPeriodStartDate($period);

        return [
            'storage_usage' => $this->getStorageUsage($startDate),
            'bandwidth_usage' => $this->getBandwidthUsage($startDate),
            'popular_media' => $this->getPopularMedia($startDate),
            'upload_trends' => $this->getUploadTrends($startDate),
            'conversion_metrics' => $this->getConversionMetrics($startDate),
            'cost_analysis' => $this->getCostAnalysis($startDate),
        ];
    }

    private function getStorageUsage(Carbon $startDate): array
    {
        $disks = config('filesystems.disks');
        $usage = [];

        foreach (array_keys($disks) as $diskName) {
            $diskUsage = Media::where('disk', $diskName)
                ->where('created_at', '>=', $startDate)
                ->select([
                    DB::raw('COUNT(*) as file_count'),
                    DB::raw('SUM(size) as total_size'),
                    DB::raw('AVG(size) as average_size'),
                ])
                ->first();

            $usage[$diskName] = [
                'file_count' => $diskUsage->file_count,
                'total_size' => $diskUsage->total_size,
                'average_size' => $diskUsage->average_size,
                'size_formatted' => $this->formatBytes($diskUsage->total_size),
            ];
        }

        return $usage;
    }

    private function getBandwidthUsage(Carbon $startDate): array
    {
        return [
            'downloads' => MediaAccessLog::where('action', 'download')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'streams' => MediaAccessLog::where('action', 'stream')
                ->where('accessed_at', '>=', $startDate)
                ->join('media', 'media_access_logs.media_id', '=', 'media.id')
                ->sum('media.size'),
            'previews' => MediaAccessLog::where('action', 'preview')
                ->where('accessed_at', '>=', $startDate)
                ->count(),
        ];
    }

    public function generateOptimizationReport(): array
    {
        return [
            'duplicate_files' => $this->findDuplicateFiles(),
            'large_unused_files' => $this->findLargeUnusedFiles(),
            'conversion_opportunities' => $this->findConversionOpportunities(),
            'archive_candidates' => $this->findArchiveCandidates(),
            'cost_optimization' => $this->getCostOptimizationSuggestions(),
        ];
    }

    private function findDuplicateFiles(): Collection
    {
        return Media::select('hash', DB::raw('COUNT(*) as count'))
            ->whereNotNull('hash')
            ->groupBy('hash')
            ->having('count', '>', 1)
            ->with('media')
            ->get();
    }

    private function findConversionOpportunities(): Collection
    {
        return Media::where('mime_type', 'like', 'image/%')
            ->where('size', '>', 500 * 1024) // Larger than 500KB
            ->whereDoesntHave('conversions', function ($query) {
                $query->where('conversion_name', 'webp');
            })
            ->get();
    }
}
```

## 🚀 Modern Laravel 12 + PHP 8.3 Optimizations

### Enhanced Type Safety & Enums
```php
// Modern media enums
enum MediaType: string
{
    case IMAGE = 'image';
    case VIDEO = 'video';
    case AUDIO = 'audio';
    case DOCUMENT = 'document';
    case ARCHIVE = 'archive';

    public function allowedMimeTypes(): array
    {
        return match($this) {
            self::IMAGE => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            self::VIDEO => ['video/mp4', 'video/webm', 'video/quicktime'],
            self::AUDIO => ['audio/mpeg', 'audio/wav', 'audio/ogg'],
            self::DOCUMENT => ['application/pdf', 'application/msword'],
            self::ARCHIVE => ['application/zip', 'application/x-rar'],
        };
    }

    public function maxFileSize(): int
    {
        return match($this) {
            self::IMAGE => 10 * 1024 * 1024,    // 10MB
            self::VIDEO => 500 * 1024 * 1024,   // 500MB
            self::AUDIO => 50 * 1024 * 1024,    // 50MB
            self::DOCUMENT => 25 * 1024 * 1024, // 25MB
            self::ARCHIVE => 100 * 1024 * 1024, // 100MB
        };
    }
}

enum StorageTier: string
{
    case HOT = 'hot';           // Frequently accessed
    case WARM = 'warm';         // Occasionally accessed
    case COLD = 'cold';         // Rarely accessed
    case ARCHIVE = 'archive';   // Long-term storage

    public function diskName(): string
    {
        return match($this) {
            self::HOT => 'fast_ssd',
            self::WARM => 'standard',
            self::COLD => 's3_standard',
            self::ARCHIVE => 's3_glacier',
        };
    }

    public function costPerGB(): float
    {
        return match($this) {
            self::HOT => 0.25,
            self::WARM => 0.15,
            self::COLD => 0.10,
            self::ARCHIVE => 0.05,
        };
    }
}
```

### Readonly Configuration Objects
```php
// Immutable upload configuration
readonly class UploadConfiguration
{
    public function __construct(
        public MediaType $mediaType,
        public StorageTier $storageTier,
        public bool $virusScanning,
        public bool $autoConversions,
        public array $allowedMimes,
        public int $maxFileSize,
        public string $uploadPath,
        public ?int $expiresAfterDays = null
    ) {}
}

readonly class ConversionConfiguration
{
    public function __construct(
        public string $name,
        public int $width,
        public int $height,
        public int $quality,
        public string $format,
        public bool $optimize,
        public array $filters = []
    ) {}
}
```

## 🎯 Success Metrics & Monitoring

### Performance Targets
- **Upload Speed**: <5s for files up to 10MB
- **Conversion Time**: <30s for standard image conversions
- **Storage Efficiency**: >95% utilization
- **Access Speed**: <200ms for cached files
- **Uptime**: 99.9% availability

### Quality Metrics
- **File Integrity**: 100% (hash verification)
- **Security Compliance**: Zero breaches
- **Storage Cost Optimization**: 20% reduction through tiering
- **User Satisfaction**: >95% upload success rate
- **System Performance**: <2GB memory usage per worker

Il modulo Media rappresenta un componente critico per user experience e richiede particolare attenzione per security, performance e scalabilità, specialmente con grandi volumi di file e traffico elevato.

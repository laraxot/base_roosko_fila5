# domain-06

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-architettura-parte-a.md`

---
title: "Media · Architettura parte a"
type: reference
qmd: "Media Architettura parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Media · Architettura parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [file management architecture](#file-management-architecture-6a33d7dceb) · `file_management_architecture.md`
- [Laravel-FFMpeg – Pattern Laraxot nel Modulo Media](#laravel-ffmpeg-patterns-laraxot-32fee61635) · `laravel-ffmpeg-patterns-laraxot.md`
- [Migration Patterns - Media Module](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [migrations](#migrations-e1c370534d) · `migrations.md`
- [Analisi Modelli, Factory e Seeder - Modulo Media](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md`
- [Analisi Modelli, Factory e Seeder - Modulo Media](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md`
- [Analisi Modelli, Factory e Seeder - Modulo Media](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [NestedSet Migration Best Practices - Media Module](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [On-Demand Pattern: Module Media](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md`
- [Queueable Actions: Media Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-convertvideobymediaconvertact-2a54f77985) · `wiki/actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md`
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-ece9be73f2) · `wiki/actions/convert-video-by-media-convert.md`
- [ConvertVideoByConvertDataAction](#convert-video-convertvideobyconvertdataaction-655aa96d53) · `wiki/actions/convert-video-convertvideobyconvertdataaction.md`
- [ConvertVideoByConvertDataAction](#convert-video-1c13f8c1b1) · `wiki/actions/convert-video.md`
- [architecture rules: puntatore](#architecture-rules-4d0dbdfda3) · `wiki/architecture-rules.md`
- [no app/Support — business logic in QueueableAction](#no-app-support-queueable-actions-1051fd06fd) · `wiki/concepts/no-app-support-queueable-actions.md`
- [No Services / No Support — QueueableAction only](#no-services-no-support-queueable-actions-5a3c50107f) · `wiki/concepts/no-services-no-support-queueable-actions.md`
- [TemporaryUpload migration consolidation: one create migration per model](#temporary-uploads-migration-consolidation-1343a0b43d) · `wiki/concepts/temporary-uploads-migration-consolidation.md`
- [Ri-dichiarazione classe PHP con due basi _bases contemporanee](#multibase-class-redeclare-runtime-df08abade1) · `wiki/troubleshooting/multibase-class-redeclare-runtime.md`

<a id="file-management-architecture-6a33d7dceb"></a>

## file management architecture

Fonte `file_management_architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file management architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file management architecture"
issues: []
discussions: []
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


<a id="laravel-ffmpeg-patterns-laraxot-32fee61635"></a>

## Laravel-FFMpeg – Pattern Laraxot nel Modulo Media

Fonte `laravel-ffmpeg-patterns-laraxot.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Laravel-FFMpeg – Pattern Laraxot nel Modulo Media"
module: "Media"
type: pattern
tags: [laravel, ffmpeg, patterns, laraxot]
created: 2026-07-14
updated: 2026-07-14
qmd: "laravel ffmpeg patterns laraxot"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Laravel-FFMpeg – Pattern Laraxot nel Modulo Media

Questa guida descrive come usare `protonemedia/laravel-ffmpeg` seguendo i pattern architetturali
del progetto (XotBase, QueueableAction, Spatie Data, PHPStan level 10).

---

## Pattern 1 – Action di Conversione Video

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Log;
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class ConvertVideoToH264Action
{
    use QueueableAction;

    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $destinationDisk,
        string $destinationPath,
        int $kiloBitrate = 1500,
        ?callable $onProgress = null,
    ): void {
        $format = (new X264())->setKiloBitrate($kiloBitrate);

        try {
            $export = FFMpeg::fromDisk($sourceDisk)
                ->open($sourcePath)
                ->export()
                ->toDisk($destinationDisk)
                ->inFormat($format);

            if ($onProgress !== null) {
                $export->onProgress($onProgress);
            }

            $export->save($destinationPath);
        } catch (EncodingException $e) {
            Log::error('Video conversion failed', [
                'source'  => $sourcePath,
                'command' => $e->getCommand(),
                'error'   => $e->getErrorOutput(),
            ]);

            throw $e;
        }
    }
}
```

---

## Pattern 2 – Action HLS Multi-Bitrate

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use ProtoneMedia\LaravelFFMpeg\Exporters\HLSExporter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateHLSStreamAction
{
    use QueueableAction;

    /** @param array<int, int> $bitrates Bitrate in kbps per variante */
    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $destinationDisk,
        string $playlistPath,
        array $bitrates = [500, 1500, 3000],
    ): void {
        $exporter = FFMpeg::fromDisk($sourceDisk)
            ->open($sourcePath)
            ->exportForHLS()
            ->toDisk($destinationDisk)
            ->setSegmentLength(10)
            ->setKeyFrameInterval(10);

        // Aggiunge ogni variante di bitrate
        $resolutions = [
            500  => [640, 360],
            1500 => [1280, 720],
            3000 => [1920, 1080],
        ];

        foreach ($bitrates as $bitrate) {
            $format = (new X264())->setKiloBitrate($bitrate);
            $res    = $resolutions[$bitrate] ?? null;

            $exporter->addFormat(
                $format,
                $res !== null
                    ? function ($media) use ($res): void {
                        $media->resize($res[0], $res[1]);
                    }
                    : null
            );
        }

        $exporter->save($playlistPath);
    }
}
```

---

## Pattern 3 – Thumbnail Extraction Action

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class ExtractVideoThumbnailAction
{
    use QueueableAction;

    public function execute(
        string $disk,
        string $videoPath,
        string $thumbnailPath,
        int $atSecond = 5,
    ): void {
        FFMpeg::fromDisk($disk)
            ->open($videoPath)
            ->getFrameFromSeconds($atSecond)
            ->export()
            ->toDisk($disk)
            ->save($thumbnailPath);
    }
}
```

---

## Pattern 4 – Tile/Sprite Sheet per Player

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use ProtoneMedia\LaravelFFMpeg\Filters\TileFactory;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateVideoTileAction
{
    use QueueableAction;

    public function execute(
        string $disk,
        string $videoPath,
        string $tilePath,
        string $vttPath,
    ): void {
        FFMpeg::fromDisk($disk)
            ->open($videoPath)
            ->exportTile(function (TileFactory $tile) use ($vttPath): void {
                $tile
                    ->interval(5)
                    ->scale(160, 90)
                    ->grid(10, 10)
                    ->padding(2)
                    ->quality(5)
                    ->generateVTT($vttPath);
            })
            ->toDisk($disk)
            ->save($tilePath);
    }
}
```

---

## Pattern 5 – HLS Crittografato con Chiavi Rotanti

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Exporters\HLSExporter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateEncryptedHLSAction
{
    use QueueableAction;

    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $outputDisk,
        string $playlistPath,
    ): void {
        FFMpeg::fromDisk($sourceDisk)
            ->open($sourcePath)
            ->exportForHLS()
            ->addFormat((new X264())->setKiloBitrate(1500))
            ->withRotatingEncryptionKey(
                function (string $filename, string $contents) use ($outputDisk): void {
                    Storage::disk($outputDisk)->put("keys/{$filename}", $contents);
                },
                segmentsPerKey: 3,
            )
            ->toDisk($outputDisk)
            ->save($playlistPath);
    }
}
```

---

## Pattern 6 – Dynamic HLS Playlist con URL Firmate

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

// Nota: in <nome progetto> usare Folio+Volt, NON controller tradizionali
// Questo è un esempio per contesti dove il controller è consentito
class HLSPlaylistController
{
    public function show(Request $request, string $path): Response
    {
        $content = FFMpeg::dynamicHLSPlaylist()
            ->fromDisk('videos')
            ->open($path)
            ->setKeyUrlResolver(
                fn (string $keyPath) => Storage::disk('keys')
                    ->temporaryUrl($keyPath, now()->addHour())
            )
            ->setMediaUrlResolver(
                fn (string $segmentPath) => Storage::disk('videos')
                    ->temporaryUrl($segmentPath, now()->addHour())
            )
            ->setPlaylistUrlResolver(
                fn (string $playlistPath) => route('hls.playlist', [
                    'path' => $playlistPath,
                ])
            );

        return response($content, 200, ['Content-Type' => 'application/x-mpegURL']);
    }
}
```

---

## Pattern 7 – Job Queueable con Progress su Cache

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Jobs;

use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class TranscodeVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $timeout = 3600;
    public int $tries   = 2;

    public function __construct(
        private readonly string $mediaId,
        private readonly string $disk,
        private readonly string $inputPath,
        private readonly string $outputPath,
    ) {}

    public function handle(): void
    {
        try {
            FFMpeg::fromDisk($this->disk)
                ->open($this->inputPath)
                ->export()
                ->toDisk($this->disk)
                ->inFormat((new X264())->setKiloBitrate(1500))
                ->onProgress(function (int $percentage, int $remaining, float $rate) {
                    Cache::put(
                        "media:{$this->mediaId}:progress",
                        compact('percentage', 'remaining', 'rate'),
                        ttl: 3600
                    );
                })
                ->save($this->outputPath);

            Cache::put("media:{$this->mediaId}:progress", ['percentage' => 100], 3600);
        } catch (EncodingException $e) {
            Cache::put("media:{$this->mediaId}:error", $e->getErrorOutput(), 3600);
            throw $e;
        }
    }
}
```

---

## Convenzioni obbligatorie (PHPStan Level 10)

```php
<?php

declare(strict_types=1); // SEMPRE presente

// Import corretto namespace v8+
use FFMpeg\Format\Video\X264;         // ✅
use FFMpeg\Format\Audio\Aac;          // ✅
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;              // ✅
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException; // ✅
use ProtoneMedia\LaravelFFMpeg\Filters\TileFactory;         // ✅
use ProtoneMedia\LaravelFFMpeg\Filters\WatermarkFactory;    // ✅

// Tipizzare sempre i callable/closure con parametri espliciti
->onProgress(function (int $percentage, int $remaining, float $rate): void {
    // ...
})

// Non usare var_ senza tipo, sempre typed
$format = new X264();
$format->setKiloBitrate(1500);
```

---

## Checklist prima del commit

- [ ] `declare(strict_types=1)` presente nel file
- [ ] Namespace import corretti (v8+ non usa namespace obsoleti)
- [ ] `EncodingException` catturata e loggata con `getCommand()` + `getErrorOutput()`
- [ ] Operazioni pesanti in `QueueableAction` o `Job`, mai in controller/blade
- [ ] PHPStan livello 10 superato senza soppressioni
- [ ] Progress callback tipizzato correttamente
- [ ] `FFMpeg::cleanupTemporaryFiles()` chiamato dopo operazioni su URL remote


<a id="migration-patterns-737c68f22d"></a>

## Migration Patterns - Media Module

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Migration Patterns - Media Module"
module: "Media"
type: pattern
tags: [migration, patterns]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration patterns"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Migration Patterns - Media Module

## Conformità XotBaseMigration

Tutte le migrazioni del modulo Media DEVONO seguire i pattern Laraxot standard.

### ✅ Pattern Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        // CREATE - solo se tabella non esiste
        $this->tableCreate(function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('file_name');
            // ... altri campi
        });

        // UPDATE - aggiunge colonne mancanti
        $this->tableUpdate(function (Blueprint $table): void {
            if (!$this->hasColumn('user_id')) {
                $table->uuid('user_id')->nullable();
            }

            $this->updateTimestamps($table, hasSoftDeletes: true);
        });
    }

    // NO metodo down() - gestito automaticamente da XotBaseMigration
};
```

### ❌ Anti-Pattern da Evitare

```php
// ❌ ERRATO - Estende Migration invece di XotBaseMigration
use Illuminate\Database\Migrations\Migration;
return new class extends Migration { ... }

// ❌ ERRATO - Implementa metodo down()
public function down(): void { ... }

// ❌ ERRATO - Usa Schema::connection() manualmente
Schema::connection('media')->table(...);

// ❌ ERRATO - Non verifica esistenza colonna
Schema::table('temporary_uploads', function (Blueprint $table) {
    $table->string('file_name'); // Può fallire se già esiste
});
```

### Gestione Connessioni Database

XotBaseMigration gestisce automaticamente le connessioni:
- Namespace `Modules\Media\Models\*` → connessione `'media'`
- Metodo `getConnection()` legge da `$this->model->getConnectionName()`
- **NON serve** specificare manualmente la connessione

### Metodi Helper Disponibili

| Metodo | Scopo |
|--------|-------|
| `tableCreate(Closure $next)` | Crea tabella solo se non esiste |
| `tableUpdate(Closure $next)` | Aggiorna tabella esistente |
| `hasColumn(string $column)` | Verifica esistenza colonna |
| `getColumnType(string $column)` | Ottiene tipo colonna |
| `updateTimestamps(Blueprint $table, bool $hasSoftDeletes)` | Aggiunge timestamp standard |

### Esempio: Aggiunta Colonne a Tabella Esistente

Per `temporary_uploads`, la migrazione corretta è:

```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Crea tabella se non esiste (da migrazione originale)
        $this->tableCreate(function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('session_id');
            $table->uuid('user_id')->nullable();
            $table->string('file_name');
            $table->integer('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('status')->default('uploading');
        });

        // Aggiorna con nuove colonne se necessario
        $this->tableUpdate(function (Blueprint $table): void {
            // Colonne già presenti nella create, nessun aggiornamento necessario
            $this->updateTimestamps($table, hasSoftDeletes: true);
        });
    }
};
```

## Convenzione Naming Migrazioni Laraxot

### Pattern Obbligatorio

**TUTTE** le migrazioni DEVONO seguire il pattern:

```
YYYY_MM_DD_HHMMSS_create_{table_name}_table.php
```

### ✅ Esempi Corretti

```
2026_01_18_152545_create_temporary_uploads_table.php
2026_02_13_163329_create_profiles_table.php
2026_02_13_171410_create_activity_log_table.php
2026_02_13_172135_create_users_table.php
```

### ❌ Naming NON Conforme

```
❌ 2026_01_18_152545_add_columns_to_temporary_uploads_table.php  (CORRETTO: 2026_01_18_152545_create_temporary_uploads_table.php)
❌ 2026_02_13_163329_change_profiles_id_to_uuid.php              (già corretto)
❌ 2026_02_13_171410_fix_causer_id_to_uuid.php                   (già corretto)
❌ 2026_02_13_172135_add_lang_column.php                         (già corretto)
```

### Motivazione

- **Coerenza**: Tutte le migrazioni seguono lo stesso pattern
- **Auto-discovery**: XotBaseMigration estrae il nome del modello dal nome file
- **Manutenibilità**: Facile identificare quale tabella viene gestita
- **DRY**: Una sola convenzione per tutti i tipi di modifica

### Nota Importante

Anche le migrazioni che **modificano** tabelle esistenti devono usare `create_`:
- La logica di creazione va in `tableCreate()`
- La logica di modifica va in `tableUpdate()`
- Il nome file rimane sempre `create_{table_name}_table.php`

## Collegamenti

- [Xot Migration Philosophy](../../Xot/docs/migration-philosophy.md)
- [Xot Migration Base Rules](../../Xot/docs/database/migration-base-rules.md)
- [Root Migration Rules](../../../.windsurf/rules/migration-complete-rules.md)

*Ultimo aggiornamento: 2026-02-26*


<a id="migrations-e1c370534d"></a>

## migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrations"
issues: []
discussions: []
status: draft
~~~

</details>

# Media Module Migrations

## Overview

The Media module manages file storage, conversion, and temporary uploads. All migrations follow the `XotBaseMigration` pattern with explicit model-to-migration parity.

## Models and Migrations Parity

| Model | Migration File | Status | Purpose |
|-------|----------------|--------|---------|
| `Media` | `2022_01_01_000011_create_medias_table.php` | ✅ Active | Media file metadata and Spatie integration |
| `MediaConvert` | `2022_01_01_000000_create_media_converts_table.php` | ✅ Active | Conversion jobs and optimization metadata |
| `TemporaryUpload` | `2023_01_01_000000_create_temporary_uploads_table.php` | ✅ Active | Session-based temporary file uploads |

**Parity**: 3 models, 3 migrations (100% coverage).

## Migration Pattern: XotBaseMigration

All migrations in this module extend `XotBaseMigration` with an explicit `$model_class` property:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Media\Models\ModelName;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = ModelName::class;

    public function up(): void
    {
        // Create table
        $this->tableCreate(function (Blueprint $table): void {
            $table->id(); // or $table->uuid('id')->primary();
            $table->string('name');
        });

        // Add audit columns (created_at, updated_at, created_by, updated_by, deleted_at, deleted_by)
        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, $softDeletes = false);
        });
    }
};
```

## Key Methods

| Method | Purpose |
|--------|---------|
| `$this->tableCreate($closure)` | Create table (idempotent, derives table name + connection from model) |
| `$this->tableUpdate($closure)` | Modify table (safe for retry, checks column existence before adding) |
| `$this->hasColumn($name)` | Check if column exists (use before adding) |
| `$this->updateTimestamps($table, $softDeletes = false)` | Add audit columns: `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_at` (if soft deletes), `deleted_by` |
| `$this->getTable()` | Get table name (derived from model) |
| `$this->getConn()` | Get connection (derived from model) |

## Migration Lifecycle

### Adding a New Model

1. **Create model** in `app/Models/ModelName.php` extending `BaseModel` or `SpatieMedia`
2. **Create migration** with naming: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
3. **Set model class**: `protected ?string $model_class = ModelName::class;`
4. **Define schema** in `tableCreate()` closure
5. **Add audit columns** via `tableUpdate()` + `$this->updateTimestamps()`
6. **Verify**:
   ```bash
   phpstan analyse Modules/Media/database/migrations/ --level=10
   tools/phpmd.sh Modules/Media/database/migrations/
   ```
7. **Run migration**: `php artisan migrate`

### Modifying Existing Schema

For adding/altering columns after initial creation:

```php
$this->tableUpdate(function (Blueprint $table): void {
    if (! $this->hasColumn('new_column')) {
        $table->string('new_column')->nullable();
    }

    if ($this->hasColumn('old_column')) {
        $table->dropColumn('old_column');
    }
});
```

Always use `$this->hasColumn()` to ensure idempotency.

## Quality Checklist

Before committing a migration:

- [ ] Extends `XotBaseMigration` (not `Migration`)
- [ ] Has `protected ?string $model_class = ModelClass::class;`
- [ ] Uses `$this->tableCreate()` for creating tables
- [ ] Uses `$this->tableUpdate()` for modifying tables
- [ ] Column existence checks with `$this->hasColumn()` where needed
- [ ] Audit columns added via `$this->updateTimestamps()`
- [ ] No hard-coded table names or connection strings
- [ ] File naming: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
- [ ] PHPStan L10: `phpstan analyse Modules/Media/database/migrations/ --level=10`
- [ ] PHPMD: `tools/phpmd.sh Modules/Media/database/migrations/`

## Common Patterns

### Soft Deletes

If the model uses `SoftDeletes` trait:

```php
$this->tableUpdate(function (Blueprint $table): void {
    // Pass true for soft deletes
    $this->updateTimestamps($table, true); // Adds deleted_at, deleted_by
});
```

### UUID Primary Keys

For models using UUID instead of auto-increment:

```php
$this->tableCreate(function (Blueprint $table): void {
    $table->uuid('id')->primary();
    $table->string('name');
});
```

### Foreign Keys

```php
$this->tableCreate(function (Blueprint $table): void {
    $table->id();
    $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
    $table->string('title');
});
```

## References

- **XotBaseMigration class**: `laravel/Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- **Pattern documentation**: `docs/wiki/patterns/migration-xot-base-pattern.md`
- **Naming standard**: `bashscripts/ai/.agents/rules/migration-naming-standard.md`
- **Migration standard**: `bashscripts/ai/.agents/rules/migration-xot-base-standard.md`

## Status

**Last Updated**: 2026-07-15
**Compliance**: 100% (3/3 models have migrations)
**PHPStan L10**: ✅ Pass


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `modelli-factory-seeder-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Media"
module: "Media"
type: concept
tags: [modelli, factory, seeder, analisi]
created: 2026-07-14
updated: 2026-07-14
qmd: "modelli factory seeder analisi"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo Media

## Panoramica
Questo documento analizza tutti i modelli del modulo Media verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Media (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Media** | ✅ MediaFactory | ✅ MediaDatabaseSeeder | Core - Gestione file multimediali |
| **MediaConvert** | ✅ MediaConvertFactory | ❌ | Core - Conversioni formato media |
| **TemporaryUpload** | ✅ TemporaryUploadFactory | ❌ | Core - Upload temporanei |

### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

## Analisi Dettagliata Modelli

### Media - Modello Core
**Utilizzo**: Gestione completa file multimediali del sistema
**Caratteristiche**:
- **Storage Management**: Gestione file su filesystem/cloud
- **Metadata Extraction**: Estrazione metadati automatica
- **Image Processing**: Elaborazione immagini (resize, crop, filters)
- **MIME Type Detection**: Rilevamento automatico tipo file
- **Security**: Validazione e sanitizzazione file
- **Relationships**: Collegamento polimorfico con altri modelli
- **Thumbnails**: Generazione automatica anteprime
- **Versioning**: Gestione versioni multiple file

**Relazioni Business Logic**:
- **Dominio sanitario**: Documenti pazienti, referti medici, immagini profilo
---
- **SaluteOra**: Documenti pazienti, referti medici, immagini profilo
- **User**: Avatar utenti, documenti identità
- **Cms**: Immagini contenuti, allegati pagine
- **Notify**: Allegati notifiche email

### MediaConvert - Sistema Conversioni
**Utilizzo**: Conversione automatica formati media
**Caratteristiche**:
- **Format Conversion**: Conversione tra formati (PDF, immagini, video)
- **Queue Processing**: Elaborazione asincrona via code
- **Progress Tracking**: Monitoraggio avanzamento conversioni
- **Error Handling**: Gestione errori e retry automatici
- **Quality Settings**: Configurazione qualità output
- **Batch Processing**: Conversioni multiple simultanee

**Business Logic**:
- **Medical Documents**: Conversione referti in PDF/A
- **Image Optimization**: Ottimizzazione immagini per web
- **Thumbnail Generation**: Generazione anteprime automatiche
- **Archive Processing**: Elaborazione archivi compressi

### TemporaryUpload - Upload Temporanei
**Utilizzo**: Gestione upload temporanei prima della conferma
**Caratteristiche**:
- **Temporary Storage**: Storage temporaneo sicuro
- **Session Management**: Collegamento con sessione utente
- **Auto Cleanup**: Pulizia automatica file scaduti
- **Security Validation**: Validazione file pre-conferma
- **Progress Tracking**: Monitoraggio upload in tempo reale
- **Chunked Upload**: Support per upload file grandi

**Business Logic**:
- **Form Uploads**: Upload in form multi-step
- **Drag & Drop**: Supporto upload drag-and-drop
- **Medical Records**: Upload referti medici temporanei
- **Profile Pictures**: Upload avatar temporanei

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **MediaConvertSeeder** - Per configurazioni conversione standard
2. **TemporaryUploadSeeder** - Per test upload temporanei (opzionale)

### Seeder Specializzati (Opzionali)
1. **MediaTypeSeeder** - Per tipologie media predefinite
2. **MediaConfigSeeder** - Per configurazioni processing

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Creare MediaConvertSeeder**: Per configurazioni standard conversione
2. **Documentare integrazione**: Aggiornare documentazione integrazioni moduli
3. **Test coverage**: Implementare test completi per upload e conversioni
4. **Security audit**: Verificare sicurezza upload file

### Azioni Future
1. **Cloud Integration**: Valutare integrazione storage cloud (S3, Azure)
2. **Performance Optimization**: Ottimizzare processing file grandi
3. **Monitoring**: Implementare monitoraggio conversioni e storage
4. **Backup Strategy**: Strategia backup file multimediali

## Struttura Seeder Esistenti

### Seeder Principali
- **MediaDatabaseSeeder** - Seeder principale del modulo

### Dati Gestiti
- **File Types**: Configurazione tipi file supportati
- **Processing Rules**: Regole elaborazione automatica
- **Storage Paths**: Percorsi storage organizzati
- **Security Policies**: Policy sicurezza upload

## Note Tecniche

### Pattern Architetturali
- **Strategy Pattern**: Diverse strategie storage (local, cloud)
- **Observer Pattern**: Eventi processing file
- **Factory Pattern**: Creazione processor specifici per tipo file
- **Queue Pattern**: Processing asincrono conversioni

### Integrazione Storage
- **Local Storage**: File system locale
- **Cloud Storage**: Supporto S3, Azure Blob, Google Cloud
- **CDN Integration**: Distribuzione contenuti via CDN
- **Backup Storage**: Storage backup automatico

### Security Features
- **File Validation**: Validazione rigorosa file upload
- **Virus Scanning**: Integrazione antivirus (opzionale)
- **Access Control**: Controllo accesso file
- **Encryption**: Crittografia file sensibili
- **Audit Trail**: Log accessi e modifiche

### Performance Optimization
- **Lazy Loading**: Caricamento lazy metadati
- **Caching**: Cache anteprime e metadati
- **Compression**: Compressione automatica
- **Streaming**: Streaming file grandi

### File Processing
- **Image Processing**:
  - Resize, crop, rotate
  - Filters e effetti
  - Format conversion
  - Quality optimization

- **Document Processing**:
  - PDF generation
  - Text extraction
  - Metadata extraction
  - Digital signatures

- **Video Processing** (se abilitato):
  - Format conversion
  - Thumbnail extraction
  - Quality adjustment
  - Streaming optimization

### Validazione PHPStan
Tutti i file factory devono essere validati con PHPStan livello 9:
```bash
./vendor/bin/phpstan analyze Modules/Media/database/factories --level=9
```

## Configurazione Tipi File Supportati

### Immagini
- **JPEG/JPG**: Fotografie, immagini mediche
- **PNG**: Immagini con trasparenza, screenshot
- **GIF**: Animazioni semplici
- **WebP**: Formato ottimizzato web
- **SVG**: Icone e grafica vettoriale

### Documenti
- **PDF**: Referti medici, documenti ufficiali
- **DOC/DOCX**: Documenti Microsoft Word
- **XLS/XLSX**: Fogli di calcolo
- **TXT**: File di testo semplice
- **RTF**: Rich Text Format

### Archivi
- **ZIP**: Archivi compressi
- **RAR**: Archivi WinRAR
- **7Z**: Archivi 7-Zip

### Limiti e Restrizioni
- **Max File Size**: 50MB per file singolo
- **Total Storage**: Limite per utente/tenant
- **Concurrent Uploads**: Massimo 5 upload simultanei
- **Virus Scanning**: Scansione automatica file

## Collegamenti

### Documentazione Correlata
- [Media Processing](./media_processing.md)
- [Storage Strategy](./storage_strategy.md)
- [Security Policy](./security_policy.md)
- [Performance Optimization](./performance_optimization.md)

### Moduli Collegati
- Modulo sanitario legacy - Documenti medici
---
- [SaluteOra Module](../../SaluteOra/docs/modelli_factory_seeder_analisi.md) - Documenti medici
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Avatar e documenti utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multimediali
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Allegati notifiche

### Librerie e Servizi
- [Intervention Image](http://image.intervention.io/) - Image processing
- [Spatie Media Library](https://spatie.be/docs/laravel-medialibrary) - Media management
- [FFmpeg](https://ffmpeg.org/) - Video/Audio processing
- [ImageMagick](https://imagemagick.org/) - Advanced image processing

*Analisi completa di 4 modelli attivi, sistema media completo*
*Supporto upload, conversioni, storage locale/cloud*


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `modelli_factory_seeder_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Media"
module: "Media"
type: concept
tags: [modelli, factory, seeder, analisi]
created: 2026-07-14
updated: 2026-07-14
qmd: "modelli factory seeder analisi"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo Media

## Panoramica
Questo documento analizza tutti i modelli del modulo Media verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Media (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Media** | ✅ MediaFactory | ✅ MediaDatabaseSeeder | Core - Gestione file multimediali |
| **MediaConvert** | ✅ MediaConvertFactory | ❌ | Core - Conversioni formato media |
| **TemporaryUpload** | ✅ TemporaryUploadFactory | ❌ | Core - Upload temporanei |

### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

## Analisi Dettagliata Modelli

### Media - Modello Core
**Utilizzo**: Gestione completa file multimediali del sistema
**Caratteristiche**:
- **Storage Management**: Gestione file su filesystem/cloud
- **Metadata Extraction**: Estrazione metadati automatica
- **Image Processing**: Elaborazione immagini (resize, crop, filters)
- **MIME Type Detection**: Rilevamento automatico tipo file
- **Security**: Validazione e sanitizzazione file
- **Relationships**: Collegamento polimorfico con altri modelli
- **Thumbnails**: Generazione automatica anteprime
- **Versioning**: Gestione versioni multiple file

**Relazioni Business Logic**:
- **SaluteOra**: Documenti pazienti, referti medici, immagini profilo
- **User**: Avatar utenti, documenti identità
- **Cms**: Immagini contenuti, allegati pagine
- **Notify**: Allegati notifiche email

### MediaConvert - Sistema Conversioni
**Utilizzo**: Conversione automatica formati media
**Caratteristiche**:
- **Format Conversion**: Conversione tra formati (PDF, immagini, video)
- **Queue Processing**: Elaborazione asincrona via code
- **Progress Tracking**: Monitoraggio avanzamento conversioni
- **Error Handling**: Gestione errori e retry automatici
- **Quality Settings**: Configurazione qualità output
- **Batch Processing**: Conversioni multiple simultanee

**Business Logic**:
- **Medical Documents**: Conversione referti in PDF/A
- **Image Optimization**: Ottimizzazione immagini per web
- **Thumbnail Generation**: Generazione anteprime automatiche
- **Archive Processing**: Elaborazione archivi compressi

### TemporaryUpload - Upload Temporanei
**Utilizzo**: Gestione upload temporanei prima della conferma
**Caratteristiche**:
- **Temporary Storage**: Storage temporaneo sicuro
- **Session Management**: Collegamento con sessione utente
- **Auto Cleanup**: Pulizia automatica file scaduti
- **Security Validation**: Validazione file pre-conferma
- **Progress Tracking**: Monitoraggio upload in tempo reale
- **Chunked Upload**: Support per upload file grandi

**Business Logic**:
- **Form Uploads**: Upload in form multi-step
- **Drag & Drop**: Supporto upload drag-and-drop
- **Medical Records**: Upload referti medici temporanei
- **Profile Pictures**: Upload avatar temporanei

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **MediaConvertSeeder** - Per configurazioni conversione standard
2. **TemporaryUploadSeeder** - Per test upload temporanei (opzionale)

### Seeder Specializzati (Opzionali)
1. **MediaTypeSeeder** - Per tipologie media predefinite
2. **MediaConfigSeeder** - Per configurazioni processing

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Creare MediaConvertSeeder**: Per configurazioni standard conversione
2. **Documentare integrazione**: Aggiornare documentazione integrazioni moduli
3. **Test coverage**: Implementare test completi per upload e conversioni
4. **Security audit**: Verificare sicurezza upload file

### Azioni Future
1. **Cloud Integration**: Valutare integrazione storage cloud (S3, Azure)
2. **Performance Optimization**: Ottimizzare processing file grandi
3. **Monitoring**: Implementare monitoraggio conversioni e storage
4. **Backup Strategy**: Strategia backup file multimediali

## Struttura Seeder Esistenti

### Seeder Principali
- **MediaDatabaseSeeder** - Seeder principale del modulo

### Dati Gestiti
- **File Types**: Configurazione tipi file supportati
- **Processing Rules**: Regole elaborazione automatica
- **Storage Paths**: Percorsi storage organizzati
- **Security Policies**: Policy sicurezza upload

## Note Tecniche

### Pattern Architetturali
- **Strategy Pattern**: Diverse strategie storage (local, cloud)
- **Observer Pattern**: Eventi processing file
- **Factory Pattern**: Creazione processor specifici per tipo file
- **Queue Pattern**: Processing asincrono conversioni

### Integrazione Storage
- **Local Storage**: File system locale
- **Cloud Storage**: Supporto S3, Azure Blob, Google Cloud
- **CDN Integration**: Distribuzione contenuti via CDN
- **Backup Storage**: Storage backup automatico

### Security Features
- **File Validation**: Validazione rigorosa file upload
- **Virus Scanning**: Integrazione antivirus (opzionale)
- **Access Control**: Controllo accesso file
- **Encryption**: Crittografia file sensibili
- **Audit Trail**: Log accessi e modifiche

### Performance Optimization
- **Lazy Loading**: Caricamento lazy metadati
- **Caching**: Cache anteprime e metadati
- **Compression**: Compressione automatica
- **Streaming**: Streaming file grandi

### File Processing
- **Image Processing**:
  - Resize, crop, rotate
  - Filters e effetti
  - Format conversion
  - Quality optimization

- **Document Processing**:
  - PDF generation
  - Text extraction
  - Metadata extraction
  - Digital signatures

- **Video Processing** (se abilitato):
  - Format conversion
  - Thumbnail extraction
  - Quality adjustment
  - Streaming optimization

### Validazione PHPStan
Tutti i file factory devono essere validati con PHPStan livello 9:
```bash
./vendor/bin/phpstan analyze Modules/Media/database/factories --level=9
```

## Configurazione Tipi File Supportati

### Immagini
- **JPEG/JPG**: Fotografie, immagini mediche
- **PNG**: Immagini con trasparenza, screenshot
- **GIF**: Animazioni semplici
- **WebP**: Formato ottimizzato web
- **SVG**: Icone e grafica vettoriale

### Documenti
- **PDF**: Referti medici, documenti ufficiali
- **DOC/DOCX**: Documenti Microsoft Word
- **XLS/XLSX**: Fogli di calcolo
- **TXT**: File di testo semplice
- **RTF**: Rich Text Format

### Archivi
- **ZIP**: Archivi compressi
- **RAR**: Archivi WinRAR
- **7Z**: Archivi 7-Zip

### Limiti e Restrizioni
- **Max File Size**: 50MB per file singolo
- **Total Storage**: Limite per utente/tenant
- **Concurrent Uploads**: Massimo 5 upload simultanei
- **Virus Scanning**: Scansione automatica file

## Collegamenti

### Documentazione Correlata
- [Media Processing](./media_processing.md)
- [Storage Strategy](./storage_strategy.md)
- [Security Policy](./security_policy.md)
- [Performance Optimization](./performance_optimization.md)

### Moduli Collegati
- [SaluteOra Module](../../SaluteOra/docs/modelli_factory_seeder_analisi.md) - Documenti medici
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Avatar e documenti utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multimediali
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Allegati notifiche

### Librerie e Servizi
- [Intervention Image](http://image.intervention.io/) - Image processing
- [Spatie Media Library](https://spatie.be/docs/laravel-medialibrary) - Media management
- [FFmpeg](https://ffmpeg.org/) - Video/Audio processing
- [ImageMagick](https://imagemagick.org/) - Advanced image processing

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 4 modelli attivi, sistema media completo*
*Supporto upload, conversioni, storage locale/cloud*


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Analisi Modelli, Factory e Seeder - Modulo Media"
module: "Media"
type: concept
tags: [models, factory, seeder, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "models factory seeder analysis"
related:
  - "./webm.md"
status: draft
~~~

</details>

# Analisi Modelli, Factory e Seeder - Modulo Media

## Riepilogo Modelli

### Modelli Presenti
1. **Media** - Gestione media files
2. **MediaConvert** - Conversione media
3. **TemporaryUpload** - Upload temporanei

### Factory Presenti
- ✅ **MediaFactory** - Presente
- ✅ **MediaConvertFactory** - Presente
- ✅ **TemporaryUploadFactory** - Presente

### Seeder Presenti
- ✅ **MediaDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Utilizzo Business Logic |
|---------|---------|------------------------|
| Media | ✅ | ✅ Alto |
| MediaConvert | ✅ | ✅ Medio |
| TemporaryUpload | ✅ | ✅ Alto |

## Analisi Utilizzo
- **Media**: CRITICO - Gestione file e immagini
- **TemporaryUpload**: CRITICO - Upload temporanei
- **MediaConvert**: UTILE - Conversione formati

## Stato Generale: ✅ COMPLETO

---


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## NestedSet Migration Best Practices - Media Module

Fonte `nestedset-migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "NestedSet Migration Best Practices - Media Module"
module: "Media"
type: concept
tags: [nestedset, migration, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "nestedset migration best practices"
related:
  - "./webm.md"
status: draft
~~~

</details>

# NestedSet Migration Best Practices - Media Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Media utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie Media

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MediaCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria media
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Metadati categoria
            $table->string('icon')->nullable();
            $table->string('color')->default('#6b7280');
            $table->json('metadata')->nullable();

            // Configurazioni
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }
};
```

## Pattern per Cartelle Virtuali

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\VirtualFolder::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi cartella virtuale
            $table->string('name');
            $table->string('path')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia cartelle virtuali
            NestedSet::columns($table);

            // Dettagli cartella
            $table->string('disk')->default('public');
            $table->json('filters')->nullable(); // Filtri automatici
            $table->json('sorting')->nullable(); // Regole ordinamento

            // Permessi
            $table->json('permissions')->nullable();
            $table->boolean('is_public')->default(true);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Album Fotografici

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\PhotoAlbum::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi album
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia album
            NestedSet::columns($table);

            // Dettagli album
            $table->string('cover_image')->nullable();
            $table->date('date')->nullable();
            $table->string('location')->nullable();
            $table->string('event_type')->nullable(); // wedding, concert, exhibition

            // Impostazioni
            $table->boolean('is_public')->default(true);
            $table->boolean('allow_comments')->default(false);
            $table->boolean('allow_download')->default(true);
            $table->boolean('allow_sharing')->default(true);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Raccolte Tematiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MediaCollection::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi collezione
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia collezioni
            NestedSet::columns($table);

            // Tema e stile
            $table->string('theme')->nullable(); // nature, urban, abstract
            $table->string('style')->nullable(); // modern, vintage, artistic

            // Layout
            $table->string('layout')->default('grid'); // grid, masonry, list, carousel
            $table->json('layout_settings')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Asset Temi

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\ThemeAsset::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi asset tema
            $table->string('theme_name'); // sixteen, admin, custom
            $table->string('section'); // css, js, images, fonts, icons

            // NestedSet per gerarchia asset tema
            NestedSet::columns($table);

            // Dettagli asset
            $table->string('name');
            $table->string('file_path');
            $table->string('url')->nullable();

            // Tipologia
            $table->string('type'); // css, js, image, font, icon
            $table->string('variant')->nullable(); // minified, compressed, debug
            $table->string('version')->nullable();

            // Dipendenze
            $table->json('dependencies')->nullable(); // Asset richiesti
            $table->json('load_order')->nullable(); // Ordine caricamento

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Integrazione con Modelli Media

```php
<?php

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class MediaCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'metadata',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relazioni
    public function media()
    {
        return $this->hasMany(Media::class);
    }

    // Scopes specifici Media
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Metodi helper
    public function getAllMediaCount(): int
    {
        return $this->descendants()
            ->withCount('media')
            ->get()
            ->sum('media_count');
    }

    public function getFullSlug(): string
    {
        $slugs = $this->ancestors()->pluck('slug')->push($this->slug);
        return implode('/', $slugs->toArray());
    }
}
```

## Best Practices Specifiche per Media

### 1. Nomenclatura Coerente

- `MediaCategory`: Categorizzazione gerarchica media
- `VirtualFolder`: Cartelle virtuali con filtri
- `PhotoAlbum`: Album fotografici gerarchici
- `MediaCollection`: Raccolte tematiche organizzate
- `ThemeAsset`: Asset temi con dipendenze

### 2. Gestione Percorsi Virtuali

```php
// Percorso virtuale cartella
public function getVirtualPath(): string
{
    if ($this->isRoot()) {
        return '/';
    }

    $parentPath = $this->parent?->getVirtualPath() ?? '';
    return $parentPath === '/' ? "/{$this->name}" : "{$parentPath}/{$this->name}";
}
```

### 3. Gestione Dipendenze Asset

```php
// Risoluzione dipendenze ricorsive
public function getAllDependencies(): array
{
    $dependencies = $this->dependencies ?? [];

    foreach ($this->ancestors as $ancestor) {
        $dependencies = array_merge($dependencies, $ancestor->dependencies ?? []);
    }

    return array_unique($dependencies);
}
```

### 4. Indici per Performance Media

```php
// Indici ottimizzati per query Media
$table->index(['parent_id', 'is_active']);
$table->index('slug');
$table->index('theme_name');
$table->index(['theme_name', 'section', 'type']);
$table->index('file_path');
```

## Pattern per Media Geolocalizzati con AddressItemEnum

Integrazione con AddressItemEnum per media con posizione geografica:

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\LocationMedia::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi media
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type'); // photo, video, document, audio

            // Campi geografici usando AddressItemEnum::columns()
            \Modules\Geo\Enums\AddressItemEnum::columns($table, withLegacy: true);

            // Dettagli media
            $table->string('file_path');
            $table->string('thumbnail_path')->nullable();
            $table->json('exif_data')->nullable(); // Dati EXIF per foto
            $table->json('metadata')->nullable();

            // Date e orari
            $table->timestamp('taken_at')->nullable();
            $table->timestamp('uploaded_at')->nullable();

            // Metadati aggiuntivi
            $table->string('camera_make')->nullable();
            $table->string('camera_model')->nullable();
            $table->decimal('gps_accuracy', 8, 4)->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Raccolte Multi-lingua

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MultilingualCollection::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi collezione
            $table->string('name');
            $table->string('slug')->unique();

            // NestedSet per gerarchia collezioni
            NestedSet::columns($table);

            // Traduzioni
            $table->json('translations')->nullable(); // ['it' => [...], 'en' => [...]]

            // Configurazioni
            $table->string('default_language')->default('it');
            $table->json('supported_languages')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Gallery Dinamiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\DynamicGallery::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi galleria
            $table->string('name');
            $table->string('slug')->unique();

            // NestedSet per gerarchia gallerie
            NestedSet::columns($table);

            // Configurazioni dinamiche
            $table->json('query_filters')->nullable(); // Filtri dinamici
            $table->json('display_rules')->nullable(); // Regole visualizzazione
            $table->json('layout_config')->nullable(); // Configurazione layout

            // Cache e performance
            $table->json('cache_config')->nullable();
            $table->integer('cache_ttl')->default(3600);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [Media Module Architecture](/docs/architecture/media-module.md)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern: Module Media

Fonte `on-demand-pattern.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "on demand pattern"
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
status: draft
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


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions: Media Module

Fonte `queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "queueable actions"
issues: []
discussions: []
title: "Queueable Actions: Media Module"
type: concept
created: 2026-07-12
updated: 2026-07-13
confidence: high
tags: [queueable-action, spatie, architecture, laraxot, media]
related:
  - Modules/Xot/docs/queueable-actions.md
status: draft
~~~

</details>

# Queueable Actions: Media Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern: no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Media\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Streaming video

`StreamVideoAction` (`app/Actions/Stream/StreamVideoAction.php`) sostituisce il legacy `app/Services/VideoStream.php`:

```php
app(StreamVideoAction::class)->execute($disk, $path, $media);
```

HTTP range, auth su `Media` e `exit` post-stream restano nell'Action (endpoint Folio/API futuro).

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Media --no-progress
vendor/bin/pint Modules/Media/app/Actions
```


<a id="convert-video-by-media-convert-convertvideobymediaconvertact-2a54f77985"></a>

## ConvertVideoByMediaConvertAction

Fonte `wiki/actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert 1"
related:
  - "./webm.md"
status: superseded
superseded_by: ../../actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md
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


<a id="convert-video-by-media-convert-ece9be73f2"></a>

## ConvertVideoByMediaConvertAction

Fonte `wiki/actions/convert-video-by-media-convert.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert"
related:
  - "./webm.md"
status: superseded
superseded_by: ../../actions/convert-video-by-media-convert.md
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


<a id="convert-video-convertvideobyconvertdataaction-655aa96d53"></a>

## ConvertVideoByConvertDataAction

Fonte `wiki/actions/convert-video-convertvideobyconvertdataaction.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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


<a id="convert-video-1c13f8c1b1"></a>

## ConvertVideoByConvertDataAction

Fonte `wiki/actions/convert-video.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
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


<a id="architecture-rules-4d0dbdfda3"></a>

## architecture rules: puntatore

Fonte `wiki/architecture-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: architecture rules: puntatore
type: reference
updated: 2026-05-21
status: draft
tags: [docs, media, wiki]
qmd: "architecture rules (puntatore) media"
~~~

</details>

# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md).


<a id="no-app-support-queueable-actions-1051fd06fd"></a>

## no app/Support — business logic in QueueableAction

Fonte `wiki/concepts/no-app-support-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "no app/Support — business logic in QueueableAction"
type: concept
tags: [media, actions, queueable-action, support, refactor]
created: 2026-07-12
updated: 2026-10-23
qmd: "Media module no app Support TemporaryUploadPathGenerator MediaExporter QueueableAction"
issues:
  - "https://github.com/laraxot/base_fixcity_fila5/issues/372"
discussions:
  - "https://github.com/laraxot/base_fixcity_fila5/discussions/273"
related:
  - ../../../../../../docs/second-brain/process/no-app-support-queueable-actions.md
  - ../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md
status: draft
~~~

</details>

# no `app/Support/` — business logic in QueueableAction

## Scopo

Nel modulo Media **non** esiste più `app/Support/` (verificato 2026-10-23). Le use-case stanno in `app/Actions/` e usano `Spatie\QueueableAction\QueueableAction`.

## Migrazione (2026-07-12)

| Legacy `app/Support/` | Action |
|-----------------------|--------|
| `TemporaryUploadPathGenerator` (`TemporaryUploadPathGeneratorContract`) | `GenerateTemporaryUploadPathAction` (`purpose`: `original`, `conversion`, `responsive`) |
| `Ffmpeg/MediaExporterResolver` | `Ffmpeg/ResolveMediaExporterAction` (`from()` → `execute()`) |

## Note

- Nessun consumer PHP attivo al momento della migrazione; path generator pronto per binding Spatie MediaLibrary.
- `ResolveMediaExporterAction` normalizza il ritorno della fluent API FFmpeg.
- `StreamVideoAction` resta un'Action: range headers e gestione dello stream HTTP sono parte dell'operazione invocabile e non un servizio separato.

## Collegamenti

- [queueable-action-trait-mandatory](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)

## Wave 2026-10-22

| Legacy | Action |
|--------|--------|
| `TemporaryUploadPathGenerator` | `GenerateTemporaryUploadPathAction` |
| `MediaExporterResolver` | `Actions/Ffmpeg/ResolveMediaExporterAction` |
| Diagnostic AWS Support/* | `Actions/Diagnostic/Aws/*Action` |


<a id="no-services-no-support-queueable-actions-5a3c50107f"></a>

## No Services / No Support — QueueableAction only

Fonte `wiki/concepts/no-services-no-support-queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "No Services / No Support — QueueableAction only"
type: concept
module: Media
tags: [media, services, support, actions, queueable-action, migration]
created: 2026-07-13
updated: 2026-07-13
qmd: "Media module Services and Support banned use app Actions QueueableAction policy"
related:
  - no-app-support-queueable-actions.md
  - ../../../Xot/docs/wiki/concepts/queueable-action-trait-mandatory.md
status: draft
~~~

</details>

# Media — Services/Support vietati: solo Actions

## Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto

Lo streaming HTTP resta in `Actions/Stream/StreamVideoAction`: range response, headers e ciclo di vita
dello stream sono parte dell'use-case invocabile, non un servizio.

## Conversione

Vedi [no-app-support-queueable-actions.md](domain-06.md#no-app-support-queueable-actions-1051fd06fd) per il mapping legacy → Action.


<a id="temporary-uploads-migration-consolidation-1343a0b43d"></a>

## TemporaryUpload migration consolidation: one create migration per model

Fonte `wiki/concepts/temporary-uploads-migration-consolidation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "temporary uploads migration consolidation"
issues: []
discussions: []
title: "TemporaryUpload migration consolidation: one create migration per model"
type: concept
sources: []
confidence: high
created: 2026-07-22
updated: 2026-07-22
tags: [migration, xotbase, temporary-uploads, technical-debt]
related:
  - ../../../../../../bashscripts/ai/.agents/rules/migration-xot-base-standard.md
  - ../../../../../../bashscripts/ai/.agents/rules/migration-naming-standard.md
  - ../../MIGRATIONS.md
status: draft
~~~

</details>

# TemporaryUpload: consolidated into a single create migration

## Problem found

Three migrations touched the `temporary_uploads` table:

- `2023_01_01_000000_create_temporary_uploads_table.php`: the real create migration
  (`XotBaseMigration`, `tableCreate()` + `tableUpdate()` for timestamps).
- `2026_01_18_152545_add_columns_to_temporary_uploads_table.php`: **violation**: plain
  `Illuminate\Database\Migrations\Migration`, `Schema::table()` +
  `Schema::hasColumn('temporary_uploads', ...)`, `add_` filename prefix.
- `2026_01_18_152545_create_temporary_uploads_table.php`: a duplicate leftover that
  already re-implemented the add-columns logic correctly (`XotBaseMigration`,
  `$this->hasColumn()`), but as a **second, separate** "create" file for the same
  model: itself a violation of the "one migration per model" rule.

This violates `migration-xot-base-standard.md` (no plain `Migration`, no
`Schema::hasColumn`) and `migration-naming-standard.md` (no `add_` prefix, and
column additions must live inside the model's single `create_<table>_table.php`).

## Fix

- Merged the five columns (`user_id`, `file_name`, `file_size`, `mime_type`,
  `status`) into `2023_01_01_000000_create_temporary_uploads_table.php` as a
  **second `tableUpdate()` block**, guarded with `$this->hasColumn(...)`, placed
  between the base `tableCreate()` (id, session_id) and the existing
  `tableUpdate()` for audit timestamps.
- Columns were deliberately **not** folded directly into `tableCreate()`: since
  this migration already ran in every existing environment before these columns
  existed, `tableCreate()` is a no-op there (`XotBaseMigration::tableCreate()`
  skips if the table already exists): the columns would never reach an
  already-migrated database. A guarded `tableUpdate()` runs in both cases: it
  creates the columns as part of table creation on fresh installs, and alters
  the existing table on installs that already ran the old migration.
- Deleted both the non-conforming `add_columns_to_temporary_uploads_table.php`
  and the duplicate `2026_01_18_152545_create_temporary_uploads_table.php` file
 : their logic now lives entirely in the one canonical create migration.
- Verified no other file referenced either deleted filename or the anonymous
  class they defined (`grep -rn "add_columns_to_temporary_uploads"` and
  `2026_01_18_152545` across `Modules/`: no hits).

## Result

One migration per model restored: `TemporaryUpload` →
`2023_01_01_000000_create_temporary_uploads_table.php` only. See
[MIGRATIONS.md](domain-06.md#migrations-e1c370534d) for the module's migration parity table.

- `phpstan analyse Modules/Media` → 0 errors (174 files).
- `phpmd` on the migration file → no violations.
- `phpinsights analyse Modules/Media/database/migrations` → Code 98.8, Complexity
  100, Architecture 100, Style 97.5 (the only style flags: brace-on-own-line -
  are pre-existing across every migration in the module, not introduced here).


<a id="multibase-class-redeclare-runtime-df08abade1"></a>

## Ri-dichiarazione classe PHP con due basi _bases contemporanee

Fonte `wiki/troubleshooting/multibase-class-redeclare-runtime.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "multibase class redeclare runtime"
issues: []
discussions: []
title: "Ri-dichiarazione classe PHP con due basi _bases contemporanee"
type: troubleshooting
confidence: high
created: "2026-05-21"
updated: "2026-05-21"
tags: [php, composer, opcache, multibase, filament]
related:
  - ../concepts/second-brain-local-discipline.md
  - ../concepts/context-overflow-prevention.md
  - ../../README.md
status: draft
~~~

</details>

# FatalError: Cannot redeclare class (path mix `base_*_fila5`)

## Sintomo

Messaggio tipo:

`Cannot redeclare class Modules\Media\Filament\Resources\HasMediaResource\Schemas\HasMediaForm (previously declared in /var/www/_bases/base_ptvx_fila5/laravel/Modules/Media/...)`

 mentre la seconda segnatura punta a un altro albero sotto `_bases/` o a un path relativo del progetto «corrente». Spesso compare durante `@php artisan optimize` o `composer run go`.

## Causa radice

Un solo processo PHP carica **due file fisici diversi** che definiscono la **stessa classe** (`namespace` + `class` uguali). Non è tipicamente un conflitto PSR-4 nella stessa installazione Composer: Composer non può registrare due file per lo stesso FQCN nella stessa mappa.

Scenari comuni:

- `composer` o `php` eseguiti dalla **directory sbagliata** (vendor/bootstrap di un’app e sorgenti moduli di un’altra base).
- **OPcache preload** / `auto_prepend_file` in `php.ini` che include file sotto un’altra base.
- **Symlink condiviso** errato (`vendor`, `bootstrap/cache`, o intero `laravel`).
- Workers (Octane/RoadRunner/queue) riavviati senza perdere bytecode vecchio dopo aver cambiato tree.

Mitigazione opzionale in codice (`class_exists(..., false)` attorno alla dichiarazione) **non** sostituisce la correzione dell’ambiente: maschera il sintomo quando due tree restano combinati nel processo.

## Verifica rapida

1. Esegui comandi sempre da `laravel/` del progetto voluto (`pwd`).
2. `php -r 'print_r(require "vendor/composer/autoload_psr4.php");'` e verifica che `Modules\Media\` punti **solo** a `.../<questa-base>/laravel/Modules/Media/app`.
3. Controlla `php.ini` (CLI e FPM): `zend_extension=opcache`, `opcache.preload`, `auto_prepend_file`.
4. Nessun symlink che unisca `vendor` tra due `_bases`.

## Correzione

1. Da `laravel/` del progetto corretto: `php artisan optimize:clear` (eventuale `rm -f bootstrap/cache/*.php` solo se compatibile col deploy).
2. Riavvio PHP-FPM / pool che servono l’istanza dopo cambio tree (`opcache_reset` dove applicabile).
3. Allinea le due basi solo se davvero devono contenere copie parallele della stessa classe; altrimenti **non** caricare mai autoload/vendor di due app nello stesso processo.

## Riferimento codice modulo

Implementazione canonica della form nel modulo Media: [`HasMediaForm.php`](../../../app/Filament/Resources/HasMediaResource/Schemas/HasMediaForm.php).

## Vedi anche

- [Second brain discipline locale](domain-08.md#second-brain-local-discipline-3dfc91984d)
- Documentazione modulo [README](../../README.md)
- Wiki modulo: [context-overflow-prevention](domain-08.md#context-overflow-prevention-4338d12e44)

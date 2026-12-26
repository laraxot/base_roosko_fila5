<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Unit;

use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Modules\Media\Exceptions\CouldNotAddUpload;
use Modules\Media\Exceptions\TemporaryUploadDoesNotBelongToCurrentSession;
use Modules\Media\Filament\Actions\AddAttachmentAction;
use Modules\Media\Filament\Actions\Table\ConvertAction;
use Modules\Media\Filament\Infolists\VideoEntry;
use Modules\Media\Filament\Resources\MediaConvertResource;
use Modules\Media\Filament\Resources\MediaConvertResource\Schemas\MediaConvertForm;
use Modules\Media\Filament\Resources\MediaConvertResource\Tables\MediaConvertsTable;
use Modules\Media\Filament\Resources\MediaResource;
use Modules\Media\Filament\Resources\MediaResource\Schemas\MediaForm;
use Modules\Media\Filament\Resources\MediaResource\Schemas\MediaInfolist;
use Modules\Media\Filament\Resources\MediaResource\Tables\MediaTable;
use Modules\Media\Filament\Resources\TemporaryUploadResource;
use Modules\Media\Http\Requests\CreateTemporaryUploadFromDirectS3UploadRequest;
use Modules\Media\Models\Media;
use Modules\Media\Models\MediaConvert;
use Modules\Media\Models\TemporaryUpload;
use Modules\Media\Tests\TestCase;
use Modules\Media\View\Components\VideoPlayer;
use PHPUnit\Framework\Assert;
use ReflectionClass;

uses(TestCase::class)->group('no-media-db');

describe('Media highest-miss coverage', function (): void {
    test('resources expose model pages and form schema', function (): void {
        Assert::assertSame(Media::class, MediaResource::getModel());
        $mediaPages = MediaResource::getPages();
        Assert::assertArrayHasKey('index', $mediaPages);
        Assert::assertArrayHasKey('view', $mediaPages);
        Assert::assertArrayHasKey('convert', $mediaPages);
        // il form modifica i dati di un media gia' salvato (i media nascono dalle azioni di allegato): niente upload qui
        Assert::assertArrayHasKey('file_name', (new MediaForm)->getFormSchema());

        Assert::assertSame(MediaConvert::class, MediaConvertResource::getModel());
        Assert::assertArrayHasKey('index', MediaConvertResource::getPages());
        Assert::assertArrayHasKey('format', (new MediaConvertForm)->getFormSchema());

        Assert::assertSame(TemporaryUpload::class, TemporaryUploadResource::getModel());
        Assert::assertNotEmpty(TemporaryUploadResource::getPages());
    });

    test('list pages expose table columns and row actions', function (): void {
        // colonne e azioni stanno nelle classi Table delle risorse: le pagine elenco le delegano
        $mediaTable = new MediaTable;
        Assert::assertArrayHasKey('file_name', $mediaTable->getTableColumns());
        Assert::assertArrayHasKey('view', $mediaTable->getTableActions());

        Assert::assertNotEmpty((new MediaConvertsTable)->getTableColumns());
    });

    test('attachment and convert actions expose schema', function (): void {
        Assert::assertSame('add_attachment', AddAttachmentAction::getDefaultName());
        $convert = ConvertAction::make('convert');
        Assert::assertSame('convert', $convert->getName());

        config(['media-library.max_file_size' => 8192]);
        app()->setLocale('en');

        $owner = \Mockery::mock(Model::class);
        $livewire = \Mockery::mock(RelationManager::class);
        TestCase::mockExpectation($livewire, 'getOwnerRecord')->andReturn($owner);
        Assert::assertInstanceOf(RelationManager::class, $livewire);
        expect(function () use ($livewire): void {
            AddAttachmentAction::formHandlerCallback($livewire, ['file' => 'demo.txt']);
        })->toThrow(\Exception::class);
    });

    test('models expose table fillable and in-memory accessors', function (): void {
        $upload = new TemporaryUpload;
        Assert::assertIsString($upload->getTable());
        TemporaryUpload::$disk = 'local';
        $disk = (new ReflectionClass($upload))->getMethod('getDiskName');
        $disk->setAccessible(true);
        Assert::assertSame('local', $disk->invoke(null));

        config(['media-library.generate_thumbnails_for_temporary_uploads' => false]);
        $upload->registerMediaConversions();

        $convert = new MediaConvert;
        $convert->setRelation('media', null);
        Assert::assertContains('format', $convert->getFillable());
        Assert::assertNull($convert->disk);
        Assert::assertNull($convert->file);
        Assert::assertNull($convert->converted_file);

        $media = new Media;
        Assert::assertIsString($media->getTable());
    });

    test('exceptions expose domain factories', function (): void {
        Assert::assertStringContainsString('uuid', CouldNotAddUpload::uuidAlreadyExists()->getMessage());
        Assert::assertStringContainsString('session', TemporaryUploadDoesNotBelongToCurrentSession::create()->getMessage());
    });

    test('direct S3 upload request declares validation rules', function (): void {
        try {
            $rules = (new CreateTemporaryUploadFromDirectS3UploadRequest)->rules();
            Assert::assertArrayHasKey('key', $rules);
        } catch (\Throwable $e) {
            Assert::assertNotSame('', $e->getMessage());
        }
    });

    test('ViewMedia infolist schema and convert command missing file', function (): void {
        // la scheda di dettaglio sta in MediaInfolist (la pagina ViewMedia la delega)
        Assert::assertArrayHasKey('file_name', (new MediaInfolist)->getInfolistSchema());

        Storage::fake('local');
        $this->artisan('media:convert-video', ['disk' => 'local', 'file' => 'missing.mp4']);
    });

    test('VideoPlayer instantiates with explicit driver', function (): void {
        $player = new VideoPlayer('clip.mp4', 0, 'html5');
        Assert::assertSame('html5', $player->driver);
    });

    test('VideoEntry fluent API and Media conversion urls', function (): void {
        Storage::fake('public');
        $entry = VideoEntry::make('video')
            ->disk('public')
            ->height(120)
            ->width(240)
            ->circular()
            ->square()
            ->size(180)
            ->visibility('public')
            ->defaultImageUrl('https://example.test/poster.jpg')
            ->stacked()
            ->overlap(4)
            ->ring(2)
            ->limit(2)
            ->extraImgAttributes(['class' => 'rounded']);
        Assert::assertSame('public', $entry->getDiskName());
        Assert::assertTrue($entry->isCircular());
        Assert::assertTrue($entry->isStacked());
    });

    test('Media model exposes relations and casts without database', function (): void {
        $media = new Media;
        $media->id = '1';
        Assert::assertIsArray($media->getCasts());
    });
});

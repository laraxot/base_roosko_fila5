<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Activity\Actions\Log\DownloadLogFileAction;
use Modules\Activity\Exceptions\InvalidLogFileException;
use Modules\Activity\Tests\TestCase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\File as SymfonyFile;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webmozart\Assert\Assert;

use function Safe\ob_get_clean;
use function Safe\ob_start;

uses(TestCase::class);

/*
 * storage_path() e' puntato a una cartella temporanea con useStoragePath(): il download lavora su
 * storage/logs e i test non devono mai toccare quello vero. L'originale e' ripristinato in afterEach.
 */
beforeEach(function (): void {
    /** @var TestCase $this */
    $this->originalStorage = storage_path();
    $this->tempStorage = $this->originalStorage.'/framework/testing/log-download-'.uniqid('', true);
    File::makeDirectory($this->tempStorage.'/logs/reports/252', 0777, true);
    app()->useStoragePath($this->tempStorage);

    File::put($this->tempStorage.'/logs/laravel.log', "[2026-09-20 10:00:00] local.INFO: ok\n");
    File::put($this->tempStorage.'/logs/reports/252/daily.log', "contatto mario.rossi@example.com tel 333 123 4567\n");
    File::put($this->originalStorage.'/framework/testing/segreto-download.log', 'segreto');
});

afterEach(function (): void {
    app()->useStoragePath($this->originalStorage);
    File::deleteDirectory($this->tempStorage);
    File::delete($this->originalStorage.'/framework/testing/segreto-download.log');
});

it('returns a masked streamed download by default, never the raw file', function (): void {
    $response = (new DownloadLogFileAction)->execute('reports/252/daily.log');

    expect($response)->toBeInstanceOf(StreamedResponse::class);
    expect($response->headers->get('Content-Disposition'))->toContain('reports_252_daily.log');
    expect($response->headers->get('Content-Type'))->toContain('text/plain');

    ob_start();
    $response->sendContent();
    $content = (string) ob_get_clean();

    expect($content)->not->toContain('mario.rossi@example.com')
        ->not->toContain('333 123 4567')
        ->toContain('[masked-email]')
        ->toContain('[masked-phone]');
})->group('ACTIVITY-LOGDOWNLOAD-INV-1');

it('returns the raw binary file only when masking is explicitly disabled', function (): void {
    config(['activity.log_viewer.mask_pii' => false]);

    $response = (new DownloadLogFileAction)->execute('reports/252/daily.log');

    expect($response)->toBeInstanceOf(BinaryFileResponse::class);
    Assert::isInstanceOf($response, BinaryFileResponse::class);
    /** @var SymfonyFile $file */
    $file = $response->getFile();
    expect(File::get($file->getPathname()))->toContain('mario.rossi@example.com');
});

it('refuses files outside the log directory, missing files and non-log files', function (): void {
    $action = new DownloadLogFileAction;

    foreach (['../framework/testing/segreto-download.log', 'non-esiste.log', '', 'laravel.log/../../.env', '/etc/passwd'] as $file) {
        expect(fn () => $action->execute($file))->toThrow(InvalidLogFileException::class);
    }
})->group('ACTIVITY-LOGDOWNLOAD-INV-2');

it('masks PII in the download filename header, not only in the content', function (): void {
    File::put($this->tempStorage.'/logs/mario.rossi@example.com.log', "riga pulita\n");
    File::put($this->tempStorage.'/logs/token=fake-name-token.log', "riga pulita\n");

    $byEmail = (new DownloadLogFileAction)->execute('mario.rossi@example.com.log');
    $byToken = (new DownloadLogFileAction)->execute('token=fake-name-token.log');

    expect((string) $byEmail->headers->get('Content-Disposition'))
        ->not->toContain('mario.rossi@example.com')
        ->toContain('[masked-email]')
        ->and((string) $byToken->headers->get('Content-Disposition'))
        ->not->toContain('fake-name-token');
});

it('masks a PEM block line by line and caps a single huge line fail-closed', function (): void {
    File::put($this->tempStorage.'/logs/pem.log', implode("\n", [
        'inizio',
        '-----BEGIN PRIVATE KEY-----',
        'FAKEKEYMATERIAL0123456789abcdef',
        '-----END PRIVATE KEY-----',
        'fine mario.rossi@example.com',
        '',
    ]));
    File::put(
        $this->tempStorage.'/logs/lunga.log',
        str_repeat('x', 300000).' mario.rossi@example.com'."\n".'riga dopo'."\n",
    );

    $pem = (new DownloadLogFileAction)->execute('pem.log');
    ob_start();
    $pem->sendContent();
    $pemContent = (string) ob_get_clean();

    $long = (new DownloadLogFileAction)->execute('lunga.log');
    ob_start();
    $long->sendContent();
    $longContent = (string) ob_get_clean();

    expect($pemContent)->not->toContain('FAKEKEYMATERIAL0123456789abcdef')
        ->not->toContain('mario.rossi@example.com')
        ->toContain('inizio')
        ->and($longContent)->not->toContain('mario.rossi@example.com')
        ->toContain('[masked-long-line]')
        ->toContain('riga dopo')
        ->and(strlen($longContent))->toBeLessThan(10000);
});

<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\File;
use Laravel\Folio\FolioManager;
use Laravel\Folio\MountPath;
use Mockery\MockInterface;
use Modules\Activity\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

use function Safe\ob_get_clean;
use function Safe\ob_start;

uses(TestCase::class);

/*
 * Prova la pagina Folio del download (resources/views/pages/api/log-download.blade.php) attraverso lo stack HTTP
 * completo: mount Cms di pages/api su /api, middleware `web`, autorizzazione, risposta in streaming.
 *
 * Nessun database: gli utenti sono mock. storage_path() e' puntato a una cartella temporanea con useStoragePath()
 * e ripristinato in afterEach, cosi' non si tocca mai il vero storage/logs.
 *
 * Le risposte 403/404 si verificano dal codice di stato dell'eccezione (withoutExceptionHandling): con il gestore
 * normale l'app renderizzerebbe la sua pagina d'errore a tema, che per un utente autenticato legge/crea un Profile
 * nel database, cosa che questi test non devono fare.
 */
beforeEach(function (): void {
    // Folio non mette il nome del file nel router: una sola fallback, e la vista si risolve
    // dal mount. Cms monta pages/api su /api. Senza quel mount (PTVX) il test non ha la GET.
    $mounts = (new ReflectionProperty(app(FolioManager::class), 'mountPaths'))->getValue(app(FolioManager::class));
    $mounted = false;
    if (is_array($mounts)) {
        foreach ($mounts as $mount) {
            if (! $mount instanceof MountPath || $mount->baseUri !== '/api') {
                continue;
            }
            if (is_file($mount->path.DIRECTORY_SEPARATOR.'log-download.blade.php')) {
                $mounted = true;
                break;
            }
        }
    }
    if (! $mounted) {
        Assert::markTestSkipped('Folio /api/log-download non montato (Cms/FolioVolt assente in PTVX)');
    }

    /** @var TestCase $this */
    $this->originalStorage = storage_path();
    $this->tempStorage = $this->originalStorage.'/framework/testing/log-download-page-'.uniqid('', true);
    File::makeDirectory($this->tempStorage.'/logs/reports/252', 0777, true);
    app()->useStoragePath($this->tempStorage);

    File::put($this->tempStorage.'/logs/laravel.log', "[2026-09-20 10:00:00] local.INFO: ok\n");
    File::put($this->tempStorage.'/logs/reports/252/daily.log', "contatto mario.rossi@example.com\n");
    File::put($this->originalStorage.'/framework/testing/segreto-pagina.log', 'segreto');

    $this->statusOf = function (string $url): int {
        /** @var TestCase $this */
        try {
            $response = $this->withoutExceptionHandling()->get($url);

            return $response->getStatusCode();
        } catch (HttpException $exception) {
            return $exception->getStatusCode();
        }
    };

    $this->user = function (bool $isSuperAdmin, bool $hasPermission = false): UserContract&Authenticatable {
        /** @var MockInterface&UserContract&Authenticatable $user */
        $user = Mockery::mock(UserContract::class, Authenticatable::class);
        TestCase::mockeryExpect($user->shouldReceive('hasRole'))
            ->with('super-admin')
            ->andReturn($isSuperAdmin);
        TestCase::mockeryExpect($user->shouldReceive('hasPermissionTo'))
            ->with('log.viewAny')
            ->andReturn($hasPermission);
        // Il middleware web chiama auth()->id() dopo una risposta riuscita.
        TestCase::mockeryExpect($user->shouldReceive('getAuthIdentifier'))
            ->andReturn(1);

        return $user;
    };
});

afterEach(function (): void {
    if (! isset($this->originalStorage, $this->tempStorage)) {
        Mockery::close();

        return;
    }

    app()->useStoragePath($this->originalStorage);
    File::deleteDirectory($this->tempStorage);
    File::delete($this->originalStorage.'/framework/testing/segreto-pagina.log');
    Mockery::close();
});

it('answers 403 to a guest and never serves the file', function (): void {
    expect(($this->statusOf)('/api/log-download?file=laravel.log'))->toBe(403);
});

it('answers 403 to a logged in user without role and without permission', function (): void {
    /** @var TestCase $this */
    $this->actingAs(($this->user)(false, false));

    expect(($this->statusOf)('/api/log-download?file=laravel.log'))->toBe(403);
});

it('streams the requested file masked to a super-admin', function (): void {
    /** @var TestCase $this */
    $response = $this->actingAs(($this->user)(true))->get('/api/log-download?file=reports/252/daily.log');

    $response->assertOk();
    // Mascheramento PII di difetto (#49): streamed mascherato, mai il grezzo.
    expect($response->baseResponse)->toBeInstanceOf(StreamedResponse::class);
    expect($response->headers->get('Content-Disposition'))->toContain('reports_252_daily.log');
    ob_start();
    $response->baseResponse->sendContent();
    $content = (string) ob_get_clean();
    expect($content)->not->toContain('mario.rossi@example.com')
        ->toContain('[masked-email]');
});

it('streams the requested file to a user with the log.viewAny permission in explicit permission mode (D12)', function (): void {
    config(['activity.log_viewer.access' => 'super_admin_or_permission']);

    /** @var TestCase $this */
    $this->actingAs(($this->user)(false, true))
        ->get('/api/log-download?file=laravel.log')
        ->assertOk();
});

it('answers 404 to a file outside the log directory, missing, or a request without a file', function (): void {
    /** @var TestCase $this */
    $this->actingAs(($this->user)(true));

    foreach ([
        '/api/log-download?file='.urlencode('../framework/testing/segreto-pagina.log'),
        '/api/log-download?file=non-esiste.log',
        '/api/log-download?file='.urlencode('laravel.log/../../.env'),
        '/api/log-download?file=',
        '/api/log-download',
    ] as $url) {
        expect(($this->statusOf)($url))->toBe(404);
    }
});

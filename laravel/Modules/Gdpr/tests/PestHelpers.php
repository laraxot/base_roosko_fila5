<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Modules\Gdpr\Database\Factories\ConsentFactory;
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Helper Pest/PHPStan — modulo Gdpr.
 *
 * @see Modules/Media/tests/Feature/MediaBusinessLogicTest.php (assertMediaTableHas)
 */
function gdprTest(): TestCase
{
    return TestCase::$currentTest ?? throw new LogicException('gdprTest() va chiamato durante un test che estende Modules\Gdpr\Tests\TestCase.');
}

/**
 * @param  array<string, string>  $headers
 * @return TestResponse<Response>
 */
function gdprGet(string $uri, array $headers = []): TestResponse
{
    return gdprTest()->get($uri, $headers);
}

/**
 * @param  array<string, mixed>  $data
 * @param  array<string, string>  $headers
 * @return TestResponse<Response>
 */
function gdprPost(string $uri, array $data = [], array $headers = []): TestResponse
{
    return gdprTest()->post($uri, $data, $headers);
}

function gdprActingAs(Authenticatable $user, ?string $driver = null): TestCase
{
    return gdprTest()->actingAs($user, $driver);
}

/**
 * @param  array<string, mixed>  $parameters
 */
function gdprArtisan(string $command, array $parameters = []): int
{
    return (int) Artisan::call($command, $parameters);
}

function gdprSkipTest(string $message = ''): void
{
    gdprTest()->markTestSkipped($message);
}

/**
 * Salta il test se il progetto non offre questa lingua (laravellocalization.supportedLocales): il modulo Gdpr
 * e' condiviso e non ogni sito ha de/fr/ru.
 */
function gdprSkipUnlessLocaleSupported(string $locale): void
{
    $supported = config('laravellocalization.supportedLocales');
    if (! is_array($supported) || ! array_key_exists($locale, $supported)) {
        gdprSkipTest('Lingua '.$locale.' non offerta da questo progetto');
    }
}

/**
 * @param  array<string, mixed>  $where
 */
function assertGdprTableHas(string $table, array $where, ?string $connection = 'gdpr'): void
{
    $query = DB::connection($connection)->table($table);

    foreach ($where as $column => $value) {
        $query->where((string) $column, $value);
    }

    Assert::assertTrue($query->exists());
}

/**
 * @param  array<string, mixed>  $where
 */
function assertGdprTableMissing(string $table, array $where, ?string $connection = 'gdpr'): void
{
    $query = DB::connection($connection)->table($table);

    foreach ($where as $column => $value) {
        $query->where((string) $column, $value);
    }

    Assert::assertFalse($query->exists());
}

/**
 * @param  array<string, mixed>  $attributes
 */
function createGdprConsent(array $attributes = []): Consent
{
    return ConsentFactory::new()->createOne($attributes);
}

function gdprAssertDatabaseAvailable(): void
{
    try {
        DB::connection()->getPdo();
    } catch (Exception $e) {
        gdprSkipTest('Database not available: '.$e->getMessage());
    }
}

/**
 * @param  class-string<Throwable>  $exceptionClass
 */
function gdprAssertThrows(string $exceptionClass, callable $callback): void
{
    try {
        $callback();
        Assert::fail('Expected '.$exceptionClass);
    } catch (Throwable $e) {
        Assert::assertInstanceOf($exceptionClass, $e);
    }
}

/**
 * @param  class-string<Throwable>  $exceptionClass
 */
function gdprAssertDoesNotThrow(string $exceptionClass, callable $callback): void
{
    $unexpected = null;

    try {
        $callback();
    } catch (Throwable $e) {
        if (! $e instanceof $exceptionClass) {
            throw $e;
        }
        $unexpected = $e;
    }

    // "Non lancia" e' la verifica stessa: un'asserzione reale, cosi' PHPUnit non segna il test come "risky"
    Assert::assertNull($unexpected, 'Unexpected '.$exceptionClass.': '.$unexpected?->getMessage());
}

/**
 * @param  list<string>  $fields
 * @param  array<string>  $fillable
 */
function assertFillableContains(array $fields, array $fillable): void
{
    foreach ($fields as $field) {
        Assert::assertContains($field, $fillable, "Fillable should contain {$field}");
    }
}

/*
 * Test indipendenti dal progetto (issue #244, story gdpr-tests-project-independence).
 * Il modulo Gdpr e' condiviso: la pagina di registrazione, i testi e le lingue cambiano da progetto a progetto.
 * Un test che controlla il testo di un progetto (es. LaravelPizza) va saltato, con il motivo, negli altri.
 */

/**
 * Vero se la pagina risponde 200 e contiene il testo (contenuto grezzo, HTML compreso).
 * Il risultato e' in cache per tutto il processo: la pagina non cambia fra un test e l'altro.
 */
function gdprPageShows(string $uri, string $text): bool
{
    /** @var array<string, string|null> $pages */
    static $pages = [];
    if (! array_key_exists($uri, $pages)) {
        $response = gdprGet($uri);
        $pages[$uri] = $response->getStatusCode() === 200 ? (string) $response->getContent() : null;
    }

    return $pages[$uri] !== null && str_contains($pages[$uri], $text);
}

function gdprSkipUnlessPageShows(string $uri, string $text): void
{
    if (! gdprPageShows($uri, $text)) {
        gdprTest()->markTestSkipped("{$uri} non mostra «{$text}»: la pagina di questo progetto e' diversa (test scritto per un altro progetto).");
    }
}

/**
 * La registrazione e' un componente Livewire: un POST classico sulla pagina esiste solo se il progetto lo prevede.
 */
function gdprSkipUnlessAcceptsPost(string $uri): void
{
    try {
        Route::getRoutes()->match(Request::create($uri, 'POST'));
    } catch (HttpException) {
        gdprTest()->markTestSkipped("{$uri} non accetta POST: la registrazione passa dal componente Livewire.");
    }
}

function gdprSkipUnlessLocale(string $locale): void
{
    $supported = config('laravellocalization.supportedLocales');
    if (! is_array($supported) || ! array_key_exists($locale, $supported)) {
        gdprTest()->markTestSkipped("La lingua {$locale} non e' attiva in questo progetto.");
    }
}

function gdprRawEventValue(string $eventId, string $column): string
{
    $value = DB::connection('gdpr')->table('gdpr_events')->where('id', $eventId)->value($column);
    Assert::assertIsString($value, "gdpr_events.{$column} deve essere salvato come stringa (cifrata).");

    return $value;
}

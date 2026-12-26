<?php

declare(strict_types=1);

namespace Modules\Xot\Tests;

use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Livewire\Features\SupportTesting\Testable as TestableLivewire;
use Livewire\Livewire;
use Mockery\Expectation;
use Mockery\ExpectationDirector;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Modules\User\Database\Factories\TenantFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Tenant;
use Modules\Xot\Actions\Testing\GetSharedSqlitePathAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Database\Factories\ModuleFactory;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Models\Module;
use Modules\Xot\Providers\XotServiceProvider;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * Class XotBaseTestCase.
 *
 * Shared bootstrap base test case for module tests.
 * DatabaseTransactions belongs in each module TestCase when that module needs transactional isolation.
 *
 * @property object|null $action
 * @property Model|null $model
 * @property object|null $service
 * @property object|null $widget
 * @property string|null $tempDir
 * @property object|null $record
 * @property object|null $transition
 * @property object|null $resource
 * @property Model|null $testModel
 * @property object|null $extraClass
 * @property Model|null $baseModel
 * @property string|null $testDir
 * @property string|null $workDir
 * @property mixed $saved
 * @property mixed $extra_attributes
 */
abstract class XotBaseTestCase extends BaseTestCase
{
    use CreatesApplication;

    public mixed $action = null;

    public mixed $model = null;

    public mixed $service = null;

    public mixed $widget = null;

    public mixed $tempDir = null;

    public mixed $record = null;

    public mixed $transition = null;

    public mixed $resource = null;

    public mixed $testModel = null;

    public mixed $extraClass = null;

    public mixed $baseModel = null;

    public ?string $testDir = null;

    public ?string $workDir = null;

    public mixed $saved = null;

    public mixed $extra_attributes = null;

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertDatabaseHasRow(string $table, array $data, ?string $connection = null): void
    {
        $this->assertDatabaseHas($table, $data, $connection);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function assertDatabaseMissingRow(string $table, array $data, ?string $connection = null): void
    {
        $this->assertDatabaseMissing($table, $data, $connection);
    }

    public function assertDatabaseCountRow(string $table, int $count, ?string $connection = null): void
    {
        $this->assertDatabaseCount($table, $count, $connection);
    }

    /**
     * Avvia un componente Livewire in test con tipo ritornato certo.
     *
     * @template T of \Livewire\Component
     *
     * @param  class-string<T>  $component
     * @return TestableLivewire<T>
     */
    public function livewireTest(string $component): TestableLivewire
    {
        $testable = Livewire::test($component);
        if (! $testable instanceof TestableLivewire) {
            throw new \RuntimeException('Livewire::test deve restituire Testable');
        }

        return $testable;
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $class
     * @return MockObject&T
     */
    public function createUnitMock(string $class): MockObject
    {
        return $this->createMock($class);
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $abstract
     * @param  (\Closure(MockInterface&T): void)|null  $callback
     * @return MockInterface&T
     */
    public function mockService(string $abstract, ?\Closure $callback = null): MockInterface
    {
        /** @var MockInterface&T $mock */
        $mock = $this->mock($abstract, $callback);

        return $mock;
    }

    /**
     * Mockery 1.6 shouldReceive() always returns a CompositeExpectation, whatever its docblock says, so a
     * wrapper with a native `Expectation` return type throws TypeError at runtime. The director holds the real
     * Expectation that shouldReceive() just registered, which keeps chained with()/once()/andReturn() typed.
     */
    public static function singleExpectation(LegacyMockInterface $mock, string $method): Expectation
    {
        $mock->shouldReceive($method);
        $director = $mock->mockery_getExpectationsFor($method);
        self::assertInstanceOf(ExpectationDirector::class, $director);
        $expectations = $director->getExpectations();
        $expectation = end($expectations);
        self::assertInstanceOf(Expectation::class, $expectation);

        return $expectation;
    }

    public function skipTest(string $message = ''): never
    {
        $this->markTestSkipped($message);
    }

    /**
     * @param  class-string<\Throwable>  $exceptionClass
     */
    public function expectApplicationException(string $exceptionClass, ?string $message = null): void
    {
        $this->expectException($exceptionClass);
        if ($message !== null) {
            $this->expectExceptionMessageIsOrContains($message);
        }
    }

    /**
     * @return array<int, class-string<ServiceProvider>>
     */
    protected function getPackageProviders(Application $app): array
    {
        return [
            XotServiceProvider::class,
        ];
    }

    /**
     * Dati sacri: nessun TestCase modulo puo' lanciare migrate:fresh.
     * I figli che `use RefreshDatabase` lo riattivano — quel trait e' vietato
     * (vedi Fixcity REGOLA_DATI_SACRI / TestDatabaseGuard).
     */
    protected function refreshDatabase(): void
    {
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Nei test non esiste una build Vite (public_html/build/manifest.json):
        // i blade con @vite renderizzano senza asset invece di lanciare ViewException.
        $this->withoutVite();

        // I test di copertura chiamano execute() su tutte le Action, anche ExecuteComposerDumpAutoloadAction:
        // un composer vero riscrive vendor/composer/autoload_psr4.php e i test dei moduli successivi non trovano
        // piu' il proprio TestCase. Nei test composer non parte mai: solo quel comando e' finto, gli altri restano veri.
        Process::fake([
            'composer *' => Process::result('composer finto nei test'),
        ]);

        if (! $this->app->bound('translator')) {
            $this->app->singleton('translator', function (Application $app) {
                return new Translator(
                    new ArrayLoader,
                    'en'
                );
            });
        }
    }

    protected function tearDown(): void
    {
        try {
            if ($this->app instanceof Application) {
                /** @var DatabaseManager $db */
                $db = $this->app->make('db');

                /** @var array<string, mixed> $connections */
                $connections = (array) config('database.connections', []);
                foreach (array_keys($connections) as $name) {
                    $db->disconnect((string) $name);
                }

                $db->disconnect();
                $db->purge();
            }
        } catch (\Throwable) {
            // Ignore teardown disconnection issues to avoid masking test failures.
        }

        parent::tearDown();

        // Laravel/Testbench impostano Model::$dispatcher nel setUp e non lo tolgono mai: dopo il flush dell'app
        // resta un dispatcher con le sottoscrizioni ma senza i binding del container. Il primo modello avviato in un
        // test puro (senza app) emette eloquent.booting, il dispatcher prova a costruire l'EventSubscriber di
        // spatie/event-sourcing e fallisce lasciando il modello "in boot": cadono tutti i test successivi
        // (story Xot 0415). Il setUp del prossimo test Laravel lo reimposta.
        Model::unsetEventDispatcher();
    }

    protected static function generateUniqueEmail(): string
    {
        return 'test-'.uniqid((string) mt_rand(), true).'@example.com';
    }

    /**
     * @return class-string<Model&UserContract>
     */
    protected static function getUserClass(): string
    {
        return XotData::make()->getUserClass();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected static function createTestUser(array $attributes = []): UserContract
    {
        /** @var Factory<Model&UserContract> $factory */
        $factory = UserFactory::new();
        /** @var UserContract $user */
        $user = $factory->create($attributes);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected static function createTestTenant(array $attributes = []): Tenant
    {
        /** @var Tenant $tenant */
        $tenant = TenantFactory::new()->createOne($attributes);

        return $tenant;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected static function createTestModule(array $attributes = []): Module
    {
        return ModuleFactory::new()->createOne($attributes);
    }

    /**
     * Path of the shared SQLite database used by module tests.
     *
     * I moduli sono condivisi fra piu' progetti: il nome del file non puo' essere
     * cablato qui, altrimenti il framework porta con se' il nome del progetto in cui e'
     * nato. Si risolve in tre passi, dal piu' esplicito al piu' neutro:
     *
     * 1. `config('xot.testing.sqlite_file')` — il progetto dichiara il proprio file;
     * 2. l'unico `*.sqlite` presente in `database/` — il caso normale, funziona senza
     *    configurare niente e qualunque sia il nome scelto dal progetto;
     * 3. `test_data.sqlite` — default neutro quando la cartella e' vuota o ambigua.
     *
     * Single source of truth per `prepareSharedSqliteForTesting()` e per
     * `xot:build-test-sqlite`, che ha bisogno dello stesso path per costruire il file.
     */
    public static function sharedSqlitePath(): string
    {
        return app(GetSharedSqlitePathAction::class)->execute();
    }

    /**
     * Punta ogni connessione sqlite al file condiviso e condivide un solo PDO.
     *
     * Multiple named connections (activity, user, gdpr, …) on the same SQLite file
     * each opening their own transaction causes "database is locked". Sharing the
     * primary PDO lets DatabaseTransactions roll back all module writes together.
     *
     * Call before parent::setUp() when the test case uses DatabaseTransactions.
     */
    protected function prepareSharedSqliteForTesting(): void
    {
        if ($this->app === null) {
            $this->refreshApplication();
        }

        $database = self::sharedSqlitePath();

        // La connessione opzionale 'user' (driver mysql) senza database configurato
        // (DB_DATABASE_USER vuoto) ripiega su sqlite condiviso: stesso fallback di
        // XotBaseMigration::resolveConnectionName(), altrimenti ogni insert su users
        // fallisce con "No database selected" sulle macchine senza il DB dedicato.
        $userDatabase = config('database.connections.user.database');
        if (! is_string($userDatabase) || $userDatabase === '') {
            $this->app['config']->set('database.connections.user', [
                'driver' => 'sqlite',
                'database' => $database,
                'prefix' => '',
                'foreign_key_constraints' => true,
            ]);
        }

        /** @var array<string, array<string, mixed>> $connections */
        $connections = config('database.connections', []);

        /** @var list<string> $sqliteConnections */
        $sqliteConnections = [];

        foreach (array_keys($connections) as $connection) {
            if (config("database.connections.{$connection}.driver") !== 'sqlite') {
                continue;
            }

            $sqliteConnections[] = $connection;
            $this->app['config']->set("database.connections.{$connection}.database", $database);
            $this->app['config']->set("database.connections.{$connection}.busy_timeout", 10000);
        }

        foreach ($sqliteConnections as $connection) {
            DB::purge($connection);
        }

        if ($sqliteConnections === []) {
            return;
        }

        $primaryName = in_array('sqlite', $sqliteConnections, true)
            ? 'sqlite'
            : $sqliteConnections[0];

        /** @var DatabaseManager $database */
        $database = $this->app->make('db');
        $primaryConnection = $database->connection($primaryName);

        $managerReflection = new \ReflectionClass($database);
        $connectionsProperty = $managerReflection->getProperty('connections');
        $connectionsProperty->setAccessible(true);

        /** @var array<string, mixed> $resolved */
        $resolved = $connectionsProperty->getValue($database);

        foreach ($sqliteConnections as $connection) {
            $resolved[$connection] = $primaryConnection;
        }

        $connectionsProperty->setValue($database, $resolved);
    }

    public function bindInstance(string $abstract, object $instance): void
    {
        $this->instance($abstract, $instance);
    }

    public function disableExceptionHandling(): void
    {
        $this->withoutExceptionHandling();
    }

    public function enableExceptionHandling(): void
    {
        $this->withExceptionHandling();
    }

    /**
     * @param  class-string<\Throwable>  $exception
     */
    public function expectThrowable(string $exception): void
    {
        $this->expectException($exception);
    }

    public function expectThrowableMessage(string $message): void
    {
        $this->expectExceptionMessageIsOrContains($message);
    }

    public function expectThrowableMessageMatches(string $pattern): void
    {
        $this->expectExceptionMessageMatches($pattern);
    }

    /**
     * Pest `uses()->group('…')` non sempre riempie `$this->groups()` (PHPUnit @internal).
     * Rileva `group('…')` / `group("…")` nel file sorgente del test.
     *
     * Naming: sempre camelCase `fileDeclaresGroup` (mai `test_file_declares_group` /
     * `testFileDeclaresGroup`) — evita method.notFound / method.unused su PHPStan.
     */
    protected function fileDeclaresGroup(?string $testFile, string $group): bool
    {
        if ($testFile === null || ! is_file($testFile)) {
            return false;
        }

        $contents = \Safe\file_get_contents($testFile);

        return str_contains($contents, "group('{$group}')")
            || str_contains($contents, "group(\"{$group}\")");
    }

    /**
     * Path del file Pest corrente (`$__filename`) o Reflection del TestCase.
     */
    protected function resolvePestTestFile(): ?string
    {
        $reflection = new \ReflectionClass($this);

        // Pest genera la classe del file con la proprieta' statica `$__filename`; un TestCase classico non ce l'ha.
        $filename = $reflection->getStaticPropertyValue('__filename', null);
        if (is_string($filename) && $filename !== '') {
            return $filename;
        }

        $file = $reflection->getFileName();

        return $file !== false ? $file : null;
    }

    /**
     * Connessioni su cui DatabaseTransactions apre (e annulla) la transazione, per tutti i moduli.
     *
     * - si saltano le connessioni non configurate nel progetto (prima "connection not configured");
     * - una sola transazione per connessione fisica: i nomi di modulo (`blog`, `user`...) possono puntare alla stessa
     *   istanza, e due livelli aperti impediscono i callback "dopo il commit";
     * - c'e' sempre anche la connessione di default.
     *
     * @return list<string>
     */
    protected function connectionsToTransact()
    {
        $default = config('database.default');
        $wanted = property_exists($this, 'connectionsToTransact') && is_array($this->connectionsToTransact)
            ? $this->connectionsToTransact
            : [];
        $wanted = array_values(array_filter([...$wanted, is_string($default) ? $default : null], 'is_string'));

        $database = $this->app?->make('db');
        if (! $database instanceof DatabaseManager) {
            return array_values(array_unique($wanted));
        }

        $names = [];
        $seen = [];
        foreach ($wanted as $name) {
            if (config('database.connections.'.$name) === null) {
                continue;
            }
            $id = spl_object_id($database->connection($name));
            if (isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $names[] = $name;
        }

        return $names;
    }
}

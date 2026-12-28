<?php

declare(strict_types=1);

namespace Modules\Cms\Tests;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;
use Laravel\Folio\Folio;
use Laravel\Folio\FolioManager;
use Laravel\Folio\FolioRoutes;
use Laravel\Folio\Router;
use Livewire\Exceptions\ComponentNotFoundException;
use Livewire\Livewire;
use Livewire\Volt\FragmentAlias;
use Modules\Cms\Models\Page;
use Modules\Cms\Providers\FolioVoltServiceProvider;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use Modules\User\Models\User;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Tests\XotBaseTestCase;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\MockObject\MockObject;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\json_encode;

/**
 * TestCase base per il modulo Cms.
 */
abstract class TestCase extends XotBaseTestCase
{
    /** Risolve il frammento della pagina attiva senza scandire i temi e le copie non montate. */
    public static function themePasswordFragment(string $page): string
    {
        $view = match ($page) {
            'confirm' => 'pub_theme::pages.auth.password.confirm',
            'reset' => 'pub_theme::pages.auth.password.reset',
            'token' => 'pub_theme::pages.auth.password.[token]',
            default => throw new \InvalidArgumentException('Unknown password page: '.$page),
        };

        return FragmentAlias::encode('auth.password.'.$page, View::getFinder()->find($view));
    }

    use DatabaseTransactions;

    /** @var list<string> La classe base aggiunge sempre la connessione predefinita. */
    protected $connectionsToTransact = ['user', 'tenant', 'xot'];

    public static ?self $currentTest = null;

    private bool $withoutFrontOffice = false;

    /** @return list<string> */
    protected function connectionsToTransact(): array
    {
        return parent::connectionsToTransact();
    }

    protected function setUp(): void
    {
        $this->prepareSharedSqliteForTesting();

        parent::setUp();
        self::$currentTest = $this;

        // I test del modulo provano le pagine pubbliche: si montano anche se il progetto che ospita il modulo le tiene
        // spente (xra.disable_frontend_dynamic_route), senza passare la scelta del test alle altre suite.
        $this->withoutFrontOffice = XotData::make()->disable_frontend_dynamic_route;
        if ($this->withoutFrontOffice) {
            self::remountFolioPages(false);
        }
    }

    /** Rimonta da zero le pagine Folio, con o senza front office. */
    public static function remountFolioPages(bool $withoutFrontOffice): void
    {
        XotData::make()->disable_frontend_dynamic_route = $withoutFrontOffice;
        foreach ([FolioManager::class, FolioRoutes::class] as $service) {
            app()->forgetInstance($service);
            Folio::clearResolvedInstance($service);
        }

        $provider = new class(app()) extends FolioVoltServiceProvider
        {
            public function mount(): void
            {
                $this->registerFolioPaths();
            }
        };
        $provider->mount();
    }

    protected function tearDown(): void
    {
        self::$currentTest = null;
        XotData::make()->disable_frontend_dynamic_route = $this->withoutFrontOffice;
        parent::tearDown();
    }

    /**
     * @template T of object
     *
     * @param  class-string<T>  $class
     * @return T&MockObject
     */
    public function createPHPUnitMock(string $class): MockObject
    {
        return $this->createMock($class);
    }

    /**
     * Generate a unique email address for testing.
     */
    public static function pestGenerateUniqueEmail(): string
    {
        return 'test-'.Str::uuid().'@example.com';
    }

    /**
     * Create a test user with the given attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function pestCreateTestUser(array $attributes = []): Authenticatable
    {
        return User::factory()->createOne($attributes);
    }

    /**
     * Email univoca: stessa firma di `XotBaseTestCase::generateUniqueEmail()`, usata dai test Auth.
     */
    protected static function generateUniqueEmail(): string
    {
        return self::pestGenerateUniqueEmail();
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
        return User::factory()->createOne($attributes);
    }

    /**
     * Salta il test corrente (stessa firma di `XotBaseTestCase::skipTest()`).
     */
    public function skipTest(string $message = ''): never
    {
        $this->markTestSkipped($message);
    }

    /**
     * Salta il test se il componente Livewire/Volt non esiste o non ha la proprieta' pubblica attesa.
     *
     * I test `LivewireVolt::test('auth.login')` nascono per i temi con un componente Volt di login
     * con stato (email, password, authenticate()). In TwentyOne `livewire/auth/login.blade.php` e'
     * solo una vista senza classe e `auth.forgot-password` non esiste: il login reale di questo
     * progetto e' `Modules\User\Filament\Widgets\Auth\LoginWidget`, coperto da LoginWidgetTest.
     * Senza quel componente i test non hanno oggetto: si saltano dichiarandolo, non si cancellano.
     */
    public static function skipUnlessLivewireComponentHas(string $component, string $property): void
    {
        try {
            $instance = Livewire::new($component);
        } catch (\Throwable $exception) {
            // Livewire::new() non dichiara l'eccezione: si salta solo per "componente inesistente".
            if (! $exception instanceof ComponentNotFoundException) {
                throw $exception;
            }
            Assert::markTestSkipped('Livewire component ['.$component.'] does not exist in the current theme.');
        }

        if (! property_exists($instance, $property)) {
            Assert::markTestSkipped('Livewire component ['.$component.'] has no public $'.$property.' in the current theme (stateless view; this project logs in through User LoginWidget).');
        }
    }

    /**
     * Salta il test se la pagina pubblica `/{lingua}/{$path}` non fa parte di questo progetto.
     *
     * I test di rotta del front office sono nati sui temi di altri progetti (pazienti/dottori, learn,
     * genesis, classi-css, ...). Si chiede a Folio quale vista servirebbe l'URL, nello stesso ordine
     * dei percorsi montati usato a runtime: una vista statica vuol dire che la pagina esiste. Se vince
     * un segmento jolly ([container0], [slug0]) decide il CMS: serve una pagina del tenant con slug
     * `a.b` o `a.b.index`. Una vista di un modulo coperta dal jolly del tema non e' raggiungibile.
     * Se la pagina esiste il test resta attivo e un 404 e' un errore vero; altrimenti si salta dicendolo.
     */
    public static function skipUnlessFrontPageExists(string $path): void
    {
        $path = trim($path, '/');
        $requestPath = '/'.app()->getLocale().'/'.$path;
        $request = Request::create($requestPath);

        foreach (app(FolioManager::class)->mountPaths() as $mountPath) {
            if (! str_starts_with($requestPath, $mountPath->baseUri)) {
                continue;
            }
            $uri = '/'.ltrim(substr($requestPath, strlen($mountPath->baseUri)), '/');
            $matched = (new Router($mountPath))->match($request, $uri);
            if ($matched === null) {
                continue;
            }
            if (! str_contains($matched->relativePath(), '[')) {
                return;
            }
            break;
        }

        $slug = str_replace('/', '.', $path);
        if (Page::findUniqueBySlug($slug) !== null || Page::findUniqueBySlug($slug.'.index') !== null) {
            return;
        }

        Assert::markTestSkipped('Page /{locale}/'.$path.' is not part of this project: no reachable Folio view and no CMS page "'.$slug.'" (it belongs to another project or was retired).');
    }

    /**
     * Etichette dei pulsanti ospite dell'header (blocco `auth/simple` del tema) in una lingua.
     *
     * Vengono dalle chiavi che il blocco usa davvero, non da frasi scritte nel test: ogni progetto
     * ha le sue parole ("Sign in" qui, "Log in" altrove). Una lingua diversa dall'italiano deve
     * avere etichette diverse da quelle italiane, altrimenti la traduzione manca e il test fallisce.
     *
     * @return array{login: string, register: string}
     */
    public static function headerAuthLabels(string $locale): array
    {
        $login = trans('user::auth.login-in.text', [], $locale);
        $register = trans('user::auth.sign-up', [], $locale);
        if (! is_string($login) || ! is_string($register)) {
            Assert::fail('Header auth labels for locale "'.$locale.'" are not strings (translation key shape mismatch).');
        }

        if ($locale !== 'it') {
            Assert::assertNotSame(trans('user::auth.login-in.text', [], 'it'), $login, 'user::auth.login-in.text is not translated for "'.$locale.'" (falls back to Italian).');
            Assert::assertNotSame(trans('user::auth.sign-up', [], 'it'), $register, 'user::auth.sign-up is not translated for "'.$locale.'" (falls back to Italian).');
        }

        return ['login' => $login, 'register' => $register];
    }

    /**
     * Salta il test se la homepage del tenant non e' quella del progetto per cui il test e' scritto.
     *
     * Alcuni test controllano testi, immagini e classi della homepage di un progetto preciso
     * (es. <nome progetto>: "Benvenuta su <nome progetto>", hero con CTA "INIZIA ORA"). Sugli altri tenant non
     * hanno oggetto; la homepage di ogni tenant e' coperta dai test guidati dal suo home.json.
     */
    public static function skipUnlessHomepageMentions(string $brand): void
    {
        if (! str_contains(json_encode(self::homepageJsonForBlocksArchitecture()), $brand)) {
            Assert::markTestSkipped('Homepage assertions written for the "'.$brand.'" project; the current tenant homepage is a different one.');
        }
    }

    /**
     * Nomi delle viste Blade rese da una GET su `$uri`.
     *
     * Il componente `<x-page>` rende solo i blocchi (nessun wrapper con side/slug nell'HTML): per
     * verificare che la pagina CMS passi davvero dai blocchi del JSON si guardano le viste composte.
     *
     * @return list<string>
     */
    public function viewsRenderedBy(string $uri): array
    {
        $rendered = [];
        View::composer('*', static function (BladeView $view) use (&$rendered): void {
            $rendered[] = $view->getName();
        });

        $this->get($uri)->assertOk();

        return array_values(array_unique($rendered));
    }

    /**
     * Homepage del tenant corrente: il JSON in `database/content/pages` con slug `home`.
     *
     * Il file non ha un nome fisso (`home.json` nei test, `1.json` nelle docs) e il path non
     * dipende dal progetto: lo risolve `GetTenantFilePathAction`. Se il tenant non ha la
     * homepage i test di architettura dei blocchi non hanno oggetto e vengono saltati; un JSON
     * che non rispetta la forma dichiarata qui sotto fa fallire il test.
     *
     * Sta su `TestCase` e non in `tests/PestHelpers.php`: una funzione in un file incluso con
     * `require_once` si perde in un merge, un metodo risolto dal PSR-4 no. Story ROOT-17.10.
     *
     * @return array{id: int|string, slug: string, title: array<string, string>, content_blocks: array<string, list<array{type: string, data: array<string, mixed>}>>}
     */
    public static function homepageJsonForBlocksArchitecture(): array
    {
        $dir = dirname(app(GetTenantFilePathAction::class)->execute('database/content/pages/home.json'));
        $homepage = null;

        if (is_dir($dir)) {
            foreach (File::files($dir) as $file) {
                $decoded = $file->getExtension() === 'json' ? json_decode(file_get_contents($file->getPathname()), true) : null;
                if (is_array($decoded) && 'home' === ($decoded['slug'] ?? null)) {
                    $homepage = $decoded;
                    break;
                }
            }
        }

        if ($homepage === null) {
            Assert::markTestSkipped('No homepage JSON (slug "home") in '.$dir.' for the current tenant.');
        }

        $id = $homepage['id'] ?? null;
        $contentBlocks = $homepage['content_blocks'] ?? null;
        if ((! is_int($id) && ! is_string($id)) || ! is_array($contentBlocks)) {
            Assert::fail('Homepage JSON must have "id" (int|string) and "content_blocks" (object keyed by locale).');
        }

        return [
            'id' => $id,
            'slug' => 'home',
            'title' => self::stringMap($homepage['title'] ?? []),
            'content_blocks' => self::blocksByLocale($contentBlocks),
        ];
    }

    /**
     * Blocchi della homepage per una lingua.
     *
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    public static function homepageBlocksForLocale(string $locale): array
    {
        $blocks = self::homepageJsonForBlocksArchitecture()['content_blocks'][$locale] ?? null;
        if ($blocks === null) {
            Assert::fail('Homepage JSON has no content_blocks for locale "'.$locale.'".');
        }

        return $blocks;
    }

    /**
     * @param  array<mixed>  $contentBlocks
     * @return array<string, list<array{type: string, data: array<string, mixed>}>>
     */
    private static function blocksByLocale(array $contentBlocks): array
    {
        $byLocale = [];
        foreach ($contentBlocks as $locale => $blocks) {
            if (! is_array($blocks)) {
                Assert::fail('Homepage JSON: content_blocks["'.$locale.'"] must be a list of blocks.');
            }

            $parsed = [];
            foreach ($blocks as $block) {
                $type = is_array($block) ? ($block['type'] ?? null) : null;
                $data = is_array($block) ? ($block['data'] ?? null) : null;
                if (! is_string($type) || ! is_array($data)) {
                    Assert::fail('Homepage JSON: every block in "'.$locale.'" must have "type" (string) and "data" (object).');
                }
                $parsed[] = ['type' => $type, 'data' => self::stringKeys($data)];
            }

            $byLocale[(string) $locale] = $parsed;
        }

        return $byLocale;
    }

    /**
     * @return array<string, string>
     */
    private static function stringMap(mixed $value): array
    {
        $items = is_array($value) ? $value : [];
        $map = [];
        foreach ($items as $key => $item) {
            if (! is_string($item)) {
                Assert::fail('Homepage JSON: "title" must map locale to string.');
            }
            $map[(string) $key] = $item;
        }

        return $map;
    }

    /**
     * @param  array<mixed>  $data
     * @return array<string, mixed>
     */
    private static function stringKeys(array $data): array
    {
        $map = [];
        foreach ($data as $key => $item) {
            $map[(string) $key] = $item;
        }

        return $map;
    }
}

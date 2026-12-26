<?php

declare(strict_types=1);

namespace Modules\Cms\View\Components;

use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Laravel\Head\Facades\Head as HeadManager;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Cms\Actions\BuildPageSchemaAction;
use Modules\Cms\Actions\GetPageMetaAction;
use Modules\Cms\Actions\Head\BuildHeadSchemaAction;
use Modules\Cms\Actions\Head\CollapsePathSegmentsAction;
use Modules\Cms\Actions\Head\ComposeDocumentTitleAction;
use Modules\Cms\Actions\Head\EnrichPageSchemaAction;
use Modules\Cms\Actions\Head\GetCmsPageAction;
use Modules\Cms\Actions\Head\GetHreflangAlternatesAction;
use Modules\Cms\Actions\Head\GetPageDescriptionAction;
use Modules\Cms\Actions\Head\GetRobotsPolicyAction;
use Modules\Cms\Actions\Head\GetWrittenLocalesAction;
use Modules\Cms\Models\Page;
use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use Modules\Xot\Datas\MetatagData;

use function Safe\filesize;
use function Safe\json_decode;
use function Safe\parse_url;
use function Safe\preg_match;

/**
 * Il `<head>` del front office: la vista emette `<head>…</head>`, i layout non lo avvolgono.
 *
 * I valori si scrivono a runtime sullo strato più alto di `laravel/head` (senza `flush()`) e vincono su defaults,
 * gruppo di rotte e rotta. Il layout rende questo componente dopo la pagina: per cambiare titolo, descrizione o colore
 * di una pagina si usano le props del componente, non `Head::…()` dalla pagina (verrebbe sovrascritto).
 * Testi e immagini del sito arrivano dal tema (`pub_theme::seo.*`, `pub_theme::header.*`) e dal testo della pagina CMS;
 * un tag senza dato reale viene omesso, mai riempito con segnaposto o chiavi grezze.
 *
 * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
 */
final class Head extends Component
{
    private const string SOCIAL_IMAGE = 'images/social-share.jpg';

    private const int SOCIAL_IMAGE_WIDTH = 1200;

    private const int SOCIAL_IMAGE_HEIGHT = 630;

    private const string DEFAULT_THEME_COLOR = '#0f2b46';

    /**
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     * @see Modules/Cms/docs/bmad/filament-layout-styles-scripts.md  prop `stylesheet` e `@stack('head')`
     */
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?bool $homepage = null,
        public readonly ?string $themeColor = null,
        // immagine social propria della pagina (es. quella generata per ogni mercato), 1200×630
        public readonly ?string $image = null,
        public readonly ?string $imageAlt = null,
        // og:type della pagina (es. `article` per un articolo); senza, quello del sito
        public readonly ?string $type = null,
        // lingue in cui l'oggetto della pagina e' scritto (es. un mercato tradotto solo in it/en): le altre
        // sono `noindex` e restano fuori dagli hreflang. `null` = nessuna restrizione.
        /** @var list<string>|null */
        public readonly ?array $locales = null,
        public readonly bool $panelAssets = true,
        // Entry Vite del CSS del tema: un tema può servire un foglio più leggero dove non servono i componenti Filament.
        public readonly string $stylesheet = 'resources/css/app.css',
    ) {}

    /**
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    public function render(): ViewContract
    {
        $meta = MetatagData::make();
        $brand = $this->resolveBrand($meta);
        $localeCodes = array_keys(LaravelLocalization::getSupportedLocales());
        $path = request()->decodedPath();
        $isHome = $this->isHomepage();
        $page = $this->resolvePage($path, $localeCodes);
        $titles = app(ComposeDocumentTitleAction::class);
        $pageTitle = $titles->withoutBrand($this->resolvePageTitle($page), $brand);
        // titolo per i motori (meta_title della pagina CMS) se c'e'; il nome breve resta per briciole e dati strutturati
        $searchTitle = $this->title === null || trim($this->title) === '' ? $this->pageMeta($page, 'meta_title') : null;
        $title = $titles->execute($searchTitle !== null ? $titles->withoutBrand($searchTitle, $brand) : $pageTitle, $brand);
        $description = $this->resolveDescription($meta, $page, $isHome);
        $canonical = $this->canonicalUrl();
        $writtenLocales = $this->writtenLocales($page);
        $translated = $writtenLocales === null || in_array(app()->getLocale(), $writtenLocales, true);
        $policy = app(GetRobotsPolicyAction::class);
        $indexable = $policy->isIndexable($path, $localeCodes, $translated)
            && (! $page instanceof Page || $policy->isPageIndexable($this->stringAttribute($page, 'slug'), $page->getAttribute('middleware')));
        $image = $this->image !== null && trim($this->image) !== '' ? $this->image : $this->themeAssetUrl($meta, self::SOCIAL_IMAGE);
        $imageAlt = $this->imageAlt !== null && trim($this->imageAlt) !== '' ? $this->imageAlt : $brand;

        HeadManager::title($title, exact: true)
            ->viewport('width=device-width, initial-scale=1.0')
            ->applicationName($brand)
            ->robots($policy->directive($indexable))
            ->og(type: $this->type !== null && trim($this->type) !== '' ? $this->type : $meta->getType(), title: $title, description: $description, url: $canonical, siteName: $brand, locale: $this->openGraphLocale())
            ->twitter(card: $image !== null ? 'summary_large_image' : 'summary', title: $title, description: $description);

        if ($description !== null) {
            HeadManager::description($description);
        }

        HeadManager::themeColor($this->themeColor ?? self::DEFAULT_THEME_COLOR);

        if ($image !== null) {
            HeadManager::ogImage($image, alt: $imageAlt, width: self::SOCIAL_IMAGE_WIDTH, height: self::SOCIAL_IMAGE_HEIGHT)->twitterImage($image, alt: $imageAlt);
        }

        $this->applyIcons($meta);

        // Verifica della proprietà del sito (Search Console, Bing, Yandex): basta in home, solo i token configurati.
        // @see Modules/Seo/docs/adr/0002-search-engine-presence.md
        if ($isHome) {
            foreach ($meta->getSiteVerifications() as $name => $token) {
                HeadManager::meta($name, $token);
            }
        }
        $this->applyAgentSearch($brand);

        // Una pagina `noindex` non dichiara un canonical (segnale contraddittorio) né alternative linguistiche né dati strutturati.
        // Le alternative linguistiche si derivano dall'URL richiesto: su una variante non canonica (`/it/./faq`, `/index.php/it/faq`)
        // le dichiara solo la forma pulita a cui punta il canonical.
        if ($indexable) {
            HeadManager::canonical($canonical, forceHttps: false);
            if ($this->isCanonicalForm()) {
                HeadManager::alternates(app(GetHreflangAlternatesAction::class)->execute($writtenLocales));
            }

            $this->applySchema($meta, $brand, $pageTitle, $description, $canonical, $isHome, $isHome ? $writtenLocales : null, $page, $image);
        }

        return view('cms::components.head', [
            'panelAssets' => $this->panelAssets,
            'stylesheet' => $this->stylesheet,
            'pubTheme' => $meta->getPubTheme(),
        ]);
    }

    /**
     * @return list<string>|null
     */
    private function writtenLocales(?Page $page): ?array
    {
        $available = $page === null ? null : app(GetWrittenLocalesAction::class)->execute($page);
        if ($this->locales === null) {
            return $available;
        }

        return $available === null ? $this->locales : array_values(array_intersect($this->locales, $available));
    }

    /** @see Modules/Seo/docs/adr/0004-search-for-agents-endpoint.md */
    private function applyAgentSearch(string $brand): void
    {
        if (! Route::has('seo.agents.search')) {
            return;
        }

        HeadManager::meta('agent:instructions', 'Search '.$brand.' by keyword or question. Results include Markdown passages, source URLs and relevance scores.', property: false);
        HeadManager::meta('agent:endpoint', route('seo.agents.search').'?q={query}', property: false);
        HeadManager::meta('agent:method', 'GET', property: false);
        HeadManager::meta('agent:documentation', 'https://developers.cloudflare.com/ai-search/how-to/search-for-agents/', property: false);
    }

    private function resolveBrand(MetatagData $meta): string
    {
        $key = 'pub_theme::header.brand.name';
        $brand = Lang::has($key) ? trim((string) __($key)) : '';

        if ($brand === '') {
            $brand = trim($meta->getBrandName());
        }

        if ($brand === '') {
            $applicationName = config('app.name');
            $brand = is_string($applicationName) ? trim($applicationName) : '';
        }

        if ($brand !== '') {
            return $brand;
        }

        $host = parse_url(url('/'), PHP_URL_HOST);

        return is_string($host) && trim($host) !== '' ? trim($host) : 'website';
    }

    /**
     * Prop del componente, poi `meta_description` della pagina CMS, poi testo della pagina (non per la home, che ha la
     * descrizione curata del sito), poi descrizione del sito.
     */
    private function resolveDescription(MetatagData $meta, ?Page $page, bool $isHome): ?string
    {
        if ($this->description !== null && trim($this->description) !== '') {
            return trim($this->description);
        }

        $runtimeDescription = request()->attributes->get(GetPageMetaAction::DESCRIPTION);
        if (is_string($runtimeDescription) && trim($runtimeDescription) !== '') {
            return trim($runtimeDescription);
        }

        $curated = $this->pageMeta($page, 'meta_description');
        if ($curated !== null) {
            return $curated;
        }

        $key = 'pub_theme::seo.site.description';
        $siteDescription = Lang::has($key) ? trim((string) __($key)) : '';

        if (! $isHome && $page instanceof Page) {
            $derived = app(GetPageDescriptionAction::class)->execute($page, app()->getLocale());
            if ($derived !== null) {
                return $derived;
            }
        }

        if ($siteDescription !== '') {
            return $siteDescription;
        }

        $fallback = trim($meta->getDescription(limit: 160));

        return $fallback !== '' ? $fallback : null;
    }

    /**
     * Campo SEO della pagina CMS nella lingua corrente: `{"it": "...", "en": "..."}` oppure una stringa unica.
     * Nessun ripiego su un'altra lingua: una descrizione italiana su /en sarebbe un segnale sbagliato.
     */
    private function pageMeta(?Page $page, string $field): ?string
    {
        if (! $page instanceof Page) {
            return null;
        }

        $raw = $page->getRawOriginal($field);
        $value = $raw;
        if (is_string($raw)) {
            try {
                $value = json_decode($raw, true);
            } catch (\JsonException) {
                // testo semplice, non JSON: vale per ogni lingua
            }
        }
        if (is_array($value)) {
            $value = $value[app()->getLocale()] ?? null;
        }

        $text = is_string($value) ? trim(strip_tags($value)) : '';

        return $text !== '' ? $text : null;
    }

    private function openGraphLocale(): ?string
    {
        $regional = LaravelLocalization::getCurrentLocaleRegional();

        return is_string($regional) && $regional !== '' ? $regional : null;
    }

    /**
     * URL pulito della richiesta (senza `index.php`, segmenti-punto, barre doppie e query), https in produzione:
     * la stessa stringa per canonical, `og:url` e dati strutturati.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function canonicalUrl(): string
    {
        $path = app(CollapsePathSegmentsAction::class)->execute(request()->path());
        $url = $path === '' ? $this->siteRoot() : $this->siteRoot().'/'.$path;

        // `?page=N` e' contenuto diverso: canonical e og:url lo dichiarano, altrimenti ogni pagina
        // della serie punta canonical alla prima (stesso criterio degli hreflang).
        $page = request()->query('page');
        if (is_numeric($page) && (int) $page >= 2) {
            $url .= '?page='.(int) $page;
        }

        return $url;
    }

    /**
     * Radice del sito senza il file di ingresso (come fa `asset()`: `/index.php/it` non deve finire negli URL dichiarati),
     * https in produzione. Canonical, `@id` e URL dello schema partono tutti da qui, così non possono divergere.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function siteRoot(): string
    {
        $root = rtrim(str_replace('/index.php', '', url('/')), '/');

        return app()->environment('production') ? Str::of($root)->replaceMatches('/^http:\/\//', 'https://')->toString() : $root;
    }

    /**
     * `true` se la richiesta è già nella forma del canonical: nessun `index.php` nell'URL e nessun segmento vuoto o punto.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function isCanonicalForm(): bool
    {
        $request = request();

        return $request->getBaseUrl() === $request->getBasePath()
            && trim($request->path(), '/') === app(CollapsePathSegmentsAction::class)->execute($request->path());
    }

    /** @see Modules/Cms/docs/bmad/head-component-adoption-plan.md */
    private function resolvePageTitle(?Page $page): string
    {
        $pageTitle = trim((string) $this->title);
        if ($pageTitle !== '') {
            return $pageTitle;
        }

        $runtimeTitle = request()->attributes->get(GetPageMetaAction::TITLE);
        if (is_string($runtimeTitle) && trim($runtimeTitle) !== '') {
            return trim($runtimeTitle);
        }

        if ($page === null) {
            return '';
        }

        return trim($this->stringAttribute($page, 'title'));
    }

    /** @see Modules/Cms/docs/bmad/head-component-adoption-plan.md */
    private function stringAttribute(Page $page, string $attribute): string
    {
        $value = $page->getAttribute($attribute);

        return is_string($value) ? $value : '';
    }

    /**
     * @param  list<string>  $localeCodes
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function resolvePage(string $path, array $localeCodes): ?Page
    {
        $route = request()->route();
        $routeName = is_object($route) ? $route->getName() : null;

        return app(GetCmsPageAction::class)->execute($path, $localeCodes, is_string($routeName) ? $routeName : null);
    }

    /**
     * Icone del sito, in ordine di precedenza: quelle dichiarate dal tenant in `metatag.php` (identità del singolo sito),
     * poi quelle del tema, poi il `favicon.ico` del public root. Ogni file è linkato solo se esiste e non è vuoto.
     * ICO con `sizes="32x32"` e SVG con `type`: i browser moderni scelgono l'SVG, i vecchi l'ICO.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     * @see Modules/Cms/docs/adr/0005-tenant-site-icons.md
     */
    private function applyIcons(MetatagData $meta): void
    {
        $favicon = $this->tenantPublicFileUrl($meta->favicon)
            ?? $this->themeAssetUrl($meta, 'favicon.ico')
            ?? $this->publicAssetUrl('favicon.ico');
        $faviconSvg = $this->tenantPublicFileUrl($meta->favicon_svg);
        $appleTouchIcon = $this->tenantPublicFileUrl($meta->apple_touch_icon)
            ?? $this->themeAssetUrl($meta, 'apple-touch-icon.png');
        // Vite's manifest.json is a build index, not a Web App Manifest.
        // Never expose it through rel=manifest: browsers expect name/icons/start_url.
        // Ordine: file del tenant (`web_manifest`), poi il manifest generato dell'istanza (`manifest_url`, es. nome e
        // lingua dell'ente: Fixcity BuildWebAppManifestAction), poi quello fisso del tema.
        $manifest = $this->tenantPublicFileUrl($meta->web_manifest)
            ?? (trim($meta->manifest_url) !== '' ? $meta->manifest_url : null)
            ?? $this->themeAssetUrl($meta, 'site.webmanifest');

        if ($favicon !== null) {
            HeadManager::favicon($favicon, sizes: $faviconSvg !== null ? '32x32' : null);
        }

        if ($faviconSvg !== null) {
            HeadManager::favicon($faviconSvg, type: 'image/svg+xml');
        }

        if ($appleTouchIcon !== null) {
            HeadManager::appleTouchIcon($appleTouchIcon, '180x180');
        }

        if ($manifest !== null) {
            HeadManager::manifest($manifest);
        }
    }

    /**
     * URL di un file pubblico dichiarato dal tenant: solo percorsi che iniziano con `/` (non `modulo::percorso`) e che
     * esistono davvero sotto il public root.
     *
     * @see Modules/Cms/docs/adr/0005-tenant-site-icons.md
     */
    private function tenantPublicFileUrl(?string $path): ?string
    {
        if ($path === null || ! str_starts_with($path, '/') || str_contains($path, '..')) {
            return null;
        }

        return $this->isServableFile(public_path(ltrim($path, '/'))) ? asset(ltrim($path, '/')) : null;
    }

    /**
     * URL dell'asset del tema, solo se il file esiste davvero in `public/` e non e' vuoto.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function themeAssetUrl(MetatagData $meta, string $file): ?string
    {
        $url = $meta->getPubThemeAsset($file);
        $path = parse_url($url, PHP_URL_PATH);

        return is_string($path) && $this->isServableFile(public_path(ltrim($path, '/'))) ? $url : null;
    }

    /** @see Modules/Cms/docs/bmad/head-component-adoption-plan.md */
    private function publicAssetUrl(string $file): ?string
    {
        $url = asset($file);

        return $this->isServableFile(public_path($file)) ? $url : null;
    }

    /**
     * Un file di 0 byte (il segnaposto `favicon.ico` dello scheletro Laravel) non e' un'icona: linkarlo lascia la scheda
     * del browser senza icona e fa credere che l'icona ci sia.
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function isServableFile(string $absolutePath): bool
    {
        return is_file($absolutePath) && filesize($absolutePath) > 0;
    }

    /**
     * @param  list<string>|null  $siteLocales  lingue in cui il sito è scritto (dalla home CMS); `null` = solo la lingua corrente
     *
     * @see Modules/Cms/docs/bmad/head-component-adoption-plan.md
     */
    private function applySchema(MetatagData $meta, string $brand, string $pageTitle, ?string $description, string $canonical, bool $isHome, ?array $siteLocales, ?Page $page = null, ?string $socialImage = null): void
    {
        $logo = $meta->getSchemaLogo();
        $homeLabelKey = 'pub_theme::navigation.home';
        $name = $pageTitle !== '' ? $pageTitle : $brand;

        try {
            $schemas = app(BuildHeadSchemaAction::class)->execute(
                isHome: $isHome,
                brand: $brand,
                homeUrl: $this->siteRoot().'/'.app()->getLocale(),
                pageTitle: $name,
                pageUrl: $canonical,
                locale: app()->getLocale(),
                logoUrl: $logo !== '' ? asset($logo) : null,
                page: $isHome ? [] : $this->resolvePageEntity($meta, $name, $description, $canonical, $brand, $page, $socialImage),
                rootUrl: $this->siteRoot(),
                homeLabel: Lang::has($homeLabelKey) ? trim((string) __($homeLabelKey)) : '',
                languages: $siteLocales,
                trail: $isHome ? [] : $this->sectionTrail(),
                business: $isHome ? $this->businessData() : [],
                description: $isHome ? $description : null,
                sameAs: $isHome ? $meta->getSameAs() : [],
            );

            foreach ($schemas as $schema) {
                HeadManager::schema($schema);
            }
        } catch (\Throwable $exception) {
            // I dati strutturati sono un di più: un valore non valido (il validatore di laravel/head lancia fuori produzione) non deve togliere la pagina.
            report($exception);
        }
    }

    /**
     * Dati dell'attività del tenant (`metatag.php`, chiave `business`): solo dati pubblici, come nel piè di pagina.
     *
     * @return array<string, mixed>
     */
    private function businessData(): array
    {
        $business = app(GetTenantConfigArrayAction::class)->execute('metatag')['business'] ?? [];
        if (! \is_array($business)) {
            return [];
        }

        $data = [];
        foreach ($business as $key => $value) {
            $data[(string) $key] = $value;
        }

        return $data;
    }

    /**
     * Sezione della pagina per le briciole: su `/{lingua}/{elenco}/{oggetto}` (es. `/it/predicts/chi-vincera…`) è la pagina
     * elenco (`predicts`), col suo titolo nella lingua corrente. Nessuna sezione se l'elenco non esiste come pagina CMS.
     *
     * @return list<array{name: string, url: string}>
     */
    private function sectionTrail(): array
    {
        $segments = array_values(array_filter(explode('/', app(CollapsePathSegmentsAction::class)->execute(request()->path())), static fn (string $s): bool => $s !== ''));
        $locale = (string) app()->getLocale();
        if (count($segments) !== 3 || $segments[0] !== $locale) {
            return [];
        }

        $container = $segments[1];
        $section = Page::findUniqueBySlug($container) ?? Page::findUniqueBySlug($container.'.index');
        if (! $section instanceof Page) {
            return [];
        }

        $title = $section->getTranslation('title', $locale, false);
        $name = is_string($title) ? trim($title) : '';

        return $name !== '' ? [['name' => $name, 'url' => $this->siteRoot().'/'.$locale.'/'.$container]] : [];
    }

    /**
     * Il JSON-LD è markup pubblico (può finire in una cache condivisa): non riceve mai l'utente della sessione.
     *
     * @return array<string, mixed>
     */
    private function resolvePageEntity(MetatagData $meta, string $name, ?string $description, string $canonical, string $brand = '', ?Page $page = null, ?string $socialImage = null): array
    {
        $route = request()->route();
        $routeParameters = [];
        if (is_object($route)) {
            foreach ($route->parameters() as $key => $value) {
                if (is_string($key)) {
                    $routeParameters[$key] = $value;
                }
            }
        }

        $routeName = is_object($route) ? $route->getName() : null;
        $entity = app(BuildPageSchemaAction::class)->execute(
            meta: $meta,
            routeName: $routeName,
            path: request()->path(),
            routeParameters: $routeParameters,
            name: $name,
            description: $description ?? '',
            canonical: $canonical,
            type: $this->pageSchemaType($page),
        );

        $areaServed = $this->businessData()['areaServed'] ?? [];

        return app(EnrichPageSchemaAction::class)->execute(
            page: $entity,
            routeName: $routeName,
            routeParameters: $routeParameters,
            rootUrl: $this->siteRoot(),
            brand: $brand,
            image: ($page instanceof Page ? $this->firstBlockImage($page) : null) ?? $socialImage,
            published: $page instanceof Page ? $this->dateAttribute($page, 'created_at') : null,
            modified: $page instanceof Page ? $this->dateAttribute($page, 'updated_at') : null,
            areaServed: \is_array($areaServed) || \is_string($areaServed) ? $areaServed : [],
        );
    }

    /**
     * Tipo schema.org dichiarato dalla pagina CMS (`schema_type`: CollectionPage, AboutPage, ContactPage, FAQPage...);
     * `null` = lo decide BuildPageSchemaAction dalla rotta.
     */
    private function pageSchemaType(?Page $page): ?string
    {
        $type = $page instanceof Page ? $page->getAttribute('schema_type') : null;

        return is_string($type) && preg_match('/^[A-Z][A-Za-z]+Page$/', $type) === 1 ? $type : null;
    }

    private function dateAttribute(Page $page, string $key): ?CarbonInterface
    {
        $value = $page->getAttribute($key);

        return $value instanceof CarbonInterface ? $value : null;
    }

    private function firstBlockImage(Page $page): ?string
    {
        $blocks = $page->getAttribute('content_blocks');
        $blocks = \is_array($blocks) ? (array_is_list($blocks) ? $blocks : ($blocks[app()->getLocale()] ?? [])) : [];
        foreach (\is_array($blocks) ? $blocks : [] as $block) {
            $image = \is_array($block) && \is_array($block['data'] ?? null) ? ($block['data']['image'] ?? null) : null;
            if (\is_string($image) && $image !== '') {
                return str_starts_with($image, 'http') ? $image : url($image);
            }
        }

        return null;
    }

    /** @see Modules/Cms/docs/bmad/head-component-adoption-plan.md */
    private function isHomepage(): bool
    {
        if ($this->homepage !== null) {
            return $this->homepage;
        }

        $route = request()->route();
        $path = trim(request()->path(), '/');
        $locale = (string) app()->getLocale();

        return (is_object($route) && $route->getName() === 'home') || $path === '' || $path === $locale;
    }
}

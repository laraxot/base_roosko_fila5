<?php

declare(strict_types=1);

namespace Modules\Xot\Providers\Filament;

use Filament\Auth\Pages\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Str;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\User\Filament\Pages\Auth\EditProfile;
use Modules\User\Filament\Pages\Auth\PasswordExpired;
use Modules\User\Http\Middleware\PasswordExpiryMiddleware;
use Modules\Xot\Actions\Filament\GetSidebarStateScriptAction;
// Remove if not used elsewhere implicitly
use Modules\Xot\Actions\Panel\ApplyMetatagToPanelAction;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Datas\FilamentFeaturesData;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\AvatarProviders\InitialsAvatarProvider;
use Modules\Xot\Filament\Pages\Auth\PanelLogin;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;
use Modules\Xot\Http\Middleware\SecurityHeadersMiddleware;
use Modules\Xot\Http\Middleware\SetPanelLocaleFromUserMiddleware;
use Webmozart\Assert\Assert;

abstract class XotBasePanelProvider extends PanelProvider
{
    protected string $module;

    protected bool $topNavigation = false;

    protected bool $globalSearch = false;

    protected bool $navigation = true;

    /**
     * Id/path del panel. Di default derivano dal modulo ({modulo}::admin,
     * {modulo}/admin); i panel trasversali (operator, customer, supplier)
     * li sovrascrivono perché Filament vieta di ri-assegnare l'id dopo
     * la prima chiamata a ->id().
     */
    protected ?string $panelId = null;

    protected ?string $panelPath = null;

    /**
     * Scoperta automatica di resource, pagine, widget e cluster del modulo.
     *
     * I panel per utenti esterni (customer, supplier) la spengono: montano a mano
     * la manciata di schermate che quell'utente deve vedere, e non devono
     * ritrovarsi dentro le resource amministrative del modulo che li ospita solo
     * perche' stanno nella stessa cartella.
     */
    protected bool $discoverModuleComponents = true;

    /**
     * Sottocartella di `app/Filament` da cui scoprire i componenti.
     *
     * Null per il pannello admin del modulo (`app/Filament/Resources`, ...). Un pannello
     * trasversale ospitato dal modulo (es. 'Customer') scopre solo
     * `app/Filament/Customer/{Resources,Pages,Widgets,Clusters}`, cosi' non eredita le
     * resource amministrative e l'admin non eredita le sue.
     */
    protected ?string $componentsDirectory = null;

    /**
     * Tenancy Filament del pannello (https://filamentphp.com/docs/5.x/users/tenancy).
     *
     * Spenta per i pannelli di gestione; accesa per le aree in cui l'utente lavora
     * dentro un tenant (es. il cliente che vede solo i suoi dati). Il modello tenant
     * e' `XotData::getTenantClass()`, identificato nell'URL dallo slug.
     */
    protected bool $hasTenancy = false;

    public function panel(Panel $panel): Panel
    {
        $moduleNamespace = $this->getModuleNamespace();
        $moduleLow = Str::lower($this->module);
        $xot = XotData::make();
        $mainModuleLow = Str::lower($xot->main_module);
        $default = $mainModuleLow === $moduleLow;

        $panel = $panel
            ->default($default)
            // limite tentativi per IP + email, non solo per IP (personale sullo stesso wifi)
            ->login(PanelLogin::class)
            // MFA: non qui ma con ApplyMultiFactorAuthenticationToPanelAction piu' sotto, che legge la
            // modalita' dal dominio (default Required = obbligatoria, REQ-02 module_quaeris_fila5#118).
            // ->registration()
            ->passwordReset()
            // ->emailVerification()
            // Pagina profilo: e' dove l'utente gestisce il secondo fattore (attivazione, codici
            // di recupero, cambio telefono). Senza, l'MFA obbligatoria non aveva una superficie
            // di gestione (module_quaeris_fila5#118, REQ-02). Una sola pagina per tutti i pannelli.
            // In un pannello con tenancy la rotta del profilo sta fuori dal tenant: con il layout completo il menu chiede
            // l'URL di un tenant che non c'e' e la pagina risponde 500. Li' serve il layout semplice (default di Filament).
            ->profile(EditProfile::class, isSimple: $this->hasTenancy)
            // avatar predefinito generato in locale: il provider di Filament carica ui-avatars.com a ogni pagina (DCP-139)
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            ->sidebarFullyCollapsibleOnDesktop();

        // MFA scelta dal dominio (xra.php `multi_factor_authentication`): vedi Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
        $panel = app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute($panel, $xot->multi_factor_authentication);
        $panel = app(ApplyMetatagToPanelAction::class)->execute(panel: $panel);
        // ---------------------
        $panel->maxContentWidth('full')
            ->topNavigation($this->topNavigation)
            ->globalSearch($this->globalSearch)
            ->readOnlyRelationManagersOnResourceViewPagesByDefault(false)
            ->navigation($this->navigation)
            ->id($this->panelId ?? $moduleLow.'::admin')
            ->path($this->panelPath ?? $moduleLow.'/admin')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                // Header di sicurezza (CSP, HSTS, X-Frame-Options): i pannelli non usano il
                // gruppo `web`, quindi SecurityMiddleware non li raggiungeva (REQ-33, #76).
                SecurityHeadersMiddleware::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            // Lingua preferita dell'utente (users.lang): persistente, vale anche per le richieste Livewire.
            ->authMiddleware([
                SetPanelLocaleFromUserMiddleware::class,
                // Chi ha l'MFA attiva entra solo dopo il codice, da qualunque login arrivi (ADR Xot 0049).
                EnsureMultiFactorChallengePassedMiddleware::class,
            ], isPersistent: true)
            // Password scaduta o OTP da sostituire: si entra, e si viene portati al cambio
            // password invece di trovare la porta chiusa (module_quaeris_fila5#119, REQ-01).
            // Pagina e middleware vanno insieme: il middleware rimanda alla pagina solo se il
            // pannello la registra.
            ->pages([
                PasswordExpired::class,
            ])
            ->authMiddleware([
                PasswordExpiryMiddleware::class,
            ])
            // Fix "This page has expired" (Livewire) sulla pagina di login:
            // riprodotto con evidenza che e' un vero 419 quando il browser
            // ripresenta (bfcache/"indietro") la pagina di login DOPO che la
            // sessione e' stata rigenerata altrove (es. login/logout riuscito
            // in un'altra tab) — il token CSRF/snapshot incorporato nella
            // pagina in cache non e' piu' valido. Cache-Control/Pragma sono
            // gia' corretti (Livewire::DisableBackButtonCacheMiddleware), ma
            // Chrome ripristina comunque le pagine dalla bfcache anche con
            // `no-store` dal 2021: qui forziamo un reload quando la pagina
            // viene ripristinata dalla bfcache, cosi' l'utente prende sempre
            // un token fresco invece di vedere il messaggio fuorviante.
            // Vedi Modules/Xot/docs/stories/login-page-expired-investigation-2026-09-11.story.md
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => <<<'HTML'
                    <script>
                        window.addEventListener('pageshow', function (event) {
                            if (event.persisted) {
                                window.location.reload();
                            }
                        });
                    </script>
                    HTML,
                scopes: Login::class,
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => app(GetSidebarStateScriptAction::class)->execute(),
            );

        if ($this->hasTenancy) {
            $panel->tenant(XotData::make()->getTenantClass(), slugAttribute: 'slug');
        }

        $panel = $this->applyFeatures($panel, FilamentFeaturesData::make());

        if ($this->discoverModuleComponents) {
            $path = base_path('Modules/'.$this->module.'/app/Filament');
            $namespace = $moduleNamespace.'\\Filament';
            if ($this->componentsDirectory !== null) {
                $path .= '/'.$this->componentsDirectory;
                $namespace .= '\\'.$this->componentsDirectory;
            }

            $panel
                ->discoverResources($path.'/Resources', $namespace.'\\Resources')
                ->discoverPages($path.'/Pages', $namespace.'\\Pages')
                ->discoverWidgets($path.'/Widgets', $namespace.'\\Widgets')
                ->discoverClusters($path.'/Clusters', $namespace.'\\Clusters');
        }

        return $panel;
    }

    /**
     * Funzioni di Filament scelte dal progetto (`xra.filament`, vedi FilamentFeaturesData): campanella delle notifiche,
     * avviso di modifiche non salvate, SPA, scorciatoia della ricerca globale. Default = comportamento di prima.
     * Un pannello cambia una scelta sovrascrivendo il metodo `has*()`/`get*()` corrispondente.
     */
    protected function applyFeatures(Panel $panel, FilamentFeaturesData $features): Panel
    {
        if ($this->hasDatabaseNotifications()) {
            $panel->databaseNotifications()
                ->databaseNotificationsPollingInterval($features->database_notifications_polling);
        }

        $panel->unsavedChangesAlerts($features->unsaved_changes_alerts)
            ->spa($features->spa)
            ->spaUrlExceptions(fn (): array => [...$features->spa_url_exceptions, ...$this->getSpaUrlExceptions()]);

        if ($this->globalSearch || $features->global_search) {
            $panel->globalSearch();
            if ($features->global_search_key_bindings !== []) {
                $panel->globalSearchKeyBindings($features->global_search_key_bindings)
                    ->globalSearchFieldKeyBindingSuffix();
            }
        }

        return $panel;
    }

    /**
     * Campanella delle notifiche nel database: accesa quando il progetto mette `disable_database_notifications` a
     * `false` in `xra.php`. Prima la montava solo il pannello Notify, con un render hook globale; ora ogni pannello la
     * dichiara con l'API di Filament (tabella `notifications` della migrazione di Notify).
     */
    protected function hasDatabaseNotifications(): bool
    {
        return ! XotData::make()->disable_database_notifications;
    }

    /**
     * Pagine del pannello da aprire sempre a pagina intera con la SPA accesa: quelle che caricano script propri in
     * `<head>` o aspettano `load`/`alpine:init` (es. una pagina con fotocamera). Accetta `*` come `Str::is()`.
     *
     * @return list<string>
     */
    protected function getSpaUrlExceptions(): array
    {
        return [];
    }

    protected function getModuleNamespace(): string
    {
        Assert::string($ns = config('modules.namespace'));

        return $ns.'\\'.$this->module;
    }
}

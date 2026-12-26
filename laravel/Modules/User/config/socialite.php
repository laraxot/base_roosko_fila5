<?php

declare(strict_types=1);

// Config SSO FilamentSocialite / Actions User (namespace runtime: `socialite.*`
// via SocialiteServiceProvider::mergeConfigFrom — non solo `user.socialite.*`).
return [
    // Allow login, and registration if enabled, for users with an email for one of the following domains.
    // All domains allowed by default
    // Only use lower case
    // Domini aggiuntivi arrivano da sso_providers.domain_whitelist (GetDomainAllowListAction, #121).
    'domain_allowlist' => [],

    // Fail-closed opt-in (module_quaeris_fila5#121): false = contratto storico
    // del modulo condiviso (allowlist vuota, filtro spento). true = allowlist
    // vuota (config e sso_providers) rifiuta il login SSO e non assegna ruoli:
    // da accendere nell'host quando i domini del gestore sono concordati.
    'require_domain_allowlist' => false,

    'registration' => true,
    // Specify the providers that should be visible on the login.
    // These should match the socialite providers you have setup in your services.php config.
    // Uses blade UI icons, for example: https://github.com/owenvoke/blade-fontawesome
    'providers' => [
        /*
         * 'gitlab' => [
         * 'label' => 'GitLab',
         * 'icon' => 'fab-gitlab',
         * ],
         * 'github' => [
         * 'label' => 'GitHub',
         * 'icon' => 'fab-github',
         * ],
         */
        'auth0' => [
            'label' => 'Auth0',
            'icon' => 'heroicon-o-star',
        ],
    ],
    // Specify the route name for the socialite login page
    'login_page_route' => 'filament.auth.login',
    // Should the user stay logged in?
    'remember_login' => false,
];

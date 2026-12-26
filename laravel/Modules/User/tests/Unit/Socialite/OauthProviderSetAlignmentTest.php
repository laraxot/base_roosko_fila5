<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;

/*
 * module_quaeris_fila5#122: i provider ammessi stanno in due punti che non si vedono fra loro, la rotta di partenza
 * (`oauth.redirect`) e la whitelist di ogni pagina di ritorno nei temi. Se divergono, un provider parte e non torna
 * (o torna e non e' mai partito). Il test legge i file, non avvia l'applicazione.
 */

/**
 * @return list<string>
 */
function oauthRouteProviders(): array
{
    $source = file_get_contents(dirname(__DIR__, 3).'/routes/socialite.php');
    preg_match("~where\\('provider',\\s*'([a-z0-9|]+)'\\)->name\\('oauth\\.redirect'\\)~", $source, $match);

    $providers = explode('|', $match[1] ?? '');
    sort($providers);

    return $providers;
}

/**
 * @return list<string>
 */
function oauthCallbackPages(): array
{
    return array_values(array_filter(glob(dirname(__DIR__, 5).'/Themes/*/resources/views/pages/auth/login/[[]provider]/callback.blade.php'), 'is_string'));
}

test('the redirect route names the providers this module offers', function (): void {
    expect(oauthRouteProviders())->toBe(['auth0', 'github', 'google', 'microsoft']);
});

test('every theme callback page accepts exactly the providers the redirect route accepts', function (): void {
    $pages = oauthCallbackPages();
    expect($pages)->not->toBeEmpty();

    foreach ($pages as $page) {
        preg_match('~in_array\\(\\$provider,\\s*\\[([^\\]]+)\\],\\s*true\\)~', file_get_contents($page), $match);
        $accepted = array_map(static fn (string $item): string => trim($item, " '\""), explode(',', $match[1] ?? ''));
        sort($accepted);

        expect($accepted)->toBe(oauthRouteProviders(), basename(dirname($page, 2)).' ha una whitelist diversa dalla rotta di partenza');
    }
});

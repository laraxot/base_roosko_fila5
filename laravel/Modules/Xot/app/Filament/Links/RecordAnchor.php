<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Links;

use Livewire\Livewire;
use Safe\Exceptions\UrlException;

use function Safe\parse_url;
use function Safe\preg_match;

/**
 * Ancora HTML di una riga di elenco.
 */
final class RecordAnchor
{
    public const string PREFIX = 'record-';

    public const string RETURN_TO_PARAMETER = 'return_to';

    /**
     * Caratteri che il browser legge in modo diverso da `parse_url()`: `\` vale `/`, tab, a capo e
     * spazi iniziali vengono ignorati. `/\evil.example` e `/<TAB>/evil.example` non hanno host per
     * `parse_url()` ma il browser li apre come `//evil.example`.
     */
    private const string UNSAFE_URL_CHARACTERS = '/[\x00-\x20\x7f\\\\]/';

    public static function id(int|string $key): string
    {
        return self::PREFIX.$key;
    }

    public static function fragment(int|string $key): string
    {
        return '#'.self::id($key);
    }

    public static function appendTo(string $url, int|string $key): string
    {
        return explode('#', $url, 2)[0].self::fragment($key);
    }

    /**
     * URL della pagina d'elenco da usare come `return_to`.
     *
     * In una richiesta Livewire (filtro, ordinamento, paginazione) `request()` e' l'endpoint di
     * aggiornamento, non la pagina: un ritorno verso quell'URL non esiste come pagina.
     */
    public static function currentUrl(): string
    {
        return Livewire::isLivewireRequest() ? Livewire::originalUrl() : request()->fullUrl();
    }

    public static function appendReturnTo(string $url, string $returnTo, int|string|null $key = null): string
    {
        if ($key !== null) {
            $returnTo = self::appendTo($returnTo, $key);
        }

        $separator = str_contains($url, '?') ? '&' : '?';

        return $url.$separator.http_build_query([
            self::RETURN_TO_PARAMETER => $returnTo,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * La pagina precedente vale come ritorno solo se e' una pagina della stessa resource (elenco o
     * dettaglio). Chi apre "Nuovo" da un altro pannello o dalla dashboard, dopo il salvataggio deve
     * arrivare alla resource, non tornare alla dashboard con un'ancora che li' non esiste.
     */
    public static function previousWithinResource(?string $previousUrl, mixed $resourceIndexUrl): ?string
    {
        if (! is_string($previousUrl) || $previousUrl === '' || ! is_string($resourceIndexUrl)) {
            return null;
        }

        $previousPath = self::pathOf($previousUrl);
        $indexPath = self::pathOf($resourceIndexUrl);
        if ($previousPath === null || $indexPath === null) {
            return null;
        }

        return $previousPath === $indexPath || str_starts_with($previousPath, rtrim($indexPath, '/').'/') ? $previousUrl : null;
    }

    private static function pathOf(string $url): ?string
    {
        try {
            $path = parse_url($url, PHP_URL_PATH);
        } catch (UrlException) {
            return null;
        }

        return is_string($path) ? $path : null;
    }

    /**
     * Dove torna una pagina "di lavoro su un record" (compila, assenze…): l'elenco come l'utente l'ha lasciato
     * (pagina, filtri) con l'ancora del record. Ordine: `return_to` esplicito → pagina precedente se e' l'elenco →
     * `return_to` portato dalla pagina precedente della stessa resource (view/edit) → elenco + ancora.
     * Ogni candidato passa da {@see resolveReturnTo()} (solo URL interni).
     *
     * @see Modules/Ptv/docs/adr/0010-indietro-torna-alla-riga-dell-elenco.md
     */
    public static function returnUrl(?string $returnTo, ?string $previousUrl, string $indexUrl, int|string $key): string
    {
        $candidates = [$returnTo];
        $previous = self::previousWithinResource($previousUrl, $indexUrl);
        if ($previous !== null) {
            $isIndex = self::pathOf($previous) === self::pathOf($indexUrl);
            parse_str(explode('?', explode('#', $previous, 2)[0], 2)[1] ?? '', $query);
            $nested = $query[self::RETURN_TO_PARAMETER] ?? null;
            $candidates[] = $isIndex ? $previous : (is_string($nested) ? $nested : null);
        }

        foreach ($candidates as $candidate) {
            $resolved = self::resolveReturnTo($candidate, $key);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        return self::appendTo($indexUrl, $key);
    }

    public static function resolveReturnTo(?string $returnTo, int|string $key): ?string
    {
        if (! is_string($returnTo) || $returnTo === '' || preg_match(self::UNSAFE_URL_CHARACTERS, $returnTo) === 1) {
            return null;
        }

        try {
            $parsed = parse_url($returnTo);
        } catch (UrlException) {
            return null;
        }

        $fragment = isset($parsed['fragment']) && is_string($parsed['fragment']) ? $parsed['fragment'] : null;

        if (
            ! self::isSameOrigin($returnTo)
            || ($fragment !== null && preg_match('/^record-[A-Za-z0-9._~-]+$/', $fragment) !== 1)
        ) {
            return null;
        }

        return self::appendTo($returnTo, $key);
    }

    /**
     * Stessa origine = schema, host e porta della richiesta: confrontare solo l'host lascia passare
     * `https://host/` su un'app in http e `host:8080`. Un percorso relativo vale se inizia con una sola `/`.
     */
    private static function isSameOrigin(string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }

        return str_starts_with($url, request()->getSchemeAndHttpHost().'/');
    }
}

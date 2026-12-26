<?php

declare(strict_types=1);

namespace Modules\Cms\Actions\Head;

use Carbon\CarbonInterface;
use Spatie\QueueableAction\QueueableAction;

/**
 * Completa l'entità di pagina (BuildPageSchemaAction) con quello che la pagina è davvero.
 *
 * - Articolo del blog (`blog.show`): `BlogPosting` con titolo, date, immagine e autore/editore = l'organizzazione del sito
 *   (stesso `@id` di BuildHeadSchemaAction): Google lo usa per date e firma nei risultati e per legare l'articolo al sito.
 * - Pagina di un servizio (`container0.view` con `container0 = services`): `WebPage` con `mainEntity` `Service` offerto
 *   dall'organizzazione nella sua zona: il servizio diventa un'entità, non solo testo.
 *
 * Solo dati reali: una data mancante non si inventa (manca anche la proprietà); la pubblicazione ripiega sulla modifica.
 * Funzione pura, nessun effetto collaterale.
 *
 * @see Modules/Seo/docs/adr/0002-search-engine-presence.md
 */
final class EnrichPageSchemaAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $page  entità di pagina già risolta (`name`, `url`, `description`)
     * @param  array<string, mixed>  $routeParameters
     * @param  string  $rootUrl  radice del sito senza lingua: identità dell'organizzazione (`#organization`)
     * @param  array<mixed>|string  $areaServed  zona servita dell'attività (`metatag.business.areaServed`)
     * @return array<string, mixed>
     */
    public function execute(
        array $page,
        ?string $routeName,
        array $routeParameters,
        string $rootUrl,
        string $brand,
        ?string $image = null,
        ?CarbonInterface $published = null,
        ?CarbonInterface $modified = null,
        array|string $areaServed = [],
    ): array {
        if ($page === []) {
            return $page;
        }

        $organization = ['@type' => 'Organization', '@id' => rtrim($rootUrl, '/').'/#organization', 'name' => $brand];

        if ($routeName === 'blog.show') {
            return $this->article($page, $organization, $image, $published ?? $modified, $modified);
        }

        if ($routeName === 'container0.view' && ($routeParameters['container0'] ?? null) === 'services') {
            return $page + ['mainEntity' => $this->service($page, $organization, $areaServed)];
        }

        return $page;
    }

    /**
     * @param  array<string, mixed>  $page
     * @param  array<string, string>  $organization
     * @return array<string, mixed>
     */
    private function article(array $page, array $organization, ?string $image, ?CarbonInterface $published, ?CarbonInterface $modified): array
    {
        $article = array_merge($page, [
            '@type' => 'BlogPosting',
            'headline' => \is_string($page['name'] ?? null) ? mb_substr($page['name'], 0, 110) : null,
            'mainEntityOfPage' => $page['url'] ?? null,
            'author' => $organization,
            'publisher' => $organization,
        ]);

        if ($image !== null && $image !== '') {
            $article['image'] = $image;
        }
        if ($published !== null) {
            $article['datePublished'] = $published->toIso8601String();
        }
        if ($modified !== null) {
            $article['dateModified'] = $modified->toIso8601String();
        }

        return array_filter($article, static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * @param  array<string, mixed>  $page
     * @param  array<string, string>  $organization
     * @param  array<mixed>|string  $areaServed
     * @return array<string, mixed>
     */
    private function service(array $page, array $organization, array|string $areaServed): array
    {
        $service = [
            '@type' => 'Service',
            'name' => $page['name'] ?? null,
            'url' => $page['url'] ?? null,
            'description' => $page['description'] ?? null,
            'provider' => $organization,
            'areaServed' => $areaServed === [] || $areaServed === '' ? null : $areaServed,
        ];

        return array_filter($service, static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}

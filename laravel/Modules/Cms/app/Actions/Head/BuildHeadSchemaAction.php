<?php

declare(strict_types=1);

namespace Modules\Cms\Actions\Head;

use Laravel\Head\Schema\Breadcrumbs;
use Laravel\Head\Schema\Organization;
use Laravel\Head\Schema\SchemaObject;
use Laravel\Head\Schema\WebSite;
use Spatie\QueueableAction\QueueableAction;

/**
 * Dati strutturati schema.org del `<head>`.
 *
 * Home: `Organization` + `WebSite` (descrivono chi è il sito, una volta sola), con un `@id` che non dipende dalla lingua:
 * `/it` e `/en` descrivono la stessa entità. Pagine interne: l'entità di pagina già risolta (che rimanda al `WebSite` con
 * `isPartOf`) + `BreadcrumbList` con nomi brevi.
 * Non si pubblicano proprietà senza dato reale (indirizzo, telefono, sameAs):
 * Google le tratta come contenuto da verificare. `description` e `sameAs` entrano solo se il tenant li ha (descrizione del
 * sito, profili ufficiali in `metatag`): sono i segnali con cui un motore lega il nome del sito a un'entità.
 *
 * @see Modules/Seo/docs/adr/0002-search-engine-presence.md
 */
final class BuildHeadSchemaAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $page  entità di pagina già risolta (vedi BuildPageSchemaAction)
     * @param  string|null  $rootUrl  URL della radice del sito, senza lingua: è l'identità dell'entità (`#organization`, `#website`); se manca si usa `$homeUrl`
     * @param  string  $homeLabel  nome della prima briciola («Home»); se vuoto si usa il brand
     * @param  list<string>|null  $languages  lingue in cui il sito è scritto; se manca si usa `$locale`
     * @param  array<string, mixed>  $business  dati dell'attività dal tenant (`metatag.business`): `type` (per esempio
     *                                          `ProfessionalService`, sottotipo di LocalBusiness) e proprietà schema.org
     *                                          (`telephone`, `email`, `address`, `areaServed`, `sameAs`, ...). Vuoto =
     *                                          Organization con solo nome, URL e logo.
     * @param  string|null  $description  descrizione dell'organizzazione (home); vuota = proprietà assente
     * @param  list<string>  $sameAs  profili ufficiali (URL https), già filtrati; [] = proprietà assente
     * @param  list<array{name: string, url: string}>  $trail  briciole intermedie fra la home e la pagina
     * @return list<SchemaObject|array<string, mixed>>
     */
    public function execute(
        bool $isHome,
        string $brand,
        string $homeUrl,
        string $pageTitle,
        string $pageUrl,
        string $locale,
        ?string $logoUrl,
        array $page,
        ?string $rootUrl = null,
        string $homeLabel = '',
        ?array $languages = null,
        array $business = [],
        ?string $description = null,
        array $sameAs = [],
        array $trail = [],
    ): array {
        $root = rtrim($rootUrl ?? $homeUrl, '/').'/';

        if ($isHome) {
            return [
                $this->organization($brand, $root, $logoUrl, $business, $description, $sameAs),
                $this->webSite($brand, $root, [] !== ($languages ?? []) ? (array) $languages : [$locale], $description ?? ''),
            ];
        }

        return [
            $page === [] ? $page : $page + ['isPartOf' => ['@id' => $root.'#website']],
            $this->breadcrumbs($homeLabel !== '' ? $homeLabel : $brand, $homeUrl, $trail, $pageTitle, $pageUrl),
        ];
    }

    /**
     * Con i dati dell'attività l'organizzazione diventa un'attività locale (indirizzo, telefono, zona servita): è
     * il segnale che Google usa per le ricerche «servizio + città». Nome, URL, `@id` e logo restano quelli del sito.
     * `description` e `sameAs` del sito entrano se l'attività non li dichiara già.
     *
     * @param  array<string, mixed>  $business
     * @param  list<string>  $sameAs
     */
    private function organization(string $brand, string $root, ?string $logoUrl, array $business = [], ?string $description = null, array $sameAs = []): Organization
    {
        $business = $this->withoutEmptyValues($business);
        $sameAs = array_filter($sameAs, static fn (string $url): bool => trim($url) !== '');
        $type = $business['type'] ?? null;
        $organization = (new Organization(is_string($type) && $type !== '' ? $type : null))
            ->name($brand)->url($root)->set('@id', $root.'#organization');

        if ($logoUrl !== null) {
            $organization->set('logo', ['@type' => 'ImageObject', '@id' => $root.'#logo', 'url' => $logoUrl, 'contentUrl' => $logoUrl]);
            $organization->set('image', $logoUrl);
        }

        foreach ($business as $property => $value) {
            if (\in_array($property, ['type', 'name', 'url', '@id', '@type', 'logo'], true)) {
                continue;
            }
            $organization = $organization->set($property, $value);
        }

        if ($description !== null && trim($description) !== '' && ! isset($business['description'])) {
            $organization = $organization->set('description', trim($description));
        }
        if ($sameAs !== [] && ! isset($business['sameAs'])) {
            $organization = $organization->set('sameAs', array_values($sameAs));
        }

        return $organization;
    }

    /**
     * @template TKey of array-key
     *
     * @param  array<TKey, mixed>  $values
     * @return array<TKey, mixed>
     */
    private function withoutEmptyValues(array $values): array
    {
        $result = [];
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $filtered = $this->withoutEmptyValues($value);
                $value = array_is_list($value) ? array_values($filtered) : $filtered;
            }
            if ($value !== null && $value !== [] && (! is_string($value) || trim($value) !== '')) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * @param  list<string>  $languages
     */
    private function webSite(string $brand, string $root, array $languages, string $description): SchemaObject
    {
        $webSite = (new WebSite)->name($brand)->url($root)->set('@id', $root.'#website')
            ->set('inLanguage', count($languages) === 1 ? $languages[0] : $languages)
            ->set('publisher', ['@id' => $root.'#organization']);

        return trim($description) !== '' ? $webSite->set('description', trim($description)) : $webSite;
    }

    /**
     * @param  list<array{name: string, url: string}>  $trail
     */
    private function breadcrumbs(string $homeLabel, string $homeUrl, array $trail, string $pageTitle, string $pageUrl): Breadcrumbs
    {
        $breadcrumbs = (new Breadcrumbs)->item($homeLabel, $homeUrl);
        foreach ($trail as $step) {
            if ($step['url'] !== $pageUrl && $step['url'] !== $homeUrl) {
                $breadcrumbs->item($step['name'], $step['url']);
            }
        }

        return $breadcrumbs->item($pageTitle, $pageUrl);
    }
}

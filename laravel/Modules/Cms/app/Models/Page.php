<?php

declare(strict_types=1);

namespace Modules\Cms\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\MultipleRecordsFoundException;
use Illuminate\Support\Carbon;
use Modules\Cms\Models\Traits\HasBlocks;
use Modules\Tenant\Models\Traits\SushiToJsons;
use Modules\Xot\Contracts\ProfileContract;

/**
 * Modules\Cms\Models\Page.
 *
 * @property string|null $id
 * @property array<array-key, mixed>|null $title
 * @property array<array-key, mixed>|null $meta_title
 * @property array<array-key, mixed>|null $meta_description
 * @property string|null $schema_type
 * @property string|null $slug
 * @property array<array-key, mixed>|null $middleware
 * @property string|null $content
 * @property string|null $description
 * @property string|null $layout
 * @property array<array-key, mixed>|null $blocks
 * @property array<array-key, mixed>|null $content_blocks
 * @property array<array-key, mixed>|null $sidebar_blocks
 * @property array<array-key, mixed>|null $footer_blocks
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property ProfileContract|null $creator
 * @property array<int|string, mixed> $translatable_columns_from
 * @property array<string, array<string, mixed>> $translations
 * @property ProfileContract|null $updater
 *
 * @see Modules/Cms/docs/adr/0002-container0-model-allowlist.md
 *
 * @method static Builder<static> newModelQuery()
 * @method static Builder<static> newQuery()
 * @method static Builder<static> query()
 * @method static Builder<static> whereBlocks($value)
 * @method static Builder<static> whereContent($value)
 * @method static Builder<static> whereContentBlocks($value)
 * @method static Builder<static> whereCreatedAt($value)
 * @method static Builder<static> whereCreatedBy($value)
 * @method static Builder<static> whereDescription($value)
 * @method static Builder<static> whereFooterBlocks($value)
 * @method static Builder<static> whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Page whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Page whereJsonContainsLocales(string $column, array<int|string, mixed> $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Page whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Page whereLocales(string $column, array<int|string, mixed> $locales)
 * @method static Builder<static> whereMiddleware($value)
 * @method static Builder<static> whereSidebarBlocks($value)
 * @method static Builder<static> whereSlug($value)
 * @method static Builder<static> whereTitle($value)
 * @method static Builder<static> whereUpdatedAt($value)
 * @method static Builder<static> whereUpdatedBy($value)
 *
 * @mixin \Eloquent
 */
class Page extends BaseModelLang
{
    use HasBlocks;
    use SushiToJsons;

    /** @var list<string> */
    public array $translatable = [
        'title',
        // 'description',
        // titolo e descrizione per i motori di ricerca, per lingua (vedi Cms Head); senza, si usano titolo e testo della pagina
        'meta_title',
        'meta_description',
        'blocks',
        'content_blocks',
        'sidebar_blocks',
        'footer_blocks',
    ];

    /** @var list<string> */
    protected $fillable = [
        'content',
        'description',
        'layout',
        'slug',
        'title',
        'meta_title',
        'meta_description',
        'schema_type',
        'middleware',
        'blocks',
        'content_blocks',
        'sidebar_blocks',
        'footer_blocks',
    ];

    /** @var array<string, string> */
    protected array $schema = [
        'id' => 'integer',
        'title' => 'json',
        'meta_title' => 'json',
        'meta_description' => 'json',
        // tipo schema.org della pagina (CollectionPage, AboutPage, ContactPage...): vedi Cms Head
        'schema_type' => 'string',
        'slug' => 'string',
        'middleware' => 'json',
        'content' => 'string',
        'description' => 'string',
        'layout' => 'string',
        'blocks' => 'json',
        'content_blocks' => 'json',
        'sidebar_blocks' => 'json',
        'footer_blocks' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'created_by' => 'string',
        'updated_by' => 'string',
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRows(): array
    {
        $rows = $this->getSushiRows();

        return $rows;
    }

    public static function findUniqueBySlug(string $slug): ?self
    {
        try {
            return self::query()->where('slug', $slug)->sole();
        } catch (MultipleRecordsFoundException $e) {
            throw new \RuntimeException(sprintf("Page slug duplication detected for slug='%s': %d CMS pages found (expected 1). Check database / CMS JSON for duplicate '%s'.", $slug, $e->getCount(), $slug), previous: $e);
        } catch (ModelNotFoundException) {
            return null;
        }
    }

    /**
     * Middleware dichiarati dal JSON della pagina, o `[]` se la pagina non esiste o non ne dichiara.
     *
     * @return list<string>
     *
     * @throws \UnexpectedValueException se il campo e' dichiarato ma non e' una lista di stringhe (DCP-283, C-03)
     */
    public static function getMiddlewareBySlug(string $slug): array
    {
        $page = self::findUniqueBySlug($slug);

        return $page instanceof self ? $page->declaredMiddleware() : [];
    }

    /**
     * Un campo `middleware` illeggibile NON equivale a "nessun middleware": renderebbe pubblica una pagina protetta.
     * Esempi misurati: la stringa `"auth"` al posto della lista il cast `array` la legge come null; `array_filter(is_string)`
     * toglieva le voci non stringa. Solo `null`, assente o `[]` sono una pagina pubblica.
     *
     * @return list<string>
     *
     * @throws \UnexpectedValueException
     */
    public function declaredMiddleware(): array
    {
        $middleware = $this->middleware;

        if ($middleware === null) {
            if (null !== ($this->getAttributes()['middleware'] ?? null)) {
                throw new \UnexpectedValueException(sprintf("Il campo 'middleware' della pagina '%s' e' dichiarato ma non e' una lista JSON.", (string) $this->slug));
            }

            return [];
        }

        if (! array_is_list($middleware)) {
            throw new \UnexpectedValueException(sprintf("Il campo 'middleware' della pagina '%s' non e' una lista.", (string) $this->slug));
        }

        $declared = [];
        foreach ($middleware as $entry) {
            if (! \is_string($entry) || trim($entry) === '') {
                throw new \UnexpectedValueException(sprintf("Il campo 'middleware' della pagina '%s' contiene una voce che non e' una stringa non vuota.", (string) $this->slug));
            }
            $declared[] = $entry;
        }

        return $declared;
    }

    /**
     * The attributes that should be mutated to dates.
     *
     * @return array<string, string> */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'uuid' => 'string',
            // 'images' => 'array',
            'date' => 'datetime',
            'published_at' => 'datetime',
            'active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'content_blocks' => 'array',
            'sidebar_blocks' => 'array',
            'footer_blocks' => 'array',
            'middleware' => 'array',
            'layout' => 'string',
        ];
    }
}

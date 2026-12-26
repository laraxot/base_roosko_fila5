<?php

declare(strict_types=1);

namespace Modules\Cms\Models;

// //use Laravel\Scout\Searchable;
use Modules\Xot\Models\XotBaseModel;

/**
 * Base Eloquent model for CMS records.
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static> query()
 * @method static \Illuminate\Database\Eloquent\Builder<static> newQuery()
 * @method static static create(array<string, mixed> $attributes = [])
 * @method static static firstOrCreate(array<string, mixed> $attributes, array<string, mixed> $values = [])
 * @method static static firstWhere(string $column, mixed $operator = null, mixed $value = null)
 *
 * @see Modules/Cms/docs/adr/0001-cms-owns-page-resolution.md
 */
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'cms';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'uuid' => 'string',
            'published_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}

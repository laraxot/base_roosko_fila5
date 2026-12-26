<?php

declare(strict_types=1);

namespace Modules\Xot\Exports;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection as SupportCollection;
use Maatwebsite\Excel\Concerns\WithTitle;

/**
 * Un foglio con nome: stesso contratto di {@see CollectionExport} (getXlsFields misto
 * path => label), piu' il titolo della linguetta.
 */
class TitledCollectionExport extends CollectionExport implements WithTitle
{
    /** Excel accetta al massimo 31 caratteri nel nome di un foglio. */
    private const int MAX_TITLE_LENGTH = 31;

    /**
     * @param  array<int|string, string>  $fields
     */
    public function __construct(
        SupportCollection|EloquentCollection $collection,
        private readonly string $sheetTitle,
        ?string $transKey = null,
        array $fields = [],
    ) {
        parent::__construct($collection, $transKey, $fields);
    }

    public function title(): string
    {
        // Caratteri vietati nei nomi di foglio: \ / ? * [ ] :
        $title = trim(str_replace(['\\', '/', '?', '*', '[', ']', ':'], ' ', $this->sheetTitle));

        return mb_substr($title !== '' ? $title : 'Foglio', 0, self::MAX_TITLE_LENGTH);
    }
}

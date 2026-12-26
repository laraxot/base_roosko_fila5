<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Fixtures;

use Modules\Lang\Filament\Resources\Pages\LangBaseListRecords;
use Modules\Lang\Filament\Resources\TranslationFileResource;

final class LangBaseListRecordsStub extends LangBaseListRecords
{
    protected static string $resource = TranslationFileResource::class;

    /**
     * XotBaseListRecords ricava la risorsa dal namespace (`...\Resources\X\Pages\`): una
     * fixture fuori da `Pages` deve dichiararla, altrimenti getHeaderActions() fallisce.
     */
    public static function getResource(): string
    {
        return TranslationFileResource::class;
    }
}

<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Infolists\Components;

use Modules\Xot\Filament\Infolists\Components\XotBaseEntry;

class SectionPreview extends XotBaseEntry
{
    public static function make(?string $name = null): static
    {
        return parent::make($name);
    }
}

<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Fixtures;

use Modules\Lang\Datas\LangData;
use Modules\Lang\View\Composers\ThemeComposer;

/**
 * Simula un campo assente o non testuale: currentLang() deve ripiegare sul locale o su ''.
 */
final class ThemeComposerNonStringFieldStub extends ThemeComposer
{
    protected function langFieldValue(LangData $lang, string $field): null
    {
        return null;
    }
}

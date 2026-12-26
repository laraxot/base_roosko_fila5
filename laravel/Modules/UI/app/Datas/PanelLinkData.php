<?php

declare(strict_types=1);

namespace Modules\UI\Datas;

use Modules\UI\Actions\Panel\ListUserPanelLinksAction;
use Spatie\LaravelData\Data;

/**
 * Una voce del menu utente verso un pannello Filament a cui l'utente puo' accedere.
 *
 * @see ListUserPanelLinksAction
 */
final class PanelLinkData extends Data
{
    public function __construct(
        public string $id,
        public string $label,
        public string $url,
    ) {
    }
}

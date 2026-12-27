<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Spatie\LaravelData\Data;

/**
 * Un pannello di modulo che l'utente può aprire dal pannello principale: è una scheda dell'hub
 * e una voce del menu laterale.
 */
class ModulePanelData extends Data
{
    public function __construct(
        public readonly string $module,
        public readonly string $panelId,
        public readonly string $name,
        public readonly string $description,
        public readonly string $icon,
        public readonly string $url,
        public readonly int $sort,
    ) {
    }
}

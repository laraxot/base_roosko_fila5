<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Resources\Pages\Concerns\HasRelationManagers;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page as FilamentResourcePage;
use Modules\Xot\Filament\Traits\HasConventionalView;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;

/**
 * Base delle pagine custom di una Resource: view per convenzione ({@see HasConventionalView}), mai `$view`.
 *
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
 */
abstract class XotBaseResourcePage extends FilamentResourcePage
{
    use HasConventionalView;
    use HasRelationManagers;
    use InteractsWithRecord;
    use NavigationLabelTrait;

    protected static string $resource;
}

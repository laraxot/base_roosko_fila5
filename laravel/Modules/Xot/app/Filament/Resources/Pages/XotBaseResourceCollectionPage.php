<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources\Pages;

use Filament\Resources\Pages\Page as FilamentResourcePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;

/**
 * Pagina personalizzata di una risorsa che lavora sull'insieme dei record (es. una board),
 * senza `{record}` nella rotta.
 *
 * Per le pagine di un singolo record usare {@see XotBaseResourcePage}: quella classe usa
 * `InteractsWithRecord` e, senza `{record}`, va in errore ("$record must not be accessed
 * before initialization").
 */
abstract class XotBaseResourceCollectionPage extends FilamentResourcePage
{
    use NavigationLabelTrait;

    protected static string $resource;
}

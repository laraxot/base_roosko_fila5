<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\Filament\Resources\ReturnToRowProbeResource\Pages;

use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;
use Modules\Xot\Filament\Traits\ReturnsToListRow;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ReturnToRowProbeResource;

/**
 * Pagina "di lavoro su un record" che usa ReturnsToListRow. Il trait serve alle pagine di Ptv: in un progetto senza Ptv
 * questa e' l'unica classe che lo usa, quindi e' anche quella che lo fa analizzare a PHPStan.
 *
 * @see ReturnsToListRow
 */
final class EditReturnToRowProbe extends XotBaseEditRecord
{
    use ReturnsToListRow;

    protected static string $resource = ReturnToRowProbeResource::class;

    public function callMountReturnUrl(): void
    {
        $this->mountReturnUrl();
    }
}

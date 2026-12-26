<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament\Actions;

use Filament\Actions\Action;
use Spatie\QueueableAction\QueueableAction;

/**
 * Bottone Filament per l'export XLS. È visibile, ma l'azione non è implementata: al click lancia
 * `LogicException`.
 */
class ExportButton
{
    use QueueableAction;

    public function execute(): Action
    {
        return Action::make('export')
            ->tooltip('export XLS')
            ->icon('xot-files.xls')
            // ->visible(null != $year)
            ->action(static fn (): never => throw new \LogicException('ExportButton action not implemented'));
    }
}

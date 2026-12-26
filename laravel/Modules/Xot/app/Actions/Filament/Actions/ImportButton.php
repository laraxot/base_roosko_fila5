<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Filament\Actions;

use Filament\Actions\Action;
use Spatie\QueueableAction\QueueableAction;

/**
 * Bottone Filament per l'import XLS. È visibile, ma l'azione non è implementata: al click lancia
 * `LogicException`.
 */
class ImportButton
{
    use QueueableAction;

    public function execute(): Action
    {
        return Action::make('import')
            ->tooltip('import XLS')
            ->icon('heroicon-o-arrow-up-on-square')
            // ->visible(null != $year)
            ->action(static fn (): never => throw new \LogicException('ImportButton action not implemented'));
    }
}

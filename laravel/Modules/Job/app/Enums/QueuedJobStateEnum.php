<?php

declare(strict_types=1);

namespace Modules\Job\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Job\Actions\DescribeQueuedJobAction;
use Modules\Xot\Traits\EnumTrait;

/**
 * Stato di una riga della coda `database`, calcolato da {@see DescribeQueuedJobAction}: non e' una colonna di `jobs`.
 *
 * Etichette, colori e icone stanno in `lang/<lingua>/queued_job_state_enum.php`, letti da EnumTrait.
 */
enum QueuedJobStateEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Running = 'running';
    case Expired = 'expired';
    case Waiting = 'waiting';
    case Delayed = 'delayed';

    /**
     * Opzioni per un filtro Filament.
     *
     * @return array<string, string>
     */
    public static function options(self ...$states): array
    {
        $options = [];
        foreach ($states === [] ? self::cases() : $states as $state) {
            $options[$state->value] = $state->getLabel();
        }

        return $options;
    }
}

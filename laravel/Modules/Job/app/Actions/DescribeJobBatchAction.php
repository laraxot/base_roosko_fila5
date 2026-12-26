<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Modules\Job\Models\JobBatch;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Nome e stato leggibili di un batch (story Job 0030): Filament crea i batch di import/export senza nome,
 * quindi il tipo e il numero si leggono dalle opzioni serializzate; lo stato dai contatori.
 */
class DescribeJobBatchAction
{
    use QueueableAction;

    /**
     * @return array{kind: array{0: string, 1: string}|null, status: 'cancelled'|'finished'|'finished_with_failures'|'running'}
     */
    public function execute(JobBatch $batch): array
    {
        $rawOptions = $batch->getAttributes()['options'] ?? '';
        $options = is_string($rawOptions) ? $rawOptions : '';
        $kind = null;
        if (preg_match('/Filament\\\\Actions\\\\(Imports|Exports)\\\\Models\\\\(?:Import|Export)";s:2:"id";i:(\d+)/', $options, $m) === 1) {
            $kind = [($m[1] ?? '') === 'Imports' ? 'import' : 'export', $m[2] ?? ''];
        }

        $status = match (true) {
            $batch->cancelled() => 'cancelled',
            $batch->finished() && $batch->hasFailures() => 'finished_with_failures',
            $batch->finished() => 'finished',
            default => 'running',
        };

        return ['kind' => $kind, 'status' => $status];
    }
}

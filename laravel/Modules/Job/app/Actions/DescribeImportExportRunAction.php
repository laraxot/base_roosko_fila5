<?php

declare(strict_types=1);

namespace Modules\Job\Actions;

use Carbon\CarbonInterface;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Imports\Importer;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Spatie\QueueableAction\QueueableAction;

/**
 * Riepilogo leggibile di un'importazione o esportazione Filament (righe `imports` / `exports`).
 *
 * Fonti, tutte verificate su Filament v4/v5:
 * - `completed_at` lo valorizza Filament solo a fine lavoro: vuoto = non concluso (in corso o interrotto);
 * - righe scartate = `total_rows - successful_rows`, come `Import::getFailedRowsCount()`;
 * - l'oggetto è il modello dichiarato dall'importer/exporter (`getModel()`), con l'etichetta plurale della
 *   risorsa Filament che lo gestisce in qualunque pannello; altrimenti il nome della classe;
 * - l'utente è il morph `user_type` / `user_id` (`polymorphicUserRelationship()` nel JobServiceProvider).
 */
class DescribeImportExportRunAction
{
    use QueueableAction;

    /** @var array<string, string|null> */
    private static array $subjectCache = [];

    /**
     * @return array{status: 'completed'|'completed_with_failures'|'not_completed', total: int, processed: int, successful: int, failed: int, duration: string|null, subject: string|null, processor: string}
     */
    public function execute(Model $run): array
    {
        $total = $this->int($run->getAttribute('total_rows'));
        $processed = $this->int($run->getAttribute('processed_rows'));
        $successful = $this->int($run->getAttribute('successful_rows'));
        $failed = max(0, $total - $successful);
        $completedAt = $run->getAttribute('completed_at');
        $createdAt = $run->getAttribute('created_at');

        $status = match (true) {
            ! $completedAt instanceof CarbonInterface => 'not_completed',
            $failed > 0 => 'completed_with_failures',
            default => 'completed',
        };

        $duration = $completedAt instanceof CarbonInterface && $createdAt instanceof CarbonInterface
            ? $createdAt->diffForHumans($completedAt, ['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2])
            : null;

        $processorAttribute = $run->getAttribute('importer') ?? $run->getAttribute('exporter');
        $processor = is_string($processorAttribute) ? $processorAttribute : '';

        return [
            'status' => $status,
            'total' => $total,
            'processed' => $processed,
            'successful' => $successful,
            'failed' => $failed,
            'duration' => $duration,
            'subject' => $this->subject($processor),
            'processor' => class_basename($processor),
        ];
    }

    /**
     * Chi ha lanciato l'operazione.
     *
     * @return array{state: 'found'|'missing'|'none', name: string|null, id: string|null}
     */
    public function user(Model $run): array
    {
        $id = $run->getAttribute('user_id');
        if (! is_scalar($id) || (string) $id === '') {
            return ['state' => 'none', 'name' => null, 'id' => null];
        }
        $id = (string) $id;
        $type = $run->getAttribute('user_type');
        $class = is_string($type) ? (Relation::getMorphedModel($type) ?? $type) : null;
        if ($class === null || ! is_a($class, Model::class, true)) {
            return ['state' => 'missing', 'name' => null, 'id' => $id];
        }

        $user = $class::query()->find($id);
        if (! $user instanceof Model) {
            return ['state' => 'missing', 'name' => null, 'id' => $id];
        }

        $name = collect([
            $user->getAttribute('name'),
            trim($this->string($user->getAttribute('first_name')).' '.$this->string($user->getAttribute('last_name'))),
            $user->getAttribute('email'),
        ])->first(static fn (mixed $value): bool => is_string($value) && trim($value) !== '');

        return ['state' => 'found', 'name' => is_string($name) ? $name : $id, 'id' => $id];
    }

    /**
     * Etichetta plurale della risorsa Filament del modello importato/esportato (es. «Clienti»).
     */
    public function subject(string $processor): ?string
    {
        if (array_key_exists($processor, self::$subjectCache)) {
            return self::$subjectCache[$processor];
        }

        if (! is_a($processor, Importer::class, true) && ! is_a($processor, Exporter::class, true)) {
            return self::$subjectCache[$processor] = null;
        }

        $model = $processor::getModel();
        $label = class_basename($model);
        foreach (Filament::getPanels() as $panel) {
            $resource = $panel->getModelResource($model);
            if ($resource !== null && is_a($resource, Resource::class, true)) {
                $label = $resource::getPluralModelLabel();

                break;
            }
        }

        return self::$subjectCache[$processor] = $label;
    }

    private function int(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    private function string(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }
}

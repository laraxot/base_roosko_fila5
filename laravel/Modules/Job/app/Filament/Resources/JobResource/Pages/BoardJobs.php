<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\JobResource\Pages;

use Illuminate\Support\Collection;
use Modules\Job\Filament\Resources\JobResource;
use Modules\Job\Models\FailedJob;
use Modules\Job\Models\Job;
use Modules\Xot\Filament\Resources\Pages\XotBaseResourceCollectionPage;

/**
 * Board dei job in coda: tre colonne (in attesa, programmati, in esecuzione) e il numero dei falliti.
 *
 * Solo lettura: per riprovare o cancellare un job si usa l'elenco.
 */
class BoardJobs extends XotBaseResourceCollectionPage
{
    public const int LIMIT_PER_COLUMN = 50;

    protected static string $resource = JobResource::class;

    /** @var view-string */
    protected string $view = 'job::filament.resources.job-resource.pages.board-jobs';

    /**
     * @return array<string, array{label: string, color: string, total: int, jobs: Collection<int, Job>}>
     */
    public function getColumns(): array
    {
        $now = now()->getTimestamp();

        $definitions = [
            'waiting' => [
                'color' => 'gray',
                'query' => static fn () => Job::query()->whereNull('reserved_at')->where('available_at', '<=', $now),
            ],
            'delayed' => [
                'color' => 'info',
                'query' => static fn () => Job::query()->whereNull('reserved_at')->where('available_at', '>', $now),
            ],
            'running' => [
                'color' => 'warning',
                'query' => static fn () => Job::query()->whereNotNull('reserved_at'),
            ],
        ];

        $columns = [];
        foreach ($definitions as $key => $definition) {
            $query = $definition['query'];
            $columns[$key] = [
                'label' => trans_string('job::job.board.columns.'.$key),
                'color' => $definition['color'],
                'total' => $query()->count(),
                'jobs' => $query()->orderBy('available_at')->limit(self::LIMIT_PER_COLUMN)->get(),
            ];
        }

        return $columns;
    }

    public function getFailedCount(): int
    {
        return FailedJob::query()->count();
    }
}

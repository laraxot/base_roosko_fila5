{{--
    Board dei job. Solo componenti Filament e stili in linea: le classi Tailwind scritte nelle viste
    dei moduli non entrano nel CSS compilato del pannello.
--}}
<x-filament-panels::page>
    @php($columns = $this->getColumns())
    @php($failed = $this->getFailedCount())

    <p style="margin: 0; color: var(--gray-600);">
        {{ __('job::job.board.intro', ['limit' => \Modules\Job\Filament\Resources\JobResource\Pages\BoardJobs::LIMIT_PER_COLUMN]) }}
        @if ($failed > 0)
            <x-filament::link color="danger" :href="\Modules\Job\Filament\Resources\FailedJobResource::getUrl('index')">
                {{ trans_choice('job::job.board.failed', $failed, ['count' => $failed]) }}
            </x-filament::link>
        @endif
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); gap: 1rem; align-items: start;">
        @foreach ($columns as $key => $column)
            <x-filament::section compact>
                <x-slot name="heading">
                    <span style="display: inline-flex; align-items: center; gap: .5rem;">
                        {{ $column['label'] }}
                        <x-filament::badge :color="$column['color']">{{ $column['total'] }}</x-filament::badge>
                    </span>
                </x-slot>

                <div style="display: flex; flex-direction: column; gap: .5rem;">
                    @forelse ($column['jobs'] as $job)
                        <x-filament::section compact secondary>
                            <x-slot name="heading">
                                <span style="word-break: break-all;">{{ class_basename((string) ($job->display_name ?? '#'.$job->id)) }}</span>
                            </x-slot>
                            <dl style="display: grid; grid-template-columns: auto 1fr; gap: .125rem .75rem; margin: 0; font-size: .8125rem; color: var(--gray-500);">
                                <dt>{{ __('job::job.board.queue') }}</dt>
                                <dd style="margin: 0;">{{ $job->queue }}</dd>
                                <dt>{{ __('job::job.board.attempts') }}</dt>
                                <dd style="margin: 0;">{{ $job->attempts }}</dd>
                                <dt>{{ __('job::job.board.available_at') }}</dt>
                                <dd style="margin: 0;">{{ \Illuminate\Support\Carbon::createFromTimestamp((int) $job->available_at)->timezone((string) config('app.timezone'))->format('d/m/Y H:i') }}</dd>
                            </dl>
                        </x-filament::section>
                    @empty
                        <p style="margin: 0; font-size: .875rem; color: var(--gray-500);">{{ __('job::job.board.empty') }}</p>
                    @endforelse
                </div>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>

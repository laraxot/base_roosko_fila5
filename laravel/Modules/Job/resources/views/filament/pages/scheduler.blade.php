@php
    $th = 'padding:.5rem .75rem; font-weight:500; color:#6b7280; border-bottom:1px solid rgba(127,127,127,.25); text-align:left;';
    $td = 'padding:.5rem .75rem; vertical-align:top; border-bottom:1px solid rgba(127,127,127,.12);';
@endphp
<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">{{ trans('job::scheduler.heartbeat.heading') }}</x-slot>
        <div style="display:flex; flex-direction:column; gap:.5rem; font-size:.875rem;">
            <div>
                <x-filament::badge :color="$status->alive ? 'success' : 'danger'">
                    {{ trans($status->alive ? 'job::scheduler.heartbeat.alive' : 'job::scheduler.heartbeat.dead') }}
                </x-filament::badge>
                @if ($status->lastBeat !== null)
                    {{ trans('job::scheduler.heartbeat.last', ['at' => $status->lastBeat->format('d/m/Y H:i:s').' UTC']) }}
                @else
                    {{ trans('job::scheduler.heartbeat.never') }}
                @endif
            </div>
            @unless ($status->alive)
                <p>{{ trans('job::scheduler.heartbeat.fix') }}</p>
                <pre style="padding:.5rem; background:rgba(127,127,127,.08); border-radius:.375rem; white-space:pre-wrap;">* * * * * cd {{ dirname($artisan) }} && php artisan schedule:run >> /dev/null 2>&1</pre>
            @endunless
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">{{ trans('job::scheduler.queue.heading') }}</x-slot>
        <div style="display:flex; flex-direction:column; gap:.5rem; font-size:.875rem;">
            <p>
                {{ trans('job::scheduler.queue.connection', ['connection' => $status->queueConnection]) }}
                @if ($status->needsWorker())
                    {{ trans('job::scheduler.queue.worker') }}
                @else
                    {{ trans('job::scheduler.queue.sync') }}
                @endif
            </p>
            @if ($status->needsWorker())
                <pre style="padding:.5rem; background:rgba(127,127,127,.08); border-radius:.375rem; white-space:pre-wrap;">cd {{ dirname($artisan) }} && php artisan queue:work --tries=3</pre>
            @endif
            <p>
                @if ($status->pendingJobs !== null)
                    <a href="{{ $jobsUrl }}" style="text-decoration:underline;">{{ trans('job::scheduler.queue.pending', ['count' => $status->pendingJobs]) }}</a> ·
                @endif
                @if ($status->failedJobs !== null)
                    <a href="{{ $failedUrl }}" style="text-decoration:underline;">{{ trans('job::scheduler.queue.failed', ['count' => $status->failedJobs]) }}</a>
                @endif
            </p>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">{{ trans('job::scheduler.events.heading', ['count' => count($status->events)]) }}</x-slot>
        <x-slot name="description">{{ trans('job::scheduler.events.description') }}</x-slot>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:.875rem;">
                <thead>
                    <tr>
                        <th style="{{ $th }}">{{ trans('job::scheduler.events.command') }}</th>
                        <th style="{{ $th }}">{{ trans('job::scheduler.events.expression') }}</th>
                        <th style="{{ $th }}">{{ trans('job::scheduler.events.next') }}</th>
                        <th style="{{ $th }}">{{ trans('job::scheduler.events.options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($status->events as $event)
                        <tr>
                            <td style="{{ $td }} font-family:ui-monospace, monospace; word-break:break-all;">{{ $event['name'] }}</td>
                            <td style="{{ $td }} font-family:ui-monospace, monospace; white-space:nowrap;">{{ $event['expression'] }}</td>
                            <td style="{{ $td }} white-space:nowrap;">{{ $event['next'] === null ? '-' : \Illuminate\Support\Carbon::parse($event['next'])->format('d/m H:i') }} <span style="opacity:.6;">{{ $event['timezone'] }}</span></td>
                            <td style="{{ $td }}">
                                @unless ($event['overlapping'])
                                    <x-filament::badge color="gray">{{ trans('job::scheduler.events.without_overlapping') }}</x-filament::badge>
                                @endunless
                                @if ($event['one_server'])
                                    <x-filament::badge color="gray">{{ trans('job::scheduler.events.one_server') }}</x-filament::badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>

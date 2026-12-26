<?php

declare(strict_types=1);
?>
<x-filament::page>
    {{-- Comandi verificati sul server (story Job 0031): descrizione in italiano, comando nel badge, conferma per chi cancella. --}}
    <x-filament::section>
        <x-slot name="heading">{{ __('job::job_status.commands_heading') }}</x-slot>
        <div class="flex flex-wrap gap-2">
            @foreach ($acts as $act)
                <x-filament::button
                    wire:click="artisan('{{ $act->name }}')"
                    :wire:confirm="$act->danger ? __('job::job_status.confirm') : null"
                    :color="$act->danger ? 'danger' : 'gray'"
                    size="sm"
                    wire:loading.attr="disabled"
                    wire:target="artisan('{{ $act->name }}')"
                >
                    {{ $act->label }}
                    <x-slot name="badge">{{ $act->name }}</x-slot>
                </x-filament::button>
            @endforeach
        </div>
    </x-filament::section>
    @if ($out !== '')
        <x-filament::section>
            <x-slot name="heading">{{ __('job::job_status.output') }}</x-slot>
            <pre class="overflow-auto whitespace-pre-wrap text-xs">{{ $out }}</pre>
        </x-filament::section>
    @endif
</x-filament::page>

{{-- Pagina con un solo form (statePath `data`) e i pulsanti di getFormActions(), se ce ne sono. --}}
<x-filament-panels::page>
    <form @if (method_exists($this, 'save')) wire:submit="save" @else wire:submit.prevent @endif>
        {{ $this->form }}

        @if ($this->getFormActions() !== [])
            <x-filament::actions class="mt-6" :actions="$this->getFormActions()" />
        @endif
    </form>
</x-filament-panels::page>

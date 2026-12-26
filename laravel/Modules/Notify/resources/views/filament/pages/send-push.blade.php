{{-- Prova di invio di una notifica push Firebase (pagina di sviluppo, solo APP_ENV=local). --}}
<x-filament-panels::page>
    <form wire:submit="sendPushNotification">
        {{ $this->pushForm }}

        <div class="mt-6 flex items-center gap-3">
            <x-filament::actions :actions="$this->getPushFormActions()" />
            <x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="sendPushNotification" />
        </div>
    </form>
</x-filament-panels::page>

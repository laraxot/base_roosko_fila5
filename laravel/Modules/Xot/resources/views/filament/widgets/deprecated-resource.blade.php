{{-- Avviso "deprecato, utilizzare …": Modules/Xot/app/Filament/Widgets/DeprecatedResourceWidget.php --}}
<x-filament-widgets::widget>
    <x-filament::section icon="heroicon-o-exclamation-triangle" icon-color="warning">
        <x-slot name="heading">
            {{ __('xot::deprecated_resource_widget.heading', ['replacement' => $this->getReplacementLabel()]) }}
        </x-slot>

        <x-slot name="description">
            {{ __('xot::deprecated_resource_widget.description') }}
        </x-slot>

        @if ($url = $this->getReplacementUrl())
            <x-filament::button tag="a" :href="$url" icon="heroicon-o-arrow-right" icon-position="after">
                {{ __('xot::deprecated_resource_widget.go_to', ['replacement' => $this->getReplacementLabel()]) }}
            </x-filament::button>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>

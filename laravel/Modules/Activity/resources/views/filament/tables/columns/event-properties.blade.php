{{-- Proprietà dell'evento: i valori possono essere array/oggetti (prima: htmlspecialchars su array → 500) --}}
@php($state = $getState())
@foreach(is_iterable($state) ? $state : [] as $variable => $value)
    <p class="text-xs">
        {{ $variable }}={{ is_scalar($value) || $value === null ? \Illuminate\Support\Str::limit((string) $value, 80) : \Illuminate\Support\Str::limit((string) json_encode($value, JSON_UNESCAPED_UNICODE), 80) }}@if(! $loop->last),@endif
    </p>
@endforeach

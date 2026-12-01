{{-- 
    Date Time Picker
    Input for date/time selection (works with Flatpickr)
--}}
@props([
    'type' => 'datetime',   // date, time, datetime
    'size' => 'md',
    'placeholder' => null,
    'error' => false,
])

@php
    $defaultPlaceholder = match($type) {
        'date' => 'Select date',
        'time' => 'Select time',
        default => 'Select date & time',
    };
    
    $flatpickrMode = match($type) {
        'date' => 'date',
        'time' => 'time',
        default => 'datetime',
    };
@endphp

<div 
    x-data="{ 
        async init() {
            const fp = await window.loadFlatpickr();
            fp(this.$refs.input, {
                enableTime: {{ $type !== 'date' ? 'true' : 'false' }},
                noCalendar: {{ $type === 'time' ? 'true' : 'false' }},
                dateFormat: '{{ $type === 'time' ? 'H:i' : ($type === 'date' ? 'Y-m-d' : 'Y-m-d H:i') }}',
                time_24hr: false,
            });
        }
    }"
    class="relative"
>
    <x-ui.input 
        type="text"
        x-ref="input"
        :placeholder="$placeholder ?? $defaultPlaceholder"
        :size="$size"
        :error="$error"
        {{ $attributes }}
    >
        <x-slot:icon>
            @if($type === 'time')
                <x-heroicon-o-clock class="w-5 h-5" />
            @else
                <x-heroicon-o-calendar class="w-5 h-5" />
            @endif
        </x-slot:icon>
    </x-ui.input>
</div>

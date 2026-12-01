@props([
    'size' => 'md',       // sm, md, lg
    'error' => false,
    'disabled' => false,
    'placeholder' => 'Select time',
    'format' => 'H:i',
    'time24hr' => false,
    'minuteIncrement' => 5,
])

@php
    $classes = 'input input-' . $size;
    if ($error) $classes .= ' input-error';
    
    $config = [
        'enableTime' => true,
        'noCalendar' => true,
        'dateFormat' => $format,
        'time_24hr' => $time24hr,
        'minuteIncrement' => $minuteIncrement,
        'allowInput' => true,
    ];
@endphp

<div 
    x-data="{ 
        value: @entangle($attributes->wire('model')),
        picker: null,
        async init() {
            // Dynamically load flatpickr
            const fp = await window.loadFlatpickr();
            this.picker = fp(this.$refs.input, {
                ...{{ json_encode($config) }},
                defaultDate: this.value,
                onChange: (selectedDates, dateStr) => {
                    this.value = dateStr;
                }
            });
            
            this.$watch('value', (newVal) => {
                if (this.picker && newVal !== this.picker.input.value) {
                    this.picker.setDate(newVal, false);
                }
            });
        },
        destroy() {
            if (this.picker) this.picker.destroy();
        }
    }"
    x-on:destroy="destroy()"
    wire:ignore
    class="relative"
>
    <input 
        x-ref="input"
        type="text"
        placeholder="{{ $placeholder }}"
        {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => $classes]) }}
        @disabled($disabled)
    >
    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
        <x-heroicon-o-clock class="w-5 h-5 text-primary-400" />
    </div>
</div>

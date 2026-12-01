@props([
    'size' => 'md',
    'error' => false,
    'disabled' => false,
    'placeholder' => 'Select date range',
    'format' => 'Y-m-d',
    'minDate' => null,
    'maxDate' => null,
    'separator' => ' to ',
    'fromModel' => null,
    'toModel' => null,
])

@php
    $classes = 'input input-' . $size . ' w-full';
    if ($error) $classes .= ' input-error';
    
    $config = [
        'mode' => 'range',
        'dateFormat' => $format,
        'allowInput' => true,
        'locale' => ['rangeSeparator' => $separator],
    ];
    
    if ($minDate) $config['minDate'] = $minDate;
    if ($maxDate) $config['maxDate'] = $maxDate;
@endphp

<div 
    x-data="{
        fromValue: @entangle($fromModel).live,
        toValue: @entangle($toModel).live,
        picker: null,
        config: {{ Js::from($config) }},
        async init() {
            // Dynamically load flatpickr
            const fp = await window.loadFlatpickr();
            
            const defaultDates = [];
            if (this.fromValue) defaultDates.push(this.fromValue);
            if (this.toValue) defaultDates.push(this.toValue);
            
            this.picker = fp(this.$refs.input, {
                ...this.config,
                defaultDate: defaultDates.length ? defaultDates : null,
                onChange: (selectedDates, dateStr) => {
                    if (selectedDates.length === 2) {
                        this.fromValue = this.formatDate(selectedDates[0]);
                        this.toValue = this.formatDate(selectedDates[1]);
                    } else if (selectedDates.length === 1) {
                        this.fromValue = this.formatDate(selectedDates[0]);
                        this.toValue = '';
                    } else {
                        this.fromValue = '';
                        this.toValue = '';
                    }
                }
            });
            
            this.$watch('fromValue', () => this.syncPicker());
            this.$watch('toValue', () => this.syncPicker());
        },
        formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return year + '-' + month + '-' + day;
        },
        syncPicker() {
            if (!this.picker) return;
            const dates = [];
            if (this.fromValue) dates.push(this.fromValue);
            if (this.toValue) dates.push(this.toValue);
            
            const currentDates = this.picker.selectedDates.map(d => this.formatDate(d));
            const newDates = dates.join(',');
            const currentStr = currentDates.join(',');
            
            if (newDates !== currentStr) {
                this.picker.setDate(dates.length ? dates : null, false);
            }
        },
        clear() {
            this.fromValue = '';
            this.toValue = '';
            if (this.picker) this.picker.clear();
        }
    }"
    wire:ignore.self
    class="relative"
>
    <input 
        x-ref="input"
        type="text"
        placeholder="{{ $placeholder }}"
        class="{{ $classes }}"
        @disabled($disabled)
        readonly
    >
    <div class="absolute inset-y-0 right-0 flex items-center gap-1 pr-2">
        <button 
            x-show="fromValue || toValue"
            x-on:click.prevent="clear()"
            type="button"
            class="p-1 text-primary-400 hover:text-primary-600 transition-colors"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-primary-400 pointer-events-none">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
        </svg>
    </div>
</div>

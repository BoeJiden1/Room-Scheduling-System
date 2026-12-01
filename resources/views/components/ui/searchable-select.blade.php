@props([
    'size' => 'md',
    'error' => false,
    'disabled' => false,
    'placeholder' => 'Select an option',
    'searchPlaceholder' => 'Search...',
    'options' => [],
    'value' => null,
    'emptyMessage' => 'No results found',
])

@php
    $sizes = [
        'sm' => 'py-1.5 px-3 text-sm',
        'md' => 'py-2 px-3.5 text-sm',
        'lg' => 'py-2.5 px-4 text-base',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $uniqueId = 'searchable-select-' . uniqid();
@endphp

<div 
    x-data="{
        open: false,
        search: '',
        value: @entangle($attributes->wire('model')),
        options: {{ json_encode($options) }},
        triggerEl: null,
        dropdownPosition: { top: 0, left: 0, width: 0 },
        scrollHandler: null,
        get filteredOptions() {
            if (!this.search) return this.options;
            const searchLower = this.search.toLowerCase();
            return this.options.filter(opt => 
                opt.label.toLowerCase().includes(searchLower) ||
                (opt.description && opt.description.toLowerCase().includes(searchLower))
            );
        },
        get selectedOption() {
            return this.options.find(opt => opt.value == this.value) || null;
        },
        selectOption(option) {
            this.value = option.value;
            this.close();
        },
        clear() {
            // Auto-select default/empty option if it exists
            const hasDefault = this.options.some(opt => opt.value === '');
            this.value = hasDefault ? '' : null;
            this.search = '';
        },
        close() {
            this.open = false;
            this.search = '';
            this.removeScrollListener();
        },
        updatePosition() {
            if (this.triggerEl) {
                const rect = this.triggerEl.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;
                const dropdownHeight = 300;
                
                // Position above if not enough space below
                const showAbove = spaceBelow < dropdownHeight && spaceAbove > spaceBelow;
                
                this.dropdownPosition = {
                    top: showAbove ? rect.top - 4 : rect.bottom + 4,
                    left: rect.left,
                    width: rect.width,
                    showAbove: showAbove
                };
            }
        },
        addScrollListener() {
            this.scrollHandler = (e) => {
                if (this.$refs.dropdown && this.$refs.dropdown.contains(e.target)) {
                    return;
                }
                this.close();
            };
            // Listen on capture phase to catch all scroll events
            document.addEventListener('scroll', this.scrollHandler, true);
        },
        removeScrollListener() {
            if (this.scrollHandler) {
                document.removeEventListener('scroll', this.scrollHandler, true);
                this.scrollHandler = null;
            }
        },
        toggle() {
            if (!this.open) {
                this.updatePosition();
                this.addScrollListener();
                this.open = true;
            } else {
                this.close();
            }
        }
    }"
    x-init="triggerEl = $refs.trigger"
    x-on:keydown.escape.window="close()"
    x-on:resize.window="if(open) updatePosition()"
    {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'relative']) }}
>
    <!-- Trigger Button -->
    <button
        type="button"
        x-ref="trigger"
        x-on:click="toggle()"
        @disabled($disabled)
        class="w-full flex items-center justify-between gap-2 border rounded-lg bg-white text-left transition-all {{ $sizeClass }} {{ $error ? 'border-red-500 focus:ring-red-500/20' : 'border-primary-300 focus:border-primary-500 focus:ring-primary-500/20' }} focus:outline-none focus:ring-2 {{ $disabled ? 'opacity-50 cursor-not-allowed bg-primary-100' : 'cursor-pointer hover:border-primary-400' }}"
    >
        <div class="flex-1 min-w-0">
            <span x-show="selectedOption" x-text="selectedOption?.label" class="truncate text-primary-900 block"></span>
            <span x-show="!selectedOption" class="text-primary-400 block">{{ $placeholder }}</span>
        </div>
        
        <div class="flex items-center gap-1 flex-shrink-0">
            <div
                x-show="selectedOption && selectedOption.value !== '' && !{{ $disabled ? 'true' : 'false' }}"
                x-on:click.stop="clear()"
                class="p-0.5 hover:bg-primary-100 rounded-full text-primary-400 hover:text-primary-600 transition-colors"
            >
                <x-heroicon-o-x-mark class="w-4 h-4" />
            </div>
            <x-heroicon-o-chevron-down 
                class="w-4 h-4 text-primary-400 transition-transform"
                x-bind:class="{ 'rotate-180': open }"
            />
        </div>
    </button>

    <!-- Dropdown (teleported to body) -->
    <template x-teleport="body">
        <div
            x-show="open"
            x-on:click.outside="close()"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-ref="dropdown"
            class="fixed z-[9999] bg-white border border-primary-200 rounded-lg shadow-lg overflow-hidden"
            x-bind:style="`
                ${dropdownPosition.showAbove ? 'bottom' : 'top'}: ${dropdownPosition.showAbove ? (window.innerHeight - dropdownPosition.top) : dropdownPosition.top}px; 
                left: ${dropdownPosition.left}px; 
                width: ${dropdownPosition.width}px;
            `"
            style="display: none;"
        >
            <!-- Search Input -->
            <div class="p-2 border-b border-primary-100">
                <div class="relative">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-primary-400" />
                    <input
                        type="text"
                        x-model="search"
                        x-ref="searchInput"
                        x-on:click.stop
                        placeholder="{{ $searchPlaceholder }}"
                        class="w-full pl-9 pr-3 py-2 text-sm border border-primary-200 rounded-md focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500"
                    >
                </div>
            </div>

            <!-- Options List -->
            <ul class="max-h-60 overflow-y-auto py-1">
                <template x-for="option in filteredOptions" :key="option.value">
                    <li
                        x-on:click="selectOption(option)"
                        class="px-3 py-2 cursor-pointer transition-colors hover:bg-primary-50"
                        x-bind:class="{ 'bg-primary-100': option.value == value }"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <p x-text="option.label" class="text-sm font-medium text-primary-900 truncate"></p>
                                <p x-show="option.description" x-text="option.description" class="text-xs text-primary-500 truncate"></p>
                            </div>
                            <x-heroicon-o-check 
                                x-show="option.value == value"
                                class="w-4 h-4 text-primary-600 flex-shrink-0"
                            />
                        </div>
                    </li>
                </template>
                
                <!-- Empty State -->
                <li x-show="filteredOptions.length === 0" class="px-3 py-4 text-center text-sm text-primary-500">
                    {{ $emptyMessage }}
                </li>
            </ul>
        </div>
    </template>
</div>

{{--
    Modal Component
    
    Usage:
    <x-ui.modal wire:model="showModal" title="Modal Title" size="md">
        <p>Modal content here</p>
        
        <x-slot:footer>
            <button wire:click="$set('showModal', false)" class="btn btn-outline btn-md">Cancel</button>
            <button wire:click="save" class="btn btn-primary btn-md">Save</button>
        </x-slot:footer>
    </x-ui.modal>
    
    Or inline usage (for existing modals):
    <x-ui.modal :show="$showModal" @close="$set('showModal', false)">
        ...
    </x-ui.modal>
--}}
@props([
    'show' => false,
    'title' => null,
    'size' => 'md',         // sm, md, lg, xl, full
    'closeable' => true,
    'closeOnEscape' => true,
    'closeOnClickOutside' => true,
])

@php
    $maxWidth = match($size) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-3xl',
        'xl' => 'max-w-5xl',
        'full' => 'max-w-full mx-4',
        default => 'max-w-lg',
    };
@endphp

<div
    x-data="{ 
        show: @js($show),
        init() {
            this.$watch('show', (value) => {
                if (value) {
                    document.body.classList.add('modal-open');
                    // Calculate scrollbar width to prevent layout shift
                    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                    document.body.style.setProperty('--scrollbar-width', scrollbarWidth + 'px');
                } else {
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('--scrollbar-width');
                }
            });
            // Initial state
            if (this.show) {
                document.body.classList.add('modal-open');
            }
        },
        close() {
            if (@js($closeable)) {
                this.show = false;
                this.$dispatch('close');
            }
        }
    }"
    x-show="show"
    x-on:keydown.escape.window="@if($closeOnEscape) close() @endif"
    x-on:open-modal.window="show = true"
    x-on:close-modal.window="show = false"
    {{ $attributes->whereStartsWith('wire:model')->first() ? $attributes->wire('model') : '' }}
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
    aria-labelledby="modal-title"
    role="dialog"
    aria-modal="true"
>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <!-- Backdrop -->
        <div 
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @if($closeOnClickOutside) @click="close()" @endif
            class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        ></div>

        <!-- Modal Content -->
        <div 
            x-show="show"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white rounded-xl shadow-xl {{ $maxWidth }} w-full mx-auto z-10 max-h-[90vh] overflow-hidden flex flex-col"
            @click.stop
        >
            @if($title || $closeable)
            <div class="modal-header flex-shrink-0">
                @if($title)
                    <h3 class="modal-title" id="modal-title">{{ $title }}</h3>
                @else
                    <div></div>
                @endif
                
                @if($closeable)
                    <button @click="close()" class="text-primary-400 hover:text-primary-600 transition-colors p-1 -m-1 rounded-lg hover:bg-primary-100">
                        <x-heroicon-o-x-mark class="w-5 h-5" />
                    </button>
                @endif
            </div>
            @endif

            <div class="modal-body overflow-y-auto flex-1">
                {{ $slot }}
            </div>

            @if(isset($footer))
            <div class="modal-footer flex-shrink-0">
                {{ $footer }}
            </div>
            @endif
        </div>
    </div>
</div>

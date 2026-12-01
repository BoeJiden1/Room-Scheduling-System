{{--
    Form Modal Component - Livewire friendly inline modal
    
    Usage with form:
    <x-ui.form-modal 
        :show="$showCreateModal" 
        title="Add New Item"
        size="lg"
        formAction="createItem"
    >
        <x-slot:body>
            <!-- Form fields here -->
        </x-slot:body>

        <x-slot:footer>
            <button type="button" wire:click="closeModals" class="btn btn-outline btn-md">Cancel</button>
            <button type="submit" class="btn btn-primary btn-md">Create</button>
        </x-slot:footer>
    </x-ui.form-modal>

    Usage without form:
    <x-ui.form-modal :show="$showModal" title="Title">
        <x-slot:body>
            Content here
        </x-slot:body>
        <x-slot:footer>
            Buttons here
        </x-slot:footer>
    </x-ui.form-modal>
--}}
@props([
    'show' => false,
    'title' => null,
    'size' => 'md',         // sm, md, lg, xl, 2xl
    'closeAction' => 'closeModals',
    'formAction' => null,   // If provided, wraps content in a form
])

@php
    $maxWidth = match($size) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-3xl',
        '2xl' => 'max-w-5xl',
        default => 'max-w-lg',
    };
@endphp

@if($show)
<div 
    class="fixed inset-0 z-50 overflow-y-auto" 
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true" 
    x-data="{
        init() {
            document.body.classList.add('modal-open');
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.setProperty('--scrollbar-width', scrollbarWidth + 'px');
        },
        destroy() {
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('--scrollbar-width');
        }
    }"
    x-on:keydown.escape.window="$wire.{{ $closeAction }}()"
>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <!-- Backdrop -->
        <div 
            wire:click="{{ $closeAction }}" 
            class="fixed inset-0 bg-black/50 transition-opacity"
        ></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-xl shadow-xl {{ $maxWidth }} w-full mx-auto z-10 max-h-[90vh] flex flex-col">
            <!-- Header -->
            @if($title)
            <div class="modal-header shrink-0">
                <h3 class="modal-title" id="modal-title">{{ $title }}</h3>
                <button 
                    type="button"
                    wire:click="{{ $closeAction }}" 
                    class="text-primary-400 hover:text-primary-600 transition-colors p-1 -m-1 rounded-lg hover:bg-primary-100"
                >
                    <x-heroicon-o-x-mark class="w-5 h-5" />
                </button>
            </div>
            @endif

            @if($formAction)
            <form wire:submit="{{ $formAction }}" class="flex flex-col overflow-hidden flex-1">
            @endif

                @if(isset($body) || isset($footer))
                    @if(isset($body))
                    <div class="modal-body overflow-y-auto flex-1">
                        {{ $body }}
                    </div>
                    @endif

                    @if(isset($footer))
                    <div class="modal-footer shrink-0">
                        {{ $footer }}
                    </div>
                    @endif
                @else
                    {{ $slot }}
                @endif

            @if($formAction)
            </form>
            @endif
        </div>
    </div>
</div>
@endif

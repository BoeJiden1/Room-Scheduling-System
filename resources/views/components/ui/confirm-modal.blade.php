{{--
    Confirmation Modal Component - Livewire friendly centered confirmation modal
    
    Usage:
    <x-ui.confirm-modal 
        :show="$showDeleteModal" 
        title="Delete Item"
        :name="$itemName"
        message="The item will be moved to trash and can be restored later."
        confirmText="Move to Trash"
        confirmAction="deleteItem"
        closeAction="closeModals"
        variant="warning"
    />
    
    Variants: warning (amber), danger (red), success (green), info (blue)
--}}
@props([
    'show' => false,
    'title' => 'Confirm Action',
    'name' => null,
    'message' => 'Are you sure you want to proceed?',
    'confirmText' => 'Confirm',
    'confirmAction' => 'confirm',
    'closeAction' => 'closeModals',
    'variant' => 'warning',     // warning, danger, success, info
    'icon' => null,             // Custom icon slot override
])

@php
    $variantStyles = match($variant) {
        'danger' => [
            'bg' => 'bg-red-100',
            'text' => 'text-red-600',
            'btn' => 'btn-danger',
        ],
        'success' => [
            'bg' => 'bg-success-100',
            'text' => 'text-success-600',
            'btn' => 'btn-success',
        ],
        'info' => [
            'bg' => 'bg-blue-100',
            'text' => 'text-blue-600',
            'btn' => 'btn-primary',
        ],
        default => [ // warning
            'bg' => 'bg-amber-100',
            'text' => 'text-amber-600',
            'btn' => 'btn-warning',
        ],
    };
@endphp

@if($show)
<div 
    class="fixed inset-0 z-50 overflow-y-auto" 
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true" 
    x-data 
    x-on:keydown.escape.window="$wire.{{ $closeAction }}()"
>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <!-- Backdrop -->
        <div 
            wire:click="{{ $closeAction }}" 
            class="fixed inset-0 bg-black/50 transition-opacity"
        ></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full mx-auto z-10">
            <div class="p-6 text-center">
                <!-- Icon -->
                <div class="w-16 h-16 {{ $variantStyles['bg'] }} rounded-full flex items-center justify-center mx-auto mb-4">
                    @if(isset($iconSlot))
                        {{ $iconSlot }}
                    @else
                        @if($variant === 'danger' || $variant === 'warning')
                            <x-heroicon-o-trash class="w-8 h-8 {{ $variantStyles['text'] }}" />
                        @elseif($variant === 'success')
                            <x-heroicon-o-check-circle class="w-8 h-8 {{ $variantStyles['text'] }}" />
                        @else
                            <x-heroicon-o-information-circle class="w-8 h-8 {{ $variantStyles['text'] }}" />
                        @endif
                    @endif
                </div>

                <!-- Title -->
                <h3 class="text-lg font-semibold text-primary-900 mb-2">{{ $title }}</h3>

                <!-- Message -->
                <p class="text-primary-600 mb-6">
                    @if($name)
                        Are you sure you want to delete <span class="font-medium">{{ $name }}</span>?
                        @if($message)
                            {{ $message }}
                        @endif
                    @else
                        {{ $message }}
                    @endif
                </p>

                <!-- Actions -->
                <div class="flex gap-3 justify-center">
                    <button wire:click="{{ $closeAction }}" class="btn btn-outline btn-md">Cancel</button>
                    <button wire:click="{{ $confirmAction }}" class="btn {{ $variantStyles['btn'] }} btn-md" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="{{ $confirmAction }}">{{ $confirmText }}</span>
                        <span wire:loading wire:target="{{ $confirmAction }}">
                            <span class="spinner spinner-sm"></span>
                            Processing...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

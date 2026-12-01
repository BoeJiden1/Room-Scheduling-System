{{-- 
    Trashed Toggle Button (Mobile)
    Full button with text for mobile views
    
    Usage:
    <x-ui.trashed-toggle-mobile :showTrashed="$showTrashed" />
--}}
@props([
    'showTrashed' => false,
])

<button
    type="button"
    wire:click="$toggle('showTrashed')"
    @class([
        'flex-1 btn btn-sm',
        'btn-danger' => $showTrashed,
        'btn-outline' => !$showTrashed,
    ])
>
    <x-heroicon-o-trash class="w-4 h-4" />
    {{ $showTrashed ? 'Hide Trashed' : 'Show Trashed' }}
</button>

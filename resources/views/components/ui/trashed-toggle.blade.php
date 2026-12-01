@props([
    'showTrashed' => false,
])

<x-ui.tooltip :text="$showTrashed ? 'Hide trashed items' : 'Show trashed items'" position="bottom">
    <button
        type="button"
        wire:click="$toggle('showTrashed')"
        @class([
            'p-2 rounded-lg transition-all duration-200',
            'bg-[var(--color-danger-light)] text-[var(--color-danger)] hover:bg-[var(--color-danger)]/20' => $showTrashed,
            'text-primary-400 hover:text-primary-600 hover:bg-primary-100' => !$showTrashed,
        ])
    >
        <x-heroicon-o-trash class="w-5 h-5" />
    </button>
</x-ui.tooltip>

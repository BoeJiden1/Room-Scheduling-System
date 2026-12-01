{{-- 
    Action Buttons Group
    Common action buttons for list items (view, edit, delete)
--}}
@props([
    'viewUrl' => null,
    'editUrl' => null,
    'deleteAction' => null,     // Livewire action or Alpine event
    'confirmDelete' => true,
    'size' => 'sm',
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-1']) }}>
    @if($viewUrl)
        <x-ui.tooltip text="View">
            <x-ui.button variant="ghost" :size="$size" :href="$viewUrl" icon>
                <x-heroicon-o-eye class="w-4 h-4" />
            </x-ui.button>
        </x-ui.tooltip>
    @endif
    
    @if($editUrl)
        <x-ui.tooltip text="Edit">
            <x-ui.button variant="ghost" :size="$size" :href="$editUrl" icon>
                <x-heroicon-o-pencil-square class="w-4 h-4" />
            </x-ui.button>
        </x-ui.tooltip>
    @endif
    
    @if($deleteAction)
        <x-ui.tooltip text="Delete">
            <x-ui.button 
                variant="ghost" 
                :size="$size" 
                icon
                class="text-red-500 hover:text-red-700 hover:bg-red-50"
                @if($confirmDelete)
                    @click="$dispatch('open-confirm', { 
                        name: 'delete-confirm', 
                        onConfirm: () => {{ $deleteAction }}
                    })"
                @else
                    @click="{{ $deleteAction }}"
                @endif
            >
                <x-heroicon-o-trash class="w-4 h-4" />
            </x-ui.button>
        </x-ui.tooltip>
    @endif
    
    {{ $slot }}
</div>

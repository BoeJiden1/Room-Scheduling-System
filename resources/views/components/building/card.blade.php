{{-- 
    Building Card
    Displays building information based on buildings table schema:
    - id, name, code, description, floors
--}}
@props([
    'building',             // Building model
    'showRoomCount' => true,
    'actions' => true,
])

<x-ui.card {{ $attributes }}>
    <x-ui.card-body>
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-semibold text-primary-900">
                        {{ $building->name }}
                    </h3>
                    <x-ui.badge variant="secondary" size="sm">
                        {{ $building->code }}
                    </x-ui.badge>
                </div>
                
                @if($building->floors)
                    <p class="text-sm text-primary-500 mt-1">
                        {{ $building->floors }} {{ Str::plural('floor', $building->floors) }}
                    </p>
                @endif
            </div>
            
            @if($showRoomCount && isset($building->rooms_count))
                <div class="text-right">
                    <span class="text-2xl font-bold text-primary-700">{{ $building->rooms_count }}</span>
                    <p class="text-xs text-primary-500">{{ Str::plural('room', $building->rooms_count) }}</p>
                </div>
            @endif
        </div>
        
        @if($building->description)
            <p class="mt-3 text-sm text-primary-600 line-clamp-2">
                {{ $building->description }}
            </p>
        @endif
    </x-ui.card-body>
    
    @if($actions && $slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>

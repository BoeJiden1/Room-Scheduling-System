{{-- 
    Room Card Component
    Displays room information with optional image
--}}
@props([
    'room',
    'showImage' => true,
    'showAvailability' => false,
    'availability' => null,
    'clickable' => false,
    'lightbox' => true,
    'imageHeight' => 'h-40',
])

<x-ui.card {{ $attributes->merge(['class' => 'room-card overflow-hidden flex flex-col' . ($clickable ? ' cursor-pointer' : '')]) }}>
    {{-- Image or Placeholder --}}
    @if($showImage)
        @if($room->image_url)
            @if($lightbox)
                <x-ui.image-lightbox :src="$room->image_url" :alt="$room->name">
                    <div class="{{ $imageHeight }} overflow-hidden bg-primary-100">
                        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="room-image w-full h-full object-cover">
                    </div>
                </x-ui.image-lightbox>
            @else
                <div class="{{ $imageHeight }} overflow-hidden bg-primary-100">
                    <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="room-image w-full h-full object-cover">
                </div>
            @endif
        @else
            <div class="{{ $imageHeight }} bg-gradient-to-br from-primary-100 to-primary-200 flex items-center justify-center overflow-hidden">
                <x-heroicon-o-home-modern class="room-image w-16 h-16 text-primary-300" />
            </div>
        @endif
    @endif
    
    <x-ui.card-body class="flex-1 flex flex-col">
        {{-- Header --}}
        <div class="flex items-start justify-between mb-2">
            <div class="min-w-0 flex-1 mr-2">
                <h3 class="font-semibold text-primary-900 truncate">{{ $room->name }}</h3>
                <p class="text-sm text-primary-500 truncate">{{ $room->building?->name ?? 'No Building' }}</p>
            </div>
            @if($showAvailability && $availability)
                <x-ui.badge variant="{{ $availability['status'] === 'available' ? 'success' : 'warning' }}" class="flex-shrink-0">
                    {{ $availability['label'] }}
                </x-ui.badge>
            @endif
        </div>

        {{-- Room details --}}
        <div class="flex items-center gap-4 text-sm text-primary-600 mb-3">
            <span class="flex items-center gap-1">
                <x-heroicon-o-user-group class="w-4 h-4" />
                {{ $room->capacity }}
            </span>
            <span class="flex items-center gap-1">
                <x-heroicon-o-tag class="w-4 h-4" />
                {{ \App\Enums\RoomType::labelFrom($room->type) }}
            </span>
            @if($room->floor)
                <span class="flex items-center gap-1">
                    <x-heroicon-o-building-office class="w-4 h-4" />
                    F{{ $room->floor }}
                </span>
            @endif
        </div>

        {{-- Tags - fixed height --}}
        <div class="h-6 overflow-hidden">
            @if($room->resource_tags && count($room->resource_tags) > 0)
                <div class="flex flex-wrap gap-1">
                    @foreach(array_slice($room->resource_tags, 0, 3) as $tag)
                        <x-ui.badge variant="secondary" size="sm">{{ Str::limit($tag, 12) }}</x-ui.badge>
                    @endforeach
                    @if(count($room->resource_tags) > 3)
                        <x-ui.badge variant="secondary" size="sm">+{{ count($room->resource_tags) - 3 }}</x-ui.badge>
                    @endif
                </div>
            @else
                <span class="text-xs text-primary-400">No amenities listed</span>
            @endif
        </div>

        @if($slot->isNotEmpty())
            <div class="mt-4 pt-4 border-t border-primary-100">
                {{ $slot }}
            </div>
        @endif
    </x-ui.card-body>
</x-ui.card>

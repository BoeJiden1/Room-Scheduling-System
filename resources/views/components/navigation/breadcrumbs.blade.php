@props(['items' => []])

@if(count($items) > 0)
<nav aria-label="Breadcrumb" class="flex items-center text-sm">
    <ol class="flex items-center space-x-2">
        {{-- Home link --}}
        <li>
            <a href="/dashboard" class="text-primary-500 hover:text-primary-700 transition-colors">
                <x-heroicon-o-home class="w-4 h-4" />
            </a>
        </li>

        @foreach($items as $item)
            <li class="flex items-center">
                {{-- Separator --}}
                <x-heroicon-o-chevron-right class="w-4 h-4 text-primary-300 mx-1" />
                
                @if(isset($item['href']) && !($loop->last))
                    <a href="{{ $item['href'] }}" class="text-primary-500 hover:text-primary-700 transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-primary-900 font-medium">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif

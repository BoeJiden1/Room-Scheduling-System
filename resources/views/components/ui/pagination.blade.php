@props([
    'paginator' => null,
    'maxPages' => 5, // Maximum number of page buttons to show
    'showFirstLast' => true, // Show first/last page buttons
])

@if ($paginator && $paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        
        // Calculate the range of pages to show
        $half = floor($maxPages / 2);
        $start = max(1, $currentPage - $half);
        $end = min($lastPage, $start + $maxPages - 1);
        
        // Adjust start if we're near the end
        if ($end - $start + 1 < $maxPages) {
            $start = max(1, $end - $maxPages + 1);
        }
        
        $pages = range($start, $end);
    @endphp

    <nav role="navigation" aria-label="Pagination" {{ $attributes->merge(['class' => 'flex items-center gap-1']) }}>
        {{-- First Page Button --}}
        @if($showFirstLast && $currentPage > 2)
            <x-ui.tooltip text="First page" position="top">
                <button
                    wire:click="gotoPage(1)"
                    class="pagination-btn"
                    aria-label="First page"
                >
                    <x-heroicon-o-chevron-double-left class="w-4 h-4" />
                </button>
            </x-ui.tooltip>
        @endif

        {{-- Previous Page Button --}}
        @if ($paginator->onFirstPage())
            <span class="pagination-btn pagination-btn-disabled" aria-disabled="true">
                <x-heroicon-o-chevron-left class="w-4 h-4" />
            </span>
        @else
            <x-ui.tooltip text="Previous page" position="top">
                <button
                    wire:click="previousPage"
                    class="pagination-btn"
                    aria-label="Previous page"
                >
                    <x-heroicon-o-chevron-left class="w-4 h-4" />
                </button>
            </x-ui.tooltip>
        @endif

        {{-- Start Ellipsis --}}
        @if($start > 1)
            <span class="pagination-ellipsis">...</span>
        @endif

        {{-- Page Numbers --}}
        @foreach ($pages as $page)
            @if ($page == $currentPage)
                <span class="pagination-btn pagination-btn-active" aria-current="page">
                    {{ $page }}
                </span>
            @else
                <x-ui.tooltip text="Go to page {{ $page }}" position="top">
                    <button
                        wire:click="gotoPage({{ $page }})"
                        class="pagination-btn"
                        aria-label="Go to page {{ $page }}"
                    >
                        {{ $page }}
                    </button>
                </x-ui.tooltip>
            @endif
        @endforeach

        {{-- End Ellipsis --}}
        @if($end < $lastPage)
            <span class="pagination-ellipsis">...</span>
        @endif

        {{-- Next Page Button --}}
        @if ($paginator->hasMorePages())
            <x-ui.tooltip text="Next page" position="top">
                <button
                    wire:click="nextPage"
                    class="pagination-btn"
                    aria-label="Next page"
                >
                    <x-heroicon-o-chevron-right class="w-4 h-4" />
                </button>
            </x-ui.tooltip>
        @else
            <span class="pagination-btn pagination-btn-disabled" aria-disabled="true">
                <x-heroicon-o-chevron-right class="w-4 h-4" />
            </span>
        @endif

        {{-- Last Page Button --}}
        @if($showFirstLast && $currentPage < $lastPage - 1)
            <x-ui.tooltip text="Last page ({{ $lastPage }})" position="top">
                <button
                    wire:click="gotoPage({{ $lastPage }})"
                    class="pagination-btn"
                    aria-label="Last page"
                >
                    <x-heroicon-o-chevron-double-right class="w-4 h-4" />
                </button>
            </x-ui.tooltip>
        @endif
    </nav>
@endif

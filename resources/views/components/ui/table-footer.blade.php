@props([
    'paginator' => null,
    'perPageOptions' => [10, 25, 50, 100],
    'perPage' => 10,
    'wireModel' => 'perPage',
    'maxPages' => 5,
    'showPerPage' => true,
    'showCount' => true,
    'showPagination' => true,
    'compact' => false,
])

@if($paginator && ($paginator->hasPages() || $showCount || $showPerPage))
    <div {{ $attributes->merge(['class' => 'table-footer']) }}>
        {{-- Left Section: Per Page & Count --}}
        <div class="table-footer-left">
            @if($showPerPage)
                <div class="table-footer-per-page">
                    <label for="per-page-{{ $wireModel }}" class="table-footer-label">
                        Show
                    </label>
                    <select 
                        id="per-page-{{ $wireModel }}"
                        wire:model.live="{{ $wireModel }}"
                        class="table-footer-select"
                    >
                        @foreach($perPageOptions as $option)
                            <option value="{{ $option }}" @selected($option == $perPage)>{{ $option }}</option>
                        @endforeach
                    </select>
                    @if(!$compact)
                        <span class="table-footer-label">entries</span>
                    @endif
                </div>
            @endif
            
            @if($showCount && !$compact)
                <div class="table-footer-divider"></div>
                <div class="table-footer-count">
                    @php
                        $from = $paginator->firstItem() ?? 0;
                        $to = $paginator->lastItem() ?? 0;
                        $total = $paginator->total();
                    @endphp
                    @if($total > 0)
                        <span class="text-primary-500">Showing</span>
                        <span class="font-semibold text-primary-700">{{ $from }}-{{ $to }}</span>
                        <span class="text-primary-500">of</span>
                        <span class="font-semibold text-primary-700">{{ number_format($total) }}</span>
                    @else
                        <span class="text-primary-500">No results</span>
                    @endif
                </div>
            @endif
        </div>
        
        {{-- Right Section: Pagination --}}
        @if($showPagination && $paginator->hasPages())
            <div class="table-footer-right">
                <x-ui.pagination :paginator="$paginator" :maxPages="$maxPages" />
            </div>
        @endif
    </div>
    
    {{-- Mobile Count (shown below on small screens) --}}
    @if($showCount && !$compact)
        <div class="table-footer-mobile-count">
            @php
                $from = $paginator->firstItem() ?? 0;
                $to = $paginator->lastItem() ?? 0;
                $total = $paginator->total();
            @endphp
            @if($total > 0)
                Showing {{ $from }}-{{ $to }} of {{ number_format($total) }}
            @endif
        </div>
    @endif
@endif

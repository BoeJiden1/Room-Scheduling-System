@props([
    'paginator' => null,
    'from' => null,
    'to' => null,
    'total' => null,
])

@php
    // Support both paginator object and manual values
    if ($paginator) {
        $from = $paginator->firstItem() ?? 0;
        $to = $paginator->lastItem() ?? 0;
        $total = $paginator->total();
    }
@endphp

<div {{ $attributes->merge(['class' => 'text-sm text-primary-600']) }}>
    @if($total > 0)
        Showing <span class="font-medium text-primary-900">{{ $from }}</span> 
        to <span class="font-medium text-primary-900">{{ $to }}</span> 
        of <span class="font-medium text-primary-900">{{ number_format($total) }}</span> results
    @else
        No results found
    @endif
</div>

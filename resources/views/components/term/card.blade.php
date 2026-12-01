{{-- 
    Term Badge/Card
    Displays term information based on terms table schema:
    - id, name, start_date, end_date, is_active, academic_year
--}}
@props([
    'term',                 // Term model
    'compact' => false,     // Badge-like vs card display
])

@php
    $startDate = \Carbon\Carbon::parse($term->start_date);
    $endDate = \Carbon\Carbon::parse($term->end_date);
    $isCurrentTerm = now()->between($startDate, $endDate);
@endphp

@if($compact)
    <div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
        <x-ui.badge :variant="$term->is_active ? ($isCurrentTerm ? 'success' : 'primary') : 'secondary'">
            {{ $term->name }}
        </x-ui.badge>
        @if($term->academic_year)
            <span class="text-xs text-primary-500">{{ $term->academic_year }}</span>
        @endif
    </div>
@else
    <x-ui.card {{ $attributes }}>
        <x-ui.card-body>
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-primary-900">
                        {{ $term->name }}
                    </h3>
                    @if($term->academic_year)
                        <p class="text-sm text-primary-500">{{ $term->academic_year }}</p>
                    @endif
                </div>
                
                <x-ui.badge :variant="$term->is_active ? ($isCurrentTerm ? 'success' : 'primary') : 'secondary'">
                    {{ $isCurrentTerm ? 'Current' : ($term->is_active ? 'Active' : 'Inactive') }}
                </x-ui.badge>
            </div>
            
            <div class="mt-3 flex items-center gap-4 text-sm text-primary-600">
                <div class="flex items-center gap-1">
                    <x-heroicon-o-calendar class="w-4 h-4" />
                    <span>{{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}</span>
                </div>
            </div>
            
            {{ $slot }}
        </x-ui.card-body>
    </x-ui.card>
@endif

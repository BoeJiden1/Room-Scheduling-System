{{-- 
    Booking Time Slot
    Compact display of a booking for calendar/schedule views
--}}
@props([
    'booking',
    'showRoom' => false,
])

@php
    $startTime = \Carbon\Carbon::parse($booking->start_time);
    $endTime = \Carbon\Carbon::parse($booking->end_time);
    
    $statusColors = match($booking->status->value ?? $booking->status) {
        'confirmed' => 'bg-green-100 border-green-300 text-green-800',
        'pending' => 'bg-yellow-100 border-yellow-300 text-yellow-800',
        'cancelled' => 'bg-red-100 border-red-300 text-red-800 opacity-60',
        default => 'bg-primary-100 border-primary-300 text-primary-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "px-2 py-1 rounded border text-xs {$statusColors}"]) }}>
    <div class="font-medium truncate">{{ $booking->title }}</div>
    <div class="text-[10px] opacity-75">
        {{ $startTime->format('g:i A') }} - {{ $endTime->format('g:i A') }}
        @if($showRoom && $booking->room)
            • {{ $booking->room->name }}
        @endif
    </div>
</div>

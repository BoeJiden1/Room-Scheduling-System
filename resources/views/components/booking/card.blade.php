{{-- 
    Booking Card
    Displays booking information based on bookings table schema:
    - id, user_id, room_id, booking_series_id, course_section_id, title,
    - start_time, end_time, status, is_approved, notes,
    - checked_in_at, checked_out_at, created_by, created_at, updated_at
--}}
@props([
    'booking',              // Booking model
    'showRoom' => true,
    'showUser' => true,
    'showStatus' => true,
    'showApproval' => false,
    'showCheckIn' => false,
    'showCourseSection' => false,
    'compact' => false,
])

@php
    $startTime = \Carbon\Carbon::parse($booking->start_time);
    $endTime = \Carbon\Carbon::parse($booking->end_time);
@endphp

<x-ui.card {{ $attributes }}>
    <x-ui.card-body class="{{ $compact ? 'p-3' : '' }}">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <h4 class="font-medium text-primary-900 truncate">
                    {{ $booking->title }}
                </h4>
                
                <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                    <x-heroicon-o-calendar class="w-4 h-4 shrink-0" />
                    <span>{{ $startTime->format('M d, Y') }}</span>
                </div>
                
                <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                    <x-heroicon-o-clock class="w-4 h-4 shrink-0" />
                    <span>{{ $startTime->format('g:i A') }} - {{ $endTime->format('g:i A') }}</span>
                </div>
                
                @if($showRoom && $booking->room)
                    <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                        <x-heroicon-o-building-office-2 class="w-4 h-4 shrink-0" />
                        <span>{{ $booking->room->name }}</span>
                    </div>
                @endif
                
                @if($showCourseSection && $booking->courseSection)
                    <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                        <x-heroicon-o-academic-cap class="w-4 h-4 shrink-0" />
                        <span>{{ $booking->courseSection->course->code ?? '' }} - {{ $booking->courseSection->section_code }}</span>
                    </div>
                @endif
            </div>
            
            <div class="flex flex-col items-end gap-1">
                @if($showStatus)
                    <x-booking.status-badge :status="$booking->status" />
                @endif
                
                @if($showApproval && !$compact)
                    <x-ui.badge :variant="$booking->is_approved ? 'success' : 'warning'" :icon="$booking->is_approved ? 'check' : 'clock'" size="sm">
                        {{ $booking->is_approved ? 'Approved' : 'Pending Approval' }}
                    </x-ui.badge>
                @endif
            </div>
        </div>
        
        @if($showCheckIn && !$compact && ($booking->checked_in_at || $booking->checked_out_at))
            <div class="mt-3 pt-3 border-t border-primary-100 flex gap-4 text-xs text-primary-500">
                @if($booking->checked_in_at)
                    <span>Checked in: {{ \Carbon\Carbon::parse($booking->checked_in_at)->format('g:i A') }}</span>
                @endif
                @if($booking->checked_out_at)
                    <span>Checked out: {{ \Carbon\Carbon::parse($booking->checked_out_at)->format('g:i A') }}</span>
                @endif
            </div>
        @endif
        
        @if($showUser && $booking->user && !$compact)
            <div class="mt-3 pt-3 border-t border-primary-100">
                <x-user.avatar-info :user="$booking->user" size="sm" showEmail />
            </div>
        @endif
        
        @if($booking->notes && !$compact)
            <p class="mt-3 text-sm text-primary-500 line-clamp-2">
                {{ $booking->notes }}
            </p>
        @endif
        
        @if($booking->booking_series_id && !$compact)
            <div class="mt-2">
                <x-ui.badge variant="info" size="sm">Part of Series</x-ui.badge>
            </div>
        @endif
    </x-ui.card-body>
    
    @if($slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>

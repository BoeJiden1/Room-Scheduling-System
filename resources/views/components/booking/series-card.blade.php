{{-- 
    Booking Series Card
    Displays recurring booking series based on booking_series table schema:
    - id, user_id, room_id, title, start_date, end_date,
    - start_time, end_time, frequency, repeat_on (JSONB), status, notes
--}}
@props([
    'series',               // BookingSeries model (with user, room relations)
    'showRoom' => true,
    'showUser' => true,
    'showBookingsCount' => true,
])

@php
    use App\Enums\BookingFrequency;
    
    $startDate = \Carbon\Carbon::parse($series->start_date);
    $endDate = \Carbon\Carbon::parse($series->end_date);
    $startTime = \Carbon\Carbon::parse($series->start_time);
    $endTime = \Carbon\Carbon::parse($series->end_time);
    
    $frequencyLabel = $series->frequency instanceof BookingFrequency 
        ? $series->frequency->label() 
        : ucfirst($series->frequency);
        
    $repeatDays = is_string($series->repeat_on) 
        ? json_decode($series->repeat_on, true) 
        : $series->repeat_on;
        
    $dayNames = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
@endphp

<x-ui.card {{ $attributes }}>
    <x-ui.card-body>
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="font-medium text-primary-900">{{ $series->title }}</h4>
                    <x-ui.badge :variant="$series->status === 'active' ? 'success' : 'secondary'">
                        {{ ucfirst($series->status) }}
                    </x-ui.badge>
                </div>
                
                {{-- Frequency info --}}
                <div class="mt-2 flex items-center gap-2 text-sm text-primary-600">
                    <x-heroicon-o-arrow-path class="w-4 h-4" />
                    <span>{{ $frequencyLabel }}</span>
                    
                    @if($repeatDays && is_array($repeatDays))
                        <span class="text-primary-400">•</span>
                        <span>
                            @foreach($repeatDays as $day)
                                {{ $dayNames[$day] ?? $day }}@if(!$loop->last), @endif
                            @endforeach
                        </span>
                    @endif
                </div>
                
                {{-- Date range --}}
                <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                    <x-heroicon-o-calendar class="w-4 h-4" />
                    <span>{{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}</span>
                </div>
                
                {{-- Time --}}
                <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                    <x-heroicon-o-clock class="w-4 h-4" />
                    <span>{{ $startTime->format('g:i A') }} - {{ $endTime->format('g:i A') }}</span>
                </div>
                
                {{-- Room --}}
                @if($showRoom && $series->room)
                    <div class="mt-1 flex items-center gap-2 text-sm text-primary-600">
                        <x-heroicon-o-building-office-2 class="w-4 h-4" />
                        <span>{{ $series->room->name }}</span>
                    </div>
                @endif
            </div>
            
            @if($showBookingsCount && isset($series->bookings_count))
                <div class="text-right">
                    <span class="text-2xl font-bold text-primary-700">{{ $series->bookings_count }}</span>
                    <p class="text-xs text-primary-500">{{ Str::plural('booking', $series->bookings_count) }}</p>
                </div>
            @endif
        </div>
        
        @if($series->notes)
            <p class="mt-3 text-sm text-primary-500 line-clamp-2">
                {{ $series->notes }}
            </p>
        @endif
        
        @if($showUser && $series->user)
            <div class="mt-3 pt-3 border-t border-primary-100">
                <x-user.avatar-info :user="$series->user" size="sm" />
            </div>
        @endif
    </x-ui.card-body>
    
    @if($slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>

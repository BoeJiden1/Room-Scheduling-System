{{-- 
    Course Section Card
    Displays course section based on course_sections table schema:
    - id, course_id, term_id, section_code, instructor_id, capacity,
    - meeting_pattern (JSONB), status, is_lab
--}}
@props([
    'section',              // CourseSection model (with course, term, instructor relations)
    'showCourse' => true,
    'showInstructor' => true,
    'showTerm' => false,
    'compact' => false,
])

<x-ui.card {{ $attributes }}>
    <x-ui.card-body class="{{ $compact ? 'p-3' : '' }}">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <x-ui.badge variant="primary">{{ $section->section_code }}</x-ui.badge>
                    
                    @if($section->is_lab)
                        <x-ui.badge variant="info" size="sm">Lab</x-ui.badge>
                    @endif
                    
                    <x-ui.badge 
                        :variant="$section->status === 'active' ? 'success' : 'secondary'" 
                        size="sm"
                    >
                        {{ ucfirst($section->status) }}
                    </x-ui.badge>
                </div>
                
                @if($showCourse && $section->course)
                    <h4 class="mt-2 font-medium text-primary-900">
                        {{ $section->course->code }} - {{ $section->course->name }}
                    </h4>
                @endif
                
                @if($showTerm && $section->term)
                    <p class="text-sm text-primary-500">
                        {{ $section->term->name }}
                        @if($section->term->academic_year)
                            ({{ $section->term->academic_year }})
                        @endif
                    </p>
                @endif
                
                <div class="mt-2 flex items-center gap-4 text-sm text-primary-600">
                    <div class="flex items-center gap-1">
                        <x-heroicon-o-user-group class="w-4 h-4" />
                        <span>{{ $section->capacity }} students</span>
                    </div>
                </div>
                
                @if($section->meeting_pattern && !$compact)
                    <div class="mt-2 text-xs text-primary-500">
                        @php
                            $pattern = is_string($section->meeting_pattern) 
                                ? json_decode($section->meeting_pattern, true) 
                                : $section->meeting_pattern;
                        @endphp
                        @if(is_array($pattern))
                            @foreach($pattern as $day => $times)
                                <span class="inline-block mr-2">{{ $day }}: {{ $times }}</span>
                            @endforeach
                        @endif
                    </div>
                @endif
            </div>
        </div>
        
        @if($showInstructor && $section->instructor && !$compact)
            <div class="mt-3 pt-3 border-t border-primary-100">
                <x-user.avatar-info :user="$section->instructor" size="sm" showEmail />
            </div>
        @endif
    </x-ui.card-body>
    
    @if($slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>

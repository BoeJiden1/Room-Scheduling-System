{{-- 
    Course Card
    Displays course information based on courses table schema:
    - id, code, name, units, description, department
--}}
@props([
    'course',               // Course model
    'showSections' => false,
    'actions' => true,
])

<x-ui.card {{ $attributes }}>
    <x-ui.card-body>
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <x-ui.badge variant="primary">{{ $course->code }}</x-ui.badge>
                    <span class="text-xs text-primary-400">{{ $course->units }} {{ Str::plural('unit', $course->units) }}</span>
                </div>
                
                <h3 class="mt-2 text-lg font-semibold text-primary-900">
                    {{ $course->name }}
                </h3>
                
                @if($course->department)
                    <p class="text-sm text-primary-500">
                        {{ $course->department }}
                    </p>
                @endif
            </div>
        </div>
        
        @if($course->description)
            <p class="mt-3 text-sm text-primary-600 line-clamp-2">
                {{ $course->description }}
            </p>
        @endif
        
        @if($showSections && isset($course->sections_count))
            <div class="mt-3 pt-3 border-t border-primary-100">
                <span class="text-sm text-primary-600">
                    {{ $course->sections_count }} active {{ Str::plural('section', $course->sections_count) }}
                </span>
            </div>
        @endif
    </x-ui.card-body>
    
    @if($actions && $slot->isNotEmpty())
        <x-ui.card-footer class="flex justify-end gap-2">
            {{ $slot }}
        </x-ui.card-footer>
    @endif
</x-ui.card>

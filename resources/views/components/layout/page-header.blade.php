{{-- 
    Page Header
    Consistent header for pages with title, breadcrumb, and actions
--}}
@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">{{ $title }}</h1>
            @if($description)
                <p class="mt-1 text-sm text-primary-500">{{ $description }}</p>
            @endif
        </div>
        
        @if($slot->isNotEmpty())
            <div class="flex items-center gap-2">
                {{ $slot }}
            </div>
        @endif
    </div>
    
    @isset($breadcrumb)
        <nav class="mt-3 flex" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                {{ $breadcrumb }}
            </ol>
        </nav>
    @endisset
</div>

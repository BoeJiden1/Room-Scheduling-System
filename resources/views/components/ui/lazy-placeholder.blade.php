@props(['title' => 'Loading...'])

<div class="min-h-[400px] flex flex-col items-center justify-center p-8">
    <div class="animate-spin rounded-full h-12 w-12 border-4 border-primary/20 border-t-primary mb-4"></div>
    <p class="text-base-content/60 text-sm">{{ $title }}</p>
</div>

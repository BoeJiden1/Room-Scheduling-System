@props([
    'steps' => [],
    'current' => 1,
    'variant' => 'default',   // default, simple
])

@php
    $totalSteps = count($steps);
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if($variant === 'simple')
        <!-- Simple Stepper -->
        <div class="flex items-center justify-between">
            @foreach($steps as $index => $step)
                @php
                    $stepNumber = $index + 1;
                    $isCompleted = $stepNumber < $current;
                    $isCurrent = $stepNumber === $current;
                @endphp
                
                <div class="flex items-center {{ $index < $totalSteps - 1 ? 'flex-1' : '' }}">
                    <!-- Step Circle -->
                    <div class="flex items-center justify-center w-8 h-8 rounded-full text-sm font-medium transition-colors
                        {{ $isCompleted ? 'bg-primary-600 text-white' : '' }}
                        {{ $isCurrent ? 'bg-primary-600 text-white ring-4 ring-primary-100' : '' }}
                        {{ !$isCompleted && !$isCurrent ? 'bg-primary-200 text-primary-500' : '' }}
                    ">
                        @if($isCompleted)
                            <x-heroicon-s-check class="w-5 h-5" />
                        @else
                            {{ $stepNumber }}
                        @endif
                    </div>
                    
                    <!-- Connector Line -->
                    @if($index < $totalSteps - 1)
                        <div class="flex-1 h-0.5 mx-2 {{ $isCompleted ? 'bg-primary-600' : 'bg-primary-200' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <!-- Default Stepper with Labels -->
        <div class="flex items-start">
            @foreach($steps as $index => $step)
                @php
                    $stepNumber = $index + 1;
                    $isCompleted = $stepNumber < $current;
                    $isCurrent = $stepNumber === $current;
                    $stepTitle = is_array($step) ? ($step['title'] ?? $step['label'] ?? "Step $stepNumber") : $step;
                    $stepDescription = is_array($step) ? ($step['description'] ?? null) : null;
                @endphp
                
                <div class="flex flex-col items-center {{ $index < $totalSteps - 1 ? 'flex-1' : '' }}">
                    <div class="flex items-center w-full">
                        <!-- Step Circle -->
                        <div class="flex items-center justify-center w-10 h-10 rounded-full text-sm font-semibold transition-all
                            {{ $isCompleted ? 'bg-primary-600 text-white' : '' }}
                            {{ $isCurrent ? 'bg-primary-600 text-white ring-4 ring-primary-100' : '' }}
                            {{ !$isCompleted && !$isCurrent ? 'bg-primary-100 text-primary-400 border-2 border-primary-200' : '' }}
                        ">
                            @if($isCompleted)
                                <x-heroicon-s-check class="w-5 h-5" />
                            @else
                                {{ $stepNumber }}
                            @endif
                        </div>
                        
                        <!-- Connector Line -->
                        @if($index < $totalSteps - 1)
                            <div class="flex-1 h-0.5 mx-3 {{ $isCompleted ? 'bg-primary-600' : 'bg-primary-200' }}"></div>
                        @endif
                    </div>
                    
                    <!-- Label -->
                    <div class="mt-2 text-center {{ $index < $totalSteps - 1 ? 'w-full pr-6' : '' }}">
                        <p class="text-sm font-medium {{ $isCurrent ? 'text-primary-900' : 'text-primary-500' }}">
                            {{ $stepTitle }}
                        </p>
                        @if($stepDescription)
                            <p class="text-xs text-primary-400 mt-0.5">{{ $stepDescription }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{--
    Toast Container - Dynamic Toast Manager
    
    Place this once in your layout. Then dispatch toasts from anywhere:
    
    Alpine.js:
    $dispatch('toast', { type: 'success', message: 'Saved!' })
    $dispatch('toast', { type: 'error', title: 'Error', message: 'Something went wrong' })
    
    Livewire:
    $this->dispatch('toast', type: 'success', message: 'Saved!');
    
    JavaScript:
    window.dispatchEvent(new CustomEvent('toast', { 
        detail: { type: 'success', message: 'Saved!' }
    }));
--}}
@props([
    'position' => 'top-right',    // top-right, top-left, top-center, bottom-right, bottom-left, bottom-center
    'maxToasts' => 5,
])

@php
    $positionClasses = match($position) {
        'top-left' => 'top-0 left-0 items-start',
        'top-center' => 'top-0 left-1/2 -translate-x-1/2 items-center',
        'top-right' => 'top-0 right-0 items-end',
        'bottom-left' => 'bottom-0 left-0 items-start',
        'bottom-center' => 'bottom-0 left-1/2 -translate-x-1/2 items-center',
        'bottom-right' => 'bottom-0 right-0 items-end',
        default => 'top-0 right-0 items-end',
    };
    
    $isBottom = str_starts_with($position, 'bottom');
@endphp

<div 
    x-data="{
        toasts: [],
        maxToasts: {{ $maxToasts }},
        
        add(toast) {
            const id = Date.now() + Math.random();
            const newToast = {
                id,
                type: toast.type || 'info',
                title: toast.title || null,
                message: toast.message || '',
                duration: toast.duration ?? 5000,
                progress: 100,
                show: true,
            };
            
            this.toasts.push(newToast);
            
            // Limit max toasts
            if (this.toasts.length > this.maxToasts) {
                this.toasts.shift();
            }
            
            // Auto-dismiss
            if (newToast.duration > 0) {
                const interval = 50;
                const decrement = (interval / newToast.duration) * 100;
                const timer = setInterval(() => {
                    const t = this.toasts.find(t => t.id === id);
                    if (t) {
                        t.progress -= decrement;
                        if (t.progress <= 0) {
                            clearInterval(timer);
                            this.remove(id);
                        }
                    } else {
                        clearInterval(timer);
                    }
                }, interval);
            }
        },
        
        remove(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (toast) {
                toast.show = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        },
        
        getIcon(type) {
            const icons = {
                success: 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                error: 'M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z',
                warning: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z',
                info: 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
            };
            return icons[type] || icons.info;
        },
        
        getStyles(type) {
            const styles = {
                success: { border: 'border-green-200', iconBg: 'bg-green-100 text-green-600', progress: 'bg-green-500' },
                error: { border: 'border-red-200', iconBg: 'bg-red-100 text-red-600', progress: 'bg-red-500' },
                warning: { border: 'border-amber-200', iconBg: 'bg-amber-100 text-amber-600', progress: 'bg-amber-500' },
                info: { border: 'border-primary-200', iconBg: 'bg-primary-100 text-primary-600', progress: 'bg-primary-500' },
            };
            return styles[type] || styles.info;
        }
    }"
    @toast.window="add($event.detail)"
    class="fixed z-50 p-4 sm:p-6 flex flex-col gap-3 pointer-events-none w-full max-w-sm {{ $positionClasses }}"
    role="region"
    aria-label="Notifications"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div 
            x-show="toast.show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 {{ $isBottom ? 'translate-y-4' : '-translate-y-4' }} scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white border rounded-xl shadow-lg overflow-hidden pointer-events-auto"
            :class="getStyles(toast.type).border"
            role="alert"
            aria-live="assertive"
        >
            <div class="flex items-start gap-3 p-4">
                <!-- Icon -->
                <div 
                    class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
                    :class="getStyles(toast.type).iconBg"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" :d="getIcon(toast.type)" />
                    </svg>
                </div>
                
                <!-- Content -->
                <div class="flex-1 min-w-0 pt-0.5">
                    <p x-show="toast.title" x-text="toast.title" class="text-sm font-semibold text-primary-900"></p>
                    <p x-text="toast.message" class="text-sm text-primary-600" :class="{ 'mt-1': toast.title }"></p>
                </div>
                
                <!-- Close Button -->
                <button 
                    @click="remove(toast.id)"
                    class="flex-shrink-0 p-1 rounded-lg text-primary-400 hover:text-primary-600 hover:bg-primary-100 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500"
                    aria-label="Dismiss"
                >
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            
            <!-- Progress Bar -->
            <div x-show="toast.duration > 0" class="h-1 w-full bg-primary-100">
                <div 
                    class="h-full transition-all duration-100 ease-linear"
                    :class="getStyles(toast.type).progress"
                    :style="'width: ' + toast.progress + '%'"
                ></div>
            </div>
        </div>
    </template>
</div>

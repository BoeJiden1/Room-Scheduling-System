<div role="status" id="toaster" x-data="toasterHub(@js($toasts), @js($config))" @class([
    'fixed z-50 p-4 w-full flex flex-col pointer-events-none sm:p-6',
    'bottom-0' => $alignment->is('bottom'),
    'top-1/2 -translate-y-1/2' => $alignment->is('middle'),
    'top-0' => $alignment->is('top'),
    'items-start rtl:items-end' => $position->is('left'),
    'items-center' => $position->is('center'),
    'items-end rtl:items-start' => $position->is('right'),
 ])>
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.isVisible"
             x-init="$nextTick(() => toast.show($el))"
             @if($alignment->is('bottom'))
             x-transition:enter-start="translate-y-12 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             @elseif($alignment->is('top'))
             x-transition:enter-start="-translate-y-12 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             @else
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             @endif
             x-transition:leave-end="opacity-0 scale-90"
             class="relative duration-300 transform transition ease-in-out w-full max-w-sm pointer-events-auto {{ $alignment->is('bottom') ? 'mt-3' : 'mb-3' }}"
        >
            <div class="toast-container bg-white border rounded-xl shadow-xl overflow-hidden"
                 :class="toast.select({ 
                     error: 'border-red-200', 
                     info: 'border-primary-200', 
                     success: 'border-green-200', 
                     warning: 'border-amber-200' 
                 })">
                <div class="flex items-start gap-3 p-4">
                    <!-- Icon -->
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
                         :class="toast.select({ 
                             error: 'bg-red-100 text-red-600', 
                             info: 'bg-primary-100 text-primary-600', 
                             success: 'bg-green-100 text-green-600', 
                             warning: 'bg-amber-100 text-amber-600' 
                         })">
                        <!-- Success Icon -->
                        <template x-if="toast.type === 'success'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                        <!-- Error Icon -->
                        <template x-if="toast.type === 'error'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </template>
                        <!-- Warning Icon -->
                        <template x-if="toast.type === 'warning'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </template>
                        <!-- Info Icon -->
                        <template x-if="toast.type === 'info'">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </template>
                    </div>
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0 pt-0.5">
                        <p x-text="toast.message" class="text-sm font-medium text-primary-900"></p>
                    </div>
                    
                    <!-- Close Button -->
                    @if($closeable)
                    <button @click="toast.dispose()" 
                            aria-label="@lang('close')" 
                            class="flex-shrink-0 p-1 rounded-lg text-primary-400 hover:text-primary-600 hover:bg-primary-100 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    @endif
                </div>
                
                <!-- Progress Bar -->
                <div class="h-1 w-full bg-primary-100">
                    <div class="h-full transition-all duration-100 ease-linear"
                         :class="toast.select({ 
                             error: 'bg-red-500', 
                             info: 'bg-primary-500', 
                             success: 'bg-green-500', 
                             warning: 'bg-amber-500' 
                         })"
                         :style="'width: ' + toast.progress + '%'">
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

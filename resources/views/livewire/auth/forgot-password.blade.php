<div class="min-h-screen flex">
    <!-- Left Side - Branding -->
    <div class="hidden lg:flex lg:w-1/2 bg-primary-900 p-12 flex-col justify-between relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5" class="text-white"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>
        
        <!-- Logo & Branding -->
        <div class="relative z-10">
            <a href="/" class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center">
                    <x-heroicon-o-building-library class="w-7 h-7 text-white" />
                </div>
                <div>
                    <span class="text-2xl font-bold text-white">RSS</span>
                    <span class="text-sm text-primary-300 block">Room Scheduling System</span>
                </div>
            </a>
        </div>

        <!-- Center Content -->
        <div class="relative z-10 space-y-6">
            <h1 class="text-4xl font-bold text-white leading-tight">
                Forgot Your<br>Password?
            </h1>
            <p class="text-primary-300 text-lg max-w-md">
                No worries! Enter your email address and we'll send you a link to reset your password.
            </p>
        </div>

        <!-- Footer -->
        <div class="relative z-10">
            <p class="text-primary-400 text-sm">© {{ date('Y') }} Room Scheduling System</p>
        </div>
    </div>

    <!-- Right Side - Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <!-- Mobile Logo -->
            <div class="lg:hidden mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                        <x-heroicon-o-building-library class="w-6 h-6 text-primary-600" />
                    </div>
                    <span class="text-xl font-bold text-primary-900">RSS</span>
                </a>
            </div>

            @if($linkSent)
                <!-- Success State -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <x-heroicon-o-envelope class="w-8 h-8 text-green-600" />
                    </div>
                    <h2 class="text-2xl font-bold text-primary-900 mb-2">Check Your Email</h2>
                    <p class="text-primary-600 mb-6">
                        We've sent a password reset link to<br>
                        <span class="font-medium text-primary-900">{{ $email }}</span>
                    </p>
                    <p class="text-sm text-primary-500 mb-8">
                        Didn't receive the email? Check your spam folder or
                        <button wire:click="$set('linkSent', false)" class="text-primary-600 hover:text-primary-800 font-medium underline">
                            try again
                        </button>
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-md w-full">
                        Back to Sign In
                    </a>
                </div>
            @else
                <!-- Form State -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-primary-900 mb-2">Forgot Password</h2>
                    <p class="text-primary-600">Enter your email to receive a reset link</p>
                </div>

                <form wire:submit="sendResetLink" class="space-y-5">
                    <x-ui.form-group label="Email Address" for="email" required :error="$errors->first('email')">
                        <x-ui.input 
                            type="email" 
                            wire:model="email" 
                            id="email" 
                            placeholder="you@university.edu" 
                            autofocus
                            :error="$errors->has('email')"
                        />
                    </x-ui.form-group>

                    <button type="submit" class="btn btn-primary btn-md w-full" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="sendResetLink">Send Reset Link</span>
                        <span wire:loading wire:target="sendResetLink" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Sending...
                        </span>
                    </button>
                </form>

                <p class="text-center text-sm text-primary-600 mt-6">
                    Remember your password?
                    <a href="{{ route('login') }}" class="font-medium text-primary-700 hover:text-primary-900 transition-colors">
                        Sign in
                    </a>
                </p>
            @endif
        </div>
    </div>
</div>

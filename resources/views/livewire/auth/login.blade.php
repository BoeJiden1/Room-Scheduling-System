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
                Manage Your Campus<br>Room Bookings
            </h1>
            <p class="text-primary-300 text-lg max-w-md">
                Schedule classrooms, labs, and meeting spaces. Avoid conflicts and optimize space utilization.
            </p>
            
            <!-- Feature highlights -->
            <div class="space-y-3 pt-4">
                <div class="flex items-center gap-3 text-primary-200 transition-all duration-200 hover:translate-x-2 hover:text-white">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center transition-all duration-200 hover:bg-white/20">
                        <x-heroicon-o-check class="w-4 h-4" />
                    </div>
                    <span>Real-time availability checking</span>
                </div>
                <div class="flex items-center gap-3 text-primary-200 transition-all duration-200 hover:translate-x-2 hover:text-white">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center transition-all duration-200 hover:bg-white/20">
                        <x-heroicon-o-check class="w-4 h-4" />
                    </div>
                    <span>Recurring booking support</span>
                </div>
                <div class="flex items-center gap-3 text-primary-200 transition-all duration-200 hover:translate-x-2 hover:text-white">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center transition-all duration-200 hover:bg-white/20">
                        <x-heroicon-o-check class="w-4 h-4" />
                    </div>
                    <span>Course section integration</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="relative z-10">
            <p class="text-primary-400 text-sm">© {{ date('Y') }} Room Scheduling System</p>
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <!-- Mobile Logo -->
            <div class="lg:hidden mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-building-library class="w-6 h-6 text-white" />
                    </div>
                    <span class="text-xl font-bold text-primary-900">RSS</span>
                </a>
            </div>

            <!-- Login Card -->
            <div class="card">
                <div class="card-body p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-primary-900">Welcome back</h2>
                        <p class="text-primary-500 mt-1">Sign in to your account</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success mb-6">
                            <div class="alert-content">
                                <p class="alert-description">{{ session('status') }}</p>
                            </div>
                        </div>
                    @endif

                    <form wire:submit="login">
                        <!-- Email -->
                        <x-ui.form-group 
                            label="Email Address" 
                            for="email" 
                            :error="$errors->first('email')"
                        >
                            <x-ui.input 
                                type="email" 
                                id="email"
                                wire:model="email"
                                placeholder="you@university.edu"
                                :error="$errors->has('email')"
                                required
                                autofocus
                            />
                        </x-ui.form-group>

                        <!-- Password -->
                        <x-ui.form-group 
                            label="Password" 
                            for="password"
                            :error="$errors->first('password')"
                        >
                            <x-ui.password-input 
                                id="password"
                                wire:model="password"
                                placeholder="••••••••"
                                :error="$errors->has('password')"
                                required
                            />
                        </x-ui.form-group>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between mb-6">
                            <x-ui.checkbox 
                                wire:model="remember"
                                label="Remember me" 
                            />
                            <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-800">
                                Forgot password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <x-ui.button 
                            type="submit" 
                            variant="primary" 
                            size="lg" 
                            class="w-full"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove wire:target="login">Sign In</span>
                            <span wire:loading wire:target="login" class="inline-flex items-center">
                                <span class="spinner spinner-sm mr-2"></span>
                                Signing in...
                            </span>
                        </x-ui.button>
                    </form>

                    <!-- Help Text -->
                    <p class="mt-6 text-center text-sm text-primary-500">
                        Need an account? Contact your department administrator.
                    </p>
                </div>
            </div>

            <!-- Back to Home -->
            <p class="mt-6 text-center">
                <a href="/" class="group text-sm text-primary-600 hover:text-primary-800 inline-flex items-center gap-1 transition-all duration-200">
                    <x-heroicon-o-arrow-left class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" />
                    Back to home
                </a>
            </p>
        </div>
    </div>
</div>

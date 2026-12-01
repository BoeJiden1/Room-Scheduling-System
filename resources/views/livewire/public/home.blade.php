<div class="min-h-screen bg-primary-50 scroll-smooth">
    <!-- Navigation -->
    <x-navigation.public-header />

    <!-- Hero Section -->
    <section class="relative overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1562774053-701939374585?w=1920&q=80" 
                alt="University campus" 
                class="w-full h-full object-cover opacity-10"
            >
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="badge badge-primary badge-lg mb-4">University Room Management</span>
                    <h1 class="text-4xl lg:text-5xl font-bold text-primary-900 leading-tight mb-6">
                        Simplify Your Campus Room Scheduling
                    </h1>
                    <p class="text-lg text-primary-600 mb-8 leading-relaxed">
                        A comprehensive room scheduling system designed for universities. 
                        Manage classrooms, labs, and meeting spaces. Schedule courses, 
                        handle recurring bookings, and avoid conflicts effortlessly.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="/login" class="group btn btn-primary btn-lg transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                            Sign In
                            <x-heroicon-o-arrow-right class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" />
                        </a>
                        <button 
                            x-on:click="document.getElementById('features').scrollIntoView({ behavior: 'smooth' })" 
                            class="btn btn-outline btn-lg transition-all duration-300 hover:shadow-md hover:-translate-y-1"
                        >
                            Learn More
                        </button>
                    </div>
                    <p class="mt-4 text-sm text-primary-500">
                        Need an account? Contact your department administrator.
                    </p>
                </div>
                <div class="relative">
                    <div class="card card-elevated">
                        <!-- Mini Schedule Preview -->
                        <div class="card-header border-b border-primary-200">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-primary-900">Today's Schedule</h3>
                                <span class="badge badge-primary">Live</span>
                            </div>
                        </div>
                        <div class="card-body space-y-3">
                            @forelse($todaySchedule as $booking)
                                <div class="flex items-center gap-3 p-3 bg-primary-50 rounded-lg transition-all duration-200 hover:bg-primary-100 hover:translate-x-1 cursor-pointer">
                                    <div class="w-1 h-12 bg-primary-500 rounded-full"></div>
                                    <div class="flex-1">
                                        <p class="font-medium text-primary-900">{{ $booking->title }}</p>
                                        <p class="text-sm text-primary-500">
                                            {{ $booking->room?->name ?? 'No Room' }} • 
                                            {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                        </p>
                                    </div>
                                    <x-ui.badge variant="success" icon="check">Confirmed</x-ui.badge>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <x-heroicon-o-calendar class="w-6 h-6 text-primary-500" />
                                    </div>
                                    <p class="text-primary-600">No bookings scheduled for today</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Features Section -->
    <section id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="badge badge-primary mb-4">Features</span>
                <h2 class="text-3xl font-bold text-primary-900 mb-4">
                    Everything You Need for Campus Scheduling
                </h2>
                <p class="text-lg text-primary-600 max-w-2xl mx-auto">
                    Built specifically for academic institutions with course integration and term management
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1: Room Management -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-building-office-2 class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Building & Room Management</h3>
                        <p class="text-primary-600">
                            Organize rooms by building, floor, capacity, and type. Track room resources and amenities with flexible tagging.
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Course Sections -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-academic-cap class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Course & Section Integration</h3>
                        <p class="text-primary-600">
                            Link bookings to courses and sections. Manage meeting patterns, lab sessions, and instructor assignments.
                        </p>
                    </div>
                </div>

                <!-- Feature 3: Term Management -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-calendar class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Academic Term Management</h3>
                        <p class="text-primary-600">
                            Define academic terms with start/end dates. Organize schedules by semester, quarter, or custom periods.
                        </p>
                    </div>
                </div>

                <!-- Feature 4: Recurring Bookings -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-arrow-path-rounded-square class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Recurring Booking Series</h3>
                        <p class="text-primary-600">
                            Create daily or weekly recurring bookings. Set custom repeat patterns for MWF, TTh, or any combination.
                        </p>
                    </div>
                </div>

                <!-- Feature 5: Conflict Detection -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-shield-check class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Smart Conflict Detection</h3>
                        <p class="text-primary-600">
                            Automatic conflict checking prevents double bookings. Real-time availability validation for all reservations.
                        </p>
                    </div>
                </div>

                <!-- Feature 6: Role-Based Access -->
                <div class="card group transition-all duration-300 hover:shadow-lg hover:-translate-y-2">
                    <div class="card-body">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mb-4 transition-all duration-300 group-hover:scale-110 group-hover:bg-primary-200">
                            <x-heroicon-o-user-group class="w-6 h-6 text-primary-600" />
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 mb-2">Role-Based Access Control</h3>
                        <p class="text-primary-600">
                            Admins manage all resources. Instructors book rooms for their courses. Secure row-level permissions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- How It Works Section -->
    <section id="how-it-works" class="py-16 bg-primary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="badge badge-primary mb-4">How It Works</span>
                <h2 class="text-3xl font-bold text-primary-900 mb-4">
                    Book a Room in Minutes
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="text-center group">
                    <div class="relative mb-6 overflow-hidden rounded-xl shadow-lg transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-1">
                        <img 
                            src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&h=250&fit=crop&q=80" 
                            alt="Browse available rooms" 
                            class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                        <div class="absolute top-3 left-3 w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-lg">
                            1
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-2">Find Available Room</h3>
                    <p class="text-primary-600">
                        Browse rooms by building, capacity, or type. Check real-time availability on the calendar.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center group">
                    <div class="relative mb-6 overflow-hidden rounded-xl shadow-lg transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-1">
                        <img 
                            src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=400&h=250&fit=crop&q=80" 
                            alt="Select time and details" 
                            class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                        <div class="absolute top-3 left-3 w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-lg">
                            2
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-2">Select Time & Details</h3>
                    <p class="text-primary-600">
                        Pick your time slot, link to a course section if needed, and set up recurring patterns.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center group">
                    <div class="relative mb-6 overflow-hidden rounded-xl shadow-lg transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-1">
                        <img 
                            src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400&h=250&fit=crop&q=80" 
                            alt="Confirm your booking" 
                            class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"
                        >
                        <div class="absolute top-3 left-3 w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white text-lg font-bold shadow-lg">
                            3
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-2">Confirm Booking</h3>
                    <p class="text-primary-600">
                        Submit your request. Admins can auto-approve or review. Track status in your dashboard.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-12 bg-primary-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                <div class="group transition-all duration-300 hover:-translate-y-1">
                    <p class="text-3xl font-bold text-white mb-1 transition-transform duration-300 group-hover:scale-110">∞</p>
                    <p class="text-primary-300 text-sm">Buildings Supported</p>
                </div>
                <div class="group transition-all duration-300 hover:-translate-y-1">
                    <p class="text-3xl font-bold text-white mb-1 transition-transform duration-300 group-hover:scale-110">∞</p>
                    <p class="text-primary-300 text-sm">Rooms & Spaces</p>
                </div>
                <div class="group transition-all duration-300 hover:-translate-y-1">
                    <p class="text-3xl font-bold text-white mb-1 transition-transform duration-300 group-hover:scale-110">Daily/Weekly</p>
                    <p class="text-primary-300 text-sm">Recurring Options</p>
                </div>
                <div class="group transition-all duration-300 hover:-translate-y-1">
                    <p class="text-3xl font-bold text-white mb-1 transition-transform duration-300 group-hover:scale-110">Real-time</p>
                    <p class="text-primary-300 text-sm">Conflict Detection</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Campus Gallery Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="badge badge-primary mb-4">Campus Spaces</span>
                <h2 class="text-3xl font-bold text-primary-900 mb-4">
                    Modern Facilities for Every Need
                </h2>
                <p class="text-lg text-primary-600 max-w-2xl mx-auto">
                    From lecture halls to meeting rooms, manage all your campus spaces in one place
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[10rem]">
                <div class="group relative overflow-hidden rounded-xl shadow-lg col-span-2 row-span-2">
                    <img 
                        src="https://images.unsplash.com/photo-1562774053-701939374585?w=800&h=800&fit=crop&q=80" 
                        alt="University lecture hall" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-4 left-4 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="font-semibold">Lecture Halls</p>
                        <p class="text-sm text-white/80">Large capacity venues</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=300&h=300&fit=crop&q=80" 
                        alt="Classroom" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-2 left-2 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-sm font-semibold">Classrooms</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=300&h=300&fit=crop&q=80" 
                        alt="Meeting room" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-2 left-2 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-sm font-semibold">Meeting Rooms</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=300&h=300&fit=crop&q=80" 
                        alt="Computer lab" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-2 left-2 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-sm font-semibold">Computer Labs</p>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-xl shadow-lg">
                    <img 
                        src="https://images.unsplash.com/photo-1606761568499-6d2451b23c66?w=300&h=300&fit=crop&q=80" 
                        alt="Conference room" 
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-2 left-2 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-sm font-semibold">Conference Rooms</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- User Roles Section -->
    <section class="py-16 bg-primary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="badge badge-primary mb-4">User Roles</span>
                <h2 class="text-3xl font-bold text-primary-900 mb-4">
                    Designed for Your Campus
                </h2>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Admin Role -->
                <div class="card card-bordered border-primary-300 group transition-all duration-300 hover:shadow-lg hover:-translate-y-2 hover:border-primary-500">
                    <div class="card-body">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                                <x-heroicon-o-cog-6-tooth class="w-5 h-5 text-white" />
                            </div>
                            <h3 class="text-xl font-semibold text-primary-900">Administrator</h3>
                        </div>
                        <ul class="space-y-2 text-primary-600">
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                Manage buildings, rooms, and resources
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                Create and manage academic terms
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />e or manage all bookings
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                View audit logs and reports
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Instructor Role -->
                <div class="card card-bordered border-primary-300 group transition-all duration-300 hover:shadow-lg hover:-translate-y-2 hover:border-blue-500">
                    <div class="card-body">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center transition-all duration-300 group-hover:scale-110">
                                <x-heroicon-o-user class="w-5 h-5 text-white" />
                            </div>
                            <h3 class="text-xl font-semibold text-primary-900">Instructor</h3>
                        </div>
                        <ul class="space-y-2 text-primary-600">
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                Book rooms for classes and meetings
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                Create recurring booking series
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                Link bookings to course sections
                            </li>
                            <li class="flex items-center gap-2">
                                <x-heroicon-o-check class="w-4 h-4 text-green-500" />
                                View personal schedule and history
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-primary-900">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">
                Ready to Streamline Your Room Scheduling?
            </h2>
            <p class="text-lg text-primary-300 mb-6">
                Sign in to access the system. Need an account? Contact your department administrator.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/login" class="group btn btn-lg bg-white text-primary-900 hover:bg-primary-100 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    Sign In
                    <x-heroicon-o-arrow-right class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" />
                </a>
            </div>
        </div>
    </section>

    <!-- Go to Top -->
    <x-ui.go-to-top />

    <!-- Footer -->
    <x-navigation.public-footer />
</div>

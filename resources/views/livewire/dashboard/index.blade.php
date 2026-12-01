<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-primary-900">Dashboard</h1>
        <p class="text-primary-600">Welcome back, {{ $user->full_name }}!</p>
    </div>

    <!-- Admin Stats Grid -->
    @if($isAdmin)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <x-ui.stats-card title="Users" :value="$adminStats['totalUsers']" color="primary" size="compact" href="/admin/users">
            <x-slot:icon>
                <x-heroicon-o-user-group class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Buildings" :value="$adminStats['totalBuildings']" color="info" size="compact" href="/admin/buildings">
            <x-slot:icon>
                <x-heroicon-o-building-office-2 class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Rooms" :value="$adminStats['totalRooms']" color="success" size="compact" href="/admin/rooms">
            <x-slot:icon>
                <x-heroicon-o-building-office class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Courses" :value="$adminStats['totalCourses']" color="warning" size="compact" href="/admin/courses">
            <x-slot:icon>
                <x-heroicon-o-book-open class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Bookings" :value="$adminStats['totalBookings']" color="primary" size="compact" href="/admin/bookings">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Pending" :value="$adminStats['pendingBookings']" color="danger" size="compact" href="/admin/bookings?status=pending">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>
    @endif

    <!-- Instructor Stats (for non-admin) -->
    @if(!$isAdmin && !empty($instructorData))
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="My Sections" :value="$instructorData['mySectionsCount']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-academic-cap class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="This Week" :value="$instructorData['thisWeekBookings']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Total Bookings" :value="$myBookingsCount" color="success" size="compact" href="/bookings">
            <x-slot:icon>
                <x-heroicon-o-bookmark class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active Series" :value="$mySeriesCount" color="warning" size="compact">
            <x-slot:icon>
                <x-heroicon-o-arrow-path class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Active Term Banner -->
    @if($instructorData['activeTerm'])
    <div class="mb-6 p-4 bg-primary-100 border border-primary-200 rounded-lg flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                <x-heroicon-o-academic-cap class="w-5 h-5 text-white" />
            </div>
            <div>
                <p class="font-semibold text-primary-900">{{ $instructorData['activeTerm']->name }}</p>
                <p class="text-sm text-primary-600">
                    {{ $instructorData['activeTerm']->start_date->format('M d') }} - {{ $instructorData['activeTerm']->end_date->format('M d, Y') }}
                </p>
            </div>
        </div>
        <x-ui.badge variant="success">Active Term</x-ui.badge>
    </div>
    @endif

    <!-- Instructor Bookings Chart -->
    <div class="mb-6">
        <x-ui.card>
            <x-ui.card-header title="My Booking Activity" subtitle="Last 7 days" />
            <x-ui.card-body>
                <div id="instructor-bookings-chart" class="h-64"></div>
            </x-ui.card-body>
        </x-ui.card>
    </div>
    @endif

    <!-- User Stats (Admin view) -->
    @if($isAdmin)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-ui.stats-card title="Today's Bookings" :value="$todayBookings->count()" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar-days class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="My Total Bookings" :value="$myBookingsCount" color="success" size="compact" href="/bookings">
            <x-slot:icon>
                <x-heroicon-o-bookmark class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Active Series" :value="$mySeriesCount" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-arrow-path class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Upcoming" :value="$upcomingBookings->count()" color="warning" size="compact" href="/schedule">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Admin Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Bookings Trend Chart -->
        <x-ui.card>
            <x-ui.card-header title="Bookings Trend" subtitle="Last 7 days" />
            <x-ui.card-body>
                <div id="bookings-trend-chart" class="h-64"></div>
            </x-ui.card-body>
        </x-ui.card>

        <!-- Bookings by Status Chart -->
        <x-ui.card>
            <x-ui.card-header title="Bookings by Status" subtitle="All time distribution" />
            <x-ui.card-body>
                <div id="bookings-status-chart" class="h-64"></div>
            </x-ui.card-body>
        </x-ui.card>

        <!-- Rooms by Building Chart -->
        <x-ui.card>
            <x-ui.card-header title="Rooms by Building" subtitle="Top 5 buildings" />
            <x-ui.card-body>
                <div id="rooms-building-chart" class="h-64"></div>
            </x-ui.card-body>
        </x-ui.card>

        <!-- Peak Hours Chart -->
        <x-ui.card>
            <x-ui.card-header title="Peak Booking Hours" subtitle="Distribution by hour" />
            <x-ui.card-body>
                <div id="peak-hours-chart" class="h-64"></div>
            </x-ui.card-body>
        </x-ui.card>
    </div>
    @endif

    <!-- Instructor's Course Sections -->
    @if(!$isAdmin && !empty($instructorData) && $instructorData['mySections']->isNotEmpty())
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-primary-900 mb-4">My Course Sections</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($instructorData['mySections'] as $section)
                <x-ui.card class="card-interactive">
                    <x-ui.card-body>
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <p class="font-semibold text-primary-900">{{ $section->course->code }}</p>
                                <p class="text-sm text-primary-600">{{ $section->course->name }}</p>
                            </div>
                            <x-ui.badge variant="{{ $section->is_lab ? 'warning' : 'primary' }}">
                                {{ $section->is_lab ? 'Lab' : 'Lecture' }}
                            </x-ui.badge>
                        </div>
                        <div class="space-y-1 text-sm text-primary-500">
                            <p>Section: {{ $section->section_code }}</p>
                            <p>Capacity: {{ $section->capacity }} students</p>
                            @if($section->term)
                                <p>Term: {{ $section->term->name }}</p>
                            @endif
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Today's Schedule -->
        <x-ui.card>
            <x-ui.card-header title="Today's Schedule" subtitle="{{ now()->format('l, F j, Y') }}" />
            <x-ui.card-body class="p-0">
                @if($todayBookings->isEmpty())
                    <div class="p-6 text-center">
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <x-heroicon-o-calendar class="w-6 h-6 text-primary-500" />
                        </div>
                        <p class="text-primary-600">No bookings scheduled for today</p>
                        <a href="/bookings/create" class="btn btn-primary btn-sm mt-3">Book a Room</a>
                    </div>
                @else
                    <div class="divide-y divide-primary-100">
                        @foreach($todayBookings as $booking)
                            <div class="flex items-center gap-4 p-4 hover:bg-primary-50 transition-colors">
                                <div class="w-1 h-12 bg-primary-500 rounded-full"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-primary-900 truncate">{{ $booking->title }}</p>
                                    <p class="text-sm text-primary-500">
                                        {{ $booking->room?->name }} • 
                                        {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                    </p>
                                </div>
                                <x-ui.badge variant="success">Confirmed</x-ui.badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card-body>
        </x-ui.card>

        <!-- Upcoming Bookings -->
        <x-ui.card>
            <x-ui.card-header title="Upcoming Bookings" subtitle="Next 5 scheduled" />
            <x-ui.card-body class="p-0">
                @if($upcomingBookings->isEmpty())
                    <div class="p-6 text-center">
                        <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <x-heroicon-o-clock class="w-6 h-6 text-primary-500" />
                        </div>
                        <p class="text-primary-600">No upcoming bookings</p>
                        <a href="/schedule" class="btn btn-outline btn-sm mt-3">View Schedule</a>
                    </div>
                @else
                    <div class="divide-y divide-primary-100">
                        @foreach($upcomingBookings as $booking)
                            <div class="flex items-center gap-4 p-4 hover:bg-primary-50 transition-colors">
                                <div class="text-center min-w-[50px]">
                                    <p class="text-xs text-primary-500 uppercase">{{ $booking->start_time->format('M') }}</p>
                                    <p class="text-xl font-bold text-primary-900">{{ $booking->start_time->format('d') }}</p>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-primary-900 truncate">{{ $booking->title }}</p>
                                    <p class="text-sm text-primary-500">
                                        {{ $booking->room?->name }} • {{ $booking->start_time->format('g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card-body>
        </x-ui.card>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6">
        <h2 class="text-lg font-semibold text-primary-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="/bookings/create" class="card quick-action-card">
                <div class="card-body text-center py-6">
                    <div class="action-icon w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <x-heroicon-o-plus class="w-6 h-6 text-primary-600" />
                    </div>
                    <p class="font-medium text-primary-900">New Booking</p>
                </div>
            </a>

            <a href="/schedule" class="card quick-action-card">
                <div class="card-body text-center py-6">
                    <div class="action-icon w-12 h-12 bg-primary-200 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <x-heroicon-o-calendar class="w-6 h-6 text-primary-700" />
                    </div>
                    <p class="font-medium text-primary-900">View Schedule</p>
                </div>
            </a>

            <a href="/rooms" class="card quick-action-card">
                <div class="card-body text-center py-6">
                    <div class="action-icon w-12 h-12 bg-primary-300 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <x-heroicon-o-building-office class="w-6 h-6 text-primary-800" />
                    </div>
                    <p class="font-medium text-primary-900">Browse Rooms</p>
                </div>
            </a>

            <a href="/bookings" class="card quick-action-card">
                <div class="card-body text-center py-6">
                    <div class="action-icon w-12 h-12 bg-primary-400 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <x-heroicon-o-list-bullet class="w-6 h-6 text-primary-900" />
                    </div>
                    <p class="font-medium text-primary-900">My Bookings</p>
                </div>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:navigated', async () => {
        const chartData = @json($chartData);
        const isAdmin = @json($isAdmin);
        
        // Dynamically load ApexCharts only when needed
        try {
            await window.loadApexCharts();
        } catch (error) {
            console.error('Failed to load ApexCharts:', error);
            return;
        }

        // Fixed semantic colors for status chart
        const successColor = '#22c55e';
        const warningColor = '#f59e0b';
        const dangerColor = '#ef4444';
        
        // Store chart instances
        const charts = {};

        function getColor(varName, fallback) {
            const value = getComputedStyle(document.documentElement).getPropertyValue(varName).trim();
            return value || fallback;
        }
        
        function getThemeColors() {
            return {
                primary: getColor('--color-primary-500', '#be123c'),
                primaryLight: getColor('--color-primary-400', '#e11d48'),
                primaryDark: getColor('--color-primary-600', '#9f1239'),
                grid: getColor('--color-primary-200', '#e5e7eb'),
                label: getColor('--color-primary-500', '#6b7280'),
            };
        }
        
        function initCharts() {
            const colors = getThemeColors();
            
            const baseChartOptions = {
                chart: {
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                },
                colors: [colors.primary],
                grid: {
                    borderColor: colors.grid,
                    strokeDashArray: 4,
                },
                tooltip: {
                    theme: 'light',
                },
            };

            if (isAdmin && chartData && chartData.bookingsByDay) {
                // Bookings Trend Chart (Area)
                const trendEl = document.querySelector('#bookings-trend-chart');
                if (trendEl) {
                    charts.trend = new ApexCharts(trendEl, {
                        ...baseChartOptions,
                        chart: { ...baseChartOptions.chart, type: 'area', height: 256 },
                        series: [{ name: 'Bookings', data: chartData.bookingsByDay.map(d => d.count) }],
                        xaxis: {
                            categories: chartData.bookingsByDay.map(d => d.date),
                            labels: { style: { colors: colors.label } },
                        },
                        yaxis: { labels: { style: { colors: colors.label } } },
                        fill: {
                            type: 'gradient',
                            gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1 },
                        },
                        stroke: { curve: 'smooth', width: 2 },
                        dataLabels: { enabled: false },
                    });
                    charts.trend.render();
                }

                // Bookings by Status Chart (Donut)
                if (chartData.bookingsByStatus) {
                    const statusEl = document.querySelector('#bookings-status-chart');
                    if (statusEl) {
                        charts.status = new ApexCharts(statusEl, {
                            ...baseChartOptions,
                            chart: { ...baseChartOptions.chart, type: 'donut', height: 256 },
                            series: chartData.bookingsByStatus.values,
                            labels: chartData.bookingsByStatus.labels,
                            colors: [successColor, warningColor, dangerColor],
                            legend: { position: 'bottom', labels: { colors: colors.label } },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '70%',
                                        labels: { show: true, total: { show: true, label: 'Total', color: colors.label } },
                                    },
                                },
                            },
                            dataLabels: { enabled: false },
                        });
                        charts.status.render();
                    }
                }

                // Rooms by Building Chart (Bar)
                if (chartData.roomsByBuilding && chartData.roomsByBuilding.labels.length > 0) {
                    const buildingEl = document.querySelector('#rooms-building-chart');
                    if (buildingEl) {
                        charts.building = new ApexCharts(buildingEl, {
                            ...baseChartOptions,
                            chart: { ...baseChartOptions.chart, type: 'bar', height: 256 },
                            series: [{ name: 'Rooms', data: chartData.roomsByBuilding.values }],
                            xaxis: {
                                categories: chartData.roomsByBuilding.labels,
                                labels: { style: { colors: colors.label } },
                            },
                            yaxis: { labels: { style: { colors: colors.label } } },
                            plotOptions: { bar: { borderRadius: 4, horizontal: true } },
                            dataLabels: { enabled: false },
                        });
                        charts.building.render();
                    }
                }

                // Peak Hours Chart (Bar)
                if (chartData.bookingsByHour) {
                    const hoursEl = document.querySelector('#peak-hours-chart');
                    if (hoursEl) {
                        charts.hours = new ApexCharts(hoursEl, {
                            ...baseChartOptions,
                            chart: { ...baseChartOptions.chart, type: 'bar', height: 256 },
                            series: [{ name: 'Bookings', data: chartData.bookingsByHour.map(d => d.count) }],
                            xaxis: {
                                categories: chartData.bookingsByHour.map(d => d.hour),
                                labels: { style: { colors: colors.label }, rotate: -45 },
                            },
                            yaxis: { labels: { style: { colors: colors.label } } },
                            plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' } },
                            dataLabels: { enabled: false },
                        });
                        charts.hours.render();
                    }
                }
            }

            // Instructor chart
            if (!isAdmin && chartData && chartData.bookingsByDay) {
                const instructorTrendEl = document.querySelector('#instructor-bookings-chart');
                if (instructorTrendEl) {
                    charts.instructorTrend = new ApexCharts(instructorTrendEl, {
                        ...baseChartOptions,
                        chart: { ...baseChartOptions.chart, type: 'area', height: 256 },
                        series: [{ name: 'My Bookings', data: chartData.bookingsByDay.map(d => d.count) }],
                        xaxis: {
                            categories: chartData.bookingsByDay.map(d => d.date),
                            labels: { style: { colors: colors.label } },
                        },
                        yaxis: { labels: { style: { colors: colors.label } } },
                        fill: {
                            type: 'gradient',
                            gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1 },
                        },
                        stroke: { curve: 'smooth', width: 2 },
                        dataLabels: { enabled: false },
                    });
                    charts.instructorTrend.render();
                }
            }
        }
        
        function updateChartsTheme() {
            const colors = getThemeColors();
            
            // Update each chart with new theme colors
            if (charts.trend) {
                charts.trend.updateOptions({
                    colors: [colors.primary],
                    grid: { borderColor: colors.grid },
                    xaxis: { labels: { style: { colors: colors.label } } },
                    yaxis: { labels: { style: { colors: colors.label } } },
                });
            }
            
            if (charts.status) {
                charts.status.updateOptions({
                    grid: { borderColor: colors.grid },
                    legend: { labels: { colors: colors.label } },
                    plotOptions: {
                        pie: {
                            donut: {
                                labels: { total: { color: colors.label } },
                            },
                        },
                    },
                });
            }
            
            if (charts.building) {
                charts.building.updateOptions({
                    colors: [colors.primary],
                    grid: { borderColor: colors.grid },
                    xaxis: { labels: { style: { colors: colors.label } } },
                    yaxis: { labels: { style: { colors: colors.label } } },
                });
            }
            
            if (charts.hours) {
                charts.hours.updateOptions({
                    colors: [colors.primary],
                    grid: { borderColor: colors.grid },
                    xaxis: { labels: { style: { colors: colors.label } } },
                    yaxis: { labels: { style: { colors: colors.label } } },
                });
            }
            
            if (charts.instructorTrend) {
                charts.instructorTrend.updateOptions({
                    colors: [colors.primary],
                    grid: { borderColor: colors.grid },
                    xaxis: { labels: { style: { colors: colors.label } } },
                    yaxis: { labels: { style: { colors: colors.label } } },
                });
            }
        }

        // Initialize
        initCharts();
        
        // Listen for theme changes
        const handleThemeChange = () => {
            setTimeout(updateChartsTheme, 50);
        };

        window.addEventListener('theme-changed', handleThemeChange);

        // Cleanup when navigating away
        document.addEventListener('livewire:navigating', () => {
            window.removeEventListener('theme-changed', handleThemeChange);
        }, { once: true });
    }, { once: true }); // Ensure this listener runs only once per script execution (which happens per navigation if script changes)
</script>
@endpush

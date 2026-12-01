<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use App\Models\BookingSeries;
use App\Models\Building;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Room;
use App\Models\Term;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Dashboard']]])]
#[Title('Dashboard - RSS')]
class Index extends Component
{
    public function render()
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();

        // Get today's and upcoming bookings in a single query with conditional counts
        $todayBookings = Booking::where('user_id', $user->id)
            ->whereDate('start_time', today())
            ->where('status', 'confirmed')
            ->with(['room', 'courseSection.course'])
            ->orderBy('start_time')
            ->get();

        $upcomingBookings = Booking::where('user_id', $user->id)
            ->where('start_time', '>', now())
            ->where('status', 'confirmed')
            ->with(['room', 'courseSection.course'])
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        // Get user's booking stats in a single query
        $userStats = DB::table('bookings')
            ->where('user_id', $user->id)
            ->selectRaw("
                COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as total_confirmed,
                COUNT(CASE WHEN status = 'confirmed' AND start_time BETWEEN ? AND ? THEN 1 END) as this_week
            ", [now()->startOfWeek(), now()->endOfWeek()])
            ->first();

        $myBookingsCount = $userStats->total_confirmed ?? 0;

        $mySeriesCount = BookingSeries::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        // Admin-only stats and chart data
        $adminStats = [];
        $chartData = [];

        if ($isAdmin) {
            // Combine all admin counts into a single query using subqueries
            $adminStats = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM users WHERE deleted_at IS NULL) as total_users,
                    (SELECT COUNT(*) FROM rooms WHERE is_active = true AND deleted_at IS NULL) as total_rooms,
                    (SELECT COUNT(*) FROM buildings WHERE deleted_at IS NULL) as total_buildings,
                    (SELECT COUNT(*) FROM courses WHERE deleted_at IS NULL) as total_courses,
                    (SELECT COUNT(*) FROM bookings WHERE status = 'confirmed' AND deleted_at IS NULL) as total_bookings,
                    (SELECT COUNT(*) FROM bookings WHERE status = 'pending' AND deleted_at IS NULL) as pending_bookings
            ");

            $adminStats = [
                'totalUsers' => $adminStats->total_users ?? 0,
                'totalRooms' => $adminStats->total_rooms ?? 0,
                'totalBuildings' => $adminStats->total_buildings ?? 0,
                'totalCourses' => $adminStats->total_courses ?? 0,
                'totalBookings' => $adminStats->total_bookings ?? 0,
                'pendingBookings' => $adminStats->pending_bookings ?? 0,
            ];

            // Bookings by day (last 7 days) + status counts in one query
            $bookingStats = Booking::selectRaw("
                    DATE(start_time) as date,
                    COUNT(*) as count,
                    COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed_count,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_count
                ")
                ->where('start_time', '>=', now()->subDays(6)->startOfDay())
                ->where('start_time', '<=', now()->endOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $last7Days = collect();
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $last7Days->push([
                    'date' => Carbon::parse($date)->format('M d'),
                    'count' => $bookingStats->get($date)?->count ?? 0,
                ]);
            }

            // Get all-time status counts in a single query
            $statusCounts = Booking::selectRaw("
                    COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled
                ")
                ->first();

            // Room utilization by building
            $roomsByBuilding = Room::select('buildings.name', DB::raw('COUNT(rooms.id) as count'))
                ->join('buildings', 'rooms.building_id', '=', 'buildings.id')
                ->where('rooms.is_active', true)
                ->groupBy('buildings.name')
                ->orderByDesc('count')
                ->limit(5)
                ->get();

            // Bookings by hour of day
            $bookingsByHourRaw = Booking::select(
                DB::raw('EXTRACT(HOUR FROM start_time) as hour'),
                DB::raw('COUNT(*) as count')
            )
                ->where('status', 'confirmed')
                ->groupBy('hour')
                ->orderBy('hour')
                ->get()
                ->keyBy(fn($row) => (int) $row->hour);

            $hourlyData = [];
            for ($h = 7; $h <= 21; $h++) {
                $hourlyData[] = [
                    'hour' => sprintf('%02d:00', $h),
                    'count' => $bookingsByHourRaw->get($h)?->count ?? 0,
                ];
            }

            $chartData = [
                'bookingsByDay' => $last7Days->toArray(),
                'bookingsByStatus' => [
                    'labels' => ['Confirmed', 'Pending', 'Cancelled'],
                    'values' => [
                        $statusCounts->confirmed ?? 0,
                        $statusCounts->pending ?? 0,
                        $statusCounts->cancelled ?? 0,
                    ],
                ],
                'roomsByBuilding' => [
                    'labels' => $roomsByBuilding->pluck('name')->toArray(),
                    'values' => $roomsByBuilding->pluck('count')->toArray(),
                ],
                'bookingsByHour' => $hourlyData,
            ];
        }

        // Instructor-specific data
        $instructorData = [];
        if (! $isAdmin) {
            // Get active term
            $activeTerm = Term::where('is_active', true)->first();

            // Get instructor's course sections for active term
            $mySections = CourseSection::where('instructor_id', $user->id)
                ->when($activeTerm, fn ($q) => $q->where('term_id', $activeTerm->id))
                ->with(['course', 'term'])
                ->get();

            // My bookings by day (last 7 days)
            $myBookingsByDay = Booking::select(
                DB::raw('DATE(start_time) as date'),
                DB::raw('COUNT(*) as count')
            )
                ->where('user_id', $user->id)
                ->where('start_time', '>=', now()->subDays(6)->startOfDay())
                ->where('start_time', '<=', now()->endOfDay())
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $myLast7Days = collect();
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $myLast7Days->push([
                    'date' => Carbon::parse($date)->format('M d'),
                    'count' => $myBookingsByDay->get($date)?->count ?? 0,
                ]);
            }

            $instructorData = [
                'activeTerm' => $activeTerm,
                'mySections' => $mySections,
                'mySectionsCount' => $mySections->count(),
                'thisWeekBookings' => $userStats->this_week ?? 0,
            ];

            $chartData = [
                'bookingsByDay' => $myLast7Days->toArray(),
            ];
        }

        return view('livewire.dashboard.index', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'todayBookings' => $todayBookings,
            'upcomingBookings' => $upcomingBookings,
            'myBookingsCount' => $myBookingsCount,
            'mySeriesCount' => $mySeriesCount,
            'adminStats' => $adminStats,
            'instructorData' => $instructorData,
            'chartData' => $chartData,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\CourseSection;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates sample bookings. Safe for production - uses updateOrCreate
     * and deterministic data (no Faker dependency).
     */
    public function run(): void
    {
        $this->setAuditUser();
        $this->seedCourseSectionBookings();
        $this->seedStandaloneBookings();
    }

    private function setAuditUser(): void
    {
        $admin = User::where('role', UserRole::Admin)->first();
        if ($admin && DB::connection()->getDriverName() === 'pgsql') {
            DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$admin->id]);
        }
    }

    private function seedCourseSectionBookings(): void
    {
        $rooms = Room::active()->get();
        $instructors = User::where('role', UserRole::Instructor)->get();
        $courseSections = CourseSection::with('course', 'instructor')->get();

        if ($rooms->isEmpty() || $instructors->isEmpty() || $courseSections->isEmpty()) {
            $this->command->warn('Missing required data for course section bookings.');
            return;
        }

        $dayMap = [
            'Monday' => Carbon::now()->startOfWeek(),
            'Tuesday' => Carbon::now()->startOfWeek()->addDay(),
            'Wednesday' => Carbon::now()->startOfWeek()->addDays(2),
            'Thursday' => Carbon::now()->startOfWeek()->addDays(3),
            'Friday' => Carbon::now()->startOfWeek()->addDays(4),
        ];

        $bookingsCreated = 0;
        $roomIndex = 0;

        foreach ($courseSections->take(10) as $section) {
            $room = $rooms[$roomIndex % $rooms->count()];
            $roomIndex++;
            
            $instructor = $section->instructor ?? $instructors->first();
            $meetingPattern = $section->meeting_pattern;

            if (!$meetingPattern) {
                continue;
            }

            foreach ($meetingPattern['days'] ?? [] as $day) {
                if (!isset($dayMap[$day])) {
                    continue;
                }

                $date = $dayMap[$day]->copy();
                $times = explode('-', $meetingPattern['time'] ?? '09:00-10:00');
                
                $startTime = Carbon::parse($date->format('Y-m-d') . ' ' . $times[0]);
                $endTime = Carbon::parse($date->format('Y-m-d') . ' ' . $times[1]);

                if ($startTime->isPast() && !$startTime->isToday()) {
                    continue;
                }

                Booking::updateOrCreate(
                    [
                        'room_id' => $room->id,
                        'course_section_id' => $section->id,
                        'start_time' => $startTime,
                    ],
                    [
                        'user_id' => $instructor->id,
                        'title' => $section->course->name . ' - Section ' . $section->section_code,
                        'end_time' => $endTime,
                        'status' => BookingStatus::Confirmed,
                        'is_approved' => true,
                        'notes' => 'Regular class session',
                        'created_by' => $instructor->id,
                    ]
                );
                $bookingsCreated++;
            }
        }

        $this->command->info("Course section bookings seeded: {$bookingsCreated}");
    }

    private function seedStandaloneBookings(): void
    {
        $rooms = Room::active()->get();
        $instructors = User::where('role', UserRole::Instructor)->get();

        if ($rooms->isEmpty() || $instructors->isEmpty()) {
            return;
        }

        $standaloneBookings = [
            'Department Meeting',
            'Faculty Workshop',
            'Student Presentation',
            'Research Group Meeting',
            'Office Hours',
            'Exam Review Session',
        ];

        $statuses = [BookingStatus::Confirmed, BookingStatus::Pending];
        $bookingsCreated = 0;

        for ($i = 0; $i < 10; $i++) {
            $instructorIndex = $i % $instructors->count();
            $roomIndex = $i % $rooms->count();
            $titleIndex = $i % count($standaloneBookings);
            $statusIndex = $i % count($statuses);

            $instructor = $instructors[$instructorIndex];
            $room = $rooms[$roomIndex];
            $date = Carbon::now()->addDays($i + 1);
            $hour = 9 + ($i % 8); // Hours 9-16

            $startTime = $date->copy()->setHour($hour)->setMinute(0)->setSecond(0);
            $endTime = $startTime->copy()->addHours(1 + ($i % 2));

            Booking::updateOrCreate(
                [
                    'room_id' => $room->id,
                    'start_time' => $startTime,
                    'title' => $standaloneBookings[$titleIndex],
                ],
                [
                    'user_id' => $instructor->id,
                    'end_time' => $endTime,
                    'status' => $statuses[$statusIndex],
                    'is_approved' => true,
                    'notes' => null,
                    'created_by' => $instructor->id,
                ]
            );
            $bookingsCreated++;
        }

        $this->command->info("Standalone bookings seeded: {$bookingsCreated}");
    }
}

<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates sample course sections. Safe for production - uses updateOrCreate
     * and deterministic data (no Faker dependency).
     */
    public function run(): void
    {
        $activeTerm = Term::where('is_active', true)->first();
        $instructors = User::where('role', UserRole::Instructor)->get();
        $courses = Course::all();

        if (!$activeTerm) {
            $this->command->warn('No active term found. Skipping course section seeding.');
            return;
        }

        if ($instructors->isEmpty()) {
            $this->command->warn('No instructors found. Skipping course section seeding.');
            return;
        }

        if ($courses->isEmpty()) {
            $this->command->warn('No courses found. Skipping course section seeding.');
            return;
        }

        $meetingPatterns = [
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '09:00-09:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '10:00-10:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '11:00-11:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '13:00-13:50'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '09:00-10:15'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '10:30-11:45'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '13:00-14:15'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '14:30-15:45'],
        ];

        $sectionCodes = ['A', 'B', 'C'];
        $capacities = [25, 30, 35, 40];
        $patternIndex = 0;
        $sectionsCreated = 0;

        foreach ($courses as $course) {
            // Create 1-2 sections per course (deterministic based on course id)
            $numSections = ($course->id % 2) + 1;

            for ($i = 0; $i < $numSections; $i++) {
                // Use deterministic selection based on indices to avoid randomness
                $instructorIndex = ($course->id + $i) % $instructors->count();
                $capacityIndex = ($course->id + $i) % count($capacities);
                $patternIdx = $patternIndex % count($meetingPatterns);

                CourseSection::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'term_id' => $activeTerm->id,
                        'section_code' => $sectionCodes[$i],
                    ],
                    [
                        'instructor_id' => $instructors[$instructorIndex]->id,
                        'capacity' => $capacities[$capacityIndex],
                        'meeting_pattern' => $meetingPatterns[$patternIdx],
                        'status' => 'active',
                        'is_lab' => str_contains($course->name, 'Lab') || (str_contains($course->code, '101') && $i === 0),
                    ]
                );

                $patternIndex++;
                $sectionsCreated++;
            }
        }

        $this->command->info("Course sections seeded: {$sectionsCreated}");
    }
}

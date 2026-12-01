<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CourseSection>
 */
class CourseSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sectionCodes = ['A', 'B', 'C', 'D', 'E', 'F'];

        return [
            'course_id' => Course::factory(),
            'term_id' => Term::factory(),
            'section_code' => fake()->randomElement($sectionCodes),
            'instructor_id' => User::factory()->instructor(),
            'capacity' => fake()->randomElement([25, 30, 35, 40, 50]),
            'meeting_pattern' => $this->generateMeetingPattern(),
            'status' => 'active',
            'is_lab' => fake()->boolean(20),
        ];
    }

    /**
     * Generate a realistic meeting pattern.
     */
    protected function generateMeetingPattern(): array
    {
        $patterns = [
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '09:00-09:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '10:00-10:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '11:00-11:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '13:00-13:50'],
            ['days' => ['Monday', 'Wednesday', 'Friday'], 'time' => '14:00-14:50'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '09:00-10:15'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '10:30-11:45'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '13:00-14:15'],
            ['days' => ['Tuesday', 'Thursday'], 'time' => '14:30-15:45'],
        ];

        return fake()->randomElement($patterns);
    }

    /**
     * Indicate that the section is a lab.
     */
    public function lab(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_lab' => true,
            'capacity' => fake()->randomElement([20, 25, 30]),
        ]);
    }

    /**
     * Indicate that the section is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}

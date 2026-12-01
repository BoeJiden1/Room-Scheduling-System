<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = [
            'CS' => 'Computer Science',
            'MATH' => 'Mathematics',
            'PHYS' => 'Physics',
            'ENG' => 'Engineering',
            'BUS' => 'Business',
            'ARTS' => 'Arts',
            'BIO' => 'Biology',
            'CHEM' => 'Chemistry',
        ];

        $deptCode = fake()->randomElement(array_keys($departments));
        $courseNumber = fake()->numberBetween(100, 499);

        $courseNames = [
            'CS' => ['Introduction to Programming', 'Data Structures', 'Algorithms', 'Database Systems', 'Web Development', 'Machine Learning'],
            'MATH' => ['Calculus I', 'Calculus II', 'Linear Algebra', 'Discrete Mathematics', 'Statistics', 'Differential Equations'],
            'PHYS' => ['Physics I', 'Physics II', 'Quantum Mechanics', 'Thermodynamics', 'Optics', 'Electromagnetism'],
            'ENG' => ['Engineering Fundamentals', 'Mechanics', 'Circuit Analysis', 'Materials Science', 'Fluid Dynamics'],
            'BUS' => ['Business Fundamentals', 'Marketing', 'Finance', 'Management', 'Accounting', 'Economics'],
            'ARTS' => ['Art History', 'Drawing', 'Painting', 'Sculpture', 'Digital Art', 'Photography'],
            'BIO' => ['Biology I', 'Biology II', 'Genetics', 'Ecology', 'Microbiology', 'Biochemistry'],
            'CHEM' => ['Chemistry I', 'Chemistry II', 'Organic Chemistry', 'Inorganic Chemistry', 'Physical Chemistry'],
        ];

        return [
            'code' => $deptCode . $courseNumber,
            'name' => fake()->randomElement($courseNames[$deptCode]),
            'units' => fake()->randomElement([3, 4]),
            'description' => fake()->optional()->paragraph(),
            'department_id' => null, // Will be assigned by seeder
        ];
    }
}

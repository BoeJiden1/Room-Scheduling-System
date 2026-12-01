<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Production-safe: Uses updateOrCreate to prevent duplicates.
     */
    public function run(): void
    {
        $departments = Department::all()->keyBy('code');

        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Skipping course seeding.');
            return;
        }

        $courses = [
            // Computer Science
            ['code' => 'CS101', 'name' => 'Introduction to Programming', 'units' => 3, 'department_code' => 'CS', 'description' => 'Fundamentals of programming using Python.'],
            ['code' => 'CS201', 'name' => 'Data Structures', 'units' => 3, 'department_code' => 'CS', 'description' => 'Arrays, linked lists, trees, graphs, and algorithms.'],
            ['code' => 'CS301', 'name' => 'Database Systems', 'units' => 3, 'department_code' => 'CS', 'description' => 'Relational databases, SQL, and database design.'],
            ['code' => 'CS401', 'name' => 'Machine Learning', 'units' => 4, 'department_code' => 'CS', 'description' => 'Introduction to machine learning algorithms and applications.'],

            // Mathematics
            ['code' => 'MATH101', 'name' => 'Calculus I', 'units' => 4, 'department_code' => 'MATH', 'description' => 'Limits, derivatives, and integrals.'],
            ['code' => 'MATH102', 'name' => 'Calculus II', 'units' => 4, 'department_code' => 'MATH', 'description' => 'Integration techniques and series.'],
            ['code' => 'MATH201', 'name' => 'Linear Algebra', 'units' => 3, 'department_code' => 'MATH', 'description' => 'Vectors, matrices, and linear transformations.'],
            ['code' => 'MATH301', 'name' => 'Discrete Mathematics', 'units' => 3, 'department_code' => 'MATH', 'description' => 'Logic, sets, relations, and graph theory.'],

            // Physics
            ['code' => 'PHYS101', 'name' => 'Physics I', 'units' => 4, 'department_code' => 'PHYS', 'description' => 'Mechanics, waves, and thermodynamics.'],
            ['code' => 'PHYS102', 'name' => 'Physics II', 'units' => 4, 'department_code' => 'PHYS', 'description' => 'Electricity, magnetism, and optics.'],

            // Business Administration
            ['code' => 'BA101', 'name' => 'Introduction to Business', 'units' => 3, 'department_code' => 'BA', 'description' => 'Overview of business concepts and practices.'],
            ['code' => 'BA201', 'name' => 'Principles of Marketing', 'units' => 3, 'department_code' => 'BA', 'description' => 'Marketing strategies and consumer behavior.'],
            ['code' => 'BA301', 'name' => 'Financial Accounting', 'units' => 3, 'department_code' => 'BA', 'description' => 'Fundamentals of accounting and financial statements.'],

            // Engineering
            ['code' => 'ENGR101', 'name' => 'Engineering Fundamentals', 'units' => 3, 'department_code' => 'ENGR', 'description' => 'Introduction to engineering principles.'],
            ['code' => 'ENGR201', 'name' => 'Circuit Analysis', 'units' => 4, 'department_code' => 'ENGR', 'description' => 'DC and AC circuit analysis techniques.'],
        ];

        $seededCount = 0;
        foreach ($courses as $courseData) {
            $deptCode = $courseData['department_code'];
            unset($courseData['department_code']);

            if (!isset($departments[$deptCode])) {
                $this->command->warn("Department {$deptCode} not found. Skipping course {$courseData['code']}.");
                continue;
            }

            $courseData['department_id'] = $departments[$deptCode]->id;
            
            Course::updateOrCreate(
                ['code' => $courseData['code']],
                $courseData
            );
            $seededCount++;
        }

        $this->command->info("Courses seeded: {$seededCount}");
    }
}

<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Production-safe: Uses updateOrCreate to prevent duplicates.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Computer Science', 'code' => 'CS', 'description' => 'Department of Computer Science and Information Systems'],
            ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Department of Information Technology'],
            ['name' => 'Mathematics', 'code' => 'MATH', 'description' => 'Department of Mathematics and Statistics'],
            ['name' => 'Physics', 'code' => 'PHYS', 'description' => 'Department of Physics'],
            ['name' => 'Chemistry', 'code' => 'CHEM', 'description' => 'Department of Chemistry'],
            ['name' => 'Biology', 'code' => 'BIO', 'description' => 'Department of Biological Sciences'],
            ['name' => 'Engineering', 'code' => 'ENGR', 'description' => 'Department of Engineering'],
            ['name' => 'Business Administration', 'code' => 'BA', 'description' => 'Department of Business Administration'],
            ['name' => 'Economics', 'code' => 'ECON', 'description' => 'Department of Economics'],
            ['name' => 'Psychology', 'code' => 'PSYCH', 'description' => 'Department of Psychology'],
            ['name' => 'English', 'code' => 'ENG', 'description' => 'Department of English and Literature'],
            ['name' => 'History', 'code' => 'HIST', 'description' => 'Department of History'],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['code' => $department['code']],
                $department
            );
        }

        $this->command->info('Departments seeded: ' . count($departments));
    }
}

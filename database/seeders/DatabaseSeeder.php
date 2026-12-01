<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * Production-safe seeders are always run.
     * Test data seeders only run in local/development/testing environments.
     */
    public function run(): void
    {
        // Core data seeders - safe for production
        $this->call([
            DepartmentSeeder::class,
            UserSeeder::class,
            BuildingSeeder::class,
            RoomSeeder::class,
            TermSeeder::class,
            CourseSeeder::class,
        ]);

        // Sample data seeders - can be enabled via SEED_SAMPLE_DATA env variable
        $seedSampleData = env('SEED_SAMPLE_DATA', false);

        if ($seedSampleData || !app()->environment('production')) {
            $this->command->info('Seeding sample data...');

            $this->call([
                CourseSectionSeeder::class,
                BookingSeeder::class,
            ]);
        } else {
            $this->command->info('Skipping sample data seeders. Set SEED_SAMPLE_DATA=true to enable.');
        }
    }
}

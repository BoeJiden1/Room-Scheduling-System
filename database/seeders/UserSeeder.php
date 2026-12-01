<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user - production safe
        // Password should be set via ADMIN_PASSWORD env variable in production
        $adminPassword = env('ADMIN_PASSWORD', 'password');
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'first_name' => 'Admin',
                'middle_name' => null,
                'last_name' => 'User',
                'password' => Hash::make($adminPassword),
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'department_id' => null,
            ]
        );

        $this->command->info("Admin user created/updated: {$adminEmail}");

        // Create instructor user - production safe
        $instructorPassword = env('INSTRUCTOR_PASSWORD', 'password');
        $instructorEmail = env('INSTRUCTOR_EMAIL', 'instructor@example.com');
        $csDept = Department::where('code', 'CS')->first();

        User::updateOrCreate(
            ['email' => $instructorEmail],
            [
                'first_name' => 'Default',
                'middle_name' => null,
                'last_name' => 'Instructor',
                'password' => Hash::make($instructorPassword),
                'role' => UserRole::Instructor,
                'status' => UserStatus::Active,
                'department_id' => $csDept?->id,
            ]
        );

        $this->command->info("Instructor user created/updated: {$instructorEmail}");

        // Only create test users in non-production environments and if Faker is available
        if ($this->canSeedTestData()) {
            $this->seedTestUsers();
        } else {
            $this->command->info('Skipping test users (production environment or Faker not available).');
        }
    }

    /**
     * Check if we can seed test data (non-production + Faker available).
     */
    private function canSeedTestData(): bool
    {
        // Check environment
        if (app()->environment('production')) {
            return false;
        }

        // Check if Faker is available (it's a dev dependency)
        if (!class_exists(\Faker\Factory::class)) {
            return false;
        }

        return true;
    }

    /**
     * Seed test users for development/testing environments.
     */
    private function seedTestUsers(): void
    {
        $departments = Department::all();

        // Create additional instructors with random departments
        User::factory(10)->instructor()->create()->each(function ($user) use ($departments) {
            $user->update(['department_id' => $departments->random()->id]);
        });

        $this->command->info('Test users created.');
    }
}

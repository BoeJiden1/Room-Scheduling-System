<?php

namespace Database\Seeders;

use App\Models\Term;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Production-safe: Uses updateOrCreate and generates dynamic dates
     * based on current year to avoid stale data.
     */
    public function run(): void
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // Determine which term should be active based on current date
        // Fall: Aug-Dec, Spring: Jan-May
        $isSpring = $currentMonth >= 1 && $currentMonth <= 5;
        $isFall = $currentMonth >= 8 && $currentMonth <= 12;

        $terms = [
            // Previous academic year
            [
                'name' => 'Fall ' . ($currentYear - 1),
                'start_date' => Carbon::create($currentYear - 1, 8, 15)->format('Y-m-d'),
                'end_date' => Carbon::create($currentYear - 1, 12, 15)->format('Y-m-d'),
                'is_active' => false,
                'academic_year' => ($currentYear - 1) . '-' . $currentYear,
            ],
            [
                'name' => 'Spring ' . $currentYear,
                'start_date' => Carbon::create($currentYear, 1, 10)->format('Y-m-d'),
                'end_date' => Carbon::create($currentYear, 5, 10)->format('Y-m-d'),
                'is_active' => $isSpring,
                'academic_year' => ($currentYear - 1) . '-' . $currentYear,
            ],
            // Current/Next academic year
            [
                'name' => 'Fall ' . $currentYear,
                'start_date' => Carbon::create($currentYear, 8, 15)->format('Y-m-d'),
                'end_date' => Carbon::create($currentYear, 12, 15)->format('Y-m-d'),
                'is_active' => $isFall,
                'academic_year' => $currentYear . '-' . ($currentYear + 1),
            ],
            [
                'name' => 'Spring ' . ($currentYear + 1),
                'start_date' => Carbon::create($currentYear + 1, 1, 10)->format('Y-m-d'),
                'end_date' => Carbon::create($currentYear + 1, 5, 10)->format('Y-m-d'),
                'is_active' => false,
                'academic_year' => $currentYear . '-' . ($currentYear + 1),
            ],
        ];

        // If we're in summer (June-July), activate the upcoming Fall term
        if (!$isSpring && !$isFall) {
            foreach ($terms as &$term) {
                if ($term['name'] === 'Fall ' . $currentYear) {
                    $term['is_active'] = true;
                    break;
                }
            }
        }

        foreach ($terms as $term) {
            Term::updateOrCreate(
                ['name' => $term['name']],
                $term
            );
        }

        $this->command->info('Terms seeded: ' . count($terms));
    }
}

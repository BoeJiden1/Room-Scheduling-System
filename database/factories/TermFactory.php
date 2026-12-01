<?php

namespace Database\Factories;

use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Term>
 */
class TermFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = fake()->numberBetween(2024, 2026);
        $semester = fake()->randomElement(['Fall', 'Spring', 'Summer']);
        
        $startDate = match ($semester) {
            'Fall' => "{$year}-08-15",
            'Spring' => "{$year}-01-10",
            'Summer' => "{$year}-05-20",
        };
        
        $endDate = match ($semester) {
            'Fall' => "{$year}-12-15",
            'Spring' => "{$year}-05-10",
            'Summer' => "{$year}-08-10",
        };

        return [
            'name' => "{$semester} {$year}",
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => true,
            'academic_year' => $year . '-' . ($year + 1),
        ];
    }

    /**
     * Create the current term (Fall 2025).
     */
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Fall 2025',
            'start_date' => '2025-08-15',
            'end_date' => '2025-12-15',
            'is_active' => true,
            'academic_year' => '2025-2026',
        ]);
    }

    /**
     * Indicate that the term is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

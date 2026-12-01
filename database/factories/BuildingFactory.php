<?php

namespace Database\Factories;

use App\Models\Building;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Building>
 */
class BuildingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $buildingNames = [
            'Science Building',
            'Engineering Hall',
            'Arts Center',
            'Business School',
            'Technology Center',
            'Library Building',
            'Student Center',
            'Administration Building',
            'Medical Sciences',
            'Law School',
        ];

        $name = fake()->unique()->randomElement($buildingNames);
        $code = strtoupper(substr(preg_replace('/[^A-Z]/i', '', $name), 0, 3)) . fake()->numberBetween(1, 9);

        return [
            'name' => $name,
            'code' => $code,
            'description' => fake()->optional()->sentence(),
            'floors' => fake()->numberBetween(1, 10),
        ];
    }
}

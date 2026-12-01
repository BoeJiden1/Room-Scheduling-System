<?php

namespace Database\Factories;

use App\Enums\BookingFrequency;
use App\Models\BookingSeries;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BookingSeries>
 */
class BookingSeriesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('now', '+1 month');
        $endDate = fake()->dateTimeBetween($startDate, '+3 months');

        return [
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'title' => fake()->randomElement([
                'Weekly Team Meeting',
                'Staff Training Session',
                'Research Group Meeting',
                'Department Seminar',
                'Project Review',
                'Study Group',
            ]),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'start_time' => fake()->randomElement(['09:00', '10:00', '11:00', '13:00', '14:00', '15:00']),
            'end_time' => fake()->randomElement(['10:00', '11:00', '12:00', '14:00', '15:00', '16:00']),
            'frequency' => fake()->randomElement([BookingFrequency::Daily, BookingFrequency::Weekly]),
            'repeat_on' => [1, 3, 5], // Monday, Wednesday, Friday (ISO day numbers)
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Create a weekly recurring series.
     */
    public function weekly(): static
    {
        return $this->state(fn (array $attributes) => [
            'frequency' => BookingFrequency::Weekly,
            'repeat_on' => fake()->randomElements([1, 2, 3, 4, 5], fake()->numberBetween(1, 3)),
        ]);
    }

    /**
     * Create a daily recurring series.
     */
    public function daily(): static
    {
        return $this->state(fn (array $attributes) => [
            'frequency' => BookingFrequency::Daily,
            'repeat_on' => null,
        ]);
    }
}

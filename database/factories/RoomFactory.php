<?php

namespace Database\Factories;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
$roomTypes = \App\Enums\RoomType::values();
        $floor = fake()->numberBetween(1, 5);
        $roomNumber = fake()->numberBetween(100, 999);

        return [
            'name' => 'Room ' . $floor . str_pad($roomNumber, 2, '0', STR_PAD_LEFT),
            'description' => fake()->optional()->sentence(),
            'capacity' => fake()->randomElement([20, 30, 40, 50, 60, 80, 100, 150, 200]),
            'type' => fake()->randomElement($roomTypes),
            'building_id' => Building::factory(),
            'floor' => $floor,
            'resource_tags' => fake()->randomElements([
                'projector',
                'whiteboard',
                'smartboard',
                'video_conferencing',
                'air_conditioning',
                'computers',
                'lab_equipment',
                'audio_system',
            ], fake()->numberBetween(2, 5)),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the room is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Create a lecture hall.
     */
    public function lectureHall(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'lecture_hall',
            'capacity' => fake()->randomElement([100, 150, 200, 250, 300]),
            'resource_tags' => ['projector', 'audio_system', 'video_conferencing', 'air_conditioning'],
        ]);
    }

    /**
     * Create a computer lab.
     */
    public function computerLab(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'computer_lab',
            'capacity' => fake()->randomElement([20, 25, 30, 35, 40]),
            'resource_tags' => ['computers', 'projector', 'whiteboard', 'air_conditioning'],
        ]);
    }

    /**
     * Create a conference room.
     */
    public function conferenceRoom(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'conference_room',
            'capacity' => fake()->randomElement([10, 15, 20, 25]),
            'resource_tags' => ['video_conferencing', 'whiteboard', 'projector'],
        ]);
    }
}

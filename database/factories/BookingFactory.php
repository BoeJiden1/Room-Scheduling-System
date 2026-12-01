<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingSeries;
use App\Models\CourseSection;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = fake()->dateTimeBetween('now', '+1 month');
        $endTime = (clone $startTime)->modify('+' . fake()->randomElement([1, 2, 3]) . ' hours');
        $user = User::factory()->create();

        return [
            'user_id' => $user->id,
            'room_id' => Room::factory(),
            'booking_series_id' => null,
            'course_section_id' => null,
            'title' => fake()->randomElement([
                'Class Session',
                'Meeting',
                'Workshop',
                'Seminar',
                'Study Session',
                'Presentation',
                'Lab Session',
                'Office Hours',
            ]),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => BookingStatus::Confirmed,
            'is_approved' => true,
            'notes' => fake()->optional()->sentence(),
            'checked_in_at' => null,
            'checked_out_at' => null,
            'created_by' => $user->id,
        ];
    }

    /**
     * Indicate that the booking is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Pending,
            'is_approved' => false,
        ]);
    }

    /**
     * Indicate that the booking is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Confirmed,
            'is_approved' => true,
        ]);
    }

    /**
     * Indicate that the booking is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Cancelled,
        ]);
    }

    /**
     * Associate the booking with a course section.
     */
    public function forCourseSection(CourseSection $section): static
    {
        return $this->state(fn (array $attributes) => [
            'course_section_id' => $section->id,
            'user_id' => $section->instructor_id,
            'title' => $section->course->name . ' - Section ' . $section->section_code,
        ]);
    }

    /**
     * Associate the booking with a booking series.
     */
    public function forSeries(BookingSeries $series): static
    {
        return $this->state(fn (array $attributes) => [
            'booking_series_id' => $series->id,
            'user_id' => $series->user_id,
            'room_id' => $series->room_id,
            'title' => $series->title,
        ]);
    }

    /**
     * Create a booking that has been checked in.
     */
    public function checkedIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_in_at' => now(),
        ]);
    }

    /**
     * Create a booking that has been checked out.
     */
    public function checkedOut(): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_in_at' => now()->subHour(),
            'checked_out_at' => now(),
        ]);
    }
}

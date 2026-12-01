<?php

namespace App\Services;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Check if a room is available using the stored function.
     * Uses: is_room_available(p_room_id, p_start_time, p_end_time)
     */
    public function isRoomAvailable(int $roomId, Carbon|string $startTime, Carbon|string $endTime): bool
    {
        if (!$this->isPostgres()) {
            return $this->isRoomAvailableFallback($roomId, $startTime, $endTime);
        }

        $startTime = $startTime instanceof Carbon ? $startTime : Carbon::parse($startTime);
        $endTime = $endTime instanceof Carbon ? $endTime : Carbon::parse($endTime);

        $result = DB::selectOne(
            'SELECT is_room_available(?, ?, ?) as available',
            [$roomId, $startTime, $endTime]
        );

        return $result->available ?? false;
    }

    /**
     * Create a single booking using the stored procedure.
     * Uses: create_booking(...) with row-level locking for race condition prevention.
     *
     * @throws \Exception if room is not available
     */
    public function createBooking(
        int $userId,
        int $roomId,
        string $title,
        Carbon|string $startTime,
        Carbon|string $endTime,
        ?int $bookingSeriesId = null,
        ?int $courseSectionId = null,
        string $status = 'confirmed',
        bool $isApproved = true,
        ?string $notes = null
    ): void {
        $startTime = $startTime instanceof Carbon ? $startTime : Carbon::parse($startTime);
        $endTime = $endTime instanceof Carbon ? $endTime : Carbon::parse($endTime);

        if (!$this->isPostgres()) {
            $this->createBookingFallback(
                $userId, $roomId, $title, $startTime, $endTime,
                $bookingSeriesId, $courseSectionId, $status, $isApproved, $notes
            );
            return;
        }

        DB::statement(
            'CALL create_booking(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $userId,
                $roomId,
                $bookingSeriesId,
                $courseSectionId,
                $title,
                $startTime,
                $endTime,
                $status,
                $isApproved,
                $notes,
            ]
        );
    }

    /**
     * Create a recurring booking series using the stored procedure.
     * Uses: create_booking_series(...) with bulk conflict checking.
     *
     * @param array<int>|null $repeatOn Days of week for weekly frequency (1=Monday, 7=Sunday)
     * @throws \Exception if any conflicts exist
     */
    public function createBookingSeries(
        int $userId,
        int $roomId,
        string $title,
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
        string $frequency,
        ?array $repeatOn = null,
        string $status = 'active',
        ?string $notes = null
    ): void {
        if (!$this->isPostgres()) {
            throw new \Exception('Recurring booking series requires PostgreSQL database.');
        }

        DB::statement(
            'CALL create_booking_series(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $userId,
                $roomId,
                $title,
                $startDate,
                $endDate,
                $startTime,
                $endTime,
                $frequency,
                $repeatOn ? '{' . implode(',', $repeatOn) . '}' : null,
                $status,
                $notes,
            ]
        );
    }

    /**
     * Get user's schedule using the stored function.
     * Uses: get_user_schedule(p_user_id, p_start_time, p_end_time)
     *
     * @return Collection<int, object>
     */
    public function getUserSchedule(int $userId, Carbon|string $startTime, Carbon|string $endTime): Collection
    {
        $startTime = $startTime instanceof Carbon ? $startTime : Carbon::parse($startTime);
        $endTime = $endTime instanceof Carbon ? $endTime : Carbon::parse($endTime);

        if (!$this->isPostgres()) {
            return $this->getUserScheduleFallback($userId, $startTime, $endTime);
        }

        $results = DB::select(
            'SELECT * FROM get_user_schedule(?, ?, ?)',
            [$userId, $startTime, $endTime]
        );

        return collect($results)->map(function ($row) {
            $row->start_time = Carbon::parse($row->start_time);
            $row->end_time = Carbon::parse($row->end_time);
            return $row;
        });
    }

    /**
     * Get upcoming bookings for a user within a time range.
     * Convenience method that uses getUserSchedule internally.
     */
    public function getUpcomingBookings(int $userId, int $days = 7): Collection
    {
        return $this->getUserSchedule(
            $userId,
            now(),
            now()->addDays($days)->endOfDay()
        );
    }

    /**
     * Get today's bookings for a user.
     * Convenience method that uses getUserSchedule internally.
     */
    public function getTodaysBookings(int $userId): Collection
    {
        return $this->getUserSchedule(
            $userId,
            now()->startOfDay(),
            now()->endOfDay()
        );
    }

    /**
     * Check if we're using PostgreSQL.
     */
    protected function isPostgres(): bool
    {
        return DB::connection()->getDriverName() === 'pgsql';
    }

    /**
     * Fallback for is_room_available when not using PostgreSQL.
     */
    protected function isRoomAvailableFallback(int $roomId, Carbon $startTime, Carbon $endTime): bool
    {
        return !DB::table('bookings')
            ->where('room_id', $roomId)
            ->where('status', 'confirmed')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })
            ->exists();
    }

    /**
     * Fallback for create_booking when not using PostgreSQL.
     * Note: This doesn't have the same race condition protection as the stored procedure.
     */
    protected function createBookingFallback(
        int $userId,
        int $roomId,
        string $title,
        Carbon $startTime,
        Carbon $endTime,
        ?int $bookingSeriesId,
        ?int $courseSectionId,
        string $status,
        bool $isApproved,
        ?string $notes
    ): void {
        // Check availability first
        if (!$this->isRoomAvailableFallback($roomId, $startTime, $endTime)) {
            throw new \Exception("Room {$roomId} is not available between {$startTime} and {$endTime}");
        }

        DB::table('bookings')->insert([
            'user_id' => $userId,
            'room_id' => $roomId,
            'booking_series_id' => $bookingSeriesId,
            'course_section_id' => $courseSectionId,
            'title' => $title,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => $status,
            'is_approved' => $isApproved,
            'notes' => $notes,
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Fallback for get_user_schedule when not using PostgreSQL.
     */
    protected function getUserScheduleFallback(int $userId, Carbon $startTime, Carbon $endTime): Collection
    {
        return DB::table('bookings')
            ->join('rooms', 'rooms.id', '=', 'bookings.room_id')
            ->select([
                'bookings.id as booking_id',
                'bookings.title',
                'rooms.name as room_name',
                'bookings.start_time',
                'bookings.end_time',
                'bookings.status',
                'bookings.notes',
                'bookings.is_approved',
            ])
            ->where('bookings.user_id', $userId)
            ->where('bookings.start_time', '>=', $startTime)
            ->where('bookings.end_time', '<=', $endTime)
            ->whereNull('bookings.deleted_at')
            ->whereNull('rooms.deleted_at')
            ->orderBy('bookings.start_time')
            ->get()
            ->map(function ($row) {
                $row->start_time = Carbon::parse($row->start_time);
                $row->end_time = Carbon::parse($row->end_time);
                return $row;
            });
    }
}

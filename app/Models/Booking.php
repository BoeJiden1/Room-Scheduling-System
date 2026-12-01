<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Traits\SoftDeleteRestore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes, SoftDeleteRestore;

    /**
     * The relationships that should always be loaded.
     *
     * @var array<string>
     */
    protected $with = ['room', 'user'];

    /**
     * Relationships that block force delete.
     * Booking is a leaf model with no dependent records.
     */
    protected array $forceDeleteConstraints = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'booking_series_id',
        'course_section_id',
        'title',
        'start_time',
        'end_time',
        'status',
        'is_approved',
        'notes',
        'checked_in_at',
        'checked_out_at',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'status' => BookingStatus::class,
            'is_approved' => 'boolean',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the room for the booking.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the booking series if this is a recurring booking.
     */
    public function bookingSeries(): BelongsTo
    {
        return $this->belongsTo(BookingSeries::class);
    }

    /**
     * Get the course section for the booking.
     */
    public function courseSection(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class);
    }

    /**
     * Get the user who created the booking.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope a query to only include confirmed bookings.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', BookingStatus::Confirmed);
    }

    /**
     * Scope a query to only include pending bookings.
     */
    public function scopePending($query)
    {
        return $query->where('status', BookingStatus::Pending);
    }

    /**
     * Scope a query to only include upcoming bookings.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now());
    }

    /**
     * Check if the booking is part of a series.
     */
    public function isRecurring(): bool
    {
        return $this->booking_series_id !== null;
    }
}

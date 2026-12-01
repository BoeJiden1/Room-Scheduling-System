<?php

namespace App\Models;

use App\Enums\BookingFrequency;
use App\Traits\SoftDeleteRestore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingSeries extends Model
{
    use HasFactory, SoftDeletes, SoftDeleteRestore;

    /**
     * The relationships that should always be loaded.
     *
     * @var array<string>
     */
    protected $with = ['room'];

    /**
     * Relationships that block force delete.
     */
    protected array $forceDeleteConstraints = [
        'bookings',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'booking_series';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'title',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'frequency',
        'repeat_on',
        'status',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'repeat_on' => 'array',
            'frequency' => BookingFrequency::class,
        ];
    }

    /**
     * Get the user that owns the booking series.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the room for the booking series.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the individual bookings in this series.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Scope a query to only include active booking series.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

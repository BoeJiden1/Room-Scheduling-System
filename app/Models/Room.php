<?php

namespace App\Models;

use App\Traits\SoftDeleteRestore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes, SoftDeleteRestore;

    /**
     * The relationships that should always be loaded.
     *
     * @var array<string>
     */
    protected $with = ['building'];

    /**
     * Relationships that block force delete.
     */
    protected array $forceDeleteConstraints = [
        'bookings',
        'bookingSeries',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'capacity',
        'type',
        'building_id',
        'floor',
        'resource_tags',
        'image',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'floor' => 'integer',
            'resource_tags' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the building that owns the room.
     */
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    /**
     * Get the bookings for the room.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the booking series for the room.
     */
    public function bookingSeries(): HasMany
    {
        return $this->hasMany(BookingSeries::class);
    }

    /**
     * Scope a query to only include active rooms.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the room's image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        return null;
    }
}

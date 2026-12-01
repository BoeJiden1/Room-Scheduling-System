<?php

namespace App\Models;

use App\Traits\SoftDeleteRestore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseSection extends Model
{
    use HasFactory, SoftDeletes, SoftDeleteRestore;

    /**
     * The relationships that should always be loaded.
     *
     * @var array<string>
     */
    protected $with = ['course', 'term'];

    /**
     * Relationships that block force delete.
     */
    protected array $forceDeleteConstraints = [
        'bookings',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'term_id',
        'section_code',
        'instructor_id',
        'capacity',
        'meeting_pattern',
        'status',
        'is_lab',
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
            'meeting_pattern' => 'array',
            'is_lab' => 'boolean',
        ];
    }

    /**
     * Get the course that owns the section.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the term that owns the section.
     */
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    /**
     * Get the instructor for the section.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the bookings for the course section.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Scope a query to only include active sections.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

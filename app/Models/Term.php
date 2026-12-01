<?php

namespace App\Models;

use App\Traits\SoftDeleteRestore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Term extends Model
{
    use HasFactory, SoftDeletes, SoftDeleteRestore;

    /**
     * Relationships that block force delete.
     */
    protected array $forceDeleteConstraints = [
        'courseSections',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
        'academic_year',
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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Term $term) {
            // If this term is being set to active, deactivate all other terms
            if ($term->is_active) {
                static::where('id', '!=', $term->id ?? 0)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }
        });
    }

    /**
     * Set this term as the active term (deactivates all others).
     */
    public function setAsActive(): void
    {
        static::where('id', '!=', $this->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $this->update(['is_active' => true]);
    }

    /**
     * Get the currently active term.
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Get the course sections for the term.
     */
    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class);
    }

    /**
     * Scope a query to only include active terms.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include upcoming terms.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }
}

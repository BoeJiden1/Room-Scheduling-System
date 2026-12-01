<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Trait for handling soft delete restore and force delete operations with constraints.
 * 
 * Models using this trait should define the $forceDeleteConstraints property
 * to specify which relationships must be empty before force delete is allowed.
 * 
 * Example:
 * protected array $forceDeleteConstraints = ['bookings', 'bookingSeries'];
 */
trait SoftDeleteRestore
{
    /**
     * Restore a soft-deleted model.
     */
    public function restoreModel(): bool
    {
        if (!$this->trashed()) {
            return false;
        }

        return $this->restore();
    }

    /**
     * Check if the model can be force deleted based on its constraints.
     * Returns true if there are no related records in the constraint relationships.
     */
    public function canForceDelete(): bool
    {
        $constraints = $this->getForceDeleteConstraints();

        if (empty($constraints)) {
            return true;
        }

        foreach ($constraints as $relation) {
            if (method_exists($this, $relation)) {
                // Check for any existing records (including soft-deleted if applicable)
                $count = $this->$relation()->withTrashed()->count();
                if ($count === 0) {
                    // Also check without trashed in case relation doesn't use soft deletes
                    $count = $this->$relation()->count();
                }
                
                if ($count > 0) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get the blocking relationships that prevent force delete.
     * Returns an array of relationship names and their counts.
     */
    public function getBlockingRelationships(): array
    {
        $blocking = [];
        $constraints = $this->getForceDeleteConstraints();

        foreach ($constraints as $relation) {
            if (method_exists($this, $relation)) {
                // Try with trashed first, fall back to regular count
                try {
                    $count = $this->$relation()->withTrashed()->count();
                } catch (\BadMethodCallException $e) {
                    $count = $this->$relation()->count();
                }

                if ($count > 0) {
                    $blocking[$relation] = $count;
                }
            }
        }

        return $blocking;
    }

    /**
     * Get a human-readable message about why force delete is blocked.
     */
    public function getForceDeleteBlockMessage(): ?string
    {
        $blocking = $this->getBlockingRelationships();

        if (empty($blocking)) {
            return null;
        }

        $messages = [];
        foreach ($blocking as $relation => $count) {
            $relationLabel = $this->getRelationLabel($relation);
            $messages[] = "{$count} {$relationLabel}";
        }

        return 'Cannot force delete: has ' . implode(', ', $messages);
    }

    /**
     * Force delete the model if constraints are satisfied.
     * Returns true if deleted, false if blocked by constraints.
     * 
     * @throws \Exception if force delete fails
     */
    public function forceDeleteSafe(): bool
    {
        if (!$this->canForceDelete()) {
            return false;
        }

        $this->forceDelete();
        return true;
    }

    /**
     * Force delete the model, cascading to related soft-deleted records.
     * Use with caution - this will permanently delete related trashed records.
     * 
     * @param bool $cascadeTrashed Whether to also force delete trashed related records
     */
    public function forceDeleteWithCascade(bool $cascadeTrashed = false): bool
    {
        $constraints = $this->getForceDeleteConstraints();

        foreach ($constraints as $relation) {
            if (method_exists($this, $relation)) {
                $query = $this->$relation();
                
                // Check for non-trashed records (these block deletion)
                if ($query->count() > 0) {
                    return false;
                }

                // If cascading, delete trashed records too
                if ($cascadeTrashed) {
                    try {
                        $this->$relation()->onlyTrashed()->forceDelete();
                    } catch (\BadMethodCallException $e) {
                        // Relation doesn't use soft deletes, skip
                    }
                }
            }
        }

        $this->forceDelete();
        return true;
    }

    /**
     * Get the relationships that act as constraints for force delete.
     * Override this method or define $forceDeleteConstraints property in your model.
     */
    public function getForceDeleteConstraints(): array
    {
        return $this->forceDeleteConstraints ?? [];
    }

    /**
     * Get a human-readable label for a relationship name.
     */
    protected function getRelationLabel(string $relation): string
    {
        // Convert camelCase to readable format
        $label = preg_replace('/([a-z])([A-Z])/', '$1 $2', $relation);
        return strtolower($label);
    }

    /**
     * Scope to get only trashed (soft-deleted) models.
     */
    public function scopeTrashedOnly($query)
    {
        return $query->onlyTrashed();
    }

    /**
     * Check if model is currently trashed.
     */
    public function isTrashed(): bool
    {
        return $this->trashed();
    }

    /**
     * Get summary information about the model's delete status.
     */
    public function getDeleteStatusSummary(): array
    {
        return [
            'is_trashed' => $this->trashed(),
            'can_force_delete' => $this->canForceDelete(),
            'blocking_relationships' => $this->getBlockingRelationships(),
            'block_message' => $this->getForceDeleteBlockMessage(),
        ];
    }
}

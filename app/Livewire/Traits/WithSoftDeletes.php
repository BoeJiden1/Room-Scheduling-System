<?php

namespace App\Livewire\Traits;

/**
 * Trait for handling soft delete, restore, and force delete in Livewire components.
 * 
 * Components using this trait should define:
 * - $modelClass: The model class to work with
 * - Optionally override getModelDisplayName() for custom display names
 */
trait WithSoftDeletes
{
    public bool $showTrashed = false;
    public bool $showRestoreModal = false;
    public bool $showForceDeleteModal = false;
    
    public ?int $restoringId = null;
    public ?string $restoringName = null;
    
    public ?int $forceDeleteId = null;
    public ?string $forceDeleteName = null;
    public ?string $forceDeleteBlockMessage = null;
    public bool $canForceDelete = false;

    public function updatedShowTrashed(): void
    {
        $this->resetPage();
    }

    /**
     * Open the restore confirmation modal.
     */
    public function openRestoreModal(int $id): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $this->restoringId = $model->id;
        $this->restoringName = $this->getModelDisplayName($model);
        $this->showRestoreModal = true;
    }

    /**
     * Open the force delete confirmation modal.
     */
    public function openForceDeleteModal(int $id): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($id);
        $this->forceDeleteId = $model->id;
        $this->forceDeleteName = $this->getModelDisplayName($model);
        $this->canForceDelete = $model->canForceDelete();
        $this->forceDeleteBlockMessage = $model->getForceDeleteBlockMessage();
        $this->showForceDeleteModal = true;
    }

    /**
     * Close restore/force delete modals.
     */
    public function closeRestoreModals(): void
    {
        $this->showRestoreModal = false;
        $this->showForceDeleteModal = false;
        $this->reset(['restoringId', 'restoringName', 'forceDeleteId', 'forceDeleteName', 'forceDeleteBlockMessage', 'canForceDelete']);
    }

    /**
     * Restore a soft-deleted model.
     */
    public function restoreModel(): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($this->restoringId);
        
        if ($model->restoreModel()) {
            $this->success($this->getModelLabel() . ' restored successfully.');
        } else {
            $this->error('Failed to restore ' . strtolower($this->getModelLabel()) . '.');
        }
        
        $this->closeRestoreModals();
    }

    /**
     * Force delete a model permanently.
     */
    public function forceDeleteModel(): void
    {
        $model = $this->getModelClass()::withTrashed()->findOrFail($this->forceDeleteId);
        
        if (!$model->canForceDelete()) {
            $this->error($model->getForceDeleteBlockMessage() ?? 'Cannot permanently delete this ' . strtolower($this->getModelLabel()) . '.');
            $this->closeRestoreModals();
            return;
        }
        
        // Handle any cleanup before force delete (e.g., delete avatar files)
        $this->beforeForceDelete($model);
        
        $model->forceDelete();
        $this->success($this->getModelLabel() . ' permanently deleted.');
        $this->closeRestoreModals();
    }

    /**
     * Hook for cleanup before force delete (e.g., deleting files).
     * Override in component if needed.
     */
    protected function beforeForceDelete($model): void
    {
        // Override in component if needed
    }

    /**
     * Get the model class. Override in component.
     */
    protected function getModelClass(): string
    {
        return $this->modelClass ?? throw new \Exception('Model class not defined. Set $modelClass property or override getModelClass().');
    }

    /**
     * Get the display name for a model instance.
     * Override in component for custom display names.
     */
    protected function getModelDisplayName($model): string
    {
        // Try common name attributes
        if (isset($model->full_name)) {
            return $model->full_name;
        }
        if (isset($model->name)) {
            return $model->name;
        }
        if (isset($model->title)) {
            return $model->title;
        }
        if (isset($model->code)) {
            return $model->code;
        }
        
        return "#{$model->id}";
    }

    /**
     * Get the label for the model type (e.g., "User", "Room").
     */
    protected function getModelLabel(): string
    {
        $class = $this->getModelClass();
        return class_basename($class);
    }

    /**
     * Apply the trashed filter to a query.
     */
    protected function applyTrashedFilter($query)
    {
        if ($this->showTrashed) {
            return $query->onlyTrashed();
        }
        return $query;
    }
}

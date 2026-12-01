{{-- 
    Delete Confirmation Dialog
    Pre-configured confirm dialog for delete actions
--}}
@props([
    'name' => 'delete-confirm',
    'title' => 'Delete this item?',
    'description' => 'This action cannot be undone. The item will be permanently removed.',
])

<x-ui.confirm-dialog 
    :name="$name"
    :title="$title"
    :description="$description"
    confirmText="Delete"
    cancelText="Cancel"
    variant="danger"
/>

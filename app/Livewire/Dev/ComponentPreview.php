<?php

namespace App\Livewire\Dev;

use Livewire\Component;
use Livewire\WithFileUploads;

class ComponentPreview extends Component
{
    use WithFileUploads;

    // Form states for interactive demos
    public string $textInput = '';
    public string $selectValue = '';
    public string $searchableValue = '';
    public bool $checkboxValue = false;
    public string $radioValue = 'option1';
    public string $textareaValue = '';
    public string $passwordValue = '';
    public string $dateValue = '';
    public string $timeValue = '';
    public string $datetimeValue = '';
    public string $dateRangeStart = '';
    public string $dateRangeEnd = '';
    public $fileUpload;

    // Modal states
    public bool $showModal = false;
    public bool $showConfirmModal = false;

    public function mount()
    {
        abort_unless(config('app.component_preview_enabled', false), 404);
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function openConfirmModal()
    {
        $this->showConfirmModal = true;
    }

    public function confirmAction()
    {
        $this->showConfirmModal = false;
    }

    public function closeModals()
    {
        $this->showModal = false;
        $this->showConfirmModal = false;
    }

    public function render()
    {
        return view('livewire.dev.component-preview')
            ->layout('components.layouts.guest', ['title' => 'UI Component Preview']);
    }
}

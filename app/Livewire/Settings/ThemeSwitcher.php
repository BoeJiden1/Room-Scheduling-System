<?php

namespace App\Livewire\Settings;

use App\Services\ThemeService;
use Livewire\Component;

class ThemeSwitcher extends Component
{
    public array $themes = [];

    public function mount(ThemeService $themeService): void
    {
        $this->themes = $themeService->getThemesArray();
    }

    public function render()
    {
        return view('livewire.settings.theme-switcher')
            ->layout('components.layouts.app-sidebar', [
                'title' => 'Theme Switcher',
                'breadcrumbs' => [['label' => 'Settings'], ['label' => 'Theme Switcher']],
            ]);
    }
}

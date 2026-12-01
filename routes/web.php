<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Dashboard\Index as Dashboard;
use App\Services\AuthService;
use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Public\Home::class)->name('home');

// Dev Routes (controlled by env)
if (config('app.component_preview_enabled')) {
    Route::get('/dev/components', \App\Livewire\Dev\ComponentPreview::class)->name('dev.components');
}

// Public Routes (no auth required)
Route::get('/rooms/directory', \App\Livewire\Public\RoomDirectory::class)->name('rooms.directory');
Route::get('/buildings/directory', \App\Livewire\Public\BuildingDirectory::class)->name('buildings.directory');
Route::get('/schedule/public', \App\Livewire\Public\PublicCalendar::class)->name('schedule.public');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::post('/logout', function (AuthService $authService) {
    $authService->logout();

    return redirect('/');
})->middleware('auth')->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/schedule', \App\Livewire\Schedule\Calendar::class)->name('schedule');
    Route::get('/bookings', \App\Livewire\Bookings\MyBookings::class)->name('bookings.index');
    Route::get('/bookings/create', \App\Livewire\Bookings\Create::class)->name('bookings.create');
    Route::get('/rooms', \App\Livewire\Rooms\Browse::class)->name('rooms.index');
    Route::get('/buildings', \App\Livewire\Buildings\Browse::class)->name('buildings.index');
    Route::get('/profile', \App\Livewire\Profile\Index::class)->name('profile');

    // Settings Routes
    if (config('app.theme_switcher_enabled')) {
        Route::get('/settings/theme', \App\Livewire\Settings\ThemeSwitcher::class)->name('settings.theme');
    }

    // Admin Routes
    Route::prefix('admin')->middleware('can:admin')->group(function () {
        Route::get('/users', \App\Livewire\Admin\Users\Index::class)->name('admin.users');
        Route::get('/bookings', \App\Livewire\Admin\Bookings\Index::class)->name('admin.bookings');
        Route::get('/buildings', \App\Livewire\Admin\Buildings\Index::class)->name('admin.buildings');
        Route::get('/rooms', \App\Livewire\Admin\Rooms\Index::class)->name('admin.rooms');
        Route::get('/terms', \App\Livewire\Admin\Terms\Index::class)->name('admin.terms');
        Route::get('/departments', \App\Livewire\Admin\Departments\Index::class)->name('admin.departments');
        Route::get('/courses', \App\Livewire\Admin\Courses\Index::class)->name('admin.courses');
        Route::get('/sections', \App\Livewire\Admin\Sections\Index::class)->name('admin.sections');
        Route::get('/audit-logs', \App\Livewire\Admin\AuditLogs\Index::class)->name('admin.audit-logs');
    });
});

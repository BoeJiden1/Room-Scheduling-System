<?php

namespace App\Livewire\Profile;

use App\Models\Booking;
use App\Models\Building;
use App\Models\CourseSection;
use App\Models\Department;
use App\Models\Room;
use App\Models\User;
use App\Rules\PasswordRules;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Lazy;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toastable;

#[Layout('components.layouts.app-sidebar', ['breadcrumbs' => [['label' => 'Profile']]])]
#[Title('Profile - RSS')]
// #[Lazy]
class Index extends Component
{
    use WithFileUploads, Toastable, HandlesImageUpload;

    // Profile fields
    public string $first_name = '';
    public string $middle_name = '';
    public string $last_name = '';
    public string $email = '';
    public ?string $phone = '';
    public ?int $department_id = null;
    public $avatar;
    public ?string $avatarPreview = null;

    // Password fields
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public function mount()
    {
        $user = Auth::user();
        $this->first_name = $user->first_name;
        $this->middle_name = $user->middle_name ?? '';
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->department_id = $user->department_id;
    }

    public function updatedAvatar()
    {
        $this->validate([
            'avatar' => 'image|max:2048', // 2MB max
        ]);

        $this->avatarPreview = $this->avatar->temporaryUrl();
    }

    public function updateProfile()
    {
        $this->validate([
            'first_name' => 'required|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();

        $data = [
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name ?: null,
            'last_name' => $this->last_name,
            'phone' => $this->phone ?: null,
            'department_id' => $this->department_id,
        ];

        // Handle avatar upload
        if ($this->avatar) {
            $this->deleteOldImage($user->avatar);
            $data['avatar'] = $this->processAndStoreAvatar($this->avatar);
        }

        $user->update($data);

        $this->avatar = null;
        $this->avatarPreview = null;

        // Dispatch event to update navigation components
        $this->dispatch('profile-updated');

        $this->success('Profile updated successfully.');
    }

    public function removeAvatar()
    {
        $user = Auth::user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }

        $this->success('Profile photo removed.');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => PasswordRules::get(required: true),
        ]);

        $user = Auth::user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->success('Password updated successfully.');
    }

    public function render()
    {
        $user = Auth::user()->load('department');
        $isAdmin = $user->isAdmin();

        // Common stats for both roles
        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'upcoming_bookings' => Booking::where('user_id', $user->id)
                ->where('start_time', '>=', now())
                ->where('status', '!=', 'cancelled')
                ->count(),
            'this_month' => Booking::where('user_id', $user->id)
                ->whereMonth('start_time', now()->month)
                ->whereYear('start_time', now()->year)
                ->count(),
        ];

        // Admin-specific stats
        $adminStats = [];
        if ($isAdmin) {
            $adminStats = [
                'total_users' => User::count(),
                'total_instructors' => User::where('role', 'instructor')->count(),
                'total_rooms' => Room::where('is_active', true)->count(),
                'total_buildings' => Building::count(),
                'pending_bookings' => Booking::where('status', 'pending')->count(),
                'today_bookings' => Booking::whereDate('start_time', today())->where('status', '!=', 'cancelled')->count(),
            ];
        }

        // Instructor-specific data
        $instructorData = [];
        if (!$isAdmin) {
            $instructorData = [
                'course_sections' => CourseSection::with(['course', 'term'])
                    ->where('instructor_id', $user->id)
                    ->whereHas('term', fn($q) => $q->where('is_active', true))
                    ->get(),
                'cancelled_bookings' => Booking::where('user_id', $user->id)
                    ->where('status', 'cancelled')
                    ->count(),
                'pending_bookings' => Booking::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->count(),
            ];
        }

        // Get recent bookings
        $recentBookings = Booking::with('room')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $departmentOptions = $departments->map(fn ($dept) => [
            'value' => $dept->id,
            'label' => $dept->name,
            'description' => $dept->code,
        ])->toArray();

        return view('livewire.profile.index', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'stats' => $stats,
            'adminStats' => $adminStats,
            'instructorData' => $instructorData,
            'recentBookings' => $recentBookings,
            'departments' => $departments,
            'departmentOptions' => $departmentOptions,
        ]);
    }
}

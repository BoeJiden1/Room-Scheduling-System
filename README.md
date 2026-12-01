# Room Scheduling System (RSS)

> **Group 1 - Final DBMS Project**  
> A comprehensive room booking and scheduling system demonstrating advanced database management concepts including security layers, stored procedures, functions, triggers, and SQL injection prevention.

## Project Overview

This project is the final requirement for our Database Management Systems (DBMS) course. It showcases practical implementation of:

- **Database Security** - Role-based access control, Row-Level Security (RLS), and security views
- **Stored Procedures** - Transaction management for booking operations
- **Stored Functions** - Room availability checking and recurring date generation
- **Triggers** - Automatic audit logging for data changes
- **SQL Injection Prevention** - Parameterized queries via Laravel's Eloquent ORM
- **Database Constraints** - Foreign keys, check constraints, and unique constraints

Built with Laravel 12, Livewire 3, and Tailwind CSS, this application enables educational institutions to efficiently manage room reservations, course scheduling, and building resources.

## Features

### Core Functionality
- **Room Booking Management** - Create, view, and manage room reservations with conflict detection
- **Recurring Bookings** - Support for daily and weekly recurring booking series
- **Course Section Scheduling** - Link bookings to specific course sections and terms
- **Building & Room Directory** - Browse available rooms and buildings with filtering
- **Interactive Calendar** - Visual schedule view with ApexCharts integration
- **Check-in/Check-out** - Track room usage with check-in and check-out timestamps

### User Management
- **Role-Based Access Control** - Admin and Instructor roles with different permissions
- **User Profiles** - Manage personal information, department, and contact details
- **Authentication** - Secure login with Laravel's built-in authentication

### Admin Features
- **User Management** - Create, edit, and manage user accounts
- **Building Management** - Add and configure buildings with floor information
- **Room Management** - Configure rooms with capacity, type, and resource tags
- **Term Management** - Define academic terms with active term constraints
- **Course Management** - Manage courses and course sections
- **Audit Logs** - Track system activities and changes
- **Booking Approval** - Review and approve/reject booking requests

### Public Access
- **Public Room Directory** - Browse available rooms without authentication
- **Public Building Directory** - View building information publicly
- **Public Calendar** - View room schedules without logging in

## Tech Stack

### Backend
- **PHP** ^8.2
- **Laravel** ^12.0
- **Livewire** ^3.6
- **Livewire PowerGrid** ^6.7 - Data tables and grids
- **Maatwebsite Excel** ^3.1 - Excel import/export functionality

### Frontend
- **Tailwind CSS** ^4.0
- **Vite** ^7.0 - Build tool
- **ApexCharts** ^5.3 - Interactive charts
- **Flatpickr** ^4.6 - Date/time picker
- **Livewire Toaster** ^2.8 - Toast notifications
- **Blade Heroicons** ^2.6 - SVG icons

### Database
- PostgreSQL (primary, with stored procedures and functions)
- SQLite (development/testing)
- MySQL/MariaDB (supported)

### Development Tools
- **Pest** ^4.1 - Testing framework
- **Laravel Pint** - Code styling
- **Laravel Debugbar** - Debugging
- **Laravel Pail** - Log viewer
- **Laravel Sail** - Docker development environment

## Theme System

The application features a centralized, dynamic theme system with 12 built-in color palettes.

### Available Themes
| Theme | Description |
|-------|-------------|
| Dusty Grape | Muted purple/violet tones |
| Ocean Blue | Cool blue tones |
| Forest Green | Natural green tones |
| Sunset Orange | Warm orange tones |
| Slate | Neutral gray tones |
| Rose Pink | Soft pink/rose tones |
| Amber Gold | Warm golden/amber tones |
| Teal Cyan | Cool teal/cyan tones (default) |
| Indigo Purple | Deep indigo/purple tones |
| Deep Purple | Rich violet tones |
| Sky Blue | Light airy blue tones |
| Lime Green | Vibrant lime/green tones |

### Adding a New Theme

1. Add theme configuration to `config/themes.php`:
   ```php
   [
       'id' => 'your-theme-id',
       'name' => 'Your Theme Name',
       'description' => 'Theme description',
       'color' => '#hexcolor',
       'palette' => [
           '50' => '#...', '100' => '#...', // ... all shades 50-950
       ],
   ],
   ```

2. Regenerate the CSS:
   ```bash
   php artisan themes:generate-css
   ```

### Theme Configuration
- Set default theme via `APP_DEFAULT_THEME` in `.env`
- Theme preference is saved in browser localStorage and cookies
- All components automatically adapt to the selected theme

## CSS Architecture

The application uses a modular CSS architecture for maintainability and organization.

### File Structure
```
resources/css/
├── app.css              # Main entry point (imports only)
├── themes.css           # Auto-generated from config/themes.php
├── tokens.css           # Design tokens (CSS custom properties)
├── components/          # Component-specific styles
│   ├── buttons.css      # Button variants and states
│   ├── inputs.css       # Form inputs, textareas, selects
│   ├── cards.css        # Card layouts and variants
│   ├── badges.css       # Status badges and pills
│   ├── tables.css       # PowerGrid table styling
│   └── modals.css       # Modal dialogs
├── utilities.css        # Custom scrollbars, skeleton, spinner
└── animations.css       # Keyframes, transitions, flatpickr overrides
```

### Design Tokens (`tokens.css`)
Centralized CSS custom properties for consistent styling:
- `--color-*` - Theme colors (mapped from active theme)
- `--radius-*` - Border radius values (sm, md, lg, xl)
- `--shadow-*` - Box shadow definitions
- `--transition-*` - Animation timing functions

### Adding Component Styles
1. Create a new file in `resources/css/components/`
2. Import it in `app.css`:
   ```css
   @import './components/your-component.css';
   ```
3. Run `npm run build` to compile

## DBMS Security Features

### Role-Based Access Control (PostgreSQL Roles)
The system implements a multi-tier role architecture:

| Login Role | Permission Role | Access Level |
|------------|-----------------|--------------|
| `app_admin` | `role_admin` | Full privileges on all tables, sequences, and functions |
| `app_instructor` | `role_instructor` | Read reference data, manage own bookings |
| `app_viewer` | `role_viewer` | Read-only access to public data |

### Row-Level Security (RLS)
PostgreSQL RLS policies enforce data isolation:
- **Admins** - Can access all bookings
- **Instructors** - Can only see/modify bookings they created or are assigned to

### Security Views
Protected views that hide sensitive data:
- `vw_users_public` - User data without password field
- `vw_instructor_schedule` - Booking schedule for instructors
- `vw_public_room_availability` - Room availability without user information

### SQL Injection Prevention
- All database queries use Laravel's Eloquent ORM with parameterized queries
- Stored procedures use parameterized inputs
- No raw SQL concatenation with user inputs

## Stored Procedures & Functions

### Functions

| Function | Description |
|----------|-------------|
| `is_room_available(room_id, start_time, end_time)` | Checks if a room is available for booking |
| `generate_recurring_dates(start_date, end_date, frequency, repeat_on)` | Generates array of dates for recurring bookings |
| `get_user_schedule(user_id, start_time, end_time)` | Retrieves user's booking schedule |

### Procedures

| Procedure | Description |
|-----------|-------------|
| `create_booking(...)` | Creates a booking with conflict detection and row locking |
| `create_booking_series(...)` | Creates recurring bookings with bulk conflict checking |

### Triggers
- **Audit Trigger** (`tr_audit_booking`) - Automatically logs INSERT, UPDATE, DELETE operations on bookings table

## Project Structure

```
├── app/
│   ├── Console/
│   │   └── Commands/          # Artisan commands (GenerateThemeCss)
│   ├── Enums/                 # PHP Enums (UserRole, BookingStatus, BookingFrequency)
│   ├── Http/
│   │   ├── Controllers/       # HTTP Controllers
│   │   └── Middleware/        # Custom middleware
│   ├── Livewire/              # Livewire components
│   │   ├── Admin/             # Admin panel components
│   │   ├── Auth/              # Authentication components
│   │   ├── Bookings/          # Booking management
│   │   ├── Buildings/         # Building browsing
│   │   ├── Dashboard/         # Dashboard components
│   │   ├── Profile/           # User profile
│   │   ├── Public/            # Public-facing components
│   │   ├── Rooms/             # Room browsing
│   │   ├── Schedule/          # Calendar/schedule views
│   │   └── Settings/          # User settings (Theme Switcher)
│   ├── Models/                # Eloquent models
│   ├── Providers/             # Service providers
│   └── Services/              # Business logic services (AuthService, ThemeService)
├── config/
│   └── themes.php             # Centralized theme configuration
├── database/
│   ├── factories/             # Model factories
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   ├── css/                   # Modular CSS architecture
│   │   ├── app.css            # Main entry (imports only)
│   │   ├── themes.css         # Auto-generated theme palettes
│   │   ├── tokens.css         # Design tokens (colors, radius, shadows)
│   │   ├── components/        # Component styles
│   │   │   ├── buttons.css
│   │   │   ├── inputs.css
│   │   │   ├── cards.css
│   │   │   ├── badges.css
│   │   │   ├── tables.css
│   │   │   └── modals.css
│   │   ├── utilities.css      # Scrollbars, skeleton, spinner
│   │   └── animations.css     # Keyframes, flatpickr overrides
│   ├── js/                    # JavaScript files
│   │   └── theme.js           # Client-side theme switcher
│   └── views/                 # Blade templates
├── routes/
│   └── web.php                # Web routes
├── schema/
│   └── rss_schema.sql         # PostgreSQL schema with stored procedures
└── tests/
    ├── Feature/               # Feature tests
    └── Unit/                  # Unit tests
```

## Database Schema

### Entity Relationship
```
Users ──────┬──────── Bookings ────────┬──────── Rooms ──────── Buildings
            │              │           │
            │              │           │
            ├──── BookingSeries ───────┤
            │                          │
            └──── CourseSections ──────┘
                       │
                       │
                    Courses ──── Terms
```

### Key Constraints
- **Foreign Keys** - Referential integrity between all related tables
- **Check Constraints** - Capacity >= 0, Units > 0
- **Unique Constraints** - Email, building codes, course codes, section codes per term
- **Single Active Term** - Only one term can be active at a time (enforced via trigger)

## Database Models

| Model | Description |
|-------|-------------|
| `User` | System users with roles (admin, instructor) |
| `Building` | Buildings containing rooms |
| `Room` | Bookable rooms with capacity and resources |
| `Term` | Academic terms (only one can be active) |
| `Course` | Academic courses |
| `CourseSection` | Course sections linked to terms and instructors |
| `Booking` | Individual room reservations |
| `BookingSeries` | Recurring booking series (daily/weekly) |
| `AuditLog` | System activity tracking |

## 🔧 Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & npm
- PostgreSQL (recommended) or MySQL/SQLite

### Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/BlackShark404/Room-Scheduling-System.git
   cd Room-Scheduling-System
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   
   Update `.env` with your database credentials:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=room_scheduling
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Generate theme CSS** (if needed)
   ```bash
   php artisan themes:generate-css
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

### Quick Setup (Alternative)
```bash
composer setup
```

This runs the complete setup script including installation, migrations, and asset building.

## Development

Start the development environment with hot reloading:

```bash
composer dev
```

This concurrently runs:
- Laravel development server
- Queue listener
- Log viewer (Pail)
- Vite dev server

### Running Tests

```bash
composer test
# or
php artisan test
```

## Routes Overview

### Public Routes
| Route | Description |
|-------|-------------|
| `/` | Welcome page |
| `/rooms/directory` | Public room directory |
| `/buildings/directory` | Public building directory |
| `/schedule/public` | Public calendar view |

### Authenticated Routes
| Route | Description |
|-------|-------------|
| `/dashboard` | User dashboard |
| `/schedule` | Interactive calendar |
| `/bookings` | My bookings list |
| `/bookings/create` | Create new booking |
| `/rooms` | Browse rooms |
| `/buildings` | Browse buildings |
| `/profile` | User profile |
| `/settings/theme` | Theme switcher |

### Admin Routes (`/admin/*`)
| Route | Description |
|-------|-------------|
| `/admin/users` | User management |
| `/admin/bookings` | All bookings management |
| `/admin/buildings` | Building management |
| `/admin/rooms` | Room management |
| `/admin/terms` | Term management |
| `/admin/courses` | Course management |
| `/admin/sections` | Section management |
| `/admin/audit-logs` | Audit log viewer |

## Enums

### UserRole
- `admin` - Full system access
- `instructor` - Standard user access

### BookingStatus
- `pending` - Awaiting approval
- `confirmed` - Approved booking
- `cancelled` - Cancelled booking

### BookingFrequency
- `daily` - Repeats every day
- `weekly` - Repeats every week

## License

This is a private academic project for educational purposes.

## 👥 Group 1 Members

<!-- Add your group members here -->
- Khen Sorela
- Arlon Rondina
- Yanpein Oledan
- Jonathan Bayutas Jr.
- Trishtian Capangpangan
---

*Final Project for Database Management Systems Course*

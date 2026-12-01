<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // =====================================================
        // SECURITY LAYER - Login Roles
        // =====================================================
        DB::unprepared("
            DO \$\$
            BEGIN
                -- Create login roles if not exists
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'app_admin') THEN
                    CREATE ROLE app_admin LOGIN;
                END IF;
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'app_instructor') THEN
                    CREATE ROLE app_instructor LOGIN;
                END IF;
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'app_viewer') THEN
                    CREATE ROLE app_viewer LOGIN;
                END IF;
            END;
            \$\$;
        ");

        // =====================================================
        // SECURITY LAYER - Permission Roles (non-login)
        // =====================================================
        DB::unprepared("
            DO \$\$
            BEGIN
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_admin') THEN
                    CREATE ROLE role_admin NOINHERIT;
                END IF;
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_instructor') THEN
                    CREATE ROLE role_instructor NOINHERIT;
                END IF;
                IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_viewer') THEN
                    CREATE ROLE role_viewer NOINHERIT;
                END IF;
            END;
            \$\$;
        ");

        // =====================================================
        // Link login roles to permission roles
        // =====================================================
        DB::unprepared("GRANT role_admin TO app_admin;");
        DB::unprepared("GRANT role_instructor TO app_instructor;");
        DB::unprepared("GRANT role_viewer TO app_viewer;");

        // =====================================================
        // Grant admin full privileges
        // =====================================================
        DB::unprepared("GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO role_admin;");
        DB::unprepared("GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO role_admin;");
        DB::unprepared("GRANT EXECUTE ON ALL FUNCTIONS IN SCHEMA public TO role_admin;");

        // =====================================================
        // Instructor permissions (select reference data + manage their bookings)
        // =====================================================
        DB::unprepared("GRANT SELECT ON buildings, rooms, terms, courses, course_sections, users TO role_instructor;");
        DB::unprepared("GRANT SELECT, INSERT, UPDATE, DELETE ON bookings, booking_series TO role_instructor;");
        DB::unprepared("GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO role_instructor;");
        DB::unprepared("GRANT EXECUTE ON FUNCTION is_room_available(BIGINT, TIMESTAMP, TIMESTAMP) TO role_instructor;");
        DB::unprepared("GRANT EXECUTE ON FUNCTION get_user_schedule(BIGINT, TIMESTAMP, TIMESTAMP) TO role_instructor;");

        // =====================================================
        // Viewer (read-only) permissions
        // =====================================================
        DB::unprepared("GRANT SELECT ON buildings, rooms, bookings, terms, courses, users TO role_viewer;");
        DB::unprepared("GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO role_viewer;");

        // =====================================================
        // SECURITY VIEWS
        // =====================================================

        // View: public-safe users (no password)
        DB::unprepared("
            CREATE OR REPLACE VIEW vw_users_public AS
            SELECT u.id, u.first_name, u.middle_name, u.last_name, u.email, u.role, u.status, u.department_id, d.name as department_name, u.avatar, u.created_at, u.updated_at
            FROM users u
            LEFT JOIN departments d ON d.id = u.department_id
            WHERE u.deleted_at IS NULL;
        ");
        DB::unprepared("GRANT SELECT ON vw_users_public TO role_instructor, role_viewer, role_admin;");

        // View: instructor schedule (shows bookings created by the instructor)
        DB::unprepared("
            CREATE OR REPLACE VIEW vw_instructor_schedule AS
            SELECT 
                b.id,
                b.title,
                r.name AS room_name,
                b.start_time,
                b.end_time,
                b.user_id,
                b.created_by
            FROM bookings b
            JOIN rooms r ON r.id = b.room_id AND r.deleted_at IS NULL
            WHERE b.deleted_at IS NULL;
        ");
        DB::unprepared("GRANT SELECT ON vw_instructor_schedule TO role_instructor, role_admin;");

        // View: public room availability (no user info)
        DB::unprepared("
            CREATE OR REPLACE VIEW vw_public_room_availability AS
            SELECT 
                r.id AS room_id,
                r.name AS room_name,
                b.start_time,
                b.end_time
            FROM rooms r
            LEFT JOIN bookings b ON b.room_id = r.id AND b.status = 'confirmed' AND b.deleted_at IS NULL
            WHERE r.deleted_at IS NULL;
        ");
        DB::unprepared("GRANT SELECT ON vw_public_room_availability TO role_viewer, role_instructor, role_admin;");

        // =====================================================
        // ROW LEVEL SECURITY (RLS) for bookings
        // =====================================================
        DB::unprepared("ALTER TABLE bookings ENABLE ROW LEVEL SECURITY;");
        DB::unprepared("ALTER TABLE bookings FORCE ROW LEVEL SECURITY;");

        // Remove old policies before creating new ones
        DB::unprepared("DROP POLICY IF EXISTS instructor_see_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_insert_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_update_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_delete_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS admin_bypass_rls ON bookings;");

        // Policy: Admins can see all bookings
        DB::unprepared("
            CREATE POLICY admin_bypass_rls ON bookings
            FOR ALL TO role_admin
            USING (TRUE);
        ");

        // Policy: Instructors can see bookings they created or are assigned to
        DB::unprepared("
            CREATE POLICY instructor_see_own_bookings ON bookings
            FOR SELECT TO role_instructor
            USING (
                created_by = current_setting('app.current_user_id', true)::BIGINT 
                OR user_id = current_setting('app.current_user_id', true)::BIGINT
            );
        ");

        // Policy: Instructors can only insert bookings for themselves
        DB::unprepared("
            CREATE POLICY instructor_insert_own_bookings ON bookings
            FOR INSERT TO role_instructor
            WITH CHECK (
                created_by = current_setting('app.current_user_id', true)::BIGINT 
                AND user_id = current_setting('app.current_user_id', true)::BIGINT
            );
        ");

        // Policy: Instructors can only update bookings they created
        DB::unprepared("
            CREATE POLICY instructor_update_own_bookings ON bookings
            FOR UPDATE TO role_instructor
            USING (created_by = current_setting('app.current_user_id', true)::BIGINT)
            WITH CHECK (created_by = current_setting('app.current_user_id', true)::BIGINT);
        ");

        // Policy: Instructors can only delete bookings they created
        DB::unprepared("
            CREATE POLICY instructor_delete_own_bookings ON bookings
            FOR DELETE TO role_instructor
            USING (created_by = current_setting('app.current_user_id', true)::BIGINT);
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // =====================================================
        // Drop RLS Policies
        // =====================================================
        DB::unprepared("DROP POLICY IF EXISTS instructor_delete_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_update_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_insert_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS instructor_see_own_bookings ON bookings;");
        DB::unprepared("DROP POLICY IF EXISTS admin_bypass_rls ON bookings;");

        // Disable RLS
        DB::unprepared("ALTER TABLE bookings DISABLE ROW LEVEL SECURITY;");

        // =====================================================
        // Drop Security Views
        // =====================================================
        DB::unprepared("DROP VIEW IF EXISTS vw_public_room_availability;");
        DB::unprepared("DROP VIEW IF EXISTS vw_instructor_schedule;");
        DB::unprepared("DROP VIEW IF EXISTS vw_users_public;");

        // =====================================================
        // Revoke permissions and drop roles
        // =====================================================
        DB::unprepared("
            DO \$\$
            BEGIN
                -- Revoke role grants on tables, sequences, and functions
                IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_admin') THEN
                    REVOKE ALL PRIVILEGES ON ALL TABLES IN SCHEMA public FROM role_admin;
                    REVOKE ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public FROM role_admin;
                    REVOKE ALL PRIVILEGES ON ALL FUNCTIONS IN SCHEMA public FROM role_admin;
                    REVOKE ALL PRIVILEGES ON ALL PROCEDURES IN SCHEMA public FROM role_admin;
                END IF;
                
                IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_instructor') THEN
                    REVOKE ALL PRIVILEGES ON ALL TABLES IN SCHEMA public FROM role_instructor;
                    REVOKE ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public FROM role_instructor;
                    REVOKE ALL PRIVILEGES ON ALL FUNCTIONS IN SCHEMA public FROM role_instructor;
                    REVOKE ALL PRIVILEGES ON ALL PROCEDURES IN SCHEMA public FROM role_instructor;
                END IF;
                
                IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'role_viewer') THEN
                    REVOKE ALL PRIVILEGES ON ALL TABLES IN SCHEMA public FROM role_viewer;
                    REVOKE ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public FROM role_viewer;
                    REVOKE ALL PRIVILEGES ON ALL FUNCTIONS IN SCHEMA public FROM role_viewer;
                    REVOKE ALL PRIVILEGES ON ALL PROCEDURES IN SCHEMA public FROM role_viewer;
                END IF;

                -- Drop permission roles
                DROP ROLE IF EXISTS role_admin;
                DROP ROLE IF EXISTS role_instructor;
                DROP ROLE IF EXISTS role_viewer;

                -- Drop login roles
                DROP ROLE IF EXISTS app_admin;
                DROP ROLE IF EXISTS app_instructor;
                DROP ROLE IF EXISTS app_viewer;
            END;
            \$\$;
        ");
    }
};

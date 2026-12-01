
-- =====================================================
-- Room Scheduling System (RSS)
-- Date: 2025-11-30
-- =====================================================

-- =====================================================
-- CLEANUP
-- =====================================================
DROP FUNCTION IF EXISTS is_room_available(BIGINT, TIMESTAMP, TIMESTAMP) CASCADE;
DROP PROCEDURE IF EXISTS create_booking CASCADE;
DROP PROCEDURE IF EXISTS create_booking_series CASCADE;
DROP FUNCTION IF EXISTS generate_recurring_dates CASCADE;
DROP FUNCTION IF EXISTS get_user_schedule CASCADE;

DROP TABLE IF EXISTS audit_logs CASCADE;
DROP TABLE IF EXISTS bookings CASCADE;
DROP TABLE IF EXISTS booking_series CASCADE;
DROP TABLE IF EXISTS course_sections CASCADE;
DROP TABLE IF EXISTS courses CASCADE;
DROP TABLE IF EXISTS terms CASCADE;
DROP TABLE IF EXISTS rooms CASCADE;
DROP TABLE IF EXISTS buildings CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS departments CASCADE;

DROP TYPE IF EXISTS user_role CASCADE;
DROP TYPE IF EXISTS booking_frequency CASCADE;
DROP TYPE IF EXISTS booking_status CASCADE;

-- =====================================================
-- ENUM TYPES
-- =====================================================
CREATE TYPE user_role AS ENUM ('admin', 'instructor');
CREATE TYPE booking_frequency AS ENUM ('daily', 'weekly');
CREATE TYPE booking_status AS ENUM ('pending', 'confirmed', 'cancelled');

-- =====================================================
-- DEPARTMENTS
-- =====================================================
CREATE TABLE departments (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- USERS
-- =====================================================
CREATE TABLE users (
    id BIGSERIAL PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50) NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role user_role NOT NULL DEFAULT 'instructor',
    status VARCHAR(20) DEFAULT 'active',
    phone VARCHAR(30),
    department_id BIGINT REFERENCES departments(id) ON DELETE SET NULL,
    avatar VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- BUILDINGS
-- =====================================================
CREATE TABLE buildings (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT NULL,
    floors INTEGER NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- ROOMS
-- =====================================================
CREATE TABLE rooms (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    capacity INTEGER NOT NULL CHECK (capacity >= 0),
    type VARCHAR(50) NULL,
    building_id BIGINT REFERENCES buildings(id) ON DELETE SET NULL,
    floor INTEGER NULL,
    resource_tags JSONB NULL,
    image VARCHAR(255) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- TERMS
-- =====================================================
CREATE TABLE terms (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    academic_year VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- COURSES
-- =====================================================
CREATE TABLE courses (
    id BIGSERIAL PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    units INTEGER NOT NULL CHECK (units > 0),
    description TEXT NULL,
    department_id BIGINT REFERENCES departments(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- COURSE SECTIONS
-- =====================================================
CREATE TABLE course_sections (
    id BIGSERIAL PRIMARY KEY,
    course_id BIGINT NOT NULL REFERENCES courses(id) ON DELETE CASCADE,
    term_id BIGINT NOT NULL REFERENCES terms(id) ON DELETE CASCADE,
    section_code VARCHAR(50) NOT NULL,
    instructor_id BIGINT REFERENCES users(id) ON DELETE SET NULL,
    capacity INTEGER NOT NULL CHECK (capacity >= 0),
    meeting_pattern JSONB NULL,
    status VARCHAR(20) DEFAULT 'active',
    is_lab BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    UNIQUE(course_id, term_id, section_code)
);

-- =====================================================
-- BOOKING SERIES
-- =====================================================
CREATE TABLE booking_series (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    room_id BIGINT NOT NULL REFERENCES rooms(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    frequency booking_frequency NOT NULL,
    repeat_on JSONB NULL,
    status VARCHAR(20) DEFAULT 'active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- BOOKINGS
-- =====================================================
CREATE TABLE bookings (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    room_id BIGINT NOT NULL REFERENCES rooms(id) ON DELETE CASCADE,
    booking_series_id BIGINT NULL REFERENCES booking_series(id) ON DELETE CASCADE,
    course_section_id BIGINT NULL REFERENCES course_sections(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    start_time TIMESTAMP NOT NULL,
    end_time TIMESTAMP NOT NULL,
    status booking_status DEFAULT 'pending',
    is_approved BOOLEAN DEFAULT TRUE,
    notes TEXT NULL,
    checked_in_at TIMESTAMP NULL,
    checked_out_at TIMESTAMP NULL,
    created_by BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- =====================================================
-- AUDIT LOGS
-- =====================================================
CREATE TABLE audit_logs (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES users(id) ON DELETE SET NULL,
    action VARCHAR(50) NOT NULL,           -- CREATE, UPDATE, DELETE
    table_name VARCHAR(50) NOT NULL,
    record_id BIGINT NULL,
    old_value JSONB NULL,
    new_value JSONB NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_rooms_name ON rooms(name);
CREATE INDEX idx_rooms_type ON rooms(type);
CREATE INDEX idx_bookings_user ON bookings(user_id);
CREATE INDEX idx_bookings_room ON bookings(room_id);
CREATE INDEX idx_bookings_series ON bookings(booking_series_id);
CREATE INDEX idx_booking_series_user ON booking_series(user_id);
CREATE INDEX idx_booking_series_room ON booking_series(room_id);
CREATE INDEX idx_bookings_section ON bookings(course_section_id);
CREATE INDEX idx_bookings_start_time ON bookings(start_time);
CREATE INDEX idx_bookings_availability ON bookings(room_id, status, start_time, end_time);

-- =====================================================
-- FUNCTIONS & PROCEDURES
-- =====================================================

-- ==============================
-- 1) Room Availability Function
-- ==============================
CREATE OR REPLACE FUNCTION is_room_available(
    p_room_id BIGINT,
    p_start_time TIMESTAMP,
    p_end_time TIMESTAMP
) RETURNS BOOLEAN AS $$
DECLARE
    conflict_count INT;
BEGIN
    SELECT COUNT(*) INTO conflict_count
    FROM bookings
    WHERE room_id = p_room_id
      AND status = 'confirmed'
      AND deleted_at IS NULL
      AND NOT (p_end_time <= start_time OR p_start_time >= end_time);

    RETURN conflict_count = 0;
END;
$$ LANGUAGE plpgsql;

-- ==============================
-- 2) Create Booking Procedure
-- ==============================
CREATE OR REPLACE PROCEDURE create_booking(
    p_user_id BIGINT,
    p_room_id BIGINT,
    p_booking_series_id BIGINT DEFAULT NULL,
    p_course_section_id BIGINT DEFAULT NULL,
    p_title VARCHAR DEFAULT NULL,
    p_start_time TIMESTAMP DEFAULT NULL,
    p_end_time TIMESTAMP DEFAULT NULL,
    p_status booking_status DEFAULT 'confirmed',
    p_is_approved BOOLEAN DEFAULT TRUE,
    p_notes TEXT DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
DECLARE
    has_conflict BOOLEAN;
BEGIN
    -- Lock conflicting rows first to prevent race conditions,
    -- then check if any conflicts exist using EXISTS
    PERFORM 1
    FROM bookings
    WHERE room_id = p_room_id
      AND status = 'confirmed'
      AND deleted_at IS NULL
      AND NOT (p_end_time <= start_time OR p_start_time >= end_time)
    FOR UPDATE;

    -- Now check if any conflicts exist (rows are already locked)
    SELECT EXISTS (
        SELECT 1 FROM bookings
        WHERE room_id = p_room_id
          AND status = 'confirmed'
          AND deleted_at IS NULL
          AND NOT (p_end_time <= start_time OR p_start_time >= end_time)
    ) INTO has_conflict;

    IF has_conflict THEN
        RAISE EXCEPTION 'Room % is not available between % and %',
            p_room_id, p_start_time, p_end_time;
    END IF;

    -- Insert booking
    -- Note: Audit logging is handled automatically by the tr_audit_booking trigger
    INSERT INTO bookings(
        user_id, room_id, booking_series_id, course_section_id, title,
        start_time, end_time, status, is_approved, notes, created_by
    )
    VALUES (
        p_user_id, p_room_id, p_booking_series_id, p_course_section_id, p_title,
        p_start_time, p_end_time, p_status, p_is_approved, p_notes, p_user_id
    );
END;
$$;

-- ==============================
-- 3) Generate Recurring Dates Function
-- ==============================
CREATE OR REPLACE FUNCTION generate_recurring_dates(
    p_start_date DATE,
    p_end_date DATE,
    p_frequency booking_frequency,
    p_repeat_on INT[] DEFAULT NULL
) RETURNS DATE[] AS $$
DECLARE
    dates DATE[] := '{}';
    d DATE;
BEGIN
    d := p_start_date;

    IF p_frequency = 'daily' THEN
        WHILE d <= p_end_date LOOP
            dates := array_append(dates, d);
            d := d + INTERVAL '1 day';
        END LOOP;

    ELSIF p_frequency = 'weekly' THEN
        IF p_repeat_on IS NULL THEN
            RETURN dates;
        END IF;

        WHILE d <= p_end_date LOOP
            IF EXTRACT(ISODOW FROM d)::INT = ANY(p_repeat_on) THEN
                dates := array_append(dates, d);
            END IF;
            d := d + INTERVAL '1 day';
        END LOOP;
    END IF;

    RETURN dates;
END;
$$ LANGUAGE plpgsql;

-- ==============================
-- 4) Create Booking Series Procedure
-- ==============================
CREATE OR REPLACE PROCEDURE create_booking_series(
    p_user_id BIGINT,
    p_room_id BIGINT,
    p_title VARCHAR,
    p_start_date DATE,
    p_end_date DATE,
    p_start_time TIME,
    p_end_time TIME,
    p_frequency booking_frequency,
    p_repeat_on INT[] DEFAULT NULL,
    p_status VARCHAR DEFAULT 'active',
    p_notes TEXT DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
DECLARE
    _series_id BIGINT;
    conflict_count INT;
BEGIN
    -- Step 1: Check for all potential conflicts in a single query before creating any records.
    WITH proposed_bookings AS (
        SELECT
            (recurring_date + p_start_time)::TIMESTAMP AS start_ts,
            (recurring_date + p_end_time)::TIMESTAMP AS end_ts
        FROM UNNEST(generate_recurring_dates(p_start_date, p_end_date, p_frequency, p_repeat_on)) AS recurring_date
    )
    SELECT COUNT(*) INTO conflict_count
    FROM bookings b
    JOIN proposed_bookings pb ON b.room_id = p_room_id
        AND b.status = 'confirmed'
        AND b.deleted_at IS NULL
        -- Check for overlapping time ranges
        AND TSTZRANGE(b.start_time, b.end_time, '()') && TSTZRANGE(pb.start_ts, pb.end_ts, '()');

    IF conflict_count > 0 THEN
        RAISE EXCEPTION 'Cannot create booking series. Found % conflicting booking(s) for Room ID % in the specified date range.',
            conflict_count, p_room_id;
    END IF;

    -- Step 2: If no conflicts, insert the booking_series parent record.
    INSERT INTO booking_series(
        user_id, room_id, title, start_date, end_date,
        start_time, end_time, frequency, repeat_on, status, notes
    )
    VALUES (
        p_user_id, p_room_id, p_title, p_start_date, p_end_date,
        p_start_time, p_end_time, p_frequency, to_jsonb(p_repeat_on), p_status, p_notes
    )
    RETURNING id INTO _series_id;
    -- The audit log for booking_series will be created by its trigger.

    -- Step 3: Insert all individual bookings in a single, set-based operation.
    INSERT INTO bookings (
        user_id,
        room_id,
        booking_series_id,
        title,
        start_time,
        end_time,
        status,
        is_approved,
        notes,
        created_by
    )
    SELECT
        p_user_id,
        p_room_id,
        _series_id,
        p_title,
        (recurring_date + p_start_time)::TIMESTAMP,
        (recurring_date + p_end_time)::TIMESTAMP,
        'confirmed'::booking_status,
        TRUE,
        p_notes,
        p_user_id
    FROM UNNEST(generate_recurring_dates(p_start_date, p_end_date, p_frequency, p_repeat_on)) AS recurring_date;
    -- The audit logs for each of these bookings will be created by the booking trigger.
END;
$$;

-- ==============================
-- 5) Get User Schedule Function
-- ==============================
CREATE OR REPLACE FUNCTION get_user_schedule(
    p_user_id BIGINT,
    p_start_time TIMESTAMP,
    p_end_time TIMESTAMP
) RETURNS TABLE(
    booking_id BIGINT,
    title VARCHAR,
    room_name VARCHAR,
    start_time TIMESTAMP,
    end_time TIMESTAMP,
    status booking_status,
    notes TEXT,
    is_approved BOOLEAN
) AS $$
BEGIN
    RETURN QUERY
    SELECT b.id, b.title, r.name, b.start_time, b.end_time, b.status, b.notes, b.is_approved
    FROM bookings b
    JOIN rooms r ON r.id = b.room_id AND r.deleted_at IS NULL
    WHERE b.user_id = p_user_id
      AND b.start_time >= p_start_time
      AND b.end_time <= p_end_time
      AND b.deleted_at IS NULL
    ORDER BY b.start_time;
END;
$$ LANGUAGE plpgsql;

-- ==============================
-- 6) Trigger Function: Audit Logs for All Table Changes
-- ==============================
CREATE OR REPLACE FUNCTION audit_booking_changes()
RETURNS TRIGGER AS $$
DECLARE
    app_user_id BIGINT;
BEGIN
    -- Attempt to get the current user from the session, handle cases where it might not be set
    BEGIN
        app_user_id := current_setting('app.current_user_id', true)::BIGINT;
    EXCEPTION WHEN OTHERS THEN
        app_user_id := NULL;
    END;

    IF TG_OP = 'INSERT' THEN
        INSERT INTO audit_logs(user_id, action, table_name, record_id, new_value)
        VALUES (app_user_id, TG_OP, TG_TABLE_NAME, NEW.id, to_jsonb(NEW));
        RETURN NEW;
    ELSIF TG_OP = 'UPDATE' THEN
        INSERT INTO audit_logs(user_id, action, table_name, record_id, old_value, new_value)
        VALUES (app_user_id, TG_OP, TG_TABLE_NAME, NEW.id, to_jsonb(OLD), to_jsonb(NEW));
        RETURN NEW;
    ELSIF TG_OP = 'DELETE' THEN
        INSERT INTO audit_logs(user_id, action, table_name, record_id, old_value)
        VALUES (app_user_id, TG_OP, TG_TABLE_NAME, OLD.id, to_jsonb(OLD));
        RETURN OLD;
    END IF;
    RETURN NULL; -- Should not be reached
END;
$$ LANGUAGE plpgsql;

-- Attach audit triggers to all relevant tables
DROP TRIGGER IF EXISTS tr_audit_departments ON departments;
CREATE TRIGGER tr_audit_departments
AFTER INSERT OR UPDATE OR DELETE ON departments
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_users ON users;
CREATE TRIGGER tr_audit_users
AFTER INSERT OR UPDATE OR DELETE ON users
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_buildings ON buildings;
CREATE TRIGGER tr_audit_buildings
AFTER INSERT OR UPDATE OR DELETE ON buildings
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_rooms ON rooms;
CREATE TRIGGER tr_audit_rooms
AFTER INSERT OR UPDATE OR DELETE ON rooms
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_terms ON terms;
CREATE TRIGGER tr_audit_terms
AFTER INSERT OR UPDATE OR DELETE ON terms
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_courses ON courses;
CREATE TRIGGER tr_audit_courses
AFTER INSERT OR UPDATE OR DELETE ON courses
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_course_sections ON course_sections;
CREATE TRIGGER tr_audit_course_sections
AFTER INSERT OR UPDATE OR DELETE ON course_sections
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_bookings ON bookings;
CREATE TRIGGER tr_audit_bookings
AFTER INSERT OR UPDATE OR DELETE ON bookings
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

DROP TRIGGER IF EXISTS tr_audit_booking_series ON booking_series;
CREATE TRIGGER tr_audit_booking_series
AFTER INSERT OR UPDATE OR DELETE ON booking_series
FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();

-- =====================================================
-- SECURITY LAYER
-- =====================================================

-- Revoke default PUBLIC usage on schema for tighter security (optional but recommended)
REVOKE ALL ON SCHEMA public FROM PUBLIC;
GRANT USAGE ON SCHEMA public TO PUBLIC;

-- Create login roles (application roles)
-- NOTE: create WITH PASSWORD '...' only for local testing; in production manage using your infra
-- These are LOGIN roles representing application connection identities
DO $$
BEGIN
    -- create login roles if not exists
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
$$;

-- Permission roles (non-login) to be granted to login roles
DO $$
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
$$;

-- Link login roles to permission roles
GRANT role_admin TO app_admin;
GRANT role_instructor TO app_instructor;
GRANT role_viewer TO app_viewer;

-- Revoke default public privileges on tables (recommended)
REVOKE ALL ON ALL TABLES IN SCHEMA public FROM PUBLIC;
REVOKE ALL ON ALL SEQUENCES IN SCHEMA public FROM PUBLIC;
REVOKE ALL ON ALL FUNCTIONS IN SCHEMA public FROM PUBLIC;

-- Grant admin full privileges
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO role_admin;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO role_admin;
GRANT EXECUTE ON ALL FUNCTIONS IN SCHEMA public TO role_admin;

-- Instructor permissions (select reference data + manage their bookings)
GRANT SELECT ON buildings, rooms, terms, courses, course_sections, users TO role_instructor;
GRANT SELECT, INSERT, UPDATE, DELETE ON bookings, booking_series TO role_instructor;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO role_instructor;
GRANT EXECUTE ON FUNCTION is_room_available(BIGINT, TIMESTAMP, TIMESTAMP), get_user_schedule(BIGINT, TIMESTAMP, TIMESTAMP) TO role_instructor;
GRANT EXECUTE ON PROCEDURE create_booking(BIGINT, BIGINT, BIGINT, BIGINT, VARCHAR, TIMESTAMP, TIMESTAMP, booking_status, BOOLEAN, TEXT), create_booking_series(BIGINT, BIGINT, VARCHAR, DATE, DATE, TIME, TIME, booking_frequency, INT[], VARCHAR, TEXT) TO role_instructor;

-- Viewer (read-only)
GRANT SELECT ON buildings, rooms, bookings, terms, courses, users TO role_viewer;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO role_viewer;

-- =====================================================
-- SECURITY VIEWS
-- =====================================================

-- View: public-safe users (no password)
CREATE OR REPLACE VIEW vw_users_public AS
SELECT u.id, u.first_name, u.middle_name, u.last_name, u.email, u.role, u.status, u.department_id, d.name as department_name, u.avatar, u.created_at, u.updated_at
FROM users u
LEFT JOIN departments d ON d.id = u.department_id
WHERE u.deleted_at IS NULL;

GRANT SELECT ON vw_users_public TO role_instructor, role_viewer, role_admin;

-- View: instructor schedule (shows bookings created by the instructor)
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

GRANT SELECT ON vw_instructor_schedule TO role_instructor, role_admin;

-- View: public room availability (no user info)
CREATE OR REPLACE VIEW vw_public_room_availability AS
SELECT 
    r.id AS room_id,
    r.name AS room_name,
    b.start_time,
    b.end_time
FROM rooms r
LEFT JOIN bookings b ON b.room_id = r.id AND b.status = 'confirmed' AND b.deleted_at IS NULL
WHERE r.deleted_at IS NULL;

GRANT SELECT ON vw_public_room_availability TO role_viewer, role_instructor, role_admin;

-- =====================================================
-- ROW LEVEL SECURITY (RLS) for bookings
-- =====================================================
-- Ensure RLS is enabled for the bookings table
ALTER TABLE bookings ENABLE ROW LEVEL SECURITY;
ALTER TABLE bookings FORCE ROW LEVEL SECURITY;

-- Remove old policies before creating new ones
DROP POLICY IF EXISTS instructor_see_own_bookings ON bookings;
DROP POLICY IF EXISTS instructor_insert_own_bookings ON bookings;
DROP POLICY IF EXISTS instructor_update_own_bookings ON bookings;
DROP POLICY IF EXISTS admin_bypass_rls ON bookings;

-- Policy: Admins can see all bookings
CREATE POLICY admin_bypass_rls ON bookings
FOR ALL TO role_admin
USING (TRUE);

-- Policy: Instructors can see bookings they created or are assigned to
CREATE POLICY instructor_see_own_bookings ON bookings
FOR SELECT TO role_instructor
USING (created_by = current_setting('app.current_user_id', true)::BIGINT OR user_id = current_setting('app.current_user_id', true)::BIGINT);

-- Policy: Instructors can only insert bookings for themselves
CREATE POLICY instructor_insert_own_bookings ON bookings
FOR INSERT TO role_instructor
WITH CHECK (created_by = current_setting('app.current_user_id', true)::BIGINT AND user_id = current_setting('app.current_user_id', true)::BIGINT);

-- Policy: Instructors can only update bookings they created
CREATE POLICY instructor_update_own_bookings ON bookings
FOR UPDATE TO role_instructor
USING (created_by = current_setting('app.current_user_id', true)::BIGINT)
WITH CHECK (created_by = current_setting('app.current_user_id', true)::BIGINT);

-- Policy: Instructors can only delete bookings they created
CREATE POLICY instructor_delete_own_bookings ON bookings
FOR DELETE TO role_instructor
USING (created_by = current_setting('app.current_user_id', true)::BIGINT);

-- =====================================================
-- TRIGGER: prevent instructors from editing others' bookings at DB level
-- =====================================================
DROP TRIGGER IF EXISTS tr_block_cross_edit ON bookings;

CREATE OR REPLACE FUNCTION prevent_cross_user_update()
RETURNS trigger AS $$
BEGIN
    -- Check if the user is an instructor (not an admin)
    IF (SELECT role FROM users WHERE id = current_setting('app.current_user_id', true)::BIGINT AND deleted_at IS NULL) = 'instructor' THEN
        -- An instructor cannot change the creator of the booking
        IF NEW.created_by <> OLD.created_by THEN
            RAISE EXCEPTION 'You cannot change the creator of a booking.';
        END IF;

        -- An instructor can only modify bookings they created
        IF OLD.created_by <> current_setting('app.current_user_id', true)::BIGINT THEN
            RAISE EXCEPTION 'You can only modify bookings that you have created.';
        END IF;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tr_block_cross_edit
BEFORE UPDATE ON bookings
FOR EACH ROW
EXECUTE FUNCTION prevent_cross_user_update();

-- =====================================================
-- ADDITIONAL RECOMMENDATIONS (comments only)
-- =====================================================
-- 1) Your application should call: SELECT set_config('app.current_user_id', '<user_id>', false);
--    immediately after opening a session/connection so that RLS policies work correctly.
-- 2) Manage app_* login roles and their passwords through your deployment pipeline; do not hardcode passwords in files.
-- 3) Consider using pgcrypto for column-level encryption if you need to encrypt sensitive columns.
-- 4) Consider creating views that return counts and availability windows for efficient public queries.

-- End of SQL bundle
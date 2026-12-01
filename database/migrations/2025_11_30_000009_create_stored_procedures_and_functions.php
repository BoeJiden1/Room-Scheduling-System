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
        // ==============================
        // 1) Room Availability Function
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE FUNCTION is_room_available(
                p_room_id BIGINT,
                p_start_time TIMESTAMP,
                p_end_time TIMESTAMP
            ) RETURNS BOOLEAN AS \$\$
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
            \$\$ LANGUAGE plpgsql;
        ");

        // ==============================
        // 2) Create Booking Procedure
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE PROCEDURE create_booking(
                p_user_id BIGINT,
                p_room_id BIGINT,
                p_booking_series_id BIGINT DEFAULT NULL,
                p_course_section_id BIGINT DEFAULT NULL,
                p_title VARCHAR DEFAULT NULL,
                p_start_time TIMESTAMP DEFAULT NULL,
                p_end_time TIMESTAMP DEFAULT NULL,
                p_status VARCHAR DEFAULT 'confirmed',
                p_is_approved BOOLEAN DEFAULT TRUE,
                p_notes TEXT DEFAULT NULL
            )
            LANGUAGE plpgsql
            AS \$\$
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
            \$\$;
        ");

        // ==============================
        // 3) Generate Recurring Dates Function
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE FUNCTION generate_recurring_dates(
                p_start_date DATE,
                p_end_date DATE,
                p_frequency VARCHAR,
                p_repeat_on INT[] DEFAULT NULL
            ) RETURNS DATE[] AS \$\$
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
            \$\$ LANGUAGE plpgsql;
        ");

        // ==============================
        // 4) Create Booking Series Procedure
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE PROCEDURE create_booking_series(
                p_user_id BIGINT,
                p_room_id BIGINT,
                p_title VARCHAR,
                p_start_date DATE,
                p_end_date DATE,
                p_start_time TIME,
                p_end_time TIME,
                p_frequency VARCHAR,
                p_repeat_on INT[] DEFAULT NULL,
                p_status VARCHAR DEFAULT 'active',
                p_notes TEXT DEFAULT NULL
            )
            LANGUAGE plpgsql
            AS \$\$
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
                    'confirmed',
                    TRUE,
                    p_notes,
                    p_user_id
                FROM UNNEST(generate_recurring_dates(p_start_date, p_end_date, p_frequency, p_repeat_on)) AS recurring_date;
                -- The audit logs for each of these bookings will be created by the booking trigger.
            END;
            \$\$;
        ");

        // ==============================
        // 5) Get User Schedule Function
        // ==============================
        DB::unprepared("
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
                status VARCHAR,
                notes TEXT,
                is_approved BOOLEAN
            ) AS \$\$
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
            \$\$ LANGUAGE plpgsql;
        ");

        // ==============================
        // 6) Trigger Function: Audit Logs for All Table Changes
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE FUNCTION audit_booking_changes()
            RETURNS TRIGGER AS \$\$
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
            \$\$ LANGUAGE plpgsql;
        ");

        // Attach audit triggers to all relevant tables
        $auditedTables = [
            'departments',
            'users',
            'buildings',
            'rooms',
            'terms',
            'courses',
            'course_sections',
            'bookings',
            'booking_series',
        ];

        foreach ($auditedTables as $table) {
            DB::unprepared("DROP TRIGGER IF EXISTS tr_audit_{$table} ON {$table};");
            DB::unprepared("
                CREATE TRIGGER tr_audit_{$table}
                AFTER INSERT OR UPDATE OR DELETE ON {$table}
                FOR EACH ROW EXECUTE FUNCTION audit_booking_changes();
            ");
        }

        // ==============================
        // 7) Trigger: Prevent Cross-User Update
        // ==============================
        DB::unprepared("
            CREATE OR REPLACE FUNCTION prevent_cross_user_update()
            RETURNS trigger AS \$\$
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
            \$\$ LANGUAGE plpgsql;
        ");

        DB::unprepared("DROP TRIGGER IF EXISTS tr_block_cross_edit ON bookings;");
        DB::unprepared("
            CREATE TRIGGER tr_block_cross_edit
            BEFORE UPDATE ON bookings
            FOR EACH ROW
            EXECUTE FUNCTION prevent_cross_user_update();
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop triggers
        DB::unprepared("DROP TRIGGER IF EXISTS tr_block_cross_edit ON bookings;");
        
        // Drop audit triggers for all audited tables
        $auditedTables = [
            'departments',
            'users',
            'buildings',
            'rooms',
            'terms',
            'courses',
            'course_sections',
            'bookings',
            'booking_series',
        ];

        foreach ($auditedTables as $table) {
            DB::unprepared("DROP TRIGGER IF EXISTS tr_audit_{$table} ON {$table};");
        }

        // Drop functions and procedures
        DB::unprepared("DROP FUNCTION IF EXISTS prevent_cross_user_update() CASCADE;");
        DB::unprepared("DROP FUNCTION IF EXISTS audit_booking_changes() CASCADE;");
        DB::unprepared("DROP FUNCTION IF EXISTS get_user_schedule(BIGINT, TIMESTAMP, TIMESTAMP) CASCADE;");
        DB::unprepared("DROP PROCEDURE IF EXISTS create_booking_series(BIGINT, BIGINT, VARCHAR, DATE, DATE, TIME, TIME, VARCHAR, INT[], VARCHAR, TEXT) CASCADE;");
        DB::unprepared("DROP FUNCTION IF EXISTS generate_recurring_dates(DATE, DATE, VARCHAR, INT[]) CASCADE;");
        DB::unprepared("DROP PROCEDURE IF EXISTS create_booking(BIGINT, BIGINT, BIGINT, BIGINT, VARCHAR, TIMESTAMP, TIMESTAMP, VARCHAR, BOOLEAN, TEXT) CASCADE;");
        DB::unprepared("DROP FUNCTION IF EXISTS is_room_available(BIGINT, TIMESTAMP, TIMESTAMP) CASCADE;");
    }
};

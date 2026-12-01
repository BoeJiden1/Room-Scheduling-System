<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure only one term is active before adding constraint
        // Keep only the most recent active term
        DB::statement("
            UPDATE terms 
            SET is_active = false 
            WHERE is_active = true 
            AND id NOT IN (
                SELECT id FROM terms 
                WHERE is_active = true 
                AND deleted_at IS NULL 
                ORDER BY start_date DESC 
                LIMIT 1
            )
        ");

        // Add partial unique index to ensure only one active term (PostgreSQL)
        DB::statement('CREATE UNIQUE INDEX terms_single_active_idx ON terms ((1)) WHERE is_active = true AND deleted_at IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS terms_single_active_idx');
    }
};

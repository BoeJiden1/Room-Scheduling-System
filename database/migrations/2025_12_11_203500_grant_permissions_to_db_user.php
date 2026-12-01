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
        // Grant role_admin to the current user (which is the app user)
        // so that they can bypass RLS or having full permissions as defined in the rules.
        DB::statement('GRANT role_admin TO CURRENT_USER');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We cannot easily know "which" user was current, so we might skip revoking
        // or revoke from current_user if we are sure. 
        // Best effort:
        DB::statement('REVOKE role_admin FROM CURRENT_USER');
    }
};

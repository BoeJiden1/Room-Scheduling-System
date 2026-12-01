<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add department_id foreign key to users table and remove old department column
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('phone')->constrained('departments')->nullOnDelete();
        });

        // Remove the old department string column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('department');
        });

        // Add department_id foreign key to courses table and remove old department column
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->after('description')->constrained('departments')->nullOnDelete();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore department column to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('department', 100)->nullable()->after('phone');
            $table->dropConstrainedForeignId('department_id');
        });

        // Restore department column to courses table
        Schema::table('courses', function (Blueprint $table) {
            $table->string('department', 100)->nullable()->after('description');
            $table->dropConstrainedForeignId('department_id');
        });
    }
};

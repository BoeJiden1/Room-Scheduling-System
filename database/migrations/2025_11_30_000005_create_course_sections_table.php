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
        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->string('section_code', 50);
            $table->foreignId('instructor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('capacity')->unsigned();
            $table->json('meeting_pattern')->nullable();
            $table->string('status', 20)->default('active');
            $table->boolean('is_lab')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['course_id', 'term_id', 'section_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_sections');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('session_id')->constrained('course_sessions')->restrictOnDelete();
            $table->longText('study_notes')->nullable();
            $table->timestamps();
            $table->unique(['participant_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
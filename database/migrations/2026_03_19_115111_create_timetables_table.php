<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->enum('day', ['Monday','Tuesday','Wednesday','Thursday','Friday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Prevent duplicate: same stream + day + time slot
            $table->unique(['stream_id','day','start_time'], 'stream_day_time_unique');
            // Prevent teacher double-booking
            $table->unique(['teacher_id','day','start_time'], 'teacher_day_time_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
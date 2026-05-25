<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Classes: Standard 1-7 (Primary School)
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Standard One, Standard Two, etc.
            $table->integer('level'); // 1-7
            $table->timestamps();
        });

        // Streams: A, B, C for primary school
        Schema::create('streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->string('name'); // A, B, C
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('streams');
        Schema::dropIfExists('classes');
    }
};

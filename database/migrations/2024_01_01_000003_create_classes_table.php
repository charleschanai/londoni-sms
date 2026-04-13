<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Classes: Form 1-6
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Form 1, Form 2, etc.
            $table->integer('level'); // 1-6
            $table->enum('level_type', ['o_level', 'a_level']);
            $table->timestamps();
        });

        // Streams: A-F for O-level, A-B for A-level
        Schema::create('streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->string('name'); // A, B, C, D, E, F
            $table->enum('combination', ['general','science','business','arts','language','EGM','HKL','HGL','HGK'])->nullable();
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

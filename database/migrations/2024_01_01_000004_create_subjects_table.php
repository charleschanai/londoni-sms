<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_sw'); // Swahili name
            $table->string('code')->unique();
            $table->enum('level_type', ['o_level', 'a_level', 'both'])->default('o_level');
            $table->boolean('is_core')->default(false); // compulsory subject
            $table->timestamps();
        });

        // Subject-Stream assignments (which subjects belong to which streams)
        Schema::create('stream_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->unique(['stream_id', 'subject_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stream_subjects');
        Schema::dropIfExists('subjects');
    }
};

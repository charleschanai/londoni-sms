<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Midterm Exam", "Final Exam"
            $table->string('name_sw');
            $table->enum('type', ['midterm', 'terminal', 'annual', 'mock', 'cat']);
            $table->foreignId('term_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');
            $table->date('exam_date')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->decimal('marks', 5, 2)->nullable();
            $table->string('grade')->nullable(); // A, B, C, D, F
            $table->integer('grade_point')->nullable(); // 1-7
            $table->foreignId('entered_by')->nullable()->constrained('users')->onDelete('set null');
            $table->unique(['student_id', 'exam_id', 'subject_id']);
            $table->timestamps();
        });

        Schema::create('result_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->decimal('average_marks', 5, 2)->default(0);
            $table->string('division')->nullable(); // I, II, III, IV, 0
            $table->integer('position')->nullable();
            $table->integer('subjects_count')->default(0);
            $table->decimal('best7_total', 8, 2)->default(0);
            $table->integer('best7_points')->default(0);
            $table->unique(['student_id', 'exam_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_summaries');
        Schema::dropIfExists('results');
        Schema::dropIfExists('exams');
    }
};

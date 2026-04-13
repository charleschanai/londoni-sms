<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Exam, AcademicYear, Term};

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📝 Inaunda mitihani...');

        $year  = AcademicYear::where('is_current', true)->first();
        $terms = Term::where('academic_year_id', $year->id)->orderBy('id')->get();

        $exams = [
            [
                'name'             => 'Midterm Examination — Term I',
                'name_sw'          => 'Mtihani wa Katikati — Muhula I',
                'type'             => 'midterm',
                'term_id'          => $terms[0]->id,
                'academic_year_id' => $year->id,
                'exam_date'        => '2024-03-04',
                'is_published'     => true,
            ],
            [
                'name'             => 'Terminal Examination — Term II',
                'name_sw'          => 'Mtihani wa Mwisho — Muhula II',
                'type'             => 'terminal',
                'term_id'          => $terms[1]->id,
                'academic_year_id' => $year->id,
                'exam_date'        => '2024-08-02',
                'is_published'     => true,
            ],
            [
                'name'             => 'Mock Examination — Term III',
                'name_sw'          => 'Mtihani wa Mazoezi — Muhula III',
                'type'             => 'mock',
                'term_id'          => $terms[2]->id,
                'academic_year_id' => $year->id,
                'exam_date'        => '2024-10-07',
                'is_published'     => true,
            ],
        ];

        foreach ($exams as $exam) {
            Exam::create($exam);
        }

        $this->command->info('  ✓ Mitihani 3 imeundwa (Midterm, Terminal, Mock) — yote yamechapishwa');
    }
}

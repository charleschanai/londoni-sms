<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Student, Exam, Result, Stream, AcademicYear};
use App\Services\GradingService;

class ResultSeeder extends Seeder
{
    protected GradingService $grading;

    // Performance bands: [min_mark, max_mark, weight]
    // Realistic distribution: 15% excellent, 25% good, 35% average, 15% weak, 10% fail
    protected array $bands = [
        ['min' => 75, 'max' => 98,  'weight' => 15], // Division I material
        ['min' => 60, 'max' => 74,  'weight' => 25], // Division II
        ['min' => 45, 'max' => 59,  'weight' => 35], // Division III
        ['min' => 30, 'max' => 44,  'weight' => 15], // Division IV
        ['min' => 10, 'max' => 29,  'weight' => 10], // Division 0
    ];

    public function run(): void
    {
        $this->grading = new GradingService();

        $this->command->info('📊 Inaweka alama za wanafunzi wote (hii itachukua dakika 2-4)...');

        $year    = AcademicYear::where('is_current', true)->first();
        $exams   = Exam::where('academic_year_id', $year->id)->get();
        $streams = Stream::where('academic_year_id', $year->id)->with('schoolClass')->get();
        $admin   = \App\Models\User::where('role','admin')->first();

        // Cache subject assignments per stream
        $streamSubjectsCache = [];
        foreach ($streams as $stream) {
            $streamSubjectsCache[$stream->id] = DB::table('stream_subjects')
                ->where('stream_id', $stream->id)
                ->pluck('subject_id')
                ->toArray();
        }

        // Assign performance profile to each student (stable across exams)
        $studentProfiles = [];
        $allStudents = Student::select('id','current_stream_id')->get();
        foreach ($allStudents as $s) {
            $studentProfiles[$s->id] = $this->assignBand($s->id);
        }

        $examCount = 0;
        foreach ($exams as $exam) {
            $this->command->info("  → Exam: {$exam->name}");

            foreach ($streams as $stream) {
                $levelType  = $stream->schoolClass->level_type;
                $subjectIds = $streamSubjectsCache[$stream->id] ?? [];
                if (empty($subjectIds)) continue;

                $students = Student::where('current_stream_id', $stream->id)->get();

                $resultRows = [];
                foreach ($students as $student) {
                    $band    = $studentProfiles[$student->id] ?? 2;
                    $bandCfg = $this->bands[$band];

                    foreach ($subjectIds as $subjectId) {
                        // Vary marks per subject (±10 from student's band base)
                        $base  = rand($bandCfg['min'], $bandCfg['max']);
                        $marks = max(0, min(100, $base + rand(-8, 8)));
                        $marks = round($marks, 1);

                        $gradeData = $levelType === 'a_level'
                            ? $this->grading->getALevelGrade($marks)
                            : $this->grading->getOLevelGrade($marks);

                        $resultRows[] = [
                            'student_id'  => $student->id,
                            'exam_id'     => $exam->id,
                            'subject_id'  => $subjectId,
                            'stream_id'   => $stream->id,
                            'marks'       => $marks,
                            'grade'       => $gradeData['grade'],
                            'grade_point' => $gradeData['point'],
                            'entered_by'  => $admin?->id,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ];
                    }
                }

                // Bulk insert in chunks
                foreach (array_chunk($resultRows, 200) as $chunk) {
                    DB::table('results')->insertOrIgnore($chunk);
                }

                // Compute summaries for all students in this stream
                foreach ($students as $student) {
                    $this->grading->computeStudentSummary($student->id, $exam->id);
                }

                // Rank all students in this stream
                $this->grading->computeStreamPositions($stream->id, $exam->id);
            }

            $examCount++;
        }

        $total = DB::table('results')->count();
        $this->command->info("  ✓ Rekodi {$total} za matokeo zimeingizwa na kuhesabiwa");
    }

    /**
     * Assign a performance band to a student.
     * Uses weighted random based on realistic school distribution.
     */
    protected function assignBand(int $studentId): int
    {
        // Deterministic but varied based on student ID
        $seed = $studentId % 100;
        if ($seed < 15)  return 0; // 15% excellent
        if ($seed < 40)  return 1; // 25% good
        if ($seed < 75)  return 2; // 35% average
        if ($seed < 90)  return 3; // 15% weak
        return 4;                  // 10% fail
    }
}

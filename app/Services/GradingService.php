<?php

namespace App\Services;

use App\Models\Result;
use App\Models\ResultSummary;
use App\Models\Student;
use App\Models\Exam;
use App\Models\Stream;
use Illuminate\Support\Collection;

class GradingService
{
    // ─── O-Level Grading ────────────────────────────────────────────────
    public function getOLevelGrade(float $marks): array
    {
        if ($marks >= 75) return ['grade' => 'A', 'point' => 1];
        if ($marks >= 65) return ['grade' => 'B', 'point' => 2];
        if ($marks >= 45) return ['grade' => 'C', 'point' => 3];
        if ($marks >= 30) return ['grade' => 'D', 'point' => 4];
        return ['grade' => 'F', 'point' => 5];
    }

    // ─── A-Level Grading ────────────────────────────────────────────────
    public function getALevelGrade(float $marks): array
    {
        if ($marks >= 80) return ['grade' => 'A', 'point' => 1];
        if ($marks >= 70) return ['grade' => 'B', 'point' => 2];
        if ($marks >= 60) return ['grade' => 'C', 'point' => 3];
        if ($marks >= 50) return ['grade' => 'D', 'point' => 4];
        if ($marks >= 40) return ['grade' => 'E', 'point' => 5];
        if ($marks >= 30) return ['grade' => 'S', 'point' => 6];
        return ['grade' => 'F', 'point' => 7];
    }

    // ─── O-Level Division (based on best 7 subjects) ─────────────────────
    public function getOLevelDivision(int $best7Points): string
    {
        if ($best7Points >= 7  && $best7Points <= 17) return 'I';
        if ($best7Points >= 18 && $best7Points <= 21) return 'II';
        if ($best7Points >= 22 && $best7Points <= 25) return 'III';
        if ($best7Points >= 26 && $best7Points <= 33) return 'IV';
        return '0'; // Division Zero (fail)
    }

    // ─── A-Level Division ────────────────────────────────────────────────
    public function getALevelDivision(int $points): string
    {
        if ($points >= 3  && $points <= 9)  return 'I';
        if ($points >= 10 && $points <= 12) return 'II';
        if ($points >= 13 && $points <= 17) return 'III';
        if ($points >= 18 && $points <= 19) return 'IV';
        return '0';
    }

    // ─── Calculate and store result for one student + subject ─────────────
    public function calculateAndSaveGrade(Result $result, string $levelType): void
    {
        $marks = (float) $result->marks;

        $gradeData = $levelType === 'a_level'
            ? $this->getALevelGrade($marks)
            : $this->getOLevelGrade($marks);

        $result->update([
            'grade'       => $gradeData['grade'],
            'grade_point' => $gradeData['point'],
        ]);
    }

    // ─── Compute full summary for a student in an exam ───────────────────
    public function computeStudentSummary(int $studentId, int $examId): ResultSummary
    {
        $results = Result::where('student_id', $studentId)
            ->where('exam_id', $examId)
            ->whereNotNull('marks')
            ->with('subject')
            ->get();

        $student    = Student::findOrFail($studentId);
        $streamId   = $student->current_stream_id;
        $levelType  = $student->stream?->schoolClass?->level_type ?? 'o_level';

        // Re-calculate all grades first
        foreach ($results as $result) {
            $this->calculateAndSaveGrade($result, $levelType);
            $result->refresh();
        }

        $subjectsCount = $results->count();
        $totalMarks    = $results->sum('marks');
        $avgMarks      = $subjectsCount > 0 ? round($totalMarks / $subjectsCount, 2) : 0;

        // Best 7 logic (sort by grade_point ASC = best grades first)
        $sorted         = $results->sortBy('grade_point')->take(7);
        $best7Points    = $sorted->sum('grade_point');
        $best7Total     = $sorted->sum('marks');

        $division = $levelType === 'a_level'
            ? $this->getALevelDivision($best7Points)
            : $this->getOLevelDivision($best7Points);

        $summary = ResultSummary::updateOrCreate(
            ['student_id' => $studentId, 'exam_id' => $examId],
            [
                'stream_id'      => $streamId,
                'total_marks'    => $totalMarks,
                'average_marks'  => $avgMarks,
                'division'       => $division,
                'subjects_count' => $subjectsCount,
                'best7_total'    => $best7Total,
                'best7_points'   => $best7Points,
            ]
        );

        return $summary;
    }

    // ─── Compute positions for all students in a stream for an exam ───────
    public function computeStreamPositions(int $streamId, int $examId): void
    {
        $summaries = ResultSummary::where('stream_id', $streamId)
            ->where('exam_id', $examId)
            ->orderByDesc('average_marks')
            ->get();

        $position = 1;
        foreach ($summaries as $summary) {
            $summary->update(['position' => $position]);
            $position++;
        }
    }

    // ─── Compute all summaries for a whole stream + exam ─────────────────
    public function computeStreamResults(int $streamId, int $examId): void
    {
        $students = Student::where('current_stream_id', $streamId)->get();

        foreach ($students as $student) {
            $this->computeStudentSummary($student->id, $examId);
        }

        $this->computeStreamPositions($streamId, $examId);
    }

    // ─── Get grade color for UI ───────────────────────────────────────────
    public function gradeColor(string $grade): string
    {
        return match ($grade) {
            'A'     => 'success',
            'B'     => 'primary',
            'C'     => 'info',
            'D'     => 'warning',
            'E','S' => 'secondary',
            default => 'danger',
        };
    }

    // ─── Get division color for UI ────────────────────────────────────────
    public function divisionColor(string $division): string
    {
        return match ($division) {
            'I'     => 'success',
            'II'    => 'primary',
            'III'   => 'info',
            'IV'    => 'warning',
            default => 'danger',
        };
    }

    // ─── Summary stats for a stream ───────────────────────────────────────
    public function streamStats(int $streamId, int $examId): array
    {
        $summaries = ResultSummary::where('stream_id', $streamId)
            ->where('exam_id', $examId)
            ->get();

        $divCounts = $summaries->groupBy('division')->map->count();

        return [
            'total_students' => $summaries->count(),
            'avg_marks'      => $summaries->avg('average_marks'),
            'highest'        => $summaries->max('average_marks'),
            'lowest'         => $summaries->min('average_marks'),
            'divisions'      => [
                'I'   => $divCounts->get('I', 0),
                'II'  => $divCounts->get('II', 0),
                'III' => $divCounts->get('III', 0),
                'IV'  => $divCounts->get('IV', 0),
                '0'   => $divCounts->get('0', 0),
            ],
        ];
    }
}

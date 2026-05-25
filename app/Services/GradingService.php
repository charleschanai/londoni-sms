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
    // ─── Primary School Grading (Tanzania) ────────────────────────────
    public function getPrimaryGrade(float $marks): array
    {
        if ($marks >= 81) return ['grade' => 'A', 'point' => 1, 'description' => 'Excellent'];
        if ($marks >= 61) return ['grade' => 'B', 'point' => 2, 'description' => 'Very Good'];
        if ($marks >= 41) return ['grade' => 'C', 'point' => 3, 'description' => 'Good'];
        if ($marks >= 21) return ['grade' => 'D', 'point' => 4, 'description' => 'Satisfactory'];
        return ['grade' => 'F', 'point' => 5, 'description' => 'Fail'];
    }

    // ─── Calculate and store result for one student + subject ─────────────
    public function calculateAndSaveGrade(Result $result): void
    {
        $marks = (float) $result->marks;
        $gradeData = $this->getPrimaryGrade($marks);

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

        // Re-calculate all grades first
        foreach ($results as $result) {
            $this->calculateAndSaveGrade($result);
            $result->refresh();
        }

        $subjectsCount = $results->count();
        $totalMarks    = $results->sum('marks');
        $avgMarks      = $subjectsCount > 0 ? round($totalMarks / $subjectsCount, 2) : 0;

        // Best performers (sort by grade_point ASC = best grades first)
        $sorted         = $results->sortBy('grade_point');
        $bestPoints     = $sorted->sum('grade_point');
        $bestTotal      = $sorted->sum('marks');

        // Primary school: Performance levels instead of divisions
        $performanceLevel = $this->getPerformanceLevel($avgMarks);

        $summary = ResultSummary::updateOrCreate(
            ['student_id' => $studentId, 'exam_id' => $examId],
            [
                'stream_id'      => $streamId,
                'total_marks'    => $totalMarks,
                'average_marks'  => $avgMarks,
                'division'       => $performanceLevel,
                'subjects_count' => $subjectsCount,
                'best7_total'    => $bestTotal,
                'best7_points'   => $bestPoints,
            ]
        );

        return $summary;
    }

    // ─── Performance Level (Primary School) ────────────────────────────
    public function getPerformanceLevel(float $avgMarks): string
    {
        if ($avgMarks >= 81) return 'Distinction';
        if ($avgMarks >= 61) return 'Merit';
        if ($avgMarks >= 41) return 'Credit';
        if ($avgMarks >= 21) return 'Pass';
        return 'Fail';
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
            'A' => 'success',
            'B' => 'primary',
            'C' => 'info',
            'D' => 'warning',
            default => 'danger',
        };
    }

    // ─── Get performance level color for UI ──────────────────────────────
    public function divisionColor(string $division): string
    {
        return match ($division) {
            'Distinction' => 'success',
            'Merit'       => 'primary',
            'Credit'      => 'info',
            'Pass'        => 'warning',
            default       => 'danger',
        };
    }

    // ─── Summary stats for a stream ───────────────────────────────────────
    public function streamStats(int $streamId, int $examId): array
    {
        $summaries = ResultSummary::where('stream_id', $streamId)
            ->where('exam_id', $examId)
            ->get();

        $levelCounts = $summaries->groupBy('division')->map->count();

        return [
            'total_students' => $summaries->count(),
            'avg_marks'      => $summaries->avg('average_marks'),
            'highest'        => $summaries->max('average_marks'),
            'lowest'         => $summaries->min('average_marks'),
            'performance'    => [
                'Distinction' => $levelCounts->get('Distinction', 0),
                'Merit'       => $levelCounts->get('Merit', 0),
                'Credit'      => $levelCounts->get('Credit', 0),
                'Pass'        => $levelCounts->get('Pass', 0),
                'Fail'        => $levelCounts->get('Fail', 0),
            ],
        ];
    }

    // ─── AI-Powered Performance Prediction ──────────────────────────────
    public function predictStudentPerformance(int $studentId): array
    {
        // AI mode: Analyze historical performance
        $results = Result::where('student_id', $studentId)
            ->whereNotNull('marks')
            ->with('exam')
            ->get();

        if ($results->count() < 3) {
            return ['prediction' => 'Insufficient data', 'confidence' => 0];
        }

        $avgMarks = $results->avg('marks');
        $trend = $this->calculateTrend($results);

        $prediction = match (true) {
            $avgMarks >= 81 && $trend >= 0 => 'Excellent - Expected A',
            $avgMarks >= 61 && $trend >= 0 => 'Very Good - Expected B',
            $avgMarks >= 41 => 'Good - Expected C',
            $avgMarks >= 21 => 'Satisfactory - Expected D',
            default => 'Needs Improvement - Expected F',
        };

        return [
            'prediction' => $prediction,
            'confidence' => min(95, $results->count() * 10),
            'trend' => $trend > 0 ? 'Improving' : ($trend < 0 ? 'Declining' : 'Stable')
        ];
    }

    private function calculateTrend(Collection $results): float
    {
        $sorted = $results->sortBy('exam.exam_date');
        $firstHalf = $sorted->take(ceil($sorted->count() / 2))->avg('marks');
        $secondHalf = $sorted->skip(ceil($sorted->count() / 2))->avg('marks');

        return $secondHalf - $firstHalf;
    }
}

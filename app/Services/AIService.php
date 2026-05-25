<?php

namespace App\Services;

use App\Models\{Student, Result, Exam, Stream, Subject};
use Illuminate\Support\Collection;

class AIService
{
    /**
     * AI-Powered Student Performance Prediction
     */
    public function predictStudentPerformance(int $studentId): array
    {
        $results = Result::where('student_id', $studentId)
            ->whereNotNull('marks')
            ->with('exam')
            ->orderBy('exam.exam_date')
            ->get();

        if ($results->count() < 3) {
            return [
                'prediction' => 'Data ya kutosha haijapatikana',
                'prediction_en' => 'Insufficient data',
                'confidence' => 0,
                'grade_prediction' => 'N/A',
                'trend' => 'stable'
            ];
        }

        $avgMarks = $results->avg('marks');
        $trend = $this->calculateTrend($results);
        $gradePrediction = $this->predictGrade($avgMarks, $trend);

        return [
            'prediction' => $this->getPredictionText($avgMarks, $trend),
            'prediction_en' => $this->getPredictionTextEn($avgMarks, $trend),
            'confidence' => min(95, $results->count() * 15),
            'grade_prediction' => $gradePrediction,
            'trend' => $trend > 0 ? 'improving' : ($trend < 0 ? 'declining' : 'stable'),
            'trend_sw' => $trend > 0 ? 'inaibuka' : ($trend < 0 ? 'inashuka' : 'imetulia'),
            'average' => round($avgMarks, 2),
            'total_exams' => $results->count()
        ];
    }

    /**
     * AI-Powered Class Performance Analysis
     */
    public function analyzeClassPerformance(int $streamId): array
    {
        $stream = Stream::with(['students.results.subject', 'schoolClass'])->findOrFail($streamId);

        $students = $stream->students;
        $totalStudents = $students->count();

        if ($totalStudents === 0) {
            return ['status' => 'empty', 'message' => 'Hakuna wanafunzi'];
        }

        $allResults = Result::whereIn('student_id', $students->pluck('id'))
            ->whereNotNull('marks')
            ->get();

        $avgMarks = $allResults->avg('marks');
        $passRate = $this->calculatePassRate($allResults);
        $weakSubjects = $this->identifyWeakSubjects($allResults);
        $strongSubjects = $this->identifyStrongSubjects($allResults);

        return [
            'stream_name' => $stream->full_name,
            'total_students' => $totalStudents,
            'average_marks' => round($avgMarks, 2),
            'pass_rate' => $passRate,
            'weak_subjects' => $weakSubjects,
            'strong_subjects' => $strongSubjects,
            'recommendations' => $this->generateRecommendations($weakSubjects, $passRate),
            'risk_students' => $this->identifyAtRiskStudents($allResults)
        ];
    }

    /**
     * AI-Powered Smart Timetable Suggestions
     */
    public function suggestTimetable(int $streamId): array
    {
        $stream = Stream::with('schoolClass')->findOrFail($streamId);
        $level = $stream->schoolClass->level;

        // Primary school best practices for subject scheduling
        $suggestions = [
            'morning_subjects' => ['Mathematics', 'Kiswahili', 'English'], // Hard subjects in morning
            'afternoon_subjects' => ['Creative Arts', 'Physical Education', 'Vocational Skills'],
            'break_times' => ['10:10', '12:40'], // Break times
            'max_periods_per_day' => 8,
            'recommended_schedule' => $this->generateSmartSchedule($level)
        ];

        return $suggestions;
    }

    /**
     * Calculate performance trend
     */
    private function calculateTrend(Collection $results): float
    {
        $sorted = $results->sortBy('exam.exam_date');
        $half = ceil($sorted->count() / 2);
        $firstHalf = $sorted->take($half)->avg('marks');
        $secondHalf = $sorted->skip($half)->avg('marks');

        return $secondHalf - $firstHalf;
    }

    /**
     * Predict grade based on average and trend
     */
    private function predictGrade(float $avg, float $trend): string
    {
        $adjustedAvg = $avg + ($trend * 0.5);

        if ($adjustedAvg >= 81) return 'A';
        if ($adjustedAvg >= 61) return 'B';
        if ($adjustedAvg >= 41) return 'C';
        if ($adjustedAvg >= 21) return 'D';
        return 'F';
    }

    /**
     * Get prediction text in Swahili
     */
    private function getPredictionText(float $avg, float $trend): string
    {
        if ($avg >= 81 && $trend >= 0) return 'Utabainisha - Grade A inatarajiwa';
        if ($avg >= 61 && $trend >= 0) return 'Utakuwa bora - Grade B inatarajiwa';
        if ($avg >= 41) return 'Utapita vizuri - Grade C inatarajiwa';
        if ($avg >= 21) return 'Utapita - Grade D inatarajiwa';
        return 'Inahitaji mazoezi zaidi - Grade F inatarajiwa';
    }

    /**
     * Get prediction text in English
     */
    private function getPredictionTextEn(float $avg, float $trend): string
    {
        if ($avg >= 81 && $trend >= 0) return 'Excellent - Grade A expected';
        if ($avg >= 61 && $trend >= 0) return 'Very Good - Grade B expected';
        if ($avg >= 41) return 'Good - Grade C expected';
        if ($avg >= 21) return 'Pass - Grade D expected';
        return 'Needs improvement - Grade F expected';
    }

    /**
     * Calculate pass rate (marks >= 21)
     */
    private function calculatePassRate(Collection $results): float
    {
        $total = $results->count();
        if ($total === 0) return 0;

        $passed = $results->where('marks', '>=', 21)->count();
        return round(($passed / $total) * 100, 2);
    }

    /**
     * Identify weak subjects (average < 41)
     */
    private function identifyWeakSubjects(Collection $results): array
    {
        return $results->groupBy('subject.name')
            ->map(function ($group) {
                return [
                    'subject' => $group->first()->subject->name,
                    'average' => round($group->avg('marks'), 2),
                    'grade' => $this->predictGrade($group->avg('marks'), 0)
                ];
            })
            ->filter(fn($item) => $item['average'] < 41)
            ->sortBy('average')
            ->values()
            ->toArray();
    }

    /**
     * Identify strong subjects (average >= 61)
     */
    private function identifyStrongSubjects(Collection $results): array
    {
        return $results->groupBy('subject.name')
            ->map(function ($group) {
                return [
                    'subject' => $group->first()->subject->name,
                    'average' => round($group->avg('marks'), 2),
                    'grade' => $this->predictGrade($group->avg('marks'), 0)
                ];
            })
            ->filter(fn($item) => $item['average'] >= 61)
            ->sortByDesc('average')
            ->values()
            ->toArray();
    }

    /**
     * Generate AI recommendations
     */
    private function generateRecommendations(array $weakSubjects, float $passRate): array
    {
        $recommendations = [];

        if ($passRate < 50) {
            $recommendations[] = 'Darasa lina hitaji kubwa la msaada - rejea kozi za msingi';
            $recommendations[] = 'Punguza idadi ya wanafunzi kwa kundi la vidato';
        }

        foreach ($weakSubjects as $subject) {
            $recommendations[] = "Zidisha mazoezi ya {$subject['subject']} (Wastani: {$subject['average']})";
        }

        if (empty($recommendations)) {
            $recommendations[] = 'Darasa linaendelea vizuri - endelea na mbinu hii';
        }

        return $recommendations;
    }

    /**
     * Identify at-risk students (average < 21)
     */
    private function identifyAtRiskStudents(Collection $results): array
    {
        $studentAverages = $results->groupBy('student_id')
            ->map(function ($group) {
                return [
                    'student_id' => $group->first()->student_id,
                    'student_name' => $group->first()->student->user->name ?? 'Unknown',
                    'average' => round($group->avg('marks'), 2)
                ];
            })
            ->filter(fn($item) => $item['average'] < 21)
            ->sortBy('average')
            ->values()
            ->toArray();

        return $studentAverages;
    }

    /**
     * Generate smart schedule based on level
     */
    private function generateSmartSchedule(int $level): array
    {
        // Standard schedule for primary school
        $schedule = [
            ['time' => '07:30-08:10', 'subject' => 'Mathematics', 'reason' => 'Morning energy best for math'],
            ['time' => '08:10-08:50', 'subject' => 'Kiswahili', 'reason' => 'Continue with languages'],
            ['time' => '08:50-09:30', 'subject' => 'English', 'reason' => 'Language practice'],
            ['time' => '09:30-10:10', 'subject' => 'Science and Technology', 'reason' => 'Practical before break'],
            ['time' => '10:30-11:10', 'subject' => 'Social Studies', 'reason' => 'After break refresh'],
            ['time' => '11:10-11:50', 'subject' => 'Civics and Moral', 'reason' => 'Character building'],
            ['time' => '12:00-12:40', 'subject' => 'Creative Arts', 'reason' => 'After lunch creativity'],
            ['time' => '12:40-13:20', 'subject' => 'Physical Education', 'reason' => 'End with activity']
        ];

        return $schedule;
    }
}

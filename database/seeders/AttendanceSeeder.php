<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Student, Stream, AcademicYear};

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📆 Inaweka rekodi za mahudhurio...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)->get();

        // Create attendance_records table if not exists (for persistent storage)
        if (!DB::getSchemaBuilder()->hasTable('attendance_records')) {
            DB::statement('
                CREATE TABLE IF NOT EXISTS attendance_records (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    stream_id BIGINT UNSIGNED NOT NULL,
                    student_id BIGINT UNSIGNED NOT NULL,
                    date DATE NOT NULL,
                    status ENUM("present","absent") NOT NULL DEFAULT "present",
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL,
                    UNIQUE KEY unique_attendance (stream_id, student_id, date),
                    KEY idx_stream_date (stream_id, date),
                    KEY idx_student (student_id)
                )
            ');
        }

        $totalRecords = 0;
        $schoolDays   = $this->getSchoolDays(60); // 60 school days

        foreach ($streams as $stream) {
            $students = Student::where('current_stream_id', $stream->id)
                ->pluck('id')->toArray();

            if (empty($students)) continue;

            $rows = [];
            foreach ($schoolDays as $date) {
                foreach ($students as $studentId) {
                    // Realistic attendance: most students present 85-95% of time
                    // Some students have chronic absenteeism (below 80%)
                    $attendanceRate = $this->getStudentAttendanceRate($studentId);
                    $status = (mt_rand(1, 100) <= $attendanceRate) ? 'present' : 'absent';

                    $rows[] = [
                        'stream_id'  => $stream->id,
                        'student_id' => $studentId,
                        'date'       => $date,
                        'status'     => $status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            // Bulk insert in chunks
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('attendance_records')->insertOrIgnore($chunk);
            }

            $totalRecords += count($rows);
        }

        $this->command->info("  ✓ Rekodi {$totalRecords} za mahudhurio zimeundwa");
    }

    protected function getSchoolDays(int $count): array
    {
        $days   = [];
        $date   = new \DateTime('2024-01-15');
        $end    = new \DateTime('2024-11-30');
        $added  = 0;

        while ($date <= $end && $added < $count) {
            $dow = (int) $date->format('N'); // 1=Mon, 7=Sun
            if ($dow <= 5) { // Weekdays only
                $days[] = $date->format('Y-m-d');
                $added++;
            }
            $date->modify('+1 day');
        }

        return $days;
    }

    protected function getStudentAttendanceRate(int $studentId): int
    {
        // 70% students: 90-95% attendance
        // 20% students: 80-89% attendance
        // 10% students: 60-79% attendance (chronic absentees)
        $bucket = $studentId % 10;
        if ($bucket < 7) return rand(90, 95);
        if ($bucket < 9) return rand(80, 89);
        return rand(60, 79);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Stream, AcademicYear, Timetable};

class TimetableSeeder extends Seeder
{
    // 7 available slots per day
    protected array $slots = [
        ['start' => '07:30', 'end' => '08:30'],
        ['start' => '08:30', 'end' => '09:30'],
        ['start' => '09:30', 'end' => '10:30'],
        ['start' => '11:00', 'end' => '12:00'], // after tea break
        ['start' => '12:00', 'end' => '13:00'],
        ['start' => '14:00', 'end' => '15:00'], // after lunch
        ['start' => '15:00', 'end' => '16:00'],
    ];

    protected array $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];

    public function run(): void
    {
        $this->command->info('📅 Inaunda ratiba ya vipindi...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)->get();

        $inserted    = 0;
        $conflicts   = 0;
        // Track teacher occupancy: [teacher_id][day][start_time] = true
        $teacherBusy = [];

        foreach ($streams as $stream) {
            // Get subjects assigned to this stream
            $streamSubjects = DB::table('stream_subjects')
                ->where('stream_id', $stream->id)
                ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
                ->select('stream_subjects.subject_id', 'stream_subjects.teacher_id',
                    'subjects.name', 'subjects.name_sw', 'subjects.code')
                ->get();

            if ($streamSubjects->isEmpty()) continue;

            // Distribute subjects across week: each subject gets 1-2 periods/week
            $schedule = $this->buildStreamSchedule($streamSubjects, $stream->id, $teacherBusy);

            foreach ($schedule as $entry) {
                // Mark teacher as busy
                $teacherBusy[$entry['teacher_id']][$entry['day']][$entry['start_time']] = true;

                DB::table('timetables')->insertOrIgnore([
                    'academic_year_id' => $year->id,
                    'stream_id'        => $stream->id,
                    'subject_id'       => $entry['subject_id'],
                    'teacher_id'       => $entry['teacher_id'],
                    'day'              => $entry['day'],
                    'start_time'       => $entry['start_time'],
                    'end_time'         => $entry['end_time'],
                    'room'             => $entry['room'],
                    'is_active'        => true,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
                $inserted++;
            }
        }

        $this->command->info("  ✓ Vipindi {$inserted} vya ratiba vimeundwa");
    }

    protected function buildStreamSchedule($streamSubjects, int $streamId, array &$teacherBusy): array
    {
        $schedule   = [];
        $rooms      = ['Chumba 1','Chumba 2','Chumba 3','Chumba 4','Maabara','Ukumbi'];
        $subList    = $streamSubjects->values()->toArray();
        $subCount   = count($subList);

        if ($subCount === 0) return [];

        // Build all available slots (day × time)
        $allSlots = [];
        foreach ($this->days as $day) {
            foreach ($this->slots as $slot) {
                $allSlots[] = ['day' => $day, 'start' => $slot['start'], 'end' => $slot['end']];
            }
        }

        // Track stream's used slots
        $usedSlots = [];

        // Assign each subject ~2-3 periods per week spread across days
        $subIdx = 0;
        foreach ($allSlots as $slot) {
            if ($subIdx >= $subCount) $subIdx = 0;

            $sub = (object) $subList[$subIdx];
            $tid = $sub->teacher_id;

            if (!$tid) {
                $subIdx++;
                continue;
            }

            $slotKey = $slot['day'] . '_' . $slot['start'];

            // Skip if stream already has a class at this slot
            if (isset($usedSlots[$slotKey])) {
                $subIdx++;
                continue;
            }

            // Skip if teacher is already busy at this slot
            if (isset($teacherBusy[$tid][$slot['day']][$slot['start']])) {
                $subIdx++;
                // Try all subjects for this slot
                $found = false;
                for ($k = 0; $k < $subCount; $k++) {
                    $altSub = (object) $subList[($subIdx + $k) % $subCount];
                    $altTid = $altSub->teacher_id;
                    if ($altTid && !isset($teacherBusy[$altTid][$slot['day']][$slot['start']])) {
                        $sub    = $altSub;
                        $tid    = $altTid;
                        $found  = true;
                        $subIdx = ($subIdx + $k + 1) % $subCount;
                        break;
                    }
                }
                if (!$found) continue;
            }

            $schedule[] = [
                'subject_id' => $sub->subject_id,
                'teacher_id' => $tid,
                'day'        => $slot['day'],
                'start_time' => $slot['start'],
                'end_time'   => $slot['end'],
                'room'       => $rooms[$streamId % count($rooms)],
            ];

            $usedSlots[$slotKey] = true;
            $subIdx = ($subIdx + 1) % $subCount;
        }

        return $schedule;
    }
}

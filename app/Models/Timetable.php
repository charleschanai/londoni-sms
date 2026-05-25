<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = [
        'academic_year_id',
        'stream_id',
        'subject_id',
        'teacher_id',
        'day',
        'start_time',
        'end_time',
        'room',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'start_time' => 'string',
        'end_time'   => 'string',
    ];

    // ── Relationships ────────────────────────────────────────────
    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // ── Helpers ──────────────────────────────────────────────────
    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' – ' . substr($this->end_time, 0, 5);
    }

    public function getStartMinutesAttribute(): int
    {
        [$h, $m] = explode(':', $this->start_time);
        return (int)$h * 60 + (int)$m;
    }

    // Ordered days for display
    public static function orderedDays(): array
    {
        return ['Monday','Tuesday','Wednesday','Thursday','Friday'];
    }

    public static function daySwahili(): array
    {
        return [
            'Monday'    => 'Jumatatu',
            'Tuesday'   => 'Jumanne',
            'Wednesday' => 'Jumatano',
            'Thursday'  => 'Alhamisi',
            'Friday'    => 'Ijumaa',
        ];
    }

    // Available period slots for selection (Primary School Schedule)
    public static function periodSlots(): array
    {
        return [
            ['start' => '07:30', 'end' => '08:10', 'label' => '07:30 – 08:10 (Period 1)'],
            ['start' => '08:10', 'end' => '08:50', 'label' => '08:10 – 08:50 (Period 2)'],
            ['start' => '08:50', 'end' => '09:30', 'label' => '08:50 – 09:30 (Period 3)'],
            ['start' => '09:30', 'end' => '10:10', 'label' => '09:30 – 10:10 (Period 4)'],
            ['start' => '10:30', 'end' => '11:10', 'label' => '10:30 – 11:10 (Period 5 - after break)'],
            ['start' => '11:10', 'end' => '11:50', 'label' => '11:10 – 11:50 (Period 6)'],
            ['start' => '12:00', 'end' => '12:40', 'label' => '12:00 – 12:40 (Period 7 - after lunch)'],
            ['start' => '12:40', 'end' => '13:20', 'label' => '12:40 – 13:20 (Period 8)'],
        ];
    }
}
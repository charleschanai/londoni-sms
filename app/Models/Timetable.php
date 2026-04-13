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

    // Available period slots for selection
    public static function periodSlots(): array
    {
        return [
            ['start' => '07:30', 'end' => '08:30', 'label' => '07:30 – 08:30'],
            ['start' => '08:30', 'end' => '09:30', 'label' => '08:30 – 09:30'],
            ['start' => '09:30', 'end' => '10:30', 'label' => '09:30 – 10:30'],
            ['start' => '11:00', 'end' => '12:00', 'label' => '11:00 – 12:00 (after break)'],
            ['start' => '12:00', 'end' => '13:00', 'label' => '12:00 – 13:00'],
            ['start' => '14:00', 'end' => '15:00', 'label' => '14:00 – 15:00 (after lunch)'],
            ['start' => '15:00', 'end' => '16:00', 'label' => '15:00 – 16:00'],
        ];
    }
}
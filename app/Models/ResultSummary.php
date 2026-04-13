<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultSummary extends Model
{
    protected $fillable = [
        'student_id','exam_id','stream_id','total_marks','average_marks',
        'division','position','subjects_count','best7_total','best7_points'
    ];

    protected $casts = [
        'total_marks'   => 'decimal:2',
        'average_marks' => 'decimal:2',
        'best7_total'   => 'decimal:2',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function exam()    { return $this->belongsTo(Exam::class); }
    public function stream()  { return $this->belongsTo(Stream::class); }
}

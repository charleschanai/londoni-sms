<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id','exam_id','subject_id','stream_id','marks','grade','grade_point','entered_by'
    ];

    protected $casts = ['marks' => 'decimal:2'];

    public function student()   { return $this->belongsTo(Student::class); }
    public function exam()      { return $this->belongsTo(Exam::class); }
    public function subject()   { return $this->belongsTo(Subject::class); }
    public function stream()    { return $this->belongsTo(Stream::class); }
    public function enteredBy() { return $this->belongsTo(User::class, 'entered_by'); }
}

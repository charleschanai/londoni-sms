<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','admission_number','first_name','last_name','middle_name',
        'date_of_birth','gender','nationality','religion','address',
        'previous_school','admission_date','current_stream_id','parent_id','is_active'
    ];

    protected $casts = ['date_of_birth' => 'date', 'admission_date' => 'date', 'is_active' => 'boolean'];

    public function user()          { return $this->belongsTo(User::class); }
    public function stream()        { return $this->belongsTo(Stream::class, 'current_stream_id'); }
    public function parent()        { return $this->belongsTo(User::class, 'parent_id'); }
    public function results()       { return $this->hasMany(Result::class); }
    public function summaries()     { return $this->hasMany(ResultSummary::class); }
    public function parents()       { return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_id'); }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getResultsForExam($examId)
    {
        return $this->results()->where('exam_id', $examId)->with('subject')->get();
    }
}

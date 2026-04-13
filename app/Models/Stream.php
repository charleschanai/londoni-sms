<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    protected $fillable = ['class_id', 'name', 'combination', 'academic_year_id', 'class_teacher_id'];

    public function schoolClass()   { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function academicYear()  { return $this->belongsTo(AcademicYear::class); }
    public function classTeacher()  { return $this->belongsTo(User::class, 'class_teacher_id'); }
    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function students()      { return $this->hasMany(Student::class, 'current_stream_id'); }
    public function subjects()      { return $this->belongsToMany(Subject::class, 'stream_subjects')->withPivot('teacher_id'); }
    public function results()       { return $this->hasMany(Result::class); }

    public function getFullNameAttribute(): string
    {
        return $this->schoolClass->name . ' ' . $this->name;
    }
}
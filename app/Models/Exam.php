<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['name','name_sw','type','term_id','academic_year_id','exam_date','is_published'];
    protected $casts = ['exam_date' => 'date', 'is_published' => 'boolean'];

    public function term()         { return $this->belongsTo(Term::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function results()      { return $this->hasMany(Result::class); }
    public function summaries()    { return $this->hasMany(ResultSummary::class); }

    public function getLocalNameAttribute(): string
    {
        return app()->getLocale() === 'sw' ? $this->name_sw : $this->name;
    }
}

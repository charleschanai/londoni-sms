<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id','employee_id','first_name','last_name','date_of_birth',
        'gender','qualification','joining_date','address','is_active'
    ];

    protected $casts = ['date_of_birth' => 'date', 'joining_date' => 'date', 'is_active' => 'boolean'];

    public function user()     { return $this->belongsTo(User::class); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'teacher_subjects'); }
    public function streams()  { return $this->hasMany(Stream::class, 'class_teacher_id', 'user_id'); }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}

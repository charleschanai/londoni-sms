<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'name_sw', 'code', 'level_type', 'is_core'];

    protected $casts = ['is_core' => 'boolean'];

    public function teachers()      { return $this->belongsToMany(Teacher::class, 'teacher_subjects'); }
    public function streams()       { return $this->belongsToMany(Stream::class, 'stream_subjects'); }
    public function results()       { return $this->hasMany(Result::class); }

    public function getLocalNameAttribute(): string
    {
        return app()->getLocale() === 'sw' ? $this->name_sw : $this->name;
    }
}

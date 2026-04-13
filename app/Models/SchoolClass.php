<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';
    protected $fillable = ['name', 'level', 'level_type'];

    public function streams() { return $this->hasMany(Stream::class, 'class_id'); }

    public function getLocalNameAttribute(): string
    {
        $names = [
            1 => ['en' => 'Form One',   'sw' => 'Kidato cha Kwanza'],
            2 => ['en' => 'Form Two',   'sw' => 'Kidato cha Pili'],
            3 => ['en' => 'Form Three', 'sw' => 'Kidato cha Tatu'],
            4 => ['en' => 'Form Four',  'sw' => 'Kidato cha Nne'],
            5 => ['en' => 'Form Five',  'sw' => 'Kidato cha Tano'],
            6 => ['en' => 'Form Six',   'sw' => 'Kidato cha Sita'],
        ];
        $locale = app()->getLocale();
        return $names[$this->level][$locale] ?? $this->name;
    }
}

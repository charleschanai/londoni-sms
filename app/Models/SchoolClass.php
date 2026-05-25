<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';
    protected $fillable = ['name', 'level'];

    public function streams() { return $this->hasMany(Stream::class, 'class_id'); }

    public function getLocalNameAttribute(): string
    {
        $names = [
            1 => ['en' => 'Standard One',   'sw' => 'Darasa la Kwanza'],
            2 => ['en' => 'Standard Two',   'sw' => 'Darasa la Pili'],
            3 => ['en' => 'Standard Three', 'sw' => 'Darasa la Tatu'],
            4 => ['en' => 'Standard Four',  'sw' => 'Darasa la Nne'],
            5 => ['en' => 'Standard Five',  'sw' => 'Darasa la Tano'],
            6 => ['en' => 'Standard Six',   'sw' => 'Darasa la Sita'],
            7 => ['en' => 'Standard Seven', 'sw' => 'Darasa la Saba'],
        ];
        $locale = app()->getLocale();
        return $names[$this->level][$locale] ?? $this->name;
    }
}

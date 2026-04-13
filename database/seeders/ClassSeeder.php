<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolClass;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🏫 Inaunda madarasa...');

        $classes = [
            ['name' => 'Form One',   'level' => 1, 'level_type' => 'o_level'],
            ['name' => 'Form Two',   'level' => 2, 'level_type' => 'o_level'],
            ['name' => 'Form Three', 'level' => 3, 'level_type' => 'o_level'],
            ['name' => 'Form Four',  'level' => 4, 'level_type' => 'o_level'],
            ['name' => 'Form Five',  'level' => 5, 'level_type' => 'a_level'],
            ['name' => 'Form Six',   'level' => 6, 'level_type' => 'a_level'],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }

        $this->command->info('  ✓ Madarasa 6 (Form 1-6) yameundwa');
    }
}

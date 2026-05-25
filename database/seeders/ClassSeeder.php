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
            ['name' => 'Standard One',   'level' => 1],
            ['name' => 'Standard Two',   'level' => 2],
            ['name' => 'Standard Three', 'level' => 3],
            ['name' => 'Standard Four',  'level' => 4],
            ['name' => 'Standard Five',  'level' => 5],
            ['name' => 'Standard Six',   'level' => 6],
            ['name' => 'Standard Seven', 'level' => 7],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }

        $this->command->info('  ✓ Madarasa 7 (Standard 1-7) yameundwa');
    }
}

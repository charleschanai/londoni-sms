<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{AcademicYear, Term};

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📅 Inaunda mwaka wa masomo na mihula...');

        $year = AcademicYear::create([
            'name'       => '2024',
            'start_date' => '2024-01-15',
            'end_date'   => '2024-11-30',
            'is_current' => true,
        ]);

        Term::insert([
            [
                'academic_year_id' => $year->id,
                'name'             => 'Term I',
                'start_date'       => '2024-01-15',
                'end_date'         => '2024-04-12',
                'is_current'       => false,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'academic_year_id' => $year->id,
                'name'             => 'Term II',
                'start_date'       => '2024-05-06',
                'end_date'         => '2024-08-09',
                'is_current'       => false,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'academic_year_id' => $year->id,
                'name'             => 'Term III',
                'start_date'       => '2024-09-02',
                'end_date'         => '2024-11-30',
                'is_current'       => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);

        $this->command->info('  ✓ Mwaka 2024 + Mihula 3 imeundwa');
    }
}

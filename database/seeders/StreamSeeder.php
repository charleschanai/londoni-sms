<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{SchoolClass, Stream, AcademicYear};

class StreamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📊 Inaunda mikondo ya shule ya msingi...');

        $year = AcademicYear::where('is_current', true)->first();

        $std1 = SchoolClass::where('level', 1)->first();
        $std2 = SchoolClass::where('level', 2)->first();
        $std3 = SchoolClass::where('level', 3)->first();
        $std4 = SchoolClass::where('level', 4)->first();
        $std5 = SchoolClass::where('level', 5)->first();
        $std6 = SchoolClass::where('level', 6)->first();
        $std7 = SchoolClass::where('level', 7)->first();

        $streams = [
            // Standard 1 - 2 streams
            [$std1, 'A'],
            [$std1, 'B'],

            // Standard 2 - 2 streams
            [$std2, 'A'],
            [$std2, 'B'],

            // Standard 3 - 2 streams
            [$std3, 'A'],
            [$std3, 'B'],

            // Standard 4 - 2 streams
            [$std4, 'A'],
            [$std4, 'B'],

            // Standard 5 - 3 streams
            [$std5, 'A'],
            [$std5, 'B'],
            [$std5, 'C'],

            // Standard 6 - 3 streams
            [$std6, 'A'],
            [$std6, 'B'],
            [$std6, 'C'],

            // Standard 7 - 3 streams (preparation for PSLE)
            [$std7, 'A'],
            [$std7, 'B'],
            [$std7, 'C'],
        ];

        foreach ($streams as [$class, $name]) {
            Stream::create([
                'class_id'         => $class->id,
                'name'             => $name,
                'academic_year_id' => $year->id,
                'class_teacher_id' => null,
            ]);
        }

        $count = count($streams);
        $this->command->info("  ✓ Mikondo {$count} imeundwa (Std 1-7)");
    }
}

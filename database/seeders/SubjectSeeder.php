<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📚 Inaunda masomo ya shule ya msingi...');

        $subjects = [
            // Core Subjects (Masomo ya Msingi)
            ['name' => 'Kiswahili',              'name_sw' => 'Kiswahili',             'code' => 'KSW',  'is_core' => true],
            ['name' => 'English',                'name_sw' => 'Kiingereza',            'code' => 'ENG',  'is_core' => true],
            ['name' => 'Mathematics',            'name_sw' => 'Hisabati',             'code' => 'MTH',  'is_core' => true],
            ['name' => 'Science and Technology', 'name_sw' => 'Sayansi na Teknolojia', 'code' => 'SNT',  'is_core' => true],
            ['name' => 'Social Studies',         'name_sw' => 'Maarifa ya Jamii',     'code' => 'SST',  'is_core' => true],
            ['name' => 'Civics and Moral',       'name_sw' => 'Uraia na Maadili',     'code' => 'CIV',  'is_core' => true],

            // Optional Subjects (Masomo ya Hiari)
            ['name' => 'Vocational Skills',      'name_sw' => 'Stadi za Kazi',        'code' => 'VSK',  'is_core' => false],
            ['name' => 'Physical Education',     'name_sw' => 'Michezo',              'code' => 'PHE',  'is_core' => false],
            ['name' => 'Creative Arts',         'name_sw' => 'Sanaa ya Ubunifu',     'code' => 'CAR',  'is_core' => false],
            ['name' => 'French',                 'name_sw' => 'Kifaransa',            'code' => 'FRN',  'is_core' => false],
            ['name' => 'ICT',                    'name_sw' => 'Teknolojia ya Habari', 'code' => 'ICT',  'is_core' => false],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        $this->command->info('  ✓ Masomo 11 ya shule ya msingi yameundwa');
    }
}

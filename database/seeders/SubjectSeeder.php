<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📚 Inaunda masomo...');

        // ── O-LEVEL SUBJECTS ──────────────────────────────────────────
        $oLevel = [
            ['name' => 'Kiswahili',           'name_sw' => 'Kiswahili',             'code' => 'KSW',  'is_core' => true],
            ['name' => 'English',             'name_sw' => 'Kiingereza',            'code' => 'ENG',  'is_core' => true],
            ['name' => 'Mathematics',         'name_sw' => 'Hisabati',             'code' => 'MTH',  'is_core' => true],
            ['name' => 'Physics',             'name_sw' => 'Fizikia',              'code' => 'PHY',  'is_core' => false],
            ['name' => 'Chemistry',           'name_sw' => 'Kemia',                'code' => 'CHM',  'is_core' => false],
            ['name' => 'Biology',             'name_sw' => 'Biolojia',             'code' => 'BIO',  'is_core' => false],
            ['name' => 'Geography',           'name_sw' => 'Jiografia',            'code' => 'GEO',  'is_core' => false],
            ['name' => 'Civics',              'name_sw' => 'Uraia',                'code' => 'CIV',  'is_core' => false],
            ['name' => 'History and Ethics',  'name_sw' => 'Historia na Maadili',  'code' => 'HIS',  'is_core' => false],
            ['name' => 'French',              'name_sw' => 'Kifaransa',            'code' => 'FRN',  'is_core' => false],
            ['name' => 'Literature',          'name_sw' => 'Fasihi',               'code' => 'LIT',  'is_core' => false],
            ['name' => 'Bookkeeping',         'name_sw' => 'Kuhifadhi Hesabu',     'code' => 'BKP',  'is_core' => false],
            ['name' => 'Commerce',            'name_sw' => 'Biashara',             'code' => 'COM',  'is_core' => false],
        ];

        foreach ($oLevel as $s) {
            Subject::create(array_merge($s, ['level_type' => 'o_level']));
        }

        // ── A-LEVEL SUBJECTS ──────────────────────────────────────────
        $aLevel = [
            ['name' => 'Advanced Mathematics',  'name_sw' => 'Hisabati ya Juu',      'code' => 'AMTH', 'is_core' => false],
            ['name' => 'Advanced Physics',       'name_sw' => 'Fizikia ya Juu',       'code' => 'APHY', 'is_core' => false],
            ['name' => 'Advanced Chemistry',     'name_sw' => 'Kemia ya Juu',         'code' => 'ACHM', 'is_core' => false],
            ['name' => 'Advanced Biology',       'name_sw' => 'Biolojia ya Juu',      'code' => 'ABIO', 'is_core' => false],
            ['name' => 'Advanced Geography',     'name_sw' => 'Jiografia ya Juu',     'code' => 'AGEO', 'is_core' => false],
            ['name' => 'Advanced History',       'name_sw' => 'Historia ya Juu',      'code' => 'AHIS', 'is_core' => false],
            ['name' => 'Advanced Kiswahili',     'name_sw' => 'Kiswahili cha Juu',    'code' => 'AKSW', 'is_core' => false],
            ['name' => 'Advanced Economics',     'name_sw' => 'Uchumi wa Juu',        'code' => 'AECO', 'is_core' => false],
            ['name' => 'Advanced French',        'name_sw' => 'Kifaransa cha Juu',    'code' => 'AFRN', 'is_core' => false],
            ['name' => 'General Studies',        'name_sw' => 'Maarifa ya Jumla',     'code' => 'GS',   'is_core' => true],
        ];

        foreach ($aLevel as $s) {
            Subject::create(array_merge($s, ['level_type' => 'a_level']));
        }

        $this->command->info('  ✓ Masomo 13 ya O-Level + 10 ya A-Level yameundwa');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Teacher, Subject, Stream, AcademicYear};

class TeacherSeeder extends Seeder
{
    // 30 teachers with their subject specializations
    protected array $teacherData = [
        // O-Level core
        ['Amina',     'Mkubwa',    'female', 'B.Ed (Kiswahili)',       ['KSW','LIT']],
        ['Juma',      'Hamisi',    'male',   'B.Sc (Mathematics)',     ['MTH','AMTH']],
        ['Grace',     'Mwenda',    'female', 'B.Sc (Sciences)',        ['PHY','APHY']],
        ['Daudi',     'Omari',     'male',   'B.Ed (Sciences)',        ['CHM','ACHM']],
        ['Fatuma',    'Baraka',    'female', 'B.Sc (Biology)',         ['BIO','ABIO']],
        ['Omar',      'Rashidi',   'male',   'B.Ed (English)',         ['ENG']],
        ['Zainab',    'Saidi',     'female', 'B.Ed (English)',         ['ENG']],
        ['Hassan',    'Khalid',    'male',   'B.Ed (Geography)',       ['GEO','AGEO']],
        ['Maryam',    'Juma',      'female', 'B.Ed (History)',         ['HIS','AHIS']],
        ['Ibrahim',   'Salim',     'male',   'B.Ed (Civics)',          ['CIV']],

        // F3-F4 specialization
        ['Rehema',    'Ngoma',     'female', 'B.Ed (French)',          ['FRN','AFRN']],
        ['Khalid',    'Mwanzo',    'male',   'B.Com (Bookkeeping)',    ['BKP','AECO']],
        ['Salma',     'Bakari',    'female', 'B.Com (Commerce)',       ['COM']],
        ['Patrick',   'Mwamba',    'male',   'B.Sc (Math+Physics)',    ['MTH','PHY','AMTH']],
        ['Neema',     'Hassan',    'female', 'B.Ed (Literature)',      ['LIT','KSW']],

        // A-Level specialists
        ['Yusufu',    'Suleiman',  'male',   'M.Sc (Mathematics)',     ['AMTH']],
        ['Aisha',     'Rajabu',    'female', 'M.Sc (Physics)',         ['APHY']],
        ['Abdallah',  'Chuma',     'male',   'M.Sc (Chemistry)',       ['ACHM']],
        ['Nasra',     'Kito',      'female', 'M.Sc (Biology)',         ['ABIO']],
        ['Baraka',    'Imara',     'male',   'M.A (Geography)',        ['AGEO']],
        ['Loveness',  'Nguvu',     'female', 'M.A (History)',          ['AHIS']],
        ['Simon',     'Dhahabu',   'male',   'M.A (Kiswahili)',        ['AKSW','KSW']],
        ['Mercy',     'Johari',    'female', 'M.A (Economics)',        ['AECO']],
        ['Daniel',    'Lulu',      'male',   'B.Ed (General Studies)', ['GS']],

        // Additional O-Level teachers
        ['Tumaini',   'Amiri',     'female', 'B.Sc (Biology+Chem)',   ['BIO','CHM']],
        ['George',    'Shujaa',    'male',   'B.Ed (Mathematics)',     ['MTH']],
        ['Faith',     'Almasi',    'female', 'B.Ed (Kiswahili)',       ['KSW','LIT']],
        ['Michael',   'Shangwe',   'male',   'B.Ed (History+Civics)', ['HIS','CIV']],
        ['Agnes',     'Fadhili',   'female', 'B.Ed (Geography)',       ['GEO']],
        ['Robert',    'Karimu',    'male',   'B.Ed (English+Lit)',     ['ENG','LIT']],
    ];

    public function run(): void
    {
        $this->command->info('👨‍🏫 Inaunda walimu 30...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)->with('schoolClass')->get();

        // Assign class teachers to streams
        $streamList = $streams->values();
        $teacherIdx = 0;

        foreach ($this->teacherData as $i => [$fn, $ln, $gender, $qual, $subCodes]) {
            $u = User::create([
                'name'      => "$fn $ln",
                'email'     => 'mwalimu' . ($i + 1) . '@londoni.ac.tz',
                'password'  => Hash::make('Teacher@1234'),
                'role'      => 'teacher',
                'phone'     => '+255 7' . rand(10,99) . ' ' . rand(100,999) . ' ' . rand(100,999),
                'is_active' => true,
            ]);

            $t = Teacher::create([
                'user_id'      => $u->id,
                'employee_id'  => 'TCH' . str_pad($u->id, 4, '0', STR_PAD_LEFT),
                'first_name'   => $fn,
                'last_name'    => $ln,
                'gender'       => $gender,
                'qualification'=> $qual,
                'joining_date' => '20' . rand(15, 22) . '-' . str_pad(rand(1,12),2,'0',STR_PAD_LEFT) . '-01',
                'is_active'    => true,
            ]);

            // Assign subjects to teacher
            $subjectIds = Subject::whereIn('code', $subCodes)->pluck('id');
            $t->subjects()->sync($subjectIds);

            // Assign as class teacher to a stream (round-robin)
            if (isset($streamList[$teacherIdx])) {
                $streamList[$teacherIdx]->update(['class_teacher_id' => $u->id]);
                $teacherIdx++;
            }
        }

        $this->command->info('  ✓ Walimu 30 wameundwa na kupangiwa masomo');
    }
}

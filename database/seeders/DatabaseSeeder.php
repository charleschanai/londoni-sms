<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->command->info('');
        $this->command->info('╔══════════════════════════════════════════════════════╗');
        $this->command->info('║   LONDONI SECONDARY SCHOOL — DATABASE SEEDER         ║');
        $this->command->info('╚══════════════════════════════════════════════════════╝');
        $this->command->info('');

        $this->call([
            AcademicYearSeeder::class,
            ClassSeeder::class,
            SubjectSeeder::class,
            StreamSeeder::class,
            AdminSeeder::class,
            ParentSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            StreamSubjectSeeder::class,
            TimetableSeeder::class,
            ExamSeeder::class,
            ResultSeeder::class,
            AttendanceSeeder::class,
            AssignmentSeeder::class,
            NoticeSeeder::class,
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('');
        $this->command->info('✅  IMEKAMILIKA! Data yote imewekwa kikamilifu.');
        $this->command->info('');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',      'admin@londoni.ac.tz',      'Admin@1234'],
                ['Mwalimu',    'mwalimu1@londoni.ac.tz',   'Teacher@1234'],
                ['Mwanafunzi', 'mwanafunzi1@londoni.ac.tz','Student@1234'],
                ['Mzazi',      'mzazi1@londoni.ac.tz',     'Parent@1234'],
            ]
        );
    }
}

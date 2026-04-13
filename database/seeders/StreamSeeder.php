<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{SchoolClass, Stream, AcademicYear};

class StreamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📊 Inaunda mikondo...');

        $year = AcademicYear::where('is_current', true)->first();

        $f1 = SchoolClass::where('level', 1)->first();
        $f2 = SchoolClass::where('level', 2)->first();
        $f3 = SchoolClass::where('level', 3)->first();
        $f4 = SchoolClass::where('level', 4)->first();
        $f5 = SchoolClass::where('level', 5)->first();
        $f6 = SchoolClass::where('level', 6)->first();

        $streams = [
            // ── FORM 1 — 4 streams, no combination ─────────────────────
            [$f1, 'A', null],
            [$f1, 'B', null],
            [$f1, 'C', null],
            [$f1, 'D', null],

            // ── FORM 2 — 4 streams, no combination ─────────────────────
            [$f2, 'A', null],
            [$f2, 'B', null],
            [$f2, 'C', null],
            [$f2, 'D', null],

            // ── FORM 3 — specialized streams ───────────────────────────
            [$f3, 'A', 'arts'],
            [$f3, 'B', 'science'],
            [$f3, 'C', 'business'],

            // ── FORM 4 — same specializations as F3 ────────────────────
            [$f4, 'A', 'arts'],
            [$f4, 'B', 'science'],
            [$f4, 'C', 'business'],

            // ── FORM 5 — A-Level combinations ──────────────────────────
            [$f5, 'A', 'EGM'],
            [$f5, 'B', 'EGM'],
            [$f5, 'C', 'HKL'],
            [$f5, 'D', 'HKL'],
            [$f5, 'E', 'HGL'],
            [$f5, 'F', 'HGK'],

            // ── FORM 6 — A-Level combinations ──────────────────────────
            [$f6, 'A', 'EGM'],
            [$f6, 'B', 'EGM'],
            [$f6, 'C', 'HKL'],
            [$f6, 'D', 'HKL'],
            [$f6, 'E', 'HGL'],
            [$f6, 'F', 'HGK'],
        ];

        foreach ($streams as [$class, $name, $combo]) {
            Stream::create([
                'class_id'         => $class->id,
                'name'             => $name,
                'combination'      => $combo,
                'academic_year_id' => $year->id,
                'class_teacher_id' => null, // assigned in TeacherSeeder
            ]);
        }

        $count = count($streams);
        $this->command->info("  ✓ Mikondo {$count} imeundwa (F1:4, F2:4, F3:3, F4:3, F5:6, F6:6)");
    }
}

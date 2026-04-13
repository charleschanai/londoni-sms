<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Stream, Subject, AcademicYear, User, Teacher};

class StreamSubjectSeeder extends Seeder
{
    /**
     * Subject map per stream type:
     * - F1/F2 general: KSW, ENG, MTH, PHY, CHM, BIO, GEO, CIV, HIS
     * - F3/F4 arts:    KSW, ENG, MTH, GEO, CIV, HIS, LIT, FRN
     * - F3/F4 science: KSW, ENG, MTH, PHY, CHM, BIO, GEO, CIV [+ FRN for 25 students via teacher assignment only]
     * - F3/F4 business:KSW, ENG, MTH, BIO, GEO, CIV, HIS, BKP, COM
     * - A-Level EGM:   AMTH, APHY, ACHM, GS
     * - A-Level HKL:   AHIS, AKSW, AECO, GS     (H=Hist, K=Kisw, L=Lit/Economics)
     * - A-Level HGL:   AHIS, AGEO, AECO, GS
     * - A-Level HGK:   AHIS, AGEO, AKSW, GS
     */
    protected array $subjectMap = [
        'f1_f2'    => ['KSW','ENG','MTH','PHY','CHM','BIO','GEO','CIV','HIS'],
        'arts'     => ['KSW','ENG','MTH','GEO','CIV','HIS','LIT','FRN'],
        'science'  => ['KSW','ENG','MTH','PHY','CHM','BIO','GEO','CIV'],
        'business' => ['KSW','ENG','MTH','BIO','GEO','CIV','HIS','BKP','COM'],
        'EGM'      => ['AMTH','APHY','ACHM','GS'],
        'HKL'      => ['AHIS','AKSW','AECO','GS'],
        'HGL'      => ['AHIS','AGEO','AECO','GS'],
        'HGK'      => ['AHIS','AGEO','AKSW','GS'],
    ];

    // Teacher specialization map: subject code → teacher email prefix
    protected array $teacherSubjectMap = [
        'KSW'  => ['mwalimu1@londoni.ac.tz', 'mwalimu15@londoni.ac.tz', 'mwalimu27@londoni.ac.tz'],
        'ENG'  => ['mwalimu6@londoni.ac.tz',  'mwalimu7@londoni.ac.tz',  'mwalimu30@londoni.ac.tz'],
        'MTH'  => ['mwalimu2@londoni.ac.tz',  'mwalimu14@londoni.ac.tz', 'mwalimu25@londoni.ac.tz'],
        'PHY'  => ['mwalimu3@londoni.ac.tz',  'mwalimu14@londoni.ac.tz'],
        'CHM'  => ['mwalimu4@londoni.ac.tz',  'mwalimu25@londoni.ac.tz'],
        'BIO'  => ['mwalimu5@londoni.ac.tz',  'mwalimu25@londoni.ac.tz'],
        'GEO'  => ['mwalimu8@londoni.ac.tz',  'mwalimu29@londoni.ac.tz'],
        'CIV'  => ['mwalimu10@londoni.ac.tz', 'mwalimu28@londoni.ac.tz'],
        'HIS'  => ['mwalimu9@londoni.ac.tz',  'mwalimu28@londoni.ac.tz'],
        'LIT'  => ['mwalimu1@londoni.ac.tz',  'mwalimu15@londoni.ac.tz'],
        'FRN'  => ['mwalimu11@londoni.ac.tz'],
        'BKP'  => ['mwalimu12@londoni.ac.tz'],
        'COM'  => ['mwalimu13@londoni.ac.tz'],
        'AMTH' => ['mwalimu16@londoni.ac.tz', 'mwalimu2@londoni.ac.tz'],
        'APHY' => ['mwalimu17@londoni.ac.tz', 'mwalimu3@londoni.ac.tz'],
        'ACHM' => ['mwalimu18@londoni.ac.tz', 'mwalimu4@londoni.ac.tz'],
        'ABIO' => ['mwalimu19@londoni.ac.tz'],
        'AGEO' => ['mwalimu20@londoni.ac.tz'],
        'AHIS' => ['mwalimu21@londoni.ac.tz'],
        'AKSW' => ['mwalimu22@londoni.ac.tz'],
        'AECO' => ['mwalimu23@londoni.ac.tz', 'mwalimu12@londoni.ac.tz'],
        'AFRN' => ['mwalimu11@londoni.ac.tz'],
        'GS'   => ['mwalimu24@londoni.ac.tz'],
    ];

    // Cache of teacher users to avoid repeated DB queries
    protected array $teacherCache = [];

    public function run(): void
    {
        $this->command->info('📋 Inapanga masomo kwa mikondo...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)
            ->with('schoolClass')->get();

        $subjectCache = Subject::all()->keyBy('code');
        $teacherEmailCache = User::where('role','teacher')->get()->keyBy('email');

        $inserted = 0;

        foreach ($streams as $stream) {
            $level     = $stream->schoolClass->level;
            $combo     = $stream->combination;
            $levelType = $stream->schoolClass->level_type;

            // Determine which subject codes to assign
            if ($levelType === 'a_level') {
                $codes = $this->subjectMap[$combo] ?? ['GS'];
            } elseif (in_array($level, [1, 2])) {
                $codes = $this->subjectMap['f1_f2'];
            } else {
                $codes = $this->subjectMap[$combo] ?? $this->subjectMap['f1_f2'];
            }

            foreach ($codes as $code) {
                $subject = $subjectCache->get($code);
                if (!$subject) continue;

                // Pick a teacher for this subject
                $teacherEmails = $this->teacherSubjectMap[$code] ?? [];
                $teacherId = null;

                if (!empty($teacherEmails)) {
                    // Rotate teachers to spread load
                    $emailIdx  = ($stream->id + $subject->id) % count($teacherEmails);
                    $email     = $teacherEmails[$emailIdx];
                    $teacherUser = $teacherEmailCache->get($email);
                    $teacherId   = $teacherUser?->id;
                }

                // Fallback: any teacher who teaches this subject
                if (!$teacherId) {
                    $teacherId = DB::table('teacher_subjects')
                        ->where('subject_id', $subject->id)
                        ->inRandomOrder()
                        ->value('teacher_id');
                    // teacher_subjects stores teacher.id (not user.id), get user_id
                    if ($teacherId) {
                        $teacherId = \App\Models\Teacher::find($teacherId)?->user_id;
                    }
                }

                DB::table('stream_subjects')->insertOrIgnore([
                    'stream_id'  => $stream->id,
                    'subject_id' => $subject->id,
                    'teacher_id' => $teacherId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $inserted++;
            }
        }

        $this->command->info("  ✓ Stream-subject assignments {$inserted} zimeundwa");
    }
}

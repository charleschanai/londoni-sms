<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Stream, Subject, AcademicYear, User};

class AssignmentSeeder extends Seeder
{
    protected array $assignmentTemplates = [
        'KSW'  => [
            ['Insha ya Hiari',         'Andika insha ya maneno 500 kuhusu changamoto za vijana wa Tanzania leo.'],
            ['Tashbihi na Sitiari',    'Eleza tofauti kati ya tashbihi na sitiari ukitoa mifano 5 ya kila moja.'],
            ['Uandishi wa Barua',       'Andika barua rasmi kwa mkurugenzi wa shule ukiomba ruhusa ya likizo.'],
        ],
        'ENG'  => [
            ['Essay Writing',          'Write a 500-word essay about the importance of education in modern society.'],
            ['Comprehension Exercise', 'Read the given passage and answer all 10 comprehension questions.'],
            ['Grammar Practice',       'Complete the grammar exercises on tenses, articles, and prepositions.'],
            ['Letter Writing',         'Write a formal letter of application for a scholarship opportunity.'],
        ],
        'MTH'  => [
            ['Algebra Exercises',      'Solve all 20 algebraic equations in the worksheet provided.'],
            ['Geometry Problems',      'Calculate the area, perimeter, and volume of given shapes.'],
            ['Statistics Assignment',  'Collect data from 20 classmates and present using frequency table and histogram.'],
            ['Number Theory',          'Solve problems on factors, multiples, LCM, and GCD.'],
        ],
        'PHY'  => [
            ['Motion Problems',        'Solve 15 problems on velocity, acceleration, and Newton\'s laws of motion.'],
            ['Lab Report',             'Write a full lab report on the experiment conducted on electric circuits.'],
            ['Wave Properties',        'Answer all questions on the properties of waves, reflection, and refraction.'],
        ],
        'CHM'  => [
            ['Chemical Equations',     'Balance the given 20 chemical equations and state the type of each reaction.'],
            ['Organic Chemistry',      'Draw structural formulas for the given organic compounds and name them.'],
            ['Lab Report',             'Write a detailed lab report on the titration experiment.'],
        ],
        'BIO'  => [
            ['Cell Biology',           'Draw and label a plant cell and animal cell. Explain the function of each organelle.'],
            ['Ecology Assignment',     'Identify food chains in your local ecosystem and draw a food web.'],
            ['Human Body Systems',     'Explain the digestive system using a labeled diagram.'],
        ],
        'GEO'  => [
            ['Map Reading',            'Study the given topographic map and answer all questions.'],
            ['Climate Report',         'Research and present the climate zones of East Africa with examples.'],
            ['Population Study',       'Analyze the population pyramid and answer the given questions.'],
        ],
        'HIS'  => [
            ['Historical Essay',       'Write an essay on the causes and effects of the First World War.'],
            ['Research Assignment',    'Research the history of Tanzania from pre-colonial to independence era.'],
            ['Primary Sources',        'Analyze the given primary source document and answer questions.'],
        ],
        'CIV'  => [
            ['Constitution Study',     'Identify and explain 5 fundamental rights enshrined in the Tanzania Constitution.'],
            ['Government Assignment',  'Draw and explain the structure of the Tanzanian government.'],
        ],
        'BKP'  => [
            ['Trial Balance',          'Prepare a trial balance from the given ledger accounts.'],
            ['Bank Reconciliation',    'Prepare a bank reconciliation statement from the given data.'],
            ['Income Statement',       'Prepare an income statement and balance sheet from the given data.'],
        ],
        'COM'  => [
            ['Trade Chains',           'Explain the chain of distribution with a diagram and practical example.'],
            ['Business Plan',          'Create a simple business plan for a small retail business.'],
        ],
        'LIT'  => [
            ['Novel Analysis',         'Write a character analysis of the main protagonist in the prescribed novel.'],
            ['Poetry Commentary',      'Comment on the themes and stylistic devices in the given poem.'],
        ],
        'FRN'  => [
            ['French Composition',     'Écrivez une composition de 200 mots sur votre famille.'],
            ['Grammar Exercise',       'Complétez les exercices sur les verbes réguliers et irréguliers.'],
        ],
        // A-Level
        'AMTH' => [
            ['Calculus Problems',      'Solve the given 15 differentiation and integration problems.'],
            ['Statistics Analysis',    'Perform a full statistical analysis on the given data set.'],
            ['Vectors',                'Solve all problems on vectors in 3D space.'],
        ],
        'APHY' => [
            ['Mechanics Problems',     'Solve advanced problems on circular motion and gravitation.'],
            ['Electronics Project',    'Analyze the given circuit diagram and calculate all required values.'],
        ],
        'ACHM' => [
            ['Organic Synthesis',      'Propose a synthesis route for the given organic compound.'],
            ['Equilibrium Problems',   'Solve equilibrium constant calculations for the given reactions.'],
        ],
        'ABIO' => [
            ['Genetics Problems',      'Solve the given genetics problems using Punnett squares.'],
            ['Ecology Research',       'Write a research paper on biodiversity conservation in Tanzania.'],
        ],
        'AGEO' => [
            ['Development Essay',      'Analyze the factors affecting industrial development in Sub-Saharan Africa.'],
            ['Map Interpretation',     'Interpret the given geological survey map and write a report.'],
        ],
        'AHIS' => [
            ['Historiography',         'Compare and contrast two historical interpretations of colonialism in Africa.'],
            ['Research Paper',         'Research the role of African leaders in the independence movements.'],
        ],
        'AKSW' => [
            ['Fasihi Uchambuzi',       'Changanua diwani iliyotolewa ukizingatia maudhui, fani na mtindo.'],
            ['Ushairi',                'Tunga shairi la beti nne kuhusu maendeleo ya Tanzania.'],
        ],
        'AECO' => [
            ['Macroeconomics',         'Analyze the effects of inflation on the Tanzanian economy.'],
            ['Market Analysis',        'Conduct a supply and demand analysis for a product of your choice.'],
        ],
        'GS'   => [
            ['Critical Thinking',      'Analyze and evaluate the arguments presented in the given article.'],
            ['Current Affairs',        'Write a comprehensive essay on a current issue affecting East Africa.'],
            ['Research Skills',        'Conduct library research on a topic of your choice and present findings.'],
        ],
    ];

    public function run(): void
    {
        $this->command->info('📚 Inaunda assignments...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)->get();

        $totalAssignments = 0;
        $deadlines = [
            '2024-03-15', '2024-04-05', '2024-06-20',
            '2024-07-15', '2024-09-20', '2024-10-25',
        ];

        foreach ($streams as $stream) {
            $streamSubjects = DB::table('stream_subjects')
                ->where('stream_id', $stream->id)
                ->join('subjects', 'subjects.id', '=', 'stream_subjects.subject_id')
                ->select('stream_subjects.teacher_id', 'subjects.code', 'subjects.id as subject_id')
                ->get();

            foreach ($streamSubjects as $ss) {
                $templates = $this->assignmentTemplates[$ss->code] ?? [];
                if (empty($templates)) continue;

                // 2-3 assignments per subject per stream
                $count = min(count($templates), rand(2, 3));
                $selectedTemplates = array_slice($templates, 0, $count);

                $teacherAssignments = [];
                foreach ($selectedTemplates as $idx => $tpl) {
                    $deadline   = $deadlines[($totalAssignments + $idx) % count($deadlines)];
                    $subjectName = DB::table('subjects')
                        ->where('id', $ss->subject_id)
                        ->value('name_sw') ?? $ss->code;

                    $streamName = Stream::with('schoolClass')->find($stream->id)?->full_name ?? '';

                    $teacherAssignments[] = [
                        'id'           => time() + rand(1, 99999),
                        'title'        => $tpl[0],
                        'description'  => $tpl[1],
                        'subject_id'   => $ss->subject_id,
                        'subject_name' => $subjectName,
                        'stream_id'    => $stream->id,
                        'stream_name'  => $streamName,
                        'deadline'     => $deadline,
                        'created_at'   => now()->subDays(rand(5, 30))->toDateTimeString(),
                    ];

                    $totalAssignments++;
                }

                // Store in a persistent assignments table
                if (!DB::getSchemaBuilder()->hasTable('assignments')) {
                    DB::statement('
                        CREATE TABLE IF NOT EXISTS assignments (
                            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                            teacher_id BIGINT UNSIGNED NOT NULL,
                            subject_id BIGINT UNSIGNED NOT NULL,
                            stream_id BIGINT UNSIGNED NOT NULL,
                            title VARCHAR(200) NOT NULL,
                            description TEXT,
                            deadline DATE NOT NULL,
                            created_at TIMESTAMP NULL,
                            updated_at TIMESTAMP NULL,
                            KEY idx_stream (stream_id),
                            KEY idx_teacher (teacher_id)
                        )
                    ');
                }

                if ($ss->teacher_id) {
                    foreach ($teacherAssignments as $a) {
                        DB::table('assignments')->insert([
                            'teacher_id'  => $ss->teacher_id,
                            'subject_id'  => $ss->subject_id,
                            'stream_id'   => $stream->id,
                            'title'       => $a['title'],
                            'description' => $a['description'],
                            'deadline'    => $a['deadline'],
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                }
            }
        }

        $this->command->info("  ✓ Assignments {$totalAssignments} zimeundwa");
    }
}

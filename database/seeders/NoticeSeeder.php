<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Notice, User};

class NoticeSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📢 Inaunda matangazo...');

        $admin = User::where('role', 'admin')->first();

        $notices = [
            // All audiences
            [
                'title'    => 'Shule Inafunguliwa — Muhula wa Kwanza 2024',
                'content'  => 'Wanafunzi wote wanaombwa kuhudhuria shule tarehe 15 Januari 2024. Wazazi wanaombwa kuhakikisha watoto wao wana mahitaji yote ya shule ikiwemo sare, vitabu, na ada.',
                'audience' => 'all',
                'created_at' => '2024-01-10 08:00:00',
            ],
            [
                'title'    => 'Matokeo ya Midterm Exam Yamechapishwa',
                'content'  => 'Matokeo ya Midterm Examination ya Muhula wa Kwanza yamechapishwa na yanaweza kuonekana kwenye mfumo. Wanafunzi wanapaswa kutembelea akaunti zao ili kuona matokeo yao. Wazazi pia wanaweza kuona matokeo ya watoto wao.',
                'audience' => 'all',
                'created_at' => '2024-03-15 10:00:00',
            ],
            [
                'title'    => 'Likizo ya Muhula wa Kwanza',
                'content'  => 'Shule itafungwa tarehe 12 Aprili 2024 kwa ajili ya likizo ya Muhula wa Kwanza. Shule itafunguliwa tena tarehe 6 Mei 2024. Wanafunzi wanatarajiwa kuhudhuria siku ya kwanza kabla ya mapumziko.',
                'audience' => 'all',
                'created_at' => '2024-04-05 09:00:00',
            ],
            [
                'title'    => 'Shule Inafunguliwa — Muhula wa Pili',
                'content'  => 'Shule itafunguliwa tena tarehe 6 Mei 2024. Wanafunzi wote wanaombwa kuja mapema. Ratiba mpya za vipindi zimewekwa na zinaweza kuonekana kwenye mfumo.',
                'audience' => 'all',
                'created_at' => '2024-05-01 09:00:00',
            ],
            [
                'title'    => 'Matokeo ya Terminal Exam — Muhula II Yamechapishwa',
                'content'  => 'Matokeo ya Terminal Examination ya Muhula wa Pili yamechapishwa. Wanafunzi wanaweza kudownload ripoti zao za matokeo. Wazazi wanaombwa kujadili matokeo na watoto wao.',
                'audience' => 'all',
                'created_at' => '2024-08-10 10:00:00',
            ],
            [
                'title'    => 'Mock Examination — Tarehe Zimefika',
                'content'  => 'Mtihani wa Mazoezi (Mock Examination) utaanza tarehe 7 Oktoba 2024. Wanafunzi wanapaswa kujifunza kwa bidii. Ratiba kamili ya mtihani imewekwa kwenye notice board ya shule.',
                'audience' => 'all',
                'created_at' => '2024-09-25 09:00:00',
            ],
            [
                'title'    => 'Matokeo ya Mock Examination Yamechapishwa',
                'content'  => 'Matokeo ya Mock Examination yamechapishwa. Hii ni fursa ya mwisho kwa wanafunzi wa Kidato cha 4 na 6 kujua hali yao kabla ya mitihani ya NECTA. Wasiliana na walimu wenu kwa ushauri.',
                'audience' => 'all',
                'created_at' => '2024-10-25 10:00:00',
            ],

            // Students only
            [
                'title'    => 'Kadi za Mwanafunzi — Usajili Upya',
                'content'  => 'Wanafunzi wote wa Kidato cha 1-6 wanapaswa kusajili upya na kupata kadi mpya za mwanafunzi. Kadi za zamani hazitakubaliwa baada ya tarehe 31 Januari 2024.',
                'audience' => 'students',
                'created_at' => '2024-01-20 10:00:00',
            ],
            [
                'title'    => 'Mashindano ya Hisabati — Kujisajili',
                'content'  => 'Shule inatafuta wanafunzi bora 5 katika Hisabati kushiriki katika mashindano ya Wilaya. Wanafunzi wenye hamu wawasiliane na Mwalimu Juma Hamisi kabla ya tarehe 28 Februari 2024.',
                'audience' => 'students',
                'created_at' => '2024-02-15 11:00:00',
            ],
            [
                'title'    => 'Usafi wa Mazingira ya Shule',
                'content'  => 'Shule inaomba ushirikiano wa wanafunzi wote katika kudumisha usafi wa mazingira ya shule. Kila darasa linawajibika kusafisha eneo lake kila asubuhi kabla ya masomo kuanza.',
                'audience' => 'students',
                'created_at' => '2024-02-01 08:00:00',
            ],

            // Teachers only
            [
                'title'    => 'Mkutano wa Walimu — Ijumaa',
                'content'  => 'Walimu wote wanaombwa kuhudhuria mkutano muhimu Ijumaa tarehe 26 Januari 2024 saa 3:00 asubuhi katika ukumbi mkubwa. Agenda kuu ni kupanga mitaala ya muhula na mgawanyo wa masomo.',
                'audience' => 'teachers',
                'created_at' => '2024-01-22 14:00:00',
            ],
            [
                'title'    => 'Maingizo ya Alama — Tarehe ya Mwisho',
                'content'  => 'Walimu wote wanaombwa kukamilisha uingizaji wa alama za Midterm Examination kwenye mfumo ifikapo tarehe 10 Machi 2024. Walimu wasiomaliza hawataweza kufungua matokeo.',
                'audience' => 'teachers',
                'created_at' => '2024-03-01 09:00:00',
            ],
            [
                'title'    => 'Mafunzo ya Walimu — CPD Program',
                'content'  => 'Walimu wote watahudhuria mafunzo ya CPD (Continuing Professional Development) tarehe 14-16 Juni 2024. Hakuna masomo siku hizo. Taarifa zaidi zitatolewa hivi karibuni.',
                'audience' => 'teachers',
                'created_at' => '2024-06-01 10:00:00',
            ],

            // Parents only
            [
                'title'    => 'Mkutano wa Wazazi na Shule',
                'content'  => 'Wazazi wote wa wanafunzi wa Kidato cha 1-6 wanaombwa kuhudhuria mkutano wa muhimu tarehe 10 Februari 2024 saa 9:00 asubuhi. Mazungumzo yatajumuisha maendeleo ya watoto wao na mipango ya shule.',
                'audience' => 'parents',
                'created_at' => '2024-02-01 09:00:00',
            ],
            [
                'title'    => 'Malipo ya Ada — Muhula wa Pili',
                'content'  => 'Wazazi wanaombwa kulipa ada za Muhula wa Pili kabla ya tarehe 20 Mei 2024. Wanafunzi wasiolipa ada hawataruhusiwa kuingia darasani. Maombi ya kupewa muda zaidi yatumwe ofisini.',
                'audience' => 'parents',
                'created_at' => '2024-05-05 10:00:00',
            ],
            [
                'title'    => 'Usajili wa NECTA — Wanafunzi wa Form 4 na 6',
                'content'  => 'Wazazi wa wanafunzi wa Kidato cha 4 na 6 wanaombwa kulipa ada ya usajili wa NECTA kabla ya tarehe 30 Agosti 2024. Fomu za usajili zinapatikana ofisini.',
                'audience' => 'parents',
                'created_at' => '2024-08-15 10:00:00',
            ],
        ];

        foreach ($notices as $notice) {
            Notice::create([
                'title'      => $notice['title'],
                'content'    => $notice['content'],
                'audience'   => $notice['audience'],
                'created_by' => $admin->id,
                'is_active'  => true,
                'created_at' => $notice['created_at'],
                'updated_at' => $notice['created_at'],
            ]);
        }

        $this->command->info('  ✓ Matangazo ' . count($notices) . ' yameundwa');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Hash, DB};
use App\Models\{User, Student, Stream, AcademicYear};

class StudentSeeder extends Seeder
{
    protected array $maleNames = [
        'Juma','Omar','Hassan','Ibrahim','Salim','Hamisi','Rashid','Khalid','Saidi','Bakari',
        'Rajabu','Daudi','Yusufu','Suleiman','Abdallah','Baraka','Amani','Karimu','Nuru','Samir',
        'Tito','Patrick','David','Peter','John','Francis','Joseph','Daniel','Samuel','Michael',
        'George','Charles','Robert','William','James','Simon','Richard','Andrew','Philip','Thomas',
        'Emmanuel','Elias','Moses','Aaron','Joshua','Ezekiel','Nathan','Caleb','Levi','Reuben',
    ];

    protected array $femaleNames = [
        'Amina','Fatuma','Zainab','Maryam','Halima','Rahma','Khadija','Safia','Rukia','Latifa',
        'Aisha','Mwajuma','Zawadi','Neema','Upendo','Furaha','Bahati','Imani','Tumaini','Salma',
        'Nadia','Yasmin','Jamila','Nasra','Hidaya','Loveness','Mercy','Grace','Faith','Hope',
        'Esther','Deborah','Ruth','Naomi','Miriam','Rehema','Agnes','Anna','Bertha','Clara',
        'Diana','Elena','Florence','Gladys','Helen','Irene','Joyce','Judith','Karen','Lydia',
    ];

    protected array $lastNames = [
        'Juma','Omar','Hassan','Hamisi','Mwangi','Kamau','Waweru','Njoroge','Baraka','Amani',
        'Salim','Rashid','Khalid','Saidi','Bakari','Mwamba','Nguvu','Imara','Hodari','Kimani',
        'Mutua','Oduya','Abubakar','Suleiman','Rajabu','Daudi','Yusufu','Chuma','Dhahabu','Johari',
        'Almasi','Kito','Shangwe','Amiri','Fadhili','Shujaa','Karimu','Latifi','Makini','Nuru',
        'Othman','Qasim','Tito','Benard','Wangui','Otieno','Ochieng','Simiyu','Wekesa','Mureithi',
    ];

    // Stream distribution: 50 students per stream
    // F1: A,B,C,D | F2: A,B,C,D | F3: A,B,C | F4: A,B,C | F5: A,B,C,D,E,F | F6: A,B,C,D,E,F
    // Total = 4*50 + 4*50 + 3*50 + 3*50 + 6*50 + 6*50 = 200+200+150+150+300+300 = 1300

    public function run(): void
    {
        $this->command->info('👨‍🎓 Inaunda wanafunzi 1300...');

        $year    = AcademicYear::where('is_current', true)->first();
        $streams = Stream::where('academic_year_id', $year->id)->with('schoolClass')->get();
        $parents = User::where('role', 'parent')->pluck('id')->toArray();

        $counter    = 1;
        $totalCreated = 0;

        foreach ($streams as $stream) {
            $studentsInStream = 50; // exactly 50 per stream as per plan

            for ($i = 0; $i < $studentsInStream; $i++) {
                $gender = $i % 2 === 0 ? 'male' : 'female';
                $fn     = $gender === 'male'
                    ? $this->maleNames[array_rand($this->maleNames)]
                    : $this->femaleNames[array_rand($this->femaleNames)];
                $ln = $this->lastNames[array_rand($this->lastNames)];

                $email = strtolower($fn . '.' . $ln . $counter . '@student.londoni.ac.tz');

                $u = User::create([
                    'name'      => "$fn $ln",
                    'email'     => $email,
                    'password'  => Hash::make('Student@1234'),
                    'role'      => 'student',
                    'is_active' => true,
                ]);

                $admNo = 'LND/2024/' . str_pad($counter, 4, '0', STR_PAD_LEFT);

                // Year of birth based on form level
                $formLevel = $stream->schoolClass->level;
                $birthYear = match($formLevel) {
                    1 => rand(2008, 2010),
                    2 => rand(2007, 2009),
                    3 => rand(2006, 2008),
                    4 => rand(2005, 2007),
                    5 => rand(2003, 2005),
                    6 => rand(2002, 2004),
                    default => rand(2005, 2009),
                };

                $dob = $birthYear . '-' . str_pad(rand(1,12),2,'0',STR_PAD_LEFT)
                     . '-' . str_pad(rand(1,28),2,'0',STR_PAD_LEFT);

                $parentId = $parents[array_rand($parents)];

                $student = Student::create([
                    'user_id'           => $u->id,
                    'admission_number'  => $admNo,
                    'first_name'        => $fn,
                    'last_name'         => $ln,
                    'date_of_birth'     => $dob,
                    'gender'            => $gender,
                    'current_stream_id' => $stream->id,
                    'parent_id'         => $parentId,
                    'admission_date'    => '2024-01-15',
                    'nationality'       => 'Tanzanian',
                    'is_active'         => true,
                ]);

                // Link parent ↔ student
                DB::table('parent_student')->insertOrIgnore([
                    'parent_id'    => $parentId,
                    'student_id'   => $student->id,
                    'relationship' => 'parent',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                $counter++;
                $totalCreated++;
            }

            $this->command->info("    ✓ {$stream->schoolClass->name} {$stream->name} — wanafunzi 50");
        }

        $this->command->info("  ✓ Jumla wanafunzi {$totalCreated} wameundwa");
    }
}

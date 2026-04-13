<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ParentSeeder extends Seeder
{
    protected array $maleFirst = [
        'Juma','Omar','Hassan','Ibrahim','Salim','Hamisi','Rashid','Khalid','Saidi','Bakari',
        'Rajabu','Daudi','Yusufu','Suleiman','Abdallah','Baraka','Amani','Karimu','Latifi','Nuru',
        'Othman','Qasim','Samir','Tito','Benard','Patrick','David','Peter','John','Francis',
        'Joseph','Simon','Daniel','Samuel','Michael','George','Charles','Robert','William','James',
    ];

    protected array $femaleFirst = [
        'Amina','Fatuma','Zainab','Maryam','Halima','Rahma','Khadija','Safia','Rukia','Latifa',
        'Aisha','Mwajuma','Zawadi','Neema','Upendo','Furaha','Bahati','Imani','Tumaini','Salma',
        'Nadia','Yasmin','Jamila','Nasra','Hidaya','Loveness','Mercy','Grace','Faith','Hope',
        'Esther','Deborah','Ruth','Naomi','Miriam','Rehema','Agnes','Florentina','Bernadette','Anna',
    ];

    protected array $last = [
        'Juma','Omar','Hassan','Hamisi','Mwangi','Kamau','Waweru','Njoroge','Mkubwa','Baraka',
        'Amani','Salim','Rashid','Khalid','Saidi','Bakari','Mwamba','Nguvu','Imara','Hodari',
        'Kimani','Mutua','Oduya','Abubakar','Suleiman','Rajabu','Daudi','Yusufu','Othman','Chuma',
        'Dhahabu','Johari','Lulu','Marjan','Almasi','Kito','Shangwe','Amiri','Fadhili','Shujaa',
    ];

    public function run(): void
    {
        $this->command->info('👨‍👩‍👧 Inaunda wazazi 200...');

        for ($i = 1; $i <= 200; $i++) {
            $gender = $i % 2 === 0 ? 'male' : 'female';
            $fn     = $gender === 'male'
                ? $this->maleFirst[array_rand($this->maleFirst)]
                : $this->femaleFirst[array_rand($this->femaleFirst)];
            $ln = $this->last[array_rand($this->last)];

            User::create([
                'name'      => "$fn $ln",
                'email'     => "mzazi{$i}@londoni.ac.tz",
                'password'  => Hash::make('Parent@1234'),
                'role'      => 'parent',
                'phone'     => '+255 7' . rand(10,99) . ' ' . rand(100,999) . ' ' . rand(100,999),
                'is_active' => true,
            ]);
        }

        $this->command->info('  ✓ Wazazi 200 wameundwa');
    }
}

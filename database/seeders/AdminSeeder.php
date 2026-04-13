<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👤 Inaunda admin...');

        User::create([
            'name'       => 'Msimamizi Mkuu',
            'email'      => 'admin@londoni.ac.tz',
            'password'   => Hash::make('Admin@1234'),
            'role'       => 'admin',
            'language'   => 'sw',
            'is_active'  => true,
        ]);

        $this->command->info('  ✓ Admin ameundwa: admin@londoni.ac.tz / Admin@1234');
    }
}

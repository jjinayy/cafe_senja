<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AkunStafSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'kasir01'],
            ['name' => 'Kasir Uji', 'password' => 'Kasir#2026', 'peran' => 'kasir']
        );
        User::updateOrCreate(
            ['username' => 'manajer01'],
            ['name' => 'Manajer Uji', 'password' => 'Manajer#2026', 'peran' => 'manajer']
        );
    }
}
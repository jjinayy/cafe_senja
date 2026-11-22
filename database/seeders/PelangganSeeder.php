<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = [
            ['name' => 'Pelanggan Uji 1', 'no_hp' => '081234567801'],
            ['name' => 'Pelanggan Uji 2', 'no_hp' => '081234567802'],
            ['name' => 'Pelanggan Uji 3', 'no_hp' => '081234567803'],
        ];

        foreach ($pelanggan as $p) {
            User::updateOrCreate(
                ['no_hp' => $p['no_hp']],
                [
                    'name' => $p['name'],
                    'password' => 'Pelanggan#2026',
                    'peran' => 'pelanggan',
                    'wajib_ganti_password' => false,
                ]
            );
        }
    }
}
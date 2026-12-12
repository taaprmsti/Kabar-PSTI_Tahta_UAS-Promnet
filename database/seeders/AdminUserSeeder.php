<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin.psti@upi.edu'],
            [
                'nim' => '0000000',
                'nama' => 'Admin Pengelola PSTI',
                'nomor_hp' => '6281234567890',
                'peran' => 'admin',
                'email_terverifikasi_pada' => now(),
                'password' => Hash::make('AdminPSTI2026!'),
            ]
        );
    }
}


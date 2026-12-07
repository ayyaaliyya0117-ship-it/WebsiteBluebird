<?php

namespace Database\Seeders;

use App\Models\DriverNip;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal. GANTI passwordnya setelah login pertama.
        User::updateOrCreate(
            ['email' => 'admin@bluebird.test'],
            [
                'name' => 'Admin Bluebird Depok',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        DriverNip::firstOrCreate(
            ['nip' => 'BB-DPK-0000'],
            ['nama' => 'Pengemudi Bluebird Depok']
        );

        User::updateOrCreate(
            ['email' => 'pengemudi@bluebird.test'],
            [
                'name' => 'Pengemudi Bluebird Depok',
                'password' => Hash::make('pengemudi123'),
                'role' => 'pengemudi',
                'nip' => 'BB-DPK-0000',
            ]
        );
    }
}

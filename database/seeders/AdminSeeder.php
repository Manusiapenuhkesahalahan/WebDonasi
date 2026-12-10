<?php

namespace Database\Seeders;

use App\Models\PeranRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = PeranRole::firstOrCreate(
            ['nama_peran' => 'admin'],
            ['deskripsi' => 'Admin / Kepala Yayasan']
        );
        PeranRole::firstOrCreate(
            ['nama_peran' => 'donatur'],
            ['deskripsi' => 'Donatur']
        );

        // Password di-hash otomatis oleh cast 'hashed' pada model User
        User::firstOrCreate(
            ['email' => 'admin@donasi.test'],
            [
                'peran_id' => $admin->id,
                'nama'     => 'Admin Yayasan',
                'password' => 'password123',
            ]
        );
    }
}

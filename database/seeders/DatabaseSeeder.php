<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Admin
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Seed Karyawan 1
        $user1 = User::create([
            'name'     => 'Budi Santoso',
            'username' => 'budi',
            'password' => Hash::make('budi123'),
            'role'     => 'karyawan',
        ]);

        Karyawan::create([
            'user_id'    => $user1->id,
            'nip'        => '2024001',
            'nama'       => 'Budi Santoso',
            'jabatan'    => 'Staff IT',
            'departemen' => 'Teknologi Informasi',
            'no_telp'    => '081234567890',
            'status'     => 'aktif',
        ]);

        // Seed Karyawan 2
        $user2 = User::create([
            'name'     => 'Siti Rahayu',
            'username' => 'siti',
            'password' => Hash::make('siti123'),
            'role'     => 'karyawan',
        ]);

        Karyawan::create([
            'user_id'    => $user2->id,
            'nip'        => '2024002',
            'nama'       => 'Siti Rahayu',
            'jabatan'    => 'Staff Keuangan',
            'departemen' => 'Keuangan',
            'no_telp'    => '089876543210',
            'status'     => 'aktif',
        ]);
    }
}
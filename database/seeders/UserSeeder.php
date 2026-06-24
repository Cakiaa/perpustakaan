<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@perpustakaan.sch.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'status' => 'active',
            ]
        );
        $superAdmin->assignRole('super_admin');

        $petugas = User::firstOrCreate(
            ['email' => 'petugas@perpustakaan.sch.id'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => Hash::make('password'),
                'phone' => '081234567891',
                'status' => 'active',
            ]
        );
        $petugas->assignRole('petugas');

        $kepala = User::firstOrCreate(
            ['email' => 'kepala@smam1ta.sch.id'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('password'),
                'phone' => '081234567892',
                'status' => 'active',
            ]
        );
        $kepala->assignRole('kepala_sekolah');
    }
}

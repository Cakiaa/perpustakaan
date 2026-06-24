<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'school_name', 'value' => 'SMA Muhammadiyah 1 Taman', 'group' => 'general', 'label' => 'Nama Sekolah', 'type' => 'text'],
            ['key' => 'library_name', 'value' => 'Perpustakaan SMAMITA', 'group' => 'general', 'label' => 'Nama Perpustakaan', 'type' => 'text'],
            ['key' => 'school_address', 'value' => 'Taman, Sidoarjo, Jawa Timur', 'group' => 'general', 'label' => 'Alamat Sekolah', 'type' => 'textarea'],
            ['key' => 'school_phone', 'value' => '021-1234567', 'group' => 'general', 'label' => 'Telepon Sekolah', 'type' => 'text'],
            ['key' => 'school_email', 'value' => 'ict@smam1ta.sch.id', 'group' => 'general', 'label' => 'Email Sekolah', 'type' => 'email'],
            // Borrowing
            ['key' => 'max_borrow_days', 'value' => '7', 'group' => 'borrowing', 'label' => 'Maksimal Hari Peminjaman', 'type' => 'number'],
            ['key' => 'max_borrow_books', 'value' => '3', 'group' => 'borrowing', 'label' => 'Maksimal Jumlah Buku Dipinjam', 'type' => 'number'],
            ['key' => 'fine_per_day', 'value' => '1000', 'group' => 'borrowing', 'label' => 'Denda per Hari (Rp)', 'type' => 'number'],
            ['key' => 'reservation_days', 'value' => '3', 'group' => 'borrowing', 'label' => 'Masa Aktif Reservasi (Hari)', 'type' => 'number'],
            // Member
            ['key' => 'member_validity_years', 'value' => '1', 'group' => 'member', 'label' => 'Masa Aktif Anggota (Tahun)', 'type' => 'number'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['nis' => '2024001', 'name' => 'Ahmad Fauzi', 'class' => 'XII IPA 1', 'major' => 'IPA', 'phone' => '081234561001', 'email' => 'ahmad.fauzi@student.sch.id'],
            ['nis' => '2024002', 'name' => 'Budi Santoso', 'class' => 'XII IPA 2', 'major' => 'IPA', 'phone' => '081234561002', 'email' => 'budi.santoso@student.sch.id'],
            ['nis' => '2024003', 'name' => 'Citra Dewi', 'class' => 'XI IPS 1', 'major' => 'IPS', 'phone' => '081234561003', 'email' => 'citra.dewi@student.sch.id'],
            ['nis' => '2024004', 'name' => 'Dian Pratiwi', 'class' => 'XI IPS 2', 'major' => 'IPS', 'phone' => '081234561004', 'email' => 'dian.pratiwi@student.sch.id'],
            ['nis' => '2024005', 'name' => 'Eko Wahyudi', 'class' => 'X IPA 1', 'major' => 'IPA', 'phone' => '081234561005', 'email' => 'eko.wahyudi@student.sch.id'],
            ['nis' => '2024006', 'name' => 'Fajar Nugroho', 'class' => 'X IPA 2', 'major' => 'IPA', 'phone' => '081234561006', 'email' => 'fajar.nugroho@student.sch.id'],
            ['nis' => '2024007', 'name' => 'Gilang Ramadhan', 'class' => 'XII IPS 1', 'major' => 'IPS', 'phone' => '081234561007', 'email' => 'gilang.ramadhan@student.sch.id'],
            ['nis' => '2024008', 'name' => 'Hana Sari', 'class' => 'XI IPA 1', 'major' => 'IPA', 'phone' => '081234561008', 'email' => 'hana.sari@student.sch.id'],
            ['nis' => '2024009', 'name' => 'Indah Permata', 'class' => 'X IPS 1', 'major' => 'IPS', 'phone' => '081234561009', 'email' => 'indah.permata@student.sch.id'],
            ['nis' => '2024010', 'name' => 'Joko Susilo', 'class' => 'XII IPA 1', 'major' => 'IPA', 'phone' => '081234561010', 'email' => 'joko.susilo@student.sch.id'],
        ];

        foreach ($members as $i => $data) {
            $number = 'ANG' . date('Y') . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            Member::firstOrCreate(['nis' => $data['nis']], array_merge($data, [
                'member_number' => $number,
                'registered_at' => now()->subMonths(rand(1, 12)),
                'expired_at' => now()->addYear(),
                'status' => 'active',
            ]));
        }
    }
}

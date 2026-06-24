<?php

namespace Database\Seeders;

use App\Models\Shelf;
use Illuminate\Database\Seeder;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        $shelves = [
            ['code' => 'A01', 'name' => 'Rak A1', 'location' => 'Baris A - Kiri', 'capacity' => 150],
            ['code' => 'A02', 'name' => 'Rak A2', 'location' => 'Baris A - Kanan', 'capacity' => 150],
            ['code' => 'B01', 'name' => 'Rak B1', 'location' => 'Baris B - Kiri', 'capacity' => 120],
            ['code' => 'B02', 'name' => 'Rak B2', 'location' => 'Baris B - Kanan', 'capacity' => 120],
            ['code' => 'C01', 'name' => 'Rak C1', 'location' => 'Baris C - Kiri', 'capacity' => 100],
            ['code' => 'C02', 'name' => 'Rak C2', 'location' => 'Baris C - Kanan', 'capacity' => 100],
        ];

        foreach ($shelves as $shelf) {
            Shelf::firstOrCreate(['code' => $shelf['code']], array_merge($shelf, ['status' => 'active']));
        }
    }
}

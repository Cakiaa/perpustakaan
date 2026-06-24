<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'code' => 'FKS', 'color' => '#6366f1', 'description' => 'Buku fiksi dan sastra'],
            ['name' => 'Non-Fiksi', 'code' => 'NFX', 'color' => '#0ea5e9', 'description' => 'Buku non-fiksi umum'],
            ['name' => 'Sains & Teknologi', 'code' => 'STK', 'color' => '#10b981', 'description' => 'Buku sains dan teknologi'],
            ['name' => 'Sejarah', 'code' => 'SJR', 'color' => '#f59e0b', 'description' => 'Buku sejarah'],
            ['name' => 'Biografi', 'code' => 'BGF', 'color' => '#8b5cf6', 'description' => 'Buku biografi dan otobiografi'],
            ['name' => 'Agama & Spiritualitas', 'code' => 'AGM', 'color' => '#ec4899', 'description' => 'Buku agama dan spiritualitas'],
            ['name' => 'Pendidikan', 'code' => 'PDK', 'color' => '#14b8a6', 'description' => 'Buku pendidikan dan pelajaran'],
            ['name' => 'Ensiklopedi', 'code' => 'ENS', 'color' => '#f97316', 'description' => 'Ensiklopedi dan kamus'],
            ['name' => 'Seni & Budaya', 'code' => 'SBD', 'color' => '#ef4444', 'description' => 'Buku seni dan budaya'],
            ['name' => 'Ekonomi', 'code' => 'EKO', 'color' => '#06b6d4', 'description' => 'Buku ekonomi dan bisnis'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['code' => $cat['code']], array_merge($cat, ['status' => 'active']));
        }
    }
}

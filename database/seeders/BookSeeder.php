<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('code');
        $shelves = Shelf::all();

        $books = [
            ['isbn' => '9786020612607', 'title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'publish_year' => 2005, 'category' => 'FKS', 'stock' => 5, 'description' => 'Novel inspiratif tentang semangat anak-anak Belitung dalam meraih pendidikan.'],
            ['isbn' => '9789792231892', 'title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Lentera Dipantara', 'publish_year' => 1980, 'category' => 'FKS', 'stock' => 3, 'description' => 'Novel sejarah berlatar zaman kolonial Belanda di Indonesia.'],
            ['isbn' => '9786020318295', 'title' => 'Sapiens: Riwayat Singkat Umat Manusia', 'author' => 'Yuval Noah Harari', 'publisher' => 'Pustaka Alvabet', 'publish_year' => 2015, 'category' => 'NFX', 'stock' => 4, 'description' => 'Perjalanan sejarah manusia dari zaman batu hingga era modern.'],
            ['isbn' => '9786020633848', 'title' => 'Atomic Habits', 'author' => 'James Clear', 'publisher' => 'Gramedia Pustaka Utama', 'publish_year' => 2019, 'category' => 'NFX', 'stock' => 6, 'description' => 'Panduan membangun kebiasaan kecil yang menghasilkan perubahan besar.'],
            ['isbn' => '9789792228281', 'title' => 'Fisika untuk SMA Kelas X', 'author' => 'Bambang Haryadi', 'publisher' => 'Erlangga', 'publish_year' => 2020, 'category' => 'PDK', 'stock' => 10, 'description' => 'Buku pelajaran fisika untuk siswa SMA kelas X.'],
            ['isbn' => '9789792229837', 'title' => 'Matematika SMA Kelas XI', 'author' => 'Sukino', 'publisher' => 'Erlangga', 'publish_year' => 2021, 'category' => 'PDK', 'stock' => 10, 'description' => 'Buku pelajaran matematika untuk siswa SMA kelas XI.'],
            ['isbn' => '9789792224771', 'title' => 'Sejarah Indonesia Modern', 'author' => 'M.C. Ricklefs', 'publisher' => 'Serambi', 'publish_year' => 2008, 'category' => 'SJR', 'stock' => 3, 'description' => 'Sejarah komprehensif Indonesia dari abad ke-16 hingga masa kini.'],
            ['isbn' => '9789792212334', 'title' => 'Biografi Soekarno', 'author' => 'Lambert Giebels', 'publisher' => 'Grasindo', 'publish_year' => 2001, 'category' => 'BGF', 'stock' => 2, 'description' => 'Biografi presiden pertama Republik Indonesia.'],
            ['isbn' => '9786020633428', 'title' => 'Python untuk Pemula', 'author' => 'Andi Wijaya', 'publisher' => 'Elex Media Komputindo', 'publish_year' => 2022, 'category' => 'STK', 'stock' => 4, 'description' => 'Panduan lengkap belajar pemrograman Python dari nol.'],
            ['isbn' => '9786020622019', 'title' => 'Ekonomi Mikro', 'author' => 'Gregory Mankiw', 'publisher' => 'Salemba Empat', 'publish_year' => 2018, 'category' => 'EKO', 'stock' => 3, 'description' => 'Prinsip-prinsip ekonomi mikro edisi ke-7.'],
        ];

        foreach ($books as $i => $data) {
            $cat = $categories[$data['category']] ?? $categories->first();
            $shelf = $shelves->random();
            $code = 'BK' . date('Y') . str_pad($i + 1, 4, '0', STR_PAD_LEFT);

            Book::firstOrCreate(['isbn' => $data['isbn']], [
                'code' => $code,
                'isbn' => $data['isbn'],
                'title' => $data['title'],
                'author' => $data['author'],
                'publisher' => $data['publisher'],
                'publish_year' => $data['publish_year'],
                'category_id' => $cat->id,
                'shelf_id' => $shelf->id,
                'stock' => $data['stock'],
                'available_stock' => $data['stock'],
                'description' => $data['description'],
                'language' => 'Indonesia',
                'status' => 'available',
            ]);
        }
    }
}

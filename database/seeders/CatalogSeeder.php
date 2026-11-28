<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Novel', 'Komik', 'Sains', 'Pengembangan Diri', 'Teknologi'])
            ->mapWithKeys(fn ($nama) => [
                $nama => Category::firstOrCreate(['nama_kategori' => $nama])->id,
            ]);

        $books = [
            ['Novel', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Novel', 'Bumi', 'Tere Liye', 'Gramedia', 2014, 4],
            ['Novel', 'Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2014, 3],
            ['Komik', 'Si Juki', 'Faza Meonk', 'Bukune', 2015, 6],
            ['Komik', 'Eko dan Kancil', 'Tim Kreatif', 'Elex Media', 2018, 2],
            ['Sains', 'Sapiens', 'Yuval Noah Harari', 'KPG', 2017, 3],
            ['Sains', 'Kosmos', 'Carl Sagan', 'Gramedia', 2013, 2],
            ['Pengembangan Diri', 'Atomic Habits', 'James Clear', 'Gramedia', 2019, 5],
            ['Pengembangan Diri', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 4],
            ['Teknologi', 'Belajar Laravel', 'Tim Penulis', 'Informatika', 2023, 3],
            ['Teknologi', 'Dasar Basis Data', 'Tim Penulis', 'Informatika', 2021, 0],
        ];

        foreach ($books as [$kategori, $judul, $penulis, $penerbit, $tahun, $stok]) {
            Book::firstOrCreate(
                ['judul' => $judul],
                [
                    'category_id' => $categories[$kategori],
                    'penulis' => $penulis,
                    'penerbit' => $penerbit,
                    'tahun_terbit' => $tahun,
                    'stok' => $stok,
                    'deskripsi' => "Buku {$kategori} karya {$penulis}.",
                ]
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Knowledge;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KnowledgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
         public function run(): void
    {
        $admin = User::first(); // ambil user pertama (admin)
        $categories = Category::pluck('id')->toArray();

        $data = [
            [
                'judul' => 'Menghitung Bahan Makanan untuk 100 Porsi',
                'konten' => 'Panduan menghitung kebutuhan bahan makanan agar tidak terjadi pemborosan.',
                'category_id' => $categories[0] ?? null,
            ],
            [
                'judul' => 'Memasak Ayam 10Kg untuk Event Besar',
                'konten' => 'Tips memasak ayam dalam jumlah besar agar matang merata dan tetap empuk.',
                'category_id' => $categories[1] ?? null,
            ],
            [
                'judul' => 'SOP Dapur Catering Harian',
                'konten' => 'Standar Operasional Prosedur dapur catering dari persiapan hingga distribusi.',
                'category_id' => $categories[2] ?? null,
            ],
            [
                'judul' => 'Tips Mengatur Waktu Masak saat Order Ramai',
                'konten' => 'Strategi pembagian waktu dan tenaga kerja saat orderan membludak.',
                'category_id' => $categories[0] ?? null,
            ],
            [
                'judul' => 'Pengalaman Menangani Event Pernikahan 500 Porsi',
                'konten' => 'Studi kasus dan pengalaman lapangan saat menangani event besar.',
                'category_id' => $categories[1] ?? null,
            ],
        ];

        foreach ($data as $item) {
            Knowledge::create([
                'judul' => $item['judul'],
                'konten' => $item['konten'],
                'category_id' => $item['category_id'],
                'user_id' => $admin?->id,
                'created_at' => now()->subMinutes(rand(10, 500)),
            ]);
        }
    }
    }


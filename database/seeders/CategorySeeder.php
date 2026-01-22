<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['nama'=>'Resep','deskripsi'=>'Kumpulan resep masakan catering'],
            ['nama'=>'SOP','deskripsi'=>'Standar Operasional Prosedur'],
            ['nama'=>'Tips','deskripsi'=>'Tips dan trik memasak'],
            ['nama'=>'Pengalaman','deskripsi'=>'Pengalaman kerja karyawan'],
        ]);
    }
}

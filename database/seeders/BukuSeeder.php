<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bukus')->insert([
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'genre' => 'Self Improvement',
                'price' => 85000,
                'image' => 'atomic-habits.jpg',
                'summary' => 'Panduan membangun kebiasaan kecil yang membawa hasil besar.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'genre' => 'Filsafat',
                'price' => 70000,
                'image' => 'filosofi-teras.jpg',
                'summary' => 'Filsafat Stoikisme untuk hidup lebih tenang dan tangguh.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Zero to One',
                'author' => 'Peter Thiel',
                'genre' => 'Bisnis & Startup',
                'price' => 88000,
                'image' => 'zero-to-one.jpg',
                'summary' => 'Strategi membangun perusahaan inovatif dari nol.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Madilog',
                'author' => 'Tan Malaka',
                'genre' => 'Filsafat Sosial',
                'price' => 78000,
                'image' => 'madilog.jpg',
                'summary' => 'Pemikiran logis dan filosofis tentang perjuangan bangsa Indonesia.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Analisa Sekuritas',
                'author' => 'Benjamin Graham',
                'genre' => 'Investasi & Saham',
                'price' => 110000,
                'image' => 'analisa-sekuritas.jpg',
                'summary' => 'Analisis mendalam tentang investasi saham dan obligasi untuk investor cerdas.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

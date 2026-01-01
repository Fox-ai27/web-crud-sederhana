<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class tugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\tugas::create([
            'judul' => 'Belajar Laravel 12',
            'deskripsi' => 'Laravel 12 adalah versi terbaru dari laravel',
            'status' => false
        ]);
    }
}

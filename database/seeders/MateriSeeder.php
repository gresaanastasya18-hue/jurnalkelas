<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Materi::insert([
            [
                'guru' => 'Pak Joko',
                'mapel' => 'Matematika',
                'tanggal' => now()->toDateString(),
                'kelas' => 'X IPA 1',
                'materi' => 'Persamaan Linear Dua Variabel',
            ],
            [
                'guru' => 'Bu Sari',
                'mapel' => 'Bahasa Indonesia',
                'tanggal' => now()->toDateString(),
                'kelas' => 'X IPA 2',
                'materi' => 'Teks Eksposisi',
            ],
            [
                'guru' => 'Pak Agus',
                'mapel' => 'Sejarah',
                'tanggal' => now()->toDateString(),
                'kelas' => 'X IPS 1',
                'materi' => 'Kerajaan Hindu-Buddha di Indonesia',
            ],
        ]);
    }
}

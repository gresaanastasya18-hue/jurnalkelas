<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Absensi::insert([
            [
                'siswa_id' => 1,
                'mapel' => 'Matematika',
                'tanggal' => now()->toDateString(),
                'status' => 'hadir',
            ],
            [
                'siswa_id' => 2,
                'mapel' => 'Bahasa Indonesia',
                'tanggal' => now()->toDateString(),
                'status' => 'izin',
            ],
            [
                'siswa_id' => 3,
                'mapel' => 'Sejarah',
                'tanggal' => now()->toDateString(),
                'status' => 'sakit',
            ],
        ]);
    }
}

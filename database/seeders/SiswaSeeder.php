<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Siswa::insert([
            [
                'nama' => 'Budi Santoso',
                'nis' => '1001',
                'kelas' => 'X IPA 1',
                'alamat' => 'Jl. Melati No. 1',
            ],
            [
                'nama' => 'Siti Aminah',
                'nis' => '1002',
                'kelas' => 'X IPA 2',
                'alamat' => 'Jl. Mawar No. 2',
            ],
            [
                'nama' => 'Andi Wijaya',
                'nis' => '1003',
                'kelas' => 'X IPS 1',
                'alamat' => 'Jl. Kenanga No. 3',
            ],
        ]);
    }
}

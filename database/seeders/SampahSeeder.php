<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sampahs')->insert([
            [
                'nama_warga' => 'Syafiq',
                'jenis_sampah' => 'Plastik',
                'berat' => 5,
                'poin' => 50,
                'tanggal_setor' => now(),
                'alamat' => 'Singkawang'
            ],
            [
                'nama_warga' => 'Wiwok',
                'jenis_sampah' => 'Kertas',
                'berat' => 3,
                'poin' => 30,
                'tanggal_setor' => now(),
                'alamat' => 'Pontianak'
            ]
        ]);
    }
}
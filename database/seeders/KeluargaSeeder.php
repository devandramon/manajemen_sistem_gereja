<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeluargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('keluargas')->insert([
            [
                'no_kk'          => 'KK001',
                'nama_keluarga'  => 'Keluarga Santoso',
                'alamat'         => 'Jl. Merdeka No. 10, Semarang',
                'created_at'     => Carbon::now(),
            ],
            [
                'no_kk'          => 'KK002',
                'nama_keluarga'  => 'Keluarga Lestari',
                'alamat'         => 'Jl. Sudirman No. 5, Yogyakarta',
                'created_at'     => Carbon::now(),
            ],
            [
                'no_kk'          => 'KK003',
                'nama_keluarga'  => 'Keluarga Wijaya',
                'alamat'         => 'Jl. Pahlawan No. 20, Solo',
                'created_at'     => Carbon::now(),
            ],
        ]);
    }
}
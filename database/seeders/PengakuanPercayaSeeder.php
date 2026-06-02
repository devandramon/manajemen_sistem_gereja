<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengakuanPercayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pengakuan_percayas')->insert([
            [
                'jemaat_id'            => 1,
                'tanggal_pengakuan'    => '2021-04-10',
                'gereja_pengakuan'     => 'GKJ Semarang Tengah',
                'pendeta'              => 'Pdt. Yohanes Prabowo',
                'created_at'           => Carbon::now(),
            ],
            [
                'jemaat_id'            => 2,
                'tanggal_pengakuan'    => '2022-06-15',
                'gereja_pengakuan'     => 'GKJ Yogyakarta Utara',
                'pendeta'              => 'Pdt. Maria Lestari',
                'created_at'           => Carbon::now(),
            ],
        ]);
    }
}
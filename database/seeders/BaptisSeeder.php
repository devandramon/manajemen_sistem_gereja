<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Baptis;

class BaptisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Baptis::create([
            'jemaat_id' => 1,
            'tanggal_baptis' => '2020-05-10',
            'gereja_baptis' => 'GKJ Wonogiri',
            'pendeta_baptis' => 'Pdt. Budi Santoso',
            'nomor_sertifikat' => 'BAP-0001',
        ]);

        Baptis::create([
            'jemaat_id' => 2,
            'tanggal_baptis' => '2019-08-15',
            'gereja_baptis' => 'GKJ Solo Baru',
            'pendeta_baptis' => 'Pdt. Andi Wijaya',
            'nomor_sertifikat' => 'BAP-0002',
        ]);

        Baptis::create([
            'jemaat_id' => 3,
            'tanggal_baptis' => '2021-12-01',
            'gereja_baptis' => 'GKJ Yogyakarta',
            'pendeta_baptis' => null,
            'nomor_sertifikat' => null,
        ]);
    }
}
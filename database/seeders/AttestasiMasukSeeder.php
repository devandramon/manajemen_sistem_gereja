<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttestasiMasuk;

class AttestasiMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AttestasiMasuk::create([
            'jemaat_id' => 1,
            'dari_gereja' => 'GKJ Solo Lama',
            'tahun' => 2026,
            'tanggal_masuk' => '2026-06-01',
            'nomor_surat' => 'AM-0001',
            'keterangan' => 'Pindah karena pekerjaan di kota baru',
        ]);

        AttestasiMasuk::create([
            'jemaat_id' => 2,
            'dari_gereja' => 'GKJ Yogyakarta',
            'tahun' => 2026,
            'tanggal_masuk' => '2026-05-20',
            'nomor_surat' => 'AM-0002',
            'keterangan' => 'Pindah mengikuti keluarga',
        ]);

        AttestasiMasuk::create([
            'jemaat_id' => 3,
            'dari_gereja' => 'GKJ Semarang',
            'tahun' => 2025,
            'tanggal_masuk' => '2025-12-15',
            'nomor_surat' => null,
            'keterangan' => 'Transfer jemaat sementara',
        ]);
    }
}
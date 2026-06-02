<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttestasiKeluar;

class AttestasiKeluarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AttestasiKeluar::create([
            'jemaat_id' => 1,
            'ke_gereja' => 'GKJ Jakarta Pusat',
            'tahun' => 2026,
            'tanggal_keluar' => '2026-06-01',
            'nomor_surat' => 'AK-0001',
            'keterangan' => 'Pindah tempat kerja ke Jakarta',
        ]);

        AttestasiKeluar::create([
            'jemaat_id' => 2,
            'ke_gereja' => 'GKJ Bandung Timur',
            'tahun' => 2026,
            'tanggal_keluar' => '2026-05-28',
            'nomor_surat' => 'AK-0002',
            'keterangan' => 'Ikut keluarga di Bandung',
        ]);

        AttestasiKeluar::create([
            'jemaat_id' => 3,
            'ke_gereja' => 'GKJ Solo Baru',
            'tahun' => 2025,
            'tanggal_keluar' => '2025-12-10',
            'nomor_surat' => null,
            'keterangan' => 'Pindah domisili sementara',
        ]);
    }
}
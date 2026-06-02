<?php
// app/Services/AttestasService.php

namespace App\Services;

use App\Models\AttestasiMasuk;
use App\Models\AttestasiKeluar;
use App\Models\Jemaat;
use Illuminate\Support\Facades\DB;

class AttestasiService
{
    public function createMasuk(array $data): AttestasiMasuk
    {
        return DB::transaction(function () use ($data) {
            $anggota = $data['anggota'] ?? [];
            unset($data['anggota']);

            $attestasi = AttestasiMasuk::create($data);

            // Simpan anggota keluarga yang ikut pindah masuk
            foreach ($anggota as $item) {
                $attestasi->anggotaKeluarga()->create($item);

                // Update status jemaat anggota
                Jemaat::find($item['jemaat_id'])?->update(['status_jemaat' => 'aktif']);
            }

            // Update status jemaat utama
            Jemaat::find($data['jemaat_id'])?->update(['status_jemaat' => 'aktif']);

            return $attestasi->load(['jemaat', 'anggotaKeluarga.jemaat']);
        });
    }

    public function createKeluar(array $data): AttestasiKeluar
    {
        return DB::transaction(function () use ($data) {
            $anggota = $data['anggota'] ?? [];
            unset($data['anggota']);

            $attestasi = AttestasiKeluar::create($data);

            foreach ($anggota as $item) {
                $attestasi->anggotaKeluarga()->create($item);

                Jemaat::find($item['jemaat_id'])?->update(['status_jemaat' => 'pindah']);
            }

            Jemaat::find($data['jemaat_id'])?->update(['status_jemaat' => 'pindah']);

            return $attestasi->load(['jemaat', 'anggotaKeluarga.jemaat']);
        });
    }
}
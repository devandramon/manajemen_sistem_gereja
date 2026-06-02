<?php

namespace App\Services;

use App\Models\Jemaat;
use App\Models\Keluarga;
use App\Models\AttestasiMasuk;
use App\Models\AttestasiKeluar;
use Illuminate\Http\Request;

class LaporanService
{
    public function dashboard(): array
    {
        return [
            'total_jemaat' => Jemaat::count(),
            'total_keluarga' => Keluarga::count(),
            'attestasi_masuk' => AttestasiMasuk::count(),
            'attestasi_keluar' => AttestasiKeluar::count(),
        ];
    }

    public function jemaat(Request $request): array
    {
        $data = Jemaat::query()
            ->with(['baptis', 'pengakuanPercaya'])
            ->when($request->status, fn($q) =>
                $q->where('status_jemaat', $request->status)
            )
            ->when($request->jenis_kelamin, fn($q) =>
                $q->where('jenis_kelamin', $request->jenis_kelamin)
            )
            ->get();

        return [
            'message' => 'Laporan jemaat',
            'data' => $data
        ];
    }

    public function attestasiMasuk(Request $request): array
    {
        $data = AttestasiMasuk::query()
            ->with(['jemaat', 'anggotaKeluarga'])
            ->when($request->tahun, fn($q) =>
                $q->where('tahun', $request->tahun)
            )
            ->when($request->bulan, fn($q) =>
                $q->whereMonth('tanggal_masuk', $request->bulan)
            )
            ->get();

        return [
            'message' => 'Laporan attestasi masuk',
            'data' => $data
        ];
    }

    public function attestasiKeluar(Request $request): array
    {
        $data = AttestasiKeluar::query()
            ->with(['jemaat', 'anggotaKeluarga'])
            ->when($request->tahun, fn($q) =>
                $q->where('tahun', $request->tahun)
            )
            ->when($request->bulan, fn($q) =>
                $q->whereMonth('tanggal_keluar', $request->bulan)
            )
            ->get();

        return [
            'message' => 'Laporan attestasi keluar',
            'data' => $data
        ];
    }

    public function keluarga(): array
    {
        $data = Keluarga::with('anggota')->get();

        return [
            'message' => 'Laporan keluarga',
            'data' => $data
        ];
    }
}
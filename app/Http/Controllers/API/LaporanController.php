<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\LaporanService;

class LaporanController extends Controller
{
    public function __construct(
        private readonly LaporanService $laporanService
    ) {}

    public function dashboard()
    {
        return response()->json(
            $this->laporanService->dashboard()
        );
    }

    public function jemaat(Request $request)
    {
        return response()->json(
            $this->laporanService->jemaat($request)
        );
    }

    public function attestasiMasuk(Request $request)
    {
        return response()->json(
            $this->laporanService->attestasiMasuk($request)
        );
    }

    public function attestasiKeluar(Request $request)
    {
        return response()->json(
            $this->laporanService->attestasiKeluar($request)
        );
    }

    public function keluarga()
    {
        return response()->json(
            $this->laporanService->keluarga()
        );
    }
}
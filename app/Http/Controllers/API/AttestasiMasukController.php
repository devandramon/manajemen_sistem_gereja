<?php
// app/Http/Controllers/API/AttestasiMasukController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attestasi\StoreAttestasiMasukRequest;
use App\Http\Resources\AttestasiMasukResource;
use App\Models\AttestasiMasuk;
use App\Services\AttestasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttestasiMasukController extends Controller
{
    public function __construct(
        private readonly AttestasiService $attestasiService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $data = AttestasiMasuk::with(['jemaat', 'anggotaKeluarga.jemaat'])
            ->when($request->tahun, fn($q) => $q->where('tahun', $request->tahun))
            ->latest('tanggal_masuk')
            ->paginate(15);

        return response()->json(AttestasiMasukResource::collection($data));
    }

    public function store(StoreAttestasiMasukRequest $request): JsonResponse
    {
        $attestasi = $this->attestasiService->createMasuk($request->validated());

        return response()->json([
            'message' => 'Attestasi masuk berhasil disimpan.',
            'data'    => new AttestasiMasukResource($attestasi),
        ], 201);
    }

    public function show(AttestasiMasuk $attestasiMasuk): JsonResponse
    {
        $attestasiMasuk->load(['jemaat', 'anggotaKeluarga.jemaat']);

        return response()->json(new AttestasiMasukResource($attestasiMasuk));
    }

    public function destroy(AttestasiMasuk $attestasiMasuk): JsonResponse
    {
        $attestasiMasuk->delete();

        return response()->json(['message' => 'Data berhasil dihapus.']);
    }
}
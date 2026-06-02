<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attestasi\StoreAttestasiKeluarRequest;
use App\Http\Resources\AttestasiKeluarResource;
use App\Models\AttestasiKeluar;
use App\Services\AttestasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttestasiKeluarController extends Controller
{
    public function __construct(
        private readonly AttestasiService $attestasiService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $data = AttestasiKeluar::with(['jemaat', 'anggotaKeluarga.jemaat'])
            ->when($request->tahun, fn($q) => $q->where('tahun', $request->tahun))
            ->latest('tanggal_keluar')
            ->paginate(15);

        return response()->json(AttestasiKeluarResource::collection($data));
    }

    public function store(StoreAttestasiKeluarRequest $request): JsonResponse
    {
        $attestasi = $this->attestasiService->createKeluar($request->validated());

        return response()->json([
            'message' => 'Attestasi keluar berhasil disimpan.',
            'data'    => new AttestasiKeluarResource($attestasi),
        ], 201);
    }

    public function show(AttestasiKeluar $attestasiKeluar): JsonResponse
    {
        $attestasiKeluar->load(['jemaat', 'anggotaKeluarga.jemaat']);

        return response()->json(new AttestasiKeluarResource($attestasiKeluar));
    }

    public function destroy(AttestasiKeluar $attestasiKeluar): JsonResponse
    {
        $attestasiKeluar->delete();

        return response()->json(['message' => 'Data berhasil dihapus.']);
    }
}
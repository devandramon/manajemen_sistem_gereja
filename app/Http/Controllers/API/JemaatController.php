<?php
// app/Http/Controllers/API/JemaatController.php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jemaat\StoreJemaatRequest;
use App\Http\Requests\Jemaat\UpdateJemaatRequest;
use App\Http\Resources\JemaatResource;
use App\Models\Jemaat;
use App\Services\JemaatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JemaatController extends Controller
{
    public function __construct(
        private readonly JemaatService $jemaatService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $jemaats = Jemaat::query()
            ->with(['baptis', 'pengakuanPercaya'])
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->status, fn($q) => $q->where('status_jemaat', $request->status))
            ->when($request->jenis_kelamin, fn($q) => $q->where('jenis_kelamin', $request->jenis_kelamin))
            ->latest('created_at')
            ->paginate($request->per_page ?? 15);

        return JemaatResource::collection($jemaats);
    }

    public function store(StoreJemaatRequest $request): JsonResponse
    {
        $jemaat = $this->jemaatService->create($request->validated());

        return response()->json([
            'message' => 'Data jemaat berhasil disimpan.',
            'data'    => new JemaatResource($jemaat),
        ], 201);
    }

    public function show(Jemaat $jemaat): JemaatResource
    {
        $jemaat->load([
            'baptis',
            'pengakuanPercaya',
            'keluarga.anggota',
            'attestasiMasuk.anggotaKeluarga.jemaat',
            'attestasiKeluar.anggotaKeluarga.jemaat',
        ]);

        return new JemaatResource($jemaat);
    }

    public function update(UpdateJemaatRequest $request, Jemaat $jemaat): JsonResponse
    {
        $jemaat = $this->jemaatService->update($jemaat, $request->validated());

        return response()->json([
            'message' => 'Data jemaat berhasil diperbarui.',
            'data'    => new JemaatResource($jemaat),
        ]);
    }

    public function destroy(Jemaat $jemaat): JsonResponse
    {
        $jemaat->delete();

        return response()->json([
            'message' => 'Data jemaat berhasil dihapus.',
        ]);
    }
}
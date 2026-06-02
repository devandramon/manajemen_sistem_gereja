<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\KeluargaResource;
use App\Models\Keluarga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KeluargaController extends Controller
{
    /**
     * GET /api/keluarga
     */
    public function index(): JsonResponse
    {
        $data = Keluarga::with(['anggotaKeluarga.jemaat'])
            ->latest()
            ->paginate(15);

        return response()->json(KeluargaResource::collection($data));
    }

    /**
     * POST /api/keluarga
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_keluarga' => 'required|string|max:150',
            'alamat'        => 'nullable|string',
            'kepala_keluarga'=> 'nullable|string|max:100',
        ]);

        $data = Keluarga::create($validated);

        return response()->json([
            'message' => 'Keluarga berhasil dibuat',
            'data'    => new KeluargaResource($data),
        ], 201);
    }

    /**
     * GET /api/keluarga/{keluarga}
     */
    public function show(Keluarga $keluarga): JsonResponse
    {
        $keluarga->load(['anggotaKeluarga.jemaat']);

        return response()->json(new KeluargaResource($keluarga));
    }

    /**
     * PUT /api/keluarga/{keluarga}
     */
    public function update(Request $request, Keluarga $keluarga): JsonResponse
    {
        $validated = $request->validate([
            'nama_keluarga' => 'sometimes|string|max:150',
            'alamat'        => 'nullable|string',
            'kepala_keluarga'=> 'nullable|string|max:100',
        ]);

        $keluarga->update($validated);

        return response()->json([
            'message' => 'Keluarga berhasil diupdate',
            'data'    => new KeluargaResource($keluarga),
        ]);
    }

    /**
     * DELETE /api/keluarga/{keluarga}
     */
    public function destroy(Keluarga $keluarga): JsonResponse
    {
        $keluarga->delete();

        return response()->json([
            'message' => 'Keluarga berhasil dihapus'
        ]);
    }
}
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnggotaKeluargaResource;
use App\Models\AnggotaKeluarga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnggotaKeluargaController extends Controller
{
    public function index(): JsonResponse
    {
        $data = AnggotaKeluarga::with(['keluarga', 'jemaat'])->latest()->paginate(15);

        return response()->json(AnggotaKeluargaResource::collection($data));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'keluarga_id'   => 'required|exists:keluargas,id',
            'jemaat_id'     => 'required|exists:jemaats,id',
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'status'        => 'required|string',
        ]);

        $data = AnggotaKeluarga::create($validated);

        return response()->json([
            'message' => 'Anggota keluarga berhasil dibuat',
            'data'    => new AnggotaKeluargaResource($data),
        ], 201);
    }

    public function show(AnggotaKeluarga $anggotaKeluarga): JsonResponse
    {
        $anggotaKeluarga->load(['keluarga', 'jemaat']);

        return response()->json(new AnggotaKeluargaResource($anggotaKeluarga));
    }

    public function update(Request $request, AnggotaKeluarga $anggotaKeluarga): JsonResponse
    {
        $validated = $request->validate([
            'keluarga_id'   => 'sometimes|exists:keluargas,id',
            'jemaat_id'     => 'sometimes|exists:jemaats,id',
            'nama'          => 'sometimes|string|max:100',
            'jenis_kelamin' => 'sometimes|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'status'        => 'sometimes|string',
        ]);

        $anggotaKeluarga->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data'    => new AnggotaKeluargaResource($anggotaKeluarga),
        ]);
    }

    public function destroy(AnggotaKeluarga $anggotaKeluarga): JsonResponse
    {
        $anggotaKeluarga->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\PengakuanPercayaResource;
use App\Models\PengakuanPercaya;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PengakuanPercayaController extends Controller
{
    public function index(): JsonResponse
    {
        $data = PengakuanPercaya::with('jemaat')
            ->latest()
            ->paginate(15);

        return response()->json(
            PengakuanPercayaResource::collection($data)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jemaat_id' => 'required|exists:jemaats,id',
            'tanggal'   => 'required|date',
            'tempat'    => 'nullable|string',
            'pendeta'   => 'nullable|string',
        ]);

        $data = PengakuanPercaya::create($validated);

        return response()->json([
            'message' => 'Data pengakuan percaya berhasil disimpan',
            'data'    => new PengakuanPercayaResource($data),
        ], 201);
    }

    public function show(
        PengakuanPercaya $pengakuanPercaya
    ): JsonResponse {
        $pengakuanPercaya->load('jemaat');

        return response()->json(
            new PengakuanPercayaResource($pengakuanPercaya)
        );
    }

    public function destroy(
        PengakuanPercaya $pengakuanPercaya
    ): JsonResponse {
        $pengakuanPercaya->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\JemaatResource;
use App\Models\Jemaat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JemaatController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Jemaat::latest()->paginate(15);

        return response()->json(JemaatResource::collection($data));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:100',
            'jenis_kelamin'=> 'required|in:L,P',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'      => 'nullable|string',
            'no_hp'       => 'nullable|string',
        ]);

        $data = Jemaat::create($validated);

        return response()->json([
            'message' => 'Jemaat berhasil dibuat',
            'data'    => new JemaatResource($data),
        ], 201);
    }

    public function show(Jemaat $jemaat): JsonResponse
    {
        return response()->json(new JemaatResource($jemaat));
    }

    public function update(Request $request, Jemaat $jemaat): JsonResponse
    {
        $validated = $request->validate([
            'nama'        => 'sometimes|string|max:100',
            'jenis_kelamin'=> 'sometimes|in:L,P',
            'tanggal_lahir'=> 'nullable|date',
            'alamat'      => 'nullable|string',
            'no_hp'       => 'nullable|string',
        ]);

        $jemaat->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data'    => new JemaatResource($jemaat),
        ]);
    }

    public function destroy(Jemaat $jemaat): JsonResponse
    {
        $jemaat->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
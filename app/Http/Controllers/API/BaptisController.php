<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\BaptisResource;
use App\Models\Baptis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BaptisController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Baptis::with('jemaat')->latest()->paginate(15);

        return response()->json(BaptisResource::collection($data));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jemaat_id'   => 'required|exists:jemaats,id',
            'tanggal'     => 'required|date',
            'tempat'      => 'nullable|string',
            'pendeta'     => 'nullable|string',
        ]);

        $data = Baptis::create($validated);

        return response()->json([
            'message' => 'Data baptis berhasil disimpan',
            'data'    => new BaptisResource($data),
        ], 201);
    }

    public function show(Baptis $baptis): JsonResponse
    {
        $baptis->load('jemaat');

        return response()->json(new BaptisResource($baptis));
    }

    public function destroy(Baptis $baptis): JsonResponse
    {
        $baptis->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
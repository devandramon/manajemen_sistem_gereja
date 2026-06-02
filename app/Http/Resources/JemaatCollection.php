<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class JemaatCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => JemaatResource::collection($this->collection),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'success' => true,
            'message' => 'Data jemaat berhasil diambil',
        ];
    }
}
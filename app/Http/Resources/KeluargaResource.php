<?php
// app/Http/Resources/KeluargaResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KeluargaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'no_kk'          => $this->no_kk,
            'nama_keluarga'  => $this->nama_keluarga,
            'alamat'         => $this->alamat,

            'created_at'     => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'     => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relasi
            'anggota_keluarga' => AnggotaKeluargaResource::collection(
                $this->whenLoaded('anggotaKeluarga')
            ),
        ];
    }
}
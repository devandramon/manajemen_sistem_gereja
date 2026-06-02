<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnggotaKeluargaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'nama'            => $this->nama,
            'jenis_kelamin'   => $this->jenis_kelamin,
            'tanggal_lahir'   => $this->tanggal_lahir,
            'status'          => $this->status, // kepala keluarga / anak / istri
            'umur'            => $this->umur, // kalau ada accessor di model

            // relasi
            'keluarga' => [
                'id'   => $this->keluarga->id ?? null,
                'nama' => $this->keluarga->nama ?? null,
            ],

            'jemaat' => [
                'id'   => $this->jemaat->id ?? null,
                'nama' => $this->jemaat->nama ?? null,
            ],

            'created_at' => $this->created_at,
        ];
    }
}
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PengakuanPercayaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'tanggal_pengakuan' => $this->tanggal_pengakuan,
            'tempat'            => $this->tempat,
            'pendeta'           => $this->pendeta,
            'status'            => $this->status,
            'keterangan'        => $this->keterangan,

            // relasi jemaat
            'jemaat' => [
                'id'   => $this->jemaat->id ?? null,
                'nama' => $this->jemaat->nama ?? null,
            ],

            'created_at' => $this->created_at,
        ];
    }
}
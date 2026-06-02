<?php
// app/Http/Resources/BaptisResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaptisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'jemaat_id'         => $this->jemaat_id,
            'nomor_baptis'      => $this->nomor_baptis,
            'tanggal_baptis'    => $this->tanggal_baptis?->format('Y-m-d'),
            'tempat_baptis'     => $this->tempat_baptis,
            'pelayan_baptis'    => $this->pelayan_baptis,
            'keterangan'        => $this->keterangan,

            'created_at'        => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'        => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relasi
            'jemaat' => new JemaatResource(
                $this->whenLoaded('jemaat')
            ),
        ];
    }
}
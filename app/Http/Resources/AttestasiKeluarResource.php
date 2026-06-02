<?php
// app/Http/Resources/AttestasKeluarResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttestasiKeluarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'jemaat_id'       => $this->jemaat_id,
            'tujuan_gereja'   => $this->tujuan_gereja,
            'tahun'           => $this->tahun,
            'tanggal_keluar'  => $this->tanggal_keluar?->format('Y-m-d'),
            'nomor_surat'     => $this->nomor_surat,
            'keterangan'      => $this->keterangan,
            'created_at'      => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'      => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relasi
            'jemaat' => new JemaatResource(
                $this->whenLoaded('jemaat')
            ),

            'anggota_keluarga' => AnggotaKeluargaResource::collection(
                $this->whenLoaded('anggotaKeluarga')
            ),
        ];
    }
}
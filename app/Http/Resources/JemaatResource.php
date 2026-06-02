<?php
// app/Http/Resources/JemaatResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JemaatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'no_induk_jemaat'  => $this->no_induk_jemaat,
            'nama_lengkap'     => $this->nama_lengkap,
            'jenis_kelamin'    => $this->jenis_kelamin,
            'jenis_kelamin_label' => $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'tempat_lahir'     => $this->tempat_lahir,
            'tanggal_lahir'    => $this->tanggal_lahir?->format('Y-m-d'),
            'umur'             => $this->tanggal_lahir?->age,
            'alamat'           => $this->alamat,
            'no_hp'            => $this->no_hp,
            'email'            => $this->email,
            'nama_ayah'        => $this->nama_ayah,
            'nama_ibu'         => $this->nama_ibu,
            'status_pernikahan'=> $this->status_pernikahan,
            'nama_pasangan'    => $this->nama_pasangan,
            'tanggal_menikah'  => $this->tanggal_menikah?->format('Y-m-d'),
            'status_jemaat'    => $this->status_jemaat,
            'tanggal_meninggal'=> $this->tanggal_meninggal?->format('Y-m-d'),
            'foto'             => $this->foto ? asset('storage/' . $this->foto) : null,
            'keterangan'       => $this->keterangan,
            'created_at'       => $this->created_at?->format('Y-m-d H:i:s'),

            // Relasi (di-load bila diperlukan)
            'baptis'           => new BaptisResource($this->whenLoaded('baptis')),
            'pengakuan_percaya'=> new PengakuanPercayaResource($this->whenLoaded('pengakuanPercaya')),
            'keluarga'         => KeluargaResource::collection($this->whenLoaded('keluarga')),
            'attestasi_masuk'  => AttestasiMasukResource::collection($this->whenLoaded('attestasiMasuk')),
            'attestasi_keluar' => AttestasiKeluarResource::collection($this->whenLoaded('attestasiKeluar')),
        ];
    }
}
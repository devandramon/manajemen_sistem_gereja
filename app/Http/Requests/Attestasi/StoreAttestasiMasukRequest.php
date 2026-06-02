<?php
// app/Http/Requests/Attestasi/StoreAttestasiMasukRequest.php

namespace App\Http\Requests\Attestasi;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttestasiMasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jemaat_id'       => ['required', 'exists:jemaats,id'],
            'dari_gereja'     => ['required', 'string', 'max:150'],
            'tahun'           => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'tanggal_masuk'   => ['required', 'date'],
            'nomor_surat'     => ['nullable', 'string', 'max:50', 'unique:attestasi_masuk'],
            'keterangan'      => ['nullable', 'string'],

            // Validasi anggota keluarga yang ikut
            'anggota'                  => ['nullable', 'array'],
            'anggota.*.jemaat_id'      => ['required', 'exists:jemaats,id'],
            'anggota.*.hubungan'       => ['required', 'string', 'max:50'],
        ];
    }
}
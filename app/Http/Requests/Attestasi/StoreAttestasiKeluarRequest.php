<?php
// app/Http/Requests/Attestasi/StoreAttestasiKeluarRequest.php

namespace App\Http\Requests\Attestasi;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttestasiKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jemaat_id'        => ['required', 'exists:jemaats,id'],
            'tujuan_gereja'    => ['required', 'string', 'max:150'],
            'tahun'            => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'tanggal_keluar'   => ['required', 'date'],
            'nomor_surat'      => ['nullable', 'string', 'max:50', 'unique:attestasi_keluar'],
            'keterangan'       => ['nullable', 'string'],

            // Validasi anggota keluarga yang ikut keluar
            'anggota'                  => ['nullable', 'array'],
            'anggota.*.jemaat_id'      => ['required', 'exists:jemaats,id'],
            'anggota.*.hubungan'       => ['required', 'string', 'max:50'],
        ];
    }
}
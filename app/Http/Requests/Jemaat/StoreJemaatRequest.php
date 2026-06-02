<?php
// app/Http/Requests/Jemaat/StoreJemaatRequest.php

namespace App\Http\Requests\Jemaat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_induk_jemaat'  => ['required', 'string', 'max:20', 'unique:jemaats'],
            'nama_lengkap'     => ['required', 'string', 'max:150'],
            'jenis_kelamin'    => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir'     => ['nullable', 'string', 'max:100'],
            'tanggal_lahir'    => ['nullable', 'date', 'before:today'],
            'alamat'           => ['nullable', 'string'],
            'no_hp'            => ['nullable', 'string', 'max:20'],
            'email'            => ['nullable', 'email', 'max:100'],
            'nama_ayah'        => ['nullable', 'string', 'max:150'],
            'nama_ibu'         => ['nullable', 'string', 'max:150'],
            'status_pernikahan'=> ['required', Rule::in([
                'belum_menikah', 'menikah', 'cerai', 'janda', 'duda'
            ])],
            'nama_pasangan'    => ['nullable', 'string', 'max:150', 'required_if:status_pernikahan,menikah'],
            'tanggal_menikah'  => ['nullable', 'date', 'required_if:status_pernikahan,menikah'],
            'status_jemaat'    => ['required', Rule::in(['aktif', 'pindah', 'meninggal', 'keluar'])],
            'tanggal_meninggal'=> ['nullable', 'date', 'required_if:status_jemaat,meninggal'],
            'foto'             => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'keterangan'       => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_induk_jemaat.unique'        => 'Nomor induk jemaat sudah terdaftar.',
            'nama_pasangan.required_if'     => 'Nama pasangan wajib diisi jika status menikah.',
            'tanggal_menikah.required_if'   => 'Tanggal menikah wajib diisi jika status menikah.',
            'tanggal_meninggal.required_if' => 'Tanggal meninggal wajib diisi.',
        ];
    }
}
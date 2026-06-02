<?php
// app/Services/JemaatService.php

namespace App\Services;

use App\Models\Jemaat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JemaatService
{
    public function create(array $data): Jemaat
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
                $data['foto'] = $data['foto']->store('jemaat/foto', 'public');
            }

            return Jemaat::create($data);
        });
    }

    public function update(Jemaat $jemaat, array $data): Jemaat
    {
        return DB::transaction(function () use ($jemaat, $data) {
            if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
                // Hapus foto lama
                if ($jemaat->foto) {
                    Storage::disk('public')->delete($jemaat->foto);
                }
                $data['foto'] = $data['foto']->store('jemaat/foto', 'public');
            }

            $jemaat->update($data);
            return $jemaat->fresh();
        });
    }
}
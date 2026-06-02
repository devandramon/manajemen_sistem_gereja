<?php

namespace App\Services;

use App\Models\Keluarga;
use Illuminate\Support\Facades\DB;

class KeluargaService
{
    public function create(array $data): Keluarga
    {
        return DB::transaction(function () use ($data) {
            return Keluarga::create($data);
        });
    }

    public function update(Keluarga $keluarga, array $data): Keluarga
    {
        return DB::transaction(function () use ($keluarga, $data) {
            $keluarga->update($data);

            return $keluarga->fresh();
        });
    }

    public function delete(Keluarga $keluarga): bool
    {
        return $keluarga->delete();
    }
}
<?php
// app/Models/Keluarga.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keluarga extends Model
{
    use HasFactory;

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'no_kk',
        'nama_keluarga',
        'alamat',
    ];

    public function anggota(): BelongsToMany
    {
        return $this->belongsToMany(Jemaat::class, 'anggota_keluarga')
                    ->withPivot('hubungan')
                    ->withTimestamps();
    }

    public function anggotaKeluarga(): HasMany
    {
        return $this->hasMany(AnggotaKeluarga::class);
    }

    // Kepala keluarga
    public function kepalaKeluarga()
    {
        return $this->anggota()
                    ->wherePivot('hubungan', 'kepala_keluarga')
                    ->first();
    }
}
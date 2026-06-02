<?php
// app/Models/AnggotaKeluarga.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnggotaKeluarga extends Model
{
    protected $table = 'anggota_keluarga';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'keluarga_id',
        'jemaat_id',
        'hubungan',
    ];

    const HUBUNGAN = [
        'kepala_keluarga',
        'istri',
        'anak',
        'orang_tua',
        'saudara',
        'lainnya',
    ];

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }
}
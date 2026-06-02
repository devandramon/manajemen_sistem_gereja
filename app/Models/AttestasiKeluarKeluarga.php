<?php
// app/Models/AttestasiKeluarKeluarga.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttestasiKeluarKeluarga extends Model
{
    protected $table = 'attestasi_keluar_keluarga';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'attestasi_keluar_id',
        'jemaat_id',
        'hubungan',
    ];

    public function attestasiKeluar(): BelongsTo
    {
        return $this->belongsTo(AttestasiKeluar::class, 'attestasi_keluar_id');
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }
}
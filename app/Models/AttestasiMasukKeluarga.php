<?php
// app/Models/AttestaMasukKeluarga.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttestasiMasukKeluarga extends Model
{
    protected $table = 'attestasi_masuk_keluarga';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'attestasi_masuk_id',
        'jemaat_id',
        'hubungan',
    ];

    public function attestasiMasuk(): BelongsTo
    {
        return $this->belongsTo(AttestasiMasuk::class, 'attestasi_masuk_id');
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }
}
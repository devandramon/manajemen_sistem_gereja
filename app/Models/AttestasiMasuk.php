<?php
// app/Models/AttestasiMasuk.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttestasiMasuk extends Model
{
    use HasFactory;

    protected $table = 'attestasi_masuk';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'jemaat_id',
        'dari_gereja',
        'tahun',
        'tanggal_masuk',
        'nomor_surat',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tahun'         => 'integer',
            'created_at'    => 'datetime',
        ];
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }

    // Anggota keluarga yang ikut masuk bersama
    public function anggotaKeluarga(): HasMany
    {
        return $this->hasMany(AttestasiMasukKeluarga::class, 'attestasi_masuk_id');
    }

    public function jemaatAnggota(): HasMany
    {
        return $this->hasMany(AttestasiMasukKeluarga::class, 'attestasi_masuk_id');
    }
}
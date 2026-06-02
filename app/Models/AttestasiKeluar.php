<?php
// app/Models/AttestasiKeluar.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttestasiKeluar extends Model
{
    use HasFactory;

    protected $table = 'attestasi_keluar';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'jemaat_id',
        'ke_gereja',
        'tahun',
        'tanggal_keluar',
        'nomor_surat',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_keluar' => 'date',
            'tahun'          => 'integer',
            'created_at'     => 'datetime',
        ];
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }

    public function anggotaKeluarga(): HasMany
    {
        return $this->hasMany(AttestasiKeluarKeluarga::class, 'attestasi_keluar_id');
    }
}
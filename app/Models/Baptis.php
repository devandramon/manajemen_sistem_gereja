<?php
// app/Models/Baptis.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Baptis extends Model
{
    use HasFactory;

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'jemaat_id',
        'tanggal_baptis',
        'gereja_baptis',
        'pendeta_baptis',
        'nomor_sertifikat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_baptis' => 'date',
            'created_at'     => 'datetime',
        ];
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }
}
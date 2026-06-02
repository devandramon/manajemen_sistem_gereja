<?php
// app/Models/PengakuanPercaya.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengakuanPercaya extends Model
{
    use HasFactory;

    protected $table = 'pengakuan_percaya';

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'jemaat_id',
        'tanggal_pengakuan',
        'gereja_pengakuan',
        'pendeta',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengakuan' => 'date',
            'created_at'        => 'datetime',
        ];
    }

    public function jemaat(): BelongsTo
    {
        return $this->belongsTo(Jemaat::class);
    }
}
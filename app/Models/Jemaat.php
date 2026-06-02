<?php
// app/Models/Jemaat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jemaat extends Model
{
    use HasFactory;

    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'no_induk_jemaat',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'email',
        'nama_ayah',
        'nama_ibu',
        'status_pernikahan',
        'nama_pasangan',
        'tanggal_menikah',
        'status_jemaat',
        'tanggal_meninggal',
        'foto',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'    => 'date',
            'tanggal_menikah'  => 'date',
            'tanggal_meninggal'=> 'date',
            'created_at'       => 'datetime',
        ];
    }

    // Enum constants
    const JENIS_KELAMIN = ['L' => 'Laki-laki', 'P' => 'Perempuan'];

    const STATUS_PERNIKAHAN = [
        'belum_menikah', 'menikah', 'cerai', 'janda', 'duda'
    ];

    const STATUS_JEMAAT = [
        'aktif', 'pindah', 'meninggal', 'keluar'
    ];

    // ─── Relationships ───────────────────────────────────────

    public function baptis(): HasOne
    {
        return $this->hasOne(Baptis::class);
    }

    public function pengakuanPercaya(): HasOne
    {
        return $this->hasOne(PengakuanPercaya::class);
    }

    public function keluarga(): BelongsToMany
    {
        return $this->belongsToMany(Keluarga::class, 'anggota_keluarga')
                    ->withPivot('hubungan')
                    ->withTimestamps();
    }

    public function anggotaKeluarga(): HasMany
    {
        return $this->hasMany(AnggotaKeluarga::class);
    }

    public function attestasiMasuk(): HasMany
    {
        return $this->hasMany(AttestasiMasuk::class);
    }

    public function attestasiKeluar(): HasMany
    {
        return $this->hasMany(AttestasiKeluar::class);
    }

    // Jemaat yang ikut pindah masuk bersama jemaat lain
    public function attestasiMasukSebagaiKeluarga(): HasMany
    {
        return $this->hasMany(AttestasiMasukKeluarga::class);
    }

    public function attestasiKeluarSebagaiKeluarga(): HasMany
    {
        return $this->hasMany(AttestasiKeluarKeluarga::class);
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('status_jemaat', 'aktif');
    }

    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama_lengkap', 'like', "%{$keyword}%")
              ->orWhere('no_induk_jemaat', 'like', "%{$keyword}%")
              ->orWhere('no_hp', 'like', "%{$keyword}%");
        });
    }
}
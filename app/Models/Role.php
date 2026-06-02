<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['nama_role'];

    // Enumerasi role yang tersedia
    const ADMIN     = 'admin';
    const PENDETA   = 'pendeta';
    const MAJELIS   = 'majelis';
    const SEKRETARIS = 'sekretaris';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}

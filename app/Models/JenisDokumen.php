<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisDokumen extends Model
{
    protected $table = 'jenis_dokumen';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['wajib' => 'boolean', 'aktif' => 'boolean'];
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }
}

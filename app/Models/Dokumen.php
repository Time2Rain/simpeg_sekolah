<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_dokumen' => 'date',
            'berlaku_sampai' => 'date',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function jenisDokumen(): BelongsTo
    {
        return $this->belongsTo(JenisDokumen::class);
    }

    public function pemverifikasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}

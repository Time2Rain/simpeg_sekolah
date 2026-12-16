<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mutasi extends Model
{
    protected $table = 'mutasi';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_mutasi' => 'date',
            'tanggal_sk' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope untuk mutasi yang sudah disetujui
     */
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    /**
     * Scope untuk mutasi keluar
     */
    public function scopeKeluar($query)
    {
        return $query->where('jenis_mutasi', 'keluar');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pensiun extends Model
{
    protected $table = 'pensiun';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_pensiun' => 'date',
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
     * Scope untuk pensiun yang sudah disetujui
     */
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    /**
     * Hitung perkiraan tanggal pensiun BUP dari tanggal lahir
     * Default BUP: 58 tahun
     */
    public static function hitungTanggalPensiunBUP(\DateTime $tanggalLahir, int $bupTahun = 58): \DateTime
    {
        return (clone $tanggalLahir)->modify("+{$bupTahun} years");
    }
}

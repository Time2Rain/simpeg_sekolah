<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $table = 'galeri';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'memuat_siswa' => 'boolean',
            'diterbitkan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Validasi: jika memuat siswa, visibilitas harus hanya_guru
        static::saving(function (self $galeri) {
            if ($galeri->memuat_siswa && $galeri->visibilitas === 'publik') {
                $galeri->visibilitas = 'hanya_guru';
            }
        });
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pemverifikasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    /**
     * Scope untuk galeri yang terbit
     */
    public function scopeTerbit($query)
    {
        return $query->where('status_publikasi', 'terbit')
                    ->whereNotNull('diterbitkan_pada');
    }

    /**
     * Scope untuk galeri publik (tampil di portal tanpa login)
     * HARUS tanpa foto siswa
     */
    public function scopePublik($query)
    {
        return $query->terbit()
                    ->where('visibilitas', 'publik')
                    ->where('memuat_siswa', false);
    }

    /**
     * Scope untuk galeri yang bisa dilihat guru (semua visibilitas, termasuk foto siswa)
     */
    public function scopeUntukGuru($query)
    {
        return $query->terbit();
    }

    /**
     * Scope menunggu verifikasi
     */
    public function scopeMenungguVerifikasi($query)
    {
        return $query->where('status_publikasi', 'menunggu_verifikasi');
    }

    /**
     * Check apakah galeri ini sudah terbit
     */
    public function isTerbit(): bool
    {
        return $this->status_publikasi === 'terbit' && $this->diterbitkan_pada !== null;
    }

    /**
     * Check apakah galeri ini boleh tampil di portal publik
     */
    public function isBolehPublik(): bool
    {
        return $this->isTerbit() 
            && $this->visibilitas === 'publik' 
            && !$this->memuat_siswa;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;

class Berita extends Model
{
    protected $table = 'berita';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'diterbitkan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Auto-generate slug dari judul
        static::creating(function (self $berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);

                // Pastikan slug unik
                $originalSlug = $berita->slug;
                $count = 1;
                while (static::where('slug', $berita->slug)->exists()) {
                    $berita->slug = $originalSlug . '-' . $count;
                    $count++;
                }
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
     * Scope untuk berita yang terbit
     */
   // public function scopeTerbit($query)
 //   {
 //       return $query->where('status_publikasi', 'terbit')
//                    ->whereNotNull('diterbitkan_pada');
//    }

    /**
     * Scope untuk berita publik (tampil di portal tanpa login)
     */
//    public function scopePublik($query)
  //  {
    //    return $query->terbit()->where('visibilitas', 'publik');
    //}
//coba


    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status_publikasi', 'terbit');
    }

    public function scopePublik(Builder $query): Builder
    {
        return $query->where('visibilitas', 'publik');
    }
    /**
     * Scope untuk berita yang bisa dilihat guru (semua visibilitas)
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
     * Check apakah berita ini sudah terbit
     */
    public function isTerbit(): bool
    {
        return $this->status_publikasi === 'terbit' && $this->diterbitkan_pada !== null;
    }
}

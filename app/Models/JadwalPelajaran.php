<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'jam_mulai' => 'datetime:H:i',
            'jam_selesai' => 'datetime:H:i',
            'jam_ke' => 'integer',
            'diterbitkan_pada' => 'datetime',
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

    /**
     * Scope untuk jadwal yang terbit
     */
    public function scopeTerbit($query)
    {
        return $query->where('status_publikasi', 'terbit');
    }

    /**
     * Scope untuk tahun ajaran dan semester tertentu
     */
    public function scopeTahunAjaranSemester($query, string $tahunAjaran, string $semester)
    {
        return $query->where('tahun_ajaran', $tahunAjaran)
                    ->where('semester', $semester);
    }

    /**
     * Scope untuk kelas tertentu
     */
    public function scopeKelas($query, string $kelas)
    {
        return $query->where('kelas', $kelas);
    }

    /**
     * Accessor untuk nama guru pengampu dengan gelar
     */
    public function getNamaGuruAttribute(): ?string
    {
        return $this->pegawai?->nama_bergelar;
    }
}

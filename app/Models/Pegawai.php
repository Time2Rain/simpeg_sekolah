<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
    use SoftDeletes;

    protected $table = 'pegawai';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function riwayatPendidikan(): HasMany
    {
        return $this->hasMany(RiwayatPendidikan::class, 'pegawai_id', 'user_id');
    }

    public function riwayatPendidikanTerakhir(): HasOne
    {
        return $this->hasOne(RiwayatPendidikan::class, 'pegawai_id', 'user_id')
            ->orderByDesc('tahun_lulus')->latest();
    }

    public function statusKepegawaian(): HasMany
    {
        return $this->hasMany(StatusKepegawaian::class, 'pegawai_id', 'user_id');
    }

    public function statusSaatIni(): HasOne
    {
        return $this->hasOne(StatusKepegawaian::class, 'pegawai_id', 'user_id')
            ->where('is_current', true);
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'pegawai_id', 'user_id');
    }

    public function mutasi(): HasMany
    {
        return $this->hasMany(Mutasi::class, 'pegawai_id', 'user_id');
    }

    public function pensiun(): HasOne
    {
        return $this->hasOne(Pensiun::class, 'pegawai_id', 'user_id');
    }

    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'pegawai_id', 'user_id');
    }

    public function getNamaBergelarAttribute(): string
    {
        return trim(
            ($this->gelar_depan ? $this->gelar_depan.' ' : '')
            .$this->nama_lengkap
            .($this->gelar_belakang ? ', '.$this->gelar_belakang : '')
        );
    }

    /**
     * Scope untuk pegawai aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status_aktif', 'aktif');
    }

    /**
     * Scope untuk pegawai berdasarkan status kepegawaian terkini
     */
    public function scopeByJenisStatus($query, string $jenisStatus)
    {
        return $query->whereHas('statusSaatIni', function ($q) use ($jenisStatus) {
            $q->where('jenis_status', $jenisStatus);
        });
    }

    /**
     * Check apakah pegawai aktif
     */
    public function isAktif(): bool
    {
        return $this->status_aktif === 'aktif';
    }

    /**
     * Hitung usia pegawai dalam tahun
     */
    public function getUsiaAttribute(): int
    {
        return $this->tanggal_lahir->age;
    }

    /**
     * Perkiraan tanggal pensiun BUP
     */
    public function getTanggalPensiunBupAttribute(): ?\Carbon\Carbon
    {
        if (!$this->tanggal_lahir) {
            return null;
        }

        // Default BUP 58 tahun, bisa dikonfigurasi
        $bupTahun = config('simpeg.bup_tahun', 58);
        return $this->tanggal_lahir->copy()->addYears($bupTahun);
    }
}

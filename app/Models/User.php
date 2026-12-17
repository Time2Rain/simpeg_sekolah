<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Boot method untuk handle cascade delete
     */
    protected static function boot()
    {
        parent::boot();

        // Ketika user akan dihapus, hapus juga data terkait
        static::deleting(function ($user) {
            // Jika user punya pegawai, hapus semua data terkait pegawai
            if ($user->pegawai) {
                $pegawai = $user->pegawai;
                
                // Hapus status kepegawaian
                $pegawai->statusKepegawaian()->delete();
                
                // Hapus riwayat pendidikan
                $pegawai->riwayatPendidikan()->delete();
                
                // Hapus dokumen
                $pegawai->dokumen()->delete();
                
                // Hapus mutasi
                $pegawai->mutasi()->delete();
                
                // Hapus pensiun
                $pegawai->pensiun()->delete();
                
                // Hapus jadwal pelajaran
                $pegawai->jadwalPelajaran()->delete();
                
                // Akhirnya hapus pegawai
                $pegawai->delete();
            }
        });
    }

    /**
     * Determine if the user can access the given Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Cek apakah user aktif
        if (!$this->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->hasAnyRole(['super_admin', 'admin_kepegawaian', 'kepala_sekolah', 'guru']),
            default => false,
        };
    }

    /**
     * Relasi ke pegawai
     */
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
    }
}

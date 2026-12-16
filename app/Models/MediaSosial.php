<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaSosial extends Model
{
    protected $table = 'media_sosial';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /**
     * Scope untuk media sosial yang aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }

    /**
     * Get icon name berdasarkan platform untuk Heroicons atau icon lainnya
     */
    public function getIconAttribute(): string
    {
        return match ($this->platform) {
            'instagram' => 'heroicon-o-camera',
            'facebook' => 'heroicon-o-square-2-stack',
            'youtube' => 'heroicon-o-video-camera',
            'tiktok' => 'heroicon-o-musical-note',
            'x' => 'heroicon-o-x-mark',
            'whatsapp' => 'heroicon-o-chat-bubble-left-right',
            default => 'heroicon-o-link',
        };
    }

    /**
     * Get warna badge berdasarkan platform
     */
    public function getWarnaAttribute(): string
    {
        return match ($this->platform) {
            'instagram' => 'danger',
            'facebook' => 'info',
            'youtube' => 'danger',
            'tiktok' => 'gray',
            'x' => 'gray',
            'whatsapp' => 'success',
            default => 'primary',
        };
    }
}

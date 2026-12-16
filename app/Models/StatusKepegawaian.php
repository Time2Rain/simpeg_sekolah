<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusKepegawaian extends Model
{
    protected $table = 'status_kepegawaian';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tmt' => 'date',
            'tmt_berakhir' => 'date',
            'is_current' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Hanya satu status terkini per pegawai
        static::saved(function (self $status) {
            if ($status->is_current) {
                static::where('pegawai_id', $status->pegawai_id)
                    ->where('id', '!=', $status->id)
                    ->update(['is_current' => false]);
            }
        });
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}

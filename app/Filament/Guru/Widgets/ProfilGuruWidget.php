<?php

namespace App\Filament\Guru\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class ProfilGuruWidget extends Widget
{
    protected string $view = 'filament.guru.widgets.profil-guru-widget';
    
    protected int | string | array $columnSpan = 'full';

    public function getData(): array
    {
        $user = Auth::user();
        $guru = $user->guru;

        if (!$guru) {
            return [
                'nama' => $user->name,
                'email' => $user->email,
                'has_guru' => false,
            ];
        }

        return [
            'nama' => $guru->nama_lengkap,
            'nip' => $guru->nip,
            'email' => $user->email,
            'jenis_kelamin' => $guru->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'tempat_lahir' => $guru->tempat_lahir,
            'tanggal_lahir' => $guru->tanggal_lahir?->format('d F Y'),
            'no_telepon' => $guru->no_telepon,
            'status_kepegawaian' => $guru->statusKepegawaian?->nama ?? '-',
            'jabatan' => $guru->jabatan?->nama ?? '-',
            'golongan' => $guru->golongan?->nama ?? '-',
            'tmt_pengangkatan' => $guru->tmt_pengangkatan?->format('d F Y'),
            'foto' => $guru->foto,
            'has_guru' => true,
        ];
    }
}

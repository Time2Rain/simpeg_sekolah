<?php

namespace App\Filament\Admin\Resources\Pegawais\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class PegawaiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Tabs')
                    ->tabs([
                        // TAB 1: DATA PRIBADI
                        Tab::make('Data Pribadi')
                            ->icon('heroicon-o-user')
                            ->schema([
                                Flex::make([
                                    Section::make('Identitas')
                                        ->schema([
                                            TextEntry::make('nik')
                                                ->label('NIK')
                                                ->copyable()
                                                ->icon('heroicon-o-identification'),

                                            TextEntry::make('nuptk')
                                                ->label('NUPTK')
                                                ->copyable()
                                                ->placeholder('Tidak ada')
                                                ->icon('heroicon-o-identification'),

                                            TextEntry::make('nip')
                                                ->label('NIP')
                                                ->copyable()
                                                ->placeholder('Tidak ada')
                                                ->icon('heroicon-o-identification'),

                                            TextEntry::make('nama_bergelar')
                                                ->label('Nama Lengkap dengan Gelar')
                                                ->weight('bold')
                                                ->size('lg')
                                                ->icon('heroicon-o-user'),
                                        ])
                                        ->columns(1)
                                        ->grow(),

                                    ImageEntry::make('foto')
                                        ->label('Foto')
                                        ->defaultImageUrl(url('/images/default-avatar.png'))
                                        ->circular()
                                        ->grow(false),
                                ])->from('md'),

                                Section::make('Data Pribadi')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('tempat_lahir')
                                            ->label('Tempat Lahir')
                                            ->icon('heroicon-o-map-pin'),

                                        TextEntry::make('tanggal_lahir')
                                            ->label('Tanggal Lahir')
                                            ->date('d F Y')
                                            ->icon('heroicon-o-cake'),

                                        TextEntry::make('usia')
                                            ->label('Usia')
                                            ->suffix(' tahun')
                                            ->icon('heroicon-o-clock'),

                                        TextEntry::make('jenis_kelamin')
                                            ->label('Jenis Kelamin')
                                            ->formatStateUsing(fn (?string $state): string => $state === 'L' ? 'Laki-laki' : 'Perempuan')
                                            ->badge()
                                            ->color(fn (?string $state): string => $state === 'L' ? 'info' : 'danger'),

                                        TextEntry::make('agama')
                                            ->label('Agama')
                                            ->icon('heroicon-o-book-open'),

                                        TextEntry::make('status_aktif')
                                            ->label('Status Aktif')
                                            ->badge()
                                            ->color(fn (?string $state): string => match ($state) {
                                                'aktif' => 'success',
                                                'mutasi_keluar' => 'warning',
                                                'pensiun' => 'danger',
                                                default => 'gray',
                                            })
                                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                                'aktif' => 'Aktif',
                                                'mutasi_keluar' => 'Mutasi Keluar',
                                                'pensiun' => 'Pensiun',
                                                default => (string) $state,
                                            }),
                                    ]),

                                Section::make('Alamat dan Kontak')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('alamat')
                                            ->label('Alamat Lengkap')
                                            ->columnSpanFull()
                                            ->icon('heroicon-o-home'),

                                        TextEntry::make('no_hp')
                                            ->label('No. HP')
                                            ->copyable()
                                            ->icon('heroicon-o-phone'),

                                        TextEntry::make('email')
                                            ->label('Email')
                                            ->copyable()
                                            ->icon('heroicon-o-envelope'),
                                    ]),

                                Section::make('Informasi Tambahan')
                                    ->columns(2)
                                    ->schema([
                                        TextEntry::make('tanggal_pensiun_bup')
                                            ->label('Perkiraan Pensiun (BUP)')
                                            ->date('d F Y')
                                            ->icon('heroicon-o-calendar')
                                            ->placeholder('Belum dihitung'),

                                        TextEntry::make('created_at')
                                            ->label('Didaftarkan')
                                            ->dateTime('d F Y, H:i')
                                            ->icon('heroicon-o-clock'),

                                        TextEntry::make('updated_at')
                                            ->label('Terakhir Diperbarui')
                                            ->dateTime('d F Y, H:i')
                                            ->icon('heroicon-o-pencil'),
                                    ]),
                            ]),

                        // TAB 2: RIWAYAT PENDIDIKAN
                        Tab::make('Riwayat Pendidikan')
                            ->icon('heroicon-o-academic-cap')
                            ->badge(fn ($record) => $record->riwayatPendidikan->count())
                            ->schema([
                                Section::make('Riwayat Pendidikan')
                                    ->description('Riwayat pendidikan dari jenjang terendah ke tertinggi')
                                    ->schema([
                                        RepeatableEntry::make('riwayatPendidikan')
                                            ->label('')
                                            ->schema([
                                                TextEntry::make('jenjang')
                                                    ->label('Jenjang')
                                                    ->badge()
                                                    ->color('primary'),

                                                TextEntry::make('institusi')
                                                    ->label('Institusi')
                                                    ->weight('bold'),

                                                TextEntry::make('jurusan')
                                                    ->label('Jurusan/Program Studi')
                                                    ->placeholder('Tidak ada'),

                                                TextEntry::make('tahun_masuk')
                                                    ->label('Tahun Masuk')
                                                    ->placeholder('-'),

                                                TextEntry::make('tahun_lulus')
                                                    ->label('Tahun Lulus')
                                                    ->placeholder('-'),

                                                TextEntry::make('nomor_ijazah')
                                                    ->label('Nomor Ijazah')
                                                    ->copyable()
                                                    ->placeholder('Tidak ada'),
                                            ])
                                            ->columns(3)
                                            ->contained(false),
                                    ])
                                    ->collapsible(),
                            ]),

                        // TAB 3: STATUS KEPEGAWAIAN
                        Tab::make('Status Kepegawaian')
                            ->icon('heroicon-o-briefcase')
                            ->badge(fn ($record) => $record->statusKepegawaian->count())
                            ->schema([
                                Section::make('Status Kepegawaian Saat Ini')
                                    ->description('Status kepegawaian yang sedang aktif')
                                    ->schema([
                                        TextEntry::make('statusSaatIni.jenis_status')
                                            ->label('Jenis Status')
                                            ->badge()
                                            ->color(fn (?string $state): string => match ($state) {
                                                'PNS' => 'success',
                                                'PPPK' => 'info',
                                                'PTT' => 'warning',
                                                'GTT' => 'warning',
                                                default => 'gray',
                                            })
                                            ->placeholder('Belum ada status'),

                                        TextEntry::make('statusSaatIni.jabatan')
                                            ->label('Jabatan')
                                            ->weight('bold')
                                            ->placeholder('Belum ada jabatan'),

                                        TextEntry::make('statusSaatIni.pangkat_golongan')
                                            ->label('Pangkat/Golongan')
                                            ->placeholder('Tidak ada'),

                                        TextEntry::make('statusSaatIni.nomor_sk')
                                            ->label('Nomor SK')
                                            ->copyable()
                                            ->placeholder('Tidak ada'),

                                        TextEntry::make('statusSaatIni.tmt')
                                            ->label('TMT')
                                            ->date('d F Y')
                                            ->placeholder('Tidak ada'),

                                        TextEntry::make('statusSaatIni.tmt_berakhir')
                                            ->label('TMT Berakhir')
                                            ->date('d F Y')
                                            ->placeholder('Tidak berbatas'),

                                        TextEntry::make('statusSaatIni.keterangan')
                                            ->label('Keterangan')
                                            ->columnSpanFull()
                                            ->placeholder('Tidak ada keterangan'),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

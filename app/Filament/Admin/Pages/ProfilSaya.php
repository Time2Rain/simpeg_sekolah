<?php

namespace App\Filament\Admin\Pages;

use App\Models\Pegawai;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;

class ProfilSaya extends Page implements HasInfolists
{
    use InteractsWithInfolists;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-user-circle';

    protected string $view = 'filament.guru.pages.profil-saya';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Saya';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Profil Saya';

    protected static ?string $title = 'Profil Saya';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('guru');
    }

    public ?Pegawai $pegawai = null;

    public function mount(): void
    {
        $this->pegawai = Pegawai::where('user_id', auth()->id())
            ->with(['statusSaatIni', 'riwayatPendidikan'])
            ->first();

        if (!$this->pegawai) {
            abort(403, 'Data pegawai tidak ditemukan');
        }
    }

    public function profilInfolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->pegawai)
            ->schema([
                Section::make('Data Pribadi')
                    ->schema([
                        TextEntry::make('nama_bergelar')
                            ->label('Nama Lengkap')
                            ->weight('bold'),

                        TextEntry::make('nik')
                            ->label('NIK')
                            ->copyable(),

                        TextEntry::make('nip')
                            ->label('NIP')
                            ->placeholder('Belum ada NIP')
                            ->copyable(),

                        TextEntry::make('nuptk')
                            ->label('NUPTK')
                            ->placeholder('Belum ada NUPTK')
                            ->copyable(),

                        TextEntry::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->formatStateUsing(fn (string $state): string => 
                                $state === 'L' ? 'Laki-laki' : 'Perempuan'
                            ),

                        TextEntry::make('tempat_lahir')
                            ->label('Tempat Lahir'),

                        TextEntry::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->date('d/m/Y')
                            ->description(fn ($record) => $record->usia . ' tahun'),

                        TextEntry::make('agama')
                            ->label('Agama'),

                        TextEntry::make('status_pernikahan')
                            ->label('Status Pernikahan')
                            ->formatStateUsing(fn (string $state): string => match($state) {
                                'belum_menikah' => 'Belum Menikah',
                                'menikah' => 'Menikah',
                                'cerai' => 'Cerai',
                                default => $state,
                            }),

                        TextEntry::make('alamat')
                            ->label('Alamat')
                            ->columnSpanFull(),

                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('-')
                            ->copyable(),

                        TextEntry::make('no_hp')
                            ->label('No. HP')
                            ->placeholder('-')
                            ->copyable(),
                    ])
                    ->columns(2),

                Section::make('Status Kepegawaian Saat Ini')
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
                            }),

                        TextEntry::make('statusSaatIni.jabatan')
                            ->label('Jabatan'),

                        TextEntry::make('statusSaatIni.pangkat_golongan')
                            ->label('Pangkat/Golongan')
                            ->placeholder('-'),

                        TextEntry::make('statusSaatIni.tmt')
                            ->label('TMT')
                            ->date('d/m/Y'),

                        TextEntry::make('statusSaatIni.tmt_berakhir')
                            ->label('TMT Berakhir')
                            ->date('d/m/Y')
                            ->placeholder('Tidak ada batas waktu'),

                        TextEntry::make('statusSaatIni.nomor_sk')
                            ->label('Nomor SK')
                            ->placeholder('-'),

                        TextEntry::make('statusSaatIni.tanggal_sk')
                            ->label('Tanggal SK')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        TextEntry::make('statusSaatIni.keterangan')
                            ->label('Keterangan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->statusSaatIni !== null),

                Section::make('Riwayat Pendidikan')
                    ->schema([
                        RepeatableEntry::make('riwayatPendidikan')
                            ->label('')
                            ->schema([
                                TextEntry::make('jenjang')
                                    ->label('Jenjang')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('institusi')
                                    ->label('Institusi'),

                                TextEntry::make('jurusan')
                                    ->label('Jurusan'),

                                TextEntry::make('tahun_lulus')
                                    ->label('Tahun Lulus'),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }
}

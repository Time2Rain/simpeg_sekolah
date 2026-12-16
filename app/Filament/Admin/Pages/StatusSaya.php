<?php

namespace App\Filament\Admin\Pages;

use App\Models\Pegawai;
use App\Models\StatusKepegawaian;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;

class StatusSaya extends Page implements HasInfolists
{
    use InteractsWithInfolists;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-briefcase';

    protected string $view = 'filament.guru.pages.status-saya';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Saya';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Status Kepegawaian';

    protected static ?string $title = 'Riwayat Status Kepegawaian';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('guru');
    }

    public ?Pegawai $pegawai = null;

    public function mount(): void
    {
        $this->pegawai = Pegawai::where('user_id', auth()->id())
            ->with(['statusKepegawaian' => function ($query) {
                $query->orderBy('tmt', 'desc');
            }])
            ->first();

        if (!$this->pegawai) {
            abort(403, 'Data pegawai tidak ditemukan');
        }
    }

    public function statusInfolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->pegawai)
            ->schema([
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
                            ->placeholder('Tidak ada batas waktu')
                            ->color(fn ($record) => 
                                $record->statusSaatIni?->tmt_berakhir && 
                                $record->statusSaatIni->tmt_berakhir->diffInDays(now()) <= 90 
                                    ? 'danger' 
                                    : 'gray'
                            )
                            ->description(fn ($record) => 
                                $record->statusSaatIni?->tmt_berakhir 
                                    ? $record->statusSaatIni->tmt_berakhir->diffInDays(now()) . ' hari lagi'
                                    : null
                            ),

                        TextEntry::make('statusSaatIni.nomor_sk')
                            ->label('Nomor SK')
                            ->placeholder('-')
                            ->copyable(),

                        TextEntry::make('statusSaatIni.tanggal_sk')
                            ->label('Tanggal SK')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        TextEntry::make('statusSaatIni.gaji_pokok')
                            ->label('Gaji Pokok')
                            ->money('IDR')
                            ->placeholder('-'),

                        TextEntry::make('statusSaatIni.keterangan')
                            ->label('Keterangan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->statusSaatIni !== null),

                Section::make('Riwayat Status Kepegawaian')
                    ->description('Daftar seluruh perubahan status kepegawaian')
                    ->schema([
                        RepeatableEntry::make('statusKepegawaian')
                            ->label('')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('jenis_status')
                                            ->label('Status')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'PNS' => 'success',
                                                'PPPK' => 'info',
                                                'PTT' => 'warning',
                                                'GTT' => 'warning',
                                                default => 'gray',
                                            }),

                                        TextEntry::make('jabatan')
                                            ->label('Jabatan'),

                                        TextEntry::make('pangkat_golongan')
                                            ->label('Pangkat/Golongan')
                                            ->placeholder('-'),
                                    ]),

                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('tmt')
                                            ->label('TMT')
                                            ->date('d/m/Y')
                                            ->badge()
                                            ->color('info'),

                                        TextEntry::make('tmt_berakhir')
                                            ->label('TMT Berakhir')
                                            ->date('d/m/Y')
                                            ->placeholder('Tidak terbatas'),

                                        TextEntry::make('nomor_sk')
                                            ->label('Nomor SK')
                                            ->placeholder('-')
                                            ->copyable(),
                                    ]),

                                TextEntry::make('keterangan')
                                    ->label('Keterangan')
                                    ->placeholder('-'),

                                TextEntry::make('is_current')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn (bool $state): string => 
                                        $state ? 'Saat Ini' : 'Riwayat'
                                    )
                                    ->color(fn (bool $state): string => 
                                        $state ? 'success' : 'gray'
                                    ),
                            ])
                            ->contained(false),
                    ])
                    ->collapsible(),
            ]);
    }
}

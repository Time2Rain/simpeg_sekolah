<?php

namespace App\Filament\Admin\Pages;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\View\View;

class RekapPegawai extends Page implements HasTable
{
    use InteractsWithTable;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected string $view = 'filament.admin.pages.rekap-pegawai';

    protected static string | \UnitEnum | null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Rekap Pegawai';

    protected static ?string $title = 'Rekap Pegawai';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Filter Rekap')
                    ->schema([
                        Forms\Components\Select::make('status_aktif')
                            ->label('Status Aktif')
                            ->options([
                                'aktif' => 'Aktif',
                                'mutasi_keluar' => 'Mutasi Keluar',
                                'pensiun' => 'Pensiun',
                            ])
                            ->multiple()
                            ->default(['aktif'])
                            ->native(false),
                        
                        Forms\Components\Select::make('jenis_status')
                            ->label('Status Kepegawaian')
                            ->options([
                                'PNS' => 'PNS',
                                'PPPK' => 'PPPK',
                                'PTT' => 'PTT',
                                'GTT' => 'GTT',
                            ])
                            ->multiple()
                            ->native(false),
                        
                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->multiple()
                            ->native(false),
                    ])
                    ->columns(3),
            ])
            ->statePath('data');
    }

    public function table(Table $table): Table
    {
        $filters = $this->data;

        $query = Pegawai::query()->with(['statusSaatIni']);

        // Apply filters
        if (!empty($filters['status_aktif'])) {
            $query->whereIn('status_aktif', $filters['status_aktif']);
        }

        if (!empty($filters['jenis_kelamin'])) {
            $query->whereIn('jenis_kelamin', $filters['jenis_kelamin']);
        }

        if (!empty($filters['jenis_status'])) {
            $query->whereHas('statusSaatIni', function ($q) use ($filters) {
                $q->whereIn('jenis_status', $filters['jenis_status']);
            });
        }

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('nama_bergelar')
                    ->label('Nama')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('L/P')
                    ->formatStateUsing(fn (string $state): string => $state),
                
                Tables\Columns\TextColumn::make('statusSaatIni.jenis_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'PNS' => 'success',
                        'PPPK' => 'info',
                        'PTT' => 'warning',
                        'GTT' => 'warning',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('statusSaatIni.jabatan')
                    ->label('Jabatan'),
                
                Tables\Columns\TextColumn::make('statusSaatIni.pangkat_golongan')
                    ->label('Pangkat/Gol')
                    ->placeholder('-'),
                
                Tables\Columns\TextColumn::make('status_aktif')
                    ->label('Status Aktif')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'mutasi_keluar' => 'warning',
                        'pensiun' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('nama_lengkap', 'asc')
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        // Export ke Excel akan diimplementasikan dengan maatwebsite/excel
                        \Filament\Notifications\Notification::make()
                            ->info()
                            ->title('Export Excel')
                            ->body('Fitur export Excel akan segera tersedia.')
                            ->send();
                    }),
                
                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(function () {
                        // Export ke PDF akan diimplementasikan dengan DomPDF
                        \Filament\Notifications\Notification::make()
                            ->info()
                            ->title('Export PDF')
                            ->body('Fitur export PDF akan segera tersedia.')
                            ->send();
                    }),
            ]);
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RekapPegawai\RekapStats::class,
        ];
    }
}

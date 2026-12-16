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

class DaftarUrutKepangkatan extends Page implements HasTable
{
    use InteractsWithTable;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-list-bullet';

    protected string $view = 'filament.admin.pages.daftar-urut-kepangkatan';

    protected static string | \UnitEnum | null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Daftar Urut Kepangkatan';

    protected static ?string $title = 'Daftar Urut Kepangkatan (DUK)';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'status_aktif' => ['aktif'],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Filter DUK')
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
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function table(Table $table): Table
    {
        $filters = $this->data;

        $query = Pegawai::query()
            ->with(['statusSaatIni'])
            ->whereHas('statusSaatIni');

        // Apply filters
        if (!empty($filters['status_aktif'])) {
            $query->whereIn('status_aktif', $filters['status_aktif']);
        }

        if (!empty($filters['jenis_status'])) {
            $query->whereHas('statusSaatIni', function ($q) use ($filters) {
                $q->whereIn('jenis_status', $filters['jenis_status']);
            });
        }

        return $table
            ->query($query)
            ->columns([
                Tables\Columns\TextColumn::make('row_number')
                    ->label('No')
                    ->rowIndex(),
                
                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->placeholder('-')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('nama_bergelar')
                    ->label('Nama Lengkap')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold'),
                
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
                
                Tables\Columns\TextColumn::make('statusSaatIni.pangkat_golongan')
                    ->label('Pangkat/Golongan')
                    ->placeholder('-')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('statusSaatIni.jabatan')
                    ->label('Jabatan'),
                
                Tables\Columns\TextColumn::make('statusSaatIni.tmt')
                    ->label('TMT')
                    ->date('d/m/Y'),
                
                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d/m/Y'),
                
                Tables\Columns\TextColumn::make('usia')
                    ->label('Usia')
                    ->suffix(' th'),
            ])
            ->defaultSort(function ($query) {
                // Urutan DUK: Status (PNS > PPPK > PTT > GTT) → Pangkat/Golongan (tertinggi) → TMT (terlama) → Usia (tertua)
                return $query
                    ->join('status_kepegawaian', function ($join) {
                        $join->on('pegawai.user_id', '=', 'status_kepegawaian.pegawai_id')
                            ->where('status_kepegawaian.is_current', true);
                    })
                    ->orderByRaw("FIELD(status_kepegawaian.jenis_status, 'PNS', 'PPPK', 'PTT', 'GTT')")
                    ->orderBy('status_kepegawaian.pangkat_golongan', 'desc')
                    ->orderBy('status_kepegawaian.tmt', 'asc')
                    ->orderBy('pegawai.tanggal_lahir', 'asc');
            })
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        \Filament\Notifications\Notification::make()
                            ->info()
                            ->title('Export Excel')
                            ->body('Fitur export Excel akan segera tersedia.')
                            ->send();
                    }),
                
                Action::make('export_pdf')
                    ->label('Export PDF (Siap Cetak)')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->action(function () {
                        \Filament\Notifications\Notification::make()
                            ->info()
                            ->title('Export PDF')
                            ->body('Fitur export PDF dengan kop sekolah akan segera tersedia.')
                            ->send();
                    }),
            ])
            ->paginated([10, 25, 50, 100, 'all']);
    }
}

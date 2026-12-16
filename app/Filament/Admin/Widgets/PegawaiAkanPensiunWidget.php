<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pegawai;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PegawaiAkanPensiunWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Pegawai Akan Pensiun (12 Bulan ke Depan)';

    public function table(Table $table): Table
    {
        $bupTahun = config('simpeg.bup_tahun', 58);
        $peringatanBulan = config('simpeg.peringatan_pensiun_bulan', 12);

        return $table
            ->query(
                Pegawai::query()
                    ->where('status_aktif', 'aktif')
                    ->whereRaw("DATE_ADD(tanggal_lahir, INTERVAL {$bupTahun} YEAR) BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL {$peringatanBulan} MONTH)")
                    ->with(['statusSaatIni'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('nama_bergelar')
                    ->label('Nama')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d/m/Y'),
                
                Tables\Columns\TextColumn::make('usia')
                    ->label('Usia')
                    ->suffix(' tahun'),
                
                Tables\Columns\TextColumn::make('tanggal_pensiun_bup')
                    ->label('Perkiraan Pensiun (BUP)')
                    ->date('d/m/Y')
                    ->color('danger')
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
                
                Tables\Columns\TextColumn::make('statusSaatIni.jabatan')
                    ->label('Jabatan'),
            ])
            ->recordActions([
                Action::make('buat_pensiun')
                    ->label('Buat Pensiun')
                    ->icon('heroicon-o-user-minus')
                    ->color('warning')
                    ->url(fn (Pegawai $record): string => 
                        route('filament.admin.resources.pensiun.create', [
                            'pegawai_id' => $record->id,
                        ])
                    ),
            ])
            ->emptyStateHeading('Tidak ada pegawai yang akan pensiun dalam 12 bulan ke depan')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}

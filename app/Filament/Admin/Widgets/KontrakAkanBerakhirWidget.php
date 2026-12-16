<?php

namespace App\Filament\Admin\Widgets;

use App\Models\StatusKepegawaian;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class KontrakAkanBerakhirWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Kontrak Akan Berakhir (90 Hari ke Depan)';

    public function table(Table $table): Table
    {
        $peringatanHari = config('simpeg.peringatan_kontrak_hari', 90);

        return $table
            ->query(
                StatusKepegawaian::query()
                    ->where('is_current', true)
                    ->whereNotNull('tmt_berakhir')
                    ->whereBetween('tmt_berakhir', [
                        now(),
                        now()->addDays($peringatanHari)
                    ])
                    ->with(['pegawai'])
                    ->orderBy('tmt_berakhir', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_bergelar')
                    ->label('Pegawai')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold')
                    ->description(fn ($record) => $record->pegawai->nik),
                
                Tables\Columns\TextColumn::make('jenis_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'PNS' => 'success',
                        'PPPK' => 'info',
                        'PTT' => 'warning',
                        'GTT' => 'warning',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan'),
                
                Tables\Columns\TextColumn::make('tmt')
                    ->label('TMT')
                    ->date('d/m/Y'),
                
                Tables\Columns\TextColumn::make('tmt_berakhir')
                    ->label('Berakhir')
                    ->date('d/m/Y')
                    ->color('danger')
                    ->weight('bold')
                    ->description(fn ($record) => 
                        $record->tmt_berakhir->diffInDays(now()) . ' hari lagi'
                    ),
                
                Tables\Columns\TextColumn::make('nomor_sk')
                    ->label('Nomor SK')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->recordActions([
                Action::make('perpanjang')
                    ->label('Perpanjang')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->url(fn (StatusKepegawaian $record): string => 
                        route('filament.admin.resources.status-kepegawaian.create', [
                            'pegawai_id' => $record->pegawai_id,
                        ])
                    ),
            ])
            ->emptyStateHeading('Tidak ada kontrak yang akan berakhir dalam 90 hari')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}

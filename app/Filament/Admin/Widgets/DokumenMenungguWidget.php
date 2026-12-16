<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Dokumen;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class DokumenMenungguWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Dokumen Menunggu Verifikasi';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Dokumen::query()
                    ->where('status_verifikasi', 'menunggu')
                    ->with(['pegawai', 'jenisDokumen'])
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_bergelar')
                    ->label('Pegawai')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold')
                    ->description(fn ($record) => $record->pegawai->nik),
                
                Tables\Columns\TextColumn::make('jenisDokumen.nama')
                    ->label('Jenis Dokumen')
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('Nomor')
                    ->placeholder('-')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('tanggal_dokumen')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->placeholder('-'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diunggah')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Dokumen $record) {
                        $record->update([
                            'status_verifikasi' => 'terverifikasi',
                            'verified_by' => auth()->id(),
                            'catatan_verifikasi' => null,
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Dokumen Diverifikasi')
                            ->send();
                    }),
                
                Action::make('view')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Dokumen $record): string => 
                        route('filament.admin.resources.dokumen.view', ['record' => $record])
                    ),
            ])
            ->emptyStateHeading('Tidak ada dokumen yang menunggu verifikasi')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->emptyStateDescription('Semua dokumen sudah diverifikasi');
    }
}

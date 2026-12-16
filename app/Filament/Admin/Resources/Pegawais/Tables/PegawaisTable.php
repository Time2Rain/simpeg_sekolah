<?php

namespace App\Filament\Admin\Resources\Pegawais\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PegawaisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-avatar.png')),
                
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->copyable()
                    ->placeholder('Tidak ada')
                    ->toggleable(),
                
                TextColumn::make('nuptk')
                    ->label('NUPTK')
                    ->searchable()
                    ->copyable()
                    ->placeholder('Tidak ada')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('nama_bergelar')
                    ->label('Nama Lengkap')
                    ->searchable(['nama_lengkap', 'gelar_depan', 'gelar_belakang'])
                    ->sortable(query: function ($query, string $direction) {
                        return $query->orderBy('nama_lengkap', $direction);
                    })
                    ->weight('bold')
                    ->description(fn ($record) => $record->email),
                
                TextColumn::make('statusSaatIni.jenis_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'PNS' => 'success',
                        'PPPK' => 'info',
                        'PTT' => 'warning',
                        'GTT' => 'warning',
                        default => 'gray',
                    })
                    ->placeholder('Belum ada')
                    ->sortable(),
                
                TextColumn::make('statusSaatIni.jabatan')
                    ->label('Jabatan')
                    ->placeholder('Belum ada')
                    ->toggleable(),
                
                TextColumn::make('jenis_kelamin')
                    ->label('L/P')
                    ->badge()
                    ->color(fn (string $state): string => 
                        $state === 'L' ? 'info' : 'danger'
                    )
                    ->sortable()
                    ->toggleable(),
                
                TextColumn::make('no_hp')
                    ->label('No. HP')
                    ->icon('heroicon-o-phone')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('status_aktif')
                    ->label('Status Aktif')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'mutasi_keluar' => 'warning',
                        'pensiun' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'mutasi_keluar' => 'Mutasi Keluar',
                        'pensiun' => 'Pensiun',
                        default => $state,
                    })
                    ->sortable(),
                
                TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('usia')
                    ->label('Usia')
                    ->suffix(' th')
                    ->sortable(query: function ($query, string $direction) {
                        return $query->orderBy('tanggal_lahir', $direction === 'asc' ? 'desc' : 'asc');
                    })
                    ->toggleable(),
                
                TextColumn::make('created_at')
                    ->label('Didaftarkan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('deleted_at')
                    ->label('Dihapus Pada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->badge()
                    ->color('danger')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->native(false),
                
                SelectFilter::make('status_aktif')
                    ->label('Status Aktif')
                    ->options([
                        'aktif' => 'Aktif',
                        'mutasi_keluar' => 'Mutasi Keluar',
                        'pensiun' => 'Pensiun',
                    ])
                    ->default('aktif')
                    ->native(false),
                
                SelectFilter::make('jenis_status')
                    ->label('Status Kepegawaian')
                    ->relationship('statusSaatIni', 'jenis_status')
                    ->options([
                        'PNS' => 'PNS',
                        'PPPK' => 'PPPK',
                        'PTT' => 'PTT',
                        'GTT' => 'GTT',
                    ])
                    ->native(false),
                
                SelectFilter::make('agama')
                    ->options([
                        'Islam' => 'Islam',
                        'Kristen' => 'Kristen',
                        'Katolik' => 'Katolik',
                        'Hindu' => 'Hindu',
                        'Buddha' => 'Buddha',
                        'Konghucu' => 'Konghucu',
                    ])
                    ->native(false),
                
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn() => auth()->user()->hasAnyRole([
                        'super_admin',
                        'admin_kepegawaian'
                    ])),
                DeleteAction::make()
                    ->visible(fn() => auth()->user()->hasRole('super_admin')),
                RestoreAction::make()
                    ->visible(fn() => auth()->user()->hasAnyRole([
                        'super_admin',
                        'admin_kepegawaian'
                    ]))
                    ->successNotification(
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Pegawai Berhasil Dipulihkan')
                            ->body('Data pegawai telah dikembalikan.')
                    ),
                ForceDeleteAction::make()
                    ->visible(fn() => auth()->user()->hasRole('super_admin'))
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Permanen Data Pegawai?')
                    ->modalDescription(fn ($record) => 
                        'Apakah Anda yakin ingin menghapus PERMANEN data pegawai "' . $record->nama_bergelar . '"? ' .
                        'Data ini tidak dapat dipulihkan kembali!'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus Permanen')
                    ->action(function ($record) {
                        // Validasi: Cek apakah pegawai punya relasi
                        $hasRelations = false;
                        $relationInfo = [];

                        if ($record->statusKepegawaian()->count() > 0) {
                            $hasRelations = true;
                            $relationInfo[] = 'Status Kepegawaian (' . $record->statusKepegawaian()->count() . ' record)';
                        }

                        if ($record->dokumen()->count() > 0) {
                            $hasRelations = true;
                            $relationInfo[] = 'Dokumen (' . $record->dokumen()->count() . ' record)';
                        }

                        if ($record->mutasi()->count() > 0) {
                            $hasRelations = true;
                            $relationInfo[] = 'Mutasi (' . $record->mutasi()->count() . ' record)';
                        }

                        if ($record->pensiun) {
                            $hasRelations = true;
                            $relationInfo[] = 'Data Pensiun';
                        }

                        // Jika ada relasi, tolak penghapusan
                        if ($hasRelations) {
                            \Filament\Notifications\Notification::make()
                                ->danger()
                                ->title('Tidak Dapat Dihapus Permanen')
                                ->body('Pegawai ini memiliki data terkait: ' . implode(', ', $relationInfo) . '. Hapus data terkait terlebih dahulu.')
                                ->persistent()
                                ->send();
                            
                            return;
                        }

                        // Jika tidak ada relasi, lakukan force delete
                        $nama = $record->nama_bergelar;
                        $record->forceDelete();

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Pegawai Berhasil Dihapus Permanen')
                            ->body('Data pegawai "' . $nama . '" telah dihapus secara permanen dari database.')
                            ->send();
                    })
                    ->visible(fn ($record) => auth()->user()->hasRole('super_admin')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('nama_lengkap', 'asc')
            ->striped()
            ->emptyStateHeading('Belum ada data pegawai')
            ->emptyStateDescription('Klik tombol "Buat Pegawai" untuk menambahkan pegawai baru.')
            ->emptyStateIcon('heroicon-o-user-group');
    }
}

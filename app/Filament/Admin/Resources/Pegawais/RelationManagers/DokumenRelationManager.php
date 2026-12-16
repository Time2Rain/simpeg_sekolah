<?php

namespace App\Filament\Admin\Resources\Pegawais\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DokumenRelationManager extends RelationManager
{
    protected static string $relationship = 'dokumen';

    protected static ?string $title = 'Dokumen';

    protected static ?string $recordTitleAttribute = 'jenis_dokumen.nama';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('jenis_dokumen_id')
                    ->label('Jenis Dokumen')
                    ->relationship('jenisDokumen', 'nama', fn ($query) => $query->where('aktif', true))
                    ->required()
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->columnSpan(2),
                
                Forms\Components\TextInput::make('nomor_dokumen')
                    ->label('Nomor Dokumen')
                    ->maxLength(255)
                    ->columnSpan(1),
                
                Forms\Components\DatePicker::make('tanggal_dokumen')
                    ->label('Tanggal Dokumen')
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->columnSpan(1),
                
                Forms\Components\DatePicker::make('berlaku_sampai')
                    ->label('Berlaku Sampai')
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->helperText('Untuk dokumen yang memiliki masa berlaku')
                    ->columnSpan(2),
                
                Forms\Components\FileUpload::make('file')
                    ->label('File Dokumen')
                    ->required()
                    ->disk('private')
                    ->directory('pegawai/dokumen')
                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                    ->maxSize(config('simpeg.max_file_size.dokumen', 2048))
                    ->helperText('PDF atau gambar, maksimal ' . (config('simpeg.max_file_size.dokumen', 2048) / 1024) . ' MB')
                    ->downloadable()
                    ->openable()
                    ->columnSpanFull(),
                
                Forms\Components\Select::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'terverifikasi' => 'Terverifikasi',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('menunggu')
                    ->required()
                    ->native(false)
                    ->columnSpan(1),
                
                Forms\Components\Textarea::make('catatan_verifikasi')
                    ->label('Catatan Verifikasi')
                    ->rows(3)
                    ->helperText('Diisi admin saat menolak dokumen')
                    ->columnSpan(2),
            ])
            ->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('jenis_dokumen.nama')
            ->columns([
                Tables\Columns\TextColumn::make('jenisDokumen.nama')
                    ->label('Jenis Dokumen')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('Nomor')
                    ->searchable()
                    ->placeholder('Tidak ada')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('tanggal_dokumen')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Tidak ada'),
                
                Tables\Columns\TextColumn::make('berlaku_sampai')
                    ->label('Berlaku Sampai')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Tidak berbatas')
                    ->color(fn ($record) => 
                        $record->berlaku_sampai && $record->berlaku_sampai->isPast() ? 'danger' : null
                    ),
                
                Tables\Columns\TextColumn::make('status_verifikasi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'terverifikasi' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'terverifikasi' => 'Terverifikasi',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('pemverifikasi.name')
                    ->label('Diverifikasi Oleh')
                    ->placeholder('Belum diverifikasi')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diunggah')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_dokumen_id')
                    ->label('Jenis Dokumen')
                    ->relationship('jenisDokumen', 'nama')
                    ->searchable()
                    ->preload()
                    ->native(false),
                
                Tables\Filters\SelectFilter::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'terverifikasi' => 'Terverifikasi',
                        'ditolak' => 'Ditolak',
                    ])
                    ->native(false),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['verified_by'] = null;
                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Unduh')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->url(fn ($record) => route('dokumen.download', $record->id))
                    ->openUrlInNewTab(),
                
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status_verifikasi' => 'terverifikasi',
                            'verified_by' => auth()->id(),
                            'catatan_verifikasi' => null,
                        ]);
                    })
                    ->visible(fn ($record) => $record->status_verifikasi !== 'terverifikasi'),
                
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->schema([
                        Forms\Components\Textarea::make('catatan_verifikasi')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status_verifikasi' => 'ditolak',
                            'verified_by' => auth()->id(),
                            'catatan_verifikasi' => $data['catatan_verifikasi'],
                        ]);
                    })
                    ->visible(fn ($record) => $record->status_verifikasi !== 'ditolak'),
                
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->action(function ($record) {
                        // Hapus file dari storage
                        if ($record->file && Storage::disk('private')->exists($record->file)) {
                            Storage::disk('private')->delete($record->file);
                        }
                        $record->delete();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->file && Storage::disk('private')->exists($record->file)) {
                                    Storage::disk('private')->delete($record->file);
                                }
                                $record->delete();
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada dokumen')
            ->emptyStateDescription('Unggah dokumen untuk pegawai ini.')
            ->emptyStateIcon('heroicon-o-document');
    }
}

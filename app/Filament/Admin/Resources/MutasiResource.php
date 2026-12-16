<?php

namespace App\Filament\Admin\Resources;

use App\Models\Mutasi;
use App\Filament\Admin\Resources\MutasiResource\Pages;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MutasiResource extends Resource
{
    protected static ?string $model = Mutasi::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-arrow-path';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Mutasi';

    protected static ?string $modelLabel = 'Mutasi';

    protected static ?string $pluralModelLabel = 'Mutasi';

    protected static ?string $slug = 'mutasi';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Pegawai')
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pegawai')
                            ->relationship('pegawai', 'nama_lengkap', fn ($query) => 
                                $query->where('status_aktif', 'aktif')
                            )
                            ->searchable(['nama_lengkap', 'nik', 'nip'])
                            ->required()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull()
                            ->helperText('Hanya pegawai aktif yang dapat dimutasi'),
                    ]),

                Section::make('Detail Mutasi')
                    ->schema([
                        Forms\Components\Select::make('jenis_mutasi')
                            ->label('Jenis Mutasi')
                            ->options([
                                'masuk' => 'Mutasi Masuk',
                                'keluar' => 'Mutasi Keluar',
                                'pindah_internal' => 'Pindah Tugas/Jabatan Internal',
                            ])
                            ->required()
                            ->native(false)
                            ->live()
                            ->columnSpan(2),

                        Forms\Components\DatePicker::make('tanggal_mutasi')
                            ->label('Tanggal Mutasi')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('asal')
                            ->label('Dari (Asal)')
                            ->maxLength(255)
                            ->placeholder('Nama sekolah/instansi asal')
                            ->visible(fn ($get) => in_array($get('jenis_mutasi'), ['masuk', 'keluar']))
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('tujuan')
                            ->label('Ke (Tujuan)')
                            ->maxLength(255)
                            ->placeholder('Nama sekolah/instansi tujuan')
                            ->visible(fn ($get) => in_array($get('jenis_mutasi'), ['masuk', 'keluar']))
                            ->columnSpan(2),
                    ])
                    ->columns(3),

                Section::make('Surat Keputusan')
                    ->schema([
                        Forms\Components\TextInput::make('nomor_sk')
                            ->label('Nomor SK')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('tanggal_sk')
                            ->label('Tanggal SK')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\FileUpload::make('file_sk')
                            ->label('File SK')
                            ->disk('private')
                            ->directory('mutasi/sk')
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(config('simpeg.max_file_size.dokumen', 2048))
                            ->helperText('PDF atau gambar, maksimal ' . (config('simpeg.max_file_size.dokumen', 2048) / 1024) . ' MB')
                            ->downloadable()
                            ->openable()
                            ->columnSpan(2),
                    ])
                    ->columns(2),

                Section::make('Keterangan')
                    ->schema([
                        Forms\Components\Textarea::make('alasan')
                            ->label('Alasan/Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                            ])
                            ->default('draft')
                            ->required()
                            ->native(false)
                            ->disabled(fn ($record) => $record !== null && $record->status === 'disetujui')
                            ->helperText('Status disetujui akan mengubah status pegawai secara otomatis')
                            ->columnSpan(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_bergelar')
                    ->label('Pegawai')
                    ->searchable(['nama_lengkap'])
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->pegawai->nik),

                Tables\Columns\TextColumn::make('jenis_mutasi')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'masuk' => 'success',
                        'keluar' => 'danger',
                        'pindah_internal' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'masuk' => 'Masuk',
                        'keluar' => 'Keluar',
                        'pindah_internal' => 'Pindah Internal',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_mutasi')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('asal')
                    ->label('Dari')
                    ->placeholder('-')
                    ->toggleable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('tujuan')
                    ->label('Ke')
                    ->placeholder('-')
                    ->toggleable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('nomor_sk')
                    ->label('Nomor SK')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('penyetuju.name')
                    ->label('Disetujui Oleh')
                    ->placeholder('Belum disetujui')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('approved_at')
                    ->label('Disetujui Pada')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Belum disetujui')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_mutasi')
                    ->label('Jenis Mutasi')
                    ->options([
                        'masuk' => 'Mutasi Masuk',
                        'keluar' => 'Mutasi Keluar',
                        'pindah_internal' => 'Pindah Internal',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ])
                    ->native(false),

                Tables\Filters\Filter::make('tanggal_mutasi')
                    ->form([
                        Forms\Components\DatePicker::make('dari')
                            ->label('Dari Tanggal')
                            ->native(false),
                        Forms\Components\DatePicker::make('sampai')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_mutasi', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_mutasi', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Mutasi')
                    ->modalDescription(fn ($record) => 'Apakah Anda yakin ingin menyetujui mutasi ' . $record->pegawai->nama_bergelar . '?')
                    ->modalSubmitActionLabel('Ya, Setujui')
                    ->action(function ($record) {
                        \DB::transaction(function () use ($record) {
                            // Update status mutasi
                            $record->update([
                                'status' => 'disetujui',
                                'approved_by' => auth()->id(),
                                'approved_at' => now(),
                            ]);

                            // Update status pegawai jika mutasi keluar
                            if ($record->jenis_mutasi === 'keluar') {
                                $record->pegawai->update([
                                    'status_aktif' => 'mutasi_keluar',
                                ]);

                                // Tutup status kepegawaian terkini
                                $record->pegawai->statusSaatIni()?->update([
                                    'is_current' => false,
                                ]);
                            }
                        });

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Mutasi Disetujui')
                            ->body('Mutasi berhasil disetujui dan status pegawai telah diperbarui.')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status === 'draft'),

                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Mutasi')
                    ->modalDescription('Apakah Anda yakin ingin menolak mutasi ini?')
                    ->modalSubmitActionLabel('Ya, Tolak')
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'ditolak',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Mutasi Ditolak')
                            ->body('Mutasi berhasil ditolak.')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status === 'draft'),

                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status === 'draft'),
                DeleteBulkAction::make()
                    ->visible(fn ($record) => $record->status === 'draft'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn ($records) => $records->every(fn ($record) => $record->status === 'draft')),
                ]),
            ])
            ->defaultSort('tanggal_mutasi', 'desc')
            ->emptyStateHeading('Belum ada mutasi')
            ->emptyStateDescription('Tambahkan mutasi pegawai.')
            ->emptyStateIcon('heroicon-o-arrow-path');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMutasis::route('/'),
            'create' => Pages\CreateMutasi::route('/create'),
            'view' => Pages\ViewMutasi::route('/{record}'),
            'edit' => Pages\EditMutasi::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pegawai', 'pembuat', 'penyetuju']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'draft')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

<?php

namespace App\Filament\Admin\Resources;

use App\Models\Pensiun;
use App\Filament\Admin\Resources\PensiunResource\Pages;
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

class PensiunResource extends Resource
{
    protected static ?string $model = Pensiun::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-user-minus';

    protected static string | \UnitEnum | null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pensiun';

    protected static ?string $modelLabel = 'Pensiun';

    protected static ?string $pluralModelLabel = 'Pensiun';

    protected static ?string $slug = 'pensiun';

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
                                    ->doesntHave('pensiun')
                            )
                            ->searchable(['nama_lengkap', 'nik', 'nip'])
                            ->required()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull()
                            ->helperText('Hanya pegawai aktif yang belum pensiun')
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $pegawai = \App\Models\Pegawai::find($state);
                                    if ($pegawai && $pegawai->tanggal_pensiun_bup) {
                                        $set('tanggal_pensiun', $pegawai->tanggal_pensiun_bup->format('Y-m-d'));
                                    }
                                }
                            }),

                        Forms\Components\Placeholder::make('info_pegawai')
                            ->label('Informasi Pegawai')
                            ->content(function ($get) {
                                if (!$get('pegawai_id')) {
                                    return '-';
                                }
                                $pegawai = \App\Models\Pegawai::find($get('pegawai_id'));
                                if (!$pegawai) {
                                    return '-';
                                }
                                return 
                                    "Tanggal Lahir: " . $pegawai->tanggal_lahir->format('d/m/Y') . "\n" .
                                    "Usia: " . $pegawai->usia . " tahun\n" .
                                    "Perkiraan Pensiun BUP: " . ($pegawai->tanggal_pensiun_bup ? $pegawai->tanggal_pensiun_bup->format('d/m/Y') : '-');
                            })
                            ->columnSpanFull(),
                    ]),

                Section::make('Detail Pensiun')
                    ->schema([
                        Forms\Components\Select::make('jenis_pensiun')
                            ->label('Jenis Pensiun')
                            ->options([
                                'bup' => 'BUP (Batas Usia Pensiun)',
                                'permintaan_sendiri' => 'Atas Permintaan Sendiri',
                                'uzur' => 'Uzur/Sakit',
                                'lainnya' => 'Lainnya',
                            ])
                            ->required()
                            ->native(false)
                            ->columnSpan(2),

                        Forms\Components\DatePicker::make('tanggal_pensiun')
                            ->label('Tanggal Pensiun')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->columnSpan(1),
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
                            ->directory('pensiun/sk')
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
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'disetujui' => 'Disetujui',
                            ])
                            ->default('draft')
                            ->required()
                            ->native(false)
                            ->disabled(fn ($record) => $record !== null && $record->status === 'disetujui')
                            ->helperText('Status disetujui akan mengubah status pegawai menjadi pensiun')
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

                Tables\Columns\TextColumn::make('jenis_pensiun')
                    ->label('Jenis')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'bup' => 'BUP',
                        'permintaan_sendiri' => 'Permintaan Sendiri',
                        'uzur' => 'Uzur/Sakit',
                        'lainnya' => 'Lainnya',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_pensiun')
                    ->label('Tanggal Pensiun')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nomor_sk')
                    ->label('Nomor SK')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tanggal_sk')
                    ->label('Tanggal SK')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'disetujui' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'disetujui' => 'Disetujui',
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
                Tables\Filters\SelectFilter::make('jenis_pensiun')
                    ->label('Jenis Pensiun')
                    ->options([
                        'bup' => 'BUP',
                        'permintaan_sendiri' => 'Permintaan Sendiri',
                        'uzur' => 'Uzur/Sakit',
                        'lainnya' => 'Lainnya',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'disetujui' => 'Disetujui',
                    ])
                    ->native(false),

                Tables\Filters\Filter::make('tanggal_pensiun')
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
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_pensiun', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal_pensiun', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Pensiun')
                    ->modalDescription(fn ($record) => 'Apakah Anda yakin ingin menyetujui pensiun ' . $record->pegawai->nama_bergelar . '?')
                    ->modalSubmitActionLabel('Ya, Setujui')
                    ->action(function ($record) {
                        \DB::transaction(function () use ($record) {
                            // Update status pensiun
                            $record->update([
                                'status' => 'disetujui',
                                'approved_by' => auth()->id(),
                                'approved_at' => now(),
                            ]);

                            // Update status pegawai
                            $record->pegawai->update([
                                'status_aktif' => 'pensiun',
                            ]);

                            // Tutup status kepegawaian terkini
                            $record->pegawai->statusSaatIni()?->update([
                                'is_current' => false,
                            ]);
                        });

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Pensiun Disetujui')
                            ->body('Pensiun berhasil disetujui dan status pegawai telah diperbarui.')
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
            ->defaultSort('tanggal_pensiun', 'desc')
            ->emptyStateHeading('Belum ada pensiun')
            ->emptyStateDescription('Tambahkan data pensiun pegawai.')
            ->emptyStateIcon('heroicon-o-user-minus');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPensiuns::route('/'),
            'create' => Pages\CreatePensiun::route('/create'),
            'view' => Pages\ViewPensiun::route('/{record}'),
            'edit' => Pages\EditPensiun::route('/{record}/edit'),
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

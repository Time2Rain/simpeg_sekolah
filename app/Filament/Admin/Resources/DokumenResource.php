<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DokumenResource\Pages;
use App\Models\Dokumen;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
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
use Illuminate\Support\Facades\Storage;

class DokumenResource extends Resource
{
    protected static ?string $model = Dokumen::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-document-text';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Dokumen';

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Dokumen';

    protected static ?string $slug = 'dokumen';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dokumen')
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pegawai')
                            ->relationship('pegawai', 'nama_lengkap')
                            ->searchable(['nama_lengkap', 'nik', 'nip'])
                            ->required()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull(),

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
                    ])
                    ->columns(3),

                Section::make('File Dokumen')
                    ->schema([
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
                    ]),

                Section::make('Status Verifikasi')
                    ->schema([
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
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama_bergelar')
                    ->label('Pegawai')
                    ->searchable(['nama_lengkap'])
                    ->weight('bold')
                    ->description(fn ($record) => $record->pegawai?->nik),

                Tables\Columns\TextColumn::make('jenisDokumen.nama')
                    ->label('Jenis Dokumen')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('Nomor')
                    ->searchable()
                    ->placeholder('Tidak ada')
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tanggal_dokumen')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Tidak ada')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('berlaku_sampai')
                    ->label('Berlaku Sampai')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Tidak berbatas')
                    ->color(fn ($record) => $record->berlaku_sampai && $record->berlaku_sampai->isPast()
                        ? 'danger'
                        : null
                    )
                    ->weight(fn ($record) => $record->berlaku_sampai && $record->berlaku_sampai->isPast()
                        ? 'bold'
                        : null
                    )
                    ->toggleable(),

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

                Tables\Filters\Filter::make('berlaku_sampai')
                    ->label('Sudah Kadaluarsa')
                    ->query(fn (Builder $query): Builder => $query
                        ->whereNotNull('berlaku_sampai')
                        ->where('berlaku_sampai', '<', now())
                    )
                    ->toggle(),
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
                        if ($record->file && Storage::disk('private')->exists($record->file)) {
                            Storage::disk('private')->delete($record->file);
                        }
                        $record->delete();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('verify_bulk')
                        ->label('Verifikasi Terpilih')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update([
                                    'status_verifikasi' => 'terverifikasi',
                                    'verified_by' => auth()->id(),
                                    'catatan_verifikasi' => null,
                                ]);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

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
            ->emptyStateDescription('Tambahkan dokumen untuk pegawai.')
            ->emptyStateIcon('heroicon-o-document-text');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDokumens::route('/'),
            'create' => Pages\CreateDokumen::route('/create'),
            'view' => Pages\ViewDokumen::route('/{record}'),
            'edit' => Pages\EditDokumen::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pegawai', 'jenisDokumen', 'pemverifikasi']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status_verifikasi', 'menunggu')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

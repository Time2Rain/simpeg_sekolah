<?php

namespace App\Filament\Admin\Resources;

use App\Models\Galeri;
use App\Filament\Admin\Resources\GaleriResource\Pages;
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

class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-photo';

    protected static string | \UnitEnum | null $navigationGroup = 'Konten & Media';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Galeri';

    protected static ?string $modelLabel = 'Galeri';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?string $slug = 'galeri';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Foto')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('kategori')
                            ->label('Kategori/Album')
                            ->options([
                                'Kegiatan' => 'Kegiatan',
                                'Prestasi' => 'Prestasi',
                                'Fasilitas' => 'Fasilitas',
                                'Ekstrakurikuler' => 'Ekstrakurikuler',
                                'Acara' => 'Acara',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->searchable()
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('tanggal_kegiatan')
                            ->label('Tanggal Kegiatan')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Section::make('File Foto')
                    ->schema([
                        Forms\Components\FileUpload::make('file')
                            ->label('Foto')
                            ->required()
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('galeri')
                            ->maxSize(config('simpeg.max_file_size.galeri', 5120))
                            ->helperText('Format: JPG, PNG, WebP. Maksimal ' . (config('simpeg.max_file_size.galeri', 5120) / 1024) . ' MB')
                            ->columnSpanFull(),
                    ]),

                Section::make('Visibilitas & Privasi')
                    ->description('⚠️ PENTING: Foto yang memuat siswa TIDAK BOLEH dipublikasikan!')
                    ->schema([
                        Forms\Components\Toggle::make('memuat_siswa')
                            ->label('Foto ini memuat siswa?')
                            ->helperText('Centang jika foto memuat wajah siswa')
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    // Jika memuat siswa, paksa visibilitas = hanya_guru
                                    $set('visibilitas', 'hanya_guru');
                                }
                            })
                            ->columnSpanFull(),

                        Forms\Components\Select::make('visibilitas')
                            ->label('Visibilitas')
                            ->options([
                                'publik' => 'Publik (Semua Orang)',
                                'hanya_guru' => 'Hanya Guru',
                            ])
                            ->required()
                            ->native(false)
                            ->default('publik')
                            ->disabled(fn ($get) => $get('memuat_siswa'))
                            ->helperText(fn ($get) => 
                                $get('memuat_siswa') 
                                    ? '🔒 Terkunci pada "Hanya Guru" karena memuat siswa'
                                    : 'Publik: tampil di portal tanpa login. Hanya Guru: hanya tampil di panel guru.'
                            )
                            ->columnSpan(1),

                        Forms\Components\Select::make('status_publikasi')
                            ->label('Status Publikasi')
                            ->options([
                                'draft' => 'Draft',
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'terbit' => 'Terbit',
                                'ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false)
                            ->default('draft')
                            ->disabled(fn ($record) => $record !== null && $record->status_publikasi === 'terbit')
                            ->columnSpan(1),

                        Forms\Components\Textarea::make('catatan_verifikasi')
                            ->label('Catatan Verifikasi')
                            ->rows(2)
                            ->helperText('Diisi admin saat menolak foto')
                            ->visible(fn ($get) => $get('status_publikasi') === 'ditolak')
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('info_publikasi')
                            ->label('Informasi')
                            ->content(function ($get) {
                                $memuat = $get('memuat_siswa');
                                $vis = $get('visibilitas');
                                $status = $get('status_publikasi');
                                
                                if ($memuat) {
                                    return '🔒 Foto memuat siswa - HANYA tampil di Panel Guru (tidak di portal publik)';
                                }
                                
                                if ($vis === 'publik' && $status === 'terbit') {
                                    return '✅ Foto akan tampil di portal publik';
                                }
                                
                                if ($vis === 'hanya_guru' && $status === 'terbit') {
                                    return '✅ Foto hanya tampil di Panel Guru';
                                }
                                
                                return '📝 Foto belum dipublikasikan';
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('file')
                    ->label('Foto')
                    ->square()
                    ->size(80),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(40)
                    ->description(fn ($record) => $record->deskripsi ? \Str::limit($record->deskripsi, 60) : null),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_kegiatan')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\IconColumn::make('memuat_siswa')
                    ->label('Siswa?')
                    ->boolean()
                    ->trueIcon('heroicon-o-user-group')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->tooltip(fn ($state) => $state ? 'Foto memuat siswa' : 'Foto tidak memuat siswa')
                    ->sortable(),

                Tables\Columns\TextColumn::make('visibilitas')
                    ->label('Visibilitas')
                    ->badge()
                    ->color(fn (string $state): string => 
                        $state === 'publik' ? 'success' : 'warning'
                    )
                    ->formatStateUsing(fn (string $state): string => 
                        $state === 'publik' ? 'Publik' : 'Hanya Guru'
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('status_publikasi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'menunggu_verifikasi' => 'warning',
                        'terbit' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'menunggu_verifikasi' => 'Menunggu',
                        'terbit' => 'Terbit',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('pembuat.name')
                    ->label('Dibuat Oleh')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('diterbitkan_pada')
                    ->label('Diterbitkan')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Belum diterbitkan')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->options([
                        'Kegiatan' => 'Kegiatan',
                        'Prestasi' => 'Prestasi',
                        'Fasilitas' => 'Fasilitas',
                        'Ekstrakurikuler' => 'Ekstrakurikuler',
                        'Acara' => 'Acara',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->native(false),

                Tables\Filters\TernaryFilter::make('memuat_siswa')
                    ->label('Memuat Siswa')
                    ->placeholder('Semua')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak')
                    ->native(false),

                Tables\Filters\SelectFilter::make('visibilitas')
                    ->options([
                        'publik' => 'Publik',
                        'hanya_guru' => 'Hanya Guru',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status_publikasi')
                    ->options([
                        'draft' => 'Draft',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'terbit' => 'Terbit',
                        'ditolak' => 'Ditolak',
                    ])
                    ->native(false),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Foto')
                    ->modalDescription(fn ($record) => 
                        $record->memuat_siswa 
                            ? '⚠️ Foto ini memuat siswa dan hanya akan tampil di Panel Guru'
                            : 'Foto ini akan diterbitkan sesuai visibilitas yang dipilih'
                    )
                    ->action(function ($record) {
                        $record->update([
                            'status_publikasi' => 'terbit',
                            'diverifikasi_oleh' => auth()->id(),
                            'diterbitkan_pada' => now(),
                            'catatan_verifikasi' => null,
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Foto Diverifikasi')
                            ->body('Foto berhasil diverifikasi dan diterbitkan.')
                            ->send();
                    })
                    ->visible(fn ($record) => in_array($record->status_publikasi, ['draft', 'menunggu_verifikasi'])),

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
                            'status_publikasi' => 'ditolak',
                            'diverifikasi_oleh' => auth()->id(),
                            'catatan_verifikasi' => $data['catatan_verifikasi'],
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Foto Ditolak')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status_publikasi === 'menunggu_verifikasi'),

                Action::make('unpublish')
                    ->label('Tarik')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status_publikasi' => 'draft',
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Foto Ditarik')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status_publikasi === 'terbit'),

                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => $record->status_publikasi !== 'terbit'),
                DeleteAction::make()
                    ->visible(fn ($record) => $record->status_publikasi !== 'terbit')
                    ->action(function ($record) {
                        if ($record->file && Storage::disk('public')->exists($record->file)) {
                            Storage::disk('public')->delete($record->file);
                        }
                        if ($record->thumbnail && Storage::disk('public')->exists($record->thumbnail)) {
                            Storage::disk('public')->delete($record->thumbnail);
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
                                    'status_publikasi' => 'terbit',
                                    'diverifikasi_oleh' => auth()->id(),
                                    'diterbitkan_pada' => now(),
                                    'catatan_verifikasi' => null,
                                ]);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make()
                        ->visible(fn ($records) => $records->every(fn ($r) => $r->status_publikasi !== 'terbit'))
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->file && Storage::disk('public')->exists($record->file)) {
                                    Storage::disk('public')->delete($record->file);
                                }
                                $record->delete();
                            }
                        }),
                ]),
            ])
            ->defaultSort('tanggal_kegiatan', 'desc')
            ->emptyStateHeading('Belum ada foto')
            ->emptyStateDescription('Tambahkan foto untuk galeri sekolah.')
            ->emptyStateIcon('heroicon-o-photo');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGaleris::route('/'),
            'create' => Pages\CreateGaleri::route('/create'),
            'view' => Pages\ViewGaleri::route('/{record}'),
            'edit' => Pages\EditGaleri::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pembuat', 'pemverifikasi']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status_publikasi', 'menunggu_verifikasi')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}

<?php

namespace App\Filament\Guru\Resources;

use App\Models\Galeri;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-photo';

    protected static string | \UnitEnum | null $navigationGroup = 'Portal';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Galeri';

    protected static ?string $modelLabel = 'Galeri';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?string $slug = 'galeri';

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Galeri::query()
                    ->where('status_publikasi', 'terbit')
                    ->with(['pembuat'])
            )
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

                Tables\Columns\TextColumn::make('diterbitkan_pada')
                    ->label('Diterbitkan')
                    ->dateTime('d/m/Y H:i')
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
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('tanggal_kegiatan', 'desc')
            ->emptyStateHeading('Belum ada foto')
            ->emptyStateIcon('heroicon-o-photo');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Infolists\Components\Section::make()
                    ->schema([
                        Infolists\Components\ImageEntry::make('file')
                            ->label('Foto')
                            ->columnSpanFull()
                            ->height(400),

                        Infolists\Components\TextEntry::make('judul')
                            ->label('Judul')
                            ->weight('bold')
                            ->size('lg')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('kategori')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('tanggal_kegiatan')
                            ->date('d/m/Y'),

                        Infolists\Components\IconEntry::make('memuat_siswa')
                            ->label('Memuat Siswa')
                            ->boolean()
                            ->trueIcon('heroicon-o-user-group')
                            ->falseIcon('heroicon-o-x-mark')
                            ->trueColor('danger')
                            ->falseColor('success'),

                        Infolists\Components\TextEntry::make('visibilitas')
                            ->badge()
                            ->color(fn (string $state): string => 
                                $state === 'publik' ? 'success' : 'warning'
                            )
                            ->formatStateUsing(fn (string $state): string => 
                                $state === 'publik' ? 'Publik' : 'Hanya Guru'
                            ),

                        Infolists\Components\TextEntry::make('pembuat.name')
                            ->label('Dibuat Oleh'),

                        Infolists\Components\TextEntry::make('diterbitkan_pada')
                            ->label('Diterbitkan')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Guru\Resources\GaleriResource\Pages\ListGaleris::route('/'),
            'view' => \App\Filament\Guru\Resources\GaleriResource\Pages\ViewGaleri::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('status_publikasi', 'terbit');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}

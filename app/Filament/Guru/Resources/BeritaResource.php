<?php

namespace App\Filament\Guru\Resources;

use App\Models\Berita;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-newspaper';

    protected static string | \UnitEnum | null $navigationGroup = 'Portal';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static ?string $slug = 'berita';

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Berita::query()
                    ->where('status_publikasi', 'terbit')
                    ->with(['pembuat'])
            )
            ->columns([
                Tables\Columns\ImageColumn::make('gambar_sampul')
                    ->label('Sampul')
                    ->square()
                    ->defaultImageUrl(url('/images/default-news.png')),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50)
                    ->description(fn ($record) => \Str::limit($record->ringkasan, 80)),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->searchable(),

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

                Tables\Columns\TextColumn::make('pembuat.name')
                    ->label('Dibuat Oleh')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('diterbitkan_pada')
                    ->label('Diterbitkan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->options([
                        'Pengumuman' => 'Pengumuman',
                        'Kegiatan' => 'Kegiatan',
                        'Prestasi' => 'Prestasi',
                        'Informasi' => 'Informasi',
                        'Lainnya' => 'Lainnya',
                    ])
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
            ->defaultSort('diterbitkan_pada', 'desc')
            ->emptyStateHeading('Belum ada berita')
            ->emptyStateIcon('heroicon-o-newspaper');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Infolists\Components\Section::make()
                    ->schema([
                        Infolists\Components\ImageEntry::make('gambar_sampul')
                            ->label('Gambar Sampul')
                            ->defaultImageUrl(url('/images/default-news.png'))
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('judul')
                            ->label('Judul')
                            ->weight('bold')
                            ->size('lg')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('ringkasan')
                            ->label('Ringkasan')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('kategori')
                            ->badge()
                            ->color('info'),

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

                        Infolists\Components\TextEntry::make('isi')
                            ->label('Isi Berita')
                            ->html()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Guru\Resources\BeritaResource\Pages\ListBeritas::route('/'),
            'view' => \App\Filament\Guru\Resources\BeritaResource\Pages\ViewBerita::route('/{record}'),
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

<?php

namespace App\Filament\Admin\Resources;

use App\Models\MediaSosial;
use App\Filament\Admin\Resources\MediaSosialResource\Pages;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MediaSosialResource extends Resource
{
    protected static ?string $model = MediaSosial::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-link';

    protected static string | \UnitEnum | null $navigationGroup = 'Konten & Media';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Media Sosial';

    protected static ?string $modelLabel = 'Media Sosial';

    protected static ?string $pluralModelLabel = 'Media Sosial';

    protected static ?string $slug = 'media-sosial';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Media Sosial')
                    ->schema([
                        Forms\Components\Select::make('platform')
                            ->label('Platform')
                            ->options([
                                'instagram' => 'Instagram',
                                'facebook' => 'Facebook',
                                'youtube' => 'YouTube',
                                'tiktok' => 'TikTok',
                                'x' => 'X (Twitter)',
                                'whatsapp' => 'WhatsApp',
                                'lainnya' => 'Lainnya',
                            ])
                            ->required()
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nama_akun')
                            ->label('Nama Akun')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('@namaakun atau Nama Channel')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('url')
                            ->label('URL')
                            ->required()
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://...')
                            ->helperText('URL lengkap dengan https://')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText('Semakin kecil angka, semakin atas urutannya')
                            ->columnSpan(1),

                        Forms\Components\Toggle::make('aktif')
                            ->label('Aktif')
                            ->helperText('Hanya media sosial aktif yang tampil di portal')
                            ->default(true)
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('platform')
                    ->label('Platform')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'instagram' => 'danger',
                        'facebook' => 'info',
                        'youtube' => 'danger',
                        'tiktok' => 'gray',
                        'x' => 'gray',
                        'whatsapp' => 'success',
                        default => 'primary',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'instagram' => 'Instagram',
                        'facebook' => 'Facebook',
                        'youtube' => 'YouTube',
                        'tiktok' => 'TikTok',
                        'x' => 'X',
                        'whatsapp' => 'WhatsApp',
                        'lainnya' => 'Lainnya',
                        default => $state,
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'instagram' => 'heroicon-o-camera',
                        'facebook' => 'heroicon-o-square-2-stack',
                        'youtube' => 'heroicon-o-video-camera',
                        'tiktok' => 'heroicon-o-musical-note',
                        'x' => 'heroicon-o-x-mark',
                        'whatsapp' => 'heroicon-o-chat-bubble-left-right',
                        default => 'heroicon-o-link',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_akun')
                    ->label('Nama Akun')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),

                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->limit(50)
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab()
                    ->copyable()
                    ->icon('heroicon-o-arrow-top-right-on-square'),

                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\ToggleColumn::make('aktif')
                    ->label('Aktif')
                    ->sortable()
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('platform')
                    ->options([
                        'instagram' => 'Instagram',
                        'facebook' => 'Facebook',
                        'youtube' => 'YouTube',
                        'tiktok' => 'TikTok',
                        'x' => 'X (Twitter)',
                        'whatsapp' => 'WhatsApp',
                        'lainnya' => 'Lainnya',
                    ])
                    ->native(false),

                Tables\Filters\TernaryFilter::make('aktif')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif')
                    ->default(true)
                    ->native(false),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteBulkAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Aktifkan')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update(['aktif' => true]);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('deactivate')
                        ->label('Nonaktifkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update(['aktif' => false]);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('urutan')
            ->defaultSort('urutan', 'asc')
            ->emptyStateHeading('Belum ada media sosial')
            ->emptyStateDescription('Tambahkan link media sosial sekolah.')
            ->emptyStateIcon('heroicon-o-link');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMediaSosials::route('/'),
            'create' => Pages\CreateMediaSosial::route('/create'),
            'edit' => Pages\EditMediaSosial::route('/{record}/edit'),
        ];
    }
}

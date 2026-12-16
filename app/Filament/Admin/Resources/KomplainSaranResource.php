<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KomplainSaranResource\Pages;
use App\Models\KomplainSaran;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class KomplainSaranResource extends Resource
{
    protected static ?string $model = KomplainSaran::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string | \UnitEnum | null $navigationGroup = 'Support';

    protected static ?string $navigationLabel = 'Komplain & Saran';

    protected static ?string $modelLabel = 'Komplain/Saran';

    protected static ?string $pluralModelLabel = 'Komplain & Saran';

    public static function getNavigationBadge(): ?string
    {
        if (auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian'])) {
            return static::getModel()::where('status', 'pending')->count() ?: null;
        }
        return null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Komplain/Saran')
                    ->schema([
                        Radio::make('tipe')
                            ->label('Tipe')
                            ->options([
                                'komplain' => 'Komplain',
                                'saran' => 'Saran',
                            ])
                            ->required()
                            ->inline()
                            ->default('saran')
                            ->columnSpanFull(),

                        TextInput::make('subjek')
                            ->label('Subjek')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('isi')
                            ->label('Isi Pesan')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->visibleOn('create'),

                Section::make('Detail')
                    ->schema([
                        TextInput::make('user.name')
                            ->label('Pengirim')
                            ->disabled(),

                        Radio::make('tipe')
                            ->label('Tipe')
                            ->options([
                                'komplain' => 'Komplain',
                                'saran' => 'Saran',
                            ])
                            ->disabled(),

                        TextInput::make('subjek')
                            ->label('Subjek')
                            ->disabled()
                            ->columnSpanFull(),

                        Textarea::make('isi')
                            ->label('Isi Pesan')
                            ->disabled()
                            ->rows(5)
                            ->columnSpanFull(),

                        DateTimePicker::make('created_at')
                            ->label('Dibuat Pada')
                            ->disabled()
                            ->displayFormat('d/m/Y H:i'),
                    ])
                    ->columns(2)
                    ->hiddenOn('create'),

                Section::make('Tanggapan Admin')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'dibaca' => 'Dibaca',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                                'ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false)
                            ->disabled(fn () => !auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian']))
                            ->columnSpanFull(),

                        Textarea::make('tanggapan')
                            ->label('Tanggapan')
                            ->rows(4)
                            ->disabled(fn () => !auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian']))
                            ->columnSpanFull(),

                        TextInput::make('ditanggapiOleh.name')
                            ->label('Ditanggapi Oleh')
                            ->disabled(),

                        DateTimePicker::make('ditanggapi_pada')
                            ->label('Ditanggapi Pada')
                            ->disabled()
                            ->displayFormat('d/m/Y H:i'),
                    ])
                    ->columns(2)
                    ->hiddenOn('create')
                    ->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengirim')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tipe')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'komplain' => 'danger',
                        'saran' => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\TextColumn::make('subjek')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->subjek),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'dibaca' => 'info',
                        'diproses' => 'primary',
                        'selesai' => 'success',
                        'ditolak' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tipe')
                    ->options([
                        'komplain' => 'Komplain',
                        'saran' => 'Saran',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'dibaca' => 'Dibaca',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ])
                    ->native(false),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian'])),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->hasRole('super_admin')),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKomplainSarans::route('/'),
            'create' => Pages\CreateKomplainSaran::route('/create'),
            'view' => Pages\ViewKomplainSaran::route('/{record}'),
            'edit' => Pages\EditKomplainSaran::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Guru hanya bisa lihat komplain/saran sendiri
        if (auth()->user()->hasRole('guru')) {
            return $query->where('user_id', auth()->id());
        }

        // Admin bisa lihat semua
        return $query;
    }

    public static function canCreate(): bool
    {
        // Semua role bisa create
        return true;
    }

    public static function canEdit($record): bool
    {
        // Admin bisa edit semua, guru hanya bisa edit milik sendiri jika status pending
        if (auth()->user()->hasAnyRole(['super_admin', 'admin_kepegawaian'])) {
            return true;
        }

        return $record->user_id === auth()->id() && $record->status === 'pending';
    }

    public static function canDelete($record): bool
    {
        // Hanya super_admin yang bisa delete
        return auth()->user()->hasRole('super_admin');
    }
}

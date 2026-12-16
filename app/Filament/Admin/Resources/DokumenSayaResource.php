<?php

namespace App\Filament\Admin\Resources;

use App\Models\Dokumen;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DokumenSayaResource extends Resource
{
    protected static ?string $model = Dokumen::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-document-text';

    protected static string | \UnitEnum | null $navigationGroup = 'Data Saya';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Dokumen Saya';

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Dokumen Saya';

    protected static ?string $slug = 'dokumen-saya';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('guru');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Dokumen::query()
                    ->whereHas('pegawai', function ($query) {
                        $query->where('user_id', auth()->id());
                    })
                    ->with(['pegawai', 'jenisDokumen'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('jenisDokumen.nama')
                    ->label('Jenis Dokumen')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('Nomor')
                    ->searchable()
                    ->placeholder('-')
                    ->copyable(),

                Tables\Columns\TextColumn::make('tanggal_dokumen')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('berlaku_sampai')
                    ->label('Berlaku Sampai')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('Selamanya')
                    ->description(fn ($record) => 
                        $record->berlaku_sampai && $record->berlaku_sampai->isPast() 
                            ? '⚠️ Sudah kadaluarsa' 
                            : null
                    )
                    ->color(fn ($record) => 
                        $record->berlaku_sampai && $record->berlaku_sampai->isPast() 
                            ? 'danger' 
                            : 'gray'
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
                    }),

                Tables\Columns\TextColumn::make('catatan_verifikasi')
                    ->label('Catatan')
                    ->placeholder('-')
                    ->limit(50)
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
                    ->preload()
                    ->native(false),

                Tables\Filters\SelectFilter::make('status_verifikasi')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'terverifikasi' => 'Terverifikasi',
                        'ditolak' => 'Ditolak',
                    ])
                    ->native(false),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('Unduh')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->url(fn ($record) => route('dokumen.download', $record->id))
                    ->openUrlInNewTab(),

                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada dokumen')
            ->emptyStateDescription('Dokumen Anda akan muncul di sini setelah admin mengunggahnya.')
            ->emptyStateIcon('heroicon-o-document-text');
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\DokumenSayaResource\Pages\ListDokumenSayas::route('/'),
            'view' => \App\Filament\Admin\Resources\DokumenSayaResource\Pages\ViewDokumenSaya::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('pegawai', function ($query) {
                $query->where('user_id', auth()->id());
            });
    }

    public static function canCreate(): bool
    {
        return false;
    }
}

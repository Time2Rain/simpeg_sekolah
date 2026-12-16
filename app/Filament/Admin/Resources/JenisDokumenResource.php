<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JenisDokumenResource\Pages;
use App\Models\JenisDokumen;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class JenisDokumenResource extends Resource
{
    protected static ?string $model = JenisDokumen::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-folder-open';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Jenis Dokumen';

    protected static ?string $modelLabel = 'Jenis Dokumen';

    protected static ?string $pluralModelLabel = 'Jenis Dokumen';

    protected static ?string $slug = 'jenis-dokumen';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Jenis Dokumen')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: KTP, KK, NPWP, dll'),

                        Forms\Components\Toggle::make('wajib')
                            ->label('Dokumen Wajib?')
                            ->helperText('Tandai jika dokumen ini wajib dimiliki pegawai')
                            ->default(false)
                            ->inline(false),

                        Forms\Components\Toggle::make('aktif')
                            ->label('Aktif')
                            ->helperText('Hanya jenis dokumen aktif yang bisa dipilih')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Jenis Dokumen')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\IconColumn::make('wajib')
                    ->label('Wajib')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('aktif')
                    ->label('Aktif')
                    ->sortable()
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('dokumen_count')
                    ->label('Jumlah Dokumen')
                    ->counts('dokumen')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('wajib')
                    ->label('Dokumen Wajib')
                    ->placeholder('Semua')
                    ->trueLabel('Wajib')
                    ->falseLabel('Tidak Wajib')
                    ->native(false),

                Tables\Filters\TernaryFilter::make('aktif')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif')
                    ->default(true)
                    ->native(false),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, $record) {
                        $jumlah = $record->dokumen()->count();

                        if ($jumlah > 0) {
                            Notification::make()
                                ->danger()
                                ->title('Tidak dapat menghapus')
                                ->body("Jenis dokumen ini masih digunakan oleh {$jumlah} dokumen.")
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, $records) {
                            foreach ($records as $record) {
                                if ($record->dokumen()->exists()) {
                                    Notification::make()
                                        ->danger()
                                        ->title('Tidak dapat menghapus')
                                        ->body('Beberapa jenis dokumen masih digunakan dan tidak dapat dihapus.')
                                        ->send();

                                    $action->cancel();

                                    return;
                                }
                            }
                        }),
                ]),
            ])
            ->defaultSort('nama', 'asc')
            ->emptyStateHeading('Belum ada jenis dokumen')
            ->emptyStateDescription('Tambahkan jenis dokumen yang dapat diunggah pegawai.')
            ->emptyStateIcon('heroicon-o-folder-open');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJenisDokumens::route('/'),
            'create' => Pages\CreateJenisDokumen::route('/create'),
            'edit' => Pages\EditJenisDokumen::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\StatusKepegawaianResource\Pages;
use App\Models\StatusKepegawaian;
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

class StatusKepegawaianResource extends Resource
{
    protected static ?string $model = StatusKepegawaian::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-briefcase';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Status Kepegawaian';

    protected static ?string $modelLabel = 'Status Kepegawaian';

    protected static ?string $pluralModelLabel = 'Status Kepegawaian';

    protected static ?string $slug = 'status-kepegawaian';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Status')
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pegawai')
                            ->relationship('pegawai', 'nama_lengkap')
                            ->searchable(['nama_lengkap', 'nik', 'nip'])
                            ->required()
                            ->preload()
                            ->native(false)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('jenis_status')
                            ->label('Jenis Status')
                            ->options([
                                'PNS' => 'PNS',
                                'PPPK' => 'PPPK',
                                'PTT' => 'PTT',
                                'GTT' => 'GTT',
                            ])
                            ->required()
                            ->native(false)
                            ->live()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Guru Mapel, Kepala Sekolah, Tendik, dll')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('pangkat_golongan')
                            ->label('Pangkat/Golongan')
                            ->maxLength(255)
                            ->helperText('Wajib untuk PNS, opsional untuk lainnya')
                            ->placeholder('III/a, IV/b, dll')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('nomor_sk')
                            ->label('Nomor SK')
                            ->maxLength(255)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Section::make('Periode')
                    ->schema([
                        Forms\Components\DatePicker::make('tmt')
                            ->label('TMT (Terhitung Mulai Tanggal)')
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\DatePicker::make('tmt_berakhir')
                            ->label('TMT Berakhir')
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->helperText('Untuk PPPK/PTT/GTT bila berbatas kontrak')
                            ->columnSpan(1),

                        Forms\Components\Toggle::make('is_current')
                            ->label('Status Terkini?')
                            ->helperText('Hanya satu status yang boleh aktif per pegawai')
                            ->default(true)
                            ->columnSpan(2),
                    ])
                    ->columns(2),

                Section::make('Keterangan')
                    ->schema([
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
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
                    ->weight('bold')
                    ->description(fn ($record) => $record->pegawai?->nik),

                Tables\Columns\TextColumn::make('jenis_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'PNS' => 'success',
                        'PPPK' => 'info',
                        'PTT' => 'warning',
                        'GTT' => 'warning',
                        default => 'gray',
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pangkat_golongan')
                    ->label('Pangkat/Golongan')
                    ->placeholder('Tidak ada')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tmt')
                    ->label('TMT')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tmt_berakhir')
                    ->label('Berakhir')
                    ->date('d/m/Y')
                    ->placeholder('Tidak berbatas')
                    ->sortable()
                    ->color(fn ($record) => $record->tmt_berakhir && $record->tmt_berakhir->isPast()
                        ? 'danger'
                        : null
                    ),

                Tables\Columns\IconColumn::make('is_current')
                    ->label('Terkini')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_status')
                    ->options([
                        'PNS' => 'PNS',
                        'PPPK' => 'PPPK',
                        'PTT' => 'PTT',
                        'GTT' => 'GTT',
                    ])
                    ->native(false),

                Tables\Filters\TernaryFilter::make('is_current')
                    ->label('Status Terkini')
                    ->placeholder('Semua')
                    ->trueLabel('Ya')
                    ->falseLabel('Tidak')
                    ->native(false),

                Tables\Filters\Filter::make('tmt_berakhir')
                    ->label('Kontrak Akan Berakhir')
                    ->query(fn (Builder $query): Builder => $query
                        ->whereNotNull('tmt_berakhir')
                        ->whereBetween('tmt_berakhir', [
                            now(),
                            now()->addDays(config('simpeg.peringatan_kontrak_hari', 90)),
                        ])
                    )
                    ->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tmt', 'desc')
            ->emptyStateHeading('Belum ada status kepegawaian')
            ->emptyStateDescription('Tambahkan status kepegawaian untuk pegawai.')
            ->emptyStateIcon('heroicon-o-briefcase');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStatusKepegawaians::route('/'),
            'create' => Pages\CreateStatusKepegawaian::route('/create'),
            'view' => Pages\ViewStatusKepegawaian::route('/{record}'),
            'edit' => Pages\EditStatusKepegawaian::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pegawai']);
    }
}

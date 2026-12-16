<?php

namespace App\Filament\Admin\Resources;

use App\Models\JadwalPelajaran;
use App\Filament\Admin\Resources\JadwalPelajaranResource\Pages;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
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

class JadwalPelajaranResource extends Resource
{
    protected static ?string $model = JadwalPelajaran::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | \UnitEnum | null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Jadwal Pelajaran';

    protected static ?string $modelLabel = 'Jadwal Pelajaran';

    protected static ?string $pluralModelLabel = 'Jadwal Pelajaran';

    protected static ?string $slug = 'jadwal-pelajaran';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Periode')
                    ->schema([
                        Forms\Components\TextInput::make('tahun_ajaran')
                            ->label('Tahun Ajaran')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('2026/2027')
                            ->default(config('simpeg.tahun_ajaran_aktif', '2026/2027'))
                            ->columnSpan(1),

                        Forms\Components\Select::make('semester')
                            ->label('Semester')
                            ->options([
                                'ganjil' => 'Ganjil',
                                'genap' => 'Genap',
                            ])
                            ->required()
                            ->native(false)
                            ->default(config('simpeg.semester_aktif', 'ganjil'))
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Section::make('Waktu & Tempat')
                    ->schema([
                        Forms\Components\TextInput::make('kelas')
                            ->label('Kelas')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('X IPA 1, XI IPS 2, XII MIPA 3')
                            ->columnSpan(1),

                        Forms\Components\Select::make('hari')
                            ->label('Hari')
                            ->options([
                                'senin' => 'Senin',
                                'selasa' => 'Selasa',
                                'rabu' => 'Rabu',
                                'kamis' => 'Kamis',
                                'jumat' => 'Jumat',
                                'sabtu' => 'Sabtu',
                            ])
                            ->required()
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('jam_ke')
                            ->label('Jam Ke')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(12)
                            ->placeholder('1, 2, 3, ...')
                            ->columnSpan(1),

                        Forms\Components\TimePicker::make('jam_mulai')
                            ->label('Jam Mulai')
                            ->required()
                            ->seconds(false)
                            ->native(false)
                            ->columnSpan(1),

                        Forms\Components\TimePicker::make('jam_selesai')
                            ->label('Jam Selesai')
                            ->required()
                            ->seconds(false)
                            ->native(false)
                            ->after('jam_mulai')
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('ruang')
                            ->label('Ruang')
                            ->maxLength(255)
                            ->placeholder('Lab Komputer, Ruang 101, dll')
                            ->columnSpan(1),
                    ])
                    ->columns(3),

                Section::make('Mata Pelajaran & Pengampu')
                    ->schema([
                        Forms\Components\TextInput::make('mata_pelajaran')
                            ->label('Mata Pelajaran')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Matematika, Bahasa Indonesia, Fisika, dll')
                            ->columnSpan(2),

                        Forms\Components\Select::make('pegawai_id')
                            ->label('Guru Pengampu')
                            ->relationship('pegawai', 'nama_lengkap', fn ($query) => 
                                $query->where('status_aktif', 'aktif')
                                    ->whereHas('statusSaatIni')
                            )
                            ->searchable(['nama_lengkap', 'nik'])
                            ->preload()
                            ->native(false)
                            ->helperText('Opsional, bisa dikosongkan jika belum ditentukan')
                            ->columnSpan(2),
                    ])
                    ->columns(2),

                Section::make('Publikasi')
                    ->schema([
                        Forms\Components\Select::make('status_publikasi')
                            ->label('Status Publikasi')
                            ->options([
                                'draft' => 'Draft',
                                'terbit' => 'Terbit',
                                'ditarik' => 'Ditarik',
                            ])
                            ->required()
                            ->native(false)
                            ->default('draft')
                            ->helperText('Hanya jadwal berstatus Terbit yang tampil di portal publik')
                            ->live()
                            ->columnSpan(1),

                        Forms\Components\Placeholder::make('info')
                            ->label('Informasi')
                            ->content(fn ($get) => 
                                $get('status_publikasi') === 'terbit' 
                                    ? '✅ Jadwal akan tampil di portal publik'
                                    : '⚠️ Jadwal tidak tampil di portal publik'
                            )
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahun_ajaran')
                    ->label('Tahun Ajaran')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->badge()
                    ->color(fn (string $state): string => 
                        $state === 'ganjil' ? 'info' : 'success'
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('kelas')
                    ->label('Kelas')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('hari')
                    ->label('Hari')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_ke')
                    ->label('Jam')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('jam_mulai')
                    ->label('Waktu')
                    ->formatStateUsing(fn ($record) => 
                        $record->jam_mulai->format('H:i') . ' - ' . $record->jam_selesai->format('H:i')
                    ),

                Tables\Columns\TextColumn::make('mata_pelajaran')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('pegawai.nama_bergelar')
                    ->label('Guru')
                    ->placeholder('Belum ditentukan')
                    ->searchable(['nama_lengkap'])
                    ->limit(25)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ruang')
                    ->label('Ruang')
                    ->placeholder('-')
                    ->toggleable()
                    ->limit(20),

                Tables\Columns\TextColumn::make('status_publikasi')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'terbit' => 'success',
                        'ditarik' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'terbit' => 'Terbit',
                        'ditarik' => 'Ditarik',
                        default => $state,
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tahun_ajaran')
                    ->label('Tahun Ajaran')
                    ->options(function () {
                        return JadwalPelajaran::distinct()
                            ->pluck('tahun_ajaran', 'tahun_ajaran')
                            ->toArray();
                    })
                    ->native(false),

                Tables\Filters\SelectFilter::make('semester')
                    ->options([
                        'ganjil' => 'Ganjil',
                        'genap' => 'Genap',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('kelas')
                    ->options(function () {
                        return JadwalPelajaran::distinct()
                            ->orderBy('kelas')
                            ->pluck('kelas', 'kelas')
                            ->toArray();
                    })
                    ->searchable()
                    ->native(false),

                Tables\Filters\SelectFilter::make('hari')
                    ->options([
                        'senin' => 'Senin',
                        'selasa' => 'Selasa',
                        'rabu' => 'Rabu',
                        'kamis' => 'Kamis',
                        'jumat' => 'Jumat',
                        'sabtu' => 'Sabtu',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('status_publikasi')
                    ->options([
                        'draft' => 'Draft',
                        'terbit' => 'Terbit',
                        'ditarik' => 'Ditarik',
                    ])
                    ->native(false),
            ])
            ->recordActions([
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status_publikasi' => 'terbit',
                            'diterbitkan_pada' => now(),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Jadwal Diterbitkan')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status_publikasi !== 'terbit'),

                Action::make('unpublish')
                    ->label('Tarik')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update([
                            'status_publikasi' => 'ditarik',
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->warning()
                            ->title('Jadwal Ditarik')
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status_publikasi === 'terbit'),

                ViewAction::make(),
                EditAction::make(),
                DeleteBulkAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish_bulk')
                        ->label('Terbitkan Terpilih')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->update([
                                    'status_publikasi' => 'terbit',
                                    'diterbitkan_pada' => now(),
                                ]);
                            }
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort(function ($query) {
                return $query->orderBy('hari')
                            ->orderBy('jam_ke')
                            ->orderBy('kelas');
            })
            ->emptyStateHeading('Belum ada jadwal pelajaran')
            ->emptyStateDescription('Tambahkan jadwal pelajaran untuk sekolah.')
            ->emptyStateIcon('heroicon-o-calendar-days');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwalPelajarans::route('/'),
            'create' => Pages\CreateJadwalPelajaran::route('/create'),
            'view' => Pages\ViewJadwalPelajaran::route('/{record}'),
            'edit' => Pages\EditJadwalPelajaran::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['pegawai']);
    }
}

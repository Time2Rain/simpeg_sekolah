<?php

namespace App\Filament\Admin\Resources\Pegawais\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class StatusKepegawaianRelationManager extends RelationManager
{
    protected static string $relationship = 'statusKepegawaian';

    protected static ?string $title = 'Riwayat Status Kepegawaian';

    protected static ?string $recordTitleAttribute = 'jenis_status';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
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

                Forms\Components\Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('jenis_status')
            ->columns([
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
                    ->sortable(),

                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('pangkat_golongan')
                    ->label('Pangkat/Golongan')
                    ->placeholder('Tidak ada')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tmt')
                    ->label('TMT')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tmt_berakhir')
                    ->label('Berakhir')
                    ->date('d/m/Y')
                    ->placeholder('Tidak berbatas')
                    ->sortable(),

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
            ])
            ->headerActions([
                CreateAction::make()
                    ->before(function (CreateAction $action, array $data) {
                        // Validasi: NIP wajib diisi untuk status PNS/PPPK
                        $pegawai = $this->getOwnerRecord();

                        if (in_array($data['jenis_status'] ?? null, ['PNS', 'PPPK']) && empty($pegawai->nip)) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal menyimpan')
                                ->body('NIP wajib diisi untuk status PNS/PPPK.')
                                ->send();

                            $action->halt();
                        }
                    }),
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
            ->emptyStateDescription('Tambahkan status kepegawaian untuk pegawai ini.')
            ->emptyStateIcon('heroicon-o-briefcase');
    }
}

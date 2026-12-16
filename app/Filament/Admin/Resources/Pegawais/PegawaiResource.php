<?php

namespace App\Filament\Admin\Resources\Pegawais;

use App\Filament\Admin\Resources\Pegawais\Pages\CreatePegawai;
use App\Filament\Admin\Resources\Pegawais\Pages\EditPegawai;
use App\Filament\Admin\Resources\Pegawais\Pages\ListPegawais;
use App\Filament\Admin\Resources\Pegawais\Pages\ViewPegawai;
use App\Filament\Admin\Resources\Pegawais\RelationManagers;
use App\Filament\Admin\Resources\Pegawais\Schemas\PegawaiForm;
use App\Filament\Admin\Resources\Pegawais\Schemas\PegawaiInfolist;
use App\Filament\Admin\Resources\Pegawais\Tables\PegawaisTable;
use App\Models\Pegawai;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $recordTitleAttribute = 'nama_lengkap';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Data Pegawai';

    protected static ?string $modelLabel = 'Pegawai';

    protected static ?string $pluralModelLabel = 'Data Pegawai';

    protected static ?string $slug = 'pegawai';

    public static function form(Schema $schema): Schema
    {
        return PegawaiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PegawaiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PegawaisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\StatusKepegawaianRelationManager::class,
            RelationManagers\DokumenRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPegawais::route('/'),
            'create' => CreatePegawai::route('/create'),
            'view' => ViewPegawai::route('/{record}'),
            'edit' => EditPegawai::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['statusSaatIni', 'riwayatPendidikan'])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGlobalSearchResultTitle($record): string
    {
        return $record->nama_bergelar;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['nama_lengkap', 'nik', 'nip', 'nuptk', 'email'];
    }

    public static function shouldRegisterNavigation(): bool
    {
        // Visible untuk admin & guru
        return auth()->user()->hasAnyRole([
            'super_admin',
            'admin_kepegawaian',
            'kepala_sekolah',
            'guru'
        ]);
    }

    public static function canCreate(): bool
    {
        // Hanya admin yang bisa create
        return auth()->user()->hasAnyRole([
            'super_admin',
            'admin_kepegawaian'
        ]);
    }

    public static function canEdit($record): bool
    {
        // Hanya admin yang bisa edit
        return auth()->user()->hasAnyRole([
            'super_admin',
            'admin_kepegawaian'
        ]);
    }

    public static function canDelete($record): bool
    {
        // Hanya super_admin yang bisa delete
        return auth()->user()->hasRole('super_admin');
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'NIK' => $record->nik,
            'Status' => $record->statusSaatIni?->jenis_status ?? 'Belum ada',
        ];
    }
}

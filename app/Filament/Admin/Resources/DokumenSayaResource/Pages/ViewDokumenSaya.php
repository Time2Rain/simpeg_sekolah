<?php

namespace App\Filament\Admin\Resources\DokumenSayaResource\Pages;

use App\Filament\Admin\Resources\DokumenSayaResource;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\ViewRecord;

class ViewDokumenSaya extends ViewRecord
{
    protected static string $resource = DokumenSayaResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Informasi Dokumen')
                    ->schema([
                        Components\TextEntry::make('jenisDokumen.nama')
                            ->label('Jenis Dokumen')
                            ->badge()
                            ->color('info'),

                        Components\TextEntry::make('nomor_dokumen')
                            ->label('Nomor Dokumen')
                            ->placeholder('-')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('tanggal_dokumen')
                            ->label('Tanggal Dokumen')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        Infolists\Components\TextEntry::make('berlaku_sampai')
                            ->label('Berlaku Sampai')
                            ->date('d/m/Y')
                            ->placeholder('Selamanya'),

                        Infolists\Components\TextEntry::make('status_verifikasi')
                            ->label('Status Verifikasi')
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

                        Infolists\Components\TextEntry::make('catatan_verifikasi')
                            ->label('Catatan Verifikasi')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('keterangan')
                            ->label('Keterangan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}

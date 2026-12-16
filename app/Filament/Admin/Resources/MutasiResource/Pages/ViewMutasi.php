<?php

namespace App\Filament\Admin\Resources\MutasiResource\Pages;

use App\Filament\Admin\Resources\MutasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMutasi extends ViewRecord
{
    protected static string $resource = MutasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->visible(fn ($record) => $record->status === 'draft'),
            
            Actions\Action::make('approve')
                ->label('Setujui')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->action(function ($record) {
                    \DB::transaction(function () use ($record) {
                        $record->update([
                            'status' => 'disetujui',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                        ]);

                        if ($record->jenis_mutasi === 'keluar') {
                            $record->pegawai->update([
                                'status_aktif' => 'mutasi_keluar',
                            ]);
                            $record->pegawai->statusSaatIni()?->update([
                                'is_current' => false,
                            ]);
                        }
                    });

                    \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Mutasi Disetujui')
                        ->send();
                })
                ->visible(fn ($record) => $record->status === 'draft'),

            Actions\Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function ($record) {
                    $record->update([
                        'status' => 'ditolak',
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->warning()
                        ->title('Mutasi Ditolak')
                        ->send();
                })
                ->visible(fn ($record) => $record->status === 'draft'),
        ];
    }
}

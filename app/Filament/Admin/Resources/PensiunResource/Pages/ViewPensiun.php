<?php

namespace App\Filament\Admin\Resources\PensiunResource\Pages;

use App\Filament\Admin\Resources\PensiunResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPensiun extends ViewRecord
{
    protected static string $resource = PensiunResource::class;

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

                        $record->pegawai->update([
                            'status_aktif' => 'pensiun',
                        ]);

                        $record->pegawai->statusSaatIni()?->update([
                            'is_current' => false,
                        ]);
                    });

                    \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Pensiun Disetujui')
                        ->body('Status pegawai telah diperbarui menjadi pensiun.')
                        ->send();
                })
                ->visible(fn ($record) => $record->status === 'draft'),
        ];
    }
}

<?php

namespace App\Filament\Admin\Pages\RekapPegawai;

use App\Models\Pegawai;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\Reactive;

class RekapStats extends BaseWidget
{
    #[Reactive]
    public ?array $filters = [];

    protected function getStats(): array
    {
        $query = Pegawai::query();

        // Apply same filters as main table
        if (!empty($this->filters['status_aktif'])) {
            $query->whereIn('status_aktif', $this->filters['status_aktif']);
        }

        if (!empty($this->filters['jenis_kelamin'])) {
            $query->whereIn('jenis_kelamin', $this->filters['jenis_kelamin']);
        }

        $total = $query->count();

        // Count by status kepegawaian
        $queryByStatus = clone $query;
        
        $pns = (clone $queryByStatus)->whereHas('statusSaatIni', function ($q) {
            $q->where('jenis_status', 'PNS');
        })->count();

        $pppk = (clone $queryByStatus)->whereHas('statusSaatIni', function ($q) {
            $q->where('jenis_status', 'PPPK');
        })->count();

        $ptt = (clone $queryByStatus)->whereHas('statusSaatIni', function ($q) {
            $q->where('jenis_status', 'PTT');
        })->count();

        $gtt = (clone $queryByStatus)->whereHas('statusSaatIni', function ($q) {
            $q->where('jenis_status', 'GTT');
        })->count();

        // Count by gender
        $lakiLaki = (clone $query)->where('jenis_kelamin', 'L')->count();
        $perempuan = (clone $query)->where('jenis_kelamin', 'P')->count();

        return [
            Stat::make('Total', $total)
                ->description('Total pegawai sesuai filter')
                ->color('primary'),
            
            Stat::make('PNS', $pns)
                ->description(($total > 0 ? round(($pns / $total) * 100, 1) : 0) . '%')
                ->color('success'),
            
            Stat::make('PPPK', $pppk)
                ->description(($total > 0 ? round(($pppk / $total) * 100, 1) : 0) . '%')
                ->color('info'),
            
            Stat::make('PTT/GTT', $ptt + $gtt)
                ->description("PTT: {$ptt} | GTT: {$gtt}")
                ->color('warning'),
            
            Stat::make('Laki-laki', $lakiLaki)
                ->description(($total > 0 ? round(($lakiLaki / $total) * 100, 1) : 0) . '%')
                ->color('info'),
            
            Stat::make('Perempuan', $perempuan)
                ->description(($total > 0 ? round(($perempuan / $total) * 100, 1) : 0) . '%')
                ->color('danger'),
        ];
    }
}

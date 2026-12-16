<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pegawai;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PegawaiStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPegawai = Pegawai::where('status_aktif', 'aktif')->count();
        
        $pns = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni', function ($query) {
                $query->where('jenis_status', 'PNS');
            })->count();
        
        $pppk = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni', function ($query) {
                $query->where('jenis_status', 'PPPK');
            })->count();
        
        $ptt = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni', function ($query) {
                $query->where('jenis_status', 'PTT');
            })->count();
        
        $gtt = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni', function ($query) {
                $query->where('jenis_status', 'GTT');
            })->count();

        $lakiLaki = Pegawai::where('status_aktif', 'aktif')
            ->where('jenis_kelamin', 'L')->count();
        
        $perempuan = Pegawai::where('status_aktif', 'aktif')
            ->where('jenis_kelamin', 'P')->count();

        return [
            Stat::make('Total Pegawai Aktif', $totalPegawai)
                ->description('Pegawai dengan status aktif')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
            
            Stat::make('PNS', $pns)
                ->description('Pegawai Negeri Sipil')
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('success'),
            
            Stat::make('PPPK', $pppk)
                ->description('Pegawai Pemerintah dengan Perjanjian Kerja')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('info'),
            
            Stat::make('PTT / GTT', $ptt + $gtt)
                ->description("PTT: {$ptt} | GTT: {$gtt}")
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),
            
            Stat::make('Laki-laki', $lakiLaki)
                ->description(round($totalPegawai > 0 ? ($lakiLaki / $totalPegawai) * 100 : 0, 1) . '% dari total')
                ->descriptionIcon('heroicon-o-user')
                ->color('info'),
            
            Stat::make('Perempuan', $perempuan)
                ->description(round($totalPegawai > 0 ? ($perempuan / $totalPegawai) * 100 : 0, 1) . '% dari total')
                ->descriptionIcon('heroicon-o-user')
                ->color('danger'),
        ];
    }
}

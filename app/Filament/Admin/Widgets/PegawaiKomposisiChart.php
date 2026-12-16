<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pegawai;
use Filament\Widgets\ChartWidget;

class PegawaiKomposisiChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Komposisi Pegawai Berdasarkan Status';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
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

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pegawai',
                    'data' => [$pns, $pppk, $ptt, $gtt],
                    'backgroundColor' => [
                        'rgb(34, 197, 94)',   // success - PNS
                        'rgb(59, 130, 246)',   // info - PPPK
                        'rgb(251, 146, 60)',   // warning - PTT
                        'rgb(251, 191, 36)',   // amber - GTT
                    ],
                ],
            ],
            'labels' => ['PNS', 'PPPK', 'PTT', 'GTT'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'maintainAspectRatio' => false,
        ];
    }
}

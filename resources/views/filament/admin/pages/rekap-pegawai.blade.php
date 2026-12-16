<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Filter Laporan
        </x-slot>
        
        <x-slot name="description">
            Pilih filter untuk menampilkan rekap pegawai sesuai kriteria yang diinginkan.
        </x-slot>

        <form wire:submit="$refresh">
            {{ $this->form }}
            
            <x-filament::button type="submit" class="mt-4">
                Tampilkan Rekap
            </x-filament::button>
        </form>
    </x-filament::section>

    <x-filament::section class="mt-6">
        <x-slot name="heading">
            Hasil Rekap
        </x-slot>

        {{ $this->table }}
    </x-filament::section>
</x-filament-panels::page>

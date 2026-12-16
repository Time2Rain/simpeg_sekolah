<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Filter DUK
        </x-slot>
        
        <x-slot name="description">
            Daftar Urut Kepangkatan (DUK) disusun berdasarkan: Status → Pangkat/Golongan → TMT → Usia
        </x-slot>

        <form wire:submit="$refresh">
            {{ $this->form }}
            
            <x-filament::button type="submit" class="mt-4">
                Tampilkan DUK
            </x-filament::button>
        </form>
    </x-filament::section>

    <x-filament::section class="mt-6">
        <x-slot name="heading">
            Daftar Urut Kepangkatan
        </x-slot>

        <x-slot name="description">
            Urutan: PNS → PPPK → PTT → GTT, kemudian berdasarkan Pangkat/Golongan tertinggi, TMT terlama, dan Usia tertua
        </x-slot>

        {{ $this->table }}
    </x-filament::section>
</x-filament-panels::page>

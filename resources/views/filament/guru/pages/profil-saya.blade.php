<x-filament-panels::page>
    @if($pegawai)
        {{ $this->profilInfolist }}
    @else
        <x-filament::section>
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Data Pegawai Tidak Ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Akun Anda belum terhubung dengan data pegawai. Silakan hubungi admin.</p>
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>

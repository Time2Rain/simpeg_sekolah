<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-4">
            @if($this->getData()['has_guru'])
                <div class="flex items-start gap-4">
                    @if($this->getData()['foto'])
                        <img src="{{ Storage::url($this->getData()['foto']) }}" 
                             alt="Foto Profil" 
                             class="w-24 h-24 rounded-full object-cover border-2 border-gray-200">
                    @else
                        <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                            {{ $this->getData()['nama'] }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            NIP: {{ $this->getData()['nip'] }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['email'] }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Jenis Kelamin</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['jenis_kelamin'] }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Tempat, Tanggal Lahir</span>
                            <p class="text-sm text-gray-900 dark:text-white">
                                {{ $this->getData()['tempat_lahir'] }}, {{ $this->getData()['tanggal_lahir'] }}
                            </p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">No. Telepon</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['no_telepon'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Kepegawaian</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['status_kepegawaian'] }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Jabatan</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['jabatan'] }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Golongan</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['golongan'] }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">TMT Pengangkatan</span>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $this->getData()['tmt_pengangkatan'] ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500 dark:text-gray-400">Data guru belum tersedia</p>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

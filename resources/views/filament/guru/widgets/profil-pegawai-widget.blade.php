<x-filament-widgets::widget>
    @php
        $pegawai = $this->getPegawai();
    @endphp

    @if($pegawai)
        <x-filament::section>
            <x-slot name="heading">
                Profil Pegawai
            </x-slot>

            <x-slot name="description">
                Informasi data kepegawaian Anda
            </x-slot>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-semibold">{{ $pegawai->nama_bergelar }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">NIK</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->nik }}</p>
                    </div>

                    @if($pegawai->nip)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">NIP</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->nip }}</p>
                    </div>
                    @endif

                    @if($pegawai->nuptk)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">NUPTK</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->nuptk }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Tempat, Tanggal Lahir</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->tempat_lahir }}, {{ $pegawai->tanggal_lahir->format('d/m/Y') }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Usia</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->usia }} tahun</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @if($pegawai->statusSaatIni)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Status Kepegawaian</label>
                        <p class="mt-1">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset
                                {{ $pegawai->statusSaatIni->jenis_status === 'PNS' ? 'bg-green-50 text-green-700 ring-green-600/20' : '' }}
                                {{ $pegawai->statusSaatIni->jenis_status === 'PPPK' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : '' }}
                                {{ in_array($pegawai->statusSaatIni->jenis_status, ['PTT', 'GTT']) ? 'bg-yellow-50 text-yellow-700 ring-yellow-600/20' : '' }}">
                                {{ $pegawai->statusSaatIni->jenis_status }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->statusSaatIni->jabatan }}</p>
                    </div>

                    @if($pegawai->statusSaatIni->pangkat_golongan)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Pangkat/Golongan</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->statusSaatIni->pangkat_golongan }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">TMT</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->statusSaatIni->tmt->format('d/m/Y') }}</p>
                    </div>

                    @if($pegawai->statusSaatIni->tmt_berakhir)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">TMT Berakhir</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->statusSaatIni->tmt_berakhir->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @endif

                    @if($pegawai->riwayatPendidikanTerakhir)
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Pendidikan Terakhir</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $pegawai->riwayatPendidikanTerakhir->jenjang }} - {{ $pegawai->riwayatPendidikanTerakhir->jurusan }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $pegawai->riwayatPendidikanTerakhir->institusi }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->email ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">No. HP</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $pegawai->no_hp ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </x-filament::section>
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
</x-filament-widgets::widget>

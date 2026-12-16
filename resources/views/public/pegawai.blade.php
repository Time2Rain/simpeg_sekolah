@extends('layouts.public')

@section('title', 'Data Pegawai')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Data Pegawai</h1>
        <p class="text-xl text-blue-100">Daftar pegawai aktif di sekolah kami</p>
    </div>
</section>

<!-- Filter & Search -->
<section class="py-8 bg-white shadow-sm">
    <div class="container mx-auto px-4">
        <form method="GET" action="{{ route('public.pegawai') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="Cari nama atau NIP..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i> Cari
            </button>
            @if(request()->hasAny(['search', 'status', 'jabatan']))
            <a href="{{ route('public.pegawai') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                <i class="fas fa-times mr-2"></i> Reset
            </a>
            @endif
        </form>
    </div>
</section>

<!-- Pegawai Table -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        @if($pegawai->count() > 0)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">NIP</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Lengkap</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Jabatan</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Golongan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($pegawai as $index => $p)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $pegawai->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $p->nip ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($p->foto)
                                    <img src="{{ Storage::url($p->foto) }}" alt="{{ $p->nama_lengkap }}" 
                                         class="w-10 h-10 rounded-full object-cover mr-3">
                                    @else
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    @endif
                                    <span class="font-medium text-gray-900">{{ $p->nama_bergelar }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $p->statusSaatIni->jenis_status ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $p->statusSaatIni->jabatan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $p->statusSaatIni->pangkat_golongan ?? '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $pegawai->links() }}
            </div>
        </div>
        @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Data</h3>
            <p class="text-gray-500">Belum ada data pegawai yang ditampilkan</p>
        </div>
        @endif
    </div>
</section>
@endsection

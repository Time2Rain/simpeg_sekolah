@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Selamat Datang di SIMPEG SMK Negeri 1 Air Gegas
            </h1>
            <p class="text-xl mb-8 text-blue-100">
                Sistem Informasi Manajemen Pegawai yang Modern, Efisien, dan Terintegrasi
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('public.pegawai') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                    <i class="fas fa-users mr-2"></i> Lihat Data Pegawai
                </a>
                <a href="{{ route('public.profil') }}" class="bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-800 transition border-2 border-white">
                    <i class="fas fa-info-circle mr-2"></i> Profil Sekolah
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Total Pegawai -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-8 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-2">Total Pegawai</p>
                        <h3 class="text-4xl font-bold">{{ $totalPegawai }}</h3>
                        <p class="text-blue-100 text-sm mt-2">Pegawai Aktif</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-6">
                        <i class="fas fa-users text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Guru -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-8 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-2">Total Guru</p>
                        <h3 class="text-4xl font-bold">{{ $totalGuru }}</h3>
                        <p class="text-green-100 text-sm mt-2">Tenaga Pengajar</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-6">
                        <i class="fas fa-chalkboard-teacher text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Berita -->
@if($latestBerita->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Berita Terbaru</h2>
            <p class="text-gray-600">Informasi dan berita seputar sekolah</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestBerita as $berita)
            <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                @if($berita->gambar_utama)
                <img src="{{ Storage::url($berita->gambar_utama) }}" alt="{{ $berita->judul }}" class="w-full h-48 object-cover">
                @else
                <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                    <i class="fas fa-newspaper text-6xl text-blue-400"></i>
                </div>
                @endif

                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ $berita->tanggal_publikasi->format('d M Y') }}
                        @if($berita->kategoriBerita)
                        <span class="mx-2">•</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">{{ $berita->kategoriBerita->nama }}</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                        {{ $berita->judul }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ strip_tags($berita->konten) }}
                    </p>
                    <a href="{{ route('public.berita.show', $berita->slug) }}" class="text-blue-600 font-semibold hover:text-blue-700">
                        Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('public.berita') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Lihat Semua Berita <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Latest Galeri -->
@if($latestGaleri->count() > 0)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Terbaru</h2>
            <p class="text-gray-600">Dokumentasi kegiatan sekolah</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($latestGaleri as $galeri)
            <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition cursor-pointer">
                @if($galeri->tipe === 'foto' && $galeri->file_path)
                <img src="{{ Storage::url($galeri->file_path) }}" alt="{{ $galeri->judul }}" class="w-full h-40 object-cover group-hover:scale-110 transition duration-300">
                @elseif($galeri->tipe === 'video')
                <div class="w-full h-40 bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center">
                    <i class="fas fa-play-circle text-6xl text-white"></i>
                </div>
                @else
                <div class="w-full h-40 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                    <i class="fas fa-image text-4xl text-gray-400"></i>
                </div>
                @endif
                
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition flex items-center justify-center">
                    <p class="text-white text-sm font-semibold opacity-0 group-hover:opacity-100 transition text-center px-2">
                        {{ $galeri->judul }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('public.galeri') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Lihat Semua Galeri <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Features -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
            <p class="text-gray-600">Kemudahan dalam pengelolaan data kepegawaian</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-database text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Data Terintegrasi</h3>
                <p class="text-gray-600 text-sm">Semua data pegawai tersimpan dalam satu sistem terpadu</p>
            </div>

            <div class="text-center">
                <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl text-green-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Aman & Terpercaya</h3>
                <p class="text-gray-600 text-sm">Keamanan data dijamin dengan enkripsi dan backup otomatis</p>
            </div>

            <div class="text-center">
                <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Laporan Real-time</h3>
                <p class="text-gray-600 text-sm">Generate laporan kapan saja dengan data terkini</p>
            </div>

            <div class="text-center">
                <div class="bg-orange-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-mobile-alt text-3xl text-orange-600"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Akses Mobile</h3>
                <p class="text-gray-600 text-sm">Akses dari mana saja melalui smartphone atau tablet</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Butuh Informasi Lebih Lanjut?</h2>
        <p class="text-xl text-blue-100 mb-8">Hubungi kami untuk informasi lebih detail tentang SIMPEG SMK Negeri 1 Air Gegas</p>
        <a href="{{ route('public.kontak') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
            <i class="fas fa-envelope mr-2"></i> Hubungi Kami
        </a>
    </div>
</section>
@endsection

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

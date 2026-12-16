@extends('layouts.public')

@section('title', 'Berita')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Berita & Informasi</h1>
        <p class="text-xl text-blue-100">Informasi terkini seputar sekolah</p>
    </div>
</section>

<!-- Search -->
<section class="py-8 bg-white shadow-sm">
    <div class="container mx-auto px-4">
        <form method="GET" action="{{ route('public.berita') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="Cari berita..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i> Cari
            </button>
        </form>
    </div>
</section>

<!-- Berita Grid -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        @if($berita->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($berita as $item)
            <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                @if($item->gambar_sampul)
                <img src="{{ Storage::url($item->gambar_sampul) }}" alt="{{ $item->judul }}" class="w-full h-48 object-cover">
                @else
                <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                    <i class="fas fa-newspaper text-6xl text-blue-400"></i>
                </div>
                @endif

                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        {{ $item->diterbitkan_pada->format('d M Y') }}
                        @if($item->kategori)
                        <span class="mx-2">•</span>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">
                            {{ $item->kategori }}
                        </span>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ $item->ringkasan ?? strip_tags($item->isi) }}
                    </p>
                    <div class="flex items-center justify-between">
                        <a href="{{ route('public.berita.show', $item->slug) }}" 
                           class="text-blue-600 font-semibold hover:text-blue-700 inline-flex items-center">
                            Baca Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $berita->links() }}
        </div>
        @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-newspaper text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Berita</h3>
            <p class="text-gray-500">Belum ada berita yang dipublikasikan</p>
        </div>
        @endif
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

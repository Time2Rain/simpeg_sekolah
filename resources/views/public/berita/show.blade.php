@extends('layouts.public')

@section('title', $berita->judul)
@section('meta_description', strip_tags(substr($berita->konten, 0, 160)))

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            @if($berita->kategoriBerita)
            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold mb-4 inline-block">
                {{ $berita->kategoriBerita->nama }}
            </span>
            @endif
            <h1 class="text-4xl font-bold mb-4">{{ $berita->judul }}</h1>
            <div class="flex items-center text-blue-100 space-x-6">
                <div class="flex items-center">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ $berita->tanggal_publikasi->format('d F Y') }}
                </div>
                @if($berita->penulis)
                <div class="flex items-center">
                    <i class="fas fa-user mr-2"></i>
                    {{ $berita->penulis->name }}
                </div>
                @endif
                <div class="flex items-center">
                    <i class="fas fa-eye mr-2"></i>
                    {{ $berita->views }} views
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Content -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <article class="bg-white rounded-xl shadow-lg overflow-hidden">
                @if($berita->gambar_utama)
                <img src="{{ Storage::url($berita->gambar_utama) }}" alt="{{ $berita->judul }}" 
                     class="w-full h-96 object-cover">
                @endif

                <div class="p-8">
                    <div class="prose prose-lg max-w-none">
                        {!! $berita->konten !!}
                    </div>

                    @if($berita->tags && count($berita->tags) > 0)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Tags:</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($berita->tags as $tag)
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                #{{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </article>

            <!-- Related Berita -->
            @if($relatedBerita->count() > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Berita Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedBerita as $related)
                    <article class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                        @if($related->gambar_utama)
                        <img src="{{ Storage::url($related->gambar_utama) }}" alt="{{ $related->judul }}" 
                             class="w-full h-40 object-cover">
                        @else
                        <div class="w-full h-40 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                            <i class="fas fa-newspaper text-4xl text-blue-400"></i>
                        </div>
                        @endif

                        <div class="p-4">
                            <p class="text-sm text-gray-500 mb-2">
                                {{ $related->tanggal_publikasi->format('d M Y') }}
                            </p>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                                {{ $related->judul }}
                            </h3>
                            <a href="{{ route('public.berita.show', $related->slug) }}" 
                               class="text-blue-600 font-semibold hover:text-blue-700 text-sm">
                                Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Back Button -->
            <div class="mt-8 text-center">
                <a href="{{ route('public.berita') }}" 
                   class="inline-block bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Berita
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .prose img {
        max-width: 100%;
        height: auto;
        border-radius: 0.5rem;
        margin: 1.5rem 0;
    }
    .prose p {
        margin-bottom: 1rem;
        line-height: 1.8;
    }
    .prose h2, .prose h3 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush

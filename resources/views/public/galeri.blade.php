@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Galeri</h1>
        <p class="text-xl text-blue-100">Dokumentasi kegiatan dan momen berharga di sekolah</p>
    </div>
</section>

<!-- Filter -->
<section class="py-8 bg-white shadow-sm">
    <div class="container mx-auto px-4">
        <form method="GET" action="{{ route('public.galeri') }}" class="flex flex-wrap gap-4">
            <select name="kategori" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                <option value="Kegiatan" {{ request('kategori') === 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                <option value="Prestasi" {{ request('kategori') === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                <option value="Fasilitas" {{ request('kategori') === 'Fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                <option value="Ekstrakurikuler" {{ request('kategori') === 'Ekstrakurikuler' ? 'selected' : '' }}>Ekstrakurikuler</option>
                <option value="Acara" {{ request('kategori') === 'Acara' ? 'selected' : '' }}>Acara</option>
                <option value="Lainnya" {{ request('kategori') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-filter mr-2"></i> Filter
            </button>
            @if(request()->hasAny(['kategori']))
            <a href="{{ route('public.galeri') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                <i class="fas fa-times mr-2"></i> Reset
            </a>
            @endif
        </form>
    </div>
</section>

<!-- Galeri Grid -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        @if($galeri->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($galeri as $item)
            <div class="group relative bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                @if($item->file)
                <img src="{{ Storage::url($item->file) }}" alt="{{ $item->judul }}" 
                     class="w-full h-64 object-cover group-hover:scale-110 transition duration-300">
                @else
                <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                    <i class="fas fa-image text-6xl text-gray-400"></i>
                </div>
                @endif
                
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex flex-col justify-end p-4">
                    <h3 class="text-white font-bold text-lg mb-1">{{ $item->judul }}</h3>
                    @if($item->deskripsi)
                    <p class="text-white text-sm opacity-90">{{ Str::limit($item->deskripsi, 60) }}</p>
                    @endif
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-white text-xs">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            {{ $item->tanggal_kegiatan->format('d M Y') }}
                        </span>
                        @if($item->kategori)
                        <span class="bg-white bg-opacity-20 text-white text-xs px-2 py-1 rounded">
                            {{ $item->kategori }}
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Category Badge -->
                <div class="absolute top-3 right-3">
                    <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs font-semibold">
                        <i class="fas fa-image mr-1"></i> Foto
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $galeri->links() }}
        </div>
        @else
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <i class="fas fa-images text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Galeri</h3>
            <p class="text-gray-500">Belum ada foto atau video yang dipublikasikan</p>
        </div>
        @endif
    </div>
</section>
@endsection

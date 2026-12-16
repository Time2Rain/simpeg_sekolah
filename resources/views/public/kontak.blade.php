@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl text-blue-100">Informasi kontak dan lokasi sekolah</p>
    </div>
</section>

<!-- Contact Info -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <!-- Alamat -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Alamat</h3>
                <p class="text-gray-600">
                    Jl. Pendidikan No. 123<br>
                    Jakarta Selatan, DKI Jakarta<br>
                    Indonesia 12345
                </p>
            </div>

            <!-- Telepon -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Telepon</h3>
                <p class="text-gray-600">
                    <strong>Phone:</strong> (021) 123-4567<br>
                    <strong>Fax:</strong> (021) 123-4568<br>
                    <strong>WhatsApp:</strong> +62 812-3456-7890
                </p>
            </div>

            <!-- Email -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Email</h3>
                <p class="text-gray-600">
                    <strong>Umum:</strong> info@sekolah.sch.id<br>
                    <strong>Admin:</strong> admin@sekolah.sch.id<br>
                    <strong>Kepala Sekolah:</strong> kepsek@sekolah.sch.id
                </p>
            </div>
        </div>

        <!-- Social Media -->
        @if($mediaSosial->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Media Sosial</h3>
            <div class="flex flex-wrap justify-center gap-4">
                @foreach($mediaSosial as $media)
                <a href="{{ $media->url }}" target="_blank" 
                   class="bg-gray-100 hover:bg-blue-500 hover:text-white text-gray-700 px-6 py-3 rounded-lg font-semibold transition flex items-center">
                    <i class="fas fa-{{ strtolower($media->platform) }} text-xl mr-3"></i>
                    {{ $media->platform }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Map (Placeholder) -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mt-8">
            <div class="bg-gray-200 h-96 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-map-marked-alt text-6xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Map Placeholder</p>
                    <p class="text-gray-500 text-sm mt-2">Integrasi Google Maps dapat ditambahkan di sini</p>
                </div>
            </div>
        </div>

        <!-- Office Hours -->
        <div class="bg-white rounded-xl shadow-lg p-8 mt-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Jam Operasional</h3>
            <div class="max-w-2xl mx-auto">
                <div class="space-y-4">
                    <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                        <span class="font-semibold text-gray-700">Senin - Jumat</span>
                        <span class="text-gray-600">07:00 - 16:00 WIB</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                        <span class="font-semibold text-gray-700">Sabtu</span>
                        <span class="text-gray-600">07:00 - 12:00 WIB</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-700">Minggu & Libur Nasional</span>
                        <span class="text-red-600 font-semibold">Tutup</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-12">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl p-8 text-white">
                <h3 class="text-2xl font-bold mb-4">Butuh Bantuan?</h3>
                <p class="text-blue-100 mb-6">Tim kami siap membantu Anda. Jangan ragu untuk menghubungi kami!</p>
                <a href="mailto:info@sekolah.sch.id" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Email
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

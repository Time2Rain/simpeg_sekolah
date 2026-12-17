@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold mb-4">Profil Sekolah</h1>
        <p class="text-xl text-blue-100">Informasi lengkap tentang sekolah kami</p>
    </div>
</section>

<!-- Statistics Overview -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Total Pegawai -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-8 text-white text-center">
                <i class="fas fa-users text-5xl mb-4"></i>
                <h3 class="text-4xl font-bold mb-2">{{ $totalPegawai }}</h3>
                <p class="text-blue-100">Total Pegawai Aktif</p>
            </div>

            <!-- Pegawai by Status -->
            <div class="bg-white rounded-xl p-8 shadow-lg">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Berdasarkan Status</h3>
                <div class="space-y-4">
                    @forelse($pegawaiByStatus as $status)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">{{ $status->nama }}</span>
                        <span class="font-bold text-blue-600">{{ $status->total }}</span>
                    </div>
                    @empty
                    <p class="text-gray-400 text-center">Belum ada data</p>
                    @endforelse
                </div>
            </div>

            <!-- Pegawai by Golongan -->
            <div class="bg-white rounded-xl p-8 shadow-lg">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Berdasarkan Golongan</h3>
                <div class="space-y-4">
                    @forelse($pegawaiByGolongan as $gol)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">{{ $gol->nama }}</span>
                        <span class="font-bold text-green-600">{{ $gol->total }}</span>
                    </div>
                    @empty
                    <p class="text-gray-400 text-center">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-xl p-8 shadow-lg">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang Kami</h2>
                <div class="prose prose-lg">
                    <p class="text-gray-600 mb-4">
                        SIMPEG SMK Negeri 1 Air Gegas adalah sistem informasi manajemen pegawai yang dikembangkan untuk memudahkan 
                        pengelolaan data kepegawaian di lingkungan sekolah. Sistem ini dirancang dengan teknologi modern 
                        dan user-friendly untuk meningkatkan efisiensi administrasi kepegawaian.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Dengan SIMPEG SMK Negeri 1 Air Gegas, semua data pegawai mulai dari data pribadi, riwayat pendidikan, 
                        riwayat jabatan, hingga dokumen-dokumen penting dapat dikelola dengan mudah dan aman.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Visi</h3>
                        <p class="text-gray-600">
                            Menjadi sekolah unggul yang menghasilkan generasi berkualitas, berakhlak mulia, 
                            dan berdaya saing global.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Misi</h3>
                        <ul class="text-gray-600 space-y-2">
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Memberikan pendidikan berkualitas</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Mengembangkan karakter siswa</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i> Meningkatkan kompetensi tenaga pendidik</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

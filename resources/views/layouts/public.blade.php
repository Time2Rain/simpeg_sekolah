<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Sistem Informasi Manajemen Pegawai SMK Negeri 1 Air Gegas')">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    
    <title>@yield('title', 'SIMPEG SMK Negeri 1 Air Gegas') - Sistem Informasi Manajemen Pegawai</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Logo & Title -->
                <a href="{{ route('public.home') }}" class="flex items-center space-x-4 hover:opacity-80 transition">
                    <img src="{{ asset('images/smk1ag.png') }}" alt="Logo SMK Negeri 1 Air Gegas" class="w-12 h-12 object-contain">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">SIMPEG SMK Negeri 1 Air Gegas</h1>
                        <p class="text-sm text-gray-600">Sistem Informasi Manajemen Pegawai</p>
                    </div>
                </a>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ route('public.home') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.home') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('public.profil') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.profil') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-info-circle mr-1"></i> Profil
                    </a>
                    <a href="{{ route('public.pegawai') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.pegawai') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-users mr-1"></i> Pegawai
                    </a>
                    <a href="{{ route('public.berita') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.berita*') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-newspaper mr-1"></i> Berita
                    </a>
                    <a href="{{ route('public.galeri') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.galeri') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-images mr-1"></i> Galeri
                    </a>
                    <a href="{{ route('public.kontak') }}" class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.kontak') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-envelope mr-1"></i> Kontak
                    </a>
                </nav>

                <!-- Login Button -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/admin') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ url('/admin/login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    @endauth
                    
                    <!-- Mobile Menu Toggle -->
                    <button id="mobile-menu-toggle" class="md:hidden text-gray-700">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <nav id="mobile-menu" class="hidden md:hidden pb-4 space-y-2">
                <a href="{{ route('public.home') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.home') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-home mr-2"></i> Beranda
                </a>
                <a href="{{ route('public.profil') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.profil') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-info-circle mr-2"></i> Profil
                </a>
                <a href="{{ route('public.pegawai') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.pegawai') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-users mr-2"></i> Pegawai
                </a>
                <a href="{{ route('public.berita') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.berita*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-newspaper mr-2"></i> Berita
                </a>
                <a href="{{ route('public.galeri') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.galeri') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-images mr-2"></i> Galeri
                </a>
                <a href="{{ route('public.kontak') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded {{ request()->routeIs('public.kontak') ? 'bg-blue-50 text-blue-600' : '' }}">
                    <i class="fas fa-envelope mr-2"></i> Kontak
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('images/smk1ag.png') }}" alt="Logo SMK Negeri 1 Air Gegas" class="w-10 h-10 object-contain">
                        <h3 class="text-lg font-bold">SIMPEG SMK Negeri 1 Air Gegas</h3>
                    </div>
                    <p class="text-gray-400">
                        Sistem Informasi Manajemen Pegawai Sekolah untuk pengelolaan data kepegawaian yang efektif dan efisien.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Link Cepat</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('public.home') }}" class="hover:text-white"><i class="fas fa-chevron-right text-xs mr-2"></i> Beranda</a></li>
                        <li><a href="{{ route('public.profil') }}" class="hover:text-white"><i class="fas fa-chevron-right text-xs mr-2"></i> Profil</a></li>
                        <li><a href="{{ route('public.pegawai') }}" class="hover:text-white"><i class="fas fa-chevron-right text-xs mr-2"></i> Data Pegawai</a></li>
                        <li><a href="{{ route('public.berita') }}" class="hover:text-white"><i class="fas fa-chevron-right text-xs mr-2"></i> Berita</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Alamat Sekolah</li>
                        <li><i class="fas fa-phone mr-2"></i> (021) 123-4567</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@sekolah.sch.id</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} SIMPEG SMK Negeri 1 Air Gegas. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>

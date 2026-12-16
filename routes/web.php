<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Dokumen;
use App\Http\Controllers\PublicController;

// Public Routes - Portal Publik
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'index')->name('public.home');
    Route::get('/profil', 'profil')->name('public.profil');
    Route::get('/pegawai', 'pegawai')->name('public.pegawai');
    Route::get('/berita', 'berita')->name('public.berita');
    Route::get('/berita/{slug}', 'beritaShow')->name('public.berita.show');
    Route::get('/galeri', 'galeri')->name('public.galeri');
    Route::get('/kontak', 'kontak')->name('public.kontak');
});

// Route untuk download dokumen (harus authenticated dan authorized)
Route::middleware(['auth'])->group(function () {
    Route::get('/dokumen/{dokumen}/download', function (Dokumen $dokumen) {
        // Policy akan diterapkan nanti untuk authorization
        // Untuk sementara, pastikan user bisa akses dokumen
        
        if (!Storage::disk('private')->exists($dokumen->file)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('private')->download(
            $dokumen->file,
            basename($dokumen->file)
        );
    })->name('dokumen.download');
});

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas Usia Pensiun (BUP)
    |--------------------------------------------------------------------------
    |
    | Usia pensiun default untuk pegawai dalam tahun.
    | Dapat disesuaikan berdasarkan peraturan yang berlaku.
    |
    */

    'bup_tahun' => env('SIMPEG_BUP_TAHUN', 58),

    /*
    |--------------------------------------------------------------------------
    | Peringatan Pensiun
    |--------------------------------------------------------------------------
    |
    | Berapa bulan sebelum pensiun pegawai ditampilkan di dashboard.
    |
    */

    'peringatan_pensiun_bulan' => env('SIMPEG_PERINGATAN_PENSIUN_BULAN', 12),

    /*
    |--------------------------------------------------------------------------
    | Peringatan Kontrak Berakhir
    |--------------------------------------------------------------------------
    |
    | Berapa hari sebelum kontrak berakhir ditampilkan di dashboard.
    |
    */

    'peringatan_kontrak_hari' => env('SIMPEG_PERINGATAN_KONTRAK_HARI', 90),

    /*
    |--------------------------------------------------------------------------
    | Ukuran File Upload
    |--------------------------------------------------------------------------
    |
    | Maksimal ukuran file dalam KB.
    |
    */

    'max_file_size' => [
        'dokumen' => env('SIMPEG_MAX_DOKUMEN_KB', 2048), // 2 MB
        'foto_pegawai' => env('SIMPEG_MAX_FOTO_PEGAWAI_KB', 1024), // 1 MB
        'galeri' => env('SIMPEG_MAX_GALERI_KB', 5120), // 5 MB
    ],

    /*
    |--------------------------------------------------------------------------
    | Format Tanggal
    |--------------------------------------------------------------------------
    |
    | Format tanggal yang digunakan di seluruh aplikasi.
    |
    */

    'format_tanggal' => 'd/m/Y',
    'format_tanggal_waktu' => 'd/m/Y H:i',

    /*
    |--------------------------------------------------------------------------
    | Tahun Ajaran Aktif
    |--------------------------------------------------------------------------
    |
    | Tahun ajaran yang sedang berjalan (akan digunakan sebagai default).
    |
    */

    'tahun_ajaran_aktif' => env('SIMPEG_TAHUN_AJARAN_AKTIF', '2026/2027'),
    'semester_aktif' => env('SIMPEG_SEMESTER_AKTIF', 'ganjil'),

];

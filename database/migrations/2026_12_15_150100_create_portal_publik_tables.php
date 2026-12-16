<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran'); // Contoh: 2026/2027
            $table->enum('semester', ['ganjil', 'genap']);
            $table->string('kelas'); // Contoh: X IPA 1
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']);
            $table->integer('jam_ke')->unsigned();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('mata_pelajaran');
            $table->unsignedBigInteger('pegawai_id')->nullable();
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->nullOnDelete();
            $table->string('ruang')->nullable();
            $table->enum('status_publikasi', ['draft', 'terbit', 'ditarik'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->timestamps();

            $table->index(['tahun_ajaran', 'semester', 'status_publikasi']);
            $table->index(['kelas', 'hari', 'jam_ke']);
        });

        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan');
            $table->longText('isi');
            $table->string('gambar_sampul')->nullable();
            $table->string('kategori')->nullable(); // Pengumuman, Kegiatan, Prestasi
            $table->enum('visibilitas', ['publik', 'hanya_guru'])->default('publik');
            $table->enum('status_publikasi', ['draft', 'menunggu_verifikasi', 'terbit', 'ditolak'])->default('draft');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status_publikasi', 'visibilitas', 'diterbitkan_pada']);
            $table->index('slug');
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('kategori')->nullable(); // Kegiatan, Prestasi, Fasilitas
            $table->date('tanggal_kegiatan');
            $table->string('file'); // path ke image
            $table->string('thumbnail')->nullable();
            $table->enum('visibilitas', ['publik', 'hanya_guru'])->default('publik');
            $table->boolean('memuat_siswa')->default(false);
            $table->enum('status_publikasi', ['draft', 'menunggu_verifikasi', 'terbit', 'ditolak'])->default('draft');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status_publikasi', 'visibilitas', 'memuat_siswa']);
            $table->index('tanggal_kegiatan');
        });

        Schema::create('media_sosial', function (Blueprint $table) {
            $table->id();
            $table->enum('platform', ['instagram', 'facebook', 'youtube', 'tiktok', 'x', 'whatsapp', 'lainnya']);
            $table->string('nama_akun');
            $table->string('url');
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['aktif', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_sosial');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('berita');
        Schema::dropIfExists('jadwal_pelajaran');
    }
};

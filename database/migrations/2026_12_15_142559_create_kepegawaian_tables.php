<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            // user_id sebagai PRIMARY KEY sekaligus FOREIGN KEY
            $table->foreignId('user_id')->primary()
                ->constrained('users')->cascadeOnDelete();
            $table->string('nik', 16)->unique();
            $table->string('nuptk', 16)->nullable()->unique();
            $table->string('nip', 18)->nullable()->unique();
            $table->string('nama_lengkap');
            $table->string('gelar_depan', 50)->nullable();
            $table->string('gelar_belakang', 50)->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']);
            $table->text('alamat');
            $table->string('no_hp', 20);
            $table->string('email')->unique();
            $table->string('foto')->nullable();
            $table->enum('status_aktif', ['aktif', 'mutasi_keluar', 'pensiun'])
                ->default('aktif')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('riwayat_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id');
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->cascadeOnDelete();
            $table->enum('jenjang', ['SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3']);
            $table->string('institusi');
            $table->string('jurusan')->nullable();
            $table->year('tahun_masuk')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('nomor_ijazah')->nullable();
            $table->string('file_ijazah')->nullable();
            $table->timestamps();
        });

        Schema::create('status_kepegawaian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id');
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->restrictOnDelete();
            $table->enum('jenis_status', ['PNS', 'PPPK', 'PTT', 'GTT']);
            $table->string('jabatan');
            $table->string('pangkat_golongan')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->date('tmt');
            $table->date('tmt_berakhir')->nullable();
            $table->boolean('is_current')->default(true)->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('jenis_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->boolean('wajib')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id');
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->restrictOnDelete();
            $table->foreignId('jenis_dokumen_id')->constrained('jenis_dokumen')->restrictOnDelete();
            $table->string('nomor_dokumen')->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->string('file');
            $table->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'ditolak'])
                ->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
        Schema::dropIfExists('jenis_dokumen');
        Schema::dropIfExists('status_kepegawaian');
        Schema::dropIfExists('riwayat_pendidikan');
        Schema::dropIfExists('pegawai');
    }
};

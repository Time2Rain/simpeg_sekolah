<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id');
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->restrictOnDelete();
            $table->enum('jenis_mutasi', ['masuk', 'keluar', 'pindah_internal']);
            $table->date('tanggal_mutasi');
            $table->string('nomor_sk');
            $table->date('tanggal_sk');
            $table->string('asal')->nullable();
            $table->string('tujuan')->nullable();
            $table->text('alasan')->nullable();
            $table->string('file_sk')->nullable();
            $table->enum('status', ['draft', 'disetujui', 'ditolak'])->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['pegawai_id', 'status']);
            $table->index('tanggal_mutasi');
        });

        Schema::create('pensiun', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id')->unique();
            $table->foreign('pegawai_id')->references('user_id')->on('pegawai')->restrictOnDelete();
            $table->enum('jenis_pensiun', ['bup', 'permintaan_sendiri', 'uzur', 'lainnya']);
            $table->date('tanggal_pensiun');
            $table->string('nomor_sk');
            $table->date('tanggal_sk');
            $table->string('file_sk')->nullable();
            $table->enum('status', ['draft', 'disetujui'])->default('draft');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_pensiun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pensiun');
        Schema::dropIfExists('mutasi');
    }
};

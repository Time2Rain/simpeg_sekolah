<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'guru@simpeg.test')->first();

if (!$user) {
    echo "User guru@simpeg.test not found!\n";
    exit(1);
}

if ($user->pegawai) {
    echo "User sudah punya data pegawai: {$user->pegawai->nama_lengkap}\n";
    exit(0);
}

// Buat data pegawai untuk user guru
$pegawai = \App\Models\Pegawai::create([
    'user_id' => $user->id,
    'nik' => '3201234567890123',
    'nip' => '199001012020121001',
    'nuptk' => '1234567890123456',
    'nama_lengkap' => 'Test Guru',
    'gelar_depan' => null,
    'gelar_belakang' => 'S.Pd.',
    'tempat_lahir' => 'Jakarta',
    'tanggal_lahir' => '1990-01-01',
    'jenis_kelamin' => 'L',
    'agama' => 'Islam',
    'alamat' => 'Jl. Test No. 123, Jakarta',
    'no_hp' => '081234567890',
    'email' => 'guru@simpeg.test',
    'status_aktif' => 'aktif',
]);

echo "✅ Data pegawai berhasil dibuat!\n";
echo "NIK: {$pegawai->nik}\n";
echo "Nama: {$pegawai->nama_bergelar}\n";

// Buat status kepegawaian
$status = \App\Models\StatusKepegawaian::create([
    'pegawai_id' => $pegawai->id,
    'jenis_status' => 'PNS',
    'jabatan' => 'Guru Mata Pelajaran',
    'pangkat_golongan' => 'III/a',
    'tmt' => '2020-01-01',
    'nomor_sk' => 'SK/001/2020',
    'tanggal_sk' => '2020-01-01',
    'is_current' => true,
]);

echo "✅ Status kepegawaian berhasil dibuat!\n";
echo "Status: {$status->jenis_status}\n";
echo "Jabatan: {$status->jabatan}\n";
echo "\nSekarang user guru@simpeg.test bisa login ke Panel Guru!\n";

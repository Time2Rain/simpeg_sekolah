<?php

namespace Database\Seeders;

use App\Models\JenisDokumen;
use Illuminate\Database\Seeder;

class JenisDokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisDokumen = [
            ['nama' => 'KTP', 'wajib' => true, 'aktif' => true],
            ['nama' => 'Kartu Keluarga (KK)', 'wajib' => true, 'aktif' => true],
            ['nama' => 'NPWP', 'wajib' => false, 'aktif' => true],
            ['nama' => 'BPJS Kesehatan', 'wajib' => false, 'aktif' => true],
            ['nama' => 'BPJS Ketenagakerjaan', 'wajib' => false, 'aktif' => true],
            ['nama' => 'SK Pengangkatan', 'wajib' => true, 'aktif' => true],
            ['nama' => 'SK Pembagian Jam Mengajar', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Ijazah Terakhir', 'wajib' => true, 'aktif' => true],
            ['nama' => 'Sertifikat Pendidik', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Akta Kelahiran', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Surat Nikah/Cerai', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Pas Foto', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Surat Keterangan Sehat', 'wajib' => false, 'aktif' => true],
            ['nama' => 'SKCK', 'wajib' => false, 'aktif' => true],
            ['nama' => 'Lainnya', 'wajib' => false, 'aktif' => true],
        ];

        foreach ($jenisDokumen as $dokumen) {
            JenisDokumen::firstOrCreate(
                ['nama' => $dokumen['nama']],
                [
                    'wajib' => $dokumen['wajib'],
                    'aktif' => $dokumen['aktif'],
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GuruUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah role guru sudah ada
        $guruRole = \Spatie\Permission\Models\Role::where('name', 'guru')->first();
        
        if (!$guruRole) {
            $guruRole = \Spatie\Permission\Models\Role::create(['name' => 'guru']);
        }

        // Buat user guru jika belum ada
        $guru = User::where('email', 'guru@simpeg.test')->first();
        
        if (!$guru) {
            $guru = User::create([
                'name' => 'Test Guru',
                'email' => 'guru@simpeg.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $guru->assignRole('guru');

            // Buat data pegawai dengan user_id sebagai PK
            $pegawai = \App\Models\Pegawai::create([
                'user_id' => $guru->id,
                'nik' => '1234567890123456',
                'nip' => '199001012020121001',
                'nuptk' => '1234567890123456',
                'nama_lengkap' => 'Test Guru',
                'gelar_depan' => null,
                'gelar_belakang' => 'S.Pd',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'alamat' => 'Jl. Test No. 123',
                'no_hp' => '081234567890',
                'email' => 'guru@simpeg.test',
                'status_aktif' => 'aktif',
            ]);

            // Buat status kepegawaian
            \App\Models\StatusKepegawaian::create([
                'pegawai_id' => $pegawai->user_id,
                'jenis_status' => 'PNS',
                'jabatan' => 'Guru Mata Pelajaran',
                'pangkat_golongan' => 'III/a - Penata Muda',
                'nomor_sk' => 'SK-001/2020',
                'tmt' => '2020-01-01',
                'is_current' => true,
            ]);

            $this->command->info('✅ User Guru & Data Pegawai berhasil dibuat!');
            $this->command->info('Email: guru@simpeg.test');
            $this->command->info('Password: password');
        } else {
            $this->command->info('User guru sudah ada.');
        }
    }
}

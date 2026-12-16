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

            $this->command->info('✅ User Guru berhasil dibuat!');
            $this->command->info('Email: guru@simpeg.test');
            $this->command->info('Password: password');
        } else {
            $this->command->info('User guru sudah ada.');
        }
    }
}

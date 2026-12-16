<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@simpeg.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Admin Kepegawaian
        $adminKepegawaian = User::firstOrCreate(
            ['email' => 'kepegawaian@simpeg.test'],
            [
                'name' => 'Admin Kepegawaian',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminKepegawaian->assignRole('admin_kepegawaian');

        // Kepala Sekolah
        $kepalaSekolah = User::firstOrCreate(
            ['email' => 'kepsek@simpeg.test'],
            [
                'name' => 'Kepala Sekolah',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $kepalaSekolah->assignRole('kepala_sekolah');

        $this->command->info('Default users created:');
        $this->command->info('- admin@simpeg.test / password (Super Admin)');
        $this->command->info('- kepegawaian@simpeg.test / password (Admin Kepegawaian)');
        $this->command->info('- kepsek@simpeg.test / password (Kepala Sekolah)');
    }
}

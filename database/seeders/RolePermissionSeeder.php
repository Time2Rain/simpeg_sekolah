<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat roles
        $roles = [
            'super_admin' => 'Super Administrator',
            'admin_kepegawaian' => 'Admin Kepegawaian',
            'kepala_sekolah' => 'Kepala Sekolah',
            'guru' => 'Guru/Pegawai',
        ];

        foreach ($roles as $name => $displayName) {
            Role::firstOrCreate(
                ['name' => $name],
                ['guard_name' => 'web']
            );
        }

        // Buat permissions dasar (Filament Shield akan generate lebih detail)
        $permissions = [
            // Master Data
            'view_pegawai',
            'create_pegawai',
            'edit_pegawai',
            'delete_pegawai',
            
            'view_status_kepegawaian',
            'create_status_kepegawaian',
            'edit_status_kepegawaian',
            'delete_status_kepegawaian',
            
            'view_dokumen',
            'create_dokumen',
            'edit_dokumen',
            'delete_dokumen',
            'verify_dokumen',
            
            'view_jenis_dokumen',
            'create_jenis_dokumen',
            'edit_jenis_dokumen',
            'delete_jenis_dokumen',
            
            // Transaksi
            'view_mutasi',
            'create_mutasi',
            'edit_mutasi',
            'delete_mutasi',
            'approve_mutasi',
            
            'view_pensiun',
            'create_pensiun',
            'edit_pensiun',
            'delete_pensiun',
            'approve_pensiun',
            
            // Portal Publik
            'view_jadwal_pelajaran',
            'create_jadwal_pelajaran',
            'edit_jadwal_pelajaran',
            'delete_jadwal_pelajaran',
            'publish_jadwal_pelajaran',
            
            'view_berita',
            'create_berita',
            'edit_berita',
            'delete_berita',
            'publish_berita',
            'verify_berita',
            
            'view_galeri',
            'create_galeri',
            'edit_galeri',
            'delete_galeri',
            'publish_galeri',
            'verify_galeri',
            
            'view_media_sosial',
            'create_media_sosial',
            'edit_media_sosial',
            'delete_media_sosial',
            
            // Laporan
            'view_laporan',
            'export_laporan',
            
            // User Management
            'view_user',
            'create_user',
            'edit_user',
            'delete_user',
            
            'view_role',
            'create_role',
            'edit_role',
            'delete_role',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        // Assign permissions ke roles
        $superAdmin = Role::findByName('super_admin');
        $superAdmin->givePermissionTo(Permission::all());

        $adminKepegawaian = Role::findByName('admin_kepegawaian');
        $adminKepegawaian->givePermissionTo([
            // Master Data - Full Access
            'view_pegawai', 'create_pegawai', 'edit_pegawai', 'delete_pegawai',
            'view_status_kepegawaian', 'create_status_kepegawaian', 'edit_status_kepegawaian', 'delete_status_kepegawaian',
            'view_dokumen', 'create_dokumen', 'edit_dokumen', 'delete_dokumen', 'verify_dokumen',
            'view_jenis_dokumen', 'create_jenis_dokumen', 'edit_jenis_dokumen', 'delete_jenis_dokumen',
            
            // Transaksi - Full Access
            'view_mutasi', 'create_mutasi', 'edit_mutasi', 'delete_mutasi', 'approve_mutasi',
            'view_pensiun', 'create_pensiun', 'edit_pensiun', 'delete_pensiun', 'approve_pensiun',
            
            // Portal Publik - Full Access
            'view_jadwal_pelajaran', 'create_jadwal_pelajaran', 'edit_jadwal_pelajaran', 'delete_jadwal_pelajaran', 'publish_jadwal_pelajaran',
            'view_berita', 'create_berita', 'edit_berita', 'delete_berita', 'publish_berita', 'verify_berita',
            'view_galeri', 'create_galeri', 'edit_galeri', 'delete_galeri', 'publish_galeri', 'verify_galeri',
            'view_media_sosial', 'create_media_sosial', 'edit_media_sosial', 'delete_media_sosial',
            
            // Laporan
            'view_laporan', 'export_laporan',
        ]);

        $kepalaSekolah = Role::findByName('kepala_sekolah');
        $kepalaSekolah->givePermissionTo([
            // Read Only Access untuk semua data
            'view_pegawai',
            'view_status_kepegawaian',
            'view_dokumen',
            'view_jenis_dokumen',
            'view_mutasi',
            'view_pensiun',
            'view_jadwal_pelajaran',
            'view_berita',
            'view_galeri',
            'view_media_sosial',
            'view_laporan',
            'export_laporan',
            
            // Optional: approve transaksi
            'approve_mutasi',
            'approve_pensiun',
        ]);

        // Guru tidak perlu permissions di sini, akses diatur di Policy
        // Role guru hanya untuk identifikasi dan akses Panel Guru
    }
}

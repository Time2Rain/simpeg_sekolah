<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'guru@simpeg.test')->first();

if ($user) {
    echo "User found: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Active: " . ($user->is_active ? 'YES' : 'NO') . "\n";
    echo "Roles: " . $user->roles->pluck('name')->implode(', ') . "\n";
    echo "Has Pegawai: " . ($user->pegawai ? 'YES - ' . $user->pegawai->nama_lengkap : 'NO') . "\n";
} else {
    echo "User guru@simpeg.test NOT FOUND\n";
    echo "\nAll users:\n";
    \App\Models\User::all()->each(function($u) {
        echo "- {$u->email} ({$u->name}) - Active: " . ($u->is_active ? 'Y' : 'N') . "\n";
    });
}

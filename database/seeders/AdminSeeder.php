<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat admin pertama dari .env (kata sandi di-hash otomatis, tanpa tinker).
 * Aman dijalankan berulang: admin yang sudah ada tidak ditimpa.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'admin');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            $this->command?->warn('ADMIN_PASSWORD belum diisi di .env, admin tidak dibuat.');

            return;
        }

        $admin = Admin::firstOrCreate(
            ['username' => $username],
            [
                'nama' => env('ADMIN_NAMA', 'Admin Kelurahan'),
                'password' => Hash::make($password),
            ]
        );

        $this->command?->info($admin->wasRecentlyCreated
            ? "Admin '{$username}' dibuat. Hapus ADMIN_PASSWORD dari .env sekarang."
            : "Admin '{$username}' sudah ada, tidak diubah.");
    }
}
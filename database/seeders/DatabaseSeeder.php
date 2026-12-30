<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Admin', 'Petugas', 'Donatur', 'Relawan', 'Masyarakat'] as $name) {
            DB::table('roles')->updateOrInsert(['name' => $name]);
        }

        foreach (['QRIS', 'Virtual Account BCA', 'Virtual Account Mandiri', 'GoPay', 'OVO'] as $name) {
            DB::table('payment_methods')->updateOrInsert(['name' => $name], ['is_active' => true, 'updated_at' => now(), 'created_at' => now()]);
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD di file .env');
        }

        User::updateOrCreate(['email' => $email], [
            'name' => 'Admin SIGAP',
            'password' => $password, // otomatis di-hash oleh model User
            'role_id' => DB::table('roles')->where('name', 'Admin')->value('id'),
        ]);
    }
}
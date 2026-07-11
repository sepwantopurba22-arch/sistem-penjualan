<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Admin Penjualan',
            'email' => 'penjualan@example.com',
            'password' => 'admin1234',
            'role' => 'admin_penjualan',
        ]);

        User::factory()->create([
            'name' => 'Admin Produk',
            'email' => 'produk@example.com',
            'password' => 'admin1234',
            'role' => 'admin_produk',
        ]);

        User::factory()->create([
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => 'customer1234',
            'role' => 'customer',
        ]);

        $this->call(BankAccountSeeder::class);
    }
}

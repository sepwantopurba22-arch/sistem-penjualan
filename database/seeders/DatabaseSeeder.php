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
            'username' => 'user_1',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Admin Penjualan',
            'username' => 'user_3',
            'password' => 'admin1234',
            'role' => 'admin_penjualan',
        ]);

        User::factory()->create([
            'name' => 'Admin Produk',
            'username' => 'user_4',
            'password' => 'admin1234',
            'role' => 'admin_produk',
        ]);

        User::factory()->create([
            'name' => 'Pelanggan',
            'username' => 'user_2',
            'password' => 'customer1234',
            'role' => 'customer',
        ]);

        $this->call([
            CategorySeeder::class,
            DistributorSeeder::class,
            ProductSeeder::class,
            BankAccountSeeder::class,
        ]);
    }
}

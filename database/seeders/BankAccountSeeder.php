<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    public function run(): void
    {
        BankAccount::create([
            'bank_name' => 'Bank Mandiri',
            'account_name' => 'Toko Kita',
            'account_number' => '123-00-1234567-8',
            'is_active' => true,
        ]);

        BankAccount::create([
            'bank_name' => 'Bank BCA',
            'account_name' => 'Toko Kita',
            'account_number' => '0987654321',
            'is_active' => true,
        ]);

        BankAccount::create([
            'bank_name' => 'Bank BNI',
            'account_name' => 'Toko Kita',
            'account_number' => '9876543210',
            'is_active' => true,
        ]);

        BankAccount::create([
            'bank_name' => 'Bank BRI',
            'account_name' => 'Toko Kita',
            'account_number' => '45678-90123-4',
            'is_active' => true,
        ]);
    }
}

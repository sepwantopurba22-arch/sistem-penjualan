<?php

namespace Database\Seeders;

use App\Models\Distributor;
use Illuminate\Database\Seeder;

class DistributorSeeder extends Seeder
{
    public function run(): void
    {
        $distributors = [
            [
                'name' => 'PT. Coca-Cola Bottling Indonesia',
                'phone' => '021-5550100',
                'address' => 'Jl. TB Simatupang No. 88, Jakarta Selatan',
            ],
            [
                'name' => 'PT. Indofood Sukses Makmur',
                'phone' => '021-57955000',
                'address' => 'Jl. Senopati No. 88, Jakarta Selatan',
            ],
            [
                'name' => 'PT. Gudang Garam Tbk',
                'phone' => '0351-391234',
                'address' => 'Jl. Gudang Garam No. 1, Kediri, Jawa Timur',
            ],
        ];

        foreach ($distributors as $distributor) {
            Distributor::firstOrCreate(['name' => $distributor['name']], $distributor);
        }
    }
}

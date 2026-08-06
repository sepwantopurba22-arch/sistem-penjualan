<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Distributor;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $minuman = Category::where('name', 'Minuman')->first();
        $snack   = Category::where('name', 'Snack / Makanan Ringan')->first();
        $rokok   = Category::where('name', 'Rokok')->first();

        $distCoca     = Distributor::where('name', 'PT. Coca-Cola Bottling Indonesia')->first();
        $distIndofood = Distributor::where('name', 'PT. Indofood Sukses Makmur')->first();
        $distGudang   = Distributor::where('name', 'PT. Gudang Garam Tbk')->first();

        $products = [
            // === MINUMAN (category_id: Minuman) ===
            ['barcode' => '20040001', 'name' => 'Coca-Cola 350ml',            'unit' => 'Kaleng', 'purchase_price' => 4000,  'selling_price' => 5000,  'stock' => 50,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040002', 'name' => 'Coca-Cola 600ml',            'unit' => 'Botol',  'purchase_price' => 6000,  'selling_price' => 8000,  'stock' => 40,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040003', 'name' => 'Fanta Strawberry 350ml',     'unit' => 'Kaleng', 'purchase_price' => 4000,  'selling_price' => 5000,  'stock' => 30,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040004', 'name' => 'Sprite 350ml',               'unit' => 'Kaleng', 'purchase_price' => 4000,  'selling_price' => 5000,  'stock' => 30,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040005', 'name' => 'Sprite 600ml',               'unit' => 'Botol',  'purchase_price' => 6000,  'selling_price' => 8000,  'stock' => 25,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040006', 'name' => 'Frestea Apple 350ml',        'unit' => 'Kaleng', 'purchase_price' => 4000,  'selling_price' => 5000,  'stock' => 20,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040007', 'name' => 'Minute Maid Pulpy 350ml',    'unit' => 'Botol',  'purchase_price' => 6500,  'selling_price' => 8000,  'stock' => 20,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040008', 'name' => 'Dasani Air Mineral 600ml',   'unit' => 'Botol',  'purchase_price' => 2500,  'selling_price' => 4000,  'stock' => 60,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040009', 'name' => 'Aquades 600ml',              'unit' => 'Botol',  'purchase_price' => 2500,  'selling_price' => 4000,  'stock' => 50,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],
            ['barcode' => '20040010', 'name' => 'Coca-Cola 1.5L',             'unit' => 'Botol',  'purchase_price' => 10000, 'selling_price' => 13000, 'stock' => 15,  'category_id' => $minuman->id, 'distributor_id' => $distCoca->id],

            // === SNACK / MAKANAN RINGAN ===
            ['barcode' => '20040011', 'name' => 'Indomie Goreng',              'unit' => 'Bungkus', 'purchase_price' => 2500,  'selling_price' => 3500,  'stock' => 100, 'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040012', 'name' => 'Indomie Kuah Soto',          'unit' => 'Bungkus', 'purchase_price' => 2500,  'selling_price' => 3500,  'stock' => 80,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040013', 'name' => 'Indomie Kuah Ayam Bawang',   'unit' => 'Bungkus', 'purchase_price' => 2500,  'selling_price' => 3500,  'stock' => 80,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040014', 'name' => 'Pop Mie Ayam Bawang',        'unit' => 'Cup',     'purchase_price' => 5000,  'selling_price' => 7000,  'stock' => 30,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040015', 'name' => 'Chitato Sapi Panggang 68g',  'unit' => 'Bungkus', 'purchase_price' => 9000,  'selling_price' => 12000, 'stock' => 25,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040016', 'name' => 'Chitato Lite Rumput Laut',   'unit' => 'Bungkus', 'purchase_price' => 9000,  'selling_price' => 12000, 'stock' => 20,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040017', 'name' => 'Lays Rumput Laut 68g',       'unit' => 'Bungkus', 'purchase_price' => 9000,  'selling_price' => 12000, 'stock' => 20,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040018', 'name' => 'Qtela Singkong Balado 60g',  'unit' => 'Bungkus', 'purchase_price' => 7000,  'selling_price' => 10000, 'stock' => 25,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040019', 'name' => 'Supermi Goreng',             'unit' => 'Bungkus', 'purchase_price' => 2200,  'selling_price' => 3000,  'stock' => 60,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],
            ['barcode' => '20040020', 'name' => 'Sarimi Isi 2 Ayam Bawang',   'unit' => 'Bungkus', 'purchase_price' => 2000,  'selling_price' => 2800,  'stock' => 50,  'category_id' => $snack->id, 'distributor_id' => $distIndofood->id],

            // === ROKOK ===
            ['barcode' => '20040021', 'name' => 'Gudang Garam Surya 12',     'unit' => 'Bungkus', 'purchase_price' => 18000, 'selling_price' => 22000, 'stock' => 50, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040022', 'name' => 'Gudang Garam Surya 16',     'unit' => 'Bungkus', 'purchase_price' => 22000, 'selling_price' => 27000, 'stock' => 40, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040023', 'name' => 'Gudang Garam Surya 12 Pro', 'unit' => 'Bungkus', 'purchase_price' => 20000, 'selling_price' => 25000, 'stock' => 35, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040024', 'name' => 'Gudang Garam Surya 16 Pro', 'unit' => 'Bungkus', 'purchase_price' => 25000, 'selling_price' => 30000, 'stock' => 30, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040025', 'name' => 'Gudang Garam International', 'unit' => 'Bungkus', 'purchase_price' => 28000, 'selling_price' => 33000, 'stock' => 25, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040026', 'name' => 'Djarum Super 12',            'unit' => 'Bungkus', 'purchase_price' => 20000, 'selling_price' => 25000, 'stock' => 30, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040027', 'name' => 'Djarum Super 16',            'unit' => 'Bungkus', 'purchase_price' => 24000, 'selling_price' => 29000, 'stock' => 25, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040028', 'name' => 'Djarum 76',                  'unit' => 'Bungkus', 'purchase_price' => 18000, 'selling_price' => 22000, 'stock' => 35, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040029', 'name' => 'Sampoerna A Mild 12',        'unit' => 'Bungkus', 'purchase_price' => 20000, 'selling_price' => 25000, 'stock' => 30, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
            ['barcode' => '20040030', 'name' => 'Marlboro Red 12',            'unit' => 'Bungkus', 'purchase_price' => 25000, 'selling_price' => 30000, 'stock' => 20, 'category_id' => $rokok->id, 'distributor_id' => $distGudang->id],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['barcode' => $product['barcode']],
                $product
            );
        }
    }
}

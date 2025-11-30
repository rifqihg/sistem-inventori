<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['sku' => 'P001','name'=>'Buku Tulis','description'=>'Buku tulis A5','stock'=>100,'price'=>15000],
            ['sku' => 'P002','name'=>'Pulpen','description'=>'Pulpen biru','stock'=>200,'price'=>2000],
            ['sku' => 'P003','name'=>'Penghapus','description'=>'Penghapus karet','stock'=>150,'price'=>1000],
        ];

        foreach ($items as $it) {
            Product::create($it);
        }
    }
}

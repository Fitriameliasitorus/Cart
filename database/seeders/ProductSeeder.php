<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'Kopi Arabika',
                'description' => 'Kopi Arabika premium dari pegunungan',
                'price' => 50000,
                'image' => 'kopi3.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kopi Robusta',
                'description' => 'Kopi Robusta dengan aroma kuat',
                'price' => 45000,
                'image' => 'kopi2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kopi Gayo',
                'description' => 'Kopi gayo premium dari pegunungan',
                'price' => 60000,
                'image' => 'kopi.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
        ]);
    }
}

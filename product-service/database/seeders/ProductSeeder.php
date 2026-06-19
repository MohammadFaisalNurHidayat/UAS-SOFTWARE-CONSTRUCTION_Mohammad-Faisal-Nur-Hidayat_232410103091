<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name'        => 'Laptop Gaming ASUS ROG',
                'description' => 'Laptop gaming 15 inch, RTX 4060, RAM 16GB',
                'price'       => 18500000,
                'stock'       => 10,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Mouse Wireless Logitech MX Master',
                'description' => 'Mouse ergonomis, DPI adjustable, baterai 70 hari',
                'price'       => 850000,
                'stock'       => 50,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Mechanical Keyboard Keychron K2',
                'description' => 'Layout 75%, switch Gateron Brown, RGB backlight',
                'price'       => 1200000,
                'stock'       => 30,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Monitor IPS 27 inch AOC',
                'description' => '2K QHD 165Hz, 1ms response time',
                'price'       => 4200000,
                'stock'       => 15,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}

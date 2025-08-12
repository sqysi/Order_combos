<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['name' => 'Đùi gà bơ tỏi']);
        Product::create(['name' => 'Ức gà sốt cay']);
        Product::create(['name' => 'Burger gà bơ tỏi']);
    }
}

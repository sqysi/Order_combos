<?php

namespace Database\Seeders;

use App\Models\Combo;
use App\Models\ComboItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComboItemSeeder extends Seeder
{
public function run(): void
    {
        $combo = Combo::where('name', 'Combo Gà Bơ Tỏi Cay')->first();
        $dish1 = Product::where('name', 'Đùi gà bơ tỏi')->first();
        $dish2 = Product::where('name', 'Ức gà sốt cay')->first();

        ComboItem::create(['combo_id' => $combo->id, 'product_id' => $dish1->id, 'quantity' => 2]);
        ComboItem::create(['combo_id' => $combo->id, 'product_id' => $dish2->id, 'quantity' => 1]);
    }}

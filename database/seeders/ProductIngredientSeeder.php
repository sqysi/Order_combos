<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductIngredient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductIngredientSeeder extends Seeder
{
    public function run(): void
    {
        $dish1 = Product::where('name', 'Đùi gà bơ tỏi')->first();
        $dish2 = Product::where('name', 'Ức gà sốt cay')->first();
        $dish3 = Product::where('name', 'Burger gà bơ tỏi')->first();

        $thigh = Ingredient::where('name', 'Đùi gà')->first();
        $breast = Ingredient::where('name', 'Ức gà')->first();
        $garlicButter = Ingredient::where('name', 'Bơ tỏi')->first();
        $spicySauce = Ingredient::where('name', 'Sốt cay')->first();

        ProductIngredient::create(['product_id' => $dish1->id, 'ingredient_id' => $thigh->id, 'quantity' => 1, 'unit' => 'cái']);
        ProductIngredient::create(['product_id' => $dish1->id, 'ingredient_id' => $garlicButter->id, 'quantity' => 20, 'unit' => 'gram']);

        ProductIngredient::create(['product_id' => $dish2->id, 'ingredient_id' => $breast->id, 'quantity' => 1, 'unit' => 'cái']);
        ProductIngredient::create(['product_id' => $dish2->id, 'ingredient_id' => $spicySauce->id, 'quantity' => 25, 'unit' => 'gram']);

        ProductIngredient::create(['product_id' => $dish3->id, 'ingredient_id' => $garlicButter->id, 'quantity' => 15, 'unit' => 'gram']);
    }
}

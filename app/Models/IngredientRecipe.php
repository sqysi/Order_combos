<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngredientRecipe extends Model
{
    // use HasFactory;
    protected $fillable = ['ingredient_id', 'raw_ingredient_id', 'quantity'];

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class, 'ingredient_id');
    }

    public function rawIngredient()
    {
        return $this->belongsTo(Ingredient::class, 'raw_ingredient_id');
    }
}

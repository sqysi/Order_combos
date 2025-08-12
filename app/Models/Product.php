<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // use HasFactory;
    protected $fillable = ['name', 'description'];

    public function productIngredients()
    {
        return $this->hasMany(ProductIngredient::class);
    }

    public function combos()
    {
        return $this->belongsToMany(Combo::class, 'combo_items')->withPivot('quantity');
    }
}

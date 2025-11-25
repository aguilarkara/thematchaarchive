<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
        protected $fillable = [
        'recipe_name',
        'recipe_cuisine',
        'recipe_chef',
        'recipe_serving',
        'recipe_description',
        'recipe_images'
        ];
}

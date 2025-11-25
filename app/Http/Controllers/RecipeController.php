<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function addRecipe (Request $request) {
        $validatedData = $request->validate([
            'recipe_name'        => 'required|string|max:255',
            'recipe_cuisine'     => 'nullable|string|max:255',
            'recipe_chef'        => 'nullable|string|max:255',
            'recipe_serving'     => 'required|integer',
            'recipe_description' => 'nullable|string',
            'recipe_images'      => 'nullable|image', 
        ]);

        if ($request->hasFile('recipe_images')) {
            $path = $request->file('recipe_images')->store('recipes', 'public');
            $validatedData['recipe_images'] = $path;
        }

        $recipe = Recipe::create($validatedData);
        return response()->json(["data"=>$recipe], 201);
    }

    public function editRecipe ($id) {
        $recipe = Recipe::findOrFail($id);
        
        return response()->json($recipe);
    }

    public function updateRecipe (Request $request, $id) { 
        
        $recipe = Recipe::findOrFail($id);

        $validatedData = $request->validate([
            'recipe_name'        => 'required|string|max:255',
            'recipe_cuisine'     => 'nullable|string|max:255',
            'recipe_chef'        => 'nullable|string|max:255',
            'recipe_serving'     => 'required|integer',
            'recipe_description' => 'nullable|string',
            'recipe_images'      => 'sometimes|image', 
        ]);

        if ($request->hasFile('recipe_images')) {
            if ($recipe->recipe_images) {
                 Storage::disk('public')->delete($recipe->recipe_images);
            }
            
            $path = $request->file('recipe_images')->store('recipes', 'public');
            $validatedData['recipe_images'] = $path;
        } 
        
        $recipe->update($validatedData);

        return response()->json(["data"=>$recipe], 200);
    }

    public function deleteRecipe (Request $request, $id) {
        $recipe = Recipe::findOrFail($id);
        
        if ($recipe->recipe_images) {
            Storage::disk('public')->delete($recipe->recipe_images);
        }
        
        $recipe->delete();
        return response()->json(["data"=>$recipe], 200);
    }
    
    public function showRecipe() {
        return response()->json(Recipe::all());
    }
}
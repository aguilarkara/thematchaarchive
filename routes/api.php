<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ChefController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// for recipes
Route::post('/recipe/add', [RecipeController::class, 'addRecipe']);
Route::put('/recipe/update/{id}', [RecipeController::class, 'updateRecipe']);
Route::post('/recipe/delete/{id}', [RecipeController::class, 'deleteRecipe']);
Route::get('/recipe/show', [RecipeController::class, 'showRecipe']);
Route::get('/recipe/edit/{id}', [RecipeController::class, 'editRecipe']); // Required GET route for Edit form

// for chef
Route::get('/chef/show', [ChefController::class, 'index']);
Route::get('/chef/show/{id}', [ChefController::class, 'show']); 
Route::post('/chef/add', [ChefController::class, 'store']);
Route::put('/chef/update/{id}', [ChefController::class, 'update']); 
Route::delete('/chef/delete/{id}', [ChefController::class, 'destroy']);
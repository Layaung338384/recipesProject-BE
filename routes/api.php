<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CategoryController;


//get all categories
Route::get('/categories',[CategoryController::class, 'index']);

//store recipe
Route::post('/recipes',[RecipeController::class, 'store']);

//update recipe
Route::patch('/recipes/{recipe}', [RecipeController::class, 'update']);

//get all recipes
//filter by category
Route::get('/recipes',[RecipeController::class, 'index']);

//get recipe by id
Route::get('/recipes/{recipe}', [RecipeController::class, 'show']);

//upload the recipe photo
Route::post('/recipes/upload', [RecipeController::class, 'upload']);

//delete recipe by id
Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy']);

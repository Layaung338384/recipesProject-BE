<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecipeController extends Controller
{
    //get all recipes and filter by category
    //get all data
    public function index()
    {
       try{
            $recipes = Recipe::filter(request(['category']))->paginate(6);
            return response()->json($recipes);
       }catch(\Exception $e){
           return response()->json(['message' => $e->getMessage()], 500);
       }
    }

     public function show($id){
        try{
            $recipe = Recipe::findOrFail($id);
            if(!$recipe){
                return response()->json([
                    'message' => 'Recipe not found',
                    'status' => 404
                ], 404);
            }
            return response()->json($recipe);
        }catch(\Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }

    }
    public function destroy($id){
        try{
            $recipe = Recipe::find($id);
            if(!$recipe){
                return response()->json(['message' => 'Recipe not found', 'status' => 404], 404);
            }
            $recipe->delete();
           return response()->json($recipe);
        }catch(\Exception $e){
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function store(){
        try{
            $validator  = Validator::make(request()->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'photo' => 'required',  // image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                'category_id' => 'required|exists:categories,id',
            ]);



            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $recipe = new Recipe();
            $recipe->title = request('title');
            $recipe->description = request('description');
            $recipe->category_id = request('category_id');
            $recipe->photo = request('photo');
            $recipe->save();
            return response()->json($recipe, 201);
        }catch(\Exception $e){
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function update($id){
        try{
            $recipe = Recipe::findOrFail($id);
            if(!$recipe){
                return response()->json([
                    'message' => 'Recipe not found',
                    'status' => 404
                ], 404);
            }

            $validator  = Validator::make(request()->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'photo' => 'required',  // image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                'category_id' => 'required|exists:categories,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $recipe->title = request('title', $recipe->title);
            $recipe->description = request('description', $recipe->description);
            $recipe->category_id = request('category_id', $recipe->category_id);
            $recipe->photo = request('photo', $recipe->photo);
            $recipe->save();
            return response()->json($recipe);
        }catch(\Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    public function upload(){
        try{
             $validator  = Validator::make(request()->all(), [
                'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $path = '/storage/' . request('photo')->store('/recipes');
            return response()->json([
                'path' => $path,
                'status' => 201,
            ], 201);
        }catch(\Exception $e){
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Tambahkan URL thumbnail yang benar untuk frontend
        $recipes->getCollection()->transform(function ($recipe) {
            $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);
            return $recipe;
        });

        return response()->json($recipes);
    }

    public function show($id)
    {
        $recipe = Recipe::with(['comments.user'])->find($id);

        if (!$recipe) {
            return response()->json(['message' => 'Resep tidak ditemukan'], 404);
        }

        // Tambahkan URL thumbnail untuk single recipe
        $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);

        return response()->json($recipe);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'ingredients' => 'required',
            'method' => 'required',
            'tips' => 'nullable|string',
            'energy' => 'nullable|integer',
            'carbohydrate' => 'required|integer',
            'protein' => 'required|integer',
            'thumbnail' => 'required|image|mimes:jpg,png,jpeg,webp,svg|max:2048',
        ]);

        // Ambil user yang sedang login
        $user = request()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Buat slug unik
        $slug = Str::slug($request->title);
        $count = Recipe::where('slug', 'LIKE', "$slug%")->count();
        $finalSlug = $count ? "{$slug}-{$count}" : $slug;

        // Simpan thumbnail ke storage
        $file = $request->file('thumbnail');
        $thumbnailPath = $file->store('images', 'public');

        // Simpan data ke database termasuk user_id
        $recipe = Recipe::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'slug' => $finalSlug,
            'ingredients' => $request->ingredients,
            'method' => $request->method,
            'thumbnail' => $thumbnailPath,
            'tips' => $request->tips,
            'energy' => $request->energy,
            'carbohydrate' => $request->carbohydrate,
            'protein' => $request->protein,
        ]);

        return response()->json([
            'message' => 'Recipe created successfully',
            'recipe' => $recipe,
            'thumbnail_url' => asset('storage/' . $recipe->thumbnail),
        ], 201);
    }

    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->thumbnail && Storage::disk('public')->exists($recipe->thumbnail)) {
            Storage::disk('public')->delete($recipe->thumbnail);
        }

        $recipe->delete();

        return response()->json(['message' => 'Recipe deleted successfully']);
    }
}

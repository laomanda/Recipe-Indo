<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::with(['user', 'category']);

        // Filter by Search (Title)
        if ($request->has('search') && $request->search != '') {
             $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by Category
        if ($request->has('category') && $request->category != '') {
             $query->where('category_id', $request->category);
        }

        $recipes = $query->orderBy('created_at', 'desc')
            ->paginate(12);

        // Tambahkan URL thumbnail dan rating data untuk frontend
        $recipes->getCollection()->transform(function ($recipe) {
            $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);
            $recipe->average_rating = $recipe->ratings()->avg('rating') ?? 0;
            $recipe->rating_count = $recipe->ratings()->count();
            return $recipe;
        });

        return response()->json($recipes);
    }

    public function show($id)
    {
        $recipe = Recipe::with(['comments.user', 'user', 'category', 'ratings'])->find($id);

        if (!$recipe) {
            return response()->json(['message' => 'Resep tidak ditemukan'], 404);
        }

        // Tambahkan URL thumbnail untuk single recipe
        $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);
        $recipe->average_rating = $recipe->ratings()->avg('rating') ?? 0;
        $recipe->rating_count = $recipe->ratings()->count();
        
        // Cek rating user yang sedang login (jika ada token)
        $user = request()->user('sanctum');
        if($user) {
             $recipe->user_rating = $recipe->ratings()->where('user_id', $user->id)->value('rating');
        }

        return response()->json($recipe);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required',
            'method' => 'required',
            'tips' => 'nullable|string',
            'energy' => 'nullable|integer',
            'carbohydrate' => 'required|integer',
            'protein' => 'required|integer',
            'thumbnail' => 'required|image|mimes:jpg,png,jpeg,webp,svg|max:10240',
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
            'category_id' => $request->category_id,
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

    public function update(Request $request, $id)
    {
        $recipe = Recipe::findOrFail($id);
        $user = request()->user();

        // Check ownership
        if ($recipe->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check 5-minute edit window
        $diffInMinutes = $recipe->created_at->diffInMinutes(now());
        if ($diffInMinutes > 5) {
            return response()->json([
                'message' => 'Recipe cannot be edited after 5 minutes.',
                'error_code' => 'EDIT_WINDOW_EXPIRED'
            ], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'ingredients' => 'required',
            'method' => 'required',
            'tips' => 'nullable|string',
            'energy' => 'nullable|integer',
            'carbohydrate' => 'required|integer',
            'protein' => 'required|integer',
            'thumbnail' => 'nullable|image|mimes:jpg,png,jpeg,webp,svg|max:10240',
        ]);

        // Update fields
        $recipe->title = $request->title;
        $recipe->category_id = $request->category_id;
        $recipe->ingredients = $request->ingredients;
        $recipe->method = $request->method;
        $recipe->tips = $request->tips;
        $recipe->energy = $request->energy;
        $recipe->carbohydrate = $request->carbohydrate;
        $recipe->protein = $request->protein;

        // Handle thumbnail update if provided
        if ($request->hasFile('thumbnail')) {
            // Delete old
            if ($recipe->thumbnail && Storage::disk('public')->exists($recipe->thumbnail)) {
                Storage::disk('public')->delete($recipe->thumbnail);
            }
            // Store new
            $file = $request->file('thumbnail');
            $recipe->thumbnail = $file->store('images', 'public');
        }

        $recipe->save();

        return response()->json([
            'message' => 'Recipe updated successfully',
            'recipe' => $recipe,
            'thumbnail_url' => asset('storage/' . $recipe->thumbnail),
        ]);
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

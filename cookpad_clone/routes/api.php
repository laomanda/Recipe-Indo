<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/profile', [AuthController::class, 'profile']);

    Route::post('/ratings', [RatingController::class, 'store']);

    Route::post('/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

    Route::post('/recipes', [RecipeController::class, 'store']);
    Route::put('/recipes/{id}', [RecipeController::class, 'update']);
    Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);
});

// Route Public (Bisa diakses tanpa login)
Route::get('/ratings', [RatingController::class, 'index']);
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index']);
Route::get('/recipes', [RecipeController::class, 'index']); 
Route::get('/recipes/{id}', [RecipeController::class, 'show']);

//get user
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'message' => 'User authenticated',
        'user' => $request->user(),
    ]);
});

Route::middleware('auth:sanctum')->get('/user/recipes', function (Request $request) {
    $recipes = $request->user()->recipes()
        ->with(['user', 'category']) // Eager load relationships
        ->orderBy('created_at', 'desc')
        ->get();

    // Transform recipes to include ratings and thumbnail url
    $recipes->transform(function ($recipe) {
        $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);
        $recipe->average_rating = $recipe->ratings()->avg('rating') ?? 0;
        $recipe->rating_count = $recipe->ratings()->count();
        return $recipe;
    });

    return response()->json([
        'message' => 'User recipes retrieved',
        'recipes' => $recipes,
    ]);
});
// Search Users
Route::get('/users/search', function (Request $request) {
    $query = $request->query('query');
    if (!$query) {
        return response()->json([]);
    }
    
    $users = \App\Models\User::where('name', 'like', "%{$query}%")
        ->orWhere('username', 'like', "%{$query}%")
        ->take(10)
        ->get();

    // Append recipe count and ensure name
    $users->transform(function ($user) {
        $user->recipe_count = $user->recipes()->count();
        $user->name = $user->name ?: $user->username; // Fallback for old users
        return $user;
    });

    return response()->json($users);
});

// Public User Profile Route
Route::get('/users/{id}', function ($id) {
    $user = \App\Models\User::find($id);

    if (!$user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    $recipes = $user->recipes()
        ->with(['user', 'category'])
        ->orderBy('created_at', 'desc')
        ->get();

    $recipes->transform(function ($recipe) {
        $recipe->thumbnail_url = asset('storage/' . $recipe->thumbnail);
        $recipe->average_rating = $recipe->ratings()->avg('rating') ?? 0;
        $recipe->rating_count = $recipe->ratings()->count();
        return $recipe;
    });

    return response()->json([
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'created_at' => $user->created_at,
        ],
        'recipes' => $recipes,
    ]);
});

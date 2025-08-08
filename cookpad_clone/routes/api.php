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
    Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);
});

// Route Public (Bisa diakses tanpa login)
Route::get('/ratings', [RatingController::class, 'index']);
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
    return response()->json([
        'message' => 'User recipes retrieved',
        'recipes' => $request->user()->recipes()->orderBy('created_at', 'desc')->get(),
    ]);
});

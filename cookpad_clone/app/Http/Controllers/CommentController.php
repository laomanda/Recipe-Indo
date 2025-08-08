<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index($recipeId) {
        $comments = Comment::where('recipe_id', $recipeId)->get();

        return response()->json($comments, 200);
    }

    public function store(Request $request) {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Validasi input
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id',
            'comment' => 'required|string|max:500',
        ]);

        // Simpan komentar ke database
        $comment = Comment::create([
            'user_id' => Auth::id(), // Ambil ID user yang login
            'recipe_id' => $request->recipe_id,
            'comment' => $request->comment, // Pastikan comment disertakan!
        ]);

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan',
            'comment' => $comment,
        ], 201); // 201 = Created
    }

    public function destroy($id) {
        // Cari komentar berdasarkan ID
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'message' => 'Komentar tidak ditemukan',
            ], 404);
        }

        // Hapus komentar
        $comment->delete();

        return response()->json([
            'message' => 'Komentar berhasil dihapus',
        ], 200);
    }
}

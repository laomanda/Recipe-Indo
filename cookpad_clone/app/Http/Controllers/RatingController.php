<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\Recipe;

class RatingController extends Controller
{
    public function index(){
    // Mengambil semua rating dengan relasi recipe dan user
    $ratings = Rating::with(['recipe', 'user'])->paginate(10); // Gunakan paginate untuk membatasi hasil

    return response()->json([
        'message' => 'Berhasil mendapatkan daftar rating',
        'data' => $ratings,
    ], 200);
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'recipe_id' => 'required|exists:recipes,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Update atau Buat rating baru
        $rating = Rating::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'recipe_id' => $request->recipe_id,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        return response()->json([
            'message' => 'Rating berhasil disimpan',
            'data' => $rating,
        ], 200); // Status OK
    }


    public function show($id){
        // Mengambil rating berdasarkan ID
        $rating = Rating::with(['recipe', 'user'])->find($id);

        if (!$rating) {
            return response()->json([
                'message' => 'Rating tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mendapatkan rating',
            'data' => $rating,
        ], 200); // Status OK
    }


        public function destroy($id)
    {
        // Menghapus rating berdasarkan ID
        $rating = Rating::find($id);

        if (!$rating) {
            return response()->json([
                'message' => 'Rating tidak ditemukan',
            ], 404);
        }

        $rating->delete();
        return response()->json([
            'message' => 'Rating berhasil dihapus',
        ], 200); // Status OK
    }

}

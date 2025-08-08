<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipe_id',
        'comment',
    ];

    // Relasi ke user (pastikan tabel users ada)
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke recipe
    public function recipe() {
        return $this->belongsTo(Recipe::class);
    }
}

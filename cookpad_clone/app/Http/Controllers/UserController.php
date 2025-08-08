<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function getUser(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'User not authenticated',
                'user' => null
            ], 401);
        }

        return response()->json([
            'message' => 'User authenticated',
            'user' => $user
        ], 200);
    }
}

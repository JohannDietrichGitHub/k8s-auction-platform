<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class AuthController extends Controller
{


public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (! $token = JWTAuth::attempt($credentials)) {
        return response()->json([
            'message' => 'Identifiants invalides'
        ], 401);
    }

    $refresh_token = Str::random(64);

    return response()->json([
        'access_token' => $token,
        'token_type' => 'bearer',
        'refresh_token' => $refresh_token,
        'expires_in' => JWTAuth::factory()->getTTL() * 60,
    ]);
}
}

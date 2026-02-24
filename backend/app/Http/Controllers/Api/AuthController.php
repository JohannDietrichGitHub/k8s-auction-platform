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

    public function register(Request $request)
    {
        // Validation des champs
        $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'min:4',
            'max:255',
        ],
        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'unique:users,email',
        ],
        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed', // attend password_confirmation
            'regex:/[A-Z]/', // au moins 1 majuscule
            'regex:/[!@#$%^&*(),.?":{}|<>_\-\\\\[\]\/+=]/' // au moins 1 caractère spécial
        ],
    ], [
        // Messages personnalisés
        'name.min' => "Le nom d'utilisateur doit contenir au moins 4 caractères.",
        'password.min' => "Le mot de passe doit contenir au moins 8 caractères.",
        'password.regex' => "Le mot de passe doit contenir au moins une majuscule et un caractère spécial.",
        'password.confirmed' => "Les mots de passe ne correspondent pas.",
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    $token = JWTAuth::fromUser($user);

    return response()->json([
        'user' => $user,
        'access_token' => $token,
        'token_type' => 'bearer',
    ], 201);
    }
}

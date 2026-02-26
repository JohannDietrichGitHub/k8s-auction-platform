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

    /** @var \Tymon\JWTAuth\JWTManager $jwt */
    $jwt = JWTAuth::getFacadeRoot();
    
    if (! $token = $jwt->attempt($credentials)) {
        return response()->json([
            'message' => 'Identifiants invalides'
        ], 401);
    }

    $refresh_token = Str::random(64);

    return response()->json(['message' => 'Connecté'])
        ->cookie(
            'auth_token',
            $token,
            15, // 15 minutes (accès court terme)
            '/',
            null,
            true,  // HttpOnly
            true   // Secure (HTTPS only)
        )
        ->cookie(
            'refresh_token',
            $refresh_token,
            60 * 24 * 7, // 7 jours (en minutes)
            '/',
            null,
            true,  // HttpOnly
            true   // Secure (HTTPS only)
        );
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

    // Générer le token JWT pour le nouvel utilisateur
    /** @var \Tymon\JWTAuth\JWTManager $jwt */
    $jwt = JWTAuth::getFacadeRoot();
    $token = $jwt->fromUser($user);
    $refresh_token = Str::random(64);

    // Retourner les cookies comme pour le login (auto-connexion)
    return response()->json([
        'message' => 'Compte créé avec succès',
        'user' => $user
    ], 201)
        ->cookie(
            'auth_token',
            $token,
            15, // 15 minutes (accès court terme)
            '/',
            null,
            true,  // HttpOnly
            true   // Secure (HTTPS only)
        )
        ->cookie(
            'refresh_token',
            $refresh_token,
            60 * 24 * 7, // 7 jours (en minutes)
            '/',
            null,
            true,  // HttpOnly
            true   // Secure (HTTPS only)
        );
    }


    public function logout(Request $request)
    {
    return response()->json(['message' => 'Déconnecté'])
        ->cookie('auth_token', '', -1, '/', null, true, true)
        ->cookie('refresh_token', '', -1, '/', null, true, true);
    }  
}

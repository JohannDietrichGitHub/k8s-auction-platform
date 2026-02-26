<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Crée un cookie sécurisé avec les bonnes options
     */
    private function createSecureCookie(string $name, string $value, int $minutes): \Symfony\Component\HttpFoundation\Cookie
    {
        $isProduction = app()->environment('production');
        
        return cookie(
            $name,
            $value,
            $minutes,
            '/',
            null,
            $isProduction,  // Secure: true uniquement en production (HTTPS)
            true,           // HttpOnly: toujours true
            false,          // Raw
            'Strict'        // SameSite: protection CSRF
        );
    }

    /**
     * Crée un cookie expiré (pour logout)
     */
    private function createExpiredCookie(string $name): \Symfony\Component\HttpFoundation\Cookie
    {
        $isProduction = app()->environment('production');
        
        return cookie(
            $name,
            '',
            -1,
            '/',
            null,
            $isProduction,
            true,
            false,
            'Strict'
        );
    }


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
        ->withCookie($this->createSecureCookie('auth_token', $token, 15))
        ->withCookie($this->createSecureCookie('refresh_token', $refresh_token, 60 * 24 * 7));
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
        ->withCookie($this->createSecureCookie('auth_token', $token, 15))
        ->withCookie($this->createSecureCookie('refresh_token', $refresh_token, 60 * 24 * 7));
    }


    public function logout(Request $request)
    {
        return response()->json(['message' => 'Déconnecté'])
            ->withCookie($this->createExpiredCookie('auth_token'))
            ->withCookie($this->createExpiredCookie('refresh_token'));
    }  
}

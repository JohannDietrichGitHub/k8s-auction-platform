<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Hash;
use MongoDB\Laravel\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    private const REFRESH_TOKEN_EXPIRY_DAYS = 7;
    private const AUTH_TOKEN_EXPIRY_MINUTES = 15;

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

    /**
     * Génère et stocke un nouveau refresh token pour l'utilisateur
     */
    private function createRefreshToken(User $user, Request $request): string
    {
        $refreshToken = Str::random(64);
        
        RefreshToken::create([
            'user_id' => $user->_id,
            'token_hash' => hash('sha256', $refreshToken),
            'expires_at' => now()->addDays(self::REFRESH_TOKEN_EXPIRY_DAYS),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
        ]);

        return $refreshToken;
    }

    /**
     * Valide un refresh token et retourne le token stocké
     */
    private function validateRefreshToken(string $token): ?RefreshToken
    {
        $tokenHash = hash('sha256', $token);
        
        $refreshToken = RefreshToken::where('token_hash', $tokenHash)->first();
        
        if (!$refreshToken || $refreshToken->isExpired()) {
            return null;
        }

        return $refreshToken;
    }

    /**
     * Vérifie si l'environnement client a changé de manière suspecte
     * Retourne true si le changement est suspect, false sinon
     */
    private function isEnvironmentSuspicious(RefreshToken $storedToken, Request $request): bool
    {
        $currentIp = $request->ip();
        $currentUserAgent = $request->userAgent();
        
        // Changement d'IP ET de User-Agent = très suspect (vol probable)
        $ipChanged = $storedToken->ip_address !== $currentIp;
        $userAgentChanged = $storedToken->user_agent !== $currentUserAgent;
        
        // Si les deux changent, c'est suspect
        if ($ipChanged && $userAgentChanged) {
            return true;
        }
        
        // Changement de User-Agent seul = suspect (le navigateur ne change pas normalement)
        // Note: On tolère le changement d'IP seul car c'est courant (mobile, VPN, etc.)
        if ($userAgentChanged) {
            return true;
        }
        
        return false;
    }


public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    /** @phpstan-ignore-next-line */
    if (! $token = JWTAuth::attempt($credentials)) {
        return response()->json([
            'message' => 'Identifiants invalides'
        ], 401);
    }

    // Récupérer l'utilisateur connecté
    /** @phpstan-ignore-next-line */
    $user = JWTAuth::user();

    // Générer et stocker le refresh token
    $refreshToken = $this->createRefreshToken($user, $request);

    return response()->json(['message' => 'Connecté'])
        ->withCookie($this->createSecureCookie('auth_token', $token, self::AUTH_TOKEN_EXPIRY_MINUTES))
        ->withCookie($this->createSecureCookie('refresh_token', $refreshToken, 60 * 24 * self::REFRESH_TOKEN_EXPIRY_DAYS));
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
    /** @phpstan-ignore-next-line */
    $token = JWTAuth::fromUser($user);
    
    // Générer et stocker le refresh token
    $refreshToken = $this->createRefreshToken($user, $request);

    // Retourner les cookies comme pour le login (auto-connexion)
    return response()->json([
        'message' => 'Compte créé avec succès',
        'user' => $user
    ], 201)
        ->withCookie($this->createSecureCookie('auth_token', $token, self::AUTH_TOKEN_EXPIRY_MINUTES))
        ->withCookie($this->createSecureCookie('refresh_token', $refreshToken, 60 * 24 * self::REFRESH_TOKEN_EXPIRY_DAYS));
    }


    /**
     * Rafraîchit le token JWT en utilisant le refresh token
     */
    public function refresh(Request $request)
    {
        $refreshTokenValue = $request->cookie('refresh_token');

        if (!$refreshTokenValue) {
            return response()->json(['message' => 'Refresh token manquant'], 401);
        }

        // Valider le refresh token
        $storedToken = $this->validateRefreshToken($refreshTokenValue);

        if (!$storedToken) {
            return response()->json(['message' => 'Refresh token invalide ou expiré'], 401);
        }

        // Vérifier si l'environnement est suspect (changement IP/User-Agent)
        if ($this->isEnvironmentSuspicious($storedToken, $request)) {
            // Supprimer le token compromis
            $storedToken->delete();
            
            // Optionnel: Supprimer TOUS les refresh tokens de cet utilisateur (nuclear option)
            // RefreshToken::where('user_id', $storedToken->user_id)->delete();
            
            return response()->json([
                'message' => 'Session invalidée pour raison de sécurité. Veuillez vous reconnecter.',
                'reason' => 'environment_change'
            ], 401)
                ->withCookie($this->createExpiredCookie('auth_token'))
                ->withCookie($this->createExpiredCookie('refresh_token'));
        }

        // Récupérer l'utilisateur
        $user = User::find($storedToken->user_id);

        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 401);
        }

        // ROTATION : Supprimer l'ancien refresh token
        $storedToken->delete();

        // Générer un nouveau JWT
        /** @phpstan-ignore-next-line */
        $newJwtToken = JWTAuth::fromUser($user);

        // Générer un nouveau refresh token (rotation)
        $newRefreshToken = $this->createRefreshToken($user, $request);

        return response()->json([
            'message' => 'Token rafraîchi',
            'user' => $user
        ])
            ->withCookie($this->createSecureCookie('auth_token', $newJwtToken, self::AUTH_TOKEN_EXPIRY_MINUTES))
            ->withCookie($this->createSecureCookie('refresh_token', $newRefreshToken, 60 * 24 * self::REFRESH_TOKEN_EXPIRY_DAYS));
    }


    public function logout(Request $request)
    {
        // Supprimer le refresh token de la base si présent
        $refreshTokenValue = $request->cookie('refresh_token');
        
        if ($refreshTokenValue) {
            $tokenHash = hash('sha256', $refreshTokenValue);
            RefreshToken::where('token_hash', $tokenHash)->delete();
        }

        return response()->json(['message' => 'Déconnecté'])
            ->withCookie($this->createExpiredCookie('auth_token'))
            ->withCookie($this->createExpiredCookie('refresh_token'));
    }  
}

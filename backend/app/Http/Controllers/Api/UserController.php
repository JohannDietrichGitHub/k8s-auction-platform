<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;


class UserController extends Controller
{
        public function profile()
    {
        try {
            /** @var \Tymon\JWTAuth\JWTManager $jwt */
            $jwt = JWTAuth::getFacadeRoot();
            $user = $jwt->parseToken()->authenticate();

            if (! $user) {
                return response()->json(['message' => 'Utilisateur non trouvé'], 404);
            }

        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json(['message' => 'Token expiré'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['message' => 'Token invalide'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['message' => 'Token absent'], 401);
        }

        return response()->json(['user' => $user]);
    }
}

<?php

use App\Models\User;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\UserController;
use Tymon\JWTAuth\Facades\JWTAuth;

Route::prefix('users')->group(function () {
    Route::get('/', function () {
        return response()->json([
            'service' => 'Users Service',
            'pod' => gethostname(),
            'data' => User::all()
        ]);
    });

});

//création du JWT
Route::prefix('users')->group(function (){
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('jwt.auth')->group(function () {
            Route::get('/profile', [UserController::class, 'profile']);
            Route::get('/refresh', function() {
                // Récupère l'utilisateur actuel depuis le token
                $user = JWTAuth::parseToken()->authenticate();

                // Rafraîchit le token
                $token = JWTAuth::parseToken()->refresh();

                return response()->json([
                    'user' => $user,
                    'access_token' => $token
                ]);
            });
        });

    Route::post('/register', [AuthController::class, 'register']);
    

});




// --- SERVICE COLLECTION (Pod backend-collection) ---
Route::prefix('collections')->group(function () {

    // Lire toutes les collections (ancien db-read)
    Route::get('/', function () {
        return response()->json([
            'service' => 'Collection Service',
            'pod' => gethostname(),
            'data' => Collection::all()
        ]);
    });

    // Écrire une donnée de test (ancien db-write version Collection)
    Route::get('/test-write', function () {
        $data = Collection::create([
            'name' => 'Collection Test ' . now()->toDateTimeString(),
            'status' => 'success',
            'random_number' => rand(1, 1000),
            'description' => 'Généré par le pod ' . gethostname()
        ]);
        return response()->json([
            'message' => 'Donnée insérée dans Collections !',
            'data' => $data
        ]);
    });
});
